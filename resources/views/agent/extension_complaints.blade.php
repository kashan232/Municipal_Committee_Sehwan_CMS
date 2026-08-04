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
							<div class="card-header" style="padding: 16px 10px; justify-content: center;">
								<h4 class="card-title font-weight-bold" >Extension Complains </h4>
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
												<th>Name</th>
												<th>Contact</th>
												<th>District</th>
												<th>Tehsil</th>
												<th>Village</th>
												<th>Type</th>
												<th>Description</th>
												<th>Comments</th>
												<th>Officer</th>
												<th>Date</th>
												<th>Status</th> <!-- New -->
												<th>Note</th> <!-- New -->
												<th>Action</th> {{-- New column --}}
											</tr>
										</thead>
										<tbody>
											@forelse($complaints as $complaint)
											<tr data-status="{{ strtolower($complaint->complain_status) }}">
												<td>{{ $complaint->id }}</td>
												<td>{{ $complaint->complainant_name }}</td>
												<td>{{ $complaint->contact_info }}</td>
												<td>{{ $complaint->district }}</td>
												<td>{{ $complaint->tehsil }}</td>
												<td>{{ $complaint->village }}</td>
												<td>{{ $complaint->complaint_type }}</td>
												<td>{{ $complaint->description }}</td>
												<td>{{ $complaint->comments }}</td>
												<td>{{ $complaint->officer_name }}</td>
												<td>{{ \Carbon\Carbon::parse($complaint->created_at)->format('d M Y') }}</td>
												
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
												<td>
													<!-- Button trigger modal -->
													@if(Auth::user()->usertype === 'admin' || Auth::user()->usertype === 'Agent' || Auth::user()->usertype === 'DD')
													<button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modal{{ $complaint->id }}">
														Take Action
													</button>
													@endif

												</td>
											</tr>

											<!-- Modal -->
											<div class="modal fade" id="modal{{ $complaint->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $complaint->id }}" aria-hidden="true">
												<div class="modal-dialog modal-dialog-centered">
													<div class="modal-content">
														<form action="{{ route('complaint.update.status', $complaint->id) }}" method="POST">
															@csrf
															@method('PUT')
															<div class="modal-header">
																<h5 class="modal-title" id="modalLabel{{ $complaint->id }}">Update Complaint Status</h5>
																<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
															</div>
															<div class="modal-body">
																<div class="mb-3">
																	<label for="status" class="form-label">Change Status</label>
																	<select name="complain_status" class="form-select" required>
																		<option value="">-- Select Status --</option>
																		<option value="pending" {{ $complaint->complain_status == 'pending' ? 'selected' : '' }}>Pending</option>
																		<option value="resolved" {{ $complaint->complain_status == 'resolved' ? 'selected' : '' }}>Resolved</option>
																		<option value="unresolved" {{ $complaint->complain_status == 'unresolved' ? 'selected' : '' }}>Unresolved</option>
																	</select>
																</div>

																<div class="mb-3">
																	<label for="complain_note" class="form-label">Comments</label>
																	<textarea name="complain_note" class="form-control" rows="3"></textarea>
																</div>
															</div>
															<div class="modal-footer">
																<button type="submit" class="btn btn-success">Save Changes</button>
																<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
															</div>
														</form>
													</div>
												</div>
											</div>
											@empty
											<tr>
												<td colspan="12" class="text-center">No complaints found.</td>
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