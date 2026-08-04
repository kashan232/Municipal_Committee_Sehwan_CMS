@include('admin.include.main_header')
<!-- Select2 CSS (place after Bootstrap CSS) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Optional: select2 minimal theme to better match Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
<style>
	.select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice {
		float: left;
		padding: 0;
		padding-right: .75rem;
		margin-top: calc(.375rem - 2px);
		margin-right: .375rem;
		color: #495057;
		cursor: pointer;
		border: 1px solid #bdc6d0;
		border-radius: .2rem;
		background: #008000;
		color: #fff;
	}

	/* Select2 multiple height auto fix */
	.select2-container--bootstrap4 .select2-selection--multiple {
		min-height: calc(2.25rem + 2px);
		/* Bootstrap input height */
		height: auto !important;
		padding-bottom: 2px;
		display: flex;
		flex-wrap: wrap;
	}

	/* Chips (tags) alignment fix */
	.select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice {
		margin-top: 4px !important;
		margin-right: 4px !important;
		white-space: normal !important;
	}

	.select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice__remove {
		float: left;
		padding-right: 8px;
		padding-left: 8px;
		margin-right: 8px;
		margin-left: 8px;
		font-weight: 700;
		color: #000000;
		background: #fff;
		border: none;
	}
</style>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
<div id="main-wrapper">
	@include('admin.include.header')
	@include('admin.include.navbar')
	@include('admin.include.sidebar')
	<div class="content-body">
		<!-- row -->
		<div class="container-fluid">

			<div class="row">
				<div class="col-12">
					<div class="card">
						<form id="searchForm" action="{{ route('search-complaints-by-date') }}" method="get">
							@csrf
							<h2 class="mb-4 pt-2 pb-2 mt-3 mb-2 text-center font-weight-bold">Complaint Summary</h2>
							<div class="row pl-4 pr-4 mt-3">
								<div class="col-md-12">
									<label for="districtSelect" class="form-label font-weight-bold">District:</label>
									<select class="form-select" name="district[]" id="districtSelect" multiple required>
										<option value="all">All Districts</option>
										<!-- AJAX will append other options -->
									</select>
								</div>

								<div class="col-6 mt-2 mb-2">
									<div class="form-group">
										<label for="startDate" class="font-weight-bold">Start Date:</label>
										<input type="date" class="form-control" id="startDate" name="startDate" required>
									</div>
								</div>
								<div class="col-6 mt-2 mb-2">
									<div class="form-group">
										<label for="endDate" class="font-weight-bold">End Date:</label>
										<input type="date" class="form-control" id="endDate" name="endDate" required>
									</div>
								</div>

								<!-- Complaint Types -->
								<div class="col-12 mt-2 mb-2">
									<label class="font-weight-bold">Complaint Types:</label><br>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="checkbox" name="bhc_complaint" value="1" id="bhc_complaint">
										<label class="form-check-label" for="bhc_complaint">BHC Complaints</label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="checkbox" name="extension_complaint" value="1" id="extension_complaint">
										<label class="form-check-label" for="extension_complaint">Extension Complaints</label>
									</div>
								</div>

								<!-- Status Filter -->
								<div class="col-12 mt-2 mb-2">
									<label class="font-weight-bold">Complaint Status:</label><br>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="checkbox" name="status[]" value="pending" id="status_pending">
										<label class="form-check-label" for="status_pending">Pending</label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="checkbox" name="status[]" value="resolved" id="status_resolved">
										<label class="form-check-label" for="status_resolved">Resolved</label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="checkbox" name="status[]" value="unresolved" id="status_unresolved">
										<label class="form-check-label" for="status_unresolved">Unresolved</label>
									</div>
								</div>

								<div class="text-center mt-2 mb-2 w-100">
									<button type="submit" class="btn btn-success" id="searchButton">Search</button>
								</div>
							</div>

						</form>

					</div>
				</div>
			</div>
		</div>
	</div>
	@include('admin.include.powerd_by')
</div>
@include('admin.include.footer_links')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
	$(document).ready(function() {
		function initDistrictSelect() {
			$('#districtSelect').select2({
				placeholder: "Select district(s)",
				allowClear: true,
				closeOnSelect: false,
				theme: 'bootstrap4',
				width: '100%'
			});
		}

		let authUserType = @json($authUserType);
		let authDistrict = @json($authDistrict);

		if (authUserType === 'DD') {
			// agar usertype dd hai, to sirf uska district dikhana hai
			let options = `<option value="${authDistrict}" selected>${authDistrict}</option>`;
			$('#districtSelect').html(options);
			initDistrictSelect();
			$('#districtSelect').prop('disabled', true); // disable dropdown taki change na kar sake
		} else {
			// baki sab ke liye API se districts laao
			$.get('https://cms.benazirharicard.gos.pk/api/get-districts', function(response) {
				let options = `<option value="all">All Districts</option>`;
				response.districts.forEach(d => {
					options += `<option value="${d.district}">${d.district}</option>`;
				});
				$('#districtSelect').html(options);
				initDistrictSelect();
			});

			let processingAll = false;
			$('#districtSelect').on('change.select2', function() {
				if (processingAll) return;
				processingAll = true;

				const selected = $(this).val() || [];
				if (selected.includes('all')) {
					$('#districtSelect').val(['all']).trigger('change.select2');
				}
				processingAll = false;
			});
		}
	});
</script>
</body>

</html>