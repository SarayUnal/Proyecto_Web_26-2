
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Modificar perfil de ingreso</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    @php
        $rol = auth()->user()->role->nombre ?? '';
        $esDireccion = $rol === 'Dirección';
        $esEstudiante = $rol === 'Estudiante';
    @endphp

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Título -->
        <div class="bg-white rounded shadow-sm p-4 mb-4"
            style="border-left: 8px solid #781d2b;">

            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                Modificar perfil de ingreso
            </h1>

            <p class="text-secondary mb-0">
                Actualiza la información correspondiente al perfil del estudiante.
            </p>

        </div>

        <!-- Formulario -->
        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">Información del perfil</h2>
            </div>

            <div class="card-body p-4">

                <!-- Errores de validación -->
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

                <form action="{{ route('admission.update', $admission->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <!-- Seleccionar estudiante: solo Dirección -->
                    @if ($esDireccion)

                        <div class="mb-4">

                            <label for="student_id" class="form-label fw-bold">
                                Estudiante <span class="text-danger">*</span>
                            </label>

                            <select name="student_id" id="student_id"
                                class="form-select @error('student_id') is-invalid @enderror" required>

                                <option value="">Seleccione un estudiante</option>

                                @foreach ($students as $student)

                                    <option value="{{ $student->id }}"
                                        {{ old('student_id', $admission->student_id) == $student->id ? 'selected' : '' }}>

                                        {{ $student->nombre }}
                                        {{ $student->primer_apellido }}
                                        {{ $student->segundo_apellido }}
                                        - Documento: {{ $student->documento }}

                                    </option>

                                @endforeach

                            </select>

                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    @else

                        <div class="alert alert-info">
                            Estás modificando tu propio perfil de ingreso y egreso.
                        </div>

                    @endif

                    <hr>

                    <!-- Información académica -->
                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                        Información académica de ingreso
                    </h3>

                    <div class="row g-3">

                        <!-- Campos del estudiante -->
                        @if ($esEstudiante)

                            <div class="col-md-6">

                                <label for="school" class="form-label">
                                    Colegio
                                </label>

                                <input type="text" name="school" id="school"
                                    class="form-control @error('school') is-invalid @enderror"
                                    maxlength="255"
                                    value="{{ old('school', $admission->school) }}">

                                @error('school')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-md-6">

                                <label for="saber11_score" class="form-label">
                                    Puntaje Saber 11
                                </label>

                                <input type="number" step="0.01" min="0" max="500"
                                    name="saber11_score" id="saber11_score"
                                    class="form-control @error('saber11_score') is-invalid @enderror"
                                    value="{{ old('saber11_score', $admission->saber11_score) }}">

                                @error('saber11_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        @endif

                        <!-- Campos institucionales: solo Dirección -->
                        @if ($esDireccion)

                            <div class="col-md-6">

                                <label for="admission_score" class="form-label">
                                    Puntaje total de admisión
                                </label>

                                <input type="number" step="0.01"
                                    id="admission_score"
                                    class="form-control"
                                    value="{{ $admission->admission_score }}"
                                    readonly>

                                <small class="text-secondary">
                                    Información proveniente de Admitidos.xlsx.
                                </small>

                            </div>

                            <div class="col-md-6">

                                <label for="admission_rank" class="form-label">
                                    Puesto de admisión
                                </label>

                                <input type="number"
                                    id="admission_rank"
                                    class="form-control"
                                    value="{{ $admission->admission_rank }}"
                                    readonly>

                                <small class="text-secondary">
                                    Información proveniente de Admitidos.xlsx.
                                </small>

                            </div>

                        @endif

                    </div>

                    <!-- Botón futuro de carga Excel: solo Dirección -->
                    @if ($esDireccion)

                        <div class="d-flex justify-content-end mt-4 mb-3">

                            <button type="button"
                                class="btn text-white"
                                style="background-color: #781d2b;"
                                disabled
                                title="Funcionalidad pendiente de implementación">

                                <i class="fa fa-file-excel-o me-2"></i>
                                Cargar archivo Admitidos.xlsx

                            </button>

                        </div>

                        <div class="alert alert-info">

                            <i class="fa fa-info-circle me-2"></i>

                            Próximamente, Dirección podrá cargar el archivo
                            <strong>Admitidos.xlsx</strong> para registrar o actualizar
                            automáticamente el puntaje de admisión, el puesto y el
                            lugar de procedencia de los estudiantes.

                        </div>

                        <hr>

                        <!-- Lugar de procedencia -->
                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Lugar de procedencia
                        </h3>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="origin_city" class="form-label">
                                    Ciudad de origen
                                </label>

                                <input type="text"
                                    id="origin_city"
                                    class="form-control"
                                    value="{{ $admission->origin_city }}"
                                    readonly>

                            </div>

                            <div class="col-md-6">

                                <label for="origin_department" class="form-label">
                                    Departamento de origen
                                </label>

                                <input type="text"
                                    id="origin_department"
                                    class="form-control"
                                    value="{{ $admission->origin_department }}"
                                    readonly>

                            </div>

                        </div>

                        <hr>

                        <!-- Información institucional complementaria -->
                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Información complementaria institucional
                        </h3>

                        <div class="row g-3">

                            <div class="col-12">

                                <label for="oso_results" class="form-label">
                                    Resultados OSO
                                </label>

                                <textarea name="oso_results" id="oso_results"
                                    class="form-control @error('oso_results') is-invalid @enderror"
                                    rows="3">{{ old('oso_results', $admission->oso_results) }}</textarea>

                                @error('oso_results')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-md-6">

                                <label for="mental_health" class="form-label">
                                    Resultados de salud mental
                                </label>

                                <textarea name="mental_health" id="mental_health"
                                    class="form-control @error('mental_health') is-invalid @enderror"
                                    rows="3">{{ old('mental_health', $admission->mental_health) }}</textarea>

                                @error('mental_health')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-md-6">

                                <label for="physical_health" class="form-label">
                                    Resultados de salud física
                                </label>

                                <textarea name="physical_health" id="physical_health"
                                    class="form-control @error('physical_health') is-invalid @enderror"
                                    rows="3">{{ old('physical_health', $admission->physical_health) }}</textarea>

                                @error('physical_health')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    @endif

                    <hr>

                    <!-- Información personal y complementaria -->
                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                        Información personal y complementaria
                    </h3>

                    <div class="row g-3">

                        <!-- Discapacidad -->
                        <div class="col-md-6">

                            <label for="disability" class="form-label">
                                Discapacidad
                            </label>

                            <select name="disability" id="disability"
                                class="form-select @error('disability') is-invalid @enderror">

                                <option value="">Seleccione una opción</option>

                                @php
                                    $disabilities = [
                                        'Física',
                                        'Visual',
                                        'Auditiva',
                                        'Intelectual',
                                        'Psicosocial (mental)',
                                        'Sordoceguera',
                                        'Múltiple',
                                        'No aplica'
                                    ];
                                @endphp

                                @foreach ($disabilities as $disability)

                                    <option value="{{ $disability }}"
                                        {{ old('disability', $admission->disability) == $disability ? 'selected' : '' }}>

                                        {{ $disability }}

                                    </option>

                                @endforeach

                            </select>

                            @error('disability')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <!-- Patologías -->
                        <div class="col-md-6">

                            <label for="pathologies" class="form-label">
                                Patologías o enfermedades de base
                            </label>

                            <textarea name="pathologies" id="pathologies"
                                class="form-control @error('pathologies') is-invalid @enderror"
                                rows="3">{{ old('pathologies', $admission->pathologies) }}</textarea>

                            @error('pathologies')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <!-- Fecha de registro -->
                        <div class="col-md-6">

                            <label for="pathologies_registration_date" class="form-label">
                                Fecha de registro de patologías
                            </label>

                            <input type="date"
                                name="pathologies_registration_date"
                                id="pathologies_registration_date"
                                class="form-control @error('pathologies_registration_date') is-invalid @enderror"
                                max="{{ now()->format('Y-m-d') }}"
                                value="{{ old('pathologies_registration_date', $admission->pathologies_registration_date ? \Carbon\Carbon::parse($admission->pathologies_registration_date)->format('Y-m-d') : '') }}">

                            @error('pathologies_registration_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <!-- Hobby formal -->
                        <div class="col-md-6">

                            <label for="formal_hobby" class="form-label">
                                Hobby formal
                            </label>

                            <textarea name="formal_hobby" id="formal_hobby"
                                class="form-control @error('formal_hobby') is-invalid @enderror"
                                rows="3">{{ old('formal_hobby', $admission->formal_hobby) }}</textarea>

                            @error('formal_hobby')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    <hr>

                    <!-- Saber PRO -->
                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                        Pruebas Saber PRO
                    </h3>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="saberpro_date" class="form-label">
                                Fecha de presentación
                            </label>

                            <input type="date"
                                name="saberpro_date"
                                id="saberpro_date"
                                class="form-control @error('saberpro_date') is-invalid @enderror"
                                max="{{ now()->format('Y-m-d') }}"
                                value="{{ old('saberpro_date', $admission->saberpro_date ? \Carbon\Carbon::parse($admission->saberpro_date)->format('Y-m-d') : '') }}">

                            @error('saberpro_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label for="saberpro_results" class="form-label">
                                Resultados Saber PRO
                            </label>

                            <textarea name="saberpro_results" id="saberpro_results"
                                class="form-control @error('saberpro_results') is-invalid @enderror"
                                rows="3">{{ old('saberpro_results', $admission->saberpro_results) }}</textarea>

                            @error('saberpro_results')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    <hr>

                    <!-- Botones -->
                    <div class="form-page-actions">

                        <a href="{{ route('admission.index') }}"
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

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
