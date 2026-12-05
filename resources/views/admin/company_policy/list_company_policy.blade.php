@extends('admin.layouts.app')

@section('title', 'Company Policy')
@section('page-title', 'Company Policy')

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

.policy-list {
    display: grid;
    gap: 16px;
    padding: 20px 24px 24px;
}
.policy-card {
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 18px 18px 16px;
    background: #fff;
    box-shadow: 0 1px 3px rgba(15,23,42,.05);
    position: relative;
}
.policy-card h3 {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 8px;
    padding-right: 120px;
}
.policy-card p {
    color: #64748B;
    font-size: 13px;
    margin-bottom: 10px;
}
.policy-meta {
    font-size: 12px;
    color: #64748B;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
}
.policy-meta .category {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background: #E2E8F0;
    color: #334155;
    font-weight: 600;
}
.policy-actions {
    position: absolute;
    top: 12px; right: 12px;
    display: flex; gap: 6px;
}
.btn-va {
    font-size: 12px; font-weight: 700; padding: 7px 12px;
    border-radius: 8px; text-transform: uppercase;
    letter-spacing: .05em; border: none; cursor: pointer;
    display: inline-flex; align-items: center; gap: 6px;
    transition: opacity .15s, transform .15s; text-decoration: none;
}
.btn-va:hover { opacity: .88; transform: translateY(-1px); text-decoration: none; }
.btn-va.rose { background: linear-gradient(135deg, #334155 0%, #64748B 100%); color: #fff; }
.btn-va.slate { background: #F1F5F9; color: #475569; border: 1.5px solid #E2E8F0; }
.btn-va.slate:hover { background: #E8EEF5; }
.empty-state {
    text-align: center; padding: 30px 20px; color: #64748B; font-size: 14px;
}
</style>
@endpush

@section('content')
<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            <div class="dash-panel">
                <div class="panel-header">
                    <span class="ph-icon">
                        <i class="fas fa-file-contract"></i>
                    </span>
                    <h3>Company Policies</h3>
                    <a href="{{ route('companypolicy.create') }}" class="btn-va rose" style="margin-left:auto;">
                        <i class="fas fa-plus"></i> Add Policy
                    </a>
                </div>

                @include('admin.layouts.sessionmessage')

                <div class="policy-list">
                    @if (isset($policies) && count($policies) > 0)
                        @foreach ($policies as $policy)
                            <article class="policy-card">
                                <div class="policy-actions">
                                    <a href="{{ route('company_policy.edit', $policy['id']) }}" class="btn-va slate">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('company_policy.delete', $policy['id']) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-va rose">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>

                                <h3>{{ $policy['title'] }}</h3>
                                <p>{{ $policy['meta_description'] }}</p>

                                <div class="policy-meta">
                                    <span class="category">{{ $policy['category'] }}</span>
                                    <span>• Added by: {{ $policy['add_by'] }}</span>
                                    <span>• Last updated: {{ \Carbon\Carbon::parse($policy['updated_at'])->format('M d, Y') }}</span>
                                </div>

                                <div style="margin-top: 10px;">
                                    @if ($policy['attachment'])
                                        <a href="{{ config('services.api.base_url') }}/uploads/attachments/{{ $policy['attachment'] }}"
                                            target="_blank" style="color:#334155; font-size:13px; font-weight:600;">
                                            {{ $policy['attachment'] }}
                                        </a>
                                    @else
                                        <em style="color:#94A3B8; font-size:13px;">No attachment</em>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    @else
                        <div class="empty-state">No company policies found.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
