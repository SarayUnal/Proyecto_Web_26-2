<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    // Mostrar todos los profesores
    public function index()
    {
        $teachers = Teacher::with('user')->get();

        return view('teachers.index', compact('teachers'));
    }

    // Mostrar el formulario para crear un profesor
    public function create()
    {
        $roles = Role::all();

        return view('teachers.create', compact('roles'));
    }

    // Guardar un nuevo profesor
    public function store(Request $request)
{
    $request->validate([
        'login' => 'required|string|max:255|unique:users,login',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:8',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'second_name' => 'nullable|string|max:255',
    ]);

    DB::transaction(function () use ($request) {

        // Buscar el rol Profesor
        $role = Role::where('nombre', 'Profesor')->firstOrFail();

        // Crear el usuario
        $user = new User;

        $user->id_rol = $role->id;
        $user->login = $request->login;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $user->save();

        // Crear el profesor
        $teacher = new Teacher;

        $teacher->id_user = $user->id;;
        $teacher->first_name = $request->first_name;
        $teacher->last_name = $request->last_name;
        $teacher->second_name = $request->second_name;

        $teacher->save();
    });

    return redirect()->route('teachers.index')
        ->with('success', 'Profesor registrado correctamente.');
}
    // Mostrar un profesor específico
    public function show(string $id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);

        return view('teachers.show', compact('teacher'));
    }

    // Mostrar el formulario para editar un profesor
    public function edit(string $id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);

        return view('teachers.edit', compact('teacher'));
    }

    // Actualizar los datos de un profesor
    public function update(Request $request, string $id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);

        $request->validate([
            'email' => 'required|email|max:255|unique:users,email,' . $teacher->user->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'second_name' => 'nullable|string|max:255',
        ]);

        // Actualizar los datos del profesor
        $teacher->first_name = $request->first_name;
        $teacher->last_name = $request->last_name;
        $teacher->second_name = $request->second_name;

        $teacher->save();

        // Actualizar el correo del usuario asociado
        $teacher->user->email = $request->email;
        $teacher->user->save();

        return redirect()->route('teachers.index')
            ->with('success', 'Profesor actualizado correctamente.');
    }

    // Eliminar un profesor
    public function destroy(string $id)
    {
        $teacher = Teacher::findOrFail($id);

        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Profesor eliminado correctamente.');
    }
}
