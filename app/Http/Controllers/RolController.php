<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RolController extends Controller
{
public function __construct()
{
    // Verificar que el usuario haya iniciado sesión
    $this->middleware('auth');

    // Verificar que el usuario tenga el rol Dirección
    $this->middleware(function ($request, $next) {

        $usuario = auth()->user();

        if (!$usuario->role || $usuario->role->nombre != 'Dirección') {
            abort(403, 'No tienes permisos para gestionar los roles del sistema.');
        }

        return $next($request);
    });
}

    // Mostrar todos los roles
    public function index()
    {
        $roles = Role::all();

        return view('roles.index', compact('roles'));
    }

    // Mostrar formulario para registrar un rol
    public function create()
    {
        return view('roles.create');
    }

    // Guardar un nuevo rol
    public function store(Request $request)
    {
        // Validar el nombre del rol
        $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre',
        ], [
            'nombre.required' => 'El nombre del rol es obligatorio.',
            'nombre.string' => 'El nombre del rol debe ser un texto válido.',
            'nombre.max' => 'El nombre del rol no puede superar los 255 caracteres.',
            'nombre.unique' => 'Este rol ya se encuentra registrado.',
        ]);

        // Crear y guardar un rol
        $rol = new Role();

        $rol->nombre = $request->nombre;

        $rol->save();

        return redirect()->route('roles.index')
            ->with('success', 'Rol guardado correctamente.');
    }

    // Mostrar un rol específico
    public function show($id)
    {
        $rol = Role::findOrFail($id);

        return view('roles.show', compact('rol'));
    }

    // Mostrar formulario para editar un rol
    public function edit($id)
    {
        $rol = Role::findOrFail($id);

        return view('roles.edit', compact('rol'));
    }

    // Actualizar un rol
    public function update(Request $request, $id)
    {
        $rol = Role::findOrFail($id);

        // Validar el nombre, permitiendo conservar el actual
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'nombre')->ignore($rol->id),
            ],
        ], [
            'nombre.required' => 'El nombre del rol es obligatorio.',
            'nombre.string' => 'El nombre del rol debe ser un texto válido.',
            'nombre.max' => 'El nombre del rol no puede superar los 255 caracteres.',
            'nombre.unique' => 'Este rol ya se encuentra registrado.',
        ]);

        // Actualizar el nombre del rol
        $rol->nombre = $request->nombre;

        $rol->save();

        return redirect()->route('roles.index')
            ->with('success', 'Rol actualizado correctamente.');
    }

    // Eliminar un rol
    public function destroy($id)
    {
        $rol = Role::findOrFail($id);

        // Comprobar si el rol tiene usuarios asociados
        if ($rol->users()->exists()) {
            return redirect()->route('roles.index')
                ->with('error', 'No se puede eliminar este rol porque tiene usuarios asociados.');
        }

        // Eliminar el rol si no tiene usuarios
        $rol->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Rol eliminado correctamente.');
    }
}
