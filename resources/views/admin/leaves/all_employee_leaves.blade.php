@extends('admin.layouts.app')

@section('title', 'All Employee Leaves')

@section('page-title', 'Leave Management')

@push('styles')
<style>
/* =============================================
   All Employee Leaves Page – Styles
   Desktop design preserved
   Mobile responsive improvements added below
   ============================================= */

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
    font-size: 12px;
    color: #94A3B8;
}

/* ── Header Controls ── */

.ph-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* ── Search Box ── */

.search-wrap {
    position: relative;
}

.search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: #94A3B8;
}

.search-input {
    border-radius: 9px;
    border: 1.5px solid #E2E8F0;
    padding: 7px 12px 7px 32px;
    font-size: 13px;
    font-weight: 500;
    color: #334155;
    background-color: #F8FAFC;
    transition: border-color .2s, box-shadow .2s;
    min-width: 220px;
}

.search-input:hover {
    border-color: #6366F1;
}

.search-input:focus {
    outline: none;
    border-color: #6366F1;
    box-shadow: 0 0 0 3px rgba(99,102,241,.12);
    background-color: #fff;
}

/* ── Pending Leaves Button ── */

.btn-pending {
    background: #4F46E5;
    color: #fff;
    border-radius: 10px;
    padding: 9px 16px;
    font-weight: 700;
    font-size: 12.5px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border: none;
    text-decoration: none;
    transition: background .15s, transform .15s;
    white-space: nowrap;
}

