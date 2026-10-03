
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>SIGE - Consultar estudiantes</title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700">

    <!-- FontAwesome -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">

</head>

<body>

    <!-- Header -->
    <header class="search-page-header">
        <a class="search-page-brand" href="{{ route('home') }}">SIGE</a>
        <p class="search-page-tagline">Sistema Integral de Gestión Estudiantil</p>
    </header>


    <!-- Contenido -->
    <main class="container py-4 interaction-page search-page">

        <!-- Título -->
        <div class="mb-4">
            <h2 class="page-title">Consultar estudiantes</h2>
            <p class="subtitle">
                Busque un estudiante por número de documento o utilice los
                filtros disponibles.
            </p>
        </div>


        <!-- Buscador -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Buscar estudiante</h4>
            </div>

            <div class="card-body">
                <div class="row g-3 align-items-end">

                    <!-- Documento -->
                    <div class="col-md-5">

                        <label for="documento" class="form-label">
                            Número de documento
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="documento"
                            name="documento"
                            placeholder="Ingrese el documento">

                    </div>


                    <!-- Botón buscar -->
                    <div class="col-md-2">

                        <button type="button"
                            class="btn btn-primary custom-btn w-100">

                            <i class="fa fa-search"></i>
                            Buscar

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- Filtros -->
        <div class="card mb-4 student-card">

            <div class="card-header student-card-header">
                <h4 class="mb-0">Filtrar estudiantes</h4>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <!-- Semestre -->
                    <div class="col-md-4">

                        <label for="semestre" class="form-label">
                            Semestre
                        </label>

                        <select
                            class="form-select"
                            id="semestre"
                            name="semestre">

                            <option value="">
                                Todos los semestres
                            </option>

                            <option value="1">1° semestre</option>
                            <option value="2">2° semestre</option>
                            <option value="3">3° semestre</option>
                            <option value="4">4° semestre</option>
                            <option value="5">5° semestre</option>
                            <option value="6">6° semestre</option>
                            <option value="7">7° semestre</option>
                            <option value="8">8° semestre</option>
                            <option value="9">9° semestre</option>
                            <option value="10">10° semestre</option>

                        </select>

                    </div>


                    <!-- Estado -->
                    <div class="col-md-4">

                        <label for="estado" class="form-label">
                            Estado académico
                        </label>

                        <select
                            class="form-select"
                            id="estado"
                            name="estado">

                            <option value="">
                                Todos los estados
                            </option>

                            <option value="activo">
                                Activo
                            </option>

                            <option value="inactivo">
                                Inactivo
                            </option>

                            <option value="egresado">
                                Egresado
                            </option>

                            <option value="graduado">
                                Graduado
                            </option>

                            <option value="cancelado">
                                Cancelado
                            </option>

                        </select>

                    </div>


                    <!-- Botón filtrar -->
                    <div class="col-md-4 d-flex align-items-end">

                        <button type="button"
                            class="btn custom-btn custom-btn-success w-100">

                            <i class="fa fa-filter"></i>
                            Aplicar filtros

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </main>

    @include('partials.footer')
</body>

</html>
```
