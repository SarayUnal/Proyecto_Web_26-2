
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Profesores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Encabezado -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">

            <div>
                <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                    Profesores
                </h1>

                <p class="text-secondary mb-0">
                    Gestión de información de los profesores.
                </p>
            </div>

            <div class="d-flex flex-column align-items-end gap-2">
                <a href="{{ route('teachers.create') }}"
                   class="btn text-white"
                   style="background-color: #781d2b; border-color: #781d2b;">
                    Agregar profesor
                </a>

                <a href="{{ route('inicio') }}" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="fas fa-home me-2"></i>
                    Volver al inicio
                </a>
            </div>

        </div>

        <!-- Mensajes -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Cerrar">
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Cerrar">
                </button>
            </div>
        @endif

        <!-- Tabla de profesores -->
        <div class="table-responsive bg-white shadow-sm rounded">

            <table class="table table-hover table-striped align-middle mb-0">

                <thead style="background-color: #50121c; color: #fff;">

                    <tr>
                        <th scope="col" class="py-3 px-4 text-nowrap text-white">ID</th>
                        <th scope="col" class="py-3 px-4 text-nowrap text-white">Usuario</th>
                        <th scope="col" class="py-3 px-4 text-white">Nombre</th>
                        <th scope="col" class="py-3 px-4 text-white">Primer apellido</th>
                        <th scope="col" class="py-3 px-4 text-white">Segundo apellido</th>
                        <th scope="col" class="py-3 px-4 text-white">Correo electrónico</th>
                        <th scope="col" class="py-3 px-4 text-center text-nowrap text-white">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($teachers as $teacher)

                        <tr>

                            <td class="py-3 px-4">
                                {{ $teacher->id }}
                            </td>

                            <td class="py-3 px-4">
                                {{ $teacher->user->login ?? 'Sin usuario' }}
                            </td>

                            <td class="py-3 px-4">
                                {{ $teacher->first_name }}
                            </td>

                            <td class="py-3 px-4">
                                {{ $teacher->last_name }}
                            </td>

                            <td class="py-3 px-4">
                                {{ $teacher->second_name ?? '—' }}
                            </td>

                            <td class="py-3 px-4">
                                {{ $teacher->user->email ?? 'Sin correo' }}
                            </td>

                            <td class="py-3 px-4 text-center text-nowrap">

                                <a href="{{ route('teachers.edit', $teacher->id) }}"
                                   class="btn btn-sm btn-outline-dark me-1">
                                    Editar
                                </a>

                                <form action="{{ route('teachers.destroy', $teacher->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Está seguro de que desea eliminar este profesor?')">
                                        Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-dark py-5">
                                No hay profesores registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
