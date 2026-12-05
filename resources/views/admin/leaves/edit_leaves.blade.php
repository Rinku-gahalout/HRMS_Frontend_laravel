@extends('admin.layouts.app')

@section('title', 'Edit Leave Balances')

@section('page-title', 'Leave Management')

@push('styles')

<style>
    /* =============================================
       Edit Leave Balances
       Desktop styles preserved + mobile responsive
       ============================================= */

    .content-wrapper {
        background: #F1F5F9 !important;
    }

    /* ── Back Button ── */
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

    /* ── Dashboard Panel ── */
    .dash-panel {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, .06);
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
        background: linear-gradient(135deg, #B45309, #F59E0B);
    }

    .ph-icon-blue {
        background: linear-gradient(135deg, #1D4ED8, #3B82F6) !important;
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
        line-height: 1.4;
    }

    .dash-panel .panel-footer {
        background: #FAFBFC;
        border-top: 1px solid #EEF2F7;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    /* ── Leave Type Badge ── */
    .leave-type-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background: #EEF2FF;
        color: #4338CA;
        white-space: nowrap;
    }

    .leave-type-badge.badge-carry {
        background: #FEF3C7;
        color: #92400E;
    }

    /* ── Carryforward Callout ── */
    .carry-callout {
        margin: 0 20px 20px;
        padding: 14px 16px;
        border-radius: 10px;
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .carry-callout i {
        color: #B45309;
        font-size: 16px;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .carry-callout .cc-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #92400E;
        margin-bottom: 2px;
    }

    .carry-callout .cc-text {
        font-size: 12px;
        color: #92400E;
        opacity: .9;
        line-height: 1.5;
    }

    .carry-callout .cc-text b {
        font-weight: 700;
    }

    /* ── Summary Strip ── */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
        padding: 20px;
        padding-bottom: 4px;
    }

    .summary-card {
        border: 1.5px solid #EEF2F7;
        border-radius: 10px;
        padding: 12px 14px;
        background: #FAFBFC;
        min-width: 0;
    }

    .summary-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
        min-width: 0;
    }

    .summary-nums {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        font-size: 11.5px;
    }

    .summary-nums span {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .summary-nums .snum {
        font-size: 14px;
        font-weight: 800;
    }

    .summary-nums .slabel {
        color: #94A3B8;
        font-size: 9.5px;
        text-transform: uppercase;
        letter-spacing: .06em;
        font-weight: 700;
    }

    .snum-total {
        color: #1E40AF;
    }

    .snum-used {
        color: #BE123C;
    }

    .snum-remaining {
        color: #059669;
    }

    /* ── Data Table ── */
    .data-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        font-size: 13px;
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
        padding: 10px 16px;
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

    .data-table tbody tr.month-empty td {
        color: #B4BEC9;
    }

    /* ── Month ── */
    .month-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .month-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #CBD5E1;
        flex-shrink: 0;
    }

    .month-dot.has-usage {
        background: #4338CA;
    }

    /* ── Days Badge ── */
    .days-used-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        background: #EEF2FF;
        color: #4338CA;
        white-space: nowrap;
    }

    .no-leave-text {
        font-size: 11.5px;
        color: #B4BEC9;
        font-style: italic;
    }

    /* ── Attendance Deductions ── */
    .badge-attendance {
        background: #FEF2F2;
        color: #B91C1C;
        margin-left: 4px;
    }

    .att-detail-list {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin-top: 6px;
    }

    .att-chip {
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 5px;
        background: #F1F5F9;
        color: #64748B;
        cursor: default;
        white-space: nowrap;
    }

    .att-chip-deducted {
        background: #FEE2E2;
        color: #B91C1C;
        font-weight: 700;
    }

    .att-chip-via-leave {
        background: #EEF2FF;
        color: #4338CA;
        font-style: italic;
    }

    .carry-eligible-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 99px;
        background: #ECFDF5;
        color: #047857;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ── Balance Cards ── */
    .balance-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 16px;
        padding: 20px;
    }

    .balance-card {
        border: 1.5px solid #EEF2F7;
        border-radius: 12px;
        padding: 16px 18px;
        background: #FAFBFC;
        transition: border-color .15s, box-shadow .15s;
        min-width: 0;
    }

    .balance-card:hover {
        border-color: #E2E8F0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
    }

    .balance-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }

    .balance-card-pct {
        font-size: 11px;
        font-weight: 700;
        color: #94A3B8;
        white-space: nowrap;
    }

    /* ── Progress Bar ── */
    .balance-bar-wrap {
        background: #E8EEF5;
        border-radius: 99px;
        height: 7px;
        overflow: hidden;
        margin-bottom: 14px;
    }

    .balance-bar {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, #4338CA, #6366F1);
        transition: width .3s ease;
    }

    /* ── Balance Fields ── */
    .balance-fields {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .balance-field {
        min-width: 0;
    }

    .balance-field label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #94A3B8;
        margin-bottom: 4px;
    }

    /* ── Number Input ── */
    .balance-input {
        width: 100%;
        border: 1.5px solid #E2E8F0;
        border-radius: 9px;
        padding: 7px 10px;
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
        background: #fff;
        transition: border-color .2s, box-shadow .2s;
        outline: none;
        -moz-appearance: textfield;
        box-sizing: border-box;
    }

    .balance-input::-webkit-outer-spin-button,
    .balance-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .balance-input:hover {
        border-color: #A5B4FC;
    }

    .balance-input:focus {
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
    }

    .balance-input.input-total {
        color: #1E40AF;
    }

    .balance-input.input-used {
        color: #BE123C;
    }

    .balance-input.input-remaining {
        color: #059669;
        background: #F0FDF4;
    }

    .balance-input.input-remaining:focus {
        background: #fff;
    }

    .remaining-hint {
        font-size: 10px;
        color: #94A3B8;
        margin-top: 4px;
        line-height: 1.4;
    }

    /* ── Save Button ── */
    .btn-save {
        background: linear-gradient(135deg, #4338CA, #6366F1);
        color: #fff;
        border-radius: 10px;
        padding: 9px 22px;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        text-decoration: none;
        transition: opacity .15s, transform .15s;
        cursor: pointer;
    }

    .btn-save:hover {
        opacity: .9;
        color: #fff;
        transform: translateY(-1px);
    }

    /* ── Empty State ── */
    .empty-state {
        text-align: center;
        padding: 46px 20px;
        color: #94A3B8;
    }

    .empty-state i {
        font-size: 32px;
        margin-bottom: 10px;
        display: block;
        color: #CBD5E1;
    }

    .empty-state p {
        font-size: 13px;
        margin: 0;
    }

    /* =========================================================
       MOBILE RESPONSIVE
       Desktop styles above remain unchanged
       ========================================================= */

    @media (max-width: 767.98px) {

        .edit-leave-page {
            padding: 10px 8px 14px !important;
        }

        /* Back button */
        .edit-leave-page .btn-back {
            width: 100%;
            justify-content: center;
            margin-bottom: 12px;
            padding: 10px 13px;
            font-size: 12px;
        }

        /* Panels */
        .edit-leave-page .dash-panel {
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .edit-leave-page .panel-header {
            padding: 13px 14px !important;
            align-items: flex-start !important;
        }

        .edit-leave-page .panel-header .ph-left {
            width: 100%;
            gap: 9px;
        }

        .edit-leave-page .panel-header .ph-icon {
            width: 31px;
            height: 31px;
            min-width: 31px;
            border-radius: 8px;
            font-size: 12px;
        }

        .edit-leave-page .panel-header h3 {
            font-size: 13px;
            line-height: 1.3;
        }

        .edit-leave-page .panel-header .ph-sub {
            font-size: 10.5px;
            line-height: 1.4;
            margin-top: 2px;
        }

        /* Carryforward */
        .edit-leave-page .carry-callout {
            margin: 12px 12px 14px;
            padding: 12px;
            gap: 9px;
        }

        .edit-leave-page .carry-callout i {
            font-size: 14px;
        }

        .edit-leave-page .carry-callout .cc-title {
            font-size: 11.5px;
        }

        .edit-leave-page .carry-callout .cc-text {
            font-size: 10.5px;
            line-height: 1.55;
        }

        /* Summary */
        .edit-leave-page .summary-grid {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            padding: 12px;
            padding-bottom: 4px;
        }

        .edit-leave-page .summary-card {
            padding: 10px;
            border-radius: 9px;
        }

        .edit-leave-page .leave-type-badge {
            font-size: 10px;
            padding: 3px 7px;
        }

        .edit-leave-page .summary-nums {
            gap: 4px;
        }

        .edit-leave-page .summary-nums .snum {
            font-size: 13px;
        }

        .edit-leave-page .summary-nums .slabel {
            font-size: 8px;
        }

        /* =====================================================
           MONTHLY TABLE -> MOBILE CARDS
           Prevents horizontal scrolling and keeps all data
           readable on small screens.
           ===================================================== */

        .edit-leave-page .monthly-table-wrap {
            overflow-x: visible;
            padding: 0 10px 10px;
        }

        .edit-leave-page .monthly-table {
            display: block;
            width: 100%;
        }

        .edit-leave-page .monthly-table thead {
            display: none;
        }

        .edit-leave-page .monthly-table tbody {
            display: block;
            width: 100%;
        }

        .edit-leave-page .monthly-table tbody tr {
            display: block;
            width: 100%;
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 11px;
            padding: 6px 12px;
            margin-bottom: 9px;
            box-shadow: 0 2px 9px rgba(15, 23, 42, .045);
        }

        .edit-leave-page .monthly-table tbody tr:hover td {
            background: transparent;
        }

        .edit-leave-page .monthly-table tbody td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            padding: 8px 0;
            border-bottom: 1px solid #F1F5F9;
            text-align: right;
            white-space: normal;
            vertical-align: top;
            color: #334155;
            box-sizing: border-box;
        }

        .edit-leave-page .monthly-table tbody td:last-child {
            border-bottom: none;
        }

        .edit-leave-page .monthly-table tbody td::before {
            content: attr(data-label);
            flex: 0 0 38%;
            text-align: left;
            font-size: 9px;
            line-height: 1.4;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .055em;
            color: #94A3B8;
        }

        .edit-leave-page .monthly-table tbody td > * {
            max-width: 62%;
            min-width: 0;
        }

        .edit-leave-page .monthly-table tbody td > span,
        .edit-leave-page .monthly-table tbody td > div {
            overflow-wrap: anywhere;
        }

        .edit-leave-page .month-pill {
            justify-content: flex-end;
            font-size: 11.5px;
        }

        .edit-leave-page .days-used-badge,
        .edit-leave-page .carry-eligible-pill {
            font-size: 10px;
            padding: 3px 7px;
        }

        .edit-leave-page .att-detail-list {
            justify-content: flex-end;
            max-width: 62%;
        }

        .edit-leave-page .att-chip {
            font-size: 9px;
            padding: 2px 5px;
        }

        .edit-leave-page .no-leave-text {
            font-size: 10.5px;
        }

        /* Empty month row */
        .edit-leave-page .monthly-table tbody tr.month-empty td {
            color: #64748B;
        }

        /* Balance Cards */
        .edit-leave-page .balance-cards {
            grid-template-columns: 1fr;
            gap: 10px;
            padding: 12px;
        }

        .edit-leave-page .balance-card {
            padding: 13px;
            border-radius: 10px;
        }

        .edit-leave-page .balance-card-head {
            margin-bottom: 10px;
        }

        .edit-leave-page .balance-card-pct {
            font-size: 10px;
        }

        .edit-leave-page .balance-bar-wrap {
            height: 6px;
            margin-bottom: 12px;
        }

        .edit-leave-page .balance-fields {
            grid-template-columns: repeat(3, 1fr);
            gap: 7px;
        }

        .edit-leave-page .balance-field label {
            font-size: 8.5px;
            margin-bottom: 4px;
        }

        .edit-leave-page .balance-input {
            padding: 7px 6px;
            font-size: 12px;
            border-radius: 8px;
        }

        .edit-leave-page .remaining-hint {
            font-size: 9px;
        }

        /* Footer buttons */
        .edit-leave-page .panel-footer {
            padding: 12px !important;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .edit-leave-page .panel-footer .btn-back,
        .edit-leave-page .panel-footer .btn-save {
            width: 100%;
            margin: 0 !important;
            justify-content: center;
            min-height: 40px;
        }

        .edit-leave-page .empty-state {
            padding: 36px 14px;
        }
    }

    /* Very small phones */
    @media (max-width: 380px) {

        .edit-leave-page {
            padding-left: 6px !important;
            padding-right: 6px !important;
        }

        .edit-leave-page .summary-grid {
            padding-left: 9px;
            padding-right: 9px;
        }

        .edit-leave-page .summary-card {
            padding: 9px 8px;
        }

        .edit-leave-page .summary-nums .snum {
            font-size: 12px;
        }

        .edit-leave-page .balance-fields {
            gap: 5px;
        }

        .edit-leave-page .balance-input {
            padding-left: 5px;
            padding-right: 5px;
            font-size: 11.5px;
        }

        .edit-leave-page .monthly-table-wrap {
            padding-left: 7px;
            padding-right: 7px;
        }

        .edit-leave-page .monthly-table tbody tr {
            padding-left: 10px;
            padding-right: 10px;
        }

        .edit-leave-page .monthly-table tbody td::before {
            flex-basis: 36%;
            font-size: 8.5px;
        }

        .edit-leave-page .monthly-table tbody td > * {
            max-width: 64%;
        }
    }
</style>

@endpush

@section('content')

<div class="container-fluid py-3 edit-leave-page">

@include('admin.layouts.sessionmessage')

@php
    $leave      = $data['leave_request'] ?? [];
    $balances   = $data['balances'] ?? [];
    $history    = $data['history'] ?? [];
    $attendance = $data['attendance'] ?? [];

    /*
     * Year for monthly breakdown.
     * Prefer the year returned by the attendance query,
     * otherwise use the leave request start date.
     */
    $year = $data['attendance_year']
        ?? (!empty($leave['start_date'])
            ? \Carbon\Carbon::parse($leave['start_date'])->year
            : now()->year);

    /*
     * Leave type ID => leave type name.
     */
    $leaveTypeMap = collect($balances)
        ->pluck('leave_type_name', 'leave_type_id');

    /*
     * Monthly usage buckets.
     */
    $monthlyUsage = [];

    foreach (range(1, 12) as $m) {
        $monthlyUsage[$m] = [
            'leave_days'          => 0,
            'attendance_deducted' => 0,
            'entries'             => [],
            'attendance_entries'  => [],
        ];
    }

    /*
     * Dates already covered by a formal single-day leave request.
     * Prevents double deduction from attendance.
     */
    $leaveCoveredDates = [];

    /*
     * Fold in previous leave history.
     */
    foreach ($history as $h) {

        if (empty($h['start_date'])) {
            continue;
        }

        $d = \Carbon\Carbon::parse($h['start_date']);

        if ($d->year !== $year) {
            continue;
        }

        $m = $d->month;

        $monthlyUsage[$m]['leave_days'] +=
            (float) ($h['leave_duration_days'] ?? 0);

        $monthlyUsage[$m]['entries'][] = [
            'type'   => $leaveTypeMap[$h['leave_type_id'] ?? null] ?? 'N/A',
            'status' => $h['status'] ?? null,
        ];

        if (
            !empty($h['end_date']) &&
            $h['start_date'] === $h['end_date']
        ) {
            $leaveCoveredDates[$d->format('Y-m-d')] = true;
        }
    }

    /*
     * Fold in current leave request.
     */
    if (!empty($leave['start_date'])) {

        $d = \Carbon\Carbon::parse($leave['start_date']);

        if ($d->year === $year) {

            $m = $d->month;

            $monthlyUsage[$m]['leave_days'] +=
                (float) ($leave['leave_duration_days'] ?? 0);

            $monthlyUsage[$m]['entries'][] = [
                'type'   => $leave['leave_type_name'] ?? 'N/A',
                'status' => $leave['status'] ?? null,
            ];

            if (
                !empty($leave['end_date']) &&
                $leave['start_date'] === $leave['end_date']
            ) {
                $leaveCoveredDates[$d->format('Y-m-d')] = true;
            }
        }
    }

    /*
     * Fold in attendance-driven deductions.
     */
    foreach ($attendance as $a) {

        if (empty($a['date'])) {
            continue;
        }

        $d = \Carbon\Carbon::parse($a['date']);

        if ($d->year !== $year) {
            continue;
        }

        $m       = $d->month;
        $dateKey = $d->format('Y-m-d');
        $status  = $a['status'] ?? null;
        $deducted = (bool) ($a['leave_deducted'] ?? false);
        $amount   = (float) ($a['leave_deducted_amount'] ?? 0);

        $alreadyCoveredByLeave =
            isset($leaveCoveredDates[$dateKey]);

        if (
            $deducted &&
            $amount > 0 &&
            !$alreadyCoveredByLeave
        ) {
            $monthlyUsage[$m]['attendance_deducted'] += $amount;
        }

        if (
            in_array(
                $status,
                [
                    'ABSENT',
                    '1ST_HALF_DAY',
                    '2ND_HALF_DAY',
                    'SHORT_LEAVE',
                ],
                true
            )
        ) {
            $monthlyUsage[$m]['attendance_entries'][] = [
                'date'      => $d->format('d M'),
                'status'    => $status,
                'deducted'  => $deducted && !$alreadyCoveredByLeave,
                'amount'    => $amount,
                'via_leave' => $alreadyCoveredByLeave,
            ];
        }
    }

    /*
     * Carryforward balances.
     */
    $carryforwardBalances = collect($balances)->filter(
        fn ($b) =>
            strtoupper($b['leave_type_name'] ?? '') === 'CARRYFORWARD'
    );

    /*
     * Months with no leave and no attendance deduction
     * are eligible for carryforward.
     */
    $carryEligibleMonths = collect($monthlyUsage)
        ->filter(
            fn ($info) =>
                $info['leave_days'] <= 0 &&
                $info['attendance_deducted'] <= 0
        )
        ->keys()
        ->map(
            fn ($m) =>
                \Carbon\Carbon::createFromDate(
                    $year,
                    $m,
                    1
                )->format('F')
        );
@endphp

{{-- Back Button --}}
<a href="{{ route('view.leave.details', ['id' => $leave['id'] ?? 0]) }}"
   class="btn-back">
    <i class="fas fa-arrow-left"></i>
    <span>Back to Leave Details</span>
</a>

{{-- =========================================================
     LEAVE USAGE CLARIFICATION
     ========================================================= --}}
<div class="dash-panel">

    <div class="panel-header">

        <div class="ph-left">

            <span class="ph-icon ph-icon-blue">
                <i class="fas fa-calendar-check"></i>
            </span>

            <div>
                <h3>
                    Leave Usage Clarification — {{ $year }}
                </h3>

                <div class="ph-sub">
                    Month-by-month leave + attendance breakdown,
                    for reference while editing
                </div>
            </div>

        </div>

    </div>

    {{-- Carryforward Callout --}}
    @if ($carryforwardBalances->isNotEmpty())

        @foreach ($carryforwardBalances as $cf)

            @php
                $cfRemaining = (float) ($cf['remaining'] ?? 0);
            @endphp

            <div class="carry-callout">

                <i class="fas fa-triangle-exclamation"></i>

                <div>

                    <div class="cc-title">
                        Carryforward balance
                    </div>

                    <div class="cc-text">

                        This employee has

                        <b>
                            {{ rtrim(rtrim(number_format($cfRemaining, 2), '0'), '.') ?: '0' }}
                            carryforward day(s)
                        </b>

                        remaining out of

                        {{ rtrim(rtrim(number_format((float) ($cf['total'] ?? 0), 2), '0'), '.') ?: '0' }}
                        total.

                        Carryforward days are usually the first
                        to expire — confirm before adjusting
                        other balances.

                        @if ($carryEligibleMonths->isNotEmpty())

                            <br><br>

                            <b>
                                {{ $carryEligibleMonths->count() }} month(s)
                            </b>

                            had no leave taken and no attendance
                            deduction this year
                            ({{ $carryEligibleMonths->implode(', ') }}).

                            These are the months feeding the
                            carryforward pool.

                        @endif

                    </div>

                </div>

            </div>

        @endforeach

    @endif

    {{-- Per-Type Summary --}}
    @if (!empty($balances))

        <div class="summary-grid">

            @foreach ($balances as $balance)

                @php
                    $isCarry =
                        strtoupper(
                            $balance['leave_type_name'] ?? ''
                        ) === 'CARRYFORWARD';
                @endphp

                <div class="summary-card">

                    <div class="summary-card-top">

                        <span class="leave-type-badge {{ $isCarry ? 'badge-carry' : '' }}">
                            {{ ucfirst($balance['leave_type_name'] ?? 'N/A') }}
                        </span>

                    </div>

                    <div class="summary-nums">

                        <span>
                            <span class="snum snum-total">
                                {{ rtrim(rtrim(number_format((float) ($balance['total'] ?? 0), 2), '0'), '.') ?: '0' }}
                            </span>

                            <span class="slabel">Total</span>
                        </span>

                        <span>
                            <span class="snum snum-used">
                                {{ rtrim(rtrim(number_format((float) ($balance['used'] ?? 0), 2), '0'), '.') ?: '0' }}
                            </span>

                            <span class="slabel">Used</span>
                        </span>

                        <span>
                            <span class="snum snum-remaining">
                                {{ rtrim(rtrim(number_format((float) ($balance['remaining'] ?? 0), 2), '0'), '.') ?: '0' }}
                            </span>

                            <span class="slabel">Left</span>
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

    {{-- Monthly Breakdown --}}
    <div class="p-0" style="margin-top: 8px;">

        <div class="table-responsive monthly-table-wrap">

            <table class="data-table monthly-table">

                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Leave Type(s)</th>
                        <th>Leave Days</th>
                        <th>Attendance Deducted</th>
                        <th>Total Days Off</th>
                        <th>Status</th>
                        <th>Carryforward</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($monthlyUsage as $m => $info)

                        @php

                            $monthName =
                                \Carbon\Carbon::createFromDate(
                                    $year,
                                    $m,
                                    1
                                )->format('F');

                            $totalOff =
                                $info['leave_days'] +
                                $info['attendance_deducted'];

                            $hasUsage = $totalOff > 0;

                            $types = collect($info['entries'])
                                ->pluck('type')
                                ->unique()
                                ->filter()
                                ->implode(', ');

                            $statuses = collect($info['entries'])
                                ->pluck('status')
                                ->unique()
                                ->filter();

                        @endphp

                        <tr class="{{ $hasUsage ? '' : 'month-empty' }}">

                            {{-- Month --}}
                            <td data-label="Month">

                                <span class="month-pill">

                                    <span class="month-dot {{ $hasUsage ? 'has-usage' : '' }}"></span>

                                    {{ $monthName }}

                                </span>

                            </td>

                            {{-- Leave Types --}}
                            <td data-label="Leave Type(s)">
                                <span>
                                    {{ $types ?: '—' }}
                                </span>
                            </td>

                            {{-- Leave Days --}}
                            <td data-label="Leave Days">

                                @if ($info['leave_days'] > 0)

                                    <span class="days-used-badge">

                                        {{ rtrim(rtrim(number_format($info['leave_days'], 2), '0'), '.') ?: '0' }}

                                    </span>

                                @else

                                    <span class="no-leave-text">
                                        —
                                    </span>

                                @endif

                            </td>

                            {{-- Attendance Deducted --}}
                            <td data-label="Attendance Deducted">

                                @if ($info['attendance_deducted'] > 0)

                                    <div style="display:flex; flex-direction:column; align-items:flex-end; max-width:100%;">

                                        <span class="days-used-badge badge-attendance">

                                            {{ rtrim(rtrim(number_format($info['attendance_deducted'], 2), '0'), '.') ?: '0' }}

                                        </span>

                                        @if (!empty($info['attendance_entries']))

                                            <div class="att-detail-list">

                                                @foreach ($info['attendance_entries'] as $ae)

                                                    @php

                                                        $tooltip =
                                                            $ae['date'] .
                                                            ' — ' .
                                                            ucwords(
                                                                strtolower(
                                                                    str_replace(
                                                                        '_',
                                                                        ' ',
                                                                        $ae['status']
                                                                    )
                                                                )
                                                            );

                                                        if ($ae['deducted']) {

                                                            $tooltip .=
                                                                ' (−' .
                                                                $ae['amount'] .
                                                                ' day)';

                                                        } elseif ($ae['via_leave']) {

                                                            $tooltip .=
                                                                ' (already counted via leave request)';
                                                        }

                                                    @endphp

                                                    <span
                                                        class="att-chip {{ $ae['deducted'] ? 'att-chip-deducted' : '' }} {{ $ae['via_leave'] ? 'att-chip-via-leave' : '' }}"
                                                        title="{{ $tooltip }}"
                                                    >
                                                        {{ $ae['date'] }}
                                                    </span>

                                                @endforeach

                                            </div>

                                        @endif

                                    </div>

                                @else

                                    <span class="no-leave-text">
                                        —
                                    </span>

                                @endif

                            </td>

                            {{-- Total Days Off --}}
                            <td data-label="Total Days Off">

                                @if ($hasUsage)

                                    <span class="days-used-badge">

                                        {{ rtrim(rtrim(number_format($totalOff, 2), '0'), '.') ?: '0' }}

                                        {{ $totalOff == 1 ? 'Day' : 'Days' }}

                                    </span>

                                @else

                                    <span class="no-leave-text">
                                        0
                                    </span>

                                @endif

                            </td>

                            {{-- Status --}}
                            <td data-label="Status">

                                @if ($hasUsage)

                                    <span>
                                        {{ $statuses->map(
                                            fn ($s) => ucfirst(strtolower($s))
                                        )->implode(', ') ?: '—' }}
                                    </span>

                                @else

                                    <span class="no-leave-text">
                                        No leave taken
                                    </span>

                                @endif

                            </td>

                            {{-- Carryforward --}}
                            <td data-label="Carryforward">

                                @if (!$hasUsage)

                                    <span class="carry-eligible-pill">
                                        Eligible
                                    </span>

                                @else

                                    <span class="no-leave-text">
                                        —
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- =========================================================
     EDITABLE BALANCE FORM
     ========================================================= --}}
