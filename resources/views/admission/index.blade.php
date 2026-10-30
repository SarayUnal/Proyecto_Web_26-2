
<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Configuración básica de la página -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGE | Perfiles de ingreso</title>

    <!-- Estilos de Bootstrap y estilos propios del proyecto -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light text-dark">

    <!-- Incluye el encabezado que comparten las páginas -->
    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Encabezado de la página -->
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

                <!-- Enlace para abrir el formulario de registro -->
                <a href="{{ route('admission.create') }}"
                   class="btn text-white"
                   style="background-color: #781d2b;">
                    <i class="fa fa-plus"></i> Registrar perfil
                </a>

            </div>
        </div>

        <!-- Tabla que muestra los perfiles registrados -->
        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3"
                 style="background-color: #50121c;">

                <h2 class="h5 fw-bold mb-0">
                    Información de los perfiles de ingreso
                </h2>

            </div>

            <div class="card-body p-4">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <!-- Nombres de las columnas -->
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

                            <!-- Recorre todos los perfiles que envía el controlador -->
                            @forelse ($admission as $profile)

                                <tr>
                                    <!-- Muestra el identificador del perfil -->
                                    <td>{{ $profile->id }}</td>

                                    <!-- Muestra el nombre completo del estudiante -->
                                    <td>
                                        {{ $profile->student->nombre ?? '' }}
                                        {{ $profile->student->primer_apellido ?? '' }}
                                        {{ $profile->student->segundo_apellido ?? '' }}
                                    </td>

                                    <!-- Muestra los datos académicos -->
                                    <td>{{ $profile->school }}</td>
                                    <td>{{ $profile->saber11_score }}</td>
                                    <td>{{ $profile->admission_score }}</td>
                                    <td>{{ $profile->admission_rank }}</td>

                                    <!-- Muestra la ciudad de procedencia -->
                                    <td>{{ $profile->origin_city }}</td>

                                    <!-- Botones para modificar o eliminar -->
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">

                                            <!-- Abre el formulario de edición de este perfil -->
                                            <a href="{{ route('admission.edit', $profile->id) }}"
                                               class="btn btn-warning btn-sm">
                                                Modificar
                                            </a>

                                            <!-- Formulario para eliminar el perfil -->
                                            <form action="{{ route('admission.destroy', $profile->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Está seguro de eliminar este perfil?')">

                                                <!-- Protección de Laravel contra solicitudes no autorizadas -->
                                                @csrf

                                                <!-- Indica que el formulario realizará una eliminación -->
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <!-- Si no hay perfiles, muestra este mensaje -->
                            @empty

                                <tr>
                                    <td colspan="8" class="text-center text-secondary py-4">
                                        No hay perfiles de ingreso registrados.
                                    </td>
                                </tr>

                            <!-- Termina el recorrido -->
                            @endforelse

                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </main>

    <!-- Incluye el pie de página -->
    @include('partials.footer')

    <!-- Script necesario para algunos componentes de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
