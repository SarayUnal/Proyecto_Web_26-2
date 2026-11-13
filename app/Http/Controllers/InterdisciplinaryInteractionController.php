<?php

namespace App\Http\Controllers;

use App\Models\InterdisciplinaryInteraction;
use Illuminate\Http\Request;

class InterdisciplinaryInteractionController extends Controller
{
    public function index()
    {
        $interactions = InterdisciplinaryInteraction::with('student')->get();

        return view('interdisciplinary_interactions.index', compact('interactions'));
    }

    public function create()
    {
        return view('interdisciplinary_interactions.create');
    }

    // Validaciones según la sección seleccionada
    private function validarInteraccion(Request $request)
    {
        $reglas = [
            'tipo_seccion' => 'required|in:internships,research,sports_culture,events,publications,affiliations',
        ];

        switch ($request->tipo_seccion) {

            case 'internships':
                $reglas = array_merge($reglas, [
                    'alcance' => 'required|in:Nacional,Internacional,SUMA',
                    'institucion' => 'required|string|min:2|max:255',
                    'objeto' => 'required|string|min:3|max:2000',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                    'convenio_apoyo' => 'nullable|string|max:255',
                ]);
                break;

            case 'research':
                $reglas = array_merge($reglas, [
                    'tipo' => 'required|in:Grupo de Investigación,Semillero,Proyecto de Investigación,Proyecto de Extensión',
                    'nombre' => 'required|string|min:3|max:255',
                    'descripcion' => 'required|string|min:3|max:2000',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                    'docente_relacionado' => 'nullable|string|max:255',
                ]);
                break;

            case 'sports_culture':
                $reglas = array_merge($reglas, [
                    'tipo' => 'required|in:Grupo deportivo,Grupo cultural',
                    'nombre' => 'required|string|min:3|max:255',
                    'descripcion' => 'nullable|string|max:2000',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                    'participacion' => 'required|in:Interno,Externo',
                ]);
                break;

            case 'events':
                $reglas = array_merge($reglas, [
                    'modalidad' => 'required|in:Organizador,Ponente,Asistente',
                    'nombre' => 'required|string|min:3|max:255',
                    'ciudad' => 'required|string|min:2|max:255',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                ]);
                break;

            case 'publications':
                $reglas = array_merge($reglas, [
                    'tipo' => 'required|in:Publicación,Certificación',
                    'descripcion' => 'required|string|min:3|max:2000',
                ]);
                break;

            case 'affiliations':
                $reglas = array_merge($reglas, [
                    'tipo' => 'required|in:Estudiante Auxiliar,Becario,Monitor,Otro',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                ]);
                break;
        }

        $mensajes = [
            'tipo_seccion.required' => 'Debes seleccionar una sección.',
            'tipo_seccion.in' => 'La sección seleccionada no es válida.',
            'tipo.required' => 'Debes seleccionar un tipo.',
            'tipo.in' => 'El tipo seleccionado no es válido.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.min' => 'La descripción debe tener al menos 3 caracteres.',
            'descripcion.max' => 'La descripción no puede superar los 2000 caracteres.',
            'alcance.required' => 'Debes seleccionar el alcance.',
            'alcance.in' => 'El alcance seleccionado no es válido.',
            'institucion.required' => 'La institución o entidad es obligatoria.',
            'institucion.min' => 'La institución debe tener al menos 2 caracteres.',
            'institucion.max' => 'La institución no puede superar los 255 caracteres.',
            'objeto.required' => 'El objeto es obligatorio.',
            'objeto.min' => 'El objeto debe tener al menos 3 caracteres.',
            'objeto.max' => 'El objeto no puede superar los 2000 caracteres.',
            'convenio_apoyo.max' => 'El convenio o apoyo no puede superar los 255 caracteres.',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date' => 'La fecha de inicio no es válida.',
            'fecha_fin.required' => 'La fecha de finalización es obligatoria.',
            'fecha_fin.date' => 'La fecha de finalización no es válida.',
            'fecha_fin.after_or_equal' => 'La fecha de finalización debe ser igual o posterior a la fecha de inicio.',
            'docente_relacionado.max' => 'El nombre del docente no puede superar los 255 caracteres.',
            'participacion.required' => 'Debes seleccionar si la participación es interna o externa.',
            'participacion.in' => 'La participación seleccionada no es válida.',
            'modalidad.required' => 'Debes seleccionar la modalidad de participación.',
            'modalidad.in' => 'La modalidad seleccionada no es válida.',
            'ciudad.required' => 'La ciudad es obligatoria.',
            'ciudad.min' => 'La ciudad debe tener al menos 2 caracteres.',
            'ciudad.max' => 'La ciudad no puede superar los 255 caracteres.',
        ];

        return $request->validate($reglas, $mensajes);
    }

    public function store(Request $request)
    {
        $validated = $this->validarInteraccion($request);

        // Asociación temporal con el estudiante de ID 1.
        // Cuando se implemente el login, se utilizará el estudiante autenticado.
        $validated['student_id'] = 1;

        InterdisciplinaryInteraction::create($validated);

        return redirect()
            ->route('interdisciplinary-interactions.index')
            ->with('success', 'Información guardada correctamente.');
    }

    public function show($id)
    {
        $interaction = InterdisciplinaryInteraction::with('student')->findOrFail($id);

        return view('interdisciplinary_interactions.show', compact('interaction'));
    }

    public function edit($id)
    {
        $interaction = InterdisciplinaryInteraction::findOrFail($id);

        return view('interdisciplinary_interactions.edit', compact('interaction'));
    }

    public function update(Request $request, $id)
    {
        $interaction = InterdisciplinaryInteraction::findOrFail($id);

        $validated = $this->validarInteraccion($request);

        $interaction->update($validated);

        return redirect()
            ->route('interdisciplinary-interactions.index')
            ->with('success', 'Información actualizada correctamente.');
    }

    public function destroy($id)
    {
        $interaction = InterdisciplinaryInteraction::findOrFail($id);

        $interaction->delete();

        return redirect()
            ->route('interdisciplinary-interactions.index')
            ->with('success', 'Información eliminada correctamente.');
    }
}
