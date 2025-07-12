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
                        <form action="{{ route('search-complaints-by-districts') }}" method="get">
                            @csrf
                            <h2 class="mb-4 pt-2 pb-2 mt-2 mb-2 text-center font-weight-bold ">Choose Detail</h2>
                            <div class="row pl-4 pr-4">
                                <div class="col-12 mt-2 mb-2">
                                    <div class="form-group">
                                        <label for="district">District:</label>
                                        <select class="form-control" id="districtSelect" name="district" required>
                                            <option value="">Select District</option>
                                        </select>

                                    </div>
                                </div>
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

<script>
    document.addEventListener("DOMContentLoaded", function() {
        fetch("https://cms.benazirharicard.gos.pk/api/get-districts")
            .then(response => response.json())
            .then(data => {
                const districts = data.districts;
                const districtSelect = document.getElementById('districtSelect');

                districts.forEach(d => {
                    const option = document.createElement('option');
                    option.value = d.district;
                    option.textContent = d.district.charAt(0).toUpperCase() + d.district.slice(1);
                    districtSelect.appendChild(option);
                });
            });
    });
</script>
</body>

</html>