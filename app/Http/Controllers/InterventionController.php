<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    // Obtener el rol del usuario autenticado
    private function rolUsuario()
    {
        return auth()->user()->role->nombre ?? '';
    }

    // Verificar si es estudiante
    private function esEstudiante()
    {
        return $this->rolUsuario() === 'Estudiante';
    }

    // Verificar si es profesor
    private function esProfesor()
    {
        return $this->rolUsuario() === 'Profesor';
    }

    // Verificar si es Dirección
    private function esDireccion()
    {
        return $this->rolUsuario() === 'Dirección';
    }

    // Obtener el estudiante asociado al usuario
    private function estudianteActual()
    {
        return Student::where('id_usuario', auth()->id())->first();
    }

    // Obtener el profesor asociado al usuario
    private function profesorActual()
    {
        return Teacher::where('id_usuario', auth()->id())->first();
    }

    // Mostrar las intervenciones según el rol
    public function index()
    {
        $interventions = Intervention::with(['student', 'teacher']);

        if ($this->esEstudiante()) {

            $estudiante = $this->estudianteActual();

            if (!$estudiante) {
                abort(403);
            }

            $interventions->where('student_id', $estudiante->id);

        } elseif ($this->esProfesor()) {

            $profesor = $this->profesorActual();

            if (!$profesor) {
                abort(403);
            }

            $interventions->where('teacher_id', $profesor->id);

        } elseif (!$this->esDireccion()) {

            abort(403);
        }

        $interventions = $interventions->orderBy('fecha', 'desc')->get();

        return view('interventions.index', compact('interventions'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        if (!$this->esProfesor() && !$this->esDireccion()) {
            abort(403);
        }

        $students = Student::all();
        $teachers = Teacher::all();

        return view('interventions.create', compact(
            'students',
            'teachers'
        ));
    }

    // Guardar una intervención
    public function store(Request $request)
    {
        if (!$this->esProfesor() && !$this->esDireccion()) {
            abort(403);
        }

        $reglas = [
            'student_id' => 'required|exists:students,id',
            'fecha' => 'required|date',
            'observacion_profesor' => 'required|string|max:5000',
        ];

        $mensajes = [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'fecha.required' => 'La fecha de la tutoría es obligatoria.',
            'fecha.date' => 'Debes ingresar una fecha válida.',

            'observacion_profesor.required' => 'Debes ingresar las observaciones de la tutoría.',
            'observacion_profesor.string' => 'La observación debe ser texto.',
            'observacion_profesor.max' => 'La observación no puede superar los 5000 caracteres.',
        ];

        // Si registra Dirección, debe seleccionar al profesor
        if ($this->esDireccion()) {

            $reglas['teacher_id'] = 'required|exists:teachers,id';

            $mensajes['teacher_id.required'] = 'Debes seleccionar el profesor asociado.';
            $mensajes['teacher_id.exists'] = 'El profesor seleccionado no existe.';

        }

        $validated = $request->validate($reglas, $mensajes);

        // Si registra un profesor, se asigna automáticamente
        if ($this->esProfesor()) {

            $profesor = $this->profesorActual();

            if (!$profesor) {
                abort(403);
            }

            $validated['teacher_id'] = $profesor->id;
        }

        // El estudiante podrá ingresar sus observaciones posteriormente
        $validated['observacion_estudiante'] = '';

        Intervention::create($validated);

        return redirect()->route('interventions.index')
            ->with('success', 'Tutoría registrada correctamente.');
    }

    // Mostrar una intervención específica
    public function show(string $id)
    {
        $intervention = Intervention::with(['student', 'teacher'])
            ->findOrFail($id);

        // El estudiante solamente consulta sus propios registros
        if ($this->esEstudiante()) {

            $estudiante = $this->estudianteActual();

            if (!$estudiante || $intervention->student_id != $estudiante->id) {
                abort(403);
            }

        } elseif ($this->esProfesor()) {

            $profesor = $this->profesorActual();

            if (!$profesor || $intervention->teacher_id != $profesor->id) {
                abort(403);
            }

        } elseif (!$this->esDireccion()) {

            abort(403);
        }

        return view('interventions.show', compact('intervention'));
    }

    // Mostrar formulario de edición de observaciones del estudiante
    public function edit(string $id)
    {
        if (!$this->esEstudiante()) {
            abort(403);
        }

        $intervention = Intervention::findOrFail($id);
        $estudiante = $this->estudianteActual();

        if (!$estudiante || $intervention->student_id != $estudiante->id) {
            abort(403);
        }

        return view('interventions.edit', compact('intervention'));
    }

    // El estudiante solamente puede modificar sus observaciones
    public function update(Request $request, string $id)
    {
        if (!$this->esEstudiante()) {
            abort(403);
        }

        $intervention = Intervention::findOrFail($id);
        $estudiante = $this->estudianteActual();

        if (!$estudiante || $intervention->student_id != $estudiante->id) {
            abort(403);
        }

        $validated = $request->validate([
            'observacion_estudiante' => 'required|string|max:5000',
        ], [
            'observacion_estudiante.required' => 'Debes ingresar tus observaciones.',
            'observacion_estudiante.string' => 'La observación debe ser texto.',
            'observacion_estudiante.max' => 'La observación no puede superar los 5000 caracteres.',
        ]);

        // Únicamente se actualizan las observaciones del estudiante
        $intervention->update($validated);

        return redirect()->route('interventions.index')
            ->with('success', 'Tus observaciones fueron guardadas correctamente.');
    }

    // No se permite eliminar intervenciones
    public function destroy(string $id)
    {
        abort(403);
    }
}
