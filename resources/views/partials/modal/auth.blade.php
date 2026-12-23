<div class="modal fade auth-modal" id="loginModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered auth-modal-dialog">
        <div class="modal-content auth-modal-content">
            <button type="button" class="btn-close auth-modal-close" data-bs-dismiss="modal" aria-label="Close"></button>

            <div class="auth-modal-body">
                <div class="auth-modal-main">
                    <h2 class="auth-modal-title" id="authModalLabel">Your account</h2>
                    <div class="auth-form-wrap">
                        <form id="signInForm" method="post" action="{{ route('frontend.customer.check.login') }}">
                            @csrf
                            <div class="auth-form-header">
                                <h4>Login to your account</h4>
                                <p>Use your phone number and password to continue.</p>
                            </div>

                            <div class="auth-field">
                                <label for="phone" class="auth-label">Phone number <span class="auth-required" aria-hidden="true">*</span></label>
                                <input type="text" name="phone" class="form-control auth-input" aria-required="true" id="phone"
                                    placeholder="Your phone number">
                            </div>

                            <div class="auth-field">
                                <label for="password" class="auth-label">Password <span class="auth-required" aria-hidden="true">*</span></label>
                                <input type="password" name="password" class="form-control auth-input" aria-required="true" id="password"
                                    placeholder="Your password">
                            </div>

                            <button class="btn auth-submit-btn w-100" type="submit">Login</button>

                            <p class="auth-footnote mb-0">
                                You don't have an account?
                                <a href="javascript:void(0)" onclick="changeTab(2)">Registration Now</a>
                            </p>
                        </form>

                        <form class="d-none" id="signUpForm" method="post" action="{{ route('frontend.customer.register') }}">
                            @csrf
                            <div class="auth-form-header">
                                <h4>Create your account</h4>
                                <p>Join now to track orders and save your favorite items.</p>
                            </div>

                            <div class="auth-field">
                                <label for="reg_name" class="auth-label">Full name <span class="auth-required" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control auth-input" aria-required="true" id="reg_name"
                                    placeholder="Your full name" name="name">
                            </div>

                            <div class="auth-field">
                                <label for="reg_phone" class="auth-label">Phone number <span class="auth-required" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control auth-input" aria-required="true" id="reg_phone"
                                    placeholder="Your phone number" name="phone">
                            </div>

                            <div class="auth-field">
                                <label for="reg_password" class="auth-label">Password <span class="auth-required" aria-hidden="true">*</span></label>
                                <input type="password" class="form-control auth-input" aria-required="true" id="reg_password"
                                    placeholder="Create a password" name="password">
                            </div>

                            <button class="btn auth-submit-btn w-100" type="submit">Register</button>

                            <p class="auth-footnote mb-0">
                                Already have an account?
                                <a href="javascript:void(0)" onclick="changeTab(1)">Sign in here</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .auth-modal .modal-dialog {
        max-width: 440px;
        margin: 1rem auto;
        width: calc(100% - 2rem);
        min-height: calc(100% - 2rem);
    }

    .auth-modal-content {
        position: relative;
        border: 1px solid #eceef1;
        border-radius: 12px;
        background: #fff;
        color: #152137;
        box-shadow: 0 16px 48px rgba(21, 33, 55, 0.16);
    }

    .auth-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 2;
        padding: 12px;
        border-radius: 6px;
    }

    .auth-modal-main {
        padding: 24px;
    }

    .auth-modal-title {
        margin: 0 40px 20px 0;
        font-size: 20px;
        font-weight: 700;
        color: #152137;
    }

    .auth-form-header {
        margin-bottom: 18px;
    }

    .auth-form-header h4 {
        margin: 0 0 6px;
        color: #152137;
        font-size: 18px;
        font-weight: 700;
    }

    .auth-form-header p {
        margin: 0;
        color: #6c7482;
        font-size: 13px;
        line-height: 1.5;
    }

    .auth-field {
        position: relative;
        margin-top: 8px;
        margin-bottom: 20px;
    }

    .auth-label {
        position: absolute;
        top: 0;
        left: 12px;
        z-index: 1;
        transform: translateY(-50%);
        margin: 0;
        padding: 0 4px;
        background: #fff;
        color: #243b60;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.2;
        cursor: text;
    }

    .auth-required {
        color: #f65a00;
    }

    .auth-input {
        min-height: 44px;
        padding: 12px;
        border: 1px solid #d3daea;
        border-radius: 6px;
        background: #fff;
        color: #152137;
        font-size: 13px;
        line-height: 1.4;
        box-shadow: none;
    }

    .auth-input::placeholder {
        color: #929cab;
        opacity: 1;
    }

    .auth-input:focus {
        border-color: #f65a00;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(246, 90, 0, 0.14);
    }

    /* Keep browser-autofilled fields consistent with the white modal. */
    .auth-modal .auth-input:-webkit-autofill,
    .auth-modal .auth-input:-webkit-autofill:hover,
    .auth-modal .auth-input:-webkit-autofill:focus {
        -webkit-text-fill-color: #152137;
        caret-color: #152137;
        -webkit-box-shadow: 0 0 0 1000px #fff inset;
        box-shadow: 0 0 0 1000px #fff inset;
    }

    .auth-modal .auth-input:autofill {
        background-color: #fff;
        color: #152137;
        box-shadow: 0 0 0 1000px #fff inset;
    }

    .auth-modal .auth-input:autofill:focus {
        box-shadow: 0 0 0 1000px #fff inset, 0 0 0 3px rgba(246, 90, 0, 0.14);
    }

    .auth-modal .auth-submit-btn {
        min-height: 44px;
        margin: 4px 0 16px;
        border: 1px solid #f65a00;
        border-radius: 6px;
        background: #f65a00;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
    }

    .auth-modal .auth-submit-btn:hover,
    .auth-modal .auth-submit-btn:active {
        border-color: #d94f00;
        background: #d94f00;
        color: #fff;
    }

    .auth-modal button:focus-visible,
    .auth-footnote a:focus-visible {
        outline: 2px solid #a83d00;
        outline-offset: 3px;
    }

    .auth-footnote {
        color: #6c7482;
        font-size: 13px;
        line-height: 1.6;
        text-align: center;
    }

    .auth-footnote a {
        color: #a83d00;
        font-weight: 600;
        text-decoration: none;
    }

    .auth-footnote a:hover {
        text-decoration: underline;
    }

    @media (max-width: 575.98px) {
        .auth-modal-main {
            padding: 20px;
        }

        .auth-input {
            font-size: 16px;
        }
    }
</style>

<script>
    function changeTab(tab) {
        const signInForm = document.getElementById('signInForm');
        const signUpForm = document.getElementById('signUpForm');

        if (tab === 1) {
            signInForm.classList.remove('d-none');
            signUpForm.classList.add('d-none');
        } else {
            signInForm.classList.add('d-none');
            signUpForm.classList.remove('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        changeTab(1);
    });
</script>
