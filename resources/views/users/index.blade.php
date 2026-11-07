
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Gestión de usuarios de SIGE">
    <title>SIGE | Usuarios</title>

    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="is-preload">
    <div id="wrapper">
        <div id="main">
            <div class="inner">

                @include('partials.header')

                <section class="py-4">
                    <div class="container-fluid px-2 px-lg-4">

                        <!-- Encabezado -->
                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap bg-white rounded shadow-sm p-4"
                                    style="border-left: 8px solid #781d2b;">

                                    <div>
                                        <h2 class="font-weight-bold mb-2" style="color: #781d2b;">
                                            Usuarios registrados
                                        </h2>

                                        <p class="text-secondary mb-0">
                                            Consulta y administra los usuarios del sistema.
                                        </p>
                                    </div>

                                    <div class="d-flex flex-column align-items-end gap-2 mt-3 mt-md-0">
                                        <a class="btn btn-lg text-white"
                                           style="background-color: #781d2b; border-color: #781d2b;"
                                           href="{{ route('users.create') }}">
                                            + Registrar usuario
                                        </a>

                                        <a href="{{ route('home') }}" class="btn btn-outline-danger rounded-pill px-4">
                                            <i class="fas fa-home me-2"></i>
                                            Volver al inicio
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Mensaje de éxito -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}

                                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <!-- Mensajes de error -->
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}

                                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <!-- Tabla de usuarios -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive bg-white shadow-sm rounded">

                                    <table class="table table-hover table-striped mb-0">

                                        <thead style="background-color: #50121c; color: #fff;">
                                            <tr>
                                                <th scope="col" class="py-3 px-4 text-nowrap">ID</th>
                                                <th scope="col" class="py-3 px-4 text-nowrap">LOGIN</th>
                                                <th scope="col" class="py-3 px-4">Correo institucional</th>
                                                <th scope="col" class="py-3 px-4">Rol</th>
                                                <th scope="col" class="py-3 px-4 text-center text-nowrap">Acciones</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse ($users as $user)
                                                <tr>
                                                    <td class="py-3 px-4">
                                                        {{ $user->id }}
                                                    </td>

                                                    <td class="py-3 px-4">
                                                        {{ $user->login }}
                                                    </td>

                                                    <td class="py-3 px-4">
                                                        {{ $user->email }}
                                                    </td>

                                                    <td class="py-3 px-4">
                                                        <span class="badge text-white px-3 py-2"
                                                            style="background-color: #781d2b;">
                                                            {{ $user->role->nombre ?? 'Sin rol' }}
                                                        </span>
                                                    </td>

                                                    <td class="py-3 px-4 text-center text-nowrap">

                                                        <a class="btn btn-sm btn-outline-dark mr-1"
                                                           href="{{ route('users.edit', $user->id) }}">
                                                            Editar
                                                        </a>

                                                        <form action="{{ route('users.destroy', $user->id) }}"
                                                            method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button class="btn btn-sm btn-danger" type="submit">
                                                                Eliminar
                                                            </button>

                                                        </form>

                                                    </td>
                                                </tr>

                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-dark py-5">
                                                        No hay usuarios registrados.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                @include('partials.footer')

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/browser.min.js') }}"></script>
    <script src="{{ asset('assets/js/breakpoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/transition.js') }}"></script>
    <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
</body>
</html>
