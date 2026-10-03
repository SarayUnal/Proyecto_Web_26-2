<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Perfil de Ingreso</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>
    @include('partials.header')

<div class="container py-5 interaction-page">

    <!-- TÍTULO -->
    <div class="row mb-4">

        <div class="col-12">

            <h2 class="page-title">Perfil de Ingreso</h2>

            <p class="subtitle">
                Información académica y personal del estudiante correspondiente
                a su ingreso al programa.
            </p>

        </div>

    </div>


    <!-- ========================= -->
    <!-- INFORMACIÓN ACADÉMICA -->
    <!-- ========================= -->

    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">Académico</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- Ingresado por estudiante -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nombre del colegio del que proviene
                    </label>

                    <input type="text"
                           class="form-control"
                           name="nombre_colegio">

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Puntaje Pruebas Saber 11
                    </label>

                    <input type="number"
                           class="form-control"
                           name="puntaje_saber11">

                </div>


                <!-- Proveniente de Admitidos.xlsx -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Puntaje Total Examen de Admisión
                    </label>

                    <input type="text"
                           class="form-control"
                           name="hstTotal"
                           value=""
                           readonly>

                    <small class="text-muted">
                        Información proveniente de Admitidos.xlsx
                    </small>

                </div>


                <!-- Proveniente de Admitidos.xlsx -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Puesto en Examen de Admisión
                    </label>

                    <input type="text"
                           class="form-control"
                           name="puestoUN"
                           value=""
                           readonly>

                    <small class="text-muted">
                        Información proveniente de Admitidos.xlsx
                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- ========================= -->
    <!-- INFORMACIÓN PSICO-SOCIAL -->
    <!-- ========================= -->

    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">Psico-social</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- Proveniente de Admitidos.xlsx -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Ciudad de origen
                    </label>

                    <input type="text"
                           class="form-control"
                           name="ciudad_origen"
                           value=""
                           readonly>

                    <small class="text-muted">
                        Información proveniente de Admitidos.xlsx
                    </small>

                </div>


                <!-- Proveniente de Admitidos.xlsx -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Departamento de origen
                    </label>

                    <input type="text"
                           class="form-control"
                           name="departamento_origen"
                           value=""
                           readonly>

                    <small class="text-muted">
                        Información proveniente de Admitidos.xlsx
                    </small>

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">
                        Resultados de pruebas OSO
                    </label>

                    <textarea class="form-control"
                              name="resultados_oso"
                              rows="3"></textarea>

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">
                        Resultados de pruebas de salud mental
                    </label>

                    <textarea class="form-control"
                              name="salud_mental"
                              rows="3"></textarea>

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-12 mb-3">

                    <label class="form-label">
                        Resultados de salud física
                    </label>

                    <textarea class="form-control"
                              name="salud_fisica"
                              rows="3"></textarea>

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Discapacidad
                    </label>

                    <select class="form-select"
                            name="discapacidad">

                        <option selected>Seleccione</option>
                        <option>Sí</option>
                        <option>No</option>

                    </select>

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Patologías / Enfermedades de base
                    </label>

                    <textarea class="form-control"
                              name="patologias"
                              rows="2"></textarea>

                </div>


                <!-- Fecha del registro -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Fecha del registro
                    </label>

                    <input type="date"
                           class="form-control"
                           name="fecha_registro">

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Hobby formal
                    </label>

                    <input type="text"
                           class="form-control"
                           name="hobby_formal">

                </div>

            </div>

        </div>

    </div>


    <!-- ========================= -->
    <!-- PRUEBAS SABER PRO -->
    <!-- ========================= -->

    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">Pruebas Saber PRO</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <!-- Ingresado por estudiante -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Fecha de presentación
                    </label>

                    <input type="date"
                           class="form-control"
                           name="fecha_saber_pro">

                </div>


                <!-- Ingresado por estudiante -->
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Resultados
                    </label>

                    <input type="text"
                           class="form-control"
                           name="resultados_saber_pro">

                </div>

            </div>

        </div>

    </div>


    <!-- ========================= -->
    <!-- BOTONES -->
    <!-- ========================= -->

    <div class="d-flex justify-content-between mt-4 mb-5 interaction-actions">
        <a href="{{ url('/') }}" class="btn btn-primary custom-btn">← Volver</a>
        <div>

            <button type="button"
                    class="btn btn-primary me-2 custom-btn">

                Modificar

            </button>


            <button type="submit"
                    class="btn btn-success custom-btn custom-btn-success">

                Guardar

            </button>

        </div>

    </div>

</div>


<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>
@include('partials.footer')
</body>

</html>
