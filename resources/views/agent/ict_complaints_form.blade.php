@include('admin.include.main_header')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<div id="main-wrapper">
    @include('admin.include.header')
    @include('admin.include.navbar')
    @include('admin.include.sidebar')
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f1f4f6;
        }

        .form-section {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 40px;
        }

        .section-title {
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 25px;
            border-left: 5px solid #198754;
            padding-left: 15px;
            color: #333;
        }

        .form-group label {
            font-weight: 500;
            color: #333;
        }

        .crop-image {
            width: 100%;
            max-width: 150px;
            height: auto;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .badge-section span {
            margin-right: 8px;
            font-size: 0.8rem;
        }

        .card {
            transition: all 0.3s ease;
            border-radius: 12px;
        }

        .card:hover {
            cursor: pointer;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .card-body i {
            display: inline-block;
            margin-bottom: 10px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #444;
        }

        .modal-header {
            background-color: #198754;
            color: white;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .disease-category {
            display: flex;
            align-items: flex-start;
            padding: 15px;
            border: 1px solid #e2e2e2;
            border-radius: 10px;
            background: #fdfdfd;
        }

        .disease-category:not(:last-child) {
            margin-bottom: 20px;
        }

        .disease-category img {
            width: 90px;
            border-radius: 8px;
            margin-right: 20px;
            border: 1px solid #ddd;
        }

        .disease-category-content h6 {
            font-weight: 600;
            font-size: 1.1rem;
            color: #198754;
            margin-bottom: 10px;
        }

        .disease-subtypes .badge {
            margin: 4px 6px 0 0;
            font-size: 0.8rem;
            padding: 6px 12px;
            font-weight: 500;
        }

        .modal-body img {
            max-width: 100px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .modal-body ul li {
            margin-bottom: 8px;
        }

        .badge-pill {
            cursor: pointer;
        }

        .modal-body ul {
            padding-left: 20px;
        }

        .modal-body li {
            margin-bottom: 8px;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-container">
                        <div class="container m-0 p-0">
                            @if (session()->has('success'))
                            <div class="alert alert-success">
                                <strong>Success!</strong> {{ session('success') }}.
                            </div>
                            @endif
                            <div class="form-section">
                                <div class="section-title">Complainant Information</div>

                                <form action="{{ route('extension.complaints.store') }}" method="POST">
                                    @csrf
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Complainant's Name</label>
                                            <input type="text" class="form-control" name="complainant_name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Contact Information</label>
                                            <input type="number" class="form-control" name="contact_info" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>District</label>
                                            <select class="form-control" name="district" id="districtSelect" required>
                                                <option value="">Select District</option>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Tehsil</label>
                                            <select class="form-control" name="tehsil" id="tehsilSelect" required>
                                                <option value="">Select Tehsil</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Village</label>
                                            <input type="text" class="form-control" name="village" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Complaint Type</label>
                                            <select class="form-control" name="complaint_type" required>
                                                <option value="">Select one</option>
                                                <option value="crop">Crop-related issue</option>
                                                <option value="irrigation">Irrigation or water management issue</option>
                                                <option value="pest">Pest-related issue</option>
                                                <option value="weed">Weed-related issue</option>
                                                <option value="other">Other (please specify)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Description of Complaint</label>
                                        <textarea class="form-control" rows="3" name="description"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Additional Comments or Suggestions</label>
                                        <textarea class="form-control" rows="3" name="comments"></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Name of Officer Receiving Complaint</label>
                                        <input type="text" class="form-control" name="officer_name" value="{{ Auth::user()->name }}">
                                    </div>
                                    <button type="submit" class="btn btn-success">Submit Complaint</button>
                                </form>

                            </div>
                            <!-- Section 1: Crop Details -->
                            <div class="form-section">
                                <div class="section-title">Crop Category & Details</div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="crop-category">Crop Category *</label>
                                        <select class="form-control" id="crop-category">
                                            <option value="">Select Category</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="crop">Crop *</label>
                                        <select class="form-control" id="crop">
                                            <option value="">Select Crop</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row align-items-center mt-4" id="crop-details-box" style="display: none;">
                                    <div class="col-md-3">
                                        <img id="crop-image" src="https://via.placeholder.com/150" class="crop-image img-fluid" alt="Crop Image">
                                    </div>
                                    <div class="col-md-9">
                                        <h5 id="crop-name">Crop Name</h5>
                                        <p id="crop-description">Crop description will appear here...</p>

                                        <!-- Badges will be generated dynamically if needed -->
                                        <div class="badge-section" id="badge-section">
                                            <!-- Optional badges -->
                                        </div>

                                        <!-- Crop Type Details Table -->
                                        <div class="mt-3">
                                            <table class="table table-bordered table-sm">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Type</th>
                                                        <th>Detail</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="crop-type-details-body"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Section 2: Management Section -->
                            <div class="form-section">
                                <div class="section-title">Crop Management</div>
                                <div class="row">
                                    <!-- Plant Nutrition Card -->
                                    <div class="col-md-4 mb-3">
                                        <div class="card shadow-sm border-0 text-center h-100" data-toggle="modal" data-target="#plantNutritionModal" style="cursor: pointer;">
                                            <div class="card-body">
                                                <div class="mb-2 text-success" style="font-size: 2rem;">
                                                    <i class="fas fa-seedling"></i>
                                                </div>
                                                <h5 class="card-title mb-1">Plant Nutrition</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Crop Management Card -->
                                    <div class="col-md-4 mb-3">
                                        <div class="card shadow-sm border-0 text-center h-100" data-toggle="modal" data-target="#cropManagementModal" style="cursor: pointer;">
                                            <div class="card-body">
                                                <div class="mb-2 text-primary" style="font-size: 2rem;">
                                                    <i class="fas fa-tractor"></i>
                                                </div>
                                                <h5 class="card-title mb-1">Crop Management</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Other Management Card -->
                                    <div class="col-md-4 mb-3">
                                        <div class="card shadow-sm border-0 text-center h-100" data-toggle="modal" data-target="#otherManagementModal" style="cursor: pointer;">
                                            <div class="card-body">
                                                <div class="mb-2 text-warning" style="font-size: 2rem;">
                                                    <i class="fas fa-tools"></i>
                                                </div>
                                                <h5 class="card-title mb-1">Other Management</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Section 3: Disease Section -->
                            <!-- <div class="container py-5">
                                <div class="form-section">
                                    <div class="section-title">Pests, Weeds, Diseases and Disorders</div>
                                    <div class="disease-category mb-4">
                                        <img src="https://via.placeholder.com/100" alt="Sucking Pests">
                                        <div class="disease-category-content">
                                            <h6>Sucking Pests</h6>
                                            <div class="disease-subtypes">
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#whiteFlyModal">White
                                                    Fly</span>
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#thripsModal">Thrips</span>
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#jassidModal">Jassid</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="disease-category mb-4">
                                        <img src="https://via.placeholder.com/100" alt="Sucking Pests">
                                        <div class="disease-category-content">
                                            <h6>Sucking Pests</h6>
                                            <div class="disease-subtypes">
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#whiteFlyModal">White
                                                    Fly</span>
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#thripsModal">Thrips</span>
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#jassidModal">Jassid</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="disease-category mb-4">
                                        <img src="https://via.placeholder.com/100" alt="Sucking Pests">
                                        <div class="disease-category-content">
                                            <h6>Sucking Pests</h6>
                                            <div class="disease-subtypes">
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#whiteFlyModal">White
                                                    Fly</span>
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#thripsModal">Thrips</span>
                                                <span class="badge badge-pill badge-info" data-toggle="modal" data-target="#jassidModal">Jassid</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="whiteFlyModal" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">White Fly</h5>
                                            </div>
                                            <div class="modal-body">
                                                <img src="https://via.placeholder.com/100" class="mb-3" alt="White Fly">
                                                <p><strong>Disease Type:</strong> Sucking Pests</p>
                                                <ul>
                                                    <li><strong>Pirate:</strong> 100ml / 100L water</li>
                                                    <li><strong>Imidacloprid 70% WG:</strong> As per label</li>
                                                    <li><strong>Admiral:</strong> As per label</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="thripsModal" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Thrips</h5>
                                            </div>
                                            <div class="modal-body">
                                                <img src="https://via.placeholder.com/100" class="mb-3" alt="Thrips">
                                                <p><strong>Disease Type:</strong> Sucking Pests</p>
                                                <ul>
                                                    <li><strong>Suggested Treatment:</strong> As per field instructions</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="jassidModal" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Jassid</h5>
                                            </div>
                                            <div class="modal-body">
                                                <img src="https://via.placeholder.com/100" class="mb-3" alt="Jassid">
                                                <p><strong>Disease Type:</strong> Sucking Pests</p>
                                                <ul>
                                                    <li><strong>Treatment:</strong> Follow label-specific insecticides or local extension guidance.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                            <div id="diseaseContainer" class="container py-5"></div>
                            <div id="modalsContainer"></div>




                            <!-- Modals -->
                            <div class="modal fade" id="plantNutritionModal" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Plant Nutrition</h5>
                                        </div>
                                        <div class="modal-body">
                                            <div id="plant-nutrition-content">Loading...</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="cropManagementModal" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Crop Management</h5>
                                        </div>
                                        <div class="modal-body">
                                            <div id="crop-management-content">Loading...</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="otherManagementModal" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Other Management</h5>
                                        </div>
                                        <div class="modal-body">
                                            <div id="other-management-content">Loading...</div>
                                        </div>
                                    </div>
                                </div>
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categoryDropdown = document.getElementById('crop-category');
        const cropDropdown = document.getElementById('crop');
        const cropDetailsBox = document.getElementById('crop-details-box');
        const cropName = document.getElementById('crop-name');
        const cropImage = document.getElementById('crop-image');
        const cropDescription = document.getElementById('crop-description');
        const badgeSection = document.getElementById('badge-section');
        const tableBody = document.getElementById('crop-type-details-body');

        let allCrops = [];

        // Step 1: Fetch Categories
        fetch("https://cms.ictagriculture.gos.pk/api/crops-categories")
            .then(res => res.json())
            .then(result => {
                if (result.status === 'success') {
                    result.data.forEach(category => {
                        const opt = document.createElement('option');
                        opt.value = category.id;
                        opt.textContent = category.name;
                        categoryDropdown.appendChild(opt);
                    });
                }
            });

        // Step 2: Fetch Crops
        fetch("https://cms.ictagriculture.gos.pk/api/crops")
            .then(res => res.json())
            .then(result => {
                if (result.status === 'success') {
                    allCrops = result.data;
                }
            });

        // Step 3: Filter crops on category change
        categoryDropdown.addEventListener('change', function() {
            const selectedCategoryId = this.value;
            cropDropdown.innerHTML = '<option value="">Select Crop</option>';
            cropDetailsBox.style.display = 'none';

            if (!selectedCategoryId) return;

            const filteredCrops = allCrops.filter(c => c.category_id == selectedCategoryId);
            filteredCrops.forEach(crop => {
                const opt = document.createElement('option');
                opt.value = crop.id;
                opt.textContent = crop.crop_name;
                cropDropdown.appendChild(opt);
            });
        });

        // Step 4: Show crop details on selection
        cropDropdown.addEventListener('change', function() {
            const selectedCropId = this.value;
            const selectedCrop = allCrops.find(c => c.id == selectedCropId);

            if (selectedCrop) {
                cropName.textContent = selectedCrop.crop_name;
                cropImage.src = "https://cms.ictagriculture.gos.pk/public/crops/" + selectedCrop.crop_image;
                cropDescription.textContent = selectedCrop.crop_details;
                cropDetailsBox.style.display = 'flex';

                // Clear previous badges and table
                badgeSection.innerHTML = '';
                tableBody.innerHTML = '';

                try {
                    const detailsArray = JSON.parse(selectedCrop.details_type_json);

                    detailsArray.forEach(detail => {
                        // Add badge
                        const badge = document.createElement('span');
                        // badge.className = 'badge badge-primary mr-1 mb-1';
                        // badge.textContent = detail.name;
                        // badgeSection.appendChild(badge);

                        // Add to table
                        const tr = document.createElement('tr');
                        const td1 = document.createElement('td');
                        td1.textContent = detail.type.replace(/\\\//g, '/');
                        const td2 = document.createElement('td');
                        td2.textContent = detail.name;
                        tr.appendChild(td1);
                        tr.appendChild(td2);
                        tableBody.appendChild(tr);
                    });

                } catch (e) {
                    console.error("Invalid JSON in details_type_json:", e);
                }

            } else {
                cropDetailsBox.style.display = 'none';
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const cropDropdown = document.getElementById('crop');
        let cropManagementData = [];

        // ✅ Fetch all crop management data once
        fetch("https://cms.ictagriculture.gos.pk/api/crop-management")
            .then(res => res.json())
            .then(result => {
                if (result.status === 'success') {
                    cropManagementData = result.data;
                }
            });

        // ✅ Bind on crop change
        cropDropdown.addEventListener('change', function() {
            const cropId = this.value;

            if (!cropId || cropManagementData.length === 0) return;

            // Clear all modal contents
            document.getElementById('plant-nutrition-content').innerHTML = '';
            document.getElementById('crop-management-content').innerHTML = '';
            document.getElementById('other-management-content').innerHTML = '';

            // Filter by crop ID
            const matchedEntries = cropManagementData.filter(entry => entry.crop_id == cropId);

            matchedEntries.forEach(entry => {
                const targetDivId = {
                    'plantNutrition': 'plant-nutrition-content',
                    'cropManagement': 'crop-management-content',
                    'othersManagement': 'other-management-content'
                } [entry.management_type];

                if (targetDivId && document.getElementById(targetDivId)) {
                    document.getElementById(targetDivId).innerHTML += entry.management_details;
                }
            });
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const cropDropdown = document.getElementById("crop");
        const categoryDropdown = document.getElementById("crop-category");
        const diseaseContainer = document.getElementById("diseaseContainer");
        const modalsContainer = document.getElementById("modalsContainer");

        let diseaseTypesData = [];
        let diseaseSubTypesData = [];

        // Step 1: Fetch both datasets only once
        Promise.all([
            fetch("https://cms.ictagriculture.gos.pk/api/crop-disease-types").then(res => res.json()),
            fetch("https://cms.ictagriculture.gos.pk/api/crop-disease-sub-types").then(res => res.json())
        ]).then(([diseaseTypeRes, subTypeRes]) => {
            if (diseaseTypeRes.status === "success") {
                diseaseTypesData = diseaseTypeRes.data;
            }
            if (subTypeRes.status === "success") {
                diseaseSubTypesData = subTypeRes.data;
            }
        });

        // Step 2: On crop change, render all related disease types
        cropDropdown.addEventListener('change', function() {
            const cropId = this.value;
            const categoryId = categoryDropdown.value;

            diseaseContainer.innerHTML = '';
            modalsContainer.innerHTML = '';

            if (!cropId || !categoryId) return;

            // ✅ Filter all disease types for this crop and category
            const filteredDiseaseTypes = diseaseTypesData.filter(type =>
                type.crop_id == cropId && type.category_id == categoryId
            );

            filteredDiseaseTypes.forEach(type => {
                // ✅ Get related subtypes for this disease type
                const relatedSubtypes = diseaseSubTypesData.filter(sub =>
                    sub.disease_type_id == type.id &&
                    sub.crop_id == cropId &&
                    sub.category_id == categoryId
                );

                // ✅ Build disease block
                const diseaseBlock = document.createElement("div");
                diseaseBlock.classList.add("disease-category", "mb-4");

                const imgPath = `https://cms.ictagriculture.gos.pk/public/disease/${type.image}`;
                diseaseBlock.innerHTML = `
                    <img src="${imgPath}" alt="${type.type_name}" style="width:100px;height:auto;">
                    <div class="disease-category-content">
                        <h6>${type.type_name}</h6>
                        <div class="disease-subtypes">
                            ${relatedSubtypes.map(sub =>
                                `<span class="badge badge-pill badge-info mx-1" data-toggle="modal" data-target="#subtypeModal${sub.id}">${sub.name}</span>`
                            ).join('')}
                        </div>
                    </div>
                `;

                diseaseContainer.appendChild(diseaseBlock);

                // ✅ Create modals for each sub-type
                relatedSubtypes.forEach(sub => {
                    const subImage = `https://cms.ictagriculture.gos.pk/public/disease_subtypes/${sub.image}`;
                    const controlHTML = sub.control ? sub.control : "<p><em>No control instructions available.</em></p>";

                    const modalHTML = `
                        <div class="modal fade" id="subtypeModal${sub.id}" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">${sub.name}</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="${subImage}" class="mb-3" style="width:100px;" alt="${sub.name}">
                                        <p><strong>Disease Type:</strong> ${type.type_name}</p>
                                        <div>${controlHTML}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    modalsContainer.insertAdjacentHTML("beforeend", modalHTML);
                });
            });
        });
    });

    $(document).ready(function() {

        // Fetch districts on page load
        $.get('https://cms.benazirharicard.gos.pk/api/get-districts', function(response) {
            let options = `<option value="">Select District</option>`;
            response.districts.forEach(d => {
                options += `<option value="${d.district}">${d.district}</option>`;
            });
            $('#districtSelect').html(options);
        });

        // When a district is selected
        $('#districtSelect').on('change', function() {
            const selectedDistrict = $(this).val().trim().toLowerCase(); // Fix: trim + lowercase

            if (selectedDistrict) {
                $.get('https://cms.benazirharicard.gos.pk/api/get-tehsil', function(response) {
                    let options = `<option value="">Select Tehsil</option>`;

                    response.tehsils
                        .filter(t => t.district && t.district.trim().toLowerCase() === selectedDistrict) // Fix applied here
                        .forEach(t => {
                            options += `<option value="${t.tehsil}">${t.tehsil}</option>`;
                        });

                    $('#tehsilSelect').html(options);
                });
            } else {
                $('#tehsilSelect').html(`<option value="">Select Tehsil</option>`);
            }
        });


    });
</script>