@include('admin.include.main_header')
	<!--**********************************
        Main wrapper start
    ***********************************-->
	<div id="main-wrapper">

		<!--**********************************
            Nav header start
        ***********************************-->
		@include('admin.include.header')
		<!--**********************************
            Nav header end
        ***********************************-->

		<!--**********************************
            Header start
        ***********************************-->
		@include('admin.include.navbar')

		<!--**********************************
            Header end ti-comment-alt
        ***********************************-->

		<!--**********************************
            Sidebar start
        ***********************************-->
		@include('admin.include.sidebar')
		<!--**********************************
            Sidebar end
        ***********************************-->

		<!--**********************************
            Content body start
        ***********************************-->
		<div class="content-body">
			<!-- row -->
			<div class="container-fluid">

				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title">Closed Complaints </h4>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table id="example3" class="display" style="min-width: 845px">
										<thead>
											<tr>
												<th>Sno</th>
												<th>Date of complaint</th>
												<th>Name</th>
												<th>CNIC</th>
												<th>District</th>
												<th>Taluka</th>
												<th>Contact</th>
												<th>Nature of Complaint</th>
												<th>Closed Complaint</th>
												<th>Status</th>
											</tr>
										</thead>
										<tbody>
											@foreach($Closed_complaints as $Closed_complaint)
												<tr>
													<td> {{$loop->iteration}} </td>
													<td>{{ $Closed_complaint->created_at->format('F j, Y') }}</td>
													<td>{{ $Closed_complaint->name }}</td>
													<td>{{ $Closed_complaint->cnic }}</td>
													<td>{{ $Closed_complaint->district }}</td>
													<td>{{ $Closed_complaint->taluka }}</td>
													<td>{{ $Closed_complaint->contact }}</td>
													<td>{{ $Closed_complaint->nature_of_complaint }}</td>
													<td>
														@if($Closed_complaint->status == 'Closed')
															<span>{{ $Closed_complaint->updated_at->format('F j, Y') }}</span>
														@else
															<span>Not Closed</span>
														@endif
													</td>
													<td>
														@if($Closed_complaint->status == 'Closed')
															<button class="btn btn-success btn-sm">Closed</button>
														@endif
													</td>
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
			<!--**********************************
            Content body end
        ***********************************-->


			<!--**********************************
            Footer start
        ***********************************-->
		@include('admin.include.powerd_by')
			<!--**********************************
            Footer end
        ***********************************-->

			<!--**********************************
           Support ticket button start
        ***********************************-->

			<!--**********************************
           Support ticket button end
        ***********************************-->


		</div>
		<!--**********************************
        Main wrapper end
    ***********************************-->

		<!--**********************************
        Scripts
    ***********************************-->
		<!-- Required script -->
		@include('admin.include.footer_links')



</body>

</html>