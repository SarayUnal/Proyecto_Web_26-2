<?php

namespace App\Http\Controllers;
use App\Models\Role;
use Illuminate\Http\Request;

class RolController extends Controller
{

    public function index()
    {
        $roles=Role::all();
        return view('roles.index',compact('roles'));
    }


    public function create()
    {
        return view('roles.create');
    }


    public function store(Request $request)
    {
            $datos = $request->validate([
            'nombre_rol' => 'required|string|max:100|unique:roles,nombre_rol',
            'descripcion' => 'nullable|string|max:255',
        ]);

        Role::create($datos);

        return redirect()->route('roles.index')
            ->with('success', 'Rol creado correctamente.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $rol = Role::findOrFail($id);

        return view('roles.edit', compact('rol'));
    }


    public function update(Request $request, $id)
    {
        $rol = Role::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre,' . $id
        ]);

        $rol->update($datos);

        return redirect()
            ->route('roles.index')
            ->with('mensaje', 'Rol actualizado correctamente');
    }


    public function destroy($id)
    {
        $rol = Role::findOrFail($id);

        if ($rol->users()->exists()) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'No puedes eliminar un rol que tenga usuarios asociados');
        }

        $rol->delete();

        return redirect()
            ->route('roles.index')
            ->with('mensaje', 'Rol eliminado correctamente');
    }
}

