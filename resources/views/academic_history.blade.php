
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Historial Académico</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .academic-container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .academic-title {
            margin-bottom: 25px;
            color: #222;
        }

        .academic-filter {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .accordion-item {
            margin-bottom: 12px;
            border: 1px solid #ddd !important;
            border-radius: 8px !important;
            overflow: hidden;
        }

        .accordion-button {
            font-size: 15px;
            font-weight: 500;
            padding: 18px 20px;
        }

        .accordion-button:not(.collapsed) {
            background-color: #f1f3f5;
            color: #222;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: #ddd;
        }

        .academic-period {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .academic-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #444;
        }

        .academic-field input {
            background-color: #f8f9fa;
        }

        .academic-empty {
            padding: 25px;
            text-align: center;
            background: white;
            border-radius: 8px;
            color: #666;
        }

        .academic-actions {
            margin-top: 25px;
        }

        .search-description {
            display: block;
            margin-top: 7px;
        }
    </style>
</head>

<body>

    @include('partials.header')

    <main class="academic-container">

        <h1 class="academic-title">Historial Académico</h1>


        {{-- FILTRO DE AÑO PARA DIRECCIÓN Y ESTUDIANTE --}}
        @if (in_array($rol, ['Dirección', 'Estudiante']))

            <section class="academic-filter">

                <form method="GET" action="{{ route('academic_history') }}">

                    <div class="row align-items-center">

                        <div class="col-md-3">

                            <label for="anio" class="form-label fw-bold">
                                Consultar año:
                            </label>

                        </div>

                        <div class="col-md-4">

                            <select name="anio"
                                    id="anio"
                                    class="form-select"
                                    onchange="this.form.submit()">

                                @foreach ($anios as $year)

                                    <option value="{{ $year }}"
                                        {{ (int) $anio === (int) $year ? 'selected' : '' }}>

                                        {{ $year }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </form>

            </section>

        @endif


        {{-- BUSCADOR POR DOCUMENTO: DIRECCIÓN Y PROFESOR --}}
        @if ($rol !== 'Estudiante')

            <section class="academic-filter">

                <label for="buscarDocumento" class="form-label fw-bold">
                    Buscar estudiante por documento:
                </label>

                <div class="input-group">

                    <input
                        type="text"
                        id="buscarDocumento"
                        class="form-control"
                        placeholder="Ingrese el número de documento..."
                        autocomplete="off"
                    >

                    <button
                        type="button"
                        id="btnBuscarDocumento"
                        class="btn btn-primary">

                        Buscar

                    </button>

                    <button
                        type="button"
                        id="btnLimpiarDocumento"
                        class="btn btn-secondary">

                        Limpiar

                    </button>

                </div>

                <small class="text-muted search-description">
                    Ingrese el documento y presione Buscar para consultar los registros.
                </small>

            </section>

        @endif


        {{-- LISTADO DEL HISTORIAL ACADÉMICO --}}
        @if (count($historial) > 0)

            <div class="accordion" id="academicAccordion">

                @foreach ($historial as $indice => $registro)

                    <div class="accordion-item registro-academico"
                         data-documento="{{ $registro['DOCUMENTO'] ?? '' }}">

                        <h2 class="accordion-header" id="heading{{ $indice }}">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse{{ $indice }}"
                                    aria-expanded="false"
                                    aria-controls="collapse{{ $indice }}">

                                <span>

                                    <strong>
                                        {{ $registro['DOCUMENTO'] ?? 'Sin documento' }}
                                    </strong>

                                    -

                                    {{ $registro['NOMBRE_LEGAL'] ?? '' }}
                                    {{ $registro['APELLIDO1_LEGAL'] ?? '' }}
                                    {{ $registro['APELLIDO2_LEGAL'] ?? '' }}

                                </span>

                            </button>

                        </h2>


                        <div id="collapse{{ $indice }}"
                             class="accordion-collapse collapse"
                             aria-labelledby="heading{{ $indice }}"
                             data-bs-parent="#academicAccordion">

                            <div class="accordion-body">

                                <h3 class="academic-period">

                                    Periodo:
                                    {{ $registro['PERIODO_CONSULTADO'] ?? 'No disponible' }}

                                </h3>

                                <div class="row g-3">

                                    <div class="col-md-6 academic-field">

                                        <label>PAPA:</label>

                                        <input type="text"
                                               class="form-control"
                                               readonly
                                               value="{{ $registro['PAPA'] ?? 'No disponible' }}">

                                    </div>


                                    <div class="col-md-6 academic-field">

                                        <label>Promedio del periodo actual:</label>

                                        <input type="text"
                                               class="form-control"
                                               readonly
                                               value="{{ $registro['PROMEDIO_ACTUAL'] ?? 'No disponible' }}">

                                    </div>


                                    <div class="col-md-6 academic-field">

                                        <label>Cupo de créditos:</label>

                                        <input type="text"
                                               class="form-control"
                                               readonly
                                               value="{{ $registro['CUPO_CREDITOS'] ?? 'No disponible' }}">

                                    </div>


                                    <div class="col-md-6 academic-field">

                                        <label>Porcentaje de avance:</label>

                                        <input type="text"
                                               class="form-control"
                                               readonly
                                               value="{{ $registro['PORCENTAJE_AVANCE'] ?? 'No disponible' }}%">

                                    </div>


                                    <div class="col-md-6 academic-field">

                                        <label>Cantidad de matrículas:</label>

                                        <input type="text"
                                               class="form-control"
                                               readonly
                                               value="{{ $registro['CANTIDAD_MATRICULAS'] ?? 'No disponible' }}">

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- MENSAJE CUANDO NO HAY RESULTADOS DE BÚSQUEDA --}}
            <div id="sinResultados"
                 class="academic-empty"
                 style="display: none;">

                No se encontraron registros con ese documento.

            </div>

        @else

    <div class="academic-empty">

        <h5>No hay registros de historia académica</h5>

        <p class="mb-0">
            No se encontraron registros para el año {{ $anio }}
            (semestres 1 y 2).
        </p>

    </div>

