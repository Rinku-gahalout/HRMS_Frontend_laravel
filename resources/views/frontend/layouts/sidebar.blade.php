

@php
    use Illuminate\Support\Facades\Route;

    $user = session('user', []);

    $code = $user['employee_code'] ?? '';
    $name = $user['full_name'] ?? 'Employee';

    $avatar = ($code !== '' && file_exists(public_path('uploads/profile/' . $code . '.png')))
        ? asset('uploads/profile/' . $code . '.png')
        : asset('img/avatar5.png');

    $menu = [

        [
            'title' => 'Main',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'index.page',
                    'icon'  => '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
                ],
                [
                    'label' => 'Attendance & Leaves',
                    'route' => 'leave.page',
                    'icon'  => '<rect x="3" y="4" width="18" height="17" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><path d="M9 15l2 2 4-4"></path>',
                ],
                [
                    'label' => 'Celebrations',
                    'route' => 'upcoming.events',
                    'icon'  => '<path d="M5.8 11.3L2 22l10.7-3.8"></path><path d="M4 3h.01"></path><path d="M22 8h.01"></path><path d="M15 2h.01"></path><path d="M22 20h.01"></path><path d="m22 2-2.24.75a2.9 2.9 0 0 0-1.96 3.12c.1.86-.57 1.63-1.45 1.63h-.38c-.86 0-1.6.6-1.76 1.44L14 10"></path><path d="m22 13-1.16-.58a2 2 0 0 0-2.68.8l-.5.9a2 2 0 0 1-2.6.9L14 14.1"></path><path d="m11 10-.9.5a2 2 0 0 0-.8 2.68l.58 1.16"></path>',
                ],
            ],
        ],

        [
            'title' => 'Company',
            'items' => [
                [
                    'label' => 'Company Policy',
                    'route' => 'policy.company',
                    'icon'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path><line x1="9" y1="13" x2="15" y2="13"></line><line x1="9" y1="17" x2="15" y2="17"></line>',
                ],
                [
                    'label' => 'Holidays',
                    'route' => 'holidays',
                    'icon'  => '<circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path><path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path><path d="M2 12h2"></path><path d="M20 12h2"></path><path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path>',
                ],
            ],
        ],

        /*
         * FUTURE FEATURES
         * These routes do not exist yet, so they render as "Soon".
         * Create a route named e.g. 'payslips.page' and the item goes live.
         * Delete any entry you do not want.
         */
        [
            'title' => 'Coming soon',
            'items' => [
                [
                    'label' => 'Payslips',
                    'route' => 'payslips.page',
                    'icon'  => '<rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line><line x1="6" y1="15" x2="10" y2="15"></line>',
                ],
                [
                    'label' => 'My Documents',
                    'route' => 'documents.page',
                    'icon'  => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>',
                ],
                [
                    'label' => 'Help Desk',
                    'route' => 'helpdesk.page',
                    'icon'  => '<circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line>',
                ],
            ],
        ],

    ];
@endphp

<aside
    id="mainSidebar"
    class="sidebar"
    aria-label="Main navigation"
