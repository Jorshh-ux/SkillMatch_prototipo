<?php

namespace App\Http\Controllers;

use App\Models\Estatus;
use App\Models\Carrera;
use App\Models\MensajeChat;
use App\Models\SolicitudPostulacion;
use App\Models\Vacante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EstudianteController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $perfil = $user->perfilEstudiante;
        abort_unless($perfil, 403, 'La cuenta no tiene un perfil estudiantil asociado.');

        $esEgresado = $user->role->nombre === 'egresado';
        $solicitudes = $perfil->solicitudes()->with([
            'estatus',
            'documentos.estatus',
            'mensajesChat',
            'vacante.empresa',
            'vacante.modalidad',
        ])->latest()->get();

        $vacantes = Vacante::with(['empresa', 'modalidad', 'habilidades'])
            ->withCount(['solicitudes as cupos_ocupados' => function ($query) {
                $query->whereHas('estatus', function ($estatus) {
                    $estatus->where('contexto', 'postulacion')
                        ->whereIn('nombre', ['Match - Gestión Escolar', 'Match - Chat Activo', 'En Curso', 'Finalizado', 'Concluido']);
                });
            }])
            ->whereHas('estatus', function ($query) {
                $query->where('nombre', 'Activa')->where('contexto', 'vacante');
            })
            ->whereHas('empresa', function ($query) {
                $query->where('verificada', true);
            })
            ->whereHas('modalidad', function ($query) use ($esEgresado) {
                $query->whereRaw(
                    $esEgresado ? 'LOWER(nombre) LIKE ?' : 'LOWER(nombre) NOT LIKE ?',
                    ['%bolsa de trabajo%']
                );
            })
            ->latest()
            ->get()
            ->filter(function ($vacante) use ($perfil, $esEgresado) {
                $estatus = $perfil->estatusAlumno;
                $puedeAplicar = $esEgresado
                    ? $estatus->puede_buscar_empleo
                    : $estatus->puede_hacer_servicio;

                return $puedeAplicar && $vacante->cupos_ocupados < $vacante->cupos_disponibles;
            })
            ->values();

        $habilidades = $perfil->habilidades()->orderBy('nombre')->get();
        $catalogoHabilidades = \App\Models\Habilidad::orderBy('nombre')->get();
        $carreras = Carrera::orderBy('nombre')->get();

        return view('estudiante.dashboard', compact('perfil', 'solicitudes', 'vacantes', 'habilidades', 'catalogoHabilidades', 'carreras'));
    }

    public function postular($vacanteId)
    {
        $perfil = Auth::user()->perfilEstudiante;
        abort_unless($perfil, 403);

        $solicitud = DB::transaction(function () use ($perfil, $vacanteId) {
            $vacante = Vacante::whereKey($vacanteId)->lockForUpdate()->with(['modalidad', 'empresa'])->firstOrFail();
            $estatusVacante = $vacante->estatus;
            abort_unless($estatusVacante && $estatusVacante->contexto === 'vacante' && $estatusVacante->nombre === 'Activa', 404);
            abort_unless($vacante->empresa && $vacante->empresa->verificada, 403, 'La empresa aún no ha sido validada por la escuela.');

            $esEgresado = Auth::user()->role->nombre === 'egresado';
            $esBolsa = stripos($vacante->modalidad->nombre, 'Bolsa de Trabajo') !== false;
            $estatusAlumno = $perfil->estatusAlumno;
            $elegible = $esEgresado
                ? ($esBolsa && $estatusAlumno->puede_buscar_empleo)
                : (!$esBolsa && $estatusAlumno->puede_hacer_servicio);
            abort_unless($elegible, 403, 'Tu perfil no puede postularse a esta modalidad.');

            if (SolicitudPostulacion::where('perfil_estudiante_id', $perfil->id)->where('vacante_id', $vacante->id)->exists()) {
                abort(409, 'Ya existe una postulación tuya para esta oportunidad.');
            }

            $estatusMatch = ['Match - Gestión Escolar', 'Match - Chat Activo', 'En Curso', 'Finalizado', 'Concluido'];
            $ocupados = $vacante->solicitudes()->whereHas('estatus', function ($query) use ($estatusMatch) {
                $query->where('contexto', 'postulacion')->whereIn('nombre', $estatusMatch);
            })->count();
            abort_unless($ocupados < $vacante->cupos_disponibles, 409, 'Esta oportunidad ya cubrió sus lugares.');

            $estatusPostulado = Estatus::where('nombre', 'Postulado')->where('contexto', 'postulacion')->firstOrFail();

            return SolicitudPostulacion::create([
                'perfil_estudiante_id' => $perfil->id,
                'vacante_id' => $vacante->id,
                'estatus_id' => $estatusPostulado->id,
            ]);
        });

        return back()->with('success', 'Tu postulación fue enviada correctamente.');
    }

    public function updatePerfil(Request $request)
    {
        $perfil = Auth::user()->perfilEstudiante;
        abort_unless($perfil, 403);

        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'carrera_id' => 'required|exists:carreras,id',
            'semestre' => 'nullable|integer|min:1|max:12',
            'telefono' => 'nullable|string|max:20',
            'titulo_perfil' => 'nullable|string|max:100',
            'resumen_profesional' => 'nullable|string|max:4000',
            'disponibilidad_horario' => 'nullable|string|max:100',
            'portafolio_url' => 'nullable|url|max:255',
            'habilidades' => 'nullable|array',
            'habilidades.*' => 'integer|exists:habilidades,id',
        ]);

        $habilidades = $data['habilidades'] ?? [];
        unset($data['habilidades']);
        $perfil->update($data);
        $perfil->habilidades()->sync($habilidades);

        return back()->with('success', 'Tu perfil se actualizó correctamente.');
    }

    public function subirDocumento(Request $request, $solicitudId)
    {
        $request->validate([
            'nombre_documento' => 'required|string|max:150',
            'archivo' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $perfil = Auth::user()->perfilEstudiante;
        abort_unless($perfil, 403);
        $solicitud = SolicitudPostulacion::with(['estatus', 'vacante.modalidad'])
            ->whereKey($solicitudId)
            ->where('perfil_estudiante_id', $perfil->id)
            ->firstOrFail();

        abort_unless($solicitud->estatus->contexto === 'postulacion'
            && in_array($solicitud->estatus->nombre, ['Match - Gestión Escolar', 'En Curso'], true)
            && stripos($solicitud->vacante->modalidad->nombre, 'Bolsa de Trabajo') === false,
            403,
            'Los documentos escolares solo están habilitados para procesos de vinculación escolar.'
        );

        $path = $request->file('archivo')->store('documentos', 'local');
        $estatusPendiente = Estatus::where('nombre', 'Pendiente')->where('contexto', 'documento')->firstOrFail();

        $solicitud->documentos()->create([
            'estatus_id' => $estatusPendiente->id,
            'nombre_documento' => $request->input('nombre_documento'),
            'archivo_url' => $path,
        ]);

        return back()->with('success', 'El documento se envió para revisión escolar.');
    }

    public function enviarMensaje(Request $request, $solicitudId)
    {
        $request->validate(['mensaje' => 'required|string|max:1000']);
        $perfil = Auth::user()->perfilEstudiante;
        abort_unless($perfil, 403);

        $solicitud = SolicitudPostulacion::with('estatus')
            ->whereKey($solicitudId)
            ->where('perfil_estudiante_id', $perfil->id)
            ->firstOrFail();
        abort_unless($solicitud->estatus->contexto === 'postulacion'
            && $solicitud->estatus->nombre === 'Match - Chat Activo', 403);

        MensajeChat::create([
            'solicitud_id' => $solicitud->id,
            'remitente_user_id' => Auth::id(),
            'mensaje' => $request->input('mensaje'),
        ]);

        return back()->with('success', 'Mensaje enviado a la empresa.');
    }
}
