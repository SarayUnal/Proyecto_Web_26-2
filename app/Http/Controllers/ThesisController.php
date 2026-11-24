<?php

namespace App\Http\Controllers;

use App\Models\Thesis;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ThesisController extends Controller
{
    // Verificar si el usuario es Dirección
    private function esDireccion()
    {
        return auth()->user()->role->nombre === 'Dirección';
    }

    // Verificar si el usuario es Estudiante
    private function esEstudiante()
    {
        return auth()->user()->role->nombre === 'Estudiante';
    }

    // Verificar si el usuario es Profesor
    private function esProfesor()
    {
        return auth()->user()->role->nombre === 'Profesor';
    }

    // Obtener estudiante asociado al usuario
    private function estudianteActual()
    {
        return Student::where('id_usuario', auth()->id())->first();
    }

    // Obtener profesor asociado al usuario
    private function profesorActual()
    {
        return Teacher::where('id_usuario', auth()->id())->first();
    }

    // Verificar si el profesor está asignado al trabajo
    private function profesorAsignado($thesis)
    {
        $profesor = $this->profesorActual();

        if (!$profesor) {
            return false;
        }

        return $thesis->director_id == $profesor->id
            || $thesis->co_director_id == $profesor->id;
    }

    // Mostrar trabajos de grado
    public function index()
    {
        $query = Thesis::with([
            'student',
            'director',
            'coDirector'
        ]);

        if ($this->esDireccion()) {

            $theses = $query->get();

        } elseif ($this->esEstudiante()) {

            $student = $this->estudianteActual();

            $theses = $student
                ? $query->where('student_id', $student->id)->get()
                : collect();

        } elseif ($this->esProfesor()) {

            $teacher = $this->profesorActual();

            $theses = $teacher
                ? $query->where(function ($q) use ($teacher) {
                    $q->where('director_id', $teacher->id)
                      ->orWhere('co_director_id', $teacher->id);
                })->get()
                : collect();

        } else {

            abort(403);

        }

        return view('thesis.index', compact('theses'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $students = Student::all();
        $teachers = Teacher::all();

        return view('thesis.create', compact('students', 'teachers'));
    }

    // Guardar trabajo de grado
 public function store(Request $request)
{
    if (!$this->esDireccion()) {
        abort(403);
    }

    $validated = $request->validate([
        'student_id' => 'required|exists:students,id',
        'modalidad' => 'required|in:trabajo_investigativo_monografico,trabajo_investigativo_proyecto_final,opcion_grado_posgrado,practica_empresarial',
        'director_id' => 'required|exists:teachers,id',
        'titulo' => 'required|string|min:3|max:255',
        'fecha_aprobacion' => 'required|date|before_or_equal:today',
        'posgrado' => 'nullable|string|max:255',
        'periodo_admision' => 'nullable|string|max:6',
    ], [
        'student_id.required' => 'Debes seleccionar un estudiante.',
        'student_id.exists' => 'El estudiante seleccionado no existe.',

        'modalidad.required' => 'Debes seleccionar una modalidad.',
        'modalidad.in' => 'La modalidad seleccionada no es válida.',

        'director_id.required' => 'Debes seleccionar un director.',
        'director_id.exists' => 'El director seleccionado no existe.',

        'titulo.required' => 'El título de la propuesta es obligatorio.',
        'titulo.min' => 'El título debe tener al menos 3 caracteres.',
        'titulo.max' => 'El título no puede superar los 255 caracteres.',

        'fecha_aprobacion.required' => 'La fecha de aprobación es obligatoria.',
        'fecha_aprobacion.date' => 'La fecha de aprobación no es válida.',
        'fecha_aprobacion.before_or_equal' => 'La fecha de aprobación no puede ser futura.',

        'posgrado.max' => 'El nombre del posgrado no puede superar los 255 caracteres.',
        'periodo_admision.max' => 'El periodo de admisión no puede superar los 6 caracteres.',
    ]);

    Thesis::create($validated);

    return redirect()
        ->route('thesis.index')
        ->with('success', 'Trabajo de grado registrado correctamente.');
}
    // Mostrar un trabajo de grado
    public function show($id)
    {
        $thesis = Thesis::with([
            'student',
            'director',
            'coDirector'
        ])->findOrFail($id);

        if ($this->esDireccion()) {
            // Dirección puede consultar todos los trabajos
        } elseif ($this->esEstudiante()) {

            $student = $this->estudianteActual();

            if (!$student || $thesis->student_id != $student->id) {
                abort(403);
            }

        } elseif ($this->esProfesor()) {

            if (!$this->profesorAsignado($thesis)) {
                abort(403);
            }

        } else {

            abort(403);

        }

        return view('thesis.show', compact('thesis'));
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $thesis = Thesis::with([
            'student',
            'director',
            'coDirector'
        ])->findOrFail($id);

        if ($this->esDireccion()) {
            // Dirección puede editar sus campos autorizados
        } elseif ($this->esEstudiante()) {

            $student = $this->estudianteActual();

            if (!$student || $thesis->student_id != $student->id) {
                abort(403);
            }

        } elseif ($this->esProfesor()) {

            if (!$this->profesorAsignado($thesis)) {
                abort(403);
            }

        } else {

            abort(403);

        }

        $students = Student::all();
        $teachers = Teacher::all();

        return view('thesis.edit', compact('thesis', 'students', 'teachers'));
    }

    // Actualizar trabajo de grado
    public function update(Request $request, $id)
    {
        $thesis = Thesis::findOrFail($id);

        if ($this->esDireccion()) {

            $validated = $request->validate([
                'titulo' => 'required|string|min:3|max:255',
                'fecha_aprobacion' => 'required|date|before_or_equal:today',
                'posgrado' => 'nullable|string|max:255',
                'periodo_admision' => 'nullable|string|max:6',
            ], [
                'titulo.required' => 'El título es obligatorio.',
                'titulo.min' => 'El título debe tener al menos 3 caracteres.',
                'fecha_aprobacion.required' => 'La fecha de aprobación es obligatoria.',
                'fecha_aprobacion.before_or_equal' => 'La fecha no puede ser futura.',
            ]);

        } elseif ($this->esEstudiante()) {

            $student = $this->estudianteActual();

            if (!$student || $thesis->student_id != $student->id) {
                abort(403);
            }

            $validated = $request->validate([
                'modalidad' => 'nullable|string',
                'director_id' => 'nullable|exists:teachers,id',
                'co_director_id' => 'nullable|exists:teachers,id',
                'estado' => 'nullable|string',
                'periodo' => 'nullable|string|max:6',
                'repositorio' => 'nullable|url|max:2000',
                'creditos_cursados' => 'nullable|integer|min:0',
            ]);

        } elseif ($this->esProfesor()) {

            if (!$this->profesorAsignado($thesis)) {
                abort(403);
            }

            $validated = $request->validate([
                'modalidad' => 'nullable|string',
                'director_id' => 'nullable|exists:teachers,id',
                'co_director_id' => 'nullable|exists:teachers,id',
                'estado' => 'nullable|string',
                'periodo' => 'nullable|string|max:6',
                'repositorio' => 'nullable|url|max:2000',
                'creditos_cursados' => 'nullable|integer|min:0',
            ]);

        } else {

            abort(403);

        }

        $thesis->update($validated);

        return redirect()
            ->route('thesis.index')
            ->with('success', 'Trabajo de grado actualizado correctamente.');
    }

    // Eliminar trabajo de grado
    public function destroy($id)
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $thesis = Thesis::findOrFail($id);

        $thesis->delete();

        return redirect()
            ->route('thesis.index')
            ->with('success', 'Trabajo de grado eliminado correctamente.');
    }
}
