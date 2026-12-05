<header class="top-header">

    <!-- Mobile / Tablet menu button -->
    <button
        id="sidebarToggle"
        class="sidebar-toggle-btn"
        type="button"
        aria-label="Toggle menu"
        aria-controls="mainSidebar"
        aria-expanded="false"
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    </button>

    <!-- Logo -->
    <div class="logo-container">
        <img
            src="{{ asset('img/destinationads.png') }}"
            alt="DestinationAds Logo"
            class="logo"
        >
    </div>

    <!-- Weather + Scene + Theme controls (now INSIDE the header, no longer fixed over it) -->
    <div class="header-controls">

        <div class="weather-status" role="status" aria-live="polite">
            <span id="weatherIcon" aria-hidden="true">🌤️</span>
            <span id="weatherText">Checking live weather…</span>
            <button type="button" id="weatherAutoToggle" class="weather-auto-toggle"
                    aria-pressed="true" title="Toggle automatic weather scene">
                <span class="wt-long">Auto Weather: </span><span id="weatherState">ON</span>
            </button>
        </div>

        <div class="scene-picker">
            <button type="button" id="sceneBtn" class="scene-btn" aria-haspopup="true" aria-expanded="false">
                ✨ <span class="scene-btn-label">Scenes</span>
            </button>
            <ul id="sceneMenu" class="scene-menu">
                <li data-scene="none">🚫 None</li>
                <li data-scene="winter">❄️ Winter Cabin</li>
                <li data-scene="summer">☀️ Summer Meadow</li>
                <li data-scene="forest">🌲 Misty Forest</li>
                <li data-scene="autumn">🍂 Autumn</li>
                <li data-scene="rain">⛈️ Rain Storm</li>
                <li data-scene="night">🌙 Starry Night</li>
                <li data-scene="sunset">🌅 Sunset</li>
                {{-- <li data-scene="halloween">🎃 Halloween</li> --}}
            </ul>
        </div>

        <div class="theme-selector">
            <select id="themeSelector" class="form-select" aria-label="Choose color theme">
                <option value="light">☀️ Light</option>
                <option value="ocean">🌊 Ocean Blue</option>
                <option value="purple">💜 Purple Night</option>
                <option value="cyber">🤖 Cyber Neon</option>
                <option value="red">🔥 Crimson Red</option>
                <option value="gold">🏆 Gold Premium</option>
                <option value="coffee">☕ Coffee</option>
                <option value="lavender">🪻 Lavender</option>
                <option value="midnight">🌌 Midnight</option>
                {{-- <option value="halloween">🎃 Halloween</option> --}}
            </select>
        </div>

    </div>

</header>

<!-- Mobile sidebar overlay -->
<div id="sidebarOverlay" class="sidebar-overlay" aria-hidden="true"></div>

