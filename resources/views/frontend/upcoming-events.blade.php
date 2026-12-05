@extends('frontend.layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');

    /* =========================================================
       CELEBRATION PAGE
       ========================================================= */

    .celebration-page {
        --birthday-color: var(--primary);
        --holiday-color: var(--warning);
        --anniversary-color: var(--success);
        --announcement-color: #a855f7;
        --neutral-gray: color-mix(
            in srgb,
            var(--text) 40%,
            var(--card-bg)
        );

        width: 100%;
        max-width: 100%;
        min-width: 0;

        padding: 24px;

        color: var(--text);

        font-family: 'Inter', sans-serif;

        position: relative;
        isolation: isolate;
    }

    .celebration-page *,
    .celebration-page *::before,
    .celebration-page *::after {
        box-sizing: border-box;
    }

    .celebration-page h1,
    .celebration-page h2,
    .celebration-page h3,
    .celebration-page h4 {
        font-family: 'Fraunces', serif;
        letter-spacing: -.01em;
    }


    /* =========================================================
       TOP CARDS
       ========================================================= */

    .celebration-page .cards {
        width: 100%;

        display: grid;

        grid-template-columns:
            repeat(4, minmax(0, 1fr));

        gap: 18px;

        margin-bottom: 24px;
    }

    .celebration-page .card-link {
        display: block;

        min-width: 0;

        color: inherit;
        text-decoration: none;
    }

    .celebration-page .card-link:hover {
        color: inherit;
        text-decoration: none;
    }

    .celebration-page .card {
        position: relative;

        overflow: hidden;

        min-height: 135px;

        padding: 22px;

        border-radius: 18px;

        color: #fff;

        box-shadow:
            0 10px 25px rgba(0, 0, 0, .15);

        transition:
            transform .25s ease,
            box-shadow .25s ease;
    }

    .celebration-page .card:hover {
        transform: translateY(-4px);

        box-shadow:
            0 15px 35px
            color-mix(
                in srgb,
                var(--primary) 28%,
                transparent
            );
    }

    .celebration-page .card > div {
        position: relative;

        z-index: 2;

        font-size: 14px;

        font-weight: 600;
    }

    .celebration-page .card h2 {
        position: relative;

        z-index: 2;

        margin: 8px 0 0;

        font-size: clamp(25px, 2vw, 32px);

        line-height: 1.1;
    }

    .celebration-page .card-icon {
        position: absolute;

        right: 15px;
        bottom: 15px;

        width: 50px;
        max-width: 25%;

        opacity: .85;

        filter:
            drop-shadow(
                0 4px 10px rgba(0, 0, 0, .2)
            );

        pointer-events: none;
    }

    .celebration-page .attendance-card {
        background:
            linear-gradient(
                135deg,
                var(--primary),
                var(--secondary)
            );
    }

    .celebration-page .leave-card {
        background:
            linear-gradient(
                135deg,
                var(--secondary),
                color-mix(
                    in srgb,
                    var(--secondary) 100%,
                    black 20%
                )
            );
    }

    .celebration-page .policy-card {
        background:
            linear-gradient(
                135deg,
                var(--success),
                color-mix(
                    in srgb,
                    var(--success) 100%,
                    black 18%
                )
            );
    }

    .celebration-page .holiday-card {
        background:
            linear-gradient(
                135deg,
                var(--warning),
                color-mix(
                    in srgb,
                    var(--warning) 100%,
                    black 12%
                )
            );
    }


    /* =========================================================
       MAIN CONTENT
       ========================================================= */

    .celebration-page .events-container {
        width: 100%;

        min-width: 0;

        display: grid;

        grid-template-columns:
            minmax(0, 2fr)
            minmax(300px, 1fr);

        gap: 20px;

        align-items: start;
    }


    /* =========================================================
       GLASS PANEL
       ========================================================= */

    .celebration-page .glass {
        position: relative;

        min-width: 0;

        background: var(--card-bg);

        color: var(--text);

        border: 1px solid var(--border);

        border-radius: 20px;

        padding: 22px;

        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);

        transition:
            transform .25s ease,
            box-shadow .25s ease;
    }

    .celebration-page .glass:hover {
        transform: translateY(-2px);

        box-shadow:
            0 15px 35px rgba(0, 0, 0, .15);
    }


    /* =========================================================
       CALENDAR HEADER
       ========================================================= */

    .celebration-page .celebration-header {
        display: grid;

        grid-template-columns:
            40px 1fr 40px;

        align-items: center;

        gap: 12px;

        margin-bottom: 20px;
    }

    .celebration-page .celebration-header > div {
        min-width: 0;

        text-align: center;
    }

    .celebration-page .celebration-header p {
        margin: 0;

        font-family: 'Fraunces', serif;

        font-size: clamp(17px, 2vw, 20px);

        font-weight: 600;

        color: var(--text);

        white-space: nowrap;
    }

    .celebration-page .celebration-header button {
        width: 38px;
        height: 38px;

        display: flex;

        align-items: center;
        justify-content: center;

        padding: 0;

        border: 1px solid var(--border);

        border-radius: 10px;

        background:
            color-mix(
                in srgb,
                var(--text) 6%,
                transparent
            );

        color: var(--text);

        font-size: 17px;

        line-height: 1;

        cursor: pointer;

        transition:
            background .2s ease,
            border-color .2s ease,
            color .2s ease,
            transform .2s ease;
    }

    .celebration-page .celebration-header button:hover {
        background: var(--primary);

        border-color: var(--primary);

        color: #fff;

        transform: scale(1.04);
    }

    .celebration-page .celebration-header button:focus-visible {
        outline: 2px solid var(--primary);

        outline-offset: 2px;
    }


    /* =========================================================
       WEEKDAYS
       ========================================================= */

    .celebration-page .celebration-weekdays,
    .celebration-page .celebration-days {
        display: grid;

        grid-template-columns:
            repeat(7, minmax(0, 1fr));

        gap: 8px;
    }

    .celebration-page .celebration-weekdays {
        margin-bottom: 8px;
    }

    .celebration-page .celebration-weekdays div {
        min-width: 0;

        text-align: center;

        font-size: 11px;

        font-weight: 700;

        letter-spacing: .04em;

        text-transform: uppercase;

        color: var(--text);

        opacity: .6;

        padding-bottom: 4px;

        overflow: hidden;

        text-overflow: ellipsis;
    }


    /* =========================================================
       CALENDAR DAYS
       ========================================================= */

    .celebration-page .celebration-day {
        position: relative;

        min-width: 0;

        min-height: 100px;

        padding: 8px;

        border-radius: 14px;

        background: var(--card-bg);

        border: 1px solid var(--border);

        overflow: visible;

        cursor: pointer;

        transition:
            transform .2s ease,
            box-shadow .2s ease,
            border-color .2s ease;
    }

    .celebration-page .celebration-day:hover {
        transform: translateY(-3px);

        box-shadow:
            0 10px 25px rgba(0, 0, 0, .14);

        z-index: 20;
    }

    .celebration-page .celebration-day.normal {
        background: var(--card-bg);
    }

    .celebration-page .celebration-day.birthday {
        background:
            color-mix(
                in srgb,
                var(--birthday-color) 12%,
                transparent
            );

        border-color:
            color-mix(
                in srgb,
                var(--birthday-color) 25%,
                transparent
            );
    }

    .celebration-page .celebration-day.holiday {
        background:
            color-mix(
                in srgb,
                var(--holiday-color) 12%,
                transparent
            );

        border-color:
            color-mix(
                in srgb,
                var(--holiday-color) 25%,
                transparent
            );
    }

    .celebration-page .celebration-day.anniversary {
        background:
            color-mix(
                in srgb,
                var(--anniversary-color) 12%,
                transparent
            );

        border-color:
            color-mix(
                in srgb,
                var(--anniversary-color) 25%,
                transparent
            );
    }

    .celebration-page .celebration-day.announcement {
        background:
            color-mix(
                in srgb,
                var(--announcement-color) 12%,
                transparent
            );

        border-color:
            color-mix(
                in srgb,
                var(--announcement-color) 25%,
                transparent
            );
    }

    .celebration-page .celebration-day.today {
        border: 2px solid var(--primary);

        box-shadow:
            0 0 10px
            color-mix(
                in srgb,
                var(--primary) 25%,
                transparent
            );
    }


    /* =========================================================
       DATE CIRCLE
       ========================================================= */

    .celebration-page .date-circle {
        width: 30px;
        height: 30px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 50%;

        margin-bottom: 7px;

        font-size: 12px;

        font-weight: 700;

        color: #fff;

        flex-shrink: 0;
    }

    .celebration-page .gray {
        background: var(--neutral-gray);
    }

    .celebration-page .blue {
        background: var(--birthday-color);
    }

    .celebration-page .orange {
        background: var(--holiday-color);
    }

    .celebration-page .green {
        background: var(--anniversary-color);
    }

    .celebration-page .purple {
        background: var(--announcement-color);
    }


    /* =========================================================
       EVENT TEXT
       ========================================================= */

    .celebration-page .event-text {
        max-width: 100%;

        font-size: 11px;

        line-height: 1.4;

        color: var(--text);

        overflow: hidden;
    }

    .celebration-page .event-text > div {
        overflow: hidden;

        text-overflow: ellipsis;

        white-space: nowrap;

        margin-bottom: 2px;
    }


    /* =========================================================
       CALENDAR TOOLTIP
       ========================================================= */

    .celebration-page .tooltip-box {
        position: absolute;

        left: 50%;

        bottom: calc(100% + 12px);

        width: min(240px, 80vw);

        padding: 14px;

        background: var(--card-bg);

        color: var(--text);

        border: 1px solid var(--border);

        border-radius: 16px;

        opacity: 0;

        visibility: hidden;

        pointer-events: none;

        z-index: 100;

        transform:
            translate(-50%, 8px);

        transition:
            opacity .2s ease,
            visibility .2s ease,
            transform .2s ease;

        box-shadow:
            0 20px 40px rgba(0, 0, 0, .28);
    }

    .celebration-page .celebration-day:hover .tooltip-box {
        opacity: 1;

        visibility: visible;

        transform:
            translate(-50%, 0);
    }

    /* Explicit "open" state, toggled by JS on tap — mirrors the
       :hover rule above for desktop, and drives the fixed centered
       popup on mobile (see the mobile media query below). */
    .celebration-page .celebration-day.tooltip-open .tooltip-box {
        opacity: 1;

        visibility: visible;

        pointer-events: auto;

        transform:
            translate(-50%, 0);
    }

    .celebration-page .tooltip-box::after {
        content: "";

        position: absolute;

        left: 50%;

        bottom: -8px;

        transform: translateX(-50%);

        border-width: 8px 8px 0;

        border-style: solid;

        border-color:
            var(--card-bg)
            transparent
            transparent;
    }

    .celebration-page .tooltip-title {
        margin-bottom: 6px;

        font-family: 'Fraunces', serif;

        font-size: 14px;

        font-weight: 700;

        color: var(--text);

        overflow-wrap: anywhere;
    }

    .celebration-page .tooltip-message {
        font-size: 12px;

        line-height: 1.5;

        color: var(--text);

        opacity: .75;

        overflow-wrap: anywhere;
    }

    .celebration-page .tooltip-date {
        margin-top: 10px;

        font-size: 11px;

        color: var(--text);

        opacity: .6;
    }

    .celebration-page .holiday .tooltip-title {
        color: var(--holiday-color);
    }

    .celebration-page .anniversary .tooltip-title {
        color: var(--anniversary-color);
    }

    .celebration-page .announcement .tooltip-title {
        color: var(--announcement-color);
    }

    /* Dimmed backdrop shown behind the tapped-open tooltip on
       mobile so it reads as a small popup, and taps outside close it. */
    .celebration-page .tooltip-backdrop {
        display: none;
    }


    /* =========================================================
       UPCOMING EVENTS
       ========================================================= */

    .celebration-page .events-section {
        display: flex;

        flex-direction: column;

        min-width: 0;
    }

    .celebration-page .events-section-header {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 12px;

        margin-bottom: 18px;
    }

    .celebration-page .events-section-header h3 {
        margin: 0;

        font-size: 18px;

        font-weight: 700;

        color: var(--text);
    }

    .celebration-page .events-count-badge {
        flex-shrink: 0;

        padding: 4px 10px;

        border-radius: 999px;

        background:
            color-mix(
                in srgb,
                var(--text) 8%,
                transparent
            );

        border: 1px solid var(--border);

        color: var(--text);

        font-size: 11px;

        font-weight: 600;

        opacity: .75;
    }

    .celebration-page .events-list {
        display: flex;

        flex-direction: column;

        gap: 12px;

        max-height: 520px;

        overflow-y: auto;

        padding-right: 5px;
    }

    .celebration-page .events-list::-webkit-scrollbar {
        width: 5px;
    }

    .celebration-page .events-list::-webkit-scrollbar-thumb {
        background:
            color-mix(
                in srgb,
                var(--primary) 40%,
                transparent
            );

        border-radius: 10px;
    }

    .celebration-page .event-card {
        position: relative;

        display: flex;

        align-items: center;

        gap: 12px;

        width: 100%;

        min-width: 0;

        padding:
            13px
            14px
            13px
            17px;

        border-radius: 14px;

        border: 1px solid var(--border);

        background: var(--card-bg);

        color: var(--text);

        overflow: hidden;

        transition:
            transform .2s ease,
            box-shadow .2s ease,
            border-color .2s ease;
    }

    .celebration-page .event-card::before {
        content: "";

        position: absolute;

        left: 0;

        top: 0;

        bottom: 0;

        width: 4px;

        background: var(--neutral-gray);
    }

    .celebration-page .event-card:hover {
        transform: translateX(3px);

        box-shadow:
            0 10px 25px rgba(0, 0, 0, .13);

        border-color:
            color-mix(
                in srgb,
                var(--text) 15%,
                var(--border)
            );
    }

    .celebration-page .event-card.birthday::before {
        background: var(--birthday-color);
    }

    .celebration-page .event-card.holiday::before {
        background: var(--holiday-color);
    }

    .celebration-page .event-card.anniversary::before {
        background: var(--anniversary-color);
    }

    .celebration-page .event-card.announcement::before {
        background: var(--announcement-color);
    }

    .celebration-page .event-date-box {
        min-width: 45px;

        flex-shrink: 0;

        text-align: center;
    }

    .celebration-page .event-date-box span {
        display: block;

        font-size: 9px;

        font-weight: 600;

        letter-spacing: .5px;

        text-transform: uppercase;

        color: var(--text);

        opacity: .6;
    }

    .celebration-page .event-date-box strong {
        display: block;

        font-family: 'Fraunces', serif;

        font-size: 20px;

        font-weight: 700;

        line-height: 1.2;

        color: var(--text);
    }

    .celebration-page .event-type-icon {
        width: 38px;

        height: 38px;

        min-width: 38px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 12px;

        font-size: 16px;

        background:
            color-mix(
                in srgb,
                var(--text) 6%,
                transparent
            );
    }

    .celebration-page .event-card.birthday .event-type-icon {
        background:
            color-mix(
                in srgb,
                var(--birthday-color) 15%,
                transparent
            );
    }

    .celebration-page .event-card.holiday .event-type-icon {
        background:
            color-mix(
                in srgb,
                var(--holiday-color) 15%,
                transparent
            );
    }

    .celebration-page .event-card.anniversary .event-type-icon {
        background:
            color-mix(
                in srgb,
                var(--anniversary-color) 15%,
                transparent
            );
    }

    .celebration-page .event-card.announcement .event-type-icon {
        background:
            color-mix(
                in srgb,
                var(--announcement-color) 15%,
                transparent
            );
    }

    .celebration-page .event-body {
        flex: 1;

        min-width: 0;
    }

    .celebration-page .event-title {
        margin-bottom: 2px;

        font-size: 14px;

        font-weight: 600;

        color: var(--text);

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;
    }

    .celebration-page .event-card small {
        display: block;

        font-size: 12px;

        color: var(--text);

        opacity: .6;

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;
    }

    .celebration-page .events-empty {
        text-align: center;

        padding: 40px 10px;

        color: var(--text);

        opacity: .55;

        font-size: 13px;
    }


    /* =========================================================
       LARGE TABLET
       ========================================================= */

    @media (max-width: 1200px) {

        .celebration-page {
            padding: 20px;
        }

        .celebration-page .cards {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .celebration-page .events-container {
            grid-template-columns:
                minmax(0, 1.6fr)
                minmax(280px, 1fr);
        }
    }


    /* =========================================================
       TABLET
       ========================================================= */

    @media (max-width: 992px) {

        .celebration-page {
            padding: 18px;
        }

        .celebration-page .events-container {
            grid-template-columns: 1fr;
        }

        .celebration-page .events-list {
            max-height: 450px;
        }

        .celebration-page .glass:hover {
            transform: none;
        }
    }


    /* =========================================================
       MOBILE
       IMPORTANT:
       FOUR TOP CARDS ARE NOW ONE PER ROW
       ========================================================= */

    @media (max-width: 768px) {

        .celebration-page {
            padding: 14px;
        }

        /*
         * FIX:
         * Previously this was:
         *
         * grid-template-columns: repeat(2, minmax(0, 1fr));
         *
         * That created two cards in one row.
         *
         * Now each tab/card occupies the full row.
         */

        .celebration-page .cards {
            grid-template-columns: 1fr;

            gap: 12px;

            margin-bottom: 16px;
        }

        .celebration-page .card {
            min-height: 115px;

            padding: 17px;

            border-radius: 15px;
        }

        .celebration-page .card h2 {
            font-size: 24px;
        }

        .celebration-page .card-icon {
            width: 42px;

            right: 12px;

            bottom: 12px;
        }

        .celebration-page .glass {
            padding: 15px;

            border-radius: 16px;
        }

        .celebration-page .celebration-header {
            margin-bottom: 15px;
        }

        .celebration-page .celebration-header button {
            width: 35px;

            height: 35px;
        }

        .celebration-page .celebration-weekdays,
        .celebration-page .celebration-days {
            gap: 5px;
        }

        .celebration-page .celebration-weekdays div {
            font-size: 9px;
        }

        .celebration-page .celebration-day {
            min-height: 72px;

            padding: 5px;

            border-radius: 10px;
        }

        /* Hover doesn't exist on touch devices. Tapping a day now
           toggles the tooltip via JS (.tooltip-open) instead of
           relying on :hover, and the translateY hover-lift is
           neutralized here too, since a transform on an ancestor
           would otherwise hijack the containing block of the
           fixed-position tooltip below. */
        .celebration-page .celebration-day:hover {
            transform: none;

            box-shadow: none;

            z-index: auto;
        }

        .celebration-page .celebration-day:hover .tooltip-box {
            opacity: 0;

            visibility: hidden;
        }

        /*
         * FIX: on touch devices, tapping a day makes the browser apply
         * a "sticky" :hover state to that cell. Since
         * .celebration-day:hover .tooltip-box (above) and
         * .celebration-day.tooltip-open .tooltip-box have identical
         * specificity, whichever rule is declared last in the
         * stylesheet was winning — which was the hover rule, so the
         * tap never actually showed anything. This re-declaration
         * (with !important, after the hover rule) guarantees the tap
         * state always wins regardless of any simulated :hover.
         */
        .celebration-page .celebration-day.tooltip-open .tooltip-box {
            opacity: 1 !important;

            visibility: visible !important;

            pointer-events: auto !important;
        }

        .celebration-page .date-circle {
            width: 26px;

            height: 26px;

            margin-bottom: 5px;

            font-size: 10px;
        }

        .celebration-page .event-text {
            font-size: 9px;

            line-height: 1.3;
        }

        /*
         * FIX:
         * Previously this was:
         *
         * .tooltip-box { display: none; }
         *
         * That hid celebration details entirely on mobile with no
         * way to see them. Now the same tooltip re-docks as a small
         * centered popup (driven by a tap instead of hover) so it
         * always stays fully on-screen, whichever day/column was
         * tapped.
         */

        .celebration-page .tooltip-box {
            position: fixed;

            top: 50%;
            left: 50%;
            bottom: auto;

            transform: translate(-50%, -50%) scale(.95);

            width: min(88vw, 300px);

            z-index: 101;
        }

        .celebration-page .tooltip-box::after {
            display: none;
        }

        .celebration-page .celebration-day.tooltip-open .tooltip-box {
            transform: translate(-50%, -50%) scale(1) !important;
        }

        .celebration-page .tooltip-backdrop {
            display: block;

            position: fixed;

            inset: 0;

            background: rgba(0, 0, 0, .45);

            opacity: 0;

            visibility: hidden;

            z-index: 99;

            transition: opacity .25s ease;

            pointer-events: none;
        }

        .celebration-page .tooltip-backdrop.active {
            opacity: 1;

            visibility: visible;

            pointer-events: auto;
        }

        .celebration-page .events-list {
            max-height: none;

            overflow: visible;
        }

        .celebration-page .event-card {
            padding:
                12px
                12px
                12px
                15px;
        }
    }


    /* =========================================================
       SMALL MOBILE
       ========================================================= */

    @media (max-width: 480px) {

        .celebration-page {
            padding: 10px;
        }

        /*
         * KEEP ONE CARD PER ROW
         */

        .celebration-page .cards {
            grid-template-columns: 1fr;

            gap: 9px;
        }

        .celebration-page .card {
            min-height: 105px;

            padding: 14px;

            border-radius: 13px;
        }

        .celebration-page .card > div {
            font-size: 12px;
        }

        .celebration-page .card h2 {
            font-size: 21px;
        }

        .celebration-page .card-icon {
            width: 34px;

            right: 9px;

            bottom: 9px;
        }

        .celebration-page .glass {
            padding: 12px;
        }

        .celebration-page .celebration-header p {
            font-size: 16px;
        }

        .celebration-page .celebration-header {
            grid-template-columns:
                34px 1fr 34px;

            gap: 8px;
        }

        .celebration-page .celebration-header button {
            width: 34px;

            height: 34px;
        }

        .celebration-page .celebration-weekdays,
        .celebration-page .celebration-days {
            gap: 3px;
        }

        .celebration-page .celebration-weekdays div {
            font-size: 8px;

            letter-spacing: 0;
        }

        .celebration-page .celebration-day {
            min-height: 60px;

            padding: 4px;

            border-radius: 8px;
        }

        .celebration-page .date-circle {
            width: 23px;

            height: 23px;

            margin-bottom: 3px;

            font-size: 9px;
        }

        .celebration-page .event-text {
            font-size: 8px;
        }

        .celebration-page .tooltip-box {
            width: min(92vw, 260px);

            padding: 12px 14px;

            font-size: 12px;
        }

        .celebration-page .events-section-header h3 {
            font-size: 16px;
        }

        .celebration-page .event-card {
            gap: 9px;
        }

        .celebration-page .event-date-box {
            min-width: 40px;
        }

        .celebration-page .event-date-box strong {
            font-size: 18px;
        }

        .celebration-page .event-type-icon {
            width: 34px;

            height: 34px;

            min-width: 34px;

            border-radius: 10px;

            font-size: 14px;
        }

        .celebration-page .event-title {
            font-size: 13px;
        }

        .celebration-page .event-card small {
            font-size: 11px;
        }
    }


    /* =========================================================
       VERY SMALL DEVICES
       ========================================================= */

    @media (max-width: 360px) {

        /*
         * Still one card per row.
         */

        .celebration-page .cards {
            grid-template-columns: 1fr 1fr;
        }

        .celebration-page .celebration-day {
            min-height: 55px;
        }

        .celebration-page .event-text {
            display: none;
        }
    }


    /* =========================================================
       ACCESSIBILITY
       ========================================================= */

    @media (prefers-reduced-motion: reduce) {

        .celebration-page *,
        .celebration-page *::before,
        .celebration-page *::after {
            scroll-behavior: auto !important;

            transition: none !important;
        }
    }
</style>


<div class="celebration-page">

    {{-- =====================================================
         TOP CARDS
    ====================================================== --}}

    <div class="cards">

        {{-- Attendance --}}
        <a
            href="{{ route('index.page') }}"
            class="card-link"
        >
            <div class="card attendance-card">

                <div>
                    Attendance
                </div>

                <h2>
                    {{ $presentDays }}/{{ $totalDaysInMonth }}
                </h2>

                <img
                    src="{{ asset('img/Mask group (14) (1).png') }}"
                    class="card-icon"
                    alt=""
                >

            </div>
        </a>


        {{-- Leaves --}}
        <a
            href="{{ route('leave.page') }}"
            class="card-link"
        >
            <div class="card leave-card">

                <div>
                    Leaves
                </div>

                <h2>
                    {{ $currentMonthLeaves }}
                </h2>

                <img
                    src="{{ asset('img/Mask group (15) (1).png') }}"
                    class="card-icon"
                    alt=""
                >

            </div>
        </a>


        {{-- Policy --}}
        <a
            href="{{ route('policy.company') }}"
            class="card-link"
        >
            <div class="card policy-card">

                <div>
                    Policy
                </div>

                <h2>
                    View
                </h2>

                <img
                    src="{{ asset('img/Mask group (16) (1).png') }}"
                    class="card-icon"
                    alt=""
                >

            </div>
        </a>


        {{-- Holidays --}}
        <a
            href="{{ route('holidays') }}"
            class="card-link"
        >
            <div class="card holiday-card">

                <div>
                    Holidays
                </div>

                <h2>
                    View
                </h2>

                <img
                    src="{{ asset('img/Mask group (17) (1).png') }}"
                    class="card-icon"
                    alt=""
                >

            </div>
        </a>

    </div>


    {{-- =====================================================
         EVENTS AREA
    ====================================================== --}}

    <div class="events-container">

        {{-- =================================================
             CALENDAR
        ================================================== --}}

        <div class="glass celebrations-box">

            <div class="celebration-header">

                <button
                    type="button"
                    onclick="changeCelebrationMonth(-1)"
                    aria-label="Previous month"
                >
                    ←
                </button>

                <div>
                    <p id="celebrationMonth"></p>
                </div>

                <button
                    type="button"
                    onclick="changeCelebrationMonth(1)"
                    aria-label="Next month"
                >
                    →
                </button>

            </div>


            {{-- Weekdays --}}
            <div class="celebration-weekdays">

                <div>Sun</div>
                <div>Mon</div>
                <div>Tue</div>
                <div>Wed</div>
                <div>Thu</div>
                <div>Fri</div>
                <div>Sat</div>

            </div>


            {{-- Calendar days --}}
            <div
                class="celebration-days"
                id="celebrationDays"
            ></div>

            {{-- Dimmed backdrop for the tap-to-show mobile tooltip popup --}}
            <div class="tooltip-backdrop" id="celebrationTooltipBackdrop"></div>

        </div>


        {{-- =================================================
             UPCOMING EVENTS
        ================================================== --}}

        <div class="glass events-section">

            <div class="events-section-header">

                <h3>
                    Upcoming Events
                </h3>

                <span
                    class="events-count-badge"
                    id="eventsCount"
                >
                    0
                </span>

            </div>

            <div
                class="events-list"
                id="upcomingEvents"
            ></div>

        </div>

    </div>

</div>


<script>

    /* =====================================================
       CELEBRATION CALENDAR
    ====================================================== */

    const celebrationDate = new Date();

    const apiCelebrations =
        @json($celebrations['data'] ?? []);

    let celebrationEvents = {};


    /* =====================================================
       FORMAT DATE
    ====================================================== */

    function formatCelebrationDate(
        year,
        month,
        day
    ) {

        return year + '-' +
            String(month + 1).padStart(2, '0') + '-' +
            String(day).padStart(2, '0');

    }


    /* =====================================================
       EVENT TYPE
    ====================================================== */

    function getEventType(type) {

        switch (type) {

            case 'BIRTHDAY':
                return 'birthday';

            case 'ANNIVERSARY':
                return 'anniversary';

            case 'HOLIDAY':
                return 'holiday';

            case 'ANNOUNCEMENT':
                return 'announcement';

            default:
                return 'normal';
        }
    }


    /* =====================================================
       EVENT ICON
    ====================================================== */

    function getEventIcon(type) {

        switch (type) {

            case 'BIRTHDAY':
                return '🎂';

            case 'ANNIVERSARY':
                return '🎉';

            case 'HOLIDAY':
                return '🎄';

            case 'ANNOUNCEMENT':
                return '📢';

            default:
                return '📌';
        }
    }


    /* =====================================================
       EVENT TEXT
    ====================================================== */

    function getEventText(event) {

        switch (event.type) {

            case 'BIRTHDAY':

                return `🎂 ${event.employee?.name || ''}`;


            case 'ANNIVERSARY': {

                const years =
                    event.meta?.yearsCompleted ||
                    event.meta?.years ||
                    '';

                return `🎉 ${event.employee?.name || ''} ${
                    years
                        ? `(${years} Year${years > 1 ? 's' : ''})`
                        : ''
                }`;
            }


            case 'HOLIDAY':

                return `🎄 ${event.title || ''}`;


            case 'ANNOUNCEMENT':

                return `📢 ${event.title || ''}`;


            default:

                return event.message || '';
        }
    }


    /* =====================================================
       PREPARE EVENT DATE
    ====================================================== */

    function getAdjustedEventDate(
        event,
        year
    ) {

        const eventDate =
            new Date(event.date);

        if (
            event.type === 'BIRTHDAY' ||
            event.type === 'ANNIVERSARY'
        ) {

            eventDate.setFullYear(year);
        }

        return eventDate;
    }


    /* =====================================================
       LOAD CURRENT MONTH
    ====================================================== */

    function loadMonthEvents() {

        celebrationEvents = {};

        const currentMonth =
            celebrationDate.getMonth();

        const currentYear =
            celebrationDate.getFullYear();


        apiCelebrations.forEach(event => {

            const eventDate =
                getAdjustedEventDate(
                    event,
                    currentYear
                );


            if (event.type === 'ANNIVERSARY') {

                const joiningYear =
                    new Date(event.date).getFullYear();

                const completedYears =
                    currentYear - joiningYear;

                event.meta = {
                    ...(event.meta || {}),
                    yearsCompleted:
                        completedYears
                };
            }


            if (
                eventDate.getMonth() !== currentMonth ||
                eventDate.getFullYear() !== currentYear
            ) {

                return;
            }


            const formattedDate =
                formatCelebrationDate(
                    eventDate.getFullYear(),
                    eventDate.getMonth(),
                    eventDate.getDate()
                );


            if (!celebrationEvents[formattedDate]) {

                celebrationEvents[formattedDate] = [];
            }


            celebrationEvents[formattedDate].push({

                type:
                    getEventType(event.type),

                text:
                    getEventText(event),

                title:
                    event.title || '',

                message:
                    event.message || '',

                displayDate:
                    eventDate.toLocaleDateString(
                        'en-IN',
                        {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric'
                        }
                    )
            });

        });


        renderCelebrationCalendar();

        renderUpcomingEvents();
    }


    /* =====================================================
       RENDER CALENDAR
    ====================================================== */

    function renderCelebrationCalendar() {

        const year =
            celebrationDate.getFullYear();

        const month =
            celebrationDate.getMonth();

        const today =
            new Date();


        const monthElement =
            document.getElementById(
                'celebrationMonth'
            );


        monthElement.innerText =
            celebrationDate.toLocaleDateString(
                'en-US',
                {
                    month: 'long',
                    year: 'numeric'
                }
            );


        const container =
            document.getElementById(
                'celebrationDays'
            );


        container.innerHTML = '';


        const firstDay =
            new Date(
                year,
                month,
                1
            ).getDay();


        const totalDays =
            new Date(
                year,
                month + 1,
                0
            ).getDate();


        /* Empty cells */

        for (
            let i = 0;
            i < firstDay;
            i++
        ) {

            const emptyCell =
                document.createElement('div');

            emptyCell.setAttribute(
                'aria-hidden',
                'true'
            );

            container.appendChild(
                emptyCell
            );
        }


        /* Calendar days */

        for (
            let day = 1;
            day <= totalDays;
            day++
        ) {

            const fullDate =
                formatCelebrationDate(
                    year,
                    month,
                    day
                );


            let classes = [
                'celebration-day',
                'normal'
            ];


            let content = `
                <span class="date-circle gray">
                    ${day}
                </span>
            `;


            const isToday =
                day === today.getDate() &&
                month === today.getMonth() &&
                year === today.getFullYear();


            if (isToday) {

                classes.push('today');
            }


            /* Events */

            if (celebrationEvents[fullDate]) {

                const events =
                    celebrationEvents[fullDate];

                const firstEvent =
                    events[0];


                classes = [
                    'celebration-day',
                    firstEvent.type
                ];


                if (isToday) {

                    classes.push('today');
                }


                let circleColor =
                    'blue';


                if (
                    firstEvent.type === 'holiday'
                ) {

                    circleColor =
                        'orange';
                }


                if (
                    firstEvent.type === 'announcement'
                ) {

                    circleColor =
                        'purple';
                }


                if (
                    firstEvent.type === 'anniversary'
                ) {

                    circleColor =
                        'green';
                }


                content = `

                    <span class="date-circle ${circleColor}">
                        ${day}
                    </span>

                    <div class="event-text">

                        ${events.map(event => `
                            <div title="${escapeHtml(event.text)}">
                                ${escapeHtml(event.text)}
                            </div>
                        `).join('')}

                    </div>

                    <div class="tooltip-box">

                        ${events.map(event => `

                            <div style="margin-bottom:10px;">

                                <div class="tooltip-title">
                                    ${escapeHtml(
                                        event.title ||
                                        'Celebration'
                                    )}
                                </div>

                                <div class="tooltip-message">
                                    ${escapeHtml(
                                        event.message ||
                                        ''
                                    )}
                                </div>

                                <div class="tooltip-date">
                                    📅 ${escapeHtml(
                                        event.displayDate
                                    )}
                                </div>

                            </div>

                        `).join('')}

                    </div>
                `;
            }


            const cell =
                document.createElement('div');


            cell.className =
                classes.join(' ');


            cell.innerHTML =
                content;


            container.appendChild(
                cell
            );
        }
    }


    /* =====================================================
       ESCAPE HTML
    ====================================================== */

    function escapeHtml(value) {

        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }


    /* =====================================================
       UPCOMING EVENTS
    ====================================================== */

    function renderUpcomingEvents() {

        const container =
            document.getElementById(
                'upcomingEvents'
            );


        const countBadge =
            document.getElementById(
                'eventsCount'
            );


        container.innerHTML = '';


        const currentMonth =
            celebrationDate.getMonth();

        const currentYear =
            celebrationDate.getFullYear();


        const filteredEvents = [];


        apiCelebrations.forEach(event => {

            const eventDate =
                getAdjustedEventDate(
                    event,
                    currentYear
                );


            if (
                event.type === 'ANNIVERSARY'
            ) {

                const joiningYear =
                    new Date(event.date).getFullYear();

                const completedYears =
                    currentYear - joiningYear;

                event.meta = {
                    ...(event.meta || {}),
                    yearsCompleted:
                        completedYears
                };
            }


            if (
                eventDate.getMonth() === currentMonth &&
                eventDate.getFullYear() === currentYear
            ) {

                filteredEvents.push({

                    ...event,

                    adjustedDate:
                        eventDate
                });
            }

        });


        filteredEvents.sort(
            (a, b) =>
                a.adjustedDate -
                b.adjustedDate
        );


        countBadge.textContent =
            filteredEvents.length;


        if (
            filteredEvents.length === 0
        ) {

            container.innerHTML = `

                <div class="events-empty">
                    No celebrations this month
                </div>

            `;

            return;
        }


        filteredEvents.forEach(event => {

            const eventDate =
                event.adjustedDate;


            const month =
                eventDate.toLocaleString(
                    'en-US',
                    {
                        month: 'short'
                    }
                );


            const day =
                String(
                    eventDate.getDate()
                ).padStart(2, '0');


            const typeClass =
                getEventType(
                    event.type
                );


            const icon =
                getEventIcon(
                    event.type
                );


            let subtitle = '';


            if (
                event.type === 'BIRTHDAY'
            ) {

                subtitle =
                    event.employee?.name || '';

            } else if (
                event.type === 'ANNIVERSARY'
            ) {

                subtitle =
                    `${event.employee?.name || ''}${
                        event.meta?.yearsCompleted
                            ? ` · ${event.meta.yearsCompleted} yr${
                                event.meta.yearsCompleted > 1
                                    ? 's'
                                    : ''
                            }`
                            : ''
                    }`;

            } else {

                subtitle =
                    event.message || '';
            }


            container.innerHTML += `

                <div class="event-card ${typeClass}">

                    <div class="event-date-box">

                        <span>
                            ${escapeHtml(month)}
                        </span>

                        <strong>
                            ${escapeHtml(day)}
                        </strong>

                    </div>


                    <div class="event-type-icon">
                        ${icon}
                    </div>


                    <div class="event-body">

                        <div class="event-title">
                            ${escapeHtml(
                                event.title ||
                                'Celebration'
                            )}
                        </div>

                        <small>
                            ${escapeHtml(subtitle)}
                        </small>

                    </div>

                </div>

            `;
        });
    }


    /* =====================================================
       CHANGE MONTH
    ====================================================== */

    function changeCelebrationMonth(offset) {

        closeAllCelebrationTooltips();

        celebrationDate.setMonth(
            celebrationDate.getMonth() +
            offset
        );

        loadMonthEvents();
    }


    /* =====================================================
       📱 TAP-TO-SHOW TOOLTIP (mobile)
       Hover doesn't exist on touch devices, so tapping a day
       toggles the same tooltip via a class instead. The listener
       lives on the persistent #celebrationDays container (event
       delegation) since the day cells themselves get rebuilt
       every month.
    ====================================================== */

    const celebrationDaysGrid =
        document.getElementById('celebrationDays');

    const celebrationTooltipBackdrop =
        document.getElementById('celebrationTooltipBackdrop');


    function closeAllCelebrationTooltips() {

        document
            .querySelectorAll('.celebration-day.tooltip-open')
            .forEach(function (d) {
                d.classList.remove('tooltip-open');
            });

        if (celebrationTooltipBackdrop) {
            celebrationTooltipBackdrop.classList.remove('active');
        }
    }


    celebrationDaysGrid.addEventListener('click', function (e) {

        const dayEl = e.target.closest('.celebration-day');
        if (!dayEl) return;

        const tooltip = dayEl.querySelector('.tooltip-box');
        if (!tooltip) return; // no event on this day, nothing to show

        const wasOpen = dayEl.classList.contains('tooltip-open');
        closeAllCelebrationTooltips();

        if (!wasOpen) {
            dayEl.classList.add('tooltip-open');

            if (celebrationTooltipBackdrop) {
                celebrationTooltipBackdrop.classList.add('active');
            }
        }
    });


    document.addEventListener('click', function (e) {
        if (!e.target.closest('.celebration-day')) {
            closeAllCelebrationTooltips();
        }
    });


    if (celebrationTooltipBackdrop) {
        celebrationTooltipBackdrop.addEventListener(
            'click',
            closeAllCelebrationTooltips
        );
    }


    window.addEventListener('resize', closeAllCelebrationTooltips);


    /* =====================================================
       INITIALIZE
    ====================================================== */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            loadMonthEvents();

        }
    );

</script>

@endsection