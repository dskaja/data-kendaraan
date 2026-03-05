<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Vehicle Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #6b1835 0%, #8b2347 50%, #4a1125 100%);
            position: relative;
            overflow: hidden;
        }

        .road-line {
            position: absolute;
            width: 4px;
            height: 60px;
            background: rgba(255, 255, 255, 0.15);
            left: 15%;
            animation: roadMove 3s linear infinite;
        }

        .road-line:nth-child(2) {
            left: 30%;
            animation-delay: 0.5s;
        }

        .road-line:nth-child(3) {
            left: 70%;
            animation-delay: 1s;
        }

        .road-line:nth-child(4) {
            left: 85%;
            animation-delay: 1.5s;
        }

        @keyframes roadMove {
            0% {
                top: -60px;
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                top: 100%;
                opacity: 0;
            }
        }

        .car-icon-bg {
            position: absolute;
            font-size: 80px;
            color: rgba(255, 255, 255, 0.05);
            animation: carFloat 25s ease-in-out infinite;
        }

        .car-icon-bg:nth-child(5) {
            top: 20%;
            left: 10%;
        }

        .car-icon-bg:nth-child(6) {
            bottom: 15%;
            right: 8%;
            animation-delay: 5s;
        }

        @keyframes carFloat {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.05;
            }
            50% {
                transform: translateY(-30px) rotate(2deg);
                opacity: 0.08;
            }
        }

        .container {
            display: flex;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            overflow: hidden;
            max-width: 900px;
            width: 90%;
            min-height: 500px;
            position: relative;
            z-index: 1;
        }

        .left-section {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(139, 35, 71, 0.3);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .gear-decoration {
            position: absolute;
            font-size: 180px;
            color: rgba(255, 255, 255, 0.04);
            bottom: -40px;
            right: -40px;
            animation: rotateGear 30s linear infinite;
        }

        @keyframes rotateGear {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .logo {
            font-size: 2.5rem;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .logo i {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px;
            border-radius: 10px;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .left-section h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            line-height: 1.2;
            position: relative;
            z-index: 1;
        }

        .left-section p {
            font-size: 1rem;
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        .feature-tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .feature-tag {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .feature-tag i {
            font-size: 0.9rem;
        }

        .right-section {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(255, 255, 255, 0.95);
        }

        .login-form h2 {
            color: #6b1835;
            font-size: 2rem;
            margin-bottom: 10px;
            text-align: center;
        }

        .login-subtitle {
            color: #8b2347;
            font-size: 0.95rem;
            text-align: center;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #4a1125;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .input-wrapper {
            position: relative;
            display: block;
        }

        .input-icon-left {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b2347;
            opacity: 0.5;
            pointer-events: none;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #8b2347;
            opacity: 0.6;
            transition: all 0.3s ease;
            z-index: 100;
            font-size: 1.2rem;
            padding: 5px;
        }

        .toggle-password:hover {
            opacity: 1;
            color: #6b1835;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid rgba(107, 24, 53, 0.2);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-group input.with-toggle {
            padding-right: 50px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #8b2347;
            background: white;
            box-shadow: 0 0 0 3px rgba(139, 35, 71, 0.1);
        }

        .error-message {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-message i {
            font-size: 1.2rem;
        }

        .input-error {
            border-color: #c33 !important;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #ff6b9d 0%, #c94266 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 107, 157, 0.4);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .left-section,
            .right-section {
                padding: 40px 30px;
            }

            .left-section h1 {
                font-size: 2rem;
            }

            .road-line {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="road-line"></div>
    <div class="road-line"></div>
    <div class="road-line"></div>
    <div class="road-line"></div>

    <i class="fas fa-car car-icon-bg"></i>
    <i class="fas fa-truck car-icon-bg"></i>

    <div class="container">
        <div class="left-section">
            <i class="fas fa-cog gear-decoration"></i>

            <div class="logo">
                <i class="fas fa-car"></i>
                <span>VMS</span>
            </div>
            <h1>Welcome!</h1>
            <p>Sistem Pengelolaan Data Kendaraan - Solusi manajemen armada yang efisien dan terintegrasi.</p>
            
            <div class="feature-tags">
                <div class="feature-tag">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </div>
                <div class="feature-tag">
                    <i class="fas fa-chart-line"></i>
                    <span>Monitoring</span>
                </div>
                <div class="feature-tag">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </div>
            </div>
        </div>

        <div class="right-section">
            <form class="login-form" action="{{ route('login.post') }}" method="POST">
                @csrf
                <h2>Sign in</h2>
                <p class="login-subtitle">Masuk ke Vehicle Management System</p>
                
                @if ($errors->any())
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="form-group">
                    <label for="username">User Name</label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            placeholder="Masukkan username" 
                            value="{{ old('username') }}"
                            class="{{ $errors->has('username') ? 'input-error' : '' }}"
                            required
                            autocomplete="username"
                        >
                        <i class="fas fa-user input-icon-left"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="••••••••"
                            class="with-toggle {{ $errors->has('password') ? 'input-error' : '' }}" 
                            required
                            autocomplete="current-password"
                        >
                        <i class="fas fa-lock input-icon-left"></i>
                        <i class="fas fa-eye toggle-password" id="togglePassword" title="Show password"></i>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Submit</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                    
                    this.setAttribute('title', type === 'password' ? 'Show password' : 'Hide password');
                });
            }
        });
    </script>
</body>
</html>