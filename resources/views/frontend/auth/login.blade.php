@extends('frontend.layouts.guest')

@section('content')

<div class="login-page">
    <!-- Decorative Background -->
    <div class="bg-shape bg-shape-one"></div>
    <div class="bg-shape bg-shape-two"></div>

    <div class="login-container">
        <div class="login-card">

            <!-- ================= LEFT SIDE ================= -->
            <div class="login-left">

                <div class="login-content">

                    <!-- Decorative Image -->
                    <img src="{{ asset('img/Ellipse 484.png') }}"
                         class="decor-top-left"
                         alt="Decoration">

                    <!-- Logo -->
                    <div class="logo-wrapper">
                        <img src="{{ asset('img/destinationads.png') }}"
                             class="login-logo"
                             alt="Company Logo">
                    </div>

                    <!-- Heading -->
                    <div class="welcome-section">

                        <h1>Welcome to <span>Portal</span></h1>

                        <p>
                            Sign in to access your dashboard and manage
                            your account with ease.
                        </p>
                    </div>

                    <!-- Login Form -->
                    <form action="{{ route('user.login') }}"
                          method="POST"
                          class="login-form">

                        @csrf

                        <!-- Employee Code -->
                        <div class="form-group">

                            <label for="employee_code" class="form-label">
                                Employee Code
                            </label>

                            <div class="input-wrapper">

                                <i class="bi bi-person-badge input-icon"></i>

                                <input
                                    type="text"
                                    id="employee_code"
                                    name="employee_code"
                                    value="{{ old('employee_code') }}"
                                    class="form-control @error('employee_code') is-invalid @enderror"
                                    placeholder="Enter your employee code"
                                    autocomplete="username"
                                    required
                                />

                            </div>

                            @error('employee_code')
                                <div class="error-message">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- Password -->
                        <div class="form-group">

                            <div class="password-label-row">
                                <label for="password" class="form-label">
                                    Password
                                </label>

                                <a href="#" class="forgot-password">
                                    Forgot Password?
                                </a>
                            </div>

                            <div class="input-wrapper">

                                <i class="bi bi-lock input-icon"></i>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control password-input @error('password') is-invalid @enderror"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                />

                                <button
                                    type="button"
                                    class="toggle-password"
                                    id="togglePassword"
                                    aria-label="Show password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            @error('password')
                                <div class="error-message">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- Remember Me -->
                        <div class="remember-row">

                            <label class="remember-me">

                                <input type="checkbox"
                                       name="remember"
                                       value="1">

                                <span class="custom-checkbox"></span>

                                <span>Remember me</span>

                            </label>

                        </div>


                        <!-- Login Button -->
                        <button type="submit" class="login-button">

                            <span>Log in</span>

                            <i class="bi bi-arrow-right"></i>

                        </button>

                    </form>


                    <!-- Footer -->
                    <div class="login-footer">
                        <span>© {{ date('Y') }} Your Company</span>

                        <span class="footer-dot"></span>

                        <span>All rights reserved</span>
                    </div>

                </div>

            </div>


            <!-- ================= RIGHT SIDE ================= -->
            <div class="login-right">

                <!-- Gradient Overlay -->
                <div class="right-overlay"></div>

                <!-- Decorative Circles -->
                <div class="circle circle-one"></div>
                <div class="circle circle-two"></div>
                <div class="circle circle-three"></div>

                <!-- Content -->
                <div class="right-content">

                    <div class="image-wrapper">

                        <img src="{{ asset('img/Group (1).png') }}"
                             class="login-illustration"
                             alt="Login Illustration">

                    </div>

                    <div class="right-text">

                        <span class="right-badge">
                            <i class="bi bi-shield-check"></i>
                            Secure & Reliable
                        </span>

                        <h2>
                            Everything you need,
                            <br class="d-none d-md-block">
                            <strong>in one place.</strong>
                        </h2>

                        <p>
                            Manage your work, access important information,
                            and stay connected with your organization
                            from a single secure platform.
                        </p>

                    </div>


                    <!-- Feature Cards -->
                    <div class="feature-list">

                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>

                            <div>
                                <strong>Secure Access</strong>
                                <span>Your information stays protected.</span>
                            </div>
                        </div>


                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-speedometer2"></i>
                            </div>

                            <div>
                                <strong>Easy Management</strong>
                                <span>Everything is simple and accessible.</span>
                            </div>
                        </div>


                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-headset"></i>
                            </div>

                            <div>
                                <strong>Always Connected</strong>
                                <span>Stay connected with your organization.</span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>
<!-- ================= STYLES ================= -->

