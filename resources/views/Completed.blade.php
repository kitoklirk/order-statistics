<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статистика заказов</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1>Статистика выполненных заказов</h1>
            <p class="text-muted">Статистика за последние 7 дней</p>

            <div class="alert alert-info">
                <strong>Текущий пользователь:</strong> {{ auth()->user()->name ?? 'Test User' }} (ID: {{ auth()->id() ?? 1 }})
            </div>

            <div id="error-alert" class="alert alert-danger d-none">
                <strong>Ошибка:</strong> <span id="error-message"></span>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <h5 class="card-title">Общий заработок</h5>
                            <h3 id="total-earnings">0 руб.</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <h5 class="card-title">Общее время</h5>
                            <h3 id="total-hours">0 часов</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-info">
                        <div class="card-body">
                            <h5 class="card-title">Всего заказов</h5>
                            <h3 id="total-orders">0</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Детальная статистика по дням</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="statistics-table">
                            <thead>
                            <tr>
                                <th>Дата</th>
                                <th>Заработок (руб.)</th>
                                <th>Отработанное время (часов)</th>
                                <th>Количество заказов</th>
                            </tr>
                            </thead>
                            <tbody id="statistics-body">
                            <tr>
                                <td colspan="4" class="text-center">Загрузка данных...</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">График статистики</h5>
                </div>
                <div class="card-body">
                    <canvas id="statistics-chart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadStatistics();

        function loadStatistics() {
            console.log('Loading statistics...');

            fetch('/statistics/data')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Data received:', data);
                    updateSummary(data.summary);
                    updateTable(data.statistics);
                    updateChart(data.statistics);
                })
                .catch(error => {
                    console.error('Error loading statistics:', error);
                    showError('Не удалось загрузить данные: ' + error.message);
                    showDemoData();
                });
        }

        function updateSummary(summary) {
            document.getElementById('total-earnings').textContent =
                summary.total_earnings.toFixed(2) + ' руб.';
            document.getElementById('total-hours').textContent =
                summary.total_hours.toFixed(2) + ' часов';
            document.getElementById('total-orders').textContent =
                summary.total_orders;
        }

        function updateTable(statistics) {
            const tbody = document.getElementById('statistics-body');
            tbody.innerHTML = '';

            if (statistics.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">Нет данных для отображения</td></tr>';
                return;
            }

            statistics.forEach(stat => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${formatDate(stat.date)}</td>
                    <td>${stat.total_earnings.toFixed(2)}</td>
                    <td>${stat.total_hours.toFixed(2)}</td>
                    <td>${stat.orders_count}</td>
                `;
                tbody.appendChild(row);
            });
        }

        function updateChart(statistics) {
            const ctx = document.getElementById('statistics-chart').getContext('2d');
            const dates = statistics.map(stat => formatDate(stat.date));
            const earnings = statistics.map(stat => stat.total_earnings);
            const hours = statistics.map(stat => stat.total_hours);


            if (window.statisticsChart) {
                window.statisticsChart.destroy();
            }

            window.statisticsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dates,
                    datasets: [
                        {
                            label: 'Заработок (руб.)',
                            data: earnings,
                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Время (часов)',
                            data: hours,
                            type: 'line',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            backgroundColor: 'rgba(255, 99, 132, 0.1)',
                            borderWidth: 2,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Заработок (руб.)'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Время (часов)'
                            },
                            grid: {
                                drawOnChartArea: false,
                            },
                        }
                    }
                }
            });
        }

        function showError(message) {
            document.getElementById('error-message').textContent = message;
            document.getElementById('error-alert').classList.remove('d-none');
        }

        function showDemoData() {
            // данные для отображения
            const demoStats = [];
            let demoTotalEarnings = 0;
            let demoTotalHours = 0;
            let demoTotalOrders = 0;

            for (let i = 6; i >= 0; i--) {
                const date = new Date();
                date.setDate(date.getDate() - i);

                const earnings = Math.random() * 4000 + 1000;
                const hours = Math.random() * 7 + 3;
                const orders = Math.floor(Math.random() * 4) + 1;

                demoStats.push({
                    date: date.toISOString().split('T')[0],
                    date_formatted: formatDate(date.toISOString().split('T')[0]),
                    total_earnings: earnings,
                    total_hours: hours,
                    orders_count: orders
                });

                demoTotalEarnings += earnings;
                demoTotalHours += hours;
                demoTotalOrders += orders;
            }

            updateSummary({
                total_earnings: demoTotalEarnings,
                total_hours: demoTotalHours,
                total_orders: demoTotalOrders
            });
            updateTable(demoStats);
            updateChart(demoStats);
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('ru-RU');
        }
    });
</script>
</body>
</html>
