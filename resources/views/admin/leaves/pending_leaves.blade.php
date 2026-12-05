@extends('admin.layouts.app')

@section('title', 'Pending Leaves')
@section('page-title', 'Leave Management')

@push('styles')

<style>
/* =============================================
   Pending Leaves Page – Responsive Styles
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
.pending-leaves-page {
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

.card-amber {
    background: linear-gradient(135deg, #B45309 0%, #F59E0B 100%);
}

.card-indigo {
    background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
}

.card-teal {
    background: linear-gradient(135deg, #0F766E 0%, #14B8A6 100%);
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
    background: linear-gradient(135deg, #B45309, #F59E0B);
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
.panel-controls {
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

/* ── Approved Leaves Link Button ── */
.btn-approved {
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

.btn-approved:hover {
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

/* ── Employee / Company ── */
.employee-name {
    display: inline-block;
    max-width: 100%;
    font-weight: 600;
    color: #0F172A;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.company-name {
    display: inline-block;
    max-width: 100%;
    font-size: 12px;
    color: #64748B;
    overflow-wrap: anywhere;
    word-break: break-word;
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
    display: inline-block;
    max-width: 100%;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ── Reason ── */
.leave-reason {
    display: inline-block;
    max-width: 150px;
    font-size: 12px;
    color: #64748B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    vertical-align: middle;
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
    padding: 0;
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

.action-approve {
    background: #059669;
}

.action-reject {
    background: #E11D48;
}

/* ── Actions Wrapper ── */
.leave-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    flex-wrap: wrap;
}

/* ── Empty State ── */
.empty-row {
    width: 100%;
}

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

/* ── Reject Modal ── */
.modal-content {
    border: none;
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0,0,0,.15);
    overflow: hidden;
    max-width: 100%;
}

.modal-header {
    background: #FFF1F2;
    border-bottom: 1px solid #FFE4E6;
    padding: 16px 20px;
}

.modal-header .modal-title {
    font-size: 15px;
    font-weight: 700;
    color: #9F1239;
    display: flex;
    align-items: center;
    gap: 8px;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 14px 20px;
    background: #FAFBFC;
    border-top: 1px solid #F1F5F9;
    gap: 8px;
    flex-wrap: wrap;
}

.modal-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: #64748B;
    margin-bottom: 6px;
    display: block;
}

.modal-textarea {
    width: 100%;
    max-width: 100%;
    border: 1.5px solid #E2E8F0;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    color: #0F172A;
    background: #F8FAFC;
    resize: vertical;
    min-height: 100px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    font-family: inherit;
    box-sizing: border-box;
}

.modal-textarea:focus {
    border-color: #E11D48;
    box-shadow: 0 0 0 3px rgba(225,29,72,.1);
    background: #fff;
}

.btn-modal-cancel {
    background: #F1F5F9;
    color: #475569;
    border-radius: 9px;
    padding: 8px 16px;
    font-weight: 600;
    font-size: 13px;
    border: 1.5px solid #E2E8F0;
    cursor: pointer;
    transition: background .15s;
}

.btn-modal-cancel:hover {
    background: #E2E8F0;
}

.btn-modal-reject {
    background: #E11D48;
    color: #fff;
    border-radius: 9px;
    padding: 8px 18px;
    font-weight: 700;
    font-size: 13px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: opacity .15s, transform .15s;
}

.btn-modal-reject:hover {
    opacity: .88;
    transform: translateY(-1px);
}
/* ── Approve Modal ── */
.modal-header.approve-header {
    background: #ECFDF5;
    border-bottom: 1px solid #D1FAE5;
}

.modal-header.approve-header .modal-title {
    color: #065F46;
}

.btn-modal-approve {
    background: #059669;
    color: #fff;
    border-radius: 9px;
    padding: 8px 18px;
    font-weight: 700;
    font-size: 13px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: opacity .15s, transform .15s;
}

.btn-modal-approve:hover {
    opacity: .88;
    transform: translateY(-1px);
}
/* =============================================
   Tablet
   ============================================= */
@media (max-width: 991.98px) {

    .pending-leaves-page {
        padding-left: 8px;
        padding-right: 8px;
    }

    .pending-leaves-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    .pending-leaves-page .col-xl-3,
    .pending-leaves-page .col-md-6,
    .pending-leaves-page .col-6,
    .pending-leaves-page .col-12 {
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

    .pending-leaves-page {
        padding-left: 6px;
        padding-right: 6px;
    }

    /* ── Stats ── */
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

    /* ── Panel ── */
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

    /* ── Controls ── */
    .panel-controls {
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

    .search-form .btn-approved {
        flex: 0 0 auto;
    }

    .panel-controls > .btn-approved {
        width: 100%;
        flex: 1 1 100%;
    }

    /* ── Table Cards ── */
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

    /* ── Mobile Values ── */
    .employee-name,
    .company-name,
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

    /* ── Actions ── */
    .data-table tbody tr:not(.empty-row) td:last-child {
        align-items: center;
    }

    .data-table tbody tr:not(.empty-row) td:last-child::before {
        align-self: center;
    }

    .leave-actions {
        max-width: 66%;
        margin-left: auto;
        justify-content: flex-end;
        gap: 4px;
    }

    .leave-actions form {
        display: inline-flex;
        margin: 0;
    }

    .action-btn {
        margin-right: 0;
    }

    /* ── Empty State ── */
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

    /* ── Footer ── */
    .panel-footer {
        justify-content: center;
        text-align: center;
        padding: 9px 12px;
    }

    .panel-footer .footer-note {
        font-size: 10.5px;
    }

    /* ── Modal ── */
    .modal-dialog {
        margin: 10px;
    }

    .modal-header {
        padding: 14px 15px;
    }

    .modal-body {
        padding: 15px;
    }

    .modal-footer {
        padding: 12px 15px;
    }
}

/* =============================================
   Small Phones
   ============================================= */
@media (max-width: 575.98px) {

    .pending-leaves-page {
        padding-left: 4px;
        padding-right: 4px;
    }

    /* ── Stack Stat Cards ── */
    .pending-leaves-page .stat-column {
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

    /* ── Header ── */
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

    /* ── Search ── */
    .search-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto auto;
        width: 100%;
    }

    .search-form .search-input {
        width: 100%;
        min-width: 0 !important;
    }

    .search-form .btn-approved {
        min-width: 40px;
        padding: 7px 10px !important;
    }

    /* ── Table Cards ── */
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

    .employee-name,
    .company-name,
    .leave-type-badge,
    .leave-duration,
    .leave-reason,
    .s-pill {
        max-width: 62%;
    }

    .leave-actions {
        max-width: 62%;
        gap: 4px;
    }

    .action-btn {
        width: 29px;
        height: 29px;
        font-size: 11px;
    }

    /* ── Modal ── */
    .modal-dialog {
        margin: 8px;
    }

    .modal-header .modal-title {
        font-size: 13.5px;
    }

    .modal-footer {
        justify-content: stretch;
    }

    .btn-modal-cancel,
    .btn-modal-reject {
        flex: 1 1 0;
        justify-content: center;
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

<div class="container-fluid py-3 pending-leaves-page">

@include('admin.layouts.sessionmessage')

{{-- ══════════════════════════════════════════════════
     Stat Cards
══════════════════════════════════════════════════ --}}
<div class="row mb-1">

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <div class="stat-card card-amber">
            <i class="fas fa-clock bg-icon"></i>

            <div class="stat-label">
                Total Pending
            </div>

            <div class="stat-number">
                {{ $totalPending }}
            </div>

            <div class="stat-sub">
                Awaiting review
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <div class="stat-card card-indigo">
            <i class="fas fa-list bg-icon"></i>

            <div class="stat-label">
                Records Shown
            </div>

            <div class="stat-number">
                {{ count($leaves) }}
            </div>

            <div class="stat-sub">
                Pending this view
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <div class="stat-card card-teal">
            <i class="fas fa-check-circle bg-icon"></i>

            <div class="stat-label">
                Quick Actions
            </div>

            <div
                class="stat-number"
                style="font-size:18px; padding-top:4px;"
            >
                Approve / Reject
            </div>

            <div class="stat-sub">
                Act directly from the table
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <a
            href="{{ route('all.employee.leaves') }}"
            class="stat-card card-rose"
            style="cursor:pointer;"
        >
            <i class="fas fa-calendar-check bg-icon"></i>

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
     Pending Leaves Panel
══════════════════════════════════════════════════ --}}
<div class="dash-panel">

    {{-- Panel Header --}}
    <div class="panel-header">

        <div class="ph-left">

            <span class="ph-icon">
                <i class="fas fa-hourglass-half"></i>
            </span>

            <div>
                <h3>Pending Leaves</h3>

                <div class="ph-sub">
                    {{ $totalPending }}
                    leave request{{ $totalPending != 1 ? 's' : '' }}
                    awaiting your decision
                </div>
            </div>

        </div>

        {{-- Controls --}}
        <div class="panel-controls">

            {{-- Search --}}
            <form
                method="GET"
                action="{{ route('pending.leaves') }}"
                class="search-form"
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
                    class="btn-approved"
                    style="padding:7px 12px;"
                    title="Search"
                >
                    <i class="fas fa-search"></i>
                </button>

                @if(!empty($search))

                    <a
                        href="{{ route('pending.leaves') }}"
                        class="btn-approved"
                        style="background:#E11D48; padding:7px 12px;"
                        title="Clear search"
                    >
                        <i class="fas fa-times"></i>
                    </a>

                @endif

            </form>

            {{-- Approved Leaves --}}
            <a
                href="{{ route('approved.leaves') }}"
                class="btn-approved"
            >
                <i class="fas fa-calendar-check"></i>
                <span>Approved Leaves</span>
            </a>

        </div>

    </div>

    {{-- Table --}}
    <div class="p-0">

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
                        <th>Actions</th>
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
                                $leave['status'] ?? 'pending'
                            );

                            $leaveTypeName =
                                $leave['leave_type_name']
                                ?? ($leave['leave_type'] ?? '-');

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

                            <td
                                data-label="#"
                                style="color:#94A3B8; font-weight:600;"
                            >
                                {{ $index + 1 }}
                            </td>

                            <td data-label="Employee">

                                <span class="employee-name">
                                    {{ $leave['employee_name'] ?? 'N/A' }}
                                </span>

                            </td>

                            <td data-label="Company">

                                <span class="company-name">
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

                            <td data-label="Actions">

                                <div class="leave-actions">

                                    {{-- View --}}
                                    <a
                                        href="{{ route('view.leave.details', ['id' => $leave['id'] ?? 0]) }}"
                                        class="action-btn action-view"
                                        title="View Details"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Approve --}}
                                    {{-- Approve --}}
