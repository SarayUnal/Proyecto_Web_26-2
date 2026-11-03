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
        $practice = new Practice();

        $practice->student_id = $request->student_id;
        $practice->teacher_id = $request->teacher_id;
        $practice->periodo = $request->periodo;
        $practice->empresa = $request->empresa;
        $practice->jefe_inmediato = $request->jefe_inmediato;
        $practice->actividades = $request->actividades;
        $practice->observaciones = $request->observaciones;

        $practice->save();

        return redirect()->route('practice.index');
    }

    // Mostrar una práctica específica
    public function show(string $id)
    {
        $practice = Practice::with(['student', 'teacher'])->find($id);

        return view('practice.show', compact('practice'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $practice = Practice::find($id);
        $students = Student::all();
        $teachers = Teacher::all();

        return view('practice.edit', compact('practice', 'students', 'teachers'));
    }

    // Actualizar una práctica
    public function update(Request $request, string $id)
    {
        $practice = Practice::find($id);

        $practice->student_id = $request->student_id;
        $practice->teacher_id = $request->teacher_id;
        $practice->periodo = $request->periodo;
        $practice->empresa = $request->empresa;
        $practice->jefe_inmediato = $request->jefe_inmediato;
        $practice->actividades = $request->actividades;
        $practice->observaciones = $request->observaciones;

        $practice->save();

        return redirect()->route('practice.index');
    }

    // Eliminar una práctica
    public function destroy(string $id)
    {
        $practice = Practice::find($id);

        $practice->delete();

        return redirect()->route('practice.index');
    }
}