.btn-pending:hover {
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

/* Employee name cell */

.emp-name {
    font-weight: 600;
    color: #0F172A;
}

.emp-meta {
    font-size: 11px;
    color: #94A3B8;
}

/* ── Balance Pills ── */

.bal-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.bal-paid {
    background: #D1FAE5;
    color: #065F46;
}

.bal-carry {
    background: #DBEAFE;
    color: #1E40AF;
}

.bal-unpaid {
    background: #FFE4E6;
    color: #9F1239;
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
}


/* =========================================================
   MOBILE ONLY
   Desktop styles above remain unchanged
   ========================================================= */

@media (max-width: 767.98px) {

    /* Page spacing */
    .all-employee-leaves-page {
        padding-top: 8px !important;
        padding-bottom: 8px !important;
    }

    .all-employee-leaves-page > .row {
        margin-left: -6px;
        margin-right: -6px;
    }

    .all-employee-leaves-page > .row > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
    }

    /* =====================================================
       STAT CARDS
       ===================================================== */

    .all-employee-leaves-page .row.mb-1 {
        margin-bottom: 4px !important;
    }

    .all-employee-leaves-page .stat-card {
        min-height: 108px;
        padding: 14px 13px;
        margin-bottom: 10px;
        border-radius: 12px;
        box-shadow: 0 3px 14px rgba(0,0,0,.08);
    }

    .all-employee-leaves-page .stat-card:hover {
        transform: none;
    }

    .all-employee-leaves-page .stat-card .bg-icon {
        right: -8px;
        top: -6px;
        font-size: 58px;
    }

    .all-employee-leaves-page .stat-card .stat-label {
        font-size: 8.5px;
        line-height: 1.25;
        letter-spacing: .055em;
        margin-bottom: 5px;
        max-width: 90%;
    }

    .all-employee-leaves-page .stat-card .stat-number {
        font-size: 22px;
        line-height: 1.15;
    }

    .all-employee-leaves-page .stat-card .stat-sub {
        font-size: 9.5px;
        line-height: 1.25;
        margin-top: 4px;
    }

    .all-employee-leaves-page .card-rose .stat-number i {
        font-size: 17px !important;
    }

    /* =====================================================
       MAIN PANEL
       ===================================================== */

    .all-employee-leaves-page .dash-panel {
        border-radius: 12px;
        margin-bottom: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,.05);
    }

    .all-employee-leaves-page .panel-header {
        padding: 13px 14px;
        gap: 11px;
        align-items: flex-start;
    }

    .all-employee-leaves-page .panel-header .ph-left {
        flex: 1 1 100%;
        gap: 9px;
        min-width: 0;
    }

    .all-employee-leaves-page .panel-header .ph-icon {
        width: 32px;
        height: 32px;
        min-width: 32px;
        border-radius: 8px;
        font-size: 13px;
    }

    .all-employee-leaves-page .panel-header h3 {
        font-size: 13.5px;
        line-height: 1.25;
    }

    .all-employee-leaves-page .panel-header .ph-sub {
        font-size: 10.5px;
        line-height: 1.35;
        margin-top: 2px;
    }

    /* =====================================================
       SEARCH + PENDING BUTTON
       ===================================================== */

    .all-employee-leaves-page .ph-controls {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }

    .all-employee-leaves-page .search-wrap {
        width: 100%;
    }

    .all-employee-leaves-page .search-input {
        width: 100%;
        min-width: 0;
        height: 38px;
        padding: 8px 11px 8px 32px;
        font-size: 12px;
        border-radius: 9px;
        box-sizing: border-box;
    }

    .all-employee-leaves-page .btn-pending {
        width: 100%;
        justify-content: center;
        min-height: 37px;
        padding: 8px 12px;
        font-size: 11.5px;
        border-radius: 9px;
    }

    /* =====================================================
       TABLE -> MOBILE EMPLOYEE CARDS
       ===================================================== */

    .all-employee-leaves-page .employee-leaves-table-wrap {
        overflow-x: visible !important;
        overflow-y: visible !important;
    }

    .all-employee-leaves-page #empLeavesTable {
        display: block;
        width: 100%;
        font-size: 12px;
    }

    .all-employee-leaves-page #empLeavesTable thead {
        display: none;
    }

    .all-employee-leaves-page #empLeavesTable tbody {
        display: block;
        width: 100%;
        padding: 10px 12px;
    }

    .all-employee-leaves-page #empLeavesTable tbody tr {
        display: block;
        width: 100%;
        margin: 0 0 10px;
        padding: 5px 12px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        box-shadow: 0 1px 5px rgba(15,23,42,.03);
    }

    .all-employee-leaves-page #empLeavesTable tbody tr:last-child {
        margin-bottom: 0;
    }

    .all-employee-leaves-page #empLeavesTable tbody tr:hover td {
        background: transparent;
    }

    .all-employee-leaves-page #empLeavesTable tbody td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-width: 0;
        padding: 9px 0;
        border-bottom: 1px solid #F1F5F9;
        text-align: right;
        vertical-align: middle;
        white-space: normal;
    }

    .all-employee-leaves-page #empLeavesTable tbody td::before {
        content: attr(data-label);
        flex: 0 0 40%;
        max-width: 40%;
        text-align: left;
        font-size: 9px;
        line-height: 1.35;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .055em;
        color: #94A3B8;
    }

    .all-employee-leaves-page #empLeavesTable tbody td:last-child {
        border-bottom: none;
    }

    /* Employee cell */
    .all-employee-leaves-page #empLeavesTable .employee-cell {
        align-items: flex-start;
    }

    .all-employee-leaves-page #empLeavesTable .employee-cell > div {
        max-width: 60%;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .all-employee-leaves-page #empLeavesTable .emp-name {
        font-size: 12.5px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .all-employee-leaves-page #empLeavesTable .emp-meta {
        font-size: 10px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    /* Company */
    .all-employee-leaves-page #empLeavesTable .company-cell {
        overflow-wrap: anywhere;
    }

    .all-employee-leaves-page #empLeavesTable .company-cell > span {
        max-width: 60%;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* Balance pills */
    .all-employee-leaves-page #empLeavesTable .bal-pill {
        font-size: 11px;
        padding: 4px 9px;
        white-space: nowrap;
    }

    /* Action */
    .all-employee-leaves-page #empLeavesTable .action-cell {
        justify-content: space-between;
    }

    .all-employee-leaves-page #empLeavesTable .action-cell .action-btn {
        width: 32px;
        height: 32px;
        margin-right: 0;
        flex-shrink: 0;
    }

    /* Empty state */
    .all-employee-leaves-page #empLeavesTable tbody tr:has(.empty-state) {
        padding: 0;
        border: none;
        box-shadow: none;
    }

    .all-employee-leaves-page #empLeavesTable tbody tr:has(.empty-state) td {
        display: block;
        border-bottom: none;
        padding: 0;
    }

    .all-employee-leaves-page #empLeavesTable tbody tr:has(.empty-state) td::before {
        display: none;
    }

    .all-employee-leaves-page .empty-state {
        padding: 35px 15px;
    }

    .all-employee-leaves-page .empty-state i {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .all-employee-leaves-page .empty-state p {
        font-size: 11.5px;
    }

    /* =====================================================
       FOOTER
       ===================================================== */

    .all-employee-leaves-page .panel-footer {
        padding: 10px 14px;
        gap: 6px;
    }

    .all-employee-leaves-page .panel-footer .footer-note {
        font-size: 10.5px;
    }
}
</style>
@endpush

