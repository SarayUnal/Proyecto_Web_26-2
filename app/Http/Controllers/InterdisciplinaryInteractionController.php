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
    $rol = $this->rolUsuario();

    // Obtener los filtros del formulario
    $documento = trim((string) $request->input('documento', ''));
    $tipoSeleccionado = $request->input('tipo_seccion');

    // Categorías permitidas
    $categoriasPermitidas = [
        'internships',
        'research',
        'sports_culture',
        'events',
        'publications',
        'affiliations'
    ];

    // Validar que la categoría seleccionada sea válida
    if (!in_array($tipoSeleccionado, $categoriasPermitidas, true)) {
        $tipoSeleccionado = null;
    }

    // Consulta inicial
    $interactions = InterdisciplinaryInteraction::with('student');

    // Estadísticas para Dirección
$estadisticas = collect();

if ($this->esDireccion()) {

    $estadisticas = InterdisciplinaryInteraction::query()
        ->whereNotNull('tipo_seccion')
        ->selectRaw('tipo_seccion, COUNT(*) as cantidad')
        ->groupBy('tipo_seccion')
        ->get()
        ->map(function ($registro) {

            $nombres = [
                'internships' => 'Pasantías / Convenio SUMA',
                'research' => 'Investigación / Extensión',
                'sports_culture' => 'Deporte / Cultura',
                'events' => 'Participación en eventos',
                'publications' => 'Publicaciones / Certificaciones',
                'affiliations' => 'Vinculaciones',
            ];

            return [
                'nombre' => $nombres[$registro->tipo_seccion] ?? $registro->tipo_seccion,
                'cantidad' => (int) $registro->cantidad,
            ];
        });

}
    /*
    |--------------------------------------------------------------------------
    | ESTUDIANTE
    |--------------------------------------------------------------------------
    | El estudiante solamente consulta sus propias interacciones.
    */

    if ($this->esEstudiante()) {

        $interactions->whereHas('student', function ($query) {
            $query->where('id_usuario', auth()->id());
        });

    }

    /*
    |--------------------------------------------------------------------------
    | DIRECCIÓN
    |--------------------------------------------------------------------------
    | Puede filtrar por documento, categoría o ambos.
    */

    elseif ($this->esDireccion()) {

        // Si seleccionó una categoría, aplicar ese filtro
        if (!empty($tipoSeleccionado)) {
            $interactions->where('tipo_seccion', $tipoSeleccionado);
        }

        // Si escribió un documento, buscar las interacciones del estudiante
        if ($documento !== '') {
            $interactions->whereHas('student', function ($query) use ($documento) {
                $query->where('documento', 'LIKE', '%' . $documento . '%');
            });
        }

        // Si no seleccionó ningún filtro, no mostrar todos los registros
        if (empty($tipoSeleccionado) && $documento === '') {
            $interactions->whereRaw('1 = 0');
        }

    }

    /*
    |--------------------------------------------------------------------------
    | PROFESOR
    |--------------------------------------------------------------------------
    | Solamente consulta las interacciones asociadas a su nombre.
    | Puede filtrar por documento, categoría o ambos.
    */

    elseif ($this->esProfesor()) {

        $profesor = $this->profesorActual();

        if (!$profesor) {
            abort(403, 'No tienes un perfil de profesor asociado.');
        }

        $nombre = $this->nombreProfesor($profesor);

        // Mantener la restricción de acceso del profesor
        $interactions->where('docente_relacionado', $nombre);

        // Filtrar por categoría si fue seleccionada
        if (!empty($tipoSeleccionado)) {
            $interactions->where('tipo_seccion', $tipoSeleccionado);
        }

        // Filtrar por documento si fue ingresado
        if ($documento !== '') {
            $interactions->whereHas('student', function ($query) use ($documento) {
                $query->where('documento', 'LIKE', '%' . $documento . '%');
            });
        }

        // Si no hay filtros, no mostrar todos los registros
        if (empty($tipoSeleccionado) && $documento === '') {
            $interactions->whereRaw('1 = 0');
        }

    }

    else {
        abort(403, 'No tienes permisos para consultar estas interacciones.');
    }

    /*
    |--------------------------------------------------------------------------
    | OBTENER RESULTADOS
    |--------------------------------------------------------------------------
    */

    $interactions = $interactions
        ->orderBy('fecha_inicio', 'desc')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | ARCHIVOS DE PUBLICACIONES
    |--------------------------------------------------------------------------
    */

    foreach ($interactions as $interaccion) {

        $interaccion->archivos = [];

        if ($interaccion->tipo_seccion === 'publications') {

            $interaccion->archivos = Storage::disk('public')->files(
                'interacciones/' . $interaccion->id
            );

        }
    }

    /*
    |--------------------------------------------------------------------------
    | ENVIAR DATOS A LA VISTA
    |--------------------------------------------------------------------------
    */

    return view('interdisciplinary_interactions.index', compact(
        'interactions',
        'rol',
        'tipoSeleccionado',
        'documento',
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
