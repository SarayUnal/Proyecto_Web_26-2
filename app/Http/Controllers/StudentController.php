<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Mostrar todos los estudiantes
    public function index()
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }

    // Mostrar el formulario para registrar un estudiante
    public function create()
    {
        $users = User::all();

        return view('students.create', compact('users'));
    }

    // Guardar un estudiante nuevo
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:users,id',
            'nombre' => 'required|string|max:255',
            'documento' => 'required|string|max:30|unique:students,documento',
            'primer_apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date',
            'sexo' => 'nullable|string|max:255',
            'genero' => 'nullable|string|max:255',
            'correo' => 'required|email|max:255',
            'login' => 'required|string|max:255',
            'acceso' => 'nullable|string|max:255',
            'subacceso' => 'nullable|string|max:255',
            'estado' => 'required|string|max:255',
            'estrato' => 'nullable|integer',
            'PBM' => 'nullable|numeric',
            'matriculas' => 'nullable|integer',
            'tipo_colegio' => 'nullable|string|max:255',
            'ano_terminacion_colegio' => 'nullable|integer',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }

    // Mostrar el formulario para modificar un estudiante
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        $users = User::all();

        return view('students.edit', compact('student', 'users'));
    }

    // Actualizar los datos de un estudiante
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'id_usuario' => 'required|exists:users,id',
            'nombre' => 'required|string|max:255',

            // Ignora el documento del estudiante que se está editando
            'documento' => 'required|string|max:30|unique:students,documento,' . $student->id,

            'primer_apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'nullable|date',
            'sexo' => 'nullable|string|max:255',
            'genero' => 'nullable|string|max:255',
            'correo' => 'required|email|max:255',
            'login' => 'required|string|max:255',
            'acceso' => 'nullable|string|max:255',
            'subacceso' => 'nullable|string|max:255',
            'estado' => 'required|string|max:255',
            'estrato' => 'nullable|integer',
            'PBM' => 'nullable|numeric',
            'matriculas' => 'nullable|integer',
            'tipo_colegio' => 'nullable|string|max:255',
            'ano_terminacion_colegio' => 'nullable|integer',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }
}
