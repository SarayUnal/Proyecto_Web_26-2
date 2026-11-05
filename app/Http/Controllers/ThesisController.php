<?php

namespace App\Http\Controllers;

use App\Models\Thesis;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ThesisController extends Controller
{
    // Mostrar los trabajos de grado
    public function index()
    {
        $theses = Thesis::with([
            'student',
            'director',
            'coDirector'
        ])->get();

        return view('thesis.index', compact('theses'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $students = Student::all();
        $teachers = Teacher::all();

        return view('thesis.create', compact(
            'students',
            'teachers'
        ));
    }

    // Guardar un trabajo de grado
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'director_id' => 'nullable|exists:teachers,id',
            'co_director_id' => 'nullable|exists:teachers,id',
            'modalidad' => 'required|string|max:255',
            'titulo' => 'nullable|string|max:255',
            'fecha_aprobacion' => 'nullable|date',
            'estado' => 'nullable|string|max:255',
            'periodo' => 'nullable|string|max:255',
            'repositorio' => 'nullable|url|max:2000',
            'posgrado' => 'nullable|string|max:255',
            'periodo_admision' => 'nullable|string|max:255',
            'creditos_cursados' => 'nullable|integer|min:0',
        ]);

        Thesis::create($validated);

        return redirect()->route('thesis.index')
            ->with('success', 'Trabajo de grado registrado correctamente.');
    }

    // Mostrar un trabajo de grado específico
    public function show(string $id)
    {
        $thesis = Thesis::with([
            'student',
            'director',
            'coDirector'
        ])->findOrFail($id);

        return view('thesis.show', compact('thesis'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $thesis = Thesis::findOrFail($id);

        $students = Student::all();
        $teachers = Teacher::all();

        return view('thesis.edit', compact(
            'thesis',
            'students',
            'teachers'
        ));
    }

    // Actualizar un trabajo de grado
    public function update(Request $request, string $id)
    {
        $thesis = Thesis::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'director_id' => 'nullable|exists:teachers,id',
            'co_director_id' => 'nullable|exists:teachers,id',
            'modalidad' => 'required|string|max:255',
            'titulo' => 'nullable|string|max:255',
            'fecha_aprobacion' => 'nullable|date',
            'estado' => 'nullable|string|max:255',
            'periodo' => 'nullable|string|max:255',
            'repositorio' => 'nullable|url|max:2000',
            'posgrado' => 'nullable|string|max:255',
            'periodo_admision' => 'nullable|string|max:255',
            'creditos_cursados' => 'nullable|integer|min:0',
        ]);

        $thesis->update($validated);

        return redirect()->route('thesis.index')
            ->with('success', 'Trabajo de grado actualizado correctamente.');
    }

    // Eliminar un trabajo de grado
    public function destroy(string $id)
    {
        $thesis = Thesis::findOrFail($id);

        $thesis->delete();

        return redirect()->route('thesis.index')
            ->with('success', 'Trabajo de grado eliminado correctamente.');
    }
}
