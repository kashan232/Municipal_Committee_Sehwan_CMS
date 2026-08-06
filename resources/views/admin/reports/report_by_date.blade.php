@include('include.main_header')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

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
                            <h4 class="card-title text-white mb-0">Reporting By Date</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('reports.date') }}" method="get">
                                <div class="row align-items-end">
                                    <div class="col-md-4 mb-3">
                                        <label for="start_date" class="form-label font-weight-bold">Start Date</label>
                                        <input type="date" class="form-control" name="start_date" id="start_date" value="{{ request('start_date') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="end_date" class="form-label font-weight-bold">End Date</label>
                                        <input type="date" class="form-control" name="end_date" id="end_date" value="{{ request('end_date') }}" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <button type="submit" class="btn btn-success w-100">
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
                                            <th>Complaint Date</th>
                                            <th>Complainant Name</th>
                                            <th>Category</th>
                                            <th>District</th>
                                            <th>Taluka</th>
                                            <th>UC</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($complaints as $index => $c)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $c->id }}</td>
                                            <td>{{ $c->created_at->format('d-M-Y') }}</td>
                                            <td>{{ $c->name }}</td>
                                            <td>{{ $c->complaint_type }}</td>
                                            <td>{{ $c->district->district_name ?? 'N/A' }}</td>
                                            <td>{{ $c->taluka->tehsil_name ?? 'N/A' }}</td>
                                            <td>{{ $c->uc->uc_name ?? 'N/A' }}</td>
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
            <div class="alert alert-info mt-4">No complaints found for the selected dates.</div>
            @endif

        </div>
    </div>
    @include('include.powerd_by')
</div>
@include('include.footer_links')

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function() {
        $('#reportsTable').DataTable({
            dom: 'Bfrtip',
            destroy: true,
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            order: [[0, 'asc']]
        });
    });
</script>
</body>
</html>
