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
	                            <h4 class="card-title">Extension Complains </h4>
	                        </div>
	                        <div class="card-body">
	                            <div class="table-responsive">
	                                <table id="example3" class="display">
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
	                                        </tr>
	                                    </thead>
	                                    <tbody>
	                                        @forelse($complaints as $complaint)
	                                        <tr>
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
	                                        </tr>
	                                        @empty
	                                        <tr>
	                                            <td colspan="4" class="text-center">No complaints found.</td>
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