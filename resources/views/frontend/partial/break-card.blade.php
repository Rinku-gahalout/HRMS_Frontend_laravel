

<style>
    .brk { transition: border-color .3s ease, box-shadow .3s ease; }
    .brk.is-on {
        border-color: color-mix(in srgb, var(--warning) 60%, var(--border));
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--warning) 14%, transparent), 0 4px 16px rgba(0,0,0,.08);
    }
    .brk.is-over {
        border-color: color-mix(in srgb, var(--danger) 60%, var(--border));
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--danger) 14%, transparent), 0 4px 16px rgba(0,0,0,.08);
    }
    .brk-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:6px; }
    .brk .brk-head h3 { margin:0; }

    /* Status pill */
    .brk-pill {
        display:inline-flex; align-items:center; gap:8px; padding:4px 12px 4px 10px;
        border-radius:999px; font-size:12.5px; font-weight:600; color:var(--text);
        background:color-mix(in srgb, var(--success) 12%, transparent);
        border:1px solid color-mix(in srgb, var(--success) 40%, transparent);
        transition:background .3s ease, border-color .3s ease;
    }
    .brk.is-on .brk-pill { background:color-mix(in srgb, var(--warning) 14%, transparent); border-color:color-mix(in srgb, var(--warning) 50%, transparent); }
    .brk.is-over .brk-pill { background:color-mix(in srgb, var(--danger) 14%, transparent); border-color:color-mix(in srgb, var(--danger) 50%, transparent); }
    .brk-dot { width:8px; height:8px; border-radius:50%; background:var(--success); }
    .brk.is-on .brk-dot { background:var(--warning); animation:brk-pulse 1.8s ease-out infinite; }
    .brk.is-over .brk-dot { background:var(--danger); }
    @keyframes brk-pulse {
        0% { box-shadow:0 0 0 0 color-mix(in srgb, var(--warning) 55%, transparent); }
        100% { box-shadow:0 0 0 8px transparent; }
    }

    /* Type selector */
    .brk-types { display:block; margin:10px 0 4px; padding:0; border:0; min-width:0; }
    .brk-types[hidden] { display:none; }
    .brk-types legend { float:left; width:100%; padding:0; margin:0 0 8px; font-size:12.5px; font-weight:600; opacity:.7; }
    .brk-types-grid { clear:both; display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:8px; }
    .brk-type { position:relative; min-width:0; }
    .brk-type input { position:absolute; opacity:0; pointer-events:none; }
    .brk-type label {
        display:flex; align-items:center; gap:10px; height:100%; min-height:54px; padding:8px 12px;
        border:1px solid var(--border); border-radius:12px; cursor:pointer; text-align:left;
        transition:border-color .2s ease, background .2s ease, transform .2s ease;
    }
    .brk-type label:hover { border-color:color-mix(in srgb, var(--warning) 55%, var(--border)); transform:translateY(-1px); }
    .brk-type input:checked + label { border-color:var(--warning); background:color-mix(in srgb, var(--warning) 14%, transparent); }
    .brk-type input:focus-visible + label { outline:3px solid color-mix(in srgb, var(--primary) 60%, transparent); outline-offset:2px; }
    .brk-type-emoji { flex:0 0 auto; font-size:20px; line-height:1; }
    .brk-type-text { display:flex; flex-direction:column; min-width:0; }
    .brk-type-name { font-size:13.5px; font-weight:600; line-height:1.25; }
    .brk-type-min { font-size:12px; opacity:.65; font-variant-numeric:tabular-nums; }

    /* Dial */
    .brk-dial { position:relative; width:min(100%, 210px); margin:12px auto 14px; }
    .brk-dial svg { display:block; width:100%; height:auto; }
    .brk-track { fill:none; stroke:var(--border); stroke-width:12; }
    .brk-progress { fill:none; stroke:var(--warning); stroke-width:12; stroke-linecap:round; transition:stroke-dashoffset 1s linear, stroke .3s ease; }
    .brk.is-over .brk-progress { stroke:var(--danger); }
    .brk-tick { stroke:var(--border); stroke-width:3; stroke-linecap:round; transition:stroke .4s ease; }
    .brk-tick.lit { stroke:var(--warning); }
    .brk.is-over .brk-tick.lit { stroke:var(--danger); }
    .brk-readout { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; pointer-events:none; }
    .brk-time { font-family:'Fraunces', serif; font-weight:700; font-size:36px; line-height:1.05; letter-spacing:-.01em; font-variant-numeric:tabular-nums; font-feature-settings:"tnum"; color:var(--text); }
    .brk-caption { width:120px; margin-top:6px; font-size:12px; line-height:1.3; color:var(--text); opacity:.65; }
    .brk.is-over .brk-caption { color:var(--danger); opacity:1; font-weight:600; }

    /* Summary */
    .brk-stats { display:grid; grid-template-columns:1fr 1fr; margin:0; border:1px solid var(--border); border-radius:12px; text-align:left; }
    .brk-stats > div { min-width:0; padding:10px 14px; }
    .brk-stats > div + div { border-left:1px solid var(--border); }
    .brk-stats dt { margin:0; font-size:12px; font-weight:500; opacity:.65; }
    .brk-stats dd { margin:2px 0 0; font-size:15px; font-weight:600; overflow-wrap:anywhere; }

    /* Button */
    .brk-btn {
        display:flex; align-items:center; justify-content:center; gap:8px; width:100%; min-height:46px;
        margin-top:14px; padding:10px 16px; border:0; border-radius:10px; font-size:15px; font-weight:700;
        cursor:pointer; transition:transform .2s ease, box-shadow .2s ease, filter .2s ease;
    }
    .brk-btn svg { flex:0 0 auto; }
    .brk-btn.start { background:var(--warning); color:color-mix(in srgb, var(--warning) 10%, black); }
    .brk-btn.end { background:var(--success); color:#fff; }
    .brk-btn:hover { transform:translateY(-1px); filter:brightness(1.06); box-shadow:0 8px 18px rgba(0,0,0,.16); }
    .brk-btn:focus-visible { outline:3px solid color-mix(in srgb, var(--primary) 60%, transparent); outline-offset:2px; }
    .brk-btn:disabled { opacity:.7; cursor:progress; transform:none; box-shadow:none; }
    .brk-error { margin:10px 0 0; font-size:13px; color:var(--danger); }

    /* Timeline */
    .brk-feed { margin-top:18px; padding-top:14px; border-top:1px solid var(--border); text-align:left; }
    .brk-feed-head { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; }
    .brk-feed-title { font-size:14px; font-weight:600; }
    .brk-count {
        min-width:22px; padding:2px 8px; border-radius:999px; text-align:center;
        font-size:11.5px; font-weight:700; font-variant-numeric:tabular-nums;
        color:var(--text);
        background:color-mix(in srgb, var(--warning) 16%, transparent);
        border:1px solid color-mix(in srgb, var(--warning) 40%, transparent);
    }
    .brk-count[hidden] { display:none; }
    .brk-empty { margin:0; font-size:13px; line-height:1.5; opacity:.65; }

    /* ---------- Styled scroller ---------- */
    .brk-scroll {
        position:relative;
        border:1px solid var(--border);
        border-radius:14px;
        background:color-mix(in srgb, var(--text) 2.5%, transparent);
        overflow:hidden;
    }
    .brk-scroll-area {
        max-height:300px;
        overflow-y:auto;
        overflow-x:hidden;
        padding:8px 10px 8px 14px;
        scroll-behavior:smooth;
        overscroll-behavior:contain;
        -webkit-overflow-scrolling:touch;
        scrollbar-width:thin;
        scrollbar-color:color-mix(in srgb, var(--warning) 60%, var(--border)) transparent;
    }
    .brk-scroll-area:focus-visible { outline:3px solid color-mix(in srgb, var(--primary) 60%, transparent); outline-offset:-3px; border-radius:14px; }
    .brk-scroll-area::-webkit-scrollbar { width:10px; }
    .brk-scroll-area::-webkit-scrollbar-track { margin:8px 0; background:transparent; }
    .brk-scroll-area::-webkit-scrollbar-thumb {
        border:3px solid transparent;
        border-radius:999px;
        background-clip:padding-box;
        background-color:color-mix(in srgb, var(--warning) 45%, var(--border));
        transition:background-color .2s ease;
    }
    .brk-scroll-area::-webkit-scrollbar-thumb:hover,
    .brk-scroll-area::-webkit-scrollbar-thumb:active {
        background-color:var(--warning);
    }

    /* Fade edges: hint that there is more above / below */
    .brk-scroll::before,
    .brk-scroll::after {
        content:''; position:absolute; left:0; right:10px; height:26px;
        z-index:2; pointer-events:none; opacity:1; transition:opacity .25s ease;
    }
    .brk-scroll::before { top:0; background:linear-gradient(to bottom, var(--card-bg), transparent); }
    .brk-scroll::after { bottom:0; background:linear-gradient(to top, var(--card-bg), transparent); }
    .brk-scroll.is-top::before { opacity:0; }
    .brk-scroll.is-bottom::after { opacity:0; }

    /* "Latest" jump button (appears after scrolling down) */
    .brk-jump {
        position:absolute; top:10px; left:50%; z-index:3;
        display:inline-flex; align-items:center; gap:6px;
        padding:5px 12px; border:0; border-radius:999px;
        font-size:12px; font-weight:700; cursor:pointer;
        background:var(--warning); color:color-mix(in srgb, var(--warning) 10%, black);
        box-shadow:0 6px 16px rgba(0,0,0,.2);
        transform:translateX(-50%);
        transition:transform .2s ease, filter .2s ease, opacity .2s ease;
    }
    .brk-jump[hidden] { display:none; }
    .brk-jump:hover { filter:brightness(1.07); transform:translateX(-50%) translateY(-1px); }
    .brk-jump:focus-visible { outline:3px solid color-mix(in srgb, var(--primary) 60%, transparent); outline-offset:2px; }

    .brk-feed ul {
        position:relative; margin:0; padding:0 0 0 18px; list-style:none;
    }
    .brk-feed ul::before { content:''; position:absolute; left:4px; top:8px; bottom:8px; width:2px; background:var(--border); }
    .brk-feed li { position:relative; display:flex; justify-content:space-between; align-items:flex-start; gap:12px; padding:7px 0; font-size:13px; line-height:1.4; }
    .brk-feed li::before {
        content:''; position:absolute; left:-18px; top:12px; width:10px; height:10px; border-radius:50%;
        background:var(--border); box-shadow:0 0 0 3px var(--card-bg);
    }
    .brk-feed li.k-start::before { background:var(--warning); }
    .brk-feed li.k-end::before { background:var(--success); }
    .brk-feed li.k-over::before { background:var(--danger); }
    .brk-feed li.k-remind::before { background:var(--border); }
    .brk-item-main { min-width:0; }
    .brk-item-title { font-weight:600; }
    .brk-item-sub { display:block; margin-top:1px; font-size:12px; opacity:.65; font-variant-numeric:tabular-nums; }
    .brk-feed li time { flex:0 0 auto; font-size:12px; font-weight:400; font-variant-numeric:tabular-nums; opacity:.6; }
    .brk-feed li.brk-new { animation:brk-in .35s ease, brk-notification-pulse 1.2s ease; }
    @keyframes brk-in { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }
    @keyframes brk-notification-pulse {
        0% { background:transparent; }
        35% { background:color-mix(in srgb, var(--warning) 14%, transparent); }
        100% { background:transparent; }
    }

    /* Toast */
    .brk-toast {
        position:fixed; right:20px; bottom:20px; z-index:99999; width:min(360px, calc(100vw - 40px));
        padding:14px 16px; border:1px solid color-mix(in srgb, var(--warning) 45%, var(--border));
        border-radius:12px; background:var(--card-bg); color:var(--text);
        box-shadow:0 12px 30px rgba(0,0,0,.18); opacity:0; transform:translateY(14px);
        pointer-events:none; transition:opacity .25s ease, transform .25s ease;
    }
    .brk-toast.show { opacity:1; transform:translateY(0); }
    .brk-toast.k-end { border-color:color-mix(in srgb, var(--success) 55%, var(--border)); }
    .brk-toast.k-over { border-color:color-mix(in srgb, var(--danger) 55%, var(--border)); }
    .brk-toast-title { margin-bottom:4px; font-size:13px; font-weight:700; }
    .brk-toast-message { font-size:13px; line-height:1.45; opacity:.85; }

    @media (max-width:380px) {
        .brk-time { font-size:30px; }
        .brk-stats > div { padding:9px 11px; }
        .brk-type label { padding:8px 10px; gap:8px; }
        .brk-toast { right:10px; bottom:10px; width:calc(100vw - 20px); }
    }
    @media (prefers-reduced-motion: reduce) {
        .brk, .brk-pill, .brk-progress, .brk-tick, .brk-type label, .brk-btn, .brk-toast { transition:none; }
        .brk-dot, .brk-feed li.brk-new { animation:none; }
    }
</style>

<!-- Break Card -->
<div class="glass brk" id="breakBox">

    <div class="brk-head">
        <h3>Break</h3>
        <span class="brk-pill">
            <span class="brk-dot"></span>
            <span id="breakStatusLabel">Not on break</span>
        </span>
    </div>

    <fieldset class="brk-types" id="breakTypes">
        <legend>Choose break type</legend>
        <div class="brk-types-grid" id="breakTypeList"><!-- rendered by JS --></div>
    </fieldset>

    <div class="brk-dial">
        <svg viewBox="0 0 200 200" aria-hidden="true">
            <circle class="brk-track" cx="100" cy="100" r="80" />
            <circle id="breakProgressCircle" class="brk-progress" cx="100" cy="100" r="80" transform="rotate(-90 100 100)" />
            <g id="breakTicks"></g>
        </svg>
        <div class="brk-readout">
            <div class="brk-time" id="breakTimer" role="timer">00:00</div>
            <div class="brk-caption" id="breakCaption">No break running</div>
        </div>
    </div>

    <dl class="brk-stats">
        <div>
            <dt>Started at</dt>
            <dd id="breakStartedAt">&ndash;</dd>
        </div>
        <div>
            <dt>Today</dt>
            <dd id="breakTodayVal">&ndash;</dd>
        </div>
    </dl>

    <button type="button" id="breakBtn" class="brk-btn start">
        <span>Start break</span>
    </button>

    <p class="brk-error" id="breakError" role="alert" hidden></p>

    <div class="brk-feed">
        <div class="brk-feed-head">
            <div class="brk-feed-title">Today's activity</div>
            <span class="brk-count" id="breakCount" hidden>0</span>
        </div>

        <p class="brk-empty" id="breakEmpty">Start a break and its updates will show up here.</p>

        <div class="brk-scroll is-top is-bottom" id="breakScroll" hidden>
            <div class="brk-scroll-area" id="breakScrollArea" tabindex="0" role="region" aria-label="Today's break activity">
                <ul id="breakNotifList" aria-live="polite" aria-relevant="additions"></ul>
            </div>

            <button type="button" class="brk-jump" id="breakJump" hidden>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>
                Latest
            </button>
        </div>
    </div>

</div>

<!-- Toast -->
<div id="breakToast" class="brk-toast" role="status" aria-live="polite" aria-atomic="true">
    <div id="breakToastTitle" class="brk-toast-title">Break</div>
    <div id="breakToastMessage" class="brk-toast-message"></div>
</div>
<!-- /Break Card -->


<script>
(function () {
    'use strict';

    /* =========================
       CONFIG
    ========================= */

    const URLS = {
        start: @json(route('break.start')),
        pause: @json(route('break.pause')),
        status: @json(route('break.status')),
        notifications: @json(route('break.notifications')),
        read: @json(route('break.notifications.read', ['id' => '__ID__']))
    };

    const CSRF = @json(csrf_token());

    /* Fixed break types. Add more here. */
    const BREAK_TYPES = [
        { key: 'tea',   label: 'Tea break',   minutes: 10, emoji: '☕' },
        { key: 'lunch', label: 'Lunch break', minutes: 45, emoji: '🍽️' }
    ];

    const DEFAULT_TYPE_KEY = 'tea';
    const FALLBACK_TYPE = { key: 'break', label: 'Break', minutes: 60, emoji: '' };

    const STORE_ACTIVE = 'brk.activeBreak';
    const STORE_LAST = 'brk.lastType';
    /* { day: 'YYYY-MM-DD', ids: ['start-34', 'end-34', 'notif-68'] } */
    const STORE_TOASTED = 'brk.toastedEvents';

    const POLL_MS = 30 * 1000;
    const RADIUS = 80;
    const RING = 2 * Math.PI * RADIUS;
    const TICK_SECONDS = 5 * 60;
    const MAX_EVENTS_SHOWN = 40;

    const ICONS = {
        start: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>',
        end: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
    };
    const LABELS = { start: 'Start break', end: 'End break' };


    /* =========================
       ELEMENTS
    ========================= */

    const box = document.getElementById('breakBox');
    const btn = document.getElementById('breakBtn');
    const typesEl = document.getElementById('breakTypes');
    const typeListEl = document.getElementById('breakTypeList');
    const statusLabel = document.getElementById('breakStatusLabel');
    const timerEl = document.getElementById('breakTimer');
    const captionEl = document.getElementById('breakCaption');
    const ring = document.getElementById('breakProgressCircle');
    const ticksGroup = document.getElementById('breakTicks');
    const startedEl = document.getElementById('breakStartedAt');
    const todayEl = document.getElementById('breakTodayVal');
    const errorEl = document.getElementById('breakError');
    const emptyEl = document.getElementById('breakEmpty');
    const notifList = document.getElementById('breakNotifList');
    const scrollWrap = document.getElementById('breakScroll');
    const scrollArea = document.getElementById('breakScrollArea');
    const jumpBtn = document.getElementById('breakJump');
    const countEl = document.getElementById('breakCount');
    const toastEl = document.getElementById('breakToast');
    const toastTitleEl = document.getElementById('breakToastTitle');
    const toastMessageEl = document.getElementById('breakToastMessage');


    /* =========================
       STATE
    ========================= */

    let onBreak = false;
    let breakStart = null;
    let timerId = null;
    let busy = false;
    let litCount = 0;
    let current = findType(DEFAULT_TYPE_KEY) || BREAK_TYPES[0];
    let ticks = [];

    /* Latest server data used to build the timeline. */
    let lastHistory = [];
    let lastActive = null;
    let lastNotifs = [];
    let statusLoaded = false;
    let notifsLoaded = false;
    let primed = false;           // first full render is silent (no toast)

    const renderedIds = new Set(); // timeline entries already drawn
    let toasted = loadToasted();   // entries already toasted today (persisted)
    let timelineDay = dayKey();
    let toastTimer = null;


    /* =========================
       STORAGE / DAY HELPERS
    ========================= */

    function storeGet(key) { try { return JSON.parse(localStorage.getItem(key)); } catch (e) { return null; } }
    function storeSet(key, value) { try { localStorage.setItem(key, JSON.stringify(value)); } catch (e) {} }
    function storeRemove(key) { try { localStorage.removeItem(key); } catch (e) {} }

    function pad(n) { return String(n).padStart(2, '0'); }

    function dayKey(date) {
        const d = date || new Date();
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function isToday(date) { return !!date && dayKey(date) === dayKey(); }

    function loadToasted() {
        const saved = storeGet(STORE_TOASTED);
        if (saved && saved.day === dayKey() && Array.isArray(saved.ids)) {
            return new Set(saved.ids);
        }
        return new Set();
    }

    function saveToasted() {
        storeSet(STORE_TOASTED, { day: dayKey(), ids: Array.from(toasted).slice(-300) });
    }

    function rolloverIfNewDay() {
        const today = dayKey();
        if (today === timelineDay) return;
        timelineDay = today;
        renderedIds.clear();
        toasted = new Set();
        saveToasted();
        notifList.innerHTML = '';
        emptyEl.hidden = false;
        scrollWrap.hidden = true;
        countEl.hidden = true;
    }


    /* =========================
       SCROLLER
    ========================= */

    /* Fade edges + "Latest" button follow the scroll position. */
    function updateScrollState() {
        const top = scrollArea.scrollTop;
        const atTop = top <= 2;
        const atBottom = top + scrollArea.clientHeight >= scrollArea.scrollHeight - 2;

        scrollWrap.classList.toggle('is-top', atTop);
        scrollWrap.classList.toggle('is-bottom', atBottom);

        jumpBtn.hidden = top < 80;
    }

    function scrollToLatest() {
        const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        scrollArea.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    }


    /* =========================
       BREAK TYPE HELPERS
    ========================= */

    function findType(key) {
        return BREAK_TYPES.find(function (t) { return t.key === key; }) || null;
    }

    /* Type object for any break row coming from the server. */
    function typeFromRow(row) {
        const key = row && (row.break_type || row.type);
        const known = key && findType(key);
        if (known) return known;

        const minutes = Number(row && row.break_time) || 0;
        if (minutes > 0) {
            return BREAK_TYPES.find(function (t) { return t.minutes === minutes; }) ||
                { key: 'break', label: 'Break', minutes: minutes, emoji: '' };
        }
        return FALLBACK_TYPE;
    }

    function totalSeconds() { return current.minutes * 60; }

    function tickCount() {
        return Math.max(1, Math.floor(current.minutes / (TICK_SECONDS / 60)));
    }

    function selectedType() {
        const checked = typesEl.querySelector('input[name="brkType"]:checked');
        return (checked && findType(checked.value)) || current;
    }

    function renderTypes() {
        const last = storeGet(STORE_LAST);
        const initial = findType(last) || findType(DEFAULT_TYPE_KEY) || BREAK_TYPES[0];

        BREAK_TYPES.forEach(function (t) {
            const wrap = document.createElement('div');
            wrap.className = 'brk-type';

            const input = document.createElement('input');
            input.type = 'radio';
            input.name = 'brkType';
            input.id = 'brkType_' + t.key;
            input.value = t.key;
            input.checked = t.key === initial.key;

            const label = document.createElement('label');
            label.setAttribute('for', input.id);

            const emoji = document.createElement('span');
            emoji.className = 'brk-type-emoji';
            emoji.setAttribute('aria-hidden', 'true');
            emoji.textContent = t.emoji;

            const text = document.createElement('span');
            text.className = 'brk-type-text';

            const name = document.createElement('span');
            name.className = 'brk-type-name';
            name.textContent = t.label;

            const min = document.createElement('span');
            min.className = 'brk-type-min';
            min.textContent = t.minutes + ' min';

            text.appendChild(name);
            text.appendChild(min);
            label.appendChild(emoji);
            label.appendChild(text);
            wrap.appendChild(input);
            wrap.appendChild(label);
            typeListEl.appendChild(wrap);

            input.addEventListener('change', function () {
                if (onBreak) return;
                storeSet(STORE_LAST, t.key);
                applyType(t);
                showIdle();
            });
        });

        current = initial;
    }


    /* =========================
       DIAL SETUP
    ========================= */

    ring.style.strokeDasharray = RING;
    ring.style.strokeDashoffset = RING;

    function buildTicks() {
        const NS = 'http://www.w3.org/2000/svg';
        const count = tickCount();

        ticksGroup.innerHTML = '';
        ticks = [];
        litCount = 0;

        for (let i = 1; i <= count; i++) {
            const angle = (i / count) * 2 * Math.PI;
            const sin = Math.sin(angle);
            const cos = Math.cos(angle);
            const line = document.createElementNS(NS, 'line');

            line.setAttribute('class', 'brk-tick');
            line.setAttribute('x1', (100 + 91 * sin).toFixed(2));
            line.setAttribute('y1', (100 - 91 * cos).toFixed(2));
            line.setAttribute('x2', (100 + 98 * sin).toFixed(2));
            line.setAttribute('y2', (100 - 98 * cos).toFixed(2));

            ticksGroup.appendChild(line);
            ticks.push(line);
        }
    }

    function applyType(type) {
        const rebuild = !current || current.minutes !== type.minutes || !ticks.length;
        current = type;
        if (rebuild) buildTicks();
    }


    /* =========================
       API HELPER
    ========================= */

    async function api(url, method, body) {
        const headers = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'X-Requested-With': 'XMLHttpRequest'
        };
        const options = { method: method || 'GET', credentials: 'same-origin', headers: headers };

        if (body) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        const res = await fetch(url, options);
        let data = null;
        try { data = await res.json(); } catch (e) {}

        return { ok: res.ok, status: res.status, data: data || {} };
    }


    /* =========================
       GENERAL HELPERS
    ========================= */

    function formatClock(seconds) {
        const s = Math.max(0, Math.floor(seconds));
        const h = Math.floor(s / 3600);
        const m = Math.floor((s % 3600) / 60);
        return (h > 0 ? h + ':' + pad(m) : pad(m)) + ':' + pad(s % 60);
    }

    /* Handles "2026-10-08T10:30:00Z" and "2026-10-08 10:30:00". */
    function parseServerDate(value) {
        if (!value) return null;
        if (typeof value === 'string' && !/[zZ]|[+-]\d{2}:?\d{2}$/.test(value)) {
            value = value.replace(' ', 'T');
        }
        const d = new Date(value);
        return isNaN(d.getTime()) ? null : d;
    }

    function formatTime(date) {
        return date.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
    }

    function showError(message) {
        errorEl.textContent = message || 'Something went wrong. Try again.';
        errorEl.hidden = false;
        clearTimeout(showError._t);
        showError._t = setTimeout(function () { errorEl.hidden = true; }, 5000);
    }

    function setButton(mode) {
        btn.className = 'brk-btn ' + mode;
        btn.innerHTML = ICONS[mode] + '<span>' + LABELS[mode] + '</span>';
    }


    /* =========================
       TOAST
    ========================= */

    function showToast(title, message, kind) {
        toastTitleEl.textContent = title || 'Break';
        toastMessageEl.textContent = message || '';
        toastEl.classList.remove('k-end', 'k-over');
        if (kind === 'end' || kind === 'over') toastEl.classList.add('k-' + kind);
        toastEl.classList.add('show');

        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toastEl.classList.remove('show'); }, 6000);
    }


    /* =========================
       UI STATE
    ========================= */

    function showIdle() {
        timerEl.textContent = formatClock(totalSeconds());
        captionEl.textContent = current.label + ' · ' + current.minutes + ' min';
        ring.style.strokeDashoffset = RING;
        ticks.forEach(function (t) { t.classList.remove('lit'); });
        litCount = 0;
    }

    function tick() {
        if (!onBreak || !breakStart) return;

        const elapsed = Math.max(0, (Date.now() - breakStart.getTime()) / 1000);
        const total = totalSeconds();
        const over = elapsed > total;

        timerEl.textContent = formatClock(elapsed);
        box.classList.toggle('is-over', over);

        const progress = Math.min(elapsed / total, 1);
        ring.style.strokeDashoffset = RING - (progress * RING);

        const lit = Math.min(Math.floor(elapsed / TICK_SECONDS), ticks.length);
        if (lit !== litCount) {
            litCount = lit;
            ticks.forEach(function (t, i) { t.classList.toggle('lit', i < lit); });
        }

        if (over) {
            captionEl.textContent = 'Over by ' + formatClock(elapsed - total);
        } else {
            const remaining = total - elapsed;
            captionEl.textContent = remaining > 60
                ? current.label + ' · ' + Math.ceil(remaining / 60) + ' min left'
                : current.label + ' · under 1 min left';
        }
    }

    function setOnBreak(start, type) {
        const changed = !onBreak || !breakStart || breakStart.getTime() !== start.getTime();

        onBreak = true;
        breakStart = start;
        applyType(type);

        const radio = typesEl.querySelector('input[value="' + type.key + '"]');
        if (radio) radio.checked = true;

        typesEl.hidden = true;
        box.classList.add('is-on');
        statusLabel.textContent = 'On ' + type.label.toLowerCase();
        setButton('end');
        startedEl.textContent = formatTime(start);

        if (changed || !timerId) {
            clearInterval(timerId);
            timerId = setInterval(tick, 1000);
        }
        tick();
    }

    function setOffBreak() {
        onBreak = false;
        breakStart = null;
        clearInterval(timerId);
        timerId = null;
        storeRemove(STORE_ACTIVE);

        box.classList.remove('is-on', 'is-over');
        statusLabel.textContent = 'Not on break';
        setButton('start');
        typesEl.hidden = false;
        applyType(selectedType());
        showIdle();
        startedEl.textContent = '–';
    }

    function renderToday(history) {
        if (!Array.isArray(history) || history.length === 0) {
            todayEl.textContent = 'No breaks yet';
            return;
        }
        const totalMinutes = history.reduce(function (sum, r) { return sum + (Number(r.minutes) || 0); }, 0);
        todayEl.textContent = history.length + (history.length === 1 ? ' break, ' : ' breaks, ') + totalMinutes + ' min';
    }

    function publishTotals(history, running) {
        const list = Array.isArray(history) ? history : [];
        const done = list.reduce(function (sum, r) { return sum + (Number(r.minutes) || 0); }, 0);
        const detail = {
            minutes: done + (running ? (Number(running.minutes) || 0) : 0),
            count: list.length
        };
        window.__breakToday = detail;
        window.dispatchEvent(new CustomEvent('break:today', { detail: detail }));
    }

    function resolveActiveType(active, start) {
        const serverKey = active.break_type || active.type || null;
        const fromServer = serverKey && findType(serverKey);
        if (fromServer) return fromServer;

        const saved = storeGet(STORE_ACTIVE);
        if (saved && start && Math.abs(new Date(saved.startedAt).getTime() - start.getTime()) < 120000) {
            const fromSaved = findType(saved.key);
            if (fromSaved) return fromSaved;
        }

        const minutes = Number(active.break_time || active.duration_minutes || active.planned_minutes) || 0;
        if (minutes > 0) return typeFromRow({ break_time: minutes });

        return FALLBACK_TYPE;
    }


    /* =========================
       TIMELINE
       Built from status (start / end of each break)
       + notifications (reminders, over-limit warnings).
    ========================= */

    function buildEvents() {
        const events = [];
        const breaks = {};

        /* All of today's breaks, including the one running now. */
        const rows = (lastHistory || []).slice();
        if (lastActive && !rows.some(function (r) { return r.id === lastActive.id; })) {
            rows.push(lastActive);
        }

        rows.forEach(function (row) {
            const type = typeFromRow(row);
            const start = parseServerDate(row.break_start);
            const end = parseServerDate(row.break_end);

            breaks[row.id] = type;

            if (start && isToday(start)) {
                events.push({
                    id: 'start-' + row.id,
                    kind: 'start',
                    date: start,
                    seq: 0,
                    title: type.label + ' started',
                    sub: type.minutes + ' min allowed',
                    toastTitle: type.label + ' started',
                    toastMsg: 'Started at ' + formatTime(start) + '. You have ' + type.minutes + ' minutes.'
                });
            }

            if (end && isToday(end)) {
                const mins = Number(row.minutes) || 0;
                const startTxt = start ? formatTime(start) : '–';
                const over = mins > type.minutes;

                events.push({
                    id: 'end-' + row.id,
                    kind: 'end',
                    date: end,
                    seq: 2,
                    title: type.label + ' ended',
                    sub: startTxt + ' → ' + formatTime(end) + ' · ' + mins + ' min' + (over ? ' (over limit)' : ''),
                    toastTitle: type.label + ' ended',
                    toastMsg: startTxt + ' → ' + formatTime(end) + ' · ' + mins + ' min taken.'
                });
            }
        });

        /* Notifications: skip the generic "Break started." (we show a richer one). */
        (lastNotifs || []).forEach(function (n) {
            const date = parseServerDate(n.created_at || n.createdAt);
            if (!date || !isToday(date)) return;

            const msg = String(n.message || '');
            const type = breaks[n.break_id];

            if (/^break started\.?$/i.test(msg) && type) return;

            const over = /exceeded/i.test(msg);

            events.push({
                id: 'notif-' + n.id,
                notifId: n.id,
                kind: over ? 'over' : 'remind',
                date: date,
                seq: 1,
                title: msg,
                sub: type ? type.label : '',
                toastTitle: type ? type.label : 'Break notification',
                toastMsg: msg
            });
        });

        /* Newest first. */
        events.sort(function (a, b) {
            return (b.date.getTime() - a.date.getTime()) || (b.seq - a.seq);
        });

        return events.slice(0, MAX_EVENTS_SHOWN);
    }

    function createItem(ev, isNew) {
        const li = document.createElement('li');
        li.className = 'k-' + ev.kind + (isNew ? ' brk-new' : '');

        const main = document.createElement('div');
        main.className = 'brk-item-main';

        const title = document.createElement('span');
        title.className = 'brk-item-title';
        title.textContent = ev.title;
        main.appendChild(title);

        if (ev.sub) {
            const sub = document.createElement('span');
            sub.className = 'brk-item-sub';
            sub.textContent = ev.sub;
            main.appendChild(sub);
        }

        const time = document.createElement('time');
        time.textContent = formatTime(ev.date);

        li.appendChild(main);
        li.appendChild(time);
        return li;
    }

    function renderTimeline() {
        /* Wait until both status and notifications have loaded once. */
        if (!statusLoaded || !notifsLoaded) return;

        rolloverIfNewDay();

        const events = buildEvents();
        const silent = !primed;

        let toastQueue = [];
        let changed = false;

        const frag = document.createDocumentFragment();

        events.forEach(function (ev) {
            const isNew = !renderedIds.has(ev.id);
            const shouldToast = !silent && isNew && !toasted.has(ev.id);

            frag.appendChild(createItem(ev, shouldToast));
            renderedIds.add(ev.id);

            if (shouldToast) toastQueue.push(ev);

            /* Remember everything so a refresh never toasts it again. */
            if (!toasted.has(ev.id)) {
                toasted.add(ev.id);
                changed = true;
            }
        });

        const prevScroll = scrollArea.scrollTop;

        notifList.innerHTML = '';
        notifList.appendChild(frag);

        emptyEl.hidden = events.length > 0;
        scrollWrap.hidden = events.length === 0;
        countEl.hidden = events.length === 0;
        countEl.textContent = events.length;

        /* Keep the user's place, or jump to the top when something new arrives. */
        const hasNew = toastQueue.length > 0;
        scrollArea.style.scrollBehavior = 'auto';
        scrollArea.scrollTop = hasNew ? 0 : prevScroll;
        scrollArea.style.scrollBehavior = '';
        updateScrollState();

        if (changed) saveToasted();
        primed = true;

        /* Toast the newest new entry; mark reminder notifications as read. */
        if (toastQueue.length) {
            const newest = toastQueue[0];
            showToast(newest.toastTitle, newest.toastMsg, newest.kind);

            toastQueue.forEach(function (ev) {
                if (ev.notifId) {
                    api(URLS.read.replace('__ID__', encodeURIComponent(ev.notifId)), 'POST').catch(function () {});
                }
            });
        }
    }


    /* =========================
       STATUS
    ========================= */

    async function refreshStatus() {
        const res = await api(URLS.status);

        if (!res.ok) {
            if (res.status === 401) {
                showError(res.data.message || 'Session expired. Log in again.');
            }
            return;
        }

        const active = res.data.active_break;

        if (res.data.on_break && active) {
            let start = parseServerDate(active.break_start);

            /* Use the server minute count as a sanity check. */
            const serverMs = (Number(active.minutes) || 0) * 60000;
            if (!start || Math.abs((Date.now() - start.getTime()) - serverMs) > 120000) {
                start = new Date(Date.now() - serverMs);
            }

            setOnBreak(start, resolveActiveType(active, start));
        } else {
            setOffBreak();
        }

        lastHistory = Array.isArray(res.data.history_today) ? res.data.history_today : [];
        lastActive = (res.data.on_break && active) ? active : null;

        renderToday(lastHistory);
        publishTotals(lastHistory, lastActive);

        statusLoaded = true;
        renderTimeline();
    }


    /* =========================
       NOTIFICATIONS
    ========================= */

    async function loadNotifications() {
        const res = await api(URLS.notifications);

        if (res.ok && Array.isArray(res.data.notifications)) {
            lastNotifs = res.data.notifications;
        }

        notifsLoaded = true;
        renderTimeline();
    }


    /* =========================
       BUTTON
    ========================= */

    btn.addEventListener('click', async function () {
        if (busy) return;

        busy = true;
        btn.disabled = true;
        errorEl.hidden = true;

        try {
            let res;

            if (onBreak) {
                /* End the running break. */
                res = await api(URLS.pause, 'POST');
            } else {
                /* Start the selected break. */
                const type = selectedType();

                res = await api(URLS.start, 'POST', {
                    break_type: type.key,
                    break_time: type.minutes
                });

                if (res.ok) {
                    storeSet(STORE_ACTIVE, { key: type.key, startedAt: new Date().toISOString() });
                }
            }

            if (!res.ok) showError(res.data.message);

            /* Re-sync: status gives "started / ended" entries, then notifications. */
            await refreshStatus();
            await loadNotifications();

        } catch (e) {
            console.error('Break button error:', e);
            showError('Network error. Check your connection and try again.');
        } finally {
            busy = false;
            btn.disabled = false;
        }
    });


    /* =========================
       INIT + POLLING
    ========================= */

    renderTypes();
    applyType(current);
    showIdle();
    setButton('start');

    scrollArea.addEventListener('scroll', updateScrollState, { passive: true });
    window.addEventListener('resize', updateScrollState);
    jumpBtn.addEventListener('click', scrollToLatest);

    /* Initial load (silent: fills the timeline, no toast). */
    refreshStatus().catch(function (e) { console.error('Initial break status error:', e); });
    loadNotifications().catch(function (e) { console.error('Initial break notification error:', e); });

    setInterval(async function () {
        if (document.hidden || busy) return;

        try { await refreshStatus(); } catch (e) { console.error('Break status polling error:', e); }
        try { await loadNotifications(); } catch (e) { console.error('Break notification polling error:', e); }
    }, POLL_MS);

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            refreshStatus().catch(function (e) { console.error(e); });
            loadNotifications().catch(function (e) { console.error(e); });
        }
    });

})();
</script>