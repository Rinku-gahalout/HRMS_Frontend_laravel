@extends('admin.layouts.app')

@section('title', 'Employee Details')

@section('page-title', 'Employee Details')

@php
    use Carbon\Carbon;

    $statusRaw = strtoupper($employee['status'] ?? '');
    $isActive = $statusRaw === 'ACTIVE';

    $avatarInit = mb_strtoupper(
        mb_substr($employee['first_name'] ?? 'E', 0, 1)
    );

    $avatarPath = public_path(
        'uploads/profile/' . ($employee['employee_code'] ?? '') . '.png'
    );

    $avatarSrc = file_exists($avatarPath)
        ? asset('uploads/profile/' . $employee['employee_code'] . '.png')
        : null;
@endphp

@push('styles')
<style>
/* =============================================
   Employee Details – Desktop Styles
   ============================================= */

.content-wrapper {
    background: #F1F5F9 !important;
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

/* ── Section Label ── */

.form-section-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: #94A3B8;
    padding: 0 0 10px;
    margin: 4px 0 18px;
    border-bottom: 1px solid #EEF2F7;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ── Panel Body ── */

.panel-body {
    padding: 24px;
}

/* ── Employee Hero ── */

.emp-hero {
    display: flex;
    align-items: flex-start;
    gap: 24px;
    padding: 24px;
    border-bottom: 1px solid #EEF2F7;
    flex-wrap: wrap;
}

.emp-avatar-wrap {
    flex-shrink: 0;
}

.emp-avatar-img {
    width: 100px;
    height: 100px;
    border-radius: 18px;
    object-fit: cover;
    border: 3px solid #E0E7FF;
    box-shadow: 0 4px 14px rgba(99,102,241,.18);
}

.emp-avatar-init {
    width: 100px;
    height: 100px;
    border-radius: 18px;
    background: linear-gradient(135deg, #4338CA, #6366F1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 38px;
    font-weight: 800;
    color: #fff;
    box-shadow: 0 4px 14px rgba(99,102,241,.25);
}

.emp-hero-info {
    flex: 1;
    min-width: 0;
}

.emp-hero-name {
    font-size: 26px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 4px;
    line-height: 1.2;
    word-break: break-word;
}

.emp-hero-meta {
    font-size: 15px;
    color: #64748B;
    margin-bottom: 14px;
}

.emp-hero-meta span {
    margin-right: 16px;
}

.emp-hero-meta i {
    margin-right: 5px;
    color: #94A3B8;
}

/* ── Info Grid ── */

.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.info-item-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: #94A3B8;
}

.info-item-value {
    font-size: 15px;
    font-weight: 600;
    color: #1E293B;
    word-break: break-word;
    overflow-wrap: anywhere;
}

/* ── Status Pill ── */

.s-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 13px;
    font-weight: 600;
}

.s-active {
    background: #D1FAE5;
    color: #065F46;
}

.s-inactive {
    background: #FFE4E6;
    color: #9F1239;
}

.s-notice {
    background: #FEF3C7;
    color: #92400E;
}

.s-neutral {
    background: #F1F5F9;
    color: #475569;
}

/* ── Shift Badges ── */

.shift-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #EEF2FF;
    color: #4338CA;
    padding: 4px 10px;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 700;
}

.shift-badge.night {
    background: #1E293B;
    color: #94A3B8;
}

