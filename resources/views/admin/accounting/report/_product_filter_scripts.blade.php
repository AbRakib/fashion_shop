@section('js_plugins')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection

@section('js')
<script>
    $(function () {
        const productFilter = $('#product-filter');
        if ($.fn.select2) {
            productFilter.select2({ width: '100%', minimumResultsForSearch: 0, dropdownCssClass: 'stock-product-dropdown' });
            productFilter.on('select2:select', function () { this.form.submit(); });
        } else {
            productFilter.on('change', function () { this.form.submit(); });
        }
    });
</script>
@endsection
