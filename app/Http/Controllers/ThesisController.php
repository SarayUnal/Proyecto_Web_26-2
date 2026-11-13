<?php

namespace App\Http\Controllers;

use App\Models\Thesis;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ThesisController extends Controller
{
    // Mostrar todos los trabajos de grado
    public function index()
    {
        $theses = Thesis::with([
            'student',
            'director',
            'coDirector'
        ])->get();

        return view('thesis.index', compact('theses'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $students = Student::all();
        $teachers = Teacher::all();

        return view('thesis.create', compact(
            'students',
            'teachers'
        ));
    }

    // Guardar un nuevo trabajo de grado
    public function store(Request $request)
    {
        // Validar los datos recibidos del formulario
        $validated = $request->validate([

            // Estudiante
            'student_id' => 'required|exists:students,id',

            // Modalidad
            'modalidad' => 'required|in:trabajo_investigativo_monografico,trabajo_investigativo_proyecto_final,opcion_grado_posgrado,practica_empresarial',

            // Información de la propuesta
            'titulo' => 'required|string|min:3|max:255',
            'fecha_aprobacion' => 'required|date|before_or_equal:today',

            // Seguimiento del trabajo de grado
            'director_id' => 'required|exists:teachers,id',
            'co_director_id' => 'nullable|exists:teachers,id',
            'estado' => 'nullable|string|max:255',
            'periodo' => 'nullable|string|max:6',
            'repositorio' => 'nullable|url|max:2000',

            // Opción de grado / Asignaturas de posgrado
            'posgrado' => 'nullable|string|max:255',
            'periodo_admision' => 'nullable|string|max:6',

            // Créditos cursados
            'creditos_cursados' => 'nullable|integer|min:0',

        ], [

            // Mensajes para el estudiante
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            // Mensajes para la modalidad
            'modalidad.required' => 'Debes seleccionar una modalidad.',
            'modalidad.in' => 'La modalidad seleccionada no es válida.',

            // Mensajes para el título
            'titulo.required' => 'El título del trabajo de grado es obligatorio.',
            'titulo.string' => 'El título debe ser un texto válido.',
            'titulo.min' => 'El título debe tener al menos 3 caracteres.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',

            // Mensajes para la fecha de aprobación
            'fecha_aprobacion.required' => 'La fecha de aprobación es obligatoria.',
            'fecha_aprobacion.date' => 'La fecha de aprobación no es válida.',
            'fecha_aprobacion.before_or_equal' => 'La fecha de aprobación no puede ser futura.',

            // Mensajes para director y co-director
            'director_id.required' => 'Debes seleccionar un director.',
            'director_id.exists' => 'El director seleccionado no existe.',
            'co_director_id.exists' => 'El co-director seleccionado no existe.',

            // Mensajes para el estado
            'estado.max' => 'El estado no puede superar los 255 caracteres.',

            // Mensajes para el periodo
            'periodo.max' => 'El periodo cursado no puede superar los 6 caracteres.',

            // Mensajes para el repositorio
            'repositorio.url' => 'Debes ingresar un enlace de repositorio válido.',
            'repositorio.max' => 'El enlace no puede superar los 2000 caracteres.',

            // Mensajes para el posgrado
            'posgrado.max' => 'El nombre del posgrado no puede superar los 255 caracteres.',
            'periodo_admision.max' => 'El periodo de admisión no puede superar los 6 caracteres.',

            // Mensajes para los créditos
            'creditos_cursados.integer' => 'Los créditos cursados deben ser un número entero.',
            'creditos_cursados.min' => 'La cantidad de créditos no puede ser negativa.',
        ]);

        // Registrar el trabajo de grado
        Thesis::create($validated);

        return redirect()->route('thesis.index')
            ->with('success', 'Trabajo de grado registrado correctamente.');
    }

    // Mostrar un trabajo de grado específico
    public function show(string $id)
    {
        $thesis = Thesis::with([
            'student',
            'director',
            'coDirector'
        ])->findOrFail($id);

        return view('thesis.show', compact('thesis'));
    }

    // Mostrar formulario de edición
    public function edit(string $id)
    {
        $thesis = Thesis::findOrFail($id);

        $students = Student::all();
        $teachers = Teacher::all();

        return view('thesis.edit', compact(
            'thesis',
            'students',
            'teachers'
        ));
    }

    // Actualizar un trabajo de grado
    public function update(Request $request, string $id)
    {
        $thesis = Thesis::findOrFail($id);

        // Validar los datos recibidos del formulario
        $validated = $request->validate([

            // Estudiante
            'student_id' => 'required|exists:students,id',

            // Modalidad
            'modalidad' => 'required|in:trabajo_investigativo_monografico,trabajo_investigativo_proyecto_final,opcion_grado_posgrado,practica_empresarial',

            // Información de la propuesta
            'titulo' => 'required|string|min:3|max:255',
            'fecha_aprobacion' => 'required|date|before_or_equal:today',

            // Seguimiento del trabajo de grado
            'director_id' => 'required|exists:teachers,id',
            'co_director_id' => 'nullable|exists:teachers,id',
            'estado' => 'nullable|string|max:255',
            'periodo' => 'nullable|string|max:6',
            'repositorio' => 'nullable|url|max:2000',

            // Opción de grado / Asignaturas de posgrado
            'posgrado' => 'nullable|string|max:255',
            'periodo_admision' => 'nullable|string|max:6',

            // Créditos cursados
            'creditos_cursados' => 'nullable|integer|min:0',

        ], [

            // Mensajes para el estudiante
            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',

            // Mensajes para la modalidad
            'modalidad.required' => 'Debes seleccionar una modalidad.',
            'modalidad.in' => 'La modalidad seleccionada no es válida.',

            // Mensajes para el título
            'titulo.required' => 'El título del trabajo de grado es obligatorio.',
            'titulo.string' => 'El título debe ser un texto válido.',
            'titulo.min' => 'El título debe tener al menos 3 caracteres.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',

            // Mensajes para la fecha de aprobación
            'fecha_aprobacion.required' => 'La fecha de aprobación es obligatoria.',
            'fecha_aprobacion.date' => 'La fecha de aprobación no es válida.',
            'fecha_aprobacion.before_or_equal' => 'La fecha de aprobación no puede ser futura.',

            // Mensajes para director y co-director
            'director_id.required' => 'Debes seleccionar un director.',
            'director_id.exists' => 'El director seleccionado no existe.',
            'co_director_id.exists' => 'El co-director seleccionado no existe.',

            // Mensajes para el estado
            'estado.max' => 'El estado no puede superar los 255 caracteres.',

            // Mensajes para el periodo
            'periodo.max' => 'El periodo cursado no puede superar los 6 caracteres.',

            // Mensajes para el repositorio
            'repositorio.url' => 'Debes ingresar un enlace de repositorio válido.',
            'repositorio.max' => 'El enlace no puede superar los 2000 caracteres.',

            // Mensajes para el posgrado
            'posgrado.max' => 'El nombre del posgrado no puede superar los 255 caracteres.',
            'periodo_admision.max' => 'El periodo de admisión no puede superar los 6 caracteres.',

            // Mensajes para los créditos
            'creditos_cursados.integer' => 'Los créditos cursados deben ser un número entero.',
            'creditos_cursados.min' => 'La cantidad de créditos no puede ser negativa.',
        ]);

        // Actualizar el trabajo de grado
        $thesis->update($validated);

        return redirect()->route('thesis.index')
            ->with('success', 'Trabajo de grado actualizado correctamente.');
    }

    // Eliminar un trabajo de grado
    public function destroy(string $id)
    {
        $thesis = Thesis::findOrFail($id);

        $thesis->delete();

        return redirect()->route('thesis.index')
            ->with('success', 'Trabajo de grado eliminado correctamente.');
    }
}
