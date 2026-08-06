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
                        <i class="la la-edit" style="font-size: 50px; opacity: 0.8; margin-bottom: 10px;"></i>
                        <h2 class="text-white fw-bold mb-2">Edit Complaint #{{ $complaint->id }}</h2>
                        <p class="text-white-50">Update the complaint details below.</p>
                    </div>

                    <div class="card form-container-card position-relative" style="z-index: 10;">
                        <div class="card-body p-0">
                            
                            <!-- Success Alert will be handled by SweetAlert -->
                            @if ($errors->any())
                                <div class="alert alert-danger rounded-3 mx-4 mt-4 shadow-sm">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('bhc_complaint.update', $complaint->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                
                                <!-- Complainant Details -->
                                <div class="form-section-card mx-2 mx-md-0">
                                    <div class="form-section-title">
                                        <i class="la la-user"></i> Complainant Details
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-user-circle"></i>
                                                <input type="text" name="name" class="form-control" required value="{{ $complaint->name }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">Father/Husband Name</label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-users"></i>
                                                <input type="text" name="father_name" class="form-control" value="{{ $complaint->father_name }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">CNIC Number</label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-id-card"></i>
                                                <input type="text" name="cnic" id="cnic" class="form-control" placeholder="XXXXX-XXXXXXX-X" maxlength="15" pattern="^[0-9]{5}-[0-9]{7}-[0-9]{1}$" value="{{ $complaint->cnic }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-phone"></i>
                                                <input type="text" name="phone" id="phone" class="form-control" required placeholder="03XXXXXXXXX" maxlength="11" pattern="^03[0-9]{9}$" title="Phone number must start with 03 and have 11 digits" value="{{ $complaint->phone }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Location Details -->
                                <div class="form-section-card mx-2 mx-md-0">
                                    <div class="form-section-title">
                                        <i class="la la-map-marker"></i> Location Details
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">District <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-building"></i>
                                                <select name="district_id" id="district" class="form-control form-select" required>
                                                    <option value="">Select District</option>
                                                    @foreach($districts as $district)
                                                        <option value="{{ $district->id }}" {{ $district->id == $complaint->district_id ? "selected" : "" }}>{{ $district->district_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">Taluka <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-city"></i>
                                                <select name="taluka_id" id="taluka" class="form-control form-select" required>
                                                    <option value="">Select Taluka</option>
                                                    @foreach($talukas as $taluka)
                                                        <option value="{{ $taluka->id }}" {{ $taluka->id == $complaint->taluka_id ? "selected" : "" }}>{{ $taluka->tehsil_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-4">
                                            <label class="form-label">Union Council (UC) <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-map"></i>
                                                <select name="uc_id" id="uc" class="form-control form-select" required>
                                                    <option value="">Select UC</option>
                                                    @foreach($ucs as $uc)
                                                        <option value="{{ $uc->id }}" {{ $uc->id == $complaint->uc_id ? "selected" : "" }}>{{ $uc->uc_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Complaint Details -->
                                <div class="form-section-card mx-2 mx-md-0">
                                    <div class="form-section-title">
                                        <i class="la la-exclamation-triangle"></i> Complaint Details
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label class="form-label">Complaint Category <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-tags"></i>
                                                <select name="complaint_type" id="complaint_type" class="form-control form-select" required>
                                                    <option value="">Select Category</option>
                                                    <option value="Garbage / Solid Waste">Garbage / Solid Waste</option>
                                                    <option value="Water Supply Issue">Water Supply Issue</option>
                                                    <option value="Street Lights Malfunction">Street Lights Malfunction</option>
                                                    <option value="Drainage / Sewage Blockage">Drainage / Sewage Blockage</option>
                                                    <option value="Road / Street Damage">Road / Street Damage</option>
                                                    <option value="Encroachment">Encroachment</option>
                                                    <option value="Dead Animals Removal">Dead Animals Removal</option>
                                                    <option value="Property / Municipal Tax Issue">Property / Municipal Tax Issue</option>
                                                    <option value="Sweeper Absence">Sweeper Absence</option>
                                                    <option value="Illegal Construction">Illegal Construction</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-4" id="other_type_div" style="display: none;">
                                            <label class="form-label">Specify Other Type <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-pencil"></i>
                                                <input type="text" name="other_complaint_type" id="other_complaint_type" class="form-control" placeholder="Enter specific complaint type">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12 mb-4">
                                            <label class="form-label">Description of Complaint <span class="text-danger">*</span></label>
                                            <div class="input-icon-wrapper">
                                                <i class="la la-align-left" style="top: 25px; transform: none;"></i>
                                                <textarea name="description" class="form-control" rows="5" required placeholder="Provide full details of the issue..." style="padding-left: 45px;">{{ $complaint->description }}</textarea>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label">Attachments (Proofs/Images) <span class="text-muted fw-normal">(Leave blank to keep existing)</span></label>
                                            <div class="input-icon-wrapper border rounded-3 p-2 bg-light" style="border-color: #e0e5ec !important;">
                                                <i class="la la-paperclip" style="left: 12px;"></i>
                                                <input type="file" name="attachments[]" multiple class="form-control border-0 bg-transparent shadow-none" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" style="padding-left: 35px !important;" id="file-input">
                                            </div>
                                            <small class="text-muted d-block mt-2 ms-1"><i class="la la-info-circle text-primary"></i> Max size: 5MB per file. You can select multiple files. Supported Formats: JPG, PNG, PDF, DOCX</small>
                                            <div id="file-preview-list" class="mt-3"></div>
                                            @if($complaint->attachment)
                                                @php
                                                    $attachments = json_decode($complaint->attachment, true) ?? [$complaint->attachment];
                                                @endphp
                                                <div class="mt-3 p-3 border rounded bg-white shadow-sm">
                                                    <h6 class="mb-3 text-dark"><i class="la la-paperclip fs-4 text-primary me-2"></i> Current Attachments ({{ count($attachments) }})</h6>
                                                    <div class="d-flex flex-wrap gap-3">
                                                    @foreach($attachments as $attach)
                                                        <div class="border rounded p-2 text-center d-flex flex-column justify-content-between" style="width: 120px; background: #f8f9fa;">
                                                            @if(in_array(strtolower(pathinfo($attach, PATHINFO_EXTENSION)), ['jpg','jpeg','png']))
                                                                <img src="{{ asset($attach) }}" alt="Preview" class="img-fluid rounded mb-2" style="max-height: 80px; object-fit: contain;">
                                                            @else
                                                                <i class="la la-file-alt text-secondary" style="font-size: 50px; line-height: 80px;"></i>
                                                            @endif
                                                            <a href="{{ asset($attach) }}" target="_blank" class="btn btn-sm btn-outline-info mt-auto">View</a>
                                                        </div>
                                                    @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-3 mb-5">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 py-3 shadow-lg" style="font-size: 1.1rem; letter-spacing: 1px; border-radius: 50px;">
                                        <i class="la la-save me-2"></i> Update Complaint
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Preselect complaint type
        var ctype = "{{ $complaint->complaint_type }}";
        if (ctype) {
            $('#complaint_type').val(ctype);
            if (ctype === 'Other') {
                $('#other_type_div').show();
                $('#other_complaint_type').val("{{ $complaint->other_complaint_type }}");
            }
        }
        
        let selectedFiles = new DataTransfer();

        $('#file-input').change(function() {
            var files = $(this)[0].files;
            for (let i = 0; i < files.length; i++) {
                selectedFiles.items.add(files[i]);
            }
            $(this)[0].files = selectedFiles.files;
            renderFilePreview();
        });

        function renderFilePreview() {
            var list = $('#file-preview-list');
            list.empty();
            if (selectedFiles.files.length > 0) {
                var html = '<h6 class="text-primary mb-2">New Files Selected ('+selectedFiles.files.length+'):</h6><div class="d-flex flex-wrap gap-2">';
                for (var i = 0; i < selectedFiles.files.length; i++) {
                    let fileName = selectedFiles.files[i].name;
                    html += '<span class="badge bg-light text-dark border p-2 d-flex align-items-center"><i class="la la-file me-2 text-primary fs-5"></i> <span class="me-3">' + fileName + '</span> <i class="la la-times text-danger remove-file fs-5" style="cursor:pointer;" data-index="'+i+'" title="Remove"></i></span>';
                }
                html += '</div>';
                list.html(html);
            }
        }

        $(document).on('click', '.remove-file', function() {
            let index = $(this).data('index');
            let newDT = new DataTransfer();
            for (let i = 0; i < selectedFiles.files.length; i++) {
                if (i !== index) {
                    newDT.items.add(selectedFiles.files[i]);
                }
            }
            selectedFiles = newDT;
            $('#file-input')[0].files = selectedFiles.files;
            renderFilePreview();
        });
        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: 'Your complaint has been successfully submitted. Thanks for your patience.',
                icon: 'success',
                confirmButtonColor: '#044b25',
                confirmButtonText: 'OK'
            });
        @endif

        // Apply input masks
        $('#cnic').mask('00000-0000000-0', {placeholder: "_____-_______-_"});
        $('#phone').mask('00000000000'); // 11 digits

        // Optional: Ensure phone starts with 03
        $('#phone').on('input', function() {
            let val = $(this).val();
            if(val.length >= 2 && !val.startsWith('03')) {
                $(this).val('03');
            }
        });
        // Handle cascading location dropdowns
        $('#district').change(function() {
            var districtID = $(this).val();
            $('#taluka').html('<option value="">Loading...</option>');
            $('#uc').html('<option value="">Select UC</option>');
            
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

        $('#taluka').change(function() {
            var talukaID = $(this).val();
            $('#uc').html('<option value="">Loading...</option>');
            
            if (talukaID) {
                $.ajax({
                    url: '/get-ucs-by-taluka/' + talukaID,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        $('#uc').empty();
                        $('#uc').append('<option value="">Select UC</option>');
                        $.each(data, function(key, value) {
                            $('#uc').append('<option value="'+ value.id +'">'+ value.uc_name +'</option>');
                        });
                    }
                });
            } else {
                $('#uc').html('<option value="">Select UC</option>');
            }
        });

        // Handle "Other" complaint type toggle
        $('#complaint_type').change(function() {
            if ($(this).val() === 'Other') {
                $('#other_type_div').slideDown();
                $('#other_complaint_type').attr('required', true);
            } else {
                $('#other_type_div').slideUp();
                $('#other_complaint_type').attr('required', false);
                $('#other_complaint_type').val('');
            }
        });
    });
</script>
