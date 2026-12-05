@php
    $user = auth()->user();

    $userName = $user->name ?? 'Admin';
    $userEmail = $user->email ?? 'Administrator';

    $nameParts = preg_split('/\s+/', trim($userName));

    $initials = '';

    if (!empty($nameParts)) {
        $initials .= strtoupper(substr($nameParts[0], 0, 1));

        if (count($nameParts) > 1) {
            $initials .= strtoupper(substr(end($nameParts), 0, 1));
        }
    }

    $initials = $initials ?: 'A';
@endphp


{{-- =========================================================
     MOBILE BOTTOM NAVIGATION
     Visible only on mobile phones
========================================================= --}}

<nav
    class="mobile-bottom-nav"
    id="mobileBottomNav"
    aria-label="Mobile navigation"
>

    {{-- HOME --}}
    <a
        href="{{ route('admin.dashboard') }}"
        class="mobile-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
    >
        <span class="mobile-nav-icon">
            <i class="fas fa-home"></i>
        </span>

        <span class="mobile-nav-label">
            Home
        </span>
    </a>


    {{-- EMPLOYEES --}}
    <a
        href="{{ route('employee') }}"
        class="mobile-nav-item {{ request()->routeIs('employee') ? 'active' : '' }}"
    >
        <span class="mobile-nav-icon">
            <i class="fas fa-users"></i>
        </span>

        <span class="mobile-nav-label">
            Employees
        </span>
    </a>


    {{-- ATTENDANCE --}}
    <a
        href="{{ route('employees.attendance') }}"
        class="mobile-nav-item {{ request()->routeIs('employees.attendance') ? 'active' : '' }}"
    >
        <span class="mobile-nav-icon">
            <i class="fas fa-user-check"></i>
        </span>

        <span class="mobile-nav-label">
            Attendance
        </span>
    </a>


    {{-- LEAVES --}}
    <a
        href="{{ route('pending.leaves') }}"
        class="mobile-nav-item {{ request()->routeIs('pending.leaves') ? 'active' : '' }}"
    >
        <span class="mobile-nav-icon">
            <i class="fas fa-calendar-alt"></i>
        </span>

        <span class="mobile-nav-label">
            Leaves
        </span>
    </a>


    {{-- PROFILE --}}
    <button
        type="button"
        class="mobile-nav-item mobile-profile-trigger"
        id="mobileProfileTrigger"
        aria-label="Open profile"
        aria-expanded="false"
    >
        <span class="mobile-nav-avatar">
            {{ $initials }}
        </span>

        <span class="mobile-nav-label">
            Profile
        </span>
    </button>

</nav>


{{-- =========================================================
     PROFILE OVERLAY
========================================================= --}}

<div
    class="mobile-profile-overlay"
    id="mobileProfileOverlay"
    aria-hidden="true"
></div>


{{-- =========================================================
     PROFILE BOTTOM SHEET
========================================================= --}}

<div
    class="mobile-profile-sheet"
    id="mobileProfileSheet"
    aria-hidden="true"
>

    {{-- Drag Handle --}}
    <div class="profile-sheet-handle">
        <span></span>
    </div>


    {{-- Profile Header --}}
    <div class="profile-sheet-header">

        <div class="profile-avatar-large">
            {{ $initials }}
        </div>


        <div class="profile-user-info">

            <h3>
                {{ $userName }}
            </h3>

            <p>
                {{ $userEmail }}
            </p>

        </div>


        <button
            type="button"
            class="profile-sheet-close"
            id="mobileProfileClose"
            aria-label="Close profile"
        >
            <i class="fas fa-times"></i>
        </button>

    </div>


    {{-- =====================================================
         PROFILE MENU
    ====================================================== --}}

    <div class="profile-sheet-menu">

        {{-- My Account --}}
        <a
            href="#"
            class="profile-menu-item"
        >

            <span class="profile-menu-icon profile-icon-indigo">
                <i class="fas fa-user"></i>
            </span>

            <span class="profile-menu-content">

                <strong>
                    My Account
                </strong>

                <small>
                    View your profile
                </small>

            </span>

            <i class="fas fa-chevron-right profile-menu-arrow"></i>

        </a>


        {{-- Settings --}}
        <a
            href="#"
            class="profile-menu-item"
        >

            <span class="profile-menu-icon profile-icon-slate">
                <i class="fas fa-cog"></i>
            </span>

            <span class="profile-menu-content">

                <strong>
                    Settings
                </strong>

                <small>
                    Manage preferences
                </small>

            </span>

            <i class="fas fa-chevron-right profile-menu-arrow"></i>

        </a>


        {{-- Change Password --}}
        <a
            href="{{ route('admin.password') }}"
            class="profile-menu-item"
        >

            <span class="profile-menu-icon profile-icon-teal">
                <i class="fas fa-lock"></i>
            </span>

            <span class="profile-menu-content">

                <strong>
                    Change Password
                </strong>

                <small>
                    Update your password
                </small>

            </span>

            <i class="fas fa-chevron-right profile-menu-arrow"></i>

        </a>


        {{-- Notifications --}}
        @if (Route::has('list.announcement'))

            <a
                href="{{ route('list.announcement') }}"
                class="profile-menu-item"
            >

                <span class="profile-menu-icon profile-icon-rose">
                    <i class="fas fa-bell"></i>
                </span>

                <span class="profile-menu-content">

                    <strong>
                        Notifications
                    </strong>

                    <small>
                        View announcements
                    </small>

                </span>

                <i class="fas fa-chevron-right profile-menu-arrow"></i>

            </a>

        @endif

    </div>


    {{-- =====================================================
         LOGOUT
    ====================================================== --}}

    @if (Route::has('logout'))

        <div class="profile-logout-wrapper">

            <form
                method="POST"
                action="{{ route('admin.logout') }}"
            >
                @method('DELETE')
                @csrf

                <button
                    type="submit"
                    class="profile-logout-btn"
                >

                    <span>
                        <i class="fas fa-sign-out-alt"></i>
                    </span>

                    <strong>
                        Logout
                    </strong>

                </button>

            </form>

        </div>

    @endif

