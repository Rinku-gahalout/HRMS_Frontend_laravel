@extends('admin.layouts.app')

@section('title', 'Company List')

@section('content')

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="company-wrapper">

    @include('admin.layouts.sessionmessage')

    <div class="company-card">

        <!-- HEADER -->
        <div class="company-header">

            <div class="company-header-left">

                <i class="fas fa-building"></i>

                Company List

            </div>

        </div>

        <!-- TABLE -->
        <table class="company-table">

            <thead>

                <tr>

                    <th>#</th>

                    <th>
                        <i class="fas fa-building"></i>
                        Company Name
                    </th>

                    <th>
                        <i class="fas fa-tag"></i>
                        Company Code
                    </th>

                    <th>
                        <i class="fas fa-map-marker-alt"></i>
                        Address
                    </th>

                    <th>
                        <i class="fas fa-calendar-alt"></i>
                        Established
                    </th>

                    <th>
                        <i class="fas fa-eye"></i>
                        View
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse ($companies as $index => $company)

                    <tr>

                        <!-- INDEX -->
                        <td>
                            {{ $index + 1 }}
                        </td>

                        <!-- NAME -->
                        <td>
                            {{ $company['name'] ?? 'N/A' }}
                        </td>

                        <!-- CODE -->
                        <td>
                            {{ $company['code'] ?? 'N/A' }}
                        </td>

                        <!-- ADDRESS -->
                        <td>
                            {{ $company['address'] ?? 'N/A' }}
                        </td>

                        <!-- ESTABLISHED -->
                        <td>
                            {{ $company['established'] ?? 'N/A' }}
                        </td>

                        <!-- VIEW -->
                        <td>

                            <a
                                href="#"
                                class="btn btn-view"
                            >
                                <i class="fas fa-eye"></i>

                                View
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            No companies found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection