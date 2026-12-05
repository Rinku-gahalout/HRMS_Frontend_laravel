@php
    use Carbon\Carbon;
@endphp

@extends('admin.layouts.app')

@section('title', 'Employees')

@section('page-title', 'Employee Management')

@push('styles')
<style>

/* =========================================================
   Employees Page – Desktop Styles
   ========================================================= */

.content-wrapper {
    background: #F1F5F9 !important;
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
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: rgba(255,255,255,.82);
    margin-bottom: 6px;
}

.stat-card .stat-number {
    font-size: 36px;
    font-weight: 800;
    color: #fff;
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
}

.stat-card .stat-sub {
    font-size: 13px;
    color: rgba(255,255,255,.65);
    margin-top: 5px;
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


/* ── Dashboard Panel ── */

.dash-panel {
    border: none;
    border-radius: 14px;
    box-shadow: 0 2px 16px rgba(0,0,0,.06);
    overflow: hidden;
    margin-bottom: 1.5rem;
    background: #fff;
}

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
}

.dash-panel .panel-header .ph-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    color: #fff;
    flex-shrink: 0;
    background: linear-gradient(135deg, #4338CA, #6366F1);
}

.dash-panel .panel-header h3 {
    font-size: 17px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    letter-spacing: -.01em;
}

.dash-panel .panel-header .ph-sub {
    font-size: 14px;
    color: #94A3B8;
    margin-top: 1px;
}

.dash-panel .panel-footer {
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
    font-size: 14px;
    color: #94A3B8;
}


/* ── Add Employee Button ── */

.btn-add {
    background: #4F46E5;
    color: #fff;
    border-radius: 10px;
    padding: 9px 18px;
    font-weight: 700;
    font-size: 15px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border: none;
    text-decoration: none;
    transition: background .15s, transform .15s;
}

.btn-add:hover {
    background: #4338CA;
    color: #fff;
    text-decoration: none;
    transform: translateY(-1px);
}


/* ── Data Table ── */

.data-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
    font-size: 15px;
}

.data-table thead th {
    background: #F8FAFC;
    border-bottom: 1px solid #E8EEF5;
    border-top: none;
    padding: 11px 16px;
    font-size: 13px;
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


/* ── Employee Identity ── */

.emp-avatar {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    flex-shrink: 0;
    vertical-align: middle;
}

.emp-cell {
    display: flex;
    align-items: center;
}

.emp-name {
    font-weight: 600;
    color: #0F172A;
    line-height: 1.2;
}

.emp-code {
    font-size: 13px;
    color: #94A3B8;
    line-height: 1.2;
}


/* ── Status Pills ── */

.s-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 13px;
    font-weight: 600;
    text-transform: capitalize;
}

.s-present {
    background: #D1FAE5;
    color: #065F46;
}

.s-absent {
    background: #FFE4E6;
    color: #9F1239;
}

.s-leave {
    background: #FEF3C7;
    color: #92400E;
}

.s-pending {
    background: #F3F4F6;
    color: #374151;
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
    font-size: 14px;
    margin-right: 5px;
    transition: opacity .15s, transform .15s;
    text-decoration: none;
    cursor: pointer;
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

.action-edit {
    background: #D97706;
}

.action-delete {
    background: #E11D48;
}

.action-password {
    background: #7C3AED;
}


/* ── Pagination ── */

.emp-pagination {
    margin: 0;
}

.emp-pagination .page-link {
    border: none;
    border-radius: 8px;
    margin: 0 3px;
    color: #475569;
    font-weight: 600;
    font-size: 15px;
    padding: 6px 13px;
}

.emp-pagination .page-item.active .page-link {
    background: #4F46E5;
    color: #fff;
}

.emp-pagination .page-link:hover {
    background: #EEF2FF;
    color: #4338CA;
}


/* ── Empty State ── */

.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #94A3B8;
}

.empty-state i {
    font-size: 41px;
    margin-bottom: 10px;
    display: block;
    color: #CBD5E1;
}

.empty-state p {
    font-size: 16px;
    margin: 0;
}


/* =========================================================
   MOBILE ONLY
   Nothing above is changed for desktop.
   ========================================================= */