.shift-badge.day {
    background: #D1FAE5;
    color: #065F46;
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
    padding: 10px 16px;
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

.empty-cell {
    text-align: center;
    color: #94A3B8;
    padding: 28px 0 !important;
    font-size: 15px;
}

/* ── Buttons ── */

.btn-back {
    background: #F1F5F9;
    color: #475569;
    border-radius: 10px;
    padding: 9px 16px;
    font-weight: 700;
    font-size: 15px;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    transition: background .15s;
}

.btn-back:hover {
    background: #E2E8F0;
    color: #334155;
    text-decoration: none;
}

.btn-edit {
    background: #D97706;
    color: #fff;
    border-radius: 10px;
    padding: 9px 16px;
    font-weight: 700;
    font-size: 15px;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    transition: background .15s;
}

.btn-edit:hover {
    background: #B45309;
    color: #fff;
    text-decoration: none;
}


/* =========================================================
   MOBILE ONLY
   Desktop layout above remains unchanged.
   ========================================================= */

@media (max-width: 767.98px) {

    /* ── Page Container ── */

    .container-fluid {
        padding-left: 10px !important;
        padding-right: 10px !important;
        padding-top: 10px !important;
    }

    .dash-panel {
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    /* ── Header ── */

    .dash-panel .panel-header {
        padding: 14px;
        gap: 14px;
        align-items: flex-start;
    }

    .dash-panel .panel-header .ph-left {
        width: 100%;
        align-items: center;
    }

    .dash-panel .panel-header .ph-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        font-size: 16px;
    }

    .dash-panel .panel-header h3 {
        font-size: 16px;
    }

    .dash-panel .panel-header .ph-sub {
        font-size: 12px;
    }

    /* Header buttons */

    .dash-panel .panel-header > .d-flex {
        width: 100%;
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 8px !important;
    }

    .dash-panel .panel-header > .d-flex .btn-back,
    .dash-panel .panel-header > .d-flex .btn-edit {
        width: 100%;
        justify-content: center;
        padding: 10px 8px;
        font-size: 13px;
        white-space: nowrap;
    }

    /* ── Employee Hero ── */

    .emp-hero {
        padding: 18px 14px;
        display: block;
    }

    .emp-avatar-wrap {
        display: flex;
        justify-content: center;
        margin-bottom: 14px;
    }

    .emp-avatar-img,
    .emp-avatar-init {
        width: 82px;
        height: 82px;
        border-radius: 16px;
    }

    .emp-avatar-init {
        font-size: 30px;
    }

    .emp-hero-info {
        width: 100%;
        text-align: center;
    }

    .emp-hero-name {
        font-size: 21px;
        line-height: 1.3;
        margin-bottom: 8px;
    }

    /* ── Employee Meta ── */

    .emp-hero-meta {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .emp-hero-meta span {
        margin-right: 0;
        max-width: 100%;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .emp-hero-meta i {
        width: 15px;
    }

    /* ── Info Grid ── */

    .info-grid {
        grid-template-columns: 1fr;
        gap: 0;
        border: 1px solid #EEF2F7;
        border-radius: 10px;
        overflow: hidden;
        text-align: left;
    }

    .info-item {
        padding: 12px;
        border-bottom: 1px solid #EEF2F7;
        background: #fff;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item-label {
        font-size: 10px;
        letter-spacing: .08em;
    }

    .info-item-value {
        font-size: 14px;
        line-height: 1.45;
    }

    /* ── Panel Body ── */

    .panel-body {
        padding: 16px 14px;
    }

    /* ── Section Labels ── */

    .form-section-label {
        font-size: 11px;
        padding-bottom: 9px;
        margin: 4px 0 12px;
    }

    /* ── Shift Section ── */

    .panel-body > .info-grid {
        margin-bottom: 18px !important;
    }

    /* ── Address ── */

    .panel-body .info-grid .info-item[style*="grid-column"] {
        grid-column: auto !important;
    }

    /* ── Bank Details ── */

    .bank-table-wrapper {
        overflow: visible !important;
        border: none !important;
    }

    .data-table {
        display: block;
        width: 100%;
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
        margin-bottom: 10px;
        padding: 8px 0;
        border: 1px solid #EEF2F7;
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
    }

    .data-table tbody tr:last-child {
        margin-bottom: 0;
    }

    .data-table tbody td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border-bottom: 1px solid #F1F5F9;
        font-size: 13px;
        text-align: right;
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .data-table tbody td:last-child {
        border-bottom: none;
    }

    .data-table tbody td::before {
        content: attr(data-label);
        flex: 0 0 40%;
        max-width: 40%;
        text-align: left;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .data-table tbody td.empty-cell {
        display: block;
        text-align: center;
        padding: 25px 12px !important;
    }

    .data-table tbody td.empty-cell::before {
        display: none;
    }

    /* ── No Shift Message ── */

    .panel-body > p[style] {
        background: #F8FAFC;
        border: 1px dashed #E2E8F0;
        border-radius: 9px;
        padding: 13px;
        text-align: center;
        margin-bottom: 20px !important;
    }

    /* ── Mobile Status ── */

    .s-pill {
        font-size: 12px;
        padding: 4px 9px;
    }

    /* ── Mobile Shift Badge ── */

    .shift-badge {
        font-size: 12px;
        padding: 5px 9px;
    }
}


/* ── Very Small Phones ── */

@media (max-width: 380px) {

    .container-fluid {
        padding-left: 7px !important;
        padding-right: 7px !important;
    }

    .dash-panel .panel-header {
        padding: 12px;
    }

    .dash-panel .panel-header > .d-flex {
        grid-template-columns: 1fr;
    }

    .emp-hero {
        padding: 15px 11px;
    }

    .panel-body {
        padding: 13px 11px;
    }

    .emp-hero-name {
        font-size: 19px;
    }

    .info-item {
        padding: 11px;
    }

    .data-table tbody td {
        padding: 9px 10px;
        font-size: 12px;
    }
}
</style>
@endpush


@section('content')

<div class="container-fluid py-3">

    {{-- ══════════════════════════════════════════════════
         Main Panel
    ══════════════════════════════════════════════════ --}}

    <div class="dash-panel">

        {{-- Panel Header --}}
        <div class="panel-header">

            <div class="ph-left">

                <span class="ph-icon">
                    <i class="fas fa-user"></i>
                </span>

                <div>
                    <h3>Employee Details</h3>
                    <div class="ph-sub">
                        Full profile and record overview
                    </div>
                </div>

            </div>

            <div class="d-flex gap-2 flex-wrap">

                <a href="{{ route('employee') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>

                @if (Route::has('edit.employee'))
                    <a href="{{ route('edit.employee', $employee['id']) }}" class="btn-edit">
                        <i class="fas fa-pen"></i>
                        <span>Edit</span>
                    </a>
                @endif

            </div>

        </div>


        {{-- ══════════════════════════════════════════════════
             Employee Hero
        ══════════════════════════════════════════════════ --}}

        <div class="emp-hero">

            <div class="emp-avatar-wrap">

                @if ($avatarSrc)

                    <img
                        src="{{ $avatarSrc }}"
                        alt="Employee Photo"
                        class="emp-avatar-img"
                    >

                @else

                    <div class="emp-avatar-init">
                        {{ $avatarInit }}
                    </div>

                @endif

            </div>


            <div class="emp-hero-info">

                <div class="emp-hero-name">
                    {{ $employee['first_name'] ?? '' }}
                    {{ $employee['last_name'] ?? '' }}
                </div>


                <div class="emp-hero-meta">

                    <span>
                        <i class="fas fa-id-badge"></i>
                        {{ $employee['employee_code'] ?? '—' }}
                    </span>

                    <span>
                        <i class="fas fa-envelope"></i>
                        {{ $employee['email'] ?? '—' }}
                    </span>

                    <span>
                        <i class="fas fa-phone"></i>
                        {{ $employee['phone'] ?? '—' }}
                    </span>

                </div>


                <div class="info-grid">

                    <div class="info-item">

                        <span class="info-item-label">
                            Designation
                        </span>

                        <span class="info-item-value">
                            {{ $employee['designation'] ?? '—' }}
                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Department
                        </span>

                        <span class="info-item-value">
                            {{ $employee['department_name'] ?? '—' }}
                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Date of Joining
                        </span>

                        <span class="info-item-value">

                            @if (!empty($employee['date_of_joining']))

                                {{ Carbon::parse($employee['date_of_joining'])->format('d M Y') }}

                            @else

                                —

                            @endif

                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Date of Birth
                        </span>

                        <span class="info-item-value">

                            @if (!empty($employee['date_of_birth']))

                                {{ Carbon::parse($employee['date_of_birth'])->format('d M Y') }}

                            @else

                                —

                            @endif

                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Last Working Day
                        </span>

                        <span class="info-item-value">

                            @if (!empty($employee['more_info']['last_working_day']))

                                {{ Carbon::parse($employee['more_info']['last_working_day'])->format('d M Y') }}

                            @else

                                N/A

                            @endif

                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Status
                        </span>

                        <span class="info-item-value">

                            @php

                                $pillClass = match ($statusRaw) {

                                    'ACTIVE' =>
                                        's-active',

                                    'INACTIVE' =>
                                        's-inactive',

                                    'NOTICE-PERIOD' =>
                                        's-notice',

                                    default =>
                                        's-neutral',

                                };

                            @endphp

                            <span class="s-pill {{ $pillClass }}">
                                {{ ucfirst(strtolower($employee['status'] ?? '—')) }}
                            </span>

                        </span>

                    </div>

                </div>

            </div>

        </div>


        {{-- ══════════════════════════════════════════════════
             Panel Body
        ══════════════════════════════════════════════════ --}}

        <div class="panel-body">


            {{-- ── Shift Details ── --}}

            <div class="form-section-label">

                <i class="fas fa-business-time"></i>

                Shift Details

            </div>


            @if (isset($employee['shift']) && $employee['shift'])

                <div class="info-grid mb-4">

                    <div class="info-item">

                        <span class="info-item-label">
                            Shift Name
                        </span>

                        <span class="info-item-value">
                            {{ $employee['shift']['shift_name'] ?? '—' }}
                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Shift Code
                        </span>

                        <span class="info-item-value">
                            {{ $employee['shift']['shift_code'] ?? '—' }}
                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Start Time
                        </span>

                        <span class="info-item-value">

                            @php

                                try {

                                    echo !empty($employee['shift']['start_time'])
                                        ? Carbon::createFromFormat(
                                            'H:i:s',
                                            $employee['shift']['start_time']
                                        )->format('h:i A')
                                        : '—';

                                } catch (\Exception $e) {

                                    echo $employee['shift']['start_time'] ?? '—';

                                }

                            @endphp

                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            End Time
                        </span>

                        <span class="info-item-value">

                            @php

                                try {

                                    echo !empty($employee['shift']['end_time'])
                                        ? Carbon::createFromFormat(
                                            'H:i:s',
                                            $employee['shift']['end_time']
                                        )->format('h:i A')
                                        : '—';

                                } catch (\Exception $e) {

                                    echo $employee['shift']['end_time'] ?? '—';

                                }

                            @endphp

                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Grace Minutes
                        </span>

                        <span class="info-item-value">
                            {{ $employee['shift']['grace_minutes'] ?? 0 }} mins
                        </span>

                    </div>


                    <div class="info-item">

                        <span class="info-item-label">
                            Night Shift
                        </span>

                        <span class="info-item-value">

                            @if (($employee['shift']['is_night_shift'] ?? 0) == 1)

                                <span class="shift-badge night">
                                    <i class="fas fa-moon"></i>
                                    Yes
                                </span>

                            @else

                                <span class="shift-badge day">
                                    <i class="fas fa-sun"></i>
                                    No
                                </span>

                            @endif

                        </span>

                    </div>

                </div>

            @else

                <p style="font-size:13px; color:#94A3B8; margin-bottom:24px;">
                    No shift assigned.
                </p>

            @endif


            {{-- ── Address ── --}}

            <div class="form-section-label">

                <i class="fas fa-location-dot"></i>

                Address

            </div>


            <div class="info-grid mb-4">

                <div class="info-item" style="grid-column: span 1;">

                    <span class="info-item-label">
                        Current Address
                    </span>

                    <span class="info-item-value">
                        {{ $employee['more_info']['current_address'] ?? '—' }}
                    </span>

                </div>


                <div class="info-item" style="grid-column: span 1;">

                    <span class="info-item-label">
                        Permanent Address
                    </span>

                    <span class="info-item-value">
                        {{ $employee['more_info']['permanent_address'] ?? '—' }}
                    </span>

                </div>

            </div>


            {{-- ── Contact & Family ── --}}

            <div class="form-section-label">

                <i class="fas fa-people-group"></i>

                Contact &amp; Family

            </div>


            <div class="info-grid mb-4">

                <div class="info-item">

                    <span class="info-item-label">
                        Father's Name
                    </span>

                    <span class="info-item-value">
                        {{ $employee['more_info']['father_name'] ?? '—' }}
                    </span>

                </div>


                <div class="info-item">

                    <span class="info-item-label">
                        Mother's Name
                    </span>

                    <span class="info-item-value">
                        {{ $employee['more_info']['mother_name'] ?? '—' }}
                    </span>

                </div>


                <div class="info-item">

                    <span class="info-item-label">
                        Alternate Phone
                    </span>

                    <span class="info-item-value">
                        {{ $employee['more_info']['alternate_phone_number'] ?? '—' }}
                    </span>

                </div>

            </div>


            {{-- ── Bank Details ── --}}

            <div class="form-section-label">

                <i class="fas fa-building-columns"></i>

                Bank Details

            </div>


            <div
                class="bank-table-wrapper"
                style="overflow-x:auto; border-radius:10px; border:1px solid #EEF2F7;"
            >

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>
                                Bank Name
                            </th>

                            <th>
                                IFSC Code
                            </th>

                            <th>
                                Account Number
                            </th>

                            <th>
                                Aadhaar Number
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($employee['bank_details'] ?? [] as $bank)

                            <tr>

                                <td data-label="Bank Name">
                                    {{ $bank['bank_name'] ?? '—' }}
                                </td>

                                <td data-label="IFSC Code">
                                    {{ $bank['ifsc_code'] ?? '—' }}
                                </td>

                                <td data-label="Account Number">
                                    {{ $bank['account_number'] ?? '—' }}
                                </td>

                                <td data-label="Aadhaar Number">
                                    {{ $bank['aadhaar_number'] ?? '—' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="empty-cell">

                                    <i
                                        class="fas fa-building-columns"
                                        style="
                                            font-size:20px;
                                            color:#CBD5E1;
                                            display:block;
                                            margin-bottom:6px;
                                        "
                                    ></i>

                                    No bank details available

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- /panel-body --}}

    </div>

    {{-- /dash-panel --}}

</div>

@endsection