<form
    action="{{ route('update.leaves', ['id' => $leave['id'] ?? 0]) }}"
    method="POST"
    id="balanceForm"
>

    @csrf
    @method('PUT')

    <div class="dash-panel">

        {{-- Panel Header --}}
        <div class="panel-header">

            <div class="ph-left">

                <span class="ph-icon">
                    <i class="fas fa-sliders-h"></i>
                </span>

                <div>

                    <h3>
                        Edit Leave Balances
                    </h3>

                    <div class="ph-sub">
                        Adjust quota, usage, and remaining days
                        per leave type
                    </div>

                </div>

            </div>

        </div>

        {{-- Balance Cards --}}
        @if (!empty($balances))

            <div class="balance-cards">

                @foreach ($balances as $index => $balance)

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

                        $isCarry =
                            strtoupper(
                                $balance['leave_type_name'] ?? ''
                            ) === 'CARRYFORWARD';

                    @endphp

                    <div class="balance-card">

                        <input
                            type="hidden"
                            name="balances[{{ $index }}][leave_type_id]"
                            value="{{ $balance['leave_type_id'] }}"
                        >

                        <div class="balance-card-head">

                            <span class="leave-type-badge {{ $isCarry ? 'badge-carry' : '' }}">
                                {{ ucfirst($balance['leave_type_name'] ?? 'N/A') }}
                            </span>

                            <span
                                class="balance-card-pct"
                                data-pct-label
                            >
                                {{ $usedPct }}% used
                            </span>

                        </div>

                        <div class="balance-bar-wrap">

                            <div
                                class="balance-bar"
                                data-bar
                                style="width: {{ min($usedPct, 100) }}%;"
                            ></div>

                        </div>

                        <div
                            class="balance-fields"
                            data-balance-row
                        >

                            {{-- Total --}}
                            <div class="balance-field">

                                <label for="total_{{ $index }}">
                                    Total
                                </label>

                                <input
                                    type="number"
                                    id="total_{{ $index }}"
                                    step="0.25"
                                    min="0"
                                    name="balances[{{ $index }}][total]"
                                    value="{{ rtrim(rtrim(number_format($total, 2), '0'), '.') ?: '0' }}"
                                    class="balance-input input-total"
                                    data-role="total"
                                    required
                                >

                            </div>

                            {{-- Used --}}
                            <div class="balance-field">

                                <label for="used_{{ $index }}">
                                    Used
                                </label>

                                <input
                                    type="number"
                                    id="used_{{ $index }}"
                                    step="0.25"
                                    min="0"
                                    name="balances[{{ $index }}][used]"
                                    value="{{ rtrim(rtrim(number_format($used, 2), '0'), '.') ?: '0' }}"
                                    class="balance-input input-used"
                                    data-role="used"
                                    required
                                >

                            </div>

                            {{-- Remaining --}}
                            <div class="balance-field">

                                <label for="remaining_{{ $index }}">
                                    Remaining
                                </label>

                                <input
                                    type="number"
                                    id="remaining_{{ $index }}"
                                    step="0.25"
                                    min="0"
                                    name="balances[{{ $index }}][remaining]"
                                    value="{{ rtrim(rtrim(number_format($remaining, 2), '0'), '.') ?: '0' }}"
                                    class="balance-input input-remaining"
                                    data-role="remaining"
                                    required
                                >

                            </div>

                        </div>

                        <div class="remaining-hint">
                            Remaining auto-fills as Total − Used —
                            you can still override it.
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-state">

                <i class="fas fa-inbox"></i>

                <p>
                    No balance data available to edit.
                </p>

            </div>

        @endif

        {{-- Panel Footer --}}
        <div class="panel-footer">

            <a
                href="{{ route('view.leave.details', ['id' => $leave['id'] ?? 0]) }}"
                class="btn-back"
                style="margin-bottom:0;"
            >
                <i class="fas fa-times"></i>
                Cancel
            </a>

            <button
                type="submit"
                class="btn-save"
            >
                <i class="fas fa-save"></i>
                Update Balances
            </button>

        </div>

    </div>

