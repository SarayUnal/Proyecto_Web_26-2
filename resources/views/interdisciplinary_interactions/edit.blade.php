
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Modificar interacción interdisciplinar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                        @case('internships')
                            Pasantías / Convenio SUMA
                            @break

                        @case('research')
                            Investigación / Extensión
                            @break

                        @case('sports_culture')
                            Deporte / Cultura
                            @break

                        @case('events')
                            Participación en eventos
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
                    method="POST">

                    @csrf
                    @method('PUT')

                    <input type="hidden" name="tipo_seccion" value="{{ $interaction->tipo_seccion }}">

                    <!-- PASANTÍAS / CONVENIO SUMA -->
                    @if ($interaction->tipo_seccion == 'internships')

                        <div class="mb-3">
                            <label class="form-label">Alcance</label>

                            <select name="alcance"
                                class="form-select @error('alcance') is-invalid @enderror" required>

                                <option value="">Selecciona el alcance</option>

                                <option value="Nacional"
                                    {{ old('alcance', $interaction->alcance) == 'Nacional' ? 'selected' : '' }}>
                                    Nacional
                                </option>

                                <option value="Internacional"
                                    {{ old('alcance', $interaction->alcance) == 'Internacional' ? 'selected' : '' }}>
                                    Internacional
                                </option>

                                <option value="SUMA"
                                    {{ old('alcance', $interaction->alcance) == 'SUMA' ? 'selected' : '' }}>
                                    SUMA
                                </option>

                            </select>

                            @error('alcance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Institución / Entidad</label>

                            <input type="text" name="institucion"
                                class="form-control @error('institucion') is-invalid @enderror"
                                value="{{ old('institucion', $interaction->institucion) }}"
                                minlength="2" maxlength="255" required>

                            @error('institucion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Objeto</label>

                            <textarea name="objeto" rows="3"
                                class="form-control @error('objeto') is-invalid @enderror"
                                minlength="3" maxlength="2000" required>{{ old('objeto', $interaction->objeto) }}</textarea>

                            @error('objeto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Convenio / Convocatoria / Apoyo</label>

                            <input type="text" name="convenio_apoyo"
                                class="form-control @error('convenio_apoyo') is-invalid @enderror"
                                value="{{ old('convenio_apoyo', $interaction->convenio_apoyo) }}"
                                maxlength="255">

                            @error('convenio_apoyo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    @endif


                    <!-- INVESTIGACIÓN / EXTENSIÓN -->
                    @if ($interaction->tipo_seccion == 'research')

                        <div class="mb-3">
                            <label class="form-label">Tipo de participación</label>

                            <select name="tipo"
                                class="form-select @error('tipo') is-invalid @enderror" required>

                                <option value="">Selecciona un tipo</option>

                                <option value="Grupo de Investigación"
                                    {{ old('tipo', $interaction->tipo) == 'Grupo de Investigación' ? 'selected' : '' }}>
                                    Grupo de Investigación
                                </option>

                                <option value="Semillero"
                                    {{ old('tipo', $interaction->tipo) == 'Semillero' ? 'selected' : '' }}>
                                    Semillero
                                </option>

                                <option value="Proyecto de Investigación"
                                    {{ old('tipo', $interaction->tipo) == 'Proyecto de Investigación' ? 'selected' : '' }}>
                                    Proyecto de Investigación
                                </option>

                                <option value="Proyecto de Extensión"
                                    {{ old('tipo', $interaction->tipo) == 'Proyecto de Extensión' ? 'selected' : '' }}>
                                    Proyecto de Extensión
                                </option>

                            </select>

                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>

                            <input type="text" name="nombre"
                                class="form-control @error('nombre') is-invalid @enderror"
                                value="{{ old('nombre', $interaction->nombre) }}"
                                minlength="3" maxlength="255" required>

                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción / Actividades / Observaciones</label>

                            <textarea name="descripcion" rows="3"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                minlength="3" maxlength="2000" required>{{ old('descripcion', $interaction->descripcion) }}</textarea>

                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Docente relacionado</label>

                            <input type="text" name="docente_relacionado"
                                class="form-control @error('docente_relacionado') is-invalid @enderror"
                                value="{{ old('docente_relacionado', $interaction->docente_relacionado) }}"
                                maxlength="255">

                            @error('docente_relacionado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    @endif


                    <!-- DEPORTE / CULTURA -->
                    @if ($interaction->tipo_seccion == 'sports_culture')

                        <div class="mb-3">
                            <label class="form-label">Tipo de participación</label>

                            <select name="tipo"
                                class="form-select @error('tipo') is-invalid @enderror" required>

                                <option value="">Selecciona un tipo</option>

                                <option value="Grupo deportivo"
                                    {{ old('tipo', $interaction->tipo) == 'Grupo deportivo' ? 'selected' : '' }}>
                                    Grupo deportivo
                                </option>

                                <option value="Grupo cultural"
                                    {{ old('tipo', $interaction->tipo) == 'Grupo cultural' ? 'selected' : '' }}>
                                    Grupo cultural
                                </option>

                            </select>

                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>

                            <input type="text" name="nombre"
                                class="form-control @error('nombre') is-invalid @enderror"
                                value="{{ old('nombre', $interaction->nombre) }}"
                                minlength="3" maxlength="255" required>

                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción / Actividades / Logros</label>

                            <textarea name="descripcion" rows="3"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                maxlength="2000">{{ old('descripcion', $interaction->descripcion) }}</textarea>

                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Participación</label>

                            <select name="participacion"
                                class="form-select @error('participacion') is-invalid @enderror" required>

                                <option value="">Selecciona una opción</option>

                                <option value="Interno"
                                    {{ old('participacion', $interaction->participacion) == 'Interno' ? 'selected' : '' }}>
                                    Interno
                                </option>

                                <option value="Externo"
                                    {{ old('participacion', $interaction->participacion) == 'Externo' ? 'selected' : '' }}>
                                    Externo
                                </option>

                            </select>

                            @error('participacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    @endif


                    <!-- EVENTOS -->
                    @if ($interaction->tipo_seccion == 'events')

                        <div class="mb-3">
                            <label class="form-label">Modalidad</label>

                            <select name="modalidad"
                                class="form-select @error('modalidad') is-invalid @enderror" required>

                                <option value="">Selecciona una modalidad</option>

                                <option value="Organizador"
                                    {{ old('modalidad', $interaction->modalidad) == 'Organizador' ? 'selected' : '' }}>
                                    Organizador
                                </option>

                                <option value="Ponente"
                                    {{ old('modalidad', $interaction->modalidad) == 'Ponente' ? 'selected' : '' }}>
                                    Ponente
                                </option>

                                <option value="Asistente"
                                    {{ old('modalidad', $interaction->modalidad) == 'Asistente' ? 'selected' : '' }}>
                                    Asistente
                                </option>

                            </select>

                            @error('modalidad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre del evento</label>

                            <input type="text" name="nombre"
                                class="form-control @error('nombre') is-invalid @enderror"
                                value="{{ old('nombre', $interaction->nombre) }}"
                                minlength="3" maxlength="255" required>

                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ciudad</label>

                            <input type="text" name="ciudad"
                                class="form-control @error('ciudad') is-invalid @enderror"
                                value="{{ old('ciudad', $interaction->ciudad) }}"
                                minlength="2" maxlength="255" required>

                            @error('ciudad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    @endif


                    <!-- PUBLICACIONES / CERTIFICACIONES -->
                    @if ($interaction->tipo_seccion == 'publications')

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>

                            <select name="tipo"
                                class="form-select @error('tipo') is-invalid @enderror" required>

                                <option value="">Selecciona una opción</option>

                                <option value="Publicación"
                                    {{ old('tipo', $interaction->tipo) == 'Publicación' ? 'selected' : '' }}>
                                    Publicación
                                </option>

                                <option value="Certificación"
                                    {{ old('tipo', $interaction->tipo) == 'Certificación' ? 'selected' : '' }}>
                                    Certificación
                                </option>

                            </select>

                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción de la publicación o certificación</label>

                            <textarea name="descripcion" rows="4"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                minlength="3" maxlength="2000" required>{{ old('descripcion', $interaction->descripcion) }}</textarea>

                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    @endif


                    <!-- VINCULACIONES -->
                    @if ($interaction->tipo_seccion == 'affiliations')

                        <div class="mb-3">
                            <label class="form-label">Tipo de vinculación</label>

                            <select name="tipo"
                                class="form-select @error('tipo') is-invalid @enderror" required>

                                <option value="">Selecciona un tipo</option>

                                <option value="Estudiante Auxiliar"
                                    {{ old('tipo', $interaction->tipo) == 'Estudiante Auxiliar' ? 'selected' : '' }}>
                                    Estudiante Auxiliar
                                </option>

                                <option value="Becario"
                                    {{ old('tipo', $interaction->tipo) == 'Becario' ? 'selected' : '' }}>
                                    Becario
                                </option>

                                <option value="Monitor"
                                    {{ old('tipo', $interaction->tipo) == 'Monitor' ? 'selected' : '' }}>
                                    Monitor
                                </option>

                                <option value="Otro"
                                    {{ old('tipo', $interaction->tipo) == 'Otro' ? 'selected' : '' }}>
                                    Otro
                                </option>

                            </select>

                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio', $interaction->fecha_inicio ? \Carbon\Carbon::parse($interaction->fecha_inicio)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin', $interaction->fecha_fin ? \Carbon\Carbon::parse($interaction->fecha_fin)->format('Y-m-d') : '') }}"
                                    required>

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    @endif


                    <!-- BOTONES -->
                    <div class="d-flex gap-2 mt-4">

                        <a href="{{ route('interdisciplinary-interactions.index') }}"
                            class="btn btn-outline-dark custom-btn">
                            Volver
                        </a>

                        <button type="submit" class="btn btn-primary custom-btn">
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
