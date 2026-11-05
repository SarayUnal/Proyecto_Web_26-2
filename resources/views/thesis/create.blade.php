
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIGE | Trabajo de Grado</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <h1 class="page-title">Trabajo de Grado</h1>

        <p class="subtitle">
            Registro y seguimiento de la información relacionada con el trabajo de grado del estudiante.
        </p>

        <form action="{{ route('thesis.store') }}" method="POST">

            @csrf

            <!-- Mostrar errores de validación -->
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
                        <label class="form-label">Estudiante</label>

                        <select name="student_id" class="form-select" required>
                            <option value="">Seleccione un estudiante</option>

                            @foreach($students as $student)
                             <option value="{{ $student->id }}">
    {{ $student->nombre }}
    | Primer apellido: {{ $student->primer_apellido }}
    | Segundo apellido: {{ $student->segundo_apellido ?? 'Vacío' }}
</option>
                            @endforeach

                        </select>

                        @error('student_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Modalidad -->
                    <div class="mb-3">
                        <label class="form-label">Modalidad</label>

                        <select name="modalidad" class="form-select" required>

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
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Estado -->
                    <div class="mb-3">
                        <label class="form-label">Estado</label>

                        <select name="estado" class="form-select">

                            <option value="">Seleccione un estado</option>

                            <option value="propuesta"
                                {{ old('estado') == 'propuesta' ? 'selected' : '' }}>
                                Propuesta
                            </option>

                            <option value="aprobado"
                                {{ old('estado') == 'aprobado' ? 'selected' : '' }}>
                                Aprobado
                            </option>

                            <option value="en_desarrollo"
                                {{ old('estado') == 'en_desarrollo' ? 'selected' : '' }}>
                                En desarrollo
                            </option>

                            <option value="finalizado"
                                {{ old('estado') == 'finalizado' ? 'selected' : '' }}>
                                Finalizado
                            </option>

                            <option value="sustentado"
                                {{ old('estado') == 'sustentado' ? 'selected' : '' }}>
                                Sustentado
                            </option>

                        </select>

                        @error('estado')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Título -->
                    <div class="mb-3">
                        <label class="form-label">Título</label>

                        <input
                            type="text"
                            name="titulo"
                            class="form-control"
                            value="{{ old('titulo') }}"
                            placeholder="Ingrese el título del trabajo de grado">

                        @error('titulo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Fecha de aprobación -->
                    <div class="mb-3">
                        <label class="form-label">Fecha de aprobación de la propuesta</label>

                        <input
                            type="date"
                            name="fecha_aprobacion"
                            class="form-control"
                            value="{{ old('fecha_aprobacion') }}">

                        @error('fecha_aprobacion')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Trabajo investigativo / Proyecto final / Práctica -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h5 class="mb-0">Seguimiento del Trabajo de Grado</h5>
                </div>

                <div class="card-body">

                    <!-- Director -->
                    <div class="mb-3">
                        <label class="form-label">Director</label>

                        <select name="director_id" class="form-select">

                            <option value="">Seleccione un director</option>

                            @foreach($teachers as $teacher)
                                <option
                                    value="{{ $teacher->id }}"
                                    {{ old('director_id') == $teacher->id ? 'selected' : '' }}>

                                    {{ $teacher->first_name }}
                                    {{ $teacher->last_name }}
                                    {{ $teacher->second_name }}

                                </option>
                            @endforeach

                        </select>

                        @error('director_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Codirector -->
                    <div class="mb-3">
                        <label class="form-label">Codirector (opcional)</label>

                        <select name="co_director_id" class="form-select">

                            <option value="">Sin codirector</option>

                            @foreach($teachers as $teacher)
                                <option
                                    value="{{ $teacher->id }}"
                                    {{ old('co_director_id') == $teacher->id ? 'selected' : '' }}>

                                    {{ $teacher->first_name }}
                                    {{ $teacher->last_name }}
                                    {{ $teacher->second_name }}

                                </option>
                            @endforeach

                        </select>

                        @error('co_director_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Periodo -->
                    <div class="mb-3">
                        <label class="form-label">Periodo cursado</label>

                        <input
                            type="text"
                            name="periodo"
                            class="form-control"
                            value="{{ old('periodo') }}"
                            placeholder="Ejemplo: 2026-1">

                        @error('periodo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Repositorio -->
                    <div class="mb-3">
                        <label class="form-label">Enlace al repositorio</label>

                        <input
                            type="url"
                            name="repositorio"
                            class="form-control"
                            value="{{ old('repositorio') }}"
                            placeholder="https://...">

                        @error('repositorio')
                            <div class="text-danger">{{ $message }}</div>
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
                        <label class="form-label">Posgrado</label>

                        <input
                            type="text"
                            name="posgrado"
                            class="form-control"
                            value="{{ old('posgrado') }}"
                            placeholder="Nombre del posgrado">

                        @error('posgrado')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Periodo de admisión -->
                    <div class="mb-3">
                        <label class="form-label">Periodo al que fue admitido</label>

                        <input
                            type="text"
                            name="periodo_admision"
                            class="form-control"
                            value="{{ old('periodo_admision') }}"
                            placeholder="Ejemplo: 2026-1">

                        @error('periodo_admision')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Créditos cursados -->
                    <div class="mb-3">
                        <label class="form-label">Cantidad de créditos cursados</label>

                        <input
                            type="number"
                            name="creditos_cursados"
                            class="form-control"
                            min="0"
                            value="{{ old('creditos_cursados') }}"
                            placeholder="Ingrese la cantidad de créditos">

                        @error('creditos_cursados')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- Botones -->
            <div class="d-flex justify-content-between mt-4 interaction-actions">

                <a href="{{ route('thesis.index') }}" class="btn btn-secondary custom-btn">
                    Volver
                </a>

                <button type="submit" class="btn btn-success custom-btn custom-btn-success">
                    Guardar trabajo de grado
                </button>

            </div>

        </form>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
