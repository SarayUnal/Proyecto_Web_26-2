<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdmissionController extends Controller
{
    // Mostrar todos los perfiles de admisión
    public function index()
    {
        $admission = Admission::with('student')->get();

        return view('admission.index', compact('admission'));
    }

    // Mostrar el formulario para registrar un perfil
    public function create()
    {
        // Solo estudiantes que todavía no tienen perfil de admisión
        $students = Student::whereDoesntHave('admission')->get();

        return view('admission.create', compact('students'));
    }

    // Guardar un nuevo perfil de admisión
    public function store(Request $request)
    {
        $validated = $request->validate([

            // Estudiante asociado al perfil
            'student_id' => 'required|exists:students,id|unique:admission_profiles,student_id',

            // Información académica
            'school' => 'nullable|string|max:255',
            'saber11_score' => 'nullable|numeric|min:0|max:500',
            'admission_score' => 'nullable|numeric|min:0',
            'admission_rank' => 'nullable|integer|min:1',

            // Información de procedencia
            'origin_city' => 'nullable|string|max:255',
            'origin_department' => 'nullable|string|max:255',

            // Información psicosocial
            'oso_results' => 'nullable|string|max:5000',
            'mental_health' => 'nullable|string|max:5000',
            'physical_health' => 'nullable|string|max:5000',

            // Tipos de discapacidad permitidos
            'disability' => [
                'nullable',
                Rule::in([
                    'Física',
                    'Visual',
                    'Auditiva',
                    'Intelectual',
                    'Psicosocial (mental)',
                    'Sordoceguera',
                    'Múltiple',
                    'No aplica'
                ])
            ],

            'pathologies' => 'nullable|string|max:5000',
            'pathologies_registration_date' => 'nullable|date|before_or_equal:today',
            'formal_hobby' => 'nullable|string|max:5000',

            // Información Saber PRO
            'saberpro_date' => 'nullable|date|before_or_equal:today',
            'saberpro_results' => 'nullable|string|max:5000',

        ], [

            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',
            'student_id.unique' => 'Este estudiante ya tiene un perfil de admisión.',

            'school.max' => 'El nombre del colegio no puede superar los 255 caracteres.',

            'saber11_score.numeric' => 'El puntaje Saber 11 debe ser un número.',
            'saber11_score.min' => 'El puntaje Saber 11 no puede ser negativo.',
            'saber11_score.max' => 'El puntaje Saber 11 no puede superar los 500 puntos.',

            'admission_score.numeric' => 'El puntaje de admisión debe ser un número.',
            'admission_score.min' => 'El puntaje de admisión no puede ser negativo.',

            'admission_rank.integer' => 'El puesto de admisión debe ser un número entero.',
            'admission_rank.min' => 'El puesto de admisión debe ser como mínimo 1.',

            'disability.in' => 'Selecciona un tipo de discapacidad válido.',

            'pathologies_registration_date.date' => 'La fecha de registro de patologías no es válida.',
            'pathologies_registration_date.before_or_equal' => 'La fecha de registro no puede ser futura.',

            'saberpro_date.date' => 'La fecha de presentación de Saber PRO no es válida.',
            'saberpro_date.before_or_equal' => 'La fecha de Saber PRO no puede ser futura.',

        ]);

        Admission::create($validated);

        return redirect()->route('admission.index')
            ->with('success', 'El perfil de admisión se registró correctamente.');
    }

    // Mostrar un perfil de admisión específico
  public function show(string $id)
{
    // Buscar el perfil de ingreso
    $admission = Admission::with('student')->findOrFail($id);

    // Redirigir a la ficha única del estudiante
    return redirect()->route('summary', [
        'id' => $admission->student_id
    ]);
}

    // Mostrar el formulario para editar un perfil
   public function edit(string $id)
{
    // Buscar el perfil de ingreso
    $admission = Admission::with('student')->findOrFail($id);

    // Obtener los estudiantes registrados
    $students = Student::all();

    // Enviar los datos a la vista
    return view('admission.edit', compact('admission', 'students'));
}
    // Actualizar un perfil de admisión
    public function update(Request $request, string $id)
    {
        $admission = Admission::findOrFail($id);

        $validated = $request->validate([

            // Se excluye el perfil actual para permitir conservar el mismo estudiante
            'student_id' => [
                'required',
                'exists:students,id',
                Rule::unique('admission_profiles', 'student_id')->ignore($admission->id)
            ],

            // Información académica
            'school' => 'nullable|string|max:255',
            'saber11_score' => 'nullable|numeric|min:0|max:500',
            'admission_score' => 'nullable|numeric|min:0',
            'admission_rank' => 'nullable|integer|min:1',

            // Información de procedencia
            'origin_city' => 'nullable|string|max:255',
            'origin_department' => 'nullable|string|max:255',

            // Información psicosocial
            'oso_results' => 'nullable|string|max:5000',
            'mental_health' => 'nullable|string|max:5000',
            'physical_health' => 'nullable|string|max:5000',

            // Tipos de discapacidad permitidos
            'disability' => [
                'nullable',
                Rule::in([
                    'Física',
                    'Visual',
                    'Auditiva',
                    'Intelectual',
                    'Psicosocial (mental)',
                    'Sordoceguera',
                    'Múltiple',
                    'No aplica'
                ])
            ],

            'pathologies' => 'nullable|string|max:5000',
            'pathologies_registration_date' => 'nullable|date|before_or_equal:today',
            'formal_hobby' => 'nullable|string|max:5000',

            // Información Saber PRO
            'saberpro_date' => 'nullable|date|before_or_equal:today',
            'saberpro_results' => 'nullable|string|max:5000',

        ], [

            'student_id.required' => 'Debes seleccionar un estudiante.',
            'student_id.exists' => 'El estudiante seleccionado no existe.',
            'student_id.unique' => 'Este estudiante ya tiene un perfil de admisión.',

            'school.max' => 'El nombre del colegio no puede superar los 255 caracteres.',

            'saber11_score.numeric' => 'El puntaje Saber 11 debe ser un número.',
            'saber11_score.min' => 'El puntaje Saber 11 no puede ser negativo.',
            'saber11_score.max' => 'El puntaje Saber 11 no puede superar los 500 puntos.',

            'admission_score.numeric' => 'El puntaje de admisión debe ser un número.',
            'admission_score.min' => 'El puntaje de admisión no puede ser negativo.',

            'admission_rank.integer' => 'El puesto de admisión debe ser un número entero.',
            'admission_rank.min' => 'El puesto de admisión debe ser como mínimo 1.',

            'disability.in' => 'Selecciona un tipo de discapacidad válido.',

            'pathologies_registration_date.date' => 'La fecha de registro de patologías no es válida.',
            'pathologies_registration_date.before_or_equal' => 'La fecha de registro no puede ser futura.',

            'saberpro_date.date' => 'La fecha de presentación de Saber PRO no es válida.',
            'saberpro_date.before_or_equal' => 'La fecha de Saber PRO no puede ser futura.',

        ]);

        $admission->update($validated);

        return redirect()->route('admission.show', $admission->id)
            ->with('success', 'El perfil de admisión se actualizó correctamente.');
    }
}
