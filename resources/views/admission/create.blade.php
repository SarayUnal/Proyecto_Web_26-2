
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <title>INTEGRA | Registrar perfil de ingreso y egreso</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/form-actions.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">

    <style>
        .import-box {
            background: #fff8f9;
            border: 1px dashed #781d2b;
            border-radius: 10px;
            padding: 22px;
        }

        .import-title {
            color: #781d2b;
            font-weight: 700;
        }

        .btn-import {
            background-color: #781d2b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
        }

        .btn-import:hover {
            background-color: #50121c;
            color: white;
        }
    </style>
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    @php
        $rol = auth()->user()->role->nombre ?? '';
        $esDireccion = $rol === 'Dirección';
        $esEstudiante = $rol === 'Estudiante';
    @endphp

    <main class="container-fluid px-3 px-lg-5 py-4">

        <div class="bg-white rounded shadow-sm p-4 mb-4"
            style="border-left: 8px solid #781d2b;">

            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                Registrar perfil de ingreso y egreso
            </h1>

            <p class="text-secondary mb-0">
                Ingresa la información correspondiente al perfil del estudiante.
            </p>
        </div>

        {{-- IMPORTACIÓN DE EXCEL EXCLUSIVA DE DIRECCIÓN --}}
        @if ($esDireccion)

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header text-white py-3"
                    style="background-color: #50121c;">

                    <h2 class="h5 fw-bold mb-0">
                        <i class="fa fa-file-excel me-2"></i>
                        Cargar información desde Excel
                    </h2>
                </div>

                <div class="card-body p-4">

                    <div class="import-box">

                        <h3 class="h5 import-title">
                            Importar archivo Admitidos.xlsx
                        </h3>

                        <p class="text-secondary">
                            Selecciona el archivo Excel que contiene la información
                            de ingreso de los estudiantes. El sistema utilizará el
                            documento para asociar cada registro con el estudiante correspondiente.
                        </p>

                        <form action="{{ route('admission.import') }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            <div class="row align-items-end g-3">

                                <div class="col-md-8">

                                    <label for="archivo_excel" class="form-label fw-bold">
                                        Archivo Excel
                                    </label>

                                    <input type="file"
                                        name="archivo_excel"
                                        id="archivo_excel"
                                        class="form-control @error('archivo_excel') is-invalid @enderror"
                                        accept=".xlsx,.xls,.csv"
                                        required>

                                    @error('archivo_excel')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="col-md-4">

                                    <button type="submit"
                                        class="btn-import w-100"
                                        onclick="return confirm('¿Deseas importar la información del archivo seleccionado?')">

                                        <i class="fa fa-upload me-2"></i>
                                        Importar datos

                                    </button>

                                </div>

                            </div>

                        </form>

                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fa fa-info-circle me-2"></i>
                            Los campos vacíos del archivo permanecerán disponibles
                            para completarse posteriormente desde la edición del perfil.
                        </div>

                    </div>

                </div>
            </div>

        @endif

        {{-- MENSAJES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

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

        {{-- FORMULARIO MANUAL --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3"
                style="background-color: #50121c;">

                <h2 class="h5 fw-bold mb-0">
                    Información del perfil
                </h2>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('admission.store') }}" method="POST">

                    @csrf

                    {{-- CAMPOS EXCLUSIVOS DE DIRECCIÓN --}}
                    @if ($esDireccion)

                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Estudiante asociado
                        </h3>

                        <div class="mb-4">

                            <label for="student_id" class="form-label fw-bold">
                                Estudiante <span class="text-danger">*</span>
                            </label>

                            <select name="student_id" id="student_id"
                                class="form-select @error('student_id') is-invalid @enderror"
                                required>

                                <option value="">Seleccione un estudiante</option>

                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}"
                                        {{ old('student_id') == $student->id ? 'selected' : '' }}>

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

                        <hr>

                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Información académica de ingreso
                        </h3>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="admission_score" class="form-label">
                                    Puntaje total de admisión
                                </label>

                                <input type="number" step="0.01" min="0"
                                    name="admission_score" id="admission_score"
                                    class="form-control @error('admission_score') is-invalid @enderror"
                                    value="{{ old('admission_score') }}">

                                @error('admission_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="admission_rank" class="form-label">
                                    Puesto de admisión
                                </label>

                                <input type="number" min="1"
                                    name="admission_rank" id="admission_rank"
                                    class="form-control @error('admission_rank') is-invalid @enderror"
                                    value="{{ old('admission_rank') }}">

                                @error('admission_rank')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr>

                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Lugar de procedencia
                        </h3>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="origin_city" class="form-label">
                                    Ciudad de origen
                                </label>

                                <input type="text" name="origin_city" id="origin_city"
                                    class="form-control @error('origin_city') is-invalid @enderror"
                                    maxlength="255"
                                    value="{{ old('origin_city') }}">

                                @error('origin_city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="origin_department" class="form-label">
                                    Departamento de origen
                                </label>

                                <input type="text" name="origin_department" id="origin_department"
                                    class="form-control @error('origin_department') is-invalid @enderror"
                                    maxlength="255"
                                    value="{{ old('origin_department') }}">

                                @error('origin_department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr>

                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Información psicosocial
                        </h3>

                        <div class="row g-3">

                            <div class="col-12">
                                <label for="oso_results" class="form-label">
                                    Resultados de pruebas OSO
                                </label>

                                <textarea name="oso_results" id="oso_results"
                                    class="form-control @error('oso_results') is-invalid @enderror"
                                    rows="3">{{ old('oso_results') }}</textarea>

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
                                    rows="3">{{ old('mental_health') }}</textarea>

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
                                    rows="3">{{ old('physical_health') }}</textarea>

                                @error('physical_health')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    @endif

                    {{-- CAMPOS EXCLUSIVOS DEL ESTUDIANTE --}}
                    @if ($esEstudiante)

                        <div class="alert alert-info">
                            Estás registrando tu propio perfil de ingreso y egreso.
                        </div>

                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Información académica de ingreso
                        </h3>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="school" class="form-label">
                                    Colegio de procedencia
                                </label>

                                <input type="text" name="school" id="school"
                                    class="form-control @error('school') is-invalid @enderror"
                                    maxlength="255"
                                    value="{{ old('school') }}">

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
                                    value="{{ old('saber11_score') }}">

                                @error('saber11_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr>

                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Información complementaria
                        </h3>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="disability" class="form-label">
                                    Discapacidad
                                </label>

                                <select name="disability" id="disability"
                                    class="form-select @error('disability') is-invalid @enderror">

                                    <option value="">Seleccione una opción</option>

                                    @foreach ([
                                        'Física',
                                        'Visual',
                                        'Auditiva',
                                        'Intelectual',
                                        'Psicosocial (mental)',
                                        'Sordoceguera',
                                        'Múltiple',
                                        'No aplica'
                                    ] as $disability)

                                        <option value="{{ $disability }}"
                                            {{ old('disability') == $disability ? 'selected' : '' }}>
                                            {{ $disability }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('disability')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="pathologies_registration_date" class="form-label">
                                    Fecha de registro de patologías
                                </label>

                                <input type="date"
                                    name="pathologies_registration_date"
                                    id="pathologies_registration_date"
                                    class="form-control @error('pathologies_registration_date') is-invalid @enderror"
                                    max="{{ now()->format('Y-m-d') }}"
                                    value="{{ old('pathologies_registration_date') }}">

                                @error('pathologies_registration_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="pathologies" class="form-label">
                                    Patologías o enfermedades de base
                                </label>

                                <textarea name="pathologies" id="pathologies"
                                    class="form-control @error('pathologies') is-invalid @enderror"
                                    rows="3">{{ old('pathologies') }}</textarea>

                                @error('pathologies')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="formal_hobby" class="form-label">
                                    Hobby formal
                                </label>

                                <textarea name="formal_hobby" id="formal_hobby"
                                    class="form-control @error('formal_hobby') is-invalid @enderror"
                                    rows="3">{{ old('formal_hobby') }}</textarea>

                                @error('formal_hobby')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr>

                        <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                            Pruebas Saber PRO
                        </h3>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="saberpro_date" class="form-label">
                                    Fecha de presentación
                                </label>

                                <input type="date" name="saberpro_date" id="saberpro_date"
                                    class="form-control @error('saberpro_date') is-invalid @enderror"
                                    max="{{ now()->format('Y-m-d') }}"
                                    value="{{ old('saberpro_date') }}">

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
                                    rows="3">{{ old('saberpro_results') }}</textarea>

                                @error('saberpro_results')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                    @endif

                    <hr>

                    <div class="form-page-actions">

                        <a href="{{ route('admission.index') }}"
                            class="form-page-action form-page-action--cancel">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="form-page-action form-page-action--submit">
                            Guardar perfil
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
