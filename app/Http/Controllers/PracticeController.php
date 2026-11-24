<?php

namespace App\Http\Controllers;

use App\Models\Practice;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class PracticeController extends Controller
{
    // Verificar si el usuario es Dirección
    private function esDireccion()
    {
        $usuario = auth()->user();

        return $usuario && $usuario->role &&
            $usuario->role->nombre === 'Dirección';
    }

    // Obtener el estudiante que inició sesión
    private function estudianteActual()
    {
        return Student::where('id_usuario', auth()->id())->first();
    }

    // Obtener el profesor que inició sesión
    private function profesorActual()
    {
        return Teacher::where('id_usuario', auth()->id())->first();
    }

    // Verificar si el usuario puede consultar una práctica
    private function puedeConsultar($practice)
    {
        if ($this->esDireccion()) {
            return true;
        }

        $estudiante = $this->estudianteActual();

        if ($estudiante && $practice->student_id == $estudiante->id) {
            return true;
        }

        $profesor = $this->profesorActual();

        if ($profesor && $practice->teacher_id == $profesor->id) {
            return true;
        }

        return false;
    }

    // Mostrar las prácticas según el rol
    public function index()
    {
        $practices = Practice::with(['student', 'teacher']);

        if (!$this->esDireccion()) {
            $estudiante = $this->estudianteActual();
            $profesor = $this->profesorActual();

            if ($estudiante) {
                $practices->where('student_id', $estudiante->id);
            } elseif ($profesor) {
                $practices->where('teacher_id', $profesor->id);
            } else {
                abort(403);
            }
        }

        $practices = $practices->get();

        return view('practice.index', compact('practices'));
    }

    // Mostrar formulario de registro: solo Dirección
    public function create()
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $students = Student::all();
        $teachers = Teacher::all();

        return view('practice.create', compact('students', 'teachers'));
    }

    // Registrar una práctica: solo Dirección
    public function store(Request $request)
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'periodo' => 'required|string|max:50',
            'empresa' => 'required|string|min:2|max:255',
            'jefe_inmediato' => 'nullable|string|min:2|max:255',
            'actividades' => 'nullable|string|max:5000',
            'observaciones' => 'nullable|string|max:5000',
        ], [
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            'teacher_id.required' => 'Debes seleccionar un profesor asesor.',
            'teacher_id.exists' => 'El profesor asesor seleccionado no existe.',

            'periodo.required' => 'El período es obligatorio.',
            'periodo.max' => 'El período no puede superar los 50 caracteres.',

            'empresa.required' => 'El nombre de la empresa es obligatorio.',
            'empresa.min' => 'El nombre de la empresa debe tener al menos 2 caracteres.',
            'empresa.max' => 'El nombre de la empresa no puede superar los 255 caracteres.',

            'jefe_inmediato.min' => 'El nombre del jefe inmediato debe tener al menos 2 caracteres.',
            'jefe_inmediato.max' => 'El nombre del jefe inmediato no puede superar los 255 caracteres.',

            'actividades.max' => 'Las actividades no pueden superar los 5000 caracteres.',
            'observaciones.max' => 'Las observaciones no pueden superar los 5000 caracteres.',
        ]);

        Practice::create($validated);

        return redirect()->route('practice.index')
            ->with('success', 'Práctica empresarial registrada correctamente.');
    }

    // Mostrar una práctica específica
    public function show(string $id)
    {
        $practice = Practice::with(['student', 'teacher'])->findOrFail($id);

        if (!$this->puedeConsultar($practice)) {
            abort(403);
        }

        return view('practice.show', compact('practice'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $practice = Practice::findOrFail($id);

        if (!$this->puedeConsultar($practice)) {
            abort(403);
        }

        $students = Student::all();
        $teachers = Teacher::all();

        $esDireccion = $this->esDireccion();

return view('practice.edit', compact(
    'practice',
    'students',
    'teachers',
    'esDireccion'
));
    }

    // Actualizar una práctica
    public function update(Request $request, string $id)
    {
        $practice = Practice::findOrFail($id);

        if (!$this->puedeConsultar($practice)) {
            abort(403);
        }

        // Dirección puede modificar todos los campos
        if ($this->esDireccion()) {

            $validated = $request->validate([
                'student_id' => 'required|exists:students,id',
                'teacher_id' => 'required|exists:teachers,id',
                'periodo' => 'required|string|max:50',
                'empresa' => 'required|string|min:2|max:255',
                'jefe_inmediato' => 'nullable|string|min:2|max:255',
                'actividades' => 'nullable|string|max:5000',
                'observaciones' => 'nullable|string|max:5000',
            ], [
                'student_id.required' => 'Debes seleccionar un estudiante.',
                'student_id.exists' => 'El estudiante seleccionado no existe.',

                'teacher_id.required' => 'Debes seleccionar un profesor asesor.',
                'teacher_id.exists' => 'El profesor asesor seleccionado no existe.',

                'periodo.required' => 'El período es obligatorio.',
                'periodo.max' => 'El período no puede superar los 50 caracteres.',

                'empresa.required' => 'El nombre de la empresa es obligatorio.',
                'empresa.min' => 'El nombre de la empresa debe tener al menos 2 caracteres.',
                'empresa.max' => 'El nombre de la empresa no puede superar los 255 caracteres.',

                'jefe_inmediato.min' => 'El nombre del jefe inmediato debe tener al menos 2 caracteres.',
                'jefe_inmediato.max' => 'El nombre del jefe inmediato no puede superar los 255 caracteres.',

                'actividades.max' => 'Las actividades no pueden superar los 5000 caracteres.',
                'observaciones.max' => 'Las observaciones no pueden superar los 5000 caracteres.',
            ]);

        } else {

            // Estudiante y profesor asesor solo modifican estos campos
            $validated = $request->validate([
                'jefe_inmediato' => 'nullable|string|min:2|max:255',
                'actividades' => 'nullable|string|max:5000',
                'observaciones' => 'nullable|string|max:5000',
            ], [
                'jefe_inmediato.min' => 'El nombre del jefe inmediato debe tener al menos 2 caracteres.',
                'jefe_inmediato.max' => 'El nombre del jefe inmediato no puede superar los 255 caracteres.',

                'actividades.max' => 'Las actividades no pueden superar los 5000 caracteres.',
                'observaciones.max' => 'Las observaciones no pueden superar los 5000 caracteres.',
            ]);
        }

        $practice->update($validated);

        return redirect()->route('practice.index')
            ->with('success', 'Práctica empresarial actualizada correctamente.');
    }

    // Eliminar una práctica: solo Dirección
    public function destroy(string $id)
    {
        if (!$this->esDireccion()) {
            abort(403);
        }

        $practice = Practice::findOrFail($id);

        $practice->delete();

        return redirect()->route('practice.index')
            ->with('success', 'Práctica empresarial eliminada correctamente.');
    }
}
