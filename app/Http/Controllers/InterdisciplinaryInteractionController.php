<?php

namespace App\Http\Controllers;

use App\Models\InterdisciplinaryInteraction;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InterdisciplinaryInteractionController extends Controller
{
    private function rolUsuario()
    {
        return auth()->user()->role->nombre ?? '';
    }

    private function esEstudiante()
    {
        return $this->rolUsuario() === 'Estudiante';
    }

    private function esDireccion()
    {
        return $this->rolUsuario() === 'Dirección';
    }

    private function esProfesor()
    {
        return $this->rolUsuario() === 'Profesor';
    }

    private function estudianteActual()
    {
        return Student::where('id_usuario', auth()->id())->first();
    }

    private function profesorActual()
    {
        return Teacher::where('id_usuario', auth()->id())->first();
    }

    private function nombreProfesor($profesor)
    {
        return trim(
            ($profesor->first_name ?? '') . ' ' .
            ($profesor->second_name ?? '') . ' ' .
            ($profesor->last_name ?? '')
        );
    }


public function index(Request $request)
{
    $interactions = InterdisciplinaryInteraction::with('student');
    $rol = $this->rolUsuario();

    $tipoSeleccionado = $request->tipo_seccion;

    // Estadísticas para Dirección
    $estadisticas = collect();

    if ($this->esDireccion()) {
        $categorias = [
            'internships' => 'Pasantías y SUMA',
            'research' => 'Investigación y extensión',
            'sports_culture' => 'Deporte y cultura',
            'events' => 'Eventos',
            'publications' => 'Publicaciones y certificaciones',
            'affiliations' => 'Vinculaciones',
        ];

        $conteos = InterdisciplinaryInteraction::selectRaw(
            'tipo_seccion, COUNT(*) as cantidad'
        )
            ->groupBy('tipo_seccion')
            ->pluck('cantidad', 'tipo_seccion');

        foreach ($categorias as $clave => $nombre) {
            $estadisticas->push([
                'nombre' => $nombre,
                'cantidad' => (int) ($conteos[$clave] ?? 0),
            ]);
        }
    }

    // Consulta de interacciones según el rol
    if ($this->esEstudiante()) {
        $estudiante = $this->estudianteActual();

        if (!$estudiante) {
            abort(403, 'No tienes un registro de estudiante asociado.');
        }

        $interactions->where('student_id', $estudiante->id);

    } elseif ($this->esDireccion()) {
        if ($tipoSeleccionado) {
            $interactions->where('tipo_seccion', $tipoSeleccionado);
        } else {
            $interactions->whereRaw('1 = 0');
        }

    } elseif ($this->esProfesor()) {
        $profesor = $this->profesorActual();

        if (!$profesor) {
            abort(403, 'No tienes un registro de profesor asociado.');
        }

        $nombre = $this->nombreProfesor($profesor);

        if ($tipoSeleccionado) {
            $interactions
                ->where('tipo_seccion', $tipoSeleccionado)
                ->where('docente_relacionado', $nombre);
        } else {
            $interactions->whereRaw('1 = 0');
        }

    } else {
        abort(403);
    }

    $interactions = $interactions->orderBy('fecha_inicio', 'desc')->get();

    foreach ($interactions as $interaccion) {
        $interaccion->archivos = [];

        if ($interaccion->tipo_seccion === 'publications') {
            $carpeta = 'interacciones/' . $interaccion->id;

            $interaccion->archivos = Storage::disk('public')->files($carpeta);
        }
    }

    return view('interdisciplinary_interactions.index', compact(
        'interactions',
        'rol',
        'tipoSeleccionado',
        'estadisticas'
    ));
}


    public function create()
    {
        if (!$this->esEstudiante()) {
            abort(403);
        }

        return redirect()->route('interdisciplinary-interactions.index');
    }

    private function validarInteraccion(Request $request)
    {
        return $request->validate([
            'tipo_seccion' => 'required|in:internships,research,sports_culture,events,publications,affiliations',
            'tipo' => 'nullable|string|max:255',
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'alcance' => 'nullable|string|max:255',
            'institucion' => 'nullable|string|max:255',
            'objeto' => 'nullable|string',
            'convenio_apoyo' => 'nullable|string|max:255',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'docente_relacionado' => 'nullable|string|max:255',
            'participacion' => 'nullable|string|max:255',
            'modalidad' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'archivos' => 'nullable|array',
            'archivos.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ], [
            'tipo_seccion.required' => 'Debes seleccionar una sección.',
            'fecha_fin.after_or_equal' => 'La fecha de finalización debe ser igual o posterior a la fecha de inicio.',
            'archivos.*.mimes' => 'Los archivos deben ser PDF, JPG, JPEG, PNG, DOC o DOCX.',
            'archivos.*.max' => 'Cada archivo debe pesar máximo 5 MB.',
        ]);
    }

    private function guardarArchivos($archivos, $interaccion)
    {
        if (!$archivos) {
            return;
        }

        foreach ($archivos as $archivo) {
            $archivo->store(
                'interacciones/' . $interaccion->id,
                'public'
            );
        }
    }

    public function store(Request $request)
    {
        if (!$this->esEstudiante()) {
            abort(403);
        }

        $estudiante = $this->estudianteActual();

        if (!$estudiante) {
            abort(403, 'No tienes un registro de estudiante asociado.');
        }

        $datos = $this->validarInteraccion($request);

        $archivos = $datos['archivos'] ?? [];
        unset($datos['archivos']);

        $datos['student_id'] = $estudiante->id;

        $interaccion = InterdisciplinaryInteraction::create($datos);

        if ($interaccion->tipo_seccion === 'publications') {
            $this->guardarArchivos($archivos, $interaccion);
        }

        return redirect()
            ->route('interdisciplinary-interactions.index')
            ->with('success', 'Información registrada correctamente.');
    }

    public function edit($id)
{
    if (!$this->esEstudiante()) {
        abort(403);
    }

    $interaction = InterdisciplinaryInteraction::findOrFail($id);

    $estudiante = $this->estudianteActual();

    if (!$estudiante || $interaction->student_id != $estudiante->id) {
        abort(403);
    }

    $archivos = [];

    if ($interaction->tipo_seccion == 'publications') {
        $archivos = Storage::disk('public')->files(
            'interacciones/' . $interaction->id
        );
    }

    return view('interdisciplinary_interactions.edit', compact(
        'interaction',
        'archivos'
    ));
}

    public function update(Request $request, $id)
    {
        if (!$this->esEstudiante()) {
            abort(403);
        }

        $interaccion = InterdisciplinaryInteraction::findOrFail($id);
        $estudiante = $this->estudianteActual();

        if (!$estudiante || $interaccion->student_id != $estudiante->id) {
            abort(403);
        }

        $datos = $this->validarInteraccion($request);

        $archivos = $datos['archivos'] ?? [];
        unset($datos['archivos']);

        $interaccion->update($datos);

        if ($interaccion->tipo_seccion === 'publications') {
            $this->guardarArchivos($archivos, $interaccion);
        }

        return redirect()
            ->route('interdisciplinary-interactions.index')
            ->with('success', 'Información actualizada correctamente.');
    }

    public function show($id)
    {
        abort(404);
    }

    public function destroy($id)
    {
        abort(403, 'No está permitido eliminar interacciones.');
    }
}
