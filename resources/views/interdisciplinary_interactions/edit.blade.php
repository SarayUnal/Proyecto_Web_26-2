
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Modificar interacción interdisciplinar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="bg-light">

@include('partials.header')

<main class="container py-5 interaction-page">

    <div class="mb-4">
        <h1>Modificar interacción interdisciplinar</h1>
        <p class="text-muted">Actualiza la información de tu participación.</p>
    </div>

    <div class="card student-card shadow-sm">

        <div class="card-header student-card-header text-white">
            <h4 class="mb-0">
                @switch($interaction->tipo_seccion)
                    @case('internships') Pasantías / Convenio SUMA @break
                    @case('research') Investigación / Extensión @break
                    @case('sports_culture') Deporte / Cultura @break
                    @case('events') Participación en eventos @break
                    @case('publications') Publicaciones / Certificaciones @break
                    @case('affiliations') Vinculaciones @break
                @endswitch
            </h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Por favor, revisa los siguientes errores:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('interdisciplinary-interactions.update', $interaction->id) }}"
                method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <input type="hidden" name="tipo_seccion" value="{{ $interaction->tipo_seccion }}">

                @if ($interaction->tipo_seccion == 'internships')

                    <div class="mb-3">
                        <label class="form-label">Alcance</label>
                        <select name="alcance" class="form-select" required>
                            <option value="">Selecciona el alcance</option>
                            @foreach (['Nacional', 'Internacional', 'SUMA'] as $opcion)
                                <option value="{{ $opcion }}"
                                    {{ old('alcance', $interaction->alcance) == $opcion ? 'selected' : '' }}>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Institución / Entidad</label>
                        <input type="text" name="institucion" class="form-control"
                            value="{{ old('institucion', $interaction->institucion) }}" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Objeto</label>
                        <textarea name="objeto" rows="3" class="form-control" required>{{ old('objeto', $interaction->objeto) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control"
                                value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Convenio / Convocatoria / Apoyo</label>
                        <input type="text" name="convenio_apoyo" class="form-control"
                            value="{{ old('convenio_apoyo', $interaction->convenio_apoyo) }}" maxlength="255">
                    </div>

                @elseif ($interaction->tipo_seccion == 'research')

                    <div class="mb-3">
                        <label class="form-label">Tipo de participación</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">Selecciona un tipo</option>
                            @foreach (['Grupo de Investigación', 'Semillero', 'Proyecto de Investigación', 'Proyecto de Extensión'] as $opcion)
                                <option value="{{ $opcion }}"
                                    {{ old('tipo', $interaction->tipo) == $opcion ? 'selected' : '' }}>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control"
                            value="{{ old('nombre', $interaction->nombre) }}" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción / Actividades / Observaciones</label>
                        <textarea name="descripcion" rows="3" class="form-control" required>{{ old('descripcion', $interaction->descripcion) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control"
                                value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Docente relacionado</label>
                        <input type="text" name="docente_relacionado" class="form-control"
                            value="{{ old('docente_relacionado', $interaction->docente_relacionado) }}"
                            maxlength="255">
                    </div>

                @elseif ($interaction->tipo_seccion == 'sports_culture')

                    <div class="mb-3">
                        <label class="form-label">Tipo de participación</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">Selecciona un tipo</option>
                            @foreach (['Grupo deportivo', 'Grupo cultural'] as $opcion)
                                <option value="{{ $opcion }}"
                                    {{ old('tipo', $interaction->tipo) == $opcion ? 'selected' : '' }}>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control"
                            value="{{ old('nombre', $interaction->nombre) }}" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción / Actividades / Logros</label>
                        <textarea name="descripcion" rows="3" class="form-control">{{ old('descripcion', $interaction->descripcion) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control"
                                value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Participación</label>
                        <select name="participacion" class="form-select" required>
                            <option value="">Selecciona una opción</option>
                            @foreach (['Interno', 'Externo'] as $opcion)
                                <option value="{{ $opcion }}"
                                    {{ old('participacion', $interaction->participacion) == $opcion ? 'selected' : '' }}>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                @elseif ($interaction->tipo_seccion == 'events')

                    <div class="mb-3">
                        <label class="form-label">Modalidad</label>
                        <select name="modalidad" class="form-select" required>
                            <option value="">Selecciona una modalidad</option>
                            @foreach (['Organizador', 'Ponente', 'Asistente'] as $opcion)
                                <option value="{{ $opcion }}"
                                    {{ old('modalidad', $interaction->modalidad) == $opcion ? 'selected' : '' }}>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre del evento</label>
                        <input type="text" name="nombre" class="form-control"
                            value="{{ old('nombre', $interaction->nombre) }}" maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ciudad</label>
                        <input type="text" name="ciudad" class="form-control"
                            value="{{ old('ciudad', $interaction->ciudad) }}" maxlength="255" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control"
                                value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                required>
                        </div>
                    </div>

                @elseif ($interaction->tipo_seccion == 'publications')

                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">Selecciona una opción</option>
                            @foreach (['Publicación', 'Certificación'] as $opcion)
                                <option value="{{ $opcion }}"
                                    {{ old('tipo', $interaction->tipo) == $opcion ? 'selected' : '' }}>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción de la publicación o certificación</label>
                        <textarea name="descripcion" rows="4" class="form-control" required>{{ old('descripcion', $interaction->descripcion) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Archivos actuales</label>

                        @if (count($archivos) > 0)
                            <ul class="list-group">
                                @foreach ($archivos as $archivo)
                                    <li class="list-group-item">
                                        <a href="{{ asset('storage/' . $archivo) }}" target="_blank">
                                            {{ basename($archivo) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">No hay archivos adjuntos.</p>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Agregar nuevos archivos</label>
                        <input type="file" name="archivos[]" class="form-control" multiple
                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <small class="text-muted">Puedes adjuntar varios archivos. Máximo 5 MB por archivo.</small>
                    </div>

                @elseif ($interaction->tipo_seccion == 'affiliations')

                    <div class="mb-3">
                        <label class="form-label">Tipo de vinculación</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">Selecciona un tipo</option>
                            @foreach (['Estudiante Auxiliar', 'Becario', 'Monitor', 'Otro'] as $opcion)
                                <option value="{{ $opcion }}"
                                    {{ old('tipo', $interaction->tipo) == $opcion ? 'selected' : '' }}>
                                    {{ $opcion }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control"
                                value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                required>
                        </div>
                    </div>

                @endif

                <div class="form-page-actions">
                    <a href="{{ route('interdisciplinary-interactions.index') }}"
                        class="form-page-action form-page-action--cancel">
                        Volver
                    </a>

                    <button type="submit" class="form-page-action form-page-action--submit">
                        Actualizar información
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