</div>


{{-- =========================================================
     MOBILE FOOTER CSS
========================================================= --}}

<style>

    /* =========================================================
       HIDDEN BY DEFAULT
    ========================================================= */

    .mobile-bottom-nav,
    .mobile-profile-overlay,
    .mobile-profile-sheet {
        display: none;
    }


    /* =========================================================
       MOBILE
       Change 767.98px to 991.98px if you want tablet support.
    ========================================================= */

    @media (max-width: 767.98px) {

        /* -----------------------------------------------------
           Prevent page content from hiding behind footer
        ----------------------------------------------------- */

        .content-wrapper {
            padding-bottom:
                calc(90px + env(safe-area-inset-bottom))
                !important;
        }


        /* =====================================================
           BOTTOM NAVIGATION
        ===================================================== */

        .mobile-bottom-nav {
            position: fixed;

            left: 10px;
            right: 10px;
            bottom: 10px;

            z-index: 100;

            height: 68px;

            display: grid;

            grid-template-columns:
                repeat(5, minmax(0, 1fr));

            align-items: center;

            padding:
                6px
                5px
                calc(6px + env(safe-area-inset-bottom))
                5px;

            background: rgba(255, 255, 255, 0.97);

            border:
                1px solid rgba(226, 232, 240, 0.95);

            border-radius: 22px;

            box-shadow:
                0 12px 35px rgba(15, 23, 42, 0.14);

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }


        /* =====================================================
           NAV ITEM
        ===================================================== */

        .mobile-nav-item {
            min-width: 0;
            height: 56px;

            padding: 4px 2px;

            display: flex;

            flex-direction: column;

            align-items: center;
            justify-content: center;

            gap: 4px;

            border: 0;
            outline: 0;

            color: #94a3b8;

            background: transparent;

            text-decoration: none !important;

            cursor: pointer;

            -webkit-tap-highlight-color: transparent;

            transition:
                color 0.2s ease,
                transform 0.2s ease;
        }


        .mobile-nav-item:active {
            transform: scale(0.92);
        }


        /* =====================================================
           NAV ICON
        ===================================================== */

        .mobile-nav-icon {
            width: 36px;
            height: 30px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            font-size: 15px;

            transition:
                background 0.2s ease,
                color 0.2s ease,
                transform 0.2s ease;
        }


        /* =====================================================
           NAV LABEL
        ===================================================== */

        .mobile-nav-label {
            display: block;

            max-width: 100%;

            overflow: hidden;

            color: inherit;

            font-size: 8.5px;

            font-weight: 700;

            line-height: 1;

            white-space: nowrap;

            text-overflow: ellipsis;
        }


        /* =====================================================
           ACTIVE NAV ITEM
        ===================================================== */

        .mobile-nav-item.active {
            color: #4f46e5;
        }


        .mobile-nav-item.active .mobile-nav-icon {
            color: #4f46e5;

            background: #eef2ff;
        }


        /* =====================================================
           PROFILE AVATAR
        ===================================================== */

        .mobile-nav-avatar {
            width: 30px;
            height: 30px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #4338ca,
                    #6366f1
                );

            font-size: 10px;

            font-weight: 800;

            box-shadow:
                0 4px 10px rgba(79, 70, 229, 0.22);
        }


        .mobile-profile-trigger.active
        .mobile-nav-avatar {

            box-shadow:
                0 0 0 3px #eef2ff,
                0 4px 10px rgba(79, 70, 229, 0.22);
        }


        /* =====================================================
           PROFILE OVERLAY
        ===================================================== */

        .mobile-profile-overlay {
            position: fixed;

            inset: 0;

            z-index: 10000;

            display: block;

            background:
                rgba(15, 23, 42, 0.42);

            opacity: 0;

            visibility: hidden;

            transition:
                opacity 0.25s ease,
                visibility 0.25s ease;

            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }


        .mobile-profile-overlay.is-open {
            opacity: 1;

            visibility: visible;
        }


        /* =====================================================
           PROFILE BOTTOM SHEET
        ===================================================== */

        .mobile-profile-sheet {
            position: fixed;

            left: 0;
            right: 0;
            bottom: 0;

            z-index: 10001;

            display: block;

            padding:
                8px
                18px
                calc(18px + env(safe-area-inset-bottom));

            background: #ffffff;

            border-radius:
                26px
                26px
                0
                0;

            box-shadow:
                0 -15px 45px rgba(15, 23, 42, 0.18);

            transform: translateY(110%);

            visibility: hidden;

            transition:
                transform 0.3s cubic-bezier(.22, 1, .36, 1),
                visibility 0.3s ease;

            max-height: 88vh;

            overflow-y: auto;

            -webkit-overflow-scrolling: touch;
        }


        .mobile-profile-sheet.is-open {
            transform: translateY(0);

            visibility: visible;
        }


        /* =====================================================
           DRAG HANDLE
        ===================================================== */

        .profile-sheet-handle {
            display: flex;

            align-items: center;
            justify-content: center;

            height: 22px;
        }


        .profile-sheet-handle span {
            width: 42px;
            height: 4px;

            border-radius: 50px;

            background: #cbd5e1;
        }


        /* =====================================================
           PROFILE HEADER
        ===================================================== */

        .profile-sheet-header {
            display: flex;

            align-items: center;

            gap: 12px;

            padding:
                10px
                0
                18px;

            border-bottom:
                1px solid #eef2f7;
        }


        .profile-avatar-large {
            width: 52px;
            height: 52px;

            flex: 0 0 52px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 16px;

            color: #ffffff;

            background:
                linear-gradient(
                    135deg,
                    #3730a3,
                    #6366f1
                );

            font-size: 16px;

            font-weight: 800;

            box-shadow:
                0 8px 20px rgba(79, 70, 229, 0.20);
        }


        .profile-user-info {
            min-width: 0;

            flex: 1;
        }


        .profile-user-info h3 {
            margin: 0;

            color: #0f172a;

            font-size: 16px;

            font-weight: 800;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;
        }


        .profile-user-info p {
            margin:
                3px
                0
                0;

            color: #94a3b8;

            font-size: 11px;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;
        }


        /* =====================================================
           CLOSE BUTTON
        ===================================================== */

        .profile-sheet-close {
            width: 34px;
            height: 34px;

            flex: 0 0 34px;

            display: flex;

            align-items: center;
            justify-content: center;

            border: 0;

            border-radius: 10px;

            color: #64748b;

            background: #f1f5f9;

            cursor: pointer;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }


        .profile-sheet-close:active {
            transform: scale(0.92);

            background: #e2e8f0;
        }


        /* =====================================================
           PROFILE MENU
        ===================================================== */

        .profile-sheet-menu {
            padding-top: 8px;
        }


        .profile-menu-item {
            display: flex;

            align-items: center;

            gap: 12px;

            min-height: 62px;

            padding:
                8px
                4px;

            color: inherit;

            text-decoration: none !important;

            border-bottom:
                1px solid #f1f5f9;

            transition:
                background 0.2s ease;
        }


        .profile-menu-item:active {
            background: #f8fafc;
        }


        .profile-menu-icon {
            width: 40px;
            height: 40px;

            flex: 0 0 40px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            font-size: 14px;
        }


        .profile-icon-indigo {
            color: #4f46e5;

            background: #eef2ff;
        }


        .profile-icon-slate {
            color: #475569;

            background: #f1f5f9;
        }


        .profile-icon-rose {
            color: #e11d48;

            background: #fff1f2;
        }


        .profile-icon-teal {
            color: #0d9488;

            background: #ccfbf1;
        }


        .profile-menu-content {
            min-width: 0;

            flex: 1;

            display: flex;

            flex-direction: column;
        }


        .profile-menu-content strong {
            color: #1e293b;

            font-size: 13px;

            font-weight: 700;
        }


        .profile-menu-content small {
            margin-top: 2px;

            color: #94a3b8;

            font-size: 10px;
        }


        .profile-menu-arrow {
            color: #cbd5e1;

            font-size: 10px;

            padding-right: 4px;
        }


        /* =====================================================
           LOGOUT
        ===================================================== */

        .profile-logout-wrapper {
            padding-top: 15px;
        }


        .profile-logout-btn {
            width: 100%;

            min-height: 48px;

            display: flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            border:
                1px solid #ffe4e6;

            border-radius: 13px;

            color: #e11d48;

            background: #fff1f2;

            font-size: 13px;

            cursor: pointer;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }


        .profile-logout-btn:active {
            transform: scale(0.98);

            background: #ffe4e6;
        }

    }


    /* =========================================================
       TABLET + DESKTOP
       NEVER SHOW MOBILE FOOTER
    ========================================================= */

    @media (min-width: 768px) {

        .mobile-bottom-nav,
        .mobile-profile-overlay,
        .mobile-profile-sheet {
            display: none !important;
        }

    }

