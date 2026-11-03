
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registro de Intervenciones</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <div class="mb-4">
            <h1 class="page-title">Registro de Intervenciones</h1>
            <p class="subtitle">
                Registro y seguimiento de las intervenciones realizadas a los estudiantes.
            </p>
        </div>

        <form action="{{ route('interventions.store') }}" method="POST">
            @csrf

            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Información de la intervención</h4>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha</label>
                            <input type="date" class="form-control" name="fecha" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Profesor</label>

                            <select class="form-select" name="teacher_id" required>
                                <option value="">Seleccione un profesor</option>

                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">
                                        {{ $teacher->first_name }}
                                        {{ $teacher->last_name }}
                                        {{ $teacher->second_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Estudiante</label>

                        <select name="student_id" class="form-select">
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">
                                    {{ $student->nombre }} {{ $student->apellidos }}
                                </option>
                            @endforeach
                        </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Observaciones del profesor</label>

                            <textarea
                                class="form-control"
                                name="observacion_profesor"
                                rows="5"
                                required
                                placeholder="Ingrese las observaciones de la intervención"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Observaciones del estudiante</label>

                            <textarea
                                class="form-control"
                                name="observacion_estudiante"
                                rows="5"
                                placeholder="El estudiante podrá ingresar sus observaciones"></textarea>

                            <div class="form-text">
                                Este campo es opcional.
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <div class="d-flex justify-content-between mt-4 interaction-actions">

                <a href="{{ route('interventions.index') }}" class="btn btn-primary custom-btn">
                    ← Volver
                </a>

                <button type="submit" class="btn btn-success custom-btn custom-btn-success">
                    Guardar
                </button>

            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
