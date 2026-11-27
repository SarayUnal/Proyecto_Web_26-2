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
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;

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

    public function index(Request $request)
{
    $departamentos = [];
    $ciudades = [];
    $filtros = [
        'documento' => '',
        'departamento' => '',
        'ciudad' => '',
    ];

    if ($this->esDireccion()) {

        // Obtener filtros del formulario.
        $filtros['documento'] = trim($request->input('documento', ''));
        $filtros['departamento'] = trim($request->input('departamento', ''));
        $filtros['ciudad'] = trim($request->input('ciudad', ''));

        // Consulta base de perfiles.
        $consulta = Admission::with('student');

        // Buscar por documento.
        if ($filtros['documento'] !== '') {
            $consulta->whereHas('student', function ($subconsulta) use ($filtros) {
                $subconsulta->where(
                    'documento',
                    'like',
                    '%' . $filtros['documento'] . '%'
                );
            });
        }

        // Filtrar por departamento.
        if ($filtros['departamento'] !== '') {
            $consulta->where('origin_department', $filtros['departamento']);
        }

        // Filtrar por ciudad.
        if ($filtros['ciudad'] !== '') {
            $consulta->where('origin_city', $filtros['ciudad']);
        }

        $admission = $consulta->get();

        // Obtener departamentos disponibles.
        $departamentos = Admission::whereNotNull('origin_department')
            ->where('origin_department', '<>', '')
            ->distinct()
            ->orderBy('origin_department')
            ->pluck('origin_department')
            ->toArray();

        // Obtener ciudades.
        $consultaCiudades = Admission::whereNotNull('origin_city')
            ->where('origin_city', '<>', '');

        // Si se seleccionó departamento, limitar ciudades.
        if ($filtros['departamento'] !== '') {
            $consultaCiudades->where(
                'origin_department',
                $filtros['departamento']
            );
        }

        $ciudades = $consultaCiudades
            ->distinct()
            ->orderBy('origin_city')
            ->pluck('origin_city')
            ->toArray();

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

    return view('admission.index', compact(
        'admission',
        'departamentos',
        'ciudades',
        'filtros'
    ));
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

    // Validar el archivo seleccionado.
    $request->validate([
        'archivo_excel' => 'required|file|mimes:xlsx,xls,csv|max:10240',
    ], [
        'archivo_excel.required' => 'Debes seleccionar un archivo.',
        'archivo_excel.file' => 'El archivo seleccionado no es válido.',
        'archivo_excel.mimes' => 'El archivo debe tener formato XLSX, XLS o CSV.',
        'archivo_excel.max' => 'El archivo no puede superar los 10 MB.',
    ]);

    $archivo = $request->file('archivo_excel');

    /*
    |--------------------------------------------------------------------------
    | 1. Comprobar los encabezados del archivo
    |--------------------------------------------------------------------------
    */

    try {

        $documentoExcel = IOFactory::load($archivo->getRealPath());

        // Obtener específicamente la hoja Admitidos.
        $hoja = $documentoExcel->getSheetByName('Admitidos');

        if (!$hoja) {

            $documentoExcel->disconnectWorksheets();
            unset($documentoExcel);

            return back()->with(
                'error',
                'El archivo no contiene una hoja llamada Admitidos.'
            );
        }

        $ultimaColumna = $hoja->getHighestDataColumn();

        $encabezados = $hoja->rangeToArray(
            'A1:' . $ultimaColumna . '1',
            null,
            true,
            true,
            false
        )[0] ?? [];

        // Normalizar encabezados.
        $encabezados = array_map(function ($encabezado) {
            return Str::slug(trim((string) $encabezado), '_');
        }, $encabezados);

        // Liberar memoria.
        $documentoExcel->disconnectWorksheets();
        unset($documentoExcel);

    } catch (\Throwable $e) {

        return back()->with(
            'error',
            'No fue posible leer el archivo. Verifica que sea un Excel o CSV válido.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Verificar las columnas obligatorias
    |--------------------------------------------------------------------------
    */

    $columnasRequeridas = [
        'documento',
    ];

    $faltantes = array_diff(
        $columnasRequeridas,
        $encabezados
    );

    if (!empty($faltantes)) {

        return back()->with(
            'error',
            'El archivo no contiene las columnas obligatorias. Faltan: '
            . implode(', ', $faltantes)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Importar exclusivamente la hoja Admitidos
    |--------------------------------------------------------------------------
    */

    try {

        HeadingRowFormatter::default('slug');

        $importacion = new AdmissionImport();

        Excel::import(
            $importacion,
            $archivo
        );

        return redirect()
            ->route('admission.index')
            ->with('success', 'Importación finalizada.')
            ->with('import_resumen', [
                'importados' => $importacion->importados,
                'actualizados' => $importacion->actualizados,
                'omitidos' => $importacion->omitidos,
            ])
            ->with('import_errores', $importacion->errores);

    } catch (\Throwable $e) {

        return redirect()
            ->route('admission.index')
            ->with(
                'error',
                'Ocurrió un problema al procesar el archivo Excel. Verifica su contenido e inténtalo nuevamente.'
            );
    }
}


}
