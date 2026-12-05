@extends('frontend.layouts.app')

@section('content')

<style>

    .cp-page {
        --cp-muted: color-mix(in srgb, var(--text) 62%, transparent);
        --cp-soft:  color-mix(in srgb, var(--text) 6%, transparent);

        max-width: 520px;
        margin: 30px auto 50px;
        padding: 0 4px;
        font-family: 'Fraunces', serif;
        color: var(--text);
    }

    .cp-page *,
    .cp-page *::before,
    .cp-page *::after {
        box-sizing: border-box;
    }

    /* ---------- Card ---------- */

    .cp-card {
        position: relative;
        overflow: hidden;
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 24px;
        box-shadow: 0 18px 44px rgba(0, 0, 0, .16);
    }

    .cp-cover {
        padding: 30px 30px 54px;
        text-align: center;
        background:
            radial-gradient(circle at 12% 130%, color-mix(in srgb, var(--card-bg) 40%, transparent) 0 26%, transparent 27%),
            radial-gradient(circle at 92% -20%, color-mix(in srgb, var(--card-bg) 34%, transparent) 0 24%, transparent 25%),
            linear-gradient(120deg, var(--primary), var(--secondary));
        color: var(--card-bg);
    }

    .cp-cover h1 {
        margin: 0;
        font-size: 26px;
        font-weight: 700;
        color: var(--card-bg) !important;
        text-shadow: none !important;
    }

    .cp-cover p {
        margin: 6px 0 0;
        font-size: 14px;
        opacity: .9;
    }

    .cp-icon {
        width: 74px;
        height: 74px;
        display: grid;
        place-items: center;
        margin: -38px auto 4px;
        border-radius: 50%;
        background: var(--card-bg);
        color: var(--primary);
        box-shadow: 0 0 0 5px var(--card-bg), 0 10px 24px rgba(0, 0, 0, .22);
        position: relative;
    }

    .cp-icon svg {
        width: 32px;
        height: 32px;
    }

    .cp-body {
        padding: 18px 30px 30px;
    }

    /* ---------- Alerts ---------- */

    .cp-alert {
        display: flex;
        gap: 10px;
        margin-bottom: 18px;
        padding: 12px 14px;
        border: 1px solid;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.45;
    }

    .cp-alert ul {
        margin: 0;
        padding-left: 18px;
    }

    .cp-alert.error {
        border-color: color-mix(in srgb, var(--danger) 55%, transparent);
        background: color-mix(in srgb, var(--danger) 12%, transparent);
    }

    .cp-alert.success {
        border-color: color-mix(in srgb, var(--success) 55%, transparent);
        background: color-mix(in srgb, var(--success) 12%, transparent);
    }

    /* ---------- Fields ---------- */

    .cp-field {
        margin-bottom: 18px;
    }

    .cp-field label {
        display: block;
        margin-bottom: 7px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .cp-input {
        position: relative;
    }

    .cp-input > svg.lead {
        position: absolute;
        left: 14px;
        top: 50%;
        width: 18px;
        height: 18px;
        transform: translateY(-50%);
        opacity: .5;
        pointer-events: none;
    }

    .cp-input input {
        width: 100%;
        height: 48px;
        padding: 0 50px 0 44px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: var(--cp-soft);
        color: var(--text);
        font-family: inherit;
        font-size: 14.5px;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .cp-input input::placeholder {
        color: var(--text);
        opacity: .4;
    }

    .cp-input input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 20%, transparent);
    }

    .cp-input input.is-bad {
        border-color: var(--danger);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--danger) 16%, transparent);
    }

    .cp-input input.is-good {
        border-color: var(--success);
    }

    .cp-eye {
        position: absolute;
        right: 6px;
        top: 50%;
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        transform: translateY(-50%);
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: var(--text);
        opacity: .6;
        cursor: pointer;
        transition: opacity .2s ease, color .2s ease, background .2s ease;
    }

    .cp-eye:hover {
        opacity: 1;
        color: var(--primary);
        background: var(--cp-soft);
    }

    .cp-eye:focus-visible,
    .cp-btn:focus-visible,
    .cp-back:focus-visible {
        outline: 3px solid color-mix(in srgb, var(--primary) 60%, transparent);
        outline-offset: 2px;
    }

    .cp-eye svg {
        width: 19px;
        height: 19px;
    }

    .cp-eye .off { display: none; }
    .cp-eye.shown .on  { display: none; }
    .cp-eye.shown .off { display: block; }

    .cp-hint {
        min-height: 18px;
        margin-top: 6px;
        font-size: 12.5px;
        color: var(--cp-muted);
    }

    .cp-hint.bad  { color: var(--danger); }
    .cp-hint.good { color: var(--success); }

    /* ---------- Strength meter ---------- */

    .cp-meter {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
        margin-top: 10px;
    }

    .cp-meter span {
        height: 6px;
        border-radius: 99px;
        background: var(--cp-soft);
        transition: background .25s ease;
    }

    .cp-meter[data-level="1"] span:nth-child(-n+1) { background: var(--danger); }
    .cp-meter[data-level="2"] span:nth-child(-n+2) { background: var(--warning); }
    .cp-meter[data-level="3"] span:nth-child(-n+3) { background: var(--secondary); }
    .cp-meter[data-level="4"] span:nth-child(-n+4) { background: var(--success); }

    .cp-strength-label {
        display: flex;
        justify-content: space-between;
        margin-top: 6px;
        font-size: 12.5px;
        color: var(--cp-muted);
    }

    .cp-strength-label strong {
        color: var(--text);
    }

    /* ---------- Requirements ---------- */

    .cp-rules {
        list-style: none;
        margin: 14px 0 0;
        padding: 12px 14px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 14px;
        border: 1px dashed var(--border);
        border-radius: 12px;
        background: var(--cp-soft);
    }

    .cp-rules li {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: var(--cp-muted);
        transition: color .2s ease;
    }

    .cp-rules li::before {
        content: "";
        flex: 0 0 auto;
        width: 16px;
        height: 16px;
        border: 2px solid var(--border);
        border-radius: 50%;
        transition: all .2s ease;
    }

    .cp-rules li.ok {
        color: var(--text);
    }

    .cp-rules li.ok::before {
        border-color: var(--success);
        background:
            var(--success)
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E")
            center / 10px no-repeat;
    }

    /* ---------- Caps lock ---------- */

    .cp-caps {
        display: none;
        margin-top: 6px;
        font-size: 12.5px;
        color: var(--warning);
    }

    .cp-caps.on { display: block; }

    /* ---------- Buttons ---------- */

    .cp-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
    }

    .cp-btn {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 48px;
        padding: 11px 18px;
        border: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: var(--card-bg);
        font-family: inherit;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 10px 22px color-mix(in srgb, var(--primary) 30%, transparent);
        transition: transform .2s ease, filter .2s ease, box-shadow .2s ease;
    }

    .cp-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        filter: brightness(1.05);
    }

    .cp-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
        box-shadow: none;
    }

    .cp-btn svg {
        width: 18px;
        height: 18px;
    }

    .cp-spin {
        width: 16px;
        height: 16px;
        border: 2px solid color-mix(in srgb, var(--card-bg) 40%, transparent);
        border-top-color: var(--card-bg);
        border-radius: 50%;
        animation: cp-spin .7s linear infinite;
    }

    @keyframes cp-spin {
        to { transform: rotate(360deg); }
    }

    .cp-back {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        padding: 11px 20px;
        border: 1px solid var(--border);
        border-radius: 12px;
        color: var(--text);
        font-size: 14.5px;
        font-weight: 600;
        text-decoration: none;
        transition: border-color .2s ease, color .2s ease;
    }

    .cp-back:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .cp-tip {
        margin: 18px 0 0;
        font-size: 12.5px;
        text-align: center;
        color: var(--cp-muted);
    }

    @media (max-width: 480px) {

        .cp-body { padding: 16px 18px 24px; }

        .cp-rules { grid-template-columns: 1fr; }

        .cp-actions { flex-direction: column-reverse; }

        .cp-back { width: 100%; }
    }

    @media (prefers-reduced-motion: reduce) {

        .cp-btn,
        .cp-input input,
        .cp-meter span { transition: none; }

        .cp-spin { animation: none; }
    }

