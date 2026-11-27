<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\Student;
use App\Models\Support;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RequestController extends Controller
{
    // Verificar si el usuario pertenece a Dirección.
    private function esDireccion()
    {
        return (auth()->user()->role->nombre ?? '') === 'Dirección';
    }

    // Verificar si el usuario es estudiante.
    private function esEstudiante()
    {
        return (auth()->user()->role->nombre ?? '') === 'Estudiante';
    }

    // Obtener el estudiante asociado al usuario autenticado.
    private function estudianteActual()
    {
        return Student::where('id_usuario', auth()->id())->first();
    }

    // Verificar si el usuario puede consultar una solicitud.
    private function puedeConsultar($solicitud)
    {
        if ($this->esDireccion()) {
            return true;
        }

        $student = $this->estudianteActual();

        return $student && $solicitud->student_id == $student->id;
    }

    // Guardar los soportes adjuntos por el estudiante.
    private function guardarSoportes($archivos, $solicitud)
    {
        if (!$archivos) {
            return;
        }

        foreach ($archivos as $archivo) {

            $ruta = $archivo->store('soportes', 'public');

            $soporte = Support::create([
                'nombre' => $ruta,
                'tipo_archivo' => $archivo->getClientMimeType(),
                'fecha_carga' => now()->toDateString(),
            ]);

            $solicitud->supports()->attach($soporte->id);
        }
    }

    // Mostrar las solicitudes.
   public function index()
{
    $esDireccion = $this->esDireccion();

    // Tipos de solicitudes disponibles en el filtro
    $tiposPermitidos = [
        'Carga mínima',
        'Carga máxima',
        'Homologación de asignaturas',
        'Convalidación de asignaturas',
        'Reingreso',
        'Traslado',
        'Doble Titulación',
        'Cancelación de asignaturas',
        'Cancelación de periodo académico',
    ];

    // Valores recibidos desde el formulario
    $documento = $esDireccion
        ? trim(request('documento', ''))
        : '';

    $filtroTipo = trim(request('tipo', ''));

    // Consulta base
    $consulta = RequestModel::with([
        'student',
        'supports'
    ]);

    if ($esDireccion) {

        // Filtrar por documento del estudiante, si se escribió
        if ($documento !== '') {
            $consulta->whereHas('student', function ($query) use ($documento) {
                $query->where('documento', 'LIKE', '%' . $documento . '%');
            });
        }

        // Estadísticas generales: no dependen de los filtros
        $conteos = RequestModel::selectRaw('tipo, COUNT(*) as cantidad')
            ->whereNotNull('tipo')
            ->groupBy('tipo')
            ->get()
            ->keyBy('tipo');

        $estadisticas = collect($tiposPermitidos)->map(function ($tipo) use ($conteos) {
            return (object) [
                'tipo' => $tipo,
                'cantidad' => (int) ($conteos->get($tipo)->cantidad ?? 0),
            ];
        })->sortByDesc('cantidad')->values();

        $totalSolicitudes = RequestModel::count();

    } else {

        if (!$this->esEstudiante()) {
            abort(403);
        }

        $student = $this->estudianteActual();

        if (!$student) {
            abort(403);
        }

        // El estudiante solo puede consultar sus propias solicitudes
        $consulta->where('student_id', $student->id);

        $estadisticas = collect();
        $totalSolicitudes = 0;
    }

    // Filtrar por tipo de solicitud, para ambos roles
    if ($filtroTipo !== '' && in_array($filtroTipo, $tiposPermitidos, true)) {
        $consulta->where('tipo', $filtroTipo);
    }

    // Obtener solicitudes filtradas
    $requests = $consulta
        ->orderBy('created_at', 'desc')
        ->get();

    return view('requests.index', compact(
        'requests',
        'esDireccion',
        'estadisticas',
        'totalSolicitudes',
        'documento',
        'filtroTipo',
        'tiposPermitidos'
    ));
}

    // Mostrar formulario de creación.
    public function create()
    {
        if (!$this->esDireccion() && !$this->esEstudiante()) {
            abort(403);
        }

        if ($this->esEstudiante() && !$this->estudianteActual()) {
            abort(403);
        }

        $students = $this->esDireccion()
            ? Student::all()
            : collect();

        $esDireccion = $this->esDireccion();

        return view('requests.create', compact(
            'students',
            'esDireccion'
        ));
    }

    // Registrar una solicitud.
    public function store(Request $request)
    {
        if (!$this->esDireccion() && !$this->esEstudiante()) {
            abort(403);
        }

        $validated = $request->validate([

            'tipo' => 'required|in:Carga mínima,Carga máxima,Homologación de asignaturas,Convalidación de asignaturas,Reingreso,Traslado,Doble Titulación,Cancelación de asignaturas,Cancelación de periodo académico',

            'descripcion' => 'required|string|min:3|max:5000',

            'student_id' => $this->esDireccion()
                ? 'required|exists:students,id'
                : 'nullable',

            'soportes' => 'nullable|array',

            'soportes.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',

            'decision' => 'nullable|string|max:5000',

            'acta' => 'nullable|string|max:255',

            'observaciones' => 'nullable|string|max:5000',

        ]);

        // Asignar automáticamente el estudiante.
        if ($this->esEstudiante()) {

            $student = $this->estudianteActual();

            if (!$student) {
                abort(403);
            }

            // No confiar en el student_id enviado desde el formulario.
            $validated['student_id'] = $student->id;

            // El estudiante no puede registrar respuestas.
            unset(
                $validated['decision'],
                $validated['acta'],
                $validated['observaciones']
            );
        }

        // Los soportes solamente los puede adjuntar el estudiante.
        $archivos = [];

        if ($this->esEstudiante()) {
            $archivos = $request->file('soportes', []);
        }

        unset($validated['soportes']);

        $solicitud = RequestModel::create($validated);

        $this->guardarSoportes($archivos, $solicitud);

        return redirect()
            ->route('requests.index')
            ->with('success', 'La solicitud fue registrada correctamente.');
    }

    // Mostrar formulario de edición. Solo Dirección.
    public function edit($id)
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $solicitud = RequestModel::with([
            'student',
            'supports'
        ])->findOrFail($id);

        $students = Student::all();

        return view('requests.edit', compact(
            'solicitud',
            'students'
        ));
    }

    // Actualizar una solicitud. Solo Dirección.
    public function update(Request $request, $id)
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $solicitud = RequestModel::findOrFail($id);

        $validated = $request->validate([

            'student_id' => 'required|exists:students,id',

            'tipo' => 'required|in:Carga mínima,Carga máxima,Homologación de asignaturas,Convalidación de asignaturas,Reingreso,Traslado,Doble Titulación,Cancelación de asignaturas,Cancelación de periodo académico',

            'descripcion' => 'required|string|min:3|max:5000',

            'decision' => 'nullable|string|max:5000',

            'acta' => 'nullable|string|max:255',

            'observaciones' => 'nullable|string|max:5000',

        ]);

        $solicitud->update($validated);

        return redirect()
            ->route('requests.index')
            ->with('success', 'La solicitud fue actualizada correctamente.');
    }

    // Eliminar una solicitud. Solo Dirección.
    public function destroy($id)
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $solicitud = RequestModel::with('supports')->findOrFail($id);

        foreach ($solicitud->supports as $soporte) {

            // Retirar primero la relación con esta solicitud.
            $solicitud->supports()->detach($soporte->id);

            // No eliminar el soporte si está asociado a otra solicitud.
            if (!$soporte->requests()->exists()) {

                if ($soporte->nombre && Storage::disk('public')->exists($soporte->nombre)) {
                    Storage::disk('public')->delete($soporte->nombre);
                }

                $soporte->delete();
            }
        }

        $solicitud->delete();

        return redirect()
            ->route('requests.index')
            ->with('success', 'La solicitud fue eliminada correctamente.');
    }
}
