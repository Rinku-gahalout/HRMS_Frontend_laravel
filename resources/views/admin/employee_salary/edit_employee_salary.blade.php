@extends('admin.layouts.app')

@section('title', 'Edit Employee Salary')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-3 text-dark">Edit Employee Salary</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow-sm bg-dark text-light">
                    <div class="card-header bg-gradient-dark">
                        <h5 class="card-title mb-0"><i class="fas fa-edit"></i> Edit Salary</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('employee.salary.update', $salary['id']) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="employee_id" value="{{ $salary['employee_id'] }}">

                            <div class="mb-3">
                                <label class="form-label text-light">Employee Code</label>
                                <input type="text" class="form-control bg-secondary text-light"
                                    value="{{ $salary['employee_code'] }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-light">Employee Name</label>
                                <input type="text" class="form-control bg-secondary text-light"
                                    value="{{ $salary['employee_name'] }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-light">Salary (₹)</label>
                                <input type="number" step="0.01" name="salary"
                                    class="form-control bg-secondary text-light" value="{{ $salary['salary'] }}" required>
                            </div>

                            <div class="text-right">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update
                                    Salary</button>
                                <a href="{{ route('employee.salary')}}" class="btn btn-outline-light">Cancel</a>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
