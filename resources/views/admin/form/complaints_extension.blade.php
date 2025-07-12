<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
            margin: 50px auto;
            max-width: 800px;
        }
        .form-title {
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-align: center;
        }
        .form-group label {
            font-weight: 500;
        }
        .btn-primary {
            background-color: #4ba064;
            border-color: #4ba064;
        }
        .btn-primary:hover {
            background-color: #3e8c55;
            border-color: #3e8c55;
        }
    </style>
    <title>Extension Complaint Form</title>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Extension Complaint Form</h2>
            <form>
                <div class="form-group">
                    <label for="complainant-name">Complainant's Name *</label>
                    <input type="text" class="form-control" id="complainant-name" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label for="contact-info">Contact Information *</label>
                    <input type="text" class="form-control" id="contact-info" placeholder="Enter contact information" required>
                </div>
                <div class="form-group">
                    <label for="location">Location (District, Tehsil, Village) *</label>
                    <input type="text" class="form-control" id="location" placeholder="Enter location details" required>
                </div>
                <div class="form-group">
                    <label for="complaint-type">Complaint Type *</label>
                    <select class="form-control" id="complaint-type" required>
                        <option value="">Select one</option>
                        <option value="crop">Crop-related issue</option>
                        <option value="irrigation">Irrigation or water management issue</option>
                        <option value="pest">Pest-related issue</option>
                        <option value="weed">Weed-related issue</option>
                        <option value="other">Other (please specify)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="description">Description of Complaint *</label>
                    <textarea class="form-control" id="description" rows="4" placeholder="Describe the complaint in detail" required></textarea>
                </div>
                <div class="form-group">
                    <label for="additional-comments">Any additional comments or suggestions</label>
                    <textarea class="form-control" id="additional-comments" rows="2" placeholder="Provide additional information"></textarea>
                </div>
                <div class="form-group">
                    <label for="officer-name">Name of Officer Receiving Complaint</label>
                    <input type="text" class="form-control" id="officer-name" placeholder="Enter officer's name">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Submit Complaint</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
