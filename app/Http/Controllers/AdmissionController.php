<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Student;
use App\Models\Role;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Imports\AdmissionImport;
use Maatwebsite\Excel\Facades\Excel;

class AdmissionController extends Controller
{
    // =====================================================
    // VERIFICAR ROLES
    // =====================================================

    private function esDireccion()
    {
        $rol = Role::where('nombre', 'Dirección')->first();

        return auth()->check()
            && $rol
            && auth()->user()->id_rol == $rol->id;
    }

    private function esEstudiante()
    {
        $rol = Role::where('nombre', 'Estudiante')->first();

        return auth()->check()
            && $rol
            && auth()->user()->id_rol == $rol->id;
    }

    private function esProfesor()
    {
        $rol = Role::where('nombre', 'Profesor')->first();

        return auth()->check()
            && $rol
            && auth()->user()->id_rol == $rol->id;
    }

    private function profesorActual()
    {
        return Teacher::where('id_usuario', auth()->id())->first();
    }

    private function estudianteAsignadoAlProfesor($student)
    {
        $profesor = $this->profesorActual();

        if (!$profesor) {
            return false;
        }

        return $student->thesis()
            ->where(function ($consulta) use ($profesor) {
                $consulta->where('director_id', $profesor->id)
                    ->orWhere('co_director_id', $profesor->id);
            })
            ->exists();
    }

    // =====================================================
    // MOSTRAR PERFILES DE INGRESO Y EGRESO
    // =====================================================

    public function index()
    {
        if ($this->esDireccion()) {

            // Dirección consulta todos los perfiles.
            $admission = Admission::with('student')->get();

        } elseif ($this->esEstudiante()) {

            // Estudiante consulta únicamente su perfil.
            $admission = Admission::with('student')
                ->whereHas('student', function ($consulta) {
                    $consulta->where('id_usuario', auth()->id());
                })
                ->get();

        } elseif ($this->esProfesor()) {

            // Profesor consulta perfiles de estudiantes asignados.
            $profesor = $this->profesorActual();

            if (!$profesor) {
                abort(403, 'No tiene un perfil de profesor asociado.');
            }

            // Se limita la consulta a campos académicos.
            $admission = Admission::select(
                'id',
                'student_id',
                'school',
                'saber11_score',
                'admission_score',
                'admission_rank'
            )
                ->with('student')
                ->whereHas('student.thesis', function ($consulta) use ($profesor) {
                    $consulta->where('director_id', $profesor->id)
                        ->orWhere('co_director_id', $profesor->id);
                })
                ->get();

        } else {
            abort(403, 'No tiene permiso para consultar estos perfiles.');
        }

        return view('admission.index', compact('admission'));
    }

    // =====================================================
    // MOSTRAR FORMULARIO DE CREACIÓN
    // =====================================================

    public function create()
    {
        if ($this->esDireccion()) {

            // Dirección puede seleccionar estudiantes sin perfil.
            $students = Student::whereDoesntHave('admission')->get();

            return view('admission.create', compact('students'));

        } elseif ($this->esEstudiante()) {

            // El estudiante solo puede crear su propio perfil.
            $student = Student::where('id_usuario', auth()->id())
                ->first();

            if (!$student) {
                abort(403, 'No tienes un perfil estudiantil asociado.');
            }

            if ($student->admission) {
                return redirect()->route('admission.index')
                    ->with('error', 'Ya tienes un perfil de ingreso y egreso registrado.');
            }

            $students = collect([$student]);

            return view('admission.create', compact('students'));
        }

        abort(403, 'No tienes permiso para registrar perfiles.');
    }

    // =====================================================
    // REGISTRAR UN PERFIL
    // =====================================================