</style>


<div class="cp-page">

    <div class="cp-card">

        <div class="cp-cover">
            <h1>Change Password</h1>
            <p>Update your account password securely</p>
        </div>

        <div class="cp-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                <circle cx="12" cy="16.5" r="1"></circle>
            </svg>
        </div>

        <div class="cp-body">

            {{-- Messages from the server --}}
            @if (session('success') || session('status'))
                <div class="cp-alert success" role="status">
                    {{ session('success') ?? session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="cp-alert error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="cp-alert error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('change.password') }}" method="POST" id="passwordForm" novalidate>
                @csrf

                {{-- Old password --}}
                <div class="cp-field">
                    <label for="old_password">Old Password</label>

                    <div class="cp-input">
                        <svg class="lead" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.78 7.78 5.5 5.5 0 0 1 7.78-7.78zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path>
                        </svg>

                        <input
                            type="password"
                            name="old_password"
                            id="old_password"
                            placeholder="Enter old password"
                            autocomplete="current-password"
                            required
                        >

                        <button type="button" class="cp-eye" data-target="old_password" aria-label="Show old password" title="Show / hide">
                            <svg class="on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>

                    <div class="cp-hint" id="oldHint"></div>
                </div>

                {{-- New password --}}
                <div class="cp-field">
                    <label for="new_password">New Password</label>

                    <div class="cp-input">
                        <svg class="lead" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>

                        <input
                            type="password"
                            name="new_password"
                            id="new_password"
                            placeholder="Enter new password"
                            autocomplete="new-password"
                            required
                        >

                        <button type="button" class="cp-eye" data-target="new_password" aria-label="Show new password" title="Show / hide">
                            <svg class="on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>

                    <div class="cp-caps" id="capsWarn">Caps Lock is on</div>

                    <div class="cp-meter" id="meter" data-level="0" aria-hidden="true">
                        <span></span><span></span><span></span><span></span>
                    </div>

                    <div class="cp-strength-label">
                        <span>Password strength</span>
                        <strong id="strengthText">Too short</strong>
                    </div>

                    <ul class="cp-rules" id="rules">
                        <li data-rule="len">At least 8 characters</li>
                        <li data-rule="upper">One uppercase letter</li>
                        <li data-rule="lower">One lowercase letter</li>
                        <li data-rule="num">One number</li>
                        <li data-rule="sym">One special character</li>
                        <li data-rule="diff">Different from old password</li>
                    </ul>
                </div>

                {{-- Confirm password --}}
                <div class="cp-field">
                    <label for="confirm_password">Confirm Password</label>

                    <div class="cp-input">
                        <svg class="lead" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>

                        <input
                            type="password"
                            name="confirm_password"
                            id="confirm_password"
                            placeholder="Confirm new password"
                            autocomplete="new-password"
                            required
                        >

                        <button type="button" class="cp-eye" data-target="confirm_password" aria-label="Show confirm password" title="Show / hide">
                            <svg class="on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>

                    <div class="cp-hint" id="matchHint" aria-live="polite"></div>
                </div>

                <div class="cp-actions">

                    <a href="{{ url()->previous() }}" class="cp-back">Cancel</a>

                    <button type="submit" class="cp-btn" id="submitBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span id="submitLabel">Update Password</span>
                    </button>

                </div>

                <p class="cp-tip">
                    Tip: use a long phrase you don't use anywhere else.
                </p>

            </form>

        </div>

    </div>

