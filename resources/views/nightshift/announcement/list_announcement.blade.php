@extends('admin.layouts.app')

@section('title', 'Announcements')

@section('content')

@php
    $role = strtolower(session('user.role'));
@endphp

<div class="container-fluid announcements-page">

    @include('admin.layouts.sessionmessage')

    <!-- HEADER -->
    <div class="announcement-count-box d-flex justify-content-between align-items-center">

        <div>
            <h2>{{ count($announcements ?? []) }}</h2>
            <p>Total Announcements</p>
        </div>

        {{-- SHOW ONLY FOR ADMIN/HR --}}
        @if(in_array($role, ['admin', 'hr']))
            <div>
                <a href="{{ route('post.announcement') }}"
                   class="btn btn-white btn-outline-primary">

                    <i class="fas fa-plus"></i> Add New Announcement

                </a>
            </div>
        @endif

    </div>

    <!-- LIST -->
    @if (!empty($announcements) && count($announcements) > 0)

        <div class="row">

            @foreach ($announcements as $announcement)

                @php
                    $priority = strtolower($announcement['priority'] ?? '');

                    $badgeClass = match ($priority) {
                        'high' => 'status-item high',
                        'medium' => 'status-item medium',
                        'low' => 'status-item low',
                        default => 'status-item default',
                    };
                @endphp

                <div class="col-md-6 col-lg-4">

                    <div class="announcement-card">

                        {{-- IMAGE --}}
                        @if (!empty($announcement['image']))
                            <img src="http://localhost:4000/uploads/images/{{ $announcement['image'] }}"
                                 alt="Announcement Image"
                                 style="width:100%; height:auto;">
                        @endif

                        {{-- ACTION MENU (ONLY ADMIN/HR) --}}
                        @if(in_array($role, ['admin', 'hr']))

                            <div class="three-dot-menu">

                                <span class="dot">&#x22EE;</span>

                                <div class="menu-options">

                                    <a href="{{ route('edit.announcement', $announcement['id']) }}">
                                        Edit
                                    </a>

                                    <form id="deleteForm-{{ $announcement['id'] }}"
                                          action="{{ route('delete.announcement', $announcement['id']) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="text-danger"
                                                onclick="confirmDelete({{ $announcement['id'] }})">

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </div>

                        @endif

                        {{-- CONTENT --}}
                        <div class="announcement-card-body">

                            <h5>{{ $announcement['title'] }}</h5>

                            <p>{{ \Illuminate\Support\Str::limit($announcement['content'], 150) }}</p>

                            <div class="meta-info">

                                <span>Type: {{ $announcement['announcement_type'] ?? '-' }}</span>

                                <span>Published By: {{ $announcement['published_by'] ?? '-' }}</span>

                                <span>
                                    Published At:
                                    {{ !empty($announcement['published_at'])
                                        ? \Carbon\Carbon::parse($announcement['published_at'])->format('d M Y')
                                        : '-' }}
                                </span>

                            </div>

                            <div class="mt-2">
                                <span class="{{ $badgeClass }}">
                                    {{ ucfirst($announcement['priority'] ?? '-') }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <p>No announcements found.</p>

    @endif

</div>

{{-- SCRIPTS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(id) {

    Swal.fire({
        title: 'Are you sure?',
        text: "This action will permanently delete the announcement.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed) {
            document.getElementById('deleteForm-' + id).submit();
        }

    });
}
</script>

@endsection