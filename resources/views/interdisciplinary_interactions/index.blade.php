
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Interacción Interdisciplinar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            </div>
        </div>

        <!-- MENSAJES -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        <!-- PASANTÍAS / CONVENIO SUMA -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Pasantías / Convenio SUMA</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="tipo_seccion" value="internships">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Alcance</label>
                            <select class="form-select" name="alcance">
                                <option value="">Seleccione</option>
                                <option value="Nacional">Nacional</option>
                                <option value="Internacional">Internacional</option>
                                <option value="SUMA">SUMA</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Institución / Entidad</label>
                            <input type="text" class="form-control" name="institucion">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Objeto</label>
                            <textarea class="form-control" name="objeto" rows="3"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Convenio / Convocatoria / Apoyo</label>
                            <input type="text" class="form-control" name="convenio_apoyo">
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success custom-btn">
                        Agregar
                    </button>
                </form>

                <!-- REGISTROS GUARDADOS -->
                @forelse ($interactions->where('tipo_seccion', 'internships') as $interaction)
                    <hr>
                    <h6>Registro guardado</h6>

                    <p><strong>Alcance:</strong> {{ $interaction->alcance }}</p>
                    <p><strong>Institución:</strong> {{ $interaction->institucion }}</p>
                    <p><strong>Objeto:</strong> {{ $interaction->objeto }}</p>
                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                    <p><strong>Convenio / Convocatoria / Apoyo:</strong> {{ $interaction->convenio_apoyo }}</p>

                    <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                       class="btn btn-primary btn-sm">Modificar</a>

                    <form action="{{ route('interdisciplinary-interactions.destroy', $interaction->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                @empty
                    <p class="text-muted mt-3">No hay registros guardados.</p>
                @endforelse

            </div>
        </div>


        <!-- INVESTIGACIÓN / EXTENSIÓN -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Participación en Investigación / Extensión</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="tipo_seccion" value="research">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" name="tipo">
                                <option value="">Seleccione</option>
                                <option value="Grupo de Investigación">Grupo de Investigación</option>
                                <option value="Semillero">Semillero</option>
                                <option value="Proyecto de Investigación">Proyecto de Investigación</option>
                                <option value="Proyecto de Extensión">Proyecto de Extensión</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Descripción / Actividades / Observaciones</label>
                            <textarea class="form-control" name="descripcion" rows="3"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Docente relacionado</label>
                            <input type="text" class="form-control" name="docente_relacionado">
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success custom-btn">
                        Agregar
                    </button>
                </form>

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
                       class="btn btn-primary btn-sm">Modificar</a>

                    <form action="{{ route('interdisciplinary-interactions.destroy', $interaction->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                @empty
                    <p class="text-muted mt-3">No hay registros guardados.</p>
                @endforelse

            </div>
        </div>


        <!-- DEPORTE / CULTURA -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Participación en Deporte / Cultura</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="tipo_seccion" value="sports_culture">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" name="tipo">
                                <option value="">Seleccione</option>
                                <option value="Grupo deportivo">Grupo deportivo</option>
                                <option value="Grupo cultural">Grupo cultural</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Descripción / Actividades / Logros</label>
                            <textarea class="form-control" name="descripcion" rows="3"></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Participación</label>
                            <select class="form-select" name="participacion">
                                <option value="">Seleccione</option>
                                <option value="Interno">Interno</option>
                                <option value="Externo">Externo</option>
                            </select>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success custom-btn">
                        Agregar
                    </button>
                </form>

                @forelse ($interactions->where('tipo_seccion', 'sports_culture') as $interaction)
                    <hr>
                    <h6>Registro guardado</h6>

                    <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                    <p><strong>Nombre:</strong> {{ $interaction->nombre }}</p>
                    <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>
                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>
                    <p><strong>Participación:</strong> {{ $interaction->participacion }}</p>

                    <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                       class="btn btn-primary btn-sm">Modificar</a>

                    <form action="{{ route('interdisciplinary-interactions.destroy', $interaction->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                @empty
                    <p class="text-muted mt-3">No hay registros guardados.</p>
                @endforelse

            </div>
        </div>


        <!-- EVENTOS -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Participación en Eventos</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="tipo_seccion" value="events">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Modalidad</label>
                            <select class="form-select" name="modalidad">
                                <option value="">Seleccione</option>
                                <option value="Organizador">Organizador</option>
                                <option value="Ponente">Ponente</option>
                                <option value="Asistente">Asistente</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre del evento</label>
                            <input type="text" class="form-control" name="nombre">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ciudad</label>
                            <input type="text" class="form-control" name="ciudad">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin">
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success custom-btn">
                        Agregar
                    </button>
                </form>

                @forelse ($interactions->where('tipo_seccion', 'events') as $interaction)
                    <hr>
                    <h6>Registro guardado</h6>

                    <p><strong>Modalidad:</strong> {{ $interaction->modalidad }}</p>
                    <p><strong>Nombre del evento:</strong> {{ $interaction->nombre }}</p>
                    <p><strong>Ciudad:</strong> {{ $interaction->ciudad }}</p>
                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>

                    <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                       class="btn btn-primary btn-sm">Modificar</a>

                    <form action="{{ route('interdisciplinary-interactions.destroy', $interaction->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                @empty
                    <p class="text-muted mt-3">No hay registros guardados.</p>
                @endforelse

            </div>
        </div>


        <!-- PUBLICACIONES / CERTIFICACIONES -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Publicaciones / Certificaciones</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="tipo_seccion" value="publications">

                    <div class="mb-3">
                        <label class="form-label">
                            Descripción de la publicación o certificación
                        </label>
                        <textarea class="form-control" name="descripcion" rows="4"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success custom-btn">
                        Agregar
                    </button>
                </form>

                @forelse ($interactions->where('tipo_seccion', 'publications') as $interaction)
                    <hr>
                    <h6>Registro guardado</h6>

                    <p><strong>Descripción:</strong> {{ $interaction->descripcion }}</p>

                    <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                       class="btn btn-primary btn-sm">Modificar</a>

                    <form action="{{ route('interdisciplinary-interactions.destroy', $interaction->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                @empty
                    <p class="text-muted mt-3">No hay registros guardados.</p>
                @endforelse

            </div>
        </div>


        <!-- VINCULACIONES -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Vinculaciones</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="tipo_seccion" value="affiliations">

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" name="tipo">
                                <option value="">Seleccione</option>
                                <option value="Estudiante Auxiliar">Estudiante Auxiliar</option>
                                <option value="Becario">Becario</option>
                                <option value="Monitor">Monitor</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin">
                        </div>

                    </div>

                    <button type="submit" class="btn btn-success custom-btn">
                        Agregar
                    </button>
                </form>

                @forelse ($interactions->where('tipo_seccion', 'affiliations') as $interaction)
                    <hr>
                    <h6>Registro guardado</h6>

                    <p><strong>Tipo:</strong> {{ $interaction->tipo }}</p>
                    <p><strong>Fecha de inicio:</strong> {{ $interaction->fecha_inicio }}</p>
                    <p><strong>Fecha de finalización:</strong> {{ $interaction->fecha_fin }}</p>

                    <a href="{{ route('interdisciplinary-interactions.edit', $interaction->id) }}"
                       class="btn btn-primary btn-sm">Modificar</a>

                    <form action="{{ route('interdisciplinary-interactions.destroy', $interaction->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                @empty
                    <p class="text-muted mt-3">No hay registros guardados.</p>
                @endforelse

            </div>
        </div>


        <!-- BOTÓN VOLVER -->
        <div class="d-flex justify-content-start mt-4 interaction-actions">
            <a href="{{ url('/') }}" class="btn btn-primary custom-btn">
                ← Volver
            </a>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
