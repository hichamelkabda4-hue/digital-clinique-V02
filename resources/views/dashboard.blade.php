@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tableau de Bord</h1>
        <a href="#" class="btn btn-sm btn-primary shadow-sm">
            <i class="bi bi-download"></i> Générer Rapport
        </a>
    </div>

    <!-- Cartes de Statistiques Rapides -->
    <div class="row">
        <!-- Carte Utilisateurs -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Utilisateurs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">1,250</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people-fill fs-2 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte Revenus -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Revenus (Mensuel)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">4,500 €</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-currency-euro fs-2 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section des Graphiques -->
    <div class="row">
        <!-- Graphique de Croissance (Ligne) -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aperçu des Gains</h6>
                </div>
                <div class="card-body">
                    <canvas id="earningChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Répartition (Cercle / Doughnut) -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sources de Trafic</h6>
                </div>
                <div class="card-body">
                    <canvas id="sourceChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation du graphique de revenus
    const ctxEarning = document.getElementById('earningChart').getContext('2d');
    new Chart(ctxEarning, {
        type: 'line',
        data: {
            labels: ["Jan", "Fév", "Mar", "Avr", "Mai", "Juin", "Juil", "Août"],
            datasets: [{
                label: "Gains (€)",
                data: [500, 1200, 800, 1800, 1500, 2400, 1900, 3100],
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Initialisation du graphique circulaire
    const ctxSource = document.getElementById('sourceChart').getContext('2d');
    new Chart(ctxSource, {
        type: 'doughnut',
        data: {
            labels: ["Direct", "Social", "Référencement"],
            datasets: [{
                data: [55, 30, 15],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
                hoverOffset: 4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
@endsection
