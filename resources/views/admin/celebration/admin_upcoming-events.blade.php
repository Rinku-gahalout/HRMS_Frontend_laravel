@extends('admin.layouts.app')

@section('title', 'Upcoming Events')

@push('styles')
<style>
    .content-wrapper {
        background: #F1F5F9 !important;
        min-height: 100vh;
    }

    .upcoming-events-page {
        width: 100%;
        padding: 18px 18px 25px;
    }

    /* =========================
       HEADER
    ========================= */

    .events-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .events-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .events-header-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: linear-gradient(135deg, #4338CA, #6366F1);
        box-shadow: 0 4px 12px rgba(67, 56, 202, .22);
        flex-shrink: 0;
    }

    .events-header-title {
        margin: 0;
        color: #0F172A;
        font-size: 26px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .events-header-subtitle {
        margin: 5px 0 0;
        color: #94A3B8;
        font-size: 16px;
    }

    /* =========================
       STAT CARDS
    ========================= */

    .event-stat {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 108px;
        padding: 20px;
        margin-bottom: 16px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .09);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .event-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 28px rgba(0, 0, 0, .14);
    }

    .event-stat::after {
        content: "";
        position: absolute;
        width: 115px;
        height: 115px;
        right: -35px;
        top: -45px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .event-stat-bg-icon {
        position: absolute;
        right: -10px;
        bottom: -15px;
        font-size: 78px;
        color: #fff;
        opacity: .11;
        pointer-events: none;
    }

    .event-stat-icon {
        position: relative;
        z-index: 2;
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 21px;
        flex-shrink: 0;
    }

    .event-stat-content {
        position: relative;
        z-index: 2;
    }

    .event-stat-label {
        display: block;
        margin-bottom: 4px;
        color: rgba(255,255,255,.82);
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .event-stat-value {
        margin: 0;
        color: #fff;
        font-size: 34px;
        line-height: 1.05;
        font-weight: 800;
    }

    .event-stat-value small {
        color: rgba(255,255,255,.65);
        font-size: 18px;
        font-weight: 500;
    }

    .event-stat-description {
        display: block;
        margin-top: 5px;
        color: rgba(255,255,255,.65);
        font-size: 15px;
    }

    .stat-attendance {
        background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
    }

    .stat-leaves {
        background: linear-gradient(135deg, #B45309 0%, #F59E0B 100%);
    }

    .stat-celebrations {
        background: linear-gradient(135deg, #BE123C 0%, #F43F5E 100%);
    }

    /* =========================
       MAIN GRID
    ========================= */

    .events-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 18px;
        align-items: start;
    }

    /* =========================
       PANEL
    ========================= */

    .events-panel,
    .this-month-panel {
        overflow: hidden;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 2px 16px rgba(0,0,0,.06);
    }

    .events-panel {
        margin-bottom: 20px;
    }

    .events-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 20px;
        border-bottom: 1px solid #EEF2F7;
    }

    .events-panel-title-area {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .events-panel-icon {
        width: 35px;
        height: 35px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: linear-gradient(135deg, #4338CA, #6366F1);
        font-size: 19px;
    }

    .events-panel-title {
        margin: 0;
        color: #0F172A;
        font-size: 19px;
        font-weight: 700;
    }

    .events-panel-subtitle {
        display: block;
        margin-top: 3px;
        color: #94A3B8;
        font-size: 15px;
    }

    /* =========================
       FILTER
    ========================= */

    .events-filter-bar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 13px 20px;
        border-bottom: 1px solid #EEF2F7;
        background: #F8FAFC;
    }

    .events-search {
        position: relative;
        flex: 1 1 220px;
        min-width: 190px;
    }

    .events-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 16px;
    }

    .events-search input {
        width: 100%;
        height: 40px;
        padding: 7px 38px;
        border: 1px solid #E2E8F0;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #334155;
        font-size: 16px;
    }

    .events-search input:focus {
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99,102,241,.10);
    }

    .events-clear {
        position: absolute;
        right: 7px;
        top: 50%;
        width: 25px;
        height: 25px;
        transform: translateY(-50%);
        display: none;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 50%;
        background: transparent;
        color: #94A3B8;
        cursor: pointer;
    }

    .events-clear.show {
        display: flex;
    }

    .events-filter-chips {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .event-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 38px;
        padding: 6px 13px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        background: #fff;
        color: #64748B;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .event-chip:hover {
        border-color: #C7D2FE;
        background: #EEF2FF;
        color: #4338CA;
    }

    .event-chip.active {
        border-color: #4338CA;
        background: #4338CA;
        color: #fff;
    }

    .events-sort {
        position: relative;
    }

    .events-sort-icon {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 15px;
        pointer-events: none;
    }

    .events-sort select {
        height: 40px;
        min-width: 170px;
        padding: 6px 30px;
        border: 1px solid #E2E8F0;
        border-radius: 9px;
        background: #fff;
        color: #475569;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
    }

    /* =========================
       EVENTS
    ========================= */

    .events-list {
        display: flex;
        flex-direction: column;
    }

    .event-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 17px 20px;
        border-bottom: 1px solid #F1F5F9;
    }

    .event-item:hover {
        background: #F8FAFC;
    }

    .event-item.hidden {
        display: none;
    }

    .event-item.current-month {
        background: linear-gradient(
            90deg,
            rgba(99,102,241,.08),
            rgba(255,255,255,0)
        );
        border-left: 3px solid #6366F1;
        padding-left: 17px;
    }

    .event-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #EEF2FF;
        color: #4338CA;
        font-size: 20px;
    }

    .type-birthday .event-icon {
        background: #FCE7F3;
        color: #BE185D;
    }

    .type-holiday .event-icon {
        background: #CCFBF1;
        color: #0F766E;
    }

    .type-anniversary .event-icon {
        background: #FEF3C7;
        color: #B45309;
    }

    .event-details {
        flex: 1;
        min-width: 0;
    }

    .event-top {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .event-title {
        margin: 0;
        color: #0F172A;
        font-size: 18px;
        font-weight: 700;
    }

    .event-badge {
        display: inline-flex;
        padding: 4px 9px;
        border-radius: 99px;
        background: #EEF2FF;
        color: #4338CA;
        font-size: 13px;
        font-weight: 700;
    }

    .type-birthday .event-badge {
        background: #FCE7F3;
        color: #BE185D;
    }

    .type-holiday .event-badge {
        background: #CCFBF1;
        color: #0F766E;
    }

    .type-anniversary .event-badge {
        background: #FEF3C7;
        color: #B45309;
    }

    .employee-name {
        margin-top: 6px;
        color: #334155;
        font-size: 16px;
        font-weight: 600;
    }

    .employee-name i {
        width: 17px;
        margin-right: 3px;
        color: #94A3B8;
    }

    .event-message {
        margin: 6px 0 0;
        color: #64748B;
        font-size: 15px;
        line-height: 1.5;
    }

    .event-date {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 8px;
        padding: 5px 9px;
        border-radius: 6px;
        background: #F8FAFC;
        color: #64748B;
        font-size: 14px;
        font-weight: 600;
    }

    .current-month-label {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 8px;
        margin-left: 5px;
        padding: 5px 9px;
        border-radius: 6px;
        background: #EEF2FF;
        color: #4338CA;
        font-size: 13px;
        font-weight: 700;
    }

    /* =========================
       RIGHT SIDEBAR
    ========================= */

    .this-month-panel {
        position: sticky;
        top: 18px;
    }

    .this-month-header {
        padding: 18px;
        background: linear-gradient(135deg, #4338CA, #6366F1);
        color: #fff;
    }

    .this-month-header-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .this-month-header h3 {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
    }

    .this-month-header p {
        margin: 5px 0 0;
        color: rgba(255,255,255,.72);
        font-size: 15px;
    }

    .this-month-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.15);
        font-size: 18px;
    }

    .this-month-count {
        margin-top: 14px;
        font-size: 34px;
        font-weight: 800;
    }

    .this-month-count-label {
        color: rgba(255,255,255,.70);
        font-size: 14px;
    }

    .month-events-list {
        max-height: 470px;
        overflow-y: auto;
    }

    .month-event {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px;
        border-bottom: 1px solid #F1F5F9;
    }

    .month-event:hover {
        background: #F8FAFC;
    }

    .month-event-date {
        width: 48px;
        min-width: 48px;
        padding: 6px 3px;
        border-radius: 8px;
        text-align: center;
        background: #EEF2FF;
        color: #4338CA;
    }

    .month-event-day {
        display: block;
        font-size: 21px;
        line-height: 1;
        font-weight: 800;
    }

    .month-event-month {
        display: block;
        margin-top: 3px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .month-event-content {
        min-width: 0;
        flex: 1;
    }

    .month-event-title {
        margin: 0;
        color: #0F172A;
        font-size: 16px;
        font-weight: 700;
    }

    .month-event-name {
        margin-top: 4px;
        color: #64748B;
        font-size: 14px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .month-event-type {
        display: inline-block;
        margin-top: 6px;
        padding: 3px 7px;
        border-radius: 99px;
        background: #F1F5F9;
        color: #64748B;
        font-size: 11px;
        font-weight: 700;
    }

    .month-event.birthday .month-event-date {
        background: #FCE7F3;
        color: #BE185D;
    }

    .month-event.holiday .month-event-date {
        background: #CCFBF1;
        color: #0F766E;
    }

    .month-event.anniversary .month-event-date {
        background: #FEF3C7;
        color: #B45309;
    }

    .this-month-empty {
        padding: 35px 18px;
        text-align: center;
    }

    .this-month-empty-icon {
        width: 52px;
        height: 52px;
        margin: 0 auto 10px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F1F5F9;
        color: #94A3B8;
        font-size: 22px;
    }

    .this-month-empty h4 {
        margin: 0 0 6px;
        color: #475569;
        font-size: 17px;
    }

    .this-month-empty p {
        margin: 0;
        color: #94A3B8;
        font-size: 14px;
    }

    .this-month-footer {
        padding: 12px 14px;
        border-top: 1px solid #EEF2F7;
        background: #FAFBFC;
        color: #94A3B8;
        font-size: 13px;
        line-height: 1.5;
    }

    /* =========================
       EMPTY
    ========================= */

    .events-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .events-empty-icon {
        width: 62px;
        height: 62px;
        margin: 0 auto 14px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EEF2FF;
        color: #818CF8;
        font-size: 28px;
    }

    .events-empty h3 {
        margin: 0 0 7px;
        color: #334155;
        font-size: 20px;
    }

    .events-empty p {
        max-width: 420px;
        margin: 0 auto;
        color: #94A3B8;
        font-size: 15px;
        line-height: 1.5;
    }

    .events-panel-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px;
        border-top: 1px solid #EEF2F7;
        background: #FAFBFC;
        color: #94A3B8;
        font-size: 14px;
    }

    .events-panel-footer strong {
        color: #475569;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1199px) {
        .events-main-grid {
            grid-template-columns: minmax(0, 1fr) 280px;
        }
    }

    @media (max-width: 991px) {
        .events-main-grid {
            grid-template-columns: 1fr;
        }

        .this-month-panel {
            position: relative;
            top: auto;
            order: -1;
        }

        .month-events-list {
            max-height: none;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .upcoming-events-page {
            padding: 12px 10px 20px;
        }

        .events-header-title {
            font-size: 22px;
        }

        .events-header-subtitle {
            font-size: 14px;
        }

        .events-main-grid {
            display: block;
        }

        .this-month-panel {
            margin-bottom: 18px;
        }

        .events-filter-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .events-search {
            width: 100%;
            min-width: 100%;
        }

        .events-filter-chips {
            width: 100%;
        }

        .events-sort select {
            width: 100%;
        }

        .event-item {
            padding: 15px;
        }

        .event-title {
            font-size: 17px;
        }

        .employee-name {
            font-size: 15px;
        }

        .event-message {
            font-size: 14px;
        }

        .events-panel-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .month-events-list {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush


@section('content')

<div class="content-wrapper" style="min-height: 973px; margin-left: 0;">

    <div class="upcoming-events-page">

        @php

            /*
            |--------------------------------------------------------------------------
            | EVENTS
            |--------------------------------------------------------------------------
            */

            $events = $celebrations['data'] ?? [];

            $totalEvents = $celebrations['total'] ?? count($events);

            /*
            |--------------------------------------------------------------------------
            | CURRENT MONTH
            |--------------------------------------------------------------------------
            */

            $now = now();

            $currentMonthNumber = $now->month;
            $currentYear = $now->year;

            /*
            |--------------------------------------------------------------------------
            | THIS MONTH EVENTS
            |--------------------------------------------------------------------------
            |
            | Birthday / Anniversary:
            | Only month is compared.
            |
            | Example:
            | 19 Aug 2005 = 19 Aug 2026
            |
            */

            $thisMonthEvents = collect($events)
                ->filter(function ($event) use (
                    $currentMonthNumber,
                    $currentYear
                ) {

                    $eventType = strtoupper(
                        $event['type'] ?? 'EVENT'
                    );

                    $eventDate =
                        $event['date']
                        ?? $event['event_date']
                        ?? $event['start_date']
                        ?? null;

                    if (!$eventDate) {
                        return false;
                    }

                    try {

                        $date = \Carbon\Carbon::parse($eventDate);

                        if (
                            in_array(
                                $eventType,
                                ['BIRTHDAY', 'ANNIVERSARY']
                            )
                        ) {

                            return $date->month == $currentMonthNumber;

                        }

                        return
                            $date->month == $currentMonthNumber
                            &&
                            $date->year == $currentYear;

                    } catch (\Exception $e) {

                        return false;

                    }

                })
                ->sortBy(function ($event) {

                    $eventDate =
                        $event['date']
                        ?? $event['event_date']
                        ?? $event['start_date']
                        ?? null;

                    try {

                        $date = \Carbon\Carbon::parse($eventDate);

                        return
                            ($date->month * 100)
                            + $date->day;

                    } catch (\Exception $e) {

                        return PHP_INT_MAX;

                    }

                })
                ->values();

            $thisMonthCount = $thisMonthEvents->count();

        @endphp


        {{-- ERROR --}}

        @if(session('error'))

            <div class="alert alert-danger">

                <i class="fas fa-exclamation-circle me-1"></i>

                {{ session('error') }}

            </div>

        @endif


        {{-- HEADER --}}

        <div class="events-header">

            <div class="events-header-left">

                <div class="events-header-icon">
                    <i class="fas fa-birthday-cake"></i>
                </div>

                <div>

                    <h1 class="events-header-title">
                        Upcoming Events
                    </h1>

                    <p class="events-header-subtitle">
                        Birthdays, holidays and other celebrations
                    </p>

                </div>

            </div>

        </div>


        {{-- STATISTICS --}}

        <div class="row">

            <div class="col-xl-4 col-md-6">

                <div class="event-stat stat-attendance">

                    <i class="fas fa-user-check event-stat-bg-icon"></i>

                    <div class="event-stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>

                    <div class="event-stat-content">

                        <span class="event-stat-label">
                            Attendance
                        </span>

                        <h3 class="event-stat-value">

                            {{ $presentDays ?? 0 }}

                            <small>
                                / {{ $totalDaysInMonth ?? 0 }}
                            </small>

                        </h3>

                        <span class="event-stat-description">
                            Present days this month
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-xl-4 col-md-6">

                <div class="event-stat stat-leaves">

                    <i class="fas fa-calendar-times event-stat-bg-icon"></i>

                    <div class="event-stat-icon">
                        <i class="fas fa-calendar-times"></i>
                    </div>

                    <div class="event-stat-content">

                        <span class="event-stat-label">
                            Leaves
                        </span>

                        <h3 class="event-stat-value">
                            {{ $currentMonthLeaves ?? 0 }}
                        </h3>

                        <span class="event-stat-description">
                            Approved leave days
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-xl-4 col-md-6">

                <div class="event-stat stat-celebrations">

                    <i class="fas fa-gift event-stat-bg-icon"></i>

                    <div class="event-stat-icon">
                        <i class="fas fa-gift"></i>
                    </div>

                    <div class="event-stat-content">

                        <span class="event-stat-label">
                            Celebrations
                        </span>

                        <h3
                            class="event-stat-value"
                            id="celebrationCount"
                        >
                            {{ $totalEvents }}
                        </h3>

                        <span class="event-stat-description">
                            Upcoming events
                        </span>

                    </div>

                </div>

            </div>

        </div>


        {{-- MAIN GRID --}}

        <div class="events-main-grid">


            {{-- LEFT SIDE --}}

            <div class="events-panel">

                <div class="events-panel-header">

                    <div class="events-panel-title-area">

                        <div class="events-panel-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>

                        <div>

                            <h3 class="events-panel-title">
                                Upcoming Celebrations
                            </h3>

                            <span class="events-panel-subtitle">
                                Events for your organisation
                            </span>

                        </div>

                    </div>

                </div>


                {{-- FILTER BAR --}}

                <div class="events-filter-bar">

                    <div class="events-search">

                        <i class="fas fa-search events-search-icon"></i>

                        <input
                            type="text"
                            id="eventSearch"
                            placeholder="Search by employee name..."
                            autocomplete="off"
                        >

                        <button
                            type="button"
                            id="clearSearch"
                            class="events-clear"
                        >
                            <i class="fas fa-times"></i>
                        </button>

                    </div>


                    <div
                        class="events-filter-chips"
                        id="typeFilters"
                    >

                        <button
                            type="button"
                            class="event-chip active"
                            data-type="all"
                        >
                            <i class="fas fa-layer-group"></i>
                            All
                        </button>

                        <button
                            type="button"
                            class="event-chip"
                            data-type="BIRTHDAY"
                        >
                            <i class="fas fa-birthday-cake"></i>
                            Birthdays
                        </button>

                        <button
                            type="button"
                            class="event-chip"
                            data-type="HOLIDAY"
                        >
                            <i class="fas fa-umbrella-beach"></i>
                            Holidays
                        </button>

                        <button
                            type="button"
                            class="event-chip"
                            data-type="ANNIVERSARY"
                        >
                            <i class="fas fa-award"></i>
                            Anniversaries
                        </button>

                    </div>


                    <div class="events-sort">

                        <i class="fas fa-sort events-sort-icon"></i>

                        <select id="sortEvents">

                            <option value="date_asc">
                                Date: Soonest first
                            </option>

                            <option value="date_desc">
                                Date: Latest first
                            </option>

                            <option value="name_asc">
                                Name: A → Z
                            </option>

                            <option value="name_desc">
                                Name: Z → A
                            </option>

                        </select>

                    </div>

                </div>


                {{-- EVENT LIST --}}

                <div class="events-body">

                    @if(count($events) > 0)

                        <div
                            class="events-list"
                            id="eventsList"
                        >

                            @foreach($events as $event)

                                @php

                                    $type = strtoupper(
                                        $event['type'] ?? 'EVENT'
                                    );

                                    $eventDate =
                                        $event['date']
                                        ?? $event['event_date']
                                        ?? $event['start_date']
                                        ?? null;

                                    $employeeName =
                                        $event['employee']['name']
                                        ?? $event['employee_name']
                                        ?? null;

                                    $message =
                                        trim(
                                            $event['message'] ?? ''
                                        );

                                    $icon = 'fa-calendar-day';

                                    $title = ucfirst(
                                        strtolower($type)
                                    );

                                    $typeClass = 'type-default';

                                    if ($type === 'BIRTHDAY') {

                                        $icon = 'fa-birthday-cake';
                                        $title = 'Birthday';
                                        $typeClass = 'type-birthday';

                                    } elseif ($type === 'HOLIDAY') {

                                        $icon = 'fa-umbrella-beach';
                                        $title = 'Holiday';
                                        $typeClass = 'type-holiday';

                                    } elseif ($type === 'ANNIVERSARY') {

                                        $icon = 'fa-award';
                                        $title = 'Work Anniversary';
                                        $typeClass = 'type-anniversary';

                                    }

                                    $rawTimestamp = 0;
                                    $formattedDate = null;
                                    $formattedDay = null;
                                    $isCurrentMonth = false;

                                    if ($eventDate) {

                                        try {

                                            $parsedDate =
                                                \Carbon\Carbon::parse(
                                                    $eventDate
                                                );

                                            /*
                                            |--------------------------------------------------------------------------
                                            | IMPORTANT
                                            |--------------------------------------------------------------------------
                                            | For birthdays/anniversaries, display the actual
                                            | stored date but match the current month.
                                            */

                                            $formattedDate =
                                                $parsedDate->format(
                                                    'd M Y'
                                                );

                                            $formattedDay =
                                                $parsedDate->format(
                                                    'l'
                                                );

                                            $rawTimestamp =
                                                $parsedDate->timestamp;

                                            if (
                                                in_array(
                                                    $type,
                                                    [
                                                        'BIRTHDAY',
                                                        'ANNIVERSARY'
                                                    ]
                                                )
                                            ) {

                                                $isCurrentMonth =
                                                    $parsedDate->month
                                                    ==
                                                    now()->month;

                                            } else {

                                                $isCurrentMonth =
                                                    $parsedDate->isSameMonth(
                                                        now()
                                                    );

                                            }

                                        } catch (\Exception $e) {

                                            $formattedDate = $eventDate;

                                        }

                                    }

                                @endphp


                                <div
                                    class="
                                        event-item
                                        {{ $typeClass }}
                                        {{ $isCurrentMonth ? 'current-month' : '' }}
                                    "
                                    data-type="{{ $type }}"
                                    data-name="{{ strtolower($employeeName ?? '') }}"
                                    data-date="{{ $rawTimestamp }}"
                                >

                                    <div class="event-icon">

                                        <i class="fas {{ $icon }}"></i>

                                    </div>


                                    <div class="event-details">

                                        <div class="event-top">

                                            <h4 class="event-title">
                                                {{ $title }}
                                            </h4>

                                            <span class="event-badge">
                                                {{ $type }}
                                            </span>

                                        </div>


                                        @if($employeeName)

                                            <div class="employee-name">

                                                <i class="fas fa-user"></i>

                                                {{ $employeeName }}

                                            </div>

                                        @endif


                                        @if($message)

                                            <p class="event-message">
                                                {{ $message }}
                                            </p>

                                        @endif


                                        @if($formattedDate)

                                            <div class="event-date">

                                                <i class="far fa-calendar"></i>

                                                <span>
                                                    {{ $formattedDate }}
                                                </span>

                                                @if($formattedDay)

                                                    <span>
                                                        • {{ $formattedDay }}
                                                    </span>

                                                @endif

                                            </div>


                                            @if($isCurrentMonth)

                                                <span class="current-month-label">

                                                    <i class="fas fa-star"></i>

                                                    This Month

                                                </span>

                                            @endif

                                        @endif

                                    </div>

                                </div>

                            @endforeach

                        </div>


                        <div
                            class="events-empty"
                            id="noResults"
                            style="display:none;"
                        >

                            <div class="events-empty-icon">
                                <i class="fas fa-search"></i>
                            </div>

                            <h3>
                                No Matches Found
                            </h3>

                            <p>
                                Try a different employee name
                                or change the event filter.
                            </p>

                        </div>

                    @else

                        <div class="events-empty">

                            <div class="events-empty-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>

                            <h3>
                                No Upcoming Events
                            </h3>

                            <p>
                                There are currently no upcoming
                                celebrations or holidays available.
                            </p>

                        </div>

                    @endif

                </div>


                <div class="events-panel-footer">

                    <span>

                        Showing

                        <strong id="footerEventCount">
                            {{ count($events) }}
                        </strong>

                        events

                    </span>

                    <span>

                        <i class="fas fa-sync-alt me-1"></i>

                        Last updated:

                        <strong>
                            {{ now()->format('d M Y, h:i A') }}
                        </strong>

                    </span>

                </div>

            </div>


            {{-- RIGHT SIDE - THIS MONTH --}}

            <aside class="this-month-panel">

                <div class="this-month-header">

                    <div class="this-month-header-top">

                        <div>

                            <h3>
                                This Month
                            </h3>

                            <p>
                                {{ now()->format('F Y') }}
                            </p>

                        </div>

                        <div class="this-month-icon">
                            <i class="fas fa-star"></i>
                        </div>

                    </div>


                    <div class="this-month-count">
                        {{ $thisMonthCount }}
                    </div>

                    <div class="this-month-count-label">
                        birthdays, anniversaries & events
                    </div>

                </div>


                @if($thisMonthCount > 0)

                    <div class="month-events-list">

                        @foreach($thisMonthEvents as $event)

                            @php

                                $monthType = strtoupper(
                                    $event['type'] ?? 'EVENT'
                                );

                                $monthDate =
                                    $event['date']
                                    ?? $event['event_date']
                                    ?? $event['start_date']
                                    ?? null;

                                $monthEmployee =
                                    $event['employee']['name']
                                    ?? $event['employee_name']
                                    ?? null;

                                $monthTitle = 'Event';
                                $monthClass = '';

                                if ($monthType === 'BIRTHDAY') {

                                    $monthTitle = 'Birthday';
                                    $monthClass = 'birthday';

                                } elseif ($monthType === 'HOLIDAY') {

                                    $monthTitle = 'Holiday';
                                    $monthClass = 'holiday';

                                } elseif ($monthType === 'ANNIVERSARY') {

                                    $monthTitle = 'Work Anniversary';
                                    $monthClass = 'anniversary';

                                } else {

                                    $monthTitle = ucfirst(
                                        strtolower($monthType)
                                    );

                                }

                                try {

                                    $monthParsedDate =
                                        \Carbon\Carbon::parse(
                                            $monthDate
                                        );

                                } catch (\Exception $e) {

                                    $monthParsedDate = null;

                                }

                            @endphp


                            <div class="month-event {{ $monthClass }}">

                                @if($monthParsedDate)

                                    <div class="month-event-date">

                                        <span class="month-event-day">
                                            {{ $monthParsedDate->format('d') }}
                                        </span>

                                        <span class="month-event-month">
                                            {{ $monthParsedDate->format('M') }}
                                        </span>

                                    </div>

                                @else

                                    <div class="month-event-date">

                                        <i class="fas fa-calendar"></i>

                                    </div>

                                @endif


                                <div class="month-event-content">

                                    <h4 class="month-event-title">
                                        {{ $monthTitle }}
                                    </h4>


                                    @if($monthEmployee)

                                        <div class="month-event-name">

                                            <i class="fas fa-user"></i>

                                            {{ $monthEmployee }}

                                        </div>

                                    @endif


                                    <span class="month-event-type">
                                        {{ $monthType }}
                                    </span>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="this-month-empty">

                        <div class="this-month-empty-icon">
                            <i class="far fa-calendar"></i>
                        </div>

                        <h4>
                            No Celebrations
                        </h4>

                        <p>
                            There are no birthdays,
                            anniversaries or events
                            scheduled for {{ now()->format('F') }}.
                        </p>

                    </div>

                @endif


                <div class="this-month-footer">

                    <i class="fas fa-info-circle me-1"></i>

                    Birthdays and anniversaries are matched
                    by month and day, regardless of their original year.

                </div>

            </aside>

        </div>

    </div>

</div>


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput =
        document.getElementById('eventSearch');

    const clearButton =
        document.getElementById('clearSearch');

    const typeFilters =
        document.getElementById('typeFilters');

    const sortSelect =
        document.getElementById('sortEvents');

    const eventsList =
        document.getElementById('eventsList');

    const noResults =
        document.getElementById('noResults');

    const celebrationCount =
        document.getElementById('celebrationCount');

    const footerEventCount =
        document.getElementById('footerEventCount');


    if (!eventsList) {
        return;
    }


    let activeType = 'all';


    function getEventItems() {

        return Array.from(
            eventsList.querySelectorAll('.event-item')
        );

    }


    function applyFilters() {

        const query =
            searchInput
                ? searchInput.value.trim().toLowerCase()
                : '';

        const items = getEventItems();

        let visibleCount = 0;


        items.forEach(function (item) {

            const itemType =
                item.dataset.type || '';

            const itemName =
                item.dataset.name || '';


            const matchesType =
                activeType === 'all' ||
                itemType === activeType;


            const matchesName =
                query === '' ||
                itemName.includes(query);


            if (
                matchesType &&
                matchesName
            ) {

                item.classList.remove('hidden');

                visibleCount++;

            } else {

                item.classList.add('hidden');

            }

        });


        if (visibleCount === 0) {

            eventsList.style.display = 'none';

            if (noResults) {
                noResults.style.display = 'block';
            }

        } else {

            eventsList.style.display = 'flex';

            if (noResults) {
                noResults.style.display = 'none';
            }

        }


        if (celebrationCount) {

            celebrationCount.textContent =
                visibleCount;

        }


        if (footerEventCount) {

            footerEventCount.textContent =
                visibleCount;

        }


        if (clearButton) {

            clearButton.classList.toggle(
                'show',
                query.length > 0
            );

        }

    }


    function sortEvents() {

        if (!sortSelect) {
            return;
        }


        const mode =
            sortSelect.value;

        const items =
            getEventItems();


        items.sort(function (a, b) {

            const dateA =
                parseInt(
                    a.dataset.date || 0,
                    10
                );

            const dateB =
                parseInt(
                    b.dataset.date || 0,
                    10
                );

            const nameA =
                a.dataset.name || '';

            const nameB =
                b.dataset.name || '';


            if (
                mode === 'date_asc' ||
                mode === 'date_desc'
            ) {

                const typeA =
                    a.dataset.type || '';

                const typeB =
                    b.dataset.type || '';


                if (
                    ['BIRTHDAY', 'ANNIVERSARY']
                        .includes(typeA) ||
                    ['BIRTHDAY', 'ANNIVERSARY']
                        .includes(typeB)
                ) {

                    const dateObjA =
                        new Date(dateA * 1000);

                    const dateObjB =
                        new Date(dateB * 1000);


                    const monthDayA =
                        (dateObjA.getMonth() + 1) * 100
                        + dateObjA.getDate();

                    const monthDayB =
                        (dateObjB.getMonth() + 1) * 100
                        + dateObjB.getDate();


                    return mode === 'date_asc'
                        ? monthDayA - monthDayB
                        : monthDayB - monthDayA;

                }


                return mode === 'date_asc'
                    ? dateA - dateB
                    : dateB - dateA;

            }


            if (mode === 'name_asc') {

                return nameA.localeCompare(nameB);

            }


            if (mode === 'name_desc') {

                return nameB.localeCompare(nameA);

            }


            return 0;

        });


        items.forEach(function (item) {

            eventsList.appendChild(item);

        });

    }


    if (searchInput) {

        searchInput.addEventListener(
            'input',
            applyFilters
        );

    }


    if (clearButton) {

        clearButton.addEventListener(
            'click',
            function () {

                if (searchInput) {

                    searchInput.value = '';
                    searchInput.focus();

                }

                applyFilters();

            }
        );

    }


    if (typeFilters) {

        typeFilters.addEventListener(
            'click',
            function (event) {

                const chip =
                    event.target.closest(
                        '.event-chip'
                    );


                if (!chip) {
                    return;
                }


                typeFilters
                    .querySelectorAll('.event-chip')
                    .forEach(function (button) {

                        button.classList.remove(
                            'active'
                        );

                    });


                chip.classList.add('active');


                activeType =
                    chip.dataset.type || 'all';


                applyFilters();

            }
        );

    }


    if (sortSelect) {

        sortSelect.addEventListener(
            'change',
            function () {

                sortEvents();
                applyFilters();

            }
        );

    }


    sortEvents();
    applyFilters();

});
</script>

@endpush

@endsection