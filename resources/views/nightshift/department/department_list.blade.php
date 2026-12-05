@extends('admin.layouts.app')

@section('title', 'Departments')

@section('content')

@php
    $role = session('user.role');
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="department-wrapper">

    @include('admin.layouts.sessionmessage')

    <div class="department-card">

        <!-- HEADER -->
        <div class="department-header">

            <div class="department-header-left">
                <i class="fas fa-sitemap"></i>
                Department List
            </div>

            @if($role !== 'night-manager')
                <a href="{{ route('create.department') }}">
                    <button class="btn-add">
                        <i class="fas fa-plus"></i>
                        Add Department
                    </button>
                </a>
            @endif

        </div>

        <!-- TABLE -->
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

                    @if($role !== 'night-manager')
                        <th>
                            <i class="fas fa-cogs"></i>
                            Actions
                        </th>
                    @endif

                </tr>
            </thead>

            <tbody>

                @forelse ($departments as $index => $department)

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>

                        <td>
                            {{ $department['name'] ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $department['code'] ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $department['company_name'] ?? 'N/A' }}
                        </td>

                        <td>

                            @if(!empty($department['created_at']))

                                {{ \Carbon\Carbon::parse($department['created_at'])->format('d M Y') }}

                            @else

                                N/A

                            @endif

                        </td>

                        @if($role !== 'night-manager')

                            <td>

                                <!-- EDIT -->
                                <a
                                    href="{{ route('edit.department', $department['id']) }}"
                                    class="btn btn-edit"
                                >
                                    <i class="fas fa-pen"></i>
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form
                                    action="{{ route('delete.department', $department['id']) }}"
                                    method="POST"
                                    style="display:inline;"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-delete"
                                        onclick="return confirm('Are you sure you want to delete this department?')"
                                    >
                                        <i class="fas fa-trash"></i>
                                        Delete
                                    </button>

                                </form>

                            </td>

                        @endif

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="{{ $role !== 'night-manager' ? '6' : '5' }}"
                            class="text-center"
                        >
                            No departments found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection