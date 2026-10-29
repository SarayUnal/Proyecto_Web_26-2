<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\User;
use Illuminate\Http\Request;

class DirectionController extends Controller
{
    // Mostrar todas las direcciones
    public function index()
    {
        $directions = Direction::all();

        return view('directions.index', compact('directions'));
    }

    // Mostrar formulario para registrar
    public function create()
    {
        $users = User::all();

        return view('directions.create', compact('users'));
    }

    // Guardar una dirección
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required',
            'nombre' => 'required',
            'correo' => 'required|email',
        ]);

        $direction = new Direction();
        $direction->id_usuario = $request->id_usuario;
        $direction->nombre = $request->nombre;
        $direction->correo = $request->correo;
        $direction->save();

        return redirect()->route('directions.index');
    }

    // Mostrar una dirección
    public function show(Direction $direction)
    {
        return view('directions.show', compact('direction'));
    }

    // Mostrar formulario para editar
    public function edit(Direction $direction)
    {
        $users = User::all();

        return view('directions.edit', compact('direction', 'users'));
    }

    // Actualizar una dirección
    public function update(Request $request, Direction $direction)
    {
        $request->validate([
            'id_usuario' => 'required',
            'nombre' => 'required',
            'correo' => 'required|email',
        ]);

        $direction->id_usuario = $request->id_usuario;
        $direction->nombre = $request->nombre;
        $direction->correo = $request->correo;
        $direction->save();

        return redirect()->route('directions.index');
    }

    // Eliminar una dirección
    public function destroy(Direction $direction)
    {
        $direction->delete();

        return redirect()->route('directions.index');
    }
}
