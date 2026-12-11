<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">
    <meta name="description" content="Gestión de roles de INTEGRA">
    <title>INTEGRA | Gestión de roles</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>
<body class="is-preload">
    <div id="wrapper">
        <div id="main">
            <div class="inner">
                @include('partials.header')

                <section class="py-4">
                    <div class="container-fluid px-2 px-lg-4">
                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap bg-white rounded shadow-sm p-4"
                                     style="border-left: 8px solid #781d2b;">
                                  <div>
                                    <h2 class="font-weight-bold mb-2" style="color: #781d2b;">Roles del sistema</h2>
                                    <p class="mb-0">Administra los roles registrados en la plataforma.</p>
                                  </div>
                                  <div class="index-page-actions mt-3 mt-md-0">
                                    <a class="btn index-action index-action--register"
                                       href="{{ route('roles.create') }}">
                                        <i class="fa fa-plus"></i>
                                        Nuevo rol
                                    </a>
                                    <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                                        <i class="fa fa-home"></i>
                                        Volver al inicio
                                    </a>
                                  </div>
                                </div>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}

        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive bg-white shadow-sm">
                                    <table class="table table-hover table-striped mb-0">
                                        <thead style="background-color: #50121c; color: #fff;">
                                            <tr>
                                                <th scope="col" class="py-3 px-4 text-nowrap text-white">ID</th>
                                                <th scope="col" class="py-3 px-4 text-white">Nombre del rol</th>
                                                <th scope="col" class="py-3 px-4 text-nowrap text-white">Fecha de creación</th>
                                                <th scope="col" class="py-3 px-4 text-center text-nowrap text-white">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($roles as $rol)
                                                <tr>
                                                    <td class="py-3 px-4">{{ $rol->id }}</td>
                                                    <td class="py-3 px-4"><span class="badge text-white px-3 py-2" style="background-color: #781d2b;">{{ $rol->nombre }}</span></td>
                                                    <td class="py-3 px-4">
                                                        {{ $rol->created_at
                                                            ? $rol->created_at->format('d/m/Y')
                                                            : 'Sin fecha' }}
                                                    </td>
                                                    <td class="py-3 px-4 text-center text-nowrap">
                                                        <a href="{{ route('roles.edit', $rol->id) }}"
                                                           class="btn btn-sm btn-outline-dark">
                                                            Editar
                                                        </a>
                                                        <form action="{{ route('roles.destroy', $rol->id) }}"
                                                              method="POST"
                                                              class="d-inline"
                                                              onsubmit="return confirm('¿Estás seguro de eliminar este rol?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4">
                                                        Todavía no hay roles registrados.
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
