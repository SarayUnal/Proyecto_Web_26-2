
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Mis observaciones de tutoría</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>

    @include('partials.header')

    <div class="container mt-4 mb-5 interaction-page">

        <div class="mb-4">
            <h2 class="page-title">Mis observaciones de tutoría</h2>
            <p class="subtitle">
                Consulta la información de la tutoría y registra tus observaciones.
            </p>
        </div>

        <div class="card shadow-sm student-card">

            <div class="card-header student-card-header">
                Información de la tutoría
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Verifica los siguientes campos:</strong>

                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Información registrada por el profesor -->
                <div class="mb-4">
                    <label class="form-label">Fecha de la tutoría</label>
                    <input
                        type="date"
                        class="form-control bg-light"
                        value="{{ \Carbon\Carbon::parse($intervention->fecha)->format('Y-m-d') }}"
                        disabled>
                </div>

                <div class="mb-4">
                    <label class="form-label">Profesor responsable</label>
                    <input
                        type="text"
                        class="form-control bg-light"
                        value="{{ $intervention->teacher->first_name }} {{ $intervention->teacher->second_name }} {{ $intervention->teacher->last_name }}"
                        disabled>
                </div>

                <div class="mb-4">
                    <label class="form-label">Observaciones del profesor</label>
                    <textarea class="form-control bg-light" rows="4" disabled>{{ $intervention->observacion_profesor }}</textarea>
                </div>

                <hr>

                <!-- Observaciones del estudiante -->
                <form action="{{ route('interventions.update', $intervention->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label" for="observacion_estudiante">
                            Mis observaciones
                        </label>

                        <textarea
                            name="observacion_estudiante"
                            id="observacion_estudiante"
                            class="form-control @error('observacion_estudiante') is-invalid @enderror"
                            rows="5"
                            maxlength="5000"
                            placeholder="Escribe tus comentarios sobre la tutoría...">{{ old('observacion_estudiante', $intervention->observacion_estudiante) }}</textarea>

                        @error('observacion_estudiante')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Puedes agregar o actualizar tus observaciones sobre esta tutoría.
                        </div>
                    </div>

                    <div class="form-page-actions">

                        <a href="{{ route('interventions.index') }}" class="form-page-action form-page-action--cancel">
                            ← Volver
                        </a>

                        <button type="submit" class="form-page-action form-page-action--submit">
                            Guardar observaciones
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
