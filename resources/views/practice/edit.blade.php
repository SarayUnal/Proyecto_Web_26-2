
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Modificar práctica empresarial</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <div class="mb-4">
            <h1 class="page-title">Modificar práctica empresarial</h1>
            <p class="subtitle">
                Actualización de la información de la práctica empresarial.
            </p>
        </div>

        <form action="{{ route('practice.update', $practice->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Información de la práctica</h4>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estudiante</label>

                            <select name="student_id" class="form-select">
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}"
                                        {{ $practice->student_id == $student->id ? 'selected' : '' }}>
                                        {{ $student->nombre }} {{ $student->apellidos }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Empresa</label>

                            <input type="text"
                                   name="empresa"
                                   class="form-control"
                                   value="{{ $practice->empresa }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Profesor asesor</label>

                            <select name="teacher_id" class="form-select">
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                        {{ $practice->teacher_id == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->first_name }}
                                        {{ $teacher->second_name }}
                                        {{ $teacher->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Período</label>

                            <select name="periodo" class="form-select">
                                <option value="2026-1" {{ $practice->periodo == '2026-1' ? 'selected' : '' }}>2026-1</option>
                                <option value="2026-2" {{ $practice->periodo == '2026-2' ? 'selected' : '' }}>2026-2</option>
                                <option value="2027-1" {{ $practice->periodo == '2027-1' ? 'selected' : '' }}>2027-1</option>
                                <option value="2027-2" {{ $practice->periodo == '2027-2' ? 'selected' : '' }}>2027-2</option>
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
                            <label class="form-label">Jefe inmediato</label>

                            <input type="text"
                                   name="jefe_inmediato"
                                   class="form-control"
                                   value="{{ $practice->jefe_inmediato }}">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Actividades</label>

                            <textarea name="actividades"
                                      class="form-control"
                                      rows="6">{{ $practice->actividades }}</textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Observaciones</label>

                            <textarea name="observaciones"
                                      class="form-control"
                                      rows="5">{{ $practice->observaciones }}</textarea>
                        </div>

                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4 interaction-actions">

                <a href="{{ route('practice.index') }}" class="btn btn-primary custom-btn">
                    ← Volver
                </a>

                <button type="submit" class="btn btn-success custom-btn custom-btn-success">
                    Actualizar
                </button>

            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
