<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DocArchive - Login</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Brand & Logo -->
            <div class="brand-section">
                <img src="{{ asset('img/logo_ewi.png') }}" alt="Ewindo Logo" class="brand-logo">
                <h1 class="brand-title">DocArchive</h1>
                <p class="brand-subtitle">Digital Document Management Solution</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                @if($errors->any())
                    <div class="alert-error">
                        <i data-lucide="alert-circle" class="alert-icon"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <i data-lucide="mail" class="input-icon"></i>
                        <input type="email" id="email" name="email" class="form-input" placeholder="e.g. pic@ewindo.com" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i data-lucide="lock" class="input-icon"></i>
                        <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="form-actions">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember" class="checkbox">
                        <label for="remember" class="remember-label">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="submit-btn">
                    <span>Sign In</span>
                    <i data-lucide="arrow-right" class="btn-icon"></i>
                </button>
            </form>

            <div class="demo-hints">
                <p>Demo Accounts:</p>
                <div class="demo-accounts">
                    <span class="demo-badge">pic@ewindo.com</span>
                    <span class="demo-badge">qms@ewindo.com</span>
                    <span class="demo-badge">staff@ewindo.com</span>
                    <span class="demo-badge">manager@ewindo.com</span>
                </div>
                <p class="demo-pwd">Password: <strong>password</strong></p>
            </div>
        </div>
        
        <!-- Background Decorative Elements -->
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
    </div>

    @include('components.custom-alerts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });
    </script>
</body>
</html>
