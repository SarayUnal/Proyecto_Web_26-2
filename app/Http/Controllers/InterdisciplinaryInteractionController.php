<?php

namespace App\Http\Controllers;

use App\Models\InterdisciplinaryInteraction;
use Illuminate\Http\Request;

class InterdisciplinaryInteractionController extends Controller
{
    // Mostrar los registros
    public function index()
    {
        $interactions = InterdisciplinaryInteraction::all();

        return view('interdisciplinary_interactions.index', compact('interactions'));
    }

    // Mostrar formulario para crear
    public function create()
    {
        return view('interdisciplinary_interactions.create');
    }

    // Guardar un nuevo registro
    public function store(Request $request)
    {
        $request->validate([
            'tipo_seccion' => 'required|string|max:50',
            'tipo' => 'nullable|string|max:100',
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:2000',
            'alcance' => 'nullable|string|max:100',
            'institucion' => 'nullable|string|max:255',
            'objeto' => 'nullable|string|max:2000',
            'convenio_apoyo' => 'nullable|string|max:255',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'docente_relacionado' => 'nullable|string|max:255',
            'participacion' => 'nullable|string|max:100',
            'modalidad' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:255',
        ], [
            'fecha_fin.after_or_equal' => 'La fecha de finalización debe ser igual o posterior a la fecha de inicio.',
        ]);

        $interaction = new InterdisciplinaryInteraction();

        // Asociación temporal con el estudiante de ID 1
        $interaction->student_id = 1;

        $interaction->tipo_seccion = $request->tipo_seccion;
        $interaction->tipo = $request->tipo;
        $interaction->nombre = $request->nombre;
        $interaction->descripcion = $request->descripcion;
        $interaction->alcance = $request->alcance;
        $interaction->institucion = $request->institucion;
        $interaction->objeto = $request->objeto;
        $interaction->convenio_apoyo = $request->convenio_apoyo;
        $interaction->fecha_inicio = $request->fecha_inicio;
        $interaction->fecha_fin = $request->fecha_fin;
        $interaction->docente_relacionado = $request->docente_relacionado;
        $interaction->participacion = $request->participacion;
        $interaction->modalidad = $request->modalidad;
        $interaction->ciudad = $request->ciudad;

        $interaction->save();

        return redirect()->route('interdisciplinary-interactions.index')
            ->with('success', 'Información guardada correctamente.');
    }

    // Consultar un registro
    public function show($id)
    {
        $interaction = InterdisciplinaryInteraction::findOrFail($id);

        return view('interdisciplinary_interactions.show', compact('interaction'));
    }

    // Mostrar formulario para editar
    public function edit($id)
    {
        $interaction = InterdisciplinaryInteraction::findOrFail($id);

        return view('interdisciplinary_interactions.edit', compact('interaction'));
    }

    // Actualizar un registro
    public function update(Request $request, $id)
    {
        $interaction = InterdisciplinaryInteraction::findOrFail($id);

        $request->validate([
            'tipo_seccion' => 'required|string|max:50',
            'tipo' => 'nullable|string|max:100',
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:2000',
            'alcance' => 'nullable|string|max:100',
            'institucion' => 'nullable|string|max:255',
            'objeto' => 'nullable|string|max:2000',
            'convenio_apoyo' => 'nullable|string|max:255',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'docente_relacionado' => 'nullable|string|max:255',
            'participacion' => 'nullable|string|max:100',
            'modalidad' => 'nullable|string|max:100',
            'ciudad' => 'nullable|string|max:255',
        ], [
            'fecha_fin.after_or_equal' => 'La fecha de finalización debe ser igual o posterior a la fecha de inicio.',
        ]);

        $interaction->tipo_seccion = $request->tipo_seccion;
        $interaction->tipo = $request->tipo;
        $interaction->nombre = $request->nombre;
        $interaction->descripcion = $request->descripcion;
        $interaction->alcance = $request->alcance;
        $interaction->institucion = $request->institucion;
        $interaction->objeto = $request->objeto;
        $interaction->convenio_apoyo = $request->convenio_apoyo;
        $interaction->fecha_inicio = $request->fecha_inicio;
        $interaction->fecha_fin = $request->fecha_fin;
        $interaction->docente_relacionado = $request->docente_relacionado;
        $interaction->participacion = $request->participacion;
        $interaction->modalidad = $request->modalidad;
        $interaction->ciudad = $request->ciudad;

        $interaction->save();

        return redirect()->route('interdisciplinary-interactions.index')
            ->with('success', 'Información actualizada correctamente.');
    }

    // Eliminar un registro
    public function destroy($id)
    {
        $interaction = InterdisciplinaryInteraction::findOrFail($id);

        $interaction->delete();

        return redirect()->back()
            ->with('success', 'Registro eliminado correctamente.');
    }
}