>

    <!-- Mobile Sidebar Header -->
    <div class="mobile-sidebar-header">

        <span>Menu</span>

        <button
            type="button"
            id="sidebarClose"
            class="sidebar-close-btn"
            aria-label="Close menu"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>

    </div>


    <div class="top">

        <!-- =================================================
             PROFILE
        ================================================== -->

        <div class="profile-card">

            <div class="profile-banner hide-collapsed" aria-hidden="true"></div>

            <a
                href="{{ $code !== '' ? route('employee.show', $code) : '#' }}"
                class="profile-link"
                title="{{ $name }}"
            >

                <span class="avatar-ring">
                    <img src="{{ $avatar }}" alt="Profile photo of {{ $name }}">
                    <span class="status-dot" title="Online"></span>
                </span>

                <span class="profile-meta hide-collapsed">
                    <small class="greeting" id="sbGreeting">Welcome back</small>
                    <h4>{{ $name }}</h4>
                </span>

            </a>

            <div class="profile-details hide-collapsed">

                <div class="tear-line"></div>

                <div class="badge-meta">

                    <span class="badge-id">
                        ID {{ $code }}
                    </span>

                    <span class="badge-role">
                        {{ session('designation') }}
                    </span>

                </div>

            </div>

        </div>


        <!-- =================================================
             BREAK CHIP (updated by the break card)
        ================================================== -->

        <div class="break-chip" id="sbBreak" title="Break time taken today">

            <span class="bc-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8h1a4 4 0 0 1 0 8h-1"></path>
                    <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path>
                    <line x1="6" y1="1" x2="6" y2="4"></line>
                    <line x1="10" y1="1" x2="10" y2="4"></line>
                    <line x1="14" y1="1" x2="14" y2="4"></line>
                </svg>
            </span>

            <span class="bc-text hide-collapsed">
                <small>Break today</small>
                <strong id="sbBreakVal">0 min</strong>
            </span>

        </div>


        <!-- =================================================
             SEARCH
        ================================================== -->

        <div class="menu-search hide-collapsed">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>

            <input
                type="search"
                id="menuSearch"
                placeholder="Search menu…"
                autocomplete="off"
                aria-label="Search menu"
            >

            <kbd aria-hidden="true">/</kbd>

        </div>


        <!-- =================================================
             MENU (generated from $menu)
        ================================================== -->

        <nav aria-label="Primary">

            @foreach ($menu as $group)

                <div class="menu-group" data-group>

                    <p class="menu-label hide-collapsed">
                        {{ $group['title'] }}
                    </p>

                    <ul class="menu">

                        @foreach ($group['items'] as $item)

                            @php
                                $enabled = Route::has($item['route']);
                                $pattern = $item['active'] ?? $item['route'];
                                $active  = $enabled && request()->routeIs($pattern);
                            @endphp

                            <li
                                class="menu-item {{ $active ? 'active' : '' }} {{ $enabled ? '' : 'is-soon' }}"
                                data-label="{{ strtolower($item['label']) }}"
                            >

                                @if ($enabled)

                                    <a
                                        href="{{ route($item['route']) }}"
                                        title="{{ $item['label'] }}"
                                        @if ($active) aria-current="page" @endif
                                    >

                                @else

                                    <a
                                        href="#"
                                        title="{{ $item['label'] }} (coming soon)"
                                        aria-disabled="true"
                                        tabindex="-1"
                                    >

                                @endif

                                    <span class="nav-ico">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            {!! $item['icon'] !!}
                                        </svg>
                                    </span>

                                    <span class="nav-text hide-collapsed">
                                        {{ $item['label'] }}
                                    </span>

                                    @if (! $enabled)
                                        <span class="nav-badge soon hide-collapsed">Soon</span>
                                    @elseif (! empty($item['badge']))
                                        <span class="nav-badge hide-collapsed">{{ $item['badge'] }}</span>
                                    @endif

                                </a>

                            </li>

                        @endforeach

                    </ul>

                </div>

            @endforeach

            <p class="menu-empty hide-collapsed" id="menuEmpty" hidden>
                No menu items match your search.
            </p>

        </nav>

    </div>


    <!-- =================================================
         BOTTOM: COLLAPSE + LOGOUT
    ================================================== -->

    <div class="bottom">

        <button
            type="button"
            id="sidebarCollapse"
            class="collapse-btn"
            aria-label="Collapse sidebar"
            aria-pressed="false"
            title="Collapse / expand sidebar"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="11 17 6 12 11 7"></polyline>
                <polyline points="18 17 13 12 18 7"></polyline>
            </svg>

            <span class="hide-collapsed">Collapse</span>
        </button>

        <a
            href="{{ route('logout') }}"
            class="logout-btn"
            title="Logout"
        >

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>

            <span class="hide-collapsed">
                Logout
            </span>

        </a>

    </div>

