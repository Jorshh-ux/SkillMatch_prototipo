<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Modalidad;
use App\Models\Habilidad;
use App\Models\Vacante;
use App\Models\Estatus;
use App\Models\SolicitudPostulacion;
use App\Models\User;
use App\Models\MensajeChat;

class EmpresaController extends Controller
{
    public function dashboard()
    {
        $empresa = Auth::user()->empresa;
        abort_unless($empresa, 403, 'La cuenta no tiene una empresa asociada.');
        $modalidades = Modalidad::all();
        $habilidades = Habilidad::all();

        $vacantes = $empresa->vacantes()
            ->with(['modalidad', 'estatus', 'habilidades', 'solicitudes.perfilEstudiante.carrera', 'solicitudes.perfilEstudiante.habilidades', 'solicitudes.estatus', 'solicitudes.mensajesChat'])
            ->latest()
            ->get();

        // Calcular % de compatibilidad de cada postulante respecto a la vacante
        foreach ($vacantes as $vacante) {
            $reqIds = $vacante->habilidades->pluck('id')->toArray();
            $totalReq = count($reqIds);

            foreach ($vacante->solicitudes as $sol) {
                $aluIds = $sol->perfilEstudiante->habilidades->pluck('id')->toArray();
                if ($totalReq > 0) {
                    $enComun = count(array_intersect($reqIds, $aluIds));
                    $sol->compatibilidad = round(($enComun / $totalReq) * 100);
                } else {
                    $sol->compatibilidad = 100;
                }
            }
        }

        return view('empresa.dashboard', compact('empresa', 'modalidades', 'habilidades', 'vacantes'));
    }

    public function updatePerfil(Request $request)
    {
        $empresa = Auth::user()->empresa;
        abort_unless($empresa, 403);

        $data = $request->validate([
            'nombre_comercial' => 'required|string|max:150',
            'sector_industrial' => 'nullable|string|max:100',
            'modalidad_trabajo' => 'nullable|string|max:40',
            'horario_general' => 'nullable|string|max:100',
            'telefono_contacto' => 'nullable|string|max:20',
            'descripcion' => 'nullable|string',
            'lo_que_buscamos' => 'nullable|string',
        ]);

        $empresa->update($data);

        return back()->with('success', 'Tarjeta empresarial actualizada correctamente.');
    }

    public function storeVacante(Request $request)
    {
        $empresa = Auth::user()->empresa;
        abort_unless($empresa, 403, 'La cuenta no tiene una empresa asociada.');
        abort_unless($empresa->verificada, 403, 'La escuela debe validar tu empresa antes de publicar oportunidades.');

        $data = $request->validate([
            'titulo' => 'required|string|max:150',
            'modalidad_id' => 'required|exists:modalidades,id',
            'descripcion' => 'required|string',
            'requisitos' => 'nullable|string|max:5000',
            'direccion_id' => 'nullable|exists:direcciones,id',
            'apoyo_economico' => 'nullable|numeric|min:0',
            'cupos_disponibles' => 'required|integer|min:1',
            'habilidades' => 'nullable|array',
            'habilidades.*' => 'integer|exists:habilidades,id',
        ]);

        $estatusActiva = Estatus::where('nombre', 'Activa')->where('contexto', 'vacante')->firstOrFail();

        DB::transaction(function () use ($data, $empresa, $estatusActiva) {
            $vacante = Vacante::create([
                'empresa_id' => $empresa->id,
                'modalidad_id' => $data['modalidad_id'],
                'direccion_id' => $data['direccion_id'] ?? null,
                'estatus_id' => $estatusActiva->id,
                'titulo' => $data['titulo'],
                'descripcion' => $data['descripcion'],
                'requisitos' => $data['requisitos'] ?? null,
                'apoyo_economico' => $data['apoyo_economico'] ?? null,
                'cupos_disponibles' => $data['cupos_disponibles'],
            ]);
            $vacante->habilidades()->sync($data['habilidades'] ?? []);
        });

        return back()->with('success', 'Vacante publicada y visible para los estudiantes.');
    }

    public function editVacante(Vacante $vacante)
    {
        $this->authorizeVacante($vacante);
        return view('empresa.vacantes.edit', [
            'vacante' => $vacante->load('habilidades'),
            'modalidades' => Modalidad::orderBy('nombre')->get(),
            'habilidades' => Habilidad::orderBy('nombre')->get(),
        ]);
    }

