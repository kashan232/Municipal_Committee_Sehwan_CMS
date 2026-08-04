@include('admin.include.main_header')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<style>
    .bottom--impo th {
        padding-right: 28px !important;
        font-size: 22px !important;
        color: #000 !important;
        text-align: center;
    }

    .h-5 {
        width: 30px;
    }

    .leading-5 {
        padding: 15px 0px;

    }

    .leading-5 span:nth-child(3) {
        color: red;
        font-weight: 500;
    }

    .dataTables_info {
        display: none;
    }

    .dataTables_paginate {
        display: none;
    }

    table thead th {
        font-size: 13px !important;
        /* Headings ko bara karne ke liye */
        font-weight: !important;
    }

    table tbody td {
        font-size: 12px !important;
        ;
        /* Body ko chhota karne ke liye */
    }
</style>
<div id="main-wrapper">
    @include('admin.include.header')
    @include('admin.include.navbar')
    @include('admin.include.sidebar')
    <div class="content-body">
        <!-- row -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">All Complaints</h4>
                                <div>
                                    <a href="{{ url()->previous() }}" class="btn btn-sm btn-primary me-2">
                                        Back
                                    </a>
                                    <button type="button" id="btnExportCsv" class="btn btn-sm btn-danger">
                                        Export CSV
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    @if($bhcComplaints->count())
                                    <table class="table table-bordered mb-4" id="bhcReport">
                                        <thead>
                                            <tr>
                                                <th>Agent</th>
                                                <th>CNIC</th>
                                                <th>Note</th>
                                                <th>Name</th>
                                                <th>District</th>
                                                <th>Tappa</th>
                                                <th>Verify Status</th>
                                                <th>Reject Reason</th>
                                                <th>FA</th>
                                                <th>AO</th>
                                                <th>LRD</th>
                                                <th>Status</th> <!-- New -->
                                                <th>Note</th> <!-- New -->
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($bhcComplaints as $c)
                                            <tr>
                                                <td>{{ $c->agent->name ?? 'N/A' }}</td>
                                                <td>{{ $c->cnic }}</td>
                                                <td>{{ $c->note	 }}</td>
                                                <td>{{ $c->name }}</td>
                                                <td>{{ $c->district }}</td>
                                                <td>{{ $c->tappa }}</td>
                                                <td>
                                                    @php $status = $c->verify_status; @endphp
                                                    @if(Str::startsWith($status, 'verified'))
                                                    <span class="badge bg-success text-white">{{ $status }}</span>
                                                    @elseif(Str::startsWith($status, 'rejected'))
                                                    <span class="badge bg-danger text-white">{{ $status }}</span>
                                                    @else
                                                    <span class="badge bg-secondary text-white">{{ $status ?? 'N/A' }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $c->reject_reason ?? '-' }}</td>
                                                <td>{{ $c->field_officer }}</td>
                                                <td>{{ $c->agri_officer }}</td>
                                                <td>{{ $c->lro }}</td>

                                                <!-- Complaint Status Column -->
                                                <td>
                                                    @php
                                                    $status = $c->complain_status;
                                                    @endphp

                                                    @if($status == 'resolved')
                                                    <span class="badge bg-success text-white">Resolved</span>
                                                    @elseif($status == 'unresolved')
                                                    <span class="badge bg-danger text-white">Unresolved</span>
                                                    @elseif($status == 'pending')
                                                    <span class="badge bg-secondary text-white">Pending</span>
                                                    @else
                                                    <span class="badge bg-light text-dark">-</span>
                                                    @endif
                                                </td>

                                                <!-- Complaint Note Column -->
                                                <td>
                                                    <span>
                                                        {{ $c->complain_note ?? '' }}
                                                    </span>
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($c->created_at)->format('d M Y') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @endif

                                    @if($extensionComplaints->count())
                                    <h5 class="text-primary">📌 Extension Complaints</h5>
                                    <table class="table table-bordered" id="extensionReport">
                                        <thead>
                                            <tr>
                                                <th>Agent</th>
                                                <th>Name</th>
                                                <th>Contact</th>
                                                <th>district</th>
                                                <th>Tehsil</th>
                                                <th>Village</th>
                                                <th>Type</th>
                                                <th>Description</th>
                                                <th>Comments</th>
                                                <th>Status</th> <!-- New -->
                                                <th>Note</th>
                                                <th>Submitted </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($extensionComplaints as $e)
                                            <tr>
                                                <td>{{ $e->officer_name }}</td>
                                                <td>{{ $e->complainant_name }}</td>
                                                <td>{{ $e->contact_info }}</td>
                                                <td>{{ $e->district }}</td>
                                                <td>{{ $e->tehsil }}</td>
                                                <td>{{ $e->village }}</td>
                                                <td>{{ $e->complaint_type }}</td>
                                                <td>{{ $e->description }}</td>
                                                <td>{{ $e->comments }}</td>
                                                <td>
                                                    @php
                                                    $status = $e->complain_status;
                                                    @endphp

                                                    @if($status == 'resolved')
                                                    <span class="badge bg-success text-white">Resolved</span>
                                                    @elseif($status == 'unresolved')
                                                    <span class="badge bg-danger text-white">Unresolved</span>
                                                    @elseif($status == 'pending')
                                                    <span class="badge bg-secondary text-white">Pending</span>
                                                    @else
                                                    <span class="badge bg-light text-dark">-</span>
                                                    @endif
                                                </td>

                                                <!-- Complaint Note Column -->
                                                <td>
                                                    <span>
                                                        {{ $e->complain_note ?? '' }}
                                                    </span>
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($e->created_at)->format('d M Y') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @endif

                                    @if($bhcComplaints->isEmpty() && $extensionComplaints->isEmpty())
                                    <p class="text-danger text-center mt-4">No complaints found for the selected date range and type.</p>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="copyright">
                <p>Copyright © Designed &amp; Developed by <a href="#" target="_blank">XCL Technologeis</a> 2025</p>
            </div>
        </div>
    </div>
    @include('admin.include.footer_links')

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#exampleexport').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5'
                ]
            });
        });

        $(document).ready(function() {
            $(document).on('click', '#btnExportCsv', function() {
                let csv = [];

                function processTable(tableId, sectionTitle) {
                    // add section title
                    csv.push(sectionTitle);
                    $("#" + tableId + " tr").each(function() {
                        let row = [];
                        $(this).find('th,td').each(function() {
                            let cellHtml = $(this).html();

                            // <br> ko "|" ya comma se replace kardo
                            let cellText = cellHtml
                                .replace(/<br\s*\/?>/gi, " | ")
                                .replace(/&nbsp;/gi, " ")
                                .replace(/<[^>]*>/g, "")
                                .trim();

                            row.push('"' + cellText.replace(/"/g, '""') + '"');
                        });
                        csv.push(row.join(","));
                    });
                    csv.push(""); // empty line between sections
                }

                // ✅ pehle BHC Complaints
                if ($("#bhcReport").length) {
                    processTable("bhcReport", "BHC Complaints");
                }

                // ✅ fir Extension Complaints
                if ($("#extensionReport").length) {
                    processTable("extensionReport", "Extension Complaints");
                }

                // ✅ final CSV generate
                let csvString = csv.join("\n");
                let blob = new Blob([csvString], {
                    type: 'text/csv;charset=utf-8;'
                });

                let link = document.createElement("a");
                if (link.download !== undefined) {
                    let url = URL.createObjectURL(blob);
                    link.setAttribute("href", url);
                    link.setAttribute("download", "Complaints_Report.csv");
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            });
        });
    </script>
    </body>

    </html>