
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">
    <meta name="description" content="Registro de usuarios de INTEGRA">
    <title>INTEGRA | Registrar usuario</title>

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
                        <div class="row justify-content-center">

                            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap mb-4 p-4 bg-white rounded shadow-sm"
                                style="border-left: 8px solid #781d2b;">

                                <div>
                                    <h2 class="font-weight-bold mb-2" style="color: #781d2b;">
                                        Registrar usuario
                                    </h2>

                                    <p class="text-secondary mb-0">
                                        Registra las credenciales y asigna un rol al usuario.
                                    </p>
                                </div>

                                <a class="form-page-action form-page-action--cancel mt-3 mt-md-0"
                                   href="{{ route('users.index') }}">
                                    Volver a usuarios
                                </a>

                            </div>

                            <div class="col-12">
                                <div class="bg-white shadow-sm rounded p-4 p-md-5 text-left">

                                    <form action="{{ route('users.store') }}" method="POST">

                                        @csrf

                                        <!-- Rol -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                   for="id_rol">
                                                Rol
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <select
                                                    class="form-control @error('id_rol') is-invalid @enderror"
                                                    name="id_rol"
                                                    id="id_rol"
                                                    required>

                                                    <option value="">Selecciona un rol</option>

                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role->id }}"
                                                            {{ old('id_rol') == $role->id ? 'selected' : '' }}>
                                                            {{ $role->nombre }}
                                                        </option>
                                                    @endforeach

                                                </select>

                                                @error('id_rol')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                            </div>
                                        </div>

                                        <!-- Login -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                   for="login">
                                                LOGIN
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <input
                                                    class="form-control @error('login') is-invalid @enderror"
                                                    type="text"
                                                    name="login"
                                                    id="login"
                                                    value="{{ old('login') }}"
                                                    minlength="2"
                                                    maxlength="255"
                                                    required>

                                                @error('login')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                            </div>
                                        </div>

                                        <!-- Correo -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                   for="email">
                                                Correo institucional
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <input
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    type="email"
                                                    name="email"
                                                    id="email"
                                                    value="{{ old('email') }}"
                                                    maxlength="255"
                                                    required>

                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                            </div>
                                        </div>

                                        <!-- Contraseña -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                   for="password">
                                                Contraseña
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <input
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    type="password"
                                                    name="password"
                                                    id="password"
                                                    minlength="8"
                                                    maxlength="255"
                                                    required>

                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror

                                            </div>
                                        </div>

                                        <!-- Confirmar contraseña -->
                                        <div class="form-group row align-items-center">

                                            <label class="col-12 col-md-3 col-form-label font-weight-bold"
                                                   for="password_confirmation">
                                                Confirmar contraseña
                                            </label>

                                            <div class="col-12 col-md-9">

                                                <input
                                                    class="form-control"
                                                    type="password"
                                                    name="password_confirmation"
                                                    id="password_confirmation"
                                                    minlength="8"
                                                    maxlength="255"
                                                    required>

                                            </div>
                                        </div>

                                        <!-- Botones -->
                                        <div class="row">

                                            <div class="col-12 col-md-9 offset-md-3 form-page-actions">

                                                <a class="form-page-action form-page-action--cancel"
                                                   href="{{ route('users.index') }}">
                                                    Cancelar
                                                </a>
                                                <button
                                                    class="form-page-action form-page-action--submit"
                                                    type="submit">
                                                    Guardar usuario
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
