@include('admin.include.main_header')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<style>
    .dashboard-card {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        background: linear-gradient(135deg, #ffffff, #f9f9f9);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        padding: 22px;
        transition: all 0.3s ease;
        height: 150px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .dashboard-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
    }

    .dashboard-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #fff;
        flex-shrink: 0;
        box-shadow: inset 0 2px 6px rgba(255, 255, 255, 0.3);
    }

    .dashboard-card h5 {
        font-size: 14px;
        font-weight: 500;
        color: #6c757d;
        margin-bottom: 6px;
    }

    .dashboard-card h3 {
        font-size: 30px;
        font-weight: 700;
        margin: 0;
    }

    /* Gradient Icon Backgrounds */
    .bg-success-custom {
        background: linear-gradient(135deg, #28a745, #5dd39e);
    }

    .bg-primary-custom {
        background: linear-gradient(135deg, #0d6efd, #5a8dee);
    }

    .bg-warning-custom {
        background: linear-gradient(135deg, #ffc107, #ffdd57);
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

            <div class="row">
                <div class="col-md-4 mb-4">
                    <a href="{{ route('bhc-complaints') }}" style="text-decoration: none!important;" class="text-dark">
                        <div class="dashboard-card">
                            <div class="dashboard-icon bg-success-custom">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>
                                <h5>BHC Complaints</h5>
                                <h3>{{ $bhcTotal }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 mb-4">
                    <a href="{{ route('extension-complaints') }}" style="text-decoration: none!important;" class="text-dark">
                        <div class="dashboard-card">
                            <div class="dashboard-icon bg-primary-custom">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div>
                                <h5>Extension Complaints</h5>
                                <h3>{{ $extTotal }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 mb-4">
                    <a href="{{ route('bhc-registration-inquiry') }}" style="text-decoration: none!important;" class="text-dark">
                        <div class="dashboard-card">
                            <div class="dashboard-icon bg-warning-custom">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div>
                                <h5>Registration Inquiries</h5>
                                <h3>{{ $regInquiryCount }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Pending Complaints -->
                <div class="col-md-4 mb-4">
                    <a href="{{ route('bhc-complaints', ['status' => 'pending']) }}" style="text-decoration: none!important;" class="text-dark">
                        <div class="dashboard-card">
                            <div class="dashboard-icon bg-secondary">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <div>
                                <h5>Pending Complaints</h5>
                                <h3 class="text-dark">{{ $pendingCount }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Resolved Complaints -->
                <div class="col-md-4 mb-4">
                    <a href="{{ route('bhc-complaints', ['status' => 'resolved']) }}" style="text-decoration: none!important;" class="text-dark">
                        <div class="dashboard-card">
                            <div class="dashboard-icon bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h5>Resolved Complaints</h5>
                                <h3 class="text-dark">{{ $resolvedCount }}</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Unresolved Complaints -->
                <div class="col-md-4 mb-4">
                    <a href="{{ route('bhc-complaints', ['status' => 'unresolved']) }}" style="text-decoration: none!important;" class="text-dark">
                        <div class="dashboard-card">
                            <div class="dashboard-icon bg-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div>
                                <h5>Rejected Complaints</h5>
                                <h3 class="text-dark">{{ $unresolvedCount }}</h3>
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

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="chart-box p-3 bg-white shadow rounded">
                        <h5 class="mb-3">📊 BHC Complaints by District</h5>
                        <div id="bhcCardChart" style="height:400px;"></div>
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
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    const bhcDistricts = @json($bhcByDistrict ->pluck('district'));
    const bhcTotal = @json($bhcByDistrict ->pluck('total_count'));
    const bhcPending = @json($bhcByDistrict ->pluck('pending_count'));
    const bhcResolved = @json($bhcByDistrict ->pluck('resolved_count'));
    const bhcUnresolved = @json($bhcByDistrict ->pluck('unresolved_count'));

    const options = {
        chart: {
            type: 'bar',
            height: 400,
            stacked: false,
            toolbar: {
                show: false
            }
        },
        series: [{
                name: 'Total',
                data: bhcTotal
            },
            {
                name: 'Pending',
                data: bhcPending
            },
            {
                name: 'Resolved',
                data: bhcResolved
            },
            {
                name: 'Unresolved',
                data: bhcUnresolved
            }
        ],
        xaxis: {
            categories: bhcDistricts,
            labels: {
                rotate: -45
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '100%'
            }
        },
        colors: ['#0d6efd', '#ffc107', '#28a745', '#dc3545'],
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " complaints";
                }
            }
        },
        legend: {
            position: 'top'
        }
    };

    document.addEventListener("DOMContentLoaded", () => {
        new ApexCharts(document.querySelector("#bhcCardChart"), options).render();
    });
</script>
<script>
    const extDistricts = @json($extByDistrict ->pluck('district'));
    const extData = @json($extByDistrict ->pluck('total'));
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

    new ApexCharts(document.querySelector("#extensionChart"), extOptions).render();
</script>

</body>

</html>