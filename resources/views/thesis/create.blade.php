
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Registrar Trabajo de Grado</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <h1 class="page-title">Registrar Trabajo de Grado</h1>

        <p class="subtitle">
            Registra la información inicial y la aprobación de la propuesta del trabajo de grado.
        </p>

        <form action="{{ route('thesis.store') }}" method="POST">

            @csrf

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

            <!-- Información general -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h5 class="mb-0">Información General</h5>
                </div>

                <div class="card-body">

                    <!-- Estudiante -->
                    <div class="mb-3">
                        <label class="form-label" for="student_id">Estudiante</label>

                        <select name="student_id" id="student_id"
                            class="form-select @error('student_id') is-invalid @enderror" required>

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

                    <!-- Modalidad -->
                    <div class="mb-3">
                        <label class="form-label" for="modalidad">Modalidad</label>

                        <select name="modalidad" id="modalidad"
                            class="form-select @error('modalidad') is-invalid @enderror" required>

                            <option value="">Seleccione una modalidad</option>

                            <option value="trabajo_investigativo_monografico"
                                {{ old('modalidad') == 'trabajo_investigativo_monografico' ? 'selected' : '' }}>
                                Trabajo investigativo / Trabajo monográfico
                            </option>

                            <option value="trabajo_investigativo_proyecto_final"
                                {{ old('modalidad') == 'trabajo_investigativo_proyecto_final' ? 'selected' : '' }}>
                                Trabajo investigativo / Proyecto final
                            </option>

                            <option value="opcion_grado_posgrado"
                                {{ old('modalidad') == 'opcion_grado_posgrado' ? 'selected' : '' }}>
                                Opción de grado / Asignaturas de posgrado
                            </option>

                            <option value="practica_empresarial"
                                {{ old('modalidad') == 'practica_empresarial' ? 'selected' : '' }}>
                                Práctica empresarial
                            </option>

                        </select>

                        @error('modalidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Título -->
                    <div class="mb-3">
                        <label class="form-label" for="titulo">Título de la propuesta</label>

                        <input type="text" name="titulo" id="titulo"
                            class="form-control @error('titulo') is-invalid @enderror"
                            value="{{ old('titulo') }}"
                            placeholder="Ingrese el título aprobado"
                            minlength="3" maxlength="255" required>

                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Fecha de aprobación -->
                    <div class="mb-3">
                        <label class="form-label" for="fecha_aprobacion">
                            Fecha de aprobación de la propuesta
                        </label>

                        <input type="date" name="fecha_aprobacion" id="fecha_aprobacion"
                            class="form-control @error('fecha_aprobacion') is-invalid @enderror"
                            value="{{ old('fecha_aprobacion') }}"
                            max="{{ date('Y-m-d') }}" required>

                        @error('fecha_aprobacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Director -->
                    <div class="mb-3">
                        <label class="form-label" for="director_id">Director</label>

                        <select name="director_id" id="director_id"
                            class="form-select @error('director_id') is-invalid @enderror" required>

                            <option value="">Seleccione un director</option>

                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('director_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }}
                                    {{ $teacher->last_name }}
                                    {{ $teacher->second_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('director_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Información de posgrado -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h5 class="mb-0">Opción de Grado / Asignaturas de Posgrado</h5>
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Estos campos se diligencian cuando el estudiante realiza su opción de grado mediante asignaturas de posgrado.
                    </p>

                    <!-- Posgrado -->
                    <div class="mb-3">
                        <label class="form-label" for="posgrado">Posgrado</label>

                        <input type="text" name="posgrado" id="posgrado"
                            class="form-control @error('posgrado') is-invalid @enderror"
                            value="{{ old('posgrado') }}"
                            placeholder="Nombre del posgrado"
                            maxlength="255">

                        @error('posgrado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Periodo de admisión -->
                    <div class="mb-3">
                        <label class="form-label" for="periodo_admision">
                            Periodo al que fue admitido
                        </label>

                        <input type="text" name="periodo_admision" id="periodo_admision"
                            class="form-control @error('periodo_admision') is-invalid @enderror"
                            value="{{ old('periodo_admision') }}"
                            placeholder="Ejemplo: 2026-1"
                            maxlength="6">

                        @error('periodo_admision')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Botones -->
            <div class="form-page-actions">

                <a href="{{ route('thesis.index') }}" class="form-page-action form-page-action--cancel">
                    Volver
                </a>

                <button type="submit" class="form-page-action form-page-action--submit">
                    Registrar trabajo de grado
                </button>

            </div>

        </form>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
