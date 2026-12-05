@extends('admin.layouts.app')

@section('title', 'Company List')

@push('styles')

<style>
/* =========================================================
   Company List
   Responsive HR Dashboard Theme
   ========================================================= */

.content-wrapper {
    background: #F1F5F9 !important;
}

/* Prevent page-level horizontal scrolling */
html,
body {
    max-width: 100%;
    overflow-x: hidden;
}

.company-list-page {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

/* =========================================================
   Stat Cards
   ========================================================= */

.stat-card {
    border-radius: 16px;
    padding: 22px 20px;
    position: relative;
    overflow: hidden;
    text-decoration: none;
    display: block;
    margin-bottom: 1rem;
    transition: transform .2s ease, box-shadow .2s ease;
    box-shadow: 0 4px 20px rgba(0, 0, 0, .09);
    min-height: 128px;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 32px rgba(0, 0, 0, .15);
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
    color: rgba(255, 255, 255, .82);
    margin-bottom: 6px;
}

.stat-card .stat-number {
    font-size: 30px;
    font-weight: 800;
    color: #fff;
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
}

.stat-card .stat-sub {
    font-size: 11px;
    color: rgba(255, 255, 255, .65);
    margin-top: 5px;
}

.card-indigo {
    background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
}

.card-emerald {
    background: linear-gradient(135deg, #047857 0%, #10B981 100%);
}

.card-slate {
    background: linear-gradient(135deg, #334155 0%, #64748B 100%);
}

/* =========================================================
   Dashboard Panel
   ========================================================= */

.dash-panel {
    border: none;
    border-radius: 14px;
    box-shadow: 0 2px 16px rgba(0, 0, 0, .06);
    overflow: hidden;
    margin-bottom: 1.5rem;
    background: #fff;
    max-width: 100%;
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

.dash-panel .panel-header .header-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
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
}

.dash-panel .panel-header h3 {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
    letter-spacing: -.01em;
}

/* =========================================================
   Add Company Button
   ========================================================= */

.btn-add-company {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 7px 16px;
    border-radius: 9px;
    background: linear-gradient(135deg, #4338CA, #6366F1);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    text-decoration: none;
    letter-spacing: .03em;
    transition: opacity .15s, transform .15s, box-shadow .15s;
    box-shadow: 0 2px 8px rgba(67, 56, 202, .3);
    white-space: nowrap;
}

.btn-add-company:hover {
    opacity: .9;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(67, 56, 202, .35);
    color: #fff;
    text-decoration: none;
}

/* =========================================================
   Table Wrapper
   ========================================================= */

.company-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

/* =========================================================
   Data Table - Desktop
   ========================================================= */

.data-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
    font-size: 13px;
    table-layout: auto;
}

.data-table thead th {
    background: #F8FAFC;
    border-bottom: 1px solid #E8EEF5;
    border-top: none;
    padding: 10px 16px;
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

/* =========================================================
   Row Index
   ========================================================= */

.row-index {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    background: #EEF2FF;
    color: #4338CA;
    font-size: 11px;
    font-weight: 700;
}

/* =========================================================
   Company Name
   ========================================================= */

.company-name-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.company-avatar {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: linear-gradient(135deg, #4338CA, #6366F1);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.company-name-text {
    font-weight: 600;
    color: #0F172A;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* =========================================================
   Code Badge
   ========================================================= */

.code-badge {
    display: inline-block;
    padding: 2px 9px;
    border-radius: 6px;
    background: #EEF2FF;
    color: #4338CA;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: .04em;
    font-family: 'Courier New', monospace;
    max-width: 100%;
    overflow-wrap: anywhere;
}

/* =========================================================
   Address
   ========================================================= */

.company-address {
    max-width: 260px;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* =========================================================
   Action Buttons
   ========================================================= */

.company-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.company-actions form {
    display: inline-flex;
    margin: 0;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: opacity .15s, transform .15s;
    line-height: 1.6;
    white-space: nowrap;
}

.btn-action:hover {
    opacity: .85;
    transform: translateY(-1px);
    text-decoration: none;
}

.btn-view {
    background: #DBEAFE;
    color: #1E40AF;
}

.btn-edit {
    background: #D1FAE5;
    color: #065F46;
}

.btn-delete {
    background: #FFE4E6;
    color: #9F1239;
}

/* =========================================================
   Empty State
   ========================================================= */

.empty-state {
    text-align: center;
    padding: 48px 20px;
    color: #94A3B8;
}

.empty-state i {
    font-size: 36px;
    margin-bottom: 12px;
    display: block;
    opacity: .4;
}

.empty-state p {
    font-size: 13px;
    margin: 0 0 16px;
}

/* =========================================================
   Tablet
   ========================================================= */

@media (max-width: 991.98px) {

    .company-list-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    .company-list-page .col-xl-4,
    .company-list-page .col-md-4,
    .company-list-page .col-12 {
        padding-left: 6px;
        padding-right: 6px;
    }

    .data-table thead th,
    .data-table tbody td {
        padding-left: 12px;
        padding-right: 12px;
    }

    .company-address {
        max-width: 200px;
    }
}

/* =========================================================
   Mobile - Table becomes Cards
   ========================================================= */

@media (max-width: 767.98px) {

    .company-list-page {
        padding-left: 8px;
        padding-right: 8px;
    }

    /* Stat cards */
    .stat-card {
        padding: 17px 15px;
        min-height: 112px;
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
    }

    .dash-panel .panel-header .header-left {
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

    .btn-add-company {
        padding: 6px 11px;
        font-size: 11px;
    }

    /*
     * Completely disable horizontal scrolling.
     */
    .company-table-wrap {
        overflow-x: hidden !important;
    }

    /*
     * Turn table into stacked cards.
     */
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

    .data-table tbody tr {
        display: block;
        width: 100%;
        background: #fff;
        border-bottom: 1px solid #E2E8F0;
        padding: 14px;
    }

    .data-table tbody tr:last-child {
        border-bottom: none;
    }

    .data-table tbody tr:hover td {
        background: transparent;
    }

    .data-table tbody td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-width: 0;
        padding: 7px 0;
        border: none;
        font-size: 12.5px;
        text-align: right;
    }

    /*
     * Mobile labels come from data-label.
     */
    .data-table tbody td::before {
        content: attr(data-label);
        flex: 0 0 34%;
        max-width: 34%;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #94A3B8;
    }

    .data-table tbody td > * {
        max-width: 66%;
    }

    .data-table tbody td:first-child {
        padding-top: 0;
    }

    .data-table tbody td:last-child {
        padding-bottom: 0;
    }

    /* Company name on mobile */
    .company-name-cell {
        justify-content: flex-end;
        max-width: 66%;
    }

    .company-name-text {
        text-align: right;
    }

    /* Address */
    .company-address {
        max-width: 66%;
        text-align: right;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    /* Code */
    .code-badge {
        text-align: right;
        white-space: normal;
    }

    /* Actions */
    .company-actions {
        max-width: 66%;
        justify-content: flex-end;
        margin-left: auto;
    }

    .company-actions form {
        display: inline-flex;
    }

    .btn-action {
        padding: 5px 9px;
        font-size: 11px;
    }

    /* Empty state */
    .empty-mobile-row {
        display: block !important;
        padding: 0 !important;
    }

    .empty-mobile-row td {
        display: block !important;
        padding: 0 !important;
    }

    .empty-mobile-row td::before {
        display: none !important;
    }

    .empty-state {
        padding: 38px 15px;
    }

    .empty-state i {
        font-size: 30px;
    }
}

/* =========================================================
   Small Phones
   ========================================================= */

@media (max-width: 575.98px) {

    .company-list-page {
        padding-left: 5px;
        padding-right: 5px;
    }

    /* Stack stat cards into one column */
    .company-list-page .stat-column {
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

    .dash-panel .panel-header {
        padding: 12px;
    }

    .data-table tbody tr {
        padding: 12px;
    }

    .data-table tbody td {
        gap: 8px;
        font-size: 12px;
    }

    .data-table tbody td::before {
        flex-basis: 38%;
        max-width: 38%;
    }

    .data-table tbody td > * {
        max-width: 62%;
    }

    .company-name-cell {
        max-width: 62%;
    }

    .company-address {
        max-width: 62%;
    }

    .company-actions {
        max-width: 62%;
        gap: 4px;
    }

    .btn-action {
        padding: 5px 8px;
        font-size: 10.5px;
    }

    .btn-action i {
        font-size: 10px;
    }

    .empty-state {
        padding: 32px 12px;
    }
}
</style>

@endpush

@section('content')

<div class="container-fluid py-3 company-list-page">

@include('admin.layouts.sessionmessage')

@php
    $companyList = $companies ?? [];
    $companyCount = count($companyList);
@endphp

{{-- =====================================================
     ROW 1 — Quick Stat Cards
====================================================== --}}
<div class="row mb-1">

    <div class="col-xl-4 col-md-4 col-6 stat-column">

        <a href="#" class="stat-card card-indigo">

            <i class="fas fa-building bg-icon"></i>

            <div class="stat-label">
                Total Companies
            </div>

            <div class="stat-number">
                {{ $companyCount }}
            </div>

            <div class="stat-sub">
                Registered organisations
            </div>

        </a>

    </div>

    <div class="col-xl-4 col-md-4 col-6 stat-column">

        <a href="#" class="stat-card card-emerald">

            <i class="fas fa-check-circle bg-icon"></i>

            <div class="stat-label">
                Active Companies
            </div>

            <div class="stat-number">
                {{ $companyCount }}
            </div>

            <div class="stat-sub">
                Currently active
            </div>

        </a>

    </div>

    <div class="col-xl-4 col-md-4 col-12 stat-column">

        <a
            href="{{ route('company.create') }}"
            class="stat-card card-slate"
        >

            <i class="fas fa-plus-circle bg-icon"></i>

            <div class="stat-label">
                Add New
            </div>

            <div class="stat-number">
                +
            </div>

            <div class="stat-sub">
                Register a company
            </div>

        </a>

    </div>

</div>

{{-- =====================================================
     ROW 2 — Company Table
====================================================== --}}
<div class="row">

    <div class="col-12">

        <div class="card dash-panel">

            {{-- Panel Header --}}
            <div class="panel-header">

                <div class="header-left">

                    <span
                        class="ph-icon"
                        style="background:linear-gradient(135deg,#4338CA,#6366F1)"
                    >
                        <i class="fas fa-building"></i>
                    </span>

                    <h3>
                        Company List
                    </h3>

                </div>

                <a
                    href="{{ route('company.create') }}"
                    class="btn-add-company"
                >
                    <i class="fas fa-plus"></i>
                    Add Company
                </a>

            </div>

            {{-- Table --}}
            <div class="card-body p-0">

                <div class="company-table-wrap">

                    <table class="data-table">

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    <i class="fas fa-building me-1"></i>
                                    Company Name
                                </th>

                                <th>
                                    <i class="fas fa-tag me-1"></i>
                                    Company Code
                                </th>

                                <th>
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    Address
                                </th>

                                <th>
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    Established
                                </th>

                                <th>
                                    <i class="fas fa-cogs me-1"></i>
                                    Actions
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($companyList as $index => $company)

                                @php

                                    $name = $company['name'] ?? 'N/A';

                                    $initials = collect(
                                        preg_split('/\s+/', trim($name))
                                    )
                                    ->filter()
                                    ->map(
                                        fn($w) => strtoupper(
                                            substr($w, 0, 1)
                                        )
                                    )
                                    ->take(2)
                                    ->implode('');

                                @endphp

                                <tr>

                                    {{-- # --}}
                                    <td data-label="#">

                                        <span class="row-index">
                                            {{ $index + 1 }}
                                        </span>

                                    </td>

                                    {{-- Company Name --}}
                                    <td data-label="Company Name">

                                        <div class="company-name-cell">

                                            <span class="company-avatar">
                                                {{ $initials ?: '?' }}
                                            </span>

                                            <span class="company-name-text">
                                                {{ $name }}
                                            </span>

                                        </div>

                                    </td>

                                    {{-- Company Code --}}
                                    <td data-label="Company Code">

                                        <span class="code-badge">
                                            {{ $company['code'] ?? 'N/A' }}
                                        </span>

                                    </td>

                                    {{-- Address --}}
                                    <td data-label="Address">

                                        <span class="company-address">
                                            {{ $company['address'] ?? 'N/A' }}
                                        </span>

                                    </td>

                                    {{-- Established --}}
                                    <td data-label="Established">

                                        {{ $company['established'] ?? 'N/A' }}

                                    </td>

                                    {{-- Actions --}}
                                    <td data-label="Actions">

                                        <div class="company-actions">

                                            {{-- View --}}
                                            <a
                                                href="#"
                                                class="btn-action btn-view"
                                                title="View Company"
                                            >
                                                <i class="fas fa-eye"></i>
                                                <span>View</span>
                                            </a>

                                            {{-- Edit --}}
                                            <a
                                                href="{{ route('edit.company', $company['id']) }}"
                                                class="btn-action btn-edit"
                                                title="Edit Company"
                                            >
                                                <i class="fas fa-pen"></i>
                                                <span>Edit</span>
                                            </a>

                                            {{-- Delete --}}
                                            <form
                                                action="{{ route('delete.company', $company['id']) }}"
                                                method="POST"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn-action btn-delete"
                                                    title="Delete Company"
                                                    onclick="return confirm('Are you sure you want to delete this company?')"
                                                >
                                                    <i class="fas fa-trash"></i>
                                                    <span>Delete</span>
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr class="empty-mobile-row">

                                    <td colspan="6">

                                        <div class="empty-state">

                                            <i class="fas fa-building"></i>

                                            <p>
                                                No companies found.
                                                Start by adding your first company.
                                            </p>

                                            <a
                                                href="{{ route('company.create') }}"
                                                class="btn-add-company"
                                            >
                                                <i class="fas fa-plus"></i>
                                                Add Company
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
