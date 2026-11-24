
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
                <a href="{{ route('inicio') }}" class="btn btn-outline-danger rounded-pill px-4 mt-2">
                    <i class="fas fa-home me-2"></i>
                    Volver al inicio
                </a>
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
                            <select class="form-select" name="alcance" required>
                                <option value="">Seleccione</option>
                                <option value="Nacional" {{ old('alcance') == 'Nacional' ? 'selected' : '' }}>Nacional</option>
                                <option value="Internacional" {{ old('alcance') == 'Internacional' ? 'selected' : '' }}>Internacional</option>
                                <option value="SUMA" {{ old('alcance') == 'SUMA' ? 'selected' : '' }}>SUMA</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Institución / Entidad</label>
                            <input type="text" class="form-control" name="institucion"
                                   maxlength="255" value="{{ old('institucion') }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Objeto</label>
                            <textarea class="form-control" name="objeto" rows="3"
                                      maxlength="2000">{{ old('objeto') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio"
                                   value="{{ old('fecha_inicio') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin"
                                   value="{{ old('fecha_fin') }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Convenio / Convocatoria / Apoyo</label>
                            <input type="text" class="form-control" name="convenio_apoyo"
                                   maxlength="255" value="{{ old('convenio_apoyo') }}">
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
                          method="POST" class="d-inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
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
                            <select class="form-select" name="tipo" required>
                                <option value="">Seleccione</option>
                                <option value="Grupo de Investigación" {{ old('tipo') == 'Grupo de Investigación' ? 'selected' : '' }}>Grupo de Investigación</option>
                                <option value="Semillero" {{ old('tipo') == 'Semillero' ? 'selected' : '' }}>Semillero</option>
                                <option value="Proyecto de Investigación" {{ old('tipo') == 'Proyecto de Investigación' ? 'selected' : '' }}>Proyecto de Investigación</option>
                                <option value="Proyecto de Extensión" {{ old('tipo') == 'Proyecto de Extensión' ? 'selected' : '' }}>Proyecto de Extensión</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre"
                                   maxlength="255" value="{{ old('nombre') }}" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Descripción / Actividades / Observaciones</label>
                            <textarea class="form-control" name="descripcion" rows="3"
                                      maxlength="2000">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio"
                                   value="{{ old('fecha_inicio') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin"
                                   value="{{ old('fecha_fin') }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Docente relacionado</label>
                            <input type="text" class="form-control" name="docente_relacionado"
                                   maxlength="255" value="{{ old('docente_relacionado') }}">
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
                          method="POST" class="d-inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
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
                            <select class="form-select" name="tipo" required>
                                <option value="">Seleccione</option>
                                <option value="Grupo deportivo" {{ old('tipo') == 'Grupo deportivo' ? 'selected' : '' }}>Grupo deportivo</option>
                                <option value="Grupo cultural" {{ old('tipo') == 'Grupo cultural' ? 'selected' : '' }}>Grupo cultural</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre"
                                   maxlength="255" value="{{ old('nombre') }}" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Descripción / Actividades / Logros</label>
                            <textarea class="form-control" name="descripcion" rows="3"
                                      maxlength="2000">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio"
                                   value="{{ old('fecha_inicio') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin"
                                   value="{{ old('fecha_fin') }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Participación</label>
                            <select class="form-select" name="participacion" required>
                                <option value="">Seleccione</option>
                                <option value="Interno" {{ old('participacion') == 'Interno' ? 'selected' : '' }}>Interno</option>
                                <option value="Externo" {{ old('participacion') == 'Externo' ? 'selected' : '' }}>Externo</option>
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
                          method="POST" class="d-inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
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
                            <select class="form-select" name="modalidad" required>
                                <option value="">Seleccione</option>
                                <option value="Organizador" {{ old('modalidad') == 'Organizador' ? 'selected' : '' }}>Organizador</option>
                                <option value="Ponente" {{ old('modalidad') == 'Ponente' ? 'selected' : '' }}>Ponente</option>
                                <option value="Asistente" {{ old('modalidad') == 'Asistente' ? 'selected' : '' }}>Asistente</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre del evento</label>
                            <input type="text" class="form-control" name="nombre"
                                   maxlength="255" value="{{ old('nombre') }}" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ciudad</label>
                            <input type="text" class="form-control" name="ciudad"
                                   maxlength="255" value="{{ old('ciudad') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio"
                                   value="{{ old('fecha_inicio') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin"
                                   value="{{ old('fecha_fin') }}">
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
                          method="POST" class="d-inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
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
                        <textarea class="form-control" name="descripcion" rows="4"
                                  maxlength="2000" required>{{ old('descripcion') }}</textarea>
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
                          method="POST" class="d-inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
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
                            <select class="form-select" name="tipo" required>
                                <option value="">Seleccione</option>
                                <option value="Estudiante Auxiliar" {{ old('tipo') == 'Estudiante Auxiliar' ? 'selected' : '' }}>Estudiante Auxiliar</option>
                                <option value="Becario" {{ old('tipo') == 'Becario' ? 'selected' : '' }}>Becario</option>
                                <option value="Monitor" {{ old('tipo') == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                                <option value="Otro" {{ old('tipo') == 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" class="form-control" name="fecha_inicio"
                                   value="{{ old('fecha_inicio') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" class="form-control" name="fecha_fin"
                                   value="{{ old('fecha_fin') }}">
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
                          method="POST" class="d-inline"
                          onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                @empty
                    <p class="text-muted mt-3">No hay registros guardados.</p>
                @endforelse

            </div>
        </div>


<a href="{{ route('inicio') }}" class="btn btn-outline-danger rounded-pill px-4">
    <i class="fas fa-home me-2"></i>
    Volver al inicio
</a>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
