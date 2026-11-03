<?php

namespace App\Http\Controllers;

use App\Models\Thesis;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ThesisController extends Controller
{
    // Mostrar todos los trabajos de grado
    public function index()
    {
        $theses = Thesis::with(['student', 'director', 'coDirector'])->get();

        return view('thesis.index', compact('theses'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $students = Student::all();
        $teachers = Teacher::all();

        return view('thesis.create', compact('students', 'teachers'));
    }

    // Guardar un trabajo de grado
    public function store(Request $request)
    {
        $thesis = new Thesis();

        $thesis->student_id = $request->student_id;
        $thesis->director_id = $request->director_id;
        $thesis->co_director_id = $request->co_director_id;
        $thesis->modalidad = $request->modalidad;
        $thesis->titulo = $request->titulo;
        $thesis->fecha_aprobacion = $request->fecha_aprobacion;
        $thesis->estado = $request->estado;
        $thesis->periodo = $request->periodo;
        $thesis->repositorio = $request->repositorio;
        $thesis->posgrado = $request->posgrado;
        $thesis->periodo_admision = $request->periodo_admision;
        $thesis->creditos_cursados = $request->creditos_cursados;

        $thesis->save();

        return redirect()->route('thesis.index');
    }

    // Mostrar un trabajo de grado específico
    public function show(string $id)
    {
        $thesis = Thesis::with(['student', 'director', 'coDirector'])->find($id);

        return view('thesis.show', compact('thesis'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $thesis = Thesis::find($id);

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
    $thesis = Thesis::find($id);

    $thesis->student_id = $request->student_id;
    $thesis->director_id = $request->director_id;
    $thesis->co_director_id = $request->co_director_id;
    $thesis->modalidad = $request->modalidad;
    $thesis->titulo = $request->titulo;
    $thesis->fecha_aprobacion = $request->fecha_aprobacion;
    $thesis->estado = $request->estado;
    $thesis->periodo = $request->periodo;
    $thesis->repositorio = $request->repositorio;
    $thesis->posgrado = $request->posgrado;
    $thesis->periodo_admision = $request->periodo_admision;
    $thesis->creditos_cursados = $request->creditos_cursados;

    $thesis->save();

    return redirect()->route('thesis.index');
}

    // Eliminar un trabajo de grado
    public function destroy(string $id)
    {
        $thesis = Thesis::find($id);

        $thesis->delete();

        return redirect()->route('thesis.index');
    }
}
