<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware(function ($request, $next) {
            $usuario = auth()->user();

            if (!$usuario->role || $usuario->role->nombre != 'Dirección') {
                abort(403, 'No tienes permisos para gestionar los usuarios del sistema.');
            }

            return $next($request);
        });
    }

    // Mostrar todos los usuarios
    public function index()
    {
        $users = User::with('role')->get();

        return view('users.index', compact('users'));
    }

    // Mostrar formulario para registrar un usuario
    public function create()
    {
        $roles = Role::all();

        return view('users.create', compact('roles'));
    }

    // Guardar un nuevo usuario
    public function store(Request $request)
    {
        // Validar los datos recibidos del formulario
        $request->validate([
            'id_rol' => 'required|exists:roles,id',
            'login' => 'required|string|max:255|unique:users,login',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',

        ], [
            'id_rol.required' => 'Debe seleccionar un rol.',
            'id_rol.exists' => 'El rol seleccionado no es válido.',

            'login.required' => 'El login es obligatorio.',
            'login.string' => 'El login debe ser un texto válido.',
            'login.max' => 'El login no puede superar los 255 caracteres.',
            'login.unique' => 'Este login ya está registrado.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingrese un correo electrónico válido.',
            'email.max' => 'El correo electrónico no puede superar los 255 caracteres.',
            'email.unique' => 'Este correo electrónico ya está registrado.',

            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser un texto válido.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        // Crear el usuario
        $user = new User();

        $user->id_rol = $request->id_rol;
        $user->login = $request->login;
        $user->email = $request->email;

        // Encriptar la contraseña antes de guardarla
        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    // Mostrar un usuario específico
    public function show(User $user)
    {
        $user->load('role');

        return view('users.show', compact('user'));
    }

    // Mostrar formulario para editar un usuario
    public function edit(User $user)
    {
        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    // Actualizar un usuario

// Actualizar un usuario
public function update(Request $request, User $user)
{
    // Verificar si el usuario tiene un perfil asociado
    $tienePerfil = \App\Models\Student::where('id_usuario', $user->id)->exists()
        || \App\Models\Teacher::where('id_usuario', $user->id)->exists()
        || \App\Models\Direction::where('id_usuario', $user->id)->exists();

    // Si tiene un perfil, no permitir cambiar su rol
    if ($tienePerfil && $request->id_rol != $user->id_rol) {
        return back()->with('error', 'No se puede cambiar el rol de un usuario que tiene un perfil asociado.');
    }

    $request->validate([
        'id_rol' => 'required|exists:roles,id',
        'login' => [
            'required',
            'string',
            'max:255',
            Rule::unique('users', 'login')->ignore($user->id),
        ],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
    ], [
        'id_rol.required' => 'Debe seleccionar un rol.',
        'id_rol.exists' => 'El rol seleccionado no es válido.',
        'login.required' => 'El login es obligatorio.',
        'login.string' => 'El login debe ser un texto válido.',
        'login.max' => 'El login no puede superar los 255 caracteres.',
        'login.unique' => 'Este login ya está registrado.',
        'email.required' => 'El correo electrónico es obligatorio.',
        'email.email' => 'Ingrese un correo electrónico válido.',
        'email.max' => 'El correo electrónico no puede superar los 255 caracteres.',
        'email.unique' => 'Este correo electrónico ya está registrado.',
    ]);

    $user->id_rol = $request->id_rol;
    $user->login = $request->login;
    $user->email = $request->email;

    $user->save();

    return redirect()->route('users.index')
        ->with('success', 'Usuario actualizado correctamente.');
}

    // Eliminar un usuario

// Eliminar un usuario
public function destroy(User $user)
{
    // Evitar que Dirección elimine su propia cuenta
    if ($user->id == auth()->id()) {
        return redirect()->route('users.index')
            ->with('error', 'No puedes eliminar tu propio usuario.');
    }

    // Verificar si tiene un perfil asociado
    $tienePerfil = \App\Models\Student::where('id_usuario', $user->id)->exists()
        || \App\Models\Teacher::where('id_usuario', $user->id)->exists()
        || \App\Models\Direction::where('id_usuario', $user->id)->exists();

    if ($tienePerfil) {
        return redirect()->route('users.index')
            ->with('error', 'No se puede eliminar este usuario porque tiene un perfil asociado.');
    }

    $user->delete();

    return redirect()->route('users.index')
        ->with('success', 'Usuario eliminado correctamente.');
}

}
