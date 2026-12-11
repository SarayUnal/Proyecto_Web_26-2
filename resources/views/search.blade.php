
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>INTEGRA - Consultar estudiantes</title>

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700">

    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <main class="container py-4 interaction-page search-page">

        <div class="mb-4">
            <h2 class="page-title">Consultar estudiantes</h2>

            <p class="subtitle">
                Busque estudiantes por documento y aplique filtros según su estado académico,
                semestre o solicitudes registradas.
            </p>
        </div>

        <!-- FORMULARIO DE BÚSQUEDA Y FILTROS -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Buscar y filtrar estudiantes</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('search') }}" method="GET">

                    <div class="row g-3">

                        <!-- DOCUMENTO -->
                        <div class="col-md-6">

                            <label for="documento" class="form-label">
                                Número de documento
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="documento"
                                name="documento"
                                value="{{ $documento }}"
                                placeholder="Ingrese el documento">

                        </div>

                        <!-- ESTADO -->
                        <div class="col-md-6">

                            <label for="estado" class="form-label">
                                Estado académico
                            </label>

                            <select class="form-select" id="estado" name="estado">

                                <option value="">Todos los estados</option>

                                <option value="Activo"
                                    {{ $estado == 'Activo' ? 'selected' : '' }}>
                                    Activo
                                </option>

                                <option value="Inactivo"
                                    {{ $estado == 'Inactivo' ? 'selected' : '' }}>
                                    Inactivo
                                </option>

                            </select>

                        </div>

                        <!-- SEMESTRE -->
                        <div class="col-md-6">

                            <label for="semestre" class="form-label">
                                Semestre / Número de matrículas
                            </label>

                            <select class="form-select" id="semestre" name="semestre">

                                <option value="">Todos los semestres</option>

                                @for ($i = 1; $i <= 10; $i++)

                                    <option value="{{ $i }}"
                                        {{ $semestre == $i ? 'selected' : '' }}>
                                        {{ $i }}° semestre ({{ $i }} matrículas)
                                    </option>

                                @endfor

                                <option value="0"
                                    {{ $semestre === '0' ? 'selected' : '' }}>
                                    Sin matrículas registradas
                                </option>

                            </select>

                        </div>

                        <!-- TIPO DE SOLICITUD -->
                        <div class="col-md-6">

                            <label for="tipo_solicitud" class="form-label">
                                Tipo de solicitud
                            </label>

                           <select class="form-select" id="tipo_solicitud" name="tipo_solicitud">

    <option value="">Todos los tipos de solicitud</option>

    @foreach ($tiposSolicitud as $tipo)

        <option value="{{ $tipo }}"
            {{ $tipoSolicitud == $tipo ? 'selected' : '' }}>
            {{ $tipo }}
        </option>

    @endforeach

</select>
                        </div>

                        <!-- BOTONES -->
                        <div class="col-md-6">

                            <button type="submit" class="btn custom-btn w-100">
                                <i class="fa fa-search"></i>
                                Buscar estudiantes
                            </button>

                        </div>

                        <div class="col-md-6">

                            <a href="{{ route('search') }}"
                                class="btn btn-secondary w-100">
                                Limpiar filtros
                            </a>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        <!-- RESULTADOS -->
        @if(request()->hasAny(['documento', 'estado', 'semestre', 'tipo_solicitud']))

            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Resultados de búsqueda</h4>
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Estudiantes encontrados: <strong>{{ $students->count() }}</strong>
                    </p>

                    @if($students->count() > 0)

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>Documento</th>
                                        <th>Nombre completo</th>
                                        <th>Correo</th>
                                        <th>Estado</th>
                                        <th>Semestre</th>
                                        <th>Matrículas</th>
                                        <th>Acciones</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($students as $student)

                                        <tr>

                                            <td>
                                                {{ $student->documento }}
                                            </td>

                                            <td>
                                                {{ $student->nombre }}
                                                {{ $student->primer_apellido }}
                                                {{ $student->segundo_apellido }}
                                            </td>

                                            <td>
                                                {{ $student->user->email ?? 'No registrado' }}
                                            </td>

                                            <td>

                                                @if($student->estado == 'Activo')
                                                    <span class="badge bg-success">Activo</span>
                                                @elseif($student->estado == 'Inactivo')
                                                    <span class="badge bg-secondary">Inactivo</span>
                                                @else
                                                    <span class="badge bg-light text-dark">
                                                        {{ $student->estado ?? 'Sin estado' }}
                                                    </span>
                                                @endif

                                            </td>

                                            <td>
                                                @if($student->matriculas !== null && $student->matriculas > 0)
                                                    {{ $student->matriculas }}°
                                                @else
                                                    Sin registro
                                                @endif
                                            </td>

                                            <td>
                                                {{ $student->matriculas ?? 'Sin registro' }}
                                            </td>

                                            <td>
                                                <a href="{{ route('summary', $student->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                    Ver resumen
                                                </a>
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="alert alert-light mb-0">
                            No se encontraron estudiantes con los criterios ingresados.
                        </div>

                    @endif

                </div>

            </div>

        @endif

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
