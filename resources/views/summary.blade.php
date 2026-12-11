
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>INTEGRA | Perfil integral del estudiante</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">

    <style>
        :root {
            --sige: #781d2b;
            --sige-dark: #58121e;
            --sige-light: #f7e9ec;
        }

        body {
            background-color: #f5f6f8;
            color: #343a40;
        }

        .text-sige {
            color: var(--sige) !important;
        }

        .bg-sige {
            background-color: var(--sige) !important;
        }

        .sige-page-header {
            display: flex;
            justify-content: center;
            margin: 0 auto 20px;
            text-align: center;
        }

        .sige-page-header .logo a {
            color: var(--sige);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1.1;
            text-decoration: none;
        }

        .sige-page-header .header-subtitle {
            margin: 4px 0 0;
            color: #77727a;
            font-size: 12px;
        }

        .btn-sige {
            background-color: var(--sige);
            border-color: var(--sige);
            color: white;
        }

        .btn-sige:hover {
            background-color: var(--sige-dark);
            border-color: var(--sige-dark);
            color: white;
        }

        .page-heading {
            background: white;
            padding: 16px 20px;
            border: 1px solid #eee7e9;
            border-left: 4px solid var(--sige);
            border-radius: 12px;
            color: #343a40;
            box-shadow: 0 3px 12px rgba(40, 20, 25, 0.06);
        }

        .page-heading h2 {
            font-size: 21px;
            font-weight: 750;
            letter-spacing: .1px;
            margin-bottom: 4px;
            color: var(--sige);
        }

        .page-heading p {
            color: #77727a;
            margin: 0;
            font-size: 12px;
        }

        .heading-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            background: var(--sige-light);
            border: 1px solid #f0dce0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sige);
            font-size: 19px;
        }

        .page-heading .btn-outline-sige {
            border-color: #e4cbd0;
            border-radius: 8px;
            color: var(--sige);
            font-size: 13px;
            font-weight: 600;
        }

        .page-heading .btn-outline-sige:hover {
            background: var(--sige-light);
            border-color: #d8b5bd;
            color: var(--sige-dark);
        }

        .student-banner {
            background: linear-gradient(120deg, #781d2b, #a34454);
            border-radius: 15px;
            color: white;
        }

        .student-avatar {
            width: 75px;
            height: 75px;
            min-width: 75px;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            border: 2px solid rgba(255,255,255,.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgba(0,0,0,.08) !important;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--sige-light);
            color: var(--sige);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-pills .nav-link {
            color: #555;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            border-radius: 8px;
        }

        .nav-pills .nav-link:hover {
            background: #f7e9ec;
            color: var(--sige);
        }

        .nav-pills .nav-link.active {
            background-color: var(--sige);
            color: white;
        }

        .section-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .section-card .card-header {
            background-color: white;
            border-bottom: 1px solid #eee;
            padding: 18px 22px;
        }

        .section-card .card-body {
            padding: 24px;
        }

        .section-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            background: var(--sige-light);
            color: var(--sige);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .data-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #858b93;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .data-value {
            font-size: 14px;
            color: #343a40;
            margin-bottom: 0;
            overflow-wrap: anywhere;
        }

        .table thead th {
            background: #f8f5f6;
            color: #555;
            font-size: 13px;
            white-space: nowrap;
        }

        .table tbody td {
            font-size: 13px;
            vertical-align: middle;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: #858b93;
        }

        .empty-state i {
            font-size: 30px;
            color: #c9aab0;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
        }

        .sige-footer {
            background: #292326;
            color: white;
            margin-top: 55px;
            padding: 45px 0 18px;
        }

        .sige-footer h5 {
            color: #e5b5bd;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 17px;
        }

        .sige-footer p {
            color: #c9c2c5;
            font-size: 14px;
            line-height: 1.8;
        }

        .footer-brand {
            color: white;
            font-size: 31px;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .footer-brand span {
            color: #d58b98;
        }

        .footer-description {
            max-width: 320px;
        }

        .footer-icon {
            color: #d58b98;
            margin-right: 9px;
        }

        .sige-footer hr {
            border-color: rgba(255,255,255,.15);
            margin: 28px 0 17px;
        }

        .sige-footer .copyright {
            text-align: center;
            font-size: 12px;
            color: #aaa1a5;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .page-heading {
                padding: 14px 16px;
            }

            .page-heading h2 {
                font-size: 19px;
            }

            .student-banner {
                text-align: center;
            }

            .student-avatar {
                margin: auto;
            }

            .section-card .card-body {
                padding: 18px;
            }

            .sige-footer {
                text-align: center;
            }

            .footer-description {
                margin: auto;
            }
        }
    </style>
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    @php
        /*
        |--------------------------------------------------------------------------
        | IDENTIFICAR EL ROL Y FILTRAR LA INFORMACIÓN
        |--------------------------------------------------------------------------
        */

        $esProfesor = $esProfesor ?? false;

        $profesor = null;
        $nombreProfesor = '';

        $intervencionesVisibles = $student->interventions;
        $practicasVisibles = $student->practices;
        $interaccionesVisibles = $student->interdisciplinaryInteractions;
        $tesisVisible = $student->thesis;

        if ($esProfesor) {

            $profesor = \App\Models\Teacher::where(
                'id_usuario',
                auth()->id()
            )->first();

            if ($profesor) {

                $nombreProfesor = trim(implode(' ', array_filter([
                    $profesor->first_name,
                    $profesor->last_name,
                    $profesor->second_name
                ])));

                // Tutorías realizadas por el profesor actual.
                $intervencionesVisibles = $student->interventions
                    ->where('teacher_id', $profesor->id);

                // Prácticas asignadas al profesor actual.
                $practicasVisibles = $student->practices
                    ->where('teacher_id', $profesor->id);

                // Interacciones relacionadas con el profesor actual.
                $interaccionesVisibles = $student->interdisciplinaryInteractions
                    ->filter(function ($interaction) use ($nombreProfesor) {
                        return trim($interaction->docente_relacionado ?? '') === $nombreProfesor;
                    });

                // Trabajo de grado solo si es director o codirector.
                $tesisVisible = $student->thesis &&
                    (
                        $student->thesis->director_id == $profesor->id ||
                        $student->thesis->co_director_id == $profesor->id
                    )
                    ? $student->thesis
                    : null;

            } else {
                $intervencionesVisibles = collect();
                $practicasVisibles = collect();
                $interaccionesVisibles = collect();
                $tesisVisible = null;
            }
        }
    @endphp

    <main class="container py-4">

        {{-- ENCABEZADO PRINCIPAL --}}
        <div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div class="d-flex align-items-center gap-3">

                <div class="heading-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <div>
                    <h2>Perfil integral del estudiante</h2>
                    <p>Sistema Integral de Gestión y Seguimiento Estudiantil · INTEGRA</p>
                </div>

            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('search') }}" class="btn btn-outline-sige">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    Volver a consultar
                </a>
                <a href="{{ route('inicio') }}" class="btn btn-outline-sige">
                    <i class="fa-solid fa-house me-2"></i>
                    Volver al inicio
                </a>
            </div>

        </div>

        {{-- INFORMACIÓN PRINCIPAL --}}
        <div class="student-banner shadow-sm p-4 mb-4">

            <div class="d-flex align-items-center flex-wrap gap-4">

                <div class="student-avatar">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>

                <div class="flex-grow-1">

                    <h3 class="fw-bold mb-2">
                        {{ $student->nombre }}
                        {{ $student->primer_apellido }}
                        {{ $student->segundo_apellido }}
                    </h3>

                    <p class="mb-2 text-white-50">
                        <i class="fa-regular fa-id-card me-2"></i>
                        Documento: {{ $student->documento ?? 'No registrado' }}
                    </p>

                    <p class="mb-2 text-white-50">
                        <i class="fa-regular fa-envelope me-2"></i>
                        {{ $student->user->email ?? 'No registrado' }}
                    </p>

                    <span class="badge bg-light text-dark">
                        {{ $student->estado ?? 'Estado no registrado' }}
                    </span>

                </div>

            </div>

        </div>

        {{-- INDICADORES --}}
        <div class="row g-3 mb-4">

            @if(!$esProfesor)
                <div class="col-6 col-lg-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="stat-icon mb-3">
                                <i class="fa-solid fa-book"></i>
                            </div>
                            <p class="text-secondary small mb-1">Matrículas</p>
                            <h4 class="fw-bold mb-0">
                                {{ $student->matriculas ?? '—' }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body">
                            <div class="stat-icon mb-3">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <p class="text-secondary small mb-1">Solicitudes</p>
                            <h4 class="fw-bold mb-0">
                                {{ $student->requests->count() }}
                            </h4>
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-6 col-lg-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body">
                        <div class="stat-icon mb-3">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <p class="text-secondary small mb-1">
                            {{ $esProfesor ? 'Mis tutorías' : 'Intervenciones' }}
                        </p>
                        <h4 class="fw-bold mb-0">
                            {{ $intervencionesVisibles->count() }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body">
                        <div class="stat-icon mb-3">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <p class="text-secondary small mb-1">
                            {{ $esProfesor ? 'Mis prácticas' : 'Prácticas' }}
                        </p>
                        <h4 class="fw-bold mb-0">
                            {{ $practicasVisibles->count() }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- PESTAÑAS --}}
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body p-2">

                <ul class="nav nav-pills flex-nowrap overflow-auto gap-1"
                    id="summaryTabs"
                    role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="pill"
                            data-bs-target="#general" type="button">
                            <i class="fa-solid fa-user me-1"></i> General
                        </button>
                    </li>

                    @if(!$esProfesor)
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill"
                                data-bs-target="#academic" type="button">
                                <i class="fa-solid fa-graduation-cap me-1"></i> Académica
                            </button>
                        </li>
                    @endif

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#interventions" type="button">
                            <i class="fa-solid fa-comments me-1"></i> Tutorías
                        </button>
                    </li>

                    @if(!$esProfesor)
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill"
                                data-bs-target="#requests" type="button">
                                <i class="fa-solid fa-file-lines me-1"></i> Solicitudes
                            </button>
                        </li>
                    @endif

                    @if(!$esProfesor || $tesisVisible)
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill"
                                data-bs-target="#thesis" type="button">
                                <i class="fa-solid fa-book-open me-1"></i> Trabajo de grado
                            </button>
                        </li>
                    @endif

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#practice" type="button">
                            <i class="fa-solid fa-briefcase me-1"></i> Práctica
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#interaction" type="button">
                            <i class="fa-solid fa-people-group me-1"></i> Interacción
                        </button>
                    </li>

                    @if(!$esProfesor)
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill"
                                data-bs-target="#admission" type="button">
                                <i class="fa-solid fa-user-graduate me-1"></i> Perfil de ingreso
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill"
                                data-bs-target="#reports" type="button">
                                <i class="fa-solid fa-file-export me-1"></i> Reportes
                            </button>
                        </li>
                    @endif

                </ul>

            </div>
        </div>

        <div class="tab-content">

            {{-- 1. INFORMACIÓN GENERAL --}}
            <div class="tab-pane fade show active" id="general">

                <div class="card section-card shadow-sm mb-4">

                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="section-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div>
                            <h5 class="section-title mb-0">Información personal</h5>
                            <small class="text-secondary">Datos de identificación del estudiante</small>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row g-4">

                            <div class="col-md-6 col-lg-4">
                                <span class="data-label">Nombre</span>
                                <p class="data-value">{{ $student->nombre ?? 'No registrado' }}</p>
                            </div>

                            <div class="col-md-6 col-lg-4">
                                <span class="data-label">Primer apellido</span>
                                <p class="data-value">{{ $student->primer_apellido ?? 'No registrado' }}</p>
                            </div>

                            <div class="col-md-6 col-lg-4">
                                <span class="data-label">Segundo apellido</span>
                                <p class="data-value">{{ $student->segundo_apellido ?? 'No registrado' }}</p>
                            </div>

                            <div class="col-md-6 col-lg-4">
                                <span class="data-label">Documento</span>
                                <p class="data-value">{{ $student->documento ?? 'No registrado' }}</p>
                            </div>

                            <div class="col-md-6 col-lg-4">
                                <span class="data-label">Correo electrónico</span>
                                <p class="data-value">{{ $student->user->email ?? 'No registrado' }}</p>
                            </div>

                            <div class="col-md-6 col-lg-4">
                                <span class="data-label">Estado</span>
                                <p class="data-value">{{ $student->estado ?? 'No registrado' }}</p>
                            </div>

                            @if(!$esProfesor)

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Fecha de nacimiento</span>
                                    <p class="data-value">{{ $student->fecha_nacimiento ?? 'No registrada' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Sexo</span>
                                    <p class="data-value">{{ $student->sexo ?? 'No registrado' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Género</span>
                                    <p class="data-value">{{ $student->genero ?? 'No registrado' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Acceso</span>
                                    <p class="data-value">{{ $student->acceso ?? 'No registrado' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Subacceso</span>
                                    <p class="data-value">{{ $student->subacceso ?? 'No registrado' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Estrato</span>
                                    <p class="data-value">{{ $student->estrato ?? 'No registrado' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">PBM</span>
                                    <p class="data-value">{{ $student->PBM ?? 'No registrado' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Tipo de colegio</span>
                                    <p class="data-value">{{ $student->tipo_colegio ?? 'No registrado' }}</p>
                                </div>

                                <div class="col-md-6 col-lg-4">
                                    <span class="data-label">Año de terminación del colegio</span>
                                    <p class="data-value">{{ $student->ano_terminacion_colegio ?? 'No registrado' }}</p>
                                </div>

                            @endif

                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. HISTORIA ACADÉMICA --}}

{{-- 2. HISTORIA ACADÉMICA --}}
{{-- 2. HISTORIA ACADÉMICA --}}
@if(!$esProfesor)
    <div class="tab-pane fade" id="academic">

        <div class="card section-card shadow-sm mb-4">

            <div class="card-header d-flex align-items-center gap-3">
                <div class="section-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <div>
                    <h5 class="section-title mb-0">Historia académica</h5>
                    <small class="text-secondary">
                        Información del recorrido académico
                    </small>
                </div>
            </div>

            <div class="card-body">

                @php
                    $estadoApi = $historialAcademico['estado'] ?? 'api_no_disponible';

                    $clasesAlerta = [
                        'api_no_disponible' => 'alert-danger',
                        'respuesta_vacia' => 'alert-warning',
                        'estudiante_no_encontrado' => 'alert-warning',
                        'datos_incompletos' => 'alert-warning',
                        'error_comunicacion' => 'alert-danger',
                        'correcto' => 'alert-success',
                    ];

                    $iconosAlerta = [
                        'api_no_disponible' => 'fa-solid fa-server',
                        'respuesta_vacia' => 'fa-solid fa-inbox',
                        'estudiante_no_encontrado' => 'fa-solid fa-user-slash',
                        'datos_incompletos' => 'fa-solid fa-triangle-exclamation',
                        'error_comunicacion' => 'fa-solid fa-plug-circle-xmark',
                        'correcto' => 'fa-solid fa-circle-check',
                    ];

                    $datosAcademicos = $historialAcademico['datos'] ?? null;
                @endphp

                {{-- Mensaje del estado de la API --}}
                <div class="alert {{ $clasesAlerta[$estadoApi] ?? 'alert-secondary' }} d-flex align-items-start gap-3"
                     role="alert">

                    <i class="{{ $iconosAlerta[$estadoApi] ?? 'fa-solid fa-circle-info' }} mt-1"></i>

                    <div>
                        <strong>
                            @switch($estadoApi)
                                @case('api_no_disponible')
                                    API no disponible
                                    @break

                                @case('respuesta_vacia')
                                    Respuesta vacía
                                    @break

                                @case('estudiante_no_encontrado')
                                    Estudiante no encontrado
                                    @break

                                @case('datos_incompletos')
                                    Datos incompletos
                                    @break

                                @case('error_comunicacion')
                                    Error de comunicación
                                    @break

                                @case('correcto')
                                    Consulta exitosa
                                    @break

                                @default
                                    Estado de consulta
                            @endswitch
                        </strong>

                        <p class="mb-0 mt-1">
                            {{ $historialAcademico['mensaje'] ?? 'No fue posible consultar la información académica.' }}
                        </p>
                    </div>
                </div>

                {{-- Mostrar información si se encontró al estudiante --}}
                @if($datosAcademicos)

                    <div class="row g-4">

                        <div class="col-md-6 col-lg-4">
                            <span class="data-label">Cantidad de matrículas</span>
                            <p class="data-value">
                                {{ $datosAcademicos['CANTIDAD_MATRICULAS'] ?? 'No disponible' }}
                            </p>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <span class="data-label">Estado académico</span>
                            <p class="data-value">
                                {{ $student->estado ?? 'No registrado' }}
                            </p>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <span class="data-label">PAPA</span>
                            <p class="data-value">
                                {{ $datosAcademicos['PAPA'] ?? 'No disponible' }}
                            </p>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <span class="data-label">Promedio del periodo actual</span>
                            <p class="data-value">
                                {{ $datosAcademicos['PROMEDIO_ACTUAL'] ?? 'No disponible' }}
                            </p>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <span class="data-label">Cupo de créditos</span>
                            <p class="data-value">
                                {{ $datosAcademicos['CUPO_CREDITOS'] ?? 'No disponible' }}
                            </p>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <span class="data-label">Porcentaje de avance</span>
                            <p class="data-value">
                                @if(isset($datosAcademicos['PORCENTAJE_AVANCE']))
                                    {{ $datosAcademicos['PORCENTAJE_AVANCE'] }}%
                                @else
                                    No disponible
                                @endif
                            </p>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <span class="data-label">Periodo consultado</span>
                            <p class="data-value">
                                {{ $datosAcademicos['PERIODO_CONSULTADO'] ?? 'No disponible' }}
                            </p>
                        </div>

                    </div>

                    {{-- Indicar cuáles campos no llegaron --}}
                    @if($estadoApi === 'datos_incompletos')
                        <div class="mt-4">
                            <small class="text-secondary">
                                <strong>Campos que no fueron recibidos:</strong>
                                {{ implode(', ', $historialAcademico['campos_faltantes'] ?? []) }}
                            </small>
                        </div>
                    @endif

                @else

                    <div class="empty-state text-center py-4">
                        <i class="fa-solid fa-graduation-cap d-block mb-3"></i>

                        <p class="mb-1">
                            No hay información académica para mostrar.
                        </p>

                        <small class="text-secondary">
                            Puedes intentar consultar nuevamente más tarde.
                        </small>
                    </div>

                @endif

            </div>
        </div>
    </div>
@endif


            {{-- 3. TUTORÍAS E INTERVENCIONES --}}
            <div class="tab-pane fade" id="interventions">

                <div class="card section-card shadow-sm mb-4">

                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="section-icon">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <div>
                            <h5 class="section-title mb-0">Tutorías e intervenciones</h5>
                            <small class="text-secondary">
                                {{ $esProfesor ? 'Tutorías realizadas por el profesor actual' : 'Seguimiento realizado por los profesores' }}
                            </small>
                        </div>
                    </div>

                    <div class="card-body">

                        @forelse($intervencionesVisibles as $intervention)

                            <div class="border rounded-3 p-3 mb-3">

                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <span class="data-label">Fecha</span>
                                        <p class="data-value">{{ $intervention->fecha ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-8">
                                        <span class="data-label">Profesor</span>
                                        <p class="data-value">
                                            @if($intervention->teacher)
                                                {{ $intervention->teacher->first_name }}
                                                {{ $intervention->teacher->last_name }}
                                                {{ $intervention->teacher->second_name }}
                                            @else
                                                Sin profesor asignado
                                            @endif
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Observación del profesor</span>
                                        <p class="data-value">
                                            {{ $intervention->observacion_profesor ?? 'Sin observaciones' }}
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Observación del estudiante</span>
                                        <p class="data-value">
                                            {{ $intervention->observacion_estudiante ?? 'Sin observaciones' }}
                                        </p>
                                    </div>

                                </div>
                            </div>

                        @empty

                            <div class="empty-state">
                                <i class="fa-regular fa-comments d-block"></i>
                                <p>No hay intervenciones registradas para consultar.</p>
                            </div>

                        @endforelse

                    </div>
                </div>
            </div>

            {{-- 4. SOLICITUDES --}}
            @if(!$esProfesor)
                <div class="tab-pane fade" id="requests">

                    <div class="card section-card shadow-sm mb-4">

                        <div class="card-header d-flex align-items-center gap-3">
                            <div class="section-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div>
                                <h5 class="section-title mb-0">Solicitudes</h5>
                                <small class="text-secondary">Historial de solicitudes del estudiante</small>
                            </div>
                        </div>

                        <div class="card-body">

                            @if($student->requests->count() > 0)

                                <div class="table-responsive">

                                    <table class="table table-hover">

                                        <thead>
                                            <tr>
                                                <th>Tipo</th>
                                                <th>Descripción</th>
                                                <th>Decisión</th>
                                                <th>Acta</th>
                                                <th>Observaciones</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($student->requests as $request)
                                                <tr>
                                                    <td>
                                                        <span class="badge text-bg-light">
                                                            {{ $request->tipo ?? 'No registrado' }}
                                                        </span>
                                                    </td>

                                                    <td>{{ $request->descripcion ?? 'Sin descripción' }}</td>

                                                    <td>
                                                        <span class="badge bg-warning-subtle text-warning-emphasis">
                                                            {{ $request->decision ?? 'Pendiente' }}
                                                        </span>
                                                    </td>

                                                    <td>{{ $request->acta ?? 'No registrada' }}</td>

                                                    <td>{{ $request->observaciones ?? 'Sin observaciones' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>

                            @else

                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open d-block"></i>
                                    <p>No hay solicitudes registradas.</p>
                                </div>

                            @endif

                        </div>
                    </div>
                </div>
            @endif

            {{-- 5. TRABAJO DE GRADO --}}
            @if(!$esProfesor || $tesisVisible)
                <div class="tab-pane fade" id="thesis">

                    <div class="card section-card shadow-sm mb-4">

                        <div class="card-header d-flex align-items-center gap-3">
                            <div class="section-icon">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <div>
                                <h5 class="section-title mb-0">Trabajo de grado</h5>
                            <small class="text-secondary">Información del proceso de grado</small>
                            </div>
                        </div>

                        <div class="card-body">

                            @if($tesisVisible)

                                <div class="row g-4">

                                    <div class="col-md-6">
                                        <span class="data-label">Modalidad</span>
                                        <p class="data-value">{{ $tesisVisible->modalidad ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Estado</span>
                                        <p class="data-value">{{ $tesisVisible->estado ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-12">
                                        <span class="data-label">Título</span>
                                        <p class="data-value">{{ $tesisVisible->titulo ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Director</span>
                                        <p class="data-value">
                                            @if($tesisVisible->director)
                                                {{ $tesisVisible->director->first_name }}
                                                {{ $tesisVisible->director->last_name }}
                                                {{ $tesisVisible->director->second_name }}
                                            @else
                                                No asignado
                                            @endif
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Codirector</span>
                                        <p class="data-value">
                                            @if($tesisVisible->coDirector)
                                                {{ $tesisVisible->coDirector->first_name }}
                                                {{ $tesisVisible->coDirector->last_name }}
                                                {{ $tesisVisible->coDirector->second_name }}
                                            @else
                                                No asignado
                                            @endif
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Fecha de aprobación</span>
                                        <p class="data-value">{{ $tesisVisible->fecha_aprobacion ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Periodo</span>
                                        <p class="data-value">{{ $tesisVisible->periodo ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Repositorio</span>
                                        <p class="data-value">{{ $tesisVisible->repositorio ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Posgrado</span>
                                        <p class="data-value">{{ $tesisVisible->posgrado ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Periodo de admisión</span>
                                        <p class="data-value">{{ $tesisVisible->periodo_admision ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Créditos cursados</span>
                                        <p class="data-value">{{ $tesisVisible->creditos_cursados ?? 'No registrados' }}</p>
                                    </div>

                                </div>

                            @else

                                <div class="empty-state">
                                    <i class="fa-solid fa-book-open d-block"></i>
                                    <p>No hay información de trabajo de grado registrada.</p>
                                </div>

                            @endif

                        </div>
                    </div>
                </div>
            @endif

            {{-- 6. PRÁCTICA EMPRESARIAL --}}
            <div class="tab-pane fade" id="practice">

                <div class="card section-card shadow-sm mb-4">

                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="section-icon">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <div>
                            <h5 class="section-title mb-0">Práctica empresarial</h5>
                            <small class="text-secondary">
                                {{ $esProfesor ? 'Prácticas asignadas al profesor actual' : 'Experiencia y seguimiento de práctica' }}
                            </small>
                        </div>
                    </div>

                    <div class="card-body">

                        @forelse($practicasVisibles as $practice)

                            <div class="border rounded-3 p-3 mb-3">

                                <h6 class="fw-bold text-sige mb-3">
                                    {{ $practice->empresa ?? 'Empresa no registrada' }}
                                </h6>

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <span class="data-label">Periodo</span>
                                        <p class="data-value">{{ $practice->periodo ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Profesor</span>
                                        <p class="data-value">
                                            @if($practice->teacher)
                                                {{ $practice->teacher->first_name }}
                                                {{ $practice->teacher->last_name }}
                                                {{ $practice->teacher->second_name }}
                                            @else
                                                Sin profesor asignado
                                            @endif
                                        </p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Jefe inmediato</span>
                                        <p class="data-value">{{ $practice->jefe_inmediato ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Actividades</span>
                                        <p class="data-value">{{ $practice->actividades ?? 'No registradas' }}</p>
                                    </div>

                                    <div class="col-12">
                                        <span class="data-label">Observaciones</span>
                                        <p class="data-value">{{ $practice->observaciones ?? 'Sin observaciones' }}</p>
                                    </div>

                                </div>
                            </div>

                        @empty

                            <div class="empty-state">
                                <i class="fa-solid fa-briefcase d-block"></i>
                                <p>No hay prácticas empresariales registradas para consultar.</p>
                            </div>

                        @endforelse

                    </div>
                </div>
            </div>

            {{-- 7. INTERACCIÓN INTERDISCIPLINAR --}}
            <div class="tab-pane fade" id="interaction">

                <div class="card section-card shadow-sm mb-4">

                    <div class="card-header d-flex align-items-center gap-3">
                        <div class="section-icon">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <div>
                            <h5 class="section-title mb-0">Interacción interdisciplinar</h5>
                            <small class="text-secondary">
                                {{ $esProfesor ? 'Interacciones relacionadas con el profesor actual' : 'Participación en actividades y experiencias' }}
                            </small>
                        </div>
                    </div>

                    <div class="card-body">

                        @forelse($interaccionesVisibles as $interaction)

                            <div class="border rounded-3 p-3 mb-3">
                                <span class="data-label">Tipo de interacción</span>
                                <p class="data-value">
                                    {{ $interaction->tipo ?? 'Interacción registrada' }}
                                </p>
                            </div>

                        @empty

                            <div class="empty-state">
                                <i class="fa-solid fa-people-group d-block"></i>
                                <p>No hay interacciones interdisciplinares registradas para consultar.</p>
                            </div>

                        @endforelse

                    </div>
                </div>
            </div>

            {{-- 8. PERFIL DE INGRESO Y EGRESO --}}
            @if(!$esProfesor)
                <div class="tab-pane fade" id="admission">

                    <div class="card section-card shadow-sm mb-4">

                        <div class="card-header d-flex align-items-center gap-3">
                            <div class="section-icon">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                            <div>
                                <h5 class="section-title mb-0">Perfil de ingreso y egreso</h5>
                                <small class="text-secondary">Información de ingreso y seguimiento del estudiante</small>
                            </div>
                        </div>

                        <div class="card-body">

                            @if($student->admission)

                                <h6 class="section-title text-sige mb-3">Información de ingreso</h6>

                                <div class="row g-4">

                                    <div class="col-md-6 col-lg-4">
                                        <span class="data-label">Colegio</span>
                                        <p class="data-value">{{ $student->admission->school ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <span class="data-label">Puntaje Saber 11</span>
                                        <p class="data-value">{{ $student->admission->saber11_score ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <span class="data-label">Puntaje de admisión</span>
                                        <p class="data-value">{{ $student->admission->admission_score ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <span class="data-label">Puesto de admisión</span>
                                        <p class="data-value">{{ $student->admission->admission_rank ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <span class="data-label">Ciudad de origen</span>
                                        <p class="data-value">{{ $student->admission->origin_city ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <span class="data-label">Departamento de origen</span>
                                        <p class="data-value">{{ $student->admission->origin_department ?? 'No registrado' }}</p>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <span class="data-label">Resultados OSO</span>
                                        <p class="data-value">{{ $student->admission->oso_results ?? 'No registrados' }}</p>
                                    </div>

                                </div>

                                <hr class="my-4">

                                <h6 class="section-title text-sige mb-3">Información de bienestar y salud</h6>

                                <div class="row g-4">

                                    <div class="col-md-6">
                                        <span class="data-label">Salud mental</span>
                                        <p class="data-value">{{ $student->admission->mental_health ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Salud física</span>
                                        <p class="data-value">{{ $student->admission->physical_health ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Discapacidad</span>
                                        <p class="data-value">{{ $student->admission->disability ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Patologías</span>
                                        <p class="data-value">{{ $student->admission->pathologies ?? 'No registradas' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Fecha de registro de patologías</span>
                                        <p class="data-value">{{ $student->admission->pathologies_registration_date ?? 'No registrada' }}</p>
                                    </div>

                                </div>

                                <hr class="my-4">

                                <h6 class="section-title text-sige mb-3">Información de egreso</h6>

                                <div class="row g-4">

                                    <div class="col-md-6">
                                        <span class="data-label">Fecha Saber Pro</span>
                                        <p class="data-value">{{ $student->admission->saberpro_date ?? 'No registrada' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Resultados Saber Pro</span>
                                        <p class="data-value">{{ $student->admission->saberpro_results ?? 'No registrados' }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <span class="data-label">Pasatiempo formal</span>
                                        <p class="data-value">{{ $student->admission->formal_hobby ?? 'No registrado' }}</p>
                                    </div>

                                </div>

                            @else

                                <div class="empty-state">
                                    <i class="fa-solid fa-user-graduate d-block"></i>
                                    <p>No hay información del perfil de ingreso registrada.</p>
                                </div>

                            @endif

                        </div>
                    </div>
                </div>
            @endif

            {{-- 9. REPORTES --}}
            @if(!$esProfesor)
                <div class="tab-pane fade" id="reports">

                    <div class="card section-card shadow-sm mb-4">

                        <div class="card-header d-flex align-items-center gap-3">
                            <div class="section-icon">
                                <i class="fa-solid fa-file-export"></i>
                            </div>
                            <div>
                                <h5 class="section-title mb-0">Reportes del estudiante</h5>
                                <small class="text-secondary">Opciones de descarga de información</small>
                            </div>
                        </div>

                        <div class="card-body">

                            <p class="text-secondary mb-4">
                                Desde este módulo se podrán generar reportes con la información
                                consolidada del estudiante.
                            </p>

                            <div class="d-flex flex-wrap gap-3">

@if(auth()->user()->role->nombre == 'Dirección' ||
    auth()->user()->role->nombre == 'Estudiante')

    <a href="{{ route('student.report.pdf', $student->id) }}"
       class="btn btn-outline-danger">
        Descargar PDF
    </a>

    <a href="{{ route('student.report.excel', $student->id) }}"
       class="btn btn-outline-success">
        Descargar Excel
    </a>

@endif

                            </div>

                            <small class="text-secondary d-block mt-3">
                                Las descargas estarán disponibles cuando se implemente la generación de reportes.
                            </small>

                        </div>
                    </div>
                </div>
            @endif

        </div>

    </main>

    {{-- FOOTER INTEGRA --}}
    <footer class="sige-footer">

        <div class="container">

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="footer-brand mb-3">
                        IN<span>TEGRA</span>
                    </div>

                    <p class="footer-description">
                        Sistema Integral de Gestión y Seguimiento Estudiantil.
                        Una herramienta para organizar, consultar y facilitar
                        el seguimiento de la información estudiantil.
                    </p>

                </div>

                <div class="col-md-4">

                    <h5>SOBRE INTEGRA</h5>

                    <p>
                        Sistema creado para organizar, consultar e integrar
                        la información académica y administrativa de los
                        estudiantes del Programa de Administración de
                        Sistemas Informáticos.
                    </p>

                </div>

                <div class="col-md-4">

                    <h5>CONTACTO</h5>

                    <p>
                        <i class="fa-solid fa-graduation-cap footer-icon"></i>
                        Programa de Administración de Sistemas Informáticos
                    </p>

                    <p>
                        <i class="fa-solid fa-building-columns footer-icon"></i>
                        Universidad Nacional de Colombia
                    </p>

                </div>

            </div>

            <hr>

            <p class="copyright">
                © 2026 INTEGRA - Sistema Integral de Gestión y Seguimiento Estudiantil.
                Todos los derechos reservados.
            </p>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
