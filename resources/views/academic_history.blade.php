<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3ES%3C/text%3E%3C/svg%3E">
    <title>Información Académica</title>
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header-search.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}">
</head>

<body>
    @include('partials.header')
    <div class="page-shell">
        <h1>Información Académica</h1>

        <section class="panel academic-panel">
            <h2>Datos académicos</h2>

            <div class="field">
                <label for="papa">PAPA:</label>
                <input type="text" id="papa" name="papa" value="" readonly>
            </div>

            <div class="field">
                <label for="promedio">Promedio del periodo actual:</label>
                <input type="text" id="promedio" name="promedio" value="" readonly>
            </div>

            <div class="field">
                <label for="cupo_creditos">Cupo de créditos:</label>
                <input type="text" id="cupo_creditos" name="cupo_creditos" value="" readonly>
            </div>

            <div class="field">
                <label for="avance">Porcentaje de avance:</label>
                <input type="text" id="avance" name="avance" value="" readonly>
            </div>

            <div class="field">
                <label for="matriculas">Cantidad de matrículas:</label>
                <input type="text" id="matriculas" name="matriculas" value="" readonly>
            </div>
        </section>

        <div class="student-actions">
            <a href="{{ url('/') }}" class="btn btn-primary">← Volver</a>
        </div>
    </div>
    @include('partials.footer')
</body>

</html>
