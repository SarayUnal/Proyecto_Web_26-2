<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DirectionController extends Controller
{
    // Mostrar todas las direcciones
    public function index()
    {
        $directions = Direction::with('user')->get();

        return view('directions.index', compact('directions'));
    }

    // Mostrar formulario para registrar
    public function create()
    {
        $users = User::whereHas('role', function ($query) {
            $query->where('nombre', 'Dirección');
        })
        ->whereDoesntHave('direction')
        ->get();

        return view('directions.create', compact('users'));
    }

    // Guardar una dirección
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => [
                'required',
                'exists:users,id',
                Rule::unique('directions', 'id_usuario'),
            ],
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
        ]);

        $direction = new Direction();

        $direction->id_usuario = $request->id_usuario;
        $direction->nombre = $request->nombre;
        $direction->correo = $request->correo;

        $direction->save();

        return redirect()->route('directions.index')
            ->with('success', 'Dirección registrada correctamente.');
    }

    // Mostrar una dirección
    public function show(Direction $direction)
    {
        $direction->load('user');

        return view('directions.show', compact('direction'));
    }

    // Mostrar formulario para editar
    public function edit(Direction $direction)
    {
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

    // Actualizar una dirección
    public function update(Request $request, Direction $direction)
    {
        $request->validate([
            'id_usuario' => [
                'required',
                'exists:users,id',
                Rule::unique('directions', 'id_usuario')->ignore($direction->id),
            ],
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
        ]);

        $direction->id_usuario = $request->id_usuario;
        $direction->nombre = $request->nombre;
        $direction->correo = $request->correo;

        $direction->save();

        return redirect()->route('directions.index')
            ->with('success', 'Dirección actualizada correctamente.');
    }

    // Eliminar una dirección
    public function destroy(Direction $direction)
    {
        $direction->delete();

        return redirect()->route('directions.index')
            ->with('success', 'Dirección eliminada correctamente.');
    }
}
