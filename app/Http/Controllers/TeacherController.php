<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    // Mostrar todos los profesores
    public function index()
    {
        $teachers = Teacher::all();

        return view('teachers.index', compact('teachers'));
    }

    // Mostrar el formulario para crear un profesor
    public function create()
    {
        $users = User::all();
        $roles = Role::all();

        return view('teachers.create', compact('users', 'roles'));
    }

    // Guardar un nuevo profesor
    public function store(Request $request)
    {
        // Crear el usuario
        $user = new User;

        $user->id_rol = $request->id_rol;
        $user->email = $request->email;

        // Encriptar la contraseña antes de guardarla
        $user->password = Hash::make($request->password);

        $user->save();

        // Crear el profesor y relacionarlo con el usuario
        $teacher = new Teacher;

        $teacher->id_user = $user->id;
        $teacher->first_name = $request->first_name;
        $teacher->last_name = $request->last_name;
        $teacher->second_name = $request->second_name;

        $teacher->save();

        return redirect()->route('teachers.index');
    }

    // Mostrar un profesor específico
    public function show(string $id)
    {
        $teacher = Teacher::find($id);

        return view('teachers.show', compact('teacher'));
    }

    // Mostrar el formulario para editar un profesor
    public function edit(string $id)
    {
        $teacher = Teacher::find($id);
        $users = User::all();
        $roles = Role::all();

        return view('teachers.edit', compact('teacher', 'users', 'roles'));
    }

    // Actualizar los datos de un profesor
    public function update(Request $request, string $id)
    {
        $teacher = Teacher::find($id);

        // Actualizar los datos del profesor
        $teacher->first_name = $request->first_name;
        $teacher->last_name = $request->last_name;
        $teacher->second_name = $request->second_name;

        $teacher->save();

        return redirect()->route('teachers.index');
    }

    // Eliminar un profesor
    public function destroy(string $id)
    {
        $teacher = Teacher::find($id);

        $teacher->delete();

        return redirect()->route('teachers.index');
    }
}
