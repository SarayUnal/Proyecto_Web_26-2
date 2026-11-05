<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700" rel="stylesheet">

    <title>SIGE</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-style.css">
    <link rel="stylesheet" href="assets/css/owl.css">

</head>

<body class="is-preload">

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Main -->
        <div id="main">
            <div class="inner">

                @include('partials.header')

                <!-- Services -->
                <section class="services">
                    <div class="container-fluid">
                        <div class="row">

                            <div class="col-md-4">
                                <div class="service-item first-item">
                                    <div class="icon"></div>
                                    <h4>Información General</h4>
                                    <p>
                                        Contiene la información general y organizada de los datos del estudiante, como su nombre, apellido, fecha de nacimiento, dirección, entre otros.
                                    </p>
                                        <a href="{{ route('students.index') }}" class="btn btn-info">
                                            Ingresar
                                        </a>
                                </div>
                            </div>

                              <div class="col-md-4">
                                <div class="service-item third-item">
                                    <div class="icon"></div>
                                    <h4>Historial Académico</h4>
                                    <p>
                                        Permite consultar el recorrido académico del estudiante, incluyendo las asignaturas cursadas, calificaciones, períodos académicos y estado de cada asignatura.
                                    </p>
                                     <a href="{{ route('academic_history') }}" class="btn btn-info">
                                            Ingresar
                                        </a>
                                </div>
                            </div>

                             <div class="col-md-4">
                                <div class="service-item fivth-item">
                                    <div class="icon"></div>
                                    <h4>Interacción interdisciplinaria</h4>
                                    <p>
                                        Permite registrar y consultar la participación del estudiante en actividades o proyectos que involucren diferentes áreas, programas o disciplinas
                                    </p>
                                    <a href="{{ route('interdisciplinary-interactions.index') }}" class="btn btn-info">
                                            Ingresar
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="service-item fourth-item">
                                    <div class="icon"></div>
                                    <h4>Perfil de Ingreso y Egreso</h4>
                                    <p>
                                        consultar las características del estudiante al ingresar al programa y la información correspondiente a su situación y trayectoria al finalizar su proceso académico.
                                    </p>
                                    <a href="{{ route('admission.index') }}" class="btn btn-info">
                                            Ingresar
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="service-item second-item">
                                    <div class="icon"></div>
                                    <h4>Tutorías</h4>
                                    <p>
                                       Registro y seguimiento de las tutorías realizadas, permitiendo consultar el estudiante, motivo, fecha, tutor y seguimiento.
                                    </p>
                                    <a href="{{ route('interventions.index') }}" class="btn btn-info">
                                        Ingresar
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="service-item fourth-item">
                                    <div class="icon"></div>
                                    <h4>Solicitudes</h4>
                                    <p>
                                        Permite consultar y gestionar las solicitudes realizadas por los estudiantes, incluyendo el tipo de solicitud, fecha, estado y respuesta o seguimiento correspondiente.
                                    </p>
                                    <a href="{{ route('requests.index') }}" class="btn btn-info">
                                        Ingresar
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="service-item fivth-item">
                                    <div class="icon"></div>
                                    <h4>Trabajo de Grado</h4>
                                    <p>
                                        permite consultar y gestionar la información relacionada con el proyecto o modalidad de grado del estudiante, incluyendo su estado, tema, director y fechas relevantes.
                                    </p>
                                    <a href="{{ route('thesis.index') }}" class="btn btn-info">
                                        Ingresar
                                    </a>
                                </div>
                            </div>

                             <div class="col-md-4">
                                <div class="service-item fourth-item">
                                    <div class="icon"></div>
                                    <h4>Practica Empresarial</h4>
                                    <p>
                                        permite consultar y gestionar la información relacionada con la práctica realizada por el estudiante, incluyendo la empresa, período, estado, modalidad y seguimiento correspondiente.
                                    </p>
                                    <a href="{{ route('practice.index') }}" class="btn btn-info">
                                        Ingresar
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="service-item fifth-item">
                                    <div class="icon"></div>
                                    <h4>Resumen</h4>
                                    <p>
                                        Proporciona una vista general de la información del estudiante, incluyendo datos personales, académicos, solicitudes y de participación.
                                    </p>
                                    <a href="{{ route('summary') }}" class="btn btn-info">
                                        Ingresar
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>



                @include('partials.footer')

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/browser.min.js"></script>
    <script src="assets/js/breakpoints.min.js"></script>
    <script src="assets/js/transition.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/custom.js"></script>

</body>

</html>