    public function store(Request $request)
    {
        if (!$this->esDireccion() && !$this->esEstudiante()) {
            abort(403, 'No tienes permiso para registrar perfiles.');
        }

        if ($this->esDireccion()) {

            $datos = $request->validate([
                'student_id' => 'required|exists:students,id|unique:admission_profiles,student_id',

                'admission_score' => 'nullable|numeric|min:0',
                'admission_rank' => 'nullable|integer|min:1',

                'origin_city' => 'nullable|string|max:255',
                'origin_department' => 'nullable|string|max:255',

                'oso_results' => 'nullable|string|max:5000',
                'mental_health' => 'nullable|string|max:5000',
                'physical_health' => 'nullable|string|max:5000',
            ], [
                'student_id.required' => 'Debes seleccionar un estudiante.',
                'student_id.exists' => 'El estudiante seleccionado no existe.',
                'student_id.unique' => 'Este estudiante ya tiene un perfil de ingreso y egreso.',
                'admission_score.numeric' => 'El puntaje de admisión debe ser un número.',
                'admission_score.min' => 'El puntaje de admisión no puede ser negativo.',
                'admission_rank.integer' => 'El puesto de admisión debe ser un número entero.',
                'admission_rank.min' => 'El puesto de admisión debe ser como mínimo 1.',
            ]);

            $student = Student::findOrFail($datos['student_id']);

        } else {

            $student = Student::where('id_usuario', auth()->id())
                ->first();

            if (!$student) {
                abort(403, 'No tienes un perfil estudiantil asociado.');
            }

            if ($student->admission) {
                return back()->with('error', 'Ya tienes un perfil registrado.');
            }

            $datos = $request->validate([
                'school' => 'nullable|string|max:255',
                'saber11_score' => 'nullable|numeric|min:0|max:500',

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

                'saberpro_date' => 'nullable|date|before_or_equal:today',
                'saberpro_results' => 'nullable|string|max:5000',
            ], [
                'school.max' => 'El nombre del colegio no puede superar los 255 caracteres.',
                'saber11_score.numeric' => 'El puntaje Saber 11 debe ser un número.',
                'saber11_score.min' => 'El puntaje Saber 11 no puede ser negativo.',
                'saber11_score.max' => 'El puntaje Saber 11 no puede superar los 500 puntos.',
                'disability.in' => 'Selecciona un tipo de discapacidad válido.',
                'pathologies_registration_date.date' => 'La fecha de registro de patologías no es válida.',
                'pathologies_registration_date.before_or_equal' => 'La fecha de registro no puede ser futura.',
                'saberpro_date.date' => 'La fecha de presentación de Saber PRO no es válida.',
                'saberpro_date.before_or_equal' => 'La fecha de Saber PRO no puede ser futura.',
            ]);
        }

        $datos['student_id'] = $student->id;

        Admission::create($datos);

        return redirect()->route('admission.index')
    ->with('success', 'Perfil de ingreso registrado correctamente.');
    }

    // =====================================================
    // MOSTRAR UN PERFIL
    // =====================================================

    public function show(string $id)
    {
        $admission = Admission::with('student')->findOrFail($id);

        $student = $admission->student;

        if ($this->esDireccion()) {
            return redirect()->route('summary', [
                'id' => $student->id
            ]);
        }

        if ($this->esEstudiante() && $student->id_usuario == auth()->id()) {
            return redirect()->route('summary', [
                'id' => $student->id
            ]);
        }

        if ($this->esProfesor() && $this->estudianteAsignadoAlProfesor($student)) {
            return redirect()->route('summary', [
                'id' => $student->id
            ]);
        }

        abort(403, 'No tienes permiso para consultar este perfil.');
    }

    // =====================================================
    // MOSTRAR FORMULARIO DE EDICIÓN
    // =====================================================

    public function edit(string $id)
    {
        $admission = Admission::with('student')->findOrFail($id);

        $student = $admission->student;

        if ($this->esDireccion()) {

            // Se conserva el estudiante asociado al perfil.
            $students = collect([$student]);

        } elseif ($this->esEstudiante() && $student->id_usuario == auth()->id()) {

            // El estudiante solo puede modificar su propio perfil.
            $students = collect([$student]);

        } else {
            abort(403, 'No tienes permiso para modificar este perfil.');
        }

        return view('admission.edit', compact('admission', 'students'));
    }

    // =====================================================
    // ACTUALIZAR UN PERFIL
    // =====================================================

