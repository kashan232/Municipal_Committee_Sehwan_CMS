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

    .card-agents {
        background: linear-gradient(135deg, #0d7a40 0%, #044b25 100%);
    }

    .card-complaints {
        background: linear-gradient(135deg, #e5b93d 0%, #dca725 100%);
    }
    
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
        color: var(--white);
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
        color: rgba(255, 255, 255, 0.9);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .dashboard-value {
        font-size: 36px;
        font-weight: 800;
        color: var(--white);
        margin: 0;
        line-height: 1;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    /* Tables & Charts */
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

    .table {
        border-collapse: separate;
        border-spacing: 0 12px;
        margin-top: -12px;
    }

    .table thead th {
        border: none;
        background: rgba(4, 75, 37, 0.05);
        color: var(--primary);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
        padding: 15px;
        border-radius: 8px;
    }

    .table tbody tr {
        background: #fff;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        transition: transform 0.2s;
    }

    .table tbody tr:hover {
        transform: scale(1.02);
        z-index: 10;
        position: relative;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .table tbody td {
        border: none;
        padding: 18px 15px;
        vertical-align: middle;
        color: #444;
        font-weight: 500;
    }

    .table tbody td:first-child {
        border-radius: 12px 0 0 12px;
    }

    .table tbody td:last-child {
        border-radius: 0 12px 12px 0;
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
                <p>Complaint Management System - Admin Dashboard</p>
            </div>

            <!-- Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('agents') }}" style="text-decoration: none;">
                        <div class="dashboard-card card-agents">
                            <div class="dashboard-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <p class="dashboard-title">Total Agents</p>
                                <h3 class="dashboard-value">{{ $agentCount }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-4 col-md-6">
                    <a href="{{ route('bhc-complaints') }}" style="text-decoration: none;">
                        <div class="dashboard-card card-complaints">
                            <div class="dashboard-icon">
                                <i class="fas fa-file-signature"></i>
                            </div>
                            <div>
                                <p class="dashboard-title">Complaints</p>
                                <h3 class="dashboard-value">{{ $bhcTotal }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="row">
                <!-- Agent Performance -->
                <div class="col-xl-6 col-lg-12">
                    <div class="content-box">
                        <h5><i class="fas fa-chart-line me-2"></i> Agent Performance</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Agent Name</th>
                                        <th class="text-center">Forms Filled</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($agentPerformance as $agent)
                                    <tr>
                                        <td class="font-w600 text-dark">{{ $agent['name'] }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.bhc.agent', $agent['id']) }}" class="badge badge-primary px-3 py-2" style="background: var(--primary);">
                                                {{ $agent['bhc_count'] }}
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @if(count($agentPerformance) == 0)
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">No agents found</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Chart -->
                <div class="col-xl-6 col-lg-12">
                    <div class="content-box">
                        <h5><i class="fas fa-chart-bar me-2"></i> Complaints by District</h5>
                        <div id="chartDataContainer"
                            data-bhc-districts="{{ json_encode($bhcByDistrict->pluck('district')) }}"
                            data-bhc-counts="{{ json_encode($bhcByDistrict->pluck('total')) }}">
                        </div>
                        <div id="bhcChart" style="min-height: 300px;"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @include('include.powerd_by')

</div>
@include('include.footer_links')
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.getElementById('chartDataContainer');

        const bhcDistricts = JSON.parse(container.dataset.bhcDistricts || "[]");
        const bhcCounts = JSON.parse(container.dataset.bhcCounts || "[]");

        // BHC Chart
        const bhcOptions = {
            chart: {
                type: 'bar',
                height: 300,
                toolbar: { show: false },
                fontFamily: 'Outfit, sans-serif'
            },
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    columnWidth: '45%',
                }
            },
            dataLabels: {
                enabled: false
            },
            series: [{
                name: 'Complaints',
                data: bhcCounts
            }],
            xaxis: {
                categories: bhcDistricts,
                labels: {
                    style: { colors: '#888', fontSize: '13px' }
                }
            },
            yaxis: {
                labels: {
                    style: { colors: '#888', fontSize: '13px' }
                }
            },
            colors: ['#044b25'],
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    type: "vertical",
                    shadeIntensity: 0.5,
                    gradientToColors: ['#0d7a40'],
                    inverseColors: false,
                    opacityFrom: 1,
                    opacityTo: 0.8,
                    stops: [0, 100]
                }
            },
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 4,
            }
        };

        if(document.querySelector("#bhcChart")) {
            new ApexCharts(document.querySelector("#bhcChart"), bhcOptions).render();
        }
    });
</script>
</body>
</html>
