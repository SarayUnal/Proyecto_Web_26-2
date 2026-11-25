<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen del estudiante</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1 {
            color: #781d2b;
            text-align: center;
        }

        h2 {
            color: #781d2b;
            border-bottom: 1px solid #781d2b;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        td:first-child {
            font-weight: bold;
            width: 35%;
        }
    </style>
</head>
<body>

    <h1>SIGE - Perfil estudiantil</h1>

    <h2>Información general</h2>

    <table>
        <tr>
            <td>Nombre</td>
            <td>{{ $student->nombre }}</td>
        </tr>

        <tr>
            <td>Primer apellido</td>
            <td>{{ $student->primer_apellido }}</td>
        </tr>

        <tr>
            <td>Segundo apellido</td>
            <td>{{ $student->segundo_apellido }}</td>
        </tr>

        <tr>
            <td>Documento</td>
            <td>{{ $student->documento }}</td>
        </tr>

        <tr>
            <td>Correo</td>
            <td>{{ $student->user->email ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Fecha de nacimiento</td>
            <td>{{ $student->fecha_nacimiento ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Sexo</td>
            <td>{{ $student->sexo ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Género</td>
            <td>{{ $student->genero ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Acceso</td>
            <td>{{ $student->acceso ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Subacceso</td>
            <td>{{ $student->subacceso ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Estrato</td>
            <td>{{ $student->estrato ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>PBM</td>
            <td>{{ $student->PBM ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Matrículas</td>
            <td>{{ $student->matriculas ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Tipo de colegio</td>
            <td>{{ $student->tipo_colegio ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Año de terminación del colegio</td>
            <td>{{ $student->ano_terminacion_colegio ?? 'No registrado' }}</td>
        </tr>

        <tr>
            <td>Estado</td>
            <td>{{ $student->estado ?? 'No registrado' }}</td>
        </tr>
    </table>

</body>
</html>
