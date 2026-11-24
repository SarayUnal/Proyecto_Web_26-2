
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">

    <title>SIGE | Consulta del estudiante</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
</head>

<body class="bg-light">

    @include('partials.header')

    <main class="container py-4">

        <div class="bg-white border-start border-5 rounded shadow-sm p-4 mb-4"
             style="border-color: #781d2b !important;">

            <h1 class="h3 fw-bold mb-2" style="color: #781d2b;">
                Información del estudiante
            </h1>

            <p class="text-secondary mb-0">
                Consulta de información académica y del trabajo de grado.
            </p>

        </div>

        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #50121c;">
                <h2 class="h5 mb-0">Datos del estudiante</h2>
            </div>

            <div class="card-body">

                <p>
                    <strong>Nombre completo:</strong>
                    {{ $student->nombre }}
                    {{ $student->primer_apellido }}
                    {{ $student->segundo_apellido }}
                </p>

                <p>
                    <strong>Documento:</strong>
                    {{ $student->documento }}
                </p>

                <p>
                    <strong>Correo institucional:</strong>
                    {{ $student->user->email ?? 'No registrado' }}
                </p>

            </div>

        </div>

        <div class="card shadow-sm mb-4">

            <div class="card-header text-white" style="background-color: #50121c;">
                <h2 class="h5 mb-0">Trabajo de grado</h2>
            </div>

            <div class="card-body">

                @if ($student->thesis)

                    <p>
                        <strong>Título:</strong>
                        {{ $student->thesis->titulo ?? 'No registrado' }}
                    </p>

                    <p>
                        <strong>Modalidad:</strong>
                        {{ $student->thesis->modalidad ?? 'No registrada' }}
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        {{ $student->thesis->estado ?? 'No registrado' }}
                    </p>

                    <p>
                        <strong>Periodo:</strong>
                        {{ $student->thesis->periodo ?? 'No registrado' }}
                    </p>

                    <hr>

                    <p>
                        <strong>Director:</strong>

                        @if ($student->thesis->director)
                            {{ $student->thesis->director->first_name }}
                            {{ $student->thesis->director->second_name }}
                            {{ $student->thesis->director->last_name }}
                        @else
                            No asignado
                        @endif
                    </p>

                    <p>
                        <strong>Codirector:</strong>

                        @if ($student->thesis->coDirector)
                            {{ $student->thesis->coDirector->first_name }}
                            {{ $student->thesis->coDirector->second_name }}
                            {{ $student->thesis->coDirector->last_name }}
                        @else
                            No asignado
                        @endif
                    </p>

                @else

                    <p class="text-secondary mb-0">
                        El estudiante no tiene un trabajo de grado registrado.
                    </p>

                @endif

            </div>

        </div>

        <a href="{{ route('search') }}" class="btn btn-secondary">
            Volver a la búsqueda
        </a>

    </main>

    @include('partials.footer')

</body>
</html>
