<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class AcademicHistoryController extends Controller
{
    public function index()
    {
        $rol = auth()->user()->role->nombre ?? '';

        // Dirección puede consultar todos los estudiantes.
        if ($rol === 'Dirección') {

            $students = Student::with('user')->get();

        }

        // Estudiante solamente puede consultar su propia información.
        elseif ($rol === 'Estudiante') {

            $students = Student::with('user')
                ->where('id_usuario', auth()->id())
                ->get();

        }

        // Profesor solamente puede consultar estudiantes dirigidos o codirigidos.
        elseif ($rol === 'Profesor') {

            $profesor = Teacher::where('id_usuario', auth()->id())->first();

            if ($profesor) {

                $students = Student::with('user')
                    ->whereHas('thesis', function ($consulta) use ($profesor) {
                        $consulta->where('director_id', $profesor->id)
                            ->orWhere('co_director_id', $profesor->id);
                    })
                    ->get();

            } else {
                $students = collect();
            }

        } else {

            abort(403, 'No tienes permiso para consultar la historia académica.');

        }

        return view('academic_history', compact('students'));
    }
}
