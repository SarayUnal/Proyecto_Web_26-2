
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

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

            <!-- Información general -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Información General</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Estudiante</label>

                        <select name="student_id" class="form-select">
                            @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ $thesis->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->nombre }} {{ $student->apellidos }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modalidad</label>

                        <select name="modalidad" class="form-select">
                            <option value="trabajo_investigativo_monografico"
                                {{ $thesis->modalidad == 'trabajo_investigativo_monografico' ? 'selected' : '' }}>
                                Trabajo investigativo / Trabajo monográfico
                            </option>

                            <option value="trabajo_investigativo_proyecto_final"
                                {{ $thesis->modalidad == 'trabajo_investigativo_proyecto_final' ? 'selected' : '' }}>
                                Trabajo investigativo / Proyecto final
                            </option>

                            <option value="opcion_grado_posgrado"
                                {{ $thesis->modalidad == 'opcion_grado_posgrado' ? 'selected' : '' }}>
                                Opción de grado / Asignaturas posgrado
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estado</label>

                        <select name="estado" class="form-select">
                            <option value="propuesta" {{ $thesis->estado == 'propuesta' ? 'selected' : '' }}>
                                Propuesta
                            </option>

                            <option value="aprobado" {{ $thesis->estado == 'aprobado' ? 'selected' : '' }}>
                                Aprobado
                            </option>

                            <option value="en_desarrollo" {{ $thesis->estado == 'en_desarrollo' ? 'selected' : '' }}>
                                En desarrollo
                            </option>

                            <option value="finalizado" {{ $thesis->estado == 'finalizado' ? 'selected' : '' }}>
                                Finalizado
                            </option>

                            <option value="sustentado" {{ $thesis->estado == 'sustentado' ? 'selected' : '' }}>
                                Sustentado
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" class="form-control"
                               value="{{ $thesis->titulo }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fecha de aprobación</label>
                        <input type="date" name="fecha_aprobacion" class="form-control"
                               value="{{ $thesis->fecha_aprobacion }}">
                    </div>

                </div>
            </div>

            <!-- Trabajo investigativo -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Trabajo Investigativo / Proyecto Final</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Director</label>

                        <select name="director_id" class="form-select">
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ $thesis->director_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }}
                                    {{ $teacher->second_name }}
                                    {{ $teacher->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Codirector (opcional)</label>

                        <select name="co_director_id" class="form-select">
                            <option value="">Sin codirector</option>

                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ $thesis->co_director_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }}
                                    {{ $teacher->second_name }}
                                    {{ $teacher->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Periodo cursado</label>
                        <input type="text" name="periodo" class="form-control"
                               value="{{ $thesis->periodo }}"
                               placeholder="Ejemplo: 2026-1">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Repositorio</label>
                        <input type="url" name="repositorio" class="form-control"
                               value="{{ $thesis->repositorio }}"
                               placeholder="Enlace del repositorio">
                    </div>

                </div>
            </div>

            <!-- Opción de grado -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Opción de Grado / Asignaturas de Posgrado</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Posgrado</label>
                        <input type="text" name="posgrado" class="form-control"
                               value="{{ $thesis->posgrado }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Periodo de admisión</label>
                        <input type="text" name="periodo_admision" class="form-control"
                               value="{{ $thesis->periodo_admision }}"
                               placeholder="Ejemplo: 2026-1">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Créditos cursados</label>
                        <input type="number" name="creditos_cursados" class="form-control"
                               value="{{ $thesis->creditos_cursados }}">
                    </div>

                </div>
            </div>

            <!-- Botones -->
            <div class="d-flex justify-content-between">

                <a href="{{ route('thesis.index') }}" class="btn btn-secondary">
                    Volver
                </a>

                <button type="submit" class="btn btn-primary">
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
