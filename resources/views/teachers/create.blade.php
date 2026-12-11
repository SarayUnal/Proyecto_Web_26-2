
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Registrar profesor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="bg-light">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Encabezado -->
        <div class="bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
            style="border-color: #781d2b !important;">

            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                Registrar profesor
            </h1>

            <p class="text-secondary mb-0">
                Registra la información del profesor en el sistema.
            </p>

        </div>

        <!-- Formulario -->
        <div class="card shadow-sm">

            <div class="card-header text-white" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">
                    Información del profesor
                </h2>
            </div>

            <div class="card-body">

                <form action="{{ route('teachers.store') }}" method="POST">

                    @csrf

                    <div class="row g-4">

                        <!-- Nombre de usuario -->
                        <div class="col-12">

                            <label for="login" class="form-label">
                                Nombre de usuario
                            </label>

                            <input
                                type="text"
                                name="login"
                                id="login"
                                class="form-control @error('login') is-invalid @enderror"
                                value="{{ old('login') }}"
                                minlength="2"
                                maxlength="255"
                                required>

                            @error('login')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Nombre -->
                        <div class="col-12 col-md-6">

                            <label for="first_name" class="form-label">
                                Nombre
                            </label>

                            <input
                                type="text"
                                name="first_name"
                                id="first_name"
                                class="form-control @error('first_name') is-invalid @enderror"
                                value="{{ old('first_name') }}"
                                minlength="2"
                                maxlength="255"
                                required>

                            @error('first_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Primer apellido -->
                        <div class="col-12 col-md-6">

                            <label for="last_name" class="form-label">
                                Primer apellido
                            </label>

                            <input
                                type="text"
                                name="last_name"
                                id="last_name"
                                class="form-control @error('last_name') is-invalid @enderror"
                                value="{{ old('last_name') }}"
                                minlength="2"
                                maxlength="255"
                                required>

                            @error('last_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Segundo nombre -->
                        <div class="col-12 col-md-6">

                            <label for="second_name" class="form-label">
                                Segundo nombre
                            </label>

                            <input
                                type="text"
                                name="second_name"
                                id="second_name"
                                class="form-control @error('second_name') is-invalid @enderror"
                                value="{{ old('second_name') }}"
                                minlength="2"
                                maxlength="255">

                            @error('second_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Correo -->
                        <div class="col-12 col-md-6">

                            <label for="email" class="form-label">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                maxlength="255"
                                required>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <!-- Contraseña -->
                        <div class="col-12">

                            <label for="password" class="form-label">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                minlength="8"
                                maxlength="255"
                                required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <!-- Botones -->
                    <div class="form-page-actions">

                        <a href="{{ route('teachers.index') }}"
                            class="form-page-action form-page-action--cancel">
                            Cancelar
                        </a>
                        <button
                            type="submit"
                            class="form-page-action form-page-action--submit">
                            Guardar profesor
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
