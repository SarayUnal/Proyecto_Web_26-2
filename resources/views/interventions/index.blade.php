
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Intervenciones</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <div class="mb-4">
            <h1 class="page-title">Intervenciones</h1>
            <p class="subtitle">
                Consulta y gestión de las intervenciones realizadas a los estudiantes.
            </p>
        </div>

        <!-- Registrar intervención -->
        <div class="d-flex justify-content-end mb-4">
            <div class="d-flex flex-column align-items-end gap-2">
                <a href="{{ route('interventions.create') }}"
                    class="btn btn-success custom-btn custom-btn-success">
                    Registrar intervención
                </a>

                <a href="{{ route('inicio') }}" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="fas fa-home me-2"></i>
                    Volver al inicio
                </a>
            </div>
        </div>

        <!-- Mensajes -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Listado de intervenciones</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Estudiante</th>
                                <th>Profesor</th>
                                <th>Observaciones del profesor</th>
                                <th>Observaciones del estudiante</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($interventions as $intervention)

                                <tr>

                                    <!-- Fecha -->
                                    <td>
                                        {{ $intervention->fecha }}
                                    </td>

                                    <!-- Estudiante -->
                                    <td>
                                        @if($intervention->student)
                                            {{ $intervention->student->nombre }}
                                            {{ $intervention->student->primer_apellido }}
                                            {{ $intervention->student->segundo_apellido }}
                                        @else
                                            Estudiante no asignado
                                        @endif
                                    </td>

                                    <!-- Profesor -->
                                    <td>
                                        @if($intervention->teacher)
                                            {{ $intervention->teacher->first_name }}
                                            {{ $intervention->teacher->last_name }}
                                            {{ $intervention->teacher->second_name }}
                                        @else
                                            Profesor no asignado
                                        @endif
                                    </td>

                                    <!-- Observaciones del profesor -->
                                    <td>
                                        {{ $intervention->observacion_profesor ?: 'Sin observaciones' }}
                                    </td>

                                    <!-- Observaciones del estudiante -->
                                    <td>
                                        {{ $intervention->observacion_estudiante ?: 'Sin observaciones' }}
                                    </td>

                                    <!-- Acciones -->
                                    <td>
                                        <div class="d-flex gap-2">


                                            <a href="{{ route('interventions.edit', $intervention->id) }}"
                                                class="btn btn-primary btn-sm">
                                                Editar
                                            </a>

                                            <form
                                                action="{{ route('interventions.destroy', $intervention->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Está seguro de eliminar esta intervención?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No hay intervenciones registradas.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
