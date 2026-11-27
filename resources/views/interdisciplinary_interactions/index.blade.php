
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>Interacción Interdisciplinar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">

    <style>
        .interaction-page .page-title {
            color: #50121c;
            font-weight: 700;
        }

        .interaction-page .student-card {
            border: 1px solid #eadfe1;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(80, 18, 28, .05);
        }

        .interaction-page .student-card-header {
            background: #f8eff1;
            color: #50121c;
            padding: 16px 20px;
            border-bottom: 1px solid #eadfe1;
        }

        .interaction-accordion .accordion-item {
            border: 1px solid #e8dfe1;
            border-radius: 10px !important;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .interaction-accordion .accordion-button {
            background: #fff;
            color: #50121c;
            padding: 16px 20px;
            box-shadow: none;
            font-size: 14px;
        }

        .interaction-accordion .accordion-button:not(.collapsed) {
            background: #f8eff1;
            color: #50121c;
        }

        .interaction-accordion .accordion-button:focus {
            box-shadow: 0 0 0 3px rgba(120, 29, 43, .12);
        }

        .interaction-accordion .accordion-body {
            background: #fff;
            padding: 22px;
        }

        .interaction-detail {
            padding: 17px;
            background: #faf8f8;
            border-radius: 8px;
            border-left: 4px solid #781d2b;
        }

        .interaction-detail p {
            margin-bottom: 9px;
            color: #555;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .interaction-detail-title {
            color: #781d2b;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .student-document {
            color: #777;
            font-size: 13px;
        }

        .student-record-count {
            background: #f2e5e8;
            color: #781d2b;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 12px;
            white-space: nowrap;
        }

        .chart-container {
            position: relative;
            height: 350px;
            max-width: 850px;
            margin: auto;
        }

        @media (max-width: 576px) {
            .interaction-accordion .accordion-button {
                padding: 13px;
            }

            .interaction-accordion .accordion-body {
                padding: 12px;
            }

            .chart-container {
                height: 300px;
            }
        }
    </style>
</head>

<body>

@include('partials.header')

<div class="container py-5 interaction-page">

    <!-- TÍTULO -->
    <div class="row mb-4">
        <div class="col-12">

            <h2 class="page-title">Historia de Interacción Interdisciplinar</h2>

            <p class="subtitle">
                Registra y consulta las diferentes actividades, proyectos,
                eventos y experiencias interdisciplinarias del estudiante.
            </p>

            <div class="index-page-actions justify-content-start mt-2">
                <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                    <i class="fa fa-home"></i>
                    Volver al inicio
                </a>
            </div>

        </div>
    </div>

    <!-- MENSAJES -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Verifica los siguientes campos:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- ESTADÍSTICAS: SOLO DIRECCIÓN -->
    @if ($rol === 'Dirección')

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Participación en actividades interdisciplinarias</h4>
            </div>

            <div class="card-body p-4">

                <p class="text-muted mb-4">
                    Distribución de las participaciones registradas por categoría.
                </p>

                <div class="chart-container">
                    <canvas id="participacionChart"></canvas>
                </div>

            </div>
        </div>

    @endif


    <!-- SELECTOR DE CATEGORÍA -->

<!-- FILTROS DE CONSULTA: DIRECCIÓN Y PROFESOR -->
@if ($rol === 'Dirección' || $rol === 'Profesor')

    <div class="card mb-4 student-card">

        <div class="card-body p-4">

            <h5 class="mb-2">Consultar estudiantes</h5>

            <p class="text-muted mb-4">
                Puedes buscar por documento, seleccionar un tipo de actividad
                o combinar ambos filtros.
            </p>

            <form action="{{ route('interdisciplinary-interactions.index') }}"
                  method="GET">

                <div class="row align-items-end">

                    <!-- FILTRO POR DOCUMENTO -->
                    <div class="col-md-5 mb-3">

                        <label for="documento" class="form-label">
                            Documento del estudiante
                        </label>

                        <input
                            type="text"
                            name="documento"
                            id="documento"
                            class="form-control"
                            placeholder="Escribe el número de documento"
                            value="{{ $documento ?? '' }}"
                        >

                    </div>

                    <!-- FILTRO POR TIPO DE ACTIVIDAD -->
                    <div class="col-md-5 mb-3">

                        <label for="tipo_seccion" class="form-label">
                            Tipo de actividad
                        </label>

                        <select
                            name="tipo_seccion"
                            id="tipo_seccion"
                            class="form-select">

                            <option value="">
                                Todas las categorías
                            </option>

                            <option value="internships"
                                {{ $tipoSeleccionado == 'internships' ? 'selected' : '' }}>
                                Pasantías / Convenio SUMA
                            </option>

                            <option value="research"
                                {{ $tipoSeleccionado == 'research' ? 'selected' : '' }}>
                                Investigación / Extensión
                            </option>

                            <option value="sports_culture"
                                {{ $tipoSeleccionado == 'sports_culture' ? 'selected' : '' }}>
                                Deporte / Cultura
                            </option>

                            <option value="events"
                                {{ $tipoSeleccionado == 'events' ? 'selected' : '' }}>
                                Participación en eventos
                            </option>

                            <option value="publications"
                                {{ $tipoSeleccionado == 'publications' ? 'selected' : '' }}>
                                Publicaciones / Certificaciones
                            </option>

                            <option value="affiliations"
                                {{ $tipoSeleccionado == 'affiliations' ? 'selected' : '' }}>
                                Vinculaciones
                            </option>

                        </select>

                    </div>

                    <!-- BOTONES -->
                    <div class="col-md-2 mb-3 d-flex gap-2">

                        <button type="submit"
                                class="btn btn-success custom-btn w-100">
                            <i class="fa fa-search me-1"></i>
                            Filtrar
                        </button>

                    </div>

                    @if (($documento ?? '') !== '' || $tipoSeleccionado)

                        <div class="col-12">

                            <a href="{{ route('interdisciplinary-interactions.index') }}"
                               class="btn btn-outline-secondary btn-sm">

                                <i class="fa fa-times me-1"></i>
                                Limpiar filtros

                            </a>

                        </div>

                    @endif

                </div>

            </form>

        </div>

    </div>

@endif


    {{-- ===================================================== --}}
    {{-- PASANTÍAS / CONVENIO SUMA --}}
    {{-- ===================================================== --}}

    @if ($rol === 'Estudiante' || $tipoSeleccionado === 'internships')

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Pasantías / Convenio SUMA</h4>
            </div>

            <div class="card-body">

                @if ($rol === 'Estudiante')

                    <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="tipo_seccion" value="internships">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Alcance</label>
                                <select class="form-select" name="alcance" required>
                                    <option value="">Seleccione</option>
                                    <option value="Nacional">Nacional</option>
                                    <option value="Internacional">Internacional</option>
                                    <option value="SUMA">SUMA</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Institución / Entidad</label>
                                <input type="text" class="form-control"
                                       name="institucion" maxlength="255" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Objeto</label>
                                <textarea class="form-control" name="objeto"
                                          rows="3" maxlength="2000" required></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>
                                <input type="date" class="form-control"
                                       name="fecha_inicio" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>
                                <input type="date" class="form-control"
                                       name="fecha_fin" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Convenio / Convocatoria / Apoyo</label>
                                <input type="text" class="form-control"
                                       name="convenio_apoyo" maxlength="255">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Docente relacionado</label>
                                <input type="text" class="form-control"
                                       name="docente_relacionado" maxlength="255">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success custom-btn">
                            Agregar
                        </button>

                    </form>

                @endif


                @if ($rol === 'Estudiante')

                    @forelse ($interactions->where('tipo_seccion', 'internships') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>

                        <p><strong>Alcance:</strong> {{ $interaction->alcance }}</p>
                        <p><strong>Institución:</strong> {{ $interaction->institucion }}</p>
                        <p><strong>Objeto:</strong> {{ $interaction->objeto }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Convenio / Convocatoria / Apoyo:</strong> {{ $interaction->convenio_apoyo }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                           class="btn btn-primary btn-sm">
                            Modificar
                        </a>

                    @empty
                        <p class="text-muted mt-3">No tienes registros guardados.</p>
                    @endforelse

                @else

                    @php
                        $registrosCategoria = $interactions
                            ->where('tipo_seccion', 'internships')
                            ->groupBy('student_id');
                    @endphp

                    @if ($registrosCategoria->isNotEmpty())

                        <div class="accordion interaction-accordion">

                            @foreach ($registrosCategoria as $studentId => $registros)

                                @php
                                    $estudiante = $registros->first()->student;
                                    $nombreCompleto = trim(
                                        ($estudiante->nombre ?? '') . ' ' .
                                        ($estudiante->primer_apellido ?? '') . ' ' .
                                        ($estudiante->segundo_apellido ?? '')
                                    );

                                    $panelId = 'internships-' . $studentId;
                                @endphp

                                <div class="accordion-item">

                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $panelId }}">

                                            <div class="d-flex flex-column flex-md-row w-100 gap-1 gap-md-4">
                                                <strong>{{ $nombreCompleto ?: 'Estudiante sin nombre' }}</strong>
                                                <span class="student-document">
                                                    Documento: {{ $estudiante->documento ?? 'No registrado' }}
                                                </span>
                                                <span class="student-record-count ms-md-auto me-md-3">
                                                    {{ $registros->count() }} registros
                                                </span>
                                            </div>

                                        </button>
                                    </h2>

                                    <div id="{{ $panelId }}" class="accordion-collapse collapse">

                                        <div class="accordion-body">

                                            @foreach ($registros as $interaction)

                                                <div class="interaction-detail mb-3">

                                                    <h6 class="interaction-detail-title">
                                                        Actividad {{ $loop->iteration }}
                                                    </h6>

                                                    <p><strong>Alcance:</strong> {{ $interaction->alcance }}</p>
                                                    <p><strong>Institución:</strong> {{ $interaction->institucion }}</p>
                                                    <p><strong>Objeto:</strong> {{ $interaction->objeto }}</p>
                                                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                                                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                                                    <p><strong>Convenio / Convocatoria / Apoyo:</strong> {{ $interaction->convenio_apoyo }}</p>
                                                    <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else
                        <p class="text-muted">No hay registros guardados en esta categoría.</p>
                    @endif

                @endif

            </div>
        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- INVESTIGACIÓN / EXTENSIÓN --}}
    {{-- ===================================================== --}}

    @if ($rol === 'Estudiante' || $tipoSeleccionado === 'research')

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Participación en Investigación / Extensión</h4>
            </div>

            <div class="card-body">

                @if ($rol === 'Estudiante')

                    <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="tipo_seccion" value="research">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipo</label>
                                <select class="form-select" name="tipo" required>
                                    <option value="">Seleccione</option>
                                    <option value="Grupo de Investigación">Grupo de Investigación</option>
                                    <option value="Semillero">Semillero</option>
                                    <option value="Proyecto de Investigación">Proyecto de Investigación</option>
                                    <option value="Proyecto de Extensión">Proyecto de Extensión</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control"
                                       name="nombre" maxlength="255" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción / Actividades / Observaciones</label>
                                <textarea class="form-control" name="descripcion"
                                          rows="3" maxlength="2000" required></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>
                                <input type="date" class="form-control"
                                       name="fecha_inicio" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>
                                <input type="date" class="form-control"
                                       name="fecha_fin" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Docente relacionado</label>
                                <input type="text" class="form-control"
                                       name="docente_relacionado" maxlength="255">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success custom-btn">
                            Agregar
                        </button>

                    </form>

                @endif


                @if ($rol === 'Estudiante')

                    @forelse ($interactions->where('tipo_seccion', 'research') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>
                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Nombre:</strong> {{ $interaction->nombre }}</p>
                        <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                           class="btn btn-primary btn-sm">
                            Modificar
                        </a>

                    @empty
                        <p class="text-muted mt-3">No tienes registros guardados.</p>
                    @endforelse

                @else

                    @php
                        $registrosCategoria = $interactions
                            ->where('tipo_seccion', 'research')
                            ->groupBy('student_id');
                    @endphp

                    @if ($registrosCategoria->isNotEmpty())

                        <div class="accordion interaction-accordion">

                            @foreach ($registrosCategoria as $studentId => $registros)

                                @php
                                    $estudiante = $registros->first()->student;
                                    $nombreCompleto = trim(
                                        ($estudiante->nombre ?? '') . ' ' .
                                        ($estudiante->primer_apellido ?? '') . ' ' .
                                        ($estudiante->segundo_apellido ?? '')
                                    );

                                    $panelId = 'research-' . $studentId;
                                @endphp

                                <div class="accordion-item">

                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $panelId }}">

                                            <div class="d-flex flex-column flex-md-row w-100 gap-1 gap-md-4">
                                                <strong>{{ $nombreCompleto ?: 'Estudiante sin nombre' }}</strong>
                                                <span class="student-document">
                                                    Documento: {{ $estudiante->documento ?? 'No registrado' }}
                                                </span>
                                                <span class="student-record-count ms-md-auto me-md-3">
                                                    {{ $registros->count() }} registros
                                                </span>
                                            </div>

                                        </button>
                                    </h2>

                                    <div id="{{ $panelId }}" class="accordion-collapse collapse">
                                        <div class="accordion-body">

                                            @foreach ($registros as $interaction)

                                                <div class="interaction-detail mb-3">

                                                    <h6 class="interaction-detail-title">
                                                        Actividad {{ $loop->iteration }}
                                                    </h6>

                                                    <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                                                    <p><strong>Nombre:</strong> {{ $interaction->nombre }}</p>
                                                    <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                                                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                                                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                                                    <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else
                        <p class="text-muted">No hay registros guardados en esta categoría.</p>
                    @endif

                @endif

            </div>
        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- DEPORTE / CULTURA --}}
    {{-- ===================================================== --}}

    @if ($rol === 'Estudiante' || $tipoSeleccionado === 'sports_culture')

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Participación en Deporte / Cultura</h4>
            </div>

            <div class="card-body">

                @if ($rol === 'Estudiante')

                    <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="tipo_seccion" value="sports_culture">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipo</label>
                                <select class="form-select" name="tipo" required>
                                    <option value="">Seleccione</option>
                                    <option value="Grupo deportivo">Grupo deportivo</option>
                                    <option value="Grupo cultural">Grupo cultural</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control"
                                       name="nombre" maxlength="255" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción / Actividades / Logros</label>
                                <textarea class="form-control" name="descripcion"
                                          rows="3" maxlength="2000"></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>
                                <input type="date" class="form-control"
                                       name="fecha_inicio" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>
                                <input type="date" class="form-control"
                                       name="fecha_fin" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Participación</label>
                                <select class="form-select" name="participacion" required>
                                    <option value="">Seleccione</option>
                                    <option value="Interno">Interno</option>
                                    <option value="Externo">Externo</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Docente relacionado</label>
                                <input type="text" class="form-control"
                                       name="docente_relacionado" maxlength="255">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success custom-btn">
                            Agregar
                        </button>

                    </form>

                @endif


                @if ($rol === 'Estudiante')

                    @forelse ($interactions->where('tipo_seccion', 'sports_culture') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>
                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Nombre:</strong> {{ $interaction->nombre }}</p>
                        <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Participación:</strong> {{ $interaction->participacion }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                           class="btn btn-primary btn-sm">
                            Modificar
                        </a>

                    @empty
                        <p class="text-muted mt-3">No tienes registros guardados.</p>
                    @endforelse

                @else

                    @php
                        $registrosCategoria = $interactions
                            ->where('tipo_seccion', 'sports_culture')
                            ->groupBy('student_id');
                    @endphp

                    @if ($registrosCategoria->isNotEmpty())

                        <div class="accordion interaction-accordion">

                            @foreach ($registrosCategoria as $studentId => $registros)

                                @php
                                    $estudiante = $registros->first()->student;
                                    $nombreCompleto = trim(
                                        ($estudiante->nombre ?? '') . ' ' .
                                        ($estudiante->primer_apellido ?? '') . ' ' .
                                        ($estudiante->segundo_apellido ?? '')
                                    );

                                    $panelId = 'sports-' . $studentId;
                                @endphp

                                <div class="accordion-item">

                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $panelId }}">

                                            <div class="d-flex flex-column flex-md-row w-100 gap-1 gap-md-4">
                                                <strong>{{ $nombreCompleto ?: 'Estudiante sin nombre' }}</strong>
                                                <span class="student-document">
                                                    Documento: {{ $estudiante->documento ?? 'No registrado' }}
                                                </span>
                                                <span class="student-record-count ms-md-auto me-md-3">
                                                    {{ $registros->count() }} registros
                                                </span>
                                            </div>

                                        </button>
                                    </h2>

                                    <div id="{{ $panelId }}" class="accordion-collapse collapse">
                                        <div class="accordion-body">

                                            @foreach ($registros as $interaction)

                                                <div class="interaction-detail mb-3">

                                                    <h6 class="interaction-detail-title">
                                                        Actividad {{ $loop->iteration }}
                                                    </h6>

                                                    <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                                                    <p><strong>Nombre:</strong> {{ $interaction->nombre }}</p>
                                                    <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                                                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                                                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                                                    <p><strong>Participación:</strong> {{ $interaction->participacion }}</p>
                                                    <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else
                        <p class="text-muted">No hay registros guardados en esta categoría.</p>
                    @endif

                @endif

            </div>
        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- EVENTOS --}}
    {{-- ===================================================== --}}

    @if ($rol === 'Estudiante' || $tipoSeleccionado === 'events')

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Participación en Eventos</h4>
            </div>

            <div class="card-body">

                @if ($rol === 'Estudiante')

                    <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="tipo_seccion" value="events">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Modalidad</label>
                                <select class="form-select" name="modalidad" required>
                                    <option value="">Seleccione</option>
                                    <option value="Organizador">Organizador</option>
                                    <option value="Ponente">Ponente</option>
                                    <option value="Asistente">Asistente</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre del evento</label>
                                <input type="text" class="form-control"
                                       name="nombre" maxlength="255" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Ciudad</label>
                                <input type="text" class="form-control"
                                       name="ciudad" maxlength="255" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de inicio</label>
                                <input type="date" class="form-control"
                                       name="fecha_inicio" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de finalización</label>
                                <input type="date" class="form-control"
                                       name="fecha_fin" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Docente relacionado</label>
                                <input type="text" class="form-control"
                                       name="docente_relacionado" maxlength="255">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success custom-btn">
                            Agregar
                        </button>

                    </form>

                @endif


                @if ($rol === 'Estudiante')

                    @forelse ($interactions->where('tipo_seccion', 'events') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>
                        <p><strong>Modalidad:</strong> {{ $interaction->modalidad }}</p>
                        <p><strong>Nombre del evento:</strong> {{ $interaction->nombre }}</p>
                        <p><strong>Ciudad:</strong> {{ $interaction->ciudad }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                           class="btn btn-primary btn-sm">
                            Modificar
                        </a>

                    @empty
                        <p class="text-muted mt-3">No tienes registros guardados.</p>
                    @endforelse

                @else

                    @php
                        $registrosCategoria = $interactions
                            ->where('tipo_seccion', 'events')
                            ->groupBy('student_id');
                    @endphp

                    @if ($registrosCategoria->isNotEmpty())

                        <div class="accordion interaction-accordion">

                            @foreach ($registrosCategoria as $studentId => $registros)

                                @php
                                    $estudiante = $registros->first()->student;
                                    $nombreCompleto = trim(
                                        ($estudiante->nombre ?? '') . ' ' .
                                        ($estudiante->primer_apellido ?? '') . ' ' .
                                        ($estudiante->segundo_apellido ?? '')
                                    );

                                    $panelId = 'events-' . $studentId;
                                @endphp

                                <div class="accordion-item">

                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $panelId }}">

                                            <div class="d-flex flex-column flex-md-row w-100 gap-1 gap-md-4">
                                                <strong>{{ $nombreCompleto ?: 'Estudiante sin nombre' }}</strong>
                                                <span class="student-document">
                                                    Documento: {{ $estudiante->documento ?? 'No registrado' }}
                                                </span>
                                                <span class="student-record-count ms-md-auto me-md-3">
                                                    {{ $registros->count() }} registros
                                                </span>
                                            </div>

                                        </button>
                                    </h2>

                                    <div id="{{ $panelId }}" class="accordion-collapse collapse">
                                        <div class="accordion-body">

                                            @foreach ($registros as $interaction)

                                                <div class="interaction-detail mb-3">

                                                    <h6 class="interaction-detail-title">
                                                        Actividad {{ $loop->iteration }}
                                                    </h6>

                                                    <p><strong>Modalidad:</strong> {{ $interaction->modalidad }}</p>
                                                    <p><strong>Nombre del evento:</strong> {{ $interaction->nombre }}</p>
                                                    <p><strong>Ciudad:</strong> {{ $interaction->ciudad }}</p>
                                                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                                                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                                                    <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else
                        <p class="text-muted">No hay registros guardados en esta categoría.</p>
                    @endif

                @endif

            </div>
        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- PUBLICACIONES / CERTIFICACIONES --}}
    {{-- ===================================================== --}}

    @if ($rol === 'Estudiante' || $tipoSeleccionado === 'publications')

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Publicaciones / Certificaciones</h4>
            </div>

            <div class="card-body">

                @if ($rol === 'Estudiante')

                    <form action="{{ route('interdisciplinary-interactions.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden" name="tipo_seccion" value="publications">

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" name="tipo" required>
                                <option value="">Seleccione</option>
                                <option value="Publicación">Publicación</option>
                                <option value="Certificación">Certificación</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Descripción de la publicación o certificación
                            </label>
                            <textarea class="form-control"
                                      name="descripcion"
                                      rows="4"
                                      maxlength="2000"
                                      required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="archivos" class="form-label">
                                Adjuntar publicaciones o certificaciones
                            </label>

                            <input type="file"
                                   name="archivos[]"
                                   id="archivos"
                                   class="form-control"
                                   multiple
                                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">

                            <small class="text-muted">
                                Puedes seleccionar varios archivos.
                                Tamaño máximo: 5 MB por archivo.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Docente relacionado</label>
                            <input type="text" class="form-control"
                                   name="docente_relacionado" maxlength="255">
                        </div>

                        <button type="submit" class="btn btn-success custom-btn">
                            Agregar
                        </button>

                    </form>

                @endif


                @if ($rol === 'Estudiante')

                    @forelse ($interactions->where('tipo_seccion', 'publications') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>
                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        <div class="mt-3">
                            <strong>Archivos adjuntos:</strong>

                            @if (!empty($interaction->archivos) && count($interaction->archivos) > 0)

                                <ul class="list-group mt-2">
                                    @foreach ($interaction->archivos as $archivo)
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            <span>{{ basename($archivo) }}</span>

                                            <a href="{{ asset('storage/' . $archivo) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-outline-primary btn-sm">
                                                Ver archivo
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>

                            @else
                                <p class="text-muted">No hay archivos adjuntos.</p>
                            @endif
                        </div>

                        <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                           class="btn btn-primary btn-sm mt-3">
                            Modificar
                        </a>

                    @empty
                        <p class="text-muted mt-3">No tienes registros guardados.</p>
                    @endforelse

                @else

                    @php
                        $registrosCategoria = $interactions
                            ->where('tipo_seccion', 'publications')
                            ->groupBy('student_id');
                    @endphp

                    @if ($registrosCategoria->isNotEmpty())

                        <div class="accordion interaction-accordion">

                            @foreach ($registrosCategoria as $studentId => $registros)

                                @php
                                    $estudiante = $registros->first()->student;
                                    $nombreCompleto = trim(
                                        ($estudiante->nombre ?? '') . ' ' .
                                        ($estudiante->primer_apellido ?? '') . ' ' .
                                        ($estudiante->segundo_apellido ?? '')
                                    );

                                    $panelId = 'publications-' . $studentId;
                                @endphp

                                <div class="accordion-item">

                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $panelId }}">

                                            <div class="d-flex flex-column flex-md-row w-100 gap-1 gap-md-4">
                                                <strong>{{ $nombreCompleto ?: 'Estudiante sin nombre' }}</strong>
                                                <span class="student-document">
                                                    Documento: {{ $estudiante->documento ?? 'No registrado' }}
                                                </span>
                                                <span class="student-record-count ms-md-auto me-md-3">
                                                    {{ $registros->count() }} registros
                                                </span>
                                            </div>

                                        </button>
                                    </h2>

                                    <div id="{{ $panelId }}" class="accordion-collapse collapse">
                                        <div class="accordion-body">

                                            @foreach ($registros as $interaction)

                                                <div class="interaction-detail mb-3">

                                                    <h6 class="interaction-detail-title">
                                                        Actividad {{ $loop->iteration }}
                                                    </h6>

                                                    <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                                                    <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                                                    <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                                                    <div class="mt-3">
                                                        <strong>Archivos adjuntos:</strong>

                                                        @if (!empty($interaction->archivos) && count($interaction->archivos) > 0)

                                                            <ul class="list-group mt-2">
                                                                @foreach ($interaction->archivos as $archivo)
                                                                    <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">

                                                                        <span>{{ basename($archivo) }}</span>

                                                                        <a href="{{ asset('storage/' . $archivo) }}"
                                                                           target="_blank"
                                                                           rel="noopener noreferrer"
                                                                           class="btn btn-outline-primary btn-sm">
                                                                            Ver archivo
                                                                        </a>

                                                                    </li>
                                                                @endforeach
                                                            </ul>

                                                        @else
                                                            <p class="text-muted">No hay archivos adjuntos.</p>
                                                        @endif
                                                    </div>

                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else
                        <p class="text-muted">No hay registros guardados en esta categoría.</p>
                    @endif

                @endif

            </div>
        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- VINCULACIONES --}}
    {{-- ===================================================== --}}

    @if ($rol === 'Estudiante' || $tipoSeleccionado === 'affiliations')

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Vinculaciones</h4>
            </div>

            <div class="card-body">

                @if ($rol === 'Estudiante')

                    <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="tipo_seccion" value="affiliations">

                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tipo</label>
                                <select class="form-select" name="tipo" required>
                                    <option value="">Seleccione</option>
                                    <option value="Estudiante Auxiliar">Estudiante Auxiliar</option>
                                    <option value="Becario">Becario</option>
                                    <option value="Monitor">Monitor</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de inicio</label>
                                <input type="date" class="form-control"
                                       name="fecha_inicio" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de finalización</label>
                                <input type="date" class="form-control"
                                       name="fecha_fin" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Docente relacionado</label>
                                <input type="text" class="form-control"
                                       name="docente_relacionado" maxlength="255">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-success custom-btn">
                            Agregar
                        </button>

                    </form>

                @endif


                @if ($rol === 'Estudiante')

                    @forelse ($interactions->where('tipo_seccion', 'affiliations') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>
                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                           class="btn btn-primary btn-sm">
                            Modificar
                        </a>

                    @empty
                        <p class="text-muted mt-3">No tienes registros guardados.</p>
                    @endforelse

                @else

                    @php
                        $registrosCategoria = $interactions
                            ->where('tipo_seccion', 'affiliations')
                            ->groupBy('student_id');
                    @endphp

                    @if ($registrosCategoria->isNotEmpty())

                        <div class="accordion interaction-accordion">

                            @foreach ($registrosCategoria as $studentId => $registros)

                                @php
                                    $estudiante = $registros->first()->student;
                                    $nombreCompleto = trim(
                                        ($estudiante->nombre ?? '') . ' ' .
                                        ($estudiante->primer_apellido ?? '') . ' ' .
                                        ($estudiante->segundo_apellido ?? '')
                                    );

                                    $panelId = 'affiliations-' . $studentId;
                                @endphp

                                <div class="accordion-item">

                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $panelId }}">

                                            <div class="d-flex flex-column flex-md-row w-100 gap-1 gap-md-4">
                                                <strong>{{ $nombreCompleto ?: 'Estudiante sin nombre' }}</strong>
                                                <span class="student-document">
                                                    Documento: {{ $estudiante->documento ?? 'No registrado' }}
                                                </span>
                                                <span class="student-record-count ms-md-auto me-md-3">
                                                    {{ $registros->count() }} registros
                                                </span>
                                            </div>

                                        </button>
                                    </h2>

                                    <div id="{{ $panelId }}" class="accordion-collapse collapse">
                                        <div class="accordion-body">

                                            @foreach ($registros as $interaction)

                                                <div class="interaction-detail mb-3">

                                                    <h6 class="interaction-detail-title">
                                                        Actividad {{ $loop->iteration }}
                                                    </h6>

                                                    <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                                                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                                                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                                                    <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else
                        <p class="text-muted">No hay registros guardados en esta categoría.</p>
                    @endif

                @endif

            </div>
        </div>

    @endif


    {{-- MENSAJES DE CONSULTA --}}
    @if (($rol === 'Dirección' || $rol === 'Profesor') && !$tipoSeleccionado)

        <div class="alert alert-info">
            <i class="fa fa-info-circle me-2"></i>
            Selecciona una categoría para consultar los registros de los estudiantes.
        </div>

    @elseif (($rol === 'Dirección' || $rol === 'Profesor') && $interactions->isEmpty())

        <div class="alert alert-warning">
            <i class="fa fa-exclamation-circle me-2"></i>
            No se encontraron estudiantes con registros en esta categoría.
        </div>

    @endif


    <!-- VOLVER AL INICIO -->
    <div class="index-page-actions mt-4">
        <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
            <i class="fa fa-home"></i>
            Volver al inicio
        </a>
    </div>

