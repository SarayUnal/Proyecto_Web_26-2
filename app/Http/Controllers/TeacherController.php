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
    public function __construct()
{
    $this->middleware('auth');

    $this->middleware(function ($request, $next) {
        $usuario = auth()->user();

        if (!$usuario->role || $usuario->role->nombre != 'Dirección') {
            abort(403, 'No tienes permisos para gestionar los profesores.');
        }

        return $next($request);
    });
}
    // Mostrar todos los profesores
    public function index()
    {
        $teachers = Teacher::with('user')->get();

        return view('teachers.index', compact('teachers'));
    }

    // Mostrar formulario para crear profesor
    public function create()
    {
        return view('teachers.create');
    }

    // Guardar un nuevo profesor
    public function store(Request $request)
    {
        // Validar los datos recibidos del formulario
        $request->validate([
            'login' => 'required|string|max:255|unique:users,login',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',

            'first_name' => 'required|string|min:2|max:255',
            'last_name' => 'required|string|min:2|max:255',
            'second_name' => 'nullable|string|max:255',

        ], [
            'login.required' => 'El login es obligatorio.',
            'login.string' => 'El login debe ser un texto válido.',
            'login.max' => 'El login no puede superar los 255 caracteres.',
            'login.unique' => 'Este login ya se encuentra registrado.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'email.max' => 'El correo no puede superar los 255 caracteres.',
            'email.unique' => 'Este correo electrónico ya se encuentra registrado.',

            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser un texto válido.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',

            'first_name.required' => 'El primer nombre es obligatorio.',
            'first_name.string' => 'El primer nombre debe ser un texto válido.',
            'first_name.min' => 'El primer nombre debe tener mínimo 2 caracteres.',
            'first_name.max' => 'El primer nombre no puede superar los 255 caracteres.',

            'last_name.required' => 'El primer apellido es obligatorio.',
            'last_name.string' => 'El primer apellido debe ser un texto válido.',
            'last_name.min' => 'El primer apellido debe tener mínimo 2 caracteres.',
            'last_name.max' => 'El primer apellido no puede superar los 255 caracteres.',

            'second_name.string' => 'El segundo nombre debe ser un texto válido.',
            'second_name.max' => 'El segundo nombre no puede superar los 255 caracteres.',
        ]);

        // Crear el usuario y el profesor dentro de una transacción
        DB::transaction(function () use ($request) {

            // Buscar el rol Profesor
            $role = Role::where('nombre', 'Profesor')->firstOrFail();

            // Crear el usuario
            $user = new User();

            $user->id_rol = $role->id;
            $user->login = $request->login;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);

            $user->save();

            // Crear el profesor asociado al usuario
            $teacher = new Teacher();

            $teacher->id_usuario = $user->id;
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

    // Mostrar formulario para editar profesor
    public function edit(string $id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);

        return view('teachers.edit', compact('teacher'));
    }

    // Actualizar datos del profesor
    public function update(Request $request, string $id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);

        // Validar los datos recibidos
        $request->validate([
            'email' => 'required|email|max:255|unique:users,email,' . $teacher->user->id,

            'first_name' => 'required|string|min:2|max:255',
            'last_name' => 'required|string|min:2|max:255',
            'second_name' => 'nullable|string|max:255',

        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'email.max' => 'El correo no puede superar los 255 caracteres.',
            'email.unique' => 'Este correo electrónico ya se encuentra registrado.',

            'first_name.required' => 'El primer nombre es obligatorio.',
            'first_name.string' => 'El primer nombre debe ser un texto válido.',
            'first_name.min' => 'El primer nombre debe tener mínimo 2 caracteres.',
            'first_name.max' => 'El primer nombre no puede superar los 255 caracteres.',

            'last_name.required' => 'El primer apellido es obligatorio.',
            'last_name.string' => 'El primer apellido debe ser un texto válido.',
            'last_name.min' => 'El primer apellido debe tener mínimo 2 caracteres.',
            'last_name.max' => 'El primer apellido no puede superar los 255 caracteres.',

            'second_name.string' => 'El segundo nombre debe ser un texto válido.',
            'second_name.max' => 'El segundo nombre no puede superar los 255 caracteres.',
        ]);

        // Actualizar los datos personales del profesor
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
