@include('admin.include.main_header')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<style>
    .dashboard-card {
        border: none;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        background: #ffffff;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1);
    }

    .dashboard-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #fff;
        border-radius: 50%;
    }

    .bg-success-custom {
        background-color: #4ba064;
    }

    .bg-primary-custom {
        background-color: #007bff;
    }

    .chart-box {
        background: #fff;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
    }

    h5 {
        font-weight: 600;
    }

    h3 {
        margin-bottom: 0;
    }
</style>

<div id="main-wrapper">
    @include('admin.include.header')
    @include('admin.include.navbar')
    @include('admin.include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <h3 class="mb-4">Welcome, <strong>{{ Auth::user()->name }}</strong></h3>

            <!-- Cards Row -->
            <div class="row">
                <!-- Card 1 -->
                <div class="col-md-6 mb-4">
                    <a href="{{ route('bhc-complaints') }}" style="text-decoration: none!important;" class="text-dark">
                        <div class="dashboard-card">
                            <div class="dashboard-icon bg-success-custom">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>
                                <h5>BHC Complaints</h5>
                                <h3 class="text-dark">{{ $bhcCount }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6 mb-4">
                    <div class="dashboard-card">
                        <div class="dashboard-icon bg-primary-custom">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div>
                            <h5>Extension Complaints</h5>
                            <h3 class="text-dark">{{ $extensionCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="chart-box p-3 bg-white shadow rounded">
                        <h5 class="mb-3">📊 BHC Complaints by District</h5>
                        <div id="bhcChart"></div>
                    </div>
                </div>
            </div>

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
    // Data passed from controller
    const bhcDistricts = @json($bhcByDistrict->pluck('district'));
    const bhcData = @json($bhcByDistrict->pluck('total'));

    const extDistricts = @json($extByDistrict->pluck('district'));
    const extData = @json($extByDistrict->pluck('total'));

    // BHC Chart
    const bhcOptions = {
        chart: {
            type: 'bar',
            height: 300
        },
        series: [{
            name: 'BHC Complaints',
            data: bhcData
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
            data: extData
        }],
        xaxis: {
            categories: extDistricts
        },
        colors: ['#007bff']
    };

    new ApexCharts(document.querySelector("#bhcChart"), bhcOptions).render();
    new ApexCharts(document.querySelector("#extensionChart"), extOptions).render();
</script>
