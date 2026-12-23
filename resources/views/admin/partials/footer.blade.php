<footer class="admin-footer">
    <div class="admin-footer-copyright">
        <span class="admin-footer-mark" aria-hidden="true"><i class="fa-solid fa-bag-shopping"></i></span>
        <span>&copy; {{ now()->year }} <strong>{{ $global_company->name ?? config('app.name', 'Commerce') }}</strong><span class="admin-footer-rights">. All rights reserved.</span></span>
    </div>
    <div class="admin-footer-credit"><span>Developed by</span><strong>CodeOrbit Team</strong></div>
</footer>
