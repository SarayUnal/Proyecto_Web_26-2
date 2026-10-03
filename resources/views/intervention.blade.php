<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registro de Tutorías/Intervenciones</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- Título -->
        <div class="mb-4">
            <h1 class="page-title">Registro de Tutorías/Intervenciones</h1>
            <p class="subtitle">
                Registro y seguimiento de las tutorías e intervenciones realizadas a los estudiantes.
            </p>
        </div>

        <!-- Información de la tutoría/intervención -->
        <div class="card mb-4 student-card">
            <div class="card-header student-card-header">
                <h4 class="mb-0">Información de la Tutoría/Intervención</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Fecha -->
                    <div class="col-md-6 mb-3">
                        <label for="fecha_tutoria" class="form-label">
                            Fecha de la tutoría/intervención
                        </label>
                        <input
                            type="date"
                            class="form-control"
                            id="fecha_tutoria"
                            name="fecha_tutoria">
                    </div>

                    <!-- Profesor -->
                    <div class="col-md-6 mb-3">
                        <label for="profesor" class="form-label">
                            Profesor que registra la tutoría/intervención
                        </label>
                        <select
                            class="form-select"
                            id="profesor"
                            name="profesor">

                            <option value="">Seleccione un profesor</option>
                            <option value="profesor1">Profesor 1</option>
                            <option value="profesor2">Profesor 2</option>
                            <option value="profesor3">Profesor 3</option>

                        </select>
                    </div>

                    <!-- Estudiante -->
                    <div class="col-md-12 mb-3">
                        <label for="estudiante" class="form-label">
                            Estudiante del que se registra la tutoría/intervención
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
                            Si se trata de una intervención grupal, puede indicarse el grupo o los estudiantes participantes.
                        </div>
                    </div>

                    <!-- Observaciones profesor/dirección -->
                    <div class="col-md-12 mb-3">
                        <label for="observaciones_profesor" class="form-label">
                            Observaciones del profesor/dirección
                        </label>

                        <textarea
                            class="form-control"
                            id="observaciones_profesor"
                            name="observaciones_profesor"
                            rows="5"
                            placeholder="Ingrese las observaciones relacionadas con la tutoría o intervención"></textarea>
                    </div>

                    <!-- Observaciones estudiante -->
                    <div class="col-md-12 mb-3">
                        <label for="observaciones_estudiante" class="form-label">
                            Observaciones del estudiante
                        </label>

                        <textarea
                            class="form-control"
                            id="observaciones_estudiante"
                            name="observaciones_estudiante"
                            rows="5"
                            placeholder="El estudiante podrá ingresar sus observaciones"></textarea>

                        <div class="form-text">
                            Este campo puede ser diligenciado por el estudiante después de consultar el registro.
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
