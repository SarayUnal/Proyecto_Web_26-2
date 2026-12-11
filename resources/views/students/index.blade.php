
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Información de estudiantes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        @php
            $rolUsuario = auth()->user()->id_rol;
            $rolDireccion = \App\Models\Role::where('nombre', 'Dirección')->first();
            $esDireccion = $rolDireccion && $rolUsuario == $rolDireccion->id;
        @endphp

        <!-- Título -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">

            <div>
                <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                    {{ $esDireccion ? 'Información de estudiantes' : 'Mi información estudiantil' }}
                </h1>

                <p class="text-secondary mb-0">
                    {{ $esDireccion
                        ? 'Consulta la información personal, institucional y de admisión de los estudiantes.'
                        : 'Consulta tu información personal, institucional y de admisión. Si encuentras algún error, puedes solicitar su corrección mediante el botón Modificar.'
                    }}
                </p>
            </div>

            <div class="index-page-actions">

                @if ($esDireccion)
                    <a href="{{ route('students.create') }}"
                       class="btn index-action index-action--register">
                        <i class="fa fa-plus"></i>
                        Registrar estudiante
                    </a>
                @endif

                <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                    <i class="fa fa-home"></i>
                    Volver al inicio
                </a>

            </div>
        </div>

        <!-- Mensaje de confirmación -->

{{-- MENSAJES DE IMPORTACIÓN --}}

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error:</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('import_resumen'))
    <div class="alert alert-success shadow-sm" role="alert">
        <h5 class="fw-bold mb-3">Resultado de la importación</h5>

        <p class="mb-1">
            <strong>Estudiantes creados:</strong>
            {{ session('import_resumen.creados') }}
        </p>

        <p class="mb-1">
            <strong>Estudiantes actualizados:</strong>
            {{ session('import_resumen.actualizados') }}
        </p>

        <p class="mb-1">
            <strong>Registros rechazados:</strong>
            {{ session('import_resumen.rechazados') }}
        </p>
    </div>
@endif

@if (session('import_errores'))
    <div class="alert alert-warning shadow-sm">
        <h5 class="fw-bold">Detalles de los registros rechazados</h5>

        <ul class="mb-0">
            @foreach (session('import_errores') as $error)
                <li>
                    @if(is_array($error))
                        {{ json_encode($error, JSON_UNESCAPED_UNICODE) }}
                    @else
                        {{ $error }}
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif


        <!-- Listado de estudiantes -->
        @forelse ($students as $student)

            <article class="card border-0 shadow-sm mb-4">

                <!-- Identificación -->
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
                                                <th scope="row" class="w-50">Documento / cédula</th>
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
                                                <th>Acceso</th>
                                                <th>Subacceso</th>
                                                <th>Tipo de colegio</th>
                                                <th>Año de terminación del colegio</th>
                                                <th>Perfil de ingreso</th>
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

                    <!-- BOTÓN MODIFICAR -->
                    <div class="d-flex justify-content-end mt-3">

                        <a href="{{ route('students.edit', $student->id) }}"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i>
                            Modificar
                        </a>

                    </div>

                </div>
            </article>

        @empty

            <!-- No hay registros -->
            <div class="card border-0 shadow-sm">

                <div class="card-body text-center py-5">

                    <h2 class="h5 fw-bold" style="color: #781d2b;">

                        @if ($esDireccion)
                            No hay estudiantes registrados
                        @else
                            No se encontró tu perfil estudiantil
                        @endif

                    </h2>

                    <p class="text-secondary">

                        @if ($esDireccion)
                            Todavía no hay estudiantes para mostrar.
                        @else
                            Tu usuario no tiene un registro de estudiante asociado. Comunícate con Dirección para verificar tu información.
                        @endif

                    </p>

                </div>
            </div>

        @endforelse

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
