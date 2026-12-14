<aside class="app-sidebar" x-data="{ open: false }">
    <div class="sidebar-mobile-bar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="sidebar-brand-mark">EPR</span>
            <span class="sidebar-brand-copy"><strong>WakandaTech</strong><small>Recovery operations</small></span>
        </a>
        <button type="button" class="sidebar-toggle" @click="open = !open" :aria-expanded="open" aria-label="Toggle navigation menu">
            <svg x-show="!open" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
            <svg x-show="open" x-cloak viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
        </button>
    </div>

    <div class="sidebar-content" :class="open ? 'sidebar-content-open' : ''">
        <a href="{{ route('dashboard') }}" class="sidebar-brand sidebar-brand-desktop">
            <span class="sidebar-brand-mark">EPR</span>
            <span class="sidebar-brand-copy"><strong>WakandaTech</strong><small>Recovery operations</small></span>
        </a>

        <p class="sidebar-section-label">WORKSPACE</p>
        <nav class="sidebar-nav" aria-label="Main navigation">
            <a href="{{ route('dashboard') }}#overview" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/></svg>
                <span>Overview</span>
            </a>
            <a href="{{ route('dashboard') }}#recovery" class="sidebar-link">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V5m0 14h16M7 15l4-4 3 2 5-6"/><path d="M16 7h3v3"/></svg>
                <span>Recovery performance</span>
            </a>
            <a href="{{ route('dashboard') }}#obligations" class="sidebar-link">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4m8-4v4M4 10h16m-11 5 2 2 4-4"/></svg>
                <span>Compliance</span>
                <span class="sidebar-nav-count">2</span>
            </a>
            <a href="{{ route('dashboard') }}#collections" class="sidebar-link">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h11v11H3zM14 11h4l3 3v4h-7z"/><circle cx="7.5" cy="19" r="1.5"/><circle cx="17.5" cy="19" r="1.5"/></svg>
                <span>Collections</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-workspace-note"><span class="sidebar-note-icon">i</span><span>Sample workspace<br><small>Demo reporting data</small></span></div>
            <a href="{{ route('profile.edit') }}" class="sidebar-user">
                <span class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                <span class="sidebar-user-copy"><strong>{{ Auth::user()->name }}</strong><small>Account settings</small></span>
                <svg class="sidebar-user-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
                    <span>Sign out</span>
                </button>
            </form>
        </div>
    </div>
</aside>
