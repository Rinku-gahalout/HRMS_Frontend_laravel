@extends('admin.layouts.app')

@section('title', 'Company Policy')

@section('content')

<section class="policy-page">

    @include('admin.layouts.sessionmessage')

    <!-- HEADER -->
    <header class="policy-header">

        <div>

            <h1>Company Policy</h1>

            <div class="policy-sub">
                Official guidelines and procedures
            </div>

        </div>

    </header>

    <!-- POLICY LIST -->
    <div class="policy-list">

        @if(isset($policies) && count($policies) > 0)

            @foreach($policies as $policy)

                <article class="policy-card">

                    <!-- TITLE -->
                    <h3>
                        {{ $policy['title'] ?? 'Untitled Policy' }}
                    </h3>

                    <!-- DESCRIPTION -->
                    <p>
                        {{ $policy['meta_description'] ?? 'No description available.' }}
                    </p>

                    <!-- META -->
                    <div class="policy-meta">

                        <span class="category">
                            {{ $policy['category'] ?? 'General' }}
                        </span>

                        • Added by:
                        {{ $policy['add_by'] ?? 'Admin' }}

                        • Last updated:

                        @if(!empty($policy['updated_at']))

                            {{ \Carbon\Carbon::parse($policy['updated_at'])->format('M d, Y') }}

                        @else

                            N/A

                        @endif

                    </div>

                    <!-- ATTACHMENT -->
                    <div style="margin-top:10px;">

                        @if(!empty($policy['attachment']))

                            <a
                                href="http://localhost:4000/uploads/attachments/{{ $policy['attachment'] }}"
                                target="_blank"
                                class="btn btn-sm btn-primary"
                            >
                                <i class="fas fa-paperclip"></i>
                                View Attachment
                            </a>

                        @else

                            <em class="text-muted">
                                No attachment available
                            </em>

                        @endif

                    </div>

                </article>

            @endforeach

        @else

            <div class="alert alert-info text-center">

                No company policies found.

            </div>

        @endif

    </div>

</section>

@endsection