
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Solicitudes Comité Asesor</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-index.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <div class="mb-4">
            <h1 class="page-title">Solicitudes Comité Asesor</h1>

            <p class="subtitle">
                Registro, consulta y seguimiento de las solicitudes realizadas
                ante el Comité Asesor o el Consejo de Facultad.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Botones -->
        <div class="index-page-actions mb-4">

                <a href="{{ route('requests.create') }}"
                    class="btn index-action index-action--register">
                    <i class="fa fa-plus"></i>
                    Registrar solicitud
                </a>

                <a href="{{ route('inicio') }}"
                    class="btn index-action index-action--home">
                    <i class="fa fa-home"></i>
                    Volver al inicio
                </a>

        </div>

      {{-- BUSCADOR DE SOLICITUDES: SOLAMENTE DIRECCIÓN --}}
@if ($esDireccion)

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">
                <i class="fa fa-search"></i>
                Buscar solicitudes
            </h5>

            <form action="{{ route('requests.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    {{-- Documento del estudiante --}}
                    <div class="col-md-5">
                        <label for="documento" class="form-label">
                            Documento del estudiante
                        </label>

                        <input
                            type="text"
                            name="documento"
                            id="documento"
                            class="form-control"
                            placeholder="Ingrese el documento"
                            value="{{ $documento ?? '' }}"
                        >
                    </div>

                    {{-- Tipo de solicitud --}}
                    <div class="col-md-5">
                        <label for="tipo" class="form-label">
                            Tipo de solicitud
                        </label>

                        <select name="tipo" id="tipo" class="form-select">
                            <option value="">Todos los tipos</option>

                            @foreach ($tiposPermitidos as $tipo)
                                <option
                                    value="{{ $tipo }}"
                                    {{ ($filtroTipo ?? '') == $tipo ? 'selected' : '' }}
                                >
                                    {{ $tipo }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Buscar --}}
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa fa-search"></i>
                            Buscar
                        </button>
                    </div>

                    <div class="col-12">
                        <a href="{{ route('requests.index') }}"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="fa fa-refresh"></i>
                            Limpiar filtros
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

@endif
@if ($esDireccion)

    <!-- ESTADÍSTICAS DE SOLICITUDES -->
    <div class="card student-card mb-4">

        <div class="card-header student-card-header">
            <h4 class="mb-0">
                Estadísticas de solicitudes
            </h4>
        </div>

        <div class="card-body p-4">

            <div class="row mb-4">

                <div class="col-md-4">

            <h5 class="mb-3" style="color: #781d2b;">
               Número de Solicitudes
            </h5>
                        <h2 class="mb-0 fw-bold">
                            {{ $totalSolicitudes }}
                        </h2>

                    </div>

                </div>

            </div>

            <h5 class="mb-3" style="color: #781d2b;">
                Solicitudes más frecuentes
            </h5>

            <div style="position: relative; height: 390px;">

                <canvas id="solicitudesChart"></canvas>

            </div>

        </div>

    </div>

@endif

        <!-- Listado -->
        <div class="card student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">
                    {{ auth()->user()->role->nombre === 'Dirección'
                        ? 'Solicitudes registradas'
                        : 'Mis solicitudes registradas' }}
                </h4>
            </div>

            <div class="card-body">

                @forelse ($requests as $requestItem)

                    <div class="border rounded p-3 mb-3">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                            <div>
                                <h5 class="mb-2">
                                    Solicitud #{{ $requestItem->id }}
                                </h5>

                                <p class="mb-1">
                                    <strong>Tipo:</strong>
                                    {{ $requestItem->tipo }}
                                </p>

                                @if (auth()->user()->role->nombre === 'Dirección')
                                    <p class="mb-1">
                                        <strong>Estudiante:</strong>

                                        @if ($requestItem->student)
                                            {{ $requestItem->student->nombre }}
                                            {{ $requestItem->student->primer_apellido }}
                                            {{ $requestItem->student->segundo_apellido }}
                                        @else
                                            Sin estudiante
                                        @endif
                                    </p>
                                @endif

                                <p class="mb-1">
                                    <strong>Fecha de registro:</strong>
                                    {{ $requestItem->created_at->format('d/m/Y') }}
                                </p>

                                <p class="mb-1">
                                    <strong>Estado:</strong>

                                    @if ($requestItem->decision)
                                        <span class="badge bg-success">Respondida</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @endif
                                </p>
                            </div>

                            <div class="d-flex flex-wrap gap-2 request-actions">

                                <!-- Desplegar detalles -->
                                <button class="request-action request-action--view"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#detalle{{ $requestItem->id }}">
                                    Ver detalles
                                </button>

                                @if (auth()->user()->role->nombre === 'Dirección')

                                    <a href="{{ route('requests.edit', $requestItem->id) }}"
                                        class="request-action request-action--edit">
                                        Editar
                                    </a>

                                    <form action="{{ route('requests.destroy', $requestItem->id) }}"
                                        method="POST"
                                        class="request-action-form"
                                        onsubmit="return confirm('¿Está seguro de eliminar esta solicitud?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="request-action request-action--delete">
                                            Eliminar
                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                        <!-- Información desplegable -->
                        <div class="collapse mt-3" id="detalle{{ $requestItem->id }}">

                            <div class="card card-body bg-light">

                                <h6>Descripción de la solicitud</h6>

                                <p>{{ $requestItem->descripcion }}</p>

                                <hr>

                                <h6>Soportes adjuntos</h6>

                                @forelse ($requestItem->supports as $soporte)

                                    <p class="mb-2">
                                        <a href="{{ asset('storage/' . $soporte->nombre) }}"
                                            target="_blank">
                                            {{ basename($soporte->nombre) }}
                                        </a>
                                    </p>

                                @empty

                                    <p class="text-muted">
                                        No hay soportes adjuntos.
                                    </p>

                                @endforelse

                                <hr>

                                <h6>Decisión del Comité Asesor</h6>

                                <p>
                                    {{ $requestItem->decision ?? 'Pendiente de respuesta.' }}
                                </p>

                                <h6>Referencia a actas</h6>

                                <p>
                                    {{ $requestItem->acta ?? 'Sin referencia registrada.' }}
                                </p>

                                <h6>Observaciones</h6>

                                <p>
                                    {{ $requestItem->observaciones ?? 'Sin observaciones registradas.' }}
                                </p>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-4">

                        <p>No hay solicitudes registradas.</p>

                        <a href="{{ route('requests.create') }}"
                            class="btn index-action index-action--register">
                            <i class="fa fa-plus"></i>
                            Registrar solicitud
                        </a>

                    </div>

                @endforelse

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

@if ($esDireccion)

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const tipos = @json($estadisticas->pluck('tipo')->values());
        const cantidades = @json($estadisticas->pluck('cantidad')->values());

        const ctx = document.getElementById('solicitudesChart');

        new Chart(ctx, {
            type: 'bar',

            data: {
                labels: tipos,

                datasets: [{
                    label: 'Cantidad de solicitudes',
                    data: cantidades,
                    backgroundColor: '#781d2b',
                    hoverBackgroundColor: '#50121c',
                    borderRadius: 6,
                    barThickness: 24
                }]
            },

            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.raw + ' solicitudes';
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,
                            stepSize: 1
                        }
                    },

                    y: {
                        ticks: {
                            autoSkip: false
                        }
                    }
                }
            }
        });
    </script>

@endif

</body>
</html>
