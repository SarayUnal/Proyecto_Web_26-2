
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Editar intervención</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container mt-4 mb-5 interaction-page">

        <div class="mb-4">
            <h2 class="page-title">Editar intervención</h2>
            <p class="subtitle">
                Modifica la información de la intervención registrada.
            </p>
        </div>

        <div class="card shadow-sm student-card">

            <div class="card-header student-card-header">
                Información de la intervención
            </div>

            <div class="card-body">

                <form action="{{ route('interventions.update', $intervention->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <!-- Mensajes de error -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Verifica los siguientes campos:</strong>

                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">

                        <!-- Fecha -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="fecha">Fecha</label>

                            <input
                                type="date"
                                name="fecha"
                                id="fecha"
                                class="form-control @error('fecha') is-invalid @enderror"
                                value="{{ old('fecha', \Carbon\Carbon::parse($intervention->fecha)->format('Y-m-d')) }}"
                                max="{{ date('Y-m-d') }}"
                                required>

                            @error('fecha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Profesor -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="teacher_id">Profesor</label>

                            <select
                                name="teacher_id"
                                id="teacher_id"
                                class="form-select @error('teacher_id') is-invalid @enderror"
                                required>

                                <option value="">Seleccione un profesor</option>

                                @foreach ($teachers as $teacher)
                                    <option
                                        value="{{ $teacher->id }}"
                                        {{ old('teacher_id', $intervention->teacher_id) == $teacher->id ? 'selected' : '' }}>

                                        {{ $teacher->first_name }}
                                        {{ $teacher->last_name }}
                                        {{ $teacher->second_name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('teacher_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Estudiante -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="student_id">Estudiante</label>

                            <select
                                name="student_id"
                                id="student_id"
                                class="form-select @error('student_id') is-invalid @enderror"
                                required>

                                <option value="">Seleccione un estudiante</option>

                                @foreach ($students as $student)
                                    <option
                                        value="{{ $student->id }}"
                                        {{ old('student_id', $intervention->student_id) == $student->id ? 'selected' : '' }}>

                                        {{ $student->nombre }}
                                        {{ $student->primer_apellido }}
                                        {{ $student->segundo_apellido }}

                                    </option>
                                @endforeach

                            </select>

                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Observaciones del profesor -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="observacion_profesor">
                                Observaciones del profesor
                            </label>

                            <textarea
                                name="observacion_profesor"
                                id="observacion_profesor"
                                class="form-control @error('observacion_profesor') is-invalid @enderror"
                                rows="3"
                                maxlength="5000"
                                placeholder="Ingrese las observaciones de la intervención">{{ old('observacion_profesor', $intervention->observacion_profesor) }}</textarea>

                            @error('observacion_profesor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Observaciones del estudiante -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="observacion_estudiante">
                                Observaciones del estudiante
                            </label>

                            <textarea
                                name="observacion_estudiante"
                                id="observacion_estudiante"
                                class="form-control @error('observacion_estudiante') is-invalid @enderror"
                                rows="3"
                                maxlength="5000"
                                placeholder="Ingrese las observaciones del estudiante">{{ old('observacion_estudiante', $intervention->observacion_estudiante) }}</textarea>

                            <div class="form-text">
                                Este campo es opcional.
                            </div>

                            @error('observacion_estudiante')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- Botones -->
                    <div class="d-flex justify-content-between mt-4 interaction-actions">

                        <a href="{{ route('interventions.index') }}" class="btn btn-secondary custom-btn">
                            ← Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary custom-btn">
                            Actualizar intervención
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
