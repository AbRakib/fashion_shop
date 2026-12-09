@extends('admin.layout')
@section('content')
    <div class="customer-page">
        <div class="customer-card">
            <div class="customer-card-heading"><span class="customer-heading-icon"><i class="fa-solid fa-users"></i></span><div><h2>Customer List</h2><p>A list of all customers in your fashion store.</p></div></div>
            <div class="customer-card-body">
                <div class="customer-toolbar">
                    <div class="customer-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search customers by name, email, phone or address..." aria-label="Search customers"></div>
                    <div class="dropdown customer-filter-dropdown">
                        <button type="button" class="customer-filter" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Filter customers by status"><i class="fa-solid fa-filter"></i><span id="customer-status-label">All statuses</span><i class="fa-solid fa-chevron-down customer-filter-chevron"></i></button>
                        <div class="dropdown-menu customer-filter-menu">
                            <button type="button" class="dropdown-item customer-filter-option active" data-status="">All statuses</button>
                            <button type="button" class="dropdown-item customer-filter-option" data-status="1">Active</button>
                            <button type="button" class="dropdown-item customer-filter-option" data-status="0">Inactive</button>
                        </div>
                    </div>
                    <div class="dropdown customer-filter-dropdown">
                        <button type="button" class="customer-filter" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-download"></i><span>Export</span><i class="fa-solid fa-chevron-down customer-filter-chevron"></i></button>
                        <div class="dropdown-menu customer-filter-menu">
                            <button type="button" class="dropdown-item">Export</button>
                            <button type="button" class="dropdown-item">Import</button>
                        </div>
                    </div>
                    <button type="button" class="customer-add" data-bs-toggle="modal" data-bs-target="#createCustomerModal"><i class="fa-solid fa-plus"></i> Add Customer</button>
                </div>
                <div id="ajax-data-load"></div>
            </div>
        </div>
    </div>
    <style>
        .customer-page { color:#21134d; font-family:inherit; }
        .customer-card-heading p { color:#665b83; margin:0; }
        .customer-card { background:#fff; border-radius:15px; box-shadow:0 8px 24px rgba(48,24,89,.07); overflow:hidden; }
        .customer-card-heading { display:flex; align-items:center; gap:16px; padding:18px 24px; border-bottom:1px solid #eee9f6; }
        .customer-heading-icon { display:grid; place-items:center; width:48px; height:48px; border-radius:12px; color:#8935ed; background:#f1e6ff; font-size:20px; }
        .customer-card-heading h2 { font-size:20px; font-weight:700; margin:0 0 3px; color:#20114d; }
        .customer-card-body { padding:16px 24px 20px; }
        .customer-toolbar { display:flex; gap:14px; margin-bottom:24px; align-items:center; }
        .customer-search,.customer-filter { display:flex; align-items:center; gap:12px; border:1px solid #e5def1; border-radius:9px; height:44px; padding:0 15px; color:#392664; background:#fff; }
        .customer-search { flex:1; min-width:180px; }.customer-search input { border:0; outline:0; background:transparent; color:#34245d; width:100%; }.customer-search input::placeholder { color:#81769a; }
        .customer-filter { cursor:pointer; white-space:nowrap; }.customer-filter-chevron { font-size:11px; }.customer-filter-menu { min-width:100%; padding:6px; margin-top:6px!important; border:1px solid #e9e1f4; border-radius:10px; box-shadow:0 10px 25px rgba(48,24,89,.12); }.customer-filter-menu .dropdown-item { border-radius:6px; padding:8px 10px; color:#34245d; font-size:13px; }.customer-filter-menu .dropdown-item:hover,.customer-filter-menu .dropdown-item:focus { background:#f5effc; color:#6f2bc4; }.customer-filter-menu .dropdown-item.active { background:#f0e5fc; color:#7830d4; font-weight:600; }.customer-add { border:0; border-radius:9px; background:#8739e8; color:white; font-weight:600; height:44px; padding:0 20px; white-space:nowrap; }.customer-add i { margin-right:8px; }
        .customer-table { width:100%; min-width:900px; border-collapse:collapse; color:#261b45; }.customer-table th { background:#f3edfa; color:#24124e; font-size:13px; font-weight:700; padding:12px 14px; white-space:nowrap; }.customer-table th:first-child { border-radius:8px 0 0 8px; }.customer-table th:last-child { border-radius:0 8px 8px 0; }.customer-table td { padding:10px 14px; border-bottom:1px solid #f0ecf5; font-size:13px; vertical-align:middle; }.customer-person { display:flex; align-items:center; gap:12px; min-width:190px; }.customer-person img,.customer-avatar { width:42px; height:42px; border-radius:50%; object-fit:cover; }.customer-avatar { display:grid; place-items:center; background:#eee2ff; color:#8739e8; font-weight:700; }.customer-person strong { display:block; color:#211447; }.customer-person small { color:#82769d; }.customer-detail-icon { color:#8575aa; margin-right:8px; }.customer-status { display:inline-flex; align-items:center; gap:6px; padding:5px 10px; border-radius:20px; background:#e2f5e7; color:#168039; font-size:12px; font-weight:600; }.customer-status.inactive { background:#fff0e2; color:#e87600; }.customer-status:before { content:''; width:7px; height:7px; border-radius:50%; background:currentColor; }.customer-actions { display:flex; gap:7px; }.customer-action { display:grid; place-items:center; width:32px; height:32px; border:1px solid #e6def2; border-radius:7px; color:#38265f; background:white; }.customer-action.delete { border-color:#fde4e8; background:#fde9ed; color:#ec3151; }.customer-empty { text-align:center; padding:32px!important; color:#81769a; }.customer-footer { display:flex; align-items:center; justify-content:space-between; gap:15px; padding-top:16px; color:#564a70; }.customer-footer strong { color:#8739e8; }.customer-pages { display:flex; gap:6px; align-items:center; }.customer-pages button,.customer-pages span { min-width:32px; height:32px; border:1px solid #e5def1; background:white; border-radius:7px; color:#302052; }.customer-pages button.active { background:#8739e8; border-color:#8739e8; color:white; }.customer-pages button:disabled { opacity:.45; }.customer-pages span { display:grid; place-items:center; border:0; }
        @media(max-width:767px) { .customer-toolbar { flex-wrap:wrap; }.customer-search { flex-basis:100%; }.customer-card-body { padding:15px; }.customer-card-heading { padding:16px; }.customer-footer { flex-wrap:wrap; } }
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

        function getData() {
            getPaginatedListData("{{ route('backend.customer.filtered') }}", "#ajax-data-load", filterData, false);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData, false);
        }

        function editItem(id) {
            let url = "{{ route('backend.customer.edit', ':id') }}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    $("#edit_customer_data").html(response.view);
                    $("#editCustomerModal").modal('show');
                } else {
                    toastr.error(response.message);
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
                        toastr.success(response.message);
                        getData();
                    } else {
                        toastr.error(response.message);
                    }
                },
                'default', {}
            );
        }
    </script>
@endsection
