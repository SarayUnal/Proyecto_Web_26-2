
<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Configuración básica -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Perfiles de ingreso</title>

    <!-- Estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Encabezado -->
        <div class="bg-white rounded shadow-sm p-4 mb-4"
            style="border-left: 8px solid #781d2b;">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                        Perfiles de ingreso
                    </h1>

                    <p class="text-secondary mb-0">
                        Consulta y administra la información académica y complementaria de los estudiantes.
                    </p>
                </div>

                <!-- Registrar perfil -->
                <div class="d-flex flex-column align-items-end gap-2">
                    <a href="{{ route('admission.create') }}"
                        class="btn text-white"
                        style="background-color: #781d2b;">

                        <i class="fa fa-plus"></i>
                        Registrar perfil

                    </a>

                    <a href="{{ route('inicio') }}" class="btn btn-outline-danger rounded-pill px-4">
                        <i class="fas fa-home me-2"></i>
                        Volver al inicio
                    </a>
                </div>

            </div>
        </div>

        <!-- Tabla de perfiles -->
        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3"
                style="background-color: #50121c;">

                <h2 class="h5 fw-bold mb-0">
                    Información de los perfiles de ingreso
                </h2>

            </div>

            <div class="card-body p-4">

                <!-- Mensaje de confirmación -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">

                        {{ session('success') }}

                        <button type="button" class="btn-close"
                            data-bs-dismiss="alert" aria-label="Cerrar">
                        </button>

                    </div>
                @endif

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <!-- Encabezados -->
                        <thead class="table-light">

                            <tr>
                                <th>ID</th>
                                <th>Estudiante</th>
                                <th>Institución educativa</th>
                                <th>Puntaje Saber 11</th>
                                <th>Puntaje de admisión</th>
                                <th>Puesto de admisión</th>
                                <th>Ciudad de procedencia</th>
                                <th>Acciones</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($admission as $profile)

                                <tr>

                                    <!-- ID -->
                                    <td>{{ $profile->id }}</td>

                                    <!-- Nombre del estudiante -->
                                    <td>
                                        {{ $profile->student->nombre ?? '' }}
                                        {{ $profile->student->primer_apellido ?? '' }}
                                        {{ $profile->student->segundo_apellido ?? '' }}
                                    </td>

                                    <!-- Información académica -->
                                    <td>{{ $profile->school ?? 'No registrado' }}</td>

                                    <td>{{ $profile->saber11_score ?? 'No registrado' }}</td>

                                    <td>{{ $profile->admission_score ?? 'Pendiente' }}</td>

                                    <td>{{ $profile->admission_rank ?? 'Pendiente' }}</td>

                                    <!-- Ciudad -->
                                    <td>{{ $profile->origin_city ?? 'Pendiente' }}</td>

                                    <!-- Acciones -->
                                    <td>

                                        <div class="d-flex flex-wrap gap-2">

                                            <!-- Modificar perfil -->
                                            <a href="{{ route('admission.edit', $profile->id) }}"
                                                class="btn btn-warning btn-sm">

                                                <i class="fa fa-edit"></i>
                                                Modificar

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <!-- Mensaje cuando no hay perfiles -->
                                <tr>
                                    <td colspan="8" class="text-center text-secondary py-4">
                                        No hay perfiles de ingreso registrados.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