@section('content')

<div class="container-fluid py-3 all-employee-leaves-page">

    @include('admin.layouts.sessionmessage')

    {{-- ══════════════════════════════════════════════════
         Stat Cards
    ══════════════════════════════════════════════════ --}}

    <div class="row mb-1">

        <div class="col-xl-3 col-md-6 col-6">

            <div class="stat-card card-indigo">

                <i class="fas fa-users bg-icon"></i>

                <div class="stat-label">
                    Total Employees
                </div>

                <div class="stat-number">
                    {{ $totalLeaves }}
                </div>

                <div class="stat-sub">
                    All records
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6 col-6">

            <div class="stat-card card-teal">

                <i class="fas fa-umbrella-beach bg-icon"></i>

                <div class="stat-label">
                    Paid Remaining
                </div>

                <div class="stat-number">
                    {{
                        number_format(
                            $leaves->sum(
                                fn($l) =>
                                    optional(
                                        collect($l['balance_leaves'])
                                            ->firstWhere('leave_type_id', 1)
                                    )['remaining'] ?? 0
                            ),
                            0
                        )
                    }}
                </div>

                <div class="stat-sub">
                    Sum across employees
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6 col-6">

            <div class="stat-card card-amber">

                <i class="fas fa-calendar-plus bg-icon"></i>

                <div class="stat-label">
                    Carryforward Remaining
                </div>

                <div class="stat-number">
                    {{
                        number_format(
                            $leaves->sum(
                                fn($l) =>
                                    optional(
                                        collect($l['balance_leaves'])
                                            ->firstWhere('leave_type_id', 2)
                                    )['remaining'] ?? 0
                            ),
                            0
                        )
                    }}
                </div>

                <div class="stat-sub">
                    Sum across employees
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6 col-6">

            <a
                href="{{ route('pending.leaves') }}"
                class="stat-card card-rose"
                style="cursor:pointer;"
            >

                <i class="fas fa-clock bg-icon"></i>

                <div class="stat-label">
                    Pending Leaves
                </div>

                <div class="stat-number">
                    <i
                        class="fas fa-arrow-right"
                        style="font-size:22px;"
                    ></i>
                </div>

                <div class="stat-sub">
                    View pending requests
                </div>

            </a>

        </div>

    </div>

    {{-- ══════════════════════════════════════════════════
         All Employee Leaves Panel
    ══════════════════════════════════════════════════ --}}

    <div class="dash-panel">

        <div class="panel-header">

            <div class="ph-left">

                <span class="ph-icon">
                    <i class="fas fa-users"></i>
                </span>

                <div>
                    <h3>
                        All Employee Leaves
                    </h3>

                    <div class="ph-sub">
                        {{ $totalLeaves }}
                        employee{{ $totalLeaves != 1 ? 's' : '' }}
                        found
                    </div>
                </div>

            </div>

            <div class="ph-controls">

                <div class="search-wrap">

                    <i class="fas fa-search"></i>

                    <input
                        type="text"
                        id="empSearch"
                        class="search-input"
                        placeholder="Search employee..."
                        autocomplete="off"
                    >

                </div>

                <a
                    href="{{ route('pending.leaves') }}"
                    class="btn-pending"
                >
                    <i class="fas fa-clock"></i>
                    Pending Leaves
                </a>

            </div>

        </div>

        {{-- Table --}}

        <div class="card-body p-0">

            <div class="table-responsive employee-leaves-table-wrap">

                <table
                    class="data-table"
                    id="empLeavesTable"
                >

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>
                                Employee
                            </th>

                            <th>
                                Company
                            </th>

                            <th>
                                Paid Remaining
                            </th>

                            <th>
                                Carryforward Remaining
                            </th>

                            <th>
                                Unpaid Used
                            </th>

                            <th class="text-center">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($leaves as $index => $item)

                            @php

                                $employee =
                                    $item['employee'] ?? [];

                                $balances =
                                    collect(
                                        $item['balance_leaves'] ?? []
                                    );

                                $fullName =
                                    trim(
                                        ($employee['first_name'] ?? '')
                                        . ' '
                                        . ($employee['last_name'] ?? '')
                                    );

                                $empName =
                                    $employee['employee_name']
                                    ?? (
                                        $fullName !== ''
                                            ? $fullName
                                            : 'N/A'
                                    );

                                $paid =
                                    $balances->firstWhere(
                                        'leave_type_id',
                                        1
                                    );

                                $carry =
                                    $balances->firstWhere(
                                        'leave_type_id',
                                        2
                                    );

                                $unpaid =
                                    $balances->firstWhere(
                                        'leave_type_id',
                                        3
                                    );

                                $paidRemaining =
                                    $paid['remaining'] ?? 0;

                                $carryRemaining =
                                    $carry['remaining'] ?? 0;

                                $unpaidUsed =
                                    $unpaid['used'] ?? 0;

                            @endphp

                            <tr>

                                <td data-label="#">
                                    {{ $index + 1 }}
                                </td>

                                <td
                                    data-label="Employee"
                                    class="employee-cell"
                                >

                                    <div>

                                        <div class="emp-name">
                                            {{ $empName }}
                                        </div>

                                        <div class="emp-meta">
                                            {{ $employee['employee_code'] ?? '' }}
                                        </div>

                                    </div>

                                </td>

                                <td
                                    data-label="Company"
                                    class="company-cell"
                                >

                                    <span class="emp-meta">
                                        {{ $employee['company_name'] ?? 'N/A' }}
                                    </span>

                                </td>

                                <td data-label="Paid Remaining">

                                    <span class="bal-pill bal-paid">
                                        {{
                                            rtrim(
                                                rtrim(
                                                    number_format(
                                                        $paidRemaining,
                                                        2
                                                    ),
                                                    '0'
                                                ),
                                                '.'
                                            )
                                        }}
                                    </span>

                                </td>

                                <td data-label="Carryforward Remaining">

                                    <span class="bal-pill bal-carry">
                                        {{
                                            rtrim(
                                                rtrim(
                                                    number_format(
                                                        $carryRemaining,
                                                        2
                                                    ),
                                                    '0'
                                                ),
                                                '.'
                                            )
                                        }}
                                    </span>

                                </td>

                                <td data-label="Unpaid Used">

                                    <span class="bal-pill bal-unpaid">
                                        {{
                                            rtrim(
                                                rtrim(
                                                    number_format(
                                                        $unpaidUsed,
                                                        2
                                                    ),
                                                    '0'
                                                ),
                                                '.'
                                            )
                                        }}
                                    </span>

                                </td>

                                <td
                                    data-label="Action"
                                    class="text-center action-cell"
                                >

                                    <a
                                        href="{{ route('employee.edit.leave', ['id' => $employee['id'] ?? '']) }}"
                                        class="action-btn action-view"
                                        title="View Details"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="empty-state">

                                        <i class="fas fa-users-slash"></i>

                                        <p>
                                            No employee leave records found.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="panel-footer">

            <span class="footer-note">

                Showing
                {{ $totalLeaves }}
                employee{{ $totalLeaves != 1 ? 's' : '' }}

            </span>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('empSearch')?.addEventListener('keyup', function () {

        const filter = this.value.toLowerCase().trim();

        const rows = document.querySelectorAll(
            '#empLeavesTable tbody tr'
        );

        rows.forEach(row => {

            row.style.display =
                row.textContent
                    .toLowerCase()
                    .includes(filter)
                    ? ''
                    : 'none';

        });

    });
</script>
@endpush