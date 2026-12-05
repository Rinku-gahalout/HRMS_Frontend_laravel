@extends('admin.layouts.app')

@section('title', 'Create Announcement')
@section('page-title', 'Create Announcement')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/announcement.css') }}">
@endpush

@section('content')
<div class="container-fluid py-3">

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">

            <div class="dash-panel">

                {{-- Panel Header --}}
                <div class="panel-header">
                    <span class="ph-icon">
                        <i class="fas fa-bullhorn"></i>
                    </span>
                    <h3>Create New Announcement</h3>
                    <a href="{{ route('list.announcement') }}" class="btn-va slate back-btn">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                {{-- Form --}}
                <form action="{{ route('store.announcement') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- ── Section 1: Basic Info ── --}}
                    <div class="form-section">
                        <div class="form-section-title">Basic Information</div>
                        <div class="row">

                            {{-- Company --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="company_id">
                                    Company <span class="req">*</span>
                                </label>
                                <select name="company_id" id="company_id"
                                        class="form-control-custom" required>
                                    <option value="">— Select Company —</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company['id'] }}">{{ $company['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Title --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="title">
                                    Title <span class="req">*</span>
                                </label>
                                <input type="text" name="title" id="title"
                                       class="form-control-custom"
                                       placeholder="Enter announcement title"
                                       required>
                            </div>

                            {{-- Content --}}
                            <div class="col-12 mb-4">
                                <label class="form-label-custom" for="content">
                                    Content <span class="req">*</span>
                                </label>
                                <textarea name="content" id="content" rows="4"
                                          class="form-control-custom"
                                          placeholder="Write the full announcement content here…"></textarea>
                            </div>

                        </div>
                    </div>

                    {{-- ── Section 2: Classification ── --}}
                    <div class="form-section">
                        <div class="form-section-title">Classification</div>
                        <div class="row">

                            {{-- Announcement Type --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="announcement_type">
                                    Announcement Type
                                </label>
                                <select name="announcement_type" id="announcement_type"
                                        class="form-control-custom">
                                    <option value="GENERAL">General</option>
                                    <option value="URGENT">Urgent</option>
                                    <option value="EVENT">Event</option>
                                    <option value="POLICY">Policy</option>
                                    <option value="HOLIDAY">Holiday</option>
                                </select>
                            </div>

                            {{-- Priority --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="priority">
                                    Priority
                                </label>
                                <select name="priority" id="priority"
                                        class="form-control-custom">
                                    <option value="LOW">Low</option>
                                    <option value="MEDIUM" selected>Medium</option>
                                    <option value="HIGH">High</option>
                                    <option value="CRITICAL">Critical</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    {{-- ── Section 3: Scheduling ── --}}
                    <div class="form-section">
                        <div class="form-section-title">Scheduling</div>
                        <div class="row">

                            {{-- Valid From --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="valid_from">
                                    Valid From
                                </label>
                                <input type="date" name="valid_from" id="valid_from"
                                       class="form-control-custom">
                            </div>

                            {{-- Valid Until --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="valid_until">
                                    Valid Until
                                </label>
                                <input type="date" name="valid_until" id="valid_until"
                                       class="form-control-custom">
                            </div>

                        </div>
                    </div>

                    {{-- ── Section 4: Media & Settings ── --}}
                    <div class="form-section">
                        <div class="form-section-title">Media &amp; Settings</div>
                        <div class="row align-items-start">

                            {{-- Image Upload --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom">Image</label>
                                <div class="upload-zone" id="uploadZone">
                                    <input type="file" name="image" id="image"
                                           accept="image/*"
                                           onchange="previewImage(event)">
                                    <div class="uz-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="uz-text">Click or drag to upload</div>
                                    <div class="uz-hint">PNG, JPG, GIF — max 2 MB</div>
                                </div>
                                <div class="upload-preview" id="uploadPreview">
                                    <img id="previewImg" src="" alt="Preview">
                                </div>
                            </div>

                            {{-- Is Active Toggle --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom">Status</label>
                                <div class="toggle-wrap">
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="is_active"
                                               id="is_active" checked>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <div>
                                        <div class="toggle-label">Active</div>
                                        <div class="toggle-hint">
                                            Announcement will be visible to employees
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- ── Form Footer ── --}}
                    <div class="form-footer">
                        <button type="submit" class="btn-va rose">
                            <i class="fas fa-plus"></i> Create Announcement
                        </button>
                        <a href="{{ route('list.announcement') }}" class="btn-va slate">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>

</div>

<script>
    function previewImage(event) {
        const file    = event.target.files[0];
        const preview = document.getElementById('uploadPreview');
        const img     = document.getElementById('previewImg');

        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    } 

    /* Drag-over highlight */
    const zone = document.getElementById('uploadZone');
    zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', ()  => zone.classList.remove('dragover'));
    zone.addEventListener('drop',      e  => {
        e.preventDefault();
        zone.classList.remove('dragover');
        const dt = e.dataTransfer;
        if (dt.files.length) {
            document.getElementById('image').files = dt.files;
            previewImage({ target: { files: dt.files } });
        }
    });
</script>
@endsection