</div>


<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@if ($rol === 'Dirección')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const categorias = @json($estadisticas->pluck('nombre')->values());
        const cantidades = @json($estadisticas->pluck('cantidad')->values());

        const totalParticipaciones = cantidades.reduce(
            (total, cantidad) => total + Number(cantidad), 0
        );

        const coloresPastel = [
            '#D8C7F0',
            '#BFDDF2',
            '#C5E5D3',
            '#F6D2B8',
            '#F2C6D2',
            '#F5E6A8'
        ];

        const textoCentro = {
            id: 'textoCentro',

            afterDraw(chart) {
                const meta = chart.getDatasetMeta(0);

                if (!meta || !meta.data || !meta.data.length) {
                    return;
                }

                const centroX = meta.data[0].x;
                const centroY = meta.data[0].y;

                const ctx = chart.ctx;

                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                ctx.font = '14px Arial';
                ctx.fillStyle = '#777777';
                ctx.fillText('Total registrado', centroX, centroY - 15);

                ctx.font = 'bold 30px Arial';
                ctx.fillStyle = '#781d2b';
                ctx.fillText(totalParticipaciones, centroX, centroY + 18);

                ctx.restore();
            }
        };

        const canvas = document.getElementById('participacionChart');

        if (canvas) {
            new Chart(canvas, {
                type: 'doughnut',

                plugins: [textoCentro],

                data: {
                    labels: categorias,

                    datasets: [{
                        label: 'Participaciones registradas',
                        data: cantidades,

                        backgroundColor: categorias.map(
                            (_, index) => coloresPastel[index % coloresPastel.length]
                        ),

                        hoverBackgroundColor: categorias.map(
                            (_, index) => coloresPastel[index % coloresPastel.length]
                        ),

                        hoverOffset: 12,
                        borderColor: '#ffffff',
                        borderWidth: 4,
                        spacing: 3
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',

                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1200
                    },

                    plugins: {
                        legend: {
                            display: true,
                            position: 'right',

                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 18,

                                font: {
                                    size: 12
                                }
                            }
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const valor = Number(context.raw);

                                    const porcentaje = totalParticipaciones > 0
                                        ? ((valor / totalParticipaciones) * 100).toFixed(1)
                                        : 0;

                                    return ` ${valor} participaciones (${porcentaje}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>

@endif

@include('partials.footer')

</body>
</html>
