<div class="modal fade auth-modal" id="loginModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg auth-modal-dialog">
        <div class="modal-content auth-modal-content">
            <button type="button" class="btn-close auth-modal-close" data-bs-dismiss="modal" aria-label="Close"></button>

            <div class="auth-modal-grid">
                <div class="auth-modal-aside">
                    <span class="auth-kicker">Welcome Back</span>
                    <h3 class="auth-aside-title">Customer Login Registration Form</h3>
                    <p class="auth-aside-copy">
                        Sign in to continue shopping, manage your wishlist, and finish checkout faster. New here?
                        Create your account in a minute.
                    </p>

                    <div class="auth-feature-list">
                        <div class="auth-feature-item">
                            <span class="auth-feature-icon"><i class="fa-solid fa-bag-shopping"></i></span>
                            <div>
                                <strong>Faster checkout</strong>
                                <span>Save time on every order.</span>
                            </div>
                        </div>
                        <div class="auth-feature-item">
                            <span class="auth-feature-icon"><i class="fa-regular fa-heart"></i></span>
                            <div>
                                <strong>Wishlist sync</strong>
                                <span>Keep your favorite products in one place.</span>
                            </div>
                        </div>
                        <div class="auth-feature-item">
                            <span class="auth-feature-icon"><i class="fa-solid fa-shield-heart"></i></span>
                            <div>
                                <strong>Secure account</strong>
                                <span>Your information stays protected.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="auth-modal-main">
                    <div class="auth-switcher" role="tablist" aria-label="Authentication tabs">
                        <button type="button" class="auth-switcher-btn active" id="authLoginTab" onclick="changeTab(1)">
                            Sign In
                        </button>
                        <button type="button" class="auth-switcher-btn" id="authRegisterTab" onclick="changeTab(2)">
                            Create Account
                        </button>
                    </div>

                    <div class="auth-form-wrap">
                        <form id="signInForm" method="post" action="{{ route('frontend.customer.check.login') }}">
                            @csrf
                            <div class="auth-form-header">
                                <h4>Login to your account</h4>
                                <p>Use your phone number and password to continue.</p>
                            </div>

                            <div class="auth-field">
                                <label for="phone" class="auth-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control auth-input" id="phone"
                                    placeholder="Enter your phone number">
                            </div>

                            <div class="auth-field">
                                <label for="password" class="auth-label">Password</label>
                                <input type="password" name="password" class="form-control auth-input" id="password"
                                    placeholder="Enter your password">
                            </div>

                            <button class="btn auth-submit-btn w-100" type="submit">Login</button>

                            <p class="auth-footnote mb-0">
                                You don't have an account?
                                <a href="javascript:void(0)" onclick="changeTab(2)">Create one now</a>
                            </p>
                        </form>

                        <form class="d-none" id="signUpForm" method="post" action="{{ route('frontend.customer.register') }}">
                            @csrf
                            <div class="auth-form-header">
                                <h4>Create your account</h4>
                                <p>Join now to track orders and save your favorite items.</p>
                            </div>

                            <div class="auth-field">
                                <label for="reg_name" class="auth-label">Full Name</label>
                                <input type="text" class="form-control auth-input" id="reg_name"
                                    placeholder="Enter your full name" name="name">
                            </div>

                            <div class="auth-field">
                                <label for="reg_phone" class="auth-label">Phone Number</label>
                                <input type="text" class="form-control auth-input" id="reg_phone"
                                    placeholder="Enter your phone number" name="phone">
                            </div>

                            <div class="auth-field">
                                <label for="reg_password" class="auth-label">Password</label>
                                <input type="password" class="form-control auth-input" id="reg_password"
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
        max-width: 920px;
    }

    .auth-modal-content {
        position: relative;
        overflow: hidden;
        border: 0;
        border-radius: 28px;
        background:
            radial-gradient(circle at top left, rgba(13, 148, 136, 0.12), transparent 28%),
            radial-gradient(circle at bottom right, rgba(249, 115, 22, 0.12), transparent 24%),
            #fff;
        box-shadow: 0 32px 90px rgba(15, 23, 42, 0.22);
    }

    .auth-modal-close {
        position: absolute;
        top: 18px;
        right: 18px;
        z-index: 2;
        padding: 0.85rem;
        border-radius: 999px;
        background-color: rgba(255, 255, 255, 0.88);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
    }

    .auth-modal-grid {
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        min-height: 620px;
    }

    .auth-modal-aside {
        padding: 44px 38px;
        color: #fff;
        background:
            linear-gradient(160deg, rgba(15, 23, 42, 0.95) 0%, rgba(17, 94, 89, 0.92) 100%);
    }

    .auth-kicker {
        display: inline-flex;
        padding: 0.4rem 0.85rem;
        margin-bottom: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .auth-aside-title {
        margin: 0 0 1rem;
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: -0.04em;
    }

    .auth-aside-copy {
        max-width: 30ch;
        margin-bottom: 2rem;
        color: rgba(255, 255, 255, 0.78);
        font-size: 1rem;
        line-height: 1.7;
    }

    .auth-feature-list {
        display: grid;
        gap: 1rem;
    }

    .auth-feature-item {
        display: grid;
        grid-template-columns: 48px 1fr;
        gap: 0.9rem;
        align-items: start;
        padding: 1rem 1.05rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
    }

    .auth-feature-item strong {
        display: block;
        margin-bottom: 0.2rem;
        font-size: 0.98rem;
        font-weight: 700;
    }

    .auth-feature-item span:last-child {
        color: rgba(255, 255, 255, 0.74);
        font-size: 0.88rem;
        line-height: 1.55;
    }

    .auth-feature-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        font-size: 1rem;
    }

    .auth-modal-main {
        padding: 38px 34px;
    }

    .auth-switcher {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
        padding: 0.35rem;
        margin-bottom: 1.5rem;
        border-radius: 18px;
        background: #eef2f7;
    }

    .auth-switcher-btn {
        padding: 0.95rem 1rem;
        border: 0;
        border-radius: 14px;
        background: transparent;
        color: #475569;
        font-size: 0.96rem;
        font-weight: 700;
        transition: all 0.25s ease;
    }

    .auth-switcher-btn.active {
        background: #fff;
        color: #111827;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    }

    .auth-form-wrap {
        padding: 1.25rem 0.2rem 0;
    }

    .auth-form-header {
        margin-bottom: 1.5rem;
    }

    .auth-form-header h4 {
        margin: 0 0 0.45rem;
        color: #111827;
        font-size: 1.6rem;
        font-weight: 700;
        letter-spacing: -0.03em;
    }

    .auth-form-header p {
        margin: 0;
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.65;
    }

    .auth-field {
        margin-bottom: 1rem;
    }

    .auth-label {
        display: inline-block;
        margin-bottom: 0.45rem;
        color: #334155;
        font-size: 0.86rem;
        font-weight: 700;
        letter-spacing: 0.03em;
    }

    .auth-input {
        min-height: 56px;
        border: 1px solid #dbe3ee;
        border-radius: 16px;
        background: #fbfcfe;
        color: #0f172a;
        font-size: 0.96rem;
        padding: 0.9rem 1rem;
        box-shadow: none;
        transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
    }

    .auth-input:focus {
        border-color: #0f766e;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
    }

    .auth-submit-btn {
        min-height: 56px;
        margin-top: 0.45rem;
        margin-bottom: 1rem;
        border: 0;
        border-radius: 16px;
        background: linear-gradient(135deg, #111827 0%, #0f766e 100%);
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        box-shadow: 0 18px 32px rgba(15, 23, 42, 0.16);
    }

    .auth-submit-btn:hover,
    .auth-submit-btn:focus {
        color: #fff;
        opacity: 0.96;
    }

    .auth-footnote {
        color: #64748b;
        font-size: 0.92rem;
        line-height: 1.6;
        text-align: center;
    }

    .auth-footnote a {
        color: #0f766e;
        font-weight: 700;
        text-decoration: none;
    }

    .auth-footnote a:hover {
        color: #0b5f59;
    }

    @media (max-width: 991.98px) {
        .auth-modal-dialog {
            margin: 1rem;
        }

        .auth-modal-grid {
            grid-template-columns: 1fr;
        }

        .auth-modal-aside {
            padding: 32px 24px;
        }

        .auth-aside-copy {
            max-width: none;
        }

        .auth-modal-main {
            padding: 26px 22px 30px;
        }
    }

    @media (max-width: 575.98px) {
        .auth-modal-content {
            border-radius: 24px;
        }

        .auth-modal-aside,
        .auth-modal-main {
            padding-left: 18px;
            padding-right: 18px;
        }

        .auth-aside-title {
            font-size: 1.8rem;
        }

        .auth-form-header h4 {
            font-size: 1.35rem;
        }
    }
</style>

<script>
    function changeTab(tab) {
        const signInForm = document.getElementById('signInForm');
        const signUpForm = document.getElementById('signUpForm');
        const loginTab = document.getElementById('authLoginTab');
        const registerTab = document.getElementById('authRegisterTab');

        if (tab === 1) {
            signInForm.classList.remove('d-none');
            signUpForm.classList.add('d-none');
            loginTab.classList.add('active');
            registerTab.classList.remove('active');
        } else {
            signInForm.classList.add('d-none');
            signUpForm.classList.remove('d-none');
            loginTab.classList.remove('active');
            registerTab.classList.add('active');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        changeTab(1);
    });
</script>
