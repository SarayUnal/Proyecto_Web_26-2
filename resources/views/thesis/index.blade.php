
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
            Consulta y seguimiento de la información relacionada con los trabajos de grado de los estudiantes.
        </p>

        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('thesis.create') }}" class="btn btn-primary">
                Registrar trabajo de grado
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Trabajos de grado registrados</h5>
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
                                <th>Estado</th>
                                <th>Periodo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($theses as $thesis)

                                <tr>
                                    <td>
                                        {{ $thesis->student->nombre ?? '' }}
                                        {{ $thesis->student->apellidos ?? '' }}
                                    </td>

                                    <td>
                                        {{ str_replace('_', ' ', $thesis->modalidad) }}
                                    </td>

                                    <td>
                                        {{ $thesis->titulo ?? 'Sin título registrado' }}
                                    </td>

                                    <td>
                                        {{ $thesis->director->first_name ?? '' }}
                                        {{ $thesis->director->last_name ?? '' }}
                                    </td>

                                    <td>
                                        {{ $thesis->estado ?? 'Sin estado' }}
                                    </td>

                                    <td>
                                        {{ $thesis->periodo ?? 'Sin periodo' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                         

                                            <a href="{{ route('thesis.edit', $thesis->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Editar
                                            </a>

                                            <form action="{{ route('thesis.destroy', $thesis->id) }}"
                                                  method="POST">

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
                                    <td colspan="7" class="text-center">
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
