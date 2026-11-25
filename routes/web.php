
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

// RUTAS DE AUTENTICACIÓN
// El registro público permanece deshabilitado.
Auth::routes(['register' => false]);

// RUTAS PRIVADAS: requieren iniciar sesión
Route::middleware(['auth'])->group(function () {

    // Página principal
    Route::get('/', function () {
        return view('welcome');
    })->name('inicio');

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
        ->name('home');

    // Historial académico
    Route::get('/historial-academico', [AcademicHistoryController::class, 'index'])
        ->name('academic_history');

    // Resumen estudiantil
    Route::get('/resumen/{id}', [StudentController::class, 'summary'])
        ->name('summary');

    // Búsqueda de estudiantes
    Route::get('/buscar-estudiante', [StudentController::class, 'search'])
        ->name('search');

    // Administración
    Route::resource('roles', RolController::class);
    Route::resource('users', UserController::class);
    Route::resource('directions', DirectionController::class);
    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);

    // Perfil de ingreso
    Route::resource('admission', AdmissionController::class)
        ->except(['destroy']);

    // Interacción interdisciplinar
    Route::resource(
        'interdisciplinary-interactions',
        InterdisciplinaryInteractionController::class
    );

    // Tutorías
    Route::resource('interventions', InterventionController::class);

    // Trabajo de grado
    Route::resource('thesis', ThesisController::class)
        ->parameters(['thesis' => 'id']);

    // Prácticas
    Route::resource('practice', PracticeController::class);

    // Solicitudes
    Route::resource('requests', RequestController::class);

    // Soportes de solicitudes
    Route::post(
        '/requests/{requestId}/supports',
        [SupportController::class, 'store']
    )->name('requests.supports.store');

    Route::delete(
        '/requests/{requestId}/supports/{supportId}',
        [SupportController::class, 'destroy']
    )->name('requests.supports.destroy');

    // Descarga de reportes
    Route::get(
        '/estudiante/{id}/reporte/pdf',
        [StudentReportController::class, 'pdf']
    )->name('student.report.pdf');

    Route::get(
        '/estudiante/{id}/reporte/excel',
        [StudentReportController::class, 'excel']
    )->name('student.report.excel');

});