</aside>

{{-- Apply the remembered collapsed state immediately (prevents a flash). --}}
<script>
    (function () {
        try {
            if (localStorage.getItem('sidebarCollapsed') === '1') {
                document.getElementById('mainSidebar').classList.add('is-collapsed');
            }
        } catch (e) { /* ignore */ }
    })();
</script>

<style>

    @import url(
        'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap'
    );


    /* =========================================================
       DESKTOP
    ========================================================= */

    .sidebar {
        width: 268px;
        padding: 18px 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        background: var(--sidebar-bg);
        color: var(--sidebar-text);
        font-family: 'Fraunces', serif;
        border-right: 1px solid var(--border);
        backdrop-filter: blur(20px);
        position: sticky;
        top: 65px;
        height: calc(100vh - 65px);
        align-self: stretch;
        overflow-y: auto;
        overflow-x: hidden;
        transition: width .3s ease, padding .3s ease, transform .3s ease, background .3s ease;
        flex-shrink: 0;
    }

    .sidebar .top {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
    }


    /* ---------- Profile ---------- */

    .profile-card {
        position: relative;
        overflow: hidden;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 0 18px 16px;
        text-align: center;
        color: var(--text);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .profile-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px color-mix(in srgb, var(--primary) 22%, transparent);
    }

    .profile-banner {
        height: 66px;
        margin: 0 -18px -38px;
        background:
            radial-gradient(circle at 18% 120%, color-mix(in srgb, var(--card-bg) 35%, transparent) 0 28%, transparent 29%),
            radial-gradient(circle at 88% -10%, color-mix(in srgb, var(--card-bg) 30%, transparent) 0 24%, transparent 25%),
            linear-gradient(135deg,
                color-mix(in srgb, var(--primary) 88%, transparent),
                color-mix(in srgb, var(--secondary) 88%, transparent));
    }

    .profile-link {
        position: relative;
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .avatar-ring {
        position: relative;
        display: inline-flex;
        padding: 3px;
        border-radius: 50%;
        background: conic-gradient(from 180deg, var(--primary), var(--secondary), var(--primary));
        box-shadow: 0 0 0 4px var(--card-bg);
        margin-bottom: 10px;
    }

    .profile-card img {
        width: 76px;
        height: 76px;
        display: block;
        border-radius: 50%;
        border: 3px solid var(--card-bg);
        object-fit: cover;
    }

    .status-dot {
        position: absolute;
        right: 6px;
        bottom: 8px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--success);
        border: 3px solid var(--card-bg);
    }

    .profile-meta {
        display: block;
    }

    .greeting {
        display: block;
        margin-bottom: 2px;
        font-size: 11.5px;
        font-style: italic;
        opacity: .6;
    }

    .profile-card h4 {
        margin: 0;
        font-family: 'Fraunces', serif;
        font-size: 16.5px;
        font-weight: 700;
        line-height: 1.25;
        color: var(--text);
        overflow-wrap: anywhere;
        transition: color .2s ease;
    }

    .profile-link:hover h4 {
        color: var(--primary);
    }

    .tear-line {
        position: relative;
        height: 0;
        border-top: 2px dashed var(--border);
        margin: 16px -18px 12px;
    }

    .tear-line::before,
    .tear-line::after {
        content: "";
        position: absolute;
        top: 50%;
        width: 16px;
        height: 16px;
        background: var(--sidebar-bg);
        border-radius: 50%;
        transform: translateY(-50%);
    }

    .tear-line::before { left: -8px; }
    .tear-line::after  { right: -8px; }

    .badge-meta {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .badge-id {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .03em;
        background: color-mix(in srgb, var(--primary) 14%, transparent);
        border-radius: 999px;
        padding: 3px 10px;
    }

    .badge-role {
        font-style: italic;
        font-size: 12.5px;
        color: var(--text);
        opacity: .65;
    }


    /* ---------- Break chip ---------- */

    .break-chip {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: color-mix(in srgb, var(--warning) 9%, var(--card-bg));
        color: var(--text);
    }

    .bc-ico {
        flex: 0 0 auto;
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        color: var(--warning);
        background: color-mix(in srgb, var(--warning) 18%, transparent);
    }

    .bc-ico svg {
        width: 18px;
        height: 18px;
    }

    .bc-text {
        display: flex;
        flex-direction: column;
        min-width: 0;
        line-height: 1.25;
    }

    .bc-text small {
        font-size: 11px;
        opacity: .6;
    }

    .bc-text strong {
        font-size: 14px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }


    /* ---------- Search ---------- */

    .menu-search {
        position: relative;
        display: flex;
        align-items: center;
    }

    .menu-search svg {
        position: absolute;
        left: 12px;
        width: 16px;
        height: 16px;
        opacity: .5;
        pointer-events: none;
    }

    .menu-search input {
        width: 100%;
        height: 40px;
        padding: 0 34px 0 36px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--card-bg);
        color: var(--text);
        font-family: inherit;
        font-size: 13.5px;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .menu-search input::placeholder {
        color: var(--text);
        opacity: .45;
    }

    .menu-search input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 20%, transparent);
    }

    .menu-search kbd {
        position: absolute;
        right: 10px;
        min-width: 20px;
        padding: 1px 6px;
        border: 1px solid var(--border);
        border-radius: 6px;
        font-family: inherit;
        font-size: 11px;
        text-align: center;
        opacity: .55;
        pointer-events: none;
    }

    .menu-search input:focus ~ kbd {
        display: none;
    }


    /* ---------- Menu ---------- */

    .menu-group + .menu-group {
        margin-top: 6px;
    }

    .menu-label {
        margin: 12px 6px 8px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--text);
        opacity: .45;
    }

    .menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu li {
        margin-bottom: 4px;
    }

    .menu li a {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 12px 8px 10px;
        border-radius: 14px;
        text-decoration: none;
        color: var(--text);
        font-size: 14.5px;
        font-weight: 600;
        opacity: .82;
        transition: background .25s ease, opacity .25s ease, color .25s ease, transform .25s ease;
    }

    .nav-ico {
        flex: 0 0 auto;
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: color-mix(in srgb, var(--text) 7%, transparent);
        transition: background .25s ease, color .25s ease, transform .25s ease;
    }

    .nav-ico svg {
        width: 18px;
        height: 18px;
    }

    .nav-text {
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .menu li a::before {
        content: "";
        position: absolute;
        left: -16px;
        top: 50%;
        width: 4px;
        height: 26px;
        border-radius: 0 4px 4px 0;
        background: linear-gradient(180deg, var(--primary), var(--secondary));
        transform: translateY(-50%) scaleY(0);
        transition: transform .25s ease;
    }

    .menu li a:hover {
        background: color-mix(in srgb, var(--primary) 10%, transparent);
        color: var(--primary);
        opacity: 1;
        transform: translateX(2px);
    }

    .menu li a:hover .nav-ico {
        background: color-mix(in srgb, var(--primary) 18%, transparent);
        transform: scale(1.06);
    }

    .menu li a:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }

    .menu li.active a {
        background: color-mix(in srgb, var(--primary) 16%, transparent);
        color: var(--primary);
        opacity: 1;
    }

    .menu li.active a .nav-ico {
        background: color-mix(in srgb, var(--primary) 24%, transparent);
        color: var(--primary);
    }

    .menu li.active a::before {
        transform: translateY(-50%) scaleY(1);
    }

    /* Badges */

    .nav-badge {
        flex: 0 0 auto;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .03em;
        color: var(--card-bg);
        background: linear-gradient(135deg, var(--primary), var(--secondary));
    }

    .nav-badge.soon {
        color: var(--text);
        background: color-mix(in srgb, var(--text) 10%, transparent);
        border: 1px dashed var(--border);
        font-weight: 600;
    }

    /* Future / disabled items */

    .menu li.is-soon a {
        cursor: not-allowed;
        opacity: .5;
    }

    .menu li.is-soon a:hover {
        background: transparent;
        color: var(--text);
        transform: none;
    }

    .menu li.is-soon a:hover .nav-ico {
        background: color-mix(in srgb, var(--text) 7%, transparent);
        transform: none;
    }

    .menu li.is-soon a::before {
        display: none;
    }

    .menu-empty {
        margin: 14px 6px;
        font-size: 13px;
        font-style: italic;
        opacity: .6;
    }


    /* ---------- Bottom ---------- */

    .sidebar .bottom {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-top: 4px;
    }

    .collapse-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 38px;
        padding: 8px;
        border: 1px dashed var(--border);
        border-radius: 12px;
        background: transparent;
        color: var(--text);
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        opacity: .7;
        transition: opacity .2s ease, border-color .2s ease, color .2s ease;
    }

    .collapse-btn:hover {
        opacity: 1;
        color: var(--primary);
        border-color: var(--primary);
    }

    .collapse-btn:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }

    .collapse-btn svg {
        width: 16px;
        height: 16px;
        transition: transform .3s ease;
    }

    .logout-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        box-sizing: border-box;
        background: linear-gradient(135deg, var(--danger), var(--warning));
        border: none;
        border-radius: 12px;
        padding: 12px;
        color: #fff;
        font-family: 'Fraunces', serif;
        font-weight: 700;
        font-size: 14.5px;
        text-decoration: none;
        transition: .3s;
    }

    .logout-btn svg {
        width: 16px;
        height: 16px;
    }

    .logout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px color-mix(in srgb, var(--danger) 35%, transparent);
        opacity: .95;
    }

    .logout-btn:focus-visible {
        outline: 2px solid var(--danger);
        outline-offset: 2px;
    }

    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: color-mix(in srgb, var(--primary) 45%, transparent);
        border-radius: 10px;
    }


    /* =========================================================
       MOBILE SIDEBAR HEADER (hidden on larger screens)
    ========================================================= */

    .mobile-sidebar-header {
        display: none;
    }


    /* =========================================================
       COLLAPSED (desktop button  +  tablet default)
       Everything marked .hide-collapsed disappears, icons remain.
    ========================================================= */

    @media (min-width: 577px) {

        .sidebar.is-collapsed:not(.is-open) {
            width: 80px;
            padding: 14px 10px;
        }

        .sidebar.is-collapsed:not(.is-open) .hide-collapsed {
            display: none !important;
        }

        .sidebar.is-collapsed:not(.is-open) .profile-card {
            padding: 12px 6px;
            border-radius: 16px;
        }

        .sidebar.is-collapsed:not(.is-open) .avatar-ring {
            margin-bottom: 0;
            box-shadow: none;
        }

        .sidebar.is-collapsed:not(.is-open) .profile-card img {
            width: 44px;
            height: 44px;
        }

        .sidebar.is-collapsed:not(.is-open) .status-dot {
            right: 2px;
            bottom: 2px;
            width: 11px;
            height: 11px;
        }

        .sidebar.is-collapsed:not(.is-open) .break-chip {
            justify-content: center;
            padding: 8px;
        }

        .sidebar.is-collapsed:not(.is-open) .menu li a {
            justify-content: center;
            padding: 6px;
        }

        .sidebar.is-collapsed:not(.is-open) .menu li a::before {
            left: -10px;
        }

        .sidebar.is-collapsed:not(.is-open) .menu-group + .menu-group {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
        }

        .sidebar.is-collapsed:not(.is-open) .collapse-btn svg {
            transform: rotate(180deg);
        }
    }


    /* =========================================================
       TABLET  (577px - 992px)
       Icon-only unless the header toggle opens it (.is-open).
       Same rules as "collapsed" above, applied automatically.
    ========================================================= */

    @media (max-width: 992px) and (min-width: 577px) {

        .sidebar:not(.is-open) {
            width: 80px;
            padding: 14px 10px;
        }

        .sidebar:not(.is-open) .hide-collapsed {
            display: none !important;
        }

        .sidebar:not(.is-open) .profile-card {
            padding: 12px 6px;
            border-radius: 16px;
        }

        .sidebar:not(.is-open) .avatar-ring {
            margin-bottom: 0;
            box-shadow: none;
        }

        .sidebar:not(.is-open) .profile-card img {
            width: 44px;
            height: 44px;
        }

        .sidebar:not(.is-open) .status-dot {
            right: 2px;
            bottom: 2px;
            width: 11px;
            height: 11px;
        }

        .sidebar:not(.is-open) .break-chip {
            justify-content: center;
            padding: 8px;
        }

        .sidebar:not(.is-open) .menu li a {
            justify-content: center;
            padding: 6px;
        }

        .sidebar:not(.is-open) .menu li a::before {
            left: -10px;
        }

        .sidebar:not(.is-open) .menu-group + .menu-group {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
        }

        /* the header toggle controls the tablet sidebar */
        .collapse-btn {
            display: none;
        }
    }


    /* =========================================================
       MOBILE  (<= 576px) : slide-in drawer
    ========================================================= */

    @media (max-width: 576px) {

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: min(86vw, 320px);
            height: 100dvh;
            max-height: 100dvh;
            padding: 16px;
            z-index: 1100;
            border-right: 1px solid var(--border);
            transform: translateX(-105%);
            transition: transform .3s cubic-bezier(.4, 0, .2, 1);
            box-shadow: 15px 0 45px rgba(0, 0, 0, .18);
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .sidebar.is-open {
            transform: translateX(0);
        }

        .collapse-btn {
            display: none;
        }

        .mobile-sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 42px;
            margin-bottom: -4px;
            color: var(--text);
            font-family: 'Fraunces', serif;
            font-size: 19px;
            font-weight: 700;
        }

        .sidebar-close-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--card-bg);
            color: var(--text);
            cursor: pointer;
            transition: .2s ease;
        }

        .sidebar-close-btn:hover {
            color: var(--danger);
            border-color: var(--danger);
        }

        .sidebar-close-btn svg {
            width: 18px;
            height: 18px;
        }

        .profile-card {
            padding: 0 16px 15px;
            border-radius: 18px;
        }

        .profile-banner {
            margin-left: -16px;
            margin-right: -16px;
        }

        .profile-card img {
            width: 70px;
            height: 70px;
        }

        .tear-line {
            margin-left: -16px;
            margin-right: -16px;
        }

        .menu li a {
            min-height: 52px;
            font-size: 14.5px;
        }

        .logout-btn {
            min-height: 48px;
        }

        .menu li a::before {
            left: -16px;
        }
    }


    /* =========================================================
       VERY SMALL PHONES
    ========================================================= */

    @media (max-width: 380px) {

        .sidebar {
            width: 88vw;
            padding: 13px;
        }

        .menu li a {
            font-size: 13.5px;
        }
    }


    @media (prefers-reduced-motion: reduce) {

        .sidebar,
        .profile-card,
        .menu li a,
        .nav-ico,
        .collapse-btn svg {
            transition: none;
        }

        .profile-card:hover,
        .menu li a:hover {
            transform: none;
        }
    }

