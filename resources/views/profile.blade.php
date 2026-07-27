<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DocArchive - Profile</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* login.css sets body to flex/centered for the login card — override
           it here so the header stays sticky at top like the other dashboards. */
        body {
            display: block;
            overflow: visible;
        }
        .profile-page-wrap {
            max-width: 480px;
            margin: 2.5rem auto;
            padding: 0 1rem;
        }
        .profile-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .profile-card h2 {
            margin-top: 0;
        }
        .alert-success {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
        }
        .pin-status {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    @include('components.dashboard-topbar', [
        'defaultRole' => auth()->user()->role ?? 'Staff',
        'activeNav' => 'profile',
    ])

    <div class="profile-page-wrap">
        <div class="profile-card">
            <h2>My Profile</h2>

            @if (session('status'))
                <div class="alert-success">
                    <i data-lucide="check-circle" class="alert-icon"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <i data-lucide="alert-circle" class="alert-icon"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <p class="pin-status">
                PIN Status:
                <strong>{{ $user->hasPin() ? 'Set' : 'Not set' }}</strong>
            </p>

            <form method="POST" action="{{ route('profile.pin.update') }}" class="login-form">
                @csrf

                <div class="form-group">
                    <label for="pin" class="form-label">New PIN (6 digits)</label>
                    <div class="input-wrapper">
                        <i data-lucide="key" class="input-icon"></i>
                        <input type="password" id="pin" name="pin" class="form-input"
                               inputmode="numeric" maxlength="6" required autocomplete="new-password">
                    </div>
                </div>

                <div class="form-group">
                    <label for="pin_confirmation" class="form-label">Confirm PIN</label>
                    <div class="input-wrapper">
                        <i data-lucide="key" class="input-icon"></i>
                        <input type="password" id="pin_confirmation" name="pin_confirmation" class="form-input"
                               inputmode="numeric" maxlength="6" required autocomplete="new-password">
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <span>Save PIN</span>
                    <i data-lucide="save" class="btn-icon"></i>
                </button>
            </form>
        </div>
    </div>

    @include('components.custom-alerts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });
    </script>
</body>
</html>
