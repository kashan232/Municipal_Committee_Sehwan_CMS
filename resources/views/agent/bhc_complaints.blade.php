	@include('admin.include.main_header')
	<!-- In HEAD (main_header) -->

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
									<div class="mb-4 mt-3">
										<label for="statusFilter" class="form-label font-weight-bold">Filter by Status:</label>
										<select id="statusFilter" class="form-select" onchange="filterByStatus()">
											<option value="">All</option>
											<option value="pending">Pending</option>
											<option value="resolved">Resolved</option>
											<option value="unresolved">Unresolved</option>
										</select>
									</div>

									<table id="example3" class="display table table-striped">
										<thead>
											<tr>
												<th>ID</th>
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
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											@forelse($complaints as $complaint)
											<tr data-status="{{ strtolower($complaint->complain_status) }}">
												<td>{{ $complaint->id }}</td>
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
													@php
													$status = $complaint->complain_status;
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
														{{ $complaint->complain_note ?? '' }}
													</span>
												</td>
												<td>{{ \Carbon\Carbon::parse($complaint->created_at)->format('d M Y') }}</td>
												<td>
													<!-- Take Action Button -->
													<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#takeActionModal{{ $complaint->id }}">
														Take Action
													</button>

													<!-- Modal -->
													<div class="modal fade" id="takeActionModal{{ $complaint->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $complaint->id }}" aria-hidden="true">
														<div class="modal-dialog">
															<form action="{{ route('bhc_complaint.action', $complaint->id) }}" method="POST">
																@csrf
																@method('POST')
																<div class="modal-content">
																	<div class="modal-header">
																		<h5 class="modal-title" id="modalLabel{{ $complaint->id }}">Take Action on Complaint #{{ $complaint->id }}</h5>
																		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
		function filterByStatus() {
			let selectedStatus = document.getElementById("statusFilter").value;
			let rows = document.querySelectorAll("#example3 tbody tr");

			rows.forEach(row => {
				let rowStatus = row.getAttribute("data-status");

				if (selectedStatus === "" || rowStatus === selectedStatus) {
					row.style.display = "";
				} else {
					row.style.display = "none";
				}
			});
		}
	</script>
	</body>
	</html>