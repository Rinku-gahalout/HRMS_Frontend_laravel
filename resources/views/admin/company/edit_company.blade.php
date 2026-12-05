@extends('admin.layouts.app')

@section('title', 'Edit Company')
@section('page-title', 'Edit Company')

@push('styles')

<style>
html,
body {
    max-width: 100%;
    overflow-x: hidden;
}

.content-wrapper {
    background: #F1F5F9 !important;
    max-width: 100%;
    overflow-x: hidden;
}

.company-form-page {
    width: 100%;
    max-width: 100%;
    padding: 8px 12px 18px;
    overflow-x: hidden;
}

.form-wrapper {
    width: 100%;
    max-width: 760px;
    margin: 0 auto;
}

.form-card {
    width: 100%;
    max-width: 100%;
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
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-header i {
    flex-shrink: 0;
}

.form-body {
    padding: 24px;
}

.form-group {
    margin-bottom: 16px;
}

.form-group:last-of-type {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #334155;
    font-weight: 600;
    font-size: 13px;
    line-height: 1.4;
}

.form-group label i {
    width: 16px;
    color: #6366F1;
    margin-right: 3px;
}

.form-group input {
    display: block;
    width: 100%;
    max-width: 100%;
    height: 42px;
    padding: 0 13px;
    border: 1.5px solid #E2E8F0;
    border-radius: 10px;
    color: #0F172A;
    background: #fff;
    font-size: 14px;
    outline: none;
    box-sizing: border-box;
    transition: border-color .15s ease, box-shadow .15s ease;
}

.form-group input::placeholder {
    color: #94A3B8;
}

.form-group input:hover {
    border-color: #CBD5E1;
}

.form-group input:focus {
    border-color: #6366F1;
    outline: none;
    box-shadow: 0 0 0 3px rgba(99,102,241,.12);
}

.form-group input.is-invalid {
    border-color: #EF4444;
}

.form-group input.is-invalid:focus {
    border-color: #EF4444;
    box-shadow: 0 0 0 3px rgba(239,68,68,.10);
}

.field-error {
    margin-top: 5px;
    color: #DC2626;
    font-size: 11.5px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.form-top-message {
    margin-bottom: 18px;
    padding: 11px 13px;
    border-radius: 9px;
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.form-top-message.error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
}

.form-top-message ul {
    margin: 0;
    padding-left: 18px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    margin-top: 22px;
    flex-wrap: wrap;
}

.btn-cancel,
.btn-submit {
    min-height: 40px;
    border: none;
    border-radius: 10px;
    padding: 9px 14px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease;
}

.btn-cancel {
    background: #F1F5F9;
    color: #475569;
}

.btn-submit {
    background: linear-gradient(135deg, #4338CA 0%, #6366F1 100%);
    color: #fff;
    box-shadow: 0 2px 7px rgba(67,56,202,.20);
}

.btn-cancel:hover,
.btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    text-decoration: none;
}

.btn-submit:hover {
    color: #fff;
}

.btn-cancel:hover {
    color: #334155;
}

@media (max-width: 767.98px) {
    .company-form-page {
        padding: 6px 8px 15px;
    }

    .form-wrapper {
        max-width: 100%;
    }

    .form-card {
        border-radius: 13px;
    }

    .form-header {
        padding: 15px 16px;
        font-size: 15px;
        gap: 8px;
    }

    .form-body {
        padding: 18px 16px;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-group label {
        font-size: 12px;
        margin-bottom: 6px;
    }

    .form-group input {
        height: 41px;
        padding: 0 11px;
        font-size: 13px;
        border-radius: 9px;
    }

    .form-actions {
        justify-content: stretch;
        gap: 8px;
        margin-top: 20px;
    }

    .btn-cancel,
    .btn-submit {
        flex: 1 1 0;
        min-width: 0;
        padding: 9px 10px;
        font-size: 12px;
    }
}

@media (max-width: 575.98px) {
    .company-form-page {
        padding: 5px 5px 12px;
    }

    .form-card {
        border-radius: 11px;
    }

    .form-header {
        padding: 14px;
        font-size: 14px;
    }

    .form-body {
        padding: 16px 13px;
    }

    .form-group {
        margin-bottom: 13px;
    }

    .form-group label {
        font-size: 11.5px;
    }

    .form-group input {
        height: 40px;
        font-size: 12.5px;
    }

    .form-actions {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
    }

    .btn-cancel,
    .btn-submit {
        width: 100%;
        flex: none;
        min-height: 40px;
        font-size: 12px;
    }
}
</style>

@endpush

@section('content')

<div class="company-form-page">

@include('admin.layouts.sessionmessage')

<div class="form-wrapper">
    <div class="form-card">

        <div class="form-header">
            <i class="fas fa-building"></i>
            <span>Edit Company</span>
        </div>

        <div class="form-body">

            @if ($errors->any())
                <div class="form-top-message error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('company.update', $company['id']) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">
                        <i class="fas fa-building"></i>
                        Company Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $company['name'] ?? '') }}"
                        placeholder="Enter company name"
                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                        autocomplete="organization"
                        required
                    >

                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="code">
                        <i class="fas fa-barcode"></i>
                        Company Code
                    </label>

                    <input
                        type="text"
                        name="code"
                        id="code"
                        value="{{ old('code', $company['code'] ?? '') }}"
                        placeholder="Enter company code"
                        class="{{ $errors->has('code') ? 'is-invalid' : '' }}"
                        autocomplete="off"
                        required
                    >

                    @error('code')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">
                        <i class="fas fa-map-marker-alt"></i>
                        Address
                    </label>

                    <input
                        type="text"
                        name="address"
                        id="address"
                        value="{{ old('address', $company['address'] ?? '') }}"
                        placeholder="Enter company address"
                        class="{{ $errors->has('address') ? 'is-invalid' : '' }}"
                        autocomplete="street-address"
                        required
                    >

                    @error('address')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="established">
                        <i class="fas fa-calendar-alt"></i>
                        Established Year
                    </label>

                    <input
                        type="number"
                        name="established"
                        id="established"
                        min="1900"
                        max="{{ date('Y') }}"
                        value="{{ old('established', $company['established'] ?? '') }}"
                        placeholder="YYYY"
                        class="{{ $errors->has('established') ? 'is-invalid' : '' }}"
                        inputmode="numeric"
                        required
                    >

                    @error('established')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">

                    <a
                        href="{{ route('company.list') }}"
                        class="btn-cancel"
                    >
                        <i class="fas fa-times"></i>
                        <span>Cancel</span>
                    </a>

                    <button
                        type="submit"
                        class="btn-submit"
                    >
                        <i class="fas fa-pen"></i>
                        <span>Update Company</span>
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>

</div>
@endsection
