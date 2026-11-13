<?php

namespace App\Http\Controllers;

use App\Models\Practice;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class PracticeController extends Controller
{
    // Mostrar todas las prácticas
    public function index()
    {
        $practices = Practice::with(['student', 'teacher'])->get();

        return view('practice.index', compact('practices'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $students = Student::all();
        $teachers = Teacher::all();

        return view('practice.create', compact('students', 'teachers'));
    }

    // Guardar una práctica
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'periodo' => 'required|string|max:50',
            'empresa' => 'required|string|min:2|max:255',
            'jefe_inmediato' => 'nullable|string|min:2|max:255',
            'actividades' => 'nullable|string|max:5000',
            'observaciones' => 'nullable|string|max:5000',
        ], [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'teacher_id.required' => 'Debes seleccionar un profesor asesor.',
            'teacher_id.exists' => 'El profesor asesor seleccionado no existe.',

            'periodo.required' => 'El período es obligatorio.',
            'periodo.max' => 'El período no puede superar los 50 caracteres.',

            'empresa.required' => 'El nombre de la empresa es obligatorio.',
            'empresa.min' => 'El nombre de la empresa debe tener al menos 2 caracteres.',
            'empresa.max' => 'El nombre de la empresa no puede superar los 255 caracteres.',

            'jefe_inmediato.min' => 'El nombre del jefe inmediato debe tener al menos 2 caracteres.',
            'jefe_inmediato.max' => 'El nombre del jefe inmediato no puede superar los 255 caracteres.',

            'actividades.max' => 'Las actividades no pueden superar los 5000 caracteres.',
            'observaciones.max' => 'Las observaciones no pueden superar los 5000 caracteres.',
        ]);

        Practice::create($validated);

        return redirect()->route('practice.index')
            ->with('success', 'Práctica empresarial registrada correctamente.');
    }

    // Mostrar una práctica específica
    public function show(string $id)
    {
        $practice = Practice::with(['student', 'teacher'])->findOrFail($id);

        return view('practice.show', compact('practice'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $practice = Practice::findOrFail($id);

        $students = Student::all();
        $teachers = Teacher::all();

        return view('practice.edit', compact('practice', 'students', 'teachers'));
    }

    // Actualizar una práctica
    public function update(Request $request, string $id)
    {
        $practice = Practice::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'periodo' => 'required|string|max:50',
            'empresa' => 'required|string|min:2|max:255',
            'jefe_inmediato' => 'nullable|string|min:2|max:255',
            'actividades' => 'nullable|string|max:5000',
            'observaciones' => 'nullable|string|max:5000',
        ], [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'teacher_id.required' => 'Debes seleccionar un profesor asesor.',
            'teacher_id.exists' => 'El profesor asesor seleccionado no existe.',

            'periodo.required' => 'El período es obligatorio.',
            'periodo.max' => 'El período no puede superar los 50 caracteres.',

            'empresa.required' => 'El nombre de la empresa es obligatorio.',
            'empresa.min' => 'El nombre de la empresa debe tener al menos 2 caracteres.',
            'empresa.max' => 'El nombre de la empresa no puede superar los 255 caracteres.',

            'jefe_inmediato.min' => 'El nombre del jefe inmediato debe tener al menos 2 caracteres.',
            'jefe_inmediato.max' => 'El nombre del jefe inmediato no puede superar los 255 caracteres.',

            'actividades.max' => 'Las actividades no pueden superar los 5000 caracteres.',
            'observaciones.max' => 'Las observaciones no pueden superar los 5000 caracteres.',
        ]);

        $practice->update($validated);

        return redirect()->route('practice.index')
            ->with('success', 'Práctica empresarial actualizada correctamente.');
    }

    // Eliminar una práctica
    public function destroy(string $id)
    {
        $practice = Practice::findOrFail($id);

        $practice->delete();

        return redirect()->route('practice.index')
            ->with('success', 'Práctica empresarial eliminada correctamente.');
    }
}
