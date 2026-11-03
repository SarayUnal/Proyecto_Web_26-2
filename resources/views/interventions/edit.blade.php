
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGE | Editar intervención</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container mt-4 mb-5">

        <div class="mb-4">
            <h2>Editar intervención</h2>
            <p>Modifica la información de la intervención registrada.</p>
        </div>

        <div class="card shadow-sm">

            <div class="card-header">
                Información de la intervención
            </div>

            <div class="card-body">

                <form action="{{ route('interventions.update', $intervention->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <!-- Fecha -->
                    <div class="mb-3">
                        <label class="form-label">Fecha</label>

                        <input
                            type="date"
                            name="fecha"
                            class="form-control"
                            value="{{ $intervention->fecha }}"
                        >
                    </div>

                    <!-- Profesor -->
                    <div class="mb-3">
                        <label class="form-label">Profesor</label>

                        <select name="teacher_id" class="form-select">

                            @foreach($teachers as $teacher)

                                <option
                                    value="{{ $teacher->id }}"
                                    {{ $intervention->teacher_id == $teacher->id ? 'selected' : '' }}
                                >
                                    {{ $teacher->first_name }}
                                    {{ $teacher->last_name }}
                                    {{ $teacher->second_name }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Estudiante -->
                    <div class="mb-3">
                        <label class="form-label">Estudiante</label>

                        <select name="student_id" class="form-select">

                            @foreach($students as $student)

                                <option
                                    value="{{ $student->id }}"
                                    {{ $intervention->student_id == $student->id ? 'selected' : '' }}
                                >
                                    {{ $student->nombre }} {{ $student->apellidos }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Observaciones del profesor -->
                    <div class="mb-3">
                        <label class="form-label">Observaciones del profesor</label>

                        <textarea
                            name="observacion_profesor"
                            class="form-control"
                            rows="3"
                        >{{ $intervention->observacion_profesor }}</textarea>
                    </div>

                    <!-- Observaciones del estudiante -->
                    <div class="mb-3">
                        <label class="form-label">Observaciones del estudiante</label>

                        <textarea
                            name="observacion_estudiante"
                            class="form-control"
                            rows="3"
                        >{{ $intervention->observacion_estudiante }}</textarea>
                    </div>

                    <!-- Botones -->
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            Actualizar intervención
                        </button>

                        <a href="{{ route('interventions.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
