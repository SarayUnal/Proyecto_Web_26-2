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

'tipo' => 'required|in:Carga mínima,Carga máxima,Homologación de asignaturas,Convalidación de asignaturas,Reingreso,Traslado,Doble Titulación,Cancelación de asignaturas,Cancelación de periodo académico',
            'descripcion' => 'required|string|min:3|max:5000',

            'soportes' => 'nullable|string|max:255',
        ], [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'tipo.required' => 'Debes seleccionar el tipo de solicitud.',
            'tipo.in' => 'El tipo de solicitud seleccionado no es válido.',

            'descripcion.required' => 'La descripción de la solicitud es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 3 caracteres.',
            'descripcion.max' => 'La descripción no puede superar los 5000 caracteres.',

            'soportes.max' => 'El campo de soportes no puede superar los 255 caracteres.',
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

            'tipo' => 'required|in:Carga mínima,Carga máxima,Homologación de asignaturas,Convalidación de asignaturas,Reingreso,Traslado,Doble Titulación,Cancelación de asignaturas,Cancelación de periodo académico',

            'descripcion' => 'required|string|min:3|max:5000',

            'soportes' => 'nullable|string|max:255',

            'decision' => 'nullable|string|max:5000',

            'acta' => 'nullable|string|max:255',

            'observaciones' => 'nullable|string|max:5000',
        ], [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'tipo.required' => 'Debes seleccionar el tipo de solicitud.',
            'tipo.in' => 'El tipo de solicitud seleccionado no es válido.',

            'descripcion.required' => 'La descripción de la solicitud es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 3 caracteres.',
            'descripcion.max' => 'La descripción no puede superar los 5000 caracteres.',

            'soportes.max' => 'El campo de soportes no puede superar los 255 caracteres.',

            'decision.max' => 'Las decisiones no pueden superar los 5000 caracteres.',

            'acta.max' => 'La referencia al acta no puede superar los 255 caracteres.',

            'observaciones.max' => 'Las observaciones no pueden superar los 5000 caracteres.',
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
