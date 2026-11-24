
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE - Consultar estudiantes</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <main class="container py-4 interaction-page search-page">

        <!-- Título -->
        <div class="mb-4">
            <h2 class="page-title">Consultar estudiantes</h2>

            <p class="subtitle">
                Busque un estudiante por número de documento o utilice los filtros disponibles.
            </p>
        </div>

        <!-- Buscador -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Buscar estudiante</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('search') }}" method="GET">

                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">

                            <label for="documento" class="form-label">
                                Número de documento
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="documento"
                                name="documento"
                                value="{{ request('documento') }}"
                                placeholder="Ingrese el documento">

                        </div>

                        <div class="col-md-2">

                            <button type="submit" class="btn btn-primary custom-btn w-100">
                                <i class="fa fa-search"></i>
                                Buscar
                            </button>

                        </div>

                        <div class="col-md-2">

                            <a href="{{ route('search') }}" class="btn btn-secondary w-100">
                                Limpiar
                            </a>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        <!-- Filtros -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Filtrar estudiantes</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('search') }}" method="GET">

                    <div class="row g-3">

                        <!-- Semestre -->
                        <div class="col-md-4">

                            <label for="semestre" class="form-label">
                                Semestre
                            </label>

                            <select class="form-select" id="semestre" name="semestre">

                                <option value="">Todos los semestres</option>

                                @for ($i = 1; $i <= 10; $i++)

                                    <option value="{{ $i }}"
                                        {{ request('semestre') == $i ? 'selected' : '' }}>
                                        {{ $i }}° semestre
                                    </option>

                                @endfor

                            </select>

                        </div>

                        <!-- Estado -->
                        <div class="col-md-4">

                            <label for="estado" class="form-label">
                                Estado académico
                            </label>

                            <select class="form-select" id="estado" name="estado">

                                <option value="">Todos los estados</option>

                                @foreach (['activo', 'inactivo', 'egresado', 'graduado', 'cancelado'] as $estado)

                                    <option value="{{ $estado }}"
                                        {{ request('estado') == $estado ? 'selected' : '' }}>
                                        {{ ucfirst($estado) }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- Botón filtrar -->
                        <div class="col-md-4 d-flex align-items-end">

                            <button type="submit" class="btn custom-btn custom-btn-success w-100">
                                <i class="fa fa-filter"></i>
                                Aplicar filtros
                            </button>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        <!-- Resultados -->
        @if(request()->hasAny(['documento', 'semestre', 'estado']))

            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Resultados de búsqueda</h4>
                </div>

                <div class="card-body">

                    @if($students->count() > 0)

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>Documento</th>
                                        <th>Nombre completo</th>
                                        <th>Correo</th>
                                        <th>Estado</th>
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
                                                {{ $student->correo }}
                                            </td>

                                            <td>
                                                {{ ucfirst($student->estado ?? 'Sin estado') }}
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

                        <p class="text-muted mb-0">
                            No se encontraron estudiantes con los criterios ingresados.
                        </p>

                    @endif

                </div>

            </div>

        @endif

    </main>

    @include('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```