</div>


<script>
(function () {

    'use strict';

    const form      = document.getElementById('passwordForm');
    const oldInput  = document.getElementById('old_password');
    const newInput  = document.getElementById('new_password');
    const confInput = document.getElementById('confirm_password');

    const oldHint   = document.getElementById('oldHint');
    const matchHint = document.getElementById('matchHint');
    const meter     = document.getElementById('meter');
    const strengthText = document.getElementById('strengthText');
    const capsWarn  = document.getElementById('capsWarn');
    const rulesList = document.getElementById('rules');

    const submitBtn   = document.getElementById('submitBtn');
    const submitLabel = document.getElementById('submitLabel');

    const MIN_LENGTH = 8;

    const LEVELS = ['Too short', 'Weak', 'Fair', 'Good', 'Strong'];


    /* ---------- Show / hide password ---------- */

    document.querySelectorAll('.cp-eye').forEach(function (btn) {

        btn.addEventListener('click', function () {

            const input = document.getElementById(btn.dataset.target);

            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';

            btn.classList.toggle('shown', show);

            btn.setAttribute(
                'aria-label',
                (show ? 'Hide ' : 'Show ') + btn.dataset.target.replace('_', ' ')
            );
        });
    });


    /* ---------- Rules + strength ---------- */

    function checks() {

        const pw  = newInput.value;
        const old = oldInput.value;

        return {
            len  : pw.length >= MIN_LENGTH,
            upper: /[A-Z]/.test(pw),
            lower: /[a-z]/.test(pw),
            num  : /\d/.test(pw),
            sym  : /[^A-Za-z0-9]/.test(pw),
            diff : pw.length > 0 && pw !== old
        };
    }

    function updateStrength() {

        const c  = checks();
        const pw = newInput.value;

        Object.keys(c).forEach(function (key) {

            const li = rulesList.querySelector('[data-rule="' + key + '"]');

            if (li) li.classList.toggle('ok', c[key]);
        });

        /* Score 0-4: based on variety and length. */
        let level = 0;

        if (pw.length > 0) {

            let score = 0;

            if (c.upper) score++;
            if (c.lower) score++;
            if (c.num)   score++;
            if (c.sym)   score++;
            if (pw.length >= 12) score++;

            if (!c.len)         level = 0;
            else if (score <= 2) level = 1;
            else if (score === 3) level = 2;
            else if (score === 4) level = 3;
            else                  level = 4;
        }

        meter.dataset.level = String(level);

        strengthText.textContent = pw.length === 0 ? 'Enter a password' : LEVELS[level];
    }

    function updateMatch() {

        const a = newInput.value;
        const b = confInput.value;

        confInput.classList.remove('is-bad', 'is-good');
        matchHint.className = 'cp-hint';

        if (b === '') {
            matchHint.textContent = '';
            return;
        }

        if (a === b) {
            matchHint.textContent = 'Passwords match';
            matchHint.classList.add('good');
            confInput.classList.add('is-good');
        } else {
            matchHint.textContent = 'Passwords do not match';
            matchHint.classList.add('bad');
            confInput.classList.add('is-bad');
        }
    }

    newInput.addEventListener('input', function () {
        updateStrength();
        updateMatch();
        newInput.classList.remove('is-bad');
    });

    oldInput.addEventListener('input', function () {
        oldInput.classList.remove('is-bad');
        oldHint.textContent = '';
        updateStrength();
    });

    confInput.addEventListener('input', updateMatch);

    updateStrength();


    /* ---------- Caps Lock warning ---------- */

    [oldInput, newInput, confInput].forEach(function (input) {

        const check = function (e) {

            if (typeof e.getModifierState !== 'function') return;

            capsWarn.classList.toggle('on', e.getModifierState('CapsLock'));
        };

        input.addEventListener('keydown', check);
        input.addEventListener('keyup', check);

        input.addEventListener('blur', function () {
            capsWarn.classList.remove('on');
        });
    });


    /* ---------- Submit validation (runs once) ---------- */

    let submitting = false;

    form.addEventListener('submit', function (e) {

        if (submitting) {
            e.preventDefault();
            return;
        }

        let problem = null;
        let target  = null;

        if (oldInput.value === '') {
            problem = 'Please enter your old password.';
            target  = oldInput;
        } else if (newInput.value.length < MIN_LENGTH) {
            problem = 'New password must be at least ' + MIN_LENGTH + ' characters.';
            target  = newInput;
        } else if (newInput.value === oldInput.value) {
            problem = 'New password must be different from the old password.';
            target  = newInput;
        } else if (newInput.value !== confInput.value) {
            problem = 'New password and confirm password do not match.';
            target  = confInput;
        }

        if (problem) {

            e.preventDefault();

            target.classList.add('is-bad');

            if (target === oldInput) {
                oldHint.textContent = problem;
                oldHint.className = 'cp-hint bad';
            } else if (target === confInput) {
                matchHint.textContent = problem;
                matchHint.className = 'cp-hint bad';
            } else {
                strengthText.textContent = problem;
            }

            target.focus();

            return;
        }

        /* Valid: lock the button so it cannot be double-submitted. */
        submitting = true;

        submitBtn.disabled = true;

        submitLabel.textContent = 'Updating…';

        const spinner = document.createElement('span');
        spinner.className = 'cp-spin';
        submitBtn.insertBefore(spinner, submitBtn.firstChild);
    });

    /* Back/forward cache: unlock the button if the page is restored. */
    window.addEventListener('pageshow', function (e) {

        if (e.persisted) {
            submitting = false;
            submitBtn.disabled = false;
            submitLabel.textContent = 'Update Password';
            const spin = submitBtn.querySelector('.cp-spin');
            if (spin) spin.remove();
        }
    });

})();
</script>

@endsection