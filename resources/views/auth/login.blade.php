<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Login | Minible - Admin & Dashboard Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="{{ asset('admin/images/favicon.ico') }}">
        <link href="{{ asset('admin/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('admin/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
    <body class="authentication-bg">
        <div class="account-pages">
            <div class="container">
                <div class="row vh-100 d-flex align-items-center justify-content-center my-5">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card">
                           <div class="text-center mt-4">
                                <a href="index.html" class="d-block auth-logo">
                                    <img src="{{ asset('admin/images/logo-dark.png') }}" alt="" height="22" class="logo logo-dark">
                                    <img src="{{ asset('admin/images/logo-light.png') }}" alt="" height="22" class="logo logo-light">
                                </a>
                            </div>
                            <div class="card-body"> 
                                <div class="text-center">
                                    <h5 class="text-primary">Welcome Back !</h5>
                                    <p class="text-muted">Sign in to continue to Twist Tank.</p>
                                </div>
                                <div class="p-2 mt-4">
                                    <form id="loginForm" action="{{ route('auth.check.login') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label" for="useremail">
                                                Email
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="email" 
                                                name="useremail" 
                                                class="form-control @error('useremail') is-invalid @enderror" 
                                                id="useremail" 
                                                placeholder="Enter username"
                                                required>
                                                @error('useremail')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                        </div>
                
                                        <div class="mb-3">
                                            <label class="form-label" for="userpassword">
                                                Password
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="password" 
                                                name="userpassword" 
                                                class="form-control @error('userpassword') is-invalid @enderror" 
                                                id="userpassword" 
                                                placeholder="Enter password"
                                                required>
                                                @error('userpassword')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                        </div>
                                        
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="auth-remember-check">
                                            <label class="form-check-label" for="auth-remember-check">Remember me</label>
                                        </div>
                                        
                                        <div class="mt-3 text-center">
                                            <button id="loginSubmit" class="btn btn-primary w-sm waves-effect waves-light" type="submit">
                                                Log In
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>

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
                        $("#loginSubmit").html('Log In');
                    }
                });
            });
        </script>
    </body>
</html>


