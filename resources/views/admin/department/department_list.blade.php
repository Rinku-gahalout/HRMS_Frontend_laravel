@extends('admin.layouts.app')

@section('title', 'Departments')
@section('page-title', 'Departments')

@push('styles')

<style>
html,
body {
    max-width: 100%;
    overflow-x: hidden;
}

.content-wrapper {
    background: #F8FAFC !important;
    max-width: 100%;
    overflow-x: hidden;
}

.department-wrapper {
    width: 100%;
    max-width: 100%;
    padding: 8px 12px 18px;
    overflow-x: hidden;
}

.department-card {
    width: 100%;
    max-width: 100%;
    background: #fff;
    border-radius: 16px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}

.department-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 18px 22px;
    background: linear-gradient(135deg, #334155 0%, #64748B 100%);
    color: #fff;
    flex-wrap: wrap;
}

.department-header-left {
    min-width: 0;
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
}

.department-header-left i {
    flex-shrink: 0;
}

.btn-add {
    border: none;
    background: #fff;
    color: #334155;
    padding: 9px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: transform .15s ease, box-shadow .15s ease;
}

.btn-add:hover {
    color: #334155;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    text-decoration: none;
}

.department-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

.department-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: auto;
}

.department-table thead th {
    background: #F8FAFC;
    color: #475569;
    padding: 14px 16px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    border-bottom: 1px solid #E2E8F0;
    white-space: nowrap;
}

.department-table tbody td {
    padding: 14px 16px;
    border-bottom: 1px solid #F1F5F9;
    font-size: 13px;
    color: #334155;
    vertical-align: middle;
}

.department-table tbody tr:hover td {
    background: #F8FAFC;
}

.department-name,
.department-code,
.department-company,
.department-created {
    overflow-wrap: anywhere;
    word-break: break-word;
}

.department-name {
    color: #0F172A;
    font-weight: 600;
}

