<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
	<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
	<style>
		body {
			font-family: 'Poppins', sans-serif;
			background-color: #f1f3f5;
		}

		.form-container {
			background-color: #fff;
			border-radius: 10px;
			box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
			padding: 30px;
			margin: 30px auto;
			width: 100%;
			max-width: 1200px;
		}

		.form-title {
			font-weight: 600;
			font-size: 1.5rem;
			margin-bottom: 20px;
			text-align: center;
		}

		.logo-container {
			text-align: center;
			margin-bottom: 20px;
		}

		.logo-container img {
			max-width: 100px;
		}

		.form-group label {
			font-weight: 500;
			margin-bottom: 5px;
		}

		.form-group input,
		.form-group select {
			border-radius: 6px;
			padding: 10px;
		}

		.btn-primary {
			background-color: #4ba064;
			border-color: #4ba064;
		}

		.btn-primary:hover {
			background-color: #3e8c55;
			border-color: #3e8c55;
		}

		@media (max-width: 768px) {
			.form-container {
				padding: 20px;
				margin: 20px auto;
			}

			.form-title {
				font-size: 1.25rem;
			}
		}

		.select2-container--default .select2-selection--multiple .select2-selection__choice {
			background-color: #52b26e;
			border: 1px solid #ffffff;
			border-radius: 4px;
			cursor: default;
			float: left;
			margin-right: 5px;
			color: #fff;
			margin-top: 5px;
			padding: 0 5px;
		}

		.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
			color: #ffffff;
			cursor: pointer;
			display: inline-block;
			font-weight: bold;
			margin-right: 2px;
		}

		.problem-group {
			display: none;
			margin-bottom: 15px;
			padding: 0 2px;
		}

		@media (max-width: 768px) {
			.form-title {
				font-size: 1.25rem;
			}

			.logo-left img {
				max-width: 60px;
			}
		}
	</style>
	<title>Benazir Hari Card Complain Form</title>
</head>

