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

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/historial-academico', function () {
    return view('academic_history');
})->name('academic_history');

Route::get('/perfil-ingreso-egreso', function () {
    return view('inflow_and_outflow');
})->name('inflow_and_outflow');

Route::get('/solicitudes', function () {
    return view('requests');
})->name('requests');

Route::get('/tesis', function () {
    return view('thesis');
})->name('thesis');

Route::get('/practica', function () {
    return view('practice');
})->name('practice');

Route::get('/resumen', function () {
    return view('summary');
})->name('summary');

Route::get('/buscar-estudiante', function () {
    return view('search');
})->name('search');



Route::resource('roles', RolController::class);
Route::resource('users', UserController::class);
Route::resource('directions', DirectionController::class);
Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('admission', AdmissionController::class);
// Interacción Interdisciplinar
Route::resource('interdisciplinary-interactions',InterdisciplinaryInteractionController::class);
Route::resource('interventions', InterventionController::class);
