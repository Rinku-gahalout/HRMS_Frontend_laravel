@extends('frontend.layouts.app')
@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap');

        /* All colors below are mapped from the theme tokens defined in
           app.blade.php (--bg, --card-bg, --text, --border, --primary,
           --secondary, --success, --warning, --danger), so this page
           repaints correctly for every data-theme value instead of a
           single fixed palette. */
        .policy-page {
            --panel: var(--card-bg);
            --panel-line: var(--border);
            --paper: var(--text);
            --paper-dim: color-mix(in srgb, var(--text) 62%, transparent);
            --accent: var(--primary);

            font-family: 'IBM Plex Sans', sans-serif;
            /* background:
                repeating-linear-gradient(180deg, color-mix(in srgb, var(--text) 4%, transparent) 0px, color-mix(in srgb, var(--text) 4%, transparent) 1px, transparent 1px, transparent 44px),
                var(--bg); */
            color: var(--text);
            min-height: 100vh;
            padding: 56px 20px 80px;
        }

        /* Header */
        .policy-masthead {
            max-width: 880px;
            margin: 0 auto 48px;
            text-align: center;
        }
        .policy-eyebrow {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--accent);
            margin: 0 0 14px;
        }
        .policy-masthead h1 {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 42px;
            color: var(--paper);
            margin: 0 0 12px;
            letter-spacing: -0.01em;
        }
        .policy-masthead p {
            color: var(--paper-dim);
            font-size: 15px;
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .policy-rule {
            width: 64px;
            height: 2px;
            background: var(--accent);
            margin: 22px auto 0;
        }

        /* Search */
        .policy-search-wrap {
            max-width: 700px;
            margin: 0 auto 40px;
            position: relative;
        }
        .policy-search-wrap svg {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            stroke: var(--paper-dim);
        }
        #policySearch {
            width: 100%;
            box-sizing: border-box;
            background: var(--panel);
            border: 1px solid var(--panel-line);
            border-radius: 8px;
            padding: 13px 16px 13px 44px;
            color: var(--paper);
            font-family: 'IBM Plex Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease;
        }
        #policySearch:focus {
            border-color: var(--accent);
        }
        #policySearch::placeholder {
            color: var(--paper-dim);
        }

        /* Container */
        .policy-container {
            max-width: 780px;
            margin: 0 auto;
        }

        /* Policy Card - styled as a numbered article/clause */
        .policy-card {
            display: grid;
            grid-template-columns: 64px 1fr;
            background: var(--panel);
            border: 1px solid var(--panel-line);
            border-radius: 10px;
            margin-bottom: 16px;
            overflow: hidden;
            transition: border-color 0.25s ease, transform 0.25s ease;
        }
        .policy-card:hover {
            border-color: var(--card-accent, var(--accent));
            transform: translateX(2px);
        }
        .policy-card__number {
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 600;
            color: var(--card-accent, var(--accent));
            background: color-mix(in srgb, var(--text) 4%, transparent);
            border-right: 1px solid var(--panel-line);
        }
        .policy-card__body {
            padding: 20px 24px;
        }
        .policy-card__top {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .policy-card h3 {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            margin: 0;
            color: var(--paper);
            font-size: 19px;
            letter-spacing: -0.01em;
        }
        .policy-tag {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 10px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--card-accent, var(--accent));
            border: 1px solid var(--card-accent, var(--accent));
            border-radius: 999px;
            padding: 3px 10px;
            white-space: nowrap;
        }
        .policy-card p.policy-desc {
            color: var(--paper-dim);
            font-size: 14px;
            line-height: 1.65;
            margin: 10px 0 14px;
        }
        .policy-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 18px;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 11.5px;
            color: var(--paper-dim);
            border-top: 1px dashed var(--panel-line);
            padding-top: 12px;
        }
        .policy-meta span b {
            color: var(--paper);
            font-weight: 500;
        }
        .policy-attachment {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 14px;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 12px;
            color: #fff;
            background: var(--card-accent, var(--accent));
            border-radius: 6px;
            padding: 7px 12px;
            text-decoration: none;
            transition: filter 0.2s ease;
        }
        .policy-attachment:hover {
            filter: brightness(1.1);
        }
        .policy-attachment svg {
            width: 13px;
            height: 13px;
        }

        /* Empty state */
        .policy-empty {
            text-align: center;
            color: var(--paper-dim);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 13px;
            padding: 60px 20px;
            border: 1px dashed var(--panel-line);
            border-radius: 10px;
        }

        @media (max-width: 560px) {
            .policy-masthead h1 { font-size: 30px; }
            .policy-card { grid-template-columns: 48px 1fr; }
            .policy-card__number { font-size: 16px; }
            .policy-card__body { padding: 16px 18px; }
        }
    </style>

    <div class="policy-page">
        <div class="policy-masthead">
            <p class="policy-eyebrow">Internal Governance Document</p>
            <h1>Company Policies</h1>
            <p>Every employee is expected to know and follow the policies below. Search or scan by category to find what applies to you.</p>
            <div class="policy-rule"></div>
        </div>

        @if (!empty($policies))
            <div class="policy-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="policySearch" placeholder="Search policies by title or category…" autocomplete="off">
            </div>
        @endif

        <div class="policy-container" id="policyList">
            @if (!empty($policies))
                @php
                    // Cycle categories through theme tokens (not fixed hex)
                    // so accent colors stay correct on every data-theme.
                    $categoryPalette = [
                        'var(--primary)',
                        'var(--secondary)',
                        'var(--success)',
                        'var(--warning)',
                        'var(--danger)',
                    ];
                @endphp
                @foreach ($policies as $policy)
                    @php
                        $categoryLabel = trim($policy['category'] ?? '') ?: 'General';
                        $addedBy = trim($policy['add_by'] ?? '') ?: 'N/A';
                        $accent = $categoryPalette[crc32($categoryLabel) % count($categoryPalette)];
                    @endphp
                    <article
                        class="policy-card"
                        style="--card-accent: {{ $accent }};"
                        data-title="{{ strtolower($policy['title']) }}"
                        data-category="{{ strtolower($categoryLabel) }}"
                    >
                        <div class="policy-card__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="policy-card__body">
                            <div class="policy-card__top">
                                <h3>{{ $policy['title'] }}</h3>
                                <span class="policy-tag">{{ $categoryLabel }}</span>
                            </div>
                            <p class="policy-desc">{{ $policy['meta_description'] }}</p>
                            <div class="policy-meta">
                                <span><b>Added by</b> · {{ $addedBy }}</span>
                            </div>
                            @if (!empty($policy['attachment']))
                                <a
                                    class="policy-attachment"
                                    href="{{ config('services.api.base_url') }}/uploads/attachments/{{ $policy['attachment'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"></path>
                                    </svg>
                                    View Attachment
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            @else
                <div class="policy-empty">No policies available yet.</div>
            @endif
        </div>

        <p class="policy-empty" id="noResults" style="display:none;">No policies match your search.</p>
    </div>

    @if (!empty($policies))
        <script>
            (function () {
                const input = document.getElementById('policySearch');
                const cards = Array.from(document.querySelectorAll('.policy-card'));
                const noResults = document.getElementById('noResults');

                input.addEventListener('input', function () {
                    const q = this.value.trim().toLowerCase();
                    let visible = 0;
                    cards.forEach(function (card) {
                        const match = card.dataset.title.includes(q) || card.dataset.category.includes(q);
                        card.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });
                    noResults.style.display = visible === 0 ? 'block' : 'none';
                });
            })();
        </script>
    @endif
@endsection