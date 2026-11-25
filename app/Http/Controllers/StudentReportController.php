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
    $user = auth()->user();

    if (!$user) {
        abort(403);
    }

    $rol = $user->role->nombre ?? '';

    // Dirección puede consultar cualquier estudiante
    if ($rol == 'Dirección') {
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

    // El estudiante solamente puede consultar su propio resumen
    if ($rol == 'Estudiante') {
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
        ])
        ->where('id', $id)
        ->where('id_usuario', $user->id)
        ->firstOrFail();
    }

    abort(403);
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
