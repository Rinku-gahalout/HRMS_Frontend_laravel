@extends('admin.layouts.app')

@section('title', 'Past Employees')
@section('page-title', 'Past Employees')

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
    .action-btn { width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #fff; border: none; text-decoration: none; margin-right: 5px; }
    .action-view { background: #4F46E5; }
    .action-attendance { background: #0F766E; }
    .empty-state { text-align: center; padding: 50px 20px; color: #94A3B8; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <div class="dash-panel">
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-user-slash"></i></span>
                <div>
                    <h3>Past Employees</h3>
                    <div class="ph-sub">Employees who have left the company</div>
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
                            <th>Joining Date</th>
                            <th>Last Working Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $index => $emp)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ trim(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? '')) }}</td>
                                <td>{{ $emp['employee_code'] ?? 'N/A' }}</td>
                                <td>{{ !empty($emp['date_of_joining']) ? \Carbon\Carbon::parse($emp['date_of_joining'])->format('d M Y') : 'N/A' }}</td>
                                <td>{{ !empty($emp['last_working_day'] ?? $emp['last_working_date'] ?? null) ? \Carbon\Carbon::parse($emp['last_working_day'] ?? $emp['last_working_date'])->format('d M Y') : 'N/A' }}</td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('employee.detail', $emp['id']) }}" class="action-btn action-view" title="View Employee">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('past.employee.attendance', ['id' => $emp['id']]) }}" class="action-btn action-attendance" title="Past Attendance">
                                        <i class="fas fa-calendar-alt"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-user-slash"></i>
                                        <p>No past employees found</p>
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
