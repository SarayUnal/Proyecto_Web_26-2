
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>INTEGRA | Sistema Integral de Gestión y Seguimiento Estudiantil</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Estilos originales -->
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">

    <style>
        .system-management {
            position: relative;
            width: min(100%, 380px);
            margin: 30px auto;
        }

        .system-management__toggle {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #eadfe2;
            border-radius: 14px;
            background: #fff;
            color: #34313a;
            text-align: left;
            text-transform: none;
            box-shadow: 0 6px 20px rgba(67, 24, 35, 0.08);
            transition: .2s ease;
        }

        .system-management__toggle:hover,
        .system-management.show .system-management__toggle {
            border-color: #c99da7;
            background: #fff;
            color: #781d2b;
            box-shadow: 0 9px 24px rgba(67, 24, 35, 0.12);
        }

        .system-management__icon {
            display: grid;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            place-items: center;
            border-radius: 12px;
            background: #f7e9ec;
            color: #781d2b;
            font-size: 18px;
        }

        .system-management__copy {
            display: grid;
            gap: 3px;
            flex: 1;
        }

        .system-management__copy strong {
            font-size: 15px;
            font-weight: 700;
        }

        .system-management__copy small {
            color: #77727a;
            font-size: 12px;
        }

        .system-management__menu {
            width: 100%;
            padding: 10px;
            border: 1px solid #eee5e7;
            border-radius: 14px;
            box-shadow: 0 14px 32px rgba(40, 20, 25, 0.14);
        }

        .system-management__menu .dropdown-header {
            padding: 8px 10px 12px;
            color: #781d2b;
            font-size: 13px;
            font-weight: 700;
        }

        .system-management__menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 9px;
            color: #34313a;
            font-size: 14px;
        }

        .system-management__menu .dropdown-item:hover {
            background: #f9f0f2;
            color: #781d2b;
        }

        .system-management__menu .dropdown-item i {
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            place-items: center;
            border-radius: 9px;
            background: #f7e9ec;
            color: #781d2b;
        }

        .service-item .icon {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            color: #781d2b;
        }

        .service-item .btn {
            margin-top: 10px;
        }

        .service-item {
            min-height: 300px;
        }

        .logout-container {
            display: flex;
            justify-content: flex-end;
            width: 100%;
            margin: 10px 0 20px;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 25px;
            background: transparent;
            color: #781d2b;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #f7e9ec;
            border-color: #ead1d7;
            color: #50121c;
        }

        .logout-button i {
            font-size: 15px;
        }
    </style>

   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="is-preload">

    @php
        $usuario = auth()->user();
        $esProfesor = $usuario->role && $usuario->role->nombre == 'Profesor';
        $esDireccion = $usuario->role && $usuario->role->nombre == 'Dirección';
        $esEstudiante = $usuario->role && $usuario->role->nombre == 'Estudiante';
    @endphp

    <div id="wrapper">

        <div id="main">
            <div class="inner">

                @include('partials.header')

                <!-- Módulos INTEGRA -->
                <section class="services">
                    <div class="container-fluid">
                        <div class="row">


                            <!-- Información General -->
                            @if (!$esProfesor)
                            <div class="col-md-4">
                                <div class="service-item first-item">
                                    <div class="icon">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>

                                    <h4>Información General</h4>

                                    <p>
                                        Contiene la información general y organizada de los datos
                                        del estudiante, como su nombre, apellido, fecha de nacimiento
                                        y demás información personal.
                                    </p>

                                    <a href="{{ route('students.index') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                            @endif

                            <!-- Historial Académico -->
                            @if (!$esProfesor)
                            <div class="col-md-4">
                                <div class="service-item third-item">
                                    <div class="icon">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>

                                    <h4>Historial Académico</h4>

                                    <p>
                                        Permite consultar el recorrido académico del estudiante,
                                        incluyendo asignaturas cursadas, calificaciones,
                                        períodos académicos y estado de cada asignatura.
                                    </p>

                                    <a href="{{ route('academic_history') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                            @endif

                            <!-- Interacción interdisciplinaria -->
                            <div class="col-md-4">
                                <div class="service-item fivth-item">
                                    <div class="icon">
                                        <i class="fas fa-people-arrows"></i>
                                    </div>

                                    <h4>Interacción interdisciplinaria</h4>

                                    <p>
                                        Permite registrar y consultar la participación del estudiante
                                        en actividades o proyectos que involucren diferentes áreas,
                                        programas o disciplinas.
                                    </p>

                                    <a href="{{ route('interdisciplinary-interactions.index') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Perfil de ingreso y egreso -->
                            @if (!$esProfesor)
                            <div class="col-md-4">
                                <div class="service-item fourth-item">
                                    <div class="icon">
                                        <i class="fas fa-id-card"></i>
                                    </div>

                                    <h4>Perfil de Ingreso y Egreso</h4>

                                    <p>
                                        Permite consultar las características del estudiante al
                                        ingresar al programa y la información correspondiente
                                        a su trayectoria académica.
                                    </p>

                                    <a href="{{ route('admission.index') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                            @endif

                            <!-- Tutorías -->
                            <div class="col-md-4">
                                <div class="service-item second-item">
                                    <div class="icon">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </div>

                                    <h4>Tutorías</h4>

                                    <p>
                                        Permite registrar y consultar las tutorías realizadas,
                                        incluyendo el estudiante, motivo, fecha, tutor y seguimiento.
                                    </p>

                                    <a href="{{ route('interventions.index') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Solicitudes -->
                            @if (!$esProfesor)
                            <div class="col-md-4">
                                <div class="service-item fourth-item">
                                    <div class="icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>

                                    <h4>Solicitudes</h4>

                                    <p>
                                        Permite consultar y gestionar las solicitudes realizadas
                                        por los estudiantes, incluyendo el tipo, fecha, estado
                                        y respuesta correspondiente.
                                    </p>

                                    <a href="{{ route('requests.index') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                            @endif

                            <!-- Trabajo de grado -->
                            <div class="col-md-4">
                                <div class="service-item fivth-item">
                                    <div class="icon">
                                        <i class="fas fa-book-open"></i>
                                    </div>

                                    <h4>Trabajo de Grado</h4>

                                    <p>
                                        Permite consultar la información relacionada con el proyecto
                                        o modalidad de grado, incluyendo estado, tema, director
                                        y fechas relevantes.
                                    </p>

                                    <a href="{{ route('thesis.index') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Práctica empresarial -->
                            <div class="col-md-4">
                                <div class="service-item fourth-item">
                                    <div class="icon">
                                        <i class="fas fa-building"></i>
                                    </div>

                                    <h4>Práctica Empresarial</h4>

                                    <p>
                                        Permite consultar la información relacionada con la práctica
                                        realizada por el estudiante, incluyendo empresa, período,
                                        modalidad y seguimiento.
                                    </p>

                                    <a href="{{ route('practice.index') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Resumen -->
                            <div class="col-md-4">
                                <div class="service-item fifth-item">
                                    <div class="icon">
                                        <i class="fas fa-chart-pie"></i>
                                    </div>

                                    <h4>Resumen</h4>

                                    <p>
                                        Proporciona una vista general de la información del estudiante,
                                        incluyendo datos personales, académicos, solicitudes
                                        y participación.
                                    </p>

                                    <a href="{{ route('search') }}" class="btn btn-sige">
                                        Ingresar
                                        <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
