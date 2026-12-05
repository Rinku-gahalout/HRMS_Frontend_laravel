document.addEventListener("DOMContentLoaded", function () {

    const loginForm = document.getElementById("loginForm");
    const passwordInput = document.getElementById("password");
    const passwordToggle = document.getElementById("passwordToggle");
    const loginButton = document.getElementById("loginButton");
    const eyeIcon = document.getElementById("eyeIcon");


    /*
    |--------------------------------------------------------------------------
    | Password Show / Hide
    |--------------------------------------------------------------------------
    */

    if (passwordToggle && passwordInput) {

        passwordToggle.addEventListener("click", function () {

            const isPassword =
                passwordInput.getAttribute("type") === "password";

            passwordInput.setAttribute(
                "type",
                isPassword ? "text" : "password"
            );

            passwordToggle.setAttribute(
                "aria-label",
                isPassword
                    ? "Hide password"
                    : "Show password"
            );

            passwordToggle.setAttribute(
                "aria-pressed",
                isPassword ? "true" : "false"
            );


            /*
            |--------------------------------------------------------------------------
            | Change Eye Icon
            |--------------------------------------------------------------------------
            */

            if (isPassword) {

                eyeIcon.innerHTML = `
                    <path d="M3 3l18 18"></path>
                    <path d="M10.58 10.58a2 2 0 0 0 2.83 2.83"></path>
                    <path d="M9.88 4.24A10.94 10.94 0 0 1 12 4c6.5 0 10 8 10 8a18.5 18.5 0 0 1-3.17 4.36"></path>
                    <path d="M6.61 6.61C3.99 8.34 2 12 2 12s3.5 8 10 8a10.94 10.94 0 0 0 4.12-.79"></path>
                `;

            } else {

                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                `;
            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Login Form Submit
    |--------------------------------------------------------------------------
    */

    if (loginForm && loginButton) {

        loginForm.addEventListener("submit", function (event) {

            /*
             * Allow browser/server validation to work normally.
             */

            if (!loginForm.checkValidity()) {
                return;
            }


            /*
             * Prevent multiple clicks/submissions.
             */

            if (loginButton.classList.contains("loading")) {
                event.preventDefault();
                return;
            }


            loginButton.classList.add("loading");

            loginButton.disabled = true;

            loginButton.setAttribute(
                "aria-label",
                "Logging in"
            );

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Remove Loading State When Browser Goes Back
    |--------------------------------------------------------------------------
    */

    window.addEventListener("pageshow", function () {

        if (loginButton) {

            loginButton.classList.remove("loading");

            loginButton.disabled = false;

            loginButton.setAttribute(
                "aria-label",
                "Login"
            );
        }

    });

});