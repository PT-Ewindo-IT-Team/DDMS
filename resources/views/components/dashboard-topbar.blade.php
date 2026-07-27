<header class="app-header">
    <div class="header-container">
        <div class="logo-area">
            <div class="logo-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8H3a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1V9a1 1 0 0 0-1-1z" fill="#3b82f6" fill-opacity="0.1" stroke="#3b82f6" />
                    <path d="M6 8V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3" stroke="#3b82f6" />
                    <path d="M10 13h4" stroke="#3b82f6" />
                </svg>
            </div>
            <div class="logo-text-wrapper">
                <h1 class="logo-title">DocArchive</h1>
                <p class="logo-subtitle">Digital Document Management Solution</p>
            </div>
        </div>

        <!-- User Profile & Logout -->
        <div class="user-profile">
            <span class="user-name">{{ auth()->user()->name ?? 'User' }}</span>
            <span class="user-role-badge">{{ auth()->user()->role ?? $defaultRole }}</span>
            <a href="{{ route('profile.edit') }}" class="logout-btn">
                <i data-lucide="user" class="logout-icon"></i>
                Profile
            </a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i data-lucide="log-out" class="logout-icon"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
