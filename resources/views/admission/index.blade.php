
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGE | Perfil de Ingreso y Egreso</title>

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
        $rol = auth()->user()->role->nombre ?? '';
        $esDireccion = $rol === 'Dirección';
        $esEstudiante = $rol === 'Estudiante';
        $esProfesor = $rol === 'Profesor';

        $puedeVerDatosCompletos = $esDireccion || $esEstudiante;
    @endphp

    <main class="container-fluid px-3 px-lg-5 py-4">

        <div class="bg-white rounded shadow-sm p-4 mb-4"
            style="border-left: 8px solid #781d2b;">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                        Perfil de Ingreso y Egreso
                    </h1>

                    <p class="text-secondary mb-0">
                        Consulta y administra la información académica y complementaria de los estudiantes.
                    </p>
                </div>

                <div class="index-page-actions">

                    @if ($esDireccion || $esEstudiante)
                        <a href="{{ route('admission.create') }}"
                            class="btn index-action index-action--register">
                            <i class="fa fa-plus"></i>
                            Registrar perfil
                        </a>
                    @endif

                    <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                        <i class="fa fa-home"></i>
                        Volver al inicio
                    </a>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3"
                style="background-color: #50121c;">

                <h2 class="h5 fw-bold mb-0">
                    Información de los perfiles de ingreso y egreso
                </h2>

            </div>

            <div class="card-body p-4">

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

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>

                            <tr class="text-center text-white">
                                <th colspan="3" class="text-white" style="background-color: #50121c;">
                                    Información del estudiante
                                </th>

                                <th colspan="4" class="text-white" style="background-color: #781d2b;">
                                    a. Académico
                                </th>

                                @if ($puedeVerDatosCompletos)
                                    <th colspan="9" class="text-white" style="background-color: #50121c;">
                                        b. Psico-social
                                    </th>

                                    <th colspan="2" class="text-white" style="background-color: #781d2b;">
                                        c. Pruebas Saber PRO
                                    </th>
                                @endif

                                <th rowspan="2" style="background-color: #343a40;">
                                    Acciones
                                </th>
                            </tr>

                            <tr class="table-light">

                                <th>ID</th>
                                <th>Documento</th>
                                <th>Nombre completo</th>

                                <!-- a. Académico -->
                                <th>Nombre del colegio</th>
                                <th>Puntaje Saber 11</th>
                                <th>Puntaje total examen de admisión</th>
                                <th>Puesto en examen de admisión</th>

                                @if ($puedeVerDatosCompletos)

                                    <!-- b. Psico-social -->
                                    <th>Ciudad de origen</th>
                                    <th>Departamento de origen</th>
                                    <th>Resultados pruebas OSO</th>
                                    <th>Resultados salud mental</th>
                                    <th>Resultados salud física</th>
                                    <th>Discapacidad</th>
                                    <th>Patologías / enfermedades de base</th>
                                    <th>Fecha del registro de patologías</th>
                                    <th>Hobby formal</th>

                                    <!-- c. Pruebas Saber PRO -->
                                    <th>Fecha de presentación</th>
                                    <th>Resultados</th>

                                @endif

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($admission as $profile)

                                <tr>

                                    <!-- Información del estudiante -->
                                    <td>{{ $profile->id }}</td>

                                    <td>
                                        {{ $profile->student->documento ?? 'No registrado' }}
                                    </td>

                                    <td>
                                        {{ $profile->student->nombre ?? '' }}
                                        {{ $profile->student->primer_apellido ?? '' }}
                                        {{ $profile->student->segundo_apellido ?? '' }}
                                    </td>

                                    <!-- a. Académico -->
                                    <td>{{ $profile->school ?? 'No registrado' }}</td>

                                    <td>{{ $profile->saber11_score ?? 'No registrado' }}</td>

                                    <td>{{ $profile->admission_score ?? 'Pendiente' }}</td>

                                    <td>{{ $profile->admission_rank ?? 'Pendiente' }}</td>

                                    @if ($puedeVerDatosCompletos)

                                        <!-- b. Psico-social -->
                                        <td>{{ $profile->origin_city ?? 'Pendiente' }}</td>

                                        <td>{{ $profile->origin_department ?? 'Pendiente' }}</td>

                                        <td>{{ $profile->oso_results ?? 'No registrado' }}</td>

                                        <td>{{ $profile->mental_health ?? 'No registrado' }}</td>

                                        <td>{{ $profile->physical_health ?? 'No registrado' }}</td>

                                        <td>{{ $profile->disability ?? 'No registrado' }}</td>

                                        <td>{{ $profile->pathologies ?? 'No registrado' }}</td>

                                        <td>
                                            @if ($profile->pathologies_registration_date)
                                                {{ \Carbon\Carbon::parse($profile->pathologies_registration_date)->format('d/m/Y') }}
                                            @else
                                                No registrado
                                            @endif
                                        </td>

                                        <td>{{ $profile->formal_hobby ?? 'No registrado' }}</td>

                                        <!-- c. Pruebas Saber PRO -->
                                        <td>
                                            @if ($profile->saberpro_date)
                                                {{ \Carbon\Carbon::parse($profile->saberpro_date)->format('d/m/Y') }}
                                            @else
                                                No registrado
                                            @endif
                                        </td>

                                        <td>{{ $profile->saberpro_results ?? 'No registrado' }}</td>

                                    @endif

                                    <!-- Acciones -->
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">

                                            @if ($esDireccion || $esEstudiante)
                                                <a href="{{ route('admission.edit', $profile->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit"></i>
                                                    Modificar
                                                </a>
                                            @endif

                                            @if ($esProfesor)
                                                <span class="badge bg-secondary">
                                                    Solo consulta
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="{{ $puedeVerDatosCompletos ? 20 : 8 }}"
                                        class="text-center text-secondary py-4">
                                        No hay perfiles de ingreso y egreso registrados.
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
