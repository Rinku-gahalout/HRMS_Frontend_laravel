@extends('admin.layouts.app')

@section('title', 'Add Employee Salary')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-3 text-dark">Add Employee Salary</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm bg-dark text-light">
                <div class="card-header bg-gradient-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-plus-circle"></i> Create Employee Salary
                    </h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('employee.salary.store')}}">
                        @csrf

                        {{-- Select Employee --}}
                        <div class="mb-3">
                            <label for="employee_id" class="form-label text-light">Select Employee</label>
                            <select id="employee_id" name="employee_id" class="form-control bg-secondary text-light" required>
                                <option value="">-- Select Employee --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp['id'] }}"
                                        data-code="{{ $emp['employee_code'] }}"
                                        data-name="{{ $emp['first_name'] }} {{ $emp['last_name'] }}">
                                        {{ $emp['employee_code'] }} - {{ $emp['first_name'] }} {{ $emp['last_name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Employee Code --}}
                        <div class="mb-3">
                            <label class="form-label text-light">Employee Code</label>
                            <input type="text" id="employee_code" class="form-control bg-secondary text-light" readonly>
                        </div>

                        {{-- Employee Name --}}
                        <div class="mb-3">
                            <label class="form-label text-light">Employee Name</label>
                            <input type="text" id="employee_name" class="form-control bg-secondary text-light" readonly>
                        </div>

                        {{-- Salary --}}
                        <div class="mb-3">
                            <label for="salary" class="form-label text-light">Salary (₹)</label>
                            <input type="number" step="0.01" name="salary" id="salary" class="form-control bg-secondary text-light" placeholder="Enter Salary" required>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Salary
                            </button>
                            <a href="{{ route('employee.salary')}}" class="btn btn-outline-light">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script to auto-fill employee code and name --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectEmployee = document.getElementById('employee_id');
    const empCode = document.getElementById('employee_code');
    const empName = document.getElementById('employee_name');

    selectEmployee.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        empCode.value = selected.getAttribute('data-code') || '';
        empName.value = selected.getAttribute('data-name') || '';
    });
});
</script>
@endsection
