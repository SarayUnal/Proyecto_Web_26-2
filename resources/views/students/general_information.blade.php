<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información del Estudiante</title>
    <link rel="stylesheet" href="{{ asset('assets/css/student-form.css') }}">
</head>

<body>
    @include('partials.header')
    <div class="student-page">
        <h1>Información del Estudiante</h1>

        <div class="profile-panel">
            <h2>Foto</h2>

            <img src="" alt="Foto del estudiante" width="150" height="150">
            <br><br>
            <input type="file" id="foto" name="foto" accept="image/*">
        </div>

        <div class="student-layout">
            <div class="student-left-column">
                <section class="panel info-personal">
                    <h2>Información personal</h2>

                    <div class="field">
                        <label>Nombre legal:</label>
                        <input type="text" name="nombre_legal" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Primer apellido:</label>
                        <input type="text" name="apellido1_legal" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Segundo apellido:</label>
                        <input type="text" name="apellido2_legal" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Documento:</label>
                        <input type="text" name="documento" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Edad:</label>
                        <input type="number" name="edad" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Sexo legal:</label>
                        <input type="text" name="sexo_legal" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Género:</label>
                        <input type="text" name="genero" value="" readonly>
                    </div>
                </section>

                <section class="panel info-admission">
                    <h2>Información de admisión</h2>

                    <div class="field">
                        <label>Acceso:</label>
                        <input type="text" name="acceso" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Subacceso:</label>
                        <input type="text" name="subacceso" value="" readonly>
                    </div>
                </section>
            </div>

            <div class="student-right-column">
                <section class="panel info-institutional">
                    <h2>Información institucional</h2>

                    <div class="field">
                        <label>Login:</label>
                        <input type="text" name="login" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Correo:</label>
                        <input type="email" name="correo" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Estrato:</label>
                        <input type="text" name="estrato" value="" readonly>
                    </div>

                    <div class="field">
                        <label>PBM:</label>
                        <input type="text" name="pbm" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Cantidad de matrículas:</label>
                        <input type="number" name="matriculas" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Tipo de colegio:</label>
                        <input type="text" name="tipo_colegio" value="" readonly>
                    </div>

                    <div class="field">
                        <label>Año de terminación del colegio:</label>
                        <input type="text" name="ano_terminacion_colegio" value="" readonly>
                    </div>
                </section>

            </div>
        </div>

        <div class="student-actions">
            <a href="{{ url('/') }}" class="btn btn-primary">← Volver</a>
            <button type="button">Modificar</button>
            <button type="button">Guardar</button>
        </div>
    </div>
    @include('partials.footer')
</body>
</html>
