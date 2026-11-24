<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Solicitudes Comité Asesor</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <!-- Título -->
        <div class="mb-4">
            <h1 class="page-title">Solicitudes Comité Asesor</h1>

            <p class="subtitle">
                Registro, consulta y seguimiento de las solicitudes realizadas ante el Comité Asesor
                o el Consejo de Facultad.
            </p>
        </div>

        <!-- Mensaje de éxito -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Botón para registrar -->
        <div class="d-flex justify-content-end mb-4">
            <div class="d-flex flex-column align-items-end gap-2">
                <a href="{{ route('requests.create') }}" class="btn btn-success custom-btn custom-btn-success">
                    + Registrar solicitud
                </a>

                <a href="{{ route('inicio') }}" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="fas fa-home me-2"></i>
                    Volver al inicio
                </a>
            </div>
        </div>

        <!-- Listado de solicitudes -->
        <div class="card student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Solicitudes registradas</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Estudiante</th>
                                <th>Tipo de solicitud</th>
                                <th>Descripción</th>
                                <th>Decisión</th>
                                <th>Referencia a actas</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($requests as $requestItem)

                                <tr>
                                    <td>{{ $requestItem->id }}</td>

                                    <td>
                                        @if ($requestItem->student)
                                            {{ $requestItem->student->nombre }}
                                            {{ $requestItem->student->primer_apellido }}
                                            {{ $requestItem->student->segundo_apellido }}
                                        @else
                                            Sin estudiante
                                        @endif
                                    </td>

                                    <td>{{ $requestItem->tipo }}</td>

                                    <td>
                                        {{ Str::limit($requestItem->descripcion, 60) }}
                                    </td>

                                    <td>
                                        {{ $requestItem->decision ?? 'Pendiente' }}
                                    </td>

                                    <td>
                                        {{ $requestItem->acta ?? 'Sin referencia' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <!-- Editar -->
                                            <a href="{{ route('requests.edit', $requestItem->id) }}"
                                                class="btn btn-sm btn-warning">
                                                Editar
                                            </a>

                                            <!-- Eliminar -->
                                            <form action="{{ route('requests.destroy', $requestItem->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Está seguro de eliminar esta solicitud?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        No hay solicitudes registradas.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>

</html>
