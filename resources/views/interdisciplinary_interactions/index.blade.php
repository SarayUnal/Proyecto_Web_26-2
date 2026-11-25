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


        <!-- ESTADÍSTICAS DE PARTICIPACIÓN: SOLO DIRECCIÓN -->
        @if ($rol === 'Dirección')

            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Participación en actividades interdisciplinarias</h4>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted mb-4">
                        Distribución de las participaciones registradas por categoría.
                    </p>

                    <!-- TOTAL Y ANIMACIÓN -->
                    <div class="row align-items-center mb-4">

                        <!-- TOTAL DE PARTICIPACIONES -->
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="p-3 rounded text-white h-100"
                                 style="background-color: #b87982;">

                                <p class="mb-1">Total de participaciones</p>

                                <h2 class="mb-0 fw-bold">
                                    {{ $estadisticas->sum('cantidad') }}
                                </h2>

                            </div>
                        </div>

                        <!-- ANIMACIÓN -->
                        <div class="col-md-8">
                            <div class="interaction-animation">

                                <div class="animated-element ball">
                                    <i class="fa fa-futbol"></i>
                                </div>

                                <div class="animated-element magnifier">
                                    <i class="fa fa-search"></i>
                                </div>

                                <div class="animated-element books">
                                    <i class="fa fa-book"></i>
                                </div>

                                <div class="animation-text">
                                    <h5>Estadísticas</h5>
                                    <p>Deporte, investigación y experiencias interdisciplinarias.</p>
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- GRÁFICO -->
                    <div style="position: relative; height: 350px;">
                        <canvas id="participacionChart"></canvas>
                    </div>

                </div>
            </div>

        @endif


        <!-- SELECTOR PARA DIRECCIÓN Y PROFESOR -->
        @if ($rol === 'Dirección' || $rol === 'Profesor')

            <div class="card mb-4 student-card">
                <div class="card-body">

                    <h5 class="mb-3">Consultar estudiantes</h5>

                    <form action="{{ route('interdisciplinary-interactions.index') }}" method="GET">

                        <div class="mb-3">

                            <label for="tipo_seccion" class="form-label">
                                Selecciona el tipo de interacción
                            </label>

                            <select name="tipo_seccion"
                                    id="tipo_seccion"
                                    class="form-select"
                                    onchange="this.form.submit()">

                                <option value="">Selecciona una categoría</option>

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

                    </form>

                </div>
            </div>

        @endif


        <!-- PASANTÍAS / CONVENIO SUMA -->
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

                    @forelse ($interactions->where('tipo_seccion', 'internships') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>

                        @if ($rol !== 'Estudiante')
                            <p><strong>Estudiante:</strong>
                                {{ $interaction->student->nombre ?? 'Sin nombre' }}
                                {{ $interaction->student->primer_apellido ?? '' }}
                                {{ $interaction->student->segundo_apellido ?? '' }}
                            </p>

                            <p><strong>Documento:</strong>
                                {{ $interaction->student->documento ?? 'No registrado' }}
                            </p>
                        @endif

                        <p><strong>Alcance:</strong> {{ $interaction->alcance }}</p>
                        <p><strong>Institución:</strong> {{ $interaction->institucion }}</p>
                        <p><strong>Objeto:</strong> {{ $interaction->objeto }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Convenio / Convocatoria / Apoyo:</strong> {{ $interaction->convenio_apoyo }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        @if ($rol === 'Estudiante')
                            <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                               class="btn btn-primary btn-sm">
                                Modificar
                            </a>
                        @endif

                    @empty

                        <p class="text-muted mt-3">No hay registros guardados.</p>

                    @endforelse

                </div>
            </div>

        @endif


        <!-- INVESTIGACIÓN / EXTENSIÓN -->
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

                    @forelse ($interactions->where('tipo_seccion', 'research') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>

                        @if ($rol !== 'Estudiante')
                            <p><strong>Estudiante:</strong>
                                {{ $interaction->student->nombre ?? 'Sin nombre' }}
                                {{ $interaction->student->primer_apellido ?? '' }}
                                {{ $interaction->student->segundo_apellido ?? '' }}
                            </p>

                            <p><strong>Documento:</strong>
                                {{ $interaction->student->documento ?? 'No registrado' }}
                            </p>
                        @endif

                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Nombre:</strong> {{ $interaction->nombre }}</p>
                        <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        @if ($rol === 'Estudiante')
                            <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                               class="btn btn-primary btn-sm">
                                Modificar
                            </a>
                        @endif

                    @empty

                        <p class="text-muted mt-3">No hay registros guardados.</p>

                    @endforelse

                </div>
            </div>

        @endif


        <!-- DEPORTE / CULTURA -->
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

                    @forelse ($interactions->where('tipo_seccion', 'sports_culture') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>

                        @if ($rol !== 'Estudiante')
                            <p><strong>Estudiante:</strong>
                                {{ $interaction->student->nombre ?? 'Sin nombre' }}
                                {{ $interaction->student->primer_apellido ?? '' }}
                                {{ $interaction->student->segundo_apellido ?? '' }}
                            </p>

                            <p><strong>Documento:</strong>
                                {{ $interaction->student->documento ?? 'No registrado' }}
                            </p>
                        @endif

                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Nombre:</strong> {{ $interaction->nombre }}</p>
                        <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Participación:</strong> {{ $interaction->participacion }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        @if ($rol === 'Estudiante')
                            <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                               class="btn btn-primary btn-sm">
                                Modificar
                            </a>
                        @endif

                    @empty

                        <p class="text-muted mt-3">No hay registros guardados.</p>

                    @endforelse

                </div>
            </div>

        @endif


        <!-- EVENTOS -->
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

                    @forelse ($interactions->where('tipo_seccion', 'events') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>

                        @if ($rol !== 'Estudiante')
                            <p><strong>Estudiante:</strong>
                                {{ $interaction->student->nombre ?? 'Sin nombre' }}
                                {{ $interaction->student->primer_apellido ?? '' }}
                                {{ $interaction->student->segundo_apellido ?? '' }}
                            </p>

                            <p><strong>Documento:</strong>
                                {{ $interaction->student->documento ?? 'No registrado' }}
                            </p>
                        @endif

                        <p><strong>Modalidad:</strong> {{ $interaction->modalidad }}</p>
                        <p><strong>Nombre del evento:</strong> {{ $interaction->nombre }}</p>
                        <p><strong>Ciudad:</strong> {{ $interaction->ciudad }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        @if ($rol === 'Estudiante')
                            <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                               class="btn btn-primary btn-sm">
                                Modificar
                            </a>
                        @endif

                    @empty

                        <p class="text-muted mt-3">No hay registros guardados.</p>

                    @endforelse

                </div>
            </div>

        @endif


        <!-- PUBLICACIONES / CERTIFICACIONES -->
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

                                <input
                                    type="file"
                                    name="archivos[]"
                                    id="archivos"
                                    class="form-control"
                                    multiple
                                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                >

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

                    @forelse ($interactions->where('tipo_seccion', 'publications') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>

                        @if ($rol !== 'Estudiante')
                            <p><strong>Estudiante:</strong>
                                {{ $interaction->student->nombre ?? 'Sin nombre' }}
                                {{ $interaction->student->primer_apellido ?? '' }}
                                {{ $interaction->student->segundo_apellido ?? '' }}
                            </p>

                            <p><strong>Documento:</strong>
                                {{ $interaction->student->documento ?? 'No registrado' }}
                            </p>
                        @endif

                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        <div class="mt-3">

                            <strong>Archivos adjuntos:</strong>

                            @if (!empty($interaction->archivos) && count($interaction->archivos) > 0)

                                <ul class="list-group mt-2">

                                    @foreach ($interaction->archivos as $archivo)

                                        <li class="list-group-item d-flex justify-content-between align-items-center">

                                            <span>{{ basename($archivo) }}</span>

                                            <a href="{{ asset('storage/' . $archivo) }}"
                                               target="_blank"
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

                        @if ($rol === 'Estudiante')
                            <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                               class="btn btn-primary btn-sm mt-3">
                                Modificar
                            </a>
                        @endif

                    @empty

                        <p class="text-muted mt-3">No hay registros guardados.</p>

                    @endforelse

                </div>
            </div>

        @endif


        <!-- VINCULACIONES -->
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

                    @forelse ($interactions->where('tipo_seccion', 'affiliations') as $interaction)

                        <hr>

                        <h6>Registro guardado</h6>

                        @if ($rol !== 'Estudiante')
                            <p><strong>Estudiante:</strong>
                                {{ $interaction->student->nombre ?? 'Sin nombre' }}
                                {{ $interaction->student->primer_apellido ?? '' }}
                                {{ $interaction->student->segundo_apellido ?? '' }}
                            </p>

                            <p><strong>Documento:</strong>
                                {{ $interaction->student->documento ?? 'No registrado' }}
                            </p>
                        @endif

                        <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                        <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                        <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                        <p><strong>Docente relacionado:</strong> {{ $interaction->docente_relacionado }}</p>

                        @if ($rol === 'Estudiante')
                            <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                               class="btn btn-primary btn-sm">
                                Modificar
                            </a>
                        @endif

                    @empty

                        <p class="text-muted mt-3">No hay registros guardados.</p>

                    @endforelse

                </div>
            </div>

        @endif


        <!-- MENSAJE CUANDO NO HAY CATEGORÍA SELECCIONADA -->
        @if (($rol === 'Dirección' || $rol === 'Profesor') && !$tipoSeleccionado)

            <div class="alert alert-info">
                Selecciona una categoría para consultar los registros de los estudiantes.
            </div>

        @elseif (($rol === 'Dirección' || $rol === 'Profesor') && $interactions->isEmpty())

            <div class="alert alert-warning">
                No se encontraron estudiantes con registros en esta categoría.
            </div>

        @endif


        <!-- BOTÓN VOLVER AL INICIO -->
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

            const ctx = document.getElementById('participacionChart');

            new Chart(ctx, {
                type: 'bar',

                data: {
                    labels: categorias,

                    datasets: [{
                        label: 'Participaciones registradas',
                        data: cantidades,
                        backgroundColor: '#781d2b',
                        hoverBackgroundColor: '#50121c',
                        borderRadius: 7,
                        barThickness: 30
                    }]
                },

                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' ' + context.raw + ' participaciones';
                                }
                            }
                        }
                    },

                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1
                            }
                        },

                        y: {
                            ticks: {
                                autoSkip: false
                            }
                        }
                    }
                }
            });
        </script>

    @endif

    @include('partials.footer')

</body>
</html>
