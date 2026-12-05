@extends('admin.layouts.app')

@section('title', 'Add New Employee')
@section('page-title', 'Add New Employee')

@push('styles')
<style>
/* =============================================
   Add Employee – Styles (matches HR Dashboard)
   ============================================= */

.content-wrapper { background: #F1F5F9 !important; }

/* ── Dashboard Panel ── */
.dash-panel {
    border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,.06);
    overflow: hidden; margin-bottom: 1.5rem; background: #fff;
}
.dash-panel .panel-header {
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; padding: 15px 20px; background: #fff;
    border-bottom: 1px solid #EEF2F7; flex-wrap: wrap;
}
.dash-panel .panel-header .ph-left { display: flex; align-items: center; gap: 12px; }
.dash-panel .panel-header .ph-icon {
    width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center;
    justify-content: center; font-size: 17px; color: #fff; flex-shrink: 0;
    background: linear-gradient(135deg, #4338CA, #6366F1);
}
.dash-panel .panel-header h3 { font-size: 17px; font-weight: 700; color: #0F172A; margin: 0; letter-spacing: -.01em; }
.dash-panel .panel-header .ph-sub { font-size: 14px; color: #94A3B8; margin-top: 1px; }

/* ── Form Body ── */
.form-body { padding: 24px 24px 8px; }

/* ── Section Divider ── */
.form-section-label {
    font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em;
    color: #94A3B8; padding: 0 0 10px; margin: 4px 0 18px;
    border-bottom: 1px solid #EEF2F7; display: flex; align-items: center; gap: 8px;
}
.form-section-label i { font-size: 13px; }

/* ── Field Controls ── */
.field-label {
    font-size: 13px; font-weight: 700; text-transform: uppercase;
    letter-spacing: .06em; color: #64748B; margin-bottom: 6px; display: block;
}
.field-label .req { color: #EF4444; margin-left: 2px; }

.field-control {
    border-radius: 9px; border: 1px solid #E2E8F0; font-size: 15px;
    padding: 9px 13px; color: #1E293B; width: 100%;
    transition: border-color .15s, box-shadow .15s;
    background: #fff;
}
.field-control:focus {
    border-color: #6366F1; box-shadow: 0 0 0 3px rgba(99,102,241,.12); outline: none;
}
textarea.field-control { resize: vertical; min-height: 88px; }

/* ── Radio Status Buttons ── */
.status-radio-group { display: flex; flex-wrap: wrap; gap: 8px; }
.status-radio-label {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 8px 14px; border-radius: 9px; border: 1px solid #E2E8F0;
    font-size: 15px; font-weight: 600; color: #475569; cursor: pointer;
    transition: border-color .15s, background .15s;
}
.status-radio-label input[type="radio"] { accent-color: #6366F1; width: 14px; height: 14px; }
.status-radio-label:has(input:checked) {
    border-color: #6366F1; background: #EEF2FF; color: #4338CA;
}

/* ── Bank Row ── */
.bank-row {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;
    padding: 14px 16px; background: #F8FAFC; border-radius: 10px;
    border: 1px solid #E8EEF5; margin-bottom: 10px;
}
@media (max-width: 768px) { .bank-row { grid-template-columns: 1fr 1fr; } }
@media (max-width: 480px) { .bank-row { grid-template-columns: 1fr; } }

/* ── Add Bank Button ── */
.btn-add-bank {
    background: #EEF2FF; color: #4338CA; border-radius: 9px; padding: 8px 16px;
    font-weight: 700; font-size: 14px; border: 1px dashed #A5B4FC;
    display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
    transition: background .15s;
}
.btn-add-bank:hover { background: #E0E7FF; }

/* ── Form Footer ── */
.form-footer {
    padding: 16px 24px; background: #FAFBFC;
    border-top: 1px solid #EEF2F7; display: flex;
    justify-content: flex-end; gap: 10px; flex-wrap: wrap;
}

/* ── Submit Button ── */
.btn-save {
    background: linear-gradient(135deg, #4338CA, #6366F1); color: #fff;
    border-radius: 10px; padding: 11px 28px; font-weight: 700; font-size: 16px;
    border: none; display: inline-flex; align-items: center; gap: 8px;
    cursor: pointer; transition: opacity .15s, transform .15s;
    box-shadow: 0 4px 14px rgba(99,102,241,.35);
}
.btn-save:hover { opacity: .9; transform: translateY(-1px); color: #fff; }

.btn-back {
    background: #F1F5F9; color: #475569; border-radius: 10px; padding: 11px 20px;
    font-weight: 700; font-size: 15px; border: none; display: inline-flex;
    align-items: center; gap: 6px; text-decoration: none; transition: background .15s;
}
.btn-back:hover { background: #E2E8F0; color: #334155; text-decoration: none; }

/* ── Validation Errors ── */
.alert-errors {
    margin: 16px 24px 0; padding: 13px 16px; border-radius: 10px;
    background: #FFF1F2; border: 1px solid #FECDD3; color: #9F1239; font-size: 15px;
}
.alert-errors ul { margin: 6px 0 0; padding-left: 18px; }
.alert-errors li { margin-bottom: 3px; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

    <div class="dash-panel">

        {{-- Panel Header --}}
        <div class="panel-header">
            <div class="ph-left">
                <span class="ph-icon"><i class="fas fa-user-plus"></i></span>
                <div>
                    <h3>Add New Employee</h3>
                    <div class="ph-sub">Fill in all required fields to create a new employee record</div>
                </div>
            </div>
            <a href="{{ route('employee')}}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert-errors">
                <strong><i class="fas fa-triangle-exclamation me-1"></i> Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('store.employee') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-body">

                {{-- ── Section 1: Basic Information ── --}}
                <div class="form-section-label">
                    <i class="fas fa-user"></i> Basic Information
                </div>
                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="field-label">Company <span class="req">*</span></label>
                        <select name="company_id" id="company_id" class="field-control" required>
                            <option value="">Select Company</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company['id'] }}" {{ old('company_id') == $company['id'] ? 'selected' : '' }}>
                                    {{ $company['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Employee Code <span class="req">*</span></label>
                        <input type="text" name="employee_code" value="{{ old('employee_code') }}"
                               placeholder="e.g. DA0001" class="field-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">First Name <span class="req">*</span></label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                               placeholder="First name" class="field-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                               placeholder="Last name" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Alternative Name</label>
                        <input type="text" name="alternative_name" value="{{ old('alternative_name') }}"
                               placeholder="Alternative name" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Email <span class="req">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="email@example.com" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Password <span class="req">*</span></label>
                        <input type="password" name="password"
                               placeholder="Enter password" class="field-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Phone Number</label>
                        <input type="text" name="primary_phone" value="{{ old('primary_phone') }}"
                               placeholder="Primary phone" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Department <span class="req">*</span></label>
                        <select name="department_id" id="department_id" class="field-control" required>
                            <option value="">Select Department</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Designation</label>
                        <input type="text" name="designation" value="{{ old('designation') }}"
                               placeholder="e.g. Software Engineer" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Joining Date</label>
                        <input type="date" name="joining_date" value="{{ old('joining_date') }}" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Shift <span class="req">*</span></label>
                        <select name="shift_id" class="field-control" required>
                            <option value="">Select Shift</option>
                            @foreach ($shifts as $shift)
                                <option value="{{ $shift['id'] }}" {{ old('shift_id') == $shift['id'] ? 'selected' : '' }}>
                                    {{ $shift['shift_name'] }} ({{ $shift['start_time'] }} – {{ $shift['end_time'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Role <span class="req">*</span></label>
                        <select name="role" class="field-control" required>
                            <option value="">Select Role</option>
                            <option value="Admin"         {{ old('role') == 'Admin'         ? 'selected' : '' }}>Admin</option>
                            <option value="HR"            {{ old('role') == 'HR'            ? 'selected' : '' }}>HR</option>
                            <option value="Team-Leader"   {{ old('role') == 'Team-Leader'   ? 'selected' : '' }}>Team Leader</option>
                            <option value="Employee"      {{ old('role') == 'Employee'      ? 'selected' : '' }}>Employee</option>
                            <option value="Night-Manager" {{ old('role') == 'Night-Manager' ? 'selected' : '' }}>Night Manager</option>
                        </select>
                    </div>

                </div>

                {{-- ── Section 2: Contact & Family ── --}}
                <div class="form-section-label">
                    <i class="fas fa-people-group"></i> Contact &amp; Family Details
                </div>
                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="field-label">Father's Name</label>
                        <input type="text" name="father_name" value="{{ old('father_name') }}"
                               placeholder="Father's name" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Mother's Name</label>
                        <input type="text" name="mother_name" value="{{ old('mother_name') }}"
                               placeholder="Mother's name" class="field-control">
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Alternate Phone</label>
                        <input type="text" name="alternate_phone" value="{{ old('alternate_phone') }}"
                               placeholder="Alternate phone" class="field-control">
                    </div>

                </div>

                {{-- ── Section 3: Address & Status ── --}}
                <div class="form-section-label">
                    <i class="fas fa-location-dot"></i> Address &amp; Status
                </div>
                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="field-label">Current Address</label>
                        <textarea name="current_address" class="field-control"
                                  placeholder="Write current address">{{ old('current_address') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Permanent Address</label>
                        <textarea name="permanent_address" class="field-control"
                                  placeholder="Write permanent address">{{ old('permanent_address') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Employment Status</label>
                        <div class="status-radio-group">
                            <label class="status-radio-label">
                                <input type="radio" name="status" value="active"
                                       {{ old('status', 'active') == 'active' ? 'checked' : '' }}>
                                Active
                            </label>
                            <label class="status-radio-label">
                                <input type="radio" name="status" value="inactive"
                                       {{ old('status') == 'inactive' ? 'checked' : '' }}>
                                Inactive
                            </label>
                            <label class="status-radio-label">
                                <input type="radio" name="status" value="notice-period"
                                       {{ old('status') == 'notice-period' ? 'checked' : '' }}>
                                Notice Period
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="field-label">Last Working Day</label>
                        <input type="date" name="last_working_day" value="{{ old('last_working_day') }}" class="field-control">
                    </div>

                </div>

                {{-- ── Section 4: Bank Details ── --}}
                <div class="form-section-label">
                    <i class="fas fa-building-columns"></i> Bank Details
                </div>

                <div id="bank-details-wrapper" class="mb-3">
                    <div class="bank-row">
                        <div>
                            <label class="field-label">Bank Name</label>
                            <input type="text" name="bank_name[]" placeholder="e.g. HDFC Bank" class="field-control">
                        </div>
                        <div>
                            <label class="field-label">IFSC Code</label>
                            <input type="text" name="ifsc_code[]" placeholder="e.g. HDFC0001234" class="field-control">
                        </div>
                        <div>
                            <label class="field-label">Account Number</label>
                            <input type="text" name="account_number[]" placeholder="Account number" class="field-control">
                        </div>
                        <div>
                            <label class="field-label">Aadhaar Number</label>
                            <input type="text" name="aadhaar_number[]" placeholder="12-digit Aadhaar" class="field-control">
                        </div>
                        <div>
                            <label class="field-label">PAN Number</label>
                            <input type="text" name="pan_number[]" placeholder="e.g. ABCDE1234F" class="field-control">
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-add-bank mb-2" onclick="addBankDetail()">
                    <i class="fas fa-plus"></i> Add Another Bank
                </button>

            </div>{{-- /form-body --}}

            <div class="form-footer">
                <a href="{{ route('employee')}}" class="btn-back">
                    <i class="fas fa-xmark"></i> Cancel
                </a>
                <button type="submit" class="btn-save">
                    <i class="fas fa-floppy-disk"></i> Save Employee
                </button>
            </div>

        </form>
    </div>{{-- /dash-panel --}}

</div>

<script>
    const allDepartments    = @json($departments);
    const companyDropdown   = document.getElementById('company_id');
    const departmentDropdown = document.getElementById('department_id');

    companyDropdown.addEventListener('change', function () {
        const companyId = parseInt(this.value);
        departmentDropdown.innerHTML = '<option value="">Select Department</option>';
        allDepartments
            .filter(d => d.company_id === companyId)
            .forEach(dept => {
                const opt = document.createElement('option');
                opt.value = dept.id;
                opt.textContent = dept.name;
                departmentDropdown.appendChild(opt);
            });
    });

    function addBankDetail() {
        const wrapper = document.getElementById('bank-details-wrapper');
        const div = document.createElement('div');
        div.className = 'bank-row';
        div.innerHTML = `
            <div>
                <label class="field-label">Bank Name</label>
                <input type="text" name="bank_name[]" placeholder="e.g. HDFC Bank" class="field-control">
            </div>
            <div>
                <label class="field-label">IFSC Code</label>
                <input type="text" name="ifsc_code[]" placeholder="e.g. HDFC0001234" class="field-control">
            </div>
            <div>
                <label class="field-label">Account Number</label>
                <input type="text" name="account_number[]" placeholder="Account number" class="field-control">
            </div>
            <div>
                <label class="field-label">Aadhaar Number</label>
                <input type="text" name="aadhaar_number[]" placeholder="12-digit Aadhaar" class="field-control">
            </div>
            <div>
                <label class="field-label">PAN Number</label>
                <input type="text" name="pan_number[]" placeholder="e.g. ABCDE1234F" class="field-control">
            </div>`;
        wrapper.appendChild(div);
    }
</script>
@endsection