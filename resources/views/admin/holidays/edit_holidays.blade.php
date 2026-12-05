@extends('admin.layouts.app')

@section('title', 'Edit Holiday')
@section('page-title', 'Edit Holiday')

@push('styles')
<style>
.content-wrapper { background: #F1F5F9 !important; }

.page-shell {
    padding: 8px 0 18px;
}
.form-shell {
    max-width: 760px;
    margin: 0 auto;
}
.form-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}
.form-header {
    padding: 20px 24px;
    background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.form-title {
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}
.form-caption {
    font-size: 13px;
    color: rgba(255,255,255,0.86);
    margin-top: 4px;
}
.form-pill {
    background: rgba(255,255,255,0.16);
    border: 1px solid rgba(255,255,255,0.24);
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}
.form-body {
    padding: 24px;
}
.form-grid {
    display: grid;
    gap: 16px;
}
.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #334155;
    font-weight: 600;
    font-size: 13px;
}
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0 13px;
    border: 1.5px solid #E2E8F0;
    border-radius: 10px;
    color: #0F172A;
    background: #fff;
    font-size: 14px;
    transition: all 0.2s ease;
}
.form-group input,
.form-group select {
    height: 42px;
}
.form-group textarea {
    min-height: 110px;
    padding-top: 10px;
    resize: vertical;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #6366F1;
    outline: none;
    box-shadow: 0 0 0 3px rgba(99,102,241,.12);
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
    background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
    color: #fff;
}
.btn-cancel:hover,
.btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    text-decoration: none;
}
@media (max-width: 768px) {
    .form-actions {
        flex-direction: column-reverse;
    }
    .btn-cancel,
    .btn-submit {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush

@section('content')
<div class="page-shell">
    <div class="form-shell">
        <div class="form-card">
            <div class="form-header">
                <div>
                    <div class="form-title">
                        <i class="fas fa-calendar-check"></i> Edit Holiday
                    </div>
                    <div class="form-caption">Modify the details of the existing holiday entry.</div>
                </div>
                <span class="form-pill">Update</span>
            </div>

            <div class="form-body">
                <form action="{{ route('holidays.update', $holiday['id']) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name"><i class="fas fa-sun me-1"></i> Holiday Name</label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $holiday['name']) }}"
                                   placeholder="Enter holiday name" required>
                        </div>

                        <div class="form-group">
                            <label for="date"><i class="fas fa-calendar me-1"></i> Date</label>
                            <input type="date" id="date" name="date"
                                   value="{{ old('date', \Carbon\Carbon::parse($holiday['date'])->format('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="holiday_type"><i class="fas fa-tag me-1"></i> Holiday Type</label>
                            <select id="holiday_type" name="holiday_type" required>
                                <option value="PUBLIC" {{ $holiday['holiday_type'] === 'PUBLIC' ? 'selected' : '' }}>Public</option>
                                <option value="RELIGIOUS" {{ $holiday['holiday_type'] === 'RELIGIOUS' ? 'selected' : '' }}>Religious</option>
                                <option value="NATIONAL" {{ $holiday['holiday_type'] === 'NATIONAL' ? 'selected' : '' }}>National</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="description"><i class="fas fa-align-left me-1"></i> Description</label>
                            <textarea id="description" name="description" placeholder="Enter holiday description">{{ old('description', $holiday['description']) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="is_active"><i class="fas fa-circle me-1"></i> Status</label>
                            <select id="is_active" name="is_active" required>
                                <option value="1" {{ $holiday['is_active'] ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$holiday['is_active'] ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('holidays.list') }}" class="btn-cancel"><i class="fas fa-times"></i> Cancel</a>
                        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Update Holiday</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
