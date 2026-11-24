
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Registrar interacción interdisciplinar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    @include('partials.header')

    <main class="container py-5 interaction-page">

        <div class="mb-4">
            <h1>Registrar interacción interdisciplinar</h1>
            <p class="text-muted">
                Registra tu participación en actividades académicas, culturales, deportivas y de investigación.
            </p>
        </div>

        <div class="card student-card shadow-sm">

            <div class="card-header student-card-header text-white">
                <h4 class="mb-0">Información de la participación</h4>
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

                <form action="{{ route('interdisciplinary-interactions.store') }}" method="POST">
                    @csrf

                    <!-- SELECCIÓN DE SECCIÓN -->
                    <div class="mb-4">
                        <label for="tipo_seccion" class="form-label">Sección</label>

                        <select name="tipo_seccion" id="tipo_seccion"
                            class="form-select @error('tipo_seccion') is-invalid @enderror" required>

                            <option value="">Selecciona una sección</option>

                            <option value="internships" {{ old('tipo_seccion') == 'internships' ? 'selected' : '' }}>
                                Pasantías / Convenio SUMA
                            </option>

                            <option value="research" {{ old('tipo_seccion') == 'research' ? 'selected' : '' }}>
                                Investigación / Extensión
                            </option>

                            <option value="sports_culture" {{ old('tipo_seccion') == 'sports_culture' ? 'selected' : '' }}>
                                Deporte / Cultura
                            </option>

                            <option value="events" {{ old('tipo_seccion') == 'events' ? 'selected' : '' }}>
                                Participación en eventos
                            </option>

                            <option value="publications" {{ old('tipo_seccion') == 'publications' ? 'selected' : '' }}>
                                Publicaciones / Certificaciones
                            </option>

                            <option value="affiliations" {{ old('tipo_seccion') == 'affiliations' ? 'selected' : '' }}>
                                Vinculaciones
                            </option>

                        </select>

                        @error('tipo_seccion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <!-- PASANTÍAS / CONVENIO SUMA -->
                    <div id="internships" class="section-fields" style="display:none;">

                        <h5 class="mb-3">Pasantías / Convenio SUMA</h5>

                        <div class="mb-3">
                            <label class="form-label">Alcance</label>

                            <select name="alcance" class="form-select @error('alcance') is-invalid @enderror">
                                <option value="">Selecciona el alcance</option>

                                <option value="Nacional" {{ old('alcance') == 'Nacional' ? 'selected' : '' }}>
                                    Nacional
                                </option>

                                <option value="Internacional" {{ old('alcance') == 'Internacional' ? 'selected' : '' }}>
                                    Internacional
                                </option>

                                <option value="SUMA" {{ old('alcance') == 'SUMA' ? 'selected' : '' }}>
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
                                value="{{ old('institucion') }}" minlength="2" maxlength="255">

                            @error('institucion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Objeto</label>

                            <textarea name="objeto" class="form-control @error('objeto') is-invalid @enderror"
                                rows="3" minlength="3" maxlength="2000">{{ old('objeto') }}</textarea>

                            @error('objeto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio') }}">

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin') }}">

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Convenio / Convocatoria / Apoyo</label>

                            <input type="text" name="convenio_apoyo"
                                class="form-control @error('convenio_apoyo') is-invalid @enderror"
                                value="{{ old('convenio_apoyo') }}" maxlength="255">

                            @error('convenio_apoyo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    <!-- INVESTIGACIÓN / EXTENSIÓN -->
                    <div id="research" class="section-fields" style="display:none;">

                        <h5 class="mb-3">Participación en investigación / extensión</h5>

                        <div class="mb-3">
                            <label class="form-label">Tipo de participación</label>

                            <select name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                                <option value="">Selecciona un tipo</option>

                                <option value="Grupo de Investigación" {{ old('tipo') == 'Grupo de Investigación' ? 'selected' : '' }}>
                                    Grupo de Investigación
                                </option>

                                <option value="Semillero" {{ old('tipo') == 'Semillero' ? 'selected' : '' }}>
                                    Semillero
                                </option>

                                <option value="Proyecto de Investigación" {{ old('tipo') == 'Proyecto de Investigación' ? 'selected' : '' }}>
                                    Proyecto de Investigación
                                </option>

                                <option value="Proyecto de Extensión" {{ old('tipo') == 'Proyecto de Extensión' ? 'selected' : '' }}>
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
                                value="{{ old('nombre') }}" minlength="3" maxlength="255">

                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción / Actividades / Observaciones</label>

                            <textarea name="descripcion"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                rows="3" minlength="3" maxlength="2000">{{ old('descripcion') }}</textarea>

                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio') }}">

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin') }}">

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Docente relacionado</label>

                            <input type="text" name="docente_relacionado"
                                class="form-control @error('docente_relacionado') is-invalid @enderror"
                                value="{{ old('docente_relacionado') }}" maxlength="255">

                            @error('docente_relacionado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    <!-- DEPORTE / CULTURA -->
                    <div id="sports_culture" class="section-fields" style="display:none;">

                        <h5 class="mb-3">Participación en deporte / cultura</h5>

                        <div class="mb-3">
                            <label class="form-label">Tipo de participación</label>

                            <select name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                                <option value="">Selecciona un tipo</option>

                                <option value="Grupo deportivo" {{ old('tipo') == 'Grupo deportivo' ? 'selected' : '' }}>
                                    Grupo deportivo
                                </option>

                                <option value="Grupo cultural" {{ old('tipo') == 'Grupo cultural' ? 'selected' : '' }}>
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
                                value="{{ old('nombre') }}" minlength="3" maxlength="255">

                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción / Actividades / Logros</label>

                            <textarea name="descripcion"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                rows="3" maxlength="2000">{{ old('descripcion') }}</textarea>

                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio') }}">

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin') }}">

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Participación</label>

                            <select name="participacion"
                                class="form-select @error('participacion') is-invalid @enderror">

                                <option value="">Selecciona una opción</option>

                                <option value="Interno" {{ old('participacion') == 'Interno' ? 'selected' : '' }}>
                                    Interno
                                </option>

                                <option value="Externo" {{ old('participacion') == 'Externo' ? 'selected' : '' }}>
                                    Externo
                                </option>

                            </select>

                            @error('participacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    <!-- EVENTOS -->
                    <div id="events" class="section-fields" style="display:none;">

                        <h5 class="mb-3">Participación en eventos</h5>

                        <div class="mb-3">
                            <label class="form-label">Modalidad</label>

                            <select name="modalidad"
                                class="form-select @error('modalidad') is-invalid @enderror">

                                <option value="">Selecciona una modalidad</option>

                                <option value="Organizador" {{ old('modalidad') == 'Organizador' ? 'selected' : '' }}>
                                    Organizador
                                </option>

                                <option value="Ponente" {{ old('modalidad') == 'Ponente' ? 'selected' : '' }}>
                                    Ponente
                                </option>

                                <option value="Asistente" {{ old('modalidad') == 'Asistente' ? 'selected' : '' }}>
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
                                value="{{ old('nombre') }}" minlength="3" maxlength="255">

                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ciudad</label>

                            <input type="text" name="ciudad"
                                class="form-control @error('ciudad') is-invalid @enderror"
                                value="{{ old('ciudad') }}" minlength="2" maxlength="255">

                            @error('ciudad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de inicio</label>

                                <input type="date" name="fecha_inicio"
                                    class="form-control @error('fecha_inicio') is-invalid @enderror"
                                    value="{{ old('fecha_inicio') }}">

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin') }}">

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    </div>


                    <!-- PUBLICACIONES / CERTIFICACIONES -->
                    <div id="publications" class="section-fields" style="display:none;">

                        <h5 class="mb-3">Publicaciones / Certificaciones</h5>

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>

                            <select name="tipo" class="form-select @error('tipo') is-invalid @enderror">

                                <option value="">Selecciona una opción</option>

                                <option value="Publicación" {{ old('tipo') == 'Publicación' ? 'selected' : '' }}>
                                    Publicación
                                </option>

                                <option value="Certificación" {{ old('tipo') == 'Certificación' ? 'selected' : '' }}>
                                    Certificación
                                </option>

                            </select>

                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción de la publicación o certificación</label>

                            <textarea name="descripcion"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                rows="4" minlength="3" maxlength="2000">{{ old('descripcion') }}</textarea>

                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    <!-- VINCULACIONES -->
                    <div id="affiliations" class="section-fields" style="display:none;">

                        <h5 class="mb-3">Vinculaciones</h5>

                        <div class="mb-3">
                            <label class="form-label">Tipo de vinculación</label>

                            <select name="tipo" class="form-select @error('tipo') is-invalid @enderror">

                                <option value="">Selecciona un tipo</option>

                                <option value="Estudiante Auxiliar" {{ old('tipo') == 'Estudiante Auxiliar' ? 'selected' : '' }}>
                                    Estudiante Auxiliar
                                </option>

                                <option value="Becario" {{ old('tipo') == 'Becario' ? 'selected' : '' }}>
                                    Becario
                                </option>

                                <option value="Monitor" {{ old('tipo') == 'Monitor' ? 'selected' : '' }}>
                                    Monitor
                                </option>

                                <option value="Otro" {{ old('tipo') == 'Otro' ? 'selected' : '' }}>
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
                                    value="{{ old('fecha_inicio') }}">

                                @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de finalización</label>

                                <input type="date" name="fecha_fin"
                                    class="form-control @error('fecha_fin') is-invalid @enderror"
                                    value="{{ old('fecha_fin') }}">

                                @error('fecha_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    </div>


                    <!-- BOTONES -->
                    <div class="d-flex gap-2 mt-4">

                        <a href="{{ route('interdisciplinary-interactions.index') }}"
                            class="btn btn-outline-dark custom-btn">
                            Volver
                        </a>

                        <button type="submit" class="btn btn-primary custom-btn">
                            Guardar información
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </main>

    @include('partials.footer')


    <!-- JAVASCRIPT PARA MOSTRAR LA SECCIÓN SELECCIONADA -->
    <script>
        const selector = document.getElementById('tipo_seccion');
        const secciones = document.querySelectorAll('.section-fields');

        function mostrarSeccion() {

            secciones.forEach(function(seccion) {

                // Verificar si esta es la sección seleccionada
                const activa = seccion.id === selector.value;

                // Mostrar u ocultar la sección
                seccion.style.display = activa ? 'block' : 'none';

                // Habilitar los campos visibles y deshabilitar los ocultos
                seccion.querySelectorAll('input, select, textarea').forEach(function(campo) {
                    campo.disabled = !activa;
                });

            });
        }

        // Ejecutar cuando el usuario cambie la sección
        selector.addEventListener('change', mostrarSeccion);

        // Ejecutar al cargar la página para conservar la selección anterior
        mostrarSeccion();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
