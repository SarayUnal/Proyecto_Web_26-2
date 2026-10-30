
<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Configuración básica de la página -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIGE | Modificar perfil de ingreso</title>

    <!-- Estilos de Bootstrap y estilos del proyecto -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light text-dark">

    <!-- Incluye el encabezado -->
    @include('partials.header')

    <main class="container-fluid px-3 px-lg-5 py-4">

        <!-- Título de la página -->
        <div class="bg-white rounded shadow-sm p-4 mb-4"
             style="border-left: 8px solid #781d2b;">

            <h1 class="h2 fw-bold mb-2" style="color: #781d2b;">
                Modificar perfil de ingreso
            </h1>

            <p class="text-secondary mb-0">
                Actualiza la información académica y complementaria del estudiante.
            </p>

        </div>

        <!-- Contenedor del formulario -->
        <div class="card border-0 shadow-sm">

            <div class="card-header text-white py-3" style="background-color: #50121c;">
                <h2 class="h5 fw-bold mb-0">Información del perfil</h2>
            </div>

            <div class="card-body p-4">

                <!-- Formulario para actualizar el perfil -->
                <form action="{{ route('admission.update', $admission->id) }}" method="POST">

                    <!-- Protección del formulario -->
                    @csrf

                    <!-- Indica que se realizará una actualización -->
                    @method('PUT')

                    <!-- Seleccionar el estudiante -->
                    <div class="mb-4">

                        <label for="student_id" class="form-label fw-bold">
                            Estudiante
                        </label>

                        <select name="student_id" id="student_id" class="form-select" required>

                            <!-- Recorre la lista de estudiantes -->
                            @foreach ($students as $student)

                                <option value="{{ $student->id }}"
                                    {{ $admission->student_id == $student->id ? 'selected' : '' }}>

                                    {{ $student->nombre }}
                                    {{ $student->primer_apellido }}
                                    {{ $student->segundo_apellido }}
                                    - Documento: {{ $student->documento }}

                                </option>

                            @endforeach

                        </select>
                    </div>

                    <hr>

                    <!-- Información académica -->
                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                        Información académica de ingreso
                    </h3>

                    <div class="row g-3">

                        <!-- Colegio: lo registra el estudiante -->
                        <div class="col-md-6">

                            <label for="school" class="form-label">
                                Colegio
                            </label>

                            <input type="text" name="school" id="school"
                                   class="form-control"
                                   value="{{ old('school', $admission->school) }}">

                        </div>

                        <!-- Puntaje Saber 11: lo registra el estudiante -->
                        <div class="col-md-6">

                            <label for="saber11_score" class="form-label">
                                Puntaje Saber 11
                            </label>

                            <input type="number" step="0.01"
                                   name="saber11_score" id="saber11_score"
                                   class="form-control"
                                   value="{{ old('saber11_score', $admission->saber11_score) }}">

                        </div>

                        <!-- Puntaje de admisión: viene de Admitidos.xlsx -->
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

                        <!-- Puesto de admisión: viene de Admitidos.xlsx -->
                        <div class="col-md-6">

                            <label for="admission_rank" class="form-label">
                                Puesto de admisión
                            </label>

                            <input type="number" id="admission_rank"
                                   class="form-control"
                                   value="{{ $admission->admission_rank }}"
                                   readonly>

                            <small class="text-secondary">
                                Información proveniente de Admitidos.xlsx.
                            </small>

                        </div>

                    </div>

                    <hr>

                    <!-- Lugar de procedencia -->
                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                        Lugar de procedencia
                    </h3>

                    <div class="row g-3">

                        <!-- Ciudad: viene de Admitidos.xlsx -->
                        <div class="col-md-6">

                            <label for="origin_city" class="form-label">
                                Ciudad de origen
                            </label>

                            <input type="text" id="origin_city"
                                   class="form-control"
                                   value="{{ $admission->origin_city }}"
                                   readonly>

                        </div>

                        <!-- Departamento: viene de Admitidos.xlsx -->
                        <div class="col-md-6">

                            <label for="origin_department" class="form-label">
                                Departamento de origen
                            </label>

                            <input type="text" id="origin_department"
                                   class="form-control"
                                   value="{{ $admission->origin_department }}"
                                   readonly>

                        </div>

                    </div>

                    <hr>

                    <!-- Información complementaria -->
                    <h3 class="h5 fw-bold mb-3" style="color: #781d2b;">
                        Información complementaria
                    </h3>

                    <div class="row g-3">

                        <!-- Resultados OSO: los registra la Dirección -->
                        <div class="col-12">

                            <label for="oso_results" class="form-label">
                                Resultados OSO
                            </label>

                            <textarea name="oso_results" id="oso_results"
                                      class="form-control" rows="3">{{ old('oso_results', $admission->oso_results) }}</textarea>

                        </div>

                        <!-- Salud mental: la registra la Dirección -->
                        <div class="col-md-6">

                            <label for="mental_health" class="form-label">
                                Resultados de salud mental
                            </label>

                            <textarea name="mental_health" id="mental_health"
                                      class="form-control" rows="3">{{ old('mental_health', $admission->mental_health) }}</textarea>

                        </div>

                        <!-- Salud física: la registra la Dirección -->
                        <div class="col-md-6">

                            <label for="physical_health" class="form-label">
                                Resultados de salud física
                            </label>

                            <textarea name="physical_health" id="physical_health"
                                      class="form-control" rows="3">{{ old('physical_health', $admission->physical_health) }}</textarea>

                        </div>

                        <!-- Discapacidad -->
                        <div class="col-md-6">

                            <label for="disability" class="form-label">
                                Discapacidad
                            </label>

                            <select name="disability" id="disability" class="form-select">

                                <option value="">Seleccione una opción</option>

                                <option value="Física"
                                    {{ old('disability', $admission->disability) == 'Física' ? 'selected' : '' }}>
                                    Física
                                </option>

                                <option value="Visual"
                                    {{ old('disability', $admission->disability) == 'Visual' ? 'selected' : '' }}>
                                    Visual
                                </option>

                                <option value="Auditiva"
                                    {{ old('disability', $admission->disability) == 'Auditiva' ? 'selected' : '' }}>
                                    Auditiva
                                </option>

                                <option value="Intelectual"
                                    {{ old('disability', $admission->disability) == 'Intelectual' ? 'selected' : '' }}>
                                    Intelectual
                                </option>

                                <option value="Psicosocial (mental)"
                                    {{ old('disability', $admission->disability) == 'Psicosocial (mental)' ? 'selected' : '' }}>
                                    Psicosocial (mental)
                                </option>

                                <option value="Sordoceguera"
                                    {{ old('disability', $admission->disability) == 'Sordoceguera' ? 'selected' : '' }}>
                                    Sordoceguera
                                </option>

                                <option value="Múltiple"
                                    {{ old('disability', $admission->disability) == 'Múltiple' ? 'selected' : '' }}>
                                    Múltiple
                                </option>

                                <option value="No aplica"
                                    {{ old('disability', $admission->disability) == 'No aplica' ? 'selected' : '' }}>
                                    No aplica
                                </option>

                            </select>

                        </div>

                        <!-- Patologías: las registra el estudiante -->
                        <div class="col-md-6">

                            <label for="pathologies" class="form-label">
                                Patologías o enfermedades de base
                            </label>

                            <textarea name="pathologies" id="pathologies"
                                      class="form-control" rows="3">{{ old('pathologies', $admission->pathologies) }}</textarea>

                        </div>

                        <!-- Fecha del registro de patologías -->
                        <div class="col-md-6">

                            <label for="pathologies_registration_date" class="form-label">
                                Fecha de registro de patologías
                            </label>

                            <input type="date"
                                   name="pathologies_registration_date"
                                   id="pathologies_registration_date"
                                   class="form-control"
                                   value="{{ old('pathologies_registration_date', $admission->pathologies_registration_date) }}">

                        </div>

                        <!-- Fecha de presentación de Saber PRO -->
                        <!-- OLD = Si el formulario tuvo un error de validación, recupera el valor que el usuario había escrito. -->
                        <div class="col-md-6">

                            <label for="saberpro_date" class="form-label">
                                Fecha de presentación Saber PRO
                            </label>

                            <input type="date" name="saberpro_date" id="saberpro_date"
                                   class="form-control"
                                   value="{{ old('saberpro_date', $admission->saberpro_date) }}">

                        </div>

                        <!-- Resultados Saber PRO -->
                        <div class="col-md-6">

                            <label for="saberpro_results" class="form-label">
                                Resultados Saber PRO
                            </label>

                            <textarea name="saberpro_results" id="saberpro_results"
                                      class="form-control" rows="3">{{ old('saberpro_results', $admission->saberpro_results ?? '') }}</textarea>

                        </div>

                        <!-- Hobby formal -->
                        <div class="col-md-6">

                            <label for="formal_hobby" class="form-label">
                                Hobby formal
                            </label>

                            <textarea name="formal_hobby" id="formal_hobby"
                                      class="form-control" rows="3">{{ old('formal_hobby', $admission->formal_hobby ?? '') }}</textarea>

                        </div>

                    </div>

                    <hr>

                    <!-- Botones para cancelar o guardar -->
                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <!-- Regresa al listado sin guardar cambios -->
                        <a href="{{ route('admission.index') }}"
                           class="btn btn-outline-secondary">
                            Cancelar
                        </a>

                        <!-- Envía el formulario -->
                        <button type="submit" class="btn text-white"
                                style="background-color: #781d2b;">
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </main>

    <!-- Incluye el pie de página -->
    @include('partials.footer')

    <!-- Script de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
