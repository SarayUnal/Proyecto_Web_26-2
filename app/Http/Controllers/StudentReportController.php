<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Exports\StudentExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class StudentReportController extends Controller
{
    public function pdf($id)
    {
        if (auth()->user()->role->nombre != 'Dirección') {
            abort(403);
        }

        $student = Student::with('user')->findOrFail($id);

        $pdf = Pdf::loadView('student-report', compact('student'));

        return $pdf->download('Resumen_Estudiante_' . $student->documento . '.pdf');
    }

    public function excel($id)
    {
        if (auth()->user()->role->nombre != 'Dirección') {
            abort(403);
        }

        $student = Student::with('user')->findOrFail($id);

        return Excel::download(
            new StudentExport($student),
            'Resumen_Estudiante_' . $student->documento . '.xlsx'
        );
    }
}
