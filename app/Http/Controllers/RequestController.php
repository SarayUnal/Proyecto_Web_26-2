<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\Student;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    // Mostrar todas las solicitudes
    public function index()
    {
        $requests = RequestModel::with('student')->get();

        return view('requests.index', compact('requests'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $students = Student::all();

        return view('requests.create', compact('students'));
    }

    // Guardar una nueva solicitud
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tipo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'soportes' => 'nullable|string|max:255',
        ]);

        RequestModel::create($validated);

        return redirect()->route('requests.index')
            ->with('success', 'Solicitud registrada correctamente.');
    }

    // Mostrar una solicitud
    public function show(string $id)
    {
        $request = RequestModel::with('student')->findOrFail($id);

        return view('requests.show', compact('request'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $request = RequestModel::findOrFail($id);
        $students = Student::all();

        return view('requests.edit', compact('request', 'students'));
    }

    // Actualizar una solicitud
    public function update(Request $request, string $id)
    {
        $studentRequest = RequestModel::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tipo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'soportes' => 'nullable|string|max:255',
            'decision' => 'nullable|string',
            'acta' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        $studentRequest->update($validated);

        return redirect()->route('requests.index')
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    // Eliminar una solicitud
    public function destroy(string $id)
    {
        $request = RequestModel::findOrFail($id);

        $request->delete();

        return redirect()->route('requests.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }
}
