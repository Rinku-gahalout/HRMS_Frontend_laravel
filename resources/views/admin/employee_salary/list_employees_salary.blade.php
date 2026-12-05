@extends('admin.layouts.app')

@section('title', 'Employees Salary')

@section('content')
<div class="container-fluid">
    @include('admin.layouts.sessionmessage')
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-3 text-dark">Employees Salary</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm bg-dark text-light">
                <div class="card-header bg-gradient-dark">
                    <h5 class="card-title mb-0"><i class="fas fa-money-bill-wave"></i> Salary List</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee Code</th>
                                <th>Name</th>
                                <th>Salary (₹)</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($salaries as $salary)
                                <tr>
                                    <td>{{ $salary['id'] }}</td>
                                    <td>{{ $salary['employee_code'] ?? 'N/A' }}</td>
                                    <td>{{ $salary['employee_name'] ?? 'N/A' }}</td>
                                    <td>{{ number_format((float)$salary['salary'], 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($salary['created_at'])->format('Y-m-d') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($salary['updated_at'])->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('employee.salary.edit',$salary['id']) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('employee.salary.delete',$salary['id'])}}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No salary records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('employee.salary.create')}}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Salary
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection