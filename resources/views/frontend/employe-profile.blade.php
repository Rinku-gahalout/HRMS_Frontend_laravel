@extends('frontend.layouts.app')

@section('content')

{{-- Font Awesome icons --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

{{-- ══════════════════════════════════════════════
     PHP SETUP
══════════════════════════════════════════════ --}}
@php
    use Carbon\Carbon;

    $e    = $employe;
    $more = $e['more_info'] ?? [];

    /* ---------- Bank details (drop empty rows) ---------- */
    $bankDetails = [];
    foreach (($e['bank_details'] ?? []) as $bank) {
        $vals = array_filter($bank, fn ($v) => !is_null($v) && $v !== '');
        if (!empty($vals)) {
            $bankDetails[] = $bank;
        }
    }

    $aadhaarValue = null;
    $panValue     = null;
    foreach ($bankDetails as $bank) {
        if (empty($aadhaarValue) && !empty($bank['aadhaar_number'])) $aadhaarValue = $bank['aadhaar_number'];
        if (empty($panValue)     && !empty($bank['pan_number']))      $panValue     = $bank['pan_number'];
    }

    $masked = fn ($v) => ($v = (string) $v) !== '' ? 'XXXX' . substr($v, -4) : 'N/A';

    /* ---------- Safe date helpers ---------- */
    $fmtDate = function ($v) {
        if (empty($v)) return null;
        try { return Carbon::parse($v)->format('d M Y'); } catch (\Throwable $t) { return (string) $v; }
    };
    $isoDate = function ($v) {
        if (empty($v)) return '';
        try { return Carbon::parse($v)->format('Y-m-d'); } catch (\Throwable $t) { return ''; }
    };

    /* ---------- Profile image ---------- */
    $profileImagePath = base_path('../public_html/uploads/profile/' . $e['employee_code'] . '.png');
    $profileImageUrl  = asset('uploads/profile/' . $e['employee_code'] . '.png');
    $hasImage         = file_exists($profileImagePath);

    /* ---------- Names / experience ---------- */
    $fullName   = trim(($e['first_name'] ?? '') . ' ' . ($e['last_name'] ?? ''));
    $designation = $e['designation'] ?? null;

    $joining = null;
    try {
        $joining = !empty($e['date_of_joining']) ? Carbon::parse($e['date_of_joining']) : null;
    } catch (\Throwable $t) {
        $joining = null;
    }
    $experience = $joining ? $joining->diff(now()) : null;

    /* Alternate contact: older records use a different key */
    $altContact = $more['alternate_contact'] ?? $more['alternate_phone_number'] ?? null;

    /* ---------- Profile completeness ---------- */
    $checks = [
        !empty($more['father_name']),
        !empty($more['mother_name']),
        !empty($e['date_of_birth']),
        !empty($altContact),
        !empty($more['current_address']),
        !empty($more['permanent_address']),
        !empty($e['email']),
        !empty($e['phone']),
        !empty($bankDetails),
        $hasImage,
    ];
    $completeness = (int) round(array_sum(array_map(fn ($c) => $c ? 1 : 0, $checks)) / count($checks) * 100);

    /* ---------- Data handed to JavaScript ---------- */
    $formData = [
        'personal' => [
            'father_name'            => $more['father_name'] ?? '',
            'mother_name'            => $more['mother_name'] ?? '',
            'date_of_birth'          => $isoDate($e['date_of_birth'] ?? null),
            'alternate_phone_number' => $altContact ?? '',
        ],
        'professional' => [
            'email'           => $e['email'] ?? '',
            'phone'           => $e['phone'] ?? '',
            'date_of_joining' => $isoDate($e['date_of_joining'] ?? null),
            'designation'     => $e['designation'] ?? '',
        ],
        'address' => [
            'current_address'   => $more['current_address'] ?? '',
            'permanent_address' => $more['permanent_address'] ?? '',
        ],
    ];
@endphp


{{-- ══════════════════════════════════════════════
     PAGE STYLES  (all classes prefixed "pf-" so they
     never clash with Bootstrap / the layout)
══════════════════════════════════════════════ --}}
<style>

.pf-page {
    --pf-muted: color-mix(in srgb, var(--text) 62%, transparent);
    --pf-soft:  color-mix(in srgb, var(--text) 6%, transparent);
    --pf-pink:  #ec4899;

    max-width: 1080px;
    margin: 0 auto;
    padding: 6px 0 40px;
    font-family: 'Fraunces', serif;
    color: var(--text);
}

.pf-page *,
.pf-modal * {
    box-sizing: border-box;
}

/* ───────── Hero ───────── */

.pf-hero {
    position: relative;
    overflow: hidden;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 24px;
    box-shadow: 0 18px 44px rgba(0, 0, 0, .14);
}

.pf-cover {
    height: 150px;
    background:
        radial-gradient(circle at 12% 130%, color-mix(in srgb, var(--card-bg) 40%, transparent) 0 26%, transparent 27%),
        radial-gradient(circle at 92% -20%, color-mix(in srgb, var(--card-bg) 34%, transparent) 0 24%, transparent 25%),
        radial-gradient(circle at 60% 120%, color-mix(in srgb, var(--card-bg) 22%, transparent) 0 16%, transparent 17%),
        linear-gradient(120deg, var(--primary), var(--secondary));
}

.pf-hero-body {
    display: flex;
    align-items: flex-end;
    gap: 22px;
    flex-wrap: wrap;
    padding: 0 28px 26px;
    margin-top: -62px;
}

.pf-avatar {
    position: relative;
    flex: 0 0 auto;
    width: 128px;
    height: 128px;
    padding: 4px;
    border-radius: 50%;
    background: conic-gradient(from 180deg, var(--primary), var(--secondary), var(--primary));
    box-shadow: 0 0 0 5px var(--card-bg), 0 12px 28px rgba(0, 0, 0, .25);
}

.pf-avatar img {
    width: 100%;
    height: 100%;
    display: block;
    border-radius: 50%;
    border: 4px solid var(--card-bg);
    object-fit: cover;
    background: var(--card-bg);
}

.pf-avatar-btn {
    position: absolute;
    right: 2px;
    bottom: 6px;
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    border: 3px solid var(--card-bg);
    border-radius: 50%;
    background: var(--primary);
    color: var(--card-bg);
    font-size: 13px;
    cursor: pointer;
    transition: transform .2s ease;
}

.pf-avatar-btn:hover { transform: scale(1.1); }

.pf-avatar.is-busy::after {
    content: "";
    position: absolute;
    inset: 4px;
    border-radius: 50%;
    background: rgba(0, 0, 0, .45);
}

.pf-id {
    flex: 1 1 280px;
    min-width: 0;
    padding-top: 70px;
}

.pf-id h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.15;
    color: var(--text) !important;
    text-shadow: none !important;
    overflow-wrap: anywhere;
}

.pf-role {
    margin: 4px 0 0;
    font-size: 15px;
    font-style: italic;
    color: var(--pf-muted);
}

.pf-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 12px;
}