    public function updateVacante(Request $request, Vacante $vacante)
    {
        $this->authorizeVacante($vacante);
        abort_unless($vacante->estatus()->where('contexto', 'vacante')->where('nombre', 'Activa')->exists(), 409, 'Solo se pueden editar oportunidades activas.');

        $data = $request->validate([
            'titulo' => 'required|string|max:150',
            'modalidad_id' => 'required|exists:modalidades,id',
            'descripcion' => 'required|string',
            'requisitos' => 'nullable|string|max:5000',
            'direccion_id' => 'nullable|exists:direcciones,id',
            'apoyo_economico' => 'nullable|numeric|min:0',
            'cupos_disponibles' => 'required|integer|min:1',
            'habilidades' => 'nullable|array',
            'habilidades.*' => 'integer|exists:habilidades,id',
        ]);

        DB::transaction(function () use ($data, $vacante) {
            $vacante = Vacante::whereKey($vacante->id)->lockForUpdate()->firstOrFail();
            abort_unless($vacante->estatus()->where('contexto', 'vacante')->where('nombre', 'Activa')->exists(), 409, 'Solo se pueden editar oportunidades activas.');
            $ocupados = $vacante->solicitudes()->whereHas('estatus', function ($query) {
                $query->where('contexto', 'postulacion')->whereIn('nombre', ['Match - Gestión Escolar', 'Match - Chat Activo', 'En Curso', 'Finalizado', 'Concluido']);
            })->count();
            abort_unless($data['cupos_disponibles'] >= $ocupados, 422, 'Los cupos no pueden ser menores que el número de matches confirmados.');

            $vacante->update([
                'titulo' => $data['titulo'],
                'modalidad_id' => $data['modalidad_id'],
                'direccion_id' => $data['direccion_id'] ?? $vacante->direccion_id,
                'descripcion' => $data['descripcion'],
                'requisitos' => $data['requisitos'] ?? null,
                'apoyo_economico' => $data['apoyo_economico'] ?? null,
                'cupos_disponibles' => $data['cupos_disponibles'],
            ]);
            $vacante->habilidades()->sync($data['habilidades'] ?? []);
        });

        return redirect()->route('empresa.dashboard')->with('success', 'La oportunidad se actualizó correctamente.');
    }

    public function destroyVacante(Vacante $vacante)
    {
        $this->authorizeVacante($vacante);
        $estatusCerrada = Estatus::where('nombre', 'Cerrada')->where('contexto', 'vacante')->firstOrFail();

        $seElimino = DB::transaction(function () use ($vacante, $estatusCerrada) {
            $vacante = Vacante::whereKey($vacante->id)->lockForUpdate()->firstOrFail();
            if ($vacante->solicitudes()->exists()) {
                $vacante->update(['estatus_id' => $estatusCerrada->id]);
                return false;
            }
            $vacante->delete();
            return true;
        });

        if (!$seElimino) {
            return back()->with('success', 'La oportunidad se cerró para conservar su historial de postulaciones.');
        }

        return back()->with('success', 'La oportunidad se eliminó.');
    }

    private function authorizeVacante(Vacante $vacante)
    {
        abort_unless(Auth::user()->empresa && (int) $vacante->empresa_id === (int) Auth::user()->empresa->id, 403);
    }

