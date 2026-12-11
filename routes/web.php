
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\RolController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\InterdisciplinaryInteractionController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\ThesisController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\AcademicHistoryController;
use App\Http\Controllers\StudentReportController;
use App\Http\Controllers\RequestStatisticsController;

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/

Auth::routes(['register' => false]);

Route::get('/home', function () {
    return redirect()->route('inicio');
})->middleware(['auth', 'no.cache']);

/*
|--------------------------------------------------------------------------
| Rutas protegidas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'no.cache'])->group(function () {

    // Página principal original
    Route::get('/', function () {
        return view('welcome');
    })->name('inicio');

    // Estadísticas de solicitudes
    Route::get('/estadisticas-solicitudes', [RequestStatisticsController::class, 'index'])
        ->name('requests.statistics');

    // Historial académico
    Route::get('/historial-academico', [AcademicHistoryController::class, 'index'])
        ->name('academic_history');

    // Resumen consolidado
    Route::get('/resumen/{id}', [StudentController::class, 'summary'])
        ->name('summary');

    // Buscar estudiantes
    Route::get('/buscar-estudiante', [StudentController::class, 'search'])
        ->name('search');

    // CRUD
    Route::resource('roles', RolController::class);
    Route::resource('users', UserController::class);
    Route::resource('directions', DirectionController::class);
    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);

    Route::resource('admission', AdmissionController::class)
        ->except(['destroy']);

    Route::resource(
        'interdisciplinary-interactions',
        InterdisciplinaryInteractionController::class
    );

    Route::resource('interventions', InterventionController::class);

    Route::resource('thesis', ThesisController::class)
        ->parameters(['thesis' => 'id']);

    Route::resource('practice', PracticeController::class);
    Route::resource('requests', RequestController::class);

    // Soportes de solicitudes
    Route::post('/requests/{requestId}/supports', [SupportController::class, 'store'])
        ->name('requests.supports.store');

    Route::delete('/requests/{requestId}/supports/{supportId}', [SupportController::class, 'destroy'])
        ->name('requests.supports.destroy');

    // Reportes PDF y Excel
    Route::get('/estudiante/{id}/reporte/pdf', [StudentReportController::class, 'pdf'])
        ->name('student.report.pdf');

    Route::get('/estudiante/{id}/reporte/excel', [StudentReportController::class, 'excel'])
        ->name('student.report.excel');

    // Importaciones
    Route::post('/students/import', [StudentController::class, 'import'])
        ->name('students.import');

    Route::post('/admission/import', [AdmissionController::class, 'import'])
        ->name('admission.import');
});
