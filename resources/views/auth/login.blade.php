<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Sign in | Twist Tank</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ asset('admin/images/favicon.ico') }}">
        <link href="{{ asset('admin/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <style>
            * { box-sizing: border-box; }
            body.login-page { margin: 0; min-height: 100vh; font-family: 'Manrope', sans-serif; color: #242333; background: #f3f4f8; }
            .login-main { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
            .login-card { width: 100%; max-width: 360px; padding: 32px; border-radius: 12px; background: #fff; box-shadow: 0 5px 22px rgba(35,30,52,.08); }
            .login-card h1 { text-align: center; margin: 0 0 4px; font-size: 22px; font-weight: 700; }
            .login-intro { text-align: center; margin: 0 0 30px; color: #92909d; font-size: 12px; }
            .login-field { position: relative; margin-bottom: 18px; }
            .login-field label { position: absolute; z-index: 2; top: -8px; left: 12px; display: flex; align-items: center; gap: 6px; margin: 0; padding: 0 5px; background: #fff; color: #344765; font-size: 11px; font-weight: 600; }
            .label-icon { width: 14px; height: 14px; color: #85909b; }
            .input-wrap { position: relative; }
            .login-field .form-control { height: 44px; padding: 10px 14px; border: 1px solid #d7e1ee; border-radius: 9px; background: #fff; color: #193250; font-size: 14px; box-shadow: none; }
            .login-field .form-control:focus { border-color: #a66ce6; box-shadow: 0 0 0 3px rgba(135,57,232,.1); }
            .login-field .form-control:-webkit-autofill { -webkit-text-fill-color: #193250; -webkit-box-shadow: 0 0 0 1000px #fff inset; }
            .login-field .password-input { padding-right: 44px; }
            .password-toggle { position: absolute; top: 0; right: 0; width: 40px; height: 44px; padding: 0; border: 0; background: transparent; color: #777; }
            .password-toggle svg { width: 18px; height: 18px; }
            .password-toggle:focus-visible, .login-submit:focus-visible { outline: 3px solid #a66ce6; outline-offset: 2px; }
            .login-submit { width: 100%; height: 44px; margin-top: 36px; border: 0; border-radius: 6px; background: #8739e8; color: #fff; font-size: 13px; font-weight: 700; box-shadow: 0 4px 10px rgba(135,57,232,.2); }
            .login-submit:hover { background: #7128c8; }
            @media (max-width: 400px) { .login-card { padding: 26px; } }
        </style>
        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/manrope.css') }}">
</head>
    <body class="login-page">
        <main class="login-main">
            <div class="login-card">
                <h1>Admin Dashboard</h1>
                <p class="login-intro">Enter control panel credentials</p>
                <form id="loginForm" action="{{ route('auth.check.login') }}" method="POST">
                    @csrf
                    <div class="login-field">
                        <label for="useremail"><svg class="label-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 5h18v14H3z"/><path d="m3 6 9 7 9-7" fill="none" stroke="white" stroke-width="1.5"/></svg>Email</label>
                        <div class="input-wrap">
                            <input type="email" name="useremail" class="form-control @error('useremail') is-invalid @enderror" id="useremail" autocomplete="username" required>
                        </div>
                        @error('useremail') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="login-field">
                        <label for="userpassword"><svg class="label-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M15 3a6 6 0 0 0-5.66 8L3 17.34V21h3.66l1.5-1.5V18h1.5l1.5-1.5V15h1.5l.34-.34A6 6 0 1 0 15 3Zm2 5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z"/></svg>Password</label>
                        <div class="input-wrap">
                            <input type="password" name="userpassword" class="form-control password-input @error('userpassword') is-invalid @enderror" id="userpassword" autocomplete="current-password" required>
                            <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="userpassword"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                        </div>
                        @error('userpassword') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <button id="loginSubmit" class="login-submit" type="submit">Secure Login</button>
                </form>
            </div>
        </main>

        <!-- JAVASCRIPT -->
        <script src="{{ asset('admin//libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('admin//libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('admin//libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('admin//libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('admin//libs/node-waves/waves.min.js') }}"></script>
        <script src="{{ asset('admin//libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
        <script src="{{ asset('admin//libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script>
            document.querySelector('.password-toggle').addEventListener('click', function () {
                const password = document.getElementById('userpassword');
                const showing = password.type === 'password';
                password.type = showing ? 'text' : 'password';
                this.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
                this.setAttribute('aria-pressed', String(showing));
                this.querySelector('svg').style.opacity = showing ? '1' : '.65';
            });

            $("#loginForm").on('submit', function (e) {
                e.preventDefault();
                let url = "{{ route('auth.check.login') }}";
                let data = $(this).serialize();
                $.ajax({
                    type: "POST",
                    url: url,
                    data: data,
                    dataType: "json",
                    beforeSend: function () {
                        $("#loginSubmit").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...');
                    },
                    success: function (response) {
                        if (response.status == 200) {
                            toastr.success('success', response.message);
                            window.location.href = response.redirectUri;
                        } else {
                            toastr.error(response.message, 'error');
                        }
                    },
                    error: function (xhr, status, error) {
                        toastr.error(xhr.message, 'error');
                    },
                    complete: function () {
                        $("#loginSubmit").html('Secure Login');
                    }
                });
            });
        </script>
    </body>
</html>


