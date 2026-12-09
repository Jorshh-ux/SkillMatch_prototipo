<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use App\Models\SolicitudPostulacion;
use App\Models\DocumentoTramite;
use App\Models\Estatus;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Empresas pendientes y verificadas
        $empresas = Empresa::with('user')->latest()->get();

        // Procesos escolares con Match activo (Servicio Social, Prácticas, Dual)
        $procesosEscolares = SolicitudPostulacion::with([
                'perfilEstudiante.carrera',
                'vacante.empresa',
                'vacante.modalidad',
                'estatus',
                'documentos.estatus'
            ])
            ->whereHas('estatus', function ($query) {
                $query->where('contexto', 'postulacion')
                    ->whereIn('nombre', ['Match - Gestión Escolar', 'En Curso', 'Finalizado', 'Concluido']);
            })
            ->latest()
            ->get();

        // Notificaciones dirigidas al admin actual
        $notificaciones = DB::table('notifications')
            ->where('notifiable_id', Auth::id())
            ->where('notifiable_type', \App\Models\User::class)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('empresas', 'procesosEscolares', 'notificaciones'));
    }

    public function verificarEmpresa(Request $request, $id)
    {
        $request->validate(['verificada' => 'required|boolean']);
        $empresa = Empresa::findOrFail($id);
        $empresa->update(['verificada' => in_array($request->input('verificada'), [true, 1, '1'], true)]);

        $estado = $empresa->verificada ? 'verificada' : 'marcada como pendiente';
        return back()->with('success', "La empresa {$empresa->nombre_comercial} fue {$estado}.");
    }

    public function revisarDocumento(Request $request, $docId)
    {
        $request->validate([
            'accion' => 'required|in:aprobar,rechazar',
            'observaciones' => 'nullable|string|max:255',
        ]);

        $documento = DocumentoTramite::findOrFail($docId);
        $nombreEstatus = $request->accion === 'aprobar' ? 'Aprobado' : 'Rechazado';
        $estatus = Estatus::where('nombre', $nombreEstatus)->where('contexto', 'documento')->firstOrFail();

        $documento->update([
            'estatus_id' => $estatus->id,
            'observaciones' => $request->observaciones,
        ]);

        return back()->with('success', "Documento '{$documento->nombre_documento}' marcado como {$nombreEstatus}.");
    }

    public function descargarDocumento($docId)
    {
        $documento = DocumentoTramite::findOrFail($docId);
        if (filter_var($documento->archivo_url, FILTER_VALIDATE_URL)) {
            $scheme = parse_url($documento->archivo_url, PHP_URL_SCHEME);
            abort_unless(in_array(strtolower($scheme), ['http', 'https'], true), 404);
            return redirect()->away($documento->archivo_url);
        }
        abort_unless(Storage::disk('local')->exists($documento->archivo_url), 404);

        $extension = pathinfo($documento->archivo_url, PATHINFO_EXTENSION);
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', $documento->nombre_documento);
        if ($extension) $filename .= '.' . $extension;

        return Storage::disk('local')->download($documento->archivo_url, $filename);
    }

    public function actualizarProceso(Request $request, $id)
    {
        $data = $request->validate(['accion' => 'required|in:iniciar,finalizar']);
        $solicitud = SolicitudPostulacion::with('estatus')->findOrFail($id);
        abort_unless($solicitud->estatus->contexto === 'postulacion', 409);

        if ($data['accion'] === 'iniciar') {
            abort_unless($solicitud->estatus->nombre === 'Match - Gestión Escolar', 409, 'El proceso solo puede iniciarse después del match escolar.');
            $estatus = Estatus::where('nombre', 'En Curso')->where('contexto', 'postulacion')->firstOrFail();
            $solicitud->update(['estatus_id' => $estatus->id, 'fecha_inicio' => now()->toDateString()]);
            return back()->with('success', 'El proceso de vinculación se marcó como iniciado.');
        }

        abort_unless($solicitud->estatus->nombre === 'En Curso', 409, 'Solo se puede finalizar un proceso que está en curso.');
        $estatus = Estatus::where('nombre', 'Finalizado')->where('contexto', 'postulacion')->firstOrFail();
        $solicitud->update(['estatus_id' => $estatus->id, 'fecha_fin' => now()->toDateString()]);

        return back()->with('success', 'El proceso de vinculación se marcó como finalizado.');
    }
}
