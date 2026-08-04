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
								<h4 class="card-title font-weight-bold">BHC Registration Inquiry </h4>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table id="example3" class="display table table-striped">
										<thead>
											<tr>
												<th>ID</th>
												<th>Agent</th>
												<th>Contact</th>
												<th>CNIC</th>
												<th>Name</th>
												<th>District</th>
											</tr>
										</thead>
										<tbody>
											@forelse($registration_quires as $quires)
											<tr>
												<td>{{ $quires->id }}</td>
												<td>{{ $quires->agent->name ?? 'N/A' }}</td>
												<td>{{ $quires->contact_number }}</td>	
												<td>{{ $quires->cnic }}</td>	
												<td>{{ $quires->name }}</td>	
												<td>{{ $quires->district }}</td>
											</tr>
											@empty
											<tr>
												<td colspan="16" class="text-center">No Registration Inquiry found.</td>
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

	</body>

	</html>