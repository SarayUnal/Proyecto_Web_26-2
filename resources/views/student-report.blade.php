
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil estudiantil INTEGRA</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23781d2b'/%3E%3Ctext x='32' y='49' text-anchor='middle' font-family='Georgia,serif' font-size='52' fill='white'%3EI%3C/text%3E%3C/svg%3E">

    <style>
        @page {
            margin: 100px 35px 65px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #333;
            line-height: 1.35;
        }

        header {
            position: fixed;
            top: -78px;
            left: 0;
            right: 0;
            height: 65px;
            border-bottom: 3px solid #781D2B;
        }

        .brand {
            color: #781D2B;
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .subtitle {
            font-size: 9px;
            color: #666;
        }

        footer {
            position: fixed;
            bottom: -43px;
            left: 0;
            right: 0;
            border-top: 1px solid #ddd;
            padding-top: 7px;
            color: #777;
            font-size: 8px;
            text-align: center;
        }

        .student-card {
            background: #f5f1f2;
            border-left: 4px solid #781D2B;
            padding: 10px 12px;
            margin-bottom: 14px;
        }

        .student-name {
            font-size: 15px;
            font-weight: bold;
            color: #50121C;
            margin-bottom: 5px;
        }

        .student-info {
            width: 100%;
            border-collapse: collapse;
        }

        .student-info td {
            padding: 3px 8px 3px 0;
            width: 50%;
        }

        .section {
            margin-bottom: 12px;
        }

        .section-title {
            background: #781D2B;
            color: white;
            padding: 6px 8px;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .record-title {
            color: #781D2B;
            font-weight: bold;
            font-size: 9px;
            margin: 7px 0 4px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 3px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .data-table td {
            padding: 4px 6px;
            border-bottom: 1px solid #e8e8e8;
            vertical-align: top;
            word-wrap: break-word;
        }

        .data-table td:first-child {
            width: 38%;
            color: #555;
            font-weight: bold;
        }

        .data-table tr:nth-child(even) {
            background: #fafafa;
        }

        /* DISTRIBUCIÓN EN DOS COLUMNAS */
        .two-columns {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin-left: -10px;
        }

        .two-columns td {
            width: 50%;
            vertical-align: top;
        }

        .column-section {
            margin-bottom: 12px;
        }

        /* INTERACCIONES UNA AL LADO DE LA OTRA */
        .interaction-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px;
        }

        .interaction-table td {
            width: 50%;
            vertical-align: top;
            border: 1px solid #e5e5e5;
            padding: 7px;
            background: #fafafa;
        }

        .interaction-table .record-title {
            margin-top: 0;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

<header>
    <div class="brand">INTEGRA</div>
    <div class="subtitle">
        SISTEMA INTEGRAL DE GESTIÓN Y SEGUIMIENTO ESTUDIANTIL
    </div>
</header>

<footer>
    Sistema Integral de Gestión y Seguimiento Estudiantil
    &nbsp; | &nbsp;
    Página <span class="page-number"></span>
</footer>

<main>

    <div class="student-card">
        <div class="student-name">
            {{ trim($student->nombre . ' ' . $student->primer_apellido . ' ' . $student->segundo_apellido) }}
        </div>

        <table class="student-info">
            <tr>
                <td>
                    <strong>Documento:</strong>
                    {{ $student->documento }}
                </td>
                <td>
                    <strong>Correo:</strong>
                    {{ $student->user->email ?? '' }}
                </td>
            </tr>
        </table>
    </div>

    {{-- INFORMACIÓN GENERAL Y PERFIL DE INGRESO --}}
    @if(!empty($sections['Información general']) || !empty($sections['Perfil de ingreso']))

        <table class="two-columns">
            <tr>

                <td>
                    @if(!empty($sections['Información general']))
                        <div class="column-section">
                            <div class="section-title">INFORMACIÓN GENERAL</div>

                            <table class="data-table">
                                @foreach($sections['Información general'] as $field => $value)
                                    <tr>
                                        <td>{{ $field }}</td>
                                        <td>{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    @endif
                </td>

                <td>
                    @if(!empty($sections['Perfil de ingreso']))
                        <div class="column-section">
                            <div class="section-title">PERFIL DE INGRESO</div>

                            <table class="data-table">
                                @foreach($sections['Perfil de ingreso'] as $field => $value)
                                    <tr>
                                        <td>{{ $field }}</td>
                                        <td>{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    @endif
                </td>

            </tr>
        </table>

    @endif

    {{-- INTERACCIÓN INTERDISCIPLINAR --}}
    @if(!empty($sections['Interacción interdisciplinar']))

        <div class="section">
            <div class="section-title">INTERACCIÓN INTERDISCIPLINAR</div>

            @php
                $interacciones = array_chunk(
                    $sections['Interacción interdisciplinar'],
                    2,
                    true
                );
            @endphp

            <table class="interaction-table">
                @foreach($interacciones as $fila)
                    <tr>
                        @foreach($fila as $recordName => $recordData)
                            <td>
                                <div class="record-title">{{ $recordName }}</div>

                                <table class="data-table">
                                    @foreach($recordData as $field => $value)
                                        <tr>
                                            <td>{{ $field }}</td>
                                            <td>{{ $value }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>
                        @endforeach

                        @if(count($fila) == 1)
                            <td></td>
                        @endif
                    </tr>
                @endforeach
            </table>
        </div>

    @endif

    {{-- DEMÁS SECCIONES --}}
    @foreach($sections as $sectionName => $sectionData)

        @if(!in_array($sectionName, [
            'Información general',
            'Perfil de ingreso',
            'Interacción interdisciplinar'
        ]) && !empty($sectionData))

            <div class="section">
                <div class="section-title">
                    {{ strtoupper($sectionName) }}
                </div>

                @php
                    $multiple = false;

                    foreach ($sectionData as $value) {
                        if (is_array($value)) {
                            $multiple = true;
                            break;
                        }
                    }
                @endphp

                @if($multiple)

                    @foreach($sectionData as $recordName => $recordData)
                        @if(!empty($recordData))

                            <div class="record-title">{{ $recordName }}</div>

                            <table class="data-table">
                                @foreach($recordData as $field => $value)
                                    @if($value !== null && $value !== '')
                                        <tr>
                                            <td>{{ $field }}</td>
                                            <td>{{ $value }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </table>

                        @endif
                    @endforeach

                @else

                    <table class="data-table">
                        @foreach($sectionData as $field => $value)
                            @if($value !== null && $value !== '')
                                <tr>
                                    <td>{{ $field }}</td>
                                    <td>{{ $value }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </table>

                @endif
            </div>

        @endif

    @endforeach

</main>

</body>
</html>
