@php
    $role = session('user.role');
    $isNight = $role === 'night-manager';

    $links = [
        'people' => [
            'label' => 'People',
            'items' => [
                [
                    'icon'  => 'fa-users',
                    'label' => 'Employees',
                    'route' => $isNight ? 'night.employee' : 'employee',
                ],

                // Hide Attendance/Leaves as required for night-manager
                [
                    'icon'  => 'fa-user-check',
                    'label' => 'Attendance',
                    'route' => $isNight
                        ? 'night.employee.attandance'
                        : 'employees.attendance',
                ],
                [
                    'icon'  => 'fa-coffee',
                    'label' => 'Break',
                    'route' => $isNight ? 'night.employee.break' : 'employees.break',
                ],

                // Leaves will NOT be shown to night-manager
                ...(!$isNight ? [[
                    'icon'  => 'fa-calendar-alt',
                    'label' => 'Leaves',
                    'route' => 'approved.leaves',
                ]] : []),
            ],
        ],

        // Finance
        // Pay Slips will NOT be shown to night-manager
        ...(!$isNight ? [
            'finance' => [
                'label' => 'Finance',
                'items' => [
                    [
                        'icon'  => 'fa-file-invoice-dollar',
                        'label' => 'Pay Slips',
                        'route' => 'list_employee_payslip',
                    ],
                ],
            ],
        ] : []),

        'communication' => [
            'label' => 'Communication',
            'items' => [
                [
                    'icon'  => 'fa-bullhorn',
                    'label' => 'Announcements',
                    'route' => $isNight
                        ? 'night.announcement'
                        : 'list.announcement',
                ],
                [
                    'icon'  => 'fa-file-alt',
                    'label' => 'Company Policy',
                    'route' => $isNight
                        ? 'night.policy'
                        : 'company.policy',
                ],
            ],
        ],

        // Archive
        // Past Employees will NOT be shown to night-manager
        ...(!$isNight ? [
            'archive' => [
                'label' => 'Archive',
                'items' => [
                    [
                        'icon'  => 'fa-user-slash',
                        'label' => 'Past Employees',
                        'route' => 'past.employees',
                    ],
                ],
            ],
        ] : []),

        'organisation' => [
            'label' => 'Organisation',
            'items' => [
                [
                    'icon'  => 'fa-building',
                    'label' => 'Company',
                    'route' => $isNight
                        ? 'night.company.list'
                        : 'company.list',
                ],
                [
                    'icon'  => 'fa-sitemap',
                    'label' => 'Department',
                    'route' => $isNight
                        ? 'night.department.list'
                        : 'department.list',
                ],
                [
                    'icon'  => 'fa-umbrella-beach',
                    'label' => 'Holidays',
                    'route' => $isNight
                        ? 'night.holidays.list'
                        : 'holidays.list',
                ],
            ],
        ],
    ];
@endphp

<style>
/* =========================================================
   Sidebar – Fixed independently scrolling shell
   ========================================================= */

.main-sidebar {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    z-index: 1035 !important;

    width: var(--sb-width) !important;
    height: 100vh !important;

    margin: 0 !important;
    padding: 0 !important;

    background: #0F172A !important;
    box-shadow: 4px 0 24px rgba(0, 0, 0, .25);

    display: flex;
    flex-direction: column;

    box-sizing: border-box;

    transition: width .25s ease, transform .25s ease;
}

/* =========================================================
   Brand
   ========================================================= */

.brand-link {
    flex: 0 0 auto;

    height: var(--navbar-h) !important;

    box-sizing: border-box;

    background: #0F172A !important;

    border-bottom: 1px solid rgba(255, 255, 255, .07) !important;

    padding: 0 18px !important;

    display: flex !important;
    align-items: center !important;

    gap: 10px !important;

    text-decoration: none !important;

    overflow: hidden;
    white-space: nowrap;
}

.brand-link:hover {
    background: #1E293B !important;
}

.brand-logo-wrap {
    width: 36px;
    height: 36px;

    border-radius: 10px;

    background: linear-gradient(135deg, #4338CA, #6366F1);

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;
}

.brand-logo-wrap i {
    color: #fff;
    font-size: 16px;
}

.brand-name {
    font-size: 14px;
    font-weight: 700;

    color: #F1F5F9 !important;

    letter-spacing: -.01em;
    line-height: 1.2;

    overflow: hidden;
    white-space: nowrap;
}

.brand-name small {
    display: block;

    font-size: 10px;
    font-weight: 400;

    color: #64748B;

    letter-spacing: .04em;
    text-transform: uppercase;
}

/* =========================================================
   Scrollable navigation
   ========================================================= */

.sidebar {
    flex: 1 1 auto;
    min-height: 0;

    padding: 10px 0 20px !important;

    overflow-y: auto !important;
    overflow-x: hidden !important;
}

.sidebar::-webkit-scrollbar {
    width: 4px;
}

.sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #1E293B;
    border-radius: 4px;
}

/* =========================================================
   Dashboard
   ========================================================= */

