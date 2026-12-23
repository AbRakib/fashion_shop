@extends('admin.layout')
@section('content')
    <div class="customer-page">
        <div class="customer-card">
            <div class="customer-card-body">
                <div class="customer-toolbar">
                    <div class="customer-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search customers..." aria-label="Search customers"></div>
                    <div class="dropdown customer-filter-dropdown">
                        <button type="button" class="customer-filter" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Filter customers by status"><i class="fa-solid fa-filter"></i><span id="customer-status-label">All statuses</span><i class="fa-solid fa-chevron-down customer-filter-chevron"></i></button>
                        <div class="dropdown-menu customer-filter-menu">
                            <button type="button" class="dropdown-item customer-filter-option active" data-status="">All statuses</button>
                            <button type="button" class="dropdown-item customer-filter-option" data-status="1">Active</button>
                            <button type="button" class="dropdown-item customer-filter-option" data-status="0">Inactive</button>
                        </div>
                    </div>
                    <div class="dropdown customer-filter-dropdown customer-export">
                        <button type="button" class="customer-filter" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-download"></i><span>Export</span><i class="fa-solid fa-chevron-down customer-filter-chevron"></i></button>
                        <div class="dropdown-menu customer-filter-menu">
                            <button type="button" class="dropdown-item">Export</button>
                            <button type="button" class="dropdown-item">Import</button>
                        </div>
                    </div>
                    <button type="button" class="customer-add" data-bs-toggle="modal" data-bs-target="#createCustomerModal"><i class="fa-solid fa-plus"></i> Add Customer</button>
                </div>
                <div id="ajax-data-load" aria-busy="true" aria-live="polite">
                    @include('admin.customer._skeleton')
                </div>
                <template id="customer-skeleton-template">@include('admin.customer._skeleton')</template>
            </div>
        </div>
    </div>
    <style>
        .customer-page { color:#21134d; font-family:inherit; }
        .customer-card { background:#fff; border-radius:15px; box-shadow:0 8px 24px rgba(48,24,89,.07); overflow:hidden; }
        .customer-card-body { padding:16px 24px 20px; }
        .customer-toolbar { display:flex; gap:14px; margin-bottom:24px; align-items:center; }
        .customer-search,.customer-filter { display:flex; align-items:center; gap:12px; border:1px solid #e5def1; border-radius:9px; height:44px; padding:0 15px; color:#392664; background:#fff; }
        .customer-search { flex:0 1 320px; min-width:0; }.customer-search input { border:0; outline:0; background:transparent; color:#34245d; width:100%; }.customer-search input::placeholder { color:#81769a; }
        .customer-export { margin-left:auto; }.customer-filter { cursor:pointer; white-space:nowrap; }.customer-filter-chevron { font-size:11px; }.customer-filter-menu { min-width:100%; padding:6px; margin-top:6px!important; border:1px solid #e9e1f4; border-radius:10px; box-shadow:0 10px 25px rgba(48,24,89,.12); }.customer-filter-menu .dropdown-item { border-radius:6px; padding:8px 10px; color:#34245d; font-size:13px; }.customer-filter-menu .dropdown-item:hover,.customer-filter-menu .dropdown-item:focus { background:#f5effc; color:#6f2bc4; }.customer-filter-menu .dropdown-item.active { background:#f0e5fc; color:#7830d4; font-weight:600; }.customer-add { border:0; border-radius:9px; background:#8739e8; color:white; font-weight:600; height:44px; padding:0 20px; white-space:nowrap; }.customer-add i { margin-right:8px; }
        .customer-table { width:100%; min-width:900px; border-collapse:collapse; color:#261b45; }.customer-table th { background:#f3edfa; color:#24124e; font-size:13px; font-weight:700; padding:12px 14px; white-space:nowrap; }.customer-table th:first-child { border-radius:8px 0 0 8px; }.customer-table th:last-child { border-radius:0 8px 8px 0; }.customer-table td { padding:10px 14px; border-bottom:1px solid #f0ecf5; font-size:13px; vertical-align:middle; }.customer-person { display:flex; align-items:center; gap:12px; min-width:190px; }.customer-person img,.customer-avatar { width:42px; height:42px; border-radius:50%; object-fit:cover; }.customer-avatar { display:grid; place-items:center; background:#eee2ff; color:#8739e8; font-weight:700; }.customer-person strong { display:block; color:#211447; }.customer-person small { color:#82769d; }.customer-detail-icon { color:#8575aa; margin-right:8px; }.customer-status { display:inline-flex; align-items:center; gap:6px; padding:5px 10px; border-radius:20px; background:#e2f5e7; color:#168039; font-size:12px; font-weight:600; }.customer-status.inactive { background:#fff0e2; color:#e87600; }.customer-status:before { content:''; width:7px; height:7px; border-radius:50%; background:currentColor; }.customer-actions { display:flex; gap:7px; }.customer-action { display:grid; place-items:center; width:32px; height:32px; border:1px solid #e6def2; border-radius:7px; color:#38265f; background:white; }.customer-action.delete { border-color:#fde4e8; background:#fde9ed; color:#ec3151; }.customer-empty { text-align:center; padding:32px!important; color:#81769a; }.customer-footer { display:flex; align-items:center; justify-content:space-between; gap:15px; padding-top:16px; color:#564a70; }.customer-footer strong { color:#8739e8; }.customer-pages { display:flex; gap:6px; align-items:center; }.customer-pages button,.customer-pages span { min-width:32px; height:32px; border:1px solid #e5def1; background:white; border-radius:7px; color:#302052; }.customer-pages button.active { background:#8739e8; border-color:#8739e8; color:white; }.customer-pages button:disabled { opacity:.45; }.customer-pages span { display:grid; place-items:center; border:0; }
        .customer-skeleton { display:block; height:12px; border-radius:6px; background:#eee8f5; animation:customer-pulse 1.2s ease-in-out infinite alternate; }
        .customer-skeleton-avatar { width:42px; height:42px; flex:none; border-radius:50%; }
        .customer-skeleton-line { margin:5px 0; }
        @keyframes customer-pulse { to { opacity:.45; } }
        @media (prefers-reduced-motion: reduce) { .customer-skeleton { animation:none; } }
        .customer-modal .cash-in-field { position:relative; margin-bottom:20px; }
        .customer-modal .cash-in-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
        .customer-modal .cash-in-field label i { margin-right:5px; color:#8998aa; }
        .customer-modal .cash-in-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background:#fff; color:#263449; box-shadow:none; }
        .customer-modal .cash-in-field .form-control::placeholder { color:#8998aa; opacity:1; }
        .customer-modal .cash-in-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
        .customer-modal .customer-image-picker { display:flex; flex-direction:column; align-items:center; gap:8px; }
        .customer-modal .customer-image-label { color:#34245d; font-size:13px; font-weight:600; }
        .customer-modal .customer-image-circle { display:grid; place-items:center; width:96px; height:96px; margin:0; overflow:hidden; border:2px dashed #cdb7e9; border-radius:50%; background:#f8f3fd; cursor:pointer; }
        .customer-modal .customer-image-circle:hover, .customer-modal .customer-image-picker:focus-within .customer-image-circle { border-color:#8739e8; box-shadow:0 0 0 3px rgba(135,57,232,.12); }
        .customer-modal .customer-image-preview { width:100%; height:100%; object-fit:cover; }
        .customer-modal .customer-image-placeholder { text-align:center; color:#8739e8; }
        .customer-modal .customer-image-placeholder i { display:block; font-size:21px; margin-bottom:5px; }
        .customer-modal .customer-image-placeholder small { font-size:11px; }
        .customer-modal .customer-image-input { position:absolute; width:1px; height:1px; opacity:0; }
        .customer-modal .customer-image-help { color:#81769a; font-size:12px; }
        @media(max-width:767px) { .customer-toolbar { flex-wrap:wrap; }.customer-search { flex-basis:100%; }.customer-card-body { padding:15px; }.customer-footer { flex-wrap:wrap; } }
    </style>
@endsection

@section('modals')
    @include('admin.customer.add')
    @include('admin.customer.edit')
@endsection

@section('js')
    <script>
        var filterData = {
            keyword_filtered: '',
            status_filtered: ''
        };
        $(document).ready(function() {
            getData();

            $(document).on('change', '.customer-image-input', function() {
                const picker = $(this).closest('.customer-image-picker');
                const file = this.files && this.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(event) {
                    picker.find('.customer-image-preview').attr('src', event.target.result).prop('hidden', false);
                    picker.find('.customer-image-placeholder').prop('hidden', true);
                };
                reader.readAsDataURL(file);
            });

            filterData.keyword_filtered = $("#keyword_filtered").val()
            let searchTimer;
            $("#keyword_filtered").on('input', function() {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(getData, 300);
            });
            $(".customer-filter-option").on('click', function() {
                filterData.status_filtered = String($(this).data("status"));
                $("#customer-status-label").text($(this).text());
                $(".customer-filter-option").removeClass("active");
                $(this).addClass("active");
                getData();
            });

            $("#customerStoreForm").on('submit', function(e) {
                var self = this;
                e.preventDefault();
                var formData = new FormData($(self)[0]);
                var url = $(self).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        $("#createCustomerModal").modal('hide');
                        $(self)[0].reset();
                        $(self).find('.customer-image-preview').removeAttr('src').prop('hidden', true);
                        $(self).find('.customer-image-placeholder').prop('hidden', false);
                        showSuccessAlert('Success', res.message)
                        getData();
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });

            $(document).on("submit", "#customerUpdateForm", function(e) {
                e.preventDefault();
                var formData = new FormData($(this)[0]);
                var url = $(this).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        $("#editCustomerModal").modal('hide');
                        showSuccessAlert('Success', res.message)
                        getData();
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });

        });

        var customerRequest;
        var customerLastContent = '';

        function loadCustomers(url) {
            if (customerRequest) customerRequest.abort();
            const container = $('#ajax-data-load');
            container.attr('aria-busy', 'true').html($('#customer-skeleton-template').html());
            customerRequest = $.ajax({
                type: 'POST',
                url: url,
                data: $.extend({}, filterData, { _token: $('meta[name=csrf-token]').attr('content') }),
                success: function(response) {
                    if (response.status == 200) {
                        customerLastContent = response.view;
                        container.html(response.view);
                    } else {
                        container.html(customerLastContent || '<p class="customer-empty">Unable to load customers.</p>');
                        showErrorAlert('Error!', response.message || response.msg || 'Unable to load customers.');
                    }
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    container.html(customerLastContent || '<p class="customer-empty">Unable to load customers.</p>');
                    showErrorAlert('Error!', 'Unable to load customers. Please try again.');
                },
                complete: function() { container.attr('aria-busy', 'false'); customerRequest = null; }
            });
        }

        function getData() {
            loadCustomers("{{ route('backend.customer.filtered') }}");
        }

        function getPaginatedData(button) {
            loadCustomers($(button).attr('data-href'));
        }

        function editItem(id) {
            let url = "{{ route('backend.customer.edit', ':id') }}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    $("#edit_customer_data").html(response.view);
                    $("#editCustomerModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id) {
            let url = "{{ route('backend.customer.delete', ':id') }}";
            url = url.replace(':id', id);
            deleteAjax(
                url,
                function(response) {
                    if (response.status == 200) {
                        showSuccessAlert('Success', response.message);
                        getData();
                    } else {
                        showErrorAlert('Error', response.message);
                    }
                },
                'default', {}
            );
        }
    </script>
@endsection
