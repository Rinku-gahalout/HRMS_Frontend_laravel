@php
use Carbon\Carbon;
@endphp

@extends('admin.layouts.app')

@section('title', 'Holidays')
@section('page-title', 'Holidays')

@push('styles')

<style>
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

/* =============================================
   Holidays – HR Dashboard Theme
   ============================================= */

.holidays-page {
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
}

.stat-card .stat-sub {
    font-size: 11px;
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

.dash-panel .panel-footer {
    background: #FAFBFC;
    border-top: 1px solid #EEF2F7;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    font-size: 11.5px;
    color: #94A3B8;
    flex-wrap: wrap;
    gap: 2px;
}

/* ── Table Wrapper ── */
.holiday-table-wrap {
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

/* ── Month Group Header ── */
.month-row td {
    background: #EEF2FF !important;
    padding: 8px 16px !important;
    border-bottom: 1px solid #E0E7FF !important;
    border-top: 1px solid #E0E7FF !important;
}

.month-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    max-width: 100%;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: #4338CA;
}

.month-label i {
    font-size: 12px;
    flex-shrink: 0;
}

.month-count {
    font-weight: 500;
    color: #818CF8;
    font-size: 10px;
    margin-left: 4px;
}

/* ── Row Index ── */
.row-index {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 6px;
    background: #EEF2FF;
    color: #4338CA;
    font-size: 10.5px;
    font-weight: 700;
}

/* ── Holiday Name ── */
.holiday-name {
    display: inline-block;
    max-width: 100%;
    font-weight: 600;
    color: #0F172A;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ── Date Cell ── */
.date-main {
    font-weight: 600;
    color: #1E293B;
    white-space: nowrap;
}

.date-day {
    font-size: 11px;
    color: #94A3B8;
    margin-top: 1px;
}

/* ── Type Badges ── */
.type-badge {
    display: inline-block;
    max-width: 100%;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 600;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.type-public {
    background: #DBEAFE;
    color: #1E40AF;
}

.type-restricted {
    background: #FEF3C7;
    color: #92400E;
}

.type-optional {
    background: #D1FAE5;
    color: #065F46;
}

.type-company_specific {
    background: #F3E8FF;
    color: #6B21A8;
}

.type-default {
    background: #F1F5F9;
    color: #475569;
}

/* ── Status Pills ── */
.s-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.s-active {
    background: #D1FAE5;
    color: #065F46;
}

.s-inactive {
    background: #FFE4E6;
    color: #9F1239;
}

/* ── Description ── */
.holiday-description {
    display: block;
    max-width: 180px;
    color: #64748B;
    overflow-wrap: anywhere;
    word-break: break-word;
    line-height: 1.45;
}

/* ── Applicable To ── */
.holiday-applicable {
    display: block;
    max-width: 150px;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ── Actions ── */
.holiday-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
}

.holiday-actions form {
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

.btn-edit {
    background: #D1FAE5;
    color: #065F46;
}

.btn-edit:hover {
    color: #065F46;
}

.btn-delete {
    background: #FFE4E6;
    color: #9F1239;
}

.btn-delete:hover {
    color: #9F1239;
}

/* ── Add Holiday ── */
.btn-add-holiday {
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
    box-shadow: 0 2px 8px rgba(67,56,202,.3);
    white-space: nowrap;
}

.btn-add-holiday:hover {
    opacity: .9;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(67,56,202,.35);
    color: #fff;
    text-decoration: none;
}

/* ── Empty State ── */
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
    overflow-wrap: anywhere;
}

/* =============================================
   Tablet
   ============================================= */
@media (max-width: 991.98px) {

    .holidays-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    .holidays-page .col-xl-3,
    .holidays-page .col-md-6,
    .holidays-page .col-6,
    .holidays-page .col-12 {
        padding-left: 6px;
        padding-right: 6px;
    }

    .data-table thead th,
    .data-table tbody td {
        padding-left: 12px;
        padding-right: 12px;
    }

    .holiday-description {
        max-width: 150px;
    }

    .holiday-applicable {
        max-width: 130px;
    }
}

/* =============================================
   Mobile
   ============================================= */
@media (max-width: 767.98px) {

    .holidays-page {
        padding-left: 8px;
        padding-right: 8px;
    }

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

    .btn-add-holiday {
        padding: 6px 11px;
        font-size: 11px;
    }

    .holiday-table-wrap {
        overflow-x: hidden !important;
    }

    /* Convert table into mobile cards */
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

    .data-table tbody tr:not(.month-row) {
        display: block;
        width: 100%;
        background: #fff;
        border-bottom: 1px solid #E2E8F0;
        padding: 14px;
        box-sizing: border-box;
    }

    .data-table tbody tr:not(.month-row):last-child {
        border-bottom: none;
    }

    .data-table tbody tr:not(.month-row):hover td {
        background: transparent;
    }

    .data-table tbody tr:not(.month-row) td {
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

    .data-table tbody tr:not(.month-row) td::before {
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

    .data-table tbody tr:not(.month-row) td > * {
        max-width: 66%;
    }

    .data-table tbody tr:not(.month-row) td:first-child {
        padding-top: 0;
    }

    .data-table tbody tr:not(.month-row) td:last-child {
        padding-bottom: 0;
    }

    .holiday-name {
        max-width: 66%;
        text-align: right;
    }

    .date-wrapper {
        max-width: 66%;
        text-align: right;
    }

    .date-main {
        white-space: normal;
        text-align: right;
    }

    .date-day {
        text-align: right;
    }

    .type-badge {
        max-width: 66%;
        text-align: right;
    }

    .holiday-applicable {
        max-width: 66%;
        text-align: right;
    }

    .holiday-description {
        max-width: 66%;
        text-align: right;
    }

    .s-pill {
        max-width: 66%;
    }

    .holiday-actions {
        max-width: 66%;
        margin-left: auto;
        justify-content: flex-end;
    }

    .holiday-actions form {
        display: inline-flex;
    }

    .btn-action {
        padding: 5px 9px;
        font-size: 10.5px;
    }

    /* Month separator */
    .data-table tbody tr.month-row {
        display: block;
        width: 100%;
        padding: 0;
        background: #EEF2FF;
        border-bottom: 1px solid #E0E7FF;
        box-sizing: border-box;
    }

    .data-table tbody tr.month-row td {
        display: block;
        width: 100%;
        padding: 8px 14px !important;
        border: none !important;
        box-sizing: border-box;
    }

    .data-table tbody tr.month-row td::before {
        display: none;
    }

    .month-label {
        font-size: 10px;
        letter-spacing: .08em;
        max-width: 100%;
    }

    .month-count {
        font-size: 9px;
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

    .dash-panel .panel-footer {
        justify-content: center;
        text-align: center;
        padding: 9px 12px;
        font-size: 10.5px;
    }
}

/* =============================================
   Small Phones
   ============================================= */
@media (max-width: 575.98px) {

    .holidays-page {
        padding-left: 5px;
        padding-right: 5px;
    }

    .holidays-page .stat-column {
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

    .dash-panel .panel-header .header-left {
        width: 100%;
    }

    .btn-add-holiday {
        width: 100%;
    }

    .data-table tbody tr:not(.month-row) {
        padding: 12px;
    }

    .data-table tbody tr:not(.month-row) td {
        gap: 8px;
        font-size: 11.5px;
    }

    .data-table tbody tr:not(.month-row) td::before {
        flex-basis: 38%;
        max-width: 38%;
        font-size: 9px;
    }

    .data-table tbody tr:not(.month-row) td > * {
        max-width: 62%;
    }

    .holiday-name,
    .date-wrapper,
    .type-badge,
    .holiday-applicable,
    .holiday-description,
    .s-pill {
        max-width: 62%;
    }

    .holiday-actions {
        max-width: 62%;
        gap: 4px;
    }

    .btn-action {
        padding: 5px 8px;
        font-size: 10px;
    }

    .btn-action i {
        font-size: 9px;
    }

    .month-row td {
        padding: 8px 12px !important;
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

<div class="container-fluid py-3 holidays-page">

@include('admin.layouts.sessionmessage')

@php
    $allHolidays = collect($holidays ?? []);

    $totalHolidays = $allHolidays->count();

    $activeHolidays = $allHolidays
        ->where('is_active', true)
        ->count();

    $publicHolidays = $allHolidays
        ->filter(function ($h) {
            return strtolower($h['holiday_type'] ?? '') === 'public';
        })
        ->count();

    $upcomingHolidays = $allHolidays
        ->filter(function ($h) {
            if (empty($h['date'])) {
                return false;
            }

            return Carbon::parse($h['date'])->isFuture();
        })
        ->count();

    $groupedHolidays = $allHolidays
        ->filter(function ($h) {
            return !empty($h['date']);
        })
        ->sortBy(function ($h) {
            return Carbon::parse($h['date'])->timestamp;
        })
        ->groupBy(function ($h) {
            return Carbon::parse($h['date'])->format('F');
        });
@endphp

{{-- =============================================
     ROW 1 — Stat Cards
     ============================================= --}}
<div class="row mb-1">

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <a href="#" class="stat-card card-indigo">
            <i class="fas fa-calendar-alt bg-icon"></i>

            <div class="stat-label">
                Total Holidays
            </div>

            <div class="stat-number">
                {{ $totalHolidays }}
            </div>

            <div class="stat-sub">
                All registered holidays
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <a href="#" class="stat-card card-teal">
            <i class="fas fa-check-circle bg-icon"></i>

            <div class="stat-label">
                Active
            </div>

            <div class="stat-number">
                {{ $activeHolidays }}
            </div>

            <div class="stat-sub">
                Currently active
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <a href="#" class="stat-card card-amber">
            <i class="fas fa-star bg-icon"></i>

            <div class="stat-label">
                Public Holidays
            </div>

            <div class="stat-number">
                {{ $publicHolidays }}
            </div>

            <div class="stat-sub">
                Gazetted / national
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-md-6 col-6 stat-column">
        <a href="#" class="stat-card card-rose">
            <i class="fas fa-clock bg-icon"></i>

            <div class="stat-label">
                Upcoming
            </div>

            <div class="stat-number">
                {{ $upcomingHolidays }}
            </div>

            <div class="stat-sub">
                From today onwards
            </div>
        </a>
    </div>

</div>

{{-- =============================================
     ROW 2 — Holiday Table
     ============================================= --}}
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
                        <i class="fas fa-calendar-alt"></i>
                    </span>

                    <h3>Holiday List</h3>
                </div>

                <a
                    href="{{ route('holidays.add') }}"
                    class="btn-add-holiday"
                >
                    <i class="fas fa-plus"></i>
                    <span>Add Holiday</span>
                </a>

            </div>

            {{-- Table --}}
            <div class="card-body p-0">

                <div class="holiday-table-wrap">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>#</th>

                                <th>
                                    <i class="fas fa-sun me-1"></i>
                                    Holiday Name
                                </th>

                                <th>
                                    <i class="fas fa-calendar me-1"></i>
                                    Date
                                </th>

                                <th>
                                    <i class="fas fa-tag me-1"></i>
                                    Type
                                </th>

                                <th>
                                    <i class="fas fa-users me-1"></i>
                                    Applicable To
                                </th>

                                <th>
                                    <i class="fas fa-align-left me-1"></i>
                                    Description
                                </th>

                                <th>
                                    <i class="fas fa-circle me-1"></i>
                                    Status
                                </th>

                                <th class="text-center">
                                    <i class="fas fa-cogs me-1"></i>
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($groupedHolidays as $month => $monthHolidays)

                                {{-- Month Separator --}}
                                <tr class="month-row">

                                    <td colspan="8">

                                        <span class="month-label">

                                            <i class="fas fa-calendar-week"></i>

                                            <span>{{ $month }}</span>

                                            <span class="month-count">
                                                ({{ $monthHolidays->count() }}
                                                {{ Str::plural('holiday', $monthHolidays->count()) }})
                                            </span>

                                        </span>

                                    </td>

                                </tr>

                                @foreach ($monthHolidays as $holiday)

                                    @php
                                        $type = strtolower(
                                            $holiday['holiday_type'] ?? 'public'
                                        );

                                        $typeClass = match ($type) {
                                            'public' => 'type-public',
                                            'restricted' => 'type-restricted',
                                            'optional' => 'type-optional',
                                            'company_specific' => 'type-company_specific',
                                            default => 'type-default',
                                        };

                                        $typeLabel = ucwords(
                                            str_replace('_', ' ', $type)
                                        );

                                        $isActive = (bool) (
                                            $holiday['is_active'] ?? false
                                        );

                                        $holidayDate = !empty($holiday['date'])
                                            ? Carbon::parse($holiday['date'])
                                            : null;
                                    @endphp

                                    <tr>

                                        <td data-label="#">
                                            <span class="row-index">
                                                {{ $loop->iteration }}
                                            </span>
                                        </td>

                                        <td data-label="Holiday Name">
                                            <span class="holiday-name">
                                                {{ $holiday['name'] ?? '—' }}
                                            </span>
                                        </td>

                                        <td data-label="Date">

                                            @if ($holidayDate)
                                                <div class="date-wrapper">

                                                    <div class="date-main">
                                                        {{ $holidayDate->format('d M Y') }}
                                                    </div>

                                                    <div class="date-day">
                                                        {{ $holidayDate->format('l') }}
                                                    </div>

                                                </div>
                                            @else
                                                <span>—</span>
                                            @endif

                                        </td>

                                        <td data-label="Type">
                                            <span class="type-badge {{ $typeClass }}">
                                                {{ $typeLabel }}
                                            </span>
                                        </td>

                                        <td data-label="Applicable To">
                                            <span class="holiday-applicable">
                                                {{ $holiday['applicable_to'] ?? '—' }}
                                            </span>
                                        </td>

                                        <td data-label="Description">
                                            <span class="holiday-description">
                                                {{ $holiday['description'] ?? '—' }}
                                            </span>
                                        </td>

                                        <td data-label="Status">
                                            <span class="s-pill {{ $isActive ? 's-active' : 's-inactive' }}">
                                                {{ $isActive ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>

                                        <td data-label="Actions">

                                            <div class="holiday-actions">

                                                <a
                                                    href="{{ route('holidays.edit', $holiday['id']) }}"
                                                    class="btn-action btn-edit"
                                                >
                                                    <i class="fas fa-pen"></i>
                                                    <span>Edit</span>
                                                </a>

                                                <form
                                                    action="{{ route('holidays.delete', $holiday['id']) }}"
                                                    method="POST"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn-action btn-delete"
                                                        onclick="return confirm('Are you sure you want to delete this holiday?')"
                                                    >
                                                        <i class="fas fa-trash"></i>
                                                        <span>Delete</span>
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            @empty

                                <tr class="empty-mobile-row">

                                    <td colspan="8">

                                        <div class="empty-state">

                                            <i class="fas fa-calendar-alt"></i>

                                            <p>
                                                No holidays found.
                                                Start by adding your first holiday.
                                            </p>

                                            <a
                                                href="{{ route('holidays.add') }}"
                                                class="btn-add-holiday"
                                            >
                                                <i class="fas fa-plus"></i>
                                                <span>Add Holiday</span>
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- Panel Footer --}}
            <div class="panel-footer">

                <i
                    class="fas fa-sync-alt me-1"
                    style="font-size:11px;"
                ></i>

                <span>Last updated:</span>

                <strong
                    style="color:#475569; margin-left:4px;"
                >
                    {{ now()->format('d M Y, h:i A') }}
                </strong>

            </div>

        </div>

    </div>
</div>

</div>
@endsection
