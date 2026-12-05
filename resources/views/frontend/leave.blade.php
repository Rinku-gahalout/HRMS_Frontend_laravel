@extends('frontend.layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');

    /* =========================================================
       RESPONSIVE DASHBOARD
       - Prevents page-level horizontal scrolling
       - Leave tables become stacked cards on small screens
       - Monthly overview never creates a horizontal scrollbar
       - Form controls stay inside the viewport
       - Does NOT resize/override any attendance circle because
         this Blade does not contain the attendance-circle markup.
    ========================================================= */

    .dashboard,
    .dashboard *,
    .dashboard *::before,
    .dashboard *::after {
        box-sizing: border-box;
    }

    .dashboard {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        padding: 30px;
        overflow-x: hidden;
    }

    h1, h3, h5 {
        font-family: 'Fraunces', serif;
        letter-spacing: -.01em;
    }

    h3 {
        font-weight: 600;
        font-size: 17px;
        margin: 0 0 12px;
        color: var(--text);
    }

    h5 {
        font-weight: 700;
        font-size: 16px;
        color: var(--text);
        margin-bottom: 12px;
    }

    /* ================= CARDS ================= */

    .cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 30px;
        width: 100%;
    }

    .card-link {
        display: block;
        min-width: 0;
        text-decoration: none;
        color: inherit;
    }

    .card-link:hover {
        color: inherit;
        text-decoration: none;
    }

    .card {
        background: var(--card-bg);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        position: relative;
        min-width: 0;
        min-height: 130px;
        overflow: hidden;
        transition: .3s ease;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .15);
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

    .card h2 {
        margin: 8px 0 0;
        font-family: 'Fraunces', serif;
        font-weight: 700;
        font-size: 28px;
        letter-spacing: -.01em;
    }

    .card-icon {
        position: absolute;
        right: 15px;
        bottom: 15px;
        width: 50px;
        max-width: 50px;
        height: auto;
        opacity: .85;
        filter: drop-shadow(0 4px 10px rgba(0, 0, 0, .2));
        pointer-events: none;
    }

    .attendance-card {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
    }

    .leave-card {
        background: linear-gradient(
            135deg,
            var(--secondary),
            color-mix(in srgb, var(--secondary) 100%, black 20%)
        );
        color: white;
    }

    .policy-card {
        background: linear-gradient(
            135deg,
            var(--success),
            color-mix(in srgb, var(--success) 100%, black 18%)
        );
        color: white;
    }

    .holiday-card {
        background: linear-gradient(
            135deg,
            var(--warning),
            color-mix(in srgb, var(--warning) 100%, black 12%)
        );
        color: white;
    }

    /* ================= MAIN TWO-COLUMN AREA ================= */

    .flex-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 20px;
        margin-bottom: 20px;
        width: 100%;
        min-width: 0;
    }

    .card-box {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        background: var(--card-bg);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        backdrop-filter: blur(20px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
        transition: .3s;
        overflow: hidden;
    }

    .card-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px color-mix(in srgb, var(--primary) 22%, transparent);
    }

    /* ================= TABLES ================= */

    .dashboard table {
        width: 100%;
        max-width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .dashboard th,
    .dashboard td {
        padding: 8px 10px;
        border-bottom: 1px solid var(--border);
        text-align: left;
        vertical-align: middle;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .dashboard th {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        opacity: .6;
    }

    .dashboard tbody tr:hover td,
    .dashboard table tr:hover td {
        background: color-mix(in srgb, var(--primary) 6%, transparent);
    }

    .dashboard tfoot td {
        border-bottom: none;
        border-top: 2px solid var(--border);
    }

    .approved { color: #22c55e !important; }
    .rejected { color: #ef4444 !important; }
    .pending  { color: #facc15 !important; }

    /* ================= FORM ================= */

    .dashboard label {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .03em;
        text-transform: uppercase;
        opacity: .7;
        color: var(--text);
        margin-bottom: 5px;
        display: block;
    }

    .dashboard .form-control {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        background: var(--card-bg);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 8px;
        min-height: 40px;
    }

    .dashboard .form-control:focus {
        background: var(--card-bg);
        color: var(--text);
        border-color: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 18%, transparent);
    }

    .dashboard select.form-control option {
        background: var(--card-bg);
        color: var(--text);
    }

    .dashboard .row {
        --bs-gutter-x: 1rem;
        min-width: 0;
    }

    .dashboard .row > [class*="col-"] {
        min-width: 0;
    }

    /* ================= GMAIL COMPOSE ================= */

    .gmail-box {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        background: var(--card-bg);
    }

    .gmail-header {
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 600;
        background: color-mix(in srgb, var(--primary) 8%, transparent);
        border-bottom: 1px solid var(--border);
        color: var(--text);
    }

    .gmail-field-row {
        display: flex;
        align-items: center;
        min-width: 0;
        border-bottom: 1px solid var(--border);
        padding: 6px 12px;
        gap: 10px;
    }

    .gmail-field-label {
        flex: 0 0 52px;
        width: 52px;
        font-size: 13px;
        color: var(--text);
        opacity: .6;
        font-weight: 500;
    }

    .gmail-field-input {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
        border: none;
        background: transparent;
        font-size: 14px;
        color: var(--text);
        outline: none;
        padding: 4px 0;
    }

    .gmail-field-input::placeholder {
        color: var(--text);
        opacity: .4;
    }

    .gmail-textarea {
        display: block;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        border: none;
        resize: vertical;
        background: transparent;
        padding: 12px;
        font-size: 14px;
        color: var(--text);
    }

    .gmail-textarea:focus {
        outline: none;
        box-shadow: none;
    }

    .gmail-footer {
        padding: 6px 12px;
        font-size: 12px;
        text-align: right;
        color: var(--text);
        opacity: .55;
        border-top: 1px solid var(--border);
        gap: 10px;
        flex-wrap: wrap;
    }

    #gmailPreviewToggle {
        cursor: pointer;
        color: var(--primary);
        user-select: none;
    }

    #gmailPreview {
        display: none;
        padding: 12px;
        font-size: 13px;
        background: color-mix(in srgb, var(--text) 4%, transparent);
        border-top: 1px solid var(--border);
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        color: var(--text);
    }

    /* ================= LEAVE SUMMARY ================= */

    .table-bordered {
        border: 1px solid var(--border);
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid var(--border);
    }

    #summaryError {
        color: #ef4444;
        font-weight: 500;
    }

    /* ================= MONTHLY OVERVIEW ================= */

    .month-section-title {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
        opacity: .6;
        color: var(--text);
        margin-top: 22px;
        margin-bottom: 10px;
    }

    .month-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-top: 10px;
        width: 100%;
    }

    .month-cell {
        position: relative;
        min-width: 0;
        background: color-mix(in srgb, var(--text) 4%, transparent);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 10px 6px;
        text-align: center;
        cursor: default;
        transition: background .2s, transform .2s;
    }

    .month-cell:hover {
        background: color-mix(in srgb, var(--primary) 12%, transparent);
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    .month-cell.has-leave {
        border-color: var(--primary);
    }

    .month-name {
        font-size: 11px;
        color: var(--text);
        opacity: .6;
        margin-bottom: 4px;
    }

    .month-count {
        font-size: 16px;
        font-weight: 700;
        font-family: 'Fraunces', serif;
        color: var(--text);
    }

    .month-tooltip {
        display: none;
        position: absolute;
        bottom: calc(100% + 8px);
        left: 50%;
        transform: translateX(-50%);
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 10px 12px;
        min-width: 200px;
        max-width: min(240px, calc(100vw - 32px));
        z-index: 50;
        text-align: left;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .35);
    }

    .month-cell:hover .month-tooltip {
        display: block;
    }

    .month-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 6px solid transparent;
        border-top-color: var(--card-bg);
    }

    .tooltip-title {
        font-family: 'Fraunces', serif;
        font-size: 12px;
        font-weight: 700;
        color: var(--text);
        opacity: .75;
        margin-bottom: 6px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 4px;
    }

    .tooltip-entry {
        font-size: 11px;
        color: var(--text);
        padding: 3px 0;
        display: flex;
        justify-content: space-between;
        gap: 8px;
        min-width: 0;
    }

    .tooltip-entry .te-date {
        color: var(--text);
        opacity: .85;
        overflow-wrap: anywhere;
    }

    .tooltip-entry .te-days {
        font-weight: 700;
        white-space: nowrap;
        flex: 0 0 auto;
    }

    .tooltip-entry .te-days.approved { color: #22c55e; }
    .tooltip-entry .te-days.rejected { color: #ef4444; }
    .tooltip-entry .te-days.pending  { color: #facc15; }

    /* ================= BUTTON ================= */

    .dashboard .btn-primary {
        background: linear-gradient(
            135deg,
            var(--primary),
            color-mix(in srgb, var(--primary) 100%, black 15%)
        );
        border: none;
        font-weight: 600;
        border-radius: 8px;
        transition: .25s ease;
    }

    .dashboard .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
    }

    /* =========================================================
       RESPONSIVE TABLES
       Keep each table isolated. The old generic mobile selector
       changed every table inside .card-box, which made the history
       section look broken and could create overflow.
    ========================================================= */

    .balance-table-wrap,
    .history-table-wrap,
    .summary-table-wrap {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
    }

    /* Leave balance desktop */
    .balance-table {
        table-layout: fixed;
    }

    .balance-table th:nth-child(1) { width: 40%; }
    .balance-table th:nth-child(2),
    .balance-table th:nth-child(3),
    .balance-table th:nth-child(4) { width: 20%; }

    /* Leave history desktop */
    .history-table {
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .history-table thead th {
        background: color-mix(in srgb, var(--primary) 7%, transparent);
        border-bottom: 1px solid var(--border);
        padding: 11px 12px;
    }

    .history-table th:nth-child(1) { width: 14%; }
    .history-table th:nth-child(2) { width: 13%; }
    .history-table th:nth-child(3) { width: 13%; }
    .history-table th:nth-child(4) { width: 8%; }
    .history-table th:nth-child(5) { width: 12%; }
    .history-table th:nth-child(6) { width: 40%; }

    .history-table td {
        padding: 12px;
        line-height: 1.45;
        border-bottom: 1px solid var(--border);
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .history-table tbody tr:hover td {
        background: color-mix(in srgb, var(--primary) 5%, transparent);
    }

    .history-type {
        font-weight: 650;
    }

    .history-date {
        white-space: nowrap;
        font-size: 13px;
    }

    .history-days {
        font-weight: 700;
        white-space: nowrap;
    }

    .history-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 82px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        border: 1px solid currentColor;
        background: color-mix(in srgb, currentColor 8%, transparent);
    }

    .history-reason {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
        color: var(--text);
        opacity: .9;
    }

    .history-empty {
        padding: 26px 16px !important;
        text-align: center !important;
        opacity: .65;
    }

    /* Mobile-only history cards. This avoids forcing a wide table into
       a phone and keeps every field readable without horizontal scroll. */
    .history-mobile {
        display: none;
    }

    .history-card {
        width: 100%;
        min-width: 0;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 13px;
        margin-bottom: 10px;
        background: color-mix(in srgb, var(--text) 3%, transparent);
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
    }

    .history-card:last-child {
        margin-bottom: 0;
    }

    .history-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        min-width: 0;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
    }

    .history-card-title {
        min-width: 0;
        font-family: 'Fraunces', serif;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .history-card-status {
        flex: 0 0 auto;
    }

    .history-card-dates {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 8px;
        margin-top: 10px;
    }

    .history-meta {
        min-width: 0;
        padding: 9px 10px;
        border-radius: 9px;
        background: color-mix(in srgb, var(--text) 4%, transparent);
    }

    .history-meta-label {
        display: block;
        margin-bottom: 3px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
        opacity: .55;
    }

    .history-meta-value {
        display: block;
        min-width: 0;
        font-size: 12px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .history-card-reason {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid var(--border);
    }

    .history-card-reason-text {
        margin-top: 4px;
        font-size: 12px;
        line-height: 1.5;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        word-break: break-word;
        opacity: .9;
    }

    @media (max-width: 900px) {
        .cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .flex-row {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 640px) {
        .dashboard {
            padding: 14px;
        }

        .cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .card {
            padding: 15px;
            min-height: 105px;
            border-radius: 13px;
        }

        .card h2 {
            font-size: 22px;
        }

        .card-icon {
            width: 38px;
            max-width: 38px;
            right: 10px;
            bottom: 10px;
        }

        .flex-row {
            gap: 14px;
            margin-bottom: 14px;
        }

        .card-box {
            padding: 14px;
            border-radius: 13px;
        }

        /* Balance: use compact rows rather than a horizontal table. */
        .balance-table-wrap {
            overflow: visible;
        }

        .balance-table {
            display: block;
            width: 100%;
        }

        .balance-table thead {
            display: none;
        }

        .balance-table tbody,
        .balance-table tfoot {
            display: block;
            width: 100%;
        }

        .balance-table tbody tr,
        .balance-table tfoot tr {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 5px 12px;
            width: 100%;
            margin-bottom: 9px;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: color-mix(in srgb, var(--text) 3%, transparent);
        }

        .balance-table tbody td,
        .balance-table tfoot td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 0;
            width: 100%;
            padding: 3px 0;
            border: none;
            text-align: right;
            font-size: 12px;
        }

        .balance-table tbody td:first-child,
        .balance-table tfoot td:first-child {
            grid-column: 1 / -1;
            padding-bottom: 7px;
            margin-bottom: 2px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-weight: 700;
        }

        .balance-table tbody td:not(:first-child)::before,
        .balance-table tfoot td:not(:first-child)::before {
            content: attr(data-label);
            margin-right: 10px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
            opacity: .5;
        }

        .balance-table tbody tr:has(td[colspan]) {
            display: block;
        }

        .balance-table tbody tr:has(td[colspan]) td {
            display: block;
            text-align: center;
            padding: 5px;
        }

        .balance-table tfoot tr {
            border-width: 2px;
            margin-top: 2px;
            margin-bottom: 0;
        }

        /* Summary stays a proper compact key/value table. */
        .summary-table-wrap {
            overflow: hidden;
        }

        .summary-table-wrap .table-bordered {
            display: block;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
        }

        .summary-table-wrap .table-bordered tbody {
            display: block;
            width: 100%;
        }

        .summary-table-wrap .table-bordered tr {
            display: grid;
            grid-template-columns: minmax(88px, 34%) minmax(0, 1fr);
            width: 100%;
            margin: 0 !important;
            padding: 0;
            border: 0;
            border-bottom: 1px solid var(--border);
            border-radius: 0;
            background: transparent;
        }

        .summary-table-wrap .table-bordered tr:last-child {
            border-bottom: 0;
        }

        .summary-table-wrap .table-bordered th,
        .summary-table-wrap .table-bordered td {
            display: block;
            width: auto;
            min-width: 0;
            padding: 9px 10px;
            border: 0;
            text-align: left;
        }

        .summary-table-wrap .table-bordered th {
            opacity: .6;
            font-size: 9px;
            align-self: stretch;
        }

        .summary-table-wrap .table-bordered td {
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        /* Desktop history hidden on phones; mobile cards shown instead. */
        .history-table-wrap {
            display: none;
        }

        .history-mobile {
            display: block;
        }

        .history-card-dates {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .month-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .month-cell {
            padding: 9px 4px;
        }

        .month-tooltip {
            display: none !important;
        }

        .gmail-field-row {
            gap: 7px;
            padding: 7px 10px;
        }

        .gmail-field-label {
            flex-basis: 45px;
            width: 45px;
            font-size: 12px;
        }

        .gmail-field-input {
            font-size: 13px;
        }

        .gmail-textarea {
            min-height: 130px;
        }

        .gmail-footer {
            font-size: 11px;
        }

        .dashboard .btn-primary {
            width: 100%;
            min-height: 42px;
        }
    }

    @media (max-width: 390px) {
        .dashboard {
            padding: 10px;
        }

        .cards {
            gap: 8px;
        }

        .card {
            padding: 12px;
        }

        .card > div:first-of-type {
            font-size: 10px;
        }

        .card h2 {
            font-size: 20px;
        }

        .card-icon {
            width: 32px;
            max-width: 32px;
        }

        .card-box {
            padding: 11px;
        }

        .history-card {
            padding: 11px;
        }

        .history-card-title {
            font-size: 14px;
        }

        .history-status {
            min-width: 72px;
            padding: 4px 7px;
            font-size: 9px;
        }

        .history-card-dates {
            gap: 6px;
        }

        .history-meta {
            padding: 8px;
        }

        .month-grid {
            gap: 6px;
        }

        .month-cell {
            padding: 8px 3px;
        }

        .month-name {
            font-size: 10px;
        }

        .month-count {
            font-size: 14px;
        }
    }

    /* Emergency protection against long text/URLs */
    .dashboard img,
    .dashboard svg,
    .dashboard canvas,
    .dashboard iframe {
        max-width: 100%;
    }

    .dashboard input,
    .dashboard select,
    .dashboard textarea,
    .dashboard button {
        max-width: 100%;
    }
</style>

<div class="dashboard">

    <!-- ================= CARDS ================= -->
    <div class="cards">

        <a href="{{ route('index.page') }}" class="card-link">
            <div class="card attendance-card">
                <div>Attendance</div>
                <h2>{{ $presentDays }}/{{ $totalDaysInMonth }}</h2>
                <img src="{{ asset('img/Mask group (14) (1).png') }}" class="card-icon" alt="">
            </div>
        </a>

        <a href="{{ route('leave.page') }}" class="card-link">
            <div class="card leave-card">
                <div>Leaves</div>
                <h2>{{ $currentMonthLeaves }}</h2>
                <img src="{{ asset('img/Mask group (15) (1).png') }}" class="card-icon" alt="">
            </div>
        </a>

        <a href="{{ route('policy.company') }}" class="card-link">
            <div class="card policy-card">
                <div>Policy</div>
                <h2>View</h2>
                <img src="{{ asset('img/Mask group (16) (1).png') }}" class="card-icon" alt="">
            </div>
        </a>

        <a href="{{ route('holidays') }}" class="card-link">
            <div class="card holiday-card">
                <div>Holidays</div>
                <h2>View</h2>
                <img src="{{ asset('img/Mask group (17) (1).png') }}" class="card-icon" alt="">
            </div>
        </a>

    </div>

    <!-- ================= TOP SECTION ================= -->
    <div class="flex-row">

        <!-- ===== LEFT: BALANCE ===== -->
        <div class="card-box">

            <h3>Leave Balance</h3>

            @php
                $balanceLeaves = $leaveData['data']['balance_leaves'] ?? [];
                $leaveRequests = $leaveData['data']['leave_requests'] ?? [];

                $fmt = fn($n) => (float) $n == 0
                    ? '0'
                    : rtrim(rtrim(number_format((float) $n, 2), '0'), '.');

                $totalAll = collect($balanceLeaves)->sum(
                    fn($l) => (float) ($l['total'] ?? 0)
                );

                $usedAll = collect($balanceLeaves)->sum(
                    fn($l) => (float) ($l['used'] ?? 0)
                );

                $remainingAll = collect($balanceLeaves)->sum(
                    fn($l) => (float) ($l['remaining'] ?? 0)
                );

                $remainingByType = [];

                foreach ($balanceLeaves as $bal) {
                    $remainingByType[$bal['leave_type_id']] =
                        (float) ($bal['remaining'] ?? 0);
                }

                $currentMonth = now()->month;
                $currentYear = now()->year;

                $monthlyUsedByType = [];

                foreach ($leaveRequests as $leave) {
                    if (empty($leave['start_date'])) {
                        continue;
                    }

                    $d = \Carbon\Carbon::parse($leave['start_date']);

                    if (
                        $d->month == $currentMonth &&
                        $d->year == $currentYear &&
                        strtoupper($leave['status'] ?? '') === 'APPROVED'
                    ) {
                        $typeId = $leave['leave_type_id'];

                        $monthlyUsedByType[$typeId] =
                            ($monthlyUsedByType[$typeId] ?? 0) +
                            (float) ($leave['leave_duration_days'] ?? 0);
                    }
                }
            @endphp

            <div class="balance-table-wrap">
                <table class="balance-table">
                <thead>
                    <tr>
                        <th>Leave Type</th>
                        <th>Total</th>
                        <th>Used</th>
                        <th>Remaining</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($balanceLeaves as $leave)
                        <tr>
                            <td data-label="Leave Type">
                                {{ ucfirst(strtolower($leave['type_name'] ?? 'N/A')) }}
                            </td>
                            <td data-label="Total">
                                {{ $fmt($leave['total'] ?? 0) }}
                            </td>
                            <td data-label="Used">
                                {{ $fmt($leave['used'] ?? 0) }}
                            </td>
                            <td data-label="Remaining">
                                {{ $fmt($leave['remaining'] ?? 0) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" data-label="">
                                No leave data available
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if (!empty($balanceLeaves))
                    <tfoot>
                        <tr>
                            <td data-label="Leave Type"><strong>Total</strong></td>
                            <td data-label="Total"><strong>{{ $fmt($totalAll) }}</strong></td>
                            <td data-label="Used"><strong>{{ $fmt($usedAll) }}</strong></td>
                            <td data-label="Remaining"><strong>{{ $fmt($remainingAll) }}</strong></td>
                        </tr>
                    </tfoot>
                @endif
                </table>
            </div>

            {{-- ===== MONTHLY LEAVE OVERVIEW ===== --}}
            <div class="month-section-title">
                Monthly Overview {{ now()->year }}
            </div>

            @php
                $monthlyLeaves = [];

                for ($m = 1; $m <= 12; $m++) {
                    $monthlyLeaves[$m] = [
                        'name' => \Carbon\Carbon::create()->month($m)->format('M'),
                        'total_days' => 0,
                        'entries' => [],
                    ];
                }

                foreach ($leaveRequests as $leave) {
                    if (empty($leave['start_date'])) {
                        continue;
                    }

                    $start = \Carbon\Carbon::parse($leave['start_date']);
                    $end = !empty($leave['end_date'])
                        ? \Carbon\Carbon::parse($leave['end_date'])
                        : $start;

                    $m = (int) $start->format('n');
                    $days = (float) ($leave['leave_duration_days'] ?? 0);

                    $monthlyLeaves[$m]['total_days'] += $days;

                    $monthlyLeaves[$m]['entries'][] = [
                        'date_range' =>
                            $start->format('d M') .
                            ($end->ne($start)
                                ? ' - ' . $end->format('d M')
                                : ''),
                        'type' =>
                            ucfirst(strtolower($leave['type_name'] ?? 'N/A')),
                        'days' =>
                            rtrim(rtrim(number_format($days, 2), '0'), '.'),
                        'status_class' =>
                            strtolower($leave['status'] ?? 'pending'),
                    ];
                }
            @endphp

            <div class="month-grid">
                @foreach ($monthlyLeaves as $month)
                    <div class="month-cell {{ $month['total_days'] > 0 ? 'has-leave' : '' }}">

                        <div class="month-name">
                            {{ $month['name'] }}
                        </div>

                        <div class="month-count">
                            {{ rtrim(rtrim(number_format($month['total_days'], 2), '0'), '.') }}
                        </div>

                        @if (count($month['entries']) > 0)
                            <div class="month-tooltip">
                                <div class="tooltip-title">
                                    {{ $month['name'] }} Leaves
                                </div>

                                @foreach ($month['entries'] as $entry)
                                    <div class="tooltip-entry">
                                        <span class="te-date">
                                            {{ $entry['date_range'] }} · {{ $entry['type'] }}
                                        </span>

                                        <span class="te-days {{ $entry['status_class'] }}">
                                            {{ $entry['days'] }}d
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>

        </div>

        <!-- ===== RIGHT: APPLY FORM ===== -->
        <div class="card-box">

            <h3>Apply Leave</h3>

            <form action="{{ route('applyleaves') }}" method="POST">
                @csrf

                <input type="hidden" name="employee_id" value="{{ session('employee_id') }}">
                <input type="hidden" name="company_id" value="{{ session('company_id') }}">

                <div class="row mb-3">

                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="leaveType">Leave Type</label>

                        <select class="form-control"
                                name="leave_type_id"
                                id="leaveType"
                                required>
                            <option value="">Select</option>
                            <option value="1">Paid</option>
                            <option value="2">Carryforward</option>
                            <option value="3">Unpaid</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="leaveMode">Duration</label>

                        <select class="form-control"
                                name="leave_mode"
                                id="leaveMode"
                                required>
                            <option value="">Select</option>
                            <option value="full_day">Full Day</option>
                            <option value="first_half">First Half</option>
                            <option value="second_half">Second Half</option>
                            <option value="early_out">Early Out</option>
                            <option value="short_leave">Short Leave</option>
                            <option value="full_day_first_half">Full Day + First Half</option>
                            <option value="full_day_second_half">Full Day + Second Half</option>
                            <option value="full_day_early_out">Full Day + Early Out</option>
                        </select>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="startDate">Start Date</label>

                        <input type="date"
                               class="form-control"
                               name="start_date"
                               id="startDate"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label for="endDate">End Date</label>

                        <input type="date"
                               class="form-control"
                               name="end_date"
                               id="endDate"
                               required>
                    </div>

                </div>

                <div id="earlySection" style="display:none;">
                    <label for="earlyTime">Early Time</label>

                    <input type="time"
                           class="form-control"
                           name="early_time"
                           id="earlyTime">
                </div>

                <div class="mt-3">

                    <label>Reason / Leave Request</label>

                    <input type="hidden"
                           name="reason"
                           id="reasonFinal">

                    <div class="gmail-box">

                        <div class="gmail-header d-flex justify-content-between align-items-center">
                            <span>✉️ Compose Leave Request</span>
                        </div>

                        <div class="gmail-field-row">
                            <span class="gmail-field-label">To</span>

                            <input type="text"
                                   id="gTo"
                                   class="gmail-field-input"
                                   placeholder="Manager / HR email or name">
                        </div>

                        <div class="gmail-field-row">
                            <span class="gmail-field-label">Cc</span>

                            <input type="text"
                                   id="gCc"
                                   class="gmail-field-input"
                                   placeholder="Optional">
                        </div>

                        <div class="gmail-field-row">
                            <span class="gmail-field-label">Subject</span>

                            <input type="text"
                                   id="gSubject"
                                   class="gmail-field-input"
                                   placeholder="e.g. Leave Request – 21 Jun 2025">
                        </div>

                        <textarea id="gBody"
                                  class="gmail-textarea"
                                  rows="6"
                                  placeholder="Write your leave reason here..."></textarea>

                        <div class="gmail-footer d-flex justify-content-between align-items-center">
                            <small id="gmailPreviewToggle">
                                👁 Preview combined text
                            </small>

                            <small id="charCount">0 characters</small>
                        </div>

                        <div id="gmailPreview"></div>

                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">

                        <h5>Leave Summary</h5>

                        <div class="summary-table-wrap">
                            <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th width="30%">Leave Type</th>
                                    <td id="summaryLeaveType" data-label="Leave Type">-</td>
                                </tr>

                                <tr>
                                    <th>Duration</th>
                                    <td id="summaryDuration" data-label="Duration">-</td>
                                </tr>

                                <tr>
                                    <th>From</th>
                                    <td id="summaryFrom" data-label="From">-</td>
                                </tr>

                                <tr>
                                    <th>To</th>
                                    <td id="summaryTo" data-label="To">-</td>
                                </tr>

                                <tr>
                                    <th>Validation</th>
                                    <td id="summaryError" data-label="Validation"></td>
                                </tr>

                                <tr>
                                    <th>Total Leave</th>
                                    <td id="summaryTotal" data-label="Total Leave">0 Day(s)</td>
                                </tr>
                            </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                <div class="mt-3 text-center">
                    <button type="submit"
                            id="applyBtn"
                            class="btn btn-primary">
                        Apply
                    </button>
                </div>

            </form>

        </div>

    </div>

    <!-- ================= BOTTOM: HISTORY ================= -->

    <div class="card-box history-box">

        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap:8px; margin-bottom:12px;">
            <h3 style="margin-bottom:0;">Leave History</h3>
            @if (!empty($leaveData['data']['leave_requests']))
                <span style="font-size:11px; opacity:.55;">
                    {{ count($leaveData['data']['leave_requests']) }} request(s)
                </span>
            @endif
        </div>

        {{-- Desktop / tablet --}}
        <div class="history-table-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Status</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (($leaveData['data']['leave_requests'] ?? []) as $leave)
                        @php
                            $status = strtoupper($leave['status'] ?? 'PENDING');
                            $statusClass = match ($status) {
                                'APPROVED' => 'approved',
                                'REJECTED' => 'rejected',
                                default => 'pending',
                            };
                        @endphp
                        <tr>
                            <td class="history-type">
                                {{ ucfirst(strtolower($leave['type_name'] ?? 'N/A')) }}
                            </td>
                            <td class="history-date">
                                {{ !empty($leave['start_date']) ? \Carbon\Carbon::parse($leave['start_date'])->format('d M Y') : '-' }}
                            </td>
                            <td class="history-date">
                                {{ !empty($leave['end_date']) ? \Carbon\Carbon::parse($leave['end_date'])->format('d M Y') : '-' }}
                            </td>
                            <td class="history-days">
                                {{ rtrim(rtrim(number_format((float) ($leave['leave_duration_days'] ?? 0), 2), '0'), '.') }}
                            </td>
                            <td>
                                <span class="history-status {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="history-reason">
                                {{ $leave['reason'] ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="history-empty">No leave history available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile --}}
        <div class="history-mobile">
            @forelse (($leaveData['data']['leave_requests'] ?? []) as $leave)
                @php
                    $status = strtoupper($leave['status'] ?? 'PENDING');
                    $statusClass = match ($status) {
                        'APPROVED' => 'approved',
                        'REJECTED' => 'rejected',
                        default => 'pending',
                    };
                @endphp

                <article class="history-card">
                    <div class="history-card-head">
                        <div class="history-card-title">
                            {{ ucfirst(strtolower($leave['type_name'] ?? 'N/A')) }} Leave
                        </div>

                        <div class="history-card-status">
                            <span class="history-status {{ $statusClass }}">
                                {{ $status }}
                            </span>
                        </div>
                    </div>

                    <div class="history-card-dates">
                        <div class="history-meta">
                            <span class="history-meta-label">From</span>
                            <span class="history-meta-value">
                                {{ !empty($leave['start_date']) ? \Carbon\Carbon::parse($leave['start_date'])->format('d M Y') : '-' }}
                            </span>
                        </div>

                        <div class="history-meta">
                            <span class="history-meta-label">To</span>
                            <span class="history-meta-value">
                                {{ !empty($leave['end_date']) ? \Carbon\Carbon::parse($leave['end_date'])->format('d M Y') : '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="history-meta" style="margin-top:8px;">
                        <span class="history-meta-label">Duration</span>
                        <span class="history-meta-value">
                            {{ rtrim(rtrim(number_format((float) ($leave['leave_duration_days'] ?? 0), 2), '0'), '.') }} Day(s)
                        </span>
                    </div>

                    <div class="history-card-reason">
                        <span class="history-meta-label">Reason</span>
                        <div class="history-card-reason-text">{{ $leave['reason'] ?? '-' }}</div>
                    </div>
                </article>
            @empty
                <div class="history-card" style="text-align:center; opacity:.65;">
                    No leave history available.
                </div>
            @endforelse
        </div>

    </div>

</div>{{-- /.dashboard --}}

<script>
    const leaveMonthlyUsed = @json($monthlyUsedByType);
    const leaveRemainingBalance = @json($remainingByType);
    const PAID_MONTHLY_QUOTA = 1;

    // Modes that can only be applied for a single day
    const SINGLE_DAY_MODES = ['first_half', 'second_half', 'early_out', 'short_leave'];

    document.addEventListener('DOMContentLoaded', function () {

        const form = document.querySelector('.dashboard form');

        const leaveType = document.getElementById('leaveType');
        const leaveMode = document.getElementById('leaveMode');
        const startDate = document.getElementById('startDate');
        const endDate = document.getElementById('endDate');
        const applyBtn = document.getElementById('applyBtn');
        const earlySection = document.getElementById('earlySection');
        const errorBox = document.getElementById('summaryError');

        const summaryLeaveType = document.getElementById('summaryLeaveType');
        const summaryDuration = document.getElementById('summaryDuration');
        const summaryFrom = document.getElementById('summaryFrom');
        const summaryTo = document.getElementById('summaryTo');
        const summaryTotal = document.getElementById('summaryTotal');

        function getRequestedDaysValue(mode, totalDays) {
            switch (mode) {
                case 'full_day':
                    return totalDays;

                case 'first_half':
                case 'second_half':
                    return 0.5;

                case 'early_out':
                case 'short_leave':
                    return 0.25;

                case 'full_day_first_half':
                case 'full_day_second_half':
                    return (totalDays - 1) + 0.5;

                case 'full_day_early_out':
                    return (totalDays - 1) + 0.25;

                default:
                    return totalDays;
            }
        }

        function formatNum(n) {
            return Number.isInteger(n)
                ? String(n)
                : n.toFixed(2).replace(/\.?0+$/, '');
        }

        function calculateLeave() {

            errorBox.textContent = '';
            applyBtn.disabled = false;

            summaryLeaveType.textContent =
                leaveType.options[leaveType.selectedIndex]?.text || '-';

            summaryDuration.textContent =
                leaveMode.options[leaveMode.selectedIndex]?.text || '-';

            summaryFrom.textContent = startDate.value || '-';
            summaryTo.textContent = endDate.value || '-';

            if (!startDate.value || !endDate.value || !leaveMode.value) {
                summaryTotal.textContent = '0 Day(s)';
                return;
            }

            const start = new Date(startDate.value);
            const end = new Date(endDate.value);

            if (end < start) {
                errorBox.textContent =
                    'End Date cannot be earlier than Start Date';

                summaryTotal.textContent = '-';
                applyBtn.disabled = true;
                return;
            }

            if (
                SINGLE_DAY_MODES.includes(leaveMode.value) &&
                startDate.value !== endDate.value
            ) {
                errorBox.textContent =
                    'First Half, Second Half, Early Out and Short Leave can only be applied for one day.';

                summaryTotal.textContent = '-';
                applyBtn.disabled = true;
                return;
            }

            if (
                [
                    'full_day_first_half',
                    'full_day_second_half',
                    'full_day_early_out'
                ].includes(leaveMode.value) &&
                startDate.value === endDate.value
            ) {
                errorBox.textContent =
                    'Full Day + Half Day / Early Out requires at least 2 dates.';

                summaryTotal.textContent = '-';
                applyBtn.disabled = true;
                return;
            }

            const totalDays =
                Math.floor(
                    (end.getTime() - start.getTime()) /
                    (1000 * 60 * 60 * 24)
                ) + 1;

            const requestedDays =
                getRequestedDaysValue(leaveMode.value, totalDays);

            let displayText = '';

            switch (leaveMode.value) {

                case 'full_day':
                    displayText = `${totalDays} Day(s)`;
                    break;

                case 'first_half':
                case 'second_half':
                    displayText = '0 Day(s) + 0.50';
                    break;

                case 'early_out':
                case 'short_leave':
                    displayText = '0 Day(s) + 0.25';
                    break;

                case 'full_day_first_half':
                case 'full_day_second_half':
                    displayText = `${totalDays - 1} Day(s) + 0.50`;
                    break;

                case 'full_day_early_out':
                    displayText = `${totalDays - 1} Day(s) + 0.25`;
                    break;

                default:
                    displayText = `${totalDays} Day(s)`;
            }

            summaryTotal.textContent = displayText;

            if (!leaveType.value) {
                return;
            }

            /* PAID */
            if (leaveType.value === '1') {

                const usedThisMonth =
                    leaveMonthlyUsed['1'] || 0;

                const leftThisMonth =
                    Math.max(
                        PAID_MONTHLY_QUOTA - usedThisMonth,
                        0
                    );

                if (leftThisMonth <= 0) {
                    errorBox.textContent =
                        'You have no paid leaves left this month.';

                    applyBtn.disabled = true;
                    return;
                }

                if (requestedDays > leftThisMonth) {
                    errorBox.textContent =
                        `You already used ${formatNum(usedThisMonth)} paid leave(s) this month, you have only ${formatNum(leftThisMonth)} left.`;

                    applyBtn.disabled = true;
                    return;
                }
            }

            /* CARRYFORWARD */
            if (leaveType.value === '2') {

                const remaining =
                    leaveRemainingBalance['2'] || 0;

                if (remaining <= 0) {
                    errorBox.textContent =
                        'You have no remaining carryforward leaves.';

                    applyBtn.disabled = true;
                    return;
                }

                if (requestedDays > remaining) {
                    errorBox.textContent =
                        `You only have ${formatNum(remaining)} carryforward leave(s) remaining.`;

                    applyBtn.disabled = true;
                    return;
                }
            }
        }

        function handleLeaveMode() {

            earlySection.style.display =
                leaveMode.value === 'early_out'
                    ? 'block'
                    : 'none';

            if (SINGLE_DAY_MODES.includes(leaveMode.value)) {

                if (startDate.value) {
                    endDate.value = startDate.value;
                }

                endDate.readOnly = true;

            } else {

                endDate.readOnly = false;
            }

            calculateLeave();
        }

        leaveMode.addEventListener('change', handleLeaveMode);
        leaveType.addEventListener('change', calculateLeave);

        startDate.addEventListener('change', function () {

            if (SINGLE_DAY_MODES.includes(leaveMode.value)) {
                endDate.value = startDate.value;
            }

            calculateLeave();
            autoSubject();
        });

        endDate.addEventListener('change', function () {
            calculateLeave();
            autoSubject();
        });

        /* ================= GMAIL COMPOSE ================= */

        const gTo = document.getElementById('gTo');
        const gCc = document.getElementById('gCc');
        const gSubject = document.getElementById('gSubject');
        const gBody = document.getElementById('gBody');

        const charCount = document.getElementById('charCount');
        const reasonFinal = document.getElementById('reasonFinal');
        const preview = document.getElementById('gmailPreview');
        const previewToggle = document.getElementById('gmailPreviewToggle');

        function buildReason() {

            const parts = [];

            if (gTo.value.trim()) {
                parts.push(`To: ${gTo.value.trim()}`);
            }

            if (gCc.value.trim()) {
                parts.push(`Cc: ${gCc.value.trim()}`);
            }

            if (gSubject.value.trim()) {
                parts.push(`Subject: ${gSubject.value.trim()}`);
            }

            parts.push('');
            parts.push(gBody.value.trim());

            return parts.join('\n');
        }

        function syncReason() {

            const combined = buildReason();

            reasonFinal.value = combined;
            charCount.textContent =
                combined.length + ' characters';

            if (preview.style.display !== 'none') {
                preview.textContent = combined;
            }
        }

        [gTo, gCc, gSubject, gBody].forEach(function (el) {
            el.addEventListener('input', syncReason);
        });

        previewToggle.addEventListener('click', function () {

            if (
                preview.style.display === 'none' ||
                !preview.style.display
            ) {

                preview.textContent = buildReason();
                preview.style.display = 'block';
                this.textContent = '🙈 Hide preview';

            } else {

                preview.style.display = 'none';
                this.textContent = '👁 Preview combined text';
            }
        });

        function autoSubject() {

            const sd = startDate.value;
            const ed = endDate.value;

            if (leaveType.value && sd) {

                const typeName =
                    leaveType.options[
                        leaveType.selectedIndex
                    ]?.text ?? '';

                gSubject.value =
                    ed && sd !== ed
                        ? `Leave Request (${typeName}) – ${sd} to ${ed}`
                        : `Leave Request (${typeName}) – ${sd}`;

                syncReason();
            }
        }

        leaveType.addEventListener('change', function () {
            calculateLeave();
            autoSubject();
        });

        /* ================= SUBMIT GUARD ================= */

        form.addEventListener('submit', function (e) {

            syncReason();
            calculateLeave();

            if (applyBtn.disabled) {
                e.preventDefault();
                return;
            }

            if (
                !reasonFinal.value.trim() ||
                !gBody.value.trim()
            ) {
                e.preventDefault();

                alert(
                    'Please fill in the Reason / Body before submitting.'
                );
            }
        });

        /* Initial state */
        handleLeaveMode();
        syncReason();
    });
</script>
@endsection