.department-code {
    display: inline-block;
    max-width: 100%;
    padding: 3px 8px;
    border-radius: 6px;
    background: #F1F5F9;
    color: #334155;
    font-family: 'Courier New', monospace;
    font-size: 11.5px;
    font-weight: 700;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.action-group {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.action-group form {
    display: inline-flex;
    margin: 0;
}

.btn-action {
    border: none;
    border-radius: 8px;
    padding: 7px 10px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: opacity .15s ease, transform .15s ease;
}

.btn-action:hover {
    opacity: .92;
    transform: translateY(-1px);
    text-decoration: none;
}

.btn-edit {
    background: #E2E8F0;
    color: #334155;
}

.btn-edit:hover {
    color: #334155;
}

.btn-delete {
    background: linear-gradient(135deg, #334155 0%, #64748B 100%);
    color: #fff;
}

.btn-delete:hover {
    color: #fff;
}

.empty-state {
    text-align: center;
    color: #64748B;
    padding: 30px 15px !important;
    font-size: 14px;
}

.empty-state i {
    display: block;
    font-size: 30px;
    margin-bottom: 10px;
    opacity: .45;
}

@media (max-width: 991.98px) {
    .department-wrapper {
        padding-left: 8px;
        padding-right: 8px;
    }

    .department-table thead th,
    .department-table tbody td {
        padding-left: 12px;
        padding-right: 12px;
    }
}

@media (max-width: 767.98px) {
    .department-wrapper {
        padding: 6px 8px 15px;
    }

    .department-card {
        border-radius: 13px;
    }

    .department-header {
        padding: 14px;
        gap: 10px;
    }

    .department-header-left {
        font-size: 14px;
    }

    .btn-add {
        padding: 7px 10px;
        font-size: 11px;
        border-radius: 8px;
    }

    .department-table-wrap {
        overflow-x: hidden !important;
    }

    .department-table {
        display: block;
        width: 100%;
        min-width: 0;
    }

    .department-table thead {
        display: none;
    }

    .department-table tbody {
        display: block;
        width: 100%;
    }

    .department-table tbody tr {
        display: block;
        width: 100%;
        padding: 13px 14px;
        background: #fff;
        border-bottom: 1px solid #E2E8F0;
        box-sizing: border-box;
    }

    .department-table tbody tr:last-child {
        border-bottom: none;
    }

    .department-table tbody tr:hover td {
        background: transparent;
    }

    .department-table tbody td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-width: 0;
        padding: 7px 0;
        border: none;
        font-size: 12px;
        text-align: right;
        box-sizing: border-box;
    }

    .department-table tbody td::before {
        content: attr(data-label);
        flex: 0 0 35%;
        max-width: 35%;
        text-align: left;
        color: #94A3B8;
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        line-height: 1.5;
    }

    .department-table tbody td > * {
        max-width: 65%;
    }

    .department-table tbody td:first-child {
        padding-top: 0;
    }

    .department-table tbody td:last-child {
        padding-bottom: 0;
    }

    .department-name,
    .department-code,
    .department-company,
    .department-created {
        max-width: 65%;
        text-align: right;
    }

    .department-code {
        white-space: normal;
    }

    .action-group {
        max-width: 65%;
        margin-left: auto;
        justify-content: flex-end;
        gap: 5px;
    }

    .action-group form {
        display: inline-flex;
    }

    .btn-action {
        padding: 6px 9px;
        font-size: 10.5px;
        border-radius: 7px;
    }

    .empty-mobile-row {
        display: block !important;
        padding: 0 !important;
    }

    .empty-mobile-row td {
        display: block !important;
        padding: 0 !important;
    }

    .empty-mobile-row td::before {
        display: none !important;
    }

    .empty-state {
        padding: 35px 15px !important;
        text-align: center !important;
    }
}

@media (max-width: 575.98px) {
    .department-wrapper {
        padding: 5px 5px 12px;
    }

    .department-card {
        border-radius: 11px;
    }

    .department-header {
        padding: 12px;
        align-items: stretch;
    }

    .department-header-left {
        font-size: 13px;
    }

    .btn-add {
        width: 100%;
        padding: 8px 10px;
        font-size: 11px;
    }

    .department-table tbody tr {
        padding: 12px;
    }

    .department-table tbody td {
        gap: 8px;
        font-size: 11.5px;
    }

    .department-table tbody td::before {
        flex-basis: 38%;
        max-width: 38%;
        font-size: 9px;
    }

    .department-table tbody td > * {
        max-width: 62%;
    }

    .department-name,
    .department-code,
    .department-company,
    .department-created {
        max-width: 62%;
    }

    .action-group {
        max-width: 62%;
        gap: 4px;
    }

    .btn-action {
        padding: 5px 8px;
        font-size: 10px;
    }

    .btn-action i {
        font-size: 9px;
    }

    .empty-state {
        padding: 30px 12px !important;
        font-size: 12px;
    }

    .empty-state i {
        font-size: 26px;
    }
}
</style>

@endpush

@section('content')

<div class="department-wrapper">

@include('admin.layouts.sessionmessage')

<div class="department-card">

    <div class="department-header">
        <div class="department-header-left">
            <i class="fas fa-sitemap"></i>
            <span>Department List</span>
        </div>

        <a
            href="{{ route('create.department') }}"
            class="btn-add"
        >
            <i class="fas fa-plus"></i>
            <span>Add Department</span>
        </a>
    </div>

    <div class="department-table-wrap">
        <table class="department-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>
                        <i class="fas fa-sitemap"></i>
                        Department Name
                    </th>
                    <th>
                        <i class="fas fa-code"></i>
                        Department Code
                    </th>
                    <th>
                        <i class="fas fa-building"></i>
                        Company
                    </th>
                    <th>
                        <i class="fas fa-calendar-alt"></i>
                        Created At
                    </th>
                    <th>
                        <i class="fas fa-cogs"></i>
                        Actions
                    </th>
                </tr>
            </thead>

            <tbody>
                @forelse ($departments as $index => $department)

                    <tr>
                        <td data-label="#">
                            <span>{{ $index + 1 }}</span>
                        </td>

                        <td data-label="Department Name">
                            <span class="department-name">
                                {{ $department['name'] ?? 'N/A' }}
                            </span>
                        </td>

                        <td data-label="Department Code">
                            <span class="department-code">
                                {{ $department['code'] ?? 'N/A' }}
                            </span>
                        </td>

                        <td data-label="Company">
                            <span class="department-company">
                                {{ $department['company_name'] ?? 'N/A' }}
                            </span>
                        </td>

                        <td data-label="Created At">
                            <span class="department-created">
                                {{ $department['created_at'] ?? 'N/A' }}
                            </span>
                        </td>

                        <td data-label="Actions">
                            <div class="action-group">

                                <a
                                    href="{{ route('edit.department', $department['id']) }}"
                                    class="btn-action btn-edit"
                                >
                                    <i class="fas fa-pen"></i>
                                    <span>Edit</span>
                                </a>

                                <form
                                    action="{{ route('delete.department', $department['id']) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-action btn-delete"
                                        onclick="return confirm('Are you sure you want to delete this department?')"
                                    >
                                        <i class="fas fa-trash"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr class="empty-mobile-row">
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-sitemap"></i>
                                <div>No departments found.</div>
                            </div>
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

</div>
</div>
@endsection