</style>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('mainSidebar');

    if (!sidebar) {
        return;
    }

    const closeButton = document.getElementById('sidebarClose');
    const collapseBtn = document.getElementById('sidebarCollapse');
    const searchInput = document.getElementById('menuSearch');
    const emptyMsg = document.getElementById('menuEmpty');
    const greetingEl = document.getElementById('sbGreeting');
    const breakValEl = document.getElementById('sbBreakVal');


    /* =========================
       MOBILE CLOSE
    ========================= */

    function closeMobileSidebar() {

        sidebar.classList.remove('is-open');

        const overlay = document.getElementById('sidebarOverlay');

        if (overlay) {
            overlay.classList.remove('active');
        }

        document.body.classList.remove('sidebar-open');

        const toggle = document.getElementById('sidebarToggle');

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeMobileSidebar);
    }

    document.addEventListener('keydown', function (e) {

        if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
            closeMobileSidebar();
        }
    });


    /* =========================
       COLLAPSE (desktop)
    ========================= */

    function syncCollapseButton() {

        if (!collapseBtn) {
            return;
        }

        const collapsed = sidebar.classList.contains('is-collapsed');

        collapseBtn.setAttribute('aria-pressed', String(collapsed));

        collapseBtn.setAttribute(
            'aria-label',
            collapsed ? 'Expand sidebar' : 'Collapse sidebar'
        );
    }

    if (collapseBtn) {

        collapseBtn.addEventListener('click', function () {

            const collapsed = sidebar.classList.toggle('is-collapsed');

            try {
                localStorage.setItem('sidebarCollapsed', collapsed ? '1' : '0');
            } catch (e) {
                // Ignore storage errors.
            }

            syncCollapseButton();
        });

        syncCollapseButton();
    }


    /* =========================
       GREETING
    ========================= */

    if (greetingEl) {

        const hour = new Date().getHours();

        greetingEl.textContent =
            hour < 12 ? 'Good morning'
            : hour < 17 ? 'Good afternoon'
            : 'Good evening';
    }


    /* =========================
       SOON ITEMS: no navigation
    ========================= */

    sidebar.querySelectorAll('.menu li.is-soon a').forEach(function (a) {

        a.addEventListener('click', function (e) {
            e.preventDefault();
        });
    });


    /* =========================
       MENU SEARCH
       "/" focuses, "Esc" clears
    ========================= */

    function filterMenu() {

        const term = searchInput.value.trim().toLowerCase();

        let anyVisible = false;

        sidebar.querySelectorAll('[data-group]').forEach(function (group) {

            let groupVisible = false;

            group.querySelectorAll('.menu-item').forEach(function (item) {

                const match =
                    term === '' ||
                    (item.getAttribute('data-label') || '').indexOf(term) !== -1;

                item.hidden = !match;

                if (match) {
                    groupVisible = true;
                }
            });

            group.hidden = !groupVisible;

            if (groupVisible) {
                anyVisible = true;
            }
        });

        if (emptyMsg) {
            emptyMsg.hidden = anyVisible;
        }
    }

    if (searchInput) {

        searchInput.addEventListener('input', filterMenu);

        searchInput.addEventListener('keydown', function (e) {

            if (e.key === 'Escape') {
                searchInput.value = '';
                filterMenu();
                searchInput.blur();
            }
        });

        document.addEventListener('keydown', function (e) {

            if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) {
                return;
            }

            const tag = (document.activeElement && document.activeElement.tagName) || '';

            if (
                tag === 'INPUT' ||
                tag === 'TEXTAREA' ||
                tag === 'SELECT' ||
                (document.activeElement && document.activeElement.isContentEditable)
            ) {
                return;
            }

            /* The search box is hidden when the sidebar is collapsed. */
            if (searchInput.offsetParent === null) {
                return;
            }

            e.preventDefault();

            searchInput.focus();
        });
    }


    /* =========================
       BREAK CHIP
       Fed by the break card (`break:today` event / window.__breakToday)
    ========================= */

    function formatMinutes(total) {

        const m = Math.max(0, Math.round(Number(total) || 0));

        if (m < 60) {
            return m + ' min';
        }

        return Math.floor(m / 60) + 'h ' + (m % 60) + 'm';
    }

    function renderBreak(detail) {

        if (!breakValEl || !detail) {
            return;
        }

        breakValEl.textContent = formatMinutes(detail.minutes);
    }

    if (window.__breakToday) {
        renderBreak(window.__breakToday);
    }

    window.addEventListener('break:today', function (e) {
        renderBreak(e.detail);
    });

});

</script>