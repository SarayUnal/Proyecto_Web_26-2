<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Interacción Interdisciplinar</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

    <!-- Bootstrap 5 -->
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

        </div>

    </div>


    <!-- PASANTÍAS / CONVENIO SUMA -->
    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">Pasantías / Convenio SUMA</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Alcance</label>

                    <select class="form-select">
                        <option selected>Seleccione</option>
                        <option>Nacional</option>
                        <option>Internacional</option>
                        <option>SUMA</option>
                    </select>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Institución / Entidad</label>

                    <input type="text" class="form-control">

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">Objeto</label>

                    <textarea class="form-control" rows="3"></textarea>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Fecha de inicio</label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Fecha de finalización</label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">
                        Convenio / Convocatoria / Apoyo
                    </label>

                    <input type="text" class="form-control">

                </div>

            </div>

        </div>

    </div>


    <!-- INVESTIGACIÓN / EXTENSIÓN -->
    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">
                Participación en Investigación / Extensión
            </h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Tipo</label>

                    <select class="form-select">
                        <option selected>Seleccione</option>
                        <option>Grupo de Investigación</option>
                        <option>Semillero</option>
                        <option>Proyecto de Investigación</option>
                        <option>Proyecto de Extensión</option>
                    </select>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Nombre</label>

                    <input type="text" class="form-control">

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">
                        Descripción / Actividades / Observaciones
                    </label>

                    <textarea class="form-control" rows="3"></textarea>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Fecha de inicio</label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Fecha de finalización</label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">
                        Docente relacionado
                    </label>

                    <input type="text" class="form-control">

                </div>

            </div>

        </div>

    </div>


    <!-- DEPORTE / CULTURA -->
    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">
                Participación en Deporte / Cultura
            </h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Tipo</label>

                    <select class="form-select">
                        <option selected>Seleccione</option>
                        <option>Grupo deportivo</option>
                        <option>Grupo cultural</option>
                    </select>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Nombre</label>

                    <input type="text" class="form-control">

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">
                        Descripción / Actividades / Logros
                    </label>

                    <textarea class="form-control" rows="3"></textarea>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Fecha de inicio</label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Fecha de finalización
                    </label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">Participación</label>

                    <select class="form-select">
                        <option selected>Seleccione</option>
                        <option>Interno</option>
                        <option>Externo</option>
                    </select>

                </div>

            </div>

        </div>

    </div>


    <!-- EVENTOS -->
    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">Participación en Eventos</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Modalidad</label>

                    <select class="form-select">
                        <option selected>Seleccione</option>
                        <option>Organizador</option>
                        <option>Ponente</option>
                        <option>Asistente</option>
                    </select>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nombre del evento
                    </label>

                    <input type="text" class="form-control">

                </div>


                <div class="col-md-4 mb-3">

                    <label class="form-label">Ciudad</label>

                    <input type="text" class="form-control">

                </div>


                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Fecha de inicio
                    </label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Fecha de finalización
                    </label>

                    <input type="date" class="form-control">

                </div>

            </div>

        </div>

    </div>


    <!-- PUBLICACIONES / CERTIFICACIONES -->
    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">
                Publicaciones / Certificaciones
            </h4>
        </div>

        <div class="card-body">

            <div class="mb-3">

                <label class="form-label">
                    Descripción de la publicación o certificación
                </label>

                <textarea class="form-control" rows="4"></textarea>

            </div>

        </div>

    </div>


    <!-- VINCULACIONES -->
    <div class="card mb-4 student-card">

        <div class="card-header student-card-header">
            <h4 class="mb-0">Vinculaciones</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">Tipo</label>

                    <select class="form-select">
                        <option selected>Seleccione</option>
                        <option>Estudiante Auxiliar</option>
                        <option>Becario</option>
                        <option>Monitor</option>
                        <option>Otro</option>
                    </select>

                </div>


                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Fecha de inicio
                    </label>

                    <input type="date" class="form-control">

                </div>


                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Fecha de finalización
                    </label>

                    <input type="date" class="form-control">

                </div>

            </div>

        </div>

    </div>


    <!-- BOTONES -->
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


<!-- Bootstrap 5 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')
</body>

</html>
