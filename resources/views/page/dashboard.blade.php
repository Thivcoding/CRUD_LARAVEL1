@extends('master')

@section('title', 'Home Dashboard')
@section('titleHeader', 'Home Dashboard')

@section('content')
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Total Revenue</span>
                <div class="stat-icon blue">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
            <div class="stat-value">$45,231</div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up"></i>
                <span>+20.1% from last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Active Users</span>
                <div class="stat-icon green">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="stat-value">2,350</div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up"></i>
                <span>+15.3% from last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Total Orders</span>
                <div class="stat-icon purple">
                    <i class="bi bi-cart"></i>
                </div>
            </div>
            <div class="stat-value">1,234</div>
            <div class="stat-change negative">
                <i class="bi bi-arrow-down"></i>
                <span>-4.2% from last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Conversion Rate</span>
                <div class="stat-icon orange">
                    <i class="bi bi-graph-up"></i>
                </div>
            </div>
            <div class="stat-value">3.24%</div>
            <div class="stat-change positive">
                <i class="bi bi-arrow-up"></i>
                <span>+8.7% from last month</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Revenue Overview</h3>
                    <div class="chart-legend">
                        <div class="legend-item">
                            <span class="legend-dot" style="background-color: var(--accent-blue);"></span>
                            <span>Revenue</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot" style="background-color: var(--accent-green);"></span>
                            <span>Profit</span>
                        </div>
                    </div>
                </div>
                <canvas id="revenueChart" height="80"></canvas>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Traffic Sources</h3>
                </div>
                <canvas id="trafficChart" height="200"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Revenue',
                data: [12000,19000,15000,25000,22000,30000,28000,35000,32000,40000,38000,45000],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.1)',
                tension: 0.4,
                fill: true
            },{
                label: 'Profit',
                data: [8000,12000,10000,18000,15000,22000,20000,26000,24000,30000,28000,33000],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });

    // Traffic Chart
    const trafficCtx = document.getElementById('trafficChart').getContext('2d');
    const trafficChart = new Chart(trafficCtx, {
        type: 'doughnut',
        data: {
            labels: ['Direct', 'Social Media', 'Organic Search', 'Referral'],
            datasets: [{
                data: [35, 25, 30, 10],
                backgroundColor: ['#3b82f6','#10b981','#8b5cf6','#f59e0b'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });
</script>
@endpush
