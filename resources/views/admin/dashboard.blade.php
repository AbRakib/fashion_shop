@extends('admin.layout')
@section('content')
    <div id="dashboard-loader" class="dashboard-loader" aria-busy="false">
        <script>
            (() => {
                const dashboard = document.getElementById('dashboard-loader');
                dashboard.classList.add('is-loading');
                dashboard.setAttribute('aria-busy', 'true');
                const reveal = () => {
                    dashboard.classList.remove('is-loading');
                    dashboard.setAttribute('aria-busy', 'false');
                    dashboard.querySelector('.dashboard-loaded-content')?.removeAttribute('inert');
                    dashboard.querySelector('.dashboard-loaded-content')?.removeAttribute('aria-hidden');
                };
                window.addEventListener('load', reveal, { once: true });
                window.addEventListener('pageshow', reveal, { once: true });
                // Keep the dashboard usable if an external asset never finishes loading.
                window.setTimeout(reveal, 12000);
            })();
        </script>
        @include('admin.dashboard.skeleton')
        <div class="dashboard-loaded-content">
            @include('admin.dashboard.content')
        </div>
        <script>
            (() => {
                const dashboard = document.getElementById('dashboard-loader');
                if (dashboard.classList.contains('is-loading')) {
                    const content = dashboard.querySelector('.dashboard-loaded-content');
                    content.setAttribute('inert', '');
                    content.setAttribute('aria-hidden', 'true');
                }
            })();
        </script>
    </div>
@endsection

@section('js')
<script>
(() => {
    const section = document.getElementById('sales-overview');
    const content = section.querySelector('.sales-overview-content');
    const feedback = section.querySelector('.sales-overview-feedback');
    let activeRequest;

    section.addEventListener('click', async (event) => {
        const link = event.target.closest('.sales-period-menu a');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
        event.preventDefault();
        const toggle = section.querySelector('.sales-period-toggle');
        bootstrap.Dropdown.getOrCreateInstance(toggle).hide();
        if (link.getAttribute('aria-current') === 'true' && !activeRequest) return;

        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;
        section.setAttribute('aria-busy', 'true');
        feedback.hidden = false;
        feedback.classList.remove('text-danger');
        feedback.textContent = 'Updating sales…';

        try {
            const response = await fetch(link.href, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: request.signal,
            });
            if (!response.ok || response.redirected) throw new Error('Request failed');
            const result = await response.json();
            if (typeof result.html !== 'string') throw new Error('Invalid response');
            if (activeRequest !== request) return;
            const restoreFocus = section.contains(document.activeElement);
            bootstrap.Dropdown.getInstance(toggle)?.dispose();
            content.innerHTML = result.html;
            feedback.textContent = 'Sales overview updated.';
            if (restoreFocus) section.querySelector('.sales-period-toggle').focus({ preventScroll: true });
        } catch (error) {
            if (error.name === 'AbortError' || activeRequest !== request) return;
            feedback.classList.add('text-danger');
            feedback.textContent = 'Unable to update sales. Please select the period again to retry.';
        } finally {
            if (activeRequest === request) {
                activeRequest = null;
                section.setAttribute('aria-busy', 'false');
            }
        }
    });
})();
</script>
@endsection
