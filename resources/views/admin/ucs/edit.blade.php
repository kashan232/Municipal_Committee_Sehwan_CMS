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
                        <i class="la la-map" style="font-size: 50px; opacity: 0.8; margin-bottom: 10px;"></i>
                        <h2 class="text-white fw-bold mb-2">Edit Union Council</h2>
                        <p class="text-white-50">Update the details of the union council.</p>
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

                            <form action="{{ route('admin.ucs.update', $uc->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-section-card mx-2 mx-md-0">
                                    <div class="form-section-title">
                                        <i class="la la-map-marker"></i> UC Details
                                    </div>
                                    <div class="row">
                                        
        <div class="col-md-4 mb-4">
            <label class="form-label">District <span class="text-danger">*</span></label>
            <div class="input-icon-wrapper">
                <i class="la la-building"></i>
                <select name="district_id" id="district" class="form-control form-select" required>
                    <option value="">Select District</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->id }}" {{ $district->id == $uc->district_id ? "selected" : "" }}>{{ $district->district_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <label class="form-label">Taluka <span class="text-danger">*</span></label>
            <div class="input-icon-wrapper">
                <i class="la la-city"></i>
                <select name="tehsil_id" id="taluka" class="form-control form-select" required>
                    <option value="">Select Taluka</option>
                    @foreach($talukas as $taluka)
                        <option value="{{ $taluka->id }}" {{ $taluka->id == $uc->tehsil_id ? "selected" : "" }}>{{ $taluka->tehsil_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <label class="form-label">Union Council Name <span class="text-danger">*</span></label>
            <div class="input-icon-wrapper">
                <i class="la la-map"></i>
                <input type="text" name="uc_name" class="form-control" required value="{{ $uc->uc_name }}">
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#district').change(function() {
                    var districtID = $(this).val();
                    $('#taluka').html('<option value="">Loading...</option>');
                    if (districtID) {
                        $.ajax({
                            url: '/get-talukas-by-district/' + districtID,
                            type: "GET",
                            dataType: "json",
                            success:function(data) {
                                $('#taluka').empty();
                                $('#taluka').append('<option value="">Select Taluka</option>');
                                $.each(data, function(key, value) {
                                    $('#taluka').append('<option value="'+ value.id +'">'+ value.tehsil_name +'</option>');
                                });
                            }
                        });
                    } else {
                        $('#taluka').html('<option value="">Select Taluka</option>');
                    }
                });
            });
        </script>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-3 mb-5">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3 shadow-lg" style="font-size: 1.1rem; letter-spacing: 1px; border-radius: 50px;">
                                        <i class="la la-save me-2"></i> Update UC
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