    public function responderPostulacion(Request $request, $id)
    {
        $request->validate(['accion' => 'required|in:aceptar,rechazar']);
        $solicitud = SolicitudPostulacion::with(['vacante.modalidad', 'vacante.empresa', 'perfilEstudiante.user', 'estatus'])->findOrFail($id);

        // Verificar que la vacante pertenezca a esta empresa
        if (!Auth::user()->empresa || (int) $solicitud->vacante->empresa_id !== (int) Auth::user()->empresa->id) {
            abort(403);
        }

        abort_unless($solicitud->estatus->contexto === 'postulacion' && $solicitud->estatus->nombre === 'Postulado', 409, 'Esta postulación ya fue respondida.');
        $accion = $request->input('accion');

        if ($accion === 'rechazar') {
            DB::transaction(function () use ($solicitud) {
                Vacante::whereKey($solicitud->vacante_id)->lockForUpdate()->firstOrFail();
                $solicitud->refresh()->load('estatus');
                abort_unless($solicitud->estatus->contexto === 'postulacion' && $solicitud->estatus->nombre === 'Postulado', 409, 'Esta postulación ya fue respondida.');
                $estatusRechazado = Estatus::where('nombre', 'Rechazado')->where('contexto', 'postulacion')->firstOrFail();
                $solicitud->update(['estatus_id' => $estatusRechazado->id]);
            });
            return back()->with('success', 'Postulación descartada.');
        }

        $modalidadNombre = $solicitud->vacante->modalidad->nombre;
        $esEgresado = stripos($modalidadNombre, 'Bolsa de Trabajo') !== false;
        $estatusMatch = Estatus::where('nombre', $esEgresado ? 'Match - Chat Activo' : 'Match - Gestión Escolar')
            ->where('contexto', 'postulacion')->firstOrFail();

        DB::transaction(function () use ($solicitud, $esEgresado, $estatusMatch, $modalidadNombre) {
            $vacante = Vacante::whereKey($solicitud->vacante_id)->lockForUpdate()->firstOrFail();
            $solicitud->refresh()->load('estatus');
            abort_unless($solicitud->estatus->contexto === 'postulacion' && $solicitud->estatus->nombre === 'Postulado', 409, 'Esta postulación ya fue respondida.');
            $ocupados = $vacante->solicitudes()->whereHas('estatus', function ($query) {
                $query->where('contexto', 'postulacion')->whereIn('nombre', ['Match - Gestión Escolar', 'Match - Chat Activo', 'En Curso', 'Finalizado', 'Concluido']);
            })->count();
            abort_unless($ocupados < $vacante->cupos_disponibles, 409, 'La oportunidad ya cubrió sus lugares.');

            $solicitud->update(['estatus_id' => $estatusMatch->id]);
            if ($ocupados + 1 >= $vacante->cupos_disponibles) {
                $estatusCerrada = Estatus::where('nombre', 'Cerrada')->where('contexto', 'vacante')->firstOrFail();
                $vacante->update(['estatus_id' => $estatusCerrada->id]);
            }
            if ($esEgresado) {
                MensajeChat::create([
                    'solicitud_id' => $solicitud->id,
                    'remitente_user_id' => Auth::id(),
                    'mensaje' => "¡Hola {$solicitud->perfilEstudiante->nombre}! Hemos revisado tu perfil para '{$solicitud->vacante->titulo}' y nos gustaría platicar contigo.",
                ]);
                return;
            }

            $admins = User::whereHas('role', function ($query) {
                $query->where('nombre', 'admin');
            })->get();
            foreach ($admins as $admin) {
                DB::table('notifications')->insert([
                    'id' => \Illuminate\Support\Str::uuid(),
                    'type' => 'App\\Notifications\\MatchEscolarNotification',
                    'notifiable_type' => User::class,
                    'notifiable_id' => $admin->id,
                    'data' => json_encode([
                        'titulo' => 'Nuevo Match en ' . $modalidadNombre,
                        'mensaje' => "{$solicitud->vacante->empresa->nombre_comercial} aceptó a {$solicitud->perfilEstudiante->nombre} {$solicitud->perfilEstudiante->apellidos}.",
                        'solicitud_id' => $solicitud->id,
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with('success', $esEgresado
            ? '¡Match realizado! Se habilitó el chat con el egresado.'
            : '¡Match confirmado! Se notificó al administrador para iniciar el proceso escolar.');
    }

    public function enviarMensaje(Request $request, $solicitudId)
    {
        $request->validate(['mensaje' => 'required|string|max:1000']);
        $solicitud = SolicitudPostulacion::with(['vacante', 'estatus'])->findOrFail($solicitudId);

        if (!Auth::user()->empresa || (int) $solicitud->vacante->empresa_id !== (int) Auth::user()->empresa->id) {
            abort(403);
        }
        abort_unless($solicitud->estatus->contexto === 'postulacion' && $solicitud->estatus->nombre === 'Match - Chat Activo', 403);

        MensajeChat::create([
            'solicitud_id' => $solicitud->id,
            'remitente_user_id' => Auth::id(),
            'mensaje' => $request->mensaje,
        ]);

        return back()->with('success', 'Mensaje enviado al egresado.');
    }
}
