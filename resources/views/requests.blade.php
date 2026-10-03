<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Solicitudes Comité Asesor</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- Título -->
        <div class="mb-4">
            <h1 class="page-title">Solicitudes Comité Asesor</h1>
            <p class="subtitle">
                Registro, consulta y seguimiento de las solicitudes realizadas ante el Comité Asesor
                o el Consejo de Facultad.
            </p>
        </div>

        <!-- Información de la solicitud -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Información de la Solicitud</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Tipo de solicitud -->
                    <div class="col-md-6 mb-3">
                        <label for="tipo_solicitud" class="form-label">
                            Tipo de solicitud
                        </label>

                        <select
                            class="form-select"
                            id="tipo_solicitud"
                            name="tipo_solicitud">

                            <option value="">Seleccione el tipo de solicitud</option>
                            <option value="carga_minima">Carga mínima</option>
                            <option value="carga_maxima">Carga máxima</option>
                            <option value="homologacion">Homologación de asignaturas</option>
                            <option value="convalidacion">Convalidación de asignaturas</option>
                            <option value="reingreso">Reingreso</option>
                            <option value="traslado">Traslado</option>
                            <option value="doble_titulacion">Doble Titulación</option>
                            <option value="cancelacion_asignaturas">
                                Cancelación de asignaturas
                            </option>
                            <option value="cancelacion_periodo">
                                Cancelación de periodo académico
                            </option>

                        </select>
                    </div>

                    <!-- Estudiante -->
                    <div class="col-md-6 mb-3">
                        <label for="estudiante" class="form-label">
                            Estudiante
                        </label>

                        <select
                            class="form-select"
                            id="estudiante"
                            name="estudiante">

                            <option value="">Seleccione un estudiante</option>
                            <option value="estudiante1">Estudiante 1</option>
                            <option value="estudiante2">Estudiante 2</option>
                            <option value="estudiante3">Estudiante 3</option>

                        </select>

                        <div class="form-text">
                            La solicitud puede ser creada por el estudiante o por la Dirección.
                        </div>
                    </div>

                    <!-- Descripción -->
                    <div class="col-md-12 mb-3">
                        <label for="descripcion" class="form-label">
                            Descripción de la solicitud
                        </label>

                        <textarea
                            class="form-control"
                            id="descripcion"
                            name="descripcion"
                            rows="5"
                            placeholder="Describa detalladamente la solicitud"></textarea>
                    </div>

                    <!-- Soportes -->
                    <div class="col-md-12 mb-3">
                        <label for="soportes" class="form-label">
                            Soportes
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="soportes"
                            name="soportes"
                            multiple>

                        <div class="form-text">
                            Puede adjuntar los documentos que sirven como soporte de la solicitud.
                        </div>
                    </div>

                </div>

            </div>
        </div>


        <!-- Información del Comité Asesor / Consejo de Facultad -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">
                    Decisión del Comité Asesor / Consejo de Facultad
                </h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Recomendaciones / decisiones -->
                    <div class="col-md-12 mb-3">
                        <label for="decisiones" class="form-label">
                            Recomendaciones/decisiones del Comité Asesor/Consejo de Facultad
                        </label>

                        <textarea
                            class="form-control"
                            id="decisiones"
                            name="decisiones"
                            rows="5"
                            placeholder="La Dirección podrá registrar las recomendaciones o decisiones"></textarea>

                        <div class="form-text">
                            Este campo solo puede ser cargado o modificado por la Dirección.
                        </div>
                    </div>

                    <!-- Referencia a actas -->
                    <div class="col-md-6 mb-3">
                        <label for="acta" class="form-label">
                            Referencia a Actas
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="acta"
                            name="acta"
                            placeholder="Ejemplo: Acta No. 005 de 2026">

                        <div class="form-text">
                            Información registrada por la Dirección.
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="col-md-6 mb-3">
                        <label for="observaciones" class="form-label">
                            Observaciones
                        </label>

                        <textarea
                            class="form-control"
                            id="observaciones"
                            name="observaciones"
                            rows="3"
                            placeholder="Ingrese las observaciones correspondientes"></textarea>

                        <div class="form-text">
                            Información que puede ser registrada o modificada por la Dirección.
                        </div>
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
