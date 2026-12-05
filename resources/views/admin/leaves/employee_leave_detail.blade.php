@extends('admin.layouts.app')

@section('title', 'Employee Leave Detail')
@section('page-title', 'Leave Management')

@push('styles')
<style>
/* =============================================
   Employee Leave Detail Page – Styles (matches other leave pages)
   ============================================= */

.content-wrapper { background: #F1F5F9 !important; }

/* ── Back Link ── */
.back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #4F46E5;
    text-decoration: none;
    margin-bottom: 14px;
}
.back-link:hover { color: #4338CA; text-decoration: none; }

/* ── Employee Header Card ── */
.emp-header-card {
    border-radius: 16px;
    padding: 22px 24px;
    background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
    box-shadow: 0 4px 20px rgba(0,0,0,.09);
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
}
.emp-avatar {
    width: 58px;
    height: 58px;
    border-radius: 14px;
    background: rgba(255,255,255,.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
}
.emp-header-info h2 {
    font-size: 18px;
    font-weight: 800;
    color: #fff;
    margin: 0 0 4px;
    letter-spacing: -.01em;
}
.emp-header-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    font-size: 12.5px;
    color: rgba(255,255,255,.85);
}
.emp-header-meta span i { margin-right: 5px; opacity: .85; }

/* ── Stat Cards ── */
.stat-card {
    border-radius: 16px;
    padding: 22px 20px;
    position: relative;
    overflow: hidden;
    margin-bottom: 1rem;
    box-shadow: 0 4px 20px rgba(0,0,0,.09);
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
    font-size: 26px;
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
.card-teal   { background: linear-gradient(135deg, #0F766E 0%, #14B8A6 100%); }
.card-blue   { background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); }
.card-rose   { background: linear-gradient(135deg, #BE123C 0%, #F43F5E 100%); }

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
.panel-footer .footer-note { font-size: 12px; color: #94A3B8; }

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
.data-table tbody tr:last-child td { border-bottom: none; }
.data-table tbody tr:hover td     { background: #F8FAFC; }

/* Balance type badge */
.type-badge {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    background: #EEF2FF;
    color: #4338CA;
}

/* ── Status Pills ── */
.s-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 600;
    text-transform: capitalize;
}
.s-approved { background: #D1FAE5; color: #065F46; }
.s-pending  { background: #FEF3C7; color: #92400E; }
.s-rejected { background: #FFE4E6; color: #9F1239; }
.s-default  { background: #F3F4F6; color: #374151; }

/* ── Empty State ── */
.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #94A3B8;
}
.empty-state i { font-size: 34px; margin-bottom: 10px; display: block; color: #CBD5E1; }
.empty-state p { font-size: 13px; margin: 0; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

    @include('admin.layouts.sessionmessage')

    <a href="{{ route('all.employee.leaves') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to All Employee Leaves
    </a>

    @php
        $paid   = collect($balances)->firstWhere('leave_type_id', 1);
        $carry  = collect($balances)->firstWhere('leave_type_id', 2);
        $unpaid = collect($balances)->firstWhere('leave_type_id', 3);

        $fmt = fn($v) => rtrim(rtrim(number_format($v ?? 0, 2), '0'), '.');
    @endphp

    {{-- ══════════════════════════════════════════════════
         Employee Header
    ══════════════════════════════════════════════════ --}}
    <div class="emp-header-card">
        <div class="emp-avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="emp-header-info">
            <h2>Employee #{{ $employeeId }}</h2>
            <div class="emp-header-meta">
                <span><i class="fas fa-calendar-alt"></i> {{ count($leaveRequests) }} leave request{{ count($leaveRequests) != 1 ? 's' : '' }}</span>
                <span><i class="fas fa-wallet"></i> {{ count($balances) }} balance record{{ count($balances) != 1 ? 's' : '' }}</span>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         Balance Stat Cards
    ══════════════════════════════════════════════════ --}}
    <div class="row mb-1">

        <div class="col-xl-4 col-md-6 col-6">
            <div class="stat-card card-teal">
                <i class="fas fa-umbrella-beach bg-icon"></i>
                <div class="stat-label">Paid Leave</div>
                <div class="stat-number">{{ $fmt($paid['remaining'] ?? 0) }} / {{ $fmt($paid['total'] ?? 0) }}</div>
                <div class="stat-sub">Remaining / Total &middot; Used: {{ $fmt($paid['used'] ?? 0) }}</div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 col-6">
            <div class="stat-card card-blue">
                <i class="fas fa-calendar-plus bg-icon"></i>
                <div class="stat-label">Carryforward</div>
                <div class="stat-number">{{ $fmt($carry['remaining'] ?? 0) }} / {{ $fmt($carry['total'] ?? 0) }}</div>
                <div class="stat-sub">Remaining / Total &middot; Used: {{ $fmt($carry['used'] ?? 0) }}</div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 col-6">
            <div class="stat-card card-rose">
                <i class="fas fa-calendar-times bg-icon"></i>
                <div class="stat-label">Unpaid Leave</div>
                <div class="stat-number">{{ $fmt($unpaid['used'] ?? 0) }}</div>
                <div class="stat-sub">Days used</div>
            </div>
        </div>

    </div>{{-- /stat cards --}}

    {{-- ══════════════════════════════════════════════════
         Leave Balances Table
    ══════════════════════════════════════════════════ --}}
    <div class="dash-panel">
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-wallet"></i></span>
                <div>
                    <h3>Leave Balances</h3>
                    <div class="ph-sub">Current fiscal year balances</div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Leave Type</th>
                            <th>Year</th>
                            <th>Total</th>
                            <th>Used</th>
                            <th>Remaining</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($balances as $balance)
                            <tr>
                                <td><span class="type-badge">{{ $balance['type_name'] ?? '-' }}</span></td>
                                <td>{{ $balance['leave_year'] ?? '-' }}</td>
                                <td>{{ $fmt($balance['total'] ?? 0) }}</td>
                                <td>{{ $fmt($balance['used'] ?? 0) }}</td>
                                <td>{{ $fmt($balance['remaining'] ?? 0) }}</td>
                                <td>
                                    <span style="font-size:12px; color:#94A3B8;">
                                        {{ !empty($balance['updated_at']) ? \Carbon\Carbon::parse($balance['updated_at'])->format('d M Y, h:i A') : '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-wallet"></i>
                                        <p>No balance records found for this employee.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         Leave Requests Table
    ══════════════════════════════════════════════════ --}}
    <div class="dash-panel">
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-calendar-check"></i></span>
                <div>
                    <h3>Leave Requests</h3>
                    <div class="ph-sub">{{ count($leaveRequests) }} request{{ count($leaveRequests) != 1 ? 's' : '' }} total</div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Requested At</th>
                            <th>Duration</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaveRequests as $index => $lr)
                            @php
                                $status    = strtolower($lr['status'] ?? 'pending');
                                $pillClass = match($status) {
                                    'approved' => 's-approved',
                                    'pending'  => 's-pending',
                                    'rejected' => 's-rejected',
                                    default    => 's-default',
                                };

                                $days = $lr['leave_duration_days'] ?? null;
                                $half = $lr['leave_duration_type'] ?? null;

                                if ($days && $half) {
                                    $duration = ($days == 1 ? '1 Day' : $days . ' Days') . ' · ' . $half;
                                } elseif ($days) {
                                    $duration = $days == 1 ? '1 Day' : $days . ' Days';
                                } elseif ($half) {
                                    $duration = $half;
                                } else {
                                    $duration = 'Full Day';
                                }
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="type-badge">{{ $lr['type_name'] ?? '-' }}</span></td>
                                <td>{{ !empty($lr['start_date']) ? \Carbon\Carbon::parse($lr['start_date'])->format('d M Y') : '-' }}</td>
                                <td>{{ !empty($lr['end_date']) ? \Carbon\Carbon::parse($lr['end_date'])->format('d M Y') : '-' }}</td>
                                <td>{{ !empty($lr['requested_at']) ? \Carbon\Carbon::parse($lr['requested_at'])->format('d M Y') : '-' }}</td>
                                <td>
                                    <span style="font-size:12px; font-weight:600; color:#475569;">{{ $duration }}</span>
                                </td>
                                <td>
                                    <span style="font-size:12px; color:#64748B; max-width:160px; display:inline-block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $lr['reason'] ?? '-' }}">
                                        {{ $lr['reason'] ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="s-pill {{ $pillClass }}">{{ ucfirst($status) }}</span>
                                    @if($status === 'rejected' && !empty($lr['rejection_reason']))
                                        <div style="font-size:11px; color:#9F1239; margin-top:3px;">{{ $lr['rejection_reason'] }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times"></i>
                                        <p>No leave requests found for this employee.</p>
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
                Showing {{ count($leaveRequests) }} leave request{{ count($leaveRequests) != 1 ? 's' : '' }}
            </span>
        </div>
    </div>

</div>
@endsection