	@include('admin.include.main_header')
	<!-- In HEAD (main_header) -->
	<style>
		.blink {
			animation: blinker 1s linear infinite;
		}

		@keyframes blinker {
			50% {
				opacity: 0.3;
			}
		}

		.row-highlight>td {
			background-color: #ffcccc !important;
		}
	</style>
	<div id="main-wrapper">
		@include('admin.include.header')
		@include('admin.include.navbar')
		@include('admin.include.sidebar')
		<div class="content-body">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header" style="padding: 16px 10px; justify-content: center;">
								<h4 class="card-title font-weight-bold">BHC Complains </h4>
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
										@if(Auth::check() && Auth::user()->usertype == 'Agent')
										<div class="col-md-6">
											<label for="districtSelect" class="form-label font-weight-bold">District:</label>
											<select class="form-select" name="district" id="districtSelect" onchange="applyFilters()" required>
												<option value="">Select District</option>
											</select>
										</div>
										@endif

									</div>


									<table id="example3" class="display table">
										<thead>
											<tr>
												<th>Sno#</th>
												<th>Agent</th>
												<th>CNIC</th>
												<th>Comment</th>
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
												<th>Days Aging</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											@forelse($complaints as $index => $complaint)
											@php
											$status = strtolower($complaint->complain_status);
											$createdDate = $complaint->created_at ? \Carbon\Carbon::parse($complaint->created_at) : null;
											$now = \Carbon\Carbon::now();
											$daysPassed = $createdDate ? $createdDate->diffInDays($now) : null;

											$showAlert = $status === 'pending' && $daysPassed >= 3;
											$isRejected = \Illuminate\Support\Str::startsWith($complaint->verify_status, 'rejected');

											$rowClass = ($showAlert || $isRejected) ? 'row-highlight' : '';
											@endphp
											<tr class="{{ $rowClass }}" data-status="{{ $status }}">

												<td>{{ $loop->iteration }}</td>
												<td>{{ $complaint->agent->name ?? 'N/A' }}</td>
												<td>{{ $complaint->cnic }}</td>
												<td>{{ $complaint->note }}</td>
												<td>{{ $complaint->name }}</td>
												<td>{{ $complaint->district }}</td>
												<td>{{ $complaint->tappa }}</td>
												<td>
													@php $status = $complaint->verify_status; @endphp
													@if(Str::startsWith($status, 'verified'))
													<span class="badge bg-success text-white">{{ $status }}</span>
													@elseif(Str::startsWith($status, 'rejected'))
													<span class="badge bg-danger text-white">{{ $status }}</span>
													@else
													<span class="badge bg-secondary text-white">{{ $status ?? 'N/A' }}</span>
													@endif
												</td>
												<td>{{ $complaint->reject_reason ?? '-' }}</td>
												<td>{{ $complaint->field_officer }}</td>
												<td>{{ $complaint->agri_officer }}</td>
												<td>{{ $complaint->lro }}</td>

												<!-- Complaint Status Column -->
												<td>
													@php $status = $complaint->complain_status; @endphp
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
												<td>{{ $complaint->complain_note ?? '' }}</td>

												<td>{{ \Carbon\Carbon::parse($complaint->created_at)->format('d M Y') }}</td>
												<td>
													@php $status = $complaint->complain_status; @endphp

													@if($status == 'pending')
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
													<!-- Take Action Button -->
													@if(Auth::user()->usertype === 'admin' || Auth::user()->usertype === 'Agent' || Auth::user()->usertype === 'DD')
													<button type="button"
														class="btn btn-sm btn-danger"
														data-bs-toggle="modal"
														data-bs-target="#takeActionModal{{ $complaint->id }}">
														Take Action
													</button>
													@endif

													<!-- Modal -->
													<div class="modal fade" id="takeActionModal{{ $complaint->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $complaint->id }}" aria-hidden="true">
														<div class="modal-dialog">
															<form action="{{ route('bhc_complaint.action', $complaint->id) }}" method="POST">
																@csrf
																@method('POST')
																<div class="modal-content">
																	<div class="modal-header">
																		<h5 class="modal-title">Take Action on Complaint #{{ $complaint->id }}</h5>
																		<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
																	</div>
																	<div class="modal-body">
																		<div class="mb-3">
																			<label for="complain_status" class="form-label">Status</label>
																			<select name="complain_status" class="form-select" required>
																				<option value="">Select Status</option>
																				<option value="pending" {{ $complaint->complain_status == 'pending' ? 'selected' : '' }}>Pending</option>
																				<option value="resolved" {{ $complaint->complain_status == 'resolved' ? 'selected' : '' }}>Resolved</option>
																				<option value="unresolved" {{ $complaint->complain_status == 'unresolved' ? 'selected' : '' }}>Unresolved</option>
																			</select>
																		</div>
																		<div class="mb-3">
																			<label for="complain_note" class="form-label">Note</label>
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
												</td>
											</tr>
											@empty
											<tr>
												<td colspan="16" class="text-center">No complaints found.</td>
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
		@include('admin.include.powerd_by')
	</div>
	@include('admin.include.footer_links')

	<script>
		$(document).ready(function() {
			if ($.fn.DataTable.isDataTable('#example3')) {
				$('#example3').DataTable().destroy();
			}

			let table = $('#example3').DataTable({
				"order": [
					[0, "desc"]
				],
				"pageLength": 10
			});

			// Populate District Dropdown
			$.get('https://cms.benazirharicard.gos.pk/api/get-districts', function(response) {
				let options = `<option value="">Select District</option>`;
				response.districts.forEach(d => {
					options += `<option value="${d.district}">${d.district}</option>`;
				});
				$('#districtSelect').html(options);
			});

			// Apply both filters together
			window.applyFilters = function() {
				let status = $('#statusFilter').val();
				let district = $('#districtSelect').val();

				// Column indexes (adjust if needed):
				// Status = col 12, District = col 5
				table.column(12).search(status ? '^' + status + '$' : '', true, false);
				table.column(5).search(district ? '^' + district + '$' : '', true, false);
				table.draw();
			};
		});
	</script>
	<!-- <script>
		$(document).ready(function() {
			if ($.fn.DataTable.isDataTable('#example3')) {
				$('#example3').DataTable().destroy();
			}

			$('#example3').DataTable({
				"order": [
					[0, "desc"]
				],
				"pageLength": 10
			});
		});

		function filterByStatus() {
			let selectedStatus = document.getElementById("statusFilter").value;

			let table = $('#example3').DataTable();

			if (selectedStatus === "") {
				table.column(12).search("").draw(); // column 12 = "Status"
			} else {
				table.column(12).search('^' + selectedStatus + '$', true, false).draw();
			}
		}

		$(document).ready(function() {
			$.get('https://cms.benazirharicard.gos.pk/api/get-districts', function(response) {
				let options = `<option value="">Select District</option>`;
				response.districts.forEach(d => {
					options += `<option value="${d.district}">${d.district}</option>`;
				});
				$('#districtSelect').html(options);
			});
		});
	</script> -->
	</body>

	</html>