```php
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIGE | Resumen del estudiante</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    <div class="container py-5">

        {{-- ENCABEZADO --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2>Resumen del estudiante</h2>
                <p class="text-muted mb-0">
                    Información consolidada del estudiante seleccionado.
                </p>
            </div>

            <a href="{{ route('search') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a consultar
            </a>
        </div>

        {{-- 1. INFORMACIÓN GENERAL --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Información general</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" readonly
                            value="{{ $student->nombre }} {{ $student->primer_apellido }} {{ $student->segundo_apellido }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Documento</label>
                        <input type="text" class="form-control" readonly
                            value="{{ $student->documento ?? 'No registrado' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Correo electrónico</label>
                        <input type="text" class="form-control" readonly
                            value="{{ $student->user->email ?? 'No registrado' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Estado académico</label>
                        <input type="text" class="form-control" readonly
                            value="{{ $student->estado ?? 'No registrado' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Semestre</label>
                        <input type="text" class="form-control" readonly value="No disponible">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Porcentaje de avance</label>
                        <input type="text" class="form-control" readonly value="No disponible">
                    </div>

                </div>
            </div>
        </div>

        {{-- 2. INFORMACIÓN ACADÉMICA --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Información académica</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">PAPA</label>
                        <input type="text" class="form-control" readonly value="No disponible">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Promedio del periodo actual</label>
                        <input type="text" class="form-control" readonly value="No disponible">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cupo de créditos</label>
                        <input type="text" class="form-control" readonly value="No disponible">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cantidad de matrículas</label>
                        <input type="text" class="form-control" readonly
                            value="{{ $student->matriculas ?? 'No registrado' }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estado académico</label>
                        <input type="text" class="form-control" readonly
                            value="{{ $student->estado ?? 'No registrado' }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- 3. TUTORÍAS E INTERVENCIONES --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Tutorías e intervenciones</h5>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Profesor</th>
                            <th>Observación del profesor</th>
                            <th>Observación del estudiante</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(($student->interventions ?? collect()) as $intervention)

                            <tr>
                                <td>{{ $intervention->fecha }}</td>

                                <td>
                                    @if($intervention->teacher)
                                        {{ $intervention->teacher->first_name }}
                                        {{ $intervention->teacher->last_name }}
                                        {{ $intervention->teacher->second_name }}
                                    @else
                                        Sin profesor asignado
                                    @endif
                                </td>

                                <td>
                                    {{ $intervention->observacion_profesor ?? 'Sin observaciones' }}
                                </td>

                                <td>
                                    {{ $intervention->observacion_estudiante ?? 'Sin observaciones' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    No hay intervenciones registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- 4. SOLICITUDES --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Solicitudes del Comité Asesor</h5>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Tipo de solicitud</th>
                            <th>Descripción</th>
                            <th>Decisión</th>
                            <th>Acta</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(($student->requests ?? collect()) as $requestItem)

                            <tr>
                                <td>{{ $requestItem->tipo }}</td>

                                <td>
                                    {{ $requestItem->descripcion ?? 'Sin descripción' }}
                                </td>

                                <td>
                                    {{ $requestItem->decision ?? 'Pendiente' }}
                                </td>

                                <td>
                                    {{ $requestItem->acta ?? 'Sin acta registrada' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
                                    No hay solicitudes registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- 5. TRABAJO DE GRADO --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Trabajo de grado</h5>
            </div>

            <div class="card-body">
                <p class="text-muted mb-0">
                    Información pendiente de conectar con el módulo de trabajos de grado.
                </p>
            </div>

        </div>

        {{-- 6. PRÁCTICA EMPRESARIAL --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Práctica empresarial</h5>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Empresa</th>
                            <th>Profesor asesor</th>
                            <th>Periodo</th>
                            <th>Jefe inmediato</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(($student->practices ?? collect()) as $practice)

                            <tr>
                                <td>{{ $practice->empresa ?? 'No registrada' }}</td>

                                <td>
                                    @if($practice->teacher)
                                        {{ $practice->teacher->first_name }}
                                        {{ $practice->teacher->last_name }}
                                        {{ $practice->teacher->second_name }}
                                    @else
                                        Sin profesor asignado
                                    @endif
                                </td>

                                <td>{{ $practice->periodo ?? 'No registrado' }}</td>

                                <td>{{ $practice->jefe_inmediato ?? 'No registrado' }}</td>

                                <td>{{ $practice->observaciones ?? 'Sin observaciones' }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    No hay prácticas empresariales registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- 7. INTERACCIÓN INTERDISCIPLINAR --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Interacción interdisciplinar</h5>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Información de la interacción</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(($student->interdisciplinaryInteractions ?? collect()) as $interaction)

                            <tr>
                                <td>
                                    {{ $interaction->tipo ?? 'Interacción registrada' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td class="text-center">
                                    No hay interacciones registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- 8. PERFIL DE INGRESO Y EGRESO --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Perfil de ingreso y egreso</h5>
            </div>

            <div class="card-body">
                <p class="text-muted mb-0">
                    Información pendiente de conectar con el módulo de perfil de ingreso.
                </p>
            </div>

        </div>

        {{-- 9. REPORTES --}}
        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Reportes</h5>
            </div>

            <div class="card-body">

                <p class="text-muted">
                    Las opciones de descarga estarán disponibles cuando se implemente
                    la generación de reportes.
                </p>

                <button type="button" class="btn btn-danger" disabled>
                    <i class="fas fa-file-pdf"></i> Descargar PDF
                </button>

                <button type="button" class="btn btn-success" disabled>
                    <i class="fas fa-file-excel"></i> Descargar Excel
                </button>

            </div>
        </div>

        {{-- VOLVER --}}
        <div class="text-center mb-4">
            <a href="{{ route('search') }}" class="btn btn-secondary">
                Volver a consultar estudiantes
            </a>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```
