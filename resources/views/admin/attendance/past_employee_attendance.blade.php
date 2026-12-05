@extends('admin.layouts.app')

@section('title', 'Past Employee Attendance')
@section('page-title', 'Past Employee Attendance')

@push('styles')
<style>
    .content-wrapper { background: #F1F5F9 !important; }
    .dash-panel { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,.06); overflow: hidden; margin-bottom: 1.5rem; background: #fff; }
    .panel-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 15px 20px; background: #fff; border-bottom: 1px solid #EEF2F7; flex-wrap: wrap; }
    .ph-left { display: flex; align-items: center; gap: 12px; }
    .ph-icon { width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 17px; color: #fff; flex-shrink: 0; background: linear-gradient(135deg, #4338CA, #6366F1); }
    .month-block { padding: 18px 20px; border-bottom: 1px solid #EEF2F7; }
    .month-block:last-child { border-bottom: none; }
    .month-title { font-size: 16px; font-weight: 700; color: #0F172A; margin-bottom: 12px; }
    .data-table { width: 100%; margin: 0; border-collapse: collapse; font-size: 15px; }
    .data-table thead th { background: #F8FAFC; border-bottom: 1px solid #E8EEF5; padding: 11px 16px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: #64748B; white-space: nowrap; }
    .data-table tbody td { padding: 11px 16px; border-bottom: 1px solid #F1F5F9; color: #334155; vertical-align: middle; }
    .empty-state { text-align: center; padding: 24px 20px; color: #94A3B8; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <div class="dash-panel">
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-calendar-alt"></i></span>
                <div>
                    <h3>{{ $employee['first_name'] ?? '' }} {{ $employee['last_name'] ?? '' }}</h3>
                    <div class="ph-sub">
                        @if(!empty($lastWorkingDate))
                            Last working date: {{ \Carbon\Carbon::parse($lastWorkingDate)->format('d M Y') }}
                        @else
                            Attendance for the last relevant months
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            @forelse ($monthGroups as $group)
                <div class="month-block">
                    <div class="month-title">{{ $group['label'] }}</div>
                    @if (count($group['attendances']) > 0)
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($group['attendances'] as $entry)
                                        <tr>
                                            <td>{{ !empty($entry['date']) ? \Carbon\Carbon::parse($entry['date'])->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ $entry['status'] ?? 'N/A' }}</td>
                                            <td>{{ $entry['check_in'] ?? 'N/A' }}</td>
                                            <td>{{ $entry['check_out'] ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p>No attendance found for this month</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>No attendance data found</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