<style>

    * {
        box-sizing: border-box;
    }

    html {
        -webkit-text-size-adjust: 100%;
    }

    body {
        margin: 0;
        font-family: "Inter", "Segoe UI", sans-serif;
        background: #f4f7fb;
    }


    /* ================= MAIN ================= */

    html, body {
        overflow-x: hidden;
    }

    .login-page {
        min-height: 100vh;
        min-height: 100dvh;
        width: 100%;
        position: relative;
        overflow-x: hidden;
        background:
            radial-gradient(circle at 10% 20%, rgba(96, 165, 254, .12), transparent 30%),
            radial-gradient(circle at 90% 80%, rgba(99, 102, 241, .10), transparent 30%),
            #f6f8fc;
    }


    .login-container {
        min-height: 100vh;
        min-height: 100dvh;
        width: 100%;
        padding: clamp(0px, 3vw, 30px);
        position: relative;
        z-index: 2;
        display: flex;
    }


    /* ================= CARD ================= */

    .login-card {
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
        max-width: 1400px;
        min-height: calc(100vh - 60px);
        min-height: calc(100dvh - 60px);
        margin: auto;
        background: #ffffff;
        border-radius: 28px;
        overflow: hidden;
        box-shadow:
            0 30px 80px rgba(31, 41, 55, .12),
            0 10px 30px rgba(31, 41, 55, .06);
    }


    /* ================= LEFT ================= */

    .login-left {
        position: relative;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 50%;
        max-width: 50%;
        overflow: hidden;
    }


    .login-content {
        width: 100%;
        max-width: 460px;
        padding: clamp(32px, 6vw, 60px) clamp(20px, 5vw, 50px);
        position: relative;
        margin: 0 auto;
    }


    /* ================= LOGO ================= */

    .logo-wrapper {
        margin-bottom: clamp(22px, 4vw, 35px);
    }


    .login-logo {
        width: clamp(150px, 20vw, 210px);
        max-width: 100%;
        object-fit: contain;
    }


    /* ================= DECORATION ================= */

    .decor-top-left {
        position: absolute;
        top: -10px;
        left: -40px;
        width: 130px;
        opacity: .65;
        pointer-events: none;
        z-index: 0;
    }


    /* ================= WELCOME ================= */

    .welcome-section {
        margin-bottom: clamp(22px, 4vw, 32px);
        position: relative;
        z-index: 1;
    }


    .welcome-section h1 {
        margin: 0 0 10px;
        color: #111827;
        font-size: clamp(26px, 4.5vw, 38px);
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -1px;
        word-wrap: break-word;
    }


    .welcome-section h1 span {
        color: #2563eb;
    }


    .welcome-section p {
        margin: 0;
        color: #6b7280;
        font-size: clamp(13px, 2vw, 15px);
        line-height: 1.7;
        max-width: 420px;
    }


    /* ================= FORM ================= */

    .login-form {
        width: 100%;
        position: relative;
        z-index: 1;
    }


    .form-group {
        margin-bottom: clamp(16px, 3vw, 22px);
    }


    .form-label {
        display: block;
        margin-bottom: 9px;
        color: #374151;
        font-size: 14px;
        font-weight: 650;
    }


    .input-wrapper {
        position: relative;
        width: 100%;
    }


    .form-control {
        width: 100%;
        height: clamp(48px, 6vw, 54px);
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #f9fafb;
        padding: 0 48px;
        color: #111827;
        font-size: 14px;
        outline: none;
        transition: all .25s ease;
        box-shadow: none !important;
        min-width: 0;
    }


    .form-control::placeholder {
        color: #9ca3af;
    }


    .form-control:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }


    .form-control:focus {
        border-color: #60a5fa;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(96, 165, 250, .12) !important;
    }


    .input-icon {
        position: absolute;
        left: 17px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 18px;
        z-index: 2;
        pointer-events: none;
        transition: color .2s ease;
    }


    .input-wrapper:focus-within .input-icon {
        color: #2563eb;
    }


    /* ================= PASSWORD ================= */

    .password-label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }


    .forgot-password {
        color: #2563eb;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
        white-space: nowrap;
    }


    .forgot-password:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }


    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #9ca3af;
        font-size: 18px;
        cursor: pointer;
        padding: 5px;
        transition: .2s ease;
    }


    .toggle-password:hover {
        color: #2563eb;
    }


    /* ================= ERROR ================= */

    .error-message {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #dc2626;
        font-size: 12px;
        margin-top: 7px;
    }


    .is-invalid {
        border-color: #ef4444 !important;
    }


    /* ================= REMEMBER ================= */

    .remember-row {
        margin: 2px 0 clamp(18px, 3vw, 25px);
    }


    .remember-me {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #6b7280;
        font-size: 13px;
        cursor: pointer;
        user-select: none;
    }


    .remember-me input {
        display: none;
    }


    .custom-checkbox {
        width: 18px;
        height: 18px;
        min-width: 18px;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        background: #fff;
        display: inline-block;
        position: relative;
        transition: .2s ease;
    }


    .remember-me input:checked + .custom-checkbox {
        background: #2563eb;
        border-color: #2563eb;
    }


    .remember-me input:checked + .custom-checkbox::after {
        content: "✓";
        position: absolute;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        left: 3px;
        top: -1px;
    }


    /* ================= BUTTON ================= */

    .login-button {
        width: 100%;
        height: clamp(50px, 6vw, 55px);
        border: 0;
        border-radius: 13px;
        background: linear-gradient(
            135deg,
            #2563eb 0%,
            #3b82f6 50%,
            #60a5fa 100%
        );
        color: #ffffff;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(37, 99, 235, .25);
        transition: all .3s ease;
    }


    .login-button::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.25),
            transparent
        );
        transition: .6s ease;
    }


    .login-button:hover::before {
        left: 100%;
    }


    .login-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(37, 99, 235, .30);
    }


    .login-button:active {
        transform: translateY(0);
    }


    .login-button i {
        transition: transform .25s ease;
    }


    .login-button:hover i {
        transform: translateX(5px);
    }


    /* ================= FOOTER ================= */

    .login-footer {
        margin-top: clamp(24px, 4vw, 35px);
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        color: #9ca3af;
        font-size: 11px;
        text-align: center;
        position: relative;
        z-index: 1;
    }


    .footer-dot {
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: #cbd5e1;
    }


    /* ================= RIGHT ================= */

    .login-right {
        position: relative;
        overflow: hidden;
        flex: 0 0 50%;
        max-width: 50%;
        min-height: 500px;
        background:
            radial-gradient(
                circle at 30% 20%,
                rgba(255,255,255,.40),
                transparent 30%
            ),
            linear-gradient(
                135deg,
                #dbeafe 0%,
                #93c5fd 45%,
                #60a5fa 100%
            );
    }


    .right-overlay {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                135deg,
                rgba(255,255,255,.20),
                transparent 50%
            );
        pointer-events: none;
    }


    /* ================= CIRCLES ================= */

    .circle {
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.35);
        background: rgba(255,255,255,.10);
        backdrop-filter: blur(3px);
    }


    .circle-one {
        width: 320px;
        height: 320px;
        top: -120px;
        right: -100px;
    }


    .circle-two {
        width: 180px;
        height: 180px;
        bottom: 80px;
        left: -80px;
    }


    .circle-three {
        width: 90px;
        height: 90px;
        top: 25%;
        right: 8%;
    }


    /* ================= RIGHT CONTENT ================= */

    .right-content {
        height: 100%;
        min-height: 500px;
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: clamp(40px, 5vw, 60px) clamp(30px, 6vw, 70px);
        color: #ffffff;
    }


    .image-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        margin-bottom: 15px;
    }


    .login-illustration {
        width: 75%;
        max-width: 480px;
        max-height: 300px;
        object-fit: contain;
        filter: drop-shadow(0 25px 25px rgba(30, 64, 175, .18));
        animation: floating 5s ease-in-out infinite;
    }


    @keyframes floating {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }

    }


    .right-text {
        max-width: 560px;
        margin: 0 auto;
        text-align: center;
    }


    .right-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.30);
        backdrop-filter: blur(10px);
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 15px;
    }


    .right-text h2 {
        font-size: clamp(22px, 3vw, 32px);
        line-height: 1.2;
        margin: 0 0 12px;
        font-weight: 400;
        letter-spacing: -.5px;
    }


    .right-text h2 strong {
        font-weight: 800;
    }


    .right-text p {
        margin: auto;
        max-width: 500px;
        font-size: 13px;
        line-height: 1.7;
        color: rgba(255,255,255,.85);
    }


    /* ================= FEATURES ================= */

    .feature-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-top: 28px;
    }


    .feature-item {
        flex: 1 1 150px;
        max-width: 180px;
        padding: 13px;
        border-radius: 13px;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.20);
        backdrop-filter: blur(12px);
        display: flex;
        align-items: center;
        gap: 10px;
    }


    .feature-icon {
        min-width: 34px;
        height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.22);
        font-size: 15px;
        flex-shrink: 0;
    }


    .feature-item strong {
        display: block;
        font-size: 11px;
        margin-bottom: 3px;
    }


    .feature-item span {
        display: block;
        color: rgba(255,255,255,.75);
        font-size: 9px;
        line-height: 1.3;
    }


    /* ================= BACKGROUND SHAPES ================= */

    .bg-shape {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }


    .bg-shape-one {
        width: 400px;
        height: 400px;
        top: -200px;
        left: -150px;
        background: rgba(96, 165, 250, .08);
    }


    .bg-shape-two {
        width: 300px;
        height: 300px;
        bottom: -150px;
        right: -100px;
        background: rgba(37, 99, 235, .06);
    }


    /* ================= RESPONSIVE ================= */

    /* Large desktops / laptops */
    @media (max-width: 1399px) and (min-width: 1200px) {

        .login-illustration {
            width: 80%;
        }

    }


    /* Small laptops / large tablets landscape */
    @media (max-width: 1199px) and (min-width: 992px) {

        .login-content {
            max-width: 420px;
        }

        .right-content {
            padding: 40px 30px;
        }

        .feature-item {
            flex: 1 1 120px;
        }

    }


    /* Tablets: stack, right panel becomes a compact top banner */
    @media (max-width: 991px) {

        .login-container {
            padding: 16px;
        }

        .login-card {
            flex-direction: column;
            min-height: auto;
            border-radius: 20px;
        }

        .login-left {
            flex: 1 1 auto;
            max-width: 100%;
            min-height: auto;
            order: 2;
        }

        .login-right {
            flex: 1 1 auto;
            max-width: 100%;
            order: 1;
            min-height: 0;
        }

        .login-content {
            max-width: 100%;
            padding: 36px 32px;
        }

        .right-content {
            min-height: 0;
            padding: 32px 30px;
        }

        .image-wrapper {
            display: none;
        }

        .right-text h2 {
            font-size: 22px;
        }

        .right-text p {
            font-size: 12.5px;
        }

        .feature-list {
            margin-top: 18px;
        }

        .feature-item {
            flex: 1 1 130px;
            max-width: 220px;
        }

        .circle-one {
            width: 200px;
            height: 200px;
            top: -80px;
            right: -60px;
        }

        .circle-two {
            width: 120px;
            height: 120px;
            bottom: 20px;
            left: -50px;
        }

        .circle-three {
            display: none;
        }

    }


    /* Small tablets / large phones */
    @media (max-width: 767px) {

        .login-content {
            padding: 32px 24px;
        }

        .right-content {
            padding: 28px 20px;
        }

        .right-text h2 br {
            display: none;
        }

        .feature-list {
            flex-direction: column;
            align-items: stretch;
        }

        .feature-item {
            max-width: 100%;
            flex: 1 1 auto;
        }

        .decor-top-left {
            width: 90px;
            left: -20px;
            top: -5px;
        }

    }


    /* Phones */
    @media (max-width: 575px) {

        .login-container {
            padding: 0;
        }

        .login-card {
            border-radius: 0;
            min-height: 100vh;
            min-height: 100dvh;
            height: auto;
        }

        .login-content {
            padding: 28px 18px;
        }

        .login-logo {
            width: 150px;
        }

        .welcome-section h1 {
            font-size: 26px;
        }

        .welcome-section p {
            font-size: 13px;
        }

        .form-control {
            height: 50px;
            padding: 0 42px;
        }

        .input-icon {
            left: 14px;
            font-size: 16px;
        }

        .toggle-password {
            right: 12px;
        }

        .login-button {
            height: 50px;
            font-size: 14px;
        }

        .login-footer {
            font-size: 10px;
        }

        .right-content {
            padding: 24px 16px;
        }

        .right-badge {
            font-size: 10px;
        }

        .right-text h2 {
            font-size: 19px;
        }

        .right-text p {
            font-size: 11.5px;
        }

        .feature-item {
            padding: 10px;
        }

        .decor-top-left {
            width: 70px;
            opacity: .5;
        }

        .password-label-row {
            justify-content: space-between;
        }

    }


    /* Very small phones */
    @media (max-width: 360px) {

        .welcome-section h1 {
            font-size: 22px;
        }

        .login-logo {
            width: 130px;
        }

        .form-control {
            font-size: 13px;
        }

    }

</style>

<!-- ================= BOOTSTRAP ICONS ================= -->

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- ================= JAVASCRIPT ================= -->

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        if (togglePassword && password) {

            togglePassword.addEventListener('click', function () {

                const icon = this.querySelector('i');

                if (password.type === 'password') {

                    password.type = 'text';

                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');

                    this.setAttribute(
                        'aria-label',
                        'Hide password'
                    );

                } else {

                    password.type = 'password';

                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');

                    this.setAttribute(
                        'aria-label',
                        'Show password'
                    );

                }

            });

        }

    });

</script>

@endsection