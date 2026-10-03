<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Trabajo de Grado</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- Título -->
        <div class="mb-4">
            <h1 class="page-title">Trabajo de Grado</h1>
            <p class="subtitle">
                Registro y seguimiento de la información relacionada con el trabajo de grado
                del estudiante.
            </p>
        </div>


        <!-- Información general -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Información General</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Modalidad -->
                    <div class="col-md-6 mb-3">
                        <label for="modalidad" class="form-label">
                            Modalidad
                        </label>

                        <select
                            class="form-select"
                            id="modalidad"
                            name="modalidad">

                            <option value="">Seleccione una modalidad</option>

                            <option value="trabajo_investigativo_monografico">
                                Trabajo investigativo / Trabajo monográfico
                            </option>

                            <option value="trabajo_investigativo_proyecto_final">
                                Trabajo investigativo / Proyecto final
                            </option>

                            <option value="opcion_grado_posgrado">
                                Opción de grado / Asignaturas posgrado
                            </option>

                        </select>
                    </div>

                    <!-- Estado -->
                    <div class="col-md-6 mb-3">
                        <label for="estado" class="form-label">
                            Estado
                        </label>

                        <select
                            class="form-select"
                            id="estado"
                            name="estado">

                            <option value="">Seleccione el estado</option>
                            <option value="propuesta">Propuesta</option>
                            <option value="aprobado">Aprobado</option>
                            <option value="en_desarrollo">En desarrollo</option>
                            <option value="finalizado">Finalizado</option>
                            <option value="sustentado">Sustentado</option>

                        </select>

                        <div class="form-text">
                            Puede ser actualizado por el estudiante o los profesores relacionados.
                        </div>
                    </div>

                    <!-- Título -->
                    <div class="col-md-8 mb-3">
                        <label for="titulo" class="form-label">
                            Título
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="titulo"
                            name="titulo"
                            placeholder="Título del trabajo de grado">

                        <div class="form-text">
                            Campo registrado y modificado únicamente por la Dirección.
                        </div>
                    </div>

                    <!-- Fecha aprobación -->
                    <div class="col-md-4 mb-3">
                        <label for="fecha_aprobacion" class="form-label">
                            Fecha de aprobación de la propuesta
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            id="fecha_aprobacion"
                            name="fecha_aprobacion">

                        <div class="form-text">
                            Campo gestionado por la Dirección.
                        </div>
                    </div>

                </div>

            </div>
        </div>


        <!-- Trabajo investigativo -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Trabajo Investigativo / Proyecto Final</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Director -->
                    <div class="col-md-6 mb-3">
                        <label for="director" class="form-label">
                            Director
                        </label>

                        <select
                            class="form-select"
                            id="director"
                            name="director">

                            <option value="">Seleccione un profesor</option>
                            <option value="profesor1">Profesor 1</option>
                            <option value="profesor2">Profesor 2</option>
                            <option value="profesor3">Profesor 3</option>

                        </select>
                    </div>

                    <!-- Co-director -->
                    <div class="col-md-6 mb-3">
                        <label for="codirector" class="form-label">
                            Co-director (Opcional)
                        </label>

                        <select
                            class="form-select"
                            id="codirector"
                            name="codirector">

                            <option value="">Seleccione un profesor</option>
                            <option value="profesor1">Profesor 1</option>
                            <option value="profesor2">Profesor 2</option>
                            <option value="profesor3">Profesor 3</option>

                        </select>
                    </div>

                    <!-- Periodo cursado -->
                    <div class="col-md-6 mb-3">
                        <label for="periodo_cursado" class="form-label">
                            Periodo cursado
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="periodo_cursado"
                            name="periodo_cursado"
                            placeholder="Ejemplo: 2026-1">
                    </div>

                    <!-- Enlace repositorio -->
                    <div class="col-md-6 mb-3">
                        <label for="repositorio" class="form-label">
                            Enlace a repositorio
                        </label>

                        <input
                            type="url"
                            class="form-control"
                            id="repositorio"
                            name="repositorio"
                            placeholder="https://...">
                    </div>

                </div>

            </div>
        </div>


        <!-- Opción de grado / posgrado -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">
                    Opción de Grado / Asignaturas de Posgrado
                </h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Posgrado -->
                    <div class="col-md-6 mb-3">
                        <label for="posgrado" class="form-label">
                            Posgrado
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="posgrado"
                            name="posgrado"
                            placeholder="Nombre del posgrado">

                        <div class="form-text">
                            Campo gestionado por la Dirección.
                        </div>
                    </div>

                    <!-- Periodo admitido -->
                    <div class="col-md-3 mb-3">
                        <label for="periodo_admitido" class="form-label">
                            Periodo al que fue admitido
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="periodo_admitido"
                            name="periodo_admitido"
                            placeholder="Ejemplo: 2026-1">

                        <div class="form-text">
                            Campo gestionado por la Dirección.
                        </div>
                    </div>

                    <!-- Créditos cursados -->
                    <div class="col-md-3 mb-3">
                        <label for="creditos_cursados" class="form-label">
                            Cantidad de créditos cursados
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="creditos_cursados"
                            name="creditos_cursados"
                            min="0"
                            placeholder="0">
                    </div>

                </div>

            </div>
        </div>


        <!-- Botones -->
        <div class="d-flex justify-content-between mt-4 interaction-actions">

            <a href="{{ url('/') }}" class="btn btn-primary custom-btn">← Volver</a>

            <div>
                <button type="button" class="btn btn-primary me-2 custom-btn">
                    Modificar
                </button>

                <button type="submit" class="btn btn-success custom-btn custom-btn-success">
                    Guardar
                </button>
            </div>

        </div>

    </div>


    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')
</body>

</html>
