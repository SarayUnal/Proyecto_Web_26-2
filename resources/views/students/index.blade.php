
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Información de estudiantes</title>

    <!-- Bootstrap y estilos del proyecto -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Título y botón de registro -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">

            <div>
                <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                    Información de estudiantes
                </h1>

                <p class="text-secondary mb-0">
                    Consulta toda la información personal, institucional y de admisión.
                </p>
            </div>

            <div class="d-flex flex-column align-items-end gap-2">
                <a href="{{ route('students.create') }}" class="btn text-white"
                   style="background-color: #781d2b; border-color: #781d2b;">
                    Registrar estudiante
                </a>

                <a href="{{ route('home') }}" class="btn btn-outline-danger rounded-pill px-4">
                    <i class="fas fa-home me-2"></i>
                    Volver al inicio
                </a>
            </div>

        </div>

        <!-- Mensaje de confirmación -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Cerrar">
                </button>

            </div>
        @endif

        <!-- Mostrar los estudiantes registrados -->
        @forelse ($students as $student)

            <article class="card border-0 shadow-sm mb-4">

                <!-- Identificación del estudiante -->
                <div class="card-header text-white py-3" style="background-color: #50121c;">

                    <h2 class="h5 fw-bold mb-0">
                        Información del estudiante #{{ $student->id }}
                    </h2>

                </div>

                <div class="card-body p-3 p-lg-4">

                    <div class="row g-4">

                        <!-- INFORMACIÓN PERSONAL -->
                        <div class="col-12 col-xl-6">

                            <section class="card h-100">

                                <div class="card-header fw-bold text-white"
                                     style="background-color: #781d2b;">
                                    Información personal
                                </div>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-striped align-middle mb-0">

                                        <tbody>

                                            <tr>
                                                <th scope="row" class="w-50">Usuario asociado</th>
                                                <td>{{ $student->id_usuario }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Documento / cédula</th>
                                                <td>{{ $student->documento }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Nombre legal</th>
                                                <td>{{ $student->nombre }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Primer apellido</th>
                                                <td>{{ $student->primer_apellido }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Segundo apellido</th>
                                                <td>{{ $student->segundo_apellido ?? 'No registrado' }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Fecha de nacimiento</th>
                                                <td>
                                                    @if ($student->fecha_nacimiento)
                                                        {{ \Carbon\Carbon::parse($student->fecha_nacimiento)->format('d/m/Y') }}
                                                    @else
                                                        No registrada
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Edad</th>
                                                <td>
                                                    @if ($student->fecha_nacimiento)
                                                        {{ \Carbon\Carbon::parse($student->fecha_nacimiento)->age }} años
                                                    @else
                                                        No registrada
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Sexo legal</th>
                                                <td>{{ $student->sexo ?? 'No registrado' }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Género</th>
                                                <td>{{ $student->genero ?? 'No registrado' }}</td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>
                            </section>
                        </div>

                        <!-- INFORMACIÓN INSTITUCIONAL -->
                        <div class="col-12 col-xl-6">

                            <section class="card h-100">

                                <div class="card-header fw-bold text-white bg-dark">
                                    Información institucional
                                </div>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-striped align-middle mb-0">

                                        <tbody>

                                            <tr>
                                                <th scope="row" class="w-50">Login</th>
                                                <td>{{ $student->user->login ?? 'No registrado' }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Correo</th>
                                                <td>{{ $student->user->email ?? 'No registrado' }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Estado</th>
                                                <td>
                                                    @if ($student->estado == 'Activo')
                                                        <span class="badge bg-success">Activo</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactivo</span>
                                                    @endif
                                                </td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Estrato</th>
                                                <td>{{ $student->estrato ?? 'No registrado' }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">PBM</th>
                                                <td>{{ $student->PBM ?? 'No registrado' }}</td>
                                            </tr>

                                            <tr>
                                                <th scope="row">Cantidad de matrículas</th>
                                                <td>{{ $student->matriculas ?? 'No registrada' }}</td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>
                            </section>
                        </div>

                        <!-- INFORMACIÓN DE ADMISIÓN -->
                        <div class="col-12">

                            <section class="card">

                                <div class="card-header fw-bold text-white"
                                     style="background-color: #781d2b;">
                                    Información de admisión
                                </div>

                                <div class="table-responsive">

                                    <table class="table table-bordered table-striped align-middle mb-0">

                                        <thead class="table-light">

                                            <tr>
                                                <th scope="col">Acceso</th>
                                                <th scope="col">Subacceso</th>
                                                <th scope="col">Tipo de colegio</th>
                                                <th scope="col">Año de terminación del colegio</th>
                                                <th scope="col">Perfil de ingreso</th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            <tr>

                                                <td>{{ $student->acceso ?? 'No registrado' }}</td>

                                                <td>{{ $student->subacceso ?? 'No registrado' }}</td>

                                                <td>
                                                    @if ($student->tipo_colegio == 'OFI')
                                                        OFI (Oficial)
                                                    @elseif ($student->tipo_colegio == 'PRV')
                                                        PRV (Privado)
                                                    @else
                                                        {{ $student->tipo_colegio ?? 'No registrado' }}
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $student->ano_terminacion_colegio ?? 'No registrado' }}
                                                </td>

                                                <td>
                                                    <a href="{{ route('admission.index') }}"
                                                       class="btn btn-primary btn-sm">
                                                        Consultar perfil
                                                    </a>
                                                </td>

                                            </tr>

                                        </tbody>

                                    </table>

                                </div>
                            </section>
                        </div>

                    </div>

                    <!-- Botón para modificar -->
                    <div class="d-flex justify-content-end mt-3">

                        <a href="{{ route('students.edit', $student->id) }}"
                           class="btn btn-outline-dark">
                            Modificar
                        </a>

                    </div>

                </div>
            </article>

        @empty

            <!-- Mensaje cuando no hay estudiantes -->
            <div class="card border-0 shadow-sm">

                <div class="card-body text-center py-5">

                    <h2 class="h5 fw-bold" style="color: #781d2b;">
                        No hay estudiantes registrados
                    </h2>

                    <p class="text-secondary">
                        Todavía no hay estudiantes para mostrar.
                    </p>

                    <a href="{{ route('students.create') }}" class="btn text-white"
                       style="background-color: #781d2b; border-color: #781d2b;">
                        Registrar estudiante
                    </a>

                </div>
            </div>

        @endforelse

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
