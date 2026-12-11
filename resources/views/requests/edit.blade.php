
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>INTEGRA | Editar solicitud</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <h1 class="page-title mb-2">Editar solicitud</h1>

        <p class="subtitle mb-4">
            Modificación de la información y respuesta del Comité Asesor.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Por favor, revisa los siguientes errores:</strong>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Información de la solicitud</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('requests.update', $solicitud->id) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <!-- Estudiante -->
                    <div class="mb-3">
                        <label class="form-label">Estudiante</label>

                        <select name="student_id" class="form-select" required>

                            @foreach ($students as $student)

                                <option value="{{ $student->id }}"
                                    {{ old('student_id', $solicitud->student_id) == $student->id ? 'selected' : '' }}>

                                    {{ $student->nombre }}
                                    {{ $student->primer_apellido }}
                                    {{ $student->segundo_apellido }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Tipo -->
                    <div class="mb-3">
                        <label class="form-label">Tipo de solicitud</label>

                        <select name="tipo" class="form-select" required>

                            @php
                                $tipos = [
                                    'Carga mínima',
                                    'Carga máxima',
                                    'Homologación de asignaturas',
                                    'Convalidación de asignaturas',
                                    'Reingreso',
                                    'Traslado',
                                    'Doble Titulación',
                                    'Cancelación de asignaturas',
                                    'Cancelación de periodo académico',
                                ];
                            @endphp

                            @foreach ($tipos as $tipo)

                                <option value="{{ $tipo }}"
                                    {{ old('tipo', $solicitud->tipo) == $tipo ? 'selected' : '' }}>
                                    {{ $tipo }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-3">
                        <label class="form-label">Descripción de la solicitud</label>

                        <textarea name="descripcion"
                            class="form-control"
                            rows="4"
                            required>{{ old('descripcion', $solicitud->descripcion) }}</textarea>
                    </div>

                    <hr>

                    <h5 class="mb-3">Respuesta del Comité Asesor</h5>

                    <!-- Decisión -->
                    <div class="mb-3">
                        <label class="form-label">Decisión o recomendación</label>

                        <textarea name="decision"
                            class="form-control"
                            rows="4">{{ old('decision', $solicitud->decision) }}</textarea>
                    </div>

                    <!-- Acta -->
                    <div class="mb-3">
                        <label class="form-label">Referencia a actas</label>

                        <input type="text"
                            name="acta"
                            class="form-control"
                            value="{{ old('acta', $solicitud->acta) }}">
                    </div>

                    <!-- Observaciones -->
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>

                        <textarea name="observaciones"
                            class="form-control"
                            rows="4">{{ old('observaciones', $solicitud->observaciones) }}</textarea>
                    </div>

                    <!-- Botones -->
                    <div class="form-page-actions">

                        <a href="{{ route('requests.index') }}"
                            class="form-page-action form-page-action--cancel">
                            Cancelar
                        </a>

                        <button type="submit" class="form-page-action form-page-action--submit">
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
