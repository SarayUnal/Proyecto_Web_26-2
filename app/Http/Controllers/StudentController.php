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
    // Mostrar todos los estudiantes
    public function index()
    {
        $students = Student::with('user')->get();

        return view('students.index', compact('students'));
    }

    // Mostrar formulario para registrar estudiante
    public function create()
    {
        return view('students.create');
    }

    // Guardar un estudiante
    public function store(Request $request)
    {
        $request->validate([
            'documento' => 'required|string|max:30|unique:students,documento',
            'nombre' => 'required|string|max:255',
            'primer_apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
            'sexo' => 'required|string|max:50',
            'genero' => 'nullable|string|max:50',
            'acceso' => 'required|in:Examen de Admisión,Traslado,Otro',
            'subacceso' => 'nullable|string|max:255',
            'estrato' => 'nullable|integer|min:1|max:6',
            'PBM' => 'nullable|numeric|min:0',
            'matriculas' => 'nullable|integer|min:0',
            'tipo_colegio' => 'nullable|in:OFI,PRV',
            'ano_terminacion_colegio' => 'nullable|integer|min:1900|max:' . date('Y'),
        ], [
            'documento.required' => 'El documento es obligatorio.',
            'documento.unique' => 'Este número de documento ya se encuentra registrado.',
            'documento.max' => 'El documento no puede tener más de 30 caracteres.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'nombre.required' => 'El nombre es obligatorio.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'sexo.required' => 'El sexo es obligatorio.',
            'acceso.required' => 'El tipo de acceso es obligatorio.',
            'acceso.in' => 'El tipo de acceso seleccionado no es válido.',
        ]);

        // Buscar el rol Estudiante
        $rol = Role::where('nombre', 'Estudiante')->firstOrFail();

        // Buscar si ya existe un usuario con ese documento
        $user = User::where('login', $request->documento)->first();

        if ($user) {
            // Verificar que el usuario tenga el rol Estudiante
            if ($user->id_rol != $rol->id) {
                return back()
                    ->withErrors([
                        'documento' => 'Ya existe un usuario con este documento, pero no tiene el rol Estudiante.'
                    ])
                    ->withInput();
            }
        } else {
            // Crear el usuario si no existe
            $user = User::create([
                'id_rol' => $rol->id,
                'login' => $request->documento,
                'email' => $request->documento . '@estudiante.sige.local',
                'password' => Hash::make($request->documento),
            ]);
        }

        // Crear el estudiante relacionado con el usuario
        Student::create([
            'id_usuario' => $user->id,
            'documento' => $request->documento,
            'nombre' => $request->nombre,
            'primer_apellido' => $request->primer_apellido,
            'segundo_apellido' => $request->segundo_apellido,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'sexo' => $request->sexo,
            'genero' => $request->genero,
            'acceso' => $request->acceso,
            'subacceso' => $request->subacceso,
            'estrato' => $request->estrato,
            'PBM' => $request->PBM,
            'matriculas' => $request->matriculas,
            'tipo_colegio' => $request->tipo_colegio,
            'ano_terminacion_colegio' => $request->ano_terminacion_colegio,
            'estado' => 'Activo',
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }

    // Mostrar formulario para editar estudiante
    public function edit(Student $student)
    {
        $student->load('user');

        return view('students.edit', compact('student'));
    }

    // Actualizar estudiante
    public function update(Request $request, Student $student)
    {
        $esDireccion = auth()->user()->role &&
            auth()->user()->role->nombre === 'Dirección';

        $request->validate([
            'documento' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'documento')->ignore($student->id),
            ],
            'nombre' => 'required|string|max:255',
            'primer_apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
            'sexo' => 'required|string|max:50',
            'genero' => 'nullable|string|max:50',
            'acceso' => 'required|in:Examen de Admisión,Traslado,Otro',
            'subacceso' => 'nullable|string|max:255',
            'estrato' => 'nullable|integer|min:1|max:6',
            'PBM' => 'nullable|numeric|min:0',
            'matriculas' => 'nullable|integer|min:0',
            'tipo_colegio' => 'nullable|in:OFI,PRV',
            'ano_terminacion_colegio' => 'nullable|integer|min:1900|max:' . date('Y'),
            'correo' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($student->id_usuario),
            ],
            'login' => [
                'required',
                'string',
                Rule::unique('users', 'login')->ignore($student->id_usuario),
            ],
        ], [
            'documento.required' => 'El documento es obligatorio.',
            'documento.unique' => 'Este número de documento ya se encuentra registrado.',
            'documento.max' => 'El documento no puede tener más de 30 caracteres.',
            'nombre.required' => 'El nombre es obligatorio.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'login.required' => 'El usuario es obligatorio.',
            'login.unique' => 'Este nombre de usuario ya está registrado.',
        ]);

        // Actualizar información del estudiante
        $student->update([
            'documento' => $request->documento,
            'nombre' => $request->nombre,
            'primer_apellido' => $request->primer_apellido,
            'segundo_apellido' => $request->segundo_apellido,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'sexo' => $request->sexo,
            'genero' => $request->genero,
            'acceso' => $request->acceso,
            'subacceso' => $request->subacceso,
            'estrato' => $request->estrato,
            'PBM' => $request->PBM,
            'matriculas' => $request->matriculas,
            'tipo_colegio' => $request->tipo_colegio,
            'ano_terminacion_colegio' => $request->ano_terminacion_colegio,
        ]);

        // Actualizar información del usuario
        $student->user->update([
            'email' => $request->correo,
            'login' => $request->login,
        ]);

        // Solo Dirección puede cambiar el estado
        if ($esDireccion) {
            $request->validate([
                'estado' => 'required|in:Activo,Inactivo',
            ], [
                'estado.required' => 'El estado es obligatorio.',
                'estado.in' => 'El estado seleccionado no es válido.',
            ]);

            $student->update([
                'estado' => $request->estado,
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    // Buscar estudiantes por documento
    public function search(Request $request)
    {
        $students = Student::with('user')
            ->when($request->filled('documento'), function ($query) use ($request) {
                $query->where('documento', 'like', '%' . $request->documento . '%');
            })
            ->get();

        return view('search', compact('students'));
    }

    // Mostrar el resumen consolidado de un estudiante
    public function summary(string $id)
    {
        $student = Student::with([
            'user',
            'interventions.teacher',
            'requests',
            'practices.teacher',
            'interdisciplinaryInteractions',
            'experiences',
            'admission',
            'thesis.director',
            'thesis.coDirector'
        ])->findOrFail($id);

        return view('summary', compact('student'));
    }
}
