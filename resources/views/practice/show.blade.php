
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTEGRA - Detalle de la práctica</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Detalle de la práctica empresarial</h2>

            <a href="{{ route('practice.index') }}" class="btn btn-secondary">
                Volver
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header text-white" style="background-color: #781d2b;">
                <h5 class="mb-0">Información de la práctica</h5>
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Estudiante</label>
                        <p class="form-control bg-light">
                            {{ $practice->student->nombre ?? 'No registrado' }}
                            {{ $practice->student->primer_apellido ?? '' }}
                            {{ $practice->student->segundo_apellido ?? '' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Documento del estudiante</label>
                        <p class="form-control bg-light">
                            {{ $practice->student->documento ?? 'No registrado' }}
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Empresa</label>
                        <p class="form-control bg-light">
                            {{ $practice->empresa ?? 'No registrado' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Profesor asesor</label>
                        <p class="form-control bg-light">
                            {{ $practice->teacher->first_name ?? '' }}
                            {{ $practice->teacher->second_name ?? '' }}
                            {{ $practice->teacher->last_name ?? 'No asignado' }}
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Período</label>
                        <p class="form-control bg-light">
                            {{ $practice->periodo ?? 'No registrado' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jefe inmediato</label>
                        <p class="form-control bg-light">
                            {{ $practice->jefe_inmediato ?? 'Pendiente por registrar' }}
                        </p>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Actividades realizadas</label>
                    <div class="form-control bg-light" style="min-height: 100px; white-space: pre-wrap;">{{ $practice->actividades ?? 'Pendiente por registrar' }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Observaciones</label>
                    <div class="form-control bg-light" style="min-height: 100px; white-space: pre-wrap;">{{ $practice->observaciones ?? 'Pendiente por registrar' }}</div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('practice.edit', $practice->id) }}" class="btn btn-warning">
                        Editar información
                    </a>

                    <a href="{{ route('practice.index') }}" class="btn btn-secondary">
                        Regresar
                    </a>
                </div>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
