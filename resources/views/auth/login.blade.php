<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Municipal Committee Sehwan</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        :root {
            --primary: #044b25;
            --accent: #dca725;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.2);
            --input-bg: rgba(255, 255, 255, 0.1);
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
            height: 100vh;
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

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

        .login-card {
            position: relative;
            z-index: 10;
            width: 90%;
            max-width: 450px;
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3), inset 0 0 0 1px rgba(255,255,255,0.1);
            animation: fadeIn 0.8s ease-out;
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-container {
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .logo-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: contain;
            background: white;
            padding: 2px;
            border: 2px solid var(--accent);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .subtitle {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 2rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.6);
            font-size: 1.1rem;
            transition: color 0.3s ease;
            z-index: 2;
        }

        .input-field {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid rgba(255,255,255,0.15);
            padding: 14px 15px 14px 45px;
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .input-field::placeholder {
            color: rgba(255,255,255,0.5);
        }

        .input-field:focus {
            border-color: var(--accent);
            background: rgba(255,255,255,0.15);
            box-shadow: 0 0 0 4px rgba(220, 167, 37, 0.1);
        }

        /* Use + or ~ depending on DOM structure to color the icon */
        .input-field:focus ~ i, .input-field:valid ~ i {
            color: var(--accent);
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--accent) 0%, #b8860b 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 20px rgba(220, 167, 37, 0.3);
            margin-top: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(220, 167, 37, 0.5);
            background: linear-gradient(135deg, #e5b93d 0%, #c4920c 100%);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ffb3b8;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            text-align: left;
        }

        .alert-danger p {
            margin: 2px 0;
        }

        .back-link {
            display: inline-block;
            margin-top: 1.5rem;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: var(--accent);
        }

        @media (max-width: 480px) {
            .login-card { padding: 2.5rem 1.5rem; }
            .title { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="login-card">
        <div class="logo-container">
            <img src="{{ asset('logo.jpeg') }}" alt="Logo" class="logo-img">
        </div>
        
        <h1 class="title">Welcome Back</h1>
        <p class="subtitle">Secure Login to CMS Portal</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            @if ($errors->any())
            <div class="alert-danger">
                @foreach ($errors->all() as $error)
                <p><i class="fas fa-exclamation-circle"></i> {{ $error }}</p>
                @endforeach
            </div>
            @endif

            <div class="input-group">
                <input id="email" type="email" class="input-field" name="email" value="{{ old('email') }}" placeholder="Email Address" required autofocus>
                <i class="fas fa-envelope"></i>
            </div>
            
            <div class="input-group">
                <input id="password" type="password" class="input-field" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>

            <button type="submit" class="submit-btn">
                Log In
            </button>
        </form>

        <a href="{{ url('/') }}" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>

</body>
</html>
