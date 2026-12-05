@extends('admin.layouts.app')

@section('title', 'Holidays')

@section('content')

@php
    $role = session('user.role');
@endphp

<div class="holiday-container">

    @include('admin.layouts.sessionmessage')

    <!-- HEADER -->
    <div class="holiday-header">

        <div>
            <h1>📅 Holiday List</h1>
            <p>Overview of all official holidays</p>
        </div>

        @if($role !== 'night-manager')
            <a href="{{ route('holidays.add') }}" class="add-btn">
                + Add Holiday
            </a>
        @endif

    </div>

    @php

        use Carbon\Carbon;

        $groupedHolidays = collect($holidays)
            ->groupBy(function ($holiday) {

                return Carbon::parse(
                    $holiday['date']
                )->format('F');

            });

    @endphp

    <!-- TABLE -->
    <table class="holiday-table">

        <thead>

            <tr>

                <th>#</th>

                <th>
                    Holiday Name
                </th>

                <th>
                    Date
                </th>

                <th>
                    Type
                </th>

                <th>
                    Applicable To
                </th>

                <th>
                    Description
                </th>

                <th>
                    Status
                </th>

                @if($role !== 'night-manager')
                    <th class="text-center">
                        Actions
                    </th>
                @endif

            </tr>

        </thead>

        <tbody>

            @forelse ($groupedHolidays as $month => $monthHolidays)

                <!-- MONTH HEADER -->
                <tr class="month-header">

                    <th
                        colspan="{{ $role !== 'night-manager' ? '8' : '7' }}"
                        style="
                            background:#f9fafb;
                            text-align:left;
                            font-weight:bold;
                            padding:10px;
                        "
                    >
                        {{ $month }}
                    </th>

                </tr>

                @foreach ($monthHolidays as $index => $holiday)

                    @php

                        $type = strtolower(
                            $holiday['holiday_type'] ?? 'public'
                        );

                        $badgeClass = match ($type) {

                            'public'            => 'public',

                            'restricted'        => 'restricted',

                            'optional'          => 'optional',

                            'company_specific'  => 'company-specific',

                            default             => 'public'

                        };

                        $status =
                            $holiday['is_active']
                            ? 'active'
                            : 'inactive';

                    @endphp

                    <tr>

                        <!-- INDEX -->
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <!-- NAME -->
                        <td>
                            {{ $holiday['name'] ?? '—' }}
                        </td>

                        <!-- DATE -->
                        <td>

                            {{ Carbon::parse($holiday['date'])->format('d M Y') }}

                            <br>

                            <small style="color:#6b7280;">

                                {{ Carbon::parse($holiday['date'])->format('l') }}

                            </small>

                        </td>

                        <!-- TYPE -->
                        <td>

                            <span class="badge {{ $badgeClass }}">

                                {{ ucfirst($type) }}

                            </span>

                        </td>

                        <!-- APPLICABLE -->
                        <td>
                            {{ $holiday['applicable_to'] ?? '—' }}
                        </td>

                        <!-- DESCRIPTION -->
                        <td>
                            {{ $holiday['description'] ?? '—' }}
                        </td>

                        <!-- STATUS -->
                        <td>

                            <span class="status {{ $status }}">

                                {{ ucfirst($status) }}

                            </span>

                        </td>

                        <!-- ACTIONS -->
                        @if($role !== 'night-manager')

                            <td class="text-center">

                                <div class="action-btns">

                                    <!-- EDIT -->
                                    <a
                                        href="{{ route('holidays.edit', $holiday['id']) }}"
                                        class="edit-btn"
                                    >
                                        ✏️ Edit
                                    </a>

                                    <!-- DELETE -->
                                    <form
                                        action="{{ route('holidays.delete', $holiday['id']) }}"
                                        method="POST"
                                        style="display:inline;"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="delete-btn"
                                            onclick="return confirm('Are you sure you want to delete this holiday?');"
                                        >
                                            🗑️ Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        @endif

                    </tr>

                @endforeach

            @empty

                <tr>

                    <td
                        colspan="{{ $role !== 'night-manager' ? '8' : '7' }}"
                        style="
                            text-align:center;
                            padding:20px;
                        "
                    >
                        No holidays found.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

    <!-- FOOTER -->
    <div
        class="holiday-footer"
        style="
            text-align:right;
            padding:15px 25px;
            color:#666;
            font-size:0.85rem;
        "
    >

        Last updated:
        <strong>

            {{ now()->format('F Y') }}

        </strong>

    </div>

</div>

@endsection