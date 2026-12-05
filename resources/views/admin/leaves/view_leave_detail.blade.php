@extends('admin.layouts.app')

@section('title', 'Leave Details')

@section('page-title', 'Leave Management')

@push('styles')

<style>
/* =========================================================
   Leave Details Page
   Responsive desktop + mobile layout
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

/* =========================================================
   Page Wrapper
   ========================================================= */

.leave-details-page {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

/* =========================================================
   Back Button
   ========================================================= */

.btn-back {
    background: #F1F5F9;
    color: #475569;
    border-radius: 10px;
    padding: 8px 16px;
    font-weight: 600;
    font-size: 12.5px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border: 1.5px solid #E2E8F0;
    text-decoration: none;
    transition: background .15s, border-color .15s, transform .15s;
    margin-bottom: 20px;
}

.btn-back:hover {
    background: #E2E8F0;
    border-color: #CBD5E1;
    color: #334155;
    text-decoration: none;
    transform: translateY(-1px);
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

.dash-panel .panel-header .ph-left {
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

.ph-icon-indigo {
    background: linear-gradient(135deg, #4338CA, #6366F1);
}

.ph-icon-teal {
    background: linear-gradient(135deg, #0F766E, #14B8A6);
}

.ph-icon-amber {
    background: linear-gradient(135deg, #B45309, #F59E0B);
}

.ph-icon-slate {
    background: linear-gradient(135deg, #334155, #64748B);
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
}

.dash-panel .panel-body {
    padding: 20px;
}

/* =========================================================
   Info Grid
   ========================================================= */

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 14px 24px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.info-label {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: #94A3B8;
}

.info-value {
    font-size: 13.5px;
    font-weight: 600;
    color: #0F172A;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.info-value.muted {
    color: #64748B;
    font-weight: 500;
}

/* =========================================================
   Employee Avatar Header
   ========================================================= */

.emp-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
    background: #F8FAFC;
    border-bottom: 1px solid #EEF2F7;
    min-width: 0;
}

.emp-avatar-lg {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #4338CA, #6366F1);
    color: #fff;
    font-size: 18px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.emp-header-name {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.2;
    overflow-wrap: anywhere;
}

.emp-header-meta {
    font-size: 12px;
    color: #94A3B8;
    margin-top: 2px;
    overflow-wrap: anywhere;
}

/* =========================================================
   Status Pills
   ========================================================= */

.s-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 99px;
    font-size: 12px;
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

/* =========================================================
   Leave Type Badge
   ========================================================= */

.leave-type-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    background: #EEF2FF;
    color: #4338CA;
    max-width: 100%;
    overflow-wrap: anywhere;
}

/* =========================================================
   Duration Badge
   ========================================================= */

.duration-badge {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    background: #F0FDF4;
    color: #15803D;
}

.duration-badge .duration-sub {
    font-weight: 600;
    opacity: .75;
    margin-left: 4px;
}

/* =========================================================
   Data Table
   ========================================================= */

.history-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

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

/* Reason */
.history-reason {
    font-size: 12px;
    color: #64748B;
    display: block;
    max-width: 220px;
    white-space: normal;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* =========================================================
   Balance Progress
   ========================================================= */

.balance-bar-wrap {
    background: #F1F5F9;
    border-radius: 99px;
    height: 6px;
    overflow: hidden;
    min-width: 80px;
    margin-top: 4px;
}

.balance-bar {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, #4338CA, #6366F1);
    transition: width .4s ease;
}

.balance-nums {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    flex-wrap: wrap;
}

.balance-used {
    color: #E11D48;
}

.balance-remain {
    color: #059669;
}

.balance-total {
    color: #94A3B8;
}

/* =========================================================
   Edit Button
   ========================================================= */

.btn-edit {
    background: #F59E0B;
    color: #fff;
    border-radius: 9px;
    padding: 7px 14px;
    font-weight: 700;
    font-size: 12.5px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: none;
    text-decoration: none;
    transition: background .15s, transform .15s;
    white-space: nowrap;
}

.btn-edit:hover {
    background: #D97706;
    color: #fff;
    text-decoration: none;
    transform: translateY(-1px);
}

/* =========================================================
   Empty State
   ========================================================= */

.empty-state {
    text-align: center;
    padding: 36px 20px;
    color: #94A3B8;
}

.empty-state i {
    font-size: 30px;
    margin-bottom: 8px;
    display: block;
    color: #CBD5E1;
}

.empty-state p {
    font-size: 13px;
    margin: 0;
}

/* =========================================================
   Mobile
   ========================================================= */

@media (max-width: 991.98px) {
    .leave-details-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    .leave-details-page .col-lg-8,
    .leave-details-page .col-lg-4 {
        padding-left: 0;
        padding-right: 0;
    }

    .info-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* Tablet / Mobile History Table */
@media (max-width: 767.98px) {

    .leave-details-page {
        padding-left: 10px;
        padding-right: 10px;
    }

    .btn-back {
        margin-bottom: 14px;
    }

    .dash-panel {
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .dash-panel .panel-header {
        padding: 13px 15px;
    }

    .dash-panel .panel-body {
        padding: 15px;
    }

    .emp-header {
        padding: 14px 15px;
        gap: 12px;
    }

    .emp-avatar-lg {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        font-size: 16px;
    }

    .emp-header-name {
        font-size: 15px;
    }

    .emp-header-meta {
        font-size: 11px;
    }

    .info-grid {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    /*
     * History table becomes stacked cards.
     * This completely removes the need for horizontal scrolling.
     */
    .history-table-wrap {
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

    .data-table tbody tr {
        display: block;
        width: 100%;
        background: #fff;
        border-bottom: 1px solid #E2E8F0;
        padding: 13px 15px;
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

    .history-reason {
        max-width: 66%;
        text-align: right;
        white-space: normal;
        overflow: visible;
        text-overflow: initial;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .data-table .leave-type-badge {
        text-align: right;
    }

    .data-table .s-pill {
        margin-left: auto;
    }

    .data-table .duration-text {
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* Balance panel */
    .balance-bar-wrap {
        min-width: 0;
    }

    .balance-nums {
        font-size: 11px;
        gap: 5px;
    }
}

/* Small phones */
@media (max-width: 575.98px) {

    .container-fluid.leave-details-page {
        padding-left: 8px;
        padding-right: 8px;
    }

    .dash-panel .panel-header {
        padding: 12px;
    }

    .dash-panel .panel-body {
        padding: 13px 12px;
    }

    .emp-header {
        padding: 13px 12px;
    }

    .dash-panel .panel-header .ph-left {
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
    }

    .btn-edit {
        padding: 6px 10px;
        font-size: 11.5px;
    }

    .emp-header-name {
        font-size: 14px;
    }

    .emp-header-meta {
        font-size: 10.5px;
        line-height: 1.4;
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

    .history-reason {
        max-width: 62%;
    }

    .duration-badge,
    .leave-type-badge {
        font-size: 11px;
    }

    .s-pill {
        font-size: 11px;
        padding: 4px 9px;
    }

    .balance-nums {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 4px 7px;
    }

    .balance-nums > span:last-child {
        grid-column: 2;
        grid-row: 1;
    }
}
</style>

@endpush

@section('content')

<div class="container-fluid py-3 leave-details-page">

@include('admin.layouts.sessionmessage')

{{-- Back Button --}}
<a href="{{ url()->previous() }}" class="btn-back">
    <i class="fas fa-arrow-left"></i>
    Back
</a>

@php
    $emp = $data['employee'] ?? [];
    $leave = $data['leave_request'] ?? [];

    $status = strtolower($leave['status'] ?? '');

    $pillClass = match($status) {
        'approved' => 's-approved',
        'pending' => 's-pending',
        'rejected' => 's-rejected',
        default => 's-default',
    };

    /*
     * Duration comes directly from the API.
     * Do not calculate it from start/end dates because partial-day
     * leave types such as QUARTER_DAY / HALF_DAY can be incorrect.
     */
    $durationDaysRaw = $leave['leave_duration_days'] ?? 0;

    $durationDays = rtrim(
        rtrim(number_format((float) $durationDaysRaw, 2), '0'),
        '.'
    );

    $durationDays = $durationDays === '' ? '0' : $durationDays;

    $durationType = $leave['leave_duration_type'] ?? null;

    $durationLabel = $durationType
        ? ucwords(strtolower(str_replace('_', ' ', $durationType)))
        : null;

    /*
     * History rows only contain leave_type_id.
     * Build an ID => leave type name map from balances.
     */
    $leaveTypeMap = collect($data['balances'] ?? [])
        ->pluck('leave_type_name', 'leave_type_id');

    $empName = trim($emp['name'] ?? 'N/A');

    $initials = collect(explode(' ', $empName))
        ->filter()
        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
        ->take(2)
        ->join('');
@endphp

<div class="row">

    {{-- =====================================================
         LEFT COLUMN — Employee Info + Leave Request + History
    ====================================================== --}}
    <div class="col-lg-8">

        {{-- Employee Information --}}
        <div class="dash-panel">

            {{-- Employee Header --}}
            <div class="emp-header">

                <div class="emp-avatar-lg">
                    {{ $initials ?: '?' }}
                </div>

                <div class="min-w-0">
                    <div class="emp-header-name">
                        {{ $empName }}
                    </div>

                    <div class="emp-header-meta">
                        {{ $emp['designation'] ?? 'N/A' }}

                        @if(!empty($emp['department']))
                            &nbsp;·&nbsp; {{ $emp['department'] }}
                        @endif
                    </div>
                </div>

            </div>

            <div class="panel-header">
                <div class="ph-left">
                    <span class="ph-icon ph-icon-indigo">
                        <i class="fas fa-user"></i>
                    </span>

                    <div>
                        <h3>Employee Information</h3>
                        <div class="ph-sub">
                            Personal &amp; contact details
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-body">

                <div class="info-grid">

                    <div class="info-item">
                        <span class="info-label">Employee ID</span>
                        <span class="info-value">
                            {{ $emp['code'] ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Department</span>
                        <span class="info-value">
                            {{ $emp['department'] ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Designation</span>
                        <span class="info-value">
                            {{ $emp['designation'] ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value muted">
                            {{ $emp['email'] ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Phone</span>
                        <span class="info-value muted">
                            {{ $emp['phone'] ?? 'N/A' }}
                        </span>
                    </div>

                </div>

            </div>
        </div>

        {{-- Leave Request --}}
        <div class="dash-panel">

            <div class="panel-header">

                <div class="ph-left">
                    <span class="ph-icon ph-icon-teal">
                        <i class="fas fa-calendar-alt"></i>
                    </span>

                    <div>
                        <h3>Leave Request</h3>
                        <div class="ph-sub">
                            Details of this leave application
                        </div>
                    </div>
                </div>

                <span class="s-pill {{ $pillClass }}">
                    {{ ucfirst($status ?: 'N/A') }}
                </span>

            </div>

            <div class="panel-body">

                <div class="info-grid">

                    <div class="info-item">
                        <span class="info-label">Leave Type</span>

                        <span class="info-value">
                            <span class="leave-type-badge">
                                {{ ucfirst($leave['leave_type_name'] ?? 'N/A') }}
                            </span>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Start Date</span>

                        <span class="info-value">
                            {{ !empty($leave['start_date'])
                                ? \Carbon\Carbon::parse($leave['start_date'])->format('d M Y')
                                : 'N/A'
                            }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">End Date</span>

                        <span class="info-value">
                            {{ !empty($leave['end_date'])
                                ? \Carbon\Carbon::parse($leave['end_date'])->format('d M Y')
                                : 'N/A'
                            }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Applied On</span>

                        <span class="info-value muted">
                            {{ !empty($leave['requested_at'])
                                ? \Carbon\Carbon::parse($leave['requested_at'])->format('d M Y')
                                : 'N/A'
                            }}
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Duration</span>

                        <span class="info-value">

                            <span class="duration-badge">
                                {{ $durationDays }}
                                {{ $durationDays == 1 ? 'Day' : 'Days' }}

                                @if($durationLabel)
                                    <span class="duration-sub">
                                        ({{ $durationLabel }})
                                    </span>
                                @endif
                            </span>

                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Status</span>

                        <span class="info-value">
                            <span class="s-pill {{ $pillClass }}">
                                {{ ucfirst($status ?: 'N/A') }}
                            </span>
                        </span>
                    </div>

                    <div class="info-item" style="grid-column: 1 / -1;">

                        <span class="info-label">Reason</span>

                        <span class="info-value muted">
                            {{ $leave['reason'] ?? 'N/A' }}
                        </span>

                    </div>

                </div>

            </div>
        </div>

        {{-- Leave History --}}
        @if(!empty($data['history']))

            <div class="dash-panel">

                <div class="panel-header">

                    <div class="ph-left">

                        <span class="ph-icon ph-icon-slate">
                            <i class="fas fa-history"></i>
                        </span>

                        <div>
                            <h3>Leave History</h3>

                            <div class="ph-sub">
                                Past leave applications
                            </div>
                        </div>

                    </div>

                </div>

                <div class="p-0">

                    <div class="history-table-wrap">

                        <table class="data-table">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Leave Type</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Duration</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($data['history'] as $i => $history)

                                    @php

                                        $hst = strtolower(
                                            $history['status'] ?? ''
                                        );

                                        $hPillClass = match($hst) {
                                            'approved' => 's-approved',
                                            'pending' => 's-pending',
                                            'rejected' => 's-rejected',
                                            default => 's-default',
                                        };

                                        /*
                                         * Resolve leave type name using
                                         * leave_type_id.
                                         */
                                        $hTypeName =
                                            $leaveTypeMap[
                                                $history['leave_type_id'] ?? null
                                            ] ?? 'N/A';

                                        $hDurationRaw =
                                            $history['leave_duration_days'] ?? null;

                                        $hDuration = $hDurationRaw !== null
                                            ? rtrim(
                                                rtrim(
                                                    number_format(
                                                        (float) $hDurationRaw,
                                                        2
                                                    ),
                                                    '0'
                                                ),
                                                '.'
                                            )
                                            : null;

                                        $hDuration =
                                            $hDuration === ''
                                                ? '0'
                                                : $hDuration;

                                        $hDurationType =
                                            $history['leave_duration_type']
                                            ?? null;

                                        $hDurationLabel =
                                            $hDurationType
                                                ? ucwords(
                                                    strtolower(
                                                        str_replace(
                                                            '_',
                                                            ' ',
                                                            $hDurationType
                                                        )
                                                    )
                                                )
                                                : null;

                                    @endphp

                                    <tr>

                                        <td data-label="#">
                                            {{ $i + 1 }}
                                        </td>

                                        <td data-label="Leave Type">

                                            <span class="leave-type-badge">
                                                {{ ucfirst($hTypeName) }}
                                            </span>

                                        </td>

                                        <td data-label="Start Date">

                                            {{ !empty($history['start_date'])
                                                ? \Carbon\Carbon::parse(
                                                    $history['start_date']
                                                )->format('d M Y')
                                                : 'N/A'
                                            }}

                                        </td>

                                        <td data-label="End Date">

                                            {{ !empty($history['end_date'])
                                                ? \Carbon\Carbon::parse(
                                                    $history['end_date']
                                                )->format('d M Y')
                                                : 'N/A'
                                            }}

                                        </td>

                                        <td data-label="Duration">

                                            <span class="duration-text">

                                                @if($hDuration !== null)

                                                    {{ $hDuration }}
                                                    {{ $hDuration == 1 ? 'Day' : 'Days' }}

                                                    @if($hDurationLabel)
                                                        <span style="color:#94A3B8; font-size:11px;">
                                                            ({{ $hDurationLabel }})
                                                        </span>
                                                    @endif

                                                @else
                                                    N/A
                                                @endif

                                            </span>

                                        </td>

                                        <td data-label="Reason">

                                            <span
                                                class="history-reason"
                                                title="{{ $history['reason'] ?? '' }}"
                                            >
                                                {{ $history['reason'] ?? 'N/A' }}
                                            </span>

                                        </td>

                                        <td data-label="Status">

                                            <span class="s-pill {{ $hPillClass }}">
                                                {{ ucfirst($hst ?: 'N/A') }}
                                            </span>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        @endif

    </div>

    {{-- =====================================================
         RIGHT COLUMN — Leave Balances
    ====================================================== --}}
    <div class="col-lg-4">

        <div class="dash-panel">

            <div class="panel-header">

                <div class="ph-left">

                    <span class="ph-icon ph-icon-amber">
                        <i class="fas fa-chart-pie"></i>
                    </span>

                    <div>
                        <h3>Leave Balances</h3>

                        <div class="ph-sub">
                            Quota overview
                        </div>
                    </div>

                </div>

                <a
                    href="{{ route('edit.leave', ['id' => $leave['id'] ?? 0]) }}"
                    class="btn-edit"
                    title="Edit Leave Balance"
                >
                    <i class="fas fa-edit"></i>
                    Edit
                </a>

            </div>

            <div class="p-0">

                @if(!empty($data['balances']))

                    @foreach($data['balances'] as $balance)

                        @php

                            $total =
                                (float) ($balance['total'] ?? 0);

                            $used =
                                (float) ($balance['used'] ?? 0);

                            $remaining =
                                (float) ($balance['remaining'] ?? 0);

                            $usedPct =
                                $total > 0
                                    ? round(($used / $total) * 100)
                                    : 0;

                        @endphp

                        <div
                            style="
                                padding:14px 20px;
                                border-bottom:1px solid #F1F5F9;
                            "
                        >

                            <div
                                style="
                                    display:flex;
                                    justify-content:space-between;
                                    align-items:center;
                                    gap:8px;
                                    margin-bottom:8px;
                                "
                            >

                                <span class="leave-type-badge">
                                    {{ ucfirst($balance['leave_type_name'] ?? 'N/A') }}
                                </span>

                                <span
                                    style="
                                        font-size:11px;
                                        color:#94A3B8;
                                        white-space:nowrap;
                                    "
                                >
                                    {{ $usedPct }}% used
                                </span>

                            </div>

                            <div class="balance-bar-wrap">

                                <div
                                    class="balance-bar"
                                    style="width: {{ min($usedPct, 100) }}%;"
                                ></div>

                            </div>

                            <div class="balance-nums mt-2">

                                <span class="balance-used">
                                    <i
                                        class="fas fa-minus-circle"
                                        style="font-size:10px;"
                                    ></i>

                                    {{ rtrim(rtrim(number_format($used, 2), '0'), '.') ?: '0' }}
                                    used
                                </span>

                                <span style="color:#CBD5E1;">
                                    ·
                                </span>

                                <span class="balance-remain">
                                    <i
                                        class="fas fa-plus-circle"
                                        style="font-size:10px;"
                                    ></i>

                                    {{ rtrim(rtrim(number_format($remaining, 2), '0'), '.') ?: '0' }}
                                    left
                                </span>

                                <span
                                    style="
                                        color:#CBD5E1;
                                        margin-left:auto;
                                    "
                                >
                                    /
                                    {{ rtrim(rtrim(number_format($total, 2), '0'), '.') ?: '0' }}
                                </span>

                            </div>

                        </div>

                    @endforeach

                @else

                    <div class="empty-state">

                        <i class="fas fa-inbox"></i>

                        <p>
                            No balance data available
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>
</div>

@endsection
