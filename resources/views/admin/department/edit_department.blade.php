@extends('admin.layouts.app')

@section('title', 'Edit Department')
@section('page-title', 'Edit Department')

@push('styles')
<style>
.content-wrapper { background: #F8FAFC !important; }

.department-container {
    padding: 8px 0 18px;
    margin: 0px auto;
}
.form-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    overflow: hidden;
    max-width: 760px;
    margin: 0 auto;
}
.form-header {
    padding: 20px 24px;
    background: linear-gradient(135deg, #334155 0%, #64748B 100%);
    color: #fff;
}
.form-header h2 {
    margin: 0 0 4px;
    font-size: 20px;
    font-weight: 700;
}
.form-header p {
    margin: 0;
    font-size: 13px;
    opacity: .95;
    color: #ffffff;
}
.form-body {
    padding: 24px;
}
.form-group {
    margin-bottom: 16px;
}
.form-group label {
    display: block;
    margin-bottom: 7px;
    font-weight: 600;
    color: #334155;
    font-size: 13px;
}
.form-group input,
.form-group select {
    width: 100%;
    height: 42px;
    padding: 0 13px;
    border: 1.5px solid #E2E8F0;
    border-radius: 10px;
    color: #0F172A;
    background: #fff;
    font-size: 14px;
}
.form-group input:focus,
.form-group select:focus {
    border-color: #64748B;
    outline: none;
    box-shadow: 0 0 0 3px rgba(100,116,139,.12);
}
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}
.btn-cancel,
.btn-submit {
    border: none;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    transition: transform .15s ease, box-shadow .15s ease;
}
.btn-cancel {
    background: #F1F5F9;
    color: #475569;
}
.btn-submit {
    background: linear-gradient(135deg, #334155 0%, #64748B 100%);
    color: #fff;
}
.btn-cancel:hover,
.btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    text-decoration: none;
}
</style>
@endpush

@section('content')
<div class="department-container">
    @include('admin.layouts.sessionmessage')

    <div class="form-card">
        <div class="form-header">
            <i class="fas fa-sitemap"></i>
            <h2>Edit Department</h2>
            <p>Update department details below.</p>
        </div>

        <div class="form-body">
            <form action="{{ route('update.department', $department['id']) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="company_id"><i class="fas fa-building"></i> Select Company</label>
                    <select name="company_id" id="company_id" required>
                        <option value="">-- Select Company --</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company['id'] }}" {{ $department['company_id'] == $company['id'] ? 'selected' : '' }}>
                                {{ $company['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="name"><i class="fas fa-sitemap"></i> Department Name</label>
                    <input type="text" name="name" id="name" value="{{ $department['name'] }}" required>
                </div>

                <div class="form-group">
                    <label for="code"><i class="fas fa-code"></i> Department Code</label>
                    <input type="text" name="code" id="code" value="{{ $department['code'] }}" required>
                </div>

                <div class="form-actions">
                    <a href="{{ route('department.list') }}" class="btn-cancel"><i class="fas fa-times"></i> Cancel</a>
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Update Department</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
