
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Profesores</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    @php
        $esProfesor = auth()->user()->role &&
                      auth()->user()->role->nombre == 'Profesor';
    @endphp

    <main class="container-fluid px-3 px-lg-5 py-4">

        @if ($esProfesor)

            <!-- Encabezado del perfil -->
            <div class="bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
                style="border-color: #781d2b !important;">

                <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                    <i class="fas fa-user-circle me-2"></i>
                    Mi perfil
                </h1>

                <p class="text-secondary mb-0">
                    Consulta tu información personal y los datos de tu cuenta en INTEGRA.
                </p>

            </div>

        @else

            <!-- Encabezado de gestión de profesores -->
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

                <div class="index-page-actions">

                    <a href="{{ route('teachers.create') }}"
                        class="btn index-action index-action--register">
                        <i class="fa fa-plus"></i>
                        Agregar profesor
                    </a>

                    <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                        <i class="fa fa-home"></i>
                        Volver al inicio
                    </a>

                </div>

            </div>

        @endif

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

        @if ($esProfesor)

            <!-- Perfil del profesor -->
            <div class="card border-0 shadow-sm rounded">

                <div class="card-header text-white py-3"
                    style="background-color: #50121c;">

                    <h5 class="mb-0">
                        Información personal
                    </h5>

                </div>

                <div class="card-body p-4">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Primer nombre</label>
                            <p class="form-control bg-light">
                                {{ $teacher->first_name }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Segundo nombre</label>
                            <p class="form-control bg-light">
                                {{ $teacher->second_name ?? 'No registrado' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Primer apellido</label>
                            <p class="form-control bg-light">
                                {{ $teacher->last_name }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Usuario</label>
                            <p class="form-control bg-light">
                                {{ $teacher->user->login ?? 'Sin usuario' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Correo electrónico</label>
                            <p class="form-control bg-light">
                                {{ $teacher->user->email ?? 'Sin correo' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Rol</label>
                            <p class="form-control bg-light">
                                Profesor
                            </p>
                        </div>

                    </div>

                    <div class="index-page-actions mt-4">
                        <a href="{{ route('inicio') }}"
                            class="btn index-action index-action--home">
                            <i class="fa fa-home"></i>
                            Volver al inicio
                        </a>
                    </div>

                </div>
            </div>

        @else

            <!-- Tabla de profesores para Dirección -->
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

        @endif

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
