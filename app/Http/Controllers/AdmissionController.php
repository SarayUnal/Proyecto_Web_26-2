<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Student;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    // Mostrar todos los perfiles de ingreso
    public function index()
    {
        $admission = Admission::with('student')->get();

        return view('admission.index', compact('admission'));
    }

    // Mostrar formulario para registrar un perfil
    public function create()
    {
        $students = Student::all();

        return view('admission.create', compact('students'));
    }

    // Guardar un perfil de ingreso
    public function store(Request $request)
    {
        Admission::create($request->all());

        return redirect()->route('admission.index');
    }

    // Mostrar un perfil específico
    public function show(string $id)
    {
        $admission = Admission::find($id);

        return view('admission.show', compact('admission'));
    }

    // Mostrar formulario para editar un perfil
    public function edit(string $id)
    {
        $admission = Admission::find($id);
        $students = Student::all();

        return view('admission.edit', compact('admission', 'students'));
    }

    // Actualizar un perfil de ingreso
    public function update(Request $request, string $id)
    {
        $admission = Admission::find($id);

        $admission->update($request->all());

        return redirect()->route('admission.index');
    }

    // Eliminar un perfil de ingreso
    public function destroy(string $id)
    {
        $admission = Admission::find($id);

        $admission->delete();

        return redirect()->route('admission.index');
    }
}
