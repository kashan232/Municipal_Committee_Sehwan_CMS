<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Management System - Municipal Committee Sehwan</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #044b25;
            --primary-light: #0d7a40;
            --accent: #dca725;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--primary);
            background-image: 
                radial-gradient(at 0% 0%, #0d7a40 0px, transparent 50%),
                radial-gradient(at 100% 100%, #153b24 0px, transparent 50%),
                radial-gradient(at 100% 0%, #dca72540 0px, transparent 50%);
            background-attachment: fixed;
            color: var(--white);
            height: 100vh; /* Fixed height strictly to viewport */
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; /* NO scrolling */
            position: relative;
        }

        /* Floating Orbs for Premium feel */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            animation: float 12s infinite alternate ease-in-out;
        }

        .orb-1 {
            width: 400px;
            height: 400px;
            background: rgba(220, 167, 37, 0.4);
            top: -100px;
            left: -100px;
        }

        .orb-2 {
            width: 500px;
            height: 500px;
            background: rgba(13, 122, 64, 0.6);
            bottom: -200px;
            right: -100px;
            animation-delay: -5s;
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, -50px) scale(1.1); }
        }

        /* Main Container */
        .glass-container {
            position: relative;
            z-index: 10;
            width: 90%;
            max-width: 550px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem 2rem; /* Reduced padding */
            text-align: center;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3), inset 0 0 0 1px rgba(255,255,255,0.1);
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Logo Area */
        .logo-wrapper {
            position: relative;
            width: 120px; /* Scaled down */
            height: 120px; /* Scaled down */
            margin: 0 auto 1.5rem; /* Reduced margin */
        }

        .logo-wrapper::before {
            content: '';
            position: absolute;
            top: -5%;
            left: -5%;
            right: -5%;
            bottom: -5%;
            background: conic-gradient(from 0deg, transparent, var(--accent), transparent 30%);
            border-radius: 50%;
            animation: spin 4s linear infinite;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .logo-inner {
            position: absolute;
            top: 2px;
            left: 2px;
            right: 2px;
            bottom: 2px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .main-logo {
            width: 90%;
            height: 90%;
            object-fit: contain;
            border-radius: 50%;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .glass-container:hover .main-logo {
            transform: scale(1.08);
        }

        /* Typography */
        .welcome-text {
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--accent);
            margin-bottom: 0.3rem;
        }

        h1 {
            font-size: 2.1rem; /* Scaled down */
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 0.3rem;
            text-shadow: 0 4px 15px rgba(0,0,0,0.2);
            background: linear-gradient(to right, #fff, #e0e0e0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            font-size: 1rem; /* Scaled down */
            font-weight: 300;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem; /* Reduced margin */
            letter-spacing: 0.5px;
        }

        /* Button */
        .login-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--accent) 0%, #b8860b 100%);
            color: var(--white);
            padding: 12px 35px; /* Scaled down padding */
            border-radius: 50px;
            font-size: 1.1rem; /* Scaled down */
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(220, 167, 37, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 35px rgba(220, 167, 37, 0.6);
            background: linear-gradient(135deg, #e5b93d 0%, #c4920c 100%);
        }

        .login-btn svg {
            width: 20px;
            height: 20px;
            transition: transform 0.3s ease;
        }

        .login-btn:hover svg {
            transform: translateX(4px);
        }

        /* Footer */
        .footer {
            margin-top: 1.5rem; /* Reduced margin */
            font-size: 0.75rem; /* Scaled down */
            color: rgba(255, 255, 255, 0.5);
        }

        @media (max-width: 768px) {
            h1 { font-size: 1.8rem; }
            .glass-container { padding: 2rem 1.2rem; }
            .logo-wrapper { width: 100px; height: 100px; }
        }
    </style>
</head>
<body>

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="glass-container">
        <div class="logo-wrapper">
            <div class="logo-inner">
                <img src="{{ asset('logo.jpeg') }}" alt="Municipal Committee Sehwan" class="main-logo">
            </div>
        </div>

        <div class="welcome-text">Welcome To</div>
        <h1>Municipal Committee<br>Sehwan Sharif</h1>
        <div class="subtitle">Complaint Management System</div>

        <a href="{{ route('home') }}" class="login-btn">
            System Login
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
            </svg>
        </a>

        <div class="footer">
            &copy; {{ date('Y') }} Municipal Committee Sehwan. All Rights Reserved.
        </div>
    </div>

</body>
</html>
