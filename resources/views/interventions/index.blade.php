
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Tutorías e Intervenciones</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <div class="mb-4">
            <h1 class="page-title">Tutorías e Intervenciones</h1>
            <p class="subtitle">
                Consulta y realiza seguimiento a las tutorías e intervenciones de los estudiantes.
            </p>
        </div>

        <!-- Botones superiores -->
        <div class="index-page-actions mb-4">

                @if (in_array(auth()->user()->role->nombre, ['Profesor', 'Dirección']))
                    <a href="{{ route('interventions.create') }}"
                       class="btn index-action index-action--register">
                        <i class="fa fa-plus"></i>
                        Registrar tutoría
                    </a>
                @endif

                <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                    <i class="fa fa-home"></i>
                    Volver al inicio
                </a>

        </div>

        <!-- Mensajes -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Listado de tutorías e intervenciones</h4>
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

                                @if (auth()->user()->role->nombre === 'Estudiante')
                                    <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($interventions as $intervention)

                                <tr>

                                    <!-- Fecha -->
                                    <td>
                                        {{ \Carbon\Carbon::parse($intervention->fecha)->format('d/m/Y') }}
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
                                            {{ $intervention->teacher->second_name }}
                                            {{ $intervention->teacher->last_name }}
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
                                        {{ $intervention->observacion_estudiante ?: 'Pendiente' }}
                                    </td>

                                    <!-- Acciones del estudiante -->
                                    @if (auth()->user()->role->nombre === 'Estudiante')
                                        <td>
                                            <a href="{{ route('interventions.edit', $intervention->id) }}"
                                               class="btn btn-primary btn-sm">
                                                Agregar observaciones
                                            </a>
                                        </td>
                                    @endif

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="{{ auth()->user()->role->nombre === 'Estudiante' ? 6 : 5 }}"
                                        class="text-center py-4">
                                        No hay tutorías o intervenciones registradas.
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
