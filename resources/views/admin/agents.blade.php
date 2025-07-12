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
						<h5 class="modal-title" id="testModalLabel">Add New Agent</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<form action="{{ route('agents.store') }}" method="POST">
							@csrf
							<div class="modal-content">
								<div class="modal-body">
									<div class="row">
										<div class="col-md-6 mb-3">
											<label>Name</label>
											<input type="text" name="name" class="form-control" required>
										</div>
										<div class="col-md-6 mb-3">
											<label>Cellphone</label>
											<input type="text" name="cellphone" class="form-control" required>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6 mb-3">
											<label>CNIC</label>
											<input type="text" name="cnic" class="form-control" required>
										</div>
										<div class="col-md-6 mb-3">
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
									<button type="submit" class="btn btn-success">Save Agent</button>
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
								<h4 class="card-title">All Agents </h4>
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#testModal">
									Add Agent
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
											</tr>
											@empty
											<tr>
												<td colspan="5">No agents found.</td>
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


	</body>

	</html>