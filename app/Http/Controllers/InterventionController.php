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
    $intervention = new Intervention();

    $intervention->student_id = $request->student_id;
    $intervention->teacher_id = $request->teacher_id;
    $intervention->fecha = $request->fecha;
    $intervention->observacion_profesor = $request->observacion_profesor;
$intervention->observacion_estudiante = $request->observacion_estudiante ?? '';

    $intervention->save();

    return redirect()->route('interventions.index');
}
    // Mostrar una intervención específica
    public function show(string $id)
    {
        $intervention = Intervention::with(['student', 'teacher'])->find($id);

        return view('interventions.show', compact('intervention'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $intervention = Intervention::find($id);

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
    $intervention = Intervention::find($id);

    $intervention->student_id = $request->student_id;
    $intervention->teacher_id = $request->teacher_id;
    $intervention->fecha = $request->fecha;
    $intervention->observacion_profesor = $request->observacion_profesor ?? '';
    $intervention->observacion_estudiante = $request->observacion_estudiante ?? '';

    $intervention->save();

    return redirect()->route('interventions.index');
}

    // Eliminar una intervención
    public function destroy(string $id)
    {
        $intervention = Intervention::find($id);

        $intervention->delete();

        return redirect()->route('interventions.index');
    }
}
