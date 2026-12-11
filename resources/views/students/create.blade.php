
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Registrar estudiante</title>

    <!-- Bootstrap y estilos del proyecto -->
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

        <!-- Título -->
        <div class="bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">

            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                Registrar estudiante
            </h1>

            <p class="text-secondary mb-0">
                Complete la información personal, institucional y de admisión del estudiante.
            </p>

        </div>
        {{-- IMPORTAR VARIOS ESTUDIANTES DESDE EXCEL --}}
        @if(auth()->user()->role->nombre === 'Dirección')

            <div class="card shadow-sm mb-4">

                <div class="card-header text-white"
                     style="background-color: #781d2b;">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="fas fa-file-excel me-2"></i>
                        Registro masivo de estudiantes
                    </h2>
                </div>

                <div class="card-body">

                    <p class="text-secondary">
                        Seleccione un archivo Excel para registrar varios estudiantes
                        al mismo tiempo.
                    </p>

                    <form action="{{ route('students.import') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label for="archivo" class="form-label fw-semibold">
                                Archivo Excel:
                            </label>

                            <input type="file"
                                   name="archivo"
                                   id="archivo"
                                   class="form-control"
                                   accept=".xlsx,.xls"
                                   required>

                            @error('archivo')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn text-white"
                                style="background-color: #50121c;">

                            <i class="fas fa-upload me-2"></i>
                            Subir Excel y registrar estudiantes

                        </button>

                    </form>

                </div>
            </div>

        @endif
        <div class="card shadow-sm">

            <div class="card-header text-white" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">
                    Información del estudiante
                </h2>
            </div>

            <div class="card-body">

                <!-- Mostrar errores -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Se encontraron algunos errores:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario -->
                <form action="{{ route('students.store') }}" method="POST">

                    @csrf

                    <div class="row g-4">

                        <!-- INFORMACIÓN PERSONAL -->
                        <div class="col-12 col-lg-6">

                            <section class="card h-100">

                                <div class="card-header text-white"
                                     style="background-color: #781d2b;">
                                    <h2 class="h5 fw-bold mb-0">
                                        Información personal
                                    </h2>
                                </div>

                                <div class="card-body">

                                    <!-- Documento -->
                                    <div class="mb-3">
                                        <label for="documento" class="form-label">
                                            Documento / cédula:
                                        </label>

                                        <input type="text" name="documento" id="documento"
                                               class="form-control" minlength="5" maxlength="30"
                                               value="{{ old('documento') }}" required>

                                        @error('documento')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Nombre -->
                                    <div class="mb-3">
                                        <label for="nombre" class="form-label">
                                            Nombre legal:
                                        </label>

                                        <input type="text" name="nombre" id="nombre"
                                               class="form-control" minlength="2" maxlength="255"
                                               value="{{ old('nombre') }}" required>

                                        @error('nombre')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Primer apellido -->
                                    <div class="mb-3">
                                        <label for="primer_apellido" class="form-label">
                                            Primer apellido:
                                        </label>

                                        <input type="text" name="primer_apellido"
                                               id="primer_apellido" class="form-control"
                                               minlength="2" maxlength="255"
                                               value="{{ old('primer_apellido') }}" required>

                                        @error('primer_apellido')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Segundo apellido -->
                                    <div class="mb-3">
                                        <label for="segundo_apellido" class="form-label">
                                            Segundo apellido:
                                        </label>

                                        <input type="text" name="segundo_apellido"
                                               id="segundo_apellido" class="form-control"
                                               maxlength="255"
                                               value="{{ old('segundo_apellido') }}">

                                        @error('segundo_apellido')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Fecha de nacimiento -->
                                    <div class="mb-3">
                                        <label for="fecha_nacimiento" class="form-label">
                                            Fecha de nacimiento:
                                        </label>

                                        <input type="date" name="fecha_nacimiento"
                                               id="fecha_nacimiento" class="form-control"
                                               value="{{ old('fecha_nacimiento') }}"
                                               max="{{ $fechaMaxima }}" required>

                                        <small class="text-secondary">
                                            El estudiante debe tener mínimo 15 años.
                                        </small>

                                        @error('fecha_nacimiento')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Sexo -->
                                    <div class="mb-3">
                                        <label for="sexo" class="form-label">
                                            Sexo legal:
                                        </label>

                                        <select name="sexo" id="sexo" class="form-select" required>
                                            <option value="">Seleccione una opción</option>

                                            @foreach ($sexos as $sexo)
                                                <option value="{{ $sexo }}"
                                                    {{ old('sexo') == $sexo ? 'selected' : '' }}>
                                                    {{ $sexo }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('sexo')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Género -->
                                    <div class="mb-3">
                                        <label for="genero" class="form-label">
                                            Género:
                                        </label>

                                        <select name="genero" id="genero" class="form-select">
                                            <option value="">Seleccione una opción</option>

                                            @foreach ($generos as $genero)
                                                <option value="{{ $genero }}"
                                                    {{ old('genero') == $genero ? 'selected' : '' }}>
                                                    {{ $genero }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('genero')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </section>
                        </div>

                        <!-- INFORMACIÓN INSTITUCIONAL Y DE ADMISIÓN -->
                        <div class="col-12 col-lg-6">

                            <!-- Información institucional -->
                            <section class="card mb-4">

                                <div class="card-header text-white"
                                     style="background-color: #191719;">
                                    <h2 class="h5 fw-bold mb-0">
                                        Información institucional
                                    </h2>
                                </div>

                                <div class="card-body">

                                    <!-- Estrato -->
                                    <div class="mb-3">
                                        <label for="estrato" class="form-label">
                                            Estrato:
                                        </label>

                                        <input type="number" name="estrato" id="estrato"
                                               class="form-control" min="1" max="6" step="1"
                                               value="{{ old('estrato') }}">

                                        @error('estrato')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- PBM -->
                                    <div class="mb-3">
                                        <label for="PBM" class="form-label">
                                            PBM:
                                        </label>

                                        <input type="number" name="PBM" id="PBM"
                                               class="form-control" min="0" max="100" step="0.01"
                                               value="{{ old('PBM') }}">

                                        @error('PBM')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Matrículas -->
                                    <div class="mb-3">
                                        <label for="matriculas" class="form-label">
                                            Cantidad de matrículas:
                                        </label>

                                        <input type="number" name="matriculas" id="matriculas"
                                               class="form-control" min="0" step="1"
                                               value="{{ old('matriculas') }}">

                                        @error('matriculas')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </section>

                            <!-- Información de admisión -->
                            <section class="card">

                                <div class="card-header text-white"
                                     style="background-color: #50121c;">
                                    <h2 class="h5 fw-bold mb-0">
                                        Información de admisión
                                    </h2>
                                </div>

                                <div class="card-body">

                                    <!-- Acceso -->
                                    <div class="mb-3">
                                        <label for="acceso" class="form-label">
                                            Acceso:
                                        </label>

                                        <select name="acceso" id="acceso"
                                                class="form-select" required>

                                            <option value="">Seleccione una opción</option>

                                            <option value="Examen de Admisión"
                                                {{ old('acceso') == 'Examen de Admisión' ? 'selected' : '' }}>
                                                Examen de Admisión
                                            </option>

                                            <option value="Traslado"
                                                {{ old('acceso') == 'Traslado' ? 'selected' : '' }}>
                                                Traslado
                                            </option>

                                        </select>

                                        @error('acceso')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Subacceso -->
                                    <div class="mb-3">
                                        <label for="subacceso" class="form-label">
                                            Subacceso:
                                        </label>

                                        <select name="subacceso" id="subacceso"
                                                class="form-select">

                                            <option value="">Seleccione una opción</option>

                                            @foreach ($subaccesos as $subacceso)
                                                <option value="{{ $subacceso }}"
                                                    {{ old('subacceso') == $subacceso ? 'selected' : '' }}>
                                                    {{ $subacceso }}
                                                </option>
                                            @endforeach

                                        </select>

                                        @error('subacceso')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Tipo de colegio -->
                                    <div class="mb-3">
                                        <label for="tipo_colegio" class="form-label">
                                            Tipo de colegio:
                                        </label>

                                        <select name="tipo_colegio" id="tipo_colegio"
                                                class="form-select">

                                            <option value="">Seleccione una opción</option>

                                            <option value="OFI"
                                                {{ old('tipo_colegio') == 'OFI' ? 'selected' : '' }}>
                                                OFI (Oficial)
                                            </option>

                                            <option value="PRV"
                                                {{ old('tipo_colegio') == 'PRV' ? 'selected' : '' }}>
                                                PRV (Privado)
                                            </option>

                                        </select>

                                        @error('tipo_colegio')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Año de terminación -->
                                    <div class="mb-3">
                                        <label for="ano_terminacion_colegio"
                                               class="form-label">
                                            Año de terminación del colegio:
                                        </label>

                                        <input type="number"
                                               name="ano_terminacion_colegio"
                                               id="ano_terminacion_colegio"
                                               class="form-control"
                                               min="1900" max="{{ date('Y') }}" step="1"
                                               value="{{ old('ano_terminacion_colegio') }}">

                                        @error('ano_terminacion_colegio')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </section>

                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="form-page-actions">

                        <a href="{{ route('students.index') }}"
                           class="form-page-action form-page-action--cancel">
                            ← Volver
                        </a>

                        <button type="submit" class="form-page-action form-page-action--submit">
                            Registrar estudiante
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
