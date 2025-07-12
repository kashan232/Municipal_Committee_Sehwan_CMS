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
	                            <h4 class="card-title">BHC Complains </h4>
	                        </div>
	                        <div class="card-body">
	                            <div class="table-responsive">
	                                <table id="example3" class="display">
	                                    <thead>
	                                        <tr>
	                                            <th>ID</th>
	                                            <th>CNIC</th>
	                                            <th>Note</th>
	                                            <th>Name</th>
	                                            <th>District</th>
	                                            <th>Tappa</th>
	                                            <th>Date</th>
	                                        </tr>
	                                    </thead>
	                                    <tbody>
	                                        @forelse($complaints as $complaint)
	                                        <tr>
	                                            <td>{{ $complaint->id }}</td>
	                                            <td>{{ $complaint->cnic }}</td>
	                                            <td>{{ $complaint->note }}</td>
	                                            <td>{{ $complaint->name }}</td>
	                                            <td>{{ $complaint->district }}</td>
	                                            <td>{{ $complaint->tappa }}</td>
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