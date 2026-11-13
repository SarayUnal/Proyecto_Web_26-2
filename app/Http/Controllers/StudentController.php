<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Opciones permitidas para el campo sexo
    private $sexos = [
        'Masculino',
        'Femenino',
        'Intersexual',
        'Otro',
        'Prefiero no decirlo'
    ];

    // Opciones permitidas para el campo género
    private $generos = [
        'Mujer',
        'Hombre',
        'Mujer trans',
        'Hombre trans',
        'Persona no binaria',
        'Otro',
        'Prefiero no decirlo'
    ];

    // Opciones permitidas para el campo subacceso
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
    // MOSTRAR LISTADO DE ESTUDIANTES
    // =====================================================

    public function index()
    {
        // Consultar los estudiantes junto con sus usuarios
        $students = Student::with('user')->get();

        // Enviar los estudiantes a la vista
        return view('students.index', compact('students'));
    }


    // =====================================================
    // MOSTRAR FORMULARIO DE CREACIÓN
    // =====================================================

    public function create()
    {
        // Calcular la fecha máxima de nacimiento permitida
        // El estudiante debe tener mínimo 15 años
        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        // Enviar las opciones y la fecha máxima a la vista
        return view('students.create', [
            'fechaMaxima' => $fechaMaxima,
            'sexos' => $this->sexos,
            'generos' => $this->generos,
            'subaccesos' => $this->subaccesos,
        ]);
    }


    // =====================================================
    // REGISTRAR UN ESTUDIANTE
    // =====================================================

    public function store(Request $request)
    {
        // Calcular la fecha máxima para que el estudiante tenga mínimo 15 años
        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        // Validar los datos recibidos del formulario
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

            // El PBM debe estar entre 0 y 100
            'PBM' => 'nullable|numeric|min:0|max:100',

            'matriculas' => 'nullable|integer|min:0',

            'tipo_colegio' => 'nullable|in:OFI,PRV',

            'ano_terminacion_colegio' => 'nullable|integer|min:1900|max:' . date('Y'),

        ], [

            // Mensajes de validación en español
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

        // Buscar el rol correspondiente a los estudiantes
        $rol = Role::where('nombre', 'Estudiante')->firstOrFail();

        // Buscar si ya existe un usuario con el documento como login
        $usuario = User::where('login', $datos['documento'])->first();

        // Comprobar que el usuario existente tenga el rol de Estudiante
        if ($usuario && $usuario->id_rol != $rol->id) {
            return back()
                ->withInput()
                ->withErrors([
                    'documento' => 'Ya existe un usuario con este documento y tiene otro rol.'
                ]);
        }

        // Si el usuario no existe, crearlo
        if (!$usuario) {
            $usuario = User::create([
                'id_rol' => $rol->id,
                'login' => $datos['documento'],

                // Correo provisional mientras se implementa la importación del Excel
                'email' => $datos['documento'] . '@unal.edu.co',

                // Contraseña inicial provisional
                'password' => Hash::make($datos['documento']),
            ]);
        }

        // Crear el registro del estudiante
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

            // Todo estudiante nuevo queda activo
            'estado' => 'Activo',
        ]);

        // Regresar al listado con un mensaje de confirmación
        return redirect()->route('students.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }


    // =====================================================
    // MOSTRAR FORMULARIO DE EDICIÓN
    // =====================================================

    public function edit(Student $student)
    {
        // Cargar los datos del usuario relacionado
        $student->load('user');

        // Calcular la fecha máxima para que el estudiante tenga mínimo 15 años
        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        // Comprobar si el usuario pertenece a Dirección
        $esDireccion = false;

        if (auth()->check()) {
            $rolDireccion = Role::where('nombre', 'Dirección')->first();

            if ($rolDireccion && auth()->user()->id_rol == $rolDireccion->id) {
                $esDireccion = true;
            }
        }

        // Enviar toda la información necesaria a la vista
        return view('students.edit', [
            'student' => $student,
            'fechaMaxima' => $fechaMaxima,
            'sexos' => $this->sexos,
            'generos' => $this->generos,
            'subaccesos' => $this->subaccesos,
            'esDireccion' => $esDireccion,
        ]);
    }


    // =====================================================
    // ACTUALIZAR LOS DATOS DE UN ESTUDIANTE
    // =====================================================

    public function update(Request $request, Student $student)
    {
        // Calcular la fecha máxima para que el estudiante tenga mínimo 15 años
        $fechaMaxima = now()->subYears(15)->format('Y-m-d');

        // Comprobar si el usuario que realiza la modificación es Dirección
        $esDireccion = false;

        if (auth()->check()) {
            $rolDireccion = Role::where('nombre', 'Dirección')->first();

            if ($rolDireccion && auth()->user()->id_rol == $rolDireccion->id) {
                $esDireccion = true;
            }
        }

        // Definir las reglas de validación
        $reglas = [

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

            // Validar que el login sea único
            'login' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'login')->ignore($student->id_usuario),
            ],

            // Validar que el correo sea único
            'correo' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student->id_usuario),
            ],
        ];

        // Solo Dirección puede enviar y modificar el estado
        if ($esDireccion) {
            $reglas['estado'] = 'required|in:Activo,Inactivo';
        }

        // Mensajes de validación en español
        $mensajes = [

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
        ];

        // Ejecutar las validaciones
        $datos = $request->validate($reglas, $mensajes);

        // Actualizar los datos generales del estudiante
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
        ]);

        // Si el usuario pertenece a Dirección, puede modificar el estado
        if ($esDireccion) {
            $student->update([
                'estado' => $datos['estado'],
            ]);
        }

        // Buscar el usuario relacionado con el estudiante
        $usuario = User::findOrFail($student->id_usuario);

        // Actualizar el login y el correo del usuario
        $usuario->update([
            'login' => $datos['login'],
            'email' => $datos['correo'],
        ]);

        // Regresar al listado con un mensaje de confirmación
        return redirect()->route('students.index')
            ->with('success', 'Datos del estudiante actualizados correctamente.');
    }


    // =====================================================
    // BUSCAR ESTUDIANTES
    // =====================================================

    public function search(Request $request)
    {
        // Obtener el documento ingresado en el buscador
        $documento = $request->input('documento');

        // Iniciar la consulta de estudiantes junto con sus usuarios
        $consulta = Student::with('user');

        // Si se escribió un documento, buscar coincidencias
        if ($documento) {
            $consulta->where('documento', 'like', '%' . $documento . '%');
        }

        // Obtener los resultados
        $students = $consulta->get();

        // Enviar los resultados a la vista de búsqueda
        return view('search', compact('students', 'documento'));
    }


    // =====================================================
    // MOSTRAR RESUMEN DEL ESTUDIANTE
    // =====================================================

    public function summary($id)
    {
        // Buscar el estudiante y cargar sus relaciones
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

        // Mostrar el perfil consolidado del estudiante
        return view('summary', compact('student'));
    }
}
