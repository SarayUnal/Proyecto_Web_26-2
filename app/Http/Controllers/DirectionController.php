<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\User;
use Illuminate\Http\Request;

class DirectionController extends Controller
{
    public function __construct()
    {
        // Verificar que el usuario haya iniciado sesión
        $this->middleware('auth');

        // Permitir el acceso únicamente al rol Dirección
        $this->middleware(function ($request, $next) {

            $usuario = auth()->user();

            if (!$usuario->role || $usuario->role->nombre != 'Dirección') {
                abort(403, 'No tienes permisos para gestionar la información de Dirección.');
            }

            return $next($request);
        });
    }

    // Mostrar el registro de Dirección
    public function index()
    {
        $directions = Direction::with('user')->get();

        return view('directions.index', compact('directions'));
    }

    // Mostrar formulario para registrar Dirección
    public function create()
    {
        // Comprobar si ya existe un registro
        if (Direction::exists()) {
            return redirect()->route('directions.index')
                ->with('error', 'Ya existe un registro de Dirección. Puedes editarlo.');
        }

        // Buscar usuarios con rol Dirección que no estén asociados
        $users = User::whereHas('role', function ($query) {
            $query->where('nombre', 'Dirección');
        })
        ->whereDoesntHave('direction')
        ->get();

        return view('directions.create', compact('users'));
    }

    // Guardar un nuevo registro de Dirección
    public function store(Request $request)
    {
        // Evitar que se registre más de una Dirección
        if (Direction::exists()) {
            return redirect()->route('directions.index')
                ->with('error', 'Ya existe un registro de Dirección. No es posible crear otro.');
        }

        // Validar los campos del formulario
        $request->validate([
            'id_usuario' => 'required|exists:users,id',
            'nombre' => 'required|string|min:2|max:255',
            'correo' => 'required|email|max:255',
        ], [
            'id_usuario.required' => 'Debes seleccionar un usuario.',
            'id_usuario.exists' => 'El usuario seleccionado no existe.',

            'nombre.required' => 'El nombre de la Dirección es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.min' => 'El nombre debe tener mínimo 2 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',

            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Debes ingresar un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 255 caracteres.',
        ]);

        // Comprobar que el usuario seleccionado tenga el rol Dirección
        $usuarioValido = User::where('id', $request->id_usuario)
            ->whereHas('role', function ($query) {
                $query->where('nombre', 'Dirección');
            })
            ->exists();

        if (!$usuarioValido) {
            return back()->withInput()->withErrors([
                'id_usuario' => 'El usuario seleccionado no tiene el rol Dirección.'
            ]);
        }

        // Comprobar que el usuario no esté asociado a otra Dirección
        if (Direction::where('id_usuario', $request->id_usuario)->exists()) {
            return back()->withInput()->withErrors([
                'id_usuario' => 'Este usuario ya está asociado a un registro de Dirección.'
            ]);
        }

        // Crear el registro
        $direction = new Direction();
        $direction->id_usuario = $request->id_usuario;
        $direction->nombre = $request->nombre;
        $direction->correo = $request->correo;
        $direction->save();

        return redirect()->route('directions.index')
            ->with('success', 'Dirección registrada correctamente.');
    }

    // Mostrar información del registro
    public function show(Direction $direction)
    {
        $direction->load('user');

        return view('directions.show', compact('direction'));
    }

    // Mostrar formulario para editar el registro
    public function edit(Direction $direction)
    {
        // Buscar usuarios con rol Dirección
        // Se incluye el usuario asociado al registro actual
        $users = User::whereHas('role', function ($query) {
            $query->where('nombre', 'Dirección');
        })
        ->where(function ($query) use ($direction) {
            $query->whereDoesntHave('direction')
                ->orWhere('id', $direction->id_usuario);
        })
        ->get();

        return view('directions.edit', compact('direction', 'users'));
    }

    // Actualizar el registro existente
    public function update(Request $request, Direction $direction)
    {
        // Validar los campos
        $request->validate([
            'id_usuario' => 'required|exists:users,id',
            'nombre' => 'required|string|min:2|max:255',
            'correo' => 'required|email|max:255',
        ], [
            'id_usuario.required' => 'Debes seleccionar un usuario.',
            'id_usuario.exists' => 'El usuario seleccionado no existe.',

            'nombre.required' => 'El nombre de la Dirección es obligatorio.',
            'nombre.string' => 'El nombre debe ser un texto válido.',
            'nombre.min' => 'El nombre debe tener mínimo 2 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',

            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Debes ingresar un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 255 caracteres.',
        ]);

        // Comprobar que el usuario seleccionado tenga el rol Dirección
        $usuarioValido = User::where('id', $request->id_usuario)
            ->whereHas('role', function ($query) {
                $query->where('nombre', 'Dirección');
            })
            ->exists();

        if (!$usuarioValido) {
            return back()->withInput()->withErrors([
                'id_usuario' => 'El usuario seleccionado no tiene el rol Dirección.'
            ]);
        }

        // Comprobar que el usuario no esté asociado a otro registro
        $usuarioOcupado = Direction::where('id_usuario', $request->id_usuario)
            ->where('id', '!=', $direction->id)
            ->exists();

        if ($usuarioOcupado) {
            return back()->withInput()->withErrors([
                'id_usuario' => 'Este usuario ya está asociado a otro registro de Dirección.'
            ]);
        }

        // Actualizar los datos
        $direction->id_usuario = $request->id_usuario;
        $direction->nombre = $request->nombre;
        $direction->correo = $request->correo;
        $direction->save();

        return redirect()->route('directions.index')
            ->with('success', 'Dirección actualizada correctamente.');
    }

    // Eliminar el registro de Dirección
public function destroy(Direction $direction)
{
    return redirect()->route('directions.index')
        ->with('error', 'No está permitido eliminar el registro de Dirección. Puedes modificarlo desde la opción Editar.');
}
}
