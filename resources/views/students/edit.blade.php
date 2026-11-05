
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Modificar estudiante</title>

    <!-- Bootstrap y estilos del proyecto -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light">

    @include('partials.header')

    @php
        $esDireccion = auth()->user()->role
            && auth()->user()->role->nombre === 'Dirección';
    @endphp

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Título -->
        <div class="bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">

            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                Modificar estudiante
            </h1>

            <p class="text-secondary mb-0">
                Actualiza la información personal, institucional y de admisión.
            </p>

        </div>

        <div class="card shadow-sm">

            <div class="card-header text-white" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">
                    Información de {{ $student->nombre }}
                    {{ $student->primer_apellido }}
                </h2>
            </div>

            <div class="card-body">

                <!-- Mostrar errores -->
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

                <!-- Formulario para modificar -->
                <form action="{{ route('students.update', $student->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <!-- INFORMACIÓN PERSONAL -->
                        <div class="col-12 col-lg-6">

                            <section class="card h-100">

                                <div class="card-header text-white" style="background-color: #781d2b;">
                                    <h2 class="h5 fw-bold mb-0">Información personal</h2>
                                </div>

                                <div class="card-body">

                                    <!-- Documento -->
                                    <div class="mb-3">
                                        <label for="documento" class="form-label">
                                            Documento / cédula:
                                        </label>

                                        <input type="text" name="documento" id="documento"
                                               class="form-control"
                                               maxlength="30"
                                               value="{{ old('documento', $student->documento) }}"
                                               required>

                                        @error('documento')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Nombre -->
                                    <div class="mb-3">
                                        <label for="nombre" class="form-label">Nombre legal:</label>

                                        <input type="text" name="nombre" id="nombre"
                                               class="form-control"
                                               maxlength="255"
                                               value="{{ old('nombre', $student->nombre) }}"
                                               required>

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
                                               maxlength="255"
                                               value="{{ old('primer_apellido', $student->primer_apellido) }}"
                                               required>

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
                                               value="{{ old('segundo_apellido', $student->segundo_apellido) }}">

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
                                               max="{{ date('Y-m-d') }}"
                                               value="{{ old('fecha_nacimiento', $student->fecha_nacimiento ? \Carbon\Carbon::parse($student->fecha_nacimiento)->format('Y-m-d') : '') }}"
                                               required>

                                        @error('fecha_nacimiento')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Sexo -->
                                    <div class="mb-3">
                                        <label for="sexo" class="form-label">Sexo legal:</label>

                                        <input type="text" name="sexo" id="sexo"
                                               class="form-control"
                                               maxlength="255"
                                               value="{{ old('sexo', $student->sexo) }}"
                                               required>

                                        @error('sexo')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Género -->
                                    <div class="mb-3">
                                        <label for="genero" class="form-label">Género:</label>

                                        <input type="text" name="genero" id="genero"
                                               class="form-control"
                                               maxlength="255"
                                               value="{{ old('genero', $student->genero) }}">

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

                                <div class="card-header text-white" style="background-color: #191719;">
                                    <h2 class="h5 fw-bold mb-0">Información institucional</h2>
                                </div>

                                <div class="card-body">

                                    <!-- Correo -->
                                    <div class="mb-3">
                                        <label for="correo" class="form-label">Correo:</label>

                                        <input type="email" name="correo" id="correo"
                                               class="form-control"
                                               maxlength="255"
                                               value="{{ old('correo', $student->user->email) }}"
                                               required>

                                        @error('correo')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Login -->
                                    <div class="mb-3">
                                        <label for="login" class="form-label">Login:</label>

                                        <input type="text" name="login" id="login"
                                               class="form-control"
                                               maxlength="255"
                                               value="{{ old('login', $student->user->login) }}"
                                               required>

                                        @error('login')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Estado: solo Dirección -->
                                    @if ($esDireccion)
                                        <div class="mb-3">
                                            <label for="estado" class="form-label">Estado:</label>

                                            <select name="estado" id="estado" class="form-select" required>

                                                <option value="Activo"
                                                    {{ old('estado', $student->estado) == 'Activo' ? 'selected' : '' }}>
                                                    Activo
                                                </option>

                                                <option value="Inactivo"
                                                    {{ old('estado', $student->estado) == 'Inactivo' ? 'selected' : '' }}>
                                                    Inactivo
                                                </option>

                                            </select>

                                            @error('estado')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @else
                                        <div class="mb-3">
                                            <label class="form-label">Estado:</label>

                                            <input type="text" class="form-control"
                                                   value="{{ $student->estado }}" disabled>
                                        </div>
                                    @endif

                                    <!-- Estrato -->
                                    <div class="mb-3">
                                        <label for="estrato" class="form-label">Estrato:</label>

                                        <input type="number" name="estrato" id="estrato"
                                               class="form-control"
                                               min="1" max="6" step="1"
                                               value="{{ old('estrato', $student->estrato) }}">

                                        @error('estrato')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- PBM -->
                                    <div class="mb-3">
                                        <label for="PBM" class="form-label">PBM:</label>

                                        <input type="number" name="PBM" id="PBM"
                                               class="form-control"
                                               min="0" step="0.01"
                                               value="{{ old('PBM', $student->PBM) }}">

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
                                               class="form-control"
                                               min="0" step="1"
                                               value="{{ old('matriculas', $student->matriculas) }}">

                                        @error('matriculas')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </section>

                            <!-- Información de admisión -->
                            <section class="card">

                                <div class="card-header text-white" style="background-color: #50121c;">
                                    <h2 class="h5 fw-bold mb-0">Información de admisión</h2>
                                </div>

                                <div class="card-body">

                                    <!-- Acceso -->
                                    <div class="mb-3">
                                        <label for="acceso" class="form-label">Acceso:</label>

                                        <select name="acceso" id="acceso" class="form-select" required>

                                            <option value="">Seleccione una opción</option>

                                            <option value="Examen de Admisión"
                                                {{ old('acceso', $student->acceso) == 'Examen de Admisión' ? 'selected' : '' }}>
                                                Examen de Admisión
                                            </option>

                                            <option value="Traslado"
                                                {{ old('acceso', $student->acceso) == 'Traslado' ? 'selected' : '' }}>
                                                Traslado
                                            </option>

                                            <option value="Otro"
                                                {{ old('acceso', $student->acceso) == 'Otro' ? 'selected' : '' }}>
                                                Otro
                                            </option>

                                        </select>

                                        @error('acceso')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Subacceso -->
                                    <div class="mb-3">
                                        <label for="subacceso" class="form-label">Subacceso:</label>

                                        <select name="subacceso" id="subacceso" class="form-select">

                                            <option value="">Seleccione una opción</option>

                                            <option value="PAES – INDÍGENA"
                                                {{ old('subacceso', $student->subacceso) == 'PAES – INDÍGENA' ? 'selected' : '' }}>
                                                PAES – INDÍGENA
                                            </option>

                                            <option value="PAES - MEJOR BACHILLER"
                                                {{ old('subacceso', $student->subacceso) == 'PAES - MEJOR BACHILLER' ? 'selected' : '' }}>
                                                PAES - MEJOR BACHILLER
                                            </option>

                                            <option value="PAES – MUNICIPIO"
                                                {{ old('subacceso', $student->subacceso) == 'PAES – MUNICIPIO' ? 'selected' : '' }}>
                                                PAES – MUNICIPIO
                                            </option>

                                            <option value="PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL"
                                                {{ old('subacceso', $student->subacceso) == 'PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL' ? 'selected' : '' }}>
                                                PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL
                                            </option>

                                            <option value="PAET – MANIZALES"
                                                {{ old('subacceso', $student->subacceso) == 'PAET – MANIZALES' ? 'selected' : '' }}>
                                                PAET – MANIZALES
                                            </option>

                                            <option value="PEAMA – AMAZONÍA"
                                                {{ old('subacceso', $student->subacceso) == 'PEAMA – AMAZONÍA' ? 'selected' : '' }}>
                                                PEAMA – AMAZONÍA
                                            </option>

                                            <option value="PEAMA – ORINOQUÍA"
                                                {{ old('subacceso', $student->subacceso) == 'PEAMA – ORINOQUÍA' ? 'selected' : '' }}>
                                                PEAMA – ORINOQUÍA
                                            </option>

                                            <option value="PEAMA - TUMACO"
                                                {{ old('subacceso', $student->subacceso) == 'PEAMA - TUMACO' ? 'selected' : '' }}>
                                                PEAMA - TUMACO
                                            </option>

                                            <option value="REGULAR DE PREGRADO"
                                                {{ old('subacceso', $student->subacceso) == 'REGULAR DE PREGRADO' ? 'selected' : '' }}>
                                                REGULAR DE PREGRADO
                                            </option>

                                            <option value="VÍCTIMAS DEL CONFLICTO ARMADO"
                                                {{ old('subacceso', $student->subacceso) == 'VÍCTIMAS DEL CONFLICTO ARMADO' ? 'selected' : '' }}>
                                                VÍCTIMAS DEL CONFLICTO ARMADO
                                            </option>

                                            <option value="No aplica"
                                                {{ old('subacceso', $student->subacceso) == 'No aplica' ? 'selected' : '' }}>
                                                No aplica
                                            </option>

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
                                                {{ old('tipo_colegio', $student->tipo_colegio) == 'OFI' ? 'selected' : '' }}>
                                                OFI (Oficial)
                                            </option>

                                            <option value="PRV"
                                                {{ old('tipo_colegio', $student->tipo_colegio) == 'PRV' ? 'selected' : '' }}>
                                                PRV (Privado)
                                            </option>

                                        </select>

                                        @error('tipo_colegio')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Año de terminación -->
                                    <div class="mb-3">
                                        <label for="ano_terminacion_colegio" class="form-label">
                                            Año de terminación del colegio:
                                        </label>

                                        <input type="number" name="ano_terminacion_colegio"
                                               id="ano_terminacion_colegio" class="form-control"
                                               min="1900" max="{{ date('Y') }}" step="1"
                                               value="{{ old('ano_terminacion_colegio', $student->ano_terminacion_colegio) }}">

                                        @error('ano_terminacion_colegio')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </section>

                        </div>
                    </div>

                    <!-- Botones -->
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
