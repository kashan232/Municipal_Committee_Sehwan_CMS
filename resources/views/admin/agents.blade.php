	@include('admin.include.main_header')
	<div id="main-wrapper">
		@include('admin.include.header')
		@include('admin.include.navbar')
		@include('admin.include.sidebar')
		<!-- Bootstrap CSS -->
		<div class="modal fade" id="testModal" tabindex="-1" aria-labelledby="testModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="testModalLabel">Add New User</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<form action="{{ route('agents.store') }}" method="POST">
							@csrf
							<div class="modal-content">
								<div class="modal-body">
									<div class="row">
										<div class="col-md-4 mb-3">
											<label>User Role</label>
											<select name="usertype" id="usertype" class="form-control">
												<option value="Agent">Agent</option>
												<option value="DD">Depty Director</option>
											</select>
										</div>
										<div class="col-md-4" id="district-wrapper">
											<div class="form-group">
												<label for="district">District:</label>
												<select class="form-control" id="districtSelect" name="district">
													<option value="">Select District</option>
												</select>
											</div>
										</div>

										<div class="col-md-4 mb-3">
											<label>Name</label>
											<input type="text" name="name" class="form-control" required>
										</div>

									</div>

									<div class="row">
										<div class="col-md-4 mb-3">
											<label>Cellphone</label>
											<input type="text" name="cellphone" class="form-control" required>
										</div>
										<div class="col-md-4 mb-3">
											<label>CNIC</label>
											<input type="text" name="cnic" class="form-control" required>
										</div>
										<div class="col-md-4 mb-3">
											<label>Email</label>
											<input type="email" name="email" class="form-control" required>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6 mb-3">
											<label>Password</label>
											<input type="password" name="password" class="form-control" required>
										</div>

									</div>
								</div>

								<div class="modal-footer">
									<button type="submit" class="btn btn-success">Save</button>
									<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>


		<div class="content-body">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title">All User </h4>
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#testModal">
									Add User
								</button>
							</div>
							<div class="card-body">
								@if ($errors->any())
								<div class="alert alert-danger">
									@foreach ($errors->all() as $error)
									<p>{{ $error }}</p>
									@endforeach
								</div>
								@endif
								<div class="table-responsive">
									<table id="example3" class="display">
										<thead>
											<tr>
												<th>#</th>
												<th>Name</th>
												<th>Cellphone</th>
												<th>CNIC</th>
												<th>Email</th>
												<th>District</th> {{-- New --}}
												<th>User Role</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											@forelse ($agents as $key => $agent)
											<tr>
												<td>{{ $key + 1 }}</td>
												<td>{{ $agent->name }}</td>
												<td>{{ $agent->cellphone }}</td>
												<td>{{ $agent->cnic }}</td>
												<td>{{ $agent->email }}</td>
												<td>
													{{ $agent->usertype === 'DD' ? ($agent->district ?? 'N/A') : '-' }}
												</td>
												<td>
													<span class="badge {{ $agent->usertype == 'DD' ? 'bg-info' : 'bg-success' }}">
														{{ $agent->usertype }}
													</span>
												</td>
												<td>
													<!-- Edit Button -->
													<button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $agent->id }}">
														Edit
													</button>

													<!-- Edit Modal -->
													<div class="modal fade" id="editUserModal{{ $agent->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $agent->id }}" aria-hidden="true">
														<div class="modal-dialog modal-lg">
															<div class="modal-content">
																<form action="{{ route('agents.update', $agent->id) }}" method="POST">
																	@csrf
																	<div class="modal-header">
																		<h5 class="modal-title" id="editModalLabel{{ $agent->id }}">Edit User</h5>
																		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
																	</div>
																	<div class="modal-body">
																		<div class="row">
																			<div class="col-md-4 mb-3">
																				<label>User Role</label>
																				<select name="usertype" class="form-control usertype-select" data-id="{{ $agent->id }}">
																					<option value="Agent" {{ $agent->usertype == 'Agent' ? 'selected' : '' }}>Agent</option>
																					<option value="DD" {{ $agent->usertype == 'DD' ? 'selected' : '' }}>Depty Director</option>
																				</select>
																			</div>

																			<div class="col-md-4 mb-3 district-wrapper" id="district-wrapper-{{ $agent->id }}" style="{{ $agent->usertype == 'DD' ? '' : 'display:none;' }}">
																				<label for="district">District</label>
																				<select name="district" class="form-control district-select" data-id="{{ $agent->id }}">
																					<option value="">Select District</option>
																				</select>
																			</div>

																			<div class="col-md-4 mb-3">
																				<label>Name</label>
																				<input type="text" name="name" class="form-control" value="{{ $agent->name }}" required>
																			</div>
																		</div>

																		<div class="row">
																			<div class="col-md-4 mb-3">
																				<label>Cellphone</label>
																				<input type="text" name="cellphone" class="form-control" value="{{ $agent->cellphone }}" required>
																			</div>
																			<div class="col-md-4 mb-3">
																				<label>CNIC</label>
																				<input type="text" name="cnic" class="form-control" value="{{ $agent->cnic }}" required>
																			</div>
																			<div class="col-md-4 mb-3">
																				<label>Email</label>
																				<input type="email" name="email" class="form-control" value="{{ $agent->email }}" required>
																			</div>
																		</div>

																		<div class="row">
																			<div class="col-md-6 mb-3">
																				<label>New Password (optional)</label>
																				<input type="password" name="password" class="form-control">
																			</div>
																		</div>
																	</div>
																	<div class="modal-footer">
																		<button type="submit" class="btn btn-success">Update</button>
																		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
																	</div>
																</form>
															</div>
														</div>
													</div>
												</td>
											</tr>
											@empty
											<tr>
												<td colspan="7">No users found.</td>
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
	<!-- Bootstrap Bundle JS (includes Popper) -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

	<script>
		$(document).ready(function() {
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
		});
	</script>

	<script>
		$(document).ready(function() {
			// Fetch and populate district dropdown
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

			// Show/hide district based on user role
			$('#usertype').on('change', function() {
				if ($(this).val() === 'DD') {
					$('#district-wrapper').show();
				} else {
					$('#district-wrapper').hide();
					$('#districtSelect').val(''); // Clear value if hiding
				}
			});

			// Trigger on load in case it's preselected
			$('#usertype').trigger('change');
		});

		const loadedDistricts = [];

		function loadDistricts(callback) {
			if (loadedDistricts.length > 0) return callback(loadedDistricts);

			fetch("https://cms.benazirharicard.gos.pk/api/get-districts")
				.then(response => response.json())
				.then(data => {
					loadedDistricts.push(...data.districts.map(d => d.district.trim()));
					callback(loadedDistricts);
				});
		}

		$(document).ready(function() {
			// Show/hide district
			$(document).on('change', '.usertype-select', function() {
				const id = $(this).data('id');
				const val = $(this).val();

				if (val === 'DD') {
					$(`#district-wrapper-${id}`).show();

					loadDistricts(function(districts) {
						const select = $(`.district-select[data-id="${id}"]`);
						if (select.children().length <= 1) {
							districts.forEach(d => {
								select.append(`<option value="${d}">${d}</option>`);
							});
						}
					});
				} else {
					$(`#district-wrapper-${id}`).hide();
					$(`.district-select[data-id="${id}"]`).val('');
				}
			});

			// Trigger on load for pre-filled values
			$('.usertype-select').each(function() {
				$(this).trigger('change');
			});
		});
	</script>


	</body>

	</html>