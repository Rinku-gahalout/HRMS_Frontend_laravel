<style>
/* =============================================
   Navbar – Fixed top bar, shifts with sidebar
   ============================================= */

.main-header.navbar {
    position: fixed !important;
    top: 0 !important;
    left: var(--sb-width) !important;
    right: 0 !important;
    z-index: 1020 !important;
    height: var(--navbar-h) !important;
    margin: 0 !important;
    background: #fff !important;
    border-bottom: 1px solid #E8EEF5;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    padding: 0 16px !important;
    display: flex;
    align-items: center;
    box-sizing: border-box;
    transition: left .25s ease;
}
body.sidebar-collapsed .main-header.navbar {
    left: var(--sb-width-collapsed) !important;
}
@media (max-width: 991.98px) {
    .main-header.navbar { left: 0 !important; }
}

/* Reset Bootstrap's default nav spacing so the bar never grows past --navbar-h */
.main-header .navbar-nav {
    margin: 0 !important;
    padding: 0 !important;
    height: 100%;
    align-items: center;
}
.main-header .navbar-nav .nav-item { display: flex; align-items: center; }
.main-header .navbar-nav .nav-link {
    color: #475569 !important;
    padding: 8px 12px;
    transition: color .15s;
}
.main-header .navbar-nav .nav-link:hover { color: #4338CA !important; }

/* ── Avatar ── */
.nav-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #E0E7FF;
    box-shadow: 0 2px 8px rgba(67,56,202,.2);
    transition: border-color .2s, box-shadow .2s;
}
.nav-avatar:hover {
    border-color: #6366F1;
    box-shadow: 0 4px 14px rgba(99,102,241,.35);
}

/* ── Profile Dropdown ── */
.profile-dropdown {
    min-width: 250px;
    max-width: calc(100vw - 24px);   /* never overflow the viewport on narrow phones */
    border: none;
    border-radius: 14px;
    box-shadow: 0 8px 32px rgba(0,0,0,.12);
    padding: 16px;
    top: calc(100% + 8px) !important;
    right: 0 !important;
    left: auto !important;
}

/* User block */
.profile-dropdown .pd-user {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
.profile-dropdown .pd-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #E0E7FF;
    flex-shrink: 0;
}
.profile-dropdown .pd-name {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.3;
}
.profile-dropdown .pd-meta {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 2px;
    display: flex;
    align-items: center;
    gap: 5px;
}
.profile-dropdown .pd-meta i { color: #6366F1; font-size: 10px; }

/* Divider */
.profile-dropdown .dropdown-divider {
    margin: 8px 0;
    border-color: #EEF2F7;
}

/* Menu items */
.profile-dropdown .dropdown-item {
    border-radius: 8px;
    padding: 9px 10px;
    font-size: 13px;
    font-weight: 500;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background .15s, color .15s;
    cursor: pointer;
}
.profile-dropdown .dropdown-item:hover {
    background: #F1F5F9;
    color: #0F172A;
}
.profile-dropdown .dropdown-item .item-icon {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #fff;
    flex-shrink: 0;
}
.profile-dropdown .dropdown-item.logout-item {
    color: #DC2626;
}
.profile-dropdown .dropdown-item.logout-item:hover {
    background: #FFF1F2;
    color: #991B1B;
}
.profile-dropdown .dropdown-item.logout-item .item-icon {
    background: linear-gradient(135deg,#BE123C,#F43F5E);
}

/* Logout button reset */
.profile-dropdown .logout-btn {
    background: none;
    border: none;
    width: 100%;
    text-align: left;
    padding: 0;
}

/* Hide the fullscreen control on small screens — little value on mobile, saves space */
@media (max-width: 575.98px) {
    #navbarFullscreen { display: none; }
}
</style>

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    {{-- ── Left: Sidebar Toggle ── --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" href="#" role="button" title="Toggle Sidebar" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    {{-- ── Right: Fullscreen + Profile ── --}}
    <ul class="navbar-nav ml-auto align-items-center" style="margin-left: auto !important;">

        {{-- Fullscreen --}}
        <li class="nav-item" id="navbarFullscreen">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Fullscreen">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        {{-- Profile Dropdown --}}
        <li class="nav-item dropdown">
            <a class="nav-link p-0 px-2"
               data-toggle="dropdown"
               href="#"
               role="button"
               aria-haspopup="true"
               aria-expanded="false">
                <img src="{{ asset('img/avatar5.png') }}"
                     class="nav-avatar"
                     alt="{{ session('user.full_name', 'HR User') }}">
            </a>

            <div class="dropdown-menu profile-dropdown dropdown-menu-right">

                {{-- User Info Block --}}
                <div class="pd-user">
                    <img src="{{ asset('img/avatar5.png') }}"
                         class="pd-avatar"
                         alt="{{ session('user.full_name', 'HR User') }}">
                    <div>
                        <div class="pd-name">{{ session('user.full_name', 'Guest HR') }}</div>
                        <div class="pd-meta">
                            <i class="fas fa-id-badge"></i>
                            {{ session('user.employee_code', 'N/A') }}
                        </div>
                        <div class="pd-meta">
                            <i class="fas fa-envelope"></i>
                            {{ session('user.email', 'Not Provided') }}
                        </div>
                    </div>
                </div>

                <div class="dropdown-divider"></div>

                {{-- Settings --}}
                <a href="#" class="dropdown-item">
                    <span class="item-icon" style="background:linear-gradient(135deg,#4338CA,#6366F1)">
                        <i class="fas fa-user-cog"></i>
                    </span>
                    Settings
                </a>

                {{-- Change Password --}}
                <a href="{{ route('admin.password') }}" class="dropdown-item">
                    <span class="item-icon" style="background:linear-gradient(135deg,#0F766E,#14B8A6)">
                        <i class="fas fa-lock"></i>
                    </span>
                    Change Password
                </a>

                <div class="dropdown-divider"></div>

                {{-- Logout --}}
                <form action="{{ route('admin.logout') }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="dropdown-item logout-item logout-btn">
                        <span class="item-icon">
                            <i class="fas fa-sign-out-alt"></i>
                        </span>
                        Logout
                    </button>
                </form>

            </div>
        </li>

    </ul>
</nav>