
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Modificar Interacción Interdisciplinar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- TÍTULO -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="page-title">Modificar Interacción Interdisciplinar</h2>

                <p class="subtitle">
                    Actualiza la información del registro seleccionado.
                </p>
            </div>
        </div>

        <!-- MENSAJES DE ERROR -->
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

        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">
                    @switch($interaction->tipo_seccion)
                        @case('internships')
                            Pasantías / Convenio SUMA
                            @break

                        @case('research')
                            Participación en Investigación / Extensión
                            @break

                        @case('sports_culture')
                            Participación en Deporte / Cultura
                            @break

                        @case('events')
                            Participación en Eventos
                            @break

                        @case('publications')
                            Publicaciones / Certificaciones
                            @break

                        @case('affiliations')
                            Vinculaciones
                            @break
                    @endswitch
                </h4>
            </div>

            <div class="card-body">

                <form action="{{ route('interdisciplinary-interactions.update', $interaction->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="tipo_seccion" value="{{ $interaction->tipo_seccion }}">

                    <div class="row">

                        <!-- PASANTÍAS / CONVENIO SUMA -->
                        @if ($interaction->tipo_seccion == 'internships')

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Alcance</label>

                                <select class="form-select" name="alcance" required>
                                    <option value="">Seleccione</option>
                                    <option value="Nacional" {{ old('alcance', $interaction->alcance) == 'Nacional' ? 'selected' : '' }}>Nacional</option>
                                    <option value="Internacional" {{ old('alcance', $interaction->alcance) == 'Internacional' ? 'selected' : '' }}>Internacional</option>
                                    <option value="SUMA" {{ old('alcance', $interaction->alcance) == 'SUMA' ? 'selected' : '' }}>SUMA</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Institución / Entidad</label>

                                <input type="text"
                                       class="form-control"
                                       name="institucion"
                                       maxlength="255"
                                       value="{{ old('institucion', $interaction->institucion) }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Objeto</label>

                                <textarea class="form-control"
                                          name="objeto"
                                          rows="3"
                                          maxlength="2000">{{ old('objeto', $interaction->objeto) }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_inicio"
                                       value="{{ old('fecha_inicio', $interaction->fecha_inicio) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_fin"
                                       value="{{ old('fecha_fin', $interaction->fecha_fin) }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Convenio / Convocatoria / Apoyo</label>

                                <input type="text"
                                       class="form-control"
                                       name="convenio_apoyo"
                                       maxlength="255"
                                       value="{{ old('convenio_apoyo', $interaction->convenio_apoyo) }}">
                            </div>

                        <!-- INVESTIGACIÓN / DEPORTE / CULTURA -->
                        @elseif ($interaction->tipo_seccion == 'research' || $interaction->tipo_seccion == 'sports_culture')

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tipo</label>

                                <select class="form-select" name="tipo" required>
                                    <option value="">Seleccione</option>

                                    @if ($interaction->tipo_seccion == 'research')
                                        <option value="Grupo de Investigación" {{ old('tipo', $interaction->tipo) == 'Grupo de Investigación' ? 'selected' : '' }}>Grupo de Investigación</option>
                                        <option value="Semillero" {{ old('tipo', $interaction->tipo) == 'Semillero' ? 'selected' : '' }}>Semillero</option>
                                        <option value="Proyecto de Investigación" {{ old('tipo', $interaction->tipo) == 'Proyecto de Investigación' ? 'selected' : '' }}>Proyecto de Investigación</option>
                                        <option value="Proyecto de Extensión" {{ old('tipo', $interaction->tipo) == 'Proyecto de Extensión' ? 'selected' : '' }}>Proyecto de Extensión</option>
                                    @else
                                        <option value="Grupo deportivo" {{ old('tipo', $interaction->tipo) == 'Grupo deportivo' ? 'selected' : '' }}>Grupo deportivo</option>
                                        <option value="Grupo cultural" {{ old('tipo', $interaction->tipo) == 'Grupo cultural' ? 'selected' : '' }}>Grupo cultural</option>
                                    @endif
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre</label>

                                <input type="text"
                                       class="form-control"
                                       name="nombre"
                                       maxlength="255"
                                       minlength="3"
                                       value="{{ old('nombre', $interaction->nombre) }}"
                                       required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción / Actividades / Observaciones</label>

                                <textarea class="form-control"
                                          name="descripcion"
                                          rows="3"
                                          maxlength="2000">{{ old('descripcion', $interaction->descripcion) }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_inicio"
                                       value="{{ old('fecha_inicio', $interaction->fecha_inicio) }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_fin"
                                       value="{{ old('fecha_fin', $interaction->fecha_fin) }}">
                            </div>

                            @if ($interaction->tipo_seccion == 'research')

                                <div class="col-12 mb-3">
                                    <label class="form-label">Docente relacionado</label>

                                    <input type="text"
                                           class="form-control"
                                           name="docente_relacionado"
                                           maxlength="255"
                                           value="{{ old('docente_relacionado', $interaction->docente_relacionado) }}">
                                </div>

                            @else

                                <div class="col-12 mb-3">
                                    <label class="form-label">Participación</label>

                                    <select class="form-select" name="participacion" required>
                                        <option value="">Seleccione</option>
                                        <option value="Interno" {{ old('participacion', $interaction->participacion) == 'Interno' ? 'selected' : '' }}>Interno</option>
                                        <option value="Externo" {{ old('participacion', $interaction->participacion) == 'Externo' ? 'selected' : '' }}>Externo</option>
                                    </select>
                                </div>

                            @endif

                        <!-- EVENTOS -->
                        @elseif ($interaction->tipo_seccion == 'events')

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Modalidad</label>

                                <select class="form-select" name="modalidad" required>
                                    <option value="">Seleccione</option>
                                    <option value="Organizador" {{ old('modalidad', $interaction->modalidad) == 'Organizador' ? 'selected' : '' }}>Organizador</option>
                                    <option value="Ponente" {{ old('modalidad', $interaction->modalidad) == 'Ponente' ? 'selected' : '' }}>Ponente</option>
                                    <option value="Asistente" {{ old('modalidad', $interaction->modalidad) == 'Asistente' ? 'selected' : '' }}>Asistente</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre del evento</label>

                                <input type="text"
                                       class="form-control"
                                       name="nombre"
                                       maxlength="255"
                                       minlength="3"
                                       value="{{ old('nombre', $interaction->nombre) }}"
                                       required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Ciudad</label>

                                <input type="text"
                                       class="form-control"
                                       name="ciudad"
                                       maxlength="255"
                                       value="{{ old('ciudad', $interaction->ciudad) }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_inicio"
                                       value="{{ old('fecha_inicio', $interaction->fecha_inicio) }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_fin"
                                       value="{{ old('fecha_fin', $interaction->fecha_fin) }}">
                            </div>

                        <!-- PUBLICACIONES / CERTIFICACIONES -->
                        @elseif ($interaction->tipo_seccion == 'publications')

                            <div class="col-12 mb-3">
                                <label class="form-label">
                                    Descripción de la publicación o certificación
                                </label>

                                <textarea class="form-control"
                                          name="descripcion"
                                          rows="4"
                                          minlength="3"
                                          maxlength="2000"
                                          required>{{ old('descripcion', $interaction->descripcion) }}</textarea>
                            </div>

                        <!-- VINCULACIONES -->
                        @elseif ($interaction->tipo_seccion == 'affiliations')

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tipo</label>

                                <select class="form-select" name="tipo" required>
                                    <option value="">Seleccione</option>
                                    <option value="Estudiante Auxiliar" {{ old('tipo', $interaction->tipo) == 'Estudiante Auxiliar' ? 'selected' : '' }}>Estudiante Auxiliar</option>
                                    <option value="Becario" {{ old('tipo', $interaction->tipo) == 'Becario' ? 'selected' : '' }}>Becario</option>
                                    <option value="Monitor" {{ old('tipo', $interaction->tipo) == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                                    <option value="Otro" {{ old('tipo', $interaction->tipo) == 'Otro' ? 'selected' : '' }}>Otro</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_inicio"
                                       value="{{ old('fecha_inicio', $interaction->fecha_inicio) }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date"
                                       class="form-control"
                                       name="fecha_fin"
                                       value="{{ old('fecha_fin', $interaction->fecha_fin) }}">
                            </div>

                        @endif

                    </div>

                    <!-- BOTONES -->
                    <div class="d-flex justify-content-between mt-4">

                        <a href="{{ route('interdisciplinary-interactions.index') }}"
                           class="btn btn-primary custom-btn">
                            ← Volver
                        </a>

                        <button type="submit" class="btn btn-success custom-btn custom-btn-success">
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
