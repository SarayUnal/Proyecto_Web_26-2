
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Registrar solicitud</title>

    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('partials.header')

    <div class="container py-5 interaction-page">

        <div class="mb-4">
            <h1 class="page-title">Registrar solicitud</h1>
            <p class="subtitle">
                Registre la información correspondiente a la solicitud realizada ante el Comité Asesor
                o el Consejo de Facultad.
            </p>
        </div>

        <!-- Errores generales -->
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

        <form action="{{ route('requests.store') }}" method="POST">
            @csrf

            <!-- Información de la solicitud -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Información de la solicitud</h4>
                </div>

                <div class="card-body">

                    <div class="row">

                        <!-- Estudiante -->
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label">Estudiante</label>

                            <select
                                name="student_id"
                                id="student_id"
                                class="form-select @error('student_id') is-invalid @enderror"
                                required>

                                <option value="">Seleccione un estudiante</option>

                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}"
                                        {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                        {{ $student->nombre }}
                                        {{ $student->primer_apellido }}
                                        {{ $student->segundo_apellido }}
                                    </option>
                                @endforeach

                            </select>

                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tipo de solicitud -->
                        <div class="col-md-6 mb-3">
                            <label for="tipo" class="form-label">Tipo de solicitud</label>

                            <select
                                name="tipo"
                                id="tipo"
                                class="form-select @error('tipo') is-invalid @enderror"
                                required>

                                <option value="">Seleccione el tipo de solicitud</option>

                                <option value="Carga mínima" {{ old('tipo') == 'Carga mínima' ? 'selected' : '' }}>
                                    Carga mínima
                                </option>

                                <option value="Carga máxima" {{ old('tipo') == 'Carga máxima' ? 'selected' : '' }}>
                                    Carga máxima
                                </option>

                                <option value="Homologación de asignaturas" {{ old('tipo') == 'Homologación de asignaturas' ? 'selected' : '' }}>
                                    Homologación de asignaturas
                                </option>

                                <option value="Convalidación de asignaturas" {{ old('tipo') == 'Convalidación de asignaturas' ? 'selected' : '' }}>
                                    Convalidación de asignaturas
                                </option>

                                <option value="Reingreso" {{ old('tipo') == 'Reingreso' ? 'selected' : '' }}>
                                    Reingreso
                                </option>

                                <option value="Traslado" {{ old('tipo') == 'Traslado' ? 'selected' : '' }}>
                                    Traslado
                                </option>

                                <option value="Doble Titulación" {{ old('tipo') == 'Doble Titulación' ? 'selected' : '' }}>
                                    Doble Titulación
                                </option>

                                <option value="Cancelación de asignaturas" {{ old('tipo') == 'Cancelación de asignaturas' ? 'selected' : '' }}>
                                    Cancelación de asignaturas
                                </option>

                                <option value="Cancelación de periodo académico" {{ old('tipo') == 'Cancelación de periodo académico' ? 'selected' : '' }}>
                                    Cancelación de periodo académico
                                </option>

                            </select>

                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="col-md-12 mb-3">
                            <label for="descripcion" class="form-label">
                                Descripción de la solicitud
                            </label>

                            <textarea
                                name="descripcion"
                                id="descripcion"
                                class="form-control @error('descripcion') is-invalid @enderror"
                                rows="5"
                                placeholder="Describa detalladamente la solicitud"
                                minlength="10"
                                maxlength="5000"
                                required>{{ old('descripcion') }}</textarea>

                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Soportes -->
                        <div class="col-md-12 mb-3">
                            <label for="soportes" class="form-label">Soportes</label>

                            <input
                                type="text"
                                name="soportes"
                                id="soportes"
                                class="form-control @error('soportes') is-invalid @enderror"
                                value="{{ old('soportes') }}"
                                placeholder="Describa los soportes relacionados con la solicitud"
                                maxlength="255">

                            <div class="form-text">
                                Por ahora puede escribir una descripción o referencia de los soportes.
                            </div>

                            @error('soportes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Decisión del Comité -->
            <div class="card mb-4 student-card">

                <div class="card-header student-card-header">
                    <h4 class="mb-0">Decisión del Comité Asesor / Consejo de Facultad</h4>
                </div>

                <div class="card-body">

                    <div class="row">

                        <!-- Decisión -->
                        <div class="col-md-12 mb-3">
                            <label for="decision" class="form-label">
                                Recomendaciones o decisiones
                            </label>

                            <textarea
                                name="decision"
                                id="decision"
                                class="form-control @error('decision') is-invalid @enderror"
                                rows="4"
                                placeholder="Registre las recomendaciones o decisiones"
                                maxlength="5000">{{ old('decision') }}</textarea>

                            @error('decision')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Acta -->
                        <div class="col-md-6 mb-3">
                            <label for="acta" class="form-label">Referencia a actas</label>

                            <input
                                type="text"
                                name="acta"
                                id="acta"
                                class="form-control @error('acta') is-invalid @enderror"
                                value="{{ old('acta') }}"
                                placeholder="Ejemplo: Acta No. 005 de 2026"
                                maxlength="255">

                            @error('acta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Observaciones -->
                        <div class="col-md-6 mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>

                            <textarea
                                name="observaciones"
                                id="observaciones"
                                class="form-control @error('observaciones') is-invalid @enderror"
                                rows="3"
                                placeholder="Ingrese las observaciones"
                                maxlength="5000">{{ old('observaciones') }}</textarea>

                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Botones -->
            <div class="d-flex justify-content-between mt-4 interaction-actions">

                <a href="{{ route('requests.index') }}" class="btn btn-primary custom-btn">
                    ← Volver
                </a>

                <button type="submit" class="btn btn-success custom-btn custom-btn-success">
                    Guardar solicitud
                </button>

            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.footer')

</body>
</html>
