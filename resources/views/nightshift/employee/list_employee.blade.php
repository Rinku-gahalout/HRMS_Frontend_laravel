@extends('admin.layouts.app')

@section('title', 'Employees')

@section('content')

@php
    $role = session('user.role');

    $isNight     = $role === 'night-manager';
    $listRoute   = $isNight ? 'night.employee' : 'employee';
    $detailRoute = $isNight ? 'night.employee.detail' : 'employee.detail';

    $currentPage = (int) ($pagination['page'] ?? 1);
    $totalPages  = (int) ($pagination['totalPages'] ?? 1);
    $limit       = (int) ($pagination['limit'] ?? 10);
    $total       = (int) ($pagination['total'] ?? count($employees));

    $start = ($currentPage - 1) * $limit + 1;
    $end   = $total > 0 ? min($start + count($employees) - 1, $total) : 0;

    // Windowed page numbers (current +/- 2)
    $windowStart = max($currentPage - 2, 1);
    $windowEnd   = min($currentPage + 2, $totalPages);
@endphp

<div class="employees-page">

    @include('admin.layouts.sessionmessage')

    <!-- Employee Count Box -->
    <div class="employee-count-box d-flex justify-content-between align-items-center mb-4 p-3">

        <div>
            <h2 class="mb-0">{{ $total }}</h2>
            <p class="mb-0">{{ $isNight ? 'Evening & Night Shift Employees' : 'Total Employees' }}</p>
        </div>

        <div>
            @if(!$isNight)
                <a href="{{ route('create.employee') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i>
                    Add Employee
                </a>
            @endif
        </div>

    </div>

    <!-- Employee Table -->
    <div class="table-responsive">

        <table class="table table-striped table-bordered align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Designation</th>
                    <th>Joining Date</th>
                    <th>Status</th>
                    <th width="100" class="text-center">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($employees as $index => $emp)

                    @php
                        $status   = strtolower($emp['status'] ?? 'active');
                        $fullName = trim(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? ''));
                    @endphp

                    <tr>

                        <td>{{ $start + $index }}</td>

                        <td>{{ $emp['employee_code'] ?? 'N/A' }}</td>

                        <td>{{ $fullName !== '' ? $fullName : 'N/A' }}</td>

                        <td>{{ $emp['email'] ?? 'N/A' }}</td>

                        <td>{{ $emp['designation'] ?? 'N/A' }}</td>

                        <td>
                            @if(!empty($emp['date_of_joining']))
                                {{ \Carbon\Carbon::parse($emp['date_of_joining'])->format('d M Y') }}
                            @else
                                N/A
                            @endif
                        </td>

                        <td>
                            <span class="status-item {{ $status }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>

                        <td class="text-center">

                            {{-- VIEW --}}
                            <a href="{{ route($detailRoute, $emp['id']) }}"
                               class="btn btn-info btn-sm"
                               title="View">
                                <i class="fas fa-eye"></i>
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center">
                            No employees found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    @if($totalPages > 1)

        <div class="mt-3">

            <p class="text-center text-muted small mb-2">
                Showing {{ $start }} to {{ $end }} of {{ $total }} employees
            </p>

            <nav aria-label="Employee pagination">

                <ul class="pagination justify-content-center flex-wrap">

                    {{-- Previous --}}
                    <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                        <a class="page-link"
                           href="{{ $currentPage > 1 ? route($listRoute, ['page' => $currentPage - 1]) : '#' }}">
                            &laquo;
                        </a>
                    </li>

                    {{-- First page --}}
                    @if($windowStart > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ route($listRoute, ['page' => 1]) }}">1</a>
                        </li>

                        @if($windowStart > 2)
                            <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                        @endif
                    @endif

                    {{-- Page window --}}
                    @for($i = $windowStart; $i <= $windowEnd; $i++)
                        <li class="page-item {{ $i === $currentPage ? 'active' : '' }}">
                            <a class="page-link" href="{{ route($listRoute, ['page' => $i]) }}">{{ $i }}</a>
                        </li>
                    @endfor

                    {{-- Last page --}}
                    @if($windowEnd < $totalPages)
                        @if($windowEnd < $totalPages - 1)
                            <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                        @endif

                        <li class="page-item">
                            <a class="page-link" href="{{ route($listRoute, ['page' => $totalPages]) }}">{{ $totalPages }}</a>
                        </li>
                    @endif

                    {{-- Next --}}
                    <li class="page-item {{ $currentPage >= $totalPages ? 'disabled' : '' }}">
                        <a class="page-link"
                           href="{{ $currentPage < $totalPages ? route($listRoute, ['page' => $currentPage + 1]) : '#' }}">
                            &raquo;
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    @endif

</div>

@endsection