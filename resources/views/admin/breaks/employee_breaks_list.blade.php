{{-- 
    resources/views/admin/breaks/employee_breaks_list.blade.php

    Admin page: all employees' breaks for one day.
    Data comes from AdminBreakController@list_employees_breaks.
--}}

@extends('admin.layouts.app')

@section('content')

<style>
    /* =========================================================
       Employee Breaks Dashboard
       ========================================================= */

    .ebl {
        --ebl-primary: #4f46e5;
        --ebl-primary-dark: #4338ca;
        --ebl-primary-soft: #eef2ff;

        --ebl-success: #16a34a;
        --ebl-success-soft: #dcfce7;

        --ebl-warning: #d97706;
        --ebl-warning-soft: #fef3c7;

        --ebl-danger: #dc2626;
        --ebl-danger-soft: #fee2e2;

        --ebl-text: #111827;
        --ebl-text-secondary: #6b7280;
        --ebl-text-muted: #9ca3af;

        --ebl-border: #e5e7eb;
        --ebl-border-light: #f1f5f9;

        --ebl-card: #ffffff;
        --ebl-bg: #f8fafc;

        padding: 28px;
        color: var(--ebl-text);
        background: var(--ebl-bg);
        min-height: calc(100vh - 60px);
    }

    .ebl *,
    .ebl *::before,
    .ebl *::after {
        box-sizing: border-box;
    }

    /* Header */

    .ebl-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 26px;
    }

    .ebl-header-left {
        min-width: 0;
    }

    .ebl-title-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 6px;
    }

    .ebl-title-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 44px;

        border-radius: 13px;
        background: linear-gradient(135deg, var(--ebl-primary), #7c3aed);

        color: #fff;
        box-shadow: 0 8px 20px rgba(79, 70, 229, .20);
    }

    .ebl-title-icon svg {
        width: 23px;
        height: 23px;
    }

    .ebl h1 {
        margin: 0;
        font-size: 26px;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.025em;
        color: var(--ebl-text);
    }

    .ebl-subtitle {
        margin: 0;
        color: var(--ebl-text-secondary);
        font-size: 14px;
        line-height: 1.5;
    }

    .ebl-date-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        padding: 6px 10px;
        border-radius: 8px;
        background: var(--ebl-primary-soft);
        color: var(--ebl-primary-dark);
        font-size: 12px;
        font-weight: 650;
    }

    /* Date Filter */

    .ebl-filter {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px;

        background: var(--ebl-card);
        border: 1px solid var(--ebl-border);
        border-radius: 12px;

        box-shadow: 0 1px 2px rgba(15, 23, 42, .03);
    }

    .ebl-input,
    .ebl-select {
        height: 40px;
        padding: 0 12px;

        border: 1px solid var(--ebl-border);
        border-radius: 9px;

        background: #fff;
        color: var(--ebl-text);

        font-family: inherit;
        font-size: 13px;

        outline: none;
        transition: .18s ease;
    }

    .ebl-input:focus,
    .ebl-select:focus {
        border-color: var(--ebl-primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .10);
    }

    .ebl-date-input {
        min-width: 145px;
    }

    .ebl-btn {
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        padding: 0 15px;

        border: 0;
        border-radius: 9px;

        background: var(--ebl-primary);
        color: #fff;

        font-family: inherit;
        font-size: 13px;
        font-weight: 650;

        text-decoration: none;
        cursor: pointer;

        transition:
            background .18s ease,
            transform .18s ease,
            box-shadow .18s ease;
    }

    .ebl-btn:hover {
        background: var(--ebl-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 14px rgba(79, 70, 229, .20);
    }

    .ebl-btn svg {
        width: 16px;
        height: 16px;
    }

    .ebl-btn.ghost {
        background: #fff;
        color: var(--ebl-text-secondary);
        border: 1px solid var(--ebl-border);
    }

    .ebl-btn.ghost:hover {
        background: #f8fafc;
        color: var(--ebl-text);
        box-shadow: none;
    }

    /* Alerts */

    .ebl-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;

        margin-bottom: 18px;
        padding: 13px 15px;

        border: 1px solid #fecaca;
        border-radius: 11px;

        background: #fff5f5;
        color: #991b1b;

        font-size: 13px;
    }

    .ebl-alert.ok {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .ebl-alert svg {
        width: 18px;
        height: 18px;
        flex: 0 0 auto;
        margin-top: 1px;
    }

    /* Statistics */

    .ebl-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .ebl-stat {
        position: relative;
        overflow: hidden;

        min-height: 125px;
        padding: 19px;

        border: 1px solid var(--ebl-border);
        border-radius: 15px;

        background: var(--ebl-card);

        box-shadow: 0 1px 2px rgba(15, 23, 42, .03);

        transition:
            transform .18s ease,
            box-shadow .18s ease;
    }

    .ebl-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, .06);
    }

    .ebl-stat::after {
        content: "";
        position: absolute;
        width: 85px;
        height: 85px;
        right: -28px;
        bottom: -28px;

        border-radius: 50%;
        background: var(--ebl-primary-soft);
        opacity: .8;
    }

    .ebl-stat.live::after {
        background: var(--ebl-warning-soft);
    }

    .ebl-stat.danger::after {
        background: var(--ebl-danger-soft);
    }

    .ebl-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .ebl-stat-icon {
        width: 38px;
        height: 38px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 10px;
        background: var(--ebl-primary-soft);
        color: var(--ebl-primary);
    }

    .ebl-stat.live .ebl-stat-icon {
        background: var(--ebl-warning-soft);
        color: var(--ebl-warning);
    }

    .ebl-stat.danger .ebl-stat-icon {
        background: var(--ebl-danger-soft);
        color: var(--ebl-danger);
    }

    .ebl-stat-icon svg {
        width: 19px;
        height: 19px;
    }

    .ebl-stat span {
        display: block;
        margin-top: 15px;

        color: var(--ebl-text-secondary);
        font-size: 12px;
        font-weight: 550;
    }

    .ebl-stat strong {
        display: block;
        margin-top: 4px;

        font-size: 25px;
        line-height: 1.15;
        letter-spacing: -.02em;
        font-weight: 750;
    }

    .ebl-stat.live strong {
        color: var(--ebl-warning);
    }

    .ebl-stat.danger strong {
        color: var(--ebl-danger);
    }

    /* Main Card */

    .ebl-card {
        overflow: hidden;

        border: 1px solid var(--ebl-border);
        border-radius: 16px;

        background: var(--ebl-card);

        box-shadow: 0 2px 6px rgba(15, 23, 42, .03);
    }

    .ebl-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;

        padding: 18px 20px;

        border-bottom: 1px solid var(--ebl-border-light);
    }

    .ebl-card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: var(--ebl-text);
    }

    .ebl-card-description {
        margin: 3px 0 0;
        color: var(--ebl-text-muted);
        font-size: 12px;
    }

    /* Table Tools */

    .ebl-tools {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;

        padding: 14px 20px;

        background: #fcfcfd;
        border-bottom: 1px solid var(--ebl-border-light);
    }

    .ebl-search-wrap {
        position: relative;
        flex: 1 1 auto;
        max-width: 350px;
    }

    .ebl-search-wrap svg {
        position: absolute;
        left: 12px;
        top: 50%;
        width: 16px;
        height: 16px;

        color: var(--ebl-text-muted);

        transform: translateY(-50%);
        pointer-events: none;
    }

    .ebl-search-wrap .ebl-input {
        width: 100%;
        padding-left: 37px;
    }

    .ebl-select {
        min-width: 145px;
    }

    /* Table */

    .ebl-scroll {
        overflow-x: auto;
    }

    .ebl table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
    }

    .ebl th,
    .ebl td {
        padding: 14px 20px;
        border-bottom: 1px solid var(--ebl-border-light);

        text-align: left;
        vertical-align: middle;

        font-size: 13px;
    }

    .ebl th {
        background: #fafafa;

        color: #6b7280;

        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .065em;

        white-space: nowrap;
    }

    .ebl tbody tr {
        transition: background .15s ease;
    }

    .ebl tbody tr:hover {
        background: #fafbff;
    }

    .ebl tbody tr:last-child td {
        border-bottom: 0;
    }

    .ebl td.num {
        color: #374151;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* Employee */

    .ebl-employee {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .ebl-avatar {
        width: 38px;
        height: 38px;

        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;

        border-radius: 11px;

        background: linear-gradient(135deg, #eef2ff, #ede9fe);

        color: var(--ebl-primary);

        font-size: 13px;
        font-weight: 750;
    }

    .ebl-name {
        color: var(--ebl-text);
        font-weight: 650;
        line-height: 1.3;
    }

    .ebl-muted {
        margin-top: 2px;
        color: var(--ebl-text-muted);
        font-size: 11px;
    }

    /* Date / Time */

    .ebl-date {
        color: #374151;
        font-weight: 550;
    }

    .ebl-time {
        font-weight: 600;
        color: #374151;
    }

    .ebl-time-icon {
        display: inline-flex;
        vertical-align: middle;
        margin-right: 5px;
        color: #9ca3af;
    }

    .ebl-time-icon svg {
        width: 14px;
        height: 14px;
    }

    /* Break type + over-limit badge */

    .ebl-type {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 7px;
        background: var(--ebl-primary-soft);
        color: var(--ebl-primary-dark);
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .ebl-over {
        display: inline-block;
        margin-left: 6px;
        padding: 4px 8px;
        border-radius: 7px;
        background: var(--ebl-danger-soft);
        color: var(--ebl-danger);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Duration */

    .ebl-duration {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 5px 9px;

        border-radius: 7px;
        background: #f8fafc;

        color: #374151;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .ebl-duration svg {
        width: 13px;
        height: 13px;
        color: #94a3b8;
    }

    /* Status */

    .ebl-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 5px 10px;

        border-radius: 999px;

        font-size: 11px;
        font-weight: 700;

        white-space: nowrap;
    }

    .ebl-pill::before {
        content: "";

        width: 7px;
        height: 7px;

        border-radius: 50%;
        background: #9ca3af;
    }

    .ebl-pill.active {
        background: var(--ebl-warning-soft);
        color: #92400e;
    }

    .ebl-pill.active::before {
        background: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, .12);
        animation: eblPulse 1.8s infinite;
    }

    .ebl-pill.ended {
        background: var(--ebl-success-soft);
        color: #166534;
    }

    .ebl-pill.ended::before {
        background: var(--ebl-success);
    }

    @keyframes eblPulse {
        0%, 100% {
            opacity: 1;
        }

        50% {
            opacity: .45;
        }
    }

    /* Notifications */

    .ebl-notification-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 6px 10px;

        border: 1px solid #e5e7eb;
        border-radius: 8px;

        background: #fff;

        color: #4b5563;

        font-size: 11px;
        font-weight: 650;

        cursor: pointer;
        transition: .15s ease;
    }

    .ebl-notification-count:hover {
        border-color: #c7d2fe;
        background: #eef2ff;
        color: var(--ebl-primary);
    }

    .ebl-notification-count svg {
        width: 14px;
        height: 14px;
    }

    .ebl details summary {
        list-style: none;
        cursor: pointer;
    }

    .ebl details summary::-webkit-details-marker {
        display: none;
    }

    .ebl-notifications {
        min-width: 280px;
        max-width: 390px;
        margin: 9px 0 0;
        list-style: none;

        padding: 8px;

        border: 1px solid var(--ebl-border);
        border-radius: 10px;

        background: #fff;

        box-shadow: 0 10px 30px rgba(15, 23, 42, .10);
    }

    .ebl-notifications li {
        display: flex;
        justify-content: space-between;
        gap: 15px;

        padding: 9px;

        border-bottom: 1px solid var(--ebl-border-light);

        font-size: 12px;
        line-height: 1.4;
    }

    .ebl-notifications li:last-child {
        border-bottom: 0;
    }

    .ebl-notification-message {
        color: #374151;
    }

    .ebl-notifications time {
        flex: 0 0 auto;
        color: #9ca3af;
        font-size: 11px;
        font-variant-numeric: tabular-nums;
    }

    /* Empty State */

    .ebl-empty {
        padding: 48px 20px;
        text-align: center;
        color: var(--ebl-text-secondary);
        font-size: 13px;
    }

    .ebl-empty[hidden] {
        display: none;
    }

    .ebl-empty-icon {
        width: 52px;
        height: 52px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin: 0 auto 12px;

        border-radius: 14px;
        background: #f3f4f6;
        color: #9ca3af;
    }

    .ebl-empty-icon svg {
        width: 24px;
        height: 24px;
    }

    .ebl-empty-title {
        margin-bottom: 4px;
        color: #374151;
        font-size: 14px;
        font-weight: 650;
    }

    /* Responsive */

    @media (max-width: 1100px) {
        .ebl-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ebl-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .ebl-filter {
            width: 100%;
        }
    }

    @media (max-width: 700px) {
        .ebl {
            padding: 16px;
        }

        .ebl h1 {
            font-size: 22px;
        }

        .ebl-title-icon {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
        }

        .ebl-stats {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .ebl-stat {
            min-height: 110px;
            padding: 14px;
        }

        .ebl-stat strong {
            font-size: 21px;
        }

        .ebl-stat-icon {
            width: 33px;
            height: 33px;
        }

        .ebl-filter {
            flex-wrap: wrap;
        }

        .ebl-date-input {
            flex: 1 1 150px;
        }

        .ebl-tools {
            align-items: stretch;
            flex-direction: column;
            padding: 12px 15px;
        }

        .ebl-search-wrap {
            max-width: none;
        }

        .ebl-select {
            width: 100%;
        }

        .ebl-card-header {
            padding: 15px;
        }

        .ebl th,
        .ebl td {
            padding: 12px 14px;
        }
    }

    @media (max-width: 480px) {
        .ebl {
            padding: 12px;
        }

        .ebl-stats {
            grid-template-columns: 1fr;
        }

        .ebl-filter {
            width: 100%;
        }

        .ebl-filter .ebl-btn {
            flex: 1;
        }

        .ebl-date-input {
            width: 100%;
            flex: 1 1 100%;
        }
    }
</style>


<div class="ebl">

    {{-- Header --}}
    <div class="ebl-header">

        <div class="ebl-header-left">

            <div class="ebl-title-row">

                <div class="ebl-title-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8 2v4M16 2v4"/>
                        <rect x="3" y="4" width="18" height="17" rx="3"/>
                        <path d="M3 10h18"/>
                        <path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/>
                    </svg>
                </div>

                <div>
                    <h1>Employee Breaks</h1>

                    <p class="ebl-subtitle">
                        Monitor employee break activity and notifications
                    </p>
                </div>

            </div>

            <div class="ebl-date-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>

                {{ $isToday ? 'Today' : \Carbon\Carbon::parse($date)->format('d M Y') }}
            </div>

        </div>


        {{-- Date Filter --}}
        <form method="GET" action="{{ route('employees.break') }}" class="ebl-filter">

            <input
                type="date"
                name="date"
                value="{{ $isToday ? '' : $date }}"
                max="{{ now()->toDateString() }}"
                class="ebl-input ebl-date-input"
                aria-label="Select date"
            >

            <button type="submit" class="ebl-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 21l-4.35-4.35"/>
                    <circle cx="11" cy="11" r="7"/>
                </svg>
                Show
            </button>

            <a href="{{ route('employees.break') }}" class="ebl-btn ghost">
                Today
            </a>

        </form>

    </div>


    {{-- Alerts --}}
    @if (session('success'))
        <div class="ebl-alert ok">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <path d="m22 4-10 10.01-3-3"/>
            </svg>

            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="ebl-alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4M12 16h.01"/>
            </svg>

            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($error)
        <div class="ebl-alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4M12 16h.01"/>
            </svg>

            <span>{{ $error }}</span>
        </div>
    @endif


    {{-- Statistics --}}
    <div class="ebl-stats">

        {{-- Employees --}}
        <div class="ebl-stat">
            <div class="ebl-stat-top">
                <div class="ebl-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
            </div>

            <span>Employees</span>
            <strong>{{ $summary['employees'] }}</strong>
        </div>

        {{-- Total Breaks --}}
        <div class="ebl-stat">
            <div class="ebl-stat-top">
                <div class="ebl-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8 6h13"/>
                        <path d="M8 12h13"/>
                        <path d="M8 18h13"/>
                        <path d="M3 6h.01"/>
                        <path d="M3 12h.01"/>
                        <path d="M3 18h.01"/>
                    </svg>
                </div>
            </div>

            <span>Total breaks</span>
            <strong>{{ $summary['total'] }}</strong>
        </div>

        {{-- Active --}}
        <div class="ebl-stat live">
            <div class="ebl-stat-top">
                <div class="ebl-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </div>
            </div>

            <span>On break now</span>
            <strong>{{ $summary['active'] }}</strong>
        </div>

        {{-- Over limit --}}
        <div class="ebl-stat danger">
            <div class="ebl-stat-top">
                <div class="ebl-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <path d="M12 9v4M12 17h.01"/>
                    </svg>
                </div>
            </div>

            <span>Over limit</span>
            <strong>{{ $summary['over'] }}</strong>
        </div>

    </div>

    {{-- Total break time (small line under tiles) --}}
    <p class="ebl-card-description" style="margin: -8px 0 18px;">
        Total break time for this day: <strong>{{ $summary['minutes_label'] }}</strong>
    </p>


    {{-- Main Breaks Card --}}
    <div class="ebl-card">

        <div class="ebl-card-header">
            <div>
                <h2 class="ebl-card-title">Break Activity</h2>

                <p class="ebl-card-description">
                    All employee breaks recorded for the selected day
                </p>
            </div>
        </div>


        {{-- Search / Filter --}}
        <div class="ebl-tools">

            <div class="ebl-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>

                <input
                    type="search"
                    id="eblSearch"
                    class="ebl-input"
                    placeholder="Search employee..."
                    aria-label="Search employee"
                >
            </div>

            <select id="eblStatus" class="ebl-select" aria-label="Filter by status">
                <option value="">All statuses</option>
                <option value="active">On break</option>
                <option value="ended">Ended</option>
                <option value="over">Over limit</option>
            </select>

        </div>


        {{-- Table --}}
        <div class="ebl-scroll">

            <table>

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Notifications</th>
                    </tr>
                </thead>


                <tbody id="eblBody">

                    @forelse ($breaks as $b)

                        @php
                            $employeeName = $b['employee_name'] ?? 'Unknown Employee';

                            $initials = collect(preg_split('/\s+/', trim($employeeName)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($word) => strtoupper(mb_substr($word, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr
                            data-name="{{ strtolower($employeeName) }}"
                            data-status="{{ $b['status'] ?? '' }}"
                            data-over="{{ !empty($b['is_over']) ? '1' : '0' }}"
                        >

                            {{-- Employee --}}
                            <td>
                                <div class="ebl-employee">
                                    <div class="ebl-avatar">
                                        {{ $initials ?: 'U' }}
                                    </div>

                                    <div>
                                        <div class="ebl-name">{{ $employeeName }}</div>
                                        <div class="ebl-muted">Employee ID: {{ $b['employee_id'] }}</div>
                                    </div>
                                </div>
                            </td>


                            {{-- Date --}}
                            <td class="num">
                                <span class="ebl-date">{{ $b['date_label'] }}</span>
                            </td>


                            {{-- Type --}}
                            <td>
                                <span class="ebl-type">{{ $b['break_type_label'] }}</span>
                                <div class="ebl-muted">Allowed: {{ $b['allowed_label'] }}</div>
                            </td>


                            {{-- Start --}}
                            <td class="num">
                                <span class="ebl-time">
                                    <span class="ebl-time-icon">
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M12 7v5l3 2"/>
                                        </svg>
                                    </span>

                                    {{ $b['start_label'] }}
                                </span>
                            </td>


                            {{-- End --}}
                            <td class="num">
                                @if (!empty($b['end_label']))
                                    <span class="ebl-time">{{ $b['end_label'] }}</span>
                                @else
                                    <span class="ebl-muted">Still running</span>
                                @endif
                            </td>


                            {{-- Duration --}}
                            <td class="num">
                                <span class="ebl-duration">
                                    <svg viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 7v5l3 2"/>
                                    </svg>

                                    {{ $b['duration_label'] }}
                                </span>

                                @if (!empty($b['is_over']))
                                    <span class="ebl-over">{{ $b['over_label'] }}</span>
                                @endif
                            </td>


                            {{-- Status --}}
                            <td>
                                <span class="ebl-pill {{ $b['status'] ?? '' }}">
                                    {{ ($b['status'] ?? '') === 'active' ? 'On break' : 'Ended' }}
                                </span>
                            </td>


                            {{-- Notifications --}}
                            <td>
                                @if (count($b['notifications']))

                                    <details>

                                        <summary class="ebl-notification-count">
                                            <svg viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2">
                                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                                            </svg>

                                            {{ count($b['notifications']) }}
                                            {{ count($b['notifications']) === 1 ? 'notification' : 'notifications' }}
                                        </summary>

                                        <ul class="ebl-notifications">
                                            @foreach ($b['notifications'] as $n)
                                                <li>
                                                    <span class="ebl-notification-message">
                                                        {{ $n['message'] ?? '' }}
                                                    </span>

                                                    <time>{{ $n['time_label'] }}</time>
                                                </li>
                                            @endforeach
                                        </ul>

                                    </details>

                                @else

                                    <span class="ebl-muted">No notifications</span>

                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="ebl-empty">

                                    <div class="ebl-empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.7">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M8 12h8"/>
                                        </svg>
                                    </div>

                                    <div class="ebl-empty-title">No breaks found</div>

                                    <div>There are no employee breaks recorded for this day.</div>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- No Search Match --}}
        <div class="ebl-empty" id="eblNoMatch" hidden>

            <div class="ebl-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>
            </div>

            <div class="ebl-empty-title">No matching employees</div>

            <div>Try changing your search or status filter.</div>

        </div>

    </div>

</div>


{{-- Search + Status Filter --}}
<script>
    (function () {

        const search  = document.getElementById('eblSearch');
        const status  = document.getElementById('eblStatus');
        const noMatch = document.getElementById('eblNoMatch');

        if (!search || !status || !noMatch) {
            return;
        }

        const rows = Array.prototype.slice.call(
            document.querySelectorAll('#eblBody tr[data-name]')
        );

        function applyFilter() {

            const query = search.value.trim().toLowerCase();
            const selectedStatus = status.value;

            let visible = 0;

            rows.forEach(function (row) {

                const employeeName = row.dataset.name || '';
                const rowStatus = row.dataset.status || '';

                const matchesName = !query || employeeName.indexOf(query) !== -1;

                const matchesStatus =
                    !selectedStatus ||
                    (selectedStatus === 'over'
                        ? row.dataset.over === '1'
                        : rowStatus === selectedStatus);

                const show = matchesName && matchesStatus;

                row.hidden = !show;

                if (show) {
                    visible++;
                }

            });

            noMatch.hidden = rows.length === 0 || visible > 0;

        }

        search.addEventListener('input', applyFilter);
        status.addEventListener('change', applyFilter);

    })();
</script>

@endsection