.pf-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border: 1px solid var(--border);
    border-radius: 999px;
    background: var(--pf-soft);
    color: var(--text);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    cursor: default;
}

a.pf-chip,
button.pf-chip { cursor: pointer; font-family: inherit; }

a.pf-chip:hover,
button.pf-chip:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.pf-chip i { opacity: .7; font-size: 11.5px; }

.pf-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 70px;
}

/* ───────── Buttons ───────── */

.pf-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 9px 18px;
    border: 1px solid transparent;
    border-radius: 11px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: transform .2s ease, box-shadow .2s ease, filter .2s ease, border-color .2s ease;
}

.pf-btn:hover { transform: translateY(-1px); }

.pf-btn:focus-visible,
.pf-edit:focus-visible,
.pf-x:focus-visible,
.pf-avatar-btn:focus-visible,
.pf-chip:focus-visible {
    outline: 3px solid color-mix(in srgb, var(--primary) 60%, transparent);
    outline-offset: 2px;
}

.pf-btn.primary {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: var(--card-bg);
    box-shadow: 0 8px 20px color-mix(in srgb, var(--primary) 30%, transparent);
}

.pf-btn.ghost {
    background: transparent;
    border-color: var(--border);
    color: var(--text);
}

.pf-btn.ghost:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.pf-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
    transform: none;
}

/* ───────── Stats ───────── */

.pf-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 16px;
    margin-top: 20px;
}

.pf-stat {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 18px;
}

.pf-stat-ico {
    flex: 0 0 auto;
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    font-size: 18px;
    color: var(--accent, var(--primary));
    background: color-mix(in srgb, var(--accent, var(--primary)) 16%, transparent);
}

.pf-stat small {
    display: block;
    font-size: 12px;
    color: var(--pf-muted);
}

.pf-stat strong {
    display: block;
    margin-top: 1px;
    font-size: 17px;
    line-height: 1.25;
}

.pf-meter {
    height: 6px;
    margin-top: 7px;
    border-radius: 99px;
    background: var(--pf-soft);
    overflow: hidden;
}

.pf-meter span {
    display: block;
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
}

/* ───────── Section cards ───────── */

.pf-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 330px), 1fr));
    gap: 20px;
    margin-top: 20px;
}

.pf-card {
    position: relative;
    overflow: hidden;
    padding: 20px 22px 14px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    transition: transform .3s ease, box-shadow .3s ease;
}

.pf-card::before {
    content: "";
    position: absolute;
    inset: 0 auto 0 0;
    width: 4px;
    background: var(--accent, var(--primary));
}

.pf-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 32px color-mix(in srgb, var(--accent, var(--primary)) 22%, transparent);
}

.pf-card.personal     { --accent: var(--primary); }
.pf-card.professional { --accent: var(--secondary); }
.pf-card.address      { --accent: var(--pf-pink); }
.pf-card.bank         { --accent: var(--warning); }

.pf-card-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
}

.pf-card-ico {
    flex: 0 0 auto;
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-size: 16px;
    color: var(--accent);
    background: color-mix(in srgb, var(--accent) 16%, transparent);
}

.pf-card-head h2 {
    flex: 1;
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
}

.pf-edit {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: transparent;
    color: var(--text);
    font-size: 14px;
    cursor: pointer;
    transition: all .25s ease;
}

.pf-edit:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: var(--card-bg);
    transform: scale(1.06);
}

.pf-row {
    display: grid;
    grid-template-columns: 120px minmax(0, 1fr);
    gap: 12px;
    align-items: start;
    padding: 11px 0;
    border-bottom: 1px dashed var(--border);
}

.pf-row:last-child { border-bottom: 0; }

.pf-label {
    font-size: 12.5px;
    color: var(--pf-muted);
}

.pf-value {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    min-width: 0;
    font-size: 14.5px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.pf-value.is-empty {
    font-weight: 400;
    font-style: italic;
    color: var(--pf-muted);
}

.pf-copy {
    flex: 0 0 auto;
    width: 26px;
    height: 26px;
    display: grid;
    place-items: center;
    border: 0;
    border-radius: 7px;
    background: transparent;
    color: var(--pf-muted);
    font-size: 12px;
    cursor: pointer;
    transition: all .2s ease;
}

.pf-copy:hover {
    background: var(--pf-soft);
    color: var(--primary);
}

.pf-copy.done { color: var(--success); }

.pf-sub {
    margin: 10px 0 4px;
    padding: 4px 12px 2px;
    border: 1px solid var(--border);
    border-radius: 14px;
    background: var(--pf-soft);
}

.pf-sub-title {
    padding-top: 8px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--accent);
}

.pf-sub .pf-row { grid-template-columns: 90px minmax(0, 1fr); padding: 8px 0; }

/* ───────── Toast ───────── */

.pf-toast {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 100000;
    max-width: min(380px, calc(100vw - 32px));
    padding: 13px 20px;
    border-radius: 12px;
    color: #fff;
    font-family: 'Fraunces', serif;
    font-size: 14.5px;
    font-weight: 600;
    box-shadow: 0 10px 28px rgba(0, 0, 0, .35);
    animation: pf-toast-in .25s ease;
}

.pf-toast.green { background: #16a34a; }
.pf-toast.red   { background: #dc2626; }

@keyframes pf-toast-in {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: none; }
}

/* ══════════════════════════════════════════════
   MODALS
══════════════════════════════════════════════ */

.pf-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 4vh 14px;
    background: rgba(2, 6, 23, .68);
    backdrop-filter: blur(4px);
    overflow-y: auto;
    font-family: 'Fraunces', serif;
}

.pf-modal[hidden] { display: none; }

.pf-modal-box {
    width: 100%;
    max-width: 640px;
    background: var(--card-bg);
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 20px;
    box-shadow: 0 30px 80px rgba(0, 0, 0, .45);
    overflow: hidden;
    animation: pf-pop .22s ease;
}

.pf-modal-box.narrow { max-width: 560px; }

@keyframes pf-pop {
    from { opacity: 0; transform: translateY(14px) scale(.98); }
    to   { opacity: 1; transform: none; }
}

.pf-modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
}

.pf-modal-head h3 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    font-size: 17px;
    font-weight: 700;
}

.pf-modal-head h3 i { color: var(--primary); }

.pf-x {
    width: 36px;
    height: 36px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: transparent;
    color: var(--text);
    font-size: 22px;
    line-height: 1;
    cursor: pointer;
    transition: all .2s ease;
}

.pf-x:hover { color: var(--danger); border-color: var(--danger); }