.dash-link {
    display: flex;
    align-items: center;

    gap: 10px;

    padding: 10px 18px;
    margin: 6px 10px;

    border-radius: 9px;

    text-decoration: none !important;

    color: #94A3B8 !important;

    font-size: 15px;
    font-weight: 500;

    transition: background .15s, color .15s;

    white-space: nowrap;
    overflow: hidden;
}

.dash-link:hover {
    background: #1E293B;
    color: #E2E8F0 !important;
}

.dash-link.active-link {
    background: #312E81;
    color: #C7D2FE !important;
}

.dash-link .di {
    font-size: 15px;

    width: 18px;

    text-align: center;

    flex-shrink: 0;
}

/* =========================================================
   Section title
   ========================================================= */

.nav-section {
    margin: 14px 18px 4px;

    font-size: 10.5px;
    font-weight: 700;

    letter-spacing: .1em;

    text-transform: uppercase;

    color: #8c8c8c;

    white-space: nowrap;
    overflow: hidden;
}

/* =========================================================
   Navigation items
   ========================================================= */

.sb-item {
    display: flex;
    align-items: center;

    gap: 10px;

    padding: 9px 18px;
    margin: 1px 10px;

    border-radius: 9px;

    text-decoration: none !important;

    color: #ffffff !important;

    font-size: 15px;
    font-weight: 500;

    position: relative;

    transition: background .15s, color .15s;

    white-space: nowrap;
    overflow: hidden;
}

.sb-item:hover {
    background: #1E293B;

    color: #E2E8F0 !important;

    text-decoration: none !important;
}

.sb-item.active-link {
    background: #1E293B;
    color: #E2E8F0 !important;
}

.sb-item.active-link::before {
    content: '';

    position: absolute;

    left: 0;
    top: 6px;
    bottom: 6px;

    width: 3px;

    background: #6366F1;

    border-radius: 0 3px 3px 0;
}

.sb-item .si {
    font-size: 14px;

    width: 18px;

    text-align: center;

    flex-shrink: 0;

    opacity: .7;
}

.sb-item.active-link .si,
.sb-item:hover .si {
    opacity: 1;
}

/* =========================================================
   AdminLTE compatibility
   ========================================================= */

.nav-sidebar .nav-link p {
    margin: 0 !important;
}

.nav-treeview {
    background: transparent !important;
}

/* =========================================================
   Desktop collapsed mode
   ========================================================= */

@media (min-width: 992px) {

    body.sidebar-collapsed .main-sidebar {
        width: var(--sb-width-collapsed) !important;
    }

    body.sidebar-collapsed .brand-name,
    body.sidebar-collapsed .nav-section,
    body.sidebar-collapsed .dash-link span,
    body.sidebar-collapsed .sb-item span {
        display: none;
    }

    body.sidebar-collapsed .brand-link,
    body.sidebar-collapsed .dash-link,
    body.sidebar-collapsed .sb-item {
        justify-content: center;

        padding-left: 0 !important;
        padding-right: 0 !important;
    }
}

/* =========================================================
   Mobile / Tablet
   ========================================================= */

@media (max-width: 991.98px) {

    .main-sidebar {
        width: 260px !important;

        transform: translateX(-100%) !important;
    }

    body.sidebar-mobile-open .main-sidebar {
        transform: translateX(0) !important;
    }
}

/* =========================================================
   Mobile backdrop
   ========================================================= */

.sidebar-overlay {
    position: fixed !important;

    inset: 0;

    background: rgba(15, 23, 42, .55);

    z-index: 1030 !important;

    opacity: 0;
    visibility: hidden;

    transition:
        opacity .25s ease,
        visibility .25s ease;
}

body.sidebar-mobile-open .sidebar-overlay {
    opacity: 1;
    visibility: visible;
}

@media (min-width: 992px) {

    .sidebar-overlay {
        display: none !important;
    }
}
</style>


<aside class="main-sidebar elevation-0">

    {{-- =====================================================
         Brand
         ===================================================== --}}
    <a href="{{ route('admin.dashboard') }}" class="brand-link">

        <div class="brand-logo-wrap">
            <i class="fas fa-user-tie"></i>
        </div>

        <div class="brand-name">
            HR Management
            <small>Admin Portal</small>
        </div>

    </a>


    <div class="sidebar">

        {{-- =================================================
             Dashboard
             ================================================= --}}
        <a href="{{ route('admin.dashboard') }}"
           class="dash-link {{ request()->routeIs('admin.dashboard') ? 'active-link' : '' }}">

            <i class="fas fa-tachometer-alt di"></i>

            <span>Dashboard</span>

        </a>


        {{-- =================================================
             Navigation Groups
             ================================================= --}}
        @foreach($links as $group)

            <div class="nav-section">
                {{ $group['label'] }}
            </div>

            @foreach($group['items'] as $item)

                <a href="{{ route($item['route']) }}"
                   class="sb-item {{ request()->routeIs($item['route']) ? 'active-link' : '' }}">

                    <i class="fas {{ $item['icon'] }} si"></i>

                    <span>{{ $item['label'] }}</span>

                </a>

            @endforeach

        @endforeach

    </div>

</aside>


{{-- Mobile sidebar backdrop --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>