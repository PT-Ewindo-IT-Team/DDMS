<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - DocArchive</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --font-primary: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --bg-app: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --blue-primary: #3b82f6;
            --blue-hover: #2563eb;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background-color: var(--bg-app);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            -webkit-font-smoothing: antialiased;
        }

        .error-container {
            text-align: center;
            max-width: 500px;
            width: 100%;
            padding: 3rem 2.25rem;
            background-color: var(--bg-card);
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Decorative blobs */
        .error-container::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,130,246,0.1) 0%, rgba(255,255,255,0) 70%);
            z-index: 1;
        }

        .illustration-wrapper {
            margin-bottom: 2rem;
            color: var(--blue-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .illustration-svg {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .error-code {
            font-size: 6rem;
            font-weight: 700;
            line-height: 1;
            color: #1e293b;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            z-index: 2;
        }

        .error-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.75rem;
            z-index: 2;
        }

        .error-description {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 2.25rem;
            z-index: 2;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background-color: var(--blue-primary);
            color: #ffffff;
            text-decoration: none;
            padding: 0.75rem 1.75rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.2);
            z-index: 2;
        }

        .btn-home:hover {
            background-color: var(--blue-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 12px -1px rgba(59, 130, 246, 0.3);
        }

        .btn-home i {
            width: 18px;
            height: 18px;
        }
    </style>
</head>
<body>

    @php
        $dashboardUrl = '/login';
        if (auth()->check()) {
            $role = auth()->user()->role;
            if ($role === 'PIC') {
                $dashboardUrl = '/pic';
            } elseif ($role === 'QMS') {
                $dashboardUrl = '/qms';
            } elseif ($role === 'Manager') {
                $dashboardUrl = '/manager';
            } else {
                $dashboardUrl = '/staff';
            }
        }
    @endphp

    <div class="error-container">
        <div class="illustration-wrapper">
            <!-- Sleek Custom SVG for 404 (Searching / Folder Not Found) -->
            <svg class="illustration-svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" fill="#eff6ff"></path>
                <circle cx="12" cy="13" r="3" stroke="#3b82f6" stroke-width="2"></circle>
                <line x1="14.5" y1="15.5" x2="18" y2="19" stroke="#3b82f6" stroke-width="2"></line>
            </svg>
        </div>

        <div class="error-code">404</div>
        <h2 class="error-title">Page Not Found</h2>
        <p class="error-description">
            Oops! The page you are looking for does not exist, has been removed, or is temporarily unavailable. Let's get you back on track.
        </p>

        <a href="{{ $dashboardUrl }}" class="btn-home">
            <i data-lucide="arrow-left"></i>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });
    </script>
</body>
</html>