.pf-form { padding: 20px 22px 6px; }

.pf-field { margin-bottom: 15px; }

.pf-field label {
    display: block;
    margin-bottom: 6px;
    font-size: 13px;
    font-weight: 600;
}

.pf-field input,
.pf-field textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: var(--pf-soft, rgba(127, 127, 127, .08));
    color: var(--text);
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.pf-field input:focus,
.pf-field textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 20%, transparent);
}

.pf-field input[readonly] { opacity: .85; cursor: default; }

.pf-secret {
    display: flex;
    gap: 8px;
}

.pf-secret input { flex: 1; min-width: 0; }

.pf-secret button {
    flex: 0 0 auto;
    width: 42px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: transparent;
    color: var(--text);
    cursor: pointer;
}

.pf-secret button:hover { color: var(--primary); border-color: var(--primary); }

.pf-box {
    margin-bottom: 14px;
    padding: 14px 14px 2px;
    border: 1px solid var(--border);
    border-radius: 14px;
}

.pf-box-title {
    margin-bottom: 12px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--warning);
}

.pf-modal-foot {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 22px 20px;
    border-top: 1px solid var(--border);
}

/* ───────── Document upload ───────── */

.pf-steps {
    display: flex;
    align-items: center;
    padding: 16px 24px 4px;
}

.pf-step {
    display: flex;
    align-items: center;
    flex: 1;
}

.pf-step:last-child { flex: 0; }

.pf-dot {
    flex: 0 0 auto;
    width: 26px;
    height: 26px;
    display: grid;
    place-items: center;
    border: 2px solid var(--border);
    border-radius: 50%;
    background: var(--card-bg);
    color: var(--pf-muted);
    font-size: 11.5px;
    font-weight: 700;
    transition: .2s;
}

.pf-dot.active { border-color: var(--primary); color: var(--primary); }
.pf-dot.done   { background: var(--primary); border-color: var(--primary); color: var(--card-bg); }

.pf-line {
    flex: 1;
    height: 2px;
    margin: 0 6px;
    background: var(--border);
    transition: background .3s;
}

.pf-line.done { background: var(--primary); }

.pf-tabs {
    display: flex;
    margin-top: 10px;
    border-bottom: 1px solid var(--border);
    overflow-x: auto;
}

.pf-tab {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 12px 8px 10px;
    border: 0;
    border-bottom: 2px solid transparent;
    background: none;
    color: var(--pf-muted);
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s;
}

.pf-tab i { font-size: 17px; }
.pf-tab:hover { color: var(--primary); }

.pf-tab.active {
    color: var(--primary);
    border-bottom-color: var(--primary);
    background: color-mix(in srgb, var(--primary) 8%, transparent);
}

.pf-type-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
}

.pf-type {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    border: 1px solid var(--border);
    border-radius: 11px;
    background: transparent;
    color: var(--text);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: .15s;
}

.pf-type i { color: var(--pf-muted); font-size: 14px; }

.pf-type:hover,
.pf-type.selected {
    border-color: var(--primary);
    background: color-mix(in srgb, var(--primary) 12%, transparent);
    color: var(--primary);
}

.pf-type:hover i,
.pf-type.selected i { color: var(--primary); }

.pf-drop {
    padding: 26px 16px;
    border: 2px dashed var(--border);
    border-radius: 14px;
    text-align: center;
    cursor: pointer;
    transition: .2s;
}

.pf-drop:hover,
.pf-drop.over {
    border-color: var(--primary);
    background: color-mix(in srgb, var(--primary) 8%, transparent);
}

.pf-drop i { font-size: 30px; color: var(--primary); margin-bottom: 8px; }
.pf-drop p { margin: 0; font-size: 14px; }
.pf-drop small { display: block; margin-top: 4px; font-size: 11.5px; color: var(--pf-muted); }

.pf-file {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 10px;
    padding: 11px 14px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: var(--pf-soft, rgba(127, 127, 127, .08));
}

.pf-file > i { font-size: 22px; color: var(--primary); }
.pf-file-info { flex: 1; min-width: 0; }

