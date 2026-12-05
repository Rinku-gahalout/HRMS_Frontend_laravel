@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/announcement.css') }}">
@endpush

@section('content')
<div class="container-fluid py-3">

    @include('admin.layouts.sessionmessage')

    {{-- ── Stat Banner ── --}}
    <div class="row mb-1">
        <div class="col-xl-3 col-md-5 col-12">
            <div class="stat-card card-rose" style="cursor:default">
                <i class="fas fa-bullhorn bg-icon"></i>
                <div class="stat-label">Total Announcements</div>
                <div class="stat-number">{{ count($announcements) }}</div>
                <div class="stat-sub">Published &amp; active</div>
            </div>
        </div>
        <div class="col-xl-9 col-md-7 col-12 d-flex align-items-center justify-content-md-end mb-3 mb-md-0">
            <a href="{{ route('post.announcement') }}" class="btn-va rose" style="font-size:13px; padding:10px 22px;">
                <i class="fas fa-plus mr-1"></i> Add New Announcement
            </a>
        </div>
    </div>

    {{-- ── Announcement Grid ── --}}
    @if (!empty($announcements))
        <div class="dash-panel">
            <div class="panel-header">
                <span class="ph-icon" style="background:linear-gradient(135deg,#BE123C,#F43F5E)">
                    <i class="fas fa-bullhorn"></i>
                </span>
                <h3>All Announcements</h3>
            </div>
            <div class="card-body" style="padding: 20px;">
                <div class="row">
                    @foreach ($announcements as $announcement)
                        @php
                            $priority   = strtolower($announcement['priority'] ?? 'default');
                            $pillClass  = match($priority) {
                                'high'   => 's-high',
                                'medium' => 's-medium',
                                'low'    => 's-low',
                                default  => 's-default',
                            };
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="ann-card">

                                {{-- Image --}}
                                @if (!empty($announcement['image']))
                                    <img
                                        src="http://localhost:4000/uploads/images/{{ $announcement['image'] }}"
                                        alt="{{ $announcement['title'] }}"
                                        class="ann-img">
                                @else
                                    {{-- Gradient placeholder when no image --}}
                                    <div style="height:6px;background:linear-gradient(90deg,#BE123C,#F43F5E);"></div>
                                @endif

                                {{-- Three-dot menu --}}
                                <div class="ann-menu-wrap">
                                    <button class="dot-btn" aria-label="Options">&#x22EE;</button>
                                    <div class="menu-options">
                                        <a href="{{ route('edit.announcement', $announcement['id']) }}">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                        <form id="deleteForm-{{ $announcement['id'] }}"
                                              action="{{ route('delete.announcement', $announcement['id']) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="text-danger"
                                                    onclick="confirmDelete({{ $announcement['id'] }})">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="ann-body">
                                    <h5 class="ann-title">{{ $announcement['title'] }}</h5>
                                    <p class="ann-excerpt">{{ Str::limit($announcement['content'], 120) }}</p>

                                    <div class="ann-meta">
                                        <span>
                                            <i class="fas fa-tag"></i>
                                            {{ $announcement['announcement_type'] ?? '—' }}
                                        </span>
                                        <span>
                                            <i class="fas fa-user"></i>
                                            {{ $announcement['published_by'] ?? '—' }}
                                        </span>
                                        <span>
                                            <i class="fas fa-calendar"></i>
                                            {{ \Carbon\Carbon::parse($announcement['published_at'])->format('d M Y') }}
                                        </span>
                                    </div>

                                    <span class="s-pill {{ $pillClass }}">
                                        {{ ucfirst($priority) }} Priority
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <div class="dash-panel">
            <div class="panel-header">
                <span class="ph-icon" style="background:linear-gradient(135deg,#BE123C,#F43F5E)">
                    <i class="fas fa-bullhorn"></i>
                </span>
                <h3>All Announcements</h3>
            </div>
            <div class="card-body text-center py-5 text-muted" style="font-size:14px;">
                <i class="fas fa-bullhorn fa-2x mb-3 d-block" style="color:#CBD5E1;"></i>
                No announcements found. <a href="{{ route('post.announcement') }}" style="color:#E11D48;font-weight:600;">Add one now.</a>
            </div>
        </div>
    @endif

</div>

{{-- ── Scripts ── --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const cards = document.querySelectorAll('.ann-card');

        cards.forEach(card => {
            const btn     = card.querySelector('.dot-btn');
            const options = card.querySelector('.menu-options');

            btn.addEventListener('click', e => {
                e.stopPropagation();
                document.querySelectorAll('.menu-options').forEach(m => {
                    if (m !== options) m.style.display = 'none';
                });
                options.style.display = options.style.display === 'block' ? 'none' : 'block';
            });
        });

        document.addEventListener('click', () => {
            document.querySelectorAll('.menu-options').forEach(m => m.style.display = 'none');
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'This action will permanently delete the announcement.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm-' + id).submit();
            }
        });
    }
</script>
@endsection