
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Modificar práctica empresarial</title>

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
            <h1 class="page-title">Modificar práctica empresarial</h1>

            <p class="subtitle">
                Actualización de la información de la práctica empresarial.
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

        <form action="{{ route('practice.update', $practice->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- Información de la práctica -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Información de la práctica</h4>
                </div>

                <div class="card-body">
                    <div class="row">

                        @if ($esDireccion)

                            <!-- Estudiante -->
                            <div class="col-md-6 mb-3">
                                <label for="student_id" class="form-label">Estudiante</label>

                                <select
                                    name="student_id"
                                    id="student_id"
                                    class="form-select @error('student_id') is-invalid @enderror"
                                    required>

                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}"
                                            {{ old('student_id', $practice->student_id) == $student->id ? 'selected' : '' }}>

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
                                    value="{{ old('empresa', $practice->empresa) }}"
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

                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}"
                                            {{ old('teacher_id', $practice->teacher_id) == $teacher->id ? 'selected' : '' }}>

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
                                    maxlength="50"
                                    value="{{ old('periodo', $practice->periodo) }}"
                                    required>

                                @error('periodo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        @else

                            <!-- Información de solo consulta -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estudiante</label>

                                <input type="text" class="form-control"
                                    value="{{ $practice->student->nombre ?? 'No registrado' }} {{ $practice->student->primer_apellido ?? '' }} {{ $practice->student->segundo_apellido ?? '' }}"
                                    readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Empresa</label>

                                <input type="text" class="form-control"
                                    value="{{ $practice->empresa }}" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Profesor asesor</label>

                                <input type="text" class="form-control"
                                    value="{{ $practice->teacher->first_name ?? '' }} {{ $practice->teacher->second_name ?? '' }} {{ $practice->teacher->last_name ?? '' }}"
                                    readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Período</label>

                                <input type="text" class="form-control"
                                    value="{{ $practice->periodo }}" readonly>
                            </div>

                        @endif

                    </div>
                </div>
            </div>

            <!-- Desarrollo de la práctica -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Desarrollo de la práctica</h4>
                </div>

                <div class="card-body">
                    <div class="row">

                        <!-- Jefe inmediato -->
                        <div class="col-md-6 mb-3">
                            <label for="jefe_inmediato" class="form-label">
                                Jefe inmediato
                            </label>

                            <input
                                type="text"
                                name="jefe_inmediato"
                                id="jefe_inmediato"
                                class="form-control @error('jefe_inmediato') is-invalid @enderror"
                                minlength="2"
                                maxlength="255"
                                value="{{ old('jefe_inmediato', $practice->jefe_inmediato) }}">

                            @error('jefe_inmediato')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Actividades -->
                        <div class="col-md-12 mb-3">
                            <label for="actividades" class="form-label">Actividades</label>

                            <textarea
                                name="actividades"
                                id="actividades"
                                class="form-control @error('actividades') is-invalid @enderror"
                                rows="6"
                                maxlength="5000">{{ old('actividades', $practice->actividades) }}</textarea>

                            @error('actividades')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Observaciones -->
                        <div class="col-md-12 mb-3">
                            <label for="observaciones" class="form-label">
                                Observaciones dadas por el jefe y el asesor
                            </label>

                            <textarea
                                name="observaciones"
                                id="observaciones"
                                class="form-control @error('observaciones') is-invalid @enderror"
                                rows="5"
                                maxlength="5000">{{ old('observaciones', $practice->observaciones) }}</textarea>

                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Información de permisos -->
            @if (!$esDireccion)
                <div class="alert alert-info">
                    Puedes actualizar la información del desarrollo de la práctica.
                    Los datos iniciales registrados por Dirección no pueden modificarse desde tu perfil.
                </div>
            @endif

            <!-- Botones -->
            <div class="form-page-actions">

                <a href="{{ route('practice.index') }}" class="form-page-action form-page-action--cancel">
                    ← Volver
                </a>

                <button type="submit" class="form-page-action form-page-action--submit">
                    Actualizar
                </button>

            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
