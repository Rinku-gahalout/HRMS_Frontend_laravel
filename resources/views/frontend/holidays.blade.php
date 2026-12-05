@extends('frontend.layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');

    /* =========================================================
       HOLIDAYS PAGE
       Desktop styling is preserved.
       Responsive changes are applied only at smaller breakpoints.
    ========================================================= */

    .holidays-container {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 30px 20px 50px;

        font-family: 'Inter', sans-serif;
        color: var(--text);

        min-width: 0;
    }

    .holidays-container *,
    .holidays-container *::before,
    .holidays-container *::after {
        box-sizing: border-box;
    }

    /* =========================================================
       HERO
    ========================================================= */

    .holidays-hero {
        position: relative;
        overflow: hidden;

        width: 100%;

        background: linear-gradient(
            135deg,
            var(--primary),
            var(--secondary)
        );

        color: #fff;

        border-radius: 22px;

        padding: 40px 36px;

        margin-bottom: 34px;

        box-shadow:
            0 20px 45px
            color-mix(
                in srgb,
                var(--primary) 30%,
                transparent
            );
    }

    .holidays-hero::before,
    .holidays-hero::after {
        content: "";

        position: absolute;

        border-radius: 50%;

        background: rgba(255, 255, 255, 0.12);

        pointer-events: none;
    }

    .holidays-hero::before {
        width: 240px;
        height: 240px;

        top: -110px;
        right: -60px;
    }

    .holidays-hero::after {
        width: 140px;
        height: 140px;

        bottom: -70px;
        right: 120px;

        background: rgba(255, 255, 255, 0.08);
    }

    .holidays-hero-inner {
        position: relative;
        z-index: 1;

        min-width: 0;
    }

    .holidays-hero h1 {
        margin: 0;

        font-family: 'Fraunces', serif;

        font-size: 32px;
        font-weight: 700;

        line-height: 1.2;

        letter-spacing: -.01em;
    }

    .holidays-hero p {
        margin: 6px 0 0;

        font-size: 14px;
        line-height: 1.5;

        opacity: .92;

        max-width: 460px;
    }

    .hero-stat {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 8px;

        margin-top: 22px;

        background: rgba(255, 255, 255, 0.16);

        border: 1px solid rgba(255, 255, 255, 0.25);

        padding: 8px 18px;

        border-radius: 999px;

        font-size: 13px;
        font-weight: 600;

        max-width: 100%;
    }

    .hero-stat strong {
        font-family: 'Fraunces', serif;

        font-size: 16px;
    }

    /* =========================================================
       MONTH GRID
    ========================================================= */

    .months-grid {
        width: 100%;

        display: grid;

        grid-template-columns:
            repeat(
                auto-fit,
                minmax(320px, 1fr)
            );

        gap: 22px;

        min-width: 0;
    }

    /* =========================================================
       MONTH CARD
    ========================================================= */

    .month-card {
        width: 100%;
        min-width: 0;

        background: var(--card-bg);

        border: 1px solid var(--border);

        border-radius: 18px;

        padding: 22px;

        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);

        box-shadow:
            0 4px 16px rgba(0, 0, 0, .06);

        transition:
            transform .3s ease,
            box-shadow .3s ease;
    }

    .month-card:hover {
        transform: translateY(-4px);

        box-shadow:
            0 18px 36px
            color-mix(
                in srgb,
                var(--primary) 16%,
                transparent
            );
    }

    .month-card-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 12px;

        margin-bottom: 16px;

        padding-bottom: 14px;

        border-bottom: 1px solid var(--border);

        min-width: 0;
    }

    .month-card-header h2 {
        margin: 0;

        min-width: 0;

        font-family: 'Fraunces', serif;

        font-size: 19px;
        font-weight: 700;

        line-height: 1.3;

        color: var(--text);

        overflow-wrap: anywhere;
    }

    .month-count-badge {
        flex-shrink: 0;

        font-size: 11px;
        font-weight: 700;

        letter-spacing: .02em;

        color: var(--warning);

        background:
            color-mix(
                in srgb,
                var(--warning) 14%,
                transparent
            );

        padding: 4px 12px;

        border-radius: 999px;

        white-space: nowrap;
    }

    /* =========================================================
       HOLIDAY LIST
    ========================================================= */

    .holiday-list {
        display: flex;

        flex-direction: column;

        gap: 10px;

        width: 100%;

        min-width: 0;
    }

    /* =========================================================
       HOLIDAY ROW
    ========================================================= */

    .holiday-row {
        display: flex;

        align-items: center;

        gap: 14px;

        width: 100%;
        min-width: 0;

        padding: 10px 12px;

        border-radius: 12px;

        border: 1px solid var(--border);

        background:
            color-mix(
                in srgb,
                var(--text) 3%,
                transparent
            );

        transition:
            transform .2s ease,
            border-color .2s ease,
            background .2s ease;
    }

    .holiday-row:hover {
        transform: translateX(4px);

        border-color:
            color-mix(
                in srgb,
                var(--warning) 35%,
                var(--border)
            );

        background:
            color-mix(
                in srgb,
                var(--warning) 8%,
                transparent
            );
    }

    /* =========================================================
       HOLIDAY DATE
    ========================================================= */

    .holiday-date-box {
        min-width: 56px;

        flex: 0 0 56px;

        text-align: center;
    }

    .holiday-date-box strong {
        display: block;

        font-family: 'Fraunces', serif;

        font-size: 17px;
        font-weight: 700;

        color: var(--text);

        line-height: 1.2;
    }

    .holiday-date-box span {
        display: block;

        font-size: 10px;
        font-weight: 600;

        letter-spacing: .05em;

        text-transform: uppercase;

        color: var(--text);

        opacity: .55;
    }

    /* =========================================================
       HOLIDAY ICON
    ========================================================= */

    .holiday-icon {
        width: 36px;
        height: 36px;

        min-width: 36px;

        flex: 0 0 36px;

        border-radius: 10px;

        display: flex;

        align-items: center;
        justify-content: center;

        font-size: 16px;

        background:
            color-mix(
                in srgb,
                var(--warning) 16%,
                transparent
            );
    }

    /* =========================================================
       HOLIDAY NAME
    ========================================================= */

    .holiday-name {
        flex: 1;

        min-width: 0;

        font-size: 14px;
        font-weight: 600;

        line-height: 1.4;

        color: var(--text);

        overflow: hidden;

        text-overflow: ellipsis;

        white-space: nowrap;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .holidays-empty {
        width: 100%;

        text-align: center;

        padding: 60px 20px;

        color: var(--text);

        opacity: .6;

        font-size: 14px;
    }

    /* =========================================================
       LARGE TABLET
       Desktop remains unchanged above this breakpoint.
    ========================================================= */

    @media (max-width: 992px) {

        .holidays-container {
            max-width: 100%;

            padding:
                24px
                20px
                45px;
        }

        .months-grid {
            grid-template-columns:
                repeat(
                    2,
                    minmax(0, 1fr)
                );

            gap: 18px;
        }

    }

    /* =========================================================
       TABLET / MOBILE
    ========================================================= */

    @media (max-width: 700px) {

        .holidays-container {
            width: 100%;

            padding:
                18px
                14px
                40px;
        }

        /* -------------------------
           HERO
        ------------------------- */

        .holidays-hero {
            padding: 28px 22px;

            border-radius: 18px;

            margin-bottom: 20px;
        }

        .holidays-hero h1 {
            font-size: 27px;
        }

        .holidays-hero p {
            font-size: 13px;

            max-width: 100%;
        }

        .hero-stat {
            margin-top: 18px;

            padding:
                7px
                14px;

            font-size: 12px;
        }

        .hero-stat strong {
            font-size: 15px;
        }

        /* -------------------------
           MONTHS
        ------------------------- */

        .months-grid {
            grid-template-columns: 1fr;

            gap: 14px;
        }

        /* -------------------------
           MONTH CARD
        ------------------------- */

        .month-card {
            padding: 17px;

            border-radius: 15px;
        }

        .month-card:hover {
            transform: none;
        }

        .month-card-header {
            margin-bottom: 13px;

            padding-bottom: 11px;

            gap: 8px;
        }

        .month-card-header h2 {
            font-size: 18px;
        }

        .month-count-badge {
            font-size: 10px;

            padding:
                4px
                9px;
        }

        /* -------------------------
           HOLIDAY ROW
        ------------------------- */

        .holiday-row {
            gap: 10px;

            padding:
                9px
                10px;

            border-radius: 10px;
        }

        .holiday-row:hover {
            transform: none;
        }

        .holiday-date-box {
            min-width: 50px;

            flex-basis: 50px;
        }

        .holiday-date-box strong {
            font-size: 16px;
        }

        .holiday-date-box span {
            font-size: 9px;
        }

        .holiday-icon {
            width: 34px;
            height: 34px;

            min-width: 34px;

            flex-basis: 34px;

            border-radius: 9px;

            font-size: 15px;
        }

        .holiday-name {
            font-size: 13px;

            line-height: 1.35;
        }

        .holidays-empty {
            padding:
                45px
                15px;
        }
    }

    /* =========================================================
       SMALL MOBILE
    ========================================================= */

    @media (max-width: 480px) {

        .holidays-container {
            padding:
                12px
                10px
                30px;
        }

        /* -------------------------
           HERO
        ------------------------- */

        .holidays-hero {
            padding:
                24px
                17px;

            border-radius: 15px;

            margin-bottom: 14px;
        }

        .holidays-hero::before {
            width: 150px;
            height: 150px;

            top: -70px;
            right: -50px;
        }

        .holidays-hero::after {
            width: 90px;
            height: 90px;

            bottom: -45px;
            right: 50px;
        }

        .holidays-hero h1 {
            font-size: 24px;

            line-height: 1.15;
        }

        .holidays-hero p {
            margin-top: 7px;

            font-size: 12px;

            line-height: 1.45;
        }

        .hero-stat {
            display: flex;

            width: fit-content;
            max-width: 100%;

            margin-top: 16px;

            padding:
                7px
                11px;

            font-size: 11px;

            gap: 6px;
        }

        .hero-stat strong {
            font-size: 14px;
        }

        /* -------------------------
           MONTH GRID
        ------------------------- */

        .months-grid {
            grid-template-columns: 1fr;

            gap: 11px;
        }

        /* -------------------------
           MONTH CARD
        ------------------------- */

        .month-card {
            padding: 13px;

            border-radius: 13px;
        }

        .month-card-header {
            margin-bottom: 11px;

            padding-bottom: 10px;
        }

        .month-card-header h2 {
            font-size: 17px;
        }

        .month-count-badge {
            font-size: 9px;

            padding:
                4px
                8px;
        }

        /* -------------------------
           HOLIDAY LIST
        ------------------------- */

        .holiday-list {
            gap: 7px;
        }

        /* -------------------------
           HOLIDAY ROW
        ------------------------- */

        .holiday-row {
            gap: 8px;

            padding:
                8px;

            border-radius: 9px;
        }

        .holiday-date-box {
            min-width: 45px;

            flex-basis: 45px;
        }

        .holiday-date-box strong {
            font-size: 15px;
        }

        .holiday-date-box span {
            font-size: 8px;
        }

        .holiday-icon {
            width: 32px;
            height: 32px;

            min-width: 32px;

            flex-basis: 32px;

            border-radius: 8px;

            font-size: 14px;
        }

        .holiday-name {
            font-size: 12px;

            white-space: normal;

            overflow: visible;

            text-overflow: clip;

            overflow-wrap: anywhere;
        }

        .holidays-empty {
            padding:
                40px
                12px;

            font-size: 13px;
        }
    }

    /* =========================================================
       VERY SMALL MOBILE
    ========================================================= */

    @media (max-width: 360px) {

        .holidays-container {
            padding:
                10px
                8px
                25px;
        }

        .holidays-hero {
            padding:
                20px
                14px;

            border-radius: 13px;
        }

        .holidays-hero h1 {
            font-size: 21px;
        }

        .holidays-hero p {
            font-size: 11px;
        }

        .hero-stat {
            width: 100%;

            justify-content: center;

            font-size: 10px;

            padding:
                6px
                8px;
        }

        .hero-stat strong {
            font-size: 13px;
        }

        .month-card {
            padding: 11px;

            border-radius: 11px;
        }

        .month-card-header {
            align-items: flex-start;
        }

        .month-card-header h2 {
            font-size: 16px;
        }

        .month-count-badge {
            font-size: 8px;

            padding:
                3px
                7px;
        }

        .holiday-row {
            gap: 7px;

            padding:
                7px;
        }

        .holiday-date-box {
            min-width: 42px;

            flex-basis: 42px;
        }

        .holiday-date-box strong {
            font-size: 14px;
        }

        .holiday-date-box span {
            font-size: 7px;
        }

        .holiday-icon {
            width: 29px;
            height: 29px;

            min-width: 29px;

            flex-basis: 29px;

            font-size: 13px;

            border-radius: 7px;
        }

        .holiday-name {
            font-size: 11px;

            line-height: 1.3;
        }
    }

    /* =========================================================
       ACCESSIBILITY
    ========================================================= */

    @media (prefers-reduced-motion: reduce) {

        .holidays-container *,
        .holidays-container *::before,
        .holidays-container *::after {
            transition: none !important;
            scroll-behavior: auto !important;
        }
    }
</style>


<div class="holidays-container">

    @php

        $totalHolidays = collect($groupedHolidays)
            ->sum(fn($days) => count($days));

        if (!function_exists('getHolidayIcon')) {

            function getHolidayIcon(string $name): string
            {
                $name = strtolower($name);

                /*
                |--------------------------------------------------------------------------
                | Holiday Icons
                |--------------------------------------------------------------------------
                | First matching keyword wins.
                */

                $icons = [

                    'christmas'       => '🎄',
                    'new year'        => '🎆',

                    'diwali'          => '🪔',
                    'deepavali'       => '🪔',
                    'dhanteras'       => '🪔',

                    'holi'            => '🎨',

                    'eid'             => '🌙',
                    'ramzan'          => '🌙',
                    'ramadan'         => '🌙',
                    'muharram'        => '🌙',

                    'independence'    => '🇮🇳',
                    'republic day'   => '🇮🇳',

                    'gandhi jayanti' => '🕊️',

                    'good friday'    => '✝️',
                    'easter'         => '🐰',

                    'dussehra'       => '🏹',
                    'dasara'         => '🏹',
                    'vijayadashami'  => '🏹',

                    'navratri'       => '💃',

                    'rakshabandhan'  => '🎗️',
                    'rakhi'          => '🎗️',

                    'janmashtami'    => '🦚',

                    'ganesh'         => '🐘',
                    'ganpati'        => '🐘',

                    'pongal'         => '🌾',
                    'baisakhi'       => '🌾',

                    'onam'           => '🌼',

                    'ram navami'     => '🙏',
                    'mahavir'        => '🙏',

                    'buddha purnima' => '☸️',

                    'gurupurab'      => '📿',
                    'guru nanak'     => '📿',

                    'ambedkar'       => '📖',

                    "women's day"    => '👩',
                    'women day'      => '👩',

                    'labour'         => '🛠️',
                    'labor'          => '🛠️',

                    'valentine'      => '❤️',

                    'halloween'      => '🎃',

                    'thanksgiving'   => '🦃',
                ];

                foreach ($icons as $keyword => $icon) {

                    if (str_contains($name, $keyword)) {
                        return $icon;
                    }
                }

                return '📅';
            }
        }

    @endphp


    {{-- =====================================================
         HERO
    ====================================================== --}}

    <div class="holidays-hero">

        <div class="holidays-hero-inner">

            <h1>
                Company Holidays
            </h1>

            <p>
                All month-wise holidays for planning your year ahead.
            </p>

            <div class="hero-stat">

                🎉

                <strong>
                    {{ $totalHolidays }}
                </strong>

                holiday{{ $totalHolidays === 1 ? '' : 's' }} this year

            </div>

        </div>

    </div>


    {{-- =====================================================
         HOLIDAYS
    ====================================================== --}}

    @if ($totalHolidays > 0)

        <div class="months-grid">

            @foreach ($groupedHolidays as $month => $days)

                <div class="month-card">

                    {{-- Month Header --}}

                    <div class="month-card-header">

                        <h2>
                            {{ $month }}
                        </h2>

                        <span class="month-count-badge">

                            {{ count($days) }}

                            holiday{{ count($days) === 1 ? '' : 's' }}

                        </span>

                    </div>


                    {{-- Holiday List --}}

                    <div class="holiday-list">

                        @foreach ($days as $holiday)

                            <div class="holiday-row">

                                {{-- Date --}}

                                <div class="holiday-date-box">

                                    <strong>
                                        {{ $holiday['date'] }}
                                    </strong>

                                    <span>
                                        {{ $holiday['day'] }}
                                    </span>

                                </div>


                                {{-- Icon --}}

                                <div class="holiday-icon">

                                    {{ getHolidayIcon($holiday['name']) }}

                                </div>


                                {{-- Holiday Name --}}

                                <div
                                    class="holiday-name"
                                    title="{{ $holiday['name'] }}"
                                >
                                    {{ $holiday['name'] }}
                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="holidays-empty">

            No holidays have been added yet.

        </div>

    @endif

</div>

@endsection