<body>
	<div class="container">
		<div class="d-flex align-items-center justify-content-between" style="gap: 20px;">
			<div class="logo-left">
				<img src="{{ asset('welcome_page/images/bhc_logo.png') }}" alt="Logo" style="max-width: 80px;">
			</div>
			<div class="flex-grow-1 text-center">
				<h2 class="form-title mb-0">Benazir Hari Card Complain Form</h2>
			</div>
		</div>
		<div class="form-container">
			@if (session()->has('success'))
			<div class="alert alert-success">
				<strong>Success!</strong> {{ session('success') }}.
			</div>
			@endif
			<form action="{{ route('complaints.store') }}" method="POST">
				@csrf
				<div class="row">
					<div class="col-md-6 mb-3">
						<label for="name">Name</label>
						<input type="text" class="form-control" name="name" id="name" placeholder="Enter your name">

					</div>
					<div class="col-md-6 mb-3">
						<label for="father-name">Father Name</label>
						<input type="text" class="form-control" name="father_name" id="father-name" placeholder="Enter father name">
					</div>
					<div class="col-md-6 mb-3">
						<label for="district">District</label>
						<select class="form-control" name="district_id" id="district">
							<option selected disabled>Select District</option>
							@foreach($Districts as $District)
							<option value="{{ $District->id }}">{{ $District->district_name }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-6 mb-3">
						<label for="taluka">Taluka</label>
						<select class="form-control" name="taluka_id" id="taluka">
							<option value="">Select Taluka</option>
						</select>
					</div>
					<div class="col-md-6 mb-3">
						<label for="tappa">Tappa</label>
						<input type="text" class="form-control" name="tappa" id="tappa" placeholder="Enter tappa">
					</div>
					<div class="col-md-6 mb-3">
						<label for="cnic">CNIC</label>
						<input type="text" class="form-control" name="cnic" id="cnic" placeholder="XXXXX-XXXXXXX-X" maxlength="15">
					</div>
					<div class="col-md-6 mb-3">
						<label for="phone">Cell Phone</label>
						<input type="text" class="form-control" name="phone" id="phone" placeholder="03XX-XXXXXXX" maxlength="12">
					</div>
					<div class="col-md-12 mb-3">
						<label for="problems">Problems</label>
						<select class="form-control select2" name="problem_ids[]" multiple="multiple" id="problems">
							<option value="Ineligible">Ineligible</option>
							<option value="Underage Case">Underage Case</option>
							<option value="District Not Match">District Not Match</option>
							<option value="Fingerprint Issue">Fingerprint Issue</option>
							<option value="CNIC Expired">CNIC Expired</option>
							<option value="Death Case">Death Case</option>
							<option value="De-credit">De-credit</option>
							<option value="CNIC Incorrect">CNIC Incorrect</option>
							<option value="Title Of Account Incorrect">Title Of Account Incorrect</option>
							<option value="Form Not Submit">Form Not Submit</option>
							<option value="Website Not Working">Website Not Working</option>
							<option value="Mistakes in Form 7">Mistakes in Form 7</option>
							<option value="Documents not visible or not attached">Documents not visible or not attached</option>
							<option value="How to get the Hari card form">How to get the Hari card form</option>
							<option value="How to fill the form of Hari card">How to fill the form of Hari card</option>
							<option value="What is the status of Hari card">What is the status of Hari card</option>
							<option value="Status of form">Status of form</option>
							<option value="Others">Others</option>
						</select>
					</div>

					<div class="problem-group" id="problem-3">
						<label>District Not Match</label>
						<input type="text" class="form-control mb-2 pl-2" name="problems[0][incorrect]" placeholder="Incorrect">
						<input type="text" class="form-control pl-2" name="problems[0][correct]" placeholder="Correct">
						<input type="hidden" name="problems[0][issue]" value="District Not Match">
					</div>

					<div class="problem-group" id="problem-8">
						<label>CNIC Incorrect</label>
						<input type="text" class="form-control mb-2 pl-2" name="problems[1][incorrect]" placeholder="Incorrect">
						<input type="text" class="form-control pl-2" name="problems[1][correct]" placeholder="Correct">
						<input type="hidden" name="problems[1][issue]" value="CNIC Incorrect">
					</div>

					<div class="problem-group" id="problem-9">
						<label>Bank Account Incorrect</label>
						<input type="text" class="form-control mb-2 pl-2" name="problems[2][incorrect]" placeholder="Incorrect">
						<input type="text" class="form-control pl-2" name="problems[2][correct]" placeholder="Correct">
						<input type="hidden" name="problems[2][issue]" value="Bank Account Incorrect">
					</div>

					<div class="problem-group" id="problem-12">
						<label>Mistakes in Form 7</label>
						<input type="text" class="form-control mb-2 pl-2" name="problems[3][incorrect]" placeholder="Incorrect">
						<input type="text" class="form-control pl-2" name="problems[3][correct]" placeholder="Correct">
						<input type="hidden" name="problems[3][issue]" value="Mistakes in Form 7">
					</div>

				</div>
				<button type="submit" class="btn btn-primary btn-block">Submit Complain</button>
			</form>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
	<script>
		$('#district').on('change', function() {
			var districtId = $(this).val();
			var url = "{{ route('get.talukas', ':id') }}"; // :id is a placeholder
			url = url.replace(':id', districtId);

			$.ajax({
				url: url,
				type: 'GET',
				success: function(response) {
					$('#taluka').empty().append('<option value="">Select Taluka</option>');
					$.each(response, function(key, value) {
						$('#taluka').append('<option value="' + value.id + '">' + value.tehsil_name + '</option>');
					});
					$('#taluka').prop('disabled', false);
				},
				error: function() {
					alert('Something went wrong while fetching talukas.');
				}
			});
		});

		document.addEventListener('DOMContentLoaded', function() {
			const problemSelect = document.getElementById('problems');
			const allGroups = document.querySelectorAll('.problem-group');

			// Hide all groups initially
			allGroups.forEach(g => g.style.display = 'none');

			// On change, show only selected problem groups
			problemSelect.addEventListener('change', function() {
				const selected = Array.from(this.selectedOptions).map(opt => opt.value);

				allGroups.forEach(group => {
					const id = group.id.replace('problem-', '');
					group.style.display = selected.includes(id) ? 'block' : 'none';
				});
			});
		});
	</script>
	<script>
		$(document).ready(function() {
			$('.select2').select2({
				placeholder: "Select Problems",
				allowClear: true
			});

			$('#district').on('change', function() {
				const district = $(this).val();
				const $taluka = $('#taluka');
				$taluka.empty().append('<option value="">Select Taluka</option>');

				if (district) {
					$taluka.prop('disabled', false);
					talukas[district].forEach(function(taluka) {
						$taluka.append(`<option value="${taluka}">${taluka}</option>`);
					});
				} else {
					$taluka.prop('disabled', true);
				}
			});
		});
		document.addEventListener('DOMContentLoaded', function() {
			const cnicInput = document.getElementById('cnic');
			const phoneInput = document.getElementById('phone');

			cnicInput.addEventListener('input', function(e) {
				let value = e.target.value.replace(/[^0-9]/g, '');
				if (value.length > 5 && value.length <= 12) {
					value = value.replace(/(\d{5})(\d+)/, '$1-$2');
				} else if (value.length > 12) {
					value = value.replace(/(\d{5})(\d{7})(\d)/, '$1-$2-$3');
				}
				e.target.value = value;
			});

			phoneInput.addEventListener('input', function(e) {
				let value = e.target.value.replace(/[^0-9]/g, '');
				if (value.length > 4) {
					value = value.replace(/(\d{4})(\d+)/, '$1-$2');
				}
				e.target.value = value;
			});

			const problemMapping = {
				'District Not Match': '#problem-3',
				'CNIC Incorrect': '#problem-8',
				'Title Of Account Incorrect': '#problem-9',
				'Mistakes in Form 7': '#problem-12'
			};

			$('#problems').on('change', function() {
				$('.problem-group').hide();
				const selectedProblems = $(this).val();

				selectedProblems.forEach(problem => {
					$(problemMapping[problem]).fadeIn();
				});
			});
		});
	</script>
</body>

</html>