.pf-file-name {
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.pf-file-meta { font-size: 11.5px; color: var(--pf-muted); }

.pf-file-remove {
    border: 0;
    background: none;
    color: var(--pf-muted);
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
}

.pf-file-remove:hover { color: var(--danger); }

.pf-progress {
    height: 7px;
    margin-bottom: 5px;
    border-radius: 99px;
    background: var(--pf-soft, rgba(127, 127, 127, .15));
    overflow: hidden;
}

.pf-progress div {
    height: 100%;
    width: 0;
    border-radius: 99px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    transition: width .25s ease;
}

/* ───────── Responsive ───────── */

@media (max-width: 640px) {

    .pf-hero-body {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 0 18px 22px;
    }

    .pf-id,
    .pf-hero-actions { padding-top: 0; }

    .pf-id { flex-basis: auto; width: 100%; }

    .pf-chips,
    .pf-hero-actions { justify-content: center; }

    .pf-id h1 { font-size: 24px; }

    .pf-row { grid-template-columns: 1fr; gap: 2px; }

    .pf-type-grid { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
    .pf-card, .pf-btn, .pf-edit, .pf-modal-box, .pf-toast { transition: none; animation: none; }
    .pf-card:hover { transform: none; }
}

</style>


{{-- ══════════════════════════════════════════════
     PAGE CONTENT
══════════════════════════════════════════════ --}}
<div class="pf-page">

    {{-- ── Hero ── --}}
    <section class="pf-hero" aria-label="Employee profile">

        <div class="pf-cover" aria-hidden="true"></div>

        <div class="pf-hero-body">

            <form id="profileImageForm" enctype="multipart/form-data" class="pf-avatar">
                @csrf
                <input type="file" id="profileImageInput" name="image" accept="image/*" hidden>

                <img
                    src="{{ $hasImage ? $profileImageUrl : asset('img/avatar5.png') }}"
                    alt="Profile photo of {{ $fullName }}"
                    id="profileImagePreview"
                >

                <button type="button" class="pf-avatar-btn" id="profileImageBtn" aria-label="Change profile photo" title="Change profile photo">
                    <i class="fa-solid fa-camera"></i>
                </button>
            </form>

            <div class="pf-id">

                <h1>{{ $fullName !== '' ? $fullName : 'Employee' }}</h1>

                <p class="pf-role">{{ $designation ?: 'Designation not set' }}</p>

                <div class="pf-chips">

                    <button type="button" class="pf-chip" data-copy="{{ $e['employee_code'] }}" title="Copy employee ID">
                        <i class="fa-solid fa-id-badge"></i> ID {{ $e['employee_code'] }}
                    </button>

                    @if (!empty($e['email']))
                        <a class="pf-chip" href="mailto:{{ $e['email'] }}" title="Send email">
                            <i class="fa-solid fa-envelope"></i> {{ $e['email'] }}
                        </a>
                    @endif

                    @if (!empty($e['phone']))
                        <a class="pf-chip" href="tel:{{ $e['phone'] }}" title="Call">
                            <i class="fa-solid fa-phone"></i> {{ $e['phone'] }}
                        </a>
                    @endif

                </div>

            </div>

            <div class="pf-hero-actions">

                <a href="{{ route('employee.password') }}" class="pf-btn ghost">
                    <i class="fa-solid fa-key"></i> Change Password
                </a>

                <button type="button" class="pf-btn primary" id="openDocModal">
                    <i class="fa-solid fa-file-arrow-up"></i> Upload Document
                </button>

            </div>

        </div>

    </section>


    {{-- ── Quick stats ── --}}
    <section class="pf-stats" aria-label="Summary">

        <div class="pf-stat" style="--accent: var(--secondary);">
            <span class="pf-stat-ico"><i class="fa-solid fa-briefcase"></i></span>
            <div>
                <small>Experience with us</small>
                <strong>
                    @if ($experience)
                        {{ $experience->y }} Yrs {{ $experience->m }} Mos
                    @else
                        N/A
                    @endif
                </strong>
            </div>
        </div>

        <div class="pf-stat" style="--accent: var(--primary);">
            <span class="pf-stat-ico"><i class="fa-solid fa-calendar-check"></i></span>
            <div>
                <small>Date of joining</small>
                <strong>{{ $fmtDate($e['date_of_joining'] ?? null) ?? 'N/A' }}</strong>
            </div>
        </div>

        <div class="pf-stat" style="--accent: var(--success);">
            <span class="pf-stat-ico"><i class="fa-solid fa-circle-check"></i></span>
            <div style="flex:1; min-width:0;">
                <small>Profile completeness</small>
                <strong>{{ $completeness }}%</strong>
                <div class="pf-meter" role="progressbar" aria-valuenow="{{ $completeness }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $completeness }}%;"></span>
                </div>
            </div>
        </div>

    </section>


    {{-- ── Detail cards ── --}}
    <div class="pf-grid">

        {{-- Personal --}}
        <section class="pf-card personal">
            <div class="pf-card-head">
                <span class="pf-card-ico"><i class="fa-solid fa-user"></i></span>
                <h2>Personal Details</h2>
                <button type="button" class="pf-edit open-modal" data-section="personal" aria-label="Edit personal details" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
            </div>

            @php
                $personalRows = [
                    'Father'            => $more['father_name'] ?? null,
                    'Mother'            => $more['mother_name'] ?? null,
                    'Date of birth'     => $fmtDate($e['date_of_birth'] ?? null),
                    'Alternate contact' => $altContact,
                ];
            @endphp

            @foreach ($personalRows as $label => $val)
                <div class="pf-row">
                    <span class="pf-label">{{ $label }}</span>
                    <span class="pf-value {{ empty($val) ? 'is-empty' : '' }}">{{ !empty($val) ? $val : 'Not provided' }}</span>
                </div>
            @endforeach
        </section>

        {{-- Professional --}}
        <section class="pf-card professional">
            <div class="pf-card-head">
                <span class="pf-card-ico"><i class="fa-solid fa-briefcase"></i></span>
                <h2>Professional</h2>
                <button type="button" class="pf-edit open-modal" data-section="professional" aria-label="Edit professional details" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
            </div>

            <div class="pf-row">
                <span class="pf-label">Designation</span>
                <span class="pf-value {{ empty($designation) ? 'is-empty' : '' }}">{{ $designation ?: 'Not provided' }}</span>
            </div>

            <div class="pf-row">
                <span class="pf-label">Joining</span>
                <span class="pf-value {{ empty($e['date_of_joining']) ? 'is-empty' : '' }}">{{ $fmtDate($e['date_of_joining'] ?? null) ?? 'Not provided' }}</span>
            </div>

            <div class="pf-row">
                <span class="pf-label">Email</span>
                <span class="pf-value {{ empty($e['email']) ? 'is-empty' : '' }}">
                    <span>{{ $e['email'] ?? 'Not provided' }}</span>
                    @if (!empty($e['email']))
                        <button type="button" class="pf-copy" data-copy="{{ $e['email'] }}" aria-label="Copy email" title="Copy"><i class="fa-regular fa-copy"></i></button>
                    @endif
                </span>
            </div>

            <div class="pf-row">
                <span class="pf-label">Phone</span>
                <span class="pf-value {{ empty($e['phone']) ? 'is-empty' : '' }}">
                    <span>{{ $e['phone'] ?? 'Not provided' }}</span>
                    @if (!empty($e['phone']))
                        <button type="button" class="pf-copy" data-copy="{{ $e['phone'] }}" aria-label="Copy phone" title="Copy"><i class="fa-regular fa-copy"></i></button>
                    @endif
                </span>
            </div>
        </section>

        {{-- Address --}}
        <section class="pf-card address">
            <div class="pf-card-head">
                <span class="pf-card-ico"><i class="fa-solid fa-location-dot"></i></span>
                <h2>Address</h2>
                <button type="button" class="pf-edit open-modal" data-section="address" aria-label="Edit address" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
            </div>

            <div class="pf-row">
                <span class="pf-label">Current</span>
                <span class="pf-value {{ empty($more['current_address']) ? 'is-empty' : '' }}">{{ $more['current_address'] ?? 'Not provided' }}</span>
            </div>

            <div class="pf-row">
                <span class="pf-label">Permanent</span>
                <span class="pf-value {{ empty($more['permanent_address']) ? 'is-empty' : '' }}">{{ $more['permanent_address'] ?? 'Not provided' }}</span>
            </div>
        </section>

        {{-- Bank --}}
        <section class="pf-card bank">
            <div class="pf-card-head">
                <span class="pf-card-ico"><i class="fa-solid fa-building-columns"></i></span>
                <h2>Bank Details</h2>
                <button type="button" class="pf-edit open-modal" data-section="bank" aria-label="View bank details" title="View">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>

            @forelse ($bankDetails as $index => $bank)
                <div class="pf-sub">
                    <div class="pf-sub-title">Bank {{ $index + 1 }}</div>

                    <div class="pf-row">
                        <span class="pf-label">Bank</span>
                        <span class="pf-value">{{ $bank['bank_name'] ?? 'N/A' }}</span>
                    </div>
                    <div class="pf-row">
                        <span class="pf-label">Account</span>
                        <span class="pf-value">{{ !empty($bank['account_number']) ? 'XXXX' . substr((string) $bank['account_number'], -4) : 'N/A' }}</span>
                    </div>
                    @if (!empty($bank['ifsc_code']))
                        <div class="pf-row">
                            <span class="pf-label">IFSC</span>
                            <span class="pf-value">{{ $bank['ifsc_code'] }}</span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="pf-row" style="grid-template-columns:1fr;">
                    <span class="pf-value is-empty">No bank details on file</span>
                </div>
            @endforelse

            @if (!empty($aadhaarValue) || !empty($panValue))
                <div class="pf-sub">
                    <div class="pf-sub-title">Identity</div>

                    @if (!empty($aadhaarValue))
                        <div class="pf-row">
                            <span class="pf-label">Aadhaar</span>
                            <span class="pf-value">{{ $masked($aadhaarValue) }}</span>
                        </div>
                    @endif

                    @if (!empty($panValue))
                        <div class="pf-row">
                            <span class="pf-label">PAN</span>
                            <span class="pf-value">{{ $masked($panValue) }}</span>
                        </div>
                    @endif
                </div>
            @endif
        </section>

    </div>

</div>


{{-- ══════════════════════════════════════════════
     MODAL 1 – Edit profile sections / view bank
══════════════════════════════════════════════ --}}
<div id="editModal" class="pf-modal" role="dialog" aria-modal="true" aria-labelledby="editModalTitle" hidden>
    <div class="pf-modal-box">

        <div class="pf-modal-head">
            <h3 id="editModalTitle"></h3>
            <button type="button" class="pf-x" id="closeEditModal" aria-label="Close">&times;</button>
        </div>

        <form id="editForm" novalidate>
            <div id="editModalBody" class="pf-form"></div>

            <div class="pf-modal-foot">
                <button type="button" class="pf-btn ghost" data-close-edit>Cancel</button>
                <button type="submit" class="pf-btn primary" id="profileSaveBtn">Save Changes</button>
            </div>
        </form>

    </div>
</div>


{{-- ══════════════════════════════════════════════
     MODAL 2 – Document upload
══════════════════════════════════════════════ --}}
<div id="docModal" class="pf-modal" role="dialog" aria-modal="true" aria-labelledby="docModalTitle" hidden>
    <div class="pf-modal-box narrow">

        <div class="pf-modal-head">
            <h3 id="docModalTitle"><i class="fa-solid fa-file-arrow-up"></i> Upload Document</h3>
            <button type="button" class="pf-x close-doc-modal" aria-label="Close">&times;</button>
        </div>

        <div class="pf-steps" aria-hidden="true">
            <div class="pf-step"><div class="pf-dot active" id="dstep1">1</div><div class="pf-line" id="dline1"></div></div>
            <div class="pf-step"><div class="pf-dot" id="dstep2">2</div><div class="pf-line" id="dline2"></div></div>
            <div class="pf-step"><div class="pf-dot" id="dstep3">3</div></div>
        </div>

        <div class="pf-tabs" role="tablist">
            <button type="button" class="pf-tab doc-tab active" data-sec="personal_documents"><i class="fa-solid fa-id-card"></i> Personal</button>
            <button type="button" class="pf-tab doc-tab" data-sec="education"><i class="fa-solid fa-graduation-cap"></i> Education</button>
            <button type="button" class="pf-tab doc-tab" data-sec="certificates"><i class="fa-solid fa-certificate"></i> Certificates</button>
            <button type="button" class="pf-tab doc-tab" data-sec="professional_experience"><i class="fa-solid fa-briefcase"></i> Experience</button>
        </div>

        <form id="docUploadForm" novalidate>

            <div class="pf-form">

                <div class="pf-field">
                    <label>Document Type <span style="color:var(--danger);">*</span></label>
                    <div class="pf-type-grid" id="docTypeGrid"></div>
                </div>

                <div class="pf-field" id="docOtherGroup" hidden>
                    <label for="docOtherLabel">Custom Label <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="docOtherLabel" name="document_label" maxlength="120"
                           placeholder="e.g. Bank statement, NOC letter">
                </div>

                <div class="pf-field">
                    <label>Select File <span style="color:var(--danger);">*</span></label>

                    <div class="pf-drop" id="docDropZone" tabindex="0" role="button" aria-label="Choose a file to upload">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <p>Click to browse or drag &amp; drop</p>
                        <small>PDF, JPG, PNG, DOC, DOCX — max 5 MB</small>
                    </div>

                    <input type="file" id="docFileInput" name="document_file"
                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" hidden>

                    <div id="docFilePreview" hidden>
                        <div class="pf-file">
                            <i class="fa-solid fa-file-circle-check"></i>
                            <div class="pf-file-info">
                                <div class="pf-file-name" id="docFileName"></div>
                                <div class="pf-file-meta" id="docFileSize"></div>
                            </div>
                            <button type="button" class="pf-file-remove" id="docRemoveFile" title="Remove" aria-label="Remove file">&times;</button>
                        </div>
                    </div>

                    <div id="docProgressWrap" hidden style="margin-top:10px;">
                        <div class="pf-progress"><div id="docProgressBar"></div></div>
                        <div id="docProgressLabel" style="font-size:11.5px;text-align:right;opacity:.7;">0%</div>
                    </div>
                </div>

            </div>

            <input type="hidden" name="document_section" id="docSectionHidden" value="personal_documents">
            <input type="hidden" name="document_type"    id="docTypeHidden"    value="">
            <input type="hidden" name="employee_id"      value="{{ $e['id'] }}">
            <input type="hidden" name="employee_code"    value="{{ $e['employee_code'] }}">

            <div class="pf-modal-foot">
                <button type="button" class="pf-btn ghost close-doc-modal">Cancel</button>
                <button type="submit" class="pf-btn primary" id="docSubmitBtn">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span id="docSubmitLabel">Upload</span>
                </button>
            </div>

        </form>
    </div>
</div>


{{-- ══════════════════════════════════════════════
     JAVASCRIPT
══════════════════════════════════════════════ --}}
<script>
(function () {

    'use strict';

    const CSRF = @json(csrf_token());

    const URLS = {
        profileImage : @json(route('employee.profile.upload', $e['employee_code'])),
        profileUpdate: @json(route('employee.profile.update', $e['id'])),
        documentUpload: @json(route('employee.document.upload')),
    };

    const FORM_DATA = @json($formData);
    const BANKS     = @json($bankDetails);


    /* ─────────────────────────────────────────
       HELPERS
    ───────────────────────────────────────── */

    function showToast(msg, type) {
        const t = document.createElement('div');
        t.className = 'pf-toast ' + (type === 'green' ? 'green' : 'red');
        t.setAttribute('role', 'status');
        t.textContent = msg;
        document.body.appendChild(t);
        setTimeout(function () { t.remove(); }, 3500);
    }

    function el(tag, attrs, children) {
        const node = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (k) {
            if (k === 'class') node.className = attrs[k];
            else if (k === 'text') node.textContent = attrs[k];
            else node.setAttribute(k, attrs[k]);
        });
        (children || []).forEach(function (c) { node.appendChild(c); });
        return node;
    }

    const openModals = [];

    function openModal(modal) {
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        openModals.push(modal);
        const focusable = modal.querySelector('input:not([hidden]):not([readonly]), textarea, button.pf-x');
        if (focusable) setTimeout(function () { focusable.focus(); }, 30);
    }

    function closeModal(modal) {
        modal.hidden = true;
        const i = openModals.indexOf(modal);
        if (i !== -1) openModals.splice(i, 1);
        if (!openModals.length) document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && openModals.length) {
            const top = openModals[openModals.length - 1];
            top.dispatchEvent(new CustomEvent('pf:close'));
        }
    });


    /* ─────────────────────────────────────────
       COPY TO CLIPBOARD  ([data-copy])
    ───────────────────────────────────────── */

    document.querySelectorAll('[data-copy]').forEach(function (btn) {

        btn.addEventListener('click', function () {

            const text = btn.getAttribute('data-copy');

            const done = function () {
                showToast('Copied: ' + text, 'green');
                btn.classList.add('done');
                setTimeout(function () { btn.classList.remove('done'); }, 1200);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done).catch(function () {
                    showToast('Could not copy', 'red');
                });
            } else {
                showToast('Copy is not supported in this browser', 'red');
            }
        });
    });


    /* ─────────────────────────────────────────
       PROFILE IMAGE
    ───────────────────────────────────────── */

    (function () {

        const avatar  = document.getElementById('profileImageForm');
        const preview = document.getElementById('profileImagePreview');
        const input   = document.getElementById('profileImageInput');
        const btn     = document.getElementById('profileImageBtn');

        const choose = function () { input.click(); };

        preview.style.cursor = 'pointer';
        preview.addEventListener('click', choose);
        btn.addEventListener('click', choose);

        input.addEventListener('change', async function () {

            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                showToast('Please choose an image file', 'red');
                this.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('image', file);

            avatar.classList.add('is-busy');

            try {

                const res = await fetch(URLS.profileImage, {
                    method : 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body   : formData
                });

                const data = await res.json();

                if (data.success) {
                    preview.src = data.image + '?' + Date.now();
                    showToast('Profile photo updated', 'green');
                } else {
                    showToast(data.message || 'Photo upload failed', 'red');
                }

            } catch (err) {
                console.error('Profile image upload error:', err);
                showToast('Network error. Please try again.', 'red');
            } finally {
                avatar.classList.remove('is-busy');
                this.value = '';
            }
        });

    })();


    /* ─────────────────────────────────────────
       MODAL 1 – Edit sections / view bank
    ───────────────────────────────────────── */

    (function () {

        const modal  = document.getElementById('editModal');
        const title  = document.getElementById('editModalTitle');
        const body   = document.getElementById('editModalBody');
        const form   = document.getElementById('editForm');
        const saveBtn = document.getElementById('profileSaveBtn');

        let section = null;

        /* Form definitions: field names are exactly what the backend expects. */
        const SCHEMA = {
            personal: {
                title: 'Edit Personal Details',
                fields: [
                    { name: 'father_name',            label: 'Father Name',    type: 'text' },
                    { name: 'mother_name',            label: 'Mother Name',    type: 'text' },
                    { name: 'date_of_birth',          label: 'Date of Birth',  type: 'date' },
                    { name: 'alternate_phone_number', label: 'Alternate Phone', type: 'text' }
                ]
            },
            professional: {
                title: 'Edit Professional Details',
                fields: [
                    { name: 'email',           label: 'Email',           type: 'email' },
                    { name: 'phone',           label: 'Phone',           type: 'text' },
                    { name: 'date_of_joining', label: 'Date of Joining', type: 'date' },
                    { name: 'designation',     label: 'Designation',     type: 'text' }
                ]
            },
            address: {
                title: 'Edit Address',
                fields: [
                    { name: 'current_address',   label: 'Current Address',   type: 'textarea' },
                    { name: 'permanent_address', label: 'Permanent Address', type: 'textarea' }
                ]
            }
        };

        function maskValue(value) {
            const text = String(value == null ? '' : value).trim();
            if (!text) return '';
            if (text.length <= 4) return '•'.repeat(text.length);
            return '•'.repeat(Math.max(text.length - 4, 4)) + text.slice(-4);
        }

        /* Read-only field with a show / hide toggle (bank & identity values). */
        function secretField(label, value, startMasked) {

            const full = String(value == null ? '' : value);
            const input = el('input', { type: 'text', readonly: 'readonly' });
            input.value = startMasked ? maskValue(full) : full;

            const wrap = el('div', { class: 'pf-field' }, [el('label', { text: label })]);

            if (!startMasked || !full) {
                wrap.appendChild(input);
                return wrap;
            }

            let shown = false;

            const toggle = el('button', { type: 'button', 'aria-label': 'Show or hide ' + label, title: 'Show / hide' }, [
                el('i', { class: 'fa-solid fa-eye' })
            ]);

            toggle.addEventListener('click', function () {
                shown = !shown;
                input.value = shown ? full : maskValue(full);
                toggle.firstChild.className = shown ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            });

            wrap.appendChild(el('div', { class: 'pf-secret' }, [input, toggle]));

            return wrap;
        }

        function renderEditable(def, values) {

            body.innerHTML = '';

            def.fields.forEach(function (f) {

                const id = 'pf_' + f.name;

                const input = f.type === 'textarea'
                    ? el('textarea', { id: id, name: f.name, rows: '3' })
                    : el('input', { id: id, name: f.name, type: f.type });

                input.value = values[f.name] == null ? '' : values[f.name];

                body.appendChild(el('div', { class: 'pf-field' }, [
                    el('label', { for: id, text: f.label }),
                    input
                ]));
            });
        }

        function renderBank() {

            body.innerHTML = '';

            const list = BANKS.length ? BANKS : [{}];

            list.forEach(function (bank, i) {

                const box = el('div', { class: 'pf-box' }, [
                    el('div', { class: 'pf-box-title', text: 'Bank ' + (i + 1) }),
                    secretField('Bank Name',      bank.bank_name,      false),
                    secretField('Account Number', bank.account_number, true),
                    secretField('IFSC Code',      bank.ifsc_code,      false)
                ]);

                body.appendChild(box);
            });

            const first = BANKS[0] || {};

            body.appendChild(el('div', { class: 'pf-box' }, [
                el('div', { class: 'pf-box-title', text: 'Identity Details' }),
                secretField('Aadhaar Number', first.aadhaar_number, true),
                secretField('PAN Number',     first.pan_number,     true)
            ]));
        }

        /* Open */
        document.querySelectorAll('.open-modal').forEach(function (btn) {

            btn.addEventListener('click', function () {

                section = this.dataset.section;

                const isBank = section === 'bank';

                saveBtn.hidden = isBank;

                if (isBank) {
                    title.textContent = 'Bank Details';
                    renderBank();
                } else {
                    const def = SCHEMA[section];
                    if (!def) return;
                    title.textContent = def.title;
                    renderEditable(def, FORM_DATA[section] || {});
                }

                openModal(modal);
            });
        });

        /* Close */
        function close() { closeModal(modal); }

        document.getElementById('closeEditModal').addEventListener('click', close);
        document.querySelector('[data-close-edit]').addEventListener('click', close);
        modal.addEventListener('pf:close', close);
        modal.addEventListener('mousedown', function (e) { if (e.target === modal) close(); });

        /* Submit */
        form.addEventListener('submit', async function (e) {

            e.preventDefault();

            if (section === 'bank') {
                close();
                return;
            }

            saveBtn.textContent = 'Saving…';
            saveBtn.disabled    = true;

            const payload = { section: section };

            this.querySelectorAll('input, textarea').forEach(function (field) {
                if (field.name) payload[field.name] = field.value;
            });

            try {

                const res = await fetch(URLS.profileUpdate, {
                    method : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept'      : 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify(payload)
                });

                const result = await res.json();

                if (result.success) {
                    showToast(result.message || 'Profile updated', 'green');
                    close();
                    setTimeout(function () { location.reload(); }, 900);
                } else {
                    showToast(result.message || 'Update failed', 'red');
                }

            } catch (err) {
                console.error(err);
                showToast('Network error. Please try again.', 'red');
            } finally {
                saveBtn.textContent = 'Save Changes';
                saveBtn.disabled    = false;
            }
        });

    })();


    /* ─────────────────────────────────────────
       MODAL 2 – Document upload
    ───────────────────────────────────────── */

    (function () {

        const DOC_TYPES = {
            personal_documents: [
                { v: 'aadhaar_card',      l: 'Aadhaar Card',         icon: 'fa-id-card' },
                { v: 'pan_card',          l: 'PAN Card',             icon: 'fa-id-card' },
                { v: 'passport',          l: 'Passport',             icon: 'fa-passport' },
                { v: 'driving_license',   l: 'Driving License',      icon: 'fa-car' },
                { v: 'voter_id',          l: 'Voter ID',             icon: 'fa-users' },
                { v: 'birth_certificate', l: 'Birth Certificate',    icon: 'fa-baby' },
                { v: 'marriage_cert',     l: 'Marriage Certificate', icon: 'fa-heart' },
                { v: 'other',             l: 'Other',                icon: 'fa-file-circle-plus' }
            ],
            education: [
                { v: '10th_marksheet', l: '10th Marksheet',        icon: 'fa-file-lines' },
                { v: '12th_marksheet', l: '12th Marksheet',        icon: 'fa-file-lines' },
                { v: 'degree_cert',    l: 'Degree Certificate',    icon: 'fa-graduation-cap' },
                { v: 'diploma_cert',   l: 'Diploma Certificate',   icon: 'fa-graduation-cap' },
                { v: 'transcript',     l: 'Transcript',            icon: 'fa-scroll' },
                { v: 'migration_cert', l: 'Migration Certificate', icon: 'fa-file-arrow-right' },
                { v: 'other',          l: 'Other',                 icon: 'fa-file-circle-plus' }
            ],
            certificates: [
                { v: 'training_cert',    l: 'Training Certificate',    icon: 'fa-certificate' },
                { v: 'course_cert',      l: 'Course Certificate',      icon: 'fa-certificate' },
                { v: 'skill_cert',       l: 'Skill Certificate',       icon: 'fa-award' },
                { v: 'achievement_cert', l: 'Achievement Certificate', icon: 'fa-trophy' },
                { v: 'internship_cert',  l: 'Internship Certificate',  icon: 'fa-building' },
                { v: 'appreciation',     l: 'Appreciation Letter',     icon: 'fa-envelope-open-text' },
                { v: 'other',            l: 'Other',                   icon: 'fa-file-circle-plus' }
            ],
            professional_experience: [
                { v: 'offer_letter',       l: 'Offer Letter',       icon: 'fa-file-signature' },
                { v: 'appointment_letter', l: 'Appointment Letter', icon: 'fa-file-signature' },
                { v: 'experience_letter',  l: 'Experience Letter',  icon: 'fa-file-lines' },
                { v: 'relieving_letter',   l: 'Relieving Letter',   icon: 'fa-file-arrow-right' },
                { v: 'increment_letter',   l: 'Increment Letter',   icon: 'fa-arrow-trend-up' },
                { v: 'salary_slip',        l: 'Salary Slip',        icon: 'fa-money-bill' },
                { v: 'joining_report',     l: 'Joining Report',     icon: 'fa-file-import' },
                { v: 'noc',                l: 'NOC',                icon: 'fa-file-circle-check' },
                { v: 'promotion_letter',   l: 'Promotion Letter',   icon: 'fa-ranking-star' },
                { v: 'hike_letter',        l: 'Hike Letter',        icon: 'fa-arrow-up' },
                { v: 'performance_letter', l: 'Performance Letter', icon: 'fa-chart-line' },
                { v: 'other',              l: 'Other',              icon: 'fa-file-circle-plus' }
            ]
        };

        const MAX_BYTES = 5 * 1024 * 1024;
        const ALLOWED   = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];

        let activeSection = 'personal_documents';
        let activeType    = null;
        let selectedFile  = null;
        let uploading     = false;

        const docModal      = document.getElementById('docModal');
        const typeGrid      = document.getElementById('docTypeGrid');
        const otherGroup    = document.getElementById('docOtherGroup');
        const otherLabel    = document.getElementById('docOtherLabel');
        const fileInput     = document.getElementById('docFileInput');
        const filePreview   = document.getElementById('docFilePreview');
        const docFileName   = document.getElementById('docFileName');
        const docFileSize   = document.getElementById('docFileSize');
        const dropZone      = document.getElementById('docDropZone');
        const progressWrap  = document.getElementById('docProgressWrap');
        const progressBar   = document.getElementById('docProgressBar');
        const progressLabel = document.getElementById('docProgressLabel');
        const submitBtn     = document.getElementById('docSubmitBtn');
        const submitLabel   = document.getElementById('docSubmitLabel');
        const sectionInput  = document.getElementById('docSectionHidden');
        const typeInput     = document.getElementById('docTypeHidden');
        const form          = document.getElementById('docUploadForm');

        /* Open / close */
        document.getElementById('openDocModal').addEventListener('click', function () {
            openModal(docModal);
        });

        function close() {
            if (uploading) return;
            closeModal(docModal);
            reset();
        }

        document.querySelectorAll('.close-doc-modal').forEach(function (b) {
            b.addEventListener('click', close);
        });

        docModal.addEventListener('pf:close', close);
        docModal.addEventListener('mousedown', function (e) { if (e.target === docModal) close(); });

        /* Section tabs */
        document.querySelectorAll('.doc-tab').forEach(function (tab) {

            tab.addEventListener('click', function () {

                document.querySelectorAll('.doc-tab').forEach(function (t) { t.classList.remove('active'); });
                this.classList.add('active');

                activeSection      = this.dataset.sec;
                sectionInput.value = activeSection;
                activeType         = null;
                typeInput.value    = '';

                otherGroup.hidden   = true;
                otherLabel.required = false;

                renderChips();
                updateSteps(selectedFile ? 2 : 1);
            });
        });

        /* Type chips */
        function renderChips() {

            typeGrid.innerHTML = '';

            (DOC_TYPES[activeSection] || []).forEach(function (item) {

                const chip = el('button', {
                    type: 'button',
                    class: 'pf-type' + (activeType === item.v ? ' selected' : '')
                }, [
                    el('i', { class: 'fa-solid ' + item.icon }),
                    document.createTextNode(item.l)
                ]);

                chip.addEventListener('click', function () { pickType(item.v); });

                typeGrid.appendChild(chip);
            });
        }

        function pickType(v) {

            activeType      = v;
            typeInput.value = v;

            otherGroup.hidden   = v !== 'other';
            otherLabel.required = v === 'other';

            if (v !== 'other') otherLabel.value = '';

            renderChips();
            updateSteps(selectedFile ? 3 : 2);
        }

        /* Drop zone */
        dropZone.addEventListener('click', function () { fileInput.click(); });

        dropZone.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                fileInput.click();
            }
        });

        dropZone.addEventListener('dragover', function (e) {
            e.preventDefault();
            dropZone.classList.add('over');
        });

        dropZone.addEventListener('dragleave', function () {
            dropZone.classList.remove('over');
        });

        dropZone.addEventListener('drop', function (e) {

            e.preventDefault();
            dropZone.classList.remove('over');

            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });

        /* File chosen */
        fileInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            const ext = (file.name.split('.').pop() || '').toLowerCase();

            if (ALLOWED.indexOf(ext) === -1) {
                showToast('Allowed files: PDF, JPG, PNG, DOC, DOCX', 'red');
                this.value = '';
                return;
            }

            if (file.size > MAX_BYTES) {
                showToast('File must be under 5 MB', 'red');
                this.value = '';
                return;
            }

            selectedFile = file;

            docFileName.textContent = file.name;
            docFileSize.textContent = (file.size / 1024).toFixed(1) + ' KB · ' + ext.toUpperCase();

            filePreview.hidden = false;
            dropZone.hidden    = true;

            updateSteps(activeType ? 3 : 2);
        });

        /* Remove file */
        document.getElementById('docRemoveFile').addEventListener('click', function () {

            selectedFile    = null;
            fileInput.value = '';

            filePreview.hidden = true;
            dropZone.hidden    = false;

            updateSteps(activeType ? 2 : 1);
        });

        /* Submit */
        form.addEventListener('submit', function (e) {

            e.preventDefault();

            if (uploading) return;

            if (!activeType)   { showToast('Please select a document type', 'red'); return; }
            if (!selectedFile) { showToast('Please select a file', 'red'); return; }

            if (activeType === 'other' && !otherLabel.value.trim()) {
                showToast('Please enter a document label', 'red');
                otherLabel.focus();
                return;
            }

            const found = (DOC_TYPES[activeSection] || []).find(function (d) { return d.v === activeType; });

            const label = activeType === 'other'
                ? otherLabel.value.trim()
                : (found ? found.l : activeType);

            const formData = new FormData();

            formData.append('document_section', activeSection);
            formData.append('document_type',    activeType);
            formData.append('document_label',   label);
            formData.append('document_file',    selectedFile);
            formData.append('employee_id',      form.querySelector('[name="employee_id"]').value);
            formData.append('employee_code',    form.querySelector('[name="employee_code"]').value);

            uploading = true;

            submitBtn.disabled      = true;
            submitLabel.textContent = 'Uploading…';
            progressWrap.hidden     = false;

            const xhr = new XMLHttpRequest();

            xhr.upload.addEventListener('progress', function (ev) {
                if (ev.lengthComputable) {
                    const pct = Math.round((ev.loaded / ev.total) * 100);
                    progressBar.style.width   = pct + '%';
                    progressLabel.textContent = pct + '%';
                }
            });

            function finish() {
                uploading = false;
                submitBtn.disabled      = false;
                submitLabel.textContent = 'Upload';
                progressWrap.hidden     = true;
            }

            xhr.addEventListener('load', function () {

                finish();

                try {
                    const res = JSON.parse(xhr.responseText);

                    if (xhr.status === 200 && res.success) {
                        showToast('Document uploaded successfully', 'green');
                        closeModal(docModal);
                        reset();
                    } else {
                        showToast(res.message || 'Upload failed', 'red');
                    }
                } catch (err) {
                    showToast('Unexpected server response', 'red');
                }
            });

            xhr.addEventListener('error', function () {
                finish();
                showToast('Network error. Please try again.', 'red');
            });

            xhr.open('POST', URLS.documentUpload);
            xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.send(formData);
        });

        /* Step dots */
        function updateSteps(step) {

            [1, 2, 3].forEach(function (i) {

                const dot  = document.getElementById('dstep' + i);
                const line = document.getElementById('dline' + i);

                dot.className   = 'pf-dot' + (i < step ? ' done' : i === step ? ' active' : '');
                dot.textContent = i < step ? '✓' : String(i);

                if (line) line.className = 'pf-line' + (i < step ? ' done' : '');
            });
        }

        /* Reset */
        function reset() {

            activeSection = 'personal_documents';
            activeType    = null;
            selectedFile  = null;

            document.querySelectorAll('.doc-tab').forEach(function (t) { t.classList.remove('active'); });
            document.querySelector('[data-sec="personal_documents"]').classList.add('active');

            sectionInput.value  = 'personal_documents';
            typeInput.value     = '';
            fileInput.value     = '';
            otherLabel.value    = '';
            otherLabel.required = false;

            otherGroup.hidden   = true;
            filePreview.hidden  = true;
            dropZone.hidden     = false;
            progressWrap.hidden = true;

            progressBar.style.width   = '0%';
            progressLabel.textContent = '0%';

            submitBtn.disabled      = false;
            submitLabel.textContent = 'Upload';

            renderChips();
            updateSteps(1);
        }

        renderChips();

    })();

})();
</script>

@endsection