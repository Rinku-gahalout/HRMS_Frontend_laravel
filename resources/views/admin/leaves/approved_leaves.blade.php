@extends('admin.layouts.app')

@section('title', 'Approved Leaves')
@section('page-title', 'Leave Management')

@push('styles')

<style>
/* =============================================
   Approved Leaves Page – Responsive Styles
   ============================================= */

html,
body {
    max-width: 100%;
    overflow-x: hidden;
}

.content-wrapper {
    background: #F1F5F9 !important;
    max-width: 100%;
    overflow-x: hidden;
}

/* ── Page Wrapper ── */
.approved-leaves-page {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

/* ── Stat Cards ── */
.stat-card {
    border-radius: 16px;
    padding: 22px 20px;
    position: relative;
    overflow: hidden;
    text-decoration: none;
    display: block;
    margin-bottom: 1rem;
    transition: transform .2s ease, box-shadow .2s ease;
    box-shadow: 0 4px 20px rgba(0,0,0,.09);
    min-height: 128px;
    max-width: 100%;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 32px rgba(0,0,0,.15);
    text-decoration: none;
}

.stat-card .bg-icon {
    position: absolute;
    right: -12px;
    top: -10px;
    font-size: 86px;
    opacity: .12;
    color: #fff;
    line-height: 1;
    pointer-events: none;
}

.stat-card .stat-label {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: rgba(255,255,255,.82);
    margin-bottom: 6px;
}

.stat-card .stat-number {
    font-size: 30px;
    font-weight: 800;
    color: #fff;
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.stat-card .stat-sub {
    font-size: 11px;
    color: rgba(255,255,255,.65);
    margin-top: 5px;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.card-indigo {
    background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
}

.card-teal {
    background: linear-gradient(135deg, #0F766E 0%, #14B8A6 100%);
}

.card-amber {
    background: linear-gradient(135deg, #B45309 0%, #F59E0B 100%);
}

.card-rose {
    background: linear-gradient(135deg, #BE123C 0%, #F43F5E 100%);
}

/* ── Dashboard Panel ── */
.dash-panel {
    width: 100%;
    max-width: 100%;
    border: none;
    border-radius: 14px;
    box-shadow: 0 2px 16px rgba(0,0,0,.06);
    overflow: hidden;
    margin-bottom: 1.5rem;
    background: #fff;
}

/* ── Panel Header ── */
.dash-panel .panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 20px;
    background: #fff;
    border-bottom: 1px solid #EEF2F7;
    flex-wrap: wrap;
}

.dash-panel .panel-header .ph-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    flex: 1 1 auto;
}

.dash-panel .panel-header .ph-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    color: #fff;
    flex-shrink: 0;
    background: linear-gradient(135deg, #4338CA, #6366F1);
}

.dash-panel .panel-header h3 {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    letter-spacing: -.01em;
}

.dash-panel .panel-header .ph-sub {
    font-size: 12px;
    color: #94A3B8;
    margin-top: 1px;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ── Header Controls ── */
.ph-controls {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    flex-wrap: wrap;
    max-width: 100%;
}

.search-form {
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
    max-width: 100%;
}

.search-input {
    min-width: 180px;
}

.month-filter-wrap {
    display: flex;
    align-items: center;
    gap: 7px;
    max-width: 100%;
}

.filter-label {
    font-size: 12px;
    font-weight: 600;
    color: #64748B;
    white-space: nowrap;
}

.month-filter {
    border-radius: 9px;
    border: 1.5px solid #E2E8F0;
    padding: 7px 34px 7px 12px;
    font-size: 13px;
    font-weight: 500;
    color: #334155;
    background-color: #F8FAFC;
    cursor: pointer;
    transition: border-color .2s, box-shadow .2s;
    min-width: 148px;
    max-width: 100%;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg fill='%236c757d' height='20' viewBox='0 0 20 20' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M5.5 7.5l4.5 4.5 4.5-4.5' stroke='%236c757d' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/></svg>");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 16px;
}

.month-filter:hover {
    border-color: #6366F1;
}

.month-filter:focus {
    outline: none;
    border-color: #6366F1;
    box-shadow: 0 0 0 3px rgba(99,102,241,.12);
    background-color: #fff;
}

/* ── Buttons ── */
.btn-pending {
    background: #4F46E5;
    color: #fff;
    border-radius: 10px;
    padding: 9px 16px;
    font-weight: 700;
    font-size: 12.5px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border: none;
    text-decoration: none;
    transition: background .15s, transform .15s;
    white-space: nowrap;
    max-width: 100%;
}

.btn-pending:hover {
    background: #4338CA;
    color: #fff;
    text-decoration: none;
    transform: translateY(-1px);
}

/* ── Table Wrapper ── */
.table-container {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

/* ── Data Table ── */
.data-table {
    width: 100%;
    max-width: 100%;
    margin: 0;
    border-collapse: collapse;
    font-size: 13px;
    table-layout: auto;
}

.data-table thead th {
    background: #F8FAFC;
    border-bottom: 1px solid #E8EEF5;
    border-top: none;
    padding: 11px 16px;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: #64748B;
    white-space: nowrap;
}

.data-table tbody td {
    padding: 11px 16px;
    border-bottom: 1px solid #F1F5F9;
    color: #334155;
    vertical-align: middle;
}

.data-table tbody tr:last-child td {
    border-bottom: none;
}

.data-table tbody tr:hover td {
    background: #F8FAFC;
}

/* ── Employee ── */
.emp-name {
    font-weight: 600;
    color: #0F172A;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.emp-meta {
    font-size: 11px;
    color: #94A3B8;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ── Status Pills ── */
.s-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 600;
    text-transform: capitalize;
    white-space: nowrap;
}

.s-approved {
    background: #D1FAE5;
    color: #065F46;
}

.s-pending {
    background: #FEF3C7;
    color: #92400E;
}

.s-rejected {
    background: #FFE4E6;
    color: #9F1239;
}

.s-default {
    background: #F3F4F6;
    color: #374151;
}

/* ── Leave Type Badge ── */
.leave-type-badge {
    display: inline-block;
    max-width: 100%;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    background: #EEF2FF;
    color: #4338CA;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ── Duration ── */
.leave-duration {
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    white-space: normal;
}

/* ── Reason ── */
.leave-reason {
    display: inline-block;
    max-width: 160px;
    font-size: 12px;
    color: #64748B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    vertical-align: middle;
}

/* ── Row Action Buttons ── */
.action-btn {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    border: none;
    font-size: 12px;
    margin-right: 3px;
    transition: opacity .15s, transform .15s;
    text-decoration: none;
    cursor: pointer;
    flex-shrink: 0;
}

.action-btn:last-child {
    margin-right: 0;
}

.action-btn:hover {
    opacity: .85;
    transform: translateY(-1px);
    color: #fff;
    text-decoration: none;
}

.action-view {
    background: #4F46E5;
}

/* ── Empty State ── */
.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #94A3B8;
}

.empty-state i {
    font-size: 34px;
    margin-bottom: 10px;
    display: block;
    color: #CBD5E1;
}

.empty-state p {
    font-size: 13px;
    margin: 0;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ── Footer ── */
.panel-footer {
    background: #FAFBFC;
    border-top: 1px solid #EEF2F7;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.panel-footer .footer-note {
    font-size: 12px;
    color: #94A3B8;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* =============================================
   Tablet
   ============================================= */
@media (max-width: 991.98px) {

    .approved-leaves-page {
        padding-left: 8px;
        padding-right: 8px;
    }

    .approved-leaves-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    .approved-leaves-page .col-xl-3,
    .approved-leaves-page .col-md-6,
    .approved-leaves-page .col-6,
    .approved-leaves-page .col-12 {
        padding-left: 6px;
        padding-right: 6px;
    }

    .data-table thead th,
    .data-table tbody td {
        padding-left: 11px;
        padding-right: 11px;
    }

    .leave-reason {
        max-width: 130px;
    }
}

/* =============================================
   Mobile
   ============================================= */
@media (max-width: 767.98px) {

    .approved-leaves-page {
        padding-left: 6px;
        padding-right: 6px;
    }

    /* Stats */
    .stat-card {
        min-height: 112px;
        padding: 17px 15px;
        border-radius: 13px;
    }

    .stat-card .stat-number {
        font-size: 25px;
    }

    .stat-card .stat-label {
        font-size: 9.5px;
    }

    .stat-card .stat-sub {
        font-size: 10px;
    }

    .stat-card .bg-icon {
        font-size: 68px;
        right: -8px;
    }

    /* Panel */
    .dash-panel {
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .dash-panel .panel-header {
        padding: 13px 14px;
        align-items: flex-start;
    }

    .dash-panel .panel-header .ph-left {
        width: 100%;
        flex: 0 0 100%;
        gap: 9px;
    }

    .dash-panel .panel-header .ph-icon {
        width: 31px;
        height: 31px;
        border-radius: 8px;
        font-size: 12px;
    }

    .dash-panel .panel-header h3 {
        font-size: 13px;
    }

    .dash-panel .panel-header .ph-sub {
        font-size: 10.5px;
        line-height: 1.4;
    }

    /* Controls */
    .ph-controls {
        width: 100%;
        flex: 0 0 100%;
        justify-content: stretch;
        align-items: stretch;
        gap: 8px;
    }

    .search-form {
        width: 100%;
        flex: 1 1 100%;
    }

    .search-input {
        min-width: 0 !important;
        width: 100%;
        flex: 1 1 auto;
    }

    .search-form .btn-pending {
        flex: 0 0 auto;
    }

    .month-filter-wrap {
        width: 100%;
        flex: 1 1 100%;
    }

    .month-filter-wrap form {
        flex: 1 1 auto;
        min-width: 0;
    }

    .month-filter {
        width: 100%;
        min-width: 0;
    }

    .ph-controls > .btn-pending {
        width: 100%;
        flex: 1 1 100%;
    }

    /* Table becomes cards */
    .table-container {
        overflow-x: hidden !important;
    }

    .data-table {
        display: block;
        width: 100%;
        min-width: 0;
    }

    .data-table thead {
        display: none;
    }

    .data-table tbody {
        display: block;
        width: 100%;
    }

    .data-table tbody tr:not(.empty-row) {
        display: block;
        width: 100%;
        background: #fff;
        border-bottom: 1px solid #E2E8F0;
        padding: 14px;
        box-sizing: border-box;
    }

    .data-table tbody tr:not(.empty-row):last-child {
        border-bottom: none;
    }

    .data-table tbody tr:not(.empty-row):hover td {
        background: transparent;
    }

    .data-table tbody tr:not(.empty-row) td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-width: 0;
        padding: 7px 0;
        border: none;
        font-size: 12px;
        text-align: right;
        box-sizing: border-box;
    }

    .data-table tbody tr:not(.empty-row) td::before {
        content: attr(data-label);
        flex: 0 0 34%;
        max-width: 34%;
        text-align: left;
        color: #94A3B8;
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        line-height: 1.5;
    }

    .data-table tbody tr:not(.empty-row) td > * {
        max-width: 66%;
    }

    .data-table tbody tr:not(.empty-row) td:first-child {
        padding-top: 0;
    }

    .data-table tbody tr:not(.empty-row) td:last-child {
        padding-bottom: 0;
    }

    /* Mobile cell values */
    .emp-name,
    .emp-meta,
    .leave-type-badge,
    .leave-duration,
    .leave-reason {
        max-width: 66%;
        text-align: right;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .leave-reason {
        white-space: normal;
        overflow: visible;
        text-overflow: clip;
        line-height: 1.45;
    }

    .s-pill {
        max-width: 66%;
    }

    .data-table tbody tr:not(.empty-row) td > span:not(.s-pill) {
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    /* Actions */
    .data-table tbody tr:not(.empty-row) td:last-child {
        align-items: center;
    }

    .data-table tbody tr:not(.empty-row) td:last-child::before {
        align-self: center;
    }

    .data-table tbody tr:not(.empty-row) td:last-child .action-btn {
        margin-right: 0;
    }

    /* Empty state */
    .empty-row {
        display: block !important;
        width: 100%;
    }

    .empty-row td {
        display: block !important;
        width: 100%;
        padding: 0 !important;
        border: none !important;
    }

    .empty-row td::before {
        display: none !important;
    }

    .empty-state {
        padding: 38px 15px;
    }

    .empty-state i {
        font-size: 30px;
    }

    /* Footer */
    .panel-footer {
        justify-content: center;
        text-align: center;
        padding: 9px 12px;
    }

    .panel-footer .footer-note {
        font-size: 10.5px;
    }
}

/* =============================================
   Small Phones
   ============================================= */
@media (max-width: 575.98px) {

    .approved-leaves-page {
        padding-left: 4px;
        padding-right: 4px;
    }

    /* Stack stat cards vertically */
    .approved-leaves-page .stat-column {
        width: 100%;
    }

    .stat-card {
        min-height: 100px;
        padding: 15px;
        margin-bottom: 10px;
    }

    .stat-card .stat-number {
        font-size: 24px;
    }

    .stat-card .bg-icon {
        font-size: 62px;
    }

    /* Header */
    .dash-panel .panel-header {
        padding: 12px;
    }

    .dash-panel .panel-header .ph-left {
        gap: 8px;
    }

    .dash-panel .panel-header .ph-icon {
        width: 30px;
        height: 30px;
    }

    .dash-panel .panel-header h3 {
        font-size: 12.5px;
    }

    .dash-panel .panel-header .ph-sub {
        font-size: 10px;
    }

    /* Search */
    .search-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        width: 100%;
    }

    .search-form .search-input {
        width: 100%;
        min-width: 0 !important;
    }

    .search-form .btn-pending {
        min-width: 40px;
        padding: 7px 10px !important;
    }

    /* Month */
    .month-filter-wrap {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        width: 100%;
    }

    .month-filter-wrap form {
        width: 100%;
        min-width: 0;
    }

    .month-filter {
        width: 100%;
        min-width: 0;
        padding-left: 10px;
        padding-right: 30px;
    }

    .ph-controls > .btn-pending {
        width: 100%;
        padding: 8px 12px;
    }

    /* Cards */
    .data-table tbody tr:not(.empty-row) {
        padding: 12px;
    }

    .data-table tbody tr:not(.empty-row) td {
        gap: 8px;
        font-size: 11.5px;
    }

    .data-table tbody tr:not(.empty-row) td::before {
        flex-basis: 38%;
        max-width: 38%;
        font-size: 9px;
    }

    .data-table tbody tr:not(.empty-row) td > * {
        max-width: 62%;
    }

    .emp-name,
    .emp-meta,
    .leave-type-badge,
    .leave-duration,
    .leave-reason,
    .s-pill {
        max-width: 62%;
    }

    .action-btn {
        width: 29px;
        height: 29px;
        font-size: 11px;
    }

    .empty-state {
        padding: 32px 12px;
    }

    .empty-state i {
        font-size: 28px;
    }

    .empty-state p {
        font-size: 12px;
    }
}
</style>

@endpush

@section('content')

<div class="container-fluid py-3 approved-leaves-page">

@include('admin.layouts.sessionmessage')

{{-- ══════════════════════════════════════════════════
     Stat Cards
══════════════════════════════════════════════════ --}}
<div class="row mb-1">

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <div class="stat-card card-indigo">
            <i class="fas fa-calendar-check bg-icon"></i>

            <div class="stat-label">
                Total Approved
            </div>

            <div class="stat-number">
                {{ $totalApproved }}
            </div>

            <div class="stat-sub">
                {{ $selectedMonthName }}
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <div class="stat-card card-teal">
            <i class="fas fa-calendar-alt bg-icon"></i>

            <div class="stat-label">
                Current Month
            </div>

            <div class="stat-number">
                {{ $selectedMonthName }}
            </div>

            <div class="stat-sub">
                Filtered view
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <div class="stat-card card-amber">
            <i class="fas fa-list-check bg-icon"></i>

            <div class="stat-label">
                Records Shown
            </div>

            <div class="stat-number">
                {{ count($leaves) }}
            </div>

            <div class="stat-sub">
                Approved this month
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <a
            href="{{ route('all.employee.leaves') }}"
            class="stat-card card-rose"
            style="cursor:pointer;"
        >
            <i class="fas fa-clock bg-icon"></i>

            <div class="stat-label">
                ALL EMPLOYEE LEAVES
            </div>

            <div class="stat-number">
                <i
                    class="fas fa-arrow-right"
                    style="font-size:22px;"
                ></i>
            </div>

            <div class="stat-sub">
                View all employee leaves
            </div>
        </a>
    </div>

</div>

{{-- ══════════════════════════════════════════════════
     Approved Leaves Panel
══════════════════════════════════════════════════ --}}
<div class="dash-panel">

    {{-- Panel Header --}}
    <div class="panel-header">

        <div class="ph-left">

            <span class="ph-icon">
                <i class="fas fa-calendar-check"></i>
            </span>

            <div>
                <h3>Approved Leaves</h3>

                <div class="ph-sub">
                    {{ $totalApproved }}
                    approved leave{{ $totalApproved != 1 ? 's' : '' }}
                    in {{ $selectedMonthName }}
                </div>
            </div>

        </div>

        {{-- Controls --}}
        <div class="ph-controls">

            {{-- Search --}}
            <form
                method="GET"
                action="{{ route('approved.leaves') }}"
                class="search-form"
            >

                <input
                    type="hidden"
                    name="month"
                    value="{{ $selectedMonth }}"
                >

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search employee..."
                    class="month-filter search-input"
                    style="appearance:auto; background-image:none; padding:7px 12px;"
                >

                <button
                    type="submit"
                    class="btn-pending"
                    style="padding:7px 12px;"
                    title="Search"
                >
                    <i class="fas fa-search"></i>
                </button>

                @if(!empty($search))

                    <a
                        href="{{ route('approved.leaves', ['month' => $selectedMonth]) }}"
                        class="btn-pending"
                        style="background:#E11D48; padding:7px 12px;"
                        title="Clear search"
                    >
                        <i class="fas fa-times"></i>
                    </a>

                @endif

            </form>

            {{-- Month Filter --}}
            <div class="month-filter-wrap">

                <span class="filter-label">
                    Month:
                </span>

                <form
                    method="GET"
                    action="{{ route('approved.leaves') }}"
                    style="margin:0;"
                >

                    <input
                        type="hidden"
                        name="search"
                        value="{{ $search ?? '' }}"
                    >

                    <select
                        name="month"
                        class="month-filter"
                        onchange="this.form.submit()"
                    >
                        @for ($month = 1; $month <= 12; $month++)

                            <option
                                value="{{ $month }}"
                                {{ $selectedMonth == $month ? 'selected' : '' }}
                            >
                                {{ \Carbon\Carbon::createFromDate(null, $month, 1)->format('F') }}
                            </option>

                        @endfor
                    </select>

                </form>

            </div>

            {{-- Pending Leaves --}}
            <a
                href="{{ route('pending.leaves') }}"
                class="btn-pending"
            >
                <i class="fas fa-clock"></i>
                <span>Pending Leaves</span>
            </a>

        </div>

    </div>

    {{-- Table --}}
    <div class="card-body p-0">

        <div class="table-container">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Company</th>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Requested At</th>
                        <th>Duration</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($leaves as $index => $leave)

                        @php
                            $startDate = \Carbon\Carbon::parse(
                                $leave['start_date']
                            )->format('d M Y');

                            $endDate = \Carbon\Carbon::parse(
                                $leave['end_date']
                            )->format('d M Y');

                            $requestedAt = \Carbon\Carbon::parse(
                                $leave['requested_at']
                            )->format('d M Y');

                            $status = strtolower(
                                $leave['status'] ?? 'approved'
                            );

                            $leaveTypeName =
                                $leave['leave_type_name'] ?? '-';

                            $days =
                                $leave['leave_duration_days'] ?? null;

                            $half =
                                $leave['leave_duration_type'] ?? null;

                            if ($days && $half) {

                                $leaveDuration =
                                    ($days == 1
                                        ? '1 Day'
                                        : $days . ' Days')
                                    . ' · '
                                    . $half;

                            } elseif ($days) {

                                $leaveDuration =
                                    $days == 1
                                        ? '1 Day'
                                        : $days . ' Days';

                            } elseif ($half) {

                                $leaveDuration = $half;

                            } else {

                                $leaveDuration = 'Full Day';

                            }

                            $pillClass = match($status) {
                                'approved' => 's-approved',
                                'pending'  => 's-pending',
                                'rejected' => 's-rejected',
                                default    => 's-default',
                            };
                        @endphp

                        <tr>

                            <td data-label="#">
                                {{ $index + 1 }}
                            </td>

                            <td data-label="Employee">
                                <div class="emp-name">
                                    {{ $leave['employee_name'] ?? 'N/A' }}
                                </div>
                            </td>

                            <td data-label="Company">
                                <span class="emp-meta">
                                    {{ $leave['company_name'] ?? 'N/A' }}
                                </span>
                            </td>

                            <td data-label="Leave Type">
                                <span class="leave-type-badge">
                                    {{ ucfirst($leaveTypeName) }}
                                </span>
                            </td>

                            <td data-label="Start Date">
                                {{ $startDate }}
                            </td>

                            <td data-label="End Date">
                                {{ $endDate }}
                            </td>

                            <td data-label="Requested At">
                                {{ $requestedAt }}
                            </td>

                            <td data-label="Duration">
                                <span class="leave-duration">
                                    {{ $leaveDuration }}
                                </span>
                            </td>

                            <td data-label="Reason">

                                <span
                                    class="leave-reason"
                                    title="{{ $leave['reason'] ?? '-' }}"
                                >
                                    {{ $leave['reason'] ?? '-' }}
                                </span>

                            </td>

                            <td data-label="Status">

                                <span class="s-pill {{ $pillClass }}">
                                    {{ ucfirst($status) }}
                                </span>

                            </td>

                            <td
                                data-label="Action"
                                class="text-center"
                            >

                                <a
                                    href="{{ route('view.leave.details', ['id' => $leave['id']]) }}"
                                    class="action-btn action-view"
                                    title="View Details"
                                >
                                    <i class="fas fa-eye"></i>
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr class="empty-row">

                            <td colspan="11">

                                <div class="empty-state">

                                    <i class="fas fa-calendar-times"></i>

                                    <p>
                                        No approved leaves found for
                                        {{ $selectedMonthName }}.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Footer --}}
    <div class="panel-footer">

        <span class="footer-note">
            Showing
            {{ count($leaves) }}
            approved leave{{ count($leaves) != 1 ? 's' : '' }}
            for
            {{ $selectedMonthName }}
        </span>

    </div>

</div>

</div>
@endsection
