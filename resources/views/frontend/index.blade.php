@extends('frontend.layouts.app')

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');

        /* =========================
           All accent colors below are pulled from the theme tokens
           (--primary, --secondary, --success, --warning, --danger,
           --card-bg, --text, --border) defined in app.blade.php, so this
           page repaints correctly across every data-theme value.
           Status/attendance colors (present, absent, late, etc.) are
           intentionally kept as fixed semantic hues — they work like a
           legend and should mean the same thing no matter which theme
           is active.

           PAGE LAYOUT
             left column  : Calendar  ->  Leaves -> Deductions & working hours (dropdown)
             right column : Attendance ->  Break
        ========================= */

        /* Layout */
        .dashboard {
            width: 100%;
            max-width: 100%;
            padding: 30px;
            box-sizing: border-box;
        }

        .dashboard *,
        .dashboard *::before,
        .dashboard *::after {
            box-sizing: border-box;
        }

        @media (max-width: 700px) {
            .dashboard { padding: 15px; }
        }

        @media (max-width: 380px) {
            .dashboard { padding: 10px; }
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
            width: 100%;
        }

        @media (max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .cards {
                gap: 12px;
                margin-bottom: 20px;
            }
        }

        @media (max-width: 380px) {
            .cards { gap: 9px; }
        }

        .card {
            width: 100%;
            background: var(--card-bg);
            color: var(--text);
            border: 1px solid var(--border);

            padding: 20px;
            border-radius: 16px;

            position: relative;
            overflow: hidden;

            transition: .3s ease;

            box-shadow: 0 5px 20px rgba(0, 0, 0, .15);
        }

        @media (max-width: 700px) {
            .card {
                padding: 15px;
                border-radius: 14px;
            }
        }

        @media (max-width: 380px) {
            .card { padding: 12px; }
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px color-mix(in srgb, var(--primary) 28%, transparent);
        }

        .card > div:first-of-type {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            opacity: .85;
        }

        @media (max-width: 380px) {
            .card > div:first-of-type { font-size: 10px; }
        }

        .card h2 {
            margin: 8px 0 0;
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 28px;
            letter-spacing: -.01em;
        }

        @media (max-width: 700px) {
            .card h2 { font-size: 23px; }
        }

        @media (max-width: 380px) {
            .card h2 { font-size: 20px; }
        }

        .card-icon {
            position: absolute;
            right: 15px;
            bottom: 15px;
            width: 50px;
            max-width: 50px;
            height: auto;
            opacity: 0.85;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, .2));
        }

        @media (max-width: 700px) {
            .card-icon {
                width: 40px;
                max-width: 40px;
                right: 10px;
                bottom: 10px;
            }
        }

        @media (max-width: 380px) {
            .card-icon {
                width: 34px;
                max-width: 34px;
            }
        }

        /* MAIN GRID */
        .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            align-items: start;
            width: 100%;
            position: relative;
            overflow: visible;
        }

        @media (max-width: 900px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .main-grid {
                display: flex;
                flex-direction: column;
                gap: 15px;
            }
        }

        /* LEFT COLUMN (calendar + leaves + deductions)
           z-index keeps the calendar tooltips above the right column. */
        .left-panel {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
            position: relative;
            z-index: 1;
        }

        @media (max-width: 700px) {
            .left-panel { gap: 15px; }
        }

        /* GLASS CARD */
        .glass {
            width: 100%;
            min-width: 0;

            background: var(--card-bg);
            color: var(--text);

            border: 1px solid var(--border);

            border-radius: 16px;
            padding: 20px;

            backdrop-filter: blur(20px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, .08);

            transition: .3s;
        }

        @media (max-width: 700px) {
            .glass { padding: 15px; }
        }

        @media (max-width: 380px) {
            .glass { padding: 12px; }
        }

        .glass h3 {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 17px;
            margin: 0 0 12px;
        }

        @media (max-width: 700px) {
            .glass h3 { font-size: 15px; }
        }

        .glass:hover {
            transform: translateY(-5px);
            transition: 0.3s;
            box-shadow: 0 10px 30px color-mix(in srgb, var(--primary) 22%, transparent);
        }

        /* TITLE */
        h1 {
            margin-bottom: 15px;
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 26px;
            letter-spacing: -.01em;
        }

        @media (max-width: 700px) {
            h1 {
                font-size: 23px;
                margin-bottom: 13px;
            }
        }

        /* CALENDAR */
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .calendar-header { margin-bottom: 14px; }
        }

        .calendar-header button {
            flex: 0 0 40px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--card-bg);
            color: var(--text);
            border: 1px solid var(--border);
            font-size: 18px;
            cursor: pointer;
            transition: .25s ease;
        }

        @media (max-width: 700px) {
            .calendar-header button {
                width: 36px;
                height: 36px;
                flex-basis: 36px;
            }
        }

        .calendar-header button:hover {
            background: color-mix(in srgb, var(--primary) 14%, transparent);
            border-color: var(--primary);
            color: var(--primary);
        }

        .calendar-header span {
            min-width: 0;
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 600;
            text-align: center;
        }

        @media (max-width: 700px) {
            .calendar-header span { font-size: 17px; }
        }

        .weekdays,
        .days {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
            text-align: center;
        }

        @media (max-width: 700px) {
            .weekdays,
            .days { gap: 5px; }
        }

        @media (max-width: 380px) {
            .weekdays,
            .days { gap: 3px; }
        }

        .weekdays span {
            font-weight: 700;
            color: var(--text);
            opacity: 0.65;
            font-size: 11px;
            letter-spacing: .06em;
            text-transform: uppercase;
            padding: 10px 0;
        }

        @media (max-width: 700px) {
            .weekdays span {
                font-size: 9px;
                padding: 7px 0;
            }
        }

        .day {
            box-sizing: border-box;
            width: 45px;
            height: 45px;
            margin: auto;
            border-radius: 50%;
            border: 2px solid transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: 0.3s;
            cursor: pointer;
            color: var(--text);
            position: relative;
            overflow: visible;
        }

        @media (max-width: 700px) {
            .day,
            .empty-day {
                width: 36px;
                height: 36px;
            }

            .day { font-size: 12px; }
        }

        @media (max-width: 380px) {
            .day,
            .empty-day {
                width: 32px;
                height: 32px;
            }

            .day { font-size: 11px; }
        }

        .day:hover {
            transform: scale(1.1);
        }

        /* Attendance Colors — fixed semantic legend, consistent across all themes */
        .present { background: #22c55e; }
        .absent { background: #ef4444; }
        .half { background: #f59e0b; }
        .leave { background: #008080; color: white; }
        .late { background: rgb(116, 0, 145); color: black; }
        .early-leave { background: #3b82f6; }
        .short-leave { background: #ec4899; }
        .late-early-out { background: #7c3aed; }
        .holiday { background: #14b8a6; }
        .weekend { background: color-mix(in srgb, var(--text) 22%, var(--card-bg)); }

        .today {
            border-color: var(--primary);
            font-weight: bold;
        }

        .empty-day {
            visibility: hidden;
        }

        /* Legend */
        .legend {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .legend {
                gap: 7px;
                margin-top: 15px;
            }
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 5px 12px 5px 8px;
            white-space: nowrap;
        }

        @media (max-width: 700px) {
            .legend-item {
                font-size: 11px;
                padding: 5px 9px 5px 7px;
            }
        }

        @media (max-width: 380px) {
            .legend-item { font-size: 10px; }
        }

        .legend-color {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            display: inline-block;
        }

        @media (max-width: 700px) {
            .legend-color {
                width: 11px;
                height: 11px;
            }
        }

        /* LEAVES (below the calendar)
           Six balanced tiles instead of a wide table, so it reads well at
           any width and needs no separate mobile layout. */
        .leaves-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .leaves-head h3 {
            margin: 0;
        }

        .leaves-link {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--primary);
            white-space: nowrap;
        }

        .leave-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        @media (max-width: 700px) {
            .leave-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        .leave-stat {
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            text-align: left;
        }

        .leave-stat.is-key {
            border-color: color-mix(in srgb, var(--primary) 55%, var(--border));
            background: color-mix(in srgb, var(--primary) 10%, transparent);
        }

        .leave-stat-label {
            font-size: 12px;
            font-weight: 500;
            line-height: 1.3;
            opacity: .65;
        }

        .leave-stat-value {
            margin-top: 4px;
            font-family: 'Fraunces', serif;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        @media (max-width: 380px) {
            .leave-stat { padding: 10px 11px; }
            .leave-stat-value { font-size: 21px; }
        }

        /* =========================
           DEDUCTIONS & WORKING HOURS (below the leaves, dropdown)
           Title stays on the left; a small Show/Hide button sits on the
           right of the header. The body animates height using
           grid-template-rows (0fr -> 1fr), so no JS measuring is needed.
           Deduction tiles reuse the .leave-stats / .leave-stat styles above.
        ========================= */
        .dw-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .dw-head-text {
            min-width: 0;
        }

        .dw-head-text h3 {
            margin: 0;
        }

        .dw-summary {
            display: block;
            margin-top: 3px;
            font-size: 12.5px;
            opacity: .6;
            font-variant-numeric: tabular-nums;
        }

        .dw-toggle {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 8px 7px 14px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--card-bg);
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .25s ease, border-color .25s ease, color .25s ease;
        }

        .dw-toggle:hover {
            background: color-mix(in srgb, var(--primary) 14%, transparent);
            border-color: var(--primary);
            color: var(--primary);
        }

        .dw-toggle:focus-visible {
            outline: 3px solid color-mix(in srgb, var(--primary) 60%, transparent);
            outline-offset: 2px;
        }

        .dw-chevron {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            transition: transform .3s ease;
        }

        .dw.is-open .dw-chevron {
            transform: rotate(180deg);
        }

        .dw-collapse {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows .35s ease;
        }

        .dw.is-open .dw-collapse {
            grid-template-rows: 1fr;
        }

        .dw-collapse-inner {
            min-height: 0;
            overflow: hidden;
            visibility: hidden;
            transition: visibility 0s linear .35s;
        }

        .dw.is-open .dw-collapse-inner {
            visibility: visible;
            transition-delay: 0s;
        }

        .dw-body {
            padding-top: 16px;
        }

        @media (max-width: 380px) {
            .dw-toggle-label { display: none; }
            .dw-toggle { padding: 7px 8px; }
        }

        .dw-block + .dw-block {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .dw-title {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .dw-title span:last-child {
            font-weight: 500;
            opacity: .6;
        }

        .dw-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 9px 0;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .dw-row:last-of-type {
            border-bottom: 0;
        }

        .dw-row small {
            display: block;
            font-size: 12px;
            opacity: .6;
        }

        .dw-value {
            flex: 0 0 auto;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .dw-row.is-key {
            margin-top: 6px;
            padding: 12px 14px;
            border: 1px solid color-mix(in srgb, var(--primary) 55%, var(--border));
            border-radius: 12px;
            background: color-mix(in srgb, var(--primary) 10%, transparent);
        }

        .dw-row.is-key .dw-value {
            font-family: 'Fraunces', serif;
            font-size: 22px;
            font-weight: 700;
        }

        .dw-bar {
            display: flex;
            height: 10px;
            margin-top: 12px;
            border-radius: 999px;
            overflow: hidden;
            background: var(--border);
        }

        .dw-bar-work {
            background: var(--success);
            transition: width .6s ease;
        }

        .dw-bar-break {
            background: var(--warning);
            transition: width .6s ease;
        }

        .dw-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 8px;
            font-size: 12px;
            opacity: .75;
        }

        .dw-legend i {
            display: inline-block;
            width: 9px;
            height: 9px;
            margin-right: 6px;
            border-radius: 50%;
        }

        @media (prefers-reduced-motion: reduce) {
            .dw-chevron,
            .dw-toggle,
            .dw-collapse,
            .dw-collapse-inner {
                transition: none;
            }
        }

        /* RIGHT PANEL (attendance + break)
           NOTE: deliberately no z-index here. An explicit z-index + position:relative
           creates a new stacking context, and anything nested inside (like a Bootstrap
           modal) gets trapped below the modal-backdrop that Bootstrap appends to <body>.
           If you need this panel to layer above siblings, give it a z-index but keep the
           modal markup OUTSIDE of it (see bottom of this file). */
        .right-panel {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
            position: relative;
        }

        @media (max-width: 1100px) and (min-width: 701px) {
            .right-panel {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                align-items: start;
            }

            .right-panel > * {
                min-width: 0;
            }
        }

        @media (max-width: 700px) {
            .right-panel { gap: 15px; }
        }

        .card-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .card-link:hover {
            color: inherit;
            text-decoration: none;
        }

        /* =========================
           ATTENDANCE CARD (same look as the Break card)
        ========================= */
        .att {
            text-align: left;
            transition: border-color .3s ease, box-shadow .3s ease;
        }

        .att.is-in {
            border-color: color-mix(in srgb, var(--success) 60%, var(--border));
            box-shadow:
                0 0 0 3px color-mix(in srgb, var(--success) 14%, transparent),
                0 4px 16px rgba(0, 0, 0, .08);
        }

        .att-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 2px;
        }

        .att .att-head h3 {
            margin: 0;
        }

        .att-date {
            margin: 0;
            font-size: 12.5px;
            opacity: .6;
        }

        .att-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px 4px 10px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
            background: color-mix(in srgb, var(--text) 8%, transparent);
            border: 1px solid var(--border);
            transition: background .3s ease, border-color .3s ease;
        }

        .att.is-in .att-pill {
            background: color-mix(in srgb, var(--success) 14%, transparent);
            border-color: color-mix(in srgb, var(--success) 50%, transparent);
        }

        .att.is-done .att-pill {
            background: color-mix(in srgb, var(--primary) 14%, transparent);
            border-color: color-mix(in srgb, var(--primary) 50%, transparent);
        }

        .att-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: color-mix(in srgb, var(--text) 40%, transparent);
        }

        .att.is-in .att-dot {
            background: var(--success);
            animation: att-pulse 1.8s ease-out infinite;
        }

        .att.is-done .att-dot {
            background: var(--primary);
        }

        @keyframes att-pulse {
            0%   { box-shadow: 0 0 0 0 color-mix(in srgb, var(--success) 55%, transparent); }
            100% { box-shadow: 0 0 0 8px transparent; }
        }

        .att-dial {
            position: relative;
            width: min(100%, 210px);
            margin: 14px auto;
        }

        .att-dial svg {
            display: block;
            width: 100%;
            height: auto;
        }

        .att-track {
            fill: none;
            stroke: var(--border);
            stroke-width: 12;
        }

        .att-progress {
            fill: none;
            stroke: var(--primary);
            stroke-width: 12;
            stroke-linecap: round;
            transition: stroke-dashoffset 1s linear, stroke .3s ease;
        }

        .att.is-in .att-progress {
            stroke: var(--success);
        }

        .att-tick {
            stroke: var(--border);
            stroke-width: 3;
            stroke-linecap: round;
            transition: stroke .4s ease;
        }

        .att-tick.lit {
            stroke: var(--primary);
        }

        .att.is-in .att-tick.lit {
            stroke: var(--success);
        }

        .att-readout {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            pointer-events: none;
        }

        .att-time {
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 28px;
            line-height: 1.05;
            letter-spacing: -.01em;
            font-variant-numeric: tabular-nums;
            font-feature-settings: "tnum";
            color: var(--text);
        }

        .att-caption {
            width: 120px;
            margin-top: 6px;
            font-size: 12px;
            line-height: 1.3;
            color: var(--text);
            opacity: .65;
        }

        .att-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            margin: 0;
            border: 1px solid var(--border);
            border-radius: 12px;
            text-align: left;
        }

        .att-stats > div {
            min-width: 0;
            padding: 10px 14px;
        }

        .att-stats > div + div {
            border-left: 1px solid var(--border);
        }

        .att-stats dt {
            margin: 0;
            font-size: 12px;
            font-weight: 500;
            opacity: .65;
        }

        .att-stats dd {
            margin: 2px 0 0;
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .att-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 46px;
            margin-top: 14px;
            padding: 10px 16px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .att-btn svg {
            flex: 0 0 auto;
        }

        .att-btn.in {
            background: linear-gradient(135deg, var(--danger), var(--warning));
        }

        .att-btn.out {
            background: linear-gradient(135deg, var(--success), color-mix(in srgb, var(--success) 100%, black 18%));
        }

        .att-btn.done {
            background: color-mix(in srgb, var(--text) 16%, var(--card-bg));
            color: var(--text);
        }

        .att-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
            box-shadow: 0 8px 18px rgba(0, 0, 0, .16);
        }

        .att-btn:focus-visible {
            outline: 3px solid color-mix(in srgb, var(--primary) 60%, transparent);
            outline-offset: 2px;
        }

        .att-btn:disabled {
            opacity: .75;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            filter: none;
        }

        @media (max-width: 380px) {
            .att-time { font-size: 24px; }
            .att-stats > div { padding: 9px 11px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .att,
            .att-pill,
            .att-progress,
            .att-tick,
            .att-btn {
                transition: none;
            }

            .att-dot {
                animation: none;
            }
        }

        /* Modern Status Tooltip */
        .attendance-tooltip {
            position: absolute;
            bottom: 60px;
            left: 50%;
            transform: translateX(-50%) translateY(10px);

            min-width: 260px;
            max-width: 320px;
            padding: 14px 16px;

            background: var(--card-bg);
            border-radius: 16px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);

            color: #fff;
            font-size: 13px;
            text-align: left;

            box-shadow: 0 15px 35px rgba(0, 0, 0, .25);

            opacity: 0;
            visibility: hidden;

            transition: all .25s ease;

            z-index: 100;
        }

        /* Hover doesn't work on touch devices, so below the same
           breakpoint used elsewhere in this file, the tooltip is
           driven by a tap (see the .tooltip-open class + JS) instead
           of :hover, and it re-docks as a small centered popup so it
           never gets clipped by the screen edge no matter which day
           (even the first/last column) was tapped. */
        @media (max-width: 700px) {

            .day:hover {
                transform: none;
            }

            .day:hover .attendance-tooltip {
                opacity: 0;
                visibility: hidden;
            }

            .attendance-tooltip {
                position: fixed;
                top: 50%;
                left: 50%;
                bottom: auto;
                transform: translate(-50%, -50%) scale(.95);
                width: min(88vw, 300px);
                min-width: 0;
                max-width: 300px;
                z-index: 101;
            }

            .attendance-tooltip::after {
                display: none;
            }

        }

        @media (max-width: 380px) {

            .attendance-tooltip {
                width: min(92vw, 260px);
                padding: 12px 14px;
                font-size: 12px;
            }

        }

        .attendance-tooltip::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%) rotate(45deg);

            width: 16px;
            height: 16px;

            background: inherit;
            border-right: inherit;
            border-bottom: inherit;
        }

        .day:hover .attendance-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        /* Explicit "open" state, toggled by JS on tap — works the same
           way as :hover on desktop, and drives the fixed centered
           popup on mobile (see media query below). */
        .day.tooltip-open .attendance-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        /* Dimmed backdrop shown behind the tapped-open tooltip on
           mobile so it reads as a small popup rather than a stray
           floating box, and taps outside of it close it. */
        .tooltip-backdrop {
            display: none;
        }

        @media (max-width: 700px) {

            .day.tooltip-open .attendance-tooltip {
                transform: translate(-50%, -50%) scale(1);
            }

            .tooltip-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .45);
                opacity: 0;
                visibility: hidden;
                z-index: 99;
                transition: opacity .25s ease;
                pointer-events: none;
            }

            .tooltip-backdrop.active {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

        }

        .tooltip-title {
            font-family: 'Fraunces', serif;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
        }

        .tooltip-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 7px;
        }

        .tooltip-row:last-child {
            margin-bottom: 0;
        }

        .tooltip-label {
            color: rgb(255 255 255);
            font-weight: 500;
        }

        .tooltip-value {
            font-weight: 600;
        }

        .tooltip-present { background: #22c55e; }
        .tooltip-absent { background: #ef4444; }
        .tooltip-half { background: #f59e0b; }
        .tooltip-leave { background: #06b6d4; }
        .tooltip-late { background: #8b5cf6; }
        .tooltip-early-leave { background: #3b82f6; }
        .tooltip-short-leave { background: #ec4899; }
        .tooltip-late-early-out { background: #7c3aed; }
        .tooltip-holiday { background: #14b8a6; }

        /* Stat cards — each maps to a distinct theme token so they stay
           recognizable at a glance but repaint correctly per theme */
        .attendance-card {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }
        .leave-card {
            background: linear-gradient(135deg, var(--secondary), color-mix(in srgb, var(--secondary) 100%, black 20%));
            color: white;
        }
        .policy-card {
            background: linear-gradient(135deg, var(--success), color-mix(in srgb, var(--success) 100%, black 18%));
            color: white;
        }
        .holiday-card {
            background: linear-gradient(135deg, var(--warning), color-mix(in srgb, var(--warning) 100%, black 12%));
            color: white;
        }

        /* Modal — theme-aware instead of Bootstrap's fixed bg-dark */
        .modal-content {
            background: var(--card-bg);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .modal-header,
        .modal-footer {
            border-color: var(--border);
        }

        .modal-title {
            font-family: 'Fraunces', serif;
        }

        /* Defensive: make sure the modal always wins over any local stacking context */
        .modal {
            z-index: 1060;
        }

        .modal-backdrop {
            z-index: 1055;
        }
    </style>

    <div class="dashboard">

        <!-- Cards -->
        <div class="cards">

            <a href="{{ route('index.page') }}" class="card-link">
                <div class="card attendance-card">
                    <div>Attendance</div>
                    <h2>{{ $presentDays }}/{{ $totalDaysInMonth }}</h2>
                    <img src="{{ asset('img/Mask group (14) (1).png') }}" class="card-icon" alt="Attendance">
                </div>
            </a>

            <a href="{{ route('leave.page') }}" class="card-link">
                <div class="card leave-card">
                    <div>Leaves</div>
                    <h2>{{ $currentMonthLeaves }}</h2>
                    <img src="{{ asset('img/Mask group (15) (1).png') }}" class="card-icon" alt="Leaves">
                </div>
            </a>

            <a href="{{ route('policy.company') }}" class="card-link">
                <div class="card policy-card">
                    <div>Policy</div>
                    <h2>View</h2>
                    <img src="{{ asset('img/Mask group (16) (1).png') }}" class="card-icon" alt="Policy">
                </div>
            </a>

            <a href="{{ route('holidays') }}" class="card-link">
                <div class="card holiday-card">
                    <div>Holidays</div>
                    <h2>View</h2>
                    <img src="{{ asset('img/Mask group (17) (1).png') }}" class="card-icon" alt="Holidays">
                </div>
            </a>

        </div>

        <h1>Attendance & Leaves</h1>

        <div class="main-grid">

            <!-- ============ LEFT: Calendar, then Leaves ============ -->
            <div class="left-panel">

                <!-- Calendar -->
                <div class="glass">

                    <div class="calendar-header">
                        <button type="button" onclick="changeMonth(-1)" aria-label="Previous month">&larr;</button>
                        <span id="monthLabel"></span>
                        <button type="button" onclick="changeMonth(1)" aria-label="Next month">&rarr;</button>
                    </div>

                    <div class="weekdays">
                        <span>Sun</span><span>Mon</span><span>Tue</span>
                        <span>Wed</span><span>Thu</span>
                        <span>Fri</span><span>Sat</span>
                    </div>

                    <!-- MUST BE EMPTY -->
                    <div class="days"></div>

                    <!-- Dimmed backdrop for the tap-to-show mobile tooltip popup -->
                    <div class="tooltip-backdrop" id="tooltipBackdrop"></div>

                    <div class="legend">

                        <div class="legend-item">
                            <span class="legend-color" style="background:#22c55e"></span>
                            Present
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#ef4444"></span>
                            Absent
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#f59e0b"></span>
                            Half Day
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#3b82f6"></span>
                            Early Out
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#8b5cf6"></span>
                            Late
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#ec4899"></span>
                            Short Leave
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#7c3aed"></span>
                            Late + Early Out
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#06b6d4"></span>
                            On Leave
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#14b8a6"></span>
                            Holiday
                        </div>

                        <div class="legend-item">
                            <span class="legend-color" style="background:#374151"></span>
                            Weekend
                        </div>

                    </div>

                </div>
                <!-- /Calendar -->

                <!-- Leaves (below the calendar) -->
                @php
                    $balanceLeaves = $leaveData['data']['balance_leaves'] ?? [];
                    $paid = collect($balanceLeaves)->firstWhere('type_name', 'PAID');
                    $carry = collect($balanceLeaves)->firstWhere('type_name', 'CARRYFORWARD');
                    $unpaid = collect($balanceLeaves)->firstWhere('type_name', 'UNPAID');

                    $paidTotal = $paid['total'] ?? 0;
                    $paidRemaining = $paid['remaining'] ?? 0;
                    $paidUsed = $paid['used'] ?? 0;

                    $carryRemaining = $carry['remaining'] ?? 0;
                    $carryUsed = $carry['used'] ?? 0;

                    $totalAvailable = $paidRemaining + $carryRemaining;
                    $totalUsed = $paidUsed + $carryUsed;

                    $unpaidUsed = $unpaid['used'] ?? 0;

                    $fmt = fn($n) => (float) $n == 0 ? '0' : rtrim(rtrim((string) (float) $n, '0'), '.');
                @endphp

                <a href="{{ route('leave.page') }}" class="card-link">
                    <div class="glass">

                        <div class="leaves-head">
                            <h3>Leaves</h3>
                            <span class="leaves-link">View details &rarr;</span>
                        </div>

                        <div class="leave-stats">

                            <div class="leave-stat">
                                <div class="leave-stat-label">Pre+Yearly Total</div>
                                <div class="leave-stat-value">{{ $fmt($paidTotal) }}</div>
                            </div>

                            <div class="leave-stat">
                                <div class="leave-stat-label">Upcoming Month Leaves</div>
                                <div class="leave-stat-value">{{ $fmt($paidRemaining) }}</div>
                            </div>

                            <div class="leave-stat">
                                <div class="leave-stat-label">Carryforward</div>
                                <div class="leave-stat-value">{{ $fmt($carryRemaining) }}</div>
                            </div>

                            <div class="leave-stat is-key">
                                <div class="leave-stat-label">Total Available</div>
                                <div class="leave-stat-value">{{ $fmt($totalAvailable) }}</div>
                            </div>

                            <div class="leave-stat">
                                <div class="leave-stat-label">Used</div>
                                <div class="leave-stat-value">{{ $fmt($totalUsed) }}</div>
                            </div>

                            <div class="leave-stat">
                                <div class="leave-stat-label">Total Unpaid</div>
                                <div class="leave-stat-value">{{ $fmt($unpaidUsed) }}</div>
                            </div>

                        </div>
                    </div>
                </a>
                <!-- /Leaves -->

                <!-- Deductions & working hours (below the leaves, dropdown closed by default) -->
                <div class="glass dw" id="dwBox">

                    <div class="dw-head">
                        <div class="dw-head-text">
                            <h3>Deductions &amp; working hours</h3>
                            <span class="dw-summary" id="dwSummary">Working 00:00:00</span>
                        </div>

                        <button type="button"
                                class="dw-toggle"
                                id="dwToggle"
                                aria-expanded="false"
                                aria-controls="dwPanel"
                                aria-label="Show or hide deductions and working hours">
                            <span class="dw-toggle-label" id="dwToggleLabel">Show</span>
                            <span class="dw-chevron" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2.5"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </span>
                        </button>
                    </div>

                    <div class="dw-collapse" id="dwPanel" role="region" aria-labelledby="dwToggle">
                        <div class="dw-collapse-inner">
                            <div class="dw-body">

                                <!-- 1. Attendance deductions (month shown in the calendar) -->
                                <div class="dw-block">
                                    <div class="dw-title">
                                        <span>Attendance deductions</span>
                                        <span id="dwMonthLabel"></span>
                                    </div>

                                    <div class="leave-stats">
                                        <div class="leave-stat">
                                            <div class="leave-stat-label">Late</div>
                                            <div class="leave-stat-value" id="dwLate">0</div>
                                        </div>
                                        <div class="leave-stat">
                                            <div class="leave-stat-label">Early out</div>
                                            <div class="leave-stat-value" id="dwEarly">0</div>
                                        </div>
                                        <div class="leave-stat">
                                            <div class="leave-stat-label">Short leave</div>
                                            <div class="leave-stat-value" id="dwShort">0</div>
                                        </div>
                                        <div class="leave-stat">
                                            <div class="leave-stat-label">Half day</div>
                                            <div class="leave-stat-value" id="dwHalf">0</div>
                                        </div>
                                        <div class="leave-stat">
                                            <div class="leave-stat-label">Absent</div>
                                            <div class="leave-stat-value" id="dwAbsent">0</div>
                                        </div>
                                        <div class="leave-stat is-key">
                                            <div class="leave-stat-label">Deduction (days)</div>
                                            <div class="leave-stat-value" id="dwDeduct">0</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Break deduction (today) -->
                                <div class="dw-block">
                                    <div class="dw-title">
                                        <span>Break deduction</span>
                                        <span>Today</span>
                                    </div>

                                    <div class="dw-row">
                                        <div>
                                            Break time
                                            <small id="dwBreakCount">No breaks yet</small>
                                        </div>
                                        <span class="dw-value" id="dwBreakValue">0 min</span>
                                    </div>
                                </div>

                                <!-- 3. Working hours (today) -->
                                <div class="dw-block">
                                    <div class="dw-title">
                                        <span>Working hours</span>
                                        <span>Today</span>
                                    </div>

                                    <div class="dw-row">
                                        <span>Punch hours</span>
                                        <span class="dw-value" id="dwGross">00:00:00</span>
                                    </div>

                                    <div class="dw-row">
                                        <span>Break time</span>
                                        <span class="dw-value" id="dwBreakMinus">&minus; 00:00:00</span>
                                    </div>

                                    <div class="dw-row is-key">
                                        <span>Working hours</span>
                                        <span class="dw-value" id="dwNet">00:00:00</span>
                                    </div>

                                    <div class="dw-bar" aria-hidden="true">
                                        <div class="dw-bar-work" id="dwBarWork" style="width:0%"></div>
                                        <div class="dw-bar-break" id="dwBarBreak" style="width:0%"></div>
                                    </div>

                                    <div class="dw-legend">
                                        <span><i style="background:var(--success)"></i>Working</span>
                                        <span><i style="background:var(--warning)"></i>Break</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
                <!-- /Deductions & working hours -->

            </div>
            <!-- /left-panel -->

            <!-- ============ RIGHT: Attendance, then Break ============ -->
            <div class="right-panel">

                <!-- Attendance -->
                <form method="POST" action="{{ route('attendance.punch') }}" id="punchForm">
                    @csrf

                    <input type="hidden" name="type" id="punchType" value="in">
                    <input type="hidden" name="employee_id" value="{{ session('user.employee_id') }}">
                    <input type="hidden" name="company_id" value="{{ session('user.company_id') }}">
                    <input type="hidden" name="source" value="WEB">

                    <div class="glass att" id="attBox">

                        <div class="att-head">
                            <h3>Attendance</h3>

                            <span class="att-pill">
                                <span class="att-dot"></span>
                                <span id="attStatusLabel">Not punched in</span>
                            </span>
                        </div>

                        <p class="att-date">{{ now()->format('l, d F Y') }}</p>

                        <div class="att-dial">
                            <svg viewBox="0 0 200 200" aria-hidden="true">
                                <circle class="att-track" cx="100" cy="100" r="80" />
                                <circle id="progressCircle" class="att-progress" cx="100" cy="100" r="80"
                                    transform="rotate(-90 100 100)" />
                                <g id="attTicks"></g>
                            </svg>

                            <div class="att-readout">
                                <div class="att-time" id="totalHours" role="timer">00:00:00</div>
                                <div class="att-caption" id="attCaption">Punch in to start</div>
                            </div>
                        </div>

                        <dl class="att-stats">
                            <div>
                                <dt>Punch in</dt>
                                <dd id="attInTime">&ndash;</dd>
                            </div>
                            <div>
                                <dt>Punch out</dt>
                                <dd id="attOutTime">&ndash;</dd>
                            </div>
                        </dl>

                        <button type="submit" id="punchBtn" class="att-btn in">
                            Punch In
                        </button>

                    </div>
                </form>
                <!-- /Attendance -->

                <!-- Break card (resources/views/frontend/partial/break-card.blade.php) -->
                @include('frontend.partial.break-card')

            </div>
            <!-- /right-panel -->

        </div>
        <!-- /main-grid -->

        <!--
            Punch Out confirmation modal.
            IMPORTANT: this lives OUTSIDE .right-panel on purpose. .right-panel (or any
            ancestor with position:relative + z-index) creates its own stacking context,
            which traps this modal below Bootstrap's backdrop (Bootstrap appends the
            backdrop directly to <body>, at the page's root stacking context). That trap
            is exactly what made the modal visible but unclickable.
        -->
        <div class="modal fade" id="punchOutModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            Confirm Punch Out
                        </h5>
                    </div>

                    <div class="modal-body">
                        Are you sure you want to Punch Out?
                        <br><br>
                        Once punched out, today's attendance will be completed.
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="button" id="confirmPunchOutBtn" class="btn btn-danger">
                            Yes, Punch Out
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>
    <!-- /dashboard -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        /* =========================
           📅 MONTH NAVIGATION
        ========================= */
        const attendanceData = @json($attendanceData ?? []);
        const todayAttendance = @json($todayAttendance);

        let currentDate = new Date();

        function buildAttendanceMap(data) {

            let map = {};

            data.forEach(item => {

                let statusClass = '';

                switch ((item.status || '').toUpperCase()) {

                    case 'PRESENT':
                        statusClass = 'present';
                        break;

                    case 'ABSENT':
                        statusClass = 'absent';
                        break;

                    case '1ST_HALF_DAY':
                    case '2ND_HALF_DAY':
                        statusClass = 'half';
                        break;

                    case 'ON_LEAVE':
                        statusClass = 'leave';
                        break;

                    case 'LATE':
                        statusClass = 'late';
                        break;

                    case 'EARLY_OUT':
                        statusClass = 'early-leave';
                        break;

                    case 'SHORT_LEAVE':
                        statusClass = 'short-leave';
                        break;

                    case 'LATE_EARLY_OUT':
                        statusClass = 'late-early-out';
                        break;

                    case 'HOLIDAY':
                        statusClass = 'holiday';
                        break;
                }

                map[item.date] = {
                    class: statusClass,
                    status: item.status,
                    check_in: item.check_in,
                    check_out: item.check_out,
                    total_hours: item.total_hours
                };
            });

            return map;
        }

        const attendanceMap = buildAttendanceMap(attendanceData);

        function formatDate(year, month, day) {
            return year + '-' +
                String(month + 1).padStart(2, '0') + '-' +
                String(day).padStart(2, '0');
        }

        function renderMonth() {

            const options = {
                month: 'long',
                year: 'numeric'
            };

            document.getElementById("monthLabel").innerText =
                currentDate.toLocaleDateString('en-US', options);

            const daysContainer = document.querySelector(".days");
            daysContainer.innerHTML = "";

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const today = new Date();

            const firstDay = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
                daysContainer.innerHTML += `<div class="empty-day"></div>`;
            }

            for (let day = 1; day <= totalDays; day++) {

                let dateObj = new Date(year, month, day);
                let formattedDate = formatDate(year, month, day);

                let classes = ["day"];

                if (
                    day === today.getDate() &&
                    month === today.getMonth() &&
                    year === today.getFullYear()
                ) {
                    classes.push("today");
                }

                let tooltipHtml = '';

                if (attendanceMap[formattedDate]) {

                    classes.push(attendanceMap[formattedDate].class);

                    const attendance = attendanceMap[formattedDate];

                    tooltipHtml = `
<div class="attendance-tooltip tooltip-${attendance.class}">

    <div class="tooltip-title">
        📅 ${formattedDate}
    </div>

    <div class="tooltip-row">
        <span class="tooltip-label">Status</span>
        <span class="tooltip-value">${attendance.status || '-'}</span>
    </div>

    <div class="tooltip-row">
        <span class="tooltip-label">Punch In</span>
        <span class="tooltip-value">
            ${
                attendance.check_in
                ? attendance.check_in.split(' ')[1]
                : '-'
            }
        </span>
    </div>

    <div class="tooltip-row">
        <span class="tooltip-label">Punch Out</span>
        <span class="tooltip-value">
            ${
                attendance.check_out
                ? attendance.check_out.split(' ')[1]
                : '-'
            }
        </span>
    </div>

    <div class="tooltip-row">
        <span class="tooltip-label">Total Hours</span>
        <span class="tooltip-value">
            ${attendance.total_hours || '00:00:00'}
        </span>
    </div>

</div>
`;

                } else if (dateObj.getDay() === 0) {

                    classes.push("weekend");

                }

                daysContainer.innerHTML += `
    <div class="${classes.join(' ')}">
        ${day}
        ${tooltipHtml}
    </div>
`;
            }
        }

        function changeMonth(offset) {
            closeAllTooltips();
            currentDate.setMonth(currentDate.getMonth() + offset);
            renderMonth();
            renderDeductions();
        }

        renderMonth();

        /* =========================
           📱 TAP-TO-SHOW TOOLTIP (mobile)
           Hover doesn't exist on touch devices, so tapping a day
           toggles the same tooltip via a class instead. The listener
           lives on the persistent .days container (event delegation)
           since the day cells themselves get rebuilt every month.
        ========================= */

        const daysGrid = document.querySelector('.days');
        const tooltipBackdrop = document.getElementById('tooltipBackdrop');

        function closeAllTooltips() {
            document.querySelectorAll('.day.tooltip-open').forEach(function (d) {
                d.classList.remove('tooltip-open');
            });

            if (tooltipBackdrop) {
                tooltipBackdrop.classList.remove('active');
            }
        }

        daysGrid.addEventListener('click', function (e) {

            const dayEl = e.target.closest('.day');
            if (!dayEl) return;

            const tooltip = dayEl.querySelector('.attendance-tooltip');
            if (!tooltip) return; // no attendance data for this day, nothing to show

            const wasOpen = dayEl.classList.contains('tooltip-open');
            closeAllTooltips();

            if (!wasOpen) {
                dayEl.classList.add('tooltip-open');

                if (tooltipBackdrop) {
                    tooltipBackdrop.classList.add('active');
                }
            }
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.day')) {
                closeAllTooltips();
            }
        });

        if (tooltipBackdrop) {
            tooltipBackdrop.addEventListener('click', closeAllTooltips);
        }

        window.addEventListener('resize', closeAllTooltips);

        /* =========================
           ⏱ ATTENDANCE SYSTEM
           Same punch logic as before; only the display changed
           (dial with one tick per hour, status pill, in/out times).
        ========================= */

        let isPunchedIn = false;
        let startTime = null;
        let timerInterval = null;
        let totalWorkedSeconds = 0;

        const ATT_RING = 2 * Math.PI * 80;          // ring length (r = 80)
        const MAX_HOURS = 14;                       // ring fills after 14 hours
        const MAX_TIME = MAX_HOURS * 60 * 60;

        const btn = document.getElementById("punchBtn");
        const totalHours = document.getElementById("totalHours");
        const circle = document.getElementById("progressCircle");
        const punchTypeInput = document.getElementById("punchType");

        const attBox = document.getElementById("attBox");
        const attStatus = document.getElementById("attStatusLabel");
        const attCaption = document.getElementById("attCaption");
        const attInTime = document.getElementById("attInTime");
        const attOutTime = document.getElementById("attOutTime");
        const attTicksGroup = document.getElementById("attTicks");

        const attTicks = [];
        let attLit = 0;

        circle.style.strokeDasharray = ATT_RING;
        circle.style.strokeDashoffset = ATT_RING;

        // 14 ticks around the dial, one per hour worked.
        (function buildAttTicks() {
            const NS = 'http://www.w3.org/2000/svg';

            for (let i = 1; i <= MAX_HOURS; i++) {
                const angle = (i / MAX_HOURS) * 2 * Math.PI;
                const sin = Math.sin(angle);
                const cos = Math.cos(angle);

                const line = document.createElementNS(NS, 'line');
                line.setAttribute('class', 'att-tick');
                line.setAttribute('x1', (100 + 91 * sin).toFixed(2));
                line.setAttribute('y1', (100 - 91 * cos).toFixed(2));
                line.setAttribute('x2', (100 + 98 * sin).toFixed(2));
                line.setAttribute('y2', (100 - 98 * cos).toFixed(2));

                attTicksGroup.appendChild(line);
                attTicks.push(line);
            }
        })();

        function formatClockTime(value) {
            if (!value) return '\u2013';

            const d = new Date(String(value).replace(' ', 'T'));
            if (isNaN(d.getTime())) return '\u2013';

            return d.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
        }

        // state: 'idle' | 'in' | 'done'
        function setAttendanceUi(state) {

            attBox.classList.toggle('is-in', state === 'in');
            attBox.classList.toggle('is-done', state === 'done');

            if (state === 'in') {
                attStatus.textContent = 'Working';
                attCaption.textContent = 'Time worked today';

                btn.className = 'att-btn out';
                btn.textContent = 'Punch Out';
                btn.disabled = false;
            } else if (state === 'done') {
                attStatus.textContent = 'Completed';
                attCaption.textContent = 'Day completed';

                btn.className = 'att-btn done';
                btn.textContent = 'Attendance Completed';
                btn.disabled = true;
            } else {
                attStatus.textContent = 'Not punched in';
                attCaption.textContent = 'Punch in to start';

                btn.className = 'att-btn in';
                btn.textContent = 'Punch In';
                btn.disabled = false;
            }
        }

        function loadState() {

            // No attendance record today
            if (!todayAttendance) {

                setAttendanceUi('idle');

                updateTime();
                return;
            }

            attInTime.textContent = formatClockTime(todayAttendance.check_in);
            attOutTime.textContent = formatClockTime(todayAttendance.check_out);

            // Checked In but not Checked Out
            if (
                todayAttendance.check_in &&
                !todayAttendance.check_out
            ) {

                isPunchedIn = true;

                startTime = new Date(
                    todayAttendance.check_in.replace(' ', 'T')
                );

                setAttendanceUi('in');

                timerInterval = setInterval(updateTime, 1000);
            }

            // Attendance completed
            else if (
                todayAttendance.check_in &&
                todayAttendance.check_out
            ) {

                isPunchedIn = false;

                setAttendanceUi('done');

                const parts = (
                    todayAttendance.total_hours ||
                    "00:00:00"
                ).split(":");

                totalWorkedSeconds =
                    (parseInt(parts[0]) * 3600) +
                    (parseInt(parts[1]) * 60) +
                    parseInt(parts[2]);
            }

            else {
                setAttendanceUi('idle');
            }

            updateTime();
        }

        /* =========================
           BUTTON CLICK
        ========================= */

        const punchForm = document.getElementById("punchForm");
        const punchOutModalEl = document.getElementById("punchOutModal");
        const punchOutModal = new bootstrap.Modal(punchOutModalEl);

        punchForm.addEventListener("submit", function(e) {

            if (!isPunchedIn) {
                punchTypeInput.value = "in";
                return true;
            }

            e.preventDefault();
            punchOutModal.show();
        });

        document.getElementById("confirmPunchOutBtn").addEventListener("click", function() {
            punchTypeInput.value = "out";
            punchOutModal.hide();
            punchForm.submit();
        });

        /* =========================
           TIMER
        ========================= */

        function updateTime() {

            let totalSeconds = totalWorkedSeconds;

            if (isPunchedIn && startTime) {

                const now = new Date();

                totalSeconds = Math.max(0, Math.floor(
                    (now - startTime) / 1000
                ));
            }

            const hrs = String(
                Math.floor(totalSeconds / 3600)
            ).padStart(2, "0");

            const mins = String(
                Math.floor((totalSeconds % 3600) / 60)
            ).padStart(2, "0");

            const secs = String(
                totalSeconds % 60
            ).padStart(2, "0");

            totalHours.textContent =
                `${hrs}:${mins}:${secs}`;

            let progress = totalSeconds / MAX_TIME;

            if (progress > 1) {
                progress = 1;
            }

            circle.style.strokeDashoffset =
                ATT_RING - (progress * ATT_RING);

            const lit = Math.min(Math.floor(totalSeconds / 3600), MAX_HOURS);
            if (lit !== attLit) {
                attLit = lit;
                attTicks.forEach(function (t, i) {
                    t.classList.toggle('lit', i < lit);
                });
            }

            updateWorkSummary(totalSeconds);
        }

        /* =========================
           DEDUCTIONS & WORKING HOURS
           - Attendance deductions: counted from the month shown in the calendar.
           - Break time: sent by the break card (event 'break:today').
           - Working hours = punch hours - break time (updates every second).
        ========================= */

        // Days deducted per occurrence. EDIT THESE to match your company policy.
        const DEDUCTION_DAYS = { absent: 1, half: 0.5, late: 0, early: 0, short: 0 };

        let breakSeconds = 0;
        let lastGrossSeconds = 0;
        let lastDeduction = 0;

        function dwEl(id) { return document.getElementById(id); }

        function fmtNum(n) {
            return Number.isInteger(n) ? String(n) : String(Math.round(n * 100) / 100);
        }

        function fmtHMS(totalSeconds) {
            const s = Math.max(0, Math.floor(totalSeconds));
            return String(Math.floor(s / 3600)).padStart(2, '0') + ':' +
                String(Math.floor((s % 3600) / 60)).padStart(2, '0') + ':' +
                String(s % 60).padStart(2, '0');
        }

        function fmtMinutes(minutes) {
            const m = Math.max(0, Math.round(minutes));
            return m >= 60 ? Math.floor(m / 60) + 'h ' + (m % 60) + 'm' : m + ' min';
        }

        /* One-line summary under the dropdown title, so the key numbers
           are visible even while the section is collapsed. */
        function updateDwSummary(netSeconds) {
            dwEl('dwSummary').textContent =
                'Working ' + fmtHMS(netSeconds) + '  ·  Deduction ' + fmtNum(lastDeduction) + ' d';
        }

        function renderDeductions() {

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const prefix = year + '-' + String(month + 1).padStart(2, '0') + '-';

            const c = { late: 0, early: 0, short: 0, half: 0, absent: 0 };

            Object.keys(attendanceMap).forEach(function (date) {

                if (date.indexOf(prefix) !== 0) return;

                switch ((attendanceMap[date].status || '').toUpperCase()) {
                    case 'LATE':           c.late++; break;
                    case 'EARLY_OUT':      c.early++; break;
                    case 'LATE_EARLY_OUT': c.late++; c.early++; break;
                    case 'SHORT_LEAVE':    c.short++; break;
                    case '1ST_HALF_DAY':
                    case '2ND_HALF_DAY':   c.half++; break;
                    case 'ABSENT':         c.absent++; break;
                }
            });

            const deduction =
                c.late * DEDUCTION_DAYS.late +
                c.early * DEDUCTION_DAYS.early +
                c.short * DEDUCTION_DAYS.short +
                c.half * DEDUCTION_DAYS.half +
                c.absent * DEDUCTION_DAYS.absent;

            lastDeduction = deduction;

            dwEl('dwLate').textContent = c.late;
            dwEl('dwEarly').textContent = c.early;
            dwEl('dwShort').textContent = c.short;
            dwEl('dwHalf').textContent = c.half;
            dwEl('dwAbsent').textContent = c.absent;
            dwEl('dwDeduct').textContent = fmtNum(deduction);

            dwEl('dwMonthLabel').textContent =
                currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

            updateDwSummary(Math.max(0, lastGrossSeconds - breakSeconds));
        }

        function updateWorkSummary(grossSeconds) {

            lastGrossSeconds = grossSeconds;

            const net = Math.max(0, grossSeconds - breakSeconds);

            dwEl('dwGross').textContent = fmtHMS(grossSeconds);
            dwEl('dwBreakMinus').textContent = '\u2212 ' + fmtHMS(breakSeconds);
            dwEl('dwNet').textContent = fmtHMS(net);

            updateDwSummary(net);

            let workPct = 0;
            let breakPct = 0;

            if (grossSeconds > 0) {
                breakPct = Math.min(100, (Math.min(breakSeconds, grossSeconds) / grossSeconds) * 100);
                workPct = 100 - breakPct;
            }

            dwEl('dwBarWork').style.width = workPct.toFixed(1) + '%';
            dwEl('dwBarBreak').style.width = breakPct.toFixed(1) + '%';
        }

        function applyBreakTotals(detail) {

            const minutes = Number(detail && detail.minutes) || 0;
            const count = Number(detail && detail.count) || 0;

            breakSeconds = minutes * 60;

            dwEl('dwBreakValue').textContent = fmtMinutes(minutes);
            dwEl('dwBreakCount').textContent = count > 0
                ? count + (count === 1 ? ' break' : ' breaks')
                : 'No breaks yet';

            updateWorkSummary(lastGrossSeconds);
        }

        window.addEventListener('break:today', function (e) {
            applyBreakTotals(e.detail);
        });

        // The break card may have loaded its data before this script ran.
        if (window.__breakToday) {
            applyBreakTotals(window.__breakToday);
        }

        /* =========================
           DEDUCTIONS DROPDOWN TOGGLE
           Closed by default. Click the header to open / close.
           To start it OPEN instead, add the class "is-open" to #dwBox,
           set aria-expanded="true" on #dwToggle and change its label to Hide.
        ========================= */
        (function initDwDropdown() {
            const box = document.getElementById('dwBox');
            const toggle = document.getElementById('dwToggle');

            if (!box || !toggle) return;

            toggle.addEventListener('click', function () {
                const open = box.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                dwEl('dwToggleLabel').textContent = open ? 'Hide' : 'Show';
            });
        })();

        /* =========================
           INIT
        ========================= */

        renderDeductions();
        loadState();
    </script>
@endsection