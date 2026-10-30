
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIGE - Registrar estudiante</title>

    <!-- Bootstrap y estilos del proyecto -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    <div class="container-fluid px-3 px-lg-5 py-4">

        <!-- Título -->
        <div class="bg-white p-4 mb-4 shadow-sm"
             style="border-left: 5px solid #781d2b;">

            <h3 class="mb-1">Registrar estudiante</h3>

            <p class="text-muted mb-0">
                Complete la información para registrar un nuevo estudiante.
            </p>

        </div>

        <!-- Formulario de registro -->
        <div class="card shadow-sm border-0">

            <div class="card-header text-white" style="background-color: #50121c;">
                <h5 class="mb-0">Información del estudiante</h5>
            </div>

            <div class="card-body p-4">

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

                <form action="{{ route('students.store') }}" method="POST">

                    @csrf

                    <div class="row g-4">

                        <!-- INFORMACIÓN PERSONAL -->
                        <div class="col-12">
                            <h5 class="mb-3" style="color: #50121c;">
                                Información personal
                            </h5>
                            <hr>
                        </div>

                        <!-- Usuario -->
                        <div class="col-md-6">
                            <label for="id_usuario" class="form-label">Usuario</label>

                            <select name="id_usuario" id="id_usuario" class="form-select">
                                <option value="">Seleccione un usuario</option>

                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('id_usuario') == $user->id ? 'selected' : '' }}>
                                        {{ $user->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Documento -->
                        <div class="col-md-6">
                            <label for="documento" class="form-label">Documento de identidad</label>

                            <input type="text" name="documento" id="documento"
                                   class="form-control" value="{{ old('documento') }}">
                        </div>

                        <!-- Nombre -->
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre</label>

                            <input type="text" name="nombre" id="nombre"
                                   class="form-control" value="{{ old('nombre') }}">
                        </div>

                        <!-- Primer apellido -->
                        <div class="col-md-6">
                            <label for="primer_apellido" class="form-label">Primer apellido</label>

                            <input type="text" name="primer_apellido" id="primer_apellido"
                                   class="form-control" value="{{ old('primer_apellido') }}">
                        </div>

                        <!-- Segundo apellido -->
                        <div class="col-md-6">
                            <label for="segundo_apellido" class="form-label">Segundo apellido</label>

                            <input type="text" name="segundo_apellido" id="segundo_apellido"
                                   class="form-control" value="{{ old('segundo_apellido') }}">
                        </div>

                        <!-- Fecha de nacimiento -->
                        <div class="col-md-6">
                            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>

                            <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                                   class="form-control" value="{{ old('fecha_nacimiento') }}">
                        </div>

                        <!-- Sexo -->
                        <div class="col-md-6">
                            <label for="sexo" class="form-label">Sexo</label>

                            <input type="text" name="sexo" id="sexo"
                                   class="form-control" value="{{ old('sexo') }}">
                        </div>

                        <!-- Género -->
                        <div class="col-md-6">
                            <label for="genero" class="form-label">Género</label>

                            <input type="text" name="genero" id="genero"
                                   class="form-control" value="{{ old('genero') }}">
                        </div>


                        <!-- INFORMACIÓN INSTITUCIONAL -->
                        <div class="col-12 mt-4">
                            <h5 class="mb-3" style="color: #50121c;">
                                Información institucional
                            </h5>
                            <hr>
                        </div>

                        <!-- Correo -->
                        <div class="col-md-6">
                            <label for="correo" class="form-label">Correo institucional</label>

                            <input type="email" name="correo" id="correo"
                                   class="form-control" value="{{ old('correo') }}">
                        </div>

                        <!-- Login -->
                        <div class="col-md-6">
                            <label for="login" class="form-label">Login institucional</label>

                            <input type="text" name="login" id="login"
                                   class="form-control" value="{{ old('login') }}">
                        </div>

                        <!-- Estado -->
                        <div class="col-md-6">
                            <label for="estado" class="form-label">Estado</label>

                            <select name="estado" id="estado" class="form-select">
                                <option value="">Seleccione una opción</option>

                                <option value="Activo" {{ old('estado') == 'Activo' ? 'selected' : '' }}>
                                    Activo
                                </option>

                                <option value="Inactivo" {{ old('estado') == 'Inactivo' ? 'selected' : '' }}>
                                    Inactivo
                                </option>
                            </select>
                        </div>

                        <!-- Estrato -->
                        <div class="col-md-6">
                            <label for="estrato" class="form-label">Estrato</label>

                            <input type="number" name="estrato" id="estrato"
                                   class="form-control" value="{{ old('estrato') }}">
                        </div>

                        <!-- PBM -->
                        <div class="col-md-6">
                            <label for="PBM" class="form-label">PBM</label>

                            <input type="text" name="PBM" id="PBM"
                                   class="form-control" value="{{ old('PBM') }}">
                        </div>

                        <!-- Matrículas -->
                        <div class="col-md-6">
                            <label for="matriculas" class="form-label">Matrículas</label>

                            <input type="number" name="matriculas" id="matriculas"
                                   class="form-control" value="{{ old('matriculas') }}">
                        </div>


                        <!-- INFORMACIÓN DE ADMISIÓN -->
                        <div class="col-12 mt-4">
                            <h5 class="mb-3" style="color: #50121c;">
                                Información de admisión
                            </h5>
                            <hr>
                        </div>

                        <!-- Acceso -->
                        <div class="col-md-6">
                            <label for="acceso" class="form-label">Acceso</label>

                            <select name="acceso" id="acceso" class="form-select">
                                <option value="">Seleccione una opción</option>

                                <option value="Examen de Admisión/Traslado"
                                    {{ old('acceso') == 'Examen de Admisión/Traslado' ? 'selected' : '' }}>
                                    Examen de Admisión/Traslado
                                </option>

                                <option value="Otro"
                                    {{ old('acceso') == 'Otro' ? 'selected' : '' }}>
                                    Otro
                                </option>
                            </select>
                        </div>

                        <!-- Subacceso -->
                        <div class="col-md-6">
                            <label for="subacceso" class="form-label">Subacceso</label>

                            <select name="subacceso" id="subacceso" class="form-select">
                                <option value="">Seleccione una opción</option>

                                <option value="PAES – INDÍGENA"
                                    {{ old('subacceso') == 'PAES – INDÍGENA' ? 'selected' : '' }}>
                                    PAES – INDÍGENA
                                </option>

                                <option value="PAES - MEJOR BACHILLER"
                                    {{ old('subacceso') == 'PAES - MEJOR BACHILLER' ? 'selected' : '' }}>
                                    PAES - MEJOR BACHILLER
                                </option>

                                <option value="PAES – MUNICIPIO"
                                    {{ old('subacceso') == 'PAES – MUNICIPIO' ? 'selected' : '' }}>
                                    PAES – MUNICIPIO
                                </option>

                                <option value="PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL"
                                    {{ old('subacceso') == 'PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL' ? 'selected' : '' }}>
                                    PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL
                                </option>

                                <option value="PAET – MANIZALES"
                                    {{ old('subacceso') == 'PAET – MANIZALES' ? 'selected' : '' }}>
                                    PAET – MANIZALES
                                </option>

                                <option value="PEAMA – AMAZONÍA"
                                    {{ old('subacceso') == 'PEAMA – AMAZONÍA' ? 'selected' : '' }}>
                                    PEAMA – AMAZONÍA
                                </option>

                                <option value="PEAMA – ORINOQUÍA"
                                    {{ old('subacceso') == 'PEAMA – ORINOQUÍA' ? 'selected' : '' }}>
                                    PEAMA – ORINOQUÍA
                                </option>

                                <option value="PEAMA - TUMACO"
                                    {{ old('subacceso') == 'PEAMA - TUMACO' ? 'selected' : '' }}>
                                    PEAMA - TUMACO
                                </option>

                                <option value="REGULAR DE PREGRADO"
                                    {{ old('subacceso') == 'REGULAR DE PREGRADO' ? 'selected' : '' }}>
                                    REGULAR DE PREGRADO
                                </option>

                                <option value="VÍCTIMAS DEL CONFLICTO ARMADO"
                                    {{ old('subacceso') == 'VÍCTIMAS DEL CONFLICTO ARMADO' ? 'selected' : '' }}>
                                    VÍCTIMAS DEL CONFLICTO ARMADO
                                </option>

                                <option value="No aplica"
                                    {{ old('subacceso') == 'No aplica' ? 'selected' : '' }}>
                                    No aplica
                                </option>
                            </select>
                        </div>

                        <!-- Tipo de colegio -->
                        <div class="col-md-6">
                            <label for="tipo_colegio" class="form-label">Tipo de colegio</label>

                            <select name="tipo_colegio" id="tipo_colegio" class="form-select">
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
                        </div>

                        <!-- Año de terminación del colegio -->
                        <div class="col-md-6">
                            <label for="ano_terminacion_colegio" class="form-label">
                                Año de terminación del colegio
                            </label>

                            <input type="number" name="ano_terminacion_colegio"
                                   id="ano_terminacion_colegio" class="form-control"
                                   value="{{ old('ano_terminacion_colegio') }}">
                        </div>


                        <!-- BOTONES -->
                        <div class="col-12 mt-4">
                            <hr>

                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                                    Volver
                                </a>

                                <button type="reset" class="btn btn-outline-secondary">
                                    Limpiar
                                </button>

                                <button type="submit" class="btn text-white"
                                        style="background-color: #50121c;">
                                    Registrar estudiante
                                </button>

                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
