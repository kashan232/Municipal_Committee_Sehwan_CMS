<?php

$dir = 'c:\xampp\htdocs\Municipal_Committee_Sehwan_CMS\resources\views\admin\\';

// DISTRICT VIEWS
$district_index = <<<'EOD'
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
                            <h4 class="card-title">Manage Districts</h4>
                            <a href="{{ route('admin.districts.create') }}" class="btn btn-primary">Add District</a>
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
                                            <th>District Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($districts as $district)
                                        <tr>
                                            <td>{{ $district->id }}</td>
                                            <td>{{ $district->district_name }}</td>
                                            <td>
                                                <a href="{{ route('admin.districts.edit', $district->id) }}" class="btn btn-sm btn-info">Edit</a>
                                                <form action="{{ route('admin.districts.destroy', $district->id) }}" method="POST" style="display:inline-block;">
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
EOD;

$district_create = <<<'EOD'
@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add District</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.districts.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">District Name</label>
                            <input type="text" name="district_name" class="form-control" value="{{ old('district_name') }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('admin.districts.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
EOD;

$district_edit = <<<'EOD'
@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit District</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.districts.update', $district->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">District Name</label>
                            <input type="text" name="district_name" class="form-control" value="{{ old('district_name', $district->district_name) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.districts.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
EOD;

file_put_contents($dir.'districts\index.blade.php', $district_index);
file_put_contents($dir.'districts\create.blade.php', $district_create);
file_put_contents($dir.'districts\edit.blade.php', $district_edit);


// TALUKA VIEWS
$taluka_index = <<<'EOD'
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
EOD;

$taluka_create = <<<'EOD'
@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Taluka</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.talukas.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Select District</label>
                            <select name="district_id" class="form-control" required>
                                <option value="">-- Select District --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>{{ $district->district_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Taluka Name</label>
                            <input type="text" name="tehsil_name" class="form-control" value="{{ old('tehsil_name') }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('admin.talukas.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
EOD;

$taluka_edit = <<<'EOD'
@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Taluka</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.talukas.update', $taluka->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Select District</label>
                            <select name="district_id" class="form-control" required>
                                <option value="">-- Select District --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ old('district_id', $taluka->district_id) == $district->id ? 'selected' : '' }}>{{ $district->district_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Taluka Name</label>
                            <input type="text" name="tehsil_name" class="form-control" value="{{ old('tehsil_name', $taluka->tehsil_name) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.talukas.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
EOD;

file_put_contents($dir.'talukas\index.blade.php', $taluka_index);
file_put_contents($dir.'talukas\create.blade.php', $taluka_create);
file_put_contents($dir.'talukas\edit.blade.php', $taluka_edit);


// UC VIEWS
$uc_index = <<<'EOD'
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
EOD;

$uc_create = <<<'EOD'
@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Union Council (UC)</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.ucs.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Select District</label>
                            <select name="district_id" id="district_id" class="form-control" required>
                                <option value="">-- Select District --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>{{ $district->district_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Taluka</label>
                            <select name="tehsil_id" id="tehsil_id" class="form-control" required>
                                <option value="">-- Select Taluka --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">UC Name</label>
                            <input type="text" name="uc_name" class="form-control" value="{{ old('uc_name') }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('admin.ucs.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
<script>
    document.getElementById('district_id').addEventListener('change', function() {
        let districtId = this.value;
        let tehsilDropdown = document.getElementById('tehsil_id');
        tehsilDropdown.innerHTML = '<option value="">Loading...</option>';

        if(districtId) {
            fetch(`/get-talukas-by-district/${districtId}`)
                .then(response => response.json())
                .then(data => {
                    tehsilDropdown.innerHTML = '<option value="">-- Select Taluka --</option>';
                    data.forEach(taluka => {
                        tehsilDropdown.innerHTML += `<option value="${taluka.id}">${taluka.tehsil_name}</option>`;
                    });
                });
        } else {
            tehsilDropdown.innerHTML = '<option value="">-- Select Taluka --</option>';
        }
    });
</script>
EOD;

$uc_edit = <<<'EOD'
@include('include.main_header')
<div id="main-wrapper">
    @include('include.header')
    @include('include.navbar')
    @include('include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Union Council (UC)</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.ucs.update', $uc->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Select District</label>
                            <select name="district_id" id="district_id" class="form-control" required>
                                <option value="">-- Select District --</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}" {{ old('district_id', $uc->district_id) == $district->id ? 'selected' : '' }}>{{ $district->district_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Taluka</label>
                            <select name="tehsil_id" id="tehsil_id" class="form-control" required>
                                <option value="">-- Select Taluka --</option>
                                @foreach($talukas as $taluka)
                                    <option value="{{ $taluka->id }}" {{ old('tehsil_id', $uc->tehsil_id) == $taluka->id ? 'selected' : '' }}>{{ $taluka->tehsil_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">UC Name</label>
                            <input type="text" name="uc_name" class="form-control" value="{{ old('uc_name', $uc->uc_name) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.ucs.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('include.footer_links')
<script>
    document.getElementById('district_id').addEventListener('change', function() {
        let districtId = this.value;
        let tehsilDropdown = document.getElementById('tehsil_id');
        tehsilDropdown.innerHTML = '<option value="">Loading...</option>';

        if(districtId) {
            fetch(`/get-talukas-by-district/${districtId}`)
                .then(response => response.json())
                .then(data => {
                    tehsilDropdown.innerHTML = '<option value="">-- Select Taluka --</option>';
                    data.forEach(taluka => {
                        tehsilDropdown.innerHTML += `<option value="${taluka.id}">${taluka.tehsil_name}</option>`;
                    });
                });
        } else {
            tehsilDropdown.innerHTML = '<option value="">-- Select Taluka --</option>';
        }
    });
</script>
EOD;

file_put_contents($dir.'ucs\index.blade.php', $uc_index);
file_put_contents($dir.'ucs\create.blade.php', $uc_create);
file_put_contents($dir.'ucs\edit.blade.php', $uc_edit);

echo "All views created successfully.";

