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
                            <h4 class="card-title">Manage Union Councils (UCs)</h4>
                            <a href="{{ route('admin.ucs.create') }}" class="btn btn-primary">Add UC</a>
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
                                            <th>Taluka</th>
                                            <th>UC Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ucs as $uc)
                                        <tr>
                                            <td>{{ $uc->id }}</td>
                                            <td>{{ $uc->district->district_name ?? 'N/A' }}</td>
                                            <td>{{ $uc->tehsil->tehsil_name ?? 'N/A' }}</td>
                                            <td>{{ $uc->uc_name }}</td>
                                            <td>
                                                <a href="{{ route('admin.ucs.edit', $uc->id) }}" class="btn btn-sm btn-info">Edit</a>
                                                <form action="{{ route('admin.ucs.destroy', $uc->id) }}" method="POST" style="display:inline-block;">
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
