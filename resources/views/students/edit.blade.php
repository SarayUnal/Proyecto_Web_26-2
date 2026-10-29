
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Modificar estudiante</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <div class="bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">
            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">Modificar estudiante</h1>
            <p class="text-secondary mb-0">Actualiza la información personal, institucional y de admisión.</p>
        </div>

        <div class="card shadow-sm">
            <div class="card-header text-white" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">
                    Información de {{ $student->nombre }}
                    {{ $student->primer_apellido }}
                </h2>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Revisa los siguientes campos:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <!-- Información personal -->
                        <div class="col-12 col-lg-6">
                            <section class="card h-100">
                                <div class="card-header text-white" style="background-color: #781d2b;">
                                    <h2 class="h5 fw-bold mb-0">Información personal</h2>
                                </div>

                                <div class="card-body">

                                    <div class="mb-3">
                                        <label for="id_usuario" class="form-label">
                                            Usuario asociado:
                                        </label>
                                        <select name="id_usuario" id="id_usuario"
                                                class="form-select" required>
                                            <option value="">Selecciona un usuario</option>

                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ old('id_usuario', $student->id_usuario) == $user->id ? 'selected' : '' }}>
                                                    Usuario #{{ $user->id }}
                                                    @if ($user->descripcion)
                                                        - {{ $user->descripcion }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('id_usuario')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="documento" class="form-label">
                                            Documento / cédula:
                                        </label>
                                        <input type="text" name="documento" id="documento"
                                               class="form-control"
                                               value="{{ old('documento', $student->documento) }}"
                                               required>
                                        @error('documento')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="nombre" class="form-label">Nombre legal:</label>
                                        <input type="text" name="nombre" id="nombre"
                                               class="form-control"
                                               value="{{ old('nombre', $student->nombre) }}"
                                               required>
                                        @error('nombre')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="primer_apellido" class="form-label">
                                            Primer apellido:
                                        </label>
                                        <input type="text" name="primer_apellido"
                                               id="primer_apellido" class="form-control"
                                               value="{{ old('primer_apellido', $student->primer_apellido) }}"
                                               required>
                                        @error('primer_apellido')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="segundo_apellido" class="form-label">
                                            Segundo apellido:
                                        </label>
                                        <input type="text" name="segundo_apellido"
                                               id="segundo_apellido" class="form-control"
                                               value="{{ old('segundo_apellido', $student->segundo_apellido) }}">
                                        @error('segundo_apellido')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="fecha_nacimiento" class="form-label">
                                            Fecha de nacimiento:
                                        </label>
                                        <input type="date" name="fecha_nacimiento"
                                               id="fecha_nacimiento" class="form-control"
                                               value="{{ old('fecha_nacimiento', $student->fecha_nacimiento) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="sexo" class="form-label">Sexo legal:</label>
                                        <input type="text" name="sexo" id="sexo"
                                               class="form-control"
                                               value="{{ old('sexo', $student->sexo) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="genero" class="form-label">Género:</label>
                                        <input type="text" name="genero" id="genero"
                                               class="form-control"
                                               value="{{ old('genero', $student->genero) }}">
                                    </div>

                                </div>
                            </section>
                        </div>

                        <!-- Información institucional y de admisión -->
                        <div class="col-12 col-lg-6">

                            <section class="card mb-4">
                                <div class="card-header text-white" style="background-color: #191719;">
                                    <h2 class="h5 fw-bold mb-0">Información institucional</h2>
                                </div>

                                <div class="card-body">

                                    <div class="mb-3">
                                        <label for="correo" class="form-label">Correo:</label>
                                        <input type="email" name="correo" id="correo"
                                               class="form-control"
                                               value="{{ old('correo', $student->correo) }}"
                                               required>
                                        @error('correo')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="login" class="form-label">Login:</label>
                                        <input type="text" name="login" id="login"
                                               class="form-control"
                                               value="{{ old('login', $student->login) }}"
                                               required>
                                        @error('login')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="estado" class="form-label">Estado:</label>
                                        <input type="text" name="estado" id="estado"
                                               class="form-control"
                                               value="{{ old('estado', $student->estado) }}"
                                               required>
                                        @error('estado')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="estrato" class="form-label">Estrato:</label>
                                        <input type="number" name="estrato" id="estrato"
                                               class="form-control"
                                               value="{{ old('estrato', $student->estrato) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="PBM" class="form-label">PBM:</label>
                                        <input type="number" name="PBM" id="PBM"
                                               class="form-control" step="0.01"
                                               value="{{ old('PBM', $student->PBM) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="matriculas" class="form-label">
                                            Cantidad de matrículas:
                                        </label>
                                        <input type="number" name="matriculas" id="matriculas"
                                               class="form-control" min="0"
                                               value="{{ old('matriculas', $student->matriculas) }}">
                                    </div>

                                </div>
                            </section>

                            <section class="card">
                                <div class="card-header text-white" style="background-color: #50121c;">
                                    <h2 class="h5 fw-bold mb-0">Información de admisión</h2>
                                </div>

                                <div class="card-body">

                                    <div class="mb-3">
                                        <label for="acceso" class="form-label">Acceso:</label>
                                        <input type="text" name="acceso" id="acceso"
                                               class="form-control"
                                               value="{{ old('acceso', $student->acceso) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="subacceso" class="form-label">
                                            Subacceso:
                                        </label>
                                        <input type="text" name="subacceso" id="subacceso"
                                               class="form-control"
                                               value="{{ old('subacceso', $student->subacceso) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="tipo_colegio" class="form-label">
                                            Tipo de colegio:
                                        </label>
                                        <input type="text" name="tipo_colegio" id="tipo_colegio"
                                               class="form-control"
                                               value="{{ old('tipo_colegio', $student->tipo_colegio) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="ano_terminacion_colegio" class="form-label">
                                            Año de terminación del colegio:
                                        </label>
                                        <input type="number" name="ano_terminacion_colegio"
                                               id="ano_terminacion_colegio"
                                               class="form-control"
                                               value="{{ old('ano_terminacion_colegio', $student->ano_terminacion_colegio) }}">
                                    </div>

                                </div>
                            </section>

                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                        <a href="{{ route('students.index') }}" class="btn btn-outline-dark">
                            ← Cancelar
                        </a>

                        <button type="submit" class="btn text-white"
                                style="background-color: #781d2b; border-color: #781d2b;">
                            Guardar cambios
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
