@extends('admin.layouts.app')

@section('title', 'Attendance')
@section('page-title', 'Attendance Tracking')

@php
    use Carbon\Carbon;

    $presentCount = isset($attendances)
        ? $attendances->filter(fn($a) => strtolower($a['status'] ?? '') === 'present')->count()
        : 0;
    $totalRecords = isset($attendances) ? $attendances->count() : 0;

    function secondsToHM($seconds) {
        if ($seconds === null) return '00:00:00';
        return gmdate('H:i:s', $seconds);
    }
@endphp

@section('content')
<div class="container-fluid py-3">

    {{-- ══════════════════════════════════════════════════
         Stat Cards
    ══════════════════════════════════════════════════ --}}
    <div class="row mb-1">

        <div class="col-xl-3 col-md-4 col-6">
            <div class="stat-card card-teal">
                <i class="fas fa-user-check bg-icon"></i>
                <div class="stat-label">Present Today</div>
                <div class="stat-number">{{ $presentCount }}</div>
                <div class="stat-sub">Employees checked in</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-6">
            <div class="stat-card card-indigo">
                <i class="fas fa-list-ol bg-icon"></i>
                <div class="stat-label">Total Records</div>
                <div class="stat-number">{{ $totalRecords }}</div>
                <div class="stat-sub">Loaded in current view</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-4 col-6">
            <div class="stat-card card-amber">
                <i class="fas fa-calendar-day bg-icon"></i>
                <div class="stat-label">Today</div>
                <div class="stat-number" style="font-size:20px">{{ Carbon::today()->format('d M Y') }}</div>
                <div class="stat-sub">{{ Carbon::today()->format('l') }}</div>
            </div>
        </div>

    </div>{{-- /stat cards --}}

    {{-- ══════════════════════════════════════════════════
         Search / Filter Panel
    ══════════════════════════════════════════════════ --}}
    <div class="dash-panel">
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-filter"></i></span>
                <div>
                    <h3>Filter Attendance</h3>
                    <div class="ph-sub">Search and narrow down records</div>
                </div>
            </div>
            <button type="button" class="btn-export" onclick="downloadCSV()">
                <i class="fas fa-download"></i> Export CSV
            </button>
        </div>

        <form action="{{ route('search.attendance') }}" method="GET" class="filter-bar">

            <div class="filter-group grow">
                <label>Search</label>
                <input
                    type="search"
                    name="query"
                    value="{{ request('query') }}"
                    placeholder="Search employee name or date…"
                    class="form-control"
                />
            </div>

            <div class="d-flex gap-2 align-items-center" style="padding-bottom:1px">
                <button type="submit" class="btn-apply">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="{{ route('search.attendance') }}" class="btn-reset">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </div>

        </form>
    </div>{{-- /filter panel --}}

    {{-- ══════════════════════════════════════════════════
         Attendance Table
    ══════════════════════════════════════════════════ --}}
    <div class="dash-panel">
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon" style="background:linear-gradient(135deg,#0F766E,#14B8A6)">
                    <i class="fas fa-clock"></i>
                </span>
                <div>
                    <h3>Attendance Records</h3>
                    <div class="ph-sub">{{ $totalRecords }} record{{ $totalRecords == 1 ? '' : 's' }} found</div>
                </div>
            </div>
        </div>

        @if ($attendances->isEmpty())

            <div class="empty-state">
                <i class="fas fa-calendar-xmark"></i>
                <p>No attendance records found.</p>
            </div>

        @else

            <div class="pagination-wrapper">
                <div class="pagination-info" id="paginationInfo"></div>
                <nav>
                    <ul class="pagination pagination-sm dash-pagination mb-0" id="paginationControls"></ul>
                </nav>
            </div>

            <div class="table-wrapper">
                <table class="data-table" id="attendance-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Company</th>
                            <th>Date</th>
                            <th>Punch In</th>
                            <th>Punch Out</th>
                            <th>Total Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="attendanceBody">
                        @foreach ($attendances as $index => $a)
                            @php
                                $statusRaw = strtolower($a['status'] ?? '');
                                $pillClass = match ($statusRaw) {
                                    'present' => 's-present',
                                    'absent'  => 's-absent',
                                    'late'    => 's-late',
                                    'leave'   => 's-leave',
                                    default   => 's-neutral',
                                };
                                $totalHM = isset($a['duration_seconds']) ? secondsToHM($a['duration_seconds']) : '—';
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    @if (isset($a['employee_id']) && isset($a['employee_name']))
                                        <a href="{{ route('employee.attendance', $a['employee_id']) }}" class="emp-name-link">
                                            {{ $a['employee_name'] }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>{{ $a['company_name'] ?? '—' }}</td>

                                <td>
                                    {{ isset($a['date']) ? Carbon::parse($a['date'])->format('d-m-Y') : '—' }}
                                </td>

                                <td>
                                    {{ isset($a['check_in']) ? Carbon::parse($a['check_in'])->format('h:i A') : '—' }}
                                </td>

                                <td>
                                    {{ isset($a['check_out']) ? Carbon::parse($a['check_out'])->format('h:i A') : '—' }}
                                </td>

                                <td>{{ $totalHM }}</td>

                                <td>
                                    <span class="s-pill {{ $pillClass }}">
                                        {{ ucfirst($statusRaw) ?: '—' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                <div class="pagination-info" id="paginationInfoBottom"></div>
                <nav>
                    <ul class="pagination pagination-sm dash-pagination mb-0" id="paginationControlsBottom"></ul>
                </nav>
            </div>

        @endif
    </div>{{-- /table panel --}}

</div>

<script>
    const PER_PAGE = 20;
    const allRows  = Array.from(document.querySelectorAll('#attendanceBody tr'));
    let   currentPage = 1;
    const totalPages  = () => Math.ceil(allRows.length / PER_PAGE);

    function showPage(page) {
        currentPage = page;
        const start = (page - 1) * PER_PAGE;
        const end   = start + PER_PAGE;

        allRows.forEach((row, i) => {
            row.style.display = (i >= start && i < end) ? '' : 'none';
        });

        const from     = allRows.length === 0 ? 0 : start + 1;
        const to       = Math.min(end, allRows.length);
        const total    = allRows.length;
        const infoText = `Showing <strong>${from}–${to}</strong> of <strong>${total}</strong> records`;

        ['paginationInfo', 'paginationInfoBottom'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.innerHTML = infoText;
        });

        renderControls('paginationControls');
        renderControls('paginationControlsBottom');
    }

    function renderControls(containerId) {
        const ul = document.getElementById(containerId);
        if (!ul) return;
        ul.innerHTML = '';
        const tp = totalPages();

        ul.innerHTML += `
            <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="showPage(${currentPage - 1}); return false;">«</a>
            </li>`;

        let start = Math.max(1, currentPage - 2);
        let end   = Math.min(tp, start + 4);
        if (end - start < 4) start = Math.max(1, end - 4);

        if (start > 1) {
            ul.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="showPage(1); return false;">1</a></li>`;
            if (start > 2) ul.innerHTML += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
        }

        for (let i = start; i <= end; i++) {
            ul.innerHTML += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="showPage(${i}); return false;">${i}</a>
                </li>`;
        }

        if (end < tp) {
            if (end < tp - 1) ul.innerHTML += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
            ul.innerHTML += `<li class="page-item"><a class="page-link" href="#" onclick="showPage(${tp}); return false;">${tp}</a></li>`;
        }

        ul.innerHTML += `
            <li class="page-item ${currentPage === tp ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="showPage(${currentPage + 1}); return false;">»</a>
            </li>`;
    }

    function downloadCSV() {
        const rows = [['#', 'Employee', 'Company', 'Date', 'Punch In', 'Punch Out', 'Total Hours', 'Status']];
        document.querySelectorAll('#attendanceBody tr').forEach(tr => {
            const cells = [...tr.querySelectorAll('td')].map(td => td.innerText.trim().replace(/\s+/g, ' '));
            rows.push(cells);
        });
        const csv  = rows.map(r => r.map(c => `"${c}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv' });
        const a    = document.createElement('a');
        a.href     = URL.createObjectURL(blob);
        a.download = 'attendance.csv';
        a.click();
    }

    if (allRows.length > 0) showPage(1);
</script>
@endsection