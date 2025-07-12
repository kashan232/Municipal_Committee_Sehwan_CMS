@include('admin.include.main_header')
<div id="main-wrapper">
    
    @include('admin.include.header')
    @include('admin.include.navbar')
    @include('admin.include.sidebar')
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <form action="{{ route('search-complaints-by-filters') }}" method="get">
                            @csrf
                            <h2 class="mb-4 pt-2 pb-2 mt-2 mb-2 text-center font-weight-bold">Choose Detail</h2>
                            <div class="row pl-4 pr-4">

                                {{-- DISTRICT MULTI SELECT --}}
                                <div class="col-12 mt-2 mb-2">
                                    <div class="form-group">
                                        <label for="district" class="mt-2 mb-2 font-weight-bold">District:</label>
                                        <select class="form-control" id="districtSelect" name="districts[]" multiple>
                                            <option value="All">All Districts</option>
                                        </select>
                                    </div>
                                </div>
                                {{-- TALUKA MULTI SELECT --}}
                                <div class="col-12 mt-2 mb-2">
                                    <div class="form-group">
                                        <label for="Taluka" class="mt-2 mb-2 font-weight-bold">Taluka:</label>
                                        <select class="form-control" id="tehsilSelect" name="tehsils[]" multiple>
                                            <option value="All">All Talukas</option>
                                        </select>
                                    </div>
                                </div>
                                {{-- COMPLAINT TYPE --}}
                                <div class="col-12 mt-2 mb-2">
                                    <label class="font-weight-bold">Complaint Type:</label><br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="bhc_complaint" id="bhc_complaint" value="1">
                                        <label class="form-check-label" for="bhc_complaint">BHC Complaint</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="extension_complaint" id="extension_complaint" value="1">
                                        <label class="form-check-label" for="extension_complaint">Extension Complaint</label>
                                    </div>
                                </div>
                                <div class="text-center mt-2 mb-2 w-100">
                                    <button type="submit" class="btn btn-success">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.include.powerd_by')
</div>
@include('admin.include.footer_links')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('#districtSelect').select2({
            placeholder: "Select District(s)"
        });

        $('#tehsilSelect').select2({
            placeholder: "Select Taluka(s)"
        });

        // Load Districts
        fetch("https://cms.benazirharicard.gos.pk/api/get-districts")
            .then(response => response.json())
            .then(data => {
                const districts = data.districts;
                districts.forEach(d => {
                    $('#districtSelect').append(
                        `<option value="${d.district.trim()}">${d.district.trim()}</option>`
                    );
                });
            });

        // On district change, fetch and populate tehsils
        $('#districtSelect').on('change', function() {
            const selectedDistricts = $(this).val().map(d => d.trim().toLowerCase());

            // If All selected
            if (selectedDistricts.includes("all")) {
                $('#tehsilSelect').html('<option value="All" selected>All Talukas</option>').trigger('change');
                return;
            }

            fetch("https://cms.benazirharicard.gos.pk/api/get-tehsil")
                .then(response => response.json())
                .then(data => {
                    const allTehsils = data.tehsils;
                    const filteredTehsils = allTehsils.filter(t =>
                        selectedDistricts.includes(t.district.trim().toLowerCase())
                    );

                    let options = `<option value="All">All Talukas</option>`;
                    filteredTehsils.forEach(t => {
                        options += `<option value="${t.tehsil.trim()}">${t.tehsil.trim()}</option>`;
                    });

                    $('#tehsilSelect').html(options).trigger('change'); // Important
                });
        });
    });
</script>


</body>

</html>