<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Resumen del Estudiante</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- Título -->
        <div class="mb-4">
            <h1 class="page-title">Resumen del Estudiante</h1>
            <p class="subtitle">
                Información consolidada de la trayectoria y situación del estudiante.
            </p>
        </div>


        <!-- Información general -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Información General</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Documento</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Programa académico</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Estado académico</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Semestre</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Porcentaje de avance</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                </div>

            </div>
        </div>


        <!-- Información académica -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Información Académica</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">PAPA</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Promedio periodo actual</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Cupo de créditos</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cantidad de matrículas</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado académico</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                </div>

            </div>
        </div>


        <!-- Tutorías e intervenciones -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Tutorías e Intervenciones</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Profesor</th>
                                <th>Tipo</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>
        </div>


        <!-- Solicitudes -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Solicitudes Comité Asesor</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="table-light">
                            <tr>
                                <th>Tipo de solicitud</th>
                                <th>Descripción</th>
                                <th>Decisión</th>
                                <th>Acta</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>
        </div>


        <!-- Trabajo de grado -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Trabajo de Grado</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Modalidad</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Título</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Director</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Co-director</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                </div>

            </div>
        </div>


        <!-- Práctica empresarial -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Práctica Empresarial</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Empresa</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Profesor asesor</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Período</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jefe inmediato</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                </div>

            </div>
        </div>


        <!-- Interacción interdisciplinar -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Interacción Interdisciplinar</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Investigación / Extensión</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Deporte / Cultura</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Eventos</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Publicaciones / Certificaciones</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Vinculaciones</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                </div>

            </div>
        </div>


        <!-- Perfil de ingreso y egreso -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Perfil de Ingreso y Egreso</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Colegio de procedencia</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Puntaje Saber 11</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Puntaje examen de admisión</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ciudad de origen</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Departamento de origen</label>
                        <input
                            type="text"
                            class="form-control"
                            value=""
                            readonly>
                    </div>

                </div>

            </div>
        </div>


        <!-- Botones de descarga -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Reportes</h4>
            </div>

            <div class="card-body">

                <p class="text-muted">
                    La información consolidada del estudiante puede ser generada
                    como reporte para facilitar su consulta y análisis.
                </p>

                <div class="d-flex gap-2 flex-wrap">

                    <!-- Botón PDF -->
                    <button
                        type="button"
                        class="btn btn-danger">
                        Descargar PDF
                    </button>

                    <!-- Botón Excel -->
                    <button
                        type="button"
                        class="btn btn-success">
                        Descargar Excel
                    </button>

                </div>

            </div>
        </div>


        <!-- Botón volver -->
        <div class="d-flex justify-content-start mt-4 interaction-actions">
            <a href="{{ url('/') }}" class="btn btn-primary custom-btn">← Volver</a>
        </div>

    </div>


    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')
</body>

</html>
