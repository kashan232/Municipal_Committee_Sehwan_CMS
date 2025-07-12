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
							<div class="card-header">
								<h4 class="card-title">Extension complaints </h4>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table id="example3" class="display">
										<thead class="thead-dark">
											<tr>
												<th>ID</th>
												<th>Complainant Name</th>
												<th>Contact Info</th>
												<th>District</th>
												<th>Tehsil</th>
												<th>Village</th>
												<th>Type</th>
												<th>Description</th>
												<th>Comments</th>
												<th>Officer</th>
												<th>Submitted At</th>
											</tr>
										</thead>
										<tbody>
											@foreach($complaints as $c)
											<tr>
												<td>{{ $c->id }}</td>
												<td>{{ $c->complainant_name }}</td>
												<td>{{ $c->contact_info }}</td>
												<td>{{ $c->district }}</td>
												<td>{{ $c->tehsil }}</td>
												<td>{{ $c->village }}</td>
												<td>{{ ucfirst($c->complaint_type) }}</td>
												<td>{{ $c->description }}</td>
												<td>{{ $c->comments }}</td>
												<td>{{ $c->officer_name }}</td>
												<td>{{ \Carbon\Carbon::parse($c->created_at)->format('d M Y h:i A') }}</td>
											</tr>
											@endforeach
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