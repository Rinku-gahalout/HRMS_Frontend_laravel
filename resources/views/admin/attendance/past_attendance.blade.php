@extends('admin.layouts.app')

@section('title', 'Past Attendance')
@section('page-title', 'Past Attendance')

@push('styles')
<style>
    .content-wrapper { background: #F1F5F9 !important; }
    .dash-panel { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,.06); overflow: hidden; margin-bottom: 1.5rem; background: #fff; }
    .panel-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 15px 20px; background: #fff; border-bottom: 1px solid #EEF2F7; flex-wrap: wrap; }
    .ph-left { display: flex; align-items: center; gap: 12px; }
    .ph-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 17px; color: #fff; flex-shrink: 0; background: linear-gradient(135deg, #4338CA, #6366F1); }
    .data-table { width: 100%; margin: 0; border-collapse: collapse; font-size: 15px; }
    .data-table thead th { background: #F8FAFC; border-bottom: 1px solid #E8EEF5; padding: 11px 16px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: #64748B; white-space: nowrap; }
    .data-table tbody td { padding: 11px 16px; border-bottom: 1px solid #F1F5F9; color: #334155; vertical-align: middle; }
    .action-btn { width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; border: none; text-decoration: none; margin-right: 5px; background: #0F766E; }
    .empty-state { text-align: center; padding: 50px 20px; color: #94A3B8; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <div class="dash-panel">
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-calendar-check"></i></span>
                <div>
                    <h3>Past Attendance</h3>
                    <div class="ph-sub">Attendance from the selected month</div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Employee Code</th>
                            <th>Company</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row['employee_name'] ?? 'N/A' }}</td>
                                <td>{{ $row['employee_code'] ?? 'N/A' }}</td>
                                <td>{{ $row['company_name'] ?? 'N/A' }}</td>
                                <td>{{ $row['status'] ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('past.employee.attendance', ['id' => $row['employee_id'], 'month' => $month, 'year' => $year]) }}" class="action-btn" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times"></i>
                                        <p>No past attendance found for this month</p>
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
@endsection
