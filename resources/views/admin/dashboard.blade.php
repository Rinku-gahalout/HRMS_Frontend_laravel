
@php
    use Carbon\Carbon;
@endphp

@extends('admin.layouts.app')

@section('title', 'HR Dashboard')
@section('page-title', 'HR Dashboard Overview')

@push('styles')
<style>
    /* =========================================================
       HR DASHBOARD
    ========================================================= */

    :root {
        --dash-bg: #f5f7fb;
        --dash-card: #ffffff;
        --dash-text: #0f172a;
        --dash-muted: #64748b;
        --dash-border: #e8edf3;

        --indigo: #4f46e5;
        --teal: #0d9488;
        --amber: #d97706;
        --emerald: #059669;
        --rose: #e11d48;
        --slate: #475569;

        --radius: 16px;
        --shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
        --shadow-hover: 0 14px 35px rgba(15, 23, 42, 0.12);
    }

    /* =========================================================
       PAGE STRUCTURE
    ========================================================= */

    html,
    body {
        min-height: 100%;
    }

    body {
        background: var(--dash-bg);
    }

    .content-wrapper {
        background: var(--dash-bg) !important;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .content-wrapper > .container-fluid {
        flex: 1 0 auto;
    }

    .main-footer {
        position: relative !important;
        width: 100% !important;
        margin-top: 0 !important;
        clear: both;
        z-index: 10;
    }

    .hr-dashboard {
        width: 100%;
        max-width: 1800px;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    /* =========================================================
       DESKTOP HEADER
    ========================================================= */

    .dashboard-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .dashboard-heading h2 {
        margin: 0;
        color: var(--dash-text);
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .dashboard-heading p {
        margin: 5px 0 0;
        color: var(--dash-muted);
        font-size: 14px;
    }

    /* =========================================================
       STAT CARDS
    ========================================================= */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        position: relative;
        min-height: 155px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        border-radius: var(--radius);
        text-decoration: none !important;
        box-shadow: var(--shadow);
        transition:
            transform 0.22s ease,
            box-shadow 0.22s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        right: -45px;
        bottom: -55px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        pointer-events: none;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.16);
        color: #fff;
        font-size: 17px;
        position: relative;
        z-index: 2;
    }

    .stat-icon i {
        line-height: 1;
    }

    .stat-bg-icon {
        position: absolute;
        right: -5px;
        top: 18px;
        font-size: 75px;
        line-height: 1;
        color: #fff;
        opacity: 0.09;
        pointer-events: none;
    }

    .stat-content {
        position: relative;
        z-index: 2;
        margin-top: 15px;
    }

    .stat-label {
        margin-bottom: 4px;
        color: rgba(255, 255, 255, 0.78);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.09em;
    }

    .stat-number {
        color: #fff;
        font-size: clamp(25px, 2.5vw, 34px);
        line-height: 1.1;
        font-weight: 800;
        letter-spacing: -0.03em;
        font-variant-numeric: tabular-nums;
    }

    .stat-sub {
        margin-top: 5px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 12px;
        white-space: nowrap;
    }

    .card-indigo {
        background: linear-gradient(135deg, #3730a3 0%, #6366f1 100%);
    }

    .card-teal {
        background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
    }

    .card-amber {
        background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%);
    }

    .card-emerald {
        background: linear-gradient(135deg, #047857 0%, #10b981 100%);
    }

    .card-rose {
        background: linear-gradient(135deg, #be123c 0%, #f43f5e 100%);
    }

    .card-slate {
        background: linear-gradient(135deg, #334155 0%, #64748b 100%);
    }

    /* =========================================================
       DASHBOARD GRID
    ========================================================= */

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .dash-panel {
        min-width: 0;
        border: 1px solid var(--dash-border);
        border-radius: var(--radius);
        background: var(--dash-card);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: box-shadow 0.2s ease;
    }

    .dash-panel:hover {
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08);
    }

    /* =========================================================
       PANEL HEADER
    ========================================================= */

    .panel-header {
        min-height: 68px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid var(--dash-border);
        background: #fff;
    }

    .ph-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #fff;
        font-size: 15px;
    }

    .panel-title {
        min-width: 0;
        flex: 1;
    }

    .panel-title h3 {
        margin: 0;
        color: var(--dash-text);
        font-size: 16px;
        font-weight: 750;
        line-height: 1.3;
    }

    .panel-title p {
        margin: 3px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    /* =========================================================
       TABLE
    ========================================================= */

    .table-responsive-wrap {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
    }

    .data-table {
        width: 100%;
        min-width: 480px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13.5px;
    }

    .data-table thead th {
        padding: 11px 16px;
        background: #f8fafc;
        border-bottom: 1px solid var(--dash-border);
        color: #64748b;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        white-space: nowrap;
    }

    .data-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
        white-space: nowrap;
    }

    .data-table tbody tr:last-child td {
        border-bottom: none;
    }

    .data-table tbody tr {
        transition: background 0.15s ease;
    }

    .data-table tbody tr:hover td {
        background: #f8fafc;
    }

    /* =========================================================
       EMPLOYEE
    ========================================================= */

    .employee-cell {
        display: flex;
        align-items: center;
        min-width: 150px;
    }

    .emp-avatar {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 9px;
        border-radius: 10px;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
    }

    .emp-name {
        color: #0f172a;
        font-weight: 650;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* =========================================================
       STATUS
    ========================================================= */

    .s-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 25px;
        padding: 3px 9px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .s-present {
        background: #dcfce7;
        color: #166534;
    }

    .s-absent {
        background: #ffe4e6;
        color: #be123c;
    }

    .s-leave,
    .s-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .s-half {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .s-late {
        background: #f1f5f9;
        color: #475569;
    }

    .s-deduct {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* =========================================================
       PANEL FOOTER
    ========================================================= */

    .panel-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 11px 16px;
        background: #fafbfc;
        border-top: 1px solid var(--dash-border);
    }

    .btn-va {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        color: #fff !important;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-decoration: none !important;
        transition:
            opacity 0.15s ease,
            transform 0.15s ease;
    }

    .btn-va:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .btn-va.indigo {
        background: #4f46e5;
    }

    .btn-va.teal {
        background: #0d9488;
    }

    .btn-va.amber {
        background: #d97706;
    }

    .btn-va.emerald {
        background: #059669;
    }

    /* =========================================================
       FEED
    ========================================================= */

    .item-feed {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .item-feed li {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px 18px;
        border-bottom: 1px solid #f1f5f9;
    }

    .item-feed li:last-child {
        border-bottom: none;
    }

    .item-feed li > a {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        width: 100%;
        color: inherit;
        text-decoration: none !important;
        transition: background 0.15s ease;
    }

    .item-feed li > a:hover {
        background: #f8fafc;
    }

    .feed-dot {
        width: 8px;
        height: 8px;
        flex: 0 0 8px;
        margin-top: 5px;
        border-radius: 50%;
    }

    .feed-content {
        flex: 1;
        min-width: 0;
    }

    .feed-title {
        display: block;
        color: #1e293b;
        font-size: 13.5px;
        font-weight: 650;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .feed-time {
        display: block;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 11px;
    }

    .empty-state {
        min-height: 130px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state-icon {
        width: 38px;
        height: 38px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f1f5f9;
        color: #94a3b8;
        font-size: 15px;
    }

    .empty-state p {
        margin: 0;
        font-size: 13px;
    }

    .pay-amount {
        color: #059669;
        font-weight: 750;
    }

    /* =========================================================
       MOBILE ELEMENTS
    ========================================================= */

    .mobile-app-header,
    .mobile-quick-actions {
        display: none;
    }

    /* =========================================================
       LARGE DESKTOP
    ========================================================= */

    @media (max-width: 1400px) {
        .stats-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    /* =========================================================
       TABLET
    ========================================================= */

    @media (max-width: 992px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .stat-card {
            min-height: 145px;
        }
    }

    /* =========================================================
       MOBILE
    ========================================================= */

    @media (max-width: 768px) {

        html,
        body {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            background: #f5f7fb !important;
        }

        .content-wrapper {
            min-height: auto !important;
            display: flex;
            flex-direction: column;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            background:
                linear-gradient(
                    180deg,
                    #f7f8ff 0%,
                    #f5f7fb 35%,
                    #f5f7fb 100%
                ) !important;
        }

        .content-wrapper > .container-fluid {
            flex: 1 0 auto;
        }

        .main-header {
            display: none !important;
        }

        .main-footer {
            position: relative !important;
            left: auto !important;
            right: auto !important;
            bottom: auto !important;
            width: 100% !important;
            margin: 0 !important;
        }

        .hr-dashboard {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0 0 25px;
        }

        /* =====================================================
           MOBILE HEADER
        ===================================================== */

        .mobile-app-header {
            display: block;
            position: relative;
            margin: -16px -12px 0;
            padding:
                max(14px, env(safe-area-inset-top))
                16px
                24px;

            color: #fff;

            background:
                radial-gradient(
                    circle at 90% 0%,
                    rgba(255, 255, 255, 0.20),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #312e81 0%,
                    #4f46e5 52%,
                    #6366f1 100%
                );

            border-radius: 0 0 28px 28px;

            box-shadow:
                0 10px 30px rgba(79, 70, 229, 0.20);

            z-index: 20;
        }

        .mobile-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .mobile-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .mobile-brand-logo {
            width: 42px;
            height: 42px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 42px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
        }

        .mobile-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .mobile-brand-text {
            min-width: 0;
        }

        .mobile-brand-name {
            display: block;
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mobile-brand-subtitle {
            display: block;
            margin-top: 2px;
            color: rgba(255, 255, 255, 0.68);
            font-size: 10px;
            font-weight: 500;
        }

        .mobile-header-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .mobile-header-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
            cursor: pointer;
            transition:
                transform 0.2s ease,
                background 0.2s ease;
        }

        .mobile-header-btn:active {
            transform: scale(0.94);
            background: rgba(255, 255, 255, 0.2);
        }

        .mobile-notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #fb7185;
            border: 1px solid #fff;
        }

        .mobile-welcome {
            margin-top: 22px;
        }

        .mobile-welcome-small {
            display: block;
            margin-bottom: 3px;
            color: rgba(255, 255, 255, 0.68);
            font-size: 11px;
            font-weight: 500;
        }

        .mobile-welcome h1 {
            margin: 0;
            color: #fff;
            font-size: 24px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .mobile-welcome p {
            margin: 6px 0 0;
            color: rgba(255, 255, 255, 0.72);
            font-size: 11px;
        }

        /* =====================================================
           MOBILE STATS
        ===================================================== */

        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
            margin: -16px 0 0;
            padding: 0 12px;
            position: relative;
            z-index: 25;
        }

        .stat-card {
            min-height: 122px;
            padding: 14px;
            border-radius: 18px;
            box-shadow:
                0 8px 24px rgba(15, 23, 42, 0.08);
        }

        .stat-card:hover {
            transform: none;
        }

        .stat-card:active {
            transform: scale(0.98);
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            flex-basis: 34px;
            border-radius: 10px;
            font-size: 13px;
        }

        .stat-bg-icon {
            font-size: 54px;
            top: 12px;
            right: -4px;
        }

        .stat-content {
            margin-top: 8px;
        }

        .stat-label {
            margin-bottom: 3px;
            font-size: 8.5px;
            letter-spacing: 0.07em;
        }

        .stat-number {
            font-size: 23px;
        }

        .stat-sub {
            margin-top: 3px;
            font-size: 9px;
        }

        /* =====================================================
           MOBILE QUICK ACTIONS
        ===================================================== */

        .mobile-quick-actions {
            display: block;
            margin-top: 20px;
            padding: 0 12px;
        }

        .mobile-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 0 2px;
        }

        .mobile-section-heading h3 {
            margin: 0;
            color: #0f172a;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .quick-action-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }

        .quick-action {
            min-width: 0;
            padding: 10px 5px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #334155;
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            text-decoration: none !important;
            box-shadow:
                0 4px 14px rgba(15, 23, 42, 0.045);
            transition: transform 0.2s ease;
        }

        .quick-action:active {
            transform: scale(0.95);
        }

        .quick-action-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            color: #fff;
            font-size: 12px;
        }

        .quick-action span:last-child {
            width: 100%;
            color: #475569;
            font-size: 8.5px;
            font-weight: 700;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* =====================================================
           MOBILE PANELS
        ===================================================== */

        .dashboard-grid {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin: 14px 12px 0;
        }

        .dash-panel {
            border-radius: 19px;
            border: 1px solid #edf0f5;
            box-shadow:
                0 5px 22px rgba(15, 23, 42, 0.055);
        }

        .panel-header {
            min-height: 61px;
            padding: 11px 13px;
            gap: 9px;
        }

        .ph-icon {
            width: 35px;
            height: 35px;
            flex-basis: 35px;
            border-radius: 11px;
            font-size: 13px;
        }

        .panel-title h3 {
            font-size: 14px;
            font-weight: 800;
        }

        .panel-title p {
            display: none;
        }

        /* =====================================================
           MOBILE TABLE -> CARD TRANSFORMATION
        ===================================================== */

        .table-responsive-wrap {
            overflow: visible;
        }

        .data-table,
        .data-table tbody {
            width: 100%;
            min-width: 0;
        }

        .data-table {
            display: block;
            border-collapse: collapse;
            font-size: 12px;
        }

        .data-table thead {
            display: none;
        }

        .data-table tbody {
            display: block;
        }

        .data-table tbody tr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            padding: 12px 13px;
            margin: 0;
            border-bottom: 1px solid #eef2f7;
            background: #fff;
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table tbody tr:hover td {
            background: transparent;
        }

        .data-table tbody td {
            display: flex;
            align-items: center;
            min-width: 0;
            width: auto;
            padding: 7px 5px;
            border: none;
            white-space: normal;
            overflow: hidden;
            font-size: 11px;
            line-height: 1.35;
        }

        /*
         * data-label creates the small field name on mobile.
         */
        .data-table tbody td[data-label] {
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
        }

        .data-table tbody td[data-label]::before {
            content: attr(data-label);
            display: block;
            margin-bottom: 3px;
            color: #94a3b8;
            font-size: 8px;
            line-height: 1;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /*
         * First employee/name column spans the entire card.
         */
        .data-table tbody td.mobile-full {
            grid-column: 1 / -1;
        }

        .employee-cell {
            width: 100%;
            min-width: 0;
        }

        .emp-avatar {
            width: 31px;
            height: 31px;
            flex: 0 0 31px;
            margin-right: 8px;
            border-radius: 9px;
            font-size: 9px;
        }

        .emp-name {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 11px;
        }

        .s-pill {
            min-height: 22px;
            padding: 3px 7px;
            font-size: 9px;
        }

        .panel-footer {
            padding: 9px 12px;
        }

        .btn-va {
            padding: 6px 10px;
            font-size: 9px;
            border-radius: 8px;
        }

        /* =====================================================
           EMPTY STATE
        ===================================================== */

        .data-table tbody tr:has(.empty-state) {
            display: block;
            padding: 0;
        }

        .data-table tbody tr:has(.empty-state) td {
            display: block;
            width: 100%;
        }

        .data-table tbody tr:has(.empty-state) td::before {
            display: none;
        }

        /* =====================================================
           MOBILE FEED
        ===================================================== */

        .item-feed li {
            padding: 12px 13px;
            gap: 9px;
        }

        .item-feed li > a {
            gap: 9px;
        }

        .feed-title {
            font-size: 12px;
            white-space: normal;
            line-height: 1.4;
        }

        .feed-time {
            font-size: 9.5px;
        }

        /* =====================================================
           MOBILE PAYROLL
        ===================================================== */

        .payroll-table tbody tr {
            grid-template-columns: 1fr 1fr;
        }

        .payroll-table tbody tr td:first-child {
            grid-column: 1 / -1;
        }

        .payroll-table tbody tr td:last-child {
            background: #f0fdf4;
            border-radius: 8px;
            padding-left: 8px;
            padding-right: 8px;
        }

        /* =====================================================
           FOOTER SAFETY
        ===================================================== */

        .hr-dashboard + * {
            clear: both;
        }
    }

    /* =========================================================
       SMALL PHONES
    ========================================================= */

    @media (max-width: 420px) {

        .mobile-app-header {
            margin-left: -12px;
            margin-right: -12px;
        }

        .mobile-welcome h1 {
            font-size: 22px;
        }

        .stats-grid {
            gap: 9px;
            padding-left: 10px;
            padding-right: 10px;
        }

        .stat-card {
            min-height: 116px;
            padding: 12px;
        }

        .stat-number {
            font-size: 21px;
        }

        .mobile-quick-actions {
            padding-left: 10px;
            padding-right: 10px;
        }

        .dashboard-grid {
            margin-left: 10px;
            margin-right: 10px;
        }

        .data-table tbody tr {
            padding: 11px 10px;
        }

        .data-table tbody td {
            padding: 6px 4px;
            font-size: 10.5px;
        }

        .data-table tbody td[data-label]::before {
            font-size: 7.5px;
        }
    }

    /* =========================================================
       VERY SMALL PHONES
    ========================================================= */

    @media (max-width: 360px) {

        .mobile-header-actions {
            gap: 5px;
        }

        .mobile-header-btn {
            width: 35px;
            height: 35px;
        }

        .mobile-brand-logo {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .mobile-brand-name {
            font-size: 13px;
        }

        .mobile-welcome h1 {
            font-size: 20px;
        }

        .stat-card {
            min-height: 110px;
            padding: 10px;
        }

        .stat-icon {
            width: 31px;
            height: 31px;
            flex-basis: 31px;
        }

        .stat-number {
            font-size: 20px;
        }

        .quick-action-grid {
            gap: 5px;
        }

        .quick-action {
            padding-left: 3px;
            padding-right: 3px;
        }
    }
</style>
@endpush


@section('content')

<div class="container-fluid py-3">

    <div class="hr-dashboard">

        {{-- =====================================================
             MOBILE APP HEADER
        ====================================================== --}}

        <div class="mobile-app-header">

            <div class="mobile-header-top">

                <div class="mobile-brand">

                    <div class="mobile-brand-logo">
                        <img
                            src="{{ asset('img/destinationads.png') }}"
                            alt="Company Logo"
                        >
                    </div>

                    <div class="mobile-brand-text">

                        <span class="mobile-brand-name">
                            DestinationAds
                        </span>

                        <span class="mobile-brand-subtitle">
                            HR Management
                        </span>

                    </div>

                </div>

                <div class="mobile-header-actions">

                    <button
                        type="button"
                        class="mobile-header-btn js-sidebar-toggle"
                        id="mobileSidebarToggle"
                        aria-label="Open menu"
                    >
                        <i class="fas fa-bars"></i>
                    </button>

                    <button
                        type="button"
                        class="mobile-header-btn"
                        aria-label="Notifications"
                        onclick="window.location.href='{{ route('list.announcement') }}'"
                    >
                        <i class="fas fa-bell"></i>

                        @if(($totalAnnouncements ?? 0) > 0)
                            <span class="mobile-notification-dot"></span>
                        @endif

                    </button>

                </div>

            </div>

            <div class="mobile-welcome">

                <span class="mobile-welcome-small">
                    Welcome back 👋
                </span>

                <h1>
                    HR Dashboard
                </h1>

                <p>
                    Here's what's happening with your team today.
                </p>

            </div>

        </div>


        {{-- =====================================================
             DESKTOP HEADER
        ====================================================== --}}

        <div class="dashboard-top">

            <div class="dashboard-heading">

                <h2>
                    HR Dashboard
                </h2>

                <p>
                    Overview of your workforce, attendance and HR activities.
                </p>

            </div>

        </div>


        {{-- =====================================================
             STAT CARDS
        ====================================================== --}}

        <div class="stats-grid">

            {{-- EMPLOYEES --}}

            <a
                href="{{ route('employee') }}"
                class="stat-card card-indigo"
            >

                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>

                <i class="fas fa-users stat-bg-icon"></i>

                <div class="stat-content">

                    <div class="stat-label">
                        Total Employees
                    </div>

                    <div class="stat-number">
                        {{ $totalEmployees ?? 0 }}
                    </div>

                    <div class="stat-sub">
                        Active workforce
                    </div>

                </div>

            </a>


            {{-- ATTENDANCE --}}

            <a
                href="{{ route('employees.attendance') }}"
                class="stat-card card-teal"
            >

                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>

                <i class="fas fa-user-check stat-bg-icon"></i>

                <div class="stat-content">

                    <div class="stat-label">
                        Attendance Today
                    </div>

                    <div class="stat-number">
                        {{ $presentEmployeesCount ?? 0 }}
                    </div>

                    <div class="stat-sub">
                        of {{ $totalEmployees ?? 0 }} present
                    </div>

                </div>

            </a>


            {{-- LEAVES --}}

            <a
                href="{{ route('pending.leaves') }}"
                class="stat-card card-amber"
            >

                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <i class="fas fa-calendar-alt stat-bg-icon"></i>

                <div class="stat-content">

                    <div class="stat-label">
                        Pending Leaves
                    </div>

                    <div class="stat-number">
                        {{ $pendingLeavesCount ?? 0 }}
                    </div>

                    <div class="stat-sub">
                        Awaiting approval
                    </div>

                </div>

            </a>


            {{-- PAYROLL --}}

            <a
                href="#"
                class="stat-card card-emerald"
            >

                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>

                <i class="fas fa-wallet stat-bg-icon"></i>

                <div class="stat-content">

                    <div class="stat-label">
                        Payroll
                    </div>

                    <div class="stat-number">
                        $25K
                    </div>

                    <div class="stat-sub">
                        This month
                    </div>

                </div>

            </a>


            {{-- ANNOUNCEMENTS --}}

            <a
                href="{{ route('list.announcement') }}"
                class="stat-card card-rose"
            >

                <div class="stat-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>

                <i class="fas fa-bullhorn stat-bg-icon"></i>

                <div class="stat-content">

                    <div class="stat-label">
                        Announcements
                    </div>

                    <div class="stat-number">
                        {{ $totalAnnouncements ?? 0 }}
                    </div>

                    <div class="stat-sub">
                        Published
                    </div>

                </div>

            </a>


            {{-- POLICIES --}}

            <a
                href="{{ route('company.policy') }}"
                class="stat-card card-slate"
            >

                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>

                <i class="fas fa-file-alt stat-bg-icon"></i>

                <div class="stat-content">

                    <div class="stat-label">
                        Policies
                    </div>

                    <div class="stat-number">
                        {{ $totalPolicies ?? 0 }}
                    </div>

                    <div class="stat-sub">
                        Active documents
                    </div>

                </div>

            </a>

        </div>


        {{-- =====================================================
             MOBILE QUICK ACTIONS
        ====================================================== --}}

        <div class="mobile-quick-actions">

            <div class="mobile-section-heading">

                <h3>
                    Quick Actions
                </h3>

            </div>

            <div class="quick-action-grid">

                <a
                    href="{{ route('employee') }}"
                    class="quick-action"
                >

                    <span
                        class="quick-action-icon"
                        style="background: linear-gradient(135deg, #4338ca, #6366f1);"
                    >
                        <i class="fas fa-users"></i>
                    </span>

                    <span>
                        Employees
                    </span>

                </a>


                <a
                    href="{{ route('employees.attendance') }}"
                    class="quick-action"
                >

                    <span
                        class="quick-action-icon"
                        style="background: linear-gradient(135deg, #0f766e, #14b8a6);"
                    >
                        <i class="fas fa-user-check"></i>
                    </span>

                    <span>
                        Attendance
                    </span>

                </a>


                <a
                    href="{{ route('pending.leaves') }}"
                    class="quick-action"
                >

                    <span
                        class="quick-action-icon"
                        style="background: linear-gradient(135deg, #b45309, #f59e0b);"
                    >
                        <i class="fas fa-calendar-alt"></i>
                    </span>

                    <span>
                        Leaves
                    </span>

                </a>


                <a
                    href="{{ route('list.announcement') }}"
                    class="quick-action"
                >

                    <span
                        class="quick-action-icon"
                        style="background: linear-gradient(135deg, #be123c, #f43f5e);"
                    >
                        <i class="fas fa-bullhorn"></i>
                    </span>

                    <span>
                        Notices
                    </span>

                </a>

            </div>

        </div>


        {{-- =====================================================
             RECENT EMPLOYEES + TODAY ATTENDANCE
        ====================================================== --}}

        <div class="dashboard-grid">

            {{-- RECENT EMPLOYEES --}}

            <div class="dash-panel">

                <div class="panel-header">

                    <span
                        class="ph-icon"
                        style="background: linear-gradient(135deg, #4338ca, #6366f1);"
                    >
                        <i class="fas fa-users"></i>
                    </span>

                    <div class="panel-title">

                        <h3>
                            Recent Employees
                        </h3>

                        <p>
                            Latest employees added to the organization
                        </p>

                    </div>

                </div>


                <div class="table-responsive-wrap">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Joined</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse(($latestEmployees ?? []) as $employee)

                                @php

                                    $fn = $employee['first_name'] ?? '';
                                    $ln = $employee['last_name'] ?? '';

                                    $initials = strtoupper(
                                        substr($fn, 0, 1) .
                                        substr($ln, 0, 1)
                                    );

                                    $colors = [
                                        '#4338CA',
                                        '#0F766E',
                                        '#B45309',
                                        '#047857',
                                        '#BE123C'
                                    ];

                                    $bg = $colors[
                                        $loop->index % count($colors)
                                    ];

                                @endphp

                                <tr>

                                    <td
                                        data-label="Employee"
                                        class="mobile-full"
                                    >

                                        <div class="employee-cell">

                                            <span
                                                class="emp-avatar"
                                                style="background: {{ $bg }};"
                                            >
                                                {{ $initials ?: '?' }}
                                            </span>

                                            <span class="emp-name">
                                                {{ trim("$fn $ln") ?: 'Unknown Employee' }}
                                            </span>

                                        </div>

                                    </td>

                                    <td data-label="Designation">

                                        {{ $employee['designation'] ?? '—' }}

                                    </td>

                                    <td data-label="Joined">

                                        @if(!empty($employee['date_of_joining']))

                                            {{ Carbon::parse($employee['date_of_joining'])->format('d M Y') }}

                                        @else

                                            —

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="3">

                                        <div class="empty-state">

                                            <div class="empty-state-icon">
                                                <i class="fas fa-users"></i>
                                            </div>

                                            <p>
                                                No employees found
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="panel-footer">

                    <a
                        href="{{ route('employee') }}"
                        class="btn-va indigo"
                    >
                        View All
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>


            {{-- TODAY ATTENDANCE --}}

            <div class="dash-panel">

                <div class="panel-header">

                    <span
                        class="ph-icon"
                        style="background: linear-gradient(135deg, #0f766e, #14b8a6);"
                    >
                        <i class="fas fa-user-check"></i>
                    </span>

                    <div class="panel-title">

                        <h3>
                            Today's Attendance
                        </h3>

                        <p>
                            Employee attendance status for today
                        </p>

                    </div>

                </div>


                <div class="table-responsive-wrap">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>Employee</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse(($filteredAttendance ?? []) as $att)

                                @php

                                    $status = strtoupper(
                                        $att['status'] ?? ''
                                    );

                                    $pillClass = match($status) {

                                        'ABSENT' => 's-absent',

                                        'ON_LEAVE' => 's-leave',

                                        'HALF_DAY' => 's-half',

                                        'LATE' => 's-late',

                                        default => 's-present',

                                    };

                                    $label = ucwords(
                                        strtolower(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $att['status'] ?? ''
                                            )
                                        )
                                    );

                                @endphp

                                <tr>

                                    <td
                                        data-label="Employee"
                                        class="mobile-full"
                                    >
                                        <span class="emp-name">
                                            {{ $att['employee_name'] ?? '—' }}
                                        </span>
                                    </td>

                                    <td data-label="Date">

                                        @if(!empty($att['date']))

                                            {{ Carbon::parse($att['date'])->format('d M Y') }}

                                        @else

                                            —

                                        @endif

                                    </td>

                                    <td data-label="Status">

                                        <span class="s-pill {{ $pillClass }}">
                                            {{ $label ?: 'Present' }}
                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="3">

                                        <div class="empty-state">

                                            <div class="empty-state-icon">
                                                <i class="fas fa-calendar-check"></i>
                                            </div>

                                            <p>
                                                No attendance records for today
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="panel-footer">

                    <a
                        href="{{ route('employees.attendance') }}"
                        class="btn-va teal"
                    >
                        View All
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>


        {{-- =====================================================
             LEAVES + PAYROLL
        ====================================================== --}}

        <div class="dashboard-grid">

            {{-- PENDING LEAVES --}}

            <div class="dash-panel">

                <div class="panel-header">

                    <span
                        class="ph-icon"
                        style="background: linear-gradient(135deg, #b45309, #f59e0b);"
                    >
                        <i class="fas fa-calendar-alt"></i>
                    </span>

                    <div class="panel-title">

                        <h3>
                            Pending Leave Requests
                        </h3>

                        <p>
                            Leave applications awaiting approval
                        </p>

                    </div>

                </div>


                <div class="table-responsive-wrap">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>Employee</th>
                                <th>Leave Type</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse(($latestPendingLeaves ?? []) as $leave)

                                <tr>

                                    <td
                                        data-label="Employee"
                                        class="mobile-full"
                                    >
                                        <span class="emp-name">
                                            {{ $leave['employee_name'] ?? '—' }}
                                        </span>
                                    </td>

                                    <td data-label="Leave Type">

                                        {{ $leave['leave_type_name'] ?? '—' }}

                                    </td>

                                    <td data-label="Status">

                                        <span class="s-pill s-pending">

                                            {{
                                                ucfirst(
                                                    strtolower(
                                                        $leave['status'] ?? 'pending'
                                                    )
                                                )
                                            }}

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="3">

                                        <div class="empty-state">

                                            <div class="empty-state-icon">
                                                <i class="fas fa-calendar-times"></i>
                                            </div>

                                            <p>
                                                No pending leave requests
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="panel-footer">

                    <a
                        href="{{ route('pending.leaves') }}"
                        class="btn-va amber"
                    >
                        View All
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>


            {{-- PAYROLL --}}

            <div class="dash-panel">

                <div class="panel-header">

                    <span
                        class="ph-icon"
                        style="background: linear-gradient(135deg, #047857, #10b981);"
                    >
                        <i class="fas fa-wallet"></i>
                    </span>

                    <div class="panel-title">

                        <h3>
                            Payroll Overview
                        </h3>

                        <p>
                            Current month's payroll summary
                        </p>

                    </div>

                </div>


                <div class="table-responsive-wrap">

                    <table class="data-table payroll-table">

                        <thead>

                            <tr>
                                <th>Employee</th>
                                <th>Basic</th>
                                <th>Deductions</th>
                                <th>Net Pay</th>
                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td
                                    data-label="Employee"
                                    class="mobile-full"
                                >

                                    <div class="employee-cell">

                                        <span
                                            class="emp-avatar"
                                            style="background: linear-gradient(135deg, #047857, #34d399);"
                                        >
                                            JD
                                        </span>

                                        <span class="emp-name">
                                            John Doe
                                        </span>

                                    </div>

                                </td>

                                <td data-label="Basic">
                                    $3,000
                                </td>

                                <td data-label="Deductions">

                                    <span class="s-pill s-deduct">
                                        $100
                                    </span>

                                </td>

                                <td data-label="Net Pay">

                                    <span class="pay-amount">
                                        $2,900
                                    </span>

                                </td>

                            </tr>


                            <tr>

                                <td
                                    data-label="Employee"
                                    class="mobile-full"
                                >

                                    <div class="employee-cell">

                                        <span
                                            class="emp-avatar"
                                            style="background: linear-gradient(135deg, #0f766e, #2dd4bf);"
                                        >
                                            JS
                                        </span>

                                        <span class="emp-name">
                                            Jane Smith
                                        </span>

                                    </div>

                                </td>

                                <td data-label="Basic">
                                    $2,800
                                </td>

                                <td data-label="Deductions">

                                    <span class="s-pill s-deduct">
                                        $150
                                    </span>

                                </td>

                                <td data-label="Net Pay">

                                    <span class="pay-amount">
                                        $2,650
                                    </span>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>


                <div class="panel-footer">

                    <a
                        href="#"
                        class="btn-va emerald"
                    >
                        View All
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>


        {{-- =====================================================
             ANNOUNCEMENTS + POLICIES
        ====================================================== --}}

        <div class="dashboard-grid">

            {{-- ANNOUNCEMENTS --}}

            <div class="dash-panel">

                <div class="panel-header">

                    <span
                        class="ph-icon"
                        style="background: linear-gradient(135deg, #be123c, #f43f5e);"
                    >
                        <i class="fas fa-bullhorn"></i>
                    </span>

                    <div class="panel-title">

                        <h3>
                            Latest Announcements
                        </h3>

                        <p>
                            Recent company announcements
                        </p>

                    </div>

                </div>


                <div class="card-body p-0">

                    <ul class="item-feed">

                        @forelse(($latestAnnouncements ?? []) as $ann)

                            <li>

                                <a
                                    href="{{ route('list.announcement') }}"
                                >

                                    <span
                                        class="feed-dot"
                                        style="background: #e11d48;"
                                    ></span>

                                    <span class="feed-content">

                                        <span class="feed-title">
                                            {{ $ann['title'] ?? '—' }}
                                        </span>

                                        <span class="feed-time">

                                            @if(!empty($ann['published_at']))

                                                {{ Carbon::parse($ann['published_at'])->diffForHumans() }}

                                            @else

                                                Recently

                                            @endif

                                        </span>

                                    </span>

                                </a>

                            </li>

                        @empty

                            <li>

                                <div class="empty-state">

                                    <div class="empty-state-icon">
                                        <i class="fas fa-bullhorn"></i>
                                    </div>

                                    <p>
                                        No announcements found
                                    </p>

                                </div>

                            </li>

                        @endforelse

                    </ul>

                </div>

            </div>


            {{-- POLICIES --}}

            <div class="dash-panel">

                <div class="panel-header">

                    <span
                        class="ph-icon"
                        style="background: linear-gradient(135deg, #334155, #64748b);"
                    >
                        <i class="fas fa-file-alt"></i>
                    </span>

                    <div class="panel-title">

                        <h3>
                            Company Policies
                        </h3>

                        <p>
                            Latest HR policies and documents
                        </p>

                    </div>

                </div>


                <div class="card-body p-0">

                    <ul class="item-feed">

                        @forelse(($latestPolicies ?? []) as $policy)

                            <li>

                                <a
                                    href="{{ route('company.policy') }}"
                                >

                                    <span
                                        class="feed-dot"
                                        style="background: #475569;"
                                    ></span>

                                    <span class="feed-content">

                                        <span class="feed-title">
                                            {{ $policy['title'] ?? '—' }}
                                        </span>

                                        <span class="feed-time">

                                            @if(!empty($policy['created_at']))

                                                {{ Carbon::parse($policy['created_at'])->diffForHumans() }}

                                            @else

                                                Recently

                                            @endif

                                        </span>

                                    </span>

                                </a>

                            </li>

                        @empty

                            <li>

                                <div class="empty-state">

                                    <div class="empty-state-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>

                                    <p>
                                        No policies found
                                    </p>

                                </div>

                            </li>

                        @endforelse

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
