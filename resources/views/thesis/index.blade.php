
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIGE | Trabajo de Grado</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    @php
        $rol = auth()->user()->role->nombre ?? '';

        $esDireccion = $rol === 'Dirección';
        $esEstudiante = $rol === 'Estudiante';
        $esProfesor = $rol === 'Profesor';
    @endphp

    <div class="container py-5 interaction-page">

        <h1 class="page-title">Trabajo de Grado</h1>

        <p class="subtitle">
            Consulta y seguimiento de la información relacionada con los trabajos de grado de los estudiantes.
        </p>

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

        <!-- Botones superiores -->
        <div class="index-page-actions mb-4">

                @if($esDireccion)
                    <a href="{{ route('thesis.create') }}"
                        class="btn index-action index-action--register">
                        <i class="fa fa-plus"></i>
                        Registrar trabajo de grado
                    </a>
                @endif

                <a href="{{ route('inicio') }}"
                    class="btn index-action index-action--home">
                    <i class="fa fa-home"></i>
                    Volver al inicio
                </a>

        </div>

        <!-- Listado -->
        <div class="card student-card">

            <div class="card-header student-card-header">
                <h5 class="mb-0">Trabajos de grado registrados</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>Modalidad</th>
                                <th>Título</th>
                                <th>Director</th>
                                <th>Codirector</th>
                                <th>Estado</th>
                                <th>Periodo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($theses as $thesis)

                                <tr>

                                    <!-- Estudiante -->
                                    <td>
                                        @if($thesis->student)

                                            {{ $thesis->student->nombre }}
                                            {{ $thesis->student->primer_apellido }}
                                            {{ $thesis->student->segundo_apellido }}

                                        @else
                                            Estudiante no asignado
                                        @endif
                                    </td>

                                    <!-- Modalidad -->
                                    <td>
                                        {{ $thesis->modalidad
                                            ? ucfirst(str_replace('_', ' ', $thesis->modalidad))
                                            : 'Sin modalidad' }}
                                    </td>

                                    <!-- Título -->
                                    <td>
                                        {{ $thesis->titulo ?? 'Sin título registrado' }}
                                    </td>

                                    <!-- Director -->
                                    <td>
                                        @if($thesis->director)

                                            {{ $thesis->director->first_name }}
                                            {{ $thesis->director->last_name }}
                                            {{ $thesis->director->second_name }}

                                        @else
                                            Sin director asignado
                                        @endif
                                    </td>

                                    <!-- Codirector -->
                                    <td>
                                        @if($thesis->coDirector)

                                            {{ $thesis->coDirector->first_name }}
                                            {{ $thesis->coDirector->last_name }}
                                            {{ $thesis->coDirector->second_name }}

                                        @else
                                            Sin codirector
                                        @endif
                                    </td>

                                    <!-- Estado -->
                                    <td>
                                        {{ $thesis->estado
                                            ? ucfirst(str_replace('_', ' ', $thesis->estado))
                                            : 'Sin estado' }}
                                    </td>

                                    <!-- Periodo -->
                                    <td>
                                        {{ $thesis->periodo ?? 'Sin periodo' }}
                                    </td>

                                    <!-- Acciones -->
                                    <td>
                                        <div class="d-flex gap-2">

                                            <!-- Consultar -->
                                            <a href="{{ route('thesis.show', $thesis->id) }}"
                                                class="btn btn-sm btn-info">
                                                Ver
                                            </a>

                                            <!-- Editar -->
                                            @if($esDireccion || $esEstudiante || $esProfesor)

                                                <a href="{{ route('thesis.edit', $thesis->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Editar
                                                </a>

                                            @endif

                                            <!-- Eliminar: solo Dirección -->
                                            @if($esDireccion)

                                                <form
                                                    action="{{ route('thesis.destroy', $thesis->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('¿Está seguro de eliminar este trabajo de grado?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Eliminar
                                                    </button>

                                                </form>

                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center">
                                        No hay trabajos de grado registrados.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
