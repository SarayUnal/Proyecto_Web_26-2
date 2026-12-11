
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INTEGRA | Perfil de Ingreso y Egreso</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    @php
        $rol = auth()->user()->role->nombre ?? '';
        $esDireccion = $rol === 'Dirección';
        $esEstudiante = $rol === 'Estudiante';
        $esProfesor = $rol === 'Profesor';

        $puedeVerDatosCompletos = $esDireccion || $esEstudiante;
    @endphp

    <main class="container-fluid px-3 px-lg-5 py-4">

        <div class="bg-white rounded shadow-sm p-4 mb-4"
            style="border-left: 8px solid #781d2b;">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                        Perfil de Ingreso y Egreso
                    </h1>

                    <p class="text-secondary mb-0">
                        Consulta y administra la información académica y complementaria de los estudiantes.
                    </p>
                </div>

                <div class="index-page-actions">

                    @if ($esDireccion || $esEstudiante)
                        <a href="{{ route('admission.create') }}"
                            class="btn index-action index-action--register">
                            <i class="fa fa-plus"></i>
                            Registrar perfil
                        </a>
                    @endif

                    <a href="{{ route('inicio') }}" class="btn index-action index-action--home">
                        <i class="fa fa-home"></i>
                        Volver al inicio
                    </a>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3"
                style="background-color: #50121c;">

                <h2 class="h5 fw-bold mb-0">
                    Información de los perfiles de ingreso y egreso
                </h2>

            </div>

            <div class="card-body p-4">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}

                        <button type="button" class="btn-close"
                            data-bs-dismiss="alert" aria-label="Cerrar">
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}

                        <button type="button" class="btn-close"
                            data-bs-dismiss="alert" aria-label="Cerrar">
                        </button>
                    </div>
                @endif
{{-- RESUMEN DE IMPORTACIÓN --}}
@if (session('import_resumen'))

    @php
        $resumen = session('import_resumen');
        $erroresImportacion = session('import_errores', []);
    @endphp

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header text-white"
            style="background-color: #50121c;">

            <h5 class="mb-0">
                <i class="fa fa-file-import me-2"></i>
                Resumen de importación
            </h5>

        </div>

        <div class="card-body">

            <div class="row g-3 mb-4">

                {{-- IMPORTADOS --}}
                <div class="col-md-4">

                    <div class="card border-success h-100">

                        <div class="card-body text-center">

                            <h6 class="text-success fw-bold">
                                Nuevos perfiles
                            </h6>

                            <h2 class="text-success fw-bold">
                                {{ $resumen['importados'] }}
                            </h2>

                        </div>

                    </div>

                </div>

                {{-- ACTUALIZADOS --}}
                <div class="col-md-4">

                    <div class="card border-primary h-100">

                        <div class="card-body text-center">

                            <h6 class="text-primary fw-bold">
                                Perfiles actualizados
                            </h6>

                            <h2 class="text-primary fw-bold">
                                {{ $resumen['actualizados'] }}
                            </h2>

                        </div>

                    </div>

                </div>

                {{-- OMITIDOS --}}
                <div class="col-md-4">

                    <div class="card border-danger h-100">

                        <div class="card-body text-center">

                            <h6 class="text-danger fw-bold">
                                Filas omitidas
                            </h6>

                            <h2 class="text-danger fw-bold">
                                {{ $resumen['omitidos'] }}
                            </h2>

                        </div>

                    </div>

                </div>

            </div>

            {{-- DETALLE DE ERRORES --}}
            @if (!empty($erroresImportacion))

                <div class="alert alert-warning">

                    <h5 class="fw-bold mb-2">
                        <i class="fa fa-exclamation-triangle me-2"></i>
                        Registros que no pudieron procesarse
                    </h5>

                    <p class="mb-0">
                        Se encontraron {{ count($erroresImportacion) }}
                        filas que no pudieron importarse.
                        Revisa los motivos a continuación.
                    </p>

                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover align-middle">

                        <thead class="table-dark">

                            <tr>
                                <th class="text-center">Fila Excel</th>
                                <th class="text-center">Documento</th>
                                <th>Motivo</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($erroresImportacion as $errorImportacion)

                                <tr>

                                    <td class="text-center">
                                        {{ $errorImportacion['fila'] }}
                                    </td>

                                    <td class="text-center">
                                        {{ $errorImportacion['documento'] }}
                                    </td>

                                    <td>
                                        {{ $errorImportacion['motivo'] }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="alert alert-success mb-0">

                    <i class="fa fa-check-circle me-2"></i>

                    Todos los registros fueron procesados
                    sin filas omitidas.

                </div>

            @endif

        </div>

    </div>

@endif

{{-- BUSCADOR Y FILTROS: SOLO DIRECCIÓN --}}
@if ($esDireccion)
    <div class="card border-0 shadow-sm mb-4"
        style="border-left: 5px solid #781d2b !important;">

        <div class="card-body">

            <h5 class="fw-bold mb-3" style="color: #781d2b;">
                <i class="fa fa-search me-2"></i>
                Buscar perfiles
            </h5>

            <form action="{{ route('admission.index') }}" method="GET"
                id="formFiltrosAdmission">

                <div class="row g-3 align-items-end">

                    {{-- DOCUMENTO --}}
                    <div class="col-md-4">
                        <label for="documento" class="form-label fw-semibold">
                            Documento
                        </label>

                        <input type="text" id="documento" name="documento"
                            class="form-control"
                            placeholder="Ingrese el documento"
                            value="{{ $filtros['documento'] }}">
                    </div>
                                        {{-- DEPARTAMENTO --}}
                    <div class="col-md-4">
                        <label for="departamento" class="form-label fw-semibold">
                            Departamento
                        </label>

                        <select name="departamento" id="departamento"
                            class="form-select">
                            <option value="">Todos los departamentos</option>
                        </select>
                    </div>

                    {{-- CIUDAD --}}
                    <div class="col-md-4">
                        <label for="ciudad" class="form-label fw-semibold">
                            Ciudad
                        </label>

                        <select name="ciudad" id="ciudad"
                            class="form-select">
                            <option value="">Todas las ciudades</option>
                        </select>
                    </div>



                    {{-- BOTONES --}}
                    <div class="col-12 d-flex flex-wrap gap-2">

                        <button type="submit" class="btn text-white"
                            style="background-color: #781d2b;">
                            <i class="fa fa-search me-1"></i>
                            Buscar
                        </button>

                        <a href="{{ route('admission.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="fa fa-eraser me-1"></i>
                            Limpiar filtros
                        </a>

                    </div>

                </div>
            </form>

        </div>
    </div>
@endif

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>

                            <tr class="text-center text-white">
                                <th colspan="3" class="text-white" style="background-color: #50121c;">
                                    Información del estudiante
                                </th>

                                <th colspan="4" class="text-white" style="background-color: #781d2b;">
                                    a. Académico
                                </th>

                                @if ($puedeVerDatosCompletos)
                                    <th colspan="9" class="text-white" style="background-color: #50121c;">
                                        b. Psico-social
                                    </th>

                                    <th colspan="2" class="text-white" style="background-color: #781d2b;">
                                        c. Pruebas Saber PRO
                                    </th>
                                @endif

                                <th rowspan="2" style="background-color: #343a40;">
                                    Acciones
                                </th>
                            </tr>

                            <tr class="table-light">

                                <th>ID</th>
                                <th>Documento</th>
                                <th>Nombre completo</th>

                                <!-- a. Académico -->
                                <th>Nombre del colegio</th>
                                <th>Puntaje Saber 11</th>
                                <th>Puntaje total examen de admisión</th>
                                <th>Puesto en examen de admisión</th>

                                @if ($puedeVerDatosCompletos)

                                    <!-- b. Psico-social -->
                                    <th>Ciudad de origen</th>
                                    <th>Departamento de origen</th>
                                    <th>Resultados pruebas OSO</th>
                                    <th>Resultados salud mental</th>
                                    <th>Resultados salud física</th>
                                    <th>Discapacidad</th>
                                    <th>Patologías / enfermedades de base</th>
                                    <th>Fecha del registro de patologías</th>
                                    <th>Hobby formal</th>

                                    <!-- c. Pruebas Saber PRO -->
                                    <th>Fecha de presentación</th>
                                    <th>Resultados</th>

                                @endif

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($admission as $profile)

                                <tr>

                                    <!-- Información del estudiante -->
                                    <td>{{ $profile->id }}</td>

                                    <td>
                                        {{ $profile->student->documento ?? 'No registrado' }}
                                    </td>

                                    <td>
                                        {{ $profile->student->nombre ?? '' }}
                                        {{ $profile->student->primer_apellido ?? '' }}
                                        {{ $profile->student->segundo_apellido ?? '' }}
                                    </td>

                                    <!-- a. Académico -->
                                    <td>{{ $profile->school ?? 'No registrado' }}</td>

                                    <td>{{ $profile->saber11_score ?? 'No registrado' }}</td>

                                    <td>{{ $profile->admission_score ?? 'Pendiente' }}</td>

                                    <td>{{ $profile->admission_rank ?? 'Pendiente' }}</td>

                                    @if ($puedeVerDatosCompletos)

                                        <!-- b. Psico-social -->
                                        <td>{{ $profile->origin_city ?? 'Pendiente' }}</td>

                                        <td>{{ $profile->origin_department ?? 'Pendiente' }}</td>

                                        <td>{{ $profile->oso_results ?? 'No registrado' }}</td>

                                        <td>{{ $profile->mental_health ?? 'No registrado' }}</td>

                                        <td>{{ $profile->physical_health ?? 'No registrado' }}</td>

                                        <td>{{ $profile->disability ?? 'No registrado' }}</td>

                                        <td>{{ $profile->pathologies ?? 'No registrado' }}</td>

                                        <td>
                                            @if ($profile->pathologies_registration_date)
                                                {{ \Carbon\Carbon::parse($profile->pathologies_registration_date)->format('d/m/Y') }}
                                            @else
                                                No registrado
                                            @endif
                                        </td>

                                        <td>{{ $profile->formal_hobby ?? 'No registrado' }}</td>

                                        <!-- c. Pruebas Saber PRO -->
                                        <td>
                                            @if ($profile->saberpro_date)
                                                {{ \Carbon\Carbon::parse($profile->saberpro_date)->format('d/m/Y') }}
                                            @else
                                                No registrado
                                            @endif
                                        </td>

                                        <td>{{ $profile->saberpro_results ?? 'No registrado' }}</td>

                                    @endif

                                    <!-- Acciones -->
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">

                                            @if ($esDireccion || $esEstudiante)
                                                <a href="{{ route('admission.edit', $profile->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit"></i>
                                                    Modificar
                                                </a>
                                            @endif

                                            @if ($esProfesor)
                                                <span class="badge bg-secondary">
                                                    Solo consulta
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

@empty

    <tr>
        <td colspan="{{ $puedeVerDatosCompletos ? 20 : 8 }}"
            class="text-center text-secondary py-4">

            @if ($esDireccion && (
                $filtros['documento'] !== '' ||
                $filtros['departamento'] !== '' ||
                $filtros['ciudad'] !== ''
            ))

                <i class="fa fa-search fa-2x mb-2"></i>
                <br>
                No se encontraron perfiles que coincidan con los filtros.

            @else

                No hay perfiles de ingreso y egreso registrados.

            @endif

        </td>
    </tr>

@endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@if ($esDireccion)
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const ciudadSelect = document.getElementById('ciudad');
    const departamentoSelect = document.getElementById('departamento');

    if (!ciudadSelect || !departamentoSelect) return;

    const ciudadInicial = @json($filtros['ciudad']);
    const departamentoInicial = @json($filtros['departamento']);

    let municipios = [];

    try {
        const respuesta = await fetch(
            "{{ asset('data/municipios-colombia.json') }}"
        );

        if (!respuesta.ok) {
            throw new Error('No se pudo cargar el catálogo de municipios.');
        }

        const datos = await respuesta.json();

        // Solo registros cuyo nivel corresponde a municipios.
        municipios = datos
            .filter(item => item.level === 2)
            .map(item => ({
                id: item.id,
                ciudad: item.name.local,
                departamento: item.parent.name.local
            }))
            .sort((a, b) => a.ciudad.localeCompare(b.ciudad, 'es'));

        // Obtener todos los departamentos del catálogo.
        const departamentos = [...new Set(
            municipios.map(item => item.departamento)
        )].sort((a, b) => a.localeCompare(b, 'es'));

        function cargarDepartamentos(departamentoSeleccionado = '') {

            departamentoSelect.innerHTML = '';

            const opcionInicial = document.createElement('option');
            opcionInicial.value = '';
            opcionInicial.textContent = 'Todos los departamentos';
            departamentoSelect.appendChild(opcionInicial);

            departamentos.forEach(departamento => {

                const opcion = document.createElement('option');
                opcion.value = departamento;
                opcion.textContent = departamento;

                if (departamento === departamentoSeleccionado) {
                    opcion.selected = true;
                }

                departamentoSelect.appendChild(opcion);
            });
        }

        function cargarCiudades(departamento = '', ciudadSeleccionada = '') {

            ciudadSelect.innerHTML = '';

            const opcionInicial = document.createElement('option');
            opcionInicial.value = '';
            opcionInicial.textContent = 'Todas las ciudades';
            ciudadSelect.appendChild(opcionInicial);

            const lista = departamento
                ? municipios.filter(item => item.departamento === departamento)
                : municipios;

            lista.forEach(item => {

                const opcion = document.createElement('option');
                opcion.value = item.ciudad;
                opcion.textContent = item.ciudad;
                opcion.dataset.departamento = item.departamento;

                if (item.ciudad === ciudadSeleccionada &&
                    item.departamento === departamento) {
                    opcion.selected = true;
                }

                ciudadSelect.appendChild(opcion);
            });
        }

        // Carga inicial conservando los filtros enviados por Laravel.
        cargarDepartamentos(departamentoInicial);
        cargarCiudades(departamentoInicial, ciudadInicial);

        // Al seleccionar ciudad, se actualiza el departamento.
        ciudadSelect.addEventListener('change', function () {

            const opcion = this.options[this.selectedIndex];
            const departamento = opcion.dataset.departamento || '';

            cargarDepartamentos(departamento);

            if (departamento) {
                cargarCiudades(departamento, this.value);
            } else {
                cargarCiudades();
            }
        });

        // Al seleccionar departamento, se filtran las ciudades.
        departamentoSelect.addEventListener('change', function () {

            cargarCiudades(this.value);
        });

    } catch (error) {
        console.error('Error al cargar municipios:', error);

        ciudadSelect.innerHTML =
            '<option value="">Error al cargar las ciudades</option>';

        departamentoSelect.innerHTML =
            '<option value="">Error al cargar departamentos</option>';
    }
});
</script>
@endif

</body>
</html>
