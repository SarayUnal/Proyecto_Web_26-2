<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\StudentReportData;
use App\Exports\StudentExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class StudentReportController extends Controller
{
    // Obtener el estudiante según los permisos del usuario.
    private function getStudent($id)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403);
        }

        $rol = $user->role->nombre ?? '';

        $relaciones = [
            'user',
            'interventions.teacher',
            'requests.direction',
            'requests.supports',
            'thesis.director',
            'thesis.coDirector',
            'practices.teacher',
            'interdisciplinaryInteractions',
            'admission',
        ];

        // Dirección puede consultar cualquier estudiante.
        if ($rol === 'Dirección') {
            return Student::with($relaciones)->findOrFail($id);
        }

        // El estudiante solamente puede consultar su propio reporte.
        if ($rol === 'Estudiante') {
            return Student::with($relaciones)
                ->where('id', $id)
                ->where('id_usuario', $user->id)
                ->firstOrFail();
        }

        abort(403);
    }

    /**
     * Construir las secciones del reporte incluyendo
     * la información académica obtenida de Gaia.
     */
    private function buildSections(Student $student)
    {
        $sections = StudentReportData::build($student);

        // Consultar historia académica mediante el método existente.
        $historialAcademico = app(AcademicHistoryController::class)
            ->obtenerHistorialEstudiante($student->documento);

        // Agregar la información de Gaia al reporte.
        $sections['Historia académica '] = [];

        if (
            isset($historialAcademico['datos']) &&
            is_array($historialAcademico['datos'])
        ) {
            foreach ($historialAcademico['datos'] as $campo => $valor) {

                if ($valor !== null && $valor !== '') {

                    $sections['Historia académica '][$campo] =
                        is_array($valor)
                            ? json_encode($valor, JSON_UNESCAPED_UNICODE)
                            : $valor;
                }
            }
        } else {
            $sections['Historia académica '] = [
                'Estado de consulta' =>
                    $historialAcademico['mensaje']
                    ?? 'No fue posible obtener información académica.',
            ];
        }

        return $sections;
    }

    // Generar reporte PDF.
    public function pdf($id)
    {
        $student = $this->getStudent($id);

        $sections = $this->buildSections($student);

        $pdf = Pdf::loadView(
            'student-report',
            compact('student', 'sections')
        );

        return $pdf->download(
            'Resumen_Estudiante_' . $student->documento . '.pdf'
        );
    }

    // Generar reporte Excel.
    public function excel($id)
    {
        $student = $this->getStudent($id);

        $sections = $this->buildSections($student);

        return Excel::download(
            new StudentExport($sections),
            'Resumen_Estudiante_' . $student->documento . '.xlsx'
        );
    }
}
