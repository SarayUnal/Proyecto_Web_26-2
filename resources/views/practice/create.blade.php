
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registrar práctica empresarial</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <div class="mb-4">
            <h1 class="page-title">Registrar práctica empresarial</h1>
            <p class="subtitle">
                Registro y seguimiento de la práctica empresarial realizada por el estudiante.
            </p>
        </div>

        <form action="{{ route('practice.store') }}" method="POST">
            @csrf

            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Información de la práctica</h4>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estudiante</label>

                            <select name="student_id" class="form-select">
                                <option value="">Seleccione un estudiante</option>

                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">
                                        {{ $student->nombre }} {{ $student->apellidos }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="empresa" class="form-label">Empresa</label>

                            <input type="text"
                                   class="form-control"
                                   id="empresa"
                                   name="empresa"
                                   placeholder="Nombre de la empresa">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Profesor asesor</label>

                            <select name="teacher_id" class="form-select">
                                <option value="">Seleccione un profesor</option>

                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">
                                        {{ $teacher->first_name }}
                                        {{ $teacher->second_name }}
                                        {{ $teacher->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="periodo" class="form-label">Período</label>

                            <select name="periodo" id="periodo" class="form-select">
                                <option value="">Seleccione el período</option>
                                <option value="2026-1">2026-1</option>
                                <option value="2026-2">2026-2</option>
                                <option value="2027-1">2027-1</option>
                                <option value="2027-2">2027-2</option>
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Desarrollo de la práctica</h4>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="jefe_inmediato" class="form-label">
                                Jefe inmediato
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="jefe_inmediato"
                                   name="jefe_inmediato"
                                   placeholder="Nombre del jefe inmediato">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="actividades" class="form-label">
                                Actividades
                            </label>

                            <textarea class="form-control"
                                      id="actividades"
                                      name="actividades"
                                      rows="6"
                                      placeholder="Describa las actividades realizadas durante la práctica"></textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="observaciones" class="form-label">
                                Observaciones
                            </label>

                            <textarea class="form-control"
                                      id="observaciones"
                                      name="observaciones"
                                      rows="5"
                                      placeholder="Escriba las observaciones del jefe inmediato o del profesor asesor"></textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4 interaction-actions">

                <a href="{{ route('practice.index') }}" class="btn btn-primary custom-btn">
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
