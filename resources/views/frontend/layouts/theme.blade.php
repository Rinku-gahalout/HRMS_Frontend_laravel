{{--
=====================================================================
 THEME FILE  (resources/views/frontend/layouts/theme.blade.php)
 Everything about themes lives here:
   1. Early theme apply (no flash on page load)
   2. CSS themes (light, ocean, ... halloween)
   3. THEME CONFIG  -> date based themes (add / remove / re-date here)
   4. THEME RULES   -> priority resolver (weather + date + time)
   5. Scene engine  -> canvas scenes (winter, rain, halloween ...)
 Include it ONCE inside <head> of app.blade.php:
   @include('frontend.layouts.theme')
=====================================================================
--}}

{{-- 1. Apply the saved theme before first paint --}}
<script>
    (function() {
        try {
            document.documentElement.setAttribute('data-theme', localStorage.getItem('theme') || 'light');
        } catch (e) {}
    })();
</script>

{{-- 2. CSS THEMES --}}
<style>
        /* =========================
           THEMES
        ========================= */

        :root,
        [data-theme="light"] {
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #1f2937;
            --border: #e5e7eb;

            --primary: #6366f1;
            --secondary: #06b6d4;

            --success: #22c55e;
            --danger: #ef4444;
            --warning: #f59e0b;

            --sidebar-bg: #ffffff;
            --sidebar-text: #1f2937;
        }

        [data-theme="ocean"] {
            --bg: #082f49;
            --card-bg: #0c4a6e;
            --text: #ffffff;
            --border: #38bdf8;

            --primary: #38bdf8;
            --secondary: #0ea5e9;

            --success: #22c55e;
            --danger: #ef4444;
            --warning: #fbbf24;

            --sidebar-bg: #083344;
            --sidebar-text: #ffffff;
        }

        [data-theme="purple"] {
            --bg: #2e1065;
            --card-bg: #4c1d95;
            --text: #ffffff;
            --border: #a855f7;

            --primary: #a855f7;
            --secondary: #c084fc;

            --success: #4ade80;
            --danger: #f87171;
            --warning: #fbbf24;

            --sidebar-bg: #3b0764;
            --sidebar-text: #ffffff;
        }

        [data-theme="cyber"] {
            --bg: #000000;
            --card-bg: #111827;
            --text: #00ff88;
            --border: #00ff88;

            --primary: #00ff88;
            --secondary: #00e5ff;

            --success: #00ff88;
            --danger: #ff0044;
            --warning: #ffff00;

            --sidebar-bg: #050505;
            --sidebar-text: #00ff88;
        }

        [data-theme="red"] {
            --bg: #450a0a;
            --card-bg: #991b1b;
            --text: #ffffff;
            --border: #ef4444;

            --primary: #ef4444;
            --secondary: #f87171;

            --success: #22c55e;
            --danger: #dc2626;
            --warning: #f59e0b;

            --sidebar-bg: #7f1d1d;
            --sidebar-text: #ffffff;
        }

        [data-theme="gold"] {
            --bg: #451a03;
            --card-bg: #92400e;
            --text: #fef3c7;
            --border: #fbbf24;

            --primary: #fbbf24;
            --secondary: #f59e0b;

            --success: #84cc16;
            --danger: #ef4444;
            --warning: #facc15;

            --sidebar-bg: #78350f;
            --sidebar-text: #fef3c7;
        }

        [data-theme="coffee"] {
            --bg: #2f1b16;
            --card-bg: #754133;
            --text: #fdf7f3;
            --border: #b07a68;

            --primary: #904d38;
            --secondary: #b66a52;

            --success: #65a30d;
            --danger: #dc2626;
            --warning: #f59e0b;

            --sidebar-bg: #241410;
            --sidebar-text: #fdf7f3;
        }

        [data-theme="lavender"] {
            --bg: #312e81;
            --card-bg: #6366f1;
            --text: #ffffff;
            --border: #c4b5fd;

            --primary: #c4b5fd;
            --secondary: #a78bfa;

            --success: #4ade80;
            --danger: #f87171;
            --warning: #facc15;

            --sidebar-bg: #4338ca;
            --sidebar-text: #ffffff;
        }

        [data-theme="midnight"] {
            --bg: #020617;
            --card-bg: #0f172a;
            --text: #e2e8f0;
            --border: #475569;

            --primary: #38bdf8;
            --secondary: #818cf8;

            --success: #22c55e;
            --danger: #ef4444;
            --warning: #f59e0b;

            --sidebar-bg: #020617;
            --sidebar-text: #e2e8f0;
        }

        /* Halloween UI theme (pumpkin orange on deep violet) */
        [data-theme="halloween"] {
            --bg: #12051f;
            --card-bg: #241033;
            --text: #ffe9d2;
            --border: #ff7a1a;

            --primary: #ff7a1a;
            --secondary: #a855f7;

            --success: #84cc16;
            --danger: #ef4444;
            --warning: #fbbf24;

            --sidebar-bg: #0d0316;
            --sidebar-text: #ffe9d2;
        }

        /* =========================
           SCENE CANVAS
        ========================= */
        .scene-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        /* =========================
           WHEN A SCENE IS ACTIVE
        ========================= */
        body[data-scene] .main-content {
            background: transparent;
        }

        body[data-scene] .main-content h1 {
            color: #fff;
            text-shadow: 0 2px 14px rgba(0, 0, 0, .6);
        }

        body[data-scene="halloween"] .main-content h1 {
            color: #ffe3bd;
            text-shadow: 0 0 18px rgba(255, 122, 26, .55), 0 2px 12px rgba(0, 0, 0, .8);
        }

        @media (min-width: 993px) {
            body[data-scene] .sidebar {
                background: color-mix(in srgb, var(--sidebar-bg) 88%, transparent);
            }
        }

        /* Apply theme to common cards */
        .card,
        .glass,
        .table,
        .modal-content {
            background: var(--card-bg);
            color: var(--text);
        }



        /* =====================================================================
           🎃 HALLOWEEN THEME — applied to EVERY page and component
           Active whenever <html data-theme="halloween"> is set.
        ===================================================================== */

        [data-theme="halloween"] {
            color-scheme: dark;
            --hw-orange: #ff7a1a;
            --hw-glow: 255, 122, 26;
            --hw-violet: 168, 85, 247;
            --hw-cream: #ffe3bd;
            --hw-panel: linear-gradient(160deg, rgba(52, 20, 78, .86), rgba(22, 8, 36, .92));
        }

        [data-theme="halloween"] body {
            background:
                radial-gradient(ellipse 60% 45% at 15% 0%, rgba(120, 40, 170, .55), transparent 70%),
                radial-gradient(ellipse 55% 40% at 95% 100%, rgba(200, 80, 10, .38), transparent 70%),
                radial-gradient(ellipse 40% 30% at 50% 55%, rgba(80, 20, 110, .35), transparent 70%),
                #12051f;
            background-attachment: fixed;
        }

        [data-theme="halloween"] .main-content {
            background: transparent;
        }

        [data-theme="halloween"] body::before {
            content: "";
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            height: 180px;
            z-index: -1;
            pointer-events: none;
            background: linear-gradient(to top, rgba(255, 122, 26, .16), transparent);
        }

        [data-theme="halloween"] ::selection {
            background: var(--hw-orange);
            color: #1a0826;
        }

        [data-theme="halloween"] .main-content h1 {
            color: var(--hw-cream);
            text-shadow: 0 0 18px rgba(var(--hw-glow), .55), 0 2px 12px rgba(0, 0, 0, .8);
        }

        [data-theme="halloween"] .glass h3,
        [data-theme="halloween"] .modal-title {
            color: #ffb366;
            text-shadow: 0 0 12px rgba(var(--hw-glow), .35);
        }

        [data-theme="halloween"] .glass,
        [data-theme="halloween"] .att {
            position: relative;
            background: var(--hw-panel);
            color: var(--text);
            border: 1px solid rgba(var(--hw-glow), .45);
            box-shadow:
                0 0 0 1px rgba(var(--hw-glow), .08),
                0 12px 30px rgba(0, 0, 0, .5),
                inset 0 1px 0 rgba(255, 210, 160, .12);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        [data-theme="halloween"] .glass::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 18px;
            right: 18px;
            height: 2px;
            border-radius: 2px;
            pointer-events: none;
            background: linear-gradient(90deg, transparent, var(--hw-orange), rgb(var(--hw-violet)), var(--hw-orange), transparent);
            box-shadow: 0 0 12px rgba(var(--hw-glow), .8);
            opacity: .85;
        }

        [data-theme="halloween"] .glass:hover {
            border-color: rgba(var(--hw-glow), .8);
            box-shadow:
                0 0 0 1px rgba(var(--hw-glow), .25),
                0 0 28px rgba(var(--hw-glow), .35),
                0 14px 34px rgba(0, 0, 0, .55),
                inset 0 1px 0 rgba(255, 210, 160, .18);
        }

        [data-theme="halloween"] .card {
            border: 1px solid rgba(255, 190, 120, .35);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .5), inset 0 1px 0 rgba(255, 255, 255, .18);
            text-shadow: 0 2px 8px rgba(0, 0, 0, .4);
        }

        [data-theme="halloween"] .card:hover {
            box-shadow: 0 0 30px rgba(var(--hw-glow), .45), 0 16px 32px rgba(0, 0, 0, .55);
        }

        [data-theme="halloween"] .attendance-card {
            background: linear-gradient(135deg, #ff8a2a, #c2410c 70%, #7c2d12);
        }

        [data-theme="halloween"] .leave-card {
            background: linear-gradient(135deg, #a855f7, #6d28d9 65%, #3b0764);
        }

        [data-theme="halloween"] .policy-card {
            background: linear-gradient(135deg, #84cc16, #4d7c0f 65%, #1a2e05);
        }

        [data-theme="halloween"] .holiday-card {
            background: linear-gradient(135deg, #f43f5e, #9f1239 65%, #4c0519);
        }

        [data-theme="halloween"] .card-icon {
            filter: drop-shadow(0 0 10px rgba(255, 220, 160, .55));
        }

        /* ---------- Calendar ---------- */
        [data-theme="halloween"] .calendar-header button {
            background: rgba(var(--hw-glow), .1);
            border-color: rgba(var(--hw-glow), .5);
            color: var(--hw-cream);
        }

        [data-theme="halloween"] .calendar-header button:hover {
            background: var(--hw-orange);
            color: #1a0826;
            box-shadow: 0 0 16px rgba(var(--hw-glow), .7);
        }

        [data-theme="halloween"] .calendar-header span {
            color: var(--hw-cream);
            text-shadow: 0 0 14px rgba(var(--hw-glow), .5);
        }

        [data-theme="halloween"] .weekdays span {
            color: #ffb366;
            opacity: .85;
        }

        [data-theme="halloween"] .day {
            color: var(--hw-cream);
            background-color: rgba(255, 255, 255, .04);
        }

        [data-theme="halloween"] .day:hover {
            box-shadow: 0 0 14px rgba(var(--hw-glow), .65);
        }

        [data-theme="halloween"] .day.present,
        [data-theme="halloween"] .day.absent,
        [data-theme="halloween"] .day.half,
        [data-theme="halloween"] .day.leave,
        [data-theme="halloween"] .day.late,
        [data-theme="halloween"] .day.early-leave,
        [data-theme="halloween"] .day.short-leave,
        [data-theme="halloween"] .day.late-early-out,
        [data-theme="halloween"] .day.holiday {
            color: #fff;
            text-shadow: 0 1px 4px rgba(0, 0, 0, .5);
            box-shadow: 0 0 10px rgba(0, 0, 0, .35);
        }

        [data-theme="halloween"] .day.present { background-color: #22c55e; }
        [data-theme="halloween"] .day.absent { background-color: #ef4444; }
        [data-theme="halloween"] .day.half { background-color: #f59e0b; }
        [data-theme="halloween"] .day.leave { background-color: #008080; }
        [data-theme="halloween"] .day.late { background-color: rgb(116, 0, 145); }
        [data-theme="halloween"] .day.early-leave { background-color: #3b82f6; }
        [data-theme="halloween"] .day.short-leave { background-color: #ec4899; }
        [data-theme="halloween"] .day.late-early-out { background-color: #7c3aed; }
        [data-theme="halloween"] .day.holiday { background-color: #14b8a6; }

        [data-theme="halloween"] .day.weekend {
            background: rgba(168, 85, 247, .16);
            color: #d8b4fe;
        }

        [data-theme="halloween"] .day.today {
            border-color: var(--hw-orange);
            box-shadow: 0 0 0 3px rgba(var(--hw-glow), .25), 0 0 18px rgba(var(--hw-glow), .8);
            animation: hw-today-pulse 2.4s ease-in-out infinite;
        }

        @keyframes hw-today-pulse {
            50% {
                box-shadow: 0 0 0 5px rgba(var(--hw-glow), .12), 0 0 26px rgba(var(--hw-glow), .95);
            }
        }

        [data-theme="halloween"] .legend-item {
            background: rgba(255, 255, 255, .05);
            border-color: rgba(var(--hw-glow), .3);
            color: var(--text);
        }

        [data-theme="halloween"] .attendance-tooltip {
            background: linear-gradient(160deg, #3b1256, #1a0826) !important;
            border: 1px solid rgba(var(--hw-glow), .7);
            box-shadow: 0 0 24px rgba(var(--hw-glow), .4), 0 16px 36px rgba(0, 0, 0, .6);
            color: var(--hw-cream);
        }

        [data-theme="halloween"] .tooltip-title {
            color: #ffb366;
            border-bottom-color: rgba(var(--hw-glow), .35);
        }

        [data-theme="halloween"] .tooltip-label {
            color: #e9d5ff;
        }

        /* ---------- Leaves tiles & Deduction tiles ---------- */
        [data-theme="halloween"] .leave-stat {
            background: rgba(255, 255, 255, .04);
            border-color: rgba(var(--hw-glow), .28);
            transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease;
        }

        [data-theme="halloween"] .leave-stat:hover {
            border-color: rgba(var(--hw-glow), .7);
            box-shadow: 0 0 16px rgba(var(--hw-glow), .3);
            transform: translateY(-2px);
        }

        [data-theme="halloween"] .leave-stat.is-key {
            background: linear-gradient(135deg, rgba(var(--hw-glow), .22), rgba(var(--hw-violet), .16));
            border-color: rgba(var(--hw-glow), .75);
            box-shadow: 0 0 18px rgba(var(--hw-glow), .25);
        }

        [data-theme="halloween"] .leave-stat-label {
            color: #e9d5ff;
            opacity: .8;
        }

        [data-theme="halloween"] .leave-stat-value {
            color: #ffd9a8;
            text-shadow: 0 0 12px rgba(var(--hw-glow), .45);
        }

        [data-theme="halloween"] .leaves-link {
            color: #ffb366;
        }

        /* ---------- Deductions dropdown ---------- */
        [data-theme="halloween"] .dw-toggle {
            background: rgba(var(--hw-glow), .1);
            border-color: rgba(var(--hw-glow), .5);
            color: var(--hw-cream);
        }

        [data-theme="halloween"] .dw-toggle:hover {
            background: var(--hw-orange);
            color: #1a0826;
            box-shadow: 0 0 16px rgba(var(--hw-glow), .6);
        }

        [data-theme="halloween"] .dw-block + .dw-block,
        [data-theme="halloween"] .dw-row {
            border-color: rgba(var(--hw-glow), .22);
        }

        [data-theme="halloween"] .dw-title {
            color: #ffb366;
        }

        [data-theme="halloween"] .dw-row.is-key {
            background: linear-gradient(135deg, rgba(var(--hw-glow), .22), rgba(var(--hw-violet), .16));
            border-color: rgba(var(--hw-glow), .75);
            box-shadow: 0 0 16px rgba(var(--hw-glow), .25);
        }

        [data-theme="halloween"] .dw-row.is-key .dw-value {
            color: #ffd9a8;
        }

        [data-theme="halloween"] .dw-bar {
            background: rgba(255, 255, 255, .1);
        }

        [data-theme="halloween"] .dw-bar-work {
            background: linear-gradient(90deg, #65a30d, #a3e635);
            box-shadow: 0 0 10px rgba(163, 230, 53, .5);
        }

        [data-theme="halloween"] .dw-bar-break {
            background: linear-gradient(90deg, #f59e0b, #ff7a1a);
        }

        /* ---------- Attendance dial & button ---------- */
        [data-theme="halloween"] .att.is-in {
            border-color: rgba(163, 230, 53, .7);
            box-shadow: 0 0 0 3px rgba(163, 230, 53, .12), 0 0 30px rgba(163, 230, 53, .25), 0 12px 30px rgba(0, 0, 0, .5);
        }

        [data-theme="halloween"] .att-track {
            stroke: rgba(var(--hw-glow), .16);
        }

        [data-theme="halloween"] .att-progress {
            stroke: var(--hw-orange);
            filter: drop-shadow(0 0 6px rgba(var(--hw-glow), .9));
        }

        [data-theme="halloween"] .att.is-in .att-progress {
            stroke: #a3e635;
            filter: drop-shadow(0 0 6px rgba(163, 230, 53, .9));
        }

        [data-theme="halloween"] .att-tick {
            stroke: rgba(255, 255, 255, .15);
        }

        [data-theme="halloween"] .att-tick.lit {
            stroke: var(--hw-orange);
        }

        [data-theme="halloween"] .att.is-in .att-tick.lit {
            stroke: #a3e635;
        }

        [data-theme="halloween"] .att-time {
            color: var(--hw-cream);
            text-shadow: 0 0 18px rgba(var(--hw-glow), .6);
        }

        [data-theme="halloween"] .att-pill {
            background: rgba(255, 255, 255, .06);
            border-color: rgba(var(--hw-glow), .4);
            color: var(--hw-cream);
        }

        [data-theme="halloween"] .att.is-in .att-pill {
            background: rgba(163, 230, 53, .15);
            border-color: rgba(163, 230, 53, .6);
        }

        [data-theme="halloween"] .att.is-done .att-pill {
            background: rgba(var(--hw-violet), .2);
            border-color: rgba(var(--hw-violet), .6);
        }

        [data-theme="halloween"] .att-stats {
            background: rgba(255, 255, 255, .04);
            border-color: rgba(var(--hw-glow), .3);
        }

        [data-theme="halloween"] .att-stats > div + div {
            border-left-color: rgba(var(--hw-glow), .3);
        }

        [data-theme="halloween"] .att-stats dt {
            color: #e9d5ff;
        }

        [data-theme="halloween"] .att-stats dd {
            color: var(--hw-cream);
        }

        [data-theme="halloween"] .att-btn.in {
            background: linear-gradient(135deg, #ff7a1a, #c2410c 60%, #7c2d12);
            box-shadow: 0 0 20px rgba(var(--hw-glow), .45);
        }

        [data-theme="halloween"] .att-btn.out {
            background: linear-gradient(135deg, #84cc16, #3f6212);
            box-shadow: 0 0 20px rgba(132, 204, 22, .4);
        }

        [data-theme="halloween"] .att-btn.done {
            background: rgba(255, 255, 255, .1);
            color: var(--hw-cream);
            box-shadow: none;
        }

        /* ---------- Modal ---------- */
        [data-theme="halloween"] .modal-content {
            background: var(--hw-panel);
            border: 1px solid rgba(var(--hw-glow), .65);
            box-shadow: 0 0 40px rgba(var(--hw-glow), .35), 0 20px 50px rgba(0, 0, 0, .7);
        }

        [data-theme="halloween"] .modal-header,
        [data-theme="halloween"] .modal-footer {
            border-color: rgba(var(--hw-glow), .3);
        }

        [data-theme="halloween"] .btn-close {
            filter: invert(1) grayscale(1) brightness(1.6);
        }

        [data-theme="halloween"] .modal-backdrop {
            --bs-backdrop-bg: #0a0213;
            --bs-backdrop-opacity: .75;
        }

        [data-theme="halloween"] .btn-danger {
            background: linear-gradient(135deg, #ef4444, #991b1b);
            border-color: transparent;
        }

        [data-theme="halloween"] .btn-secondary {
            background: rgba(255, 255, 255, .1);
            border-color: rgba(var(--hw-glow), .4);
            color: var(--hw-cream);
        }

        /* ---------- Header ---------- */
        [data-theme="halloween"] .top-header {
            background: linear-gradient(180deg, rgba(34, 12, 52, .96), rgba(18, 6, 30, .94));
            border-bottom: 1px solid rgba(var(--hw-glow), .55);
            box-shadow: 0 4px 24px rgba(var(--hw-glow), .18);
        }

        [data-theme="halloween"] body[data-scene] .top-header {
            background: rgba(24, 8, 38, .72);
        }

        [data-theme="halloween"] .weather-status,
        [data-theme="halloween"] .scene-btn,
        [data-theme="halloween"] .theme-selector select,
        [data-theme="halloween"] .sidebar-toggle-btn {
            background: rgba(255, 255, 255, .05);
            border-color: rgba(var(--hw-glow), .45);
            color: var(--hw-cream);
        }

        [data-theme="halloween"] .scene-btn:hover,
        [data-theme="halloween"] .sidebar-toggle-btn:hover {
            background: rgba(var(--hw-glow), .2);
            box-shadow: 0 0 14px rgba(var(--hw-glow), .45);
        }

        [data-theme="halloween"] .weather-auto-toggle {
            background: linear-gradient(135deg, #ff7a1a, #c2410c);
            color: #1a0826;
        }

        [data-theme="halloween"] .scene-menu {
            background: #1a0826;
            border-color: rgba(var(--hw-glow), .55);
            box-shadow: 0 0 28px rgba(var(--hw-glow), .3), 0 12px 30px rgba(0, 0, 0, .6);
        }

        [data-theme="halloween"] .scene-menu li:hover {
            background: rgba(var(--hw-glow), .22);
        }

        /* ---------- Sidebar ---------- */
        [data-theme="halloween"] .sidebar {
            background: linear-gradient(180deg, #14061f, #0b0212 80%);
            border-right: 1px solid rgba(var(--hw-glow), .45);
            box-shadow: 6px 0 28px rgba(var(--hw-glow), .1);
        }

        [data-theme="halloween"] .profile-card {
            background: var(--hw-panel);
            border-color: rgba(var(--hw-glow), .5);
        }

        [data-theme="halloween"] .profile-banner {
            background:
                radial-gradient(circle at 18% 120%, rgba(255, 220, 160, .3) 0 28%, transparent 29%),
                radial-gradient(circle at 88% -10%, rgba(255, 220, 160, .25) 0 24%, transparent 25%),
                linear-gradient(135deg, #ff7a1a, #7c2d12 55%, #5b21b6);
        }

        [data-theme="halloween"] .avatar-ring {
            background: conic-gradient(from 180deg, #ff7a1a, #a855f7, #84cc16, #ff7a1a);
            box-shadow: 0 0 0 4px #241033, 0 0 20px rgba(var(--hw-glow), .55);
        }

        [data-theme="halloween"] .status-dot {
            background: #a3e635;
            box-shadow: 0 0 10px #a3e635;
        }

        [data-theme="halloween"] .badge-id {
            background: rgba(var(--hw-glow), .22);
            color: #ffd9a8;
        }

        [data-theme="halloween"] .break-chip {
            background: linear-gradient(135deg, rgba(var(--hw-glow), .16), rgba(var(--hw-violet), .12));
            border-color: rgba(var(--hw-glow), .45);
        }

        [data-theme="halloween"] .menu-search input,
        [data-theme="halloween"] .menu-search kbd {
            background: rgba(255, 255, 255, .05);
            border-color: rgba(var(--hw-glow), .35);
            color: var(--hw-cream);
        }

        [data-theme="halloween"] .menu li.active a,
        [data-theme="halloween"] .menu li a:hover {
            background: linear-gradient(90deg, rgba(var(--hw-glow), .26), rgba(var(--hw-violet), .1));
            color: #ffd9a8;
        }

        [data-theme="halloween"] .menu li.active a .nav-ico,
        [data-theme="halloween"] .menu li a:hover .nav-ico {
            background: rgba(var(--hw-glow), .35);
            color: #fff;
            box-shadow: 0 0 14px rgba(var(--hw-glow), .55);
        }

        [data-theme="halloween"] .tear-line::before,
        [data-theme="halloween"] .tear-line::after {
            background: #0d0316;
        }

        [data-theme="halloween"] .logout-btn {
            background: linear-gradient(135deg, #ef4444, #ff7a1a);
            box-shadow: 0 0 18px rgba(239, 68, 68, .35);
        }

        /* ---------- Scrollbars ---------- */
        [data-theme="halloween"] ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #ff7a1a, #7c3aed);
            border-radius: 10px;
        }

        [data-theme="halloween"] ::-webkit-scrollbar-track {
            background: #12051f;
        }

        /* ---------- Motion preferences ---------- */
        @media (prefers-reduced-motion: reduce) {
            [data-theme="halloween"] .day.today {
                animation: none;
            }
        }

        /* =====================================================================
           🪔 DIWALI THEME (gold on deep maroon) — active when data-theme="diwali"
        ===================================================================== */
        [data-theme="diwali"] {
            color-scheme: dark;
            --bg: #1a0510;
            --card-bg: #3a0f1f;
            --text: #fff1d6;
            --border: #f59e0b;

            --primary: #f59e0b;
            --secondary: #ef4444;

            --success: #84cc16;
            --danger: #ef4444;
            --warning: #fcd34d;

            --sidebar-bg: #2b0a17;
            --sidebar-text: #fff1d6;

            --dw-gold: #fbbf24;
            --dw-glow: 251, 146, 36;
            --dw-cream: #ffe9b8;
            --dw-panel: linear-gradient(160deg, rgba(92, 18, 40, .88), rgba(38, 8, 22, .93));
        }

        [data-theme="diwali"] body {
            background:
                radial-gradient(ellipse 60% 45% at 15% 0%, rgba(160, 40, 80, .5), transparent 70%),
                radial-gradient(ellipse 55% 40% at 95% 100%, rgba(230, 120, 20, .35), transparent 70%),
                #1a0510;
            background-attachment: fixed;
        }

        [data-theme="diwali"] .main-content {
            background: transparent;
        }

        [data-theme="diwali"] ::selection {
            background: var(--dw-gold);
            color: #2b0a17;
        }

        [data-theme="diwali"] .main-content h1,
        body[data-scene="diwali"] .main-content h1 {
            color: var(--dw-cream);
            text-shadow: 0 0 18px rgba(var(--dw-glow), .6), 0 2px 12px rgba(0, 0, 0, .8);
        }

        [data-theme="diwali"] .glass h3,
        [data-theme="diwali"] .modal-title {
            color: var(--dw-gold);
            text-shadow: 0 0 12px rgba(var(--dw-glow), .35);
        }

        [data-theme="diwali"] .glass,
        [data-theme="diwali"] .att {
            position: relative;
            background: var(--dw-panel);
            color: var(--text);
            border: 1px solid rgba(var(--dw-glow), .5);
            box-shadow: 0 0 0 1px rgba(var(--dw-glow), .08), 0 12px 30px rgba(0, 0, 0, .5), inset 0 1px 0 rgba(255, 225, 160, .14);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        [data-theme="diwali"] .glass::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 18px;
            right: 18px;
            height: 2px;
            border-radius: 2px;
            pointer-events: none;
            background: linear-gradient(90deg, transparent, #fbbf24, #ef4444, #fbbf24, transparent);
            box-shadow: 0 0 12px rgba(var(--dw-glow), .8);
            opacity: .85;
        }

        [data-theme="diwali"] .glass:hover {
            border-color: rgba(var(--dw-glow), .85);
            box-shadow: 0 0 28px rgba(var(--dw-glow), .35), 0 14px 34px rgba(0, 0, 0, .55);
        }

        [data-theme="diwali"] .card {
            border: 1px solid rgba(251, 191, 36, .35);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .5), inset 0 1px 0 rgba(255, 255, 255, .18);
        }

        [data-theme="diwali"] .card:hover {
            box-shadow: 0 0 30px rgba(var(--dw-glow), .45), 0 16px 32px rgba(0, 0, 0, .55);
        }

        [data-theme="diwali"] .attendance-card { background: linear-gradient(135deg, #f59e0b, #b45309 70%, #78350f); }
        [data-theme="diwali"] .leave-card { background: linear-gradient(135deg, #e11d48, #9f1239 65%, #4c0519); }
        [data-theme="diwali"] .policy-card { background: linear-gradient(135deg, #a855f7, #6d28d9 65%, #3b0764); }
        [data-theme="diwali"] .holiday-card { background: linear-gradient(135deg, #fb923c, #c2410c 65%, #7c2d12); }

        [data-theme="diwali"] .modal-content {
            background: var(--dw-panel);
            border: 1px solid rgba(var(--dw-glow), .65);
            box-shadow: 0 0 40px rgba(var(--dw-glow), .3), 0 20px 50px rgba(0, 0, 0, .7);
        }

        [data-theme="diwali"] .modal-header,
        [data-theme="diwali"] .modal-footer {
            border-color: rgba(var(--dw-glow), .3);
        }

        [data-theme="diwali"] .btn-close {
            filter: invert(1) grayscale(1) brightness(1.6);
        }

        [data-theme="diwali"] .top-header {
            background: linear-gradient(180deg, rgba(60, 14, 30, .96), rgba(32, 8, 20, .94));
            border-bottom: 1px solid rgba(var(--dw-glow), .55);
            box-shadow: 0 4px 24px rgba(var(--dw-glow), .18);
        }

        [data-theme="diwali"] body[data-scene] .top-header {
            background: rgba(40, 10, 24, .72);
        }

        [data-theme="diwali"] .weather-status,
        [data-theme="diwali"] .scene-btn,
        [data-theme="diwali"] .theme-selector select,
        [data-theme="diwali"] .sidebar-toggle-btn {
            background: rgba(255, 255, 255, .05);
            border-color: rgba(var(--dw-glow), .45);
            color: var(--dw-cream);
        }

        [data-theme="diwali"] .scene-btn:hover,
        [data-theme="diwali"] .sidebar-toggle-btn:hover {
            background: rgba(var(--dw-glow), .2);
            box-shadow: 0 0 14px rgba(var(--dw-glow), .45);
        }

        [data-theme="diwali"] .weather-auto-toggle {
            background: linear-gradient(135deg, #fbbf24, #d97706);
            color: #2b0a17;
        }

        [data-theme="diwali"] .scene-menu {
            background: #2b0a17;
            border-color: rgba(var(--dw-glow), .55);
            box-shadow: 0 0 28px rgba(var(--dw-glow), .3), 0 12px 30px rgba(0, 0, 0, .6);
        }

        [data-theme="diwali"] .scene-menu li:hover {
            background: rgba(var(--dw-glow), .22);
        }

        [data-theme="diwali"] .sidebar {
            background: linear-gradient(180deg, #2b0a17, #14040c 80%);
            border-right: 1px solid rgba(var(--dw-glow), .45);
            box-shadow: 6px 0 28px rgba(var(--dw-glow), .1);
        }

        [data-theme="diwali"] .profile-card {
            background: var(--dw-panel);
            border-color: rgba(var(--dw-glow), .5);
        }

        [data-theme="diwali"] .profile-banner {
            background: linear-gradient(135deg, #fbbf24, #b45309 55%, #9f1239);
        }

        [data-theme="diwali"] .avatar-ring {
            background: conic-gradient(from 180deg, #fbbf24, #ef4444, #a855f7, #fbbf24);
            box-shadow: 0 0 0 4px #3a0f1f, 0 0 20px rgba(var(--dw-glow), .55);
        }

        [data-theme="diwali"] .menu li.active a,
        [data-theme="diwali"] .menu li a:hover {
            background: linear-gradient(90deg, rgba(var(--dw-glow), .28), rgba(239, 68, 68, .1));
            color: #ffe9b8;
        }

        [data-theme="diwali"] .menu li.active a .nav-ico,
        [data-theme="diwali"] .menu li a:hover .nav-ico {
            background: rgba(var(--dw-glow), .35);
            color: #fff;
            box-shadow: 0 0 14px rgba(var(--dw-glow), .55);
        }

        [data-theme="diwali"] .logout-btn {
            background: linear-gradient(135deg, #ef4444, #f59e0b);
            box-shadow: 0 0 18px rgba(239, 68, 68, .35);
        }

        [data-theme="diwali"] ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #fbbf24, #be123c);
            border-radius: 10px;
        }

        [data-theme="diwali"] ::-webkit-scrollbar-track {
            background: #1a0510;
        }
</style>

{{-- 3. THEME CONFIG (date based themes live here) --}}
<script>
/* =====================================================================
   THEME CONFIG  -  edit ONLY this block to add / remove / re-date themes
===================================================================== */
(function (w) {
    'use strict';

    w.ThemeConfig = {

        /* -------------------------------------------------------------
           1. CSS THEMES (the [data-theme="..."] blocks in themes.css)
              Add a name here when you add a new CSS block.
        ------------------------------------------------------------- */
        cssThemes: ['light', 'ocean', 'purple', 'cyber', 'red', 'gold',
                    'coffee', 'lavender', 'midnight', 'halloween', 'diwali'],

        /* -------------------------------------------------------------
           2. SCENE -> CSS THEME PAIRING
              When a scene is shown, this CSS theme is switched on with it
              (and reverted to the user's saved theme afterwards).
        ------------------------------------------------------------- */
        sceneThemes: {
            halloween: 'halloween',
            diwali:    'diwali'
            // christmas: 'red',
        },

        /* -------------------------------------------------------------
           3. WEATHER CODES (Open-Meteo WMO codes)
        ------------------------------------------------------------- */
        weatherCodes: {
            storm: [95, 96, 99],
            rain:  [51, 53, 55, 56, 57, 61, 63, 65, 66, 67, 80, 81, 82],
            snow:  [71, 73, 75, 77, 85, 86],
            cloud: [2, 3],
            fog:   [45, 48]
        },

        coldTempLimit: 15,      // °C – this or lower => cold scene

        coldScene:  { scene: 'winter', icon: '🥶', label: 'Cold' },
        stormScene: { scene: 'rain',   icon: '⛈️', label: 'Thunderstorm' },
        rainScene:  { scene: 'rain',   icon: '🌧️', label: 'Rainy' },
        snowScene:  { scene: 'winter', icon: '❄️', label: 'Snowy' },
        cloudScene: { scene: 'forest', icon: '☁️', label: 'Cloudy' },
        fogScene:   { scene: 'forest', icon: '🌫️', label: 'Foggy' },

        /* -------------------------------------------------------------
           4. SEASONAL / DATE THEMES
           ---------------------------------------------------------
           from / to      'MM-DD' (repeats every year) or 'YYYY-MM-DD' (one time).
                          Year wrap works: from '12-20' to '01-05'.
                          'to' is optional (single day).
           allDay         true  => active the whole day
           hours          [17, 6] => only from 17:00 to 05:59 (wraps past midnight)
           overrideWeather
                          true  => beats rain/snow/cold/cloud (priority 1)
                          false => used only when the sky is clear, and
                                   beats the normal time-of-day scenes
           scene          scene name that exists in your scene engine
           theme          optional – CSS theme to switch on (else uses sceneThemes)
           enabled        false => switched off without deleting the entry

           Entries are checked top to bottom; the first match wins.
           Remove a theme  = delete the entry (or set enabled:false).
           Add a theme     = copy one entry, change dates + scene.
        ------------------------------------------------------------- */
        seasonal: [

            // 🪔 DIWALI TEST – Oct 31 only (for testing the Diwali theme)
            //    When you are done testing: set enabled:false here
            //    and enabled:true on 'diwali-2026' below.
            {
                id: 'diwali-test',
                enabled: false,
                from: '10-31', to: '10-31',
                allDay: true,
                overrideWeather: true,
                scene: 'diwali', icon: '🪔', label: 'Diwali'
            },

            // 🪔 REAL DIWALI 2026 – check the dates for your calendar, then enable
            {
                id: 'diwali-2026',
                enabled: true,
                from: '2026-11-01', to: '2026-11-12',
                allDay: true,
                overrideWeather: true,
                scene: 'diwali', icon: '🪔', label: 'Diwali'
            },

            // 🎃 Oct 31 – Halloween ALL DAY, whatever the weather  (DISABLED)
            {
                id: 'halloween-day',
                enabled: false,
                from: '10-31', to: '10-31',
                allDay: true,
                overrideWeather: true,
                scene: 'halloween', icon: '🎃', label: 'Halloween'
            },

            // 🎃 Rest of October – only on clear evenings/nights (5 PM – 6 AM)
            {
                id: 'halloween-season',
                enabled: false,
                from: '10-01', to: '10-30',
                hours: [17, 6],
                overrideWeather: false,
                scene: 'halloween', icon: '🎃', label: 'Halloween'
            }

            /* ---- examples: copy, edit, enable ----

            , {
                id: 'new-year',
                enabled: false,
                from: '12-31', to: '01-01',
                allDay: true,
                overrideWeather: true,
                scene: 'galaxy', icon: '🎆', label: 'New Year'
            }

            , {
                id: 'one-time-event',
                enabled: false,
                from: '2026-11-08', to: '2026-11-10',   // exact dates, one time only
                allDay: true,
                overrideWeather: true,
                scene: 'sunset', icon: '🪔', label: 'Diwali', theme: 'gold'
            }
            */
        ],

        /* -------------------------------------------------------------
           5. TIME OF DAY (clear sky, nothing seasonal active)
              [fromHour, toHour) in the location's local time; first match wins.
        ------------------------------------------------------------- */
        timeOfDay: [
            { hours: [18, 6],  scene: 'night',  icon: '🌙',  label: 'Night' },
            { hours: [17, 18], scene: 'sunset', icon: '🌅',  label: 'Sunset' },
            { hours: [13, 17], scene: 'autumn', icon: '🍂',  label: 'Afternoon' },
            { hours: [6, 13],  scene: 'summer', icon: '☀️', label: 'Morning' }
        ]
    };

})(window);
</script>

{{-- 4. THEME RULES (priority resolver) --}}
<script>
/* =====================================================================
   THEME RULES  –  resolver (normally you never edit this)

   Priority (top wins):
     1. Seasonal entry with overrideWeather:true  (e.g. Oct 31 all day)
     2. Thunderstorm / Rain         -> rain
     3. Snow                        -> winter
     4. Temperature <= coldTempLimit-> winter
     5. Cloudy / Fog                -> forest
     6. Seasonal entry with overrideWeather:false (clear sky + its hours)
     7. Time of day                 -> night / sunset / autumn / summer
===================================================================== */
(function (w) {
    'use strict';
    const C = w.ThemeConfig;

    const hourIn = (range, h) => range[0] <= range[1]
        ? (h >= range[0] && h < range[1])
        : (h >= range[0] || h < range[1]);

    function keyOf(str) {
        const p = str.split('-').map(Number);
        return p.length === 3 ? p[0] * 10000 + p[1] * 100 + p[2] : p[0] * 100 + p[1];
    }

    function dateIn(e, d) {
        const full = e.from.split('-').length === 3;
        const cur = full ? d.y * 10000 + d.m * 100 + d.d : d.m * 100 + d.d;
        const a = keyOf(e.from), b = keyOf(e.to || e.from);
        return a <= b ? (cur >= a && cur <= b) : (cur >= a || cur <= b); // wraps over New Year
    }

    function seasonalMatch(d, hour, override) {
        return C.seasonal.find(e =>
            e.enabled !== false &&
            !!e.overrideWeather === override &&
            dateIn(e, d) &&
            (e.allDay || !e.hours || hourIn(e.hours, hour))
        );
    }

    /* "2026-10-31T14:00" (location's local time) -> {y,m,d,hour} */
    function parseLocal(str) {
        const m = /^(\d{4})-(\d{2})-(\d{2})T(\d{2})/.exec(str || '');
        if (m) return { y: +m[1], m: +m[2], d: +m[3], hour: +m[4] };
        const n = new Date();
        return { y: n.getFullYear(), m: n.getMonth() + 1, d: n.getDate(), hour: n.getHours() };
    }

    const pick = (src, reason) => ({
        scene: src.scene, icon: src.icon, label: src.label,
        theme: src.theme || C.sceneThemes[src.scene] || null, reason
    });

    /* ctx: { code, temp, localTime }  – code/temp may be null when weather is unavailable */
    function resolve(ctx) {
        ctx = ctx || {};
        const t = parseLocal(ctx.localTime);
        const code = ctx.code, temp = ctx.temp, W = C.weatherCodes;

        let e = seasonalMatch(t, t.hour, true);
        if (e) return pick(e, 'seasonal-override:' + e.id);

        if (W.storm.includes(code)) return pick(C.stormScene, 'storm');
        if (W.rain.includes(code))  return pick(C.rainScene, 'rain');
        if (W.snow.includes(code))  return pick(C.snowScene, 'snow');
        if (Number.isFinite(temp) && temp <= C.coldTempLimit) return pick(C.coldScene, 'cold');
        if (W.fog.includes(code))   return pick(C.fogScene, 'fog');
        if (W.cloud.includes(code)) return pick(C.cloudScene, 'cloud');

        e = seasonalMatch(t, t.hour, false);
        if (e) return pick(e, 'seasonal:' + e.id);

        const slot = C.timeOfDay.find(s => hourIn(s.hours, t.hour)) || C.timeOfDay[0];
        return pick(slot, 'time-of-day');
    }

    w.ThemeRules = { resolve, parseLocal };
})(window);
</script>

{{-- 5. SCENE ENGINE + LIVE WEATHER --}}
<script>
        document.addEventListener('DOMContentLoaded', function() {
            let canvas = document.getElementById('sceneCanvas');
            if (!canvas) { // the theme creates its own canvas, nothing needed in app.blade.php
                canvas = document.createElement('canvas');
                canvas.id = 'sceneCanvas';
                canvas.className = 'scene-canvas';
                document.body.prepend(canvas);
            }
            const ctx = canvas.getContext('2d');
            const btn = document.getElementById('sceneBtn');
            const menu = document.getElementById('sceneMenu');
            const themeSelector = document.getElementById('themeSelector');

            /* =====================================================
               CSS THEME  (list + pairing come from ThemeConfig)
            ===================================================== */
            const validThemes = ThemeConfig.cssThemes;
            const savedTheme = localStorage.getItem('theme') || 'light';
            const initialTheme = validThemes.includes(savedTheme) ? savedTheme : 'light';

            // true while a scene switched the CSS theme automatically
            let sceneAutoTheme = false;

            function applyTheme(name, persist) {
                const theme = validThemes.includes(name) ? name : 'light';
                document.documentElement.setAttribute('data-theme', theme);
                themeSelector.value = theme;
                if (persist) localStorage.setItem('theme', theme);
            }

            // Scene => paired CSS theme (and back to the saved theme afterwards)
            function syncThemeWithScene(sceneName) {
                const wanted = ThemeConfig.sceneThemes[sceneName];
                const current = document.documentElement.getAttribute('data-theme');
                if (wanted && current !== wanted) {
                    sceneAutoTheme = true;
                    applyTheme(wanted, false); // not saved, so your real choice is kept
                } else if (!wanted && sceneAutoTheme) {
                    sceneAutoTheme = false;
                    applyTheme(localStorage.getItem('theme') || 'light', false);
                }
            }

            applyTheme(initialTheme, false);

            // A manual theme choice always wins and is saved.
            themeSelector.addEventListener('change', function() {
                sceneAutoTheme = false;
                applyTheme(this.value, true);
            });

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // cached static layers
            const skyC = document.createElement('canvas'),
                landC = document.createElement('canvas'),
                foreC = document.createElement('canvas');
            const skyX = skyC.getContext('2d'),
                landX = landC.getContext('2d'),
                foreX = foreC.getContext('2d');

            const TAU = Math.PI * 2;
            let g = skyX; // current static drawing target
            let scene = 'none',
                S = {},
                raf = null,
                W = 0,
                H = 0,
                t = 0,
                dpr = 1,
                lastW = 0,
                lastH = 0;

            const rand = (a, b) => a + Math.random() * (b - a);
            const q = () => (W < 700 ? .55 : 1);

            function rng(seed) {
                return function() {
                    seed |= 0;
                    seed = seed + 0x6D2B79F5 | 0;
                    let x = Math.imul(seed ^ seed >>> 15, 1 | seed);
                    x = x + Math.imul(x ^ x >>> 7, 61 | x) ^ x;
                    return ((x ^ x >>> 14) >>> 0) / 4294967296;
                };
            }

            function resize() {
                dpr = Math.min(window.devicePixelRatio || 1, 2);
                W = window.innerWidth;
                H = window.innerHeight;
                [canvas, skyC, landC, foreC].forEach(c => {
                    c.width = W * dpr;
                    c.height = H * dpr;
                });
                [ctx, skyX, landX, foreX].forEach(c => c.setTransform(dpr, 0, 0, dpr, 0, 0));
                lastW = W;
                lastH = H;
            }

            /* =====================================================
               STATIC DRAWING HELPERS (draw into `g`)
            ===================================================== */
            const lin = (x0, y0, x1, y1, stops, c = g) => {
                const gr = c.createLinearGradient(x0, y0, x1, y1);
                stops.forEach(s => gr.addColorStop(s[0], s[1]));
                return gr;
            };

            function skyFill(stops) {
                g.fillStyle = lin(0, 0, 0, H, stops);
                g.fillRect(0, 0, W, H);
            }

            function glow(c, x, y, r, rgb, a) {
                const gr = c.createRadialGradient(x, y, 0, x, y, r);
                gr.addColorStop(0, `rgba(${rgb},${a})`);
                gr.addColorStop(1, `rgba(${rgb},0)`);
                c.fillStyle = gr;
                c.beginPath();
                c.arc(x, y, r, 0, TAU);
                c.fill();
            }

            function sunDisc(x, y, r, rgb, disc) {
                glow(g, x, y, r * 9, rgb, .45);
                glow(g, x, y, r * 3.5, rgb, .55);
                g.fillStyle = disc;
                g.beginPath();
                g.arc(x, y, r, 0, TAU);
                g.fill();
            }

            function moon(x, y, r) {
                glow(g, x, y, r * 6, '200,220,255', .22);
                glow(g, x, y, r * 2.5, '220,235,255', .35);
                g.fillStyle = lin(x - r, y - r, x + r, y + r, [
                    [0, '#fdfdf5'],
                    [1, '#c9d3e6']
                ]);
                g.beginPath();
                g.arc(x, y, r, 0, TAU);
                g.fill();
                const rr = rng(4);
                g.fillStyle = 'rgba(120,135,165,.28)';
                for (let i = 0; i < 7; i++) {
                    const a = rr() * TAU,
                        d = Math.sqrt(rr()) * r * .75;
                    g.beginPath();
                    g.arc(x + Math.cos(a) * d, y + Math.sin(a) * d, r * (.08 + rr() * .14), 0, TAU);
                    g.fill();
                }
            }

            function ridge(base, amp, color, seed, top, detail = 1) {
                const r = rng(seed),
                    p1 = r() * 9,
                    p2 = r() * 9,
                    p3 = r() * 9;
                g.fillStyle = top ? lin(0, base - amp, 0, base + amp * .6, [
                    [0, top],
                    [1, color]
                ]) : color;
                g.beginPath();
                g.moveTo(0, H);
                for (let x = 0; x <= W + 4; x += 4) {
                    const n = Math.sin(x / (W * .21) * detail + p1) * .5 + Math.sin(x / (W * .085) * detail + p2) *
                        .3 + Math.sin(x / (W * .03) * detail + p3) * .2;
                    g.lineTo(x, base - amp * (n * .5 + .5));
                }
                g.lineTo(W, H);
                g.closePath();
                g.fill();
            }

            function fogBand(y, h, rgb, a) {
                g.fillStyle = lin(0, y - h, 0, y + h, [
                    [0, `rgba(${rgb},0)`],
                    [.5, `rgba(${rgb},${a})`],
                    [1, `rgba(${rgb},0)`]
                ]);
                g.fillRect(0, y - h, W, h * 2);
            }

            function groundFill(y, stops) {
                g.fillStyle = lin(0, y, 0, H, stops);
                g.fillRect(0, y, W, H - y);
            }

            function pines(base, n, hMin, hMax, color, seed, snow) {
                const r = rng(seed);
                for (let i = 0; i < n; i++) {
                    const x = r() * W,
                        h = hMin + r() * (hMax - hMin),
                        w = h * .38,
                        y = base + (r() * 16 - 8);
                    g.fillStyle = color;
                    g.fillRect(x - w * .04, y - h * .12, w * .08, h * .14);
                    for (let k = 0; k < 5; k++) {
                        const ty = y - h * .1 - h * .9 * (k / 5),
                            th = h * .9 / 5 * 1.6,
                            tw = w * (1 - k / 5 * .8);
                        g.fillStyle = color;
                        g.beginPath();
                        g.moveTo(x, ty - th);
                        g.lineTo(x + tw / 2, ty);
                        g.lineTo(x - tw / 2, ty);
                        g.closePath();
                        g.fill();
                        if (snow) {
                            g.fillStyle = 'rgba(232,243,255,.85)';
                            g.beginPath();
                            g.moveTo(x, ty - th);
                            g.lineTo(x + tw * .28, ty - th * .45);
                            g.lineTo(x - tw * .28, ty - th * .45);
                            g.closePath();
                            g.fill();
                        }
                    }
                }
            }

            function leafyTree(x, y, h, palette, seed) {
                const r = rng(seed);
                g.fillStyle = 'rgba(0,0,0,.18)';
                g.beginPath();
                g.ellipse(x, y, h * .28, h * .04, 0, 0, TAU);
                g.fill();
                g.strokeStyle = '#3b2a1c';
                g.lineCap = 'round';
                g.lineWidth = h * .05;
                g.beginPath();
                g.moveTo(x, y);
                g.lineTo(x + (r() - .5) * h * .05, y - h * .55);
                g.stroke();
                g.lineWidth = h * .02;
                for (let i = 0; i < 4; i++) {
                    const s = i % 2 ? 1 : -1;
                    g.beginPath();
                    g.moveTo(x, y - h * (.35 + i * .06));
                    g.lineTo(x + s * h * (.18 + r() * .1), y - h * (.6 + i * .06));
                    g.stroke();
                }
                for (let i = 0; i < 60; i++) {
                    const a = r() * TAU,
                        d = Math.sqrt(r()) * h * .38;
                    g.globalAlpha = .92;
                    g.fillStyle = palette[Math.floor(r() * palette.length)];
                    g.beginPath();
                    g.arc(x + Math.cos(a) * d * 1.15, y - h * .72 + Math.sin(a) * d * .8, h * (.05 + r() * .07), 0,
                        TAU);
                    g.fill();
                }
                g.globalAlpha = 1;
            }

            function palm(x, y, h, lean) {
                const tx = x + lean,
                    ty = y - h;
                g.lineCap = 'round';
                g.strokeStyle = '#5b4029';
                g.lineWidth = h * .045;
                g.beginPath();
                g.moveTo(x, y);
                g.quadraticCurveTo(x + lean * .1, y - h * .55, tx, ty);
                g.stroke();
                g.strokeStyle = 'rgba(0,0,0,.25)';
                g.lineWidth = h * .012;
                g.beginPath();
                g.moveTo(x + h * .012, y);
                g.quadraticCurveTo(x + lean * .1 + h * .012, y - h * .55, tx + h * .012, ty);
                g.stroke();
                for (let i = 0; i < 10; i++) {
                    const a = -Math.PI / 2 + (i - 4.5) * .38,
                        L = h * (.34 + (i % 3) * .05);
                    const ex = tx + Math.cos(a) * L,
                        ey = ty + Math.sin(a) * L * .55 + L * .5;
                    const cx = tx + Math.cos(a) * L * .6,
                        cy = ty + Math.sin(a) * L * .95 - L * .05;
                    g.fillStyle = i % 2 ? '#2f7a34' : '#3f9142';
                    g.beginPath();
                    g.moveTo(tx, ty);
                    g.quadraticCurveTo(cx, cy - L * .1, ex, ey);
                    g.quadraticCurveTo(cx, cy + L * .14, tx, ty);
                    g.fill();
                }
                g.fillStyle = '#4a3220';
                for (let i = 0; i < 3; i++) {
                    g.beginPath();
                    g.arc(tx + (i - 1) * h * .02, ty + h * .025, h * .016, 0, TAU);
                    g.fill();
                }
            }

            function cabin(x, y, s) {
                g.fillStyle = '#2b1d14';
                g.fillRect(x - s, y - s * .7, s * 2, s * .7);
                g.fillStyle = '#1b1410';
                g.beginPath();
                g.moveTo(x - s * 1.2, y - s * .7);
                g.lineTo(x, y - s * 1.4);
                g.lineTo(x + s * 1.2, y - s * .7);
                g.closePath();
                g.fill();
                g.fillStyle = 'rgba(245,250,255,.95)';
                g.beginPath();
                g.moveTo(x - s * 1.25, y - s * .68);
                g.lineTo(x, y - s * 1.42);
                g.lineTo(x + s * 1.25, y - s * .68);
                g.lineTo(x + s * 1.1, y - s * .62);
                g.lineTo(x, y - s * 1.3);
                g.lineTo(x - s * 1.1, y - s * .62);
                g.closePath();
                g.fill();
                g.fillStyle = '#ffc766';
                g.fillRect(x - s * .3, y - s * .5, s * .6, s * .35);
                g.fillStyle = '#2b1d14';
                g.fillRect(x - s * .02, y - s * .5, s * .04, s * .35);
                g.fillStyle = '#1b1410';
                g.fillRect(x + s * .55, y - s * 1.4, s * .2, s * .45);
            }

            function flowers(yMin, cols, n, seed) {
                const r = rng(seed);
                for (let i = 0; i < n; i++) {
                    const y = yMin + r() * (H - yMin),
                        k = (y - yMin) / (H - yMin);
                    g.fillStyle = cols[Math.floor(r() * cols.length)];
                    g.beginPath();
                    g.arc(r() * W, y, 1 + k * 2.5, 0, TAU);
                    g.fill();
                }
            }

            function milkyWay() {
                const r = rng(77);
                for (let i = 0; i < 900; i++) {
                    const k = r() * 1.4 - .2,
                        sp = (r() + r() + r() - 1.5) * H * .1;
                    g.fillStyle = `rgba(210,220,255,${r() * .35})`;
                    g.fillRect(W * k + sp * .6, H * (.05 + .55 * k) + sp, 1.2, 1.2);
                }
                glow(g, W * .5, H * .32, W * .3, '120,140,220', .10);
            }

            function cloudSprite(w, h, rgb, seed) {
                const c = document.createElement('canvas');
                c.width = w;
                c.height = h;
                const x = c.getContext('2d'),
                    r = rng(seed);
                for (let i = 0; i < 16; i++) {
                    const px = w * (.15 + r() * .7),
                        py = h * (.35 + r() * .35),
                        pr = h * (.25 + r() * .3);
                    const gr = x.createRadialGradient(px, py, 0, px, py, pr);
                    gr.addColorStop(0, `rgba(${rgb},.55)`);
                    gr.addColorStop(1, `rgba(${rgb},0)`);
                    x.fillStyle = gr;
                    x.beginPath();
                    x.arc(px, py, pr, 0, TAU);
                    x.fill();
                }
                return c;
            }

            /* =====================================================
               DYNAMIC HELPERS (draw into `ctx` every frame)
            ===================================================== */
            function makeStars(n, maxY) {
                return Array.from({
                    length: n
                }, () => ({
                    x: rand(0, W),
                    y: rand(0, maxY),
                    r: rand(.6, 1.8),
                    ph: rand(0, TAU),
                    sp: rand(.02, .06)
                }));
            }

            function drawStars(arr, drift) {
                arr.forEach(s => {
                    if (drift) {
                        s.x -= s.r * drift;
                        if (s.x < 0) s.x = W;
                    }
                    ctx.fillStyle = `rgba(255,255,255,${.3 + .7 * Math.abs(Math.sin(t * s.sp + s.ph))})`;
                    ctx.fillRect(s.x, s.y, s.r, s.r);
                });
            }

            function shooting() {
                S.sh = S.sh || [];
                if (!reduceMotion && Math.random() < .006) S.sh.push({
                    x: rand(W * .2, W),
                    y: rand(0, H * .3),
                    vx: -rand(8, 14),
                    vy: rand(3, 6),
                    life: 1
                });
                S.sh = S.sh.filter(s => s.life > 0);
                S.sh.forEach(s => {
                    const gr = ctx.createLinearGradient(s.x, s.y, s.x - s.vx * 6, s.y - s.vy * 6);
                    gr.addColorStop(0, `rgba(255,255,255,${s.life})`);
                    gr.addColorStop(1, 'rgba(255,255,255,0)');
                    ctx.strokeStyle = gr;
                    ctx.lineWidth = 1.6;
                    ctx.beginPath();
                    ctx.moveTo(s.x, s.y);
                    ctx.lineTo(s.x - s.vx * 6, s.y - s.vy * 6);
                    ctx.stroke();
                    s.x += s.vx;
                    s.y += s.vy;
                    s.life -= .018;
                });
            }

            function makeClouds(n, rgb, yMin, yMax, alpha, sp = 1, wMin = 260, wMax = 520) {
                return Array.from({
                    length: n
                }, (_, i) => {
                    const w = rand(wMin, wMax),
                        h = w * .4;
                    return {
                        img: cloudSprite(w, h, rgb, i + 7),
                        x: rand(-w, W),
                        y: rand(yMin, yMax),
                        w,
                        h,
                        v: rand(.08, .25) * sp,
                        a: alpha
                    };
                });
            }

            function drawClouds(arr) {
                arr.forEach(c => {
                    c.x += c.v;
                    if (c.x > W) c.x = -c.w;
                    ctx.globalAlpha = c.a;
                    ctx.drawImage(c.img, c.x, c.y, c.w, c.h);
                });
                ctx.globalAlpha = 1;
            }

            function makeBirds(n) {
                return Array.from({
                    length: n
                }, () => ({
                    x: rand(-W, W),
                    y: rand(H * .12, H * .4),
                    v: rand(.6, 1.3),
                    s: rand(5, 10),
                    ph: rand(0, TAU)
                }));
            }

            function drawBirds(arr, col) {
                ctx.strokeStyle = col;
                ctx.lineWidth = 1.3;
                ctx.lineCap = 'round';
                arr.forEach(b => {
                    b.x += b.v;
                    b.y += Math.sin(t / 60 + b.ph) * .15;
                    if (b.x > W + 30) {
                        b.x = -30;
                        b.y = rand(H * .12, H * .4);
                    }
                    const f = Math.sin(t / 8 + b.ph) * b.s * .5;
                    ctx.beginPath();
                    ctx.moveTo(b.x - b.s, b.y - f);
                    ctx.quadraticCurveTo(b.x - b.s * .4, b.y - b.s * .2 - f * .2, b.x, b.y);
                    ctx.quadraticCurveTo(b.x + b.s * .4, b.y - b.s * .2 - f * .2, b.x + b.s, b.y - f);
                    ctx.stroke();
                });
            }
            const makeDrift = (n, vx, vy, r0, r1, a0, a1) => Array.from({
                length: n
            }, () => ({
                x: rand(0, W),
                y: rand(0, H),
                vx: vx * rand(.5, 1.5),
                vy: vy * rand(.5, 1.5),
                r: rand(r0, r1),
                a: rand(a0, a1),
                ph: rand(0, TAU)
            }));

            function drawDrift(arr, rgb) {
                arr.forEach(p => {
                    p.x += Math.sin(t / 70 + p.ph) * .35 + p.vx;
                    p.y += p.vy + Math.cos(t / 90 + p.ph) * .15;
                    if (p.x > W + 5) p.x = -5;
                    if (p.x < -5) p.x = W + 5;
                    if (p.y < -5) p.y = H + 5;
                    if (p.y > H + 5) p.y = -5;
                    ctx.fillStyle = `rgba(${rgb},${p.a})`;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, TAU);
                    ctx.fill();
                });
            }

            function drawSnow() {
                const wind = Math.sin(t / 300) * .6;
                S.snow.forEach(p => {
                    p.y += p.vy;
                    p.x += Math.sin(t / 60 + p.ph) * .4 * p.z + wind * p.z;
                    if (p.y > H + 5) {
                        p.y = -5;
                        p.x = rand(0, W);
                    }
                    if (p.x > W + 5) p.x = -5;
                    if (p.x < -5) p.x = W + 5;
                    ctx.fillStyle = `rgba(255,255,255,${.35 + .6 * p.z})`;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, TAU);
                    ctx.fill();
                });
            }
            const makeSnow = n => Array.from({
                length: n
            }, () => {
                const z = Math.random();
                return {
                    x: rand(0, W),
                    y: rand(0, H),
                    z,
                    r: .8 + z * 2.6,
                    vy: .4 + z * 1.6,
                    ph: rand(0, TAU)
                };
            });

            function drawFireflies() {
                S.ff.forEach(p => {
                    p.a += (Math.random() - .5) * .25;
                    p.x += Math.cos(p.a) * p.sp;
                    p.y += Math.sin(p.a) * p.sp * .7;
                    if (p.x < 0) p.x = W;
                    if (p.x > W) p.x = 0;
                    if (p.y < H * .45) p.y = H * .9;
                    if (p.y > H) p.y = H * .5;
                    const gl = Math.max(0, .15 + Math.sin(t / 22 + p.ph) * .85);
                    glow(ctx, p.x, p.y, p.r * 7, '210,255,120', gl * .8);
                    ctx.fillStyle = `rgba(255,255,200,${gl})`;
                    ctx.fillRect(p.x - .8, p.y - .8, 1.8, 1.8);
                });
            }

            function drawLeaves() {
                const wind = Math.sin(t / 260) * .8;
                S.leaves.forEach(p => {
                    p.y += p.vy;
                    p.x += Math.sin(t / 55 + p.ph) * p.sway + wind + .4;
                    p.rot += p.vr;
                    if (p.y > H + 20) {
                        p.y = -20;
                        p.x = rand(-50, W);
                    }
                    if (p.x > W + 30) p.x = -30;
                    if (p.x < -40) p.x = W + 30;
                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.rotate(p.rot);
                    ctx.scale(.35 + Math.abs(Math.cos(t / 26 + p.ph)) * .65, 1);
                    ctx.fillStyle = p.c;
                    ctx.beginPath();
                    ctx.moveTo(0, -p.s);
                    ctx.quadraticCurveTo(p.s * .9, -p.s * .2, 0, p.s);
                    ctx.quadraticCurveTo(-p.s * .9, -p.s * .2, 0, -p.s);
                    ctx.fill();
                    ctx.strokeStyle = 'rgba(0,0,0,.25)';
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(0, -p.s);
                    ctx.lineTo(0, p.s);
                    ctx.stroke();
                    ctx.restore();
                });
            }

            function drawPetals() {
                S.petals.forEach(p => {
                    p.y += p.vy;
                    p.x += Math.sin(t / 60 + p.ph) * .8 + .5;
                    p.rot += p.vr;
                    if (p.y > H + 10) {
                        p.y = -10;
                        p.x = rand(-50, W);
                    }
                    if (p.x > W + 20) p.x = -20;
                    ctx.save();
                    ctx.translate(p.x, p.y);
                    ctx.rotate(p.rot);
                    ctx.scale(1, .4 + Math.abs(Math.cos(t / 30 + p.ph)) * .6);
                    ctx.fillStyle = 'rgba(251,182,212,.92)';
                    ctx.beginPath();
                    ctx.ellipse(0, 0, p.s, p.s * .55, 0, 0, TAU);
                    ctx.fill();
                    ctx.restore();
                });
            }

            function seaRows(y0, y1, rows, rgb, a) {
                ctx.lineWidth = 1.2;
                for (let i = 0; i < rows; i++) {
                    const k = i / (rows - 1),
                        y = y0 + (y1 - y0) * k * k,
                        amp = 1 + k * 5,
                        len = 60 + k * 180;
                    ctx.strokeStyle = `rgba(${rgb},${a * (.4 + k * .6)})`;
                    ctx.beginPath();
                    for (let x = 0; x <= W; x += 12) {
                        const yy = y + Math.sin(x / len * TAU + t / (30 + i * 4) * (i % 2 ? 1 : -1) + i) * amp;
                        x ? ctx.lineTo(x, yy) : ctx.moveTo(x, yy);
                    }
                    ctx.stroke();
                }
            }

            function makeGlitter(cx, y0, y1, spread, n) {
                return Array.from({
                    length: n
                }, () => {
                    const y = rand(y0, y1),
                        k = (y - y0) / (y1 - y0);
                    return {
                        x: cx + rand(-1, 1) * (20 + spread * k),
                        y,
                        w: rand(6, 22) * (.5 + k),
                        ph: rand(0, TAU),
                        a: rand(.4, .9)
                    };
                });
            }

            function glitter() {
                S.glit.forEach(d => {
                    const a = Math.max(0, Math.sin(t * .07 + d.ph)) * d.a;
                    if (a < .02) return;
                    ctx.fillStyle = `rgba(${S.glRgb},${a})`;
                    ctx.fillRect(d.x, d.y, d.w, 1.6);
                });
            }

            function makeAurora() {
                const mk = (c1, c2, y, len, al) => {
                    const gr = ctx.createLinearGradient(0, 0, 0, 200);
                    gr.addColorStop(0, `rgba(${c1},0)`);
                    gr.addColorStop(.1, `rgba(${c1},.8)`);
                    gr.addColorStop(.55, `rgba(${c2},.3)`);
                    gr.addColorStop(1, `rgba(${c2},0)`);
                    return {
                        grad: gr,
                        y,
                        len,
                        alpha: al,
                        l1: rand(180, 300),
                        s1: rand(100, 160),
                        s2: rand(180, 260),
                        a1: rand(30, 60),
                        a2: rand(8, 18)
                    };
                };
                return [mk('90,255,170', '60,160,255', .22, 260, .9), mk('120,255,200', '140,90,255', .30, 220, .7),
                    mk('200,120,255', '60,200,255', .18, 200, .5)
                ];
            }

            function drawAurora() {
                const step = W < 700 ? 10 : 5;
                ctx.save();
                ctx.globalCompositeOperation = 'lighter';
                S.rib.forEach((rb, k) => {
                    for (let x = 0; x < W; x += step) {
                        const top = H * rb.y + Math.sin(x / rb.l1 + t / rb.s1 + k * 2) * rb.a1 + Math.sin(
                            x / (rb.l1 * .4) - t / rb.s2) * rb.a2;
                        const len = rb.len * (.7 + .3 * Math.sin(x / 130 + t / 90 + k));
                        ctx.save();
                        ctx.translate(x, top);
                        ctx.scale(1, len / 200);
                        ctx.fillStyle = rb.grad;
                        ctx.globalAlpha = rb.alpha * (.6 + .4 * Math.sin(x / 90 - t / 70 + k));
                        ctx.fillRect(0, 0, step + 1, 200);
                        ctx.restore();
                    }
                });
                ctx.restore();
            }

            function makeBolt() {
                let x = rand(W * .2, W * .8),
                    y = 0;
                const pts = [
                    [x, y]
                ];
                while (y < H * .55) {
                    x += rand(-40, 40);
                    y += rand(20, 50);
                    pts.push([x, y]);
                }
                return pts;
            }

            function campfire() {
                const x = S.fx,
                    y = S.fy,
                    fl = 1 + Math.sin(t / 3) * .08 + Math.sin(t / 7.3) * .06;
                glow(ctx, x, y - 20, 190 * fl, '255,150,60', .35);
                ['#ff7a18', '#ffb347', '#fff1a8'].forEach((col, i) => {
                    const hgt = (36 - i * 9) * fl * (1 + Math.sin(t / 4 + i * 2) * .12),
                        w = 15 - i * 3.5;
                    ctx.fillStyle = col;
                    ctx.beginPath();
                    ctx.moveTo(x - w, y);
                    ctx.quadraticCurveTo(x - w * .4, y - hgt * .5, x + Math.sin(t / 5 + i) * 4, y - hgt);
                    ctx.quadraticCurveTo(x + w * .4, y - hgt * .5, x + w, y);
                    ctx.closePath();
                    ctx.fill();
                });
                if (!reduceMotion && Math.random() < .3) S.sp.push({
                    x: x + rand(-8, 8),
                    y: y - 20,
                    vx: rand(-.4, .4),
                    vy: -rand(.8, 2),
                    l: 1
                });
                S.sp = S.sp.filter(s => s.l > 0);
                S.sp.forEach(s => {
                    s.x += s.vx + Math.sin(t / 9 + s.y) * .2;
                    s.y += s.vy;
                    s.l -= .012;
                    ctx.fillStyle = `rgba(255,${160 + s.l * 60 | 0},60,${s.l})`;
                    ctx.fillRect(s.x, s.y, 2, 2);
                });
            }

            /* =====================================================
               HALLOWEEN HELPERS  (hw*)
            ===================================================== */

            /* Gnarled dead tree: trunk + recursive crooked branches */
            function hwTree(x, y, h, seed, col) {
                const r = rng(seed);
                g.fillStyle = col;
                g.strokeStyle = col;
                g.lineCap = 'round';
                g.beginPath();
                g.moveTo(x - h * .06, y);
                g.quadraticCurveTo(x - h * .015, y - h * .1, x - h * .022, y - h * .27);
                g.lineTo(x + h * .022, y - h * .27);
                g.quadraticCurveTo(x + h * .015, y - h * .1, x + h * .06, y);
                g.closePath();
                g.fill();
                (function br(bx, by, len, ang, w, d) {
                    if (d === 0 || len < 5) return;
                    const ex = bx + Math.cos(ang) * len + (r() - .5) * len * .25,
                        ey = by + Math.sin(ang) * len;
                    g.lineWidth = Math.max(w, 1);
                    g.beginPath();
                    g.moveTo(bx, by);
                    g.quadraticCurveTo((bx + ex) / 2 + (r() - .5) * len * .3, (by + ey) / 2, ex, ey);
                    g.stroke();
                    br(ex, ey, len * (.7 + r() * .1), ang - .25 - r() * .5, w * .7, d - 1);
                    br(ex, ey, len * (.7 + r() * .1), ang + .25 + r() * .5, w * .7, d - 1);
                    if (r() < .3) br(ex, ey, len * .55, ang + (r() - .5) * 1.8, w * .55, d - 2);
                })(x, y - h * .26, h * .24, -Math.PI / 2 + (r() - .5) * .3, h * .03, 8);
            }

            /* Curved branch that the hanging lanterns attach to */
            function hwBranchPt(u) {
                const p0y = H * .2,
                    cx = W * .11,
                    cy = H * .12,
                    p2x = W * .24,
                    p2y = H * .19;
                return [2 * (1 - u) * u * cx + u * u * p2x, (1 - u) * (1 - u) * p0y + 2 * (1 - u) * u * cy + u * u *
                    p2y
                ];
            }

            function hwBranch() {
                const u = Math.min(W, H);
                g.strokeStyle = '#030106';
                g.lineCap = 'round';
                g.lineWidth = u * .016;
                g.beginPath();
                g.moveTo(0, H * .2);
                g.quadraticCurveTo(W * .11, H * .12, W * .24, H * .19);
                g.stroke();
                g.lineWidth = u * .007;
                [.3, .55, .8, 1].forEach((k, i) => {
                    const p = hwBranchPt(k);
                    g.beginPath();
                    g.moveTo(p[0], p[1]);
                    g.lineTo(p[0] + u * (.02 + i * .008), p[1] - u * (.03 - i * .004));
                    g.stroke();
                });
            }

            function hwCastle(x, y, s) {
                S.wins = S.wins || [];
                g.fillStyle = '#0d0420';
                g.fillRect(x - s * 2.6, y - s * .9, s * 5.2, s * .9);
                for (let i = 0; i < 14; i++) g.fillRect(x - s * 2.6 + i * s * .4, y - s * 1.1, s * .24, s * .2);
                [
                    [-2.3, .8, 2.0],
                    [-1.1, .7, 2.8],
                    [.2, 1.0, 3.6],
                    [1.5, .8, 2.4],
                    [2.4, .6, 1.8]
                ].forEach(([dx, w, h]) => {
                    const cx = x + dx * s;
                    g.fillStyle = '#0d0420';
                    g.fillRect(cx - w * s / 2, y - h * s, w * s, h * s);
                    g.beginPath();
                    g.moveTo(cx - w * s * .62, y - h * s);
                    g.lineTo(cx, y - (h + 1.0) * s);
                    g.lineTo(cx + w * s * .62, y - h * s);
                    g.closePath();
                    g.fill();
                    const wy = y - (h - .6) * s;
                    g.fillStyle = '#ffbe5a';
                    g.fillRect(cx - s * .06, wy, s * .12, s * .26);
                    S.wins.push({
                        x: cx,
                        y: wy + s * .13,
                        r: s * .7,
                        rgb: '255,190,90'
                    });
                });
            }

            function hwHouse(x, y, s) {
                S.wins = S.wins || [];
                g.fillStyle = '#080311';
                g.fillRect(x - s * 1.5, y - s * 1.4, s * 3, s * 1.4); // body
                g.beginPath(); // roof
                g.moveTo(x - s * 1.75, y - s * 1.4);
                g.lineTo(x - s * .2, y - s * 2.7);
                g.lineTo(x + s * 1.75, y - s * 1.4);
                g.closePath();
                g.fill();
                g.fillRect(x - s * 1.75, y - s * 2.6, s * .95, s * 2.6); // tower
                g.beginPath();
                g.moveTo(x - s * 1.95, y - s * 2.6);
                g.lineTo(x - s * 1.275, y - s * 4.0);
                g.lineTo(x - s * .6, y - s * 2.6);
                g.closePath();
                g.fill();
                g.save(); // crooked chimney
                g.translate(x + s * 1.0, y - s * 2.0);
                g.rotate(.08);
                g.fillRect(0, -s * 1.1, s * .3, s * 1.1);
                g.restore();
                g.beginPath(); // porch roof
                g.moveTo(x - s * .55, y - s * .75);
                g.lineTo(x, y - s * 1.05);
                g.lineTo(x + s * .55, y - s * .75);
                g.closePath();
                g.fill();
                [
                    [-1.55, -2.3, .45, .65, '255,166,61'],
                    [-1.0, -1.2, .4, .6, '255,166,61'],
                    [.2, -1.2, .4, .6, '120,255,130'],
                    [.95, -1.2, .4, .6, '255,166,61'],
                    [-.05, -2.1, .35, .5, '255,166,61']
                ].forEach(([wx, wy, w, h, rgb]) => {
                    const px = x + wx * s,
                        py = y + wy * s,
                        pw = w * s,
                        ph = h * s;
                    g.fillStyle = `rgb(${rgb})`;
                    g.fillRect(px, py, pw, ph);
                    g.fillStyle = '#080311';
                    g.fillRect(px + pw / 2 - 1, py, 2, ph);
                    g.fillRect(px, py + ph / 2 - 1, pw, 2);
                    S.wins.push({
                        x: px + pw / 2,
                        y: py + ph / 2,
                        r: s * 1.0,
                        rgb
                    });
                });
                g.fillStyle = '#ff9a2e'; // door
                g.fillRect(x - s * .2, y - s * .55, s * .4, s * .55);
                S.wins.push({
                    x,
                    y: y - s * .3,
                    r: s * .8,
                    rgb: '255,150,40'
                });
            }

            /* Winding path from the house door to the foreground */
            function hwPath(hx, hy, s) {
                g.fillStyle = lin(0, hy, 0, H, [
                    [0, '#4a2a5e'],
                    [1, '#1b0d2a']
                ]);
                g.beginPath();
                g.moveTo(hx - s * .18, hy);
                g.quadraticCurveTo(W * .2, H * .9, W * .13, H);
                g.lineTo(W * .33, H);
                g.quadraticCurveTo(W * .3, H * .88, hx + s * .18, hy);
                g.closePath();
                g.fill();
            }

            function hwPumpkin(x, y, r, face) {
                S.pumps = S.pumps || [];
                g.fillStyle = 'rgba(0,0,0,.4)';
                g.beginPath();
                g.ellipse(x, y + r * .85, r * 1.15, r * .2, 0, 0, TAU);
                g.fill();
                const gr = g.createRadialGradient(x - r * .3, y - r * .3, r * .1, x, y, r * 1.2);
                gr.addColorStop(0, '#ff8a2a');
                gr.addColorStop(.6, '#e8590c');
                gr.addColorStop(1, '#7a2804');
                g.fillStyle = gr;
                [-.42, 0, .42].forEach(o => {
                    g.beginPath();
                    g.ellipse(x + o * r, y, r * (o ? .64 : .72), r * .84, 0, 0, TAU);
                    g.fill();
                });
                g.strokeStyle = 'rgba(80,22,0,.4)';
                g.lineWidth = 1.2;
                [-.42, 0, .42].forEach(o => {
                    g.beginPath();
                    g.ellipse(x + o * r, y, r * (o ? .64 : .72), r * .84, 0, 0, TAU);
                    g.stroke();
                });
                g.fillStyle = '#35440f'; // stem
                g.fillRect(x - r * .09, y - r * 1.1, r * .18, r * .32);
                g.strokeStyle = '#35440f';
                g.lineWidth = Math.max(1, r * .06);
                g.beginPath();
                g.moveTo(x + r * .08, y - r * 1.0);
                g.quadraticCurveTo(x + r * .5, y - r * 1.3, x + r * .6, y - r * .9);
                g.stroke();
                g.fillStyle = '#ffe066'; // glowing face
                if (face === 0) {
                    [-1, 1].forEach(s => {
                        g.beginPath();
                        g.moveTo(x + s * r * .4, y - r * .5);
                        g.lineTo(x + s * r * .15, y - r * .1);
                        g.lineTo(x + s * r * .65, y - r * .1);
                        g.closePath();
                        g.fill();
                    });
                } else if (face === 1) {
                    [-1, 1].forEach(s => {
                        g.beginPath();
                        g.arc(x + s * r * .38, y - r * .25, r * .17, 0, TAU);
                        g.fill();
                    });
                } else {
                    [-1, 1].forEach(s => {
                        g.beginPath();
                        g.moveTo(x + s * r * .12, y - r * .15);
                        g.lineTo(x + s * r * .62, y - r * .5);
                        g.lineTo(x + s * r * .55, y - r * .05);
                        g.closePath();
                        g.fill();
                    });
                }
                if (face === 1) {
                    g.beginPath();
                    g.arc(x, y + r * .05, r * .5, .15 * Math.PI, .85 * Math.PI);
                    g.closePath();
                    g.fill();
                    g.fillStyle = '#c2410c';
                    g.fillRect(x - r * .22, y + r * .27, r * .13, r * .15);
                    g.fillRect(x + r * .1, y + r * .27, r * .13, r * .15);
                } else {
                    g.beginPath();
                    g.moveTo(x - r * .55, y + r * .1);
                    for (let i = 1; i <= 6; i++) g.lineTo(x - r * .55 + r * 1.1 * i / 6, y + r * (.1 + (i % 2 ? .28 :
                        .02)));
                    g.quadraticCurveTo(x, y + r * .72, x - r * .55, y + r * .1);
                    g.closePath();
                    g.fill();
                }
                S.pumps.push({
                    x,
                    y,
                    r
                });
            }

            function hwGrave(x, y, s, type) {
                g.fillStyle = '#170d26';
                g.strokeStyle = 'rgba(170,150,210,.25)';
                g.lineWidth = 1.2;
                g.save();
                g.translate(x, y);
                if (type === 3) g.rotate(.13);
                g.beginPath();
                if (type === 1) { // cross
                    g.rect(-s * .12, -s * 1.3, s * .24, s * 1.3);
                    g.rect(-s * .45, -s * 1.0, s * .9, s * .22);
                } else if (type === 2) { // obelisk
                    g.moveTo(-s * .35, 0);
                    g.lineTo(-s * .25, -s * 1.3);
                    g.lineTo(0, -s * 1.7);
                    g.lineTo(s * .25, -s * 1.3);
                    g.lineTo(s * .35, 0);
                    g.closePath();
                } else { // rounded
                    g.moveTo(-s * .5, 0);
                    g.lineTo(-s * .5, -s);
                    g.arc(0, -s, s * .5, Math.PI, 0);
                    g.lineTo(s * .5, 0);
                    g.closePath();
                }
                g.fill();
                g.stroke();
                if (type === 0 || type === 3) {
                    g.fillStyle = 'rgba(190,170,220,.2)';
                    g.fillRect(-s * .28, -s * 1.0, s * .56, 2);
                    g.fillRect(-s * .2, -s * .8, s * .4, 2);
                    g.fillRect(-s * .24, -s * .6, s * .48, 2);
                }
                g.restore();
            }

            function hwFence(y, x0, x1, h) {
                g.fillStyle = '#0a0414';
                const step = h * .3;
                for (let x = x0; x < x1; x += step) {
                    g.fillRect(x, y - h, 2.5, h);
                    g.beginPath();
                    g.moveTo(x - 2, y - h + 1);
                    g.lineTo(x + 1.25, y - h - h * .25);
                    g.lineTo(x + 4.5, y - h + 1);
                    g.closePath();
                    g.fill();
                }
                g.fillRect(x0, y - h * .75, x1 - x0, 2.5);
                g.fillRect(x0, y - h * .25, x1 - x0, 2.5);
            }

            function hwCobweb(cx, cy, r, sx) {
                g.strokeStyle = 'rgba(235,225,255,.4)';
                g.lineWidth = 1;
                const pt = (a, rr) => [cx + sx * Math.cos(a) * rr, cy + Math.sin(a) * rr];
                for (let i = 0; i <= 5; i++) {
                    const p = pt(i / 5 * Math.PI / 2, r);
                    g.beginPath();
                    g.moveTo(cx, cy);
                    g.lineTo(p[0], p[1]);
                    g.stroke();
                }
                for (let k = 1; k <= 5; k++) {
                    const rr = r * k / 5;
                    g.beginPath();
                    for (let i = 0; i < 5; i++) {
                        const p0 = pt(i / 5 * Math.PI / 2, rr),
                            p1 = pt((i + 1) / 5 * Math.PI / 2, rr),
                            c = pt((i + .5) / 5 * Math.PI / 2, rr * .82);
                        if (!i) g.moveTo(p0[0], p0[1]);
                        g.quadraticCurveTo(c[0], c[1], p1[0], p1[1]);
                    }
                    g.stroke();
                }
            }

            /* ---------- dynamic Halloween helpers ---------- */
            function hwBats(n) {
                return Array.from({
                    length: n
                }, () => ({
                    x: rand(-W, W),
                    y: rand(H * .08, H * .45),
                    v: rand(1, 2.4),
                    s: rand(8, 17),
                    ph: rand(0, TAU)
                }));
            }

            function hwDrawBats(arr) {
                ctx.fillStyle = '#05020a';
                arr.forEach(b => {
                    b.x += b.v;
                    b.y += Math.sin(t / 25 + b.ph) * .6;
                    if (b.x > W + 40) {
                        b.x = -40;
                        b.y = rand(H * .08, H * .45);
                    }
                    const f = Math.sin(t / 4 + b.ph) * b.s * .6;
                    ctx.beginPath();
                    ctx.moveTo(b.x, b.y);
                    ctx.quadraticCurveTo(b.x - b.s * .6, b.y - b.s * .8 - f, b.x - b.s * 1.5, b.y - f * .5);
                    ctx.quadraticCurveTo(b.x - b.s * .9, b.y + b.s * .1, b.x - b.s * .5, b.y + b.s * .1);
                    ctx.quadraticCurveTo(b.x - b.s * .2, b.y + b.s * .4, b.x, b.y + b.s * .2);
                    ctx.quadraticCurveTo(b.x + b.s * .2, b.y + b.s * .4, b.x + b.s * .5, b.y + b.s * .1);
                    ctx.quadraticCurveTo(b.x + b.s * .9, b.y + b.s * .1, b.x + b.s * 1.5, b.y - f * .5);
                    ctx.quadraticCurveTo(b.x + b.s * .6, b.y - b.s * .8 - f, b.x, b.y);
                    ctx.fill();
                });
            }

            function hwGhosts(n) {
                return Array.from({
                    length: n
                }, () => ({
                    x: rand(-80, W),
                    y: rand(H * .3, H * .78),
                    v: rand(.15, .45),
                    s: rand(22, 38),
                    a: rand(.35, .6),
                    ph: rand(0, TAU)
                }));
            }

            function hwDrawGhosts(arr) {
                arr.forEach(gh => {
                    gh.x += gh.v;
                    if (gh.x > W + 80) {
                        gh.x = -80;
                        gh.y = rand(H * .3, H * .78);
                    }
                    const x = gh.x,
                        y = gh.y + Math.sin(t / 50 + gh.ph) * 14,
                        s = gh.s;
                    ctx.save();
                    ctx.globalAlpha = gh.a * (.75 + .25 * Math.sin(t / 30 + gh.ph));
                    glow(ctx, x, y + s * .3, s * 2.4, '170,255,220', .25);
                    const gr = ctx.createLinearGradient(0, y - s * .6, 0, y + s * 1.3);
                    gr.addColorStop(0, 'rgba(240,255,248,.95)');
                    gr.addColorStop(1, 'rgba(180,230,230,0)');
                    ctx.fillStyle = gr;
                    ctx.beginPath();
                    ctx.arc(x, y, s * .6, Math.PI, 0);
                    ctx.lineTo(x + s * .6, y + s * 1.1);
                    const n = 4,
                        w = s * 1.2 / n;
                    for (let i = 0; i < n; i++) {
                        ctx.quadraticCurveTo(
                            x + s * .6 - w * (i + .5),
                            y + s * 1.1 + (i % 2 ? -1 : 1) * s * .22 + Math.sin(t / 10 + gh.ph + i) * s * .08,
                            x + s * .6 - w * (i + 1), y + s * 1.1);
                    }
                    ctx.closePath();
                    ctx.fill();
                    ctx.fillStyle = 'rgba(10,20,30,.8)';
                    ctx.beginPath();
                    ctx.ellipse(x - s * .2, y - s * .05, s * .08, s * .13, 0, 0, TAU);
                    ctx.ellipse(x + s * .2, y - s * .05, s * .08, s * .13, 0, 0, TAU);
                    ctx.fill();
                    ctx.beginPath();
                    ctx.ellipse(x, y + s * .3, s * .09, s * .14, 0, 0, TAU);
                    ctx.fill();
                    ctx.restore();
                });
            }

            function hwDrawWitch() {
                if (!S.witch) {
                    if (!reduceMotion && --S.wait <= 0) S.witch = {
                        x: -120,
                        y: rand(H * .12, H * .3),
                        v: rand(2.2, 3.2),
                        s: Math.min(W, H) * .05
                    };
                    return;
                }
                const w = S.witch;
                w.x += w.v;
                if (w.x > W + 160) {
                    S.witch = null;
                    S.wait = rand(600, 1500);
                    return;
                }
                const s = w.s,
                    y = w.y + Math.sin(t / 25) * 8 + (w.x / W) * H * .04;
                ctx.save();
                ctx.translate(w.x, y);
                ctx.rotate(-.12);
                ctx.fillStyle = '#04010a';
                ctx.strokeStyle = '#04010a';
                ctx.lineCap = 'round';
                ctx.lineWidth = s * .07;
                ctx.beginPath(); // broom
                ctx.moveTo(-s * 1.1, 0);
                ctx.lineTo(s * .9, 0);
                ctx.stroke();
                ctx.beginPath();
                ctx.moveTo(-s * 1.0, 0);
                ctx.lineTo(-s * 1.75, -s * .2);
                ctx.lineTo(-s * 1.75, s * .22);
                ctx.closePath();
                ctx.fill();
                ctx.beginPath(); // cloak
                ctx.moveTo(-s * .1, -s * .3);
                ctx.quadraticCurveTo(-s * .8, -s * .25 + Math.sin(t / 6) * s * .05, -s * 1.0, s * .08);
                ctx.lineTo(-s * .1, 0);
                ctx.closePath();
                ctx.fill();
                ctx.beginPath(); // body
                ctx.moveTo(-s * .1, 0);
                ctx.quadraticCurveTo(-s * .5, -s * .6, -s * .05, -s * .75);
                ctx.quadraticCurveTo(s * .3, -s * .5, s * .25, 0);
                ctx.closePath();
                ctx.fill();
                ctx.beginPath(); // head
                ctx.arc(s * .08, -s * .88, s * .17, 0, TAU);
                ctx.fill();
                ctx.beginPath(); // hat brim
                ctx.ellipse(s * .08, -s * .98, s * .32, s * .06, 0, 0, TAU);
                ctx.fill();
                ctx.beginPath(); // hat cone
                ctx.moveTo(-s * .06, -s * .99);
                ctx.quadraticCurveTo(-s * .1, -s * 1.3, -s * .42, -s * 1.55);
                ctx.lineTo(s * .24, -s * .99);
                ctx.closePath();
                ctx.fill();
                ctx.restore();
            }

            function hwDrawEyes() {
                S.eyes.forEach(e => {
                    const k = Math.sin(t / e.sp + e.ph),
                        a = k > .15 ? Math.min(1, k * 1.5) : 0;
                    if (!a) return;
                    glow(ctx, e.x, e.y, e.s * 5, e.rgb, a * .35);
                    ctx.fillStyle = `rgba(${e.rgb},${a})`;
                    [-1, 1].forEach(sd => {
                        ctx.beginPath();
                        ctx.ellipse(e.x + sd * e.s * 1.5, e.y, e.s, e.s * .55, -sd * .3, 0, TAU);
                        ctx.fill();
                    });
                });
            }

            function hwDrawSpider() {
                const sp = S.spider,
                    y = sp.y0 + (Math.sin(t / 110 + sp.ph) * .5 + .5) * sp.len;
                ctx.strokeStyle = 'rgba(230,220,255,.55)';
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(sp.x, 0);
                ctx.lineTo(sp.x, y);
                ctx.stroke();
                ctx.fillStyle = '#050109';
                ctx.strokeStyle = '#050109';
                ctx.lineWidth = 1.4;
                ctx.beginPath();
                ctx.ellipse(sp.x, y + 9, 6, 8, 0, 0, TAU);
                ctx.fill();
                ctx.beginPath();
                ctx.arc(sp.x, y, 4, 0, TAU);
                ctx.fill();
                for (let i = 0; i < 4; i++) {
                    const ly = y + 4 + i * 3,
                        wig = Math.sin(t / 8 + i) * 1.5;
                    [-1, 1].forEach(sd => {
                        ctx.beginPath();
                        ctx.moveTo(sp.x + sd * 3, ly);
                        ctx.lineTo(sp.x + sd * 11, ly - 5 + i * 3 + wig);
                        ctx.lineTo(sp.x + sd * 14, ly + 3 + i * 2);
                        ctx.stroke();
                    });
                }
                ctx.fillStyle = '#ff2a2a';
                ctx.fillRect(sp.x - 2.5, y - 1, 1.6, 1.6);
                ctx.fillRect(sp.x + 1, y - 1, 1.6, 1.6);
            }

            /* Candle lanterns swinging from the foreground branch */
            function hwDrawLanterns() {
                const u = Math.min(W, H),
                    s = u * .024;
                S.lan.forEach(l => {
                    const ang = Math.sin(t / 70 + l.ph) * .09 + Math.sin(t / 31 + l.ph) * .015,
                        ex = l.x + Math.sin(ang) * l.len,
                        ey = l.y + Math.cos(ang) * l.len,
                        fl = .55 + Math.sin(t / 5 + l.ph) * .1 + Math.sin(t / 2.3 + l.ph) * .07;
                    ctx.strokeStyle = '#050109';
                    ctx.lineWidth = 1.4;
                    ctx.beginPath();
                    ctx.moveTo(l.x, l.y);
                    ctx.lineTo(ex, ey);
                    ctx.stroke();
                    ctx.save();
                    ctx.globalCompositeOperation = 'lighter';
                    glow(ctx, ex, ey + s, s * 7, '255,150,50', fl * .5);
                    ctx.restore();
                    ctx.save();
                    ctx.translate(ex, ey);
                    ctx.rotate(ang);
                    ctx.fillStyle = '#05020a';
                    ctx.beginPath(); // cap
                    ctx.moveTo(-s * .35, 0);
                    ctx.lineTo(s * .35, 0);
                    ctx.lineTo(s * .6, s * .35);
                    ctx.lineTo(-s * .6, s * .35);
                    ctx.closePath();
                    ctx.fill();
                    ctx.fillStyle = `rgba(255,${170 + fl * 50 | 0},70,.95)`;
                    ctx.fillRect(-s * .5, s * .35, s, s * 1.25); // glass
                    ctx.fillStyle = '#fff2b0';
                    ctx.beginPath();
                    ctx.ellipse(0, s * 1.1, s * .14, s * .38 * (.9 + fl * .2), 0, 0, TAU);
                    ctx.fill();
                    ctx.fillStyle = '#05020a';
                    ctx.fillRect(-s * .6, s * 1.6, s * 1.2, s * .2); // base
                    ctx.fillRect(-s * .05, s * .35, s * .1, s * 1.25); // frame
                    ctx.restore();
                });
            }

            /* Green will-o'-the-wisps drifting over the graveyard */
            function hwDrawWisps() {
                ctx.save();
                ctx.globalCompositeOperation = 'lighter';
                S.wisps.forEach(w => {
                    w.x += Math.sin(t / 80 + w.ph) * .4 + w.sp * .3;
                    if (w.x > W + 20) w.x = -20;
                    const y = w.by + Math.sin(t / 45 + w.ph) * 12,
                        a = .45 + Math.sin(t / 18 + w.ph) * .2;
                    glow(ctx, w.x, y, 26, '110,255,170', a * .5);
                    glow(ctx, w.x - 8, y + 3, 12, '110,255,170', a * .25);
                    glow(ctx, w.x, y, 5, '230,255,240', a);
                });
                ctx.restore();
            }

            /* =====================================================
               DIWALI HELPERS  (dw*)
            ===================================================== */
            const dwCols = ['#ff3d71', '#ffb703', '#fb5607', '#c77dff', '#4cc9f0', '#ffd60a'];

            /* point on a hanging wire (row 0 / 1), u = 0..1 */
            function dwWire(row, u) {
                const y0 = H * (.035 + row * .07),
                    sag = H * (.05 + row * .015);
                return [u * W, y0 + sag * 4 * u * (1 - u)];
            }

            /* wire + marigold garland across the top (static) */
            function dwGarland() {
                const u = Math.min(W, H);
                [0, 1].forEach(row => {
                    g.strokeStyle = 'rgba(20,8,10,.85)';
                    g.lineWidth = 2;
                    g.beginPath();
                    for (let i = 0; i <= 60; i++) {
                        const p = dwWire(row, i / 60);
                        i ? g.lineTo(p[0], p[1]) : g.moveTo(p[0], p[1]);
                    }
                    g.stroke();
                    const n = Math.round(W / (u * .05));
                    for (let i = 1; i < n; i++) {
                        const p = dwWire(row, i / n),
                            r = u * .011;
                        g.fillStyle = i % 2 ? '#f59e0b' : '#ea580c';
                        g.beginPath();
                        g.arc(p[0], p[1] + r * .9, r, 0, TAU);
                        g.fill();
                        g.fillStyle = '#fde047';
                        g.beginPath();
                        g.arc(p[0], p[1] + r * .9, r * .45, 0, TAU);
                        g.fill();
                    }
                });
            }

            /* Indian temple silhouette with glowing door */
            function dwTemple(x, y, s) {
                S.wins = S.wins || [];
                g.fillStyle = '#12061f';
                g.fillRect(x - s * 3, y - s * .5, s * 6, s * .5); // platform
                g.fillRect(x - s * 1.6, y - s * 2, s * 3.2, s * 1.5); // hall
                g.beginPath(); // main shikhara
                g.moveTo(x - s * 1.1, y - s * 2);
                g.quadraticCurveTo(x - s * 1.0, y - s * 4.2, x, y - s * 5.2);
                g.quadraticCurveTo(x + s * 1.0, y - s * 4.2, x + s * 1.1, y - s * 2);
                g.closePath();
                g.fill();
                g.fillRect(x - s * .04, y - s * 6.0, s * .08, s * .9); // kalash pole
                g.beginPath();
                g.arc(x, y - s * 5.3, s * .14, 0, TAU);
                g.fill();
                g.beginPath(); // flag
                g.moveTo(x + s * .04, y - s * 6.0);
                g.lineTo(x + s * .6, y - s * 5.8);
                g.lineTo(x + s * .04, y - s * 5.6);
                g.closePath();
                g.fill();
                [-2.25, 2.25].forEach(dx => { // side domes
                    const cx = x + dx * s;
                    g.fillRect(cx - s * .7, y - s * 1.5, s * 1.4, s * 1.0);
                    g.beginPath();
                    g.arc(cx, y - s * 1.5, s * .7, Math.PI, 0);
                    g.fill();
                    g.fillRect(cx - s * .03, y - s * 2.5, s * .06, s * .4);
                    S.wins.push({
                        x: cx,
                        y: y - s * 1.0,
                        r: s * 1.1,
                        rgb: '255,170,60'
                    });
                });
                g.fillStyle = '#ffb347'; // arched door
                g.beginPath();
                g.moveTo(x - s * .38, y - s * .5);
                g.lineTo(x - s * .38, y - s * 1.2);
                g.arc(x, y - s * 1.2, s * .38, Math.PI, 0);
                g.lineTo(x + s * .38, y - s * .5);
                g.closePath();
                g.fill();
                g.fillStyle = '#ffd27a'; // lamps along the platform
                for (let i = 0; i < 11; i++) {
                    g.beginPath();
                    g.arc(x - s * 2.7 + i * s * .54, y - s * .28, s * .07, 0, TAU);
                    g.fill();
                }
                S.wins.push({
                    x,
                    y: y - s * .9,
                    r: s * 2.6,
                    rgb: '255,170,60'
                });
            }

            /* Rangoli drawn flat on the ground */
            function dwRangoli(cx, cy, r) {
                g.save();
                g.translate(cx, cy);
                g.scale(1, .26);
                g.fillStyle = 'rgba(0,0,0,.35)';
                g.beginPath();
                g.arc(0, 0, r * 1.06, 0, TAU);
                g.fill();
                for (let k = 0; k < 5; k++) {
                    const rr = r * (1 - k * .18),
                        n = 8 + k * 4;
                    for (let i = 0; i < n; i++) {
                        g.save();
                        g.rotate(i / n * TAU + k * .2);
                        g.fillStyle = dwCols[(i + k) % dwCols.length];
                        g.beginPath();
                        g.ellipse(rr * .62, 0, rr * .34, rr * .1, 0, 0, TAU);
                        g.fill();
                        g.restore();
                    }
                    g.strokeStyle = 'rgba(255,255,255,.35)';
                    g.lineWidth = 3;
                    g.beginPath();
                    g.arc(0, 0, rr * .98, 0, TAU);
                    g.stroke();
                }
                g.fillStyle = '#fff3b0';
                g.beginPath();
                g.arc(0, 0, r * .12, 0, TAU);
                g.fill();
                g.restore();
            }

            /* Clay diya (the flame is animated in dwDrawDiyas) */
            function dwDiya(x, y, r) {
                S.diyas = S.diyas || [];
                g.fillStyle = 'rgba(0,0,0,.35)';
                g.beginPath();
                g.ellipse(x, y + r * .7, r * 1.2, r * .22, 0, 0, TAU);
                g.fill();
                g.fillStyle = '#9a3412';
                g.beginPath();
                g.moveTo(x - r, y - r * .2);
                g.quadraticCurveTo(x - r * .8, y + r * .75, x, y + r * .78);
                g.quadraticCurveTo(x + r * .8, y + r * .75, x + r, y - r * .2);
                g.closePath();
                g.fill();
                g.fillStyle = '#d97706';
                g.beginPath();
                g.ellipse(x, y - r * .2, r, r * .28, 0, 0, TAU);
                g.fill();
                g.fillStyle = '#fde68a';
                g.beginPath();
                g.ellipse(x, y - r * .2, r * .75, r * .17, 0, 0, TAU);
                g.fill();
                S.diyas.push({
                    x,
                    y: y - r * .3,
                    r
                });
            }

            /* ---------- dynamic Diwali helpers ---------- */
            function dwDrawFireworks() {
                if (!reduceMotion && S.fw.length < 1200 && --S.fwWait <= 0) {
                    S.rk.push({
                        x: rand(W * .12, W * .88),
                        y: H * .82,
                        vy: -rand(H * .011, H * .015),
                        ty: rand(H * .1, H * .38),
                        c: Math.floor(rand(0, dwCols.length))
                    });
                    S.fwWait = rand(30, 85);
                }
                ctx.save();
                ctx.globalCompositeOperation = 'lighter';
                S.rk = S.rk.filter(r => {
                    r.y += r.vy;
                    ctx.fillStyle = 'rgba(255,220,150,.9)';
                    ctx.fillRect(r.x - 1, r.y, 2, 6);
                    glow(ctx, r.x, r.y, 10, '255,200,120', .5);
                    if (r.y <= r.ty) {
                        const n = Math.round(70 * q()) + 20,
                            big = rand(2.2, 4.6);
                        for (let i = 0; i < n; i++) {
                            const a = rand(0, TAU),
                                sp = Math.sqrt(Math.random()) * big;
                            S.fw.push({
                                x: r.x,
                                y: r.y,
                                vx: Math.cos(a) * sp,
                                vy: Math.sin(a) * sp,
                                l: 1,
                                d: rand(.008, .018),
                                col: dwCols[r.c]
                            });
                        }
                        return false;
                    }
                    return true;
                });
                S.fw = S.fw.filter(p => p.l > 0);
                S.fw.forEach(p => {
                    p.vx *= .985;
                    p.vy = p.vy * .985 + .03;
                    p.x += p.vx;
                    p.y += p.vy;
                    p.l -= p.d;
                    ctx.globalAlpha = Math.max(0, p.l);
                    ctx.fillStyle = p.col;
                    ctx.fillRect(p.x, p.y, 2.2, 2.2);
                });
                ctx.restore();
            }

            /* Floating sky lanterns rising slowly */
            function dwDrawSkyLanterns() {
                S.sl.forEach(l => {
                    l.y -= l.v;
                    l.x += Math.sin(t / 90 + l.ph) * .25 + .1;
                    if (l.y < -40) {
                        l.y = H * rand(.85, 1.05);
                        l.x = rand(0, W);
                    }
                    if (l.x > W + 20) l.x = -20;
                    const fl = .7 + Math.sin(t / 6 + l.ph) * .15;
                    ctx.save();
                    ctx.globalCompositeOperation = 'lighter';
                    glow(ctx, l.x, l.y, l.s * 3.2, '255,150,50', .35 * fl);
                    ctx.restore();
                    ctx.fillStyle = `rgba(255,${150 + fl * 60 | 0},60,.92)`;
                    ctx.beginPath();
                    ctx.moveTo(l.x - l.s * .55, l.y - l.s * .5);
                    ctx.lineTo(l.x + l.s * .55, l.y - l.s * .5);
                    ctx.lineTo(l.x + l.s * .4, l.y + l.s * .6);
                    ctx.lineTo(l.x - l.s * .4, l.y + l.s * .6);
                    ctx.closePath();
                    ctx.fill();
                });
            }

            /* Flickering diya flames + glow */
            function dwDrawDiyas() {
                const fl = d => 1 + Math.sin(t / 4 + d.x) * .12 + Math.sin(t / 2.1 + d.x * .7) * .08;
                ctx.save();
                ctx.globalCompositeOperation = 'lighter';
                S.diyas.forEach(d => glow(ctx, d.x, d.y - d.r * .3, d.r * 5.5 * fl(d), '255,150,40', .35));
                ctx.restore();
                S.diyas.forEach(d => {
                    const f = fl(d),
                        h = d.r * 1.1 * f,
                        w = d.r * .38,
                        tip = d.x + Math.sin(t / 5 + d.x) * d.r * .15;
                    ctx.fillStyle = '#ff9a1f';
                    ctx.beginPath();
                    ctx.moveTo(d.x - w, d.y);
                    ctx.quadraticCurveTo(d.x - w * .5, d.y - h * .5, tip, d.y - h);
                    ctx.quadraticCurveTo(d.x + w * .5, d.y - h * .5, d.x + w, d.y);
                    ctx.closePath();
                    ctx.fill();
                    ctx.fillStyle = '#fff3b0';
                    ctx.beginPath();
                    ctx.moveTo(d.x - w * .5, d.y);
                    ctx.quadraticCurveTo(d.x - w * .25, d.y - h * .3, tip, d.y - h * .62);
                    ctx.quadraticCurveTo(d.x + w * .25, d.y - h * .3, d.x + w * .5, d.y);
                    ctx.closePath();
                    ctx.fill();
                });
            }

            /* Twinkling string-light bulbs on the wires */
            function dwDrawBulbs() {
                ctx.save();
                ctx.globalCompositeOperation = 'lighter';
                S.bulbs.forEach(b => {
                    const a = .5 + Math.sin(t / 12 + b.ph) * .4;
                    glow(ctx, b.x, b.y, b.r * 5, b.rgb, a * .55);
                    ctx.fillStyle = `rgba(${b.rgb},${.6 + a * .4})`;
                    ctx.beginPath();
                    ctx.arc(b.x, b.y, b.r, 0, TAU);
                    ctx.fill();
                });
                ctx.restore();
            }

            /* Swinging star lanterns (akash kandil) */
            function dwDrawKandils() {
                S.kan.forEach(k => {
                    const ang = Math.sin(t / 80 + k.ph) * .08,
                        ex = k.x + Math.sin(ang) * k.len,
                        ey = k.y + Math.cos(ang) * k.len,
                        fl = .8 + Math.sin(t / 5 + k.ph) * .1;
                    ctx.strokeStyle = 'rgba(20,8,10,.9)';
                    ctx.lineWidth = 1.3;
                    ctx.beginPath();
                    ctx.moveTo(k.x, k.y);
                    ctx.lineTo(ex, ey);
                    ctx.stroke();
                    ctx.save();
                    ctx.globalCompositeOperation = 'lighter';
                    glow(ctx, ex, ey + k.s, k.s * 4.5, k.rgb, .4 * fl);
                    ctx.restore();
                    ctx.save();
                    ctx.translate(ex, ey + k.s);
                    ctx.rotate(ang);
                    ctx.fillStyle = k.c;
                    ctx.beginPath();
                    for (let i = 0; i < 16; i++) {
                        const rr = i % 2 ? k.s * .5 : k.s,
                            a = i / 16 * TAU;
                        i ? ctx.lineTo(Math.cos(a) * rr, Math.sin(a) * rr) : ctx.moveTo(Math.cos(a) * rr, Math.sin(a) * rr);
                    }
                    ctx.closePath();
                    ctx.fill();
                    ctx.globalAlpha = fl;
                    ctx.fillStyle = '#fff6c8';
                    ctx.beginPath();
                    ctx.arc(0, 0, k.s * .28, 0, TAU);
                    ctx.fill();
                    ctx.globalAlpha = 1;
                    ctx.strokeStyle = k.c;
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(0, k.s);
                    ctx.lineTo(0, k.s * 1.9);
                    ctx.stroke();
                    ctx.restore();
                });
            }

            /* =====================================================
               SCENES  (sky -> back -> land -> mid -> fore -> front)
               To add a scene: add an entry here, then use its name
               in public/js/themes/theme-config.js
            ===================================================== */
            const scenes = {

                winter: {
                    sky() {
                        skyFill([
                            [0, '#050816'],
                            [.5, '#14284b'],
                            [.82, '#35557f'],
                            [1, '#6f8fb5']
                        ]);
                        moon(W * .8, H * .17, Math.min(W, H) * .04);
                    },
                    land() {
                        ridge(H * .60, H * .24, '#46607f', 11, '#e3edf9');
                        fogBand(H * .66, H * .05, '150,180,215', .35);
                        ridge(H * .70, H * .17, '#556f92', 22, '#eef5fc');
                        pines(H * .76, Math.round(W / 34), H * .10, H * .2, '#12223a', 5, true);
                        ridge(H * .83, H * .05, '#a9bdd6', 33, '#f2f7fd');
                        const s = Math.min(W, H) * .045;
                        S.win = {
                            x: W * .27,
                            y: H * .87 - s * .33,
                            s
                        };
                        cabin(W * .27, H * .87, s);
                    },
                    fore() {
                        pines(H * 1.0, Math.max(3, Math.round(W / 260)), H * .35, H * .5, '#0a1424', 9, true);
                    },
                    init() {
                        S.stars = makeStars(Math.round(W * H / 7000 * q()), H * .5);
                        S.snow = makeSnow(Math.round(160 * q()));
                    },
                    back() {
                        drawStars(S.stars, 0);
                        shooting();
                    },
                    front() {
                        const w = S.win;
                        glow(ctx, w.x, w.y, w.s * 3, '255,190,90', .22 + Math.sin(t / 7) * .04 + Math.sin(t /
                            3.1) * .03);
                        drawSnow();
                    }
                },

                summer: {
                    sky() {
                        S.sun = {
                            x: W * .78,
                            y: H * .2
                        };
                        skyFill([
                            [0, '#1e90e8'],
                            [.5, '#7cc7f5'],
                            [.8, '#cdeeff'],
                            [1, '#fff3c4']
                        ]);
                        sunDisc(S.sun.x, S.sun.y, Math.min(W, H) * .035, '255,244,190', '#fffbe0');
                    },
                    land() {
                        ridge(H * .60, H * .17, '#6aa84f', 3, '#a5d27a');
                        fogBand(H * .62, H * .04, '220,240,255', .25);
                        ridge(H * .70, H * .14, '#4a9440', 4, '#79bd58');
                        [.12, .33, .58, .86].forEach((p, i) => leafyTree(W * p, H * .76, H * (.2 + (i % 2) *
                            .06), ['#2e7d32', '#3b9140', '#256b2b', '#4aa14c'], i + 3));
                        ridge(H * .84, H * .08, '#2f7d33', 5, '#58b04d');
                        flowers(H * .86, ['#fde047', '#ffffff', '#f9a8d4', '#fb923c'], Math.round(W / 5), 9);
                    },
                    init() {
                        S.clouds = makeClouds(7, '255,255,255', H * .04, H * .35, .9);
                        S.birds = makeBirds(4);
                        S.pol = makeDrift(Math.round(60 * q()), .3, -.2, .8, 2, .3, .8);
                    },
                    back() {
                        glow(ctx, S.sun.x, S.sun.y, W * .12 * (1 + Math.sin(t / 60) * .04), '255,250,210', .5);
                        drawClouds(S.clouds);
                        drawBirds(S.birds, '#23405e');
                    },
                    front() {
                        drawDrift(S.pol, '255,240,170');
                        ctx.save();
                        ctx.globalCompositeOperation = 'lighter';
                        [
                            [.35, 22, .10],
                            [.6, 40, .07],
                            [.9, 14, .12],
                            [1.25, 60, .05]
                        ].forEach(([k, r, a]) =>
                            glow(ctx, S.sun.x + (W / 2 - S.sun.x) * k * 1.6, S.sun.y + (H / 2 - S.sun.y) *
                                k * 1.6, r, '255,240,200', a));
                        ctx.restore();
                    }
                },

                beach: {
                    sky() {
                        S.sun = {
                            x: W * .72,
                            y: H * .2
                        };
                        skyFill([
                            [0, '#2a8de0'],
                            [.3, '#7fcff6'],
                            [.5, '#dff3ff'],
                            [1, '#fff0c2']
                        ]);
                        sunDisc(S.sun.x, S.sun.y, Math.min(W, H) * .03, '255,244,190', '#fffbe6');
                    },
                    land() {
                        const hz = H * .5,
                            sy = H * .8;
                        S.hz = hz;
                        S.sy = sy;
                        g.fillStyle = lin(0, hz, 0, sy, [
                            [0, '#9fe0ea'],
                            [.12, '#34b7d3'],
                            [1, '#0a6a96']
                        ]);
                        g.fillRect(0, hz, W, sy - hz);
                        fogBand(hz, H * .03, '255,255,255', .45);
                        g.fillStyle = lin(0, sy - 40, 0, H, [
                            [0, '#ecd9a8'],
                            [1, '#c6a56a']
                        ]);
                        g.fillRect(0, sy - 40, W, H - sy + 40);
                    },
                    fore() {
                        palm(W * .07, H * 1.0, H * .62, W * .06);
                        palm(W * .93, H * 1.02, H * .68, -W * .07);
                        palm(W * .16, H * 1.03, H * .42, W * .035);
                    },
                    init() {
                        S.clouds = makeClouds(6, '255,255,255', H * .04, H * .3, .9);
                        S.birds = makeBirds(5);
                        S.glit = makeGlitter(S.sun.x, S.hz + 4, S.sy - 30, W * .3, 120);
                        S.glRgb = '255,255,255';
                    },
                    back() {
                        glow(ctx, S.sun.x, S.sun.y, W * .12, '255,250,210', .45 + Math.sin(t / 60) * .03);
                        drawClouds(S.clouds);
                        drawBirds(S.birds, '#ffffff');
                    },
                    mid() {
                        const sy = S.sy,
                            shore = x => sy + 16 + Math.sin(t / 55) * 14 + Math.sin(x / 130 + t / 40) * 7 + Math
                            .sin(x / 45 - t / 25) * 3;
                        seaRows(S.hz + 8, sy - 30, 8, '255,255,255', .28);
                        glitter();
                        ctx.fillStyle = 'rgba(120,90,50,.20)';
                        ctx.beginPath();
                        ctx.moveTo(0, shore(0));
                        for (let x = 0; x <= W; x += 10) ctx.lineTo(x, shore(x));
                        for (let x = W; x >= 0; x -= 10) ctx.lineTo(x, shore(x) + 20);
                        ctx.closePath();
                        ctx.fill();
                        ctx.fillStyle = lin(0, sy - 40, 0, sy + 40, [
                            [0, 'rgba(10,106,150,0)'],
                            [.7, 'rgba(70,190,215,.75)'],
                            [1, 'rgba(150,225,232,.85)']
                        ], ctx);
                        ctx.beginPath();
                        ctx.moveTo(0, sy - 40);
                        ctx.lineTo(W, sy - 40);
                        for (let x = W; x >= 0; x -= 10) ctx.lineTo(x, shore(x));
                        ctx.closePath();
                        ctx.fill();
                        ctx.lineCap = 'round';
                        ctx.strokeStyle = 'rgba(255,255,255,.8)';
                        ctx.lineWidth = 5;
                        ctx.beginPath();
                        for (let x = 0; x <= W; x += 10) x ? ctx.lineTo(x, shore(x)) : ctx.moveTo(x, shore(x));
                        ctx.stroke();
                        ctx.strokeStyle = 'rgba(255,255,255,.4)';
                        ctx.lineWidth = 2;
                        ctx.beginPath();
                        for (let x = 0; x <= W; x += 10) x ? ctx.lineTo(x, shore(x) - 12) : ctx.moveTo(x, shore(
                            x) - 12);
                        ctx.stroke();
                    }
                },

                forest: {
                    sky() {
                        skyFill([
                            [0, '#cfe8d0'],
                            [.5, '#f3f0c8'],
                            [1, '#fff6d8']
                        ]);
                        glow(g, W * .85, H * .08, W * .4, '255,245,200', .55);
                    },
                    land() {
                        ridge(H * .45, H * .20, '#8fb59a', 1, '#b7d4bd');
                        fogBand(H * .5, H * .06, '240,245,230', .5);
                        ridge(H * .55, H * .20, '#6f9f7f', 2, '#97bfa3');
                        fogBand(H * .6, H * .06, '240,245,230', .45);
                        pines(H * .64, Math.round(W / 28), H * .16, H * .28, '#4f8060', 3);
                        fogBand(H * .68, H * .06, '235,243,228', .4);
                        pines(H * .78, Math.round(W / 50), H * .26, H * .4, '#33603f', 4);
                        fogBand(H * .82, H * .05, '230,240,225', .3);
                        groundFill(H * .88, [
                            [0, '#1d3f29'],
                            [1, '#0f2a18']
                        ]);
                        pines(H * .9, Math.round(W / 110), H * .38, H * .55, '#1d3f29', 6);
                    },
                    fore() {
                        pines(H * 1.02, Math.max(3, Math.round(W / 300)), H * .6, H * .9, '#0b2013', 9);
                    },
                    init() {
                        S.ff = Array.from({
                            length: Math.round(40 * q())
                        }, () => ({
                            x: rand(0, W),
                            y: rand(H * .5, H),
                            r: rand(1.5, 3),
                            ph: rand(0, TAU),
                            sp: rand(.2, .6),
                            a: rand(0, TAU)
                        }));
                        S.pol = makeDrift(Math.round(50 * q()), .1, .15, .6, 1.6, .2, .5);
                        S.rays = Array.from({
                            length: 6
                        }, () => ({
                            x: rand(W * .3, W * 1.1),
                            w: rand(40, 120),
                            a: rand(.05, .12),
                            ph: rand(0, TAU)
                        }));
                        S.fog = Array.from({
                            length: 5
                        }, (_, i) => ({
                            img: cloudSprite(700, 200, '235,245,235', i + 20),
                            x: rand(-700, W),
                            y: rand(H * .55, H * .85),
                            v: rand(.1, .3)
                        }));
                    },
                    front() {
                        ctx.save();
                        ctx.globalCompositeOperation = 'lighter';
                        S.rays.forEach(r => {
                            const a = r.a * (.6 + .4 * Math.sin(t / 120 + r.ph));
                            ctx.fillStyle = lin(0, 0, 0, H * .9, [
                                [0, `rgba(255,248,200,${a})`],
                                [1, 'rgba(255,248,200,0)']
                            ], ctx);
                            ctx.beginPath();
                            ctx.moveTo(r.x, 0);
                            ctx.lineTo(r.x + r.w, 0);
                            ctx.lineTo(r.x + r.w - H * .45, H);
                            ctx.lineTo(r.x - H * .45, H);
                            ctx.closePath();
                            ctx.fill();
                        });
                        ctx.restore();
                        S.fog.forEach(f => {
                            f.x += f.v;
                            if (f.x > W) f.x = -700;
                            ctx.globalAlpha = .35;
                            ctx.drawImage(f.img, f.x, f.y, 700, 200);
                        });
                        ctx.globalAlpha = 1;
                        drawDrift(S.pol, '255,250,210');
                        drawFireflies();
                    }
                },

                autumn: {
                    sky() {
                        skyFill([
                            [0, '#f4a259'],
                            [.4, '#f8c780'],
                            [.75, '#fde7b3'],
                            [1, '#fff3d6']
                        ]);
                        glow(g, W * .28, H * .5, W * .5, '255,190,110', .6);
                        sunDisc(W * .28, H * .5, Math.min(W, H) * .03, '255,200,120', '#fff4cf');
                    },
                    land() {
                        ridge(H * .55, H * .20, '#c97b3c', 1, '#e9a763');
                        fogBand(H * .6, H * .05, '255,220,170', .4);
                        ridge(H * .65, H * .16, '#a65a2a', 2, '#cf8445');
                        const pal = ['#d9480f', '#e8590c', '#f08c00', '#c92a2a', '#fab005'];
                        [.1, .27, .44, .62, .78, .93].forEach((p, i) => leafyTree(W * p, H * .76, H * (.26 + (
                            i % 3) * .05), pal, i + 11));
                        ridge(H * .82, H * .06, '#7a3f1c', 3, '#a8602e');
                        const r = rng(5),
                            cols = ['#d9480f', '#f08c00', '#c92a2a', '#fab005', '#8a4b1f'];
                        for (let i = 0; i < 520; i++) {
                            g.fillStyle = cols[Math.floor(r() * cols.length)];
                            g.beginPath();
                            g.ellipse(r() * W, H * .86 + r() * H * .14, 3 + r() * 3, 1.5 + r() * 1.5, r() * 3,
                                0, TAU);
                            g.fill();
                        }
                    },
                    fore() {
                        const pal = ['#d9480f', '#e8590c', '#f08c00', '#c92a2a', '#fab005'];
                        leafyTree(W * .08, H * 1.0, H * .85, pal, 21);
                        leafyTree(W * .93, H * 1.0, H * .8, pal, 22);
                    },
                    init() {
                        S.clouds = makeClouds(5, '255,220,170', H * .05, H * .3, .8);
                        S.birds = makeBirds(4);
                        const cs = ['#ea580c', '#dc2626', '#f59e0b', '#b45309', '#9a3412'];
                        S.leaves = Array.from({
                            length: Math.round(55 * q())
                        }, () => ({
                            x: rand(0, W),
                            y: rand(-H, H),
                            s: rand(7, 14),
                            vy: rand(.6, 1.6),
                            sway: rand(.6, 1.4),
                            ph: rand(0, TAU),
                            rot: rand(0, TAU),
                            vr: rand(-.03, .03),
                            c: cs[Math.floor(rand(0, 5))]
                        }));
                    },
                    back() {
                        drawClouds(S.clouds);
                        drawBirds(S.birds, '#4a2a14');
                    },
                    front() {
                        drawLeaves();
                    }
                },

                spring: {
                    sky() {
                        skyFill([
                            [0, '#7ec8f5'],
                            [.5, '#c9e8fb'],
                            [.85, '#ffe7ee'],
                            [1, '#fff5f0']
                        ]);
                        glow(g, W * .2, H * .12, W * .35, '255,250,220', .5);
                    },
                    land() {
                        ridge(H * .60, H * .14, '#8cc06a', 1, '#b8dd8c');
                        fogBand(H * .62, H * .04, '255,240,245', .3);
                        ridge(H * .70, H * .14, '#6aa84f', 2, '#97cc6d');
                        const pal = ['#f9a8d4', '#fbcfe8', '#f472b6', '#fce7f3'];
                        [.16, .38, .63, .84].forEach((p, i) => leafyTree(W * p, H * .76, H * (.22 + (i % 2) *
                            .06), pal, i + 31));
                        ridge(H * .86, H * .08, '#4d9a3e', 3, '#76c05a');
                        flowers(H * .88, ['#f9a8d4', '#ffffff', '#fde047', '#c4b5fd'], Math.round(W / 5), 12);
                    },
                    fore() {
                        leafyTree(W * .1, H * 1.0, H * .8, ['#f9a8d4', '#fbcfe8', '#f472b6', '#fce7f3'], 41);
                    },
                    init() {
                        S.clouds = makeClouds(6, '255,255,255', H * .04, H * .3, .85);
                        S.birds = makeBirds(4);
                        S.petals = Array.from({
                            length: Math.round(60 * q())
                        }, () => ({
                            x: rand(0, W),
                            y: rand(-H, H),
                            s: rand(3, 6),
                            vy: rand(.5, 1.3),
                            ph: rand(0, TAU),
                            rot: rand(0, TAU),
                            vr: rand(-.04, .04)
                        }));
                        S.pol = makeDrift(Math.round(30 * q()), .2, -.1, .8, 1.8, .3, .7);
                    },
                    back() {
                        drawClouds(S.clouds);
                        drawBirds(S.birds, '#35506b');
                    },
                    front() {
                        drawDrift(S.pol, '255,245,200');
                        drawPetals();
                    }
                },

                rain: {
                    sky() {
                        skyFill([
                            [0, '#0d1117'],
                            [.5, '#1e2733'],
                            [1, '#3a4553']
                        ]);
                    },
                    land() {
                        ridge(H * .60, H * .20, '#1a232d', 1, '#2b3846');
                        fogBand(H * .66, H * .06, '120,135,155', .35);
                        pines(H * .80, Math.round(W / 40), H * .12, H * .24, '#0f161d', 4);
                        groundFill(H * .86, [
                            [0, '#1b2530'],
                            [1, '#0b0f14']
                        ]);
                        const r = rng(3);
                        for (let i = 0; i < 6; i++) {
                            g.fillStyle = 'rgba(160,185,220,.07)';
                            g.beginPath();
                            g.ellipse(r() * W, H * (.9 + r() * .08), 60 + r() * 120, 6 + r() * 6, 0, 0, TAU);
                            g.fill();
                        }
                    },
                    init() {
                        S.clouds = makeClouds(9, '70,82,100', -H * .02, H * .3, .95, 2.2, 400, 800);
                        S.rain = Array.from({
                            length: Math.round(480 * q())
                        }, () => ({
                            x: rand(-100, W),
                            y: rand(0, H),
                            l: rand(12, 26),
                            v: rand(14, 24)
                        }));
                        S.spl = [];
                        S.fl = 0;
                        S.bolt = null;
                    },
                    back() {
                        drawClouds(S.clouds);
                    },
                    front() {
                        ctx.strokeStyle = 'rgba(185,205,235,.42)';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        S.rain.forEach(d => {
                            ctx.moveTo(d.x, d.y);
                            ctx.lineTo(d.x - d.l * .18, d.y + d.l);
                            d.y += d.v;
                            d.x -= d.v * .18;
                            if (d.y > H) {
                                if (S.spl.length < 150 && Math.random() < .5) S.spl.push({
                                    x: d.x,
                                    y: rand(H * .9, H),
                                    r: 1,
                                    a: .5
                                });
                                d.y = -d.l;
                                d.x = rand(0, W + 100);
                            }
                        });
                        ctx.stroke();
                        S.spl = S.spl.filter(s => s.a > 0);
                        S.spl.forEach(s => {
                            s.r += .6;
                            s.a -= .04;
                            ctx.strokeStyle = `rgba(200,220,255,${s.a})`;
                            ctx.beginPath();
                            ctx.ellipse(s.x, s.y, s.r * 2, s.r * .6, 0, 0, TAU);
                            ctx.stroke();
                        });
                        if (!reduceMotion && S.fl <= 0 && Math.random() < .004) {
                            S.fl = 1;
                            S.bolt = makeBolt();
                        }
                        if (S.fl > 0) {
                            ctx.fillStyle = `rgba(210,225,255,${S.fl * .28})`;
                            ctx.fillRect(0, 0, W, H);
                            if (S.fl > .55 && S.bolt) {
                                ctx.save();
                                ctx.strokeStyle = '#fff';
                                ctx.lineWidth = 2.2;
                                ctx.shadowColor = '#bcd4ff';
                                ctx.shadowBlur = 18;
                                ctx.beginPath();
                                S.bolt.forEach((p, i) => i ? ctx.lineTo(p[0], p[1]) : ctx.moveTo(p[0], p[1]));
                                ctx.stroke();
                                ctx.restore();
                            }
                            S.fl -= .05;
                        }
                    }
                },

                night: {
                    sky() {
                        skyFill([
                            [0, '#02030a'],
                            [.6, '#0b1530'],
                            [1, '#1c2c52']
                        ]);
                        milkyWay();
                        moon(W * .25, H * .2, Math.min(W, H) * .05);
                    },
                    land() {
                        ridge(H * .72, H * .22, '#0b1530', 1, '#17274a');
                        ridge(H * .84, H * .15, '#060c1c', 2, '#0d1830');
                        pines(H * .9, Math.round(W / 40), H * .08, H * .16, '#03060d', 4);
                        groundFill(H * .9, [
                            [0, '#050a14'],
                            [1, '#02040a']
                        ]);
                        S.fx = W * .62;
                        S.fy = H * .94;
                        g.save();
                        g.translate(S.fx, S.fy);
                        g.fillStyle = '#3a2415';
                        g.rotate(.4);
                        g.fillRect(-18, -3, 36, 6);
                        g.rotate(-.8);
                        g.fillRect(-18, -3, 36, 6);
                        g.restore();
                    },
                    init() {
                        S.stars = makeStars(Math.round(W * H / 6000 * q()), H * .7);
                        S.sp = [];
                    },
                    back() {
                        drawStars(S.stars, 0);
                        shooting();
                    },
                    front() {
                        campfire();
                    }
                },

                aurora: {
                    sky() {
                        skyFill([
                            [0, '#010409'],
                            [.5, '#06122b'],
                            [1, '#0f2a3d']
                        ]);
                    },
                    land() {
                        ridge(H * .72, H * .20, '#07141f', 1, '#1b3a4d');
                        pines(H * .84, Math.round(W / 36), H * .08, H * .17, '#030a10', 3);
                        g.fillStyle = lin(0, H * .88, 0, H, [
                            [0, 'rgba(30,200,150,.28)'],
                            [1, 'rgba(5,20,30,.92)']
                        ]);
                        g.fillRect(0, H * .88, W, H * .12);
                    },
                    init() {
                        S.stars = makeStars(Math.round(W * H / 6500 * q()), H * .6);
                        S.rib = makeAurora();
                    },
                    back() {
                        drawStars(S.stars, 0);
                        drawAurora();
                        shooting();
                    }
                },

                sunset: {
                    sky() {
                        const hz = H * .6;
                        S.hz = hz;
                        S.sun = {
                            x: W * .5,
                            y: hz - H * .02
                        };
                        skyFill([
                            [0, '#171447'],
                            [.2, '#4a2a86'],
                            [.38, '#c63f7e'],
                            [.52, '#ff7e3d'],
                            [.6, '#ffd07a'],
                            [1, '#ffd07a']
                        ]);
                        sunDisc(S.sun.x, S.sun.y, Math.min(W, H) * .06, '255,170,80', '#fff0b8');
                        ridge(hz + 6, H * .09, '#1d1233', 5, '#3a2050', 1.6);
                    },
                    land() {
                        g.fillStyle = lin(0, S.hz, 0, H, [
                            [0, '#ffb766'],
                            [.12, '#d2557a'],
                            [.5, '#5b2a74'],
                            [1, '#12123a']
                        ]);
                        g.fillRect(0, S.hz, W, H - S.hz);
                    },
                    init() {
                        S.clouds = makeClouds(6, '255,150,120', H * .08, H * .35, .75);
                        S.birds = makeBirds(6);
                        S.glit = makeGlitter(S.sun.x, S.hz + 4, H * .95, W * .25, 150);
                        S.glRgb = '255,225,150';
                    },
                    back() {
                        glow(ctx, S.sun.x, S.sun.y, W * .25 * (1 + Math.sin(t / 80) * .03), '255,170,80', .25);
                        drawClouds(S.clouds);
                        drawBirds(S.birds, '#1a0f2a');
                    },
                    front() {
                        seaRows(S.hz + 8, H * .97, 12, '255,220,170', .25);
                        glitter();
                    }
                },

                galaxy: {
                    sky() {
                        skyFill([
                            [0, '#02010a'],
                            [1, '#0a0520']
                        ]);
                        g.globalCompositeOperation = 'lighter';
                        glow(g, W * .25, H * .35, W * .4, '124,58,237', .28);
                        glow(g, W * .7, H * .65, W * .45, '14,165,233', .22);
                        glow(g, W * .5, H * .2, W * .35, '236,72,153', .18);
                        glow(g, W * .88, H * .25, W * .3, '251,146,60', .08);
                        g.globalCompositeOperation = 'source-over';
                        milkyWay();
                        const px = W * .78,
                            py = H * .3,
                            r = Math.min(W, H) * .12;
                        const ring = (a0, a1) => {
                            g.save();
                            g.translate(px, py);
                            g.rotate(-.4);
                            g.scale(1, .28);
                            g.strokeStyle = 'rgba(221,214,254,.55)';
                            g.lineWidth = r * .09;
                            g.beginPath();
                            g.arc(0, 0, r * 1.7, a0, a1);
                            g.stroke();
                            g.restore();
                        };
                        ring(Math.PI, TAU);
                        g.fillStyle = (() => {
                            const gr = g.createRadialGradient(px - r * .4, py - r * .4, r * .1, px, py,
                                r);
                            gr.addColorStop(0, '#c4b5fd');
                            gr.addColorStop(.6, '#6d28d9');
                            gr.addColorStop(1, '#1e1b4b');
                            return gr;
                        })();
                        g.beginPath();
                        g.arc(px, py, r, 0, TAU);
                        g.fill();
                        ring(0, Math.PI);
                    },
                    init() {
                        S.stars = makeStars(Math.round(W * H / 4500 * q()), H);
                    },
                    back() {
                        drawStars(S.stars, .05);
                        shooting();
                    }
                },

                /* =================================================
                   HALLOWEEN
                   harvest moon, castle, haunted house, graveyard,
                   pumpkin patch, swinging lanterns, ghosts, witch,
                   bats, wisps, glowing eyes, spider, fog, embers
                ================================================= */
                halloween: {
                    sky() {
                        const u = Math.min(W, H);
                        skyFill([
                            [0, '#07020f'],
                            [.35, '#1d0a36'],
                            [.6, '#4a1650'],
                            [.8, '#c4531a'],
                            [1, '#f08a24']
                        ]);
                        glow(g, W * .5, H * .78, W * .7, '255,120,30', .22);
                        const mr = u * .085,
                            mx = W * .74,
                            my = H * .24;
                        S.moon = {
                            x: mx,
                            y: my,
                            r: mr
                        };
                        glow(g, mx, my, mr * 8, '255,140,40', .3);
                        glow(g, mx, my, mr * 3, '255,170,70', .45);
                        g.fillStyle = lin(mx - mr, my - mr, mx + mr, my + mr, [
                            [0, '#ffe0a0'],
                            [1, '#ff8a2a']
                        ]);
                        g.beginPath();
                        g.arc(mx, my, mr, 0, TAU);
                        g.fill();
                        const rr = rng(8);
                        g.fillStyle = 'rgba(160,70,10,.28)';
                        for (let i = 0; i < 9; i++) {
                            const a = rr() * TAU,
                                d = Math.sqrt(rr()) * mr * .78;
                            g.beginPath();
                            g.arc(mx + Math.cos(a) * d, my + Math.sin(a) * d, mr * (.06 + rr() * .14), 0, TAU);
                            g.fill();
                        }
                    },
                    land() {
                        const u = Math.min(W, H),
                            hx = W * .24,
                            hy = H * .83,
                            hs = u * .06;
                        ridge(H * .62, H * .16, '#1a0830', 1, '#3a1650');
                        hwCastle(W * .8, H * .66, u * .05);
                        fogBand(H * .67, H * .05, '170,90,160', .3);
                        ridge(H * .72, H * .09, '#120624', 3, '#241038');
                        pines(H * .79, Math.round(W / 34), H * .08, H * .17, '#0a0316', 7);
                        ridge(H * .81, H * .06, '#0c0516', 2, '#170a26');
                        hwHouse(hx, hy, hs);
                        groundFill(H * .83, [
                            [0, '#10071b'],
                            [1, '#040107']
                        ]);
                        hwPath(hx, hy, hs);
                        hwTree(W * .5, H * .87, H * .36, 5, '#05020a');
                        [.42, .5, .6, .68, .76, .84, .92].forEach((p, i) =>
                            hwGrave(W * p, H * (.865 + (i % 2) * .025), u * .03 * (.8 + (i % 3) * .2), i % 4));
                        hwFence(H * .895, W * .36, W * 1.0, H * .035);
                        const r = rng(21),
                            list = [];
                        for (let i = 0; i < 9; i++) {
                            const y = H * (.93 + r() * .05);
                            list.push({
                                x: (i + .5) / 9 * W + (r() - .5) * W * .06,
                                y,
                                r: u * (.028 + ((y - H * .93) / (H * .05)) * .02 + r() * .01),
                                f: i % 3
                            });
                        }
                        list.push({
                            x: W * .12,
                            y: H * .955,
                            r: u * .07,
                            f: 0
                        });
                        list.push({
                            x: W * .64,
                            y: H * .965,
                            r: u * .06,
                            f: 2
                        });
                        list.sort((a, b) => a.y - b.y).forEach(p => hwPumpkin(p.x, p.y, p.r, p.f));
                    },
                    fore() {
                        const u = Math.min(W, H);
                        hwTree(W * 1.0, H * 1.04, H * .95, 31, '#030106');
                        hwTree(W * 0.0, H * 1.04, H * .8, 32, '#030106');
                        hwBranch();
                        hwCobweb(0, 0, u * .3, 1);
                        hwCobweb(W, 0, u * .24, -1);
                    },
                    init() {
                        S.stars = makeStars(Math.round(W * H / 8000 * q()), H * .55);
                        S.clouds = makeClouds(5, '35,12,55', H * .08, H * .38, .85, 1.2, 300, 600);
                        S.bats = hwBats(Math.round(10 * q()) + 3);
                        S.ghosts = hwGhosts(Math.round(4 * q()) + 1);
                        S.embers = makeDrift(Math.round(45 * q()), .1, -.5, .8, 2, .3, .8);
                        S.fog = Array.from({
                            length: 5
                        }, (_, i) => ({
                            img: cloudSprite(700, 200, '190,150,210', i + 40),
                            x: rand(-700, W),
                            y: rand(H * .72, H * .95),
                            v: rand(.1, .3)
                        }));
                        const cs = ['#ea580c', '#c2410c', '#f59e0b', '#7c2d12', '#6b21a8'];
                        S.leaves = Array.from({
                            length: Math.round(25 * q())
                        }, () => ({
                            x: rand(0, W),
                            y: rand(-H, H),
                            s: rand(6, 12),
                            vy: rand(.6, 1.5),
                            sway: rand(.6, 1.4),
                            ph: rand(0, TAU),
                            rot: rand(0, TAU),
                            vr: rand(-.03, .03),
                            c: cs[Math.floor(rand(0, 5))]
                        }));
                        S.eyes = Array.from({
                            length: Math.round(6 * q()) + 2
                        }, () => ({
                            x: rand(W * .05, W * .95),
                            y: rand(H * .72, H * .82),
                            s: rand(1.6, 2.6),
                            sp: rand(30, 70),
                            ph: rand(0, TAU),
                            rgb: Math.random() < .5 ? '255,220,60' : '120,255,90'
                        }));
                        S.wisps = Array.from({
                            length: Math.round(6 * q()) + 2
                        }, () => ({
                            x: rand(0, W),
                            by: rand(H * .8, H * .92),
                            ph: rand(0, TAU),
                            sp: rand(.2, .5)
                        }));
                        S.lan = [.45, .85].map((k, i) => {
                            const p = hwBranchPt(k);
                            return {
                                x: p[0],
                                y: p[1],
                                len: H * (.07 + i * .035),
                                ph: rand(0, TAU)
                            };
                        });
                        S.spider = {
                            x: W * .92,
                            y0: H * .1,
                            len: H * .2,
                            ph: rand(0, TAU)
                        };
                        S.witch = null;
                        S.wait = 200;
                        S.fl = 0;
                    },
                    back() {
                        drawStars(S.stars, 0);
                        const m = S.moon;
                        ctx.save();
                        ctx.globalCompositeOperation = 'lighter';
                        glow(ctx, m.x, m.y, m.r * 5, '255,150,50', .14 + Math.sin(t / 90) * .04);
                        ctx.restore();
                        // distant lightning flicker behind the clouds
                        if (!reduceMotion && S.fl <= 0 && Math.random() < .0025) S.fl = 1;
                        if (S.fl > 0) {
                            ctx.fillStyle = `rgba(190,160,255,${S.fl * S.fl * .2})`;
                            ctx.fillRect(0, 0, W, H);
                            S.fl -= .04;
                        }
                        hwDrawWitch();
                        drawClouds(S.clouds);
                        hwDrawBats(S.bats);
                    },
                    mid() {
                        hwDrawEyes();
                        hwDrawGhosts(S.ghosts);
                    },
                    front() {
                        ctx.save();
                        ctx.globalCompositeOperation = 'lighter';
                        (S.wins || []).forEach(w => {
                            const f = .2 + Math.sin(t / 9 + w.x) * .05 + Math.sin(t / 3.3 + w.y) * .04;
                            glow(ctx, w.x, w.y, w.r, w.rgb, f);
                        });
                        (S.pumps || []).forEach(p => {
                            const f = .38 + Math.sin(t / 6 + p.x) * .08 + Math.sin(t / 2.7 + p.x) * .05;
                            glow(ctx, p.x, p.y - p.r * .1, p.r * 3.4, '255,150,40', f);
                        });
                        ctx.restore();
                        hwDrawWisps();
                        S.fog.forEach(f => {
                            f.x += f.v;
                            if (f.x > W) f.x = -700;
                            ctx.globalAlpha = .3;
                            ctx.drawImage(f.img, f.x, f.y, 700, 200);
                        });
                        ctx.globalAlpha = 1;
                        drawDrift(S.embers, '255,150,50');
                        drawLeaves();
                        hwDrawLanterns();
                        hwDrawSpider();
                    }
                }
                ,

                /* =================================================
                   DIWALI
                   night sky with fireworks, temple, rangoli, diyas,
                   marigold garlands, string lights, star lanterns,
                   floating sky lanterns, sparkles
                ================================================= */
                diwali: {
                    sky() {
                        skyFill([
                            [0, '#07031a'],
                            [.4, '#1f0b3d'],
                            [.68, '#5a1f45'],
                            [.88, '#c4501c'],
                            [1, '#f59e2a']
                        ]);
                        glow(g, W * .5, H * .82, W * .7, '255,140,40', .25);
                    },
                    land() {
                        const u = Math.min(W, H),
                            cx = W * .5,
                            cy = H * .9,
                            rr = u * .34;
                        ridge(H * .72, H * .1, '#1a0a2e', 4, '#3a1650');
                        fogBand(H * .76, H * .05, '230,120,60', .22);
                        dwTemple(cx, H * .8, u * .07);
                        ridge(H * .84, H * .05, '#12061f', 6, '#1e0b30');
                        groundFill(H * .84, [
                            [0, '#2a0d1a'],
                            [1, '#0e0410']
                        ]);
                        dwRangoli(cx, cy, rr);
                        const ring = [];
                        for (let i = 0; i < 18; i++) {
                            const a = i / 18 * TAU,
                                sn = Math.sin(a);
                            ring.push({
                                x: cx + Math.cos(a) * rr * 1.12,
                                y: cy + sn * rr * .26 * 1.12,
                                r: u * (.012 + .009 * (sn + 1) / 2)
                            });
                        }
                        ring.sort((a, b) => a.y - b.y).forEach(d => dwDiya(d.x, d.y, d.r));
                        dwDiya(W * .1, H * .955, u * .035);
                        dwDiya(W * .9, H * .955, u * .035);
                    },
                    fore() {
                        dwGarland();
                    },
                    init() {
                        const u = Math.min(W, H),
                            lights = ['255,200,80', '255,120,60', '255,90,140', '160,220,255'],
                            kc = [
                                ['#ff3d71', '255,61,113'],
                                ['#ffb703', '255,183,3'],
                                ['#c77dff', '199,125,255'],
                                ['#4cc9f0', '76,201,240'],
                                ['#fb5607', '251,86,7']
                            ];
                        S.stars = makeStars(Math.round(W * H / 8000 * q()), H * .55);
                        S.rk = [];
                        S.fw = [];
                        S.fwWait = 20;
                        S.embers = makeDrift(Math.round(40 * q()), .1, -.4, .8, 2, .3, .8);
                        S.sl = Array.from({
                            length: Math.round(7 * q()) + 2
                        }, () => ({
                            x: rand(0, W),
                            y: rand(H * .3, H),
                            v: rand(.25, .6),
                            s: rand(9, 15),
                            ph: rand(0, TAU)
                        }));
                        S.bulbs = [];
                        [0, 1].forEach(row => {
                            const n = Math.round(W / (u * .05));
                            for (let i = 0; i < n; i++) {
                                const p = dwWire(row, (i + .5) / n);
                                S.bulbs.push({
                                    x: p[0],
                                    y: p[1] + u * .004,
                                    r: u * .005,
                                    rgb: lights[(i + row) % lights.length],
                                    ph: rand(0, TAU)
                                });
                            }
                        });
                        S.kan = [.12, .3, .5, .7, .88].map((k, i) => {
                            const p = dwWire(0, k);
                            return {
                                x: p[0],
                                y: p[1],
                                len: H * (.08 + (i % 2) * .04),
                                s: u * .03,
                                c: kc[i % kc.length][0],
                                rgb: kc[i % kc.length][1],
                                ph: rand(0, TAU)
                            };
                        });
                    },
                    back() {
                        drawStars(S.stars, 0);
                        dwDrawFireworks();
                        dwDrawSkyLanterns();
                    },
                    front() {
                        ctx.save();
                        ctx.globalCompositeOperation = 'lighter';
                        (S.wins || []).forEach(w => {
                            const f = .2 + Math.sin(t / 9 + w.x) * .05 + Math.sin(t / 3.3 + w.y) * .04;
                            glow(ctx, w.x, w.y, w.r, w.rgb, f);
                        });
                        ctx.restore();
                        dwDrawDiyas();
                        drawDrift(S.embers, '255,190,70');
                        dwDrawBulbs();
                        dwDrawKandils();
                    }
                }

            };

            /* =====================================================
               ENGINE
            ===================================================== */
            function frame() {
                const sc = scenes[scene];
                ctx.clearRect(0, 0, W, H);
                ctx.drawImage(skyC, 0, 0, W, H);
                sc.back && sc.back();
                ctx.drawImage(landC, 0, 0, W, H);
                sc.mid && sc.mid();
                ctx.drawImage(foreC, 0, 0, W, H);
                sc.front && sc.front();
            }

            function loop() {
                t++;
                frame();
                raf = requestAnimationFrame(loop);
            }

            function setScene(name) {
                cancelAnimationFrame(raf);
                if (name !== 'none' && !scenes[name]) name = 'none';
                scene = name;
                syncThemeWithScene(name);
                S = {};
                t = 0;
                ctx.clearRect(0, 0, W, H);

                if (name === 'none') {
                    document.body.removeAttribute('data-scene');
                } else {
                    document.body.setAttribute('data-scene', name);
                    [skyX, landX, foreX].forEach(c => c.clearRect(0, 0, W, H));
                    const sc = scenes[name];
                    g = skyX;
                    sc.sky && sc.sky();
                    g = landX;
                    sc.land && sc.land();
                    g = foreX;
                    sc.fore && sc.fore();
                    sc.init && sc.init();
                    if (reduceMotion) {
                        t = 1;
                        frame();
                    } else loop();
                }
                localStorage.setItem('scene', name);
                menu.querySelectorAll('li').forEach(li => li.classList.toggle('active', li.dataset.scene === name));
            }

            /* ---------- menu ---------- */
            btn.addEventListener('click', e => {
                e.stopPropagation();
                btn.setAttribute('aria-expanded', menu.classList.toggle('open'));
            });
            menu.addEventListener('click', e => {
                const li = e.target.closest('li');
                if (!li) return;
                // A manually selected scene temporarily disables weather automation.
                if (typeof weatherAutoEnabled !== 'undefined' && weatherAutoEnabled) {
                    weatherAutoEnabled = false;
                    localStorage.setItem('weatherAutoEnabled', 'false');
                    syncWeatherToggle();
                    weatherIcon.textContent = '🎨';
                    weatherText.textContent = 'Manual scene';
                }
                setScene(li.dataset.scene);
                menu.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
            });
            document.addEventListener('click', () => {
                menu.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
            });

            let rt;
            window.addEventListener('resize', () => {
                clearTimeout(rt);
                rt = setTimeout(() => {
                    // ignore small height-only changes (mobile address bar)
                    if (Math.abs(window.innerWidth - lastW) < 2 && Math.abs(window.innerHeight -
                            lastH) < 120) return;
                    resize();
                    if (scene !== 'none') setScene(scene);
                }, 200);
            });

            /* =====================================================
               LIVE WEATHER + TIME BASED SCENE
               All rules live in public/js/themes/theme-config.js
               (priority order is applied by theme-rules.js):
                 1. Seasonal override (e.g. Oct 31 -> halloween, all day)
                 2. Thunderstorm / Rain          -> rain
                 3. Snow                         -> winter
                 4. Temperature <= 15°C          -> winter
                 5. Cloudy / Fog                 -> forest
                 6. Clear sky + seasonal hours   (e.g. October 5 PM - 6 AM -> halloween)
                 7. Time of day: night / sunset / autumn / summer
            ===================================================== */
            const weatherIcon = document.getElementById('weatherIcon');
            const weatherText = document.getElementById('weatherText');
            const weatherAutoToggle = document.getElementById('weatherAutoToggle');
            let weatherAutoEnabled = localStorage.getItem('weatherAutoEnabled') !== 'false';
            let weatherRefreshTimer = null;

            // The button contains <span id="weatherState">, so only that span is updated.
            function syncWeatherToggle() {
                const state = document.getElementById('weatherState');
                if (state) state.textContent = weatherAutoEnabled ? 'ON' : 'OFF';
                weatherAutoToggle.setAttribute('aria-pressed', String(weatherAutoEnabled));
            }

            /* Resolve + show the scene. `current` = Open-Meteo "current" object, or null
               when weather is unavailable (date + time rules still work). */
            function applyAutoScene(current) {
                const info = ThemeRules.resolve({
                    code: current ? current.weather_code : null,
                    temp: current ? current.temperature_2m : NaN,
                    localTime: current ? current.time : null
                });
                setScene(info.scene);
                weatherIcon.textContent = info.icon;
                const temp = current && Number.isFinite(current.temperature_2m) ?
                    ` · ${Math.round(current.temperature_2m)}°C` : '';
                weatherText.textContent = `${info.label}${temp}`;
                weatherText.title = current ?
                    'Live weather. Browser location is used when allowed; Delhi is the fallback. Rule: ' + info.reason :
                    'Weather unavailable – using date and time only. Rule: ' + info.reason;
                return info;
            }

            async function fetchWeatherAt(latitude, longitude) {
                const url =
                    `https://api.open-meteo.com/v1/forecast?latitude=${encodeURIComponent(latitude)}&longitude=${encodeURIComponent(longitude)}&current=temperature_2m,weather_code,is_day&timezone=auto`;
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) throw new Error('Weather service unavailable.');
                const data = await response.json();
                if (!data.current || typeof data.current.weather_code !== 'number') throw new Error(
                    'Invalid weather data.');
                return data.current;
            }

            async function fetchLiveWeather() {
                if (!weatherAutoEnabled) return;
                let current = null;
                try {
                    try {
                        if (!navigator.geolocation) throw new Error('Geolocation unavailable.');
                        const position = await new Promise((resolve, reject) => {
                            navigator.geolocation.getCurrentPosition(resolve, reject, {
                                enableHighAccuracy: false,
                                timeout: 7000,
                                maximumAge: 900000
                            });
                        });
                        current = await fetchWeatherAt(position.coords.latitude, position.coords.longitude);
                    } catch (localError) {
                        // Browser location may be denied; Delhi is the fallback location.
                        current = await fetchWeatherAt(28.6139, 77.2090);
                    }
                } catch (error) {
                    current = null; // offline: date/time rules still apply (Oct 31 => Halloween)
                }
                if (!weatherAutoEnabled) return;
                applyAutoScene(current);
            }

            weatherAutoToggle.addEventListener('click', function() {
                weatherAutoEnabled = !weatherAutoEnabled;
                localStorage.setItem('weatherAutoEnabled', String(weatherAutoEnabled));
                syncWeatherToggle();
                if (weatherAutoEnabled) {
                    applyAutoScene(null);
                    fetchLiveWeather();
                } else {
                    weatherIcon.textContent = '🎨';
                    weatherText.textContent = 'Manual scene';
                }
            });

            syncWeatherToggle();

            // Keep the timer alive even if Auto Weather starts OFF and is enabled later.
            // Every 15 minutes the scene is re-evaluated (weather + date + time of day).
            weatherRefreshTimer = window.setInterval(function() {
                if (weatherAutoEnabled) fetchLiveWeather();
            }, 15 * 60 * 1000);
            window.addEventListener('beforeunload', () => {
                if (weatherRefreshTimer) window.clearInterval(weatherRefreshTimer);
            });

            resize();
            // Auto Weather ON: show a date/time based scene instantly, then refine with live weather.
            // Auto Weather OFF: restore the manual scene.
            if (!weatherAutoEnabled) {
                setScene(localStorage.getItem('scene') || 'none');
            } else {
                applyAutoScene(null);
                fetchLiveWeather();
            }
        });
</script>