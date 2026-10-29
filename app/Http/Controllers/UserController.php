<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_rol' => 'required|exists:roles,id',
            'descripcion' => 'required|string|max:255',
        ]);

        $user = new User();
        $user->id_rol = $request->id_rol;
        $user->descripcion = $request->descripcion;
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function show(User $user)
    {
        $user->load('role');

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'id_rol' => 'required|exists:roles,id',
            'descripcion' => 'required|string|max:255',
        ]);

        $user->id_rol = $request->id_rol;
        $user->descripcion = $request->descripcion;
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
