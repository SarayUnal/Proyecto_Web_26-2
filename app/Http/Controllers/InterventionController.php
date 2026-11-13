<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    // Mostrar todas las intervenciones
    public function index()
    {
        $interventions = Intervention::with(['student', 'teacher'])->get();

        return view('interventions.index', compact('interventions'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $students = Student::all();
        $teachers = Teacher::all();

        return view('interventions.create', compact('students', 'teachers'));
    }

    // Guardar una intervención
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'fecha' => 'required|date',
            'observacion_profesor' => 'nullable|string|max:5000',
            'observacion_estudiante' => 'nullable|string|max:5000',
        ], [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'teacher_id.required' => 'Debes seleccionar el profesor que registra la intervención.',
            'teacher_id.exists' => 'El profesor seleccionado no existe.',

            'fecha.required' => 'La fecha de la intervención es obligatoria.',
            'fecha.date' => 'Debes ingresar una fecha válida.',

            'observacion_profesor.string' => 'La observación del profesor debe ser texto.',
            'observacion_profesor.max' => 'La observación del profesor no puede superar los 5000 caracteres.',

            'observacion_estudiante.string' => 'La observación del estudiante debe ser texto.',
            'observacion_estudiante.max' => 'La observación del estudiante no puede superar los 5000 caracteres.',
        ]);

        Intervention::create($validated);

        return redirect()->route('interventions.index')
            ->with('success', 'Intervención registrada correctamente.');
    }

    // Mostrar una intervención específica
    public function show(string $id)
    {
        $intervention = Intervention::with(['student', 'teacher'])
            ->findOrFail($id);

        return view('interventions.show', compact('intervention'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $intervention = Intervention::findOrFail($id);

        $students = Student::all();
        $teachers = Teacher::all();

        return view('interventions.edit', compact(
            'intervention',
            'students',
            'teachers'
        ));
    }

    // Actualizar una intervención
    public function update(Request $request, string $id)
    {
        $intervention = Intervention::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'fecha' => 'required|date',
            'observacion_profesor' => 'nullable|string|max:5000',
            'observacion_estudiante' => 'nullable|string|max:5000',
        ], [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'teacher_id.required' => 'Debes seleccionar el profesor que registra la intervención.',
            'teacher_id.exists' => 'El profesor seleccionado no existe.',

            'fecha.required' => 'La fecha de la intervención es obligatoria.',
            'fecha.date' => 'Debes ingresar una fecha válida.',

            'observacion_profesor.string' => 'La observación del profesor debe ser texto.',
            'observacion_profesor.max' => 'La observación del profesor no puede superar los 5000 caracteres.',

            'observacion_estudiante.string' => 'La observación del estudiante debe ser texto.',
            'observacion_estudiante.max' => 'La observación del estudiante no puede superar los 5000 caracteres.',
        ]);

        $intervention->update($validated);

        return redirect()->route('interventions.index')
            ->with('success', 'Intervención actualizada correctamente.');
    }

    // Eliminar una intervención
    public function destroy(string $id)
    {
        $intervention = Intervention::findOrFail($id);

        $intervention->delete();

        return redirect()->route('interventions.index')
            ->with('success', 'Intervención eliminada correctamente.');
    }
}
