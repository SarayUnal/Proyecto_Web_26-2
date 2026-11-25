
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIGE - Estadísticas de solicitudes</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f7f5f5;
            font-family: Arial, sans-serif;
        }

        .statistics-container {
            max-width: 1100px;
            margin: 40px auto;
        }

        .statistics-title {
            color: #58121e;
            font-weight: 700;
        }

        .statistics-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        }

        .total-card {
            background: #781d2b;
            color: white;
        }

        .total-number {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .section-title {
            color: #58121e;
            font-weight: 700;
        }

        .table thead th {
            color: #58121e;
        }
    </style>
</head>

<body>

    @include('partials.header')

    <main class="container statistics-container">

        <div class="mb-4">
            <h2 class="statistics-title">Estadísticas de solicitudes</h2>

            <p class="text-muted">
                Consulta los tipos de solicitudes más registrados por los estudiantes.
            </p>
        </div>

        <!-- TOTAL DE SOLICITUDES -->
        <div class="card statistics-card total-card mb-4">
            <div class="card-body p-4">
                <p class="mb-1">Total de solicitudes registradas</p>

                <div class="total-number">
                    {{ $totalSolicitudes }}
                </div>
            </div>
        </div>

        <!-- GRÁFICO -->
        <div class="card statistics-card mb-4">
            <div class="card-body p-4">

                <h5 class="section-title mb-4">
                    Solicitudes por tipo
                </h5>

                <canvas id="solicitudesChart"></canvas>

            </div>
        </div>

        <!-- TABLA DE FRECUENCIAS -->
        <div class="card statistics-card mb-4">
            <div class="card-body p-4">

                <h5 class="section-title mb-3">
                    Detalle de solicitudes
                </h5>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Tipo de solicitud</th>
                                <th class="text-center">Cantidad registrada</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($estadisticas as $dato)
                                <tr>
                                    <td>{{ $dato->tipo }}</td>

                                    <td class="text-center">
                                        <strong>{{ $dato->cantidad }}</strong>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const tipos = @json($tipos);
        const cantidades = @json($cantidades);

        const ctx = document.getElementById('solicitudesChart');

        new Chart(ctx, {
            type: 'bar',

            data: {
                labels: tipos,

                datasets: [{
                    label: 'Solicitudes registradas',
                    data: cantidades,
                    backgroundColor: '#781d2b',
                    borderRadius: 6,
                    barThickness: 25
                }]
            },

            options: {
                indexAxis: 'y',

                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 1
                        }
                    }
                }
            }
        });

        ctx.parentElement.style.height = '430px';
    </script>

</body>
</html>
