<!DOCTYPE html>
<html>
<head>
    <title>Diagrama Circular</title>
    <!-- Incluir los archivos necesarios de Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div style="width: 50%;">
        <canvas id="myChart"></canvas>
    </div>

    <script>
        // Obtener el contexto del lienzo
        var ctx = document.getElementById('myChart').getContext('2d');

        // Datos para el gráfico
        var data = {
            datasets: [{
                data: [3, 0, 0], // Valores de atendidos, no atendidos, observados
                backgroundColor: [
                    'green', // Color para atendidos
                    'red',   // Color para no atendidos
                    'yellow' // Color para observados
                ]
            }],
            labels: [
                'Atendidos',
                'No Atendidos',
                'Observados'
            ]
        };

        // Opciones del gráfico
        var options = {
            responsive: true,
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                text: 'Diagrama Circular - Tipo de Atención'
            },
            animation: {
                animateScale: true,
                animateRotate: true
            }
        };

        // Crear el gráfico circular
        var myPieChart = new Chart(ctx, {
            type: 'doughnut',
            data: data,
            options: options
        });
    </script>
</body>
</html>