@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="top-header">
    <div class="greeting">
        Good afternoon, Juan. 
        <div id="current-date" class="current-date"></div> 
        <h1 class="page-title">Alumni Data Overview</h1>
    </div>

    <div class="header-widgets">
        <button id="download-pdf" class="download-button">
            <i class='bx bxs-file-pdf'></i> Download PDF
        </button>
    </div>
</div>

<!-- STAT CARDS -->
<div class="stats-container">
    <div class="card metric-card">
        <i class='bx bxs-user-detail icon-bg-green'></i>
        <div>
            <p class="metric-title">Total Alumni</p>
            <p class="metric-number">3,842</p>
        </div>
    </div>
    <div class="card metric-card">
        <i class='bx bxs-briefcase icon-bg-green-secondary'></i>
        <div>
            <p class="metric-title">Employed</p>
            <p class="metric-number">3,300</p>
        </div>
    </div>
    <div class="card metric-card">
        <i class='bx bxs-store icon-bg-yellow'></i>
        <div>
            <p class="metric-title">Self-Employed</p>
            <p class="metric-number">250</p>
        </div>
    </div>
    <div class="card metric-card">
        <i class='bx bx-history icon-bg-red'></i>
        <div>
            <p class="metric-title">Unemployed</p>
            <p class="metric-number">292</p>
        </div>
    </div>
</div>

<!-- CHARTS -->
<section class="dashboard-grid">
    <div class="chart-container">
        <div class="card chart-card-lg">
            <div class="card-header">
                <h3>Employment Status Trends</h3>
                <select class="chart-filter">
                    <option>Last 12 Months</option>
                    <option>Last 6 Months</option>
                </select>
            </div>
            <div class="chart-content">
                <canvas id="employmentChart"></canvas>
            </div>
        </div>

        <div class="card chart-card-sm">
            <div class="card-header">
                <h3>Industry Distribution</h3>
                <select class="chart-filter">
                    <option>2024</option>
                    <option>2023</option>
                </select>
            </div>
            <div class="chart-content chart-content-doughnut">
                <canvas id="industryChart"></canvas>
            </div>
        </div>
    </div>
</section>
@endsection
