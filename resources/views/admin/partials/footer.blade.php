<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                {{ now()->year }} &copy; {{ $global_company->name ?? config('app.name', 'Commerce') }}.
            </div>
            <div class="col-sm-6">
                <div class="text-sm-end d-none d-sm-block">
                    Developed By RRDEV
                </div>
            </div>
        </div>
    </div>
</footer>
