<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Práctica Empresarial</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- Título -->
        <div class="mb-4">
            <h1 class="page-title">Práctica Empresarial</h1>
            <p class="subtitle">
                Registro y seguimiento de la práctica empresarial realizada por el estudiante.
            </p>
        </div>


        <!-- Información de la práctica -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Información de la Práctica</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Empresa -->
                    <div class="col-md-6 mb-3">
                        <label for="empresa" class="form-label">
                            Empresa
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="empresa"
                            name="empresa"
                            placeholder="Nombre de la empresa">

                        <div class="form-text">
                            Campo registrado por la Dirección.
                        </div>
                    </div>

                    <!-- Profesor asesor -->
                    <div class="col-md-6 mb-3">
                        <label for="profesor_asesor" class="form-label">
                            Profesor Asesor
                        </label>

                        <select
                            class="form-select"
                            id="profesor_asesor"
                            name="profesor_asesor">

                            <option value="">Seleccione un profesor</option>
                            <option value="profesor1">Profesor 1</option>
                            <option value="profesor2">Profesor 2</option>
                            <option value="profesor3">Profesor 3</option>

                        </select>

                        <div class="form-text">
                            Campo registrado por la Dirección.
                        </div>
                    </div>

                    <!-- Período -->
                    <div class="col-md-6 mb-3">
                        <label for="periodo" class="form-label">
                            Período
                        </label>

                        <select
                            class="form-select"
                            id="periodo"
                            name="periodo">

                            <option value="">Seleccione el período</option>
                            <option value="2026-1">2026-1</option>
                            <option value="2026-2">2026-2</option>
                            <option value="2027-1">2027-1</option>
                            <option value="2027-2">2027-2</option>

                        </select>

                        <div class="form-text">
                            Campo registrado por la Dirección.
                        </div>
                    </div>

                    <!-- Jefe inmediato -->
                    <div class="col-md-6 mb-3">
                        <label for="jefe_inmediato" class="form-label">
                            Jefe Inmediato
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="jefe_inmediato"
                            name="jefe_inmediato"
                            placeholder="Nombre del jefe inmediato">
                    </div>

                </div>

            </div>
        </div>


        <!-- Desarrollo de la práctica -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Desarrollo de la Práctica</h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Actividades -->
                    <div class="col-md-12 mb-3">
                        <label for="actividades" class="form-label">
                            Actividades
                        </label>

                        <textarea
                            class="form-control"
                            id="actividades"
                            name="actividades"
                            rows="6"
                            placeholder="Describa las actividades realizadas durante la práctica"></textarea>

                        <div class="form-text">
                            Puede ser diligenciado o modificado por el estudiante o el profesor asesor.
                        </div>
                    </div>

                    <!-- Observaciones jefe -->
                    <div class="col-md-6 mb-3">
                        <label for="observaciones_jefe" class="form-label">
                            Observaciones dadas por el jefe
                        </label>

                        <textarea
                            class="form-control"
                            id="observaciones_jefe"
                            name="observaciones_jefe"
                            rows="5"
                            placeholder="Observaciones del jefe inmediato"></textarea>

                        <div class="form-text">
                            Información que puede ser registrada o modificada por el estudiante o profesor asesor.
                        </div>
                    </div>

                    <!-- Observaciones asesor -->
                    <div class="col-md-6 mb-3">
                        <label for="observaciones_asesor" class="form-label">
                            Observaciones dadas por el asesor
                        </label>

                        <textarea
                            class="form-control"
                            id="observaciones_asesor"
                            name="observaciones_asesor"
                            rows="5"
                            placeholder="Observaciones del profesor asesor"></textarea>

                        <div class="form-text">
                            Información que puede ser registrada o modificada por el estudiante o profesor asesor.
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
