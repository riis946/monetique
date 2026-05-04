@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    body { background-color: #f4f7fc; }
    .card-dashboard {
        background: white;
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    /* Conteneur pour limiter la hauteur des graphiques */
    .chart-container {
        position: relative;
        height: 180px; /* Taille réduite ici */
        width: 100%;
    }
    .stat-card-purple {
        background: linear-gradient(135deg, #6a5af9, #d66efd);
        color: white;
        border-radius: 15px;
        height: 100%;
    }
    .chart-label { font-size: 13px; font-weight: 700; color: #4a5568; text-transform: uppercase; letter-spacing: 0.5px; }
    .goal-value { font-size: 22px; font-weight: 800; }
</style>

<div class="container py-4">
    <div class="row">
        <!-- AREA CHART réduit -->
        <div class="col-md-8 mb-4">
            <div class="card card-dashboard p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="chart-label">📈 Flux ETH (Live)</span>
                </div>
                <div class="chart-container">
                    <canvas id="historyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- STAT CARD -->
        <div class="col-md-4 mb-4">
            <div class="card stat-card-purple border-0 p-4">
                <h2 class="fw-bold mb-0" id="totalValue">0.00 ETH</h2>
                <p class="opacity-75 small">Total accumulé</p>
                <div class="mt-2 text-end">
                    <i class="fa-brands fa-ethereum fa-2x opacity-25"></i>
                </div>
            </div>
        </div>

        <!-- DONUT réduit -->
        <div class="col-md-4 mb-4">
            <div class="card card-dashboard p-3 text-center">
                <p class="chart-label text-start mb-2">🎯 Objectif</p>
                <div class="chart-container" style="height: 150px;">
                    <canvas id="goalChart"></canvas>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                        <div id="goalText" class="goal-value text-primary">0%</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BAR CHART réduit -->
        <div class="col-md-8 mb-4">
            <div class="card card-dashboard p-3">
                <p class="chart-label mb-2">Répartition des flux</p>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let historyChart, goalChart, barChart;
let labels = ['14:00', '14:05', '14:10', '14:15'];
let values = [5, 12, 8, 15];
const goal = 200;

function liveUpdate() {
    const last = values[values.length - 1];
    const next = Math.max(2, last + (Math.random() * 8 - 4));
    labels.push(new Date().toLocaleTimeString().slice(0,5));
    values.push(+next.toFixed(2));
    if (labels.length > 8) { labels.shift(); values.shift(); }
    updateCharts();
}

function updateCharts() {
    historyChart.update('none');
    barChart.update('none');
    let total = values.reduce((a,b) => a + b, 0);
    let percent = Math.min(100, (total / goal) * 100).toFixed(1);
    goalChart.data.datasets[0].data = [total, Math.max(0, goal - total)];
    goalChart.update();
    document.getElementById('goalText').innerText = percent + "%";
    document.getElementById('totalValue').innerText = total.toFixed(2) + " ETH";
}

window.onload = function () {
    // Options communes pour réduire la taille visuelle
    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        layout: { padding: { top: 10, bottom: 10, left: 5, right: 5 } },
        plugins: { legend: { display: false } }
    };

    const histCtx = document.getElementById('historyChart').getContext('2d');
    const blueGrad = histCtx.createLinearGradient(0, 0, 0, 150);
    blueGrad.addColorStop(0, 'rgba(72, 118, 255, 0.3)');
    blueGrad.addColorStop(1, 'rgba(72, 118, 255, 0.0)');

    historyChart = new Chart(histCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                borderColor: '#4876ff',
                backgroundColor: blueGrad,
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 0 // On retire les points pour épurer
            }]
        },
        options: {
            ...commonOptions,
            scales: { 
                y: { display: false }, 
                x: { grid: { display: false }, ticks: { font: { size: 10 } } } 
            }
        }
    });

    goalChart = new Chart(document.getElementById('goalChart'), {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [0, goal],
                backgroundColor: ['#4876ff', '#f0f0f0'],
                borderWidth: 0
            }]
        },
        options: { ...commonOptions, cutout: '85%' }
    });

    barChart = new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: '#ff9f43',
                borderRadius: 4,
                barThickness: 10
            }]
        },
        options: {
            ...commonOptions,
            scales: { y: { display: false }, x: { grid: { display: false } } }
        }
    });

    setInterval(liveUpdate, 2000);
};
</script>

@endsection