<style>
    /* =========================================================
       HEADER
    ========================================================= */
    .top-header {
        position: sticky;
        top: 0;
        z-index: 1200;
        height: 65px;
        background-color: var(--card-bg, #fff);
        border-bottom: 1px solid var(--border, #e5e7eb);
        color: var(--text, #111);
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 12px;
    }

    /* Frosted header when a scene is active */
    body[data-scene] .top-header {
        background: color-mix(in srgb, var(--card-bg) 82%, transparent);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .sidebar-toggle-btn {
        display: none;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid var(--border, #e5e7eb);
        border-radius: 10px;
        background: var(--card-bg, #fff);
        color: var(--text, #111);
        cursor: pointer;
        flex-shrink: 0;
        -webkit-tap-highlight-color: transparent;
        transition: background .25s ease, color .25s ease;
    }
    .sidebar-toggle-btn:hover {
        background: color-mix(in srgb, var(--primary, #6366f1) 10%, var(--card-bg, #fff));
        color: var(--primary, #6366f1);
    }
    .sidebar-toggle-btn:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }
    .sidebar-toggle-btn svg { width: 20px; height: 20px; pointer-events: none; }

    .logo-container {
        display: flex;
        align-items: center;
        min-width: 0;          /* lets the logo shrink instead of overflowing */
        flex: 0 1 auto;
        height: 100%;
    }
    .logo {
        display: block;
        height: 55px;
        width: 150px;
        max-width: 100%;
        object-fit: contain;
    }

    /* =========================================================
       CONTROLS (weather / scenes / theme)
    ========================================================= */
    .header-controls {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .weather-status {
        display: flex; align-items: center; gap: 7px; min-height: 42px;
        padding: 5px 8px; border: 1px solid var(--border); border-radius: 10px;
        background: var(--card-bg); color: var(--text); font-size: 12px;
    }
    #weatherIcon { font-size: 18px; line-height: 1; }
    #weatherText { max-width: 145px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .weather-auto-toggle {
        padding: 5px 8px; border: 1px solid var(--border); border-radius: 7px;
        background: var(--primary); color: var(--card-bg); font-size: 11px;
        font-weight: 700; white-space: nowrap; cursor: pointer;
    }
    .weather-auto-toggle:focus-visible,
    .scene-btn:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

    .scene-picker { position: relative; }
    .scene-btn {
        height: 42px; padding: 0 14px; border-radius: 10px;
        border: 1px solid var(--border); background: var(--card-bg); color: var(--text);
        cursor: pointer; font-weight: 600; white-space: nowrap; transition: .25s;
    }
    .scene-btn:hover { border-color: var(--primary); color: var(--primary); }

    .scene-menu {
        position: absolute; top: calc(100% + 8px); right: 0;
        min-width: 190px; max-height: 70vh; overflow-y: auto;
        margin: 0; padding: 6px; list-style: none;
        background: var(--card-bg); color: var(--text);
        border: 1px solid var(--border); border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .25);
        opacity: 0; visibility: hidden; transform: translateY(-6px);
        transition: .2s ease; z-index: 5;
    }
    .scene-menu.open { opacity: 1; visibility: visible; transform: none; }
    .scene-menu li { padding: 9px 12px; border-radius: 8px; cursor: pointer; font-size: 14px; }
    .scene-menu li:hover { background: color-mix(in srgb, var(--primary) 16%, transparent); }
    .scene-menu li.active { color: var(--primary); font-weight: 700; }

    .theme-selector { width: 170px; }
    .theme-selector select {
        width: 100%; height: 42px; border-radius: 10px;
        border: 1px solid var(--border); background-color: var(--card-bg);
        color: var(--text); padding-top: 0; padding-bottom: 0;
    }

    /* =========================================================
       OVERLAY (hidden on desktop)
    ========================================================= */
    .sidebar-overlay { display: none; }

    /* =========================================================
       TABLET + MOBILE  (<= 992px)
    ========================================================= */
    @media (max-width: 992px) {

        .sidebar-toggle-btn { display: flex; }
        #weatherText { display: none; }

        .sidebar-overlay {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1290;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .25s ease, visibility .25s ease;
        }
        .sidebar-overlay.active { opacity: 1; visibility: visible; pointer-events: auto; }

        /* Sidebar becomes a slide-in drawer */
        #mainSidebar,
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            max-width: 85vw;
            height: 100vh;
            height: 100dvh;
            overflow-y: auto;
            z-index: 1300;
            transform: translateX(-100%);
            visibility: hidden;
            transition: transform .3s ease, visibility .3s ease;
            background: var(--sidebar-bg, #fff);
            color: var(--sidebar-text, #111);
        }
        #mainSidebar.is-open,
        .sidebar.is-open {
            transform: translateX(0);
            visibility: visible;
        }

        /* Drawer must stay solid even when a scene is active */
        body[data-scene] #mainSidebar,
        body[data-scene] .sidebar { background: var(--sidebar-bg, #fff); }
    }

    /* =========================================================
       COMPACT (<= 768px)
    ========================================================= */
    @media (max-width: 768px) {
        .wt-long { display: none; }
        .scene-btn-label { display: none; }
        .theme-selector { width: 118px; }
        .logo { width: 110px; }
    }

    /* =========================================================
       SMALL MOBILE (<= 576px)
    ========================================================= */
    @media (max-width: 576px) {
        .top-header { height: 56px; padding: 0 8px; gap: 6px; }

        .sidebar-toggle-btn { width: 38px; height: 38px; border-radius: 9px; }
        .sidebar-toggle-btn svg { width: 19px; height: 19px; }

        .logo { height: 40px; width: 90px; }

        .header-controls { gap: 5px; }
        .weather-status { min-height: 36px; gap: 4px; padding: 3px 5px; }
        #weatherIcon { font-size: 16px; }
        .weather-auto-toggle { padding: 4px 6px; }

        .scene-btn { height: 36px; padding: 0 9px; }

        .theme-selector { width: 92px; }
        .theme-selector select {
            height: 36px; font-size: 12px;
            padding: 0 20px 0 7px;
            background-position: right 5px center;
            background-size: 11px;
        }
    }

    body.sidebar-open { overflow: hidden; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggleButton = document.getElementById('sidebarToggle');
    const sidebar      = document.getElementById('mainSidebar') || document.querySelector('.sidebar');
    const overlay      = document.getElementById('sidebarOverlay');

    if (!toggleButton || !sidebar) {
        console.warn('Sidebar toggle: #sidebarToggle or the sidebar (#mainSidebar / .sidebar) was not found.');
        return;
    }

    function openSidebar() {
        sidebar.classList.add('is-open');
        overlay && overlay.classList.add('active');
        document.body.classList.add('sidebar-open');
        toggleButton.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        sidebar.classList.remove('is-open');
        overlay && overlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');
        toggleButton.setAttribute('aria-expanded', 'false');
    }

    toggleButton.addEventListener('click', function (e) {
        e.stopPropagation();
        sidebar.classList.contains('is-open') ? closeSidebar() : openSidebar();
    });

    overlay && overlay.addEventListener('click', closeSidebar);

    // Close after tapping a link inside the sidebar (mobile / tablet)
    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 992) closeSidebar();
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar.classList.contains('is-open')) closeSidebar();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) closeSidebar();
    });
});

/* Service worker / push check.
   `await` must live inside an async function, otherwise the whole
   <script> fails with a SyntaxError and the menu never works. */
(async function () {
    try {
        if (!('serviceWorker' in navigator)) return;
        const reg = await navigator.serviceWorker.getRegistration();
        const old = await reg?.pushManager?.getSubscription();
        // use `old` here if needed
    } catch (err) {
        console.warn('Service worker check failed:', err);
    }
})();
</script>