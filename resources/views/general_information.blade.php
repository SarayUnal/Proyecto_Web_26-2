<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información del Estudiante</title>
    <link rel="stylesheet" href="{{ asset('assets/css/general-information.css') }}">
</head>

<body>

    <h1>Información del Estudiante</h1>

    <!-- Foto del estudiante -->
    <section>
        <h2>Foto</h2>

        <img src="" alt="Foto del estudiante" width="150" height="150">

        <br><br>

        <input type="file" id="foto" name="foto" accept="image/*">
    </section>

    <br>

    <!-- Información personal -->
    <section>
        <h2>Información personal</h2>

        <label>Nombre legal:</label>
        <input type="text" name="nombre_legal" value="" readonly>
        <br><br>

        <label>Primer apellido:</label>
        <input type="text" name="apellido1_legal" value="" readonly>
        <br><br>

        <label>Segundo apellido:</label>
        <input type="text" name="apellido2_legal" value="" readonly>
        <br><br>

        <label>Documento:</label>
        <input type="text" name="documento" value="" readonly>
        <br><br>

        <label>Edad:</label>
        <input type="number" name="edad" value="" readonly>
        <br><br>

        <label>Sexo legal:</label>
        <input type="text" name="sexo_legal" value="" readonly>
        <br><br>

        <label>Género:</label>
        <input type="text" name="genero" value="" readonly>

    </section>

    <br>

    <!-- Información de admisión -->
    <section>
        <h2>Información de admisión</h2>

        <label>Acceso:</label>
        <input type="text" name="acceso" value="" readonly>
        <br><br>

        <label>Subacceso:</label>
        <input type="text" name="subacceso" value="" readonly>

    </section>

    <br>

    <!-- Información institucional -->
    <section>
        <h2>Información institucional</h2>

        <label>Login:</label>
        <input type="text" name="login" value="" readonly>
        <br><br>

        <label>Correo:</label>
        <input type="email" name="correo" value="" readonly>
        <br><br>

        <label>Estrato:</label>
        <input type="text" name="estrato" value="" readonly>
        <br><br>

        <label>PBM:</label>
        <input type="text" name="pbm" value="" readonly>
        <br><br>

        <label>Cantidad de matrículas:</label>
        <input type="number" name="matriculas" value="" readonly>
        <br><br>

        <label>Tipo de colegio:</label>
        <input type="text" name="tipo_colegio" value="" readonly>
        <br><br>

        <label>Año de terminación del colegio:</label>
        <input type="text" name="ano_terminacion_colegio" value="" readonly>

    </section>

    <br><br>

    <!-- Botones -->
    <a href="{{ url('/') }}"
        class="btn btn-primary">
        ← Volver
    </a>

    <button type="button">Modificar</button>

    <button type="button">Guardar</button>

</body>
</html>
