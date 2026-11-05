<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Student;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    // Mostrar todos los perfiles de ingreso
    public function index()
    {
        $admission = Admission::with('student')->get();

        return view('admission.index', compact('admission'));
    }

    // Mostrar formulario para registrar un perfil
    public function create()
    {
        $students = Student::all();

        return view('admission.create', compact('students'));
    }

    // Guardar un perfil de ingreso
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id|unique:admission_profiles,student_id',

            'school' => 'nullable|string|max:255',
            'saber11_score' => 'nullable|numeric|min:0',
            'admission_score' => 'nullable|numeric|min:0',
            'admission_rank' => 'nullable|integer|min:1',

            'origin_city' => 'nullable|string|max:255',
            'origin_department' => 'nullable|string|max:255',

            'oso_results' => 'nullable|string',
            'mental_health' => 'nullable|string',
            'physical_health' => 'nullable|string',
            'disability' => 'nullable|string|max:255',
            'pathologies' => 'nullable|string',
            'pathologies_registration_date' => 'nullable|date',
            'formal_hobby' => 'nullable|string',

            'saberpro_date' => 'nullable|date',
            'saberpro_results' => 'nullable|string',
        ]);

        Admission::create($validated);

        return redirect()->route('admission.index')
            ->with('success', 'Perfil de ingreso registrado correctamente.');
    }

    // Mostrar un perfil específico
    public function show(string $id)
    {
        $admission = Admission::with('student')->findOrFail($id);

        return view('admission.show', compact('admission'));
    }

    // Mostrar formulario para editar un perfil
    public function edit(string $id)
    {
        $admission = Admission::findOrFail($id);

        $students = Student::all();

        return view('admission.edit', compact('admission', 'students'));
    }

    // Actualizar un perfil de ingreso
    public function update(Request $request, string $id)
    {
        $admission = Admission::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id|unique:admission_profiles,student_id,' . $id,

            'school' => 'nullable|string|max:255',
            'saber11_score' => 'nullable|numeric|min:0',
            'admission_score' => 'nullable|numeric|min:0',
            'admission_rank' => 'nullable|integer|min:1',

            'origin_city' => 'nullable|string|max:255',
            'origin_department' => 'nullable|string|max:255',

            'oso_results' => 'nullable|string',
            'mental_health' => 'nullable|string',
            'physical_health' => 'nullable|string',
            'disability' => 'nullable|string|max:255',
            'pathologies' => 'nullable|string',
            'pathologies_registration_date' => 'nullable|date',
            'formal_hobby' => 'nullable|string',

            'saberpro_date' => 'nullable|date',
            'saberpro_results' => 'nullable|string',
        ]);

        $admission->update($validated);

        return redirect()->route('admission.index')
            ->with('success', 'Perfil de ingreso actualizado correctamente.');
    }
}
