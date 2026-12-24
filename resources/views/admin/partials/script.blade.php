<script src="{{ asset('admin/libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin/libs/metismenu/metisMenu.min.js') }}"></script>
<script src="{{ asset('admin/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('admin/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ asset('admin/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('admin/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('admin/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('admin/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('admin/libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('admin/js/date-fields.js') }}"></script>
<script src="{{ asset('admin/js/pages/dashboard.init.js') }}"></script>
<script src="{{ asset('admin/js/all.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="{{ asset('css/dialogs.css') }}">

<script src="{{ asset('admin/js/app.js') }}"></script>
<script src="{{ asset('admin/js/ajax.js') }}"></script>
<script src="{{ asset('admin/js/alert.js') }}"></script>

<script>
    (function() {
        function keepDefaultSidebar() {
            if (window.innerWidth >= 992) {
                document.body.setAttribute('data-sidebar-size', 'lg');
                document.body.classList.remove('sidebar-enable');
            }
        }

        function hideAdminPreloader() {
            const preloader = document.getElementById('adminGlobalPreloader');
            if (preloader) {
                preloader.classList.add('is-hidden');
            }

            document.body.classList.remove('admin-preload');
        }

        function revealDashboardContent() {
            document.querySelectorAll('.admin-dashboard-shell.is-loading').forEach((shell) => {
                shell.classList.remove('is-loading');
            });
        }

        window.addEventListener('load', keepDefaultSidebar);
        window.addEventListener('DOMContentLoaded', hideAdminPreloader);
        window.addEventListener('load', revealDashboardContent);
        window.addEventListener('resize', keepDefaultSidebar);

        setTimeout(hideAdminPreloader, 900);
        setTimeout(revealDashboardContent, 1800);
    })();
</script>

@yield('js_plugins')
@yield('js')

@if(session('success') || session('failed') || session('error'))
<script>
    @if(session('success'))
        showSuccessAlert('Success', @json(session('success')));
    @elseif(session('failed') || session('error'))
        showErrorAlert('Error', @json(session('failed') ?: session('error')));
    @endif
</script>
@endif