</form>

</div>

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('[data-balance-row]').forEach(function (row) {

            const card = row.closest('.balance-card');

            if (!card) {
                return;
            }

            const totalEl = row.querySelector('[data-role="total"]');
            const usedEl = row.querySelector('[data-role="used"]');
            const remainEl = row.querySelector('[data-role="remaining"]');

            const barEl = card.querySelector('[data-bar]');
            const pctLabel = card.querySelector('[data-pct-label]');

            if (!totalEl || !usedEl || !remainEl || !barEl || !pctLabel) {
                return;
            }

            function formatNumber(value) {

                if (Number.isInteger(value)) {
                    return value;
                }

                return value
                    .toFixed(2)
                    .replace(/\.?0+$/, '');
            }

            function recalc() {

                const total =
                    parseFloat(totalEl.value) || 0;

                const used =
                    parseFloat(usedEl.value) || 0;

                /*
                 * Remaining = Total - Used.
                 * Never allow it to go below zero.
                 */
                const remaining =
                    Math.max(total - used, 0);

                remainEl.value =
                    formatNumber(remaining);

                /*
                 * Progress percentage.
                 */
                const pct =
                    total > 0
                        ? Math.round((used / total) * 100)
                        : 0;

                const clampedPct =
                    Math.min(Math.max(pct, 0), 100);

                barEl.style.width =
                    clampedPct + '%';

                pctLabel.textContent =
                    pct + '% used';
            }

            totalEl.addEventListener('input', recalc);
            usedEl.addEventListener('input', recalc);

        });

    });
</script>

@endpush

@endsection