<button
    type="button"
    class="action-btn action-approve"
    title="Approve"
    data-bs-toggle="modal"
    data-bs-target="#approveModal"
    data-leave-id="{{ $leave['id'] ?? 0 }}"
    data-employee="{{ $leave['employee_name'] ?? 'this employee' }}"
>
    <i class="fas fa-check"></i>
</button>

                                    {{-- Reject --}}
                                    <button
                                        type="button"
                                        class="action-btn action-reject"
                                        title="Reject"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectModal"
                                        data-leave-id="{{ $leave['id'] ?? 0 }}"
                                    >
                                        <i class="fas fa-times"></i>
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr class="empty-row">

                            <td colspan="11">

                                <div class="empty-state">

                                    <i class="fas fa-check-double"></i>

                                    <p>
                                        No pending leaves — all caught up!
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
            {{ count($leaves) }}
            pending leave{{ count($leaves) != 1 ? 's' : '' }}
            listed
        </span>

    </div>

</div>

</div>

{{-- ══════════════ Approve Modal ══════════════ --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">

        <form id="approveForm" action="{{ route('leave.status') }}" method="POST">
            @csrf

            <input type="hidden" name="leave_id" id="approve_leave_id">
            <input type="hidden" name="status" value="approved">

            <div class="modal-content">

                <div class="modal-header approve-header">
                    <h5 class="modal-title" id="approveModalLabel">
                        <i class="fas fa-check-circle"></i>
                        Approve Leave
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p style="margin:0; font-size:14px; color:#334155;">
                        Are you sure you want to approve the leave request of
                        <strong id="approve_employee_name">this employee</strong>?
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        No
                    </button>
                    <button type="submit" class="btn-modal-approve">
                        <i class="fas fa-check-circle"></i>
                        Yes, Approve
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

{{-- ══════════════════════════════════════════════════
Reject Modal
══════════════════════════════════════════════════ --}}

<div
    class="modal fade"
    id="rejectModal"
    tabindex="-1"
    aria-labelledby="rejectModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">

    <form
        id="rejectForm"
        action="{{ route('leave.status') }}"
        method="POST"
    >
        @csrf

        <input
            type="hidden"
            name="leave_id"
            id="modal_leave_id"
        >

        <input
            type="hidden"
            name="status"
            value="rejected"
        >

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="rejectModalLabel"
                >
                    <i class="fas fa-times-circle"></i>
                    Reject Leave
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            <div class="modal-body">

                <label
                    class="modal-label"
                    for="reject_reason"
                >
                    Reason for Rejection
                </label>

                <textarea
                    class="modal-textarea"
                    id="reject_reason"
                    name="reason"
                    placeholder="Provide a clear reason so the employee understands the decision…"
                    required
                ></textarea>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-modal-cancel"
                    data-bs-dismiss="modal"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="btn-modal-reject"
                >
                    <i class="fas fa-times-circle"></i>
                    Reject Leave
                </button>

            </div>

        </div>

    </form>

</div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Reject modal ──
    var rejectModal = document.getElementById('rejectModal');
    if (rejectModal) {
        rejectModal.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) return;

            document.getElementById('modal_leave_id').value =
                trigger.getAttribute('data-leave-id') || '';
            document.getElementById('reject_reason').value = '';
        });
    }

    // ── Approve modal ──
    var approveModal = document.getElementById('approveModal');
    if (approveModal) {
        approveModal.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) return;

            document.getElementById('approve_leave_id').value =
                trigger.getAttribute('data-leave-id') || '';
            document.getElementById('approve_employee_name').textContent =
                trigger.getAttribute('data-employee') || 'this employee';
        });

        // Prevent double submit
        document.getElementById('approveForm').addEventListener('submit', function () {
            var btn = this.querySelector('.btn-modal-approve');
            btn.disabled = true;
            btn.style.opacity = '.7';
        });
    }

});
</script>
@endpush

@endsection
