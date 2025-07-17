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
                                <input type="text" id="cnicInput" name="cnic" class="form-control" placeholder="e.g. 41504-8208750-9">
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
                                            <textarea class="form-control" id="note" name="note" rows="4" placeholder="Enter any note..."></textarea>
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

<script>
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
                                if (user.usertype === "Field_Officer") fieldOfficer = user.name;
                                if (user.usertype === "Agri_Officer") agriOfficer = user.name;
                                if (user.usertype === "Land_Revenue_Officer") lro = user.name;
                            });
                        }

                        hiddenInputsHTML += `
                            <input type="hidden" name="farmers[${index}][name]" value="${farmer.name || ''}">
                            <input type="hidden" name="farmers[${index}][district]" value="${farmer.district || ''}">
                            <input type="hidden" name="farmers[${index}][tappa]" value="${farmer.tappa || ''}">
                            <input type="hidden" name="farmers[${index}][verify_status]" value="${farmer.verification_status}">
                            <input type="hidden" name="farmers[${index}][reject_reason]" value="${farmer.declined_reason}">
                            <input type="hidden" name="farmers[${index}][field_officer]" value="${fieldOfficer}">
                            <input type="hidden" name="farmers[${index}][agri_officer]" value="${agriOfficer}">
                            <input type="hidden" name="farmers[${index}][lro]" value="${lro}">
                        `;
                    });
                    // Inject all hidden fields into the form
                    document.getElementById("hiddenInputs").innerHTML = hiddenInputsHTML;
                    // ✅ Show farmer data in card view
                    let allFarmersHTML = "";

                    data.farmers.forEach((farmer, index) => {
                        allFarmersHTML += `
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header text-white fw-bold" style="background: #198754;">
                                Form #${index + 1}
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0">
                                        <tbody>`;

                        const fields = {
                            "Name": farmer.name,
                            "Father Name": farmer.father_name,
                            "Surname": farmer.surname,
                            "CNIC": farmer.cnic,
                            "Mobile": farmer.mobile,
                            "District": farmer.district,
                            "Tehsil": farmer.tehsil,
                            "UC": farmer.uc,
                            "Tappa": farmer.tappa,
                            "Dah": farmer.dah,
                            "Village": farmer.village,
                            "Survey No": farmer.survey_no,
                            "Verify Status": formatStatus(farmer.verification_status),
                            "Reject Reason": farmer.declined_reason
                        };

                        // extract users
                        let fieldOfficer = "N/A";
                        let agriOfficer = "N/A";
                        let lro = "N/A";

                        if (Array.isArray(farmer.users)) {
                            farmer.users.forEach(user => {
                                if (user.usertype === "Field_Officer") fieldOfficer = user.name;
                                if (user.usertype === "Agri_Officer") agriOfficer = user.name;
                                if (user.usertype === "Land_Revenue_Officer") lro = user.name;
                            });
                        }

                        // inject these into fields for display
                        fields["Field Officer (FA)"] = fieldOfficer;
                        fields["Agri Officer (AO)"] = agriOfficer;
                        fields["Land Revenue Officer (LRO)"] = lro;


                        let fieldEntries = Object.entries(fields);
                        for (let i = 0; i < fieldEntries.length; i += 3) {
                            allFarmersHTML += `<tr>`;

                            for (let j = i; j < i + 3; j++) {
                                if (fieldEntries[j]) {
                                    const [label, value] = fieldEntries[j];
                                    allFarmersHTML += `
                                                            <th>${label}</th>
                                                            <td>${value || 'N/A'}</td>`;
                                } else {
                                    allFarmersHTML += `<th></th><td></td>`;
                                }
                            }

                            allFarmersHTML += `</tr>`;
                        }

                        allFarmersHTML += `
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
        if (!status) return 'N/A';

        // Format the status string (e.g. rejected_by_ao → Rejected by AO)
        let formatted = status.replace(/_/g, ' ')
            .replace(/\b\w/g, char => char.toUpperCase());

        // Set badge color based on status
        let badgeClass = 'bg-secondary';
        if (status.includes('approved')) badgeClass = 'bg-success';
        else if (status.includes('rejected')) badgeClass = 'bg-danger';
        else if (status.includes('pending') || status.includes('requested')) badgeClass = 'bg-warning text-white';

        return `<span class="badge text-white" style="background-color: #f34236 !important;">${formatted}</span>`;
    }
</script>