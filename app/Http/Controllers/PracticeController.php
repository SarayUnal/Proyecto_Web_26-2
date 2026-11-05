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
            'empresa' => 'required|string|max:255',
            'jefe_inmediato' => 'nullable|string|max:255',
            'actividades' => 'nullable|string',
            'observaciones' => 'nullable|string',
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
            'empresa' => 'required|string|max:255',
            'jefe_inmediato' => 'nullable|string|max:255',
            'actividades' => 'nullable|string',
            'observaciones' => 'nullable|string',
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
