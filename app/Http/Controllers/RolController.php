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
         $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre',
        ]);

        $rol = new Role();
        $rol->nombre = $request->nombre;
        $rol->save();

        return redirect()->route('roles.index')
            ->with('success', 'Rol guardado correctamente.');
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

        $rol->update($request->only('nombre'));

        return redirect()
            ->route('roles.index')
            ->with('mensaje', 'Rol actualizado correctamente');
    }


    public function destroy($id)
    {
        $rol = Role::findOrFail($id);

     if ($rol->users()->exists()) {
        return redirect()->route('roles.index')
            ->with('error', 'No se puede eliminar este rol porque tiene usuarios asociados.');
    }

    $rol->delete();

    return redirect()->route('roles.index')
        ->with('success', 'Rol eliminado correctamente.');
    }
}

