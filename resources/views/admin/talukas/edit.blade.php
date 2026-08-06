@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            
            <div class="row justify-content-center">
                <div class="col-12">
                    
                    <div class="header-banner">
                        <i class="la la-city" style="font-size: 50px; opacity: 0.8; margin-bottom: 10px;"></i>
                        <h2 class="text-white fw-bold mb-2">Edit Taluka</h2>
                        <p class="text-white-50">Update the details of the taluka.</p>
                    </div>

                    <div class="card form-container-card position-relative" style="z-index: 10;">
                        <div class="card-body p-0">
                            
                            @if(session('success'))
                                <div class="alert alert-success rounded-3 mx-4 mt-4 shadow-sm"><i class="la la-check-circle me-2"></i>{{ session('success') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger rounded-3 mx-4 mt-4 shadow-sm">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('admin.talukas.update', $taluka->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-section-card mx-2 mx-md-0">
                                    <div class="form-section-title">
                                        <i class="la la-city"></i> Taluka Details
                                    </div>
                                    <div class="row">
                                        
        <div class="col-md-6 mb-4">
            <label class="form-label">District <span class="text-danger">*</span></label>
            <div class="input-icon-wrapper">
                <i class="la la-building"></i>
                <select name="district_id" class="form-control form-select" required>
                    <option value="">Select District</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->id }}" {{ $district->id == $taluka->district_id ? "selected" : "" }}>{{ $district->district_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <label class="form-label">Taluka Name <span class="text-danger">*</span></label>
            <div class="input-icon-wrapper">
                <i class="la la-city"></i>
                <input type="text" name="tehsil_name" class="form-control" required value="{{ $taluka->tehsil_name }}">
            </div>
        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-3 mb-5">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3 shadow-lg" style="font-size: 1.1rem; letter-spacing: 1px; border-radius: 50px;">
                                        <i class="la la-save me-2"></i> Update Taluka
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
</body>
</html>