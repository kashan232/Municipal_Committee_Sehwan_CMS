@include('admin.include.main_header')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
    #map {
        width: 100%;
        height: 400px;
    }

    .list-group-item {
        padding: 5px 8px !important;
    }


    .dashboard-card {
        border: none;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
        background: #fff;
        margin: 10px 0;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .dashboard-icon {
        background: #f0f0f0;
        color: #4ba064;
        border-radius: 50%;
        padding: 15px;
        font-size: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .dashboard-title {
        margin: 0;
        font-size: 16px;
        color: #555;
    }

    .dashboard-value {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }

    .dashboard-link {
        text-decoration: none;
    }

    .chart-box {
        border: 1px solid #ddd;
        background: #fff;
        border-radius: 10px;
    }
</style>
<div id="main-wrapper">
    @include('admin.include.header')
    @include('admin.include.navbar')
    @include('admin.include.sidebar')
    <div class="content-body">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-xl-4 col-md-6">
                    <a href="#" class="dashboard-link">
                        <div class="dashboard-card">
                            <div class="d-flex align-items-center">
                                <div class="dashboard-icon bg-primary text-white">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <p class="dashboard-title">Total Agents</p>
                                    <h3 class="dashboard-value">{{ $agentCount }}</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-4 col-md-6">
                    <a href="#" class="dashboard-link">
                        <div class="dashboard-card">
                            <div class="d-flex align-items-center">
                                <div class="dashboard-icon bg-success text-white">
                                    <i class="fas fa-notes-medical"></i>
                                </div>
                                <div>
                                    <p class="dashboard-title"> BHC Complaints</p>
                                    <h3 class="dashboard-value">{{ $bhcTotal }}</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-4 col-md-6">
                    <a href="#" class="dashboard-link">
                        <div class="dashboard-card">
                            <div class="d-flex align-items-center">
                                <div class="dashboard-icon bg-warning text-white">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <div>
                                    <p class="dashboard-title"> Extension Complaints</p>
                                    <h3 class="dashboard-value">{{ $extTotal }}</h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow-sm p-3 mb-4 bg-white rounded">
                        <h5 class="mb-3">Agent Performance Report</h5>
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Agent Name</th>
                                    <th>BHC Forms Filled</th>
                                    <th>Extension Forms Filled</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agentPerformance as $agent)
                                <tr>
                                    <td>{{ $agent['name'] }}</td>
                                    <td><a href="{{ route('admin.bhc.agent', $agent['id']) }}">{{ $agent['bhc_count'] }}</a></td>
                                    <td><a href="{{ route('admin.extension.agent', $agent['id']) }}">{{ $agent['extension_count'] }}</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            <div id="chartDataContainer"
                data-bhc-districts="{{ json_encode($bhcByDistrict->pluck('district')) }}"
                data-bhc-counts="{{ json_encode($bhcByDistrict->pluck('total')) }}"
                data-ext-districts="{{ json_encode($extByDistrict->pluck('district')) }}"
                data-ext-counts="{{ json_encode($extByDistrict->pluck('total')) }}">
            </div>

            <!-- Chart 1 -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="chart-box p-3 bg-white shadow rounded">
                        <h5 class="mb-3">📊 BHC Complaints by District</h5>
                        <div id="bhcChart"></div>
                    </div>
                </div>
            </div>

            <!-- Chart 2 -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="chart-box p-3 bg-white shadow rounded">
                        <h5 class="mb-3">📈 Extension Complaints by District</h5>
                        <div id="extensionChart"></div>
                    </div>
                </div>
            </div>


        </div>
    </div>
    @include('admin.include.powerd_by')

</div>
@include('admin.include.footer_links')
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.getElementById('chartDataContainer');

        const bhcDistricts = JSON.parse(container.dataset.bhcDistricts || "[]");
        const bhcCounts = JSON.parse(container.dataset.bhcCounts || "[]");
        const extDistricts = JSON.parse(container.dataset.extDistricts || "[]");
        const extCounts = JSON.parse(container.dataset.extCounts || "[]");

        // BHC Chart
        const bhcOptions = {
            chart: {
                type: 'bar',
                height: 300
            },
            series: [{
                name: 'BHC Complaints',
                data: bhcCounts
            }],
            xaxis: {
                categories: bhcDistricts
            },
            colors: ['#4ba064']
        };

        // Extension Chart
        const extOptions = {
            chart: {
                type: 'bar',
                height: 300
            },
            series: [{
                name: 'Extension Complaints',
                data: extCounts
            }],
            xaxis: {
                categories: extDistricts
            },
            colors: ['#007bff']
        };

        new ApexCharts(document.querySelector("#bhcChart"), bhcOptions).render();
        new ApexCharts(document.querySelector("#extensionChart"), extOptions).render();
    });
</script>
</body>

</html>