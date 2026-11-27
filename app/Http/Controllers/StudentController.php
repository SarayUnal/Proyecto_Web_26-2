<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Imports\StudentImport;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use Illuminate\Support\Str;
use App\Http\Controllers\AcademicHistoryController;

class StudentController extends Controller
{
    private $sexos = [
        'Masculino',
        'Femenino',
        'Intersexual',
        'Otro',
        'Prefiero no decirlo'
    ];

    private $generos = [
        'Mujer',
        'Hombre',
        'Mujer trans',
        'Hombre trans',
        'Persona no binaria',
        'Otro',
        'Prefiero no decirlo'
    ];

    private $subaccesos = [
        'PAES – INDÍGENA',
        'PAES - MEJOR BACHILLER',
        'PAES – MUNICIPIO',
        'PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL',
        'PAET – MANIZALES',
        'PEAMA – AMAZONÍA',
        'PEAMA – ORINOQUÍA',
        'PEAMA - TUMACO',
        'REGULAR DE PREGRADO',
        'VÍCTIMAS DEL CONFLICTO ARMADO',
        'No aplica'
    ];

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
        $usuario = auth()->user();

        if (!$usuario) {
            return false;
        }

        return $usuario->role &&
            strtolower(trim($usuario->role->nombre)) === 'profesor';
    }

    private function profesorActual()
    {
        return Teacher::where('id_usuario', auth()->id())->first();
    }

    // =====================================================
    // OBTENER NOMBRE DEL PROFESOR
    // =====================================================

    private function nombreProfesorActual()
    {
        $profesor = $this->profesorActual();

        if (!$profesor) {
            return null;
        }

        return trim(implode(' ', array_filter([
            $profesor->first_name,
            $profesor->last_name,
            $profesor->second_name
        ])));
    }

    // =====================================================
    // OBTENER ESTUDIANTES RELACIONADOS CON EL PROFESOR
    // =====================================================

    private function estudiantesDelProfesor()
    {
        $profesor = $this->profesorActual();
        $nombreProfesor = $this->nombreProfesorActual();

        if (!$profesor) {
            abort(403, 'No tiene un perfil de profesor asociado.');
        }

        return Student::where(function ($consulta) use ($profesor, $nombreProfesor) {

            // Estudiantes donde el profesor es director o codirector.
            $consulta->whereHas('thesis', function ($tesis) use ($profesor) {
                $tesis->where('director_id', $profesor->id)
                    ->orWhere('co_director_id', $profesor->id);
            });

            // Estudiantes que tienen tutorías con el profesor.
            $consulta->orWhereHas('interventions', function ($tutorias) use ($profesor) {
                $tutorias->where('teacher_id', $profesor->id);
            });

            // Estudiantes cuyas prácticas tienen asignado al profesor.
            $consulta->orWhereHas('practices', function ($practicas) use ($profesor) {
                $practicas->where('teacher_id', $profesor->id);
            });

            // Estudiantes con interacciones interdisciplinarias.
            if ($nombreProfesor) {
                $consulta->orWhereHas('interdisciplinaryInteractions', function ($interacciones) use ($nombreProfesor) {
                    $interacciones->where('docente_relacionado', $nombreProfesor);
                });
            }
        });
    }

    // =====================================================
    // VERIFICAR SI UN ESTUDIANTE ESTÁ ASIGNADO AL PROFESOR
    // =====================================================

    private function estudianteAsignadoAlProfesor($student)
    {
        return $this->estudiantesDelProfesor()
            ->where('students.id', $student->id)
            ->exists();
    }

    // =====================================================
    // MOSTRAR INFORMACIÓN GENERAL DE ESTUDIANTES
    // =====================================================

    public function index()
    {
        if ($this->esDireccion()) {

            $students = Student::with('user')->get();

        } elseif ($this->esEstudiante()) {

            $students = Student::with('user')
                ->where('id_usuario', auth()->id())
                ->get();

        } elseif ($this->esProfesor()) {

            $students = $this->estudiantesDelProfesor()
                ->with('user')
                ->get();

        } else {
            abort(403, 'No tiene permiso para consultar esta información.');
        }

        return view('students.index', compact('students'));
    }

    // =====================================================
    // MOSTRAR FORMULARIO DE CREACIÓN
    // =====================================================

    public function create()
    {
        if (!$this->esDireccion()) {
            abort(403, 'No tiene permiso para registrar estudiantes.');
        }

        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        return view('students.create', [
            'fechaMaxima' => $fechaMaxima,
            'sexos' => $this->sexos,
            'generos' => $this->generos,
            'subaccesos' => $this->subaccesos,
        ]);
    }

    // =====================================================
    // REGISTRAR UN ESTUDIANTE Y CREAR SU USUARIO
    // LOGIN Y CORREO AUTOMÁTICOS
    // =====================================================

    public function store(Request $request)
    {
        if (!$this->esDireccion()) {
            abort(403, 'No tiene permiso para registrar estudiantes.');
        }

        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        $datos = $request->validate([
            'documento' => 'required|string|min:5|max:30|unique:students,documento',
            'nombre' => 'required|string|min:2|max:255',
            'primer_apellido' => 'required|string|min:2|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'required|date|before_or_equal:' . $fechaMaxima,
            'sexo' => ['required', Rule::in($this->sexos)],
            'genero' => ['nullable', Rule::in($this->generos)],
            'acceso' => 'required|in:Examen de Admisión,Traslado',
            'subacceso' => ['nullable', Rule::in($this->subaccesos)],
            'estrato' => 'nullable|integer|min:1|max:6',
            'PBM' => 'nullable|numeric|min:0|max:100',
            'matriculas' => 'nullable|integer|min:0',
            'tipo_colegio' => 'nullable|in:OFI,PRV',
            'ano_terminacion_colegio' => 'nullable|integer|min:1900|max:' . date('Y'),
        ], [
            'documento.required' => 'El documento es obligatorio.',
            'documento.min' => 'El documento debe tener mínimo 5 caracteres.',
            'documento.max' => 'El documento no puede superar los 30 caracteres.',
            'documento.unique' => 'Este documento ya se encuentra registrado.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener mínimo 2 caracteres.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'primer_apellido.min' => 'El primer apellido debe tener mínimo 2 caracteres.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'Ingrese una fecha de nacimiento válida.',
            'fecha_nacimiento.before_or_equal' => 'El estudiante debe tener mínimo 15 años.',
            'sexo.required' => 'Seleccione una opción para el sexo.',
            'sexo.in' => 'La opción de sexo seleccionada no es válida.',
            'genero.in' => 'La opción de género seleccionada no es válida.',
            'acceso.required' => 'Seleccione el tipo de acceso.',
            'acceso.in' => 'El tipo de acceso seleccionado no es válido.',
            'subacceso.in' => 'El subacceso seleccionado no es válido.',
            'estrato.integer' => 'El estrato debe ser un número entero.',
            'estrato.min' => 'El estrato mínimo es 1.',
            'estrato.max' => 'El estrato máximo es 6.',
            'PBM.numeric' => 'El PBM debe ser un valor numérico.',
            'PBM.min' => 'El PBM no puede ser negativo.',
            'PBM.max' => 'El PBM máximo permitido es 100.',
            'matriculas.integer' => 'La cantidad de matrículas debe ser un número entero.',
            'matriculas.min' => 'La cantidad de matrículas no puede ser negativa.',
            'tipo_colegio.in' => 'Seleccione un tipo de colegio válido.',
            'ano_terminacion_colegio.integer' => 'El año de terminación debe ser un número entero.',
            'ano_terminacion_colegio.min' => 'El año de terminación no puede ser anterior a 1900.',
            'ano_terminacion_colegio.max' => 'El año de terminación no puede ser futuro.',
        ]);

        $rol = Role::where('nombre', 'Estudiante')->firstOrFail();

        // =====================================================
        // GENERAR LOGIN AUTOMÁTICO
        // PRIMERA LETRA DEL NOMBRE + PRIMER APELLIDO
        // =====================================================

        $primeraLetra = mb_substr(
            trim($datos['nombre']),
            0,
            1,
            'UTF-8'
        );

        $loginBase = mb_strtolower(
            $primeraLetra . trim($datos['primer_apellido']),
            'UTF-8'
        );

        $loginBase = Str::ascii($loginBase);
        $loginBase = preg_replace('/[^a-zA-Z0-9]/', '', $loginBase);
        $loginBase = strtolower($loginBase);

        if (empty($loginBase)) {
            return back()->withInput()->withErrors([
                'nombre' => 'No fue posible generar el login a partir del nombre y apellido.'
            ]);
        }

        $login = $loginBase;
        $contador = 1;

        while (User::where('login', $login)->exists()) {
            $login = $loginBase . $contador;
            $contador++;
        }

        $email = $login . '@unal.edu.co';

        // =====================================================
        // CREAR USUARIO Y ESTUDIANTE EN UNA TRANSACCIÓN
        // =====================================================

        DB::transaction(function () use ($datos, $rol, $login, $email) {

            $usuario = User::create([
                'id_rol' => $rol->id,
                'login' => $login,
                'email' => $email,
                'password' => Hash::make($datos['documento']),
            ]);

            Student::create([
                'id_usuario' => $usuario->id,
                'documento' => $datos['documento'],
                'nombre' => $datos['nombre'],
                'primer_apellido' => $datos['primer_apellido'],
                'segundo_apellido' => $datos['segundo_apellido'] ?? null,
                'fecha_nacimiento' => $datos['fecha_nacimiento'],
                'sexo' => $datos['sexo'],
                'genero' => $datos['genero'] ?? null,
                'acceso' => $datos['acceso'],
                'subacceso' => $datos['subacceso'] ?? null,
                'estrato' => $datos['estrato'] ?? null,
                'PBM' => $datos['PBM'] ?? null,
                'matriculas' => $datos['matriculas'] ?? null,
                'tipo_colegio' => $datos['tipo_colegio'] ?? null,
                'ano_terminacion_colegio' => $datos['ano_terminacion_colegio'] ?? null,
                'estado' => 'Activo',
            ]);
        });

        return redirect()->route('students.index')
            ->with(
                'success',
                'Estudiante registrado correctamente. Login generado: ' . $login .
                '. Correo institucional: ' . $email .
                '. La contraseña inicial corresponde al documento.'
            );
    }

    // =====================================================
    // MOSTRAR FORMULARIO DE EDICIÓN
    // =====================================================

    public function edit(Student $student)
    {
        $esDireccion = $this->esDireccion();
        $esEstudiante = $this->esEstudiante();

        if (!$esDireccion) {
            if (!$esEstudiante || $student->id_usuario != auth()->id()) {
                abort(403, 'No tiene permiso para modificar este estudiante.');
            }
        }

        $student->load('user');

        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        return view('students.edit', [
            'student' => $student,
            'fechaMaxima' => $fechaMaxima,
            'sexos' => $this->sexos,
            'generos' => $this->generos,
            'subaccesos' => $this->subaccesos,
            'esDireccion' => $esDireccion,
            'esEstudiante' => $esEstudiante,
        ]);
    }

    // =====================================================
    // ACTUALIZAR LOS DATOS DE UN ESTUDIANTE
    // =====================================================

    public function update(Request $request, Student $student)
    {
        $esDireccion = $this->esDireccion();
        $esEstudiante = $this->esEstudiante();

        if (!$esDireccion) {
            if (!$esEstudiante || $student->id_usuario != auth()->id()) {
                abort(403, 'No tiene permiso para modificar este estudiante.');
            }
        }

        $usuario = User::findOrFail($student->id_usuario);

        // =====================================================
        // ACTUALIZACIÓN REALIZADA POR EL ESTUDIANTE
        // =====================================================

        if ($esEstudiante) {

            $fechaMaxima = now()->subYears(15)->format('Y-m-d');

            $datos = $request->validate([
                'nombre' => 'required|string|min:2|max:255',
                'primer_apellido' => 'required|string|min:2|max:255',
                'segundo_apellido' => 'nullable|string|max:255',

                // CORRECCIÓN: AHORA EL ESTUDIANTE PUEDE ACTUALIZAR
                // SU FECHA DE NACIMIENTO.
                'fecha_nacimiento' => [
                    'required',
                    'date',
                    'before_or_equal:' . $fechaMaxima,
                ],

                'sexo' => ['required', Rule::in($this->sexos)],
                'genero' => ['nullable', Rule::in($this->generos)],
                'estrato' => 'nullable|integer|min:1|max:6',

                'correo' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($usuario->id),
                ],
            ], [
                'nombre.required' => 'El nombre es obligatorio.',
                'nombre.min' => 'El nombre debe tener mínimo 2 caracteres.',
                'primer_apellido.required' => 'El primer apellido es obligatorio.',
                'primer_apellido.min' => 'El primer apellido debe tener mínimo 2 caracteres.',
                'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
                'fecha_nacimiento.date' => 'Ingrese una fecha de nacimiento válida.',
                'fecha_nacimiento.before_or_equal' => 'Debes tener mínimo 15 años.',
                'sexo.required' => 'Seleccione una opción para el sexo.',
                'sexo.in' => 'La opción de sexo seleccionada no es válida.',
                'genero.in' => 'La opción de género seleccionada no es válida.',
                'estrato.integer' => 'El estrato debe ser un número entero.',
                'estrato.min' => 'El estrato mínimo es 1.',
                'estrato.max' => 'El estrato máximo es 6.',
                'correo.required' => 'El correo electrónico es obligatorio.',
                'correo.email' => 'Ingrese un correo electrónico válido.',
                'correo.unique' => 'Este correo electrónico ya está registrado.',
            ]);

            $student->update([
                'nombre' => $datos['nombre'],
                'primer_apellido' => $datos['primer_apellido'],
                'segundo_apellido' => $datos['segundo_apellido'] ?? null,

                // GUARDAR FECHA DE NACIMIENTO EN LA BASE DE DATOS.
                'fecha_nacimiento' => $datos['fecha_nacimiento'],

                'sexo' => $datos['sexo'],
                'genero' => $datos['genero'] ?? null,
                'estrato' => $datos['estrato'] ?? null,
            ]);

            $usuario->update([
                'email' => $datos['correo'],
            ]);

            return redirect()->route('students.index')
                ->with('success', 'Tus datos personales se actualizaron correctamente.');
        }

        // =====================================================
        // ACTUALIZACIÓN REALIZADA POR DIRECCIÓN
        // =====================================================

        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        $datos = $request->validate([
            'documento' => [
                'required',
                'string',
                'min:5',
                'max:30',
                Rule::unique('students', 'documento')->ignore($student->id),
            ],
            'nombre' => 'required|string|min:2|max:255',
            'primer_apellido' => 'required|string|min:2|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'required|date|before_or_equal:' . $fechaMaxima,
            'sexo' => ['required', Rule::in($this->sexos)],
            'genero' => ['nullable', Rule::in($this->generos)],
            'acceso' => 'required|in:Examen de Admisión,Traslado',
            'subacceso' => ['nullable', Rule::in($this->subaccesos)],
            'estrato' => 'nullable|integer|min:1|max:6',
            'PBM' => 'nullable|numeric|min:0|max:100',
            'matriculas' => 'nullable|integer|min:0',
            'tipo_colegio' => 'nullable|in:OFI,PRV',
            'ano_terminacion_colegio' => 'nullable|integer|min:1900|max:' . date('Y'),
            'login' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'login')->ignore($usuario->id),
            ],
            'correo' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuario->id),
            ],
            'estado' => 'required|in:Activo,Inactivo',
        ], [
            'documento.required' => 'El documento es obligatorio.',
            'documento.min' => 'El documento debe tener mínimo 5 caracteres.',
            'documento.max' => 'El documento no puede superar los 30 caracteres.',
            'documento.unique' => 'Este documento ya se encuentra registrado.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.min' => 'El nombre debe tener mínimo 2 caracteres.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'primer_apellido.min' => 'El primer apellido debe tener mínimo 2 caracteres.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'Ingrese una fecha de nacimiento válida.',
            'fecha_nacimiento.before_or_equal' => 'El estudiante debe tener mínimo 15 años.',
            'sexo.required' => 'Seleccione una opción para el sexo.',
            'sexo.in' => 'La opción de sexo seleccionada no es válida.',
            'genero.in' => 'La opción de género seleccionada no es válida.',
            'acceso.required' => 'Seleccione el tipo de acceso.',
            'acceso.in' => 'El tipo de acceso seleccionado no es válido.',
            'subacceso.in' => 'El subacceso seleccionado no es válido.',
            'estrato.integer' => 'El estrato debe ser un número entero.',
            'estrato.min' => 'El estrato mínimo es 1.',
            'estrato.max' => 'El estrato máximo es 6.',
            'PBM.numeric' => 'El PBM debe ser un valor numérico.',
            'PBM.min' => 'El PBM no puede ser negativo.',
            'PBM.max' => 'El PBM máximo permitido es 100.',
            'matriculas.integer' => 'La cantidad de matrículas debe ser un número entero.',
            'matriculas.min' => 'La cantidad de matrículas no puede ser negativa.',
            'tipo_colegio.in' => 'Seleccione un tipo de colegio válido.',
            'ano_terminacion_colegio.integer' => 'El año de terminación debe ser un número entero.',
            'ano_terminacion_colegio.min' => 'El año de terminación no puede ser anterior a 1900.',
            'ano_terminacion_colegio.max' => 'El año de terminación no puede ser futuro.',
            'login.required' => 'El nombre de usuario es obligatorio.',
            'login.unique' => 'Este nombre de usuario ya está registrado.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Ingrese un correo electrónico válido.',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'Seleccione un estado válido.',
        ]);

        $student->update([
            'documento' => $datos['documento'],
            'nombre' => $datos['nombre'],
            'primer_apellido' => $datos['primer_apellido'],
            'segundo_apellido' => $datos['segundo_apellido'] ?? null,
            'fecha_nacimiento' => $datos['fecha_nacimiento'],
            'sexo' => $datos['sexo'],
            'genero' => $datos['genero'] ?? null,
            'acceso' => $datos['acceso'],
            'subacceso' => $datos['subacceso'] ?? null,
            'estrato' => $datos['estrato'] ?? null,
            'PBM' => $datos['PBM'] ?? null,
            'matriculas' => $datos['matriculas'] ?? null,
            'tipo_colegio' => $datos['tipo_colegio'] ?? null,
            'ano_terminacion_colegio' => $datos['ano_terminacion_colegio'] ?? null,
            'estado' => $datos['estado'],
        ]);

        $usuario->update([
            'login' => $datos['login'],
            'email' => $datos['correo'],
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Datos del estudiante actualizados correctamente.');
    }

    // =====================================================
    // BUSCAR ESTUDIANTES
    // =====================================================

    public function search(Request $request)
    {
        $documento = $request->input('documento');
        $estado = $request->input('estado');
        $semestre = $request->input('semestre');
        $tipoSolicitud = $request->input('tipo_solicitud');

        if ($this->esDireccion()) {

            $consulta = Student::with('user');

        } elseif ($this->esProfesor()) {

            $consulta = $this->estudiantesDelProfesor()
                ->with('user');

        } elseif ($this->esEstudiante()) {

            $student = Student::where('id_usuario', auth()->id())
                ->firstOrFail();

            return redirect()->route('summary', $student->id);

        } else {

            abort(403, 'No tiene permiso para buscar estudiantes.');
        }

        if ($documento) {
            $consulta->where('documento', 'like', '%' . $documento . '%');
        }

        if ($estado) {
            $consulta->where('estado', $estado);
        }

        if ($semestre !== null && $semestre !== '') {
            $consulta->where('matriculas', $semestre);
        }

        if ($tipoSolicitud) {

            $consulta->whereIn('id', function ($subconsulta) use ($tipoSolicitud) {

                $subconsulta->select('student_id')
                    ->from('requests')
                    ->where('tipo', trim($tipoSolicitud));

            });
        }

        $students = $consulta
            ->orderBy('documento')
            ->get();

        $tiposSolicitud = [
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

        return view('search', compact(
            'students',
            'documento',
            'estado',
            'semestre',
            'tipoSolicitud',
            'tiposSolicitud'
        ));
    }


// =====================================================
// PERFIL INTEGRAL DEL ESTUDIANTE
// =====================================================

public function summary($id, Request $request)
{
    $student = Student::with([
        'user',
        'interventions.teacher',
        'requests',
        'practices.teacher',
        'interdisciplinaryInteractions',
        'admission',
        'thesis.director',
        'thesis.coDirector'
    ])->findOrFail($id);

    $esProfesor = $this->esProfesor();
    $esDireccion = $this->esDireccion();
    $esEstudiante = $this->esEstudiante();

    // =====================================================
    // VALIDAR PERMISOS DE ACCESO
    // =====================================================

    $accesoPermitido = false;

    if ($esDireccion) {

        $accesoPermitido = true;

    } elseif ($esEstudiante) {

        $estudianteActual = Student::where(
            'id_usuario',
            auth()->id()
        )->first();

        if ($estudianteActual && $estudianteActual->id == $student->id) {
            $accesoPermitido = true;
        }

    } elseif ($esProfesor) {

        if ($this->estudianteAsignadoAlProfesor($student)) {
            $accesoPermitido = true;
        }

    }

    if (!$accesoPermitido) {
        abort(403, 'No tiene permiso para consultar este perfil estudiantil.');
    }

    // =====================================================
    // OBTENER HISTORIA ACADÉMICA DE LA API
    // =====================================================

    $historialAcademico = null;
    $anio = (int) $request->query('anio', now()->year);

    if (!$esProfesor) {

        $request->validate([
            'anio' => 'nullable|integer|min:2022|max:' . now()->year
        ]);

        $historialAcademico = app(AcademicHistoryController::class)
            ->obtenerHistorialEstudiante(
                $student->documento,
                $anio
            );
    }

    // =====================================================
    // ENVIAR INFORMACIÓN A LA VISTA
    // =====================================================

    return view('summary', compact(
        'student',
        'esProfesor',
        'historialAcademico',
        'anio'
    ));
}

    // =====================================================
    // IMPORTAR ESTUDIANTES
    // =====================================================

    public function import(Request $request)
    {
        if (!$this->esDireccion()) {
            abort(403, 'No tiene permiso para importar estudiantes.');
        }

        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls|max:5120',
        ], [
            'archivo.required' => 'Debe seleccionar un archivo Excel.',
            'archivo.file' => 'El archivo seleccionado no es válido.',
            'archivo.mimes' => 'El archivo debe ser Excel (.xlsx o .xls).',
            'archivo.max' => 'El archivo no puede superar los 5 MB.',
        ]);

        $archivo = $request->file('archivo');

        // =====================================================
        // 1. VERIFICAR ENCABEZADOS
        // =====================================================

        try {

            $documentoExcel = IOFactory::load($archivo->getRealPath());

            $hoja = $documentoExcel->getActiveSheet();

            $ultimaColumna = $hoja->getHighestColumn();

            $encabezados = $hoja->rangeToArray(
                'A1:' . $ultimaColumna . '1',
                null,
                true,
                true,
                false
            )[0] ?? [];

            $encabezados = array_map(function ($encabezado) {
                return Str::slug(trim((string) $encabezado), '_');
            }, $encabezados);

            $documentoExcel->disconnectWorksheets();
            unset($documentoExcel);

        } catch (\Throwable $e) {

            return back()->with(
                'error',
                'No fue posible leer el archivo Excel. Verifica que sea un archivo válido.'
            );
        }

        // =====================================================
        // 2. COMPROBAR COLUMNAS OBLIGATORIAS
        // =====================================================

        $columnasRequeridas = [
            'documento',
            'nombre_legal',
            'apellido1_legal',
        ];

        $faltantes = array_diff($columnasRequeridas, $encabezados);

        if (!empty($faltantes)) {

            return back()->with(
                'error',
                'El archivo Excel no contiene todas las columnas requeridas. Faltan: '
                . implode(', ', $faltantes)
            );
        }

        // =====================================================
        // 3. IMPORTAR ESTUDIANTES
        // =====================================================

        try {

            HeadingRowFormatter::default('slug');

            $importacion = new StudentImport();

            Excel::import($importacion, $archivo);

            // =====================================================
            // 4. RESUMEN DE IMPORTACIÓN
            // =====================================================

            return redirect()->route('students.index')
                ->with('import_resumen', [
                    'creados' => $importacion->creados,
                    'actualizados' => $importacion->actualizados,
                    'rechazados' => $importacion->rechazados,
                ])
                ->with('import_errores', $importacion->errores);

        } catch (\Throwable $e) {

            return redirect()->route('students.index')->with(
                'error',
                'Ocurrió un problema al procesar el archivo Excel. Verifica su contenido e inténtalo nuevamente.'
            );
        }
    }
}
