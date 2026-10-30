
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Registrar perfil de ingreso</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light text-dark">

    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <div class="bg-white rounded shadow-sm p-4 mb-4"
             style="border-left: 8px solid #781d2b;">

            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">Registrar perfil de ingreso</h1>
            <p class="text-secondary mb-0">Ingresa la información académica y complementaria del estudiante.</p>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">Información del perfil</h2>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('admission.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="student_id" class="form-label fw-bold">Estudiante</label>

                        <select name="student_id" id="student_id" class="form-select" required>
                            <option value="">Seleccione un estudiante</option>

                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->nombre }} {{ $student->primer_apellido }} {{ $student->segundo_apellido }} - Documento: {{ $student->documento }}
                                </option>
                            @endforeach
                        </select>

                        @error('student_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">Información académica de ingreso</h3>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="school" class="form-label">Colegio</label>
                            <input type="text" name="school" id="school" class="form-control"
                                   value="{{ old('school') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="saber11_score" class="form-label">Puntaje Saber 11</label>
                            <input type="number" step="0.01" name="saber11_score" id="saber11_score"
                                   class="form-control" value="{{ old('saber11_score') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="admission_score" class="form-label">Puntaje de admisión</label>
                            <input type="number" step="0.01" name="admission_score" id="admission_score"
                                   class="form-control" value="{{ old('admission_score') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="admission_rank" class="form-label">Puesto de admisión</label>
                            <input type="number" name="admission_rank" id="admission_rank"
                                   class="form-control" value="{{ old('admission_rank') }}">
                        </div>

                    </div>

                    <hr>

                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">Lugar de procedencia</h3>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="origin_city" class="form-label">Ciudad de origen</label>
                            <input type="text" name="origin_city" id="origin_city"
                                   class="form-control" value="{{ old('origin_city') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="origin_department" class="form-label">Departamento de origen</label>
                            <input type="text" name="origin_department" id="origin_department"
                                   class="form-control" value="{{ old('origin_department') }}">
                        </div>

                    </div>

                    <hr>

                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">Información complementaria</h3>

                    <div class="row g-3">

                        <div class="col-12">
                            <label for="oso_results" class="form-label">Resultados OSO</label>
                            <textarea name="oso_results" id="oso_results" class="form-control" rows="3">{{ old('oso_results') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="mental_health" class="form-label">Salud mental</label>
                            <textarea name="mental_health" id="mental_health" class="form-control" rows="3">{{ old('mental_health') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="physical_health" class="form-label">Salud física</label>
                            <textarea name="physical_health" id="physical_health" class="form-control" rows="3">{{ old('physical_health') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="disability" class="form-label">Discapacidad</label>
                            <select name="disability" id="disability" class="form-select">
                                <option value="">Seleccione una opción</option>
                                <option value="1" {{ old('disability') === '1' ? 'selected' : '' }}>Aplica</option>
                                <option value="0" {{ old('disability') === '0' ? 'selected' : '' }}>No aplica</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="pathologies" class="form-label">Patologías</label>
                            <textarea name="pathologies" id="pathologies" class="form-control" rows="3">{{ old('pathologies') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="pathologies_registration_date" class="form-label">Fecha de registro de patologías</label>
                            <input type="date" name="pathologies_registration_date"
                                   id="pathologies_registration_date" class="form-control"
                                   value="{{ old('pathologies_registration_date') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="saberpro_date" class="form-label">Fecha Saber PRO</label>
                            <input type="date" name="saberpro_date" id="saberpro_date"
                                   class="form-control" value="{{ old('saberpro_date') }}">
                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="{{ route('admission.index') }}" class="btn btn-outline-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn text-white"
                                style="background-color: #781d2b;">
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
