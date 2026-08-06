@include('include.main_header')
<style>
    .blink {
        animation: blinker 1s linear infinite;
    }
    @keyframes blinker {
        50% { opacity: 0.3; }
    }
    .row-highlight > td {
        background-color: #ffcccc !important;
    }
    table.dataTable thead th {
        font-size: 14px;
        font-weight: 600;
        text-transform: capitalize;
        color: #333;
        white-space: nowrap;
    }
    table.dataTable tbody td {
        font-size: 14px;
        vertical-align: middle;
        color: #444;
    }
    .action-btns {
        display: flex;
        gap: 6px;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: center;
    }
    .action-btns .btn {
        padding: 4px 8px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 3px;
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
                        <div class="card-header" style="padding: 16px 10px; justify-content: center;">
                            <h4 class="card-title font-weight-bold">Municipal Complaints</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="row mb-4 mt-3">
                                    <div class="col-md-6">
                                        <label for="statusFilter" class="form-label font-weight-bold">Filter by Status:</label>
                                        <select name="status" class="form-control" id="statusFilter" onchange="applyFilters()">
                                            <option value="" {{ $status == '' ? 'selected' : '' }}>All</option>
                                            <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="resolved" {{ $status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                            <option value="unresolved" {{ $status == 'unresolved' ? 'selected' : '' }}>Unresolved</option>
                                        </select>
                                    </div>
                                    @if(Auth::user()->usertype === 'admin' || Auth::user()->usertype === 'Director_General' || Auth::user()->usertype === 'DD')
                                    <div class="col-md-6">
                                        <label for="agentFilter" class="form-label font-weight-bold">Filter by Agent:</label>
                                        <select name="agent_id" class="form-control" id="agentFilter" onchange="applyFilters()">
                                            <option value="">All Agents</option>
                                            @foreach($agents as $agent)
                                                <option value="{{ $agent->id }}" {{ (isset($agent_id) && $agent_id == $agent->id) ? 'selected' : '' }}>
                                                    {{ $agent->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif
                                </div>
                                <table id="example3" class="display table">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>User</th>
                                            <th>Name & F/H Name</th>
                                            <th>Phone</th>
                                            <th>District</th>
                                            <th>Taluka</th>
                                            <th>UC</th>
                                            <th>Type</th>
                                            <th>Attachment</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Days Aging</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($complaints as $index => $complaint)
                                        @php
                                            $c_status = strtolower($complaint->complain_status ?? 'pending');
                                            $createdDate = $complaint->created_at ? \Carbon\Carbon::parse($complaint->created_at) : null;
                                            $now = \Carbon\Carbon::now();
                                            $daysPassed = $createdDate ? $createdDate->diffInDays($now) : null;
                                            $showAlert = $c_status === 'pending' && $daysPassed >= 3;
                                            $rowClass = $showAlert ? 'row-highlight' : '';
                                        @endphp
                                        <tr class="{{ $rowClass }}" data-status="{{ $c_status }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if($complaint->agent)
                                                    <span class="badge bg-primary text-white mb-1">{{ $complaint->agent->usertype ?? 'Agent' }}</span><br>
                                                    <small class="fw-bold">{{ $complaint->agent->name }}</small>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $complaint->name }}</strong><br>
                                                <small class="text-muted">S/D/W of {{ $complaint->father_name ?? 'N/A' }}</small><br>
                                                <small class="text-muted">{{ $complaint->cnic }}</small>
                                            </td>
                                            <td>{{ $complaint->phone }}</td>
                                            <td>{{ $complaint->district->district_name ?? 'N/A' }}</td>
                                            <td>{{ $complaint->taluka->tehsil_name ?? 'N/A' }}</td>
                                            <td>{{ $complaint->uc->uc_name ?? 'N/A' }}</td>
                                            <td>
                                                @if($complaint->complaint_type === 'Other')
                                                    {{ $complaint->other_complaint_type }} (Other)
                                                @else
                                                    {{ $complaint->complaint_type }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($complaint->attachment)
                                                    @php
                                                        $attachments = json_decode($complaint->attachment, true) ?? [$complaint->attachment];
                                                    @endphp
                                                    @if(count($attachments) > 0)
                                                        <button type="button" class="btn btn-sm btn-outline-info shadow-sm" style="border-radius: 20px;" data-bs-toggle="modal" data-bs-target="#attachmentModal{{ $complaint->id }}">
                                                            <i class="la la-paperclip me-1"></i> {{ count($attachments) }} File(s)
                                                        </button>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($c_status == 'resolved')
                                                    <span class="badge bg-success text-white">Resolved</span>
                                                @elseif($c_status == 'unresolved')
                                                    <span class="badge bg-danger text-white">Unresolved</span>
                                                @elseif($c_status == 'pending')
                                                    <span class="badge bg-secondary text-white">Pending</span>
                                                @else
                                                    <span class="badge bg-light text-dark">-</span>
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($complaint->created_at)->format('d M Y') }}</td>
                                            <td>
                                                @if($c_status == 'pending')
                                                    @if($daysPassed !== null)
                                                        <span class="badge {{ $daysPassed >= 3 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                            {{ $daysPassed }} {{ Str::plural('day', $daysPassed) }}
                                                        </span>
                                                        @if($showAlert)
                                                            <div class="mt-1 text-danger blink" style="font-size: 12px; font-weight: 600;">
                                                                ⚠ Pending Too Long!
                                                            </div>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                    <div class="action-btns">
                                                        @can('complaint-action')
                                                        <button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#takeActionModal{{ $complaint->id }}" title="Take Action">
                                                            <i class="la la-gavel"></i> Action
                                                        </button>
                                                        @endcan
                                                        @can('complaint-history')
                                                        <button type="button" class="btn btn-sm btn-secondary shadow-sm" data-bs-toggle="modal" data-bs-target="#historyModal{{ $complaint->id }}" title="View Summary">
                                                            <i class="la la-history"></i> History
                                                        </button>
                                                        @endcan
                                                        @can('complaint-edit')
                                                        <a href="{{ route('bhc_complaint.edit', $complaint->id) }}" class="btn btn-sm btn-info text-white shadow-sm" title="Edit">
                                                            <i class="la la-edit"></i> Edit
                                                        </a>
                                                        @endcan
                                                        @can('complaint-delete')
                                                        <form action="{{ route('bhc_complaint.delete', $complaint->id) }}" method="POST" class="d-inline-block m-0" onsubmit="return confirm('Are you sure you want to delete this complaint?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Delete">
                                                                <i class="la la-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                        @endcan
                                                    </div>

                                                <!-- Modal -->
                                                <div class="modal fade" id="takeActionModal{{ $complaint->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('bhc_complaint.action', $complaint->id) }}" method="POST">
                                                            @csrf
                                                            @method('POST')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Action on Complaint #{{ $complaint->id }}</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Update Status</label>
                                                                        <select name="complain_status" class="form-select" required>
                                                                            <option value="">Select Status</option>
                                                                            <option value="pending" {{ $complaint->complain_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                            <option value="resolved" {{ $complaint->complain_status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                                            <option value="unresolved" {{ $complaint->complain_status == 'unresolved' ? 'selected' : '' }}>Unresolved</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Add Note</label>
                                                                        <textarea name="complain_note" class="form-control" rows="3">{{ $complaint->complain_note }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-success">Save Changes</button>
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                                
                                                <!-- Attachment Modal -->
                                                @if($complaint->attachment)
                                                @php
                                                    $modalAttachments = json_decode($complaint->attachment, true) ?? [$complaint->attachment];
                                                @endphp
                                                <div class="modal fade" id="attachmentModal{{ $complaint->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"><i class="la la-paperclip me-2 text-primary"></i>Attachments for Complaint #{{ $complaint->id }}</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body bg-light">
                                                                <div class="row g-3">
                                                                    @foreach($modalAttachments as $index => $attach)
                                                                    <div class="col-md-4 col-sm-6">
                                                                        <div class="card h-100 shadow-sm border-0">
                                                                            <div class="card-body text-center d-flex flex-column justify-content-between p-3">
                                                                                @if(in_array(strtolower(pathinfo($attach, PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif']))
                                                                                    <a href="{{ asset($attach) }}" target="_blank">
                                                                                        <img src="{{ asset($attach) }}" alt="Preview" class="img-fluid rounded mb-3" style="height: 120px; object-fit: cover; width: 100%; border: 1px solid #ddd;">
                                                                                    </a>
                                                                                @else
                                                                                    <div class="mb-3" style="height: 120px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; border: 1px solid #ddd; border-radius: 5px;">
                                                                                        <i class="la la-file-alt text-secondary" style="font-size: 60px;"></i>
                                                                                    </div>
                                                                                @endif
                                                                                <a href="{{ asset($attach) }}" target="_blank" class="btn btn-sm btn-primary w-100"><i class="la la-external-link"></i> View File {{ $index + 1 }}</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                                
                                                <!-- History Modal -->
                                                <div class="modal fade" id="historyModal{{ $complaint->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-secondary text-white">
                                                                <h5 class="modal-title text-white"><i class="la la-history me-2"></i>Complaint #{{ $complaint->id }} Summary</h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="alert alert-info border-0 shadow-sm rounded-3 mb-4">
                                                                    <div class="row">
                                                                        <div class="col-sm-6 mb-2 mb-sm-0">
                                                                            <strong>Registered On:</strong><br>
                                                                            {{ \Carbon\Carbon::parse($complaint->created_at)->format('d M Y, h:i A') }}
                                                                        </div>
                                                                        <div class="col-sm-6">
                                                                            <strong>Resolution Time:</strong><br>
                                                                            @if(in_array($c_status, ['resolved', 'closed']))
                                                                                @php
                                                                                    $resolvedDate = $complaint->remarks->first() ? $complaint->remarks->first()->created_at : $complaint->updated_at;
                                                                                    $daysToResolve = \Carbon\Carbon::parse($complaint->created_at)->diffInDays($resolvedDate);
                                                                                @endphp
                                                                                <span class="badge bg-success">{{ $daysToResolve }} {{ Str::plural('day', $daysToResolve) }}</span>
                                                                                <small class="text-muted d-block mt-1">Closed on {{ \Carbon\Carbon::parse($resolvedDate)->format('d M Y') }}</small>
                                                                            @else
                                                                                <span class="badge bg-warning text-dark">Currently Pending ({{ $daysPassed ?? 0 }} days)</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <h6 class="mb-3 border-bottom pb-2">Action History</h6>
                                                                @if($complaint->remarks && $complaint->remarks->count() > 0)
                                                                    <div class="timeline p-3" style="border-left: 3px solid #e0e5ec; margin-left: 15px;">
                                                                        @foreach($complaint->remarks as $remark)
                                                                            <div class="position-relative mb-4" style="padding-left: 20px;">
                                                                                <div style="position: absolute; left: -26px; top: 0; width: 14px; height: 14px; border-radius: 50%; background: #007bff; border: 3px solid #fff; box-shadow: 0 0 0 2px #007bff;"></div>
                                                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                                                    <span class="badge {{ $remark->status == 'resolved' ? 'bg-success' : ($remark->status == 'unresolved' ? 'bg-danger' : 'bg-secondary') }}">
                                                                                        {{ ucfirst($remark->status) }}
                                                                                    </span>
                                                                                    <small class="text-muted"><i class="la la-clock me-1"></i>{{ \Carbon\Carbon::parse($remark->created_at)->format('d M Y, h:i A') }}</small>
                                                                                </div>
                                                                                <div class="card shadow-sm border-0 bg-light mt-2">
                                                                                    <div class="card-body p-3">
                                                                                        <p class="mb-0 text-dark">{{ $remark->remark ?? 'No remarks provided.' }}</p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @else
                                                                    <p class="text-muted text-center py-4"><i class="la la-info-circle fs-2 d-block mb-2"></i>No actions have been taken on this complaint yet.</p>
                                                                @endif
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="11" class="text-center">No complaints found.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('include.powerd_by')
</div>
@include('include.footer_links')

<script>
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#example3')) {
            $('#example3').DataTable().destroy();
        }

        let table = $('#example3').DataTable({
            "order": [[0, "desc"]],
            "pageLength": 10
        });

        window.applyFilters = function applyFilters() {
            var status = document.getElementById('statusFilter').value;
            var agentFilter = document.getElementById('agentFilter');
            var agent_id = agentFilter ? agentFilter.value : '';
            
            var url = new URL(window.location.href);
            
            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }

            if (agent_id) {
                url.searchParams.set('agent_id', agent_id);
            } else {
                url.searchParams.delete('agent_id');
            }

            window.location.href = url.toString();
        };
    });
</script>
</body>
</html>
