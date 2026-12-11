
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Registrar práctica empresarial</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- Título -->
        <div class="mb-4">
            <h1 class="page-title">Registrar práctica empresarial</h1>

            <p class="subtitle">
                Registra la información inicial de la práctica empresarial del estudiante.
            </p>
        </div>

        <!-- Errores generales -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los siguientes campos:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('practice.store') }}" method="POST">

            @csrf

            <!-- Información inicial de la práctica -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Información de la práctica</h4>
                </div>

                <div class="card-body">
                    <div class="row">

                        <!-- Estudiante -->
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label">Estudiante</label>

                            <select
                                name="student_id"
                                id="student_id"
                                class="form-select @error('student_id') is-invalid @enderror"
                                required>

                                <option value="">Seleccione un estudiante</option>

                                @foreach($students as $student)
                                    <option value="{{ $student->id }}"
                                        {{ old('student_id') == $student->id ? 'selected' : '' }}>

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

                        <!-- Empresa -->
                        <div class="col-md-6 mb-3">
                            <label for="empresa" class="form-label">Empresa</label>

                            <input
                                type="text"
                                name="empresa"
                                id="empresa"
                                class="form-control @error('empresa') is-invalid @enderror"
                                minlength="2"
                                maxlength="255"
                                value="{{ old('empresa') }}"
                                required>

                            @error('empresa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Profesor asesor -->
                        <div class="col-md-6 mb-3">
                            <label for="teacher_id" class="form-label">Profesor asesor</label>

                            <select
                                name="teacher_id"
                                id="teacher_id"
                                class="form-select @error('teacher_id') is-invalid @enderror"
                                required>

                                <option value="">Seleccione un profesor</option>

                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}"
                                        {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>

                                        {{ $teacher->first_name }}
                                        {{ $teacher->second_name }}
                                        {{ $teacher->last_name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('teacher_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Período -->
                        <div class="col-md-6 mb-3">
                            <label for="periodo" class="form-label">Período</label>

                            <input
                                type="text"
                                name="periodo"
                                id="periodo"
                                class="form-control @error('periodo') is-invalid @enderror"
                                placeholder="Ejemplo: 2026-1"
                                maxlength="50"
                                value="{{ old('periodo') }}"
                                required>

                            @error('periodo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Información sobre el registro -->
            <div class="alert alert-info">
                <strong>Importante:</strong>
                La Dirección registra inicialmente la empresa, el profesor asesor y el período.
                El estudiante podrá completar posteriormente la información del jefe inmediato,
                las actividades y las observaciones. El profesor asesor también podrá modificar
                estos datos.
            </div>

            <!-- Botones -->
            <div class="form-page-actions">

                <a href="{{ route('practice.index') }}" class="form-page-action form-page-action--cancel">
                    ← Volver
                </a>

                <button type="submit" class="form-page-action form-page-action--submit">
                    Registrar práctica
                </button>

            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
