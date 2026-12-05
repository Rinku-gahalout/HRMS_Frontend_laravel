@extends('admin.layouts.app')

@section('title', 'Edit Company Policy')
@section('page-title', 'Edit Company Policy')

@push('styles')
<style>
.content-wrapper { background: #F1F5F9 !important; }

.dash-panel {
    border: none; border-radius: 14px;
    box-shadow: 0 2px 16px rgba(0,0,0,.06);
    overflow: hidden; margin-bottom: 1.5rem; background: #fff;
}
.dash-panel .panel-header {
    display: flex; align-items: center; gap: 12px;
    padding: 15px 20px; background: #fff;
    border-bottom: 1px solid #EEF2F7;
}
.dash-panel .panel-header .ph-icon {
    width: 34px; height: 34px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; color: #fff; flex-shrink: 0;
    background: linear-gradient(135deg, #334155 0%, #64748B 100%);
}
.dash-panel .panel-header h3 {
    font-size: 14px; font-weight: 700;
    color: #0F172A; margin: 0; letter-spacing: -.01em;
    flex: 1;
}

.form-section { padding: 22px 24px; }
.form-label-custom {
    font-size: 12px; font-weight: 600; color: #374151;
    margin-bottom: 6px; display: block; letter-spacing: .01em;
}
.form-label-custom .req { color: #E11D48; margin-left: 2px; font-weight: 700; }
.form-control-custom {
    width: 100%; height: 40px; padding: 0 13px;
    border: 1.5px solid #E2E8F0; border-radius: 9px;
    font-size: 13px; color: #1E293B; background: #fff;
    transition: border-color .18s, box-shadow .18s;
    outline: none; appearance: none;
}
.form-control-custom:focus {
    border-color: #64748B;
    box-shadow: 0 0 0 3px rgba(100,116,139,.12);
}
.form-control-custom::placeholder { color: #CBD5E1; }
textarea.form-control-custom { height: auto; padding: 11px 13px; resize: vertical; line-height: 1.6; }
select.form-control-custom {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394A3B8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 34px;
}
input[type="file"].form-control-custom { padding: 8px 13px; height: auto; }

.current-file {
    margin-top: 8px; padding: 10px 12px;
    border-radius: 8px; background: #F8FAFC;
    border: 1px solid #E2E8F0;
    font-size: 13px;
}
.current-file a { color: #334155; font-weight: 600; }
.current-file small { color: #64748B; display: block; margin-top: 4px; }

.form-footer {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 24px; background: #FAFBFC;
    border-top: 1px solid #EEF2F7;
}
.btn-va {
    font-size: 12px; font-weight: 700; padding: 9px 20px;
    border-radius: 9px; text-transform: uppercase;
    letter-spacing: .06em; border: none; cursor: pointer;
    display: inline-flex; align-items: center; gap: 6px;
    transition: opacity .15s, transform .15s; text-decoration: none;
}
.btn-va:hover { opacity: .88; transform: translateY(-1px); text-decoration: none; }
.btn-va.rose { background: linear-gradient(135deg, #334155 0%, #64748B 100%); color: #fff; }
.btn-va.slate { background: #F1F5F9; color: #475569; border: 1.5px solid #E2E8F0; }
.btn-va.slate:hover { background: #E8EEF5; }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
  <div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
      <div class="dash-panel">
        <div class="panel-header">
          <span class="ph-icon">
            <i class="fas fa-file-contract"></i>
          </span>
          <h3>Edit Company Policy</h3>
          <a href="{{ route('company.policy') }}" class="btn-va slate" style="margin-left:auto;">
            <i class="fas fa-arrow-left"></i> Back
          </a>
        </div>

        @include('admin.layouts.sessionmessage')

        <form action="{{ route('companypolicy.update', $policy['id']) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="form-section">
            <div class="row">
              <div class="col-md-12 mb-4">
                <label class="form-label-custom" for="title">Policy Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $policy['title']) }}" class="form-control-custom" placeholder="Enter policy title" required>
              </div>

              <div class="col-md-12 mb-4">
                <label class="form-label-custom" for="category">Category <span class="req">*</span></label>
                <select id="category" name="category" class="form-control-custom" required>
                  <option value="">— Select a Category —</option>
                  <option value="HR" {{ old('category', $policy['category']) == 'HR' ? 'selected' : '' }}>HR</option>
                  <option value="Security" {{ old('category', $policy['category']) == 'Security' ? 'selected' : '' }}>Security</option>
                  <option value="IT" {{ old('category', $policy['category']) == 'IT' ? 'selected' : '' }}>IT</option>
                  <option value="Finance" {{ old('category', $policy['category']) == 'Finance' ? 'selected' : '' }}>Finance</option>
                  <option value="General" {{ old('category', $policy['category']) == 'General' ? 'selected' : '' }}>General</option>
                </select>
              </div>

              <div class="col-md-12 mb-4">
                <label class="form-label-custom" for="meta_description">Meta Description <span class="req">*</span></label>
                <textarea id="meta_description" name="meta_description" rows="4" class="form-control-custom" placeholder="Enter short meta description for SEO" required>{{ old('meta_description', $policy['meta_description']) }}</textarea>
              </div>

              <div class="col-md-12 mb-4">
                <label class="form-label-custom" for="attachment">Upload Attachment</label>
                @if(isset($policy['attachment']) && $policy['attachment'])
                  <div class="current-file">
                    Current File:
                    <a href="http://localhost:4000/uploads/attachments/{{ $policy['attachment'] }}" target="_blank">
                      {{ $policy['attachment'] }}
                    </a>
                    <small>If you upload a new file, it will replace the current one.</small>
                  </div>
                @endif
                <input type="file" id="attachment" name="attachment" class="form-control-custom" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
              </div>
            </div>
          </div>

          <div class="form-footer">
            <button type="submit" class="btn-va rose">
              <i class="fas fa-save"></i> Update Policy
            </button>
            <a href="{{ route('company.policy') }}" class="btn-va slate">
              <i class="fas fa-times"></i> Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
