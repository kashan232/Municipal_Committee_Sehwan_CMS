@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="row g-4 justify-content-center">
                <!-- Upload Form -->
                <div class="col-lg-7">
                    <div class="card h-100">
                        <div class="card-header border-0 pb-0 text-center mt-3">
                            <div class="mb-3">
                                <i class="la la-cloud-upload text-primary" style="font-size: 60px;"></i>
                            </div>
                            <h3 class="card-title" style="font-size: 1.8rem;">Bulk Import Locations</h3>
                            <p class="text-muted mt-2">Upload your Excel or CSV files to quickly add locations.</p>
                        </div>
                        <div class="card-body px-5">
                            @if(session('success'))
                                <div class="alert alert-success rounded-3"><i class="la la-check-circle me-2"></i>{{ session('success') }}</div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger rounded-3"><i class="la la-exclamation-circle me-2"></i>{{ session('error') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger rounded-3">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('admin.locations.import.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label">What are you importing?</label>
                                    <select name="import_type" class="form-select form-control-lg" required style="cursor: pointer;">
                                        <option value="">-- Select Type --</option>
                                        <option value="district">Districts</option>
                                        <option value="taluka">Talukas</option>
                                        <option value="uc">Union Councils (UCs)</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Upload Excel File</label>
                                    <div class="position-relative">
                                        <input type="file" name="file" class="form-control" style="padding: 18px 20px;" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                                    </div>
                                    <small class="text-muted mt-2 d-block"><i class="la la-info-circle"></i> Supported formats: .xls, .xlsx, .csv</small>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100 py-3 mt-2">
                                    <i class="la la-upload me-2"></i> Import Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Download Templates -->
                <div class="col-lg-5">
                    <div class="card h-100" style="background: linear-gradient(135deg, #f8f9fa 0%, #eef1f5 100%);">
                        <div class="card-header border-0 pb-0">
                            <h4 class="card-title text-dark">Download Templates</h4>
                        </div>
                        <div class="card-body">
                            <p class="text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                                To ensure successful data processing, please download the appropriate template before uploading. The system expects exact column headers.
                            </p>
                            
                            <div class="d-flex flex-column gap-3 mt-4">
                                <style>
                                    .template-btn {
                                        border-radius: 12px; 
                                        background: #fff; 
                                        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                                        border: 1px solid #eee;
                                        color: #444;
                                        transition: all 0.3s ease;
                                    }
                                    .template-btn:hover {
                                        background: #f8f9fa;
                                        transform: translateY(-2px);
                                        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
                                        color: #222;
                                    }
                                </style>
                                <a href="{{ route('admin.locations.download_template', 'district') }}" class="btn btn-lg text-start px-4 d-flex align-items-center justify-content-between template-btn">
                                    <span><i class="la la-file-excel text-success me-2" style="font-size: 24px;"></i> <strong>District Template</strong></span>
                                    <i class="la la-download text-success"></i>
                                </a>
                                <a href="{{ route('admin.locations.download_template', 'taluka') }}" class="btn btn-lg text-start px-4 d-flex align-items-center justify-content-between template-btn">
                                    <span><i class="la la-file-excel text-info me-2" style="font-size: 24px;"></i> <strong>Taluka Template</strong></span>
                                    <i class="la la-download text-info"></i>
                                </a>
                                <a href="{{ route('admin.locations.download_template', 'uc') }}" class="btn btn-lg text-start px-4 d-flex align-items-center justify-content-between template-btn">
                                    <span><i class="la la-file-excel text-warning me-2" style="font-size: 24px;"></i> <strong>UC Template</strong></span>
                                    <i class="la la-download text-warning"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
