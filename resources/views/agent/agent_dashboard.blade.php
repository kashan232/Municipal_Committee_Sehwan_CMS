@include('include.main_header')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
    :root {
        --primary: #044b25;
        --primary-light: #0d7a40;
        --accent: #dca725;
        --white: #ffffff;
    }

    body {
        font-family: 'Outfit', sans-serif;
        background-color: #f4f7f6;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, var(--primary) 0%, #153b24 100%);
        border-radius: 20px;
        padding: 40px;
        color: var(--white);
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(4, 75, 37, 0.2);
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(220, 167, 37, 0.15);
        border-radius: 50%;
        filter: blur(50px);
    }

    .welcome-banner h1 {
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 10px;
        color: var(--white);
    }

    .welcome-banner p {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 300;
        margin-bottom: 0;
    }

    /* Dashboard Cards */
    .dashboard-card {
        border: none;
        border-radius: 20px;
        padding: 25px;
        color: var(--white);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .card-primary { background: linear-gradient(135deg, #0d7a40 0%, #044b25 100%); }
    .card-warning { background: linear-gradient(135deg, #ffca28 0%, #ffb300 100%); color: #333 !important; }
    .card-success { background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%); }
    .card-danger { background: linear-gradient(135deg, #ef5350 0%, #e53935 100%); }

    /* Glossy Orb inside Card */
    .dashboard-card::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        filter: blur(20px);
        transition: all 0.4s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .dashboard-card:hover::before {
        transform: scale(1.5);
    }

    .dashboard-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-right: 20px;
        background: rgba(255, 255, 255, 0.2);
        color: inherit;
        backdrop-filter: blur(5px);
        transition: all 0.4s ease;
        box-shadow: inset 0 0 10px rgba(255,255,255,0.3);
    }

    .dashboard-card:hover .dashboard-icon {
        transform: scale(1.1) rotate(10deg);
        background: rgba(255, 255, 255, 0.3);
    }

    .dashboard-title {
        font-size: 15px;
        color: inherit;
        opacity: 0.9;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .dashboard-value {
        font-size: 36px;
        font-weight: 800;
        color: inherit;
        margin: 0;
        line-height: 1;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .content-box {
        background: var(--white);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
    }

    .content-box h5 {
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 25px;
        font-size: 1.3rem;
        letter-spacing: 0.5px;
    }
</style>

<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h1>Welcome to Municipal Committee Sehwan</h1>
                <p>Hello, <strong>{{ Auth::user()->name }}</strong> (Dashboard)</p>
            </div>

            <!-- Dashboard Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('bhc-complaints') }}" style="text-decoration: none;">
                        <div class="dashboard-card card-primary">
                            <div class="dashboard-icon"><i class="fas fa-file-alt"></i></div>
                            <div>
                                <p class="dashboard-title">Total Complaints</p>
                                <h3 class="dashboard-value">{{ $bhcCount }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('bhc-complaints', ['status' => 'pending']) }}" style="text-decoration: none;">
                        <div class="dashboard-card card-warning">
                            <div class="dashboard-icon"><i class="fas fa-hourglass-half"></i></div>
                            <div>
                                <p class="dashboard-title text-dark">Pending</p>
                                <h3 class="dashboard-value text-dark">{{ $bhcPending }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('bhc-complaints', ['status' => 'resolved']) }}" style="text-decoration: none;">
                        <div class="dashboard-card card-success">
                            <div class="dashboard-icon"><i class="fas fa-check-circle"></i></div>
                            <div>
                                <p class="dashboard-title">Resolved</p>
                                <h3 class="dashboard-value">{{ $bhcResolved }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('bhc-complaints', ['status' => 'unresolved']) }}" style="text-decoration: none;">
                        <div class="dashboard-card card-danger">
                            <div class="dashboard-icon"><i class="fas fa-times-circle"></i></div>
                            <div>
                                <p class="dashboard-title">Rejected</p>
                                <h3 class="dashboard-value">{{ $bhcUnresolved }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Location Chart -->
                <div class="col-12">
                    <div class="content-box">
                        <h5><i class="fas fa-map-marked-alt me-2"></i> Top 10 UCs with most Complaints</h5>
                        <div id="locationChart" style="height: 350px;"></div>
                    </div>
                </div>
            </div>
                
            <div class="row mt-4">
                <!-- Category Chart -->
                <div class="col-12">
                    <div class="content-box">
                        <h5><i class="fas fa-tags me-2"></i> Complaints by Category</h5>
                        <div id="categoryChart" style="height: 350px;"></div>
                    </div>
                </div>
            </div>

            @if(isset($agentPerformance) && count($agentPerformance) > 0)
            <div class="row mt-4">
                <!-- Agent Performance Chart -->
                <div class="col-12">
                    <div class="content-box">
                        <h5><i class="fas fa-users-cog me-2"></i> Agent Performance</h5>
                        <div id="agentChart" style="height: 350px;"></div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

    @include('include.powerd_by')
</div>

@include('include.footer_links')
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // --- Location Chart ---
        const locData = @json($locationStats);
        const locLabels = Object.keys(locData);
        const locSeries = Object.values(locData);

        const locOptions = {
            chart: {
                type: 'bar',
                height: 400,
                toolbar: { show: false },
                fontFamily: 'Outfit, sans-serif'
            },
            series: [{ name: 'Complaints', data: locSeries }],
            xaxis: { 
                categories: locLabels,
                labels: { rotate: -45, style: { fontSize: '11px' } }
            },
            colors: ['#0d7a40'],
            plotOptions: {
                bar: { horizontal: false, borderRadius: 4, columnWidth: '50%' }
            },
            dataLabels: { enabled: true }
        };
        new ApexCharts(document.querySelector("#locationChart"), locOptions).render();

        // --- Category Chart (Beautiful Distributed Bar) ---
        const catData = @json($categoryStats);
        const catLabels = Object.keys(catData);
        const catSeries = Object.values(catData);

        const catOptions = {
            chart: {
                type: 'bar',
                height: 350,
                toolbar: { show: false },
                fontFamily: 'Outfit, sans-serif'
            },
            series: [{ name: 'Complaints', data: catSeries }],
            xaxis: { categories: catLabels },
            colors: ['#044b25', '#dca725', '#ffc107', '#dc3545', '#17a2b8', '#6c757d', '#6610f2', '#e83e8c'],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '50%',
                    distributed: true
                }
            },
            dataLabels: { enabled: true },
            legend: { show: false }
        };
        new ApexCharts(document.querySelector("#categoryChart"), catOptions).render();

        // --- Agent Performance Chart ---
        @if(isset($agentPerformance) && count($agentPerformance) > 0)
        const agentDataRaw = @json($agentPerformance);
        const agentLabels = agentDataRaw.map(a => a.name);
        const agentSeries = agentDataRaw.map(a => a.count);

        const agentOptions = {
            chart: {
                type: 'bar',
                height: 350,
                toolbar: { show: false },
                fontFamily: 'Outfit, sans-serif'
            },
            series: [{ name: 'Registered', data: agentSeries }],
            xaxis: { categories: agentLabels },
            colors: ['#17a2b8'],
            plotOptions: {
                bar: {
                    horizontal: true,
                    borderRadius: 4,
                    barHeight: '50%'
                }
            },
            dataLabels: { enabled: true }
        };
        new ApexCharts(document.querySelector("#agentChart"), agentOptions).render();
        @endif
    });
</script>
