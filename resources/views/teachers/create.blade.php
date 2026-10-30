
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Registrar profesor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>
<body class="bg-light">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">
        <div class="bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">
            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">Registrar profesor</h1>
            <p class="text-secondary mb-0">Registra la información del profesor en el sistema.</p>
        </div>

        <div class="card shadow-sm">
            <div class="card-header text-white" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">Información del profesor</h2>
            </div>

            <div class="card-body">
                <form action="{{ route('teachers.store') }}" method="POST">
                    @csrf

                    <div class="row g-4">
                        <div class="col-12">
                            <label for="id_rol" class="form-label">Rol</label>
                            <select name="id_rol" id="id_rol" class="form-select" required>
                                <option value="">Seleccione un rol</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="first_name" class="form-label">Nombre</label>
                            <input type="text" name="first_name" id="first_name"
                                   class="form-control" value="{{ old('first_name') }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="last_name" class="form-label">Apellido</label>
                            <input type="text" name="last_name" id="last_name"
                                   class="form-control" value="{{ old('last_name') }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="second_name" class="form-label">Apellido dos</label>
                            <input type="text" name="second_name" id="second_name"
                                   class="form-control" value="{{ old('second_name') }}" required>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" name="email" id="email"
                                   class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-12">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" name="password" id="password"
                                   class="form-control" value="{{ old('password') }}" required>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn text-white"
                                style="background-color: #781d2b; border-color: #781d2b;">
                            Guardar profesor
                        </button>
                        <a href="{{ route('teachers.index') }}" class="btn btn-outline-dark">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
