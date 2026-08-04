@include('admin.include.main_header')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
    #map {
        width: 100%;
        height: 400px;
    }

    .list-group-item {
        padding: 5px 8px !important;
    }

    .dashboard-card {
        border: none;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
        background: #fff;
        margin: 10px 0;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .dashboard-icon {
        background: #f0f0f0;
        color: #4ba064;
        border-radius: 50%;
        padding: 15px;
        font-size: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .dashboard-title {
        margin: 0;
        font-size: 16px;
        color: #555;
    }

    .dashboard-value {
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }

    .dashboard-link {
        text-decoration: none;
    }

    .card-header {
        font-size: 16px;
    }

    .table th {
        background-color: #f8f9fa;
    }
</style>

<div id="main-wrapper">
    @include('admin.include.header')
    @include('admin.include.navbar')
    @include('admin.include.sidebar')

    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#recordRequestModal">
                        Registration Inquiry
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="recordRequestModal" tabindex="-1" aria-labelledby="recordRequestLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('bhc.registration.inquiry.store') }}">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="recordRequestLabel">Record Registration Inquiry</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Contact Number</label>
                                            <input type="number" name="contact_number" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">CNIC</label>
                                            <input type="number" name="cnic" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">District</label>
                                            <select class="form-control" name="district" id="districtSelect" required>
                                                <option value="">Select District</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Name</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">Submit Request</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card dashboard-card">
                        @if (session()->has('success'))
                        <div class="alert alert-success">
                            <strong>Success!</strong> {{ session('success') }}.
                        </div>
                        @endif


                        <form id="bhcForm" method="POST" action="{{ route('bhc.complains.store') }}">
                            @csrf
                            <h5 class="card-title mb-3">Search Farmer by CNIC</h5>

                            <div class="mb-3">
                                <label for="cnicInput" class="form-label fw-bold">Enter CNIC</label>
                                <input type="text" id="cnicInput" name="cnic" class="form-control" data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXX-XXXXXXX-X" onkeydown="if(event.key === 'Enter'){ searchFarmer(); }">
                            </div>
                            <div class="mb-2">
                                <button class="btn btn-success w-100" type="button" onclick="searchFarmer()">Search</button>
                            </div>

                            <div id="farmerData" class="mt-5 mb-5" style="display: none;">
                                <h5 class="mb-3">Farmer Information:</h5>

                                <div id="farmerInfoList"></div>

                                <div class="card mt-4">
                                    <div class="card-body">

                                        <div class="mb-3">
                                            <div id="hiddenInputs"></div>
                                            <label for="note" class="form-label fw-semibold">Note</label>
                                            <select id="noteSelect" name="note" class="form-select mb-2">
                                                <option value="">-- Select Note --</option>
                                                <option value="Resolved">Resolved</option>
                                                <option value="Incomplete documents">Incomplete documents</option>
                                                <option value="Wrong CNIC">Wrong CNIC</option>
                                                <option value="Verification pending">Verification pending</option>
                                                <option value="Information mismatch">Information mismatch</option>
                                                <option value="Other">Other</option>
                                            </select>
                                            <input type="text" id="noteInput" name="note" class="form-control"
                                                placeholder="Enter custom note..." style="display:none;">
                                        </div>

                                        <div class="mb-3">
                                            <label for="complain_status" class="form-label fw-semibold">Take Action</label>
                                            <select name="complain_status" id="complain_status" class="form-select" required>
                                                <option value="">Select Status</option>
                                                <option value="pending">Pending</option>
                                                <option value="resolved">Resolved</option>
                                                <option value="unresolved">Unresolved</option>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-success">Save</button>
                                    </div>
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
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cms.benazirharicard.gos.pk/assets/js/inputMask.js"></script>
<script>
    document.getElementById('noteSelect').addEventListener('change', function() {
        let noteInput = document.getElementById('noteInput');
        if (this.value === "Other") {
            noteInput.style.display = "block";
            noteInput.required = true;
            noteInput.value = "";
        } else if (this.value !== "") {
            noteInput.style.display = "none";
            noteInput.required = true;
            noteInput.value = this.value;
        } else {
            noteInput.style.display = "none";
            noteInput.required = false;
            noteInput.value = "";
        }
    });

    $.get('https://cms.benazirharicard.gos.pk/api/get-districts', function(response) {
        let options = `<option value="">Select District</option>`;
        response.districts.forEach(d => {
            options += `<option value="${d.district}">${d.district}</option>`;
        });
        $('#districtSelect').html(options);
    });
</script>
<script>
    $(document).ready(function() {
        $(":input").inputmask(); // only once
    });

    document.getElementById("cnicInput").addEventListener("keydown", function(e) {
        if (e.key === "Enter") {
            e.preventDefault(); // prevent form submission
            searchFarmer();
        }
    });

    function searchFarmer() {
        let cnic = document.getElementById("cnicInput").value.trim();
        if (cnic === "") {
            alert("Please enter a CNIC number");
            return;
        }

        fetch(`https://cms.benazirharicard.gos.pk/api/farmer/${cnic}`)
            .then(response => response.json())
            .then(data => {
                if (data.farmers && data.farmers.length > 0) {
                    let hiddenInputsHTML = '';

                    data.farmers.forEach((farmer, index) => {
                        let fieldOfficer = "",
                            agriOfficer = "",
                            lro = "";

                        if (Array.isArray(farmer.users)) {
                            farmer.users.forEach(user => {
                                if (user.usertype === "Field_Officer" && user.field_officer) {
                                    fieldOfficer = `${user.name || ''} ${user.field_officer.contact_number ? '(' + user.field_officer.contact_number + ')' : ''}`;
                                }

                                if (user.usertype === "Agri_Officer" && user.agri_officer) {
                                    agriOfficer = `${user.name || ''} ${user.agri_officer.contact_number ? '(' + user.agri_officer.contact_number + ')' : ''}`;
                                }

                                if (user.usertype === "Land_Revenue_Officer" && user.lrd_officer) {
                                    lro = `${user.name || ''} ${user.lrd_officer.contact_number ? '(' + user.lrd_officer.contact_number + ')' : ''}`;
                                }
                            });
                        }


                        hiddenInputsHTML += `
                        <input type="hidden" name="farmers[${index}][name]" value="${farmer.name || ''}">
                        <input type="hidden" name="farmers[${index}][district]" value="${farmer.district || ''}">
                        <input type="hidden" name="farmers[${index}][tappa]" value="${farmer.tappa || ''}">
                        <input type="hidden" name="farmers[${index}][verify_status]" value="${farmer.verification_status || 'Pending at FA'}">
                        <input type="hidden" name="farmers[${index}][reject_reason]" value="${farmer.declined_reason || ''}">
                        <input type="hidden" name="farmers[${index}][field_officer]" value="${fieldOfficer}">
                        <input type="hidden" name="farmers[${index}][agri_officer]" value="${agriOfficer}">
                        <input type="hidden" name="farmers[${index}][lro]" value="${lro}">
                    `;
                    });

                    document.getElementById("hiddenInputs").innerHTML = hiddenInputsHTML;

                    let allFarmersHTML = "";

                    data.farmers.forEach((farmer, index) => {
                        // officers ka data
                        let fieldOfficer = "N/A",
                            agriOfficer = "N/A",
                            lro = "N/A";

                        if (Array.isArray(farmer.users)) {
                            farmer.users.forEach(user => {
                                if (user.usertype === "Field_Officer" && user.field_officer) {
                                    fieldOfficer = `${user.name || ''} ${user.field_officer.contact_number ? '(' + user.field_officer.contact_number + ')' : ''}`;
                                }

                                if (user.usertype === "Agri_Officer" && user.agri_officer) {
                                    agriOfficer = `${user.name || ''} ${user.agri_officer.contact_number ? '(' + user.agri_officer.contact_number + ')' : ''}`;
                                }

                                if (user.usertype === "Land_Revenue_Officer" && user.lrd_officer) {
                                    lro = `${user.name || ''} ${user.lrd_officer.contact_number ? '(' + user.lrd_officer.contact_number + ')' : ''}`;
                                }
                            });
                        }


                        allFarmersHTML += `
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header text-white fw-bold" style="background: #198754;">
                            Form #${index + 1}
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped mb-0">
                                    <tbody>
                                        <tr>
                                            <th>Name</th><td>${farmer.name || ''}</td>
                                            <th>Father Name</th><td>${farmer.father_name || ''}</td>
                                            <th>Surname</th><td>${farmer.surname || ''}</td>
                                        </tr>
                                        <tr>
                                            <th>CNIC</th><td>${farmer.cnic || ''}</td>
                                            <th>Mobile</th><td>${farmer.mobile || ''}</td>
                                            <th>District</th><td>${farmer.district || ''}</td>
                                        </tr>
                                        <tr>
                                            <th>Tehsil</th><td>${farmer.tehsil || ''}</td>
                                            <th>UC</th><td>${farmer.uc || ''}</td>
                                            <th>Tappa</th><td>${farmer.tappa || ''}</td>
                                        </tr>
                                        <tr>
                                            <th>Dah</th><td>${farmer.dah || ''}</td>
                                            <th>Village</th><td>${farmer.village || ''}</td>
                                            <th>Survey No</th><td>${farmer.survey_no || ''}</td>
                                        </tr>
                                        <tr>
                                            <th>Verify Status</th>
                                            <td colspan="5">${farmer.verification_status ? formatStatus(farmer.verification_status) : '<span class="badge bg-warning text-dark">Pending at FA</span>'}</td>
                                        </tr>
                                        <tr>
                                            <th>Reject Reason</th>
                                            <td colspan="5">${farmer.declined_reason || ''}</td>
                                        </tr>
                                        <tr>
                                            <th>Field Assistant (FA)</th><td>${fieldOfficer}</td>
                                            <th>Agri Officer (AO)</th><td>${agriOfficer}</td>
                                            <th>Land Revenue Department (LRD)</th><td>${lro}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>`;
                    });

                    document.getElementById("farmerInfoList").innerHTML = allFarmersHTML;
                    document.getElementById("farmerData").style.display = "block";
                } else {
                    alert("No farmer data found for this CNIC.");
                }
            })
            .catch(error => {
                console.error("Error fetching farmer data:", error);
                alert("Error fetching farmer data. Please try again.");
            });
    }

    function formatStatus(status) {
        if (!status) return '<span class="badge bg-warning text-dark">Pending at FA</span>';

        // Format the status string nicely
        let formatted = status.replace(/_/g, ' ')
            .replace(/\b\w/g, char => char.toUpperCase());

        // Badge color logic
        let badgeClass = 'bg-secondary'; // default gray

        if (status.toLowerCase().includes('verified')) {
            badgeClass = 'bg-success'; // green
        } else if (status.toLowerCase().includes('rejected')) {
            badgeClass = 'bg-danger'; // red
        } else if (status.toLowerCase().includes('pending')) {
            badgeClass = 'bg-warning text-dark'; // yellow
        }

        return `<span class="badge ${badgeClass}">${formatted}</span>`;
    }
</script>