<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard </title>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
    <!-- <link rel="stylesheet" href="{{ asset('admin/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}"> -->
	<link href="{{ asset('admin/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/css/skin.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Global Professional Styling for Forms & Cards */
    :root {
        --primary: #044b25;
        --accent: #dca725;
    }
    
    .card {
        border: none !important;
        border-radius: 20px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        background: #ffffff;
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }
    
    .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid rgba(0,0,0,0.05) !important;
        padding: 25px 30px !important;
    }
    
    .card-title {
        font-weight: 700 !important;
        color: var(--primary) !important;
        font-size: 1.25rem;
        margin: 0;
    }
    
    .card-body {
        padding: 30px !important;
    }

    .form-control, select.form-control {
        border-radius: 12px !important;
        border: 1px solid #e0e5ec !important;
        padding: 16px 22px !important; /* increased padding */
        background-color: #f8f9fa !important;
        font-size: 1rem;
        color: #333;
        transition: all 0.3s ease;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.01) !important;
        height: auto !important; /* fix select height issues */
    }

    .form-control:focus, select.form-control:focus {
        background-color: #fff !important;
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 4px rgba(220, 167, 37, 0.15) !important;
        outline: none;
    }

    .form-section-card {
        background: #fff;
        border: 1px solid #edf2f9;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        position: relative;
    }
    
    .form-section-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #044b25;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-section-title i {
        background: rgba(4, 75, 37, 0.1);
        color: #044b25;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 1.2rem;
    }

    .input-icon-wrapper {
        position: relative;
    }

    .input-icon-wrapper i {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 1.2rem;
    }

    .input-icon-wrapper .form-control, 
    .input-icon-wrapper .form-select {
        padding-left: 45px !important;
    }

    .header-banner {
        background: linear-gradient(135deg, #044b25 0%, #0d7a40 100%);
        border-radius: 20px;
        padding: 30px;
        color: white;
        text-align: center;
        margin-bottom: -40px;
        padding-bottom: 70px;
        box-shadow: 0 10px 30px rgba(4, 75, 37, 0.2);
    }

    .form-container-card {
        background: transparent;
        box-shadow: none !important;
    }

    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, #0d7a40 100%) !important;
        border: none !important;
        border-radius: 12px !important;
        padding: 12px 25px !important;
        font-weight: 600 !important;
        letter-spacing: 0.5px;
        box-shadow: 0 5px 15px rgba(4, 75, 37, 0.2) !important;
        transition: all 0.3s ease !important;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(4, 75, 37, 0.3) !important;
    }

    /* Custom Checkbox/Radio */
    .form-check-input:checked {
        background-color: var(--primary) !important;
        border-color: var(--primary) !important;
    }
</style>
</head>
<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->
