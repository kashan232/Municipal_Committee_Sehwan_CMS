@include('include.main_header')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
    .select2-container .select2-selection--multiple {
        min-height: 40px;
        border: 1px solid #d7dae3;
        border-radius: 0.375rem;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #0d7a40;
        color: white;
        border: none;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: white;
    }
</style>

<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')
    <div class="content-body">
        <div class="container-fluid">
            
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="card-title text-white mb-0">Reporting By Location</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('reports.location') }}" method="get">
                                <div class="row align-items-end">
                                    <div class="col-md-3 mb-3">
                                        <label for="district_id" class="form-label font-weight-bold">District</label>
                                        <select class="form-control select2" name="district_id[]" id="district_id" multiple="multiple">
                                            @php $req_districts = request('district_id', []); @endphp
                                            @foreach($districts as $d)
                                                <option value="{{ $d->id }}" {{ in_array($d->id, $req_districts) ? 'selected' : '' }}>
                                                    {{ $d->district_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="taluka_id" class="form-label font-weight-bold">Taluka</label>
                                        <select class="form-control select2" name="taluka_id[]" id="taluka_id" multiple="multiple">
                                            <!-- Managed by AJAX -->
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="uc_id" class="form-label font-weight-bold">UC</label>
                                        <select class="form-control select2" name="uc_id[]" id="uc_id" multiple="multiple">
                                            @php $req_ucs = request('uc_id', []); @endphp
                                            @if(isset($ucsList) && count($ucsList) > 0)
                                                @foreach($ucsList as $u)
                                                    <option value="{{ $u->id }}" {{ in_array($u->id, $req_ucs) ? 'selected' : '' }}>
                                                        {{ $u->uc_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <button type="submit" class="btn btn-success w-100" style="height: 40px;">
                                            <i class="fas fa-search me-2"></i> Generate Report
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            @if(isset($complaints) && count($complaints) > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="reportsTable" class="table table-bordered table-hover align-middle">
                                    <thead style="background-color: #0d7a40; color: white;">
                                        <tr>
                                            <th>S.No</th>
                                            <th>SNo/ID</th>
                                            <th>District</th>
                                            <th>Taluka</th>
                                            <th>UC</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($complaints as $index => $c)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $c->id }}</td>
                                            <td>{{ $c->district->district_name ?? 'N/A' }}</td>
                                            <td>{{ $c->taluka->tehsil_name ?? 'N/A' }}</td>
                                            <td>{{ $c->uc->uc_name ?? 'N/A' }}</td>
                                            <td>{{ $c->complaint_type }}</td>
                                            <td>
                                                <span class="badge 
                                                    @if($c->complain_status == 'resolved') bg-success 
                                                    @elseif($c->complain_status == 'pending') bg-warning text-dark 
                                                    @else bg-danger @endif">
                                                    {{ ucfirst($c->complain_status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @elseif(isset($complaints))
            <div class="alert alert-info mt-4">No complaints found for the selected location.</div>
            @endif

        </div>
    </div>
    @include('include.powerd_by')
</div>
@include('include.footer_links')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select option(s)",
            allowClear: true,
            width: '100%'
        });

        $('#reportsTable').DataTable({
            dom: 'Bfrtip',
            destroy: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            order: [[0, 'asc']]
        });

        $('#district_id').change(function() {
            var district_id = $(this).val(); // This is now an array
            if(district_id && district_id.length > 0) {
                $.ajax({
                    url: '/get-talukas-by-districts',
                    type: "GET",
                    data: { ids: district_id },
                    dataType: "json",
                    success:function(data) {
                        $('#taluka_id').empty();
                        $('#uc_id').empty();
                        $.each(data, function(key, value) {
                            $('#taluka_id').append('<option value="'+ value.id +'">'+ value.tehsil_name +'</option>');
                        });
                        // Don't auto select or it will trigger loops unnecessarily. User will select manually.
                    }
                });
            } else {
                $('#taluka_id').empty();
                $('#uc_id').empty();
            }
        });

        $('#taluka_id').change(function() {
            var taluka_id = $(this).val();
            if(taluka_id && taluka_id.length > 0) {
                $.ajax({
                    url: '/get-ucs-by-talukas',
                    type: "GET",
                    data: { ids: taluka_id },
                    dataType: "json",
                    success:function(data) {
                        $('#uc_id').empty();
                        $.each(data, function(key, value) {
                            $('#uc_id').append('<option value="'+ value.id +'">'+ value.uc_name +'</option>');
                        });
                    }
                });
            } else {
                $('#uc_id').empty();
            }
        });
    });
</script>
</body>
</html>
