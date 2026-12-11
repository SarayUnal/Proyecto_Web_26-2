
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Prácticas Empresariales</title>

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

        <!-- Título y botones -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h1 class="page-title">Prácticas Empresariales</h1>

                <p class="subtitle">
                    Consulta y seguimiento de las prácticas empresariales de los estudiantes.
                </p>
            </div>

            <div class="index-page-actions">

                @if (auth()->user()->role->nombre === 'Dirección')
                    <a href="{{ route('practice.create') }}"
                       class="btn index-action index-action--register">
                        <i class="fa fa-plus"></i>
                        Registrar práctica
                    </a>
                @endif

                <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                    <i class="fa fa-home"></i>
                    Volver al inicio
                </a>

            </div>

        </div>

        <!-- Mensajes -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabla de prácticas -->
        <div class="card student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Prácticas registradas</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle">

                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>Empresa</th>
                                <th>Profesor asesor</th>
                                <th>Período</th>
                                <th>Jefe inmediato</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($practices as $practice)

                                <tr>

                                    <!-- Estudiante -->
                                    <td>
                                        @if ($practice->student)
                                            {{ $practice->student->nombre }}
                                            {{ $practice->student->primer_apellido }}
                                            {{ $practice->student->segundo_apellido }}
                                        @else
                                            Sin estudiante asignado
                                        @endif
                                    </td>

                                    <!-- Empresa -->
                                    <td>
                                        {{ $practice->empresa }}
                                    </td>

                                    <!-- Profesor asesor -->
                                    <td>
                                        @if ($practice->teacher)
                                            {{ $practice->teacher->first_name }}
                                            {{ $practice->teacher->second_name }}
                                            {{ $practice->teacher->last_name }}
                                        @else
                                            Sin profesor asignado
                                        @endif
                                    </td>

                                    <!-- Período -->
                                    <td>
                                        {{ $practice->periodo }}
                                    </td>

                                    <!-- Jefe inmediato -->
                                    <td>
                                        {{ $practice->jefe_inmediato ?? 'No registrado' }}
                                    </td>

                                    <!-- Acciones -->
                                    <td>

                                        <a href="{{ route('practice.show', $practice->id) }}"
                                           class="btn btn-info btn-sm text-white">
                                            Ver
                                        </a>

                                        @if (auth()->user()->role->nombre === 'Dirección')

                                            <form action="{{ route('practice.destroy', $practice->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('¿Está seguro de que desea eliminar esta práctica?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Eliminar
                                                </button>

                                            </form>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No hay prácticas registradas.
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
