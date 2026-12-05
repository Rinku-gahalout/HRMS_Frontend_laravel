@extends('admin.layouts.app')

@section('title', 'Edit Announcement')
@section('page-title', 'Edit Announcement')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/announcement.css') }}">
@endpush

@section('content')
<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            <div class="dash-panel">
                <div class="panel-header">
                    <span class="ph-icon">
                        <i class="fas fa-bullhorn"></i>
                    </span>
                    <h3>Edit Announcement</h3>
                    <a href="{{ route('list.announcement') }}" class="btn-va slate back-btn">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <form action="{{ route('update.announcement', $announcement['id']) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-section">
                        <div class="form-section-title">Basic Information</div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="company_id">
                                    Company <span class="req">*</span>
                                </label>
                                <select name="company_id" id="company_id" class="form-control-custom" required>
                                    <option value="">— Select Company —</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company['id'] }}"
                                            {{ $company['id'] == $announcement['company_id'] ? 'selected' : '' }}>
                                            {{ $company['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="title">
                                    Title <span class="req">*</span>
                                </label>
                                <input type="text" name="title" id="title" class="form-control-custom"
                                    value="{{ $announcement['title'] ?? '' }}" placeholder="Enter announcement title" required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label-custom" for="content">
                                    Content <span class="req">*</span>
                                </label>
                                <textarea name="content" id="content" rows="4" class="form-control-custom"
                                    placeholder="Write the full announcement content here…">{{ $announcement['content'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Classification</div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="announcement_type">Announcement Type</label>
                                <select name="announcement_type" id="announcement_type" class="form-control-custom">
                                    <option value="GENERAL" {{ ($announcement['announcement_type'] ?? '') == 'GENERAL' ? 'selected' : '' }}>General</option>
                                    <option value="URGENT" {{ ($announcement['announcement_type'] ?? '') == 'URGENT' ? 'selected' : '' }}>Urgent</option>
                                    <option value="EVENT" {{ ($announcement['announcement_type'] ?? '') == 'EVENT' ? 'selected' : '' }}>Event</option>
                                    <option value="POLICY" {{ ($announcement['announcement_type'] ?? '') == 'POLICY' ? 'selected' : '' }}>Policy</option>
                                    <option value="HOLIDAY" {{ ($announcement['announcement_type'] ?? '') == 'HOLIDAY' ? 'selected' : '' }}>Holiday</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="priority">Priority</label>
                                <select name="priority" id="priority" class="form-control-custom">
                                    <option value="LOW" {{ ($announcement['priority'] ?? '') == 'LOW' ? 'selected' : '' }}>Low</option>
                                    <option value="MEDIUM" {{ ($announcement['priority'] ?? '') == 'MEDIUM' ? 'selected' : '' }}>Medium</option>
                                    <option value="HIGH" {{ ($announcement['priority'] ?? '') == 'HIGH' ? 'selected' : '' }}>High</option>
                                    <option value="CRITICAL" {{ ($announcement['priority'] ?? '') == 'CRITICAL' ? 'selected' : '' }}>Critical</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Scheduling</div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="valid_from">Valid From</label>
                                <input type="date" name="valid_from" id="valid_from" class="form-control-custom"
                                    value="{{ !empty($announcement['valid_from']) ? \Carbon\Carbon::parse($announcement['valid_from'])->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom" for="valid_until">Valid Until</label>
                                <input type="date" name="valid_until" id="valid_until" class="form-control-custom"
                                    value="{{ !empty($announcement['valid_until']) ? \Carbon\Carbon::parse($announcement['valid_until'])->format('Y-m-d') : '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Media &amp; Settings</div>
                        <div class="row align-items-start">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom">Image</label>
                                <div class="upload-zone" id="uploadZone">
                                    <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)">
                                    <div class="uz-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="uz-text">Click or drag to upload</div>
                                    <div class="uz-hint">PNG, JPG, GIF — max 2 MB</div>
                                </div>
                                <div class="upload-preview{{ !empty($announcement['image']) ? ' is-visible' : '' }}" id="uploadPreview">
                                    <img id="previewImg" src="{{ !empty($announcement['image']) ? 'http://localhost:4000/uploads/images/' . $announcement['image'] : '' }}" alt="Preview">
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label-custom">Status</label>
                                <div class="toggle-wrap">
                                    <label class="toggle-switch">
                                        <input type="checkbox" name="is_active" id="is_active" {{ !empty($announcement['is_active']) && $announcement['is_active'] ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                    <div>
                                        <div class="toggle-label">Active</div>
                                        <div class="toggle-hint">Announcement will be visible to employees</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-footer">
                        <button type="submit" class="btn-va rose">
                            <i class="fas fa-save"></i> Update Announcement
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
        const file = event.target.files[0];
        const preview = document.getElementById('uploadPreview');
        const img = document.getElementById('previewImg');

        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    const zone = document.getElementById('uploadZone');
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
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
