<!doctype html>
<html lang="en">
    @include('admin.partials.head')
    <body data-sidebar-size="lg">
        <div id="layout-wrapper">
            @include('admin.partials.header')
            @include('admin.partials.sidebar')
            
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid">
                        <!-- start page title -->
                        @include('admin.partials.breadcrumb')
                            @yield('content')
                        @include('admin.partials.footer')
                    </div>
                </div>
            </div>
        </div>

        @yield('modals')

        <!-- JAVASCRIPT -->
        @include('admin.partials.script')
    </body>
</html>
