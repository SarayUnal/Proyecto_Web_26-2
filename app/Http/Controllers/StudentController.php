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
    $student = new Student();

    $student->id_usuario = $request->id_usuario;
    $student->documento = $request->documento;
    $student->nombre = $request->nombre;

    $student->primer_apellido = $request->primer_apellido;
    $student->segundo_apellido = $request->segundo_apellido;

    $student->apellidos = $request->primer_apellido . ' ' . $request->segundo_apellido;

    $student->fecha_nacimiento = $request->fecha_nacimiento;
    $student->sexo = $request->sexo;
    $student->genero = $request->genero;
    $student->correo = $request->correo;
    $student->login = $request->login;
    $student->acceso = $request->acceso;
    $student->subacceso = $request->subacceso;
    $student->estado = $request->estado;
    $student->estrato = $request->estrato;
    $student->PBM = $request->PBM;
    $student->matriculas = $request->matriculas;
    $student->tipo_colegio = $request->tipo_colegio;
    $student->ano_terminacion_colegio = $request->ano_terminacion_colegio;

    $student->save();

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
