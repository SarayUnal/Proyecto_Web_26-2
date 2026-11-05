<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\Support;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    // Registrar un soporte para una solicitud
    public function store(Request $request, string $requestId)
    {
        $studentRequest = RequestModel::findOrFail($requestId);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_archivo' => 'required|string|max:100',
            'fecha_carga' => 'required|date',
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

        $studentRequest->supports()->detach($supportId);

        return redirect()->route('requests.show', $requestId)
            ->with('success', 'Soporte retirado de la solicitud correctamente.');
    }
}
