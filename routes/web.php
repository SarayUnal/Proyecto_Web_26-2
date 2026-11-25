<?php

use Illuminate\Support\Facades\Route;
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
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\StudentReportController;

Route::get('/', function () {
    return view('welcome');
})->middleware('auth')->name('inicio');


Route::get('/historial-academico', [AcademicHistoryController::class, 'index'])
    ->name('academic_history');

// Mostrar el resumen consolidado de un estudiante
Route::get('/resumen/{id}', [StudentController::class, 'summary'])
    ->name('summary');

// Buscar estudiantes por documento
Route::get('/buscar-estudiante', [StudentController::class, 'search'])
    ->name('search');



Route::resource('roles', RolController::class);
Route::resource('users', UserController::class);
Route::resource('directions', DirectionController::class);
Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('admission', AdmissionController::class)->except(['destroy']);
Route::resource('interdisciplinary-interactions', InterdisciplinaryInteractionController::class);Route::resource('interventions', InterventionController::class);
Route::resource('thesis', ThesisController::class)
    ->parameters(['thesis' => 'id']);
Route::resource('practice', PracticeController::class);
Route::resource('requests', RequestController::class);


// Registrar un soporte y asociarlo a una solicitud específica.
Route::post('/requests/{requestId}/supports', [SupportController::class, 'store'])
    ->name('requests.supports.store');
// Eliminar la relación entre un soporte y una solicitud específica.
Route::delete('/requests/{requestId}/supports/{supportId}', [SupportController::class, 'destroy'])
    ->name('requests.supports.destroy');

Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/estudiante/{id}/reporte/pdf', [StudentReportController::class, 'pdf'])->name('student.report.pdf');

Route::get('/estudiante/{id}/reporte/excel', [StudentReportController::class, 'excel'])->name('student.report.excel');
