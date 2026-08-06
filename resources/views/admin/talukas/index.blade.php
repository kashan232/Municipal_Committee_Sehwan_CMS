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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Manage Talukas</h4>
                            <a href="{{ route('admin.talukas.create') }}" class="btn btn-primary">Add Taluka</a>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>District</th>
                                            <th>Taluka Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($talukas as $taluka)
                                        <tr>
                                            <td>{{ $taluka->id }}</td>
                                            <td>{{ $taluka->district->district_name ?? 'N/A' }}</td>
                                            <td>{{ $taluka->tehsil_name }}</td>
                                            <td>
                                                <a href="{{ route('admin.talukas.edit', $taluka->id) }}" class="btn btn-sm btn-info">Edit</a>
                                                <form action="{{ route('admin.talukas.destroy', $taluka->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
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
    </div>
</div>
@include('include.footer_links')
