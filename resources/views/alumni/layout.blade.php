<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'EduPanel — Alumni')</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --sidebar-w: 240px;
    --sidebar-w-collapsed: 68px;
    --nav: #0F0F1A;
    --nav-hover: rgba(255,255,255,0.06);
    --nav-active: rgba(255,255,255,0.10);
    --accent: #9A5A00;
    --accent-rgb: 154,90,0;
    --accent-soft: rgba(154,90,0,0.15);
    --text: #1A1A2E;
    --muted: #7A7870;
    --border: #E6E3DA;
    --bg: #F7F6F2;
    --white: #ffffff;
    --danger: #E53E3E;
    --danger-soft: rgba(229,62,62,0.10);
    --sidebar-transition: 0.25s cubic-bezier(.4,0,.2,1);
}

html, body { height: 100%; font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); }

/* ── Sidebar ── */
.sidebar {
    position: fixed; top: 0; left: 0; bottom: 0;
    width: var(--sidebar-w);
    background: var(--nav);
    display: flex; flex-direction: column;
    transition: width var(--sidebar-transition);
    z-index: 100; overflow: hidden;
}
.sidebar.collapsed { width: var(--sidebar-w-collapsed); }

/* Brand */
.sidebar-brand {
    display: flex; align-items: center; gap: 12px;
    padding: 20px 18px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    flex-shrink: 0; min-height: 64px; overflow: hidden;
}
.brand-icon {
    width: 34px; height: 34px; border-radius: 9px;
    background: var(--accent);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.brand-icon svg { width: 18px; height: 18px; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.brand-text  { white-space: nowrap; overflow: hidden; }
.brand-name  { font-size: 14px; font-weight: 600; color: #fff; letter-spacing: -0.01em; }
.brand-sub   { font-size: 11px; color: rgba(255,255,255,0.4); margin-top: 1px; }
.brand-badge {
    display: inline-block; font-size: 9px; font-weight: 700;
    letter-spacing: 0.08em; text-transform: uppercase;
    padding: 2px 7px; border-radius: 99px; margin-top: 4px;
    background: rgba(154,90,0,0.30); color: #F6AD55;
    font-family: 'DM Mono', monospace;
}

/* Nav section */
.nav-section { padding: 12px 10px 4px; flex-shrink: 0; }
.nav-label {
    font-size: 9.5px; font-weight: 600; letter-spacing: 0.1em;
    text-transform: uppercase; color: rgba(255,255,255,0.28);
    padding: 0 8px; margin-bottom: 4px;
    white-space: nowrap; overflow: hidden;
}
.sidebar.collapsed .nav-label { opacity: 0; }

/* Nav links */
.nav-link {
    display: flex; align-items: center; gap: 11px;
    padding: 9px 10px; border-radius: 8px; margin-bottom: 2px;
    color: rgba(255,255,255,0.55); text-decoration: none;
    transition: background 0.15s, color 0.15s;
    white-space: nowrap; overflow: hidden; position: relative;
}
.nav-link:hover  { background: var(--nav-hover); color: rgba(255,255,255,0.9); }
.nav-link.active { background: var(--nav-active); color: #fff; }
.nav-link.active .nav-icon { color: var(--accent); }

.nav-icon {
    width: 34px; height: 34px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: background 0.15s;
}
.nav-icon svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.nav-link:hover  .nav-icon { background: rgba(255,255,255,0.07); }
.nav-link.active .nav-icon { background: var(--accent-soft); }

.nav-text { font-size: 13.5px; font-weight: 500; }
.sidebar.collapsed .nav-text { opacity: 0; width: 0; }

/* Active indicator bar */
.nav-link.active::before {
    content: ''; position: absolute; left: 0; top: 6px; bottom: 6px;
    width: 3px; border-radius: 0 3px 3px 0; background: var(--accent);
}

/* Spacer */
.sidebar-spacer { flex: 1; }

/* Footer / logout */
.sidebar-footer {
    padding: 10px; border-top: 1px solid rgba(255,255,255,0.06); flex-shrink: 0;
}
.logout-btn {
    display: flex; align-items: center; gap: 11px;
    width: 100%; padding: 9px 10px; border-radius: 8px;
    background: transparent; border: none; cursor: pointer;
    color: rgba(255,255,255,0.45); transition: background 0.15s, color 0.15s;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px; font-weight: 500;
    white-space: nowrap; overflow: hidden;
}
.logout-btn:hover { background: var(--danger-soft); color: #FC8181; }
.logout-icon {
    width: 34px; height: 34px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.logout-icon svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.sidebar.collapsed .logout-text { opacity: 0; width: 0; }

/* ── Toggle button ── */
.toggle-btn {
    position: fixed; top: 18px; left: calc(var(--sidebar-w) - 14px);
    width: 28px; height: 28px; border-radius: 50%;
    background: var(--white); border: 1px solid var(--border);
    color: var(--muted); cursor: pointer; z-index: 200;
    display: flex; align-items: center; justify-content: center;
    transition: left var(--sidebar-transition), box-shadow 0.15s;
    box-shadow: 0 1px 4px rgba(0,0,0,0.10);
}
.toggle-btn:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.15); color: var(--text); }
.toggle-btn svg { width: 13px; height: 13px; stroke: currentColor; fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; transition: transform 0.25s; }
.sidebar.collapsed ~ .toggle-btn { left: calc(var(--sidebar-w-collapsed) - 14px); }
.sidebar.collapsed ~ .toggle-btn svg { transform: rotate(180deg); }

/* ── Tooltip on collapsed sidebar ── */
.sidebar.collapsed .nav-link:hover::after {
    content: attr(data-label);
    position: absolute; left: calc(var(--sidebar-w-collapsed) - 4px);
    top: 50%; transform: translateY(-50%);
    background: #1A1A2E; color: #fff;
    font-size: 12px; font-weight: 500;
    padding: 5px 10px; border-radius: 6px;
    white-space: nowrap; z-index: 300;
    pointer-events: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* ── Main ── */
.main {
    margin-left: var(--sidebar-w);
    min-height: 100vh;
    transition: margin-left var(--sidebar-transition);
    display: flex; flex-direction: column;
}
.sidebar.collapsed ~ .toggle-btn ~ .main { margin-left: var(--sidebar-w-collapsed); }

/* ── Topbar ── */
.topbar {
    position: sticky; top: 0; z-index: 50;
    background: rgba(247,246,242,0.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
    padding: 0 28px;
    height: 64px;
    display: flex; align-items: center; justify-content: space-between;
    flex-shrink: 0;
}
.topbar-left { display: flex; align-items: center; gap: 10px; }
.topbar-greeting { font-size: 15px; font-weight: 500; color: var(--text); }
.topbar-date { font-size: 12px; color: var(--muted); font-family: 'DM Mono', monospace; }
.topbar-right { display: flex; align-items: center; gap: 12px; }

/* Notification bell */
.notif-btn {
    width: 36px; height: 36px; border-radius: 9px;
    border: 1px solid var(--border); background: var(--white);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: background 0.15s; position: relative;
}
.notif-btn:hover { background: var(--bg); }
.notif-btn svg { width: 16px; height: 16px; stroke: var(--muted); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.notif-dot {
    position: absolute; top: 7px; right: 7px;
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--accent); border: 1.5px solid var(--bg);
}

/* Profile pill */
.profile-pill {
    display: flex; align-items: center; gap: 9px;
    padding: 5px 12px 5px 5px;
    background: var(--white); border: 1px solid var(--border);
    border-radius: 99px; cursor: default;
}
.profile-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    object-fit: cover; display: block;
    background: #E6E3DA; flex-shrink: 0;
}
.profile-avatar-init {
    width: 32px; height: 32px; border-radius: 50%;
    background: var(--accent-soft); color: var(--accent);
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 600; flex-shrink: 0;
    font-family: 'DM Mono', monospace;
}
.profile-name  { font-size: 13px; font-weight: 500; color: var(--text); }
.profile-badge { font-size: 11px; color: var(--muted); font-family: 'DM Mono', monospace; }

/* ── Page content ── */
.page-content { flex: 1; padding: 28px; }

/* ── Responsive ── */
@media (max-width: 768px) {
    .sidebar { transform: translateX(-100%); width: var(--sidebar-w) !important; }
    .sidebar.mobile-open { transform: translateX(0); }
    .toggle-btn { left: 16px !important; top: 18px; }
    .main { margin-left: 0 !important; }
    .topbar { padding: 0 16px 0 56px; }
    .page-content { padding: 16px; }
    .topbar-date { display: none; }
}
</style>
</head>

<body>

@php
    $hour     = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $initials = implode('', array_map(
        fn($w) => strtoupper(substr($w, 0, 1)),
        array_slice(explode(' ', auth()->user()->name), 0, 2)
    ));
@endphp

<!-- ── Sidebar ── -->
<div class="sidebar" id="sidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="brand-text">
            <div class="brand-name">EduPanel</div>
            <div class="brand-sub">Alumni Portal</div>
            <span class="brand-badge">Alumni</span>
        </div>
    </div>

    <!-- Nav -->
    <div class="nav-section">
        <div class="nav-label">Main</div>

        <a href="{{ route('alumni.dashboard') }}"
           class="nav-link {{ request()->routeIs('alumni.dashboard') ? 'active' : '' }}"
           data-label="Dashboard">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </div>
            <span class="nav-text">Dashboard</span>
        </a>

          <a href="{{ route('alumni.index') }}"
           class="nav-link {{ request()->routeIs('alumni.index', 'alumni.show', 'alumni.create', 'alumni.edit') ? 'active' : '' }}"
           data-label="Alumni Records">
            <div class="nav-icon">
                <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <span class="nav-text">Alumni Records</span>
        </a>


        <a href="{{ route('alumni.top') }}"
           class="nav-link {{ request()->routeIs('alumni.top') ? 'active' : '' }}"
           data-label="Dashboard">
            <div class="nav-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
  <circle cx="12" cy="8" r="4"/>
  <path d="M4 20c0-4 4-6 8-6s8 2 8 6"/>
</svg>            </div>
            <span class="nav-text">profile</span>
        </a>

      
   

    </div>

    <div class="sidebar-spacer"></div>

    <!-- Logout -->
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <div class="logout-icon">
                    <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </div>
                <span class="logout-text">Logout</span>
            </button>
        </form>
    </div>

</div>

<!-- ── Toggle button ── -->
<button class="toggle-btn" id="toggleBtn" onclick="toggleSidebar()" aria-label="Toggle sidebar">
    <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
</button>

<!-- ── Main ── -->
<div class="main" id="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <div>
                <div class="topbar-greeting">
                    {{ $greeting }}, <strong>{{ auth()->user()->name }}</strong>
                </div>
                <div class="topbar-date">{{ now()->format('l, d M Y') }}</div>
            </div>
        </div>

        <div class="topbar-right">

            <!-- Bell -->
            <div class="notif-btn" title="Notifications">
                <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="notif-dot"></span>
            </div>

            <!-- Profile pill -->
            <div class="profile-pill">
                @if(auth()->user()->photo)
                    <img class="profile-avatar"
                         src="{{ asset('storage/' . auth()->user()->photo) }}"
                         alt="{{ auth()->user()->name }}">
                @else
                    <div class="profile-avatar-init">{{ $initials }}</div>
                @endif
                <div>
                    <div class="profile-name">{{ auth()->user()->name }}</div>
                    <div class="profile-badge">{{ auth()->user()->badge_id }}</div>
                </div>
            </div>

        </div>
    </div>

    <!-- Page content -->
    <div class="page-content">
        @yield('content')
    </div>

</div>

<script>
const sidebar   = document.getElementById('sidebar');
const main      = document.getElementById('main');
const toggleBtn = document.getElementById('toggleBtn');
const COLLAPSED = 'collapsed';

/* Restore saved state */
if (localStorage.getItem('sidebarCollapsed') === 'true') {
    sidebar.classList.add(COLLAPSED);
}

function toggleSidebar() {
    const isMobile = window.innerWidth <= 768;
    if (isMobile) {
        sidebar.classList.toggle('mobile-open');
    } else {
        const collapsed = sidebar.classList.toggle(COLLAPSED);
        localStorage.setItem('sidebarCollapsed', collapsed);
        main.style.marginLeft = collapsed
            ? 'var(--sidebar-w-collapsed)'
            : 'var(--sidebar-w)';
        toggleBtn.style.left = collapsed
            ? 'calc(var(--sidebar-w-collapsed) - 14px)'
            : 'calc(var(--sidebar-w) - 14px)';
    }
}

/* Overlay close on mobile */
document.addEventListener('click', e => {
    if (window.innerWidth <= 768
        && sidebar.classList.contains('mobile-open')
        && !sidebar.contains(e.target)
        && !toggleBtn.contains(e.target)) {
        sidebar.classList.remove('mobile-open');
    }
});
</script>

@stack('scripts')
</body>
</html>