<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\Support;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    // Verificar si el usuario puede gestionar la solicitud
    private function puedeGestionarSolicitud($studentRequest)
    {
        $usuario = auth()->user();
        $rol = $usuario->role->nombre ?? '';

        // Dirección puede gestionar cualquier solicitud
        if ($rol === 'Dirección') {
            return true;
        }

        // Estudiante solo puede gestionar sus propias solicitudes
        if ($rol === 'Estudiante') {
            return $studentRequest->student
                && $studentRequest->student->id_usuario == $usuario->id;
        }

        return false;
    }

    // Registrar un soporte para una solicitud
    public function store(Request $request, string $requestId)
    {
        $studentRequest = RequestModel::findOrFail($requestId);

        abort_unless($this->puedeGestionarSolicitud($studentRequest), 403);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_archivo' => 'required|string|max:100',
            'fecha_carga' => 'required|date',
        ], [
            'nombre.required' => 'El nombre del soporte es obligatorio.',
            'nombre.max' => 'El nombre del soporte no puede superar los 255 caracteres.',
            'tipo_archivo.required' => 'El tipo de archivo es obligatorio.',
            'tipo_archivo.max' => 'El tipo de archivo no puede superar los 100 caracteres.',
            'fecha_carga.required' => 'La fecha de carga es obligatoria.',
            'fecha_carga.date' => 'La fecha de carga no es válida.',
        ]);

        $support = Support::create($validated);

        $studentRequest->supports()->attach($support->id);

        return redirect()->route('requests.show', $requestId)
            ->with('success', 'Soporte registrado correctamente.');
    }

    // Quitar un soporte de una solicitud
    public function destroy(string $requestId, string $supportId)
    {
        $studentRequest = RequestModel::findOrFail($requestId);

        abort_unless($this->puedeGestionarSolicitud($studentRequest), 403);

        // Verificar que el soporte pertenezca a esta solicitud
        abort_unless(
            $studentRequest->supports()->where('supports.id', $supportId)->exists(),
            404
        );

        $studentRequest->supports()->detach($supportId);

        return redirect()->route('requests.show', $requestId)
            ->with('success', 'Soporte retirado de la solicitud correctamente.');
    }
}