@media (max-width: 767.98px) {

    /* -----------------------------------------------------
       PAGE
       ----------------------------------------------------- */

    .container-fluid {
        padding-left: 10px !important;
        padding-right: 10px !important;
        padding-top: 10px !important;
    }


    /* -----------------------------------------------------
       STAT CARDS
       ----------------------------------------------------- */

    .stat-card {
        padding: 15px 13px;
        min-height: 112px;
        border-radius: 13px;
        margin-bottom: 10px;
    }

    .stat-card:hover {
        transform: none;
    }

    .stat-card .bg-icon {
        font-size: 58px;
        right: -8px;
        top: -5px;
    }

    .stat-card .stat-label {
        font-size: 10px;
        letter-spacing: .05em;
        margin-bottom: 5px;
    }

    .stat-card .stat-number {
        font-size: 25px;
    }

    .stat-card .stat-sub {
        font-size: 10px;
        margin-top: 4px;
    }


    /* Keep 2 cards per row on mobile */

    .row.mb-1 {
        margin-left: -5px;
        margin-right: -5px;
    }

    .row.mb-1 > [class*="col-"] {
        padding-left: 5px;
        padding-right: 5px;
    }


    /* -----------------------------------------------------
       DIRECTORY PANEL
       ----------------------------------------------------- */

    .dash-panel {
        border-radius: 13px;
        margin-bottom: 1rem;
    }

    .dash-panel .panel-header {
        padding: 13px;
        gap: 12px;
    }

    .dash-panel .panel-header .ph-left {
        width: 100%;
        gap: 10px;
    }

    .dash-panel .panel-header .ph-icon {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }

    .dash-panel .panel-header h3 {
        font-size: 16px;
    }

    .dash-panel .panel-header .ph-sub {
        font-size: 12px;
    }


    /* -----------------------------------------------------
       SEARCH + ADD EMPLOYEE
       ----------------------------------------------------- */

    .dash-panel .panel-header > .d-flex {
        width: 100% !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 8px !important;
    }

    .dash-panel .panel-header > .d-flex form {
        width: 100%;
        display: flex !important;
    }

    .dash-panel .panel-header > .d-flex form input {
        min-width: 0 !important;
        width: 100%;
        flex: 1;
    }

    .dash-panel .panel-header > .d-flex form .btn-add {
        width: 42px;
        min-width: 42px;
        justify-content: center;
        padding: 8px !important;
    }

    .dash-panel .panel-header > .d-flex form .action-btn {
        width: 42px;
        min-width: 42px;
        margin: 0;
    }

    .dash-panel .panel-header > .d-flex > .btn-add {
        width: 100%;
        justify-content: center;
        padding: 10px 15px;
    }


    /* -----------------------------------------------------
       TABLE
       Desktop table is untouched.
       Mobile turns each row into a card.
       ----------------------------------------------------- */

    .table-responsive {
        overflow: visible !important;
    }

    .data-table {
        display: block;
        width: 100%;
        border-collapse: separate;
    }

    .data-table thead {
        display: none;
    }

    .data-table tbody {
        display: block;
        width: 100%;
        padding: 8px;
    }

    .data-table tbody tr {
        display: block;
        width: 100%;
        background: #fff;
        border: 1px solid #E8EEF5;
        border-radius: 13px;
        margin-bottom: 10px;
        padding: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .data-table tbody tr:last-child {
        margin-bottom: 0;
    }

    .data-table tbody tr:hover td {
        background: transparent;
    }


    /* -----------------------------------------------------
       MOBILE TABLE CELLS
       ----------------------------------------------------- */

    .data-table tbody td {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 8px 0;
        min-height: 38px;
        border-bottom: 1px solid #F1F5F9;
        font-size: 13px;
        vertical-align: middle;
    }

    .data-table tbody td:last-child {
        border-bottom: none;
    }


    /* Labels generated from data-label */

    .data-table tbody td[data-label]::before {
        content: attr(data-label);
        width: 92px;
        min-width: 92px;
        margin-right: 10px;
        color: #94A3B8;
        font-size: 9px;
        line-height: 1.2;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .06em;
    }


    /* -----------------------------------------------------
       EMPLOYEE HEADER
       ----------------------------------------------------- */

    .data-table tbody td.employee-column {
        display: block;
        padding: 2px 0 12px;
        border-bottom: 1px solid #EEF2F7;
    }

    .data-table tbody td.employee-column::before {
        display: none;
    }

    .emp-cell {
        width: 100%;
        display: flex;
        align-items: center;
    }

    .emp-avatar {
        width: 43px;
        height: 43px;
        min-width: 43px;
        margin-right: 11px;
        font-size: 14px;
    }

    .emp-name {
        font-size: 15px;
        font-weight: 700;
    }

    .emp-code {
        font-size: 11px;
        margin-top: 3px;
    }


    /* -----------------------------------------------------
       EMAIL
       ----------------------------------------------------- */

    .email-value {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.4;
    }


    /* -----------------------------------------------------
       DESIGNATION
       ----------------------------------------------------- */

    .designation-value {
        flex: 1;
        min-width: 0;
        line-height: 1.4;
    }


    /* -----------------------------------------------------
       JOINING DATE
       ----------------------------------------------------- */

    .joining-value {
        flex: 1;
        color: #475569;
    }


    /* -----------------------------------------------------
       STATUS
       ----------------------------------------------------- */

    .status-value {
        flex: 1;
        display: flex;
        align-items: center;
    }

    .s-pill {
        font-size: 11px;
        padding: 4px 10px;
    }


    /* -----------------------------------------------------
       # NUMBER
       ----------------------------------------------------- */

    .data-table tbody td:first-child {
        color: #64748B;
        font-size: 11px;
    }


    /* -----------------------------------------------------
       ACTIONS
       ----------------------------------------------------- */

    .data-table tbody td.actions-column {
        display: block;
        padding: 12px 0 0;
        border-bottom: none;
    }

    .data-table tbody td.actions-column::before {
        display: none;
    }

    .mobile-actions {
        width: 100%;
        display: flex;
        gap: 7px;
    }

    .mobile-actions .action-btn {
        width: auto;
        height: 38px;
        flex: 1;
        margin: 0;
        border-radius: 9px;
        font-size: 14px;
    }

    .mobile-actions form {
        flex: 1;
        display: block;
    }

    .mobile-actions form .action-btn {
        width: 100%;
    }


    /* -----------------------------------------------------
       EMPTY STATE
       ----------------------------------------------------- */

    .empty-state {
        padding: 35px 10px;
    }

    .empty-state i {
        font-size: 35px;
    }

    .empty-state p {
        font-size: 14px;
    }


    /* -----------------------------------------------------
       FOOTER
       ----------------------------------------------------- */

    .dash-panel .panel-footer {
        padding: 12px;
        flex-direction: column;
        align-items: stretch;
    }

    .panel-footer .footer-note {
        text-align: center;
        font-size: 12px;
    }

    .panel-footer nav {
        width: 100%;
        overflow-x: auto;
    }

    .emp-pagination {
        display: flex;
        justify-content: center;
        flex-wrap: nowrap;
        min-width: max-content;
    }

    .emp-pagination .page-link {
        font-size: 12px;
        padding: 6px 9px;
        margin: 0 2px;
    }

}


/* =========================================================
   EXTRA SMALL MOBILE
   ========================================================= */

@media (max-width: 380px) {

    .stat-card {
        padding: 13px 11px;
        min-height: 105px;
    }

    .stat-card .stat-number {
        font-size: 22px;
    }

    .stat-card .stat-sub {
        font-size: 9px;
    }

    .data-table tbody {
        padding: 6px;
    }

    .data-table tbody tr {
        padding: 10px;
    }

    .data-table tbody td[data-label]::before {
        width: 82px;
        min-width: 82px;
        font-size: 8px;
    }

    .emp-avatar {
        width: 40px;
        height: 40px;
        min-width: 40px;
    }

    .emp-name {
        font-size: 14px;
    }

    .mobile-actions {
        gap: 5px;
    }

    .mobile-actions .action-btn {
        height: 36px;
    }

}

</style>
@endpush


@section('content')

<div class="container-fluid py-3">

    @include('admin.layouts.sessionmessage')


    {{-- =====================================================
         PAGINATION CALCULATIONS
    ====================================================== --}}

    @php

        $limit = $pagination['limit'] ?? count($employees);

        $currentPage = $pagination['page'] ?? 1;

        $total = $pagination['total'] ?? 0;

        $totalPages = $pagination['totalPages'] ?? 1;

        $start = count($employees)
            ? (($currentPage - 1) * $limit) + 1
            : 0;

        $end = count($employees)
            ? min($start + count($employees) - 1, $total)
            : 0;

    @endphp


    {{-- =====================================================
         STAT CARDS
    ====================================================== --}}

    <div class="row mb-1">

        <div class="col-xl-3 col-md-4 col-6">

            <div class="stat-card card-indigo">

                <i class="fas fa-users bg-icon"></i>

                <div class="stat-label">
                    Total Employees
                </div>

                <div class="stat-number">
                    {{ $total }}
                </div>

                <div class="stat-sub">
                    Active workforce
                </div>

            </div>

        </div>


        <div class="col-xl-3 col-md-4 col-6">

            <div class="stat-card card-teal">

                <i class="fas fa-list-ol bg-icon"></i>

                <div class="stat-label">
                    Showing
                </div>

                <div class="stat-number">
                    {{ count($employees) ? "$start/$end" : '0' }}
                </div>

                <div class="stat-sub">
                    of {{ $total }} employees
                </div>

            </div>

        </div>


        <div class="col-xl-3 col-md-4 col-6">

            <div class="stat-card card-amber">

                <i class="fas fa-file-alt bg-icon"></i>

                <div class="stat-label">
                    Page
                </div>

                <div class="stat-number">
                    {{ $currentPage }} / {{ max($totalPages, 1) }}
                </div>

                <div class="stat-sub">
                    {{ $limit }} per page
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         EMPLOYEE DIRECTORY
    ====================================================== --}}

    <div class="dash-panel">


        {{-- =================================================
             HEADER
        ================================================== --}}

        <div class="panel-header">

            <div class="ph-left">

                <span class="ph-icon">
                    <i class="fas fa-users"></i>
                </span>

                <div>

                    <h3>
                        Employee Directory
                    </h3>

                    <div class="ph-sub">
                        Manage your team's records
                    </div>

                </div>

            </div>


            {{-- Search + Add --}}
            <div class="d-flex align-items-center" style="gap:10px;">

                <form
                    action="{{ route('employee') }}"
                    method="GET"
                    class="d-flex"
                    style="gap:8px;"
                >

                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Search employees..."
                        class="form-control"
                        style="
                            border-radius:10px;
                            border:1px solid #E2E8F0;
                            padding:8px 14px;
                            font-size:14px;
                            min-width:220px;
                        "
                    >


                    <button
                        type="submit"
                        class="btn-add"
                        style="padding:8px 14px;"
                        title="Search"
                    >

                        <i class="fas fa-search"></i>

                    </button>


                    @if(!empty($search))

                        <a
                            href="{{ route('employee') }}"
                            class="action-btn action-delete"
                            title="Clear search"
                        >

                            <i class="fas fa-times"></i>

                        </a>

                    @endif

                </form>


                <a
                    href="{{ route('create.employee') }}"
                    class="btn-add"
                >

                    <i class="fas fa-plus"></i>

                    Add Employee

                </a>

            </div>

        </div>


        {{-- =================================================
             TABLE
        ================================================== --}}

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Employee</th>

                            <th>Email</th>

                            <th>Designation</th>

                            <th>Joining Date</th>

                            <th>Status</th>

                            <th class="text-center">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        @forelse ($employees as $index => $emp)

                            @php

                                $fn = $emp['first_name'] ?? '';

                                $ln = $emp['last_name'] ?? '';

                                $fullName = trim("$fn $ln");

                                $initials = strtoupper(
                                    substr($fn, 0, 1) .
                                    substr($ln, 0, 1)
                                ) ?: '—';

                                $colors = [
                                    '#4338CA',
                                    '#0F766E',
                                    '#B45309',
                                    '#047857',
                                    '#BE123C',
                                    '#334155'
                                ];

                                $bg = $colors[
                                    $index % count($colors)
                                ];

                                $status = strtolower(
                                    $emp['status'] ?? 'active'
                                );

                                $pillClass = match($status) {

                                    'inactive' => 's-absent',

                                    'on_leave',
                                    'leave' => 's-leave',

                                    'pending' => 's-pending',

                                    default => 's-present',

                                };

                            @endphp


                            <tr>


                                {{-- Number --}}

                                <td data-label="#">

                                    {{ $start + $index }}

                                </td>


                                {{-- Employee --}}

                                <td
                                    data-label="Employee"
                                    class="employee-column"
                                >

                                    <div class="emp-cell">

                                        <span
                                            class="emp-avatar"
                                            style="background:{{ $bg }}"
                                        >

                                            {{ $initials }}

                                        </span>


                                        <div>

                                            <div class="emp-name">

                                                {{ $fullName }}

                                            </div>


                                            <div class="emp-code">

                                                {{ $emp['employee_code'] ?? 'N/A' }}

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Email --}}

                                <td data-label="Email">

                                    <span class="email-value">

                                        {{ $emp['email'] ?? 'N/A' }}

                                    </span>

                                </td>


                                {{-- Designation --}}

                                <td data-label="Designation">

                                    <span class="designation-value">

                                        {{ $emp['designation'] ?? 'N/A' }}

                                    </span>

                                </td>


                                {{-- Joining Date --}}

                                <td data-label="Joining Date">

                                    <span class="joining-value">

                                        {{ !empty($emp['date_of_joining'])
                                            ? Carbon::parse($emp['date_of_joining'])->format('d M Y')
                                            : 'N/A'
                                        }}

                                    </span>

                                </td>


                                {{-- Status --}}

                                <td data-label="Status">

                                    <span class="status-value">

                                        <span class="s-pill {{ $pillClass }}">

                                            {{ ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $status
                                                )
                                            ) }}

                                        </span>

                                    </span>

                                </td>


                                {{-- Actions --}}

                                <td
                                    data-label="Actions"
                                    class="actions-column text-center text-nowrap"
                                >

                                    <div class="mobile-actions">


                                        {{-- View --}}

                                        <a
                                            href="{{ route('employee.detail', $emp['id']) }}"
                                            class="action-btn action-view"
                                            title="View"
                                        >

                                            <i class="fas fa-eye"></i>

                                        </a>


                                        {{-- Edit --}}

                                        <a
                                            href="{{ route('employee.edit', $emp['id']) }}"
                                            class="action-btn action-edit"
                                            title="Edit"
                                        >

                                            <i class="fas fa-edit"></i>

                                        </a>


                                        {{-- Delete --}}

                                        <form
                                            action="{{ route('employee.delete', $emp['id']) }}"
                                            method="POST"
                                            style="display:inline-block;"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-btn action-delete"
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this employee?')"
                                            >

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </form>


                                        {{-- Reset Password --}}

                                        <a
                                            href="{{ route('admin.employee.password.show', $emp['id']) }}"
                                            class="action-btn action-password"
                                            title="Reset Password"
                                        >

                                            <i class="fas fa-key"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>


                        @empty


                            <tr>

                                <td colspan="7">

                                    <div class="empty-state">

                                        <i class="fas fa-user-slash"></i>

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

        </div>


        {{-- =================================================
             PAGINATION
        ================================================== --}}

        @if($pagination['totalPages'] > 1)

            <div class="panel-footer">

                <span class="footer-note">

                    Showing
                    {{ $start }}–{{ $end }}
                    of
                    {{ $pagination['total'] }}
                    employees

                </span>


                <nav>

                    <ul class="pagination emp-pagination mb-0">

                        @for(
                            $i = 1;
                            $i <= $pagination['totalPages'];
                            $i++
                        )

                            <li
                                class="page-item
                                {{ $i == $pagination['page'] ? 'active' : '' }}"
                            >

                                <a
                                    class="page-link"
                                    href="{{ route('employee', [
                                        'page' => $i,
                                        'search' => $search ?? null
                                    ]) }}"
                                >

                                    {{ $i }}

                                </a>

                            </li>

                        @endfor

                    </ul>

                </nav>

            </div>

        @endif


    </div>

</div>

@endsection