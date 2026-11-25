<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\StudentReportData;
use App\Exports\StudentExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class StudentReportController extends Controller
{
    private function getStudent($id)
    {
        if (auth()->user()->role->nombre != 'Dirección') {
            abort(403);
        }

        return Student::with([
            'user',
            'interventions.teacher',
            'requests.direction',
            'requests.supports',
            'thesis.director',
            'thesis.coDirector',
            'practices.teacher',
            'interdisciplinaryInteractions',
            'admission',
        ])->findOrFail($id);
    }

    public function pdf($id)
    {
        $student = $this->getStudent($id);

        $sections = StudentReportData::build($student);

        $pdf = Pdf::loadView(
            'student-report',
            compact('student', 'sections')
        );

        return $pdf->download(
            'Resumen_Estudiante_' . $student->documento . '.pdf'
        );
    }

    public function excel($id)
    {
        $student = $this->getStudent($id);

        $sections = StudentReportData::build($student);

        return Excel::download(
            new StudentExport($sections),
            'Resumen_Estudiante_' . $student->documento . '.xlsx'
        );
    }
}