<!-- Perfil -->
<!-- Mi Perfil: exclusivo para profesores -->
@if ($esProfesor)
<div class="col-md-4">
    <div class="service-item">
        <div class="icon">
            <i class="fas fa-user-circle"></i>
        </div>

        <h4>Mi Perfil</h4>

        <p>
            Permite consultar la información personal y los datos
            del profesor que ha iniciado sesión en INTEGRA.
        </p>

        <a href="{{ route('teachers.index') }}" class="btn btn-sige">
            Ingresar
            <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>
@endif
                        </div>
                    </div>
                </section>

                <!-- Gestión del sistema -->
                @if ($esDireccion)
                <div class="system-management dropdown">

                    <button class="system-management__toggle dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                        <span class="system-management__icon">
                            <i class="fas fa-sliders-h" aria-hidden="true"></i>
                        </span>

                        <span class="system-management__copy">
                            <strong>Gestión del sistema</strong>
                            <small>Administra usuarios, roles y áreas</small>
                        </span>

                    </button>

                    <ul class="system-management__menu dropdown-menu">

                        <li>
                            <h6 class="dropdown-header">
                                Módulos de administración
                            </h6>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('roles.index') }}">
                                <i class="fas fa-user-tag"></i>
                                <span>Roles</span>
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('users.index') }}">
                                <i class="fas fa-users"></i>
                                <span>Usuarios</span>
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('teachers.index') }}">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span>Profesores</span>
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('directions.index') }}">
                                <i class="fas fa-building"></i>
                                <span>Dirección</span>
                            </a>
                        </li>

                    </ul>
                </div>
                @endif

                <!-- Footer original -->
                @include('partials.footer')

            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/browser.min.js') }}"></script>
    <script src="{{ asset('assets/js/breakpoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/transition.js') }}"></script>
    <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    <!-- Bootstrap JavaScript para el menú desplegable -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>
