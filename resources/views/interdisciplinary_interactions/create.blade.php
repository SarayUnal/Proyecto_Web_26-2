
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Registrar interacción interdisciplinar</title>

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

            <form action="{{ route('interdisciplinary-interactions.store') }}"
                method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-4">
                    <label for="tipo_seccion" class="form-label">Sección</label>

                    <select name="tipo_seccion" id="tipo_seccion" class="form-select" required>
                        <option value="">Selecciona una sección</option>
                        <option value="internships" {{ old('tipo_seccion') == 'internships' ? 'selected' : '' }}>Pasantías / Convenio SUMA</option>
                        <option value="research" {{ old('tipo_seccion') == 'research' ? 'selected' : '' }}>Investigación / Extensión</option>
                        <option value="sports_culture" {{ old('tipo_seccion') == 'sports_culture' ? 'selected' : '' }}>Deporte / Cultura</option>
                        <option value="events" {{ old('tipo_seccion') == 'events' ? 'selected' : '' }}>Participación en eventos</option>
                        <option value="publications" {{ old('tipo_seccion') == 'publications' ? 'selected' : '' }}>Publicaciones / Certificaciones</option>
                        <option value="affiliations" {{ old('tipo_seccion') == 'affiliations' ? 'selected' : '' }}>Vinculaciones</option>
                    </select>
                </div>

                <div id="internships" class="section-fields" style="display:none;">
                    <h5 class="mb-3">Pasantías / Convenio SUMA</h5>

                    <div class="mb-3">
                        <label class="form-label">Alcance</label>
                        <select name="alcance" class="form-select">
                            <option value="">Selecciona el alcance</option>
                            @foreach (['Nacional', 'Internacional', 'SUMA'] as $opcion)
                                <option value="{{ $opcion }}" {{ old('alcance') == $opcion ? 'selected' : '' }}>{{ $opcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Institución / Entidad</label>
                        <input type="text" name="institucion" class="form-control" value="{{ old('institucion') }}" maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Objeto</label>
                        <textarea name="objeto" class="form-control" rows="3">{{ old('objeto') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Convenio / Convocatoria / Apoyo</label>
                        <input type="text" name="convenio_apoyo" class="form-control" value="{{ old('convenio_apoyo') }}" maxlength="255">
                    </div>
                </div>

                <div id="research" class="section-fields" style="display:none;">
                    <h5 class="mb-3">Investigación / Extensión</h5>

                    <div class="mb-3">
                        <label class="form-label">Tipo de participación</label>
                        <select name="tipo" class="form-select">
                            <option value="">Selecciona un tipo</option>
                            @foreach (['Grupo de Investigación', 'Semillero', 'Proyecto de Investigación', 'Proyecto de Extensión'] as $opcion)
                                <option value="{{ $opcion }}" {{ old('tipo') == $opcion ? 'selected' : '' }}>{{ $opcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción / Actividades / Observaciones</label>
                        <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Docente relacionado</label>
                        <input type="text" name="docente_relacionado" class="form-control" value="{{ old('docente_relacionado') }}" maxlength="255">
                    </div>
                </div>

                <div id="sports_culture" class="section-fields" style="display:none;">
                    <h5 class="mb-3">Deporte / Cultura</h5>

                    <div class="mb-3">
                        <label class="form-label">Tipo de participación</label>
                        <select name="tipo" class="form-select">
                            <option value="">Selecciona un tipo</option>
                            @foreach (['Grupo deportivo', 'Grupo cultural'] as $opcion)
                                <option value="{{ $opcion }}" {{ old('tipo') == $opcion ? 'selected' : '' }}>{{ $opcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción / Actividades / Logros</label>
                        <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Participación</label>
                        <select name="participacion" class="form-select">
                            <option value="">Selecciona una opción</option>
                            @foreach (['Interno', 'Externo'] as $opcion)
                                <option value="{{ $opcion }}" {{ old('participacion') == $opcion ? 'selected' : '' }}>{{ $opcion }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="events" class="section-fields" style="display:none;">
                    <h5 class="mb-3">Participación en eventos</h5>

                    <div class="mb-3">
                        <label class="form-label">Modalidad</label>
                        <select name="modalidad" class="form-select">
                            <option value="">Selecciona una modalidad</option>
                            @foreach (['Organizador', 'Ponente', 'Asistente'] as $opcion)
                                <option value="{{ $opcion }}" {{ old('modalidad') == $opcion ? 'selected' : '' }}>{{ $opcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre del evento</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ciudad</label>
                        <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad') }}" maxlength="255">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}">
                        </div>
                    </div>
                </div>

                <div id="publications" class="section-fields" style="display:none;">
                    <h5 class="mb-3">Publicaciones / Certificaciones</h5>

                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select">
                            <option value="">Selecciona una opción</option>
                            @foreach (['Publicación', 'Certificación'] as $opcion)
                                <option value="{{ $opcion }}" {{ old('tipo') == $opcion ? 'selected' : '' }}>{{ $opcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción de la publicación o certificación</label>
                        <textarea name="descripcion" class="form-control" rows="4">{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adjuntar archivos</label>
                        <input type="file" name="archivos[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <small class="text-muted">Puedes adjuntar varios archivos. Máximo 5 MB por archivo.</small>
                    </div>
                </div>

                <div id="affiliations" class="section-fields" style="display:none;">
                    <h5 class="mb-3">Vinculaciones</h5>

                    <div class="mb-3">
                        <label class="form-label">Tipo de vinculación</label>
                        <select name="tipo" class="form-select">
                            <option value="">Selecciona un tipo</option>
                            @foreach (['Estudiante Auxiliar', 'Becario', 'Monitor', 'Otro'] as $opcion)
                                <option value="{{ $opcion }}" {{ old('tipo') == $opcion ? 'selected' : '' }}>{{ $opcion }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha de finalización</label>
                            <input type="date" name="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}">
                        </div>
                    </div>
                </div>

                <div class="form-page-actions">
                    <a href="{{ route('interdisciplinary-interactions.index') }}"
                        class="form-page-action form-page-action--cancel">
                        Volver
                    </a>

                    <button type="submit" class="form-page-action form-page-action--submit">
                        Guardar información
                    </button>
                </div>

            </form>
        </div>
    </div>
</main>

@include('partials.footer')

<script>
    const selector = document.getElementById('tipo_seccion');
    const secciones = document.querySelectorAll('.section-fields');

    function mostrarSeccion() {
        secciones.forEach(function(seccion) {
            const activa = seccion.id === selector.value;

            seccion.style.display = activa ? 'block' : 'none';

            seccion.querySelectorAll('input, select, textarea').forEach(function(campo) {
                campo.disabled = !activa;
            });
        });
    }

    selector.addEventListener('change', mostrarSeccion);
    mostrarSeccion();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
