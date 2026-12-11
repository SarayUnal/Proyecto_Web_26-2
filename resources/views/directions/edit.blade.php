
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">
    <meta name="description" content="Edición de direcciones de INTEGRA">
    <title>INTEGRA | Editar dirección</title>

    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="is-preload">

    <div id="wrapper">
        <div id="main">
            <div class="inner">

                @include('partials.header')

                <div class="py-4">
                    <div class="container-fluid px-2 px-lg-4">

                        <div class="row">

                            <!-- Encabezado -->
                            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap mb-4 p-4 bg-white rounded shadow-sm"
                                style="border-left: 8px solid #781d2b;">

                                <div>
                                    <h2 class="font-weight-bold mb-2" style="color: #781d2b;">
                                        Editar dirección
                                    </h2>

                                    <p class="text-secondary mb-0">
                                        Actualiza la información de contacto del usuario.
                                    </p>
                                </div>

                                <a class="form-page-action form-page-action--cancel mt-3 mt-md-0"
                                    href="{{ route('directions.index') }}">
                                    Volver a direcciones
                                </a>

                            </div>

                            <!-- Formulario -->
                            <div class="col-12">

                                <div class="bg-white shadow-sm rounded p-4 p-md-5 text-left">

                                    <!-- Errores generales -->
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <strong>Verifica los siguientes campos:</strong>

                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <form action="{{ route('directions.update', $direction->id) }}" method="POST">

                                        @csrf
                                        @method('PUT')

                                        <!-- Usuario -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                for="id_usuario">
                                                Usuario <span class="text-danger">*</span>
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <select
                                                    class="form-control @error('id_usuario') is-invalid @enderror"
                                                    name="id_usuario"
                                                    id="id_usuario"
                                                    required>

                                                    <option value="">Seleccione un usuario</option>

                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}"
                                                            {{ old('id_usuario', $direction->id_usuario) == $user->id ? 'selected' : '' }}>
                                                            {{ $user->login }} - {{ $user->email }}
                                                        </option>
                                                    @endforeach

                                                </select>

                                                @error('id_usuario')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                            </div>
                                        </div>

                                        <!-- Nombre -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                for="nombre">
                                                Nombre <span class="text-danger">*</span>
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <input
                                                    class="form-control @error('nombre') is-invalid @enderror"
                                                    type="text"
                                                    name="nombre"
                                                    id="nombre"
                                                    value="{{ old('nombre', $direction->nombre) }}"
                                                    minlength="2"
                                                    maxlength="255"
                                                    required>

                                                @error('nombre')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                            </div>
                                        </div>

                                        <!-- Correo -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                for="correo">
                                                Correo <span class="text-danger">*</span>
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <input
                                                    class="form-control @error('correo') is-invalid @enderror"
                                                    type="email"
                                                    name="correo"
                                                    id="correo"
                                                    value="{{ old('correo', $direction->correo) }}"
                                                    maxlength="255"
                                                    required>

                                                @error('correo')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                            </div>
                                        </div>

                                        <!-- Botones -->
                                        <div class="row">

                                            <div class="col-12 col-md-9 offset-md-3 form-page-actions">

                                                <a class="form-page-action form-page-action--cancel"
                                                    href="{{ route('directions.index') }}">
                                                    Cancelar
                                                </a>
                                                <button
                                                    class="form-page-action form-page-action--submit"
                                                    type="submit">
                                                    Actualizar
                                                </button>

                                            </div>
                                        </div>

                                    </form>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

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