@endif


        {{-- BOTÓN VOLVER --}}
        <div class="academic-actions">

            <a href="{{ url('/') }}" class="btn btn-primary">
                ← Volver
            </a>

        </div>

    </main>

    @include('partials.footer')


    {{-- JAVASCRIPT BOOTSTRAP 5 --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    {{-- FUNCIONALIDAD DEL BUSCADOR --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const buscador = document.getElementById('buscarDocumento');

            const botonBuscar = document.getElementById('btnBuscarDocumento');

            const botonLimpiar = document.getElementById('btnLimpiarDocumento');

            const registros = document.querySelectorAll('.registro-academico');

            const mensaje = document.getElementById('sinResultados');


            // Si el usuario es estudiante, no existe el buscador.
            if (!buscador || !botonBuscar || !botonLimpiar) {
                return;
            }


            // FUNCIÓN PARA BUSCAR POR DOCUMENTO
            function buscarDocumento() {

                const documentoBuscado = buscador.value.trim().toLowerCase();

                let encontrados = 0;

                registros.forEach(function (registro) {

                    const documento = registro.dataset.documento.toLowerCase();

                    if (documento.includes(documentoBuscado)) {

                        registro.style.display = '';

                        encontrados++;

                    } else {

                        registro.style.display = 'none';

                    }

                });


                // Mostrar u ocultar mensaje
                if (mensaje) {

                    mensaje.style.display = encontrados === 0 ? 'block' : 'none';

                }

            }


            // BOTÓN BUSCAR
            botonBuscar.addEventListener('click', buscarDocumento);


            // BUSCAR CON ENTER
            buscador.addEventListener('keydown', function (event) {

                if (event.key === 'Enter') {

                    event.preventDefault();

                    buscarDocumento();

                }

            });


            // BOTÓN LIMPIAR
            botonLimpiar.addEventListener('click', function () {

                buscador.value = '';

                registros.forEach(function (registro) {

                    registro.style.display = '';

                });

                if (mensaje) {

                    mensaje.style.display = 'none';

                }

            });

        });
    </script>

</body>
</html>