    public function update(Request $request, string $id)
    {
        $admission = Admission::with('student')->findOrFail($id);

        $student = $admission->student;

        if ($this->esDireccion()) {

            // Dirección puede modificar los campos editables
            // institucionales y complementarios del perfil.
            $datos = $request->validate([
                'school' => 'nullable|string|max:255',
                'saber11_score' => 'nullable|numeric|min:0|max:500',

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

                'saberpro_date' => 'nullable|date|before_or_equal:today',
                'saberpro_results' => 'nullable|string|max:5000',

                'oso_results' => 'nullable|string|max:5000',
                'mental_health' => 'nullable|string|max:5000',
                'physical_health' => 'nullable|string|max:5000',

            ], [
                'school.max' => 'El nombre del colegio no puede superar los 255 caracteres.',
                'saber11_score.numeric' => 'El puntaje Saber 11 debe ser un número.',
                'saber11_score.min' => 'El puntaje Saber 11 no puede ser negativo.',
                'saber11_score.max' => 'El puntaje Saber 11 no puede superar los 500 puntos.',
                'disability.in' => 'Selecciona un tipo de discapacidad válido.',
                'pathologies_registration_date.date' => 'La fecha de registro de patologías no es válida.',
                'pathologies_registration_date.before_or_equal' => 'La fecha de registro no puede ser futura.',
                'saberpro_date.date' => 'La fecha de presentación de Saber PRO no es válida.',
                'saberpro_date.before_or_equal' => 'La fecha de Saber PRO no puede ser futura.',
            ]);

        } elseif ($this->esEstudiante() && $student->id_usuario == auth()->id()) {

            // Estudiante actualiza únicamente sus propios datos.
            $datos = $request->validate([
                'school' => 'nullable|string|max:255',
                'saber11_score' => 'nullable|numeric|min:0|max:500',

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

                'saberpro_date' => 'nullable|date|before_or_equal:today',
                'saberpro_results' => 'nullable|string|max:5000',

            ], [
                'school.max' => 'El nombre del colegio no puede superar los 255 caracteres.',
                'saber11_score.numeric' => 'El puntaje Saber 11 debe ser un número.',
                'saber11_score.min' => 'El puntaje Saber 11 no puede ser negativo.',
                'saber11_score.max' => 'El puntaje Saber 11 no puede superar los 500 puntos.',
                'disability.in' => 'Selecciona un tipo de discapacidad válido.',
                'pathologies_registration_date.date' => 'La fecha de registro de patologías no es válida.',
                'pathologies_registration_date.before_or_equal' => 'La fecha de registro no puede ser futura.',
                'saberpro_date.date' => 'La fecha de presentación de Saber PRO no es válida.',
                'saberpro_date.before_or_equal' => 'La fecha de Saber PRO no puede ser futura.',
            ]);

        } else {
            abort(403, 'No tienes permiso para modificar este perfil.');
        }

        // No se permite cambiar el estudiante asociado.
        // Tampoco se modifican los datos provenientes de Admitidos.xlsx.
        $admission->update($datos);

        return redirect()->route('admission.index')
    ->with('success', 'Perfil de ingreso actualizado correctamente.');
    }

// =====================================================
// IMPORTAR PERFILES DESDE EXCEL
// =====================================================

public function import(Request $request)
{
    // Únicamente Dirección puede importar archivos.
    if (!$this->esDireccion()) {
        abort(403, 'No tienes permiso para importar archivos.');
    }

    $request->validate([
        'archivo_excel' => 'required|file|mimes:xlsx,xls,csv|max:10240',
    ], [
        'archivo_excel.required' => 'Debes seleccionar un archivo.',
        'archivo_excel.file' => 'El archivo seleccionado no es válido.',
        'archivo_excel.mimes' => 'El archivo debe tener formato XLSX, XLS o CSV.',
        'archivo_excel.max' => 'El archivo no puede superar los 10 MB.',
    ]);

    $importacion = new AdmissionImport();

    Excel::import(
        $importacion,
        $request->file('archivo_excel')
    );

    return redirect()
        ->route('admission.index')
        ->with(
            'success',
            'Importación completada. Nuevos perfiles: '
            . $importacion->importados
            . '. Perfiles actualizados: '
            . $importacion->actualizados
            . '. Filas omitidas: '
            . $importacion->omitidos
            . '.'
        );
}

}