</style>


{{-- =========================================================
     MOBILE FOOTER JAVASCRIPT
========================================================= --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const profileTrigger =
        document.getElementById('mobileProfileTrigger');

    const profileSheet =
        document.getElementById('mobileProfileSheet');

    const profileOverlay =
        document.getElementById('mobileProfileOverlay');

    const profileClose =
        document.getElementById('mobileProfileClose');


    /* ---------------------------------------------------------
       Make sure required elements exist
    --------------------------------------------------------- */

    if (
        !profileTrigger ||
        !profileSheet ||
        !profileOverlay
    ) {
        return;
    }


    /* ---------------------------------------------------------
       Open profile sheet
    --------------------------------------------------------- */

    function openProfileSheet() {

        profileSheet.classList.add('is-open');

        profileOverlay.classList.add('is-open');

        profileTrigger.classList.add('active');

        profileTrigger.setAttribute(
            'aria-expanded',
            'true'
        );

        profileSheet.setAttribute(
            'aria-hidden',
            'false'
        );

        profileOverlay.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.style.overflow = 'hidden';
    }


    /* ---------------------------------------------------------
       Close profile sheet
    --------------------------------------------------------- */

    function closeProfileSheet() {

        profileSheet.classList.remove('is-open');

        profileOverlay.classList.remove('is-open');

        profileTrigger.classList.remove('active');

        profileTrigger.setAttribute(
            'aria-expanded',
            'false'
        );

        profileSheet.setAttribute(
            'aria-hidden',
            'true'
        );

        profileOverlay.setAttribute(
            'aria-hidden',
            'true'
        );

        document.body.style.overflow = '';
    }


    /* ---------------------------------------------------------
       Profile button
    --------------------------------------------------------- */

    profileTrigger.addEventListener(
        'click',
        function () {

            if (
                profileSheet.classList.contains('is-open')
            ) {

                closeProfileSheet();

            } else {

                openProfileSheet();

            }

        }
    );


    /* ---------------------------------------------------------
       Close button
    --------------------------------------------------------- */

    if (profileClose) {

        profileClose.addEventListener(
            'click',
            closeProfileSheet
        );

    }


    /* ---------------------------------------------------------
       Overlay click
    --------------------------------------------------------- */

    profileOverlay.addEventListener(
        'click',
        closeProfileSheet
    );


    /* ---------------------------------------------------------
       ESC key
    --------------------------------------------------------- */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                profileSheet.classList.contains('is-open')
            ) {

                closeProfileSheet();

            }

        }
    );


    /* ---------------------------------------------------------
       Close after navigation
    --------------------------------------------------------- */

    profileSheet
        .querySelectorAll('a')
        .forEach(function (link) {

            link.addEventListener(
                'click',
                function () {

                    closeProfileSheet();

                }
            );

        });


    /* ---------------------------------------------------------
       Swipe down to close
    --------------------------------------------------------- */

    let touchStartY = 0;

    profileSheet.addEventListener(
        'touchstart',
        function (event) {

            if (
                event.touches &&
                event.touches.length
            ) {

                touchStartY =
                    event.touches[0].clientY;

            }

        },
        {
            passive: true
        }
    );


    profileSheet.addEventListener(
        'touchend',
        function (event) {

            if (
                event.changedTouches &&
                event.changedTouches.length
            ) {

                const touchEndY =
                    event.changedTouches[0].clientY;

                const distance =
                    touchEndY - touchStartY;

                if (distance > 80) {

                    closeProfileSheet();

                }

            }

        },
        {
            passive: true
        }
    );


    /* ---------------------------------------------------------
       Responsive resize
    --------------------------------------------------------- */

    window.addEventListener(
        'resize',
        function () {

            if (window.innerWidth >= 768) {

                closeProfileSheet();

            }

        }
    );

});

</script>

@endpush