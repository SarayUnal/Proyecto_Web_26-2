
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Editar Trabajo de Grado</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <h1 class="page-title">Editar Trabajo de Grado</h1>

        <p class="subtitle">
            Modifica la información relacionada con el trabajo de grado del estudiante.
        </p>

        <form action="{{ route('thesis.update', $thesis->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- Mostrar errores generales -->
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
                                    {{ old('student_id', $thesis->student_id) == $student->id ? 'selected' : '' }}>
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
                                {{ old('modalidad', $thesis->modalidad) == 'trabajo_investigativo_monografico' ? 'selected' : '' }}>
                                Trabajo investigativo / Trabajo monográfico
                            </option>

                            <option value="trabajo_investigativo_proyecto_final"
                                {{ old('modalidad', $thesis->modalidad) == 'trabajo_investigativo_proyecto_final' ? 'selected' : '' }}>
                                Trabajo investigativo / Proyecto final
                            </option>

                            <option value="opcion_grado_posgrado"
                                {{ old('modalidad', $thesis->modalidad) == 'opcion_grado_posgrado' ? 'selected' : '' }}>
                                Opción de grado / Asignaturas de posgrado
                            </option>

                            <option value="practica_empresarial"
                                {{ old('modalidad', $thesis->modalidad) == 'practica_empresarial' ? 'selected' : '' }}>
                                Práctica empresarial
                            </option>

                        </select>

                        @error('modalidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Estado -->
                    <div class="mb-3">
                        <label class="form-label" for="estado">Estado</label>

                        <select name="estado" id="estado"
                            class="form-select @error('estado') is-invalid @enderror">

                            <option value="">Seleccione un estado</option>

                            <option value="propuesta"
                                {{ old('estado', $thesis->estado) == 'propuesta' ? 'selected' : '' }}>
                                Propuesta
                            </option>

                            <option value="aprobado"
                                {{ old('estado', $thesis->estado) == 'aprobado' ? 'selected' : '' }}>
                                Aprobado
                            </option>

                            <option value="en_desarrollo"
                                {{ old('estado', $thesis->estado) == 'en_desarrollo' ? 'selected' : '' }}>
                                En desarrollo
                            </option>

                            <option value="finalizado"
                                {{ old('estado', $thesis->estado) == 'finalizado' ? 'selected' : '' }}>
                                Finalizado
                            </option>

                            <option value="sustentado"
                                {{ old('estado', $thesis->estado) == 'sustentado' ? 'selected' : '' }}>
                                Sustentado
                            </option>

                        </select>

                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Título -->
                    <div class="mb-3">
                        <label class="form-label" for="titulo">Título</label>

                        <input type="text" name="titulo" id="titulo"
                            class="form-control @error('titulo') is-invalid @enderror"
                            value="{{ old('titulo', $thesis->titulo) }}"
                            placeholder="Ingrese el título del trabajo de grado"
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
                            value="{{ old('fecha_aprobacion', $thesis->fecha_aprobacion ? \Carbon\Carbon::parse($thesis->fecha_aprobacion)->format('Y-m-d') : '') }}"
                            max="{{ date('Y-m-d') }}" required>

                        @error('fecha_aprobacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Seguimiento del trabajo -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h5 class="mb-0">Seguimiento del Trabajo de Grado</h5>
                </div>

                <div class="card-body">

                    <!-- Director -->
                    <div class="mb-3">
                        <label class="form-label" for="director_id">Director</label>

                        <select name="director_id" id="director_id"
                            class="form-select @error('director_id') is-invalid @enderror">

                            <option value="">Seleccione un director</option>

                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('director_id', $thesis->director_id) == $teacher->id ? 'selected' : '' }}>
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

                    <!-- Codirector -->
                    <div class="mb-3">
                        <label class="form-label" for="co_director_id">
                            Codirector (opcional)
                        </label>

                        <select name="co_director_id" id="co_director_id"
                            class="form-select @error('co_director_id') is-invalid @enderror">

                            <option value="">Sin codirector</option>

                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('co_director_id', $thesis->co_director_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }}
                                    {{ $teacher->last_name }}
                                    {{ $teacher->second_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('co_director_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Periodo -->
                    <div class="mb-3">
                        <label class="form-label" for="periodo">Periodo cursado</label>

                        <input type="text" name="periodo" id="periodo"
                            class="form-control @error('periodo') is-invalid @enderror"
                            value="{{ old('periodo', $thesis->periodo) }}"
                            placeholder="Ejemplo: 2026-1"
                            maxlength="6">

                        @error('periodo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Repositorio -->
                    <div class="mb-3">
                        <label class="form-label" for="repositorio">Enlace al repositorio</label>

                        <input type="url" name="repositorio" id="repositorio"
                            class="form-control @error('repositorio') is-invalid @enderror"
                            value="{{ old('repositorio', $thesis->repositorio) }}"
                            maxlength="2000"
                            placeholder="https://...">

                        @error('repositorio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Opción de grado -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h5 class="mb-0">Opción de Grado / Asignaturas de Posgrado</h5>
                </div>

                <div class="card-body">

                    <!-- Posgrado -->
                    <div class="mb-3">
                        <label class="form-label" for="posgrado">Posgrado</label>

                        <input type="text" name="posgrado" id="posgrado"
                            class="form-control @error('posgrado') is-invalid @enderror"
                            value="{{ old('posgrado', $thesis->posgrado) }}"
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
                            value="{{ old('periodo_admision', $thesis->periodo_admision) }}"
                            placeholder="Ejemplo: 2026-1"
                            maxlength="6">

                        @error('periodo_admision')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Créditos cursados -->
                    <div class="mb-3">
                        <label class="form-label" for="creditos_cursados">
                            Cantidad de créditos cursados
                        </label>

                        <input type="number" name="creditos_cursados" id="creditos_cursados"
                            class="form-control @error('creditos_cursados') is-invalid @enderror"
                            min="0" step="1"
                            value="{{ old('creditos_cursados', $thesis->creditos_cursados) }}">

                        @error('creditos_cursados')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Botones -->
            <div class="d-flex justify-content-between interaction-actions">

                <a href="{{ route('thesis.index') }}" class="btn btn-secondary custom-btn">
                    Volver
                </a>

                <button type="submit" class="btn btn-primary custom-btn">
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
