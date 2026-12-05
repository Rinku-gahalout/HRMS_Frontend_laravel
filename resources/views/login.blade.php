<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <meta name="theme-color" content="#0f172a">

    <title>Admin Login</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <main class="login-page">

        <!-- Background Decorations -->
        <div class="background" aria-hidden="true">
            <div class="shape shape-one"></div>
            <div class="shape shape-two"></div>
        </div>

        <!-- Session Messages -->
        <div class="session-message">
            @include('admin.layouts.sessionmessage')
        </div>

        <!-- Login Card -->
        <section class="login-card" aria-labelledby="login-title">

            <div class="login-header">
                <div class="company-logo">
                    <img src="{{ asset('img/destinationads.png') }}" alt="DestinationAds Logo" class="logo">
                </div>

                <h1 id="login-title">Admin Login</h1>

                <p>
                    Sign in to access your administration panel.
                </p>
            </div>

            <form id="loginForm" action="{{ route('admin.authenticate') }}" method="POST" novalidate>

                @csrf

                <!-- Employee Code -->
                <div class="form-group">

                    <label for="employee_code">
                        Employee Code
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>

                        <input type="text" id="employee_code" name="employee_code" value="{{ old('employee_code') }}"
                            placeholder="Enter employee code" autocomplete="username" autocapitalize="none"
                            spellcheck="false" required autofocus class="@error('employee_code') input-error @enderror">

                    </div>

                    @error('employee_code')
                        <div class="error" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- Password -->
                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="10" rx="2"></rect>

                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>

                        <input type="password" id="password" name="password" placeholder="Enter your password"
                            autocomplete="current-password" required class="@error('password') input-error @enderror">

                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password"
                            aria-pressed="false">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>

                    </div>

                    @error('password')
                        <div class="error" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- Submit -->
                <button type="submit" class="login-button" id="loginButton">
                    <span class="button-text">
                        Login
                    </span>

                    <span class="button-loader" aria-hidden="true"></span>
                </button>

            </form>

            <div class="login-footer">
                <p>
                    &copy; {{ date('Y') }} Admin Portal
                </p>
            </div>

        </section>

    </main>

    <script src="{{ asset('js/login.js') }}"></script>

</body>

</html>
