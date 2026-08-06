	@include('include.main_header')
	<div id="main-wrapper">
		@include('include.header')
		@include('include.navbar')
		@include('include.sidebar')
		<div class="content-body">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title">Complaints </h4>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table id="example3" class="display">
										<thead class="thead-dark">
											<tr>
												<th>ID</th>
												<th>Agent ID</th>
												<th>Name</th>
												<th>CNIC</th>
												<th>District</th>
												<th>Tappa</th>
												<th>Note</th>
												<th>Submitted At</th>
											</tr>
										</thead>
										<tbody>
											@foreach($complaints as $c)
											<tr>
												<td>{{ $c->id }}</td>
												<td>{{ $c->agent->name ?? 'N/A' }}</td>
												<td>{{ $c->name }}</td>
												<td>{{ $c->cnic }}</td>
												<td>{{ $c->district }}</td>
												<td>{{ $c->tappa }}</td>
												<td>{{ $c->note }}</td>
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
		@include('include.powerd_by')
	</div>
	@include('include.footer_links')
	</body>

	</html>
