@extends('admin.layout')
@section('css')
    <style>
        .supplier-list-card{background:#fff;border-radius:15px;box-shadow:0 8px 24px rgba(48,24,89,.07);overflow:hidden;color:#21134d}
        .supplier-list-body{padding:16px 24px 20px}.supplier-list-toolbar{display:flex;align-items:center;gap:14px;margin-bottom:24px}
        .supplier-list-search{display:flex;align-items:center;gap:12px;flex:0 1 320px;min-width:0;height:44px;padding:0 15px;border:1px solid #e5def1;border-radius:9px;color:#392664}
        .supplier-list-search input{border:0;outline:0;background:transparent;color:#34245d;width:100%}.supplier-list-search input::placeholder{color:#81769a}
        .supplier-list-add{margin-left:auto;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:9px;background:#8739e8;color:#fff;font-weight:600;white-space:nowrap}.supplier-list-add:hover{background:#752acb;color:#fff}
        .supplier-list-table-wrap{overflow-x:auto}.supplier-list-table{width:100%;min-width:800px;margin:0;border-collapse:collapse;color:#261b45}
        .supplier-list-table thead th{background:#f3edfa;color:#24124e;font-size:13px;border:0;padding:12px 14px;white-space:nowrap}.supplier-list-table thead th:first-child{border-radius:8px 0 0 8px}.supplier-list-table thead th:last-child{border-radius:0 8px 8px 0}
        .supplier-list-table tbody td{background:#fff;border:0;border-bottom:1px solid #f0ecf5;padding:10px 14px;font-size:13px;vertical-align:middle}.supplier-list-name{font-weight:600;color:#211447}.supplier-list-meta{display:block;color:#82769d;font-size:12px}.supplier-list-number{color:#7830d4;font-weight:600}
        .supplier-list-paid{display:inline-flex;padding:.32rem .72rem;border-radius:999px;background:#edf6d8;color:#6d9f15;font-size:11px;font-weight:700}.supplier-list-payment{border:0;background:transparent;color:#2f7ce0;font-size:11px;font-weight:700;text-decoration:underline;cursor:pointer}
        .supplier-list-action{width:34px;height:34px;border:1px solid #e6def2;border-radius:7px;background:#fff;color:#38265f}.supplier-list-action:hover{background:#f5effc}.supplier-list-action::after{display:none}
        .supplier-list-status{display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:20px;background:#e2f5e7;color:#168039;font-size:12px;font-weight:600}.supplier-list-status.inactive{background:#fff0e2;color:#e87600}.supplier-list-status::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
        .supplier-list-actions{display:inline-flex;align-items:center;gap:8px}.supplier-list-delete{background:#fde8ec;border-color:#fde8ec;color:#f0445d}.supplier-list-delete:hover{background:#fad6de}
        .supplier-list-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding-top:16px;color:#564a70}.supplier-list-footer strong{color:#8739e8}.supplier-list-pages{display:flex;gap:6px;align-items:center}.supplier-list-pages button,.supplier-list-pages span{min-width:32px;height:32px;border:1px solid #e5def1;background:#fff;border-radius:7px;color:#302052}.supplier-list-pages button.active{background:#8739e8;border-color:#8739e8;color:#fff}.supplier-list-pages button:disabled{opacity:.45}.supplier-list-pages span{display:grid;place-items:center;border:0}.supplier-list-empty{text-align:center;padding:32px!important;color:#81769a}
        .supplier-modal .cash-in-field { position:relative; margin-bottom:20px; }
        .supplier-modal .cash-in-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
        .supplier-modal .cash-in-field label i { margin-right:5px; color:#8998aa; }
        .supplier-modal .cash-in-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background:#fff; color:#263449; box-shadow:none; }
        .supplier-modal .cash-in-field .form-control::placeholder { color:#8998aa; opacity:1; }
        .supplier-modal .cash-in-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
        .supplier-image-picker { display:flex; flex-direction:column; align-items:center; gap:8px; }
        .supplier-image-label { color:#34245d; font-size:13px; font-weight:600; }
        .supplier-image-circle { display:grid; place-items:center; width:96px; height:96px; overflow:hidden; border:2px dashed #cdb7e9; border-radius:50%; background:#f8f3fd; cursor:pointer; }
        .supplier-image-circle:hover, .supplier-image-picker:focus-within .supplier-image-circle { border-color:#8739e8; box-shadow:0 0 0 3px rgba(135,57,232,.12); }
        .supplier-image-preview { width:100%; height:100%; object-fit:cover; }
        .supplier-image-placeholder { text-align:center; color:#8739e8; }.supplier-image-placeholder i { display:block; font-size:21px; margin-bottom:5px; }.supplier-image-placeholder small { font-size:11px; }
        .supplier-image-input { position:absolute; width:1px; height:1px; opacity:0; }.supplier-image-help { color:#81769a; font-size:12px; }
        .supplier-skeleton{display:block;height:12px;border-radius:6px;background:#eee8f5;animation:supplier-skeleton-pulse 1.2s ease-in-out infinite alternate}
        .supplier-skeleton-avatar{width:32px;height:32px;flex:none;border-radius:50%}.supplier-skeleton-line{height:10px;margin-top:7px}.supplier-skeleton-action{width:34px;height:34px}
        @keyframes supplier-skeleton-pulse{to{opacity:.45}}
        @media(prefers-reduced-motion:reduce){.supplier-skeleton{animation:none}}
        @media(max-width:767px){.supplier-list-toolbar{flex-wrap:wrap}.supplier-list-search{flex-basis:100%}.supplier-list-body{padding:15px}.supplier-list-footer{flex-wrap:wrap}}
    </style>
@endsection

@section('content')
    <div class="supplier-list-card">
        <div class="supplier-list-body">
            <div class="supplier-list-toolbar">
                <div class="supplier-list-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search suppliers..." aria-label="Search suppliers"></div>
                <button type="button" class="supplier-list-add border-0" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i> Add Supplier</button>
            </div>
            <div id="ajax-data-load" aria-live="polite" aria-busy="true">@include('admin.purchase.supplier._skeleton')</div>
            <template id="supplier-skeleton-template">@include('admin.purchase.supplier._skeleton')</template>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.purchase.supplier.add_modal')
    @include('admin.purchase.supplier.edit_modal')
    @include('admin.common.cropper')
@endsection

@section('css_plugins')
    <link rel="stylesheet" href="{{ asset('admin/css/cropper.min.css') }}">
@endsection

@section('js_plugins')
    <script src="{{ asset('admin/js/cropper.min.js') }}"></script>
    <script src="{{ asset('admin/js/cropper.js') }}"></script>
@endsection

@section('js')
    <script>
        var filterData = {
            keyword_filtered: ''
        };
        $(document).ready(function(){
            getData();
            filterData.keyword_filtered = $("#keyword_filtered").val()
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(window.supplierSearchTimer);
                window.supplierSearchTimer = setTimeout(getData, 300);
            });
        });

        $(document).on("submit", "#supplierStoreForm", function(e) {
            var self = this;
            e.preventDefault();
            var formData = new FormData($(self)[0]);
            $(".ie-span").text("").hide();
            var url = $(self).attr('action');

            formPost(url, formData, function (res) {
                if(res.status == 200){
                    $("#createModal").modal('hide');
                    $(self)[0].reset();
                    $(self).find(".supplier-image-preview").removeAttr("src").prop("hidden", true).hide();
                    $(self).find(".supplier-image-placeholder").prop("hidden", false);
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });

        $(document).on("submit", "#supplierUpdateForm", function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            $(".ie-span").text("").hide();
            var url = $(this).attr('action');

            formPost(url, formData, function (res){
                if(res.status == 200){
                    $("#editModal").modal('hide');
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });

        $(document).on("hidden.bs.modal", "#cropperModal", function() {
            $(".supplier-image-picker").each(function() {
                if ($(this).find('input[type="hidden"]').val()) {
                    $(this).find(".supplier-image-placeholder").prop("hidden", true);
                    $(this).find(".supplier-image-preview").prop("hidden", false);
                }
            });
        });

        var supplierRequest;
        var supplierLastContent = '';

        function loadSuppliers(url) {
            if (supplierRequest) supplierRequest.abort();
            var container = $('#ajax-data-load');
            container.attr('aria-busy', 'true').html($('#supplier-skeleton-template').html());
            supplierRequest = $.ajax({
                type: 'POST',
                url: url,
                data: $.extend({}, filterData, { _token: $('meta[name=csrf-token]').attr('content') }),
                success: function(response) {
                    if (response.status == 200) {
                        supplierLastContent = response.view;
                        container.html(response.view);
                        window.scrollTo(0, 0);
                    } else {
                        container.html(supplierLastContent || '<p class="supplier-list-empty">Unable to load suppliers.</p>');
                        showErrorAlert('Error!', response.message || response.msg || 'Unable to load suppliers.');
                    }
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    container.html(supplierLastContent || '<p class="supplier-list-empty">Unable to load suppliers.</p>');
                    showErrorAlert('Error!', 'Unable to load suppliers. Please try again.');
                },
                complete: function() { container.attr('aria-busy', 'false'); supplierRequest = null; }
            });
        }

        function getData(){
            loadSuppliers("{{ route('backend.purchase.supplier.filtered') }}");
        }

        function getPaginatedData(button) {
            loadSuppliers($(button).attr('data-href'));
        }

        function editItem(id) {
            let url = "{{route('backend.purchase.supplier.edit', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {                    
                    $("#edit_category_data").html(response.view);
                    $("#editModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id){
            let url = "{{route('backend.purchase.supplier.delete', ':id')}}";
            url = url.replace(':id', id);
            deleteAjax(
                url, 
                function (response) {
                    if (response.status == 200) {                    
                        showSuccessAlert('Success', response.message);
                        getData();
                    } else {
                        showErrorAlert('Error', response.message);
                    }
                },
                'default',
                {} 
            );
        }
    </script>  
@endsection