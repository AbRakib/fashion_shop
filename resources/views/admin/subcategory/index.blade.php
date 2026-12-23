@extends('admin.layout')
@section('content')
    <div class="variation-page"><div class="variation-panel">
        <div class="variation-toolbar">
            <div class="variation-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search subcategories by name..." aria-label="Search subcategories"></div>
            <button type="button" class="variation-add" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i> Add Subcategory</button>
        </div>
        <div id="ajax-data-load" aria-live="polite" aria-busy="true">@include('admin.common._list-skeleton', ['label' => 'subcategories', 'columns' => ['SL', 'Name', 'Category', 'Created At', 'Created By', 'Status', 'Action']])</div>
        <template id="list-skeleton-template">@include('admin.common._list-skeleton', ['label' => 'subcategories', 'columns' => ['SL', 'Name', 'Category', 'Created At', 'Created By', 'Status', 'Action']])</template>
    </div></div>
@endsection

@section('modals')
    @include('admin.subcategory.add')
    @include('admin.subcategory.edit')
    @include('admin.common.cropper')
@endsection

@section('css')
<style>
.variation-page { color:#21134d; font-family:inherit; }
.variation-panel { background:#fff; border-radius:15px; box-shadow:0 8px 24px rgba(48,24,89,.07); overflow:hidden; padding:16px 24px 20px; }
.variation-toolbar { display:flex; gap:14px; margin-bottom:24px; align-items:center; }
.variation-search { display:flex; align-items:center; gap:12px; width:340px; max-width:100%; min-width:180px; height:44px; padding:0 15px; border:1px solid #e5def1; border-radius:9px; color:#392664; background:#fff; }
.variation-search input { border:0; outline:0; background:transparent; color:#34245d; width:100%; }.variation-search input::placeholder { color:#81769a; }
.variation-add { margin-left:auto; border:0; border-radius:9px; background:#8739e8; color:#fff; font-weight:600; height:44px; padding:0 20px; white-space:nowrap; }.variation-add i { margin-right:8px; }
.variation-table { width:100%; min-width:800px; border-collapse:collapse; color:#261b45; }.variation-table th { background:#f3edfa; color:#24124e; font-size:13px; font-weight:700; padding:12px 14px; white-space:nowrap; }.variation-table th:first-child { border-radius:8px 0 0 8px; }.variation-table th:last-child { border-radius:0 8px 8px 0; }.variation-table td { padding:10px 14px; border-bottom:1px solid #f0ecf5; font-size:13px; vertical-align:middle; }
.variation-name { display:flex; align-items:center; gap:12px; font-weight:600; color:#211447; }.variation-name-icon { width:42px; height:42px; border-radius:50%; background:#eee2ff; color:#8739e8; display:grid; place-items:center; }.variation-chip { display:inline-block; background:#f3edfa; color:#392664; border-radius:6px; padding:5px 10px; margin:3px 4px 3px 0; }
.variation-status { display:inline-flex; align-items:center; gap:6px; padding:5px 10px; border-radius:20px; background:#e2f5e7; color:#168039; font-size:12px; font-weight:600; }.variation-status.inactive { background:#fff0e2; color:#e87600; }.variation-status:before { content:''; width:7px; height:7px; border-radius:50%; background:currentColor; }
.variation-action { width:32px; height:32px; border:1px solid #e6def2; border-radius:7px; background:#fff; color:#38265f; margin-right:4px; }.variation-action.delete { border-color:#fde4e8; background:#fde9ed; color:#ec3151; }
.variation-footer { display:flex; align-items:center; justify-content:space-between; gap:15px; padding-top:16px; color:#564a70; }.variation-footer strong { color:#8739e8; }.variation-pages { display:flex; gap:6px; align-items:center; }.variation-pages button,.variation-pages select { min-width:32px; height:32px; border:1px solid #e5def1; background:#fff; border-radius:7px; color:#302052; }.variation-pages button.active { background:#8739e8; border-color:#8739e8; color:#fff; }.variation-pages button:disabled { opacity:.45; }.variation-pages select { padding:0 8px; margin-right:8px; }
.category-modal .modal-footer .btn-secondary { display:inline-flex; align-items:center; justify-content:center; min-height:43px; padding:12px 18px; border:1px solid #dfd0f7; border-radius:10px; background:#fff; color:#8441df; font-size:13px; font-weight:600; }
.category-modal .modal-footer .btn-secondary:hover, .category-modal .modal-footer .btn-secondary:focus { background:#f1e7ff; border-color:#cbb0f1; color:#7d3cdc; }
.category-modal .category-field { position:relative; margin-bottom:20px; }
.category-modal .category-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; background:#fff; color:#263449; font-size:11px; line-height:16px; }
.category-modal .category-field label i { margin-right:5px; color:#8998aa; }
.category-modal .category-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; color:#263449; box-shadow:none; }
.category-modal .category-field .form-control::placeholder { color:#8998aa; opacity:1; }
.category-modal .category-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
.category-image-picker { display:flex; flex-direction:column; align-items:center; gap:8px; }
.category-image-label { color:#34245d; font-size:13px; font-weight:600; }
.category-image-circle { display:grid; place-items:center; width:96px; height:96px; overflow:hidden; border:2px dashed #cdb7e9; border-radius:50%; background:#f8f3fd; cursor:pointer; }
.category-image-circle:hover, .category-image-picker:focus-within .category-image-circle { border-color:#8739e8; box-shadow:0 0 0 3px rgba(135,57,232,.12); }
.category-image-preview { width:100%; height:100%; object-fit:cover; }
.category-image-placeholder { text-align:center; color:#8739e8; }.category-image-placeholder i { display:block; font-size:21px; margin-bottom:5px; }.category-image-placeholder small { font-size:11px; }
.category-image-input { position:absolute; width:1px; height:1px; opacity:0; }.category-image-help { color:#81769a; font-size:12px; }
.category-modal .category-field .select2-container { width:100% !important; font-size:13px; }
.category-modal .select2-container--default .select2-selection--single { height:44px; border:1px solid #c7d1dd; border-radius:8px; }
.category-modal .select2-container--default .select2-selection--single .select2-selection__rendered { padding:0 36px 0 12px; color:#263449; line-height:42px; }
.category-modal .select2-container--default .select2-selection--single .select2-selection__arrow { height:42px; right:12px; }
.category-modal .select2-container--default .select2-selection--single .select2-selection__arrow b { border-color:#8441df transparent transparent; }
.category-modal .select2-container--open .select2-selection--single, .category-modal .select2-container--focus .select2-selection--single { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
.category-modal .select2-dropdown { font-size:13px; border:1px solid #c7d1dd; border-radius:8px; overflow:hidden; box-shadow:0 6px 18px rgba(38,52,73,.12); }
.category-modal .select2-search--dropdown { padding:6px; }
.category-modal .select2-search__field { padding:5px 8px; font:inherit; border:1px solid #c7d1dd; border-radius:4px; }
.category-modal .select2-results__option { padding:6px 12px; color:#263449; line-height:1.5; }
.category-modal .select2-container--default .select2-results__option--highlighted[aria-selected] { background:#f1e7ff; color:#263449; }
.category-modal .select2-container--default .select2-results__option[aria-selected=true] { background:#f7f2ff; }
@media(max-width:767px) { .variation-toolbar { flex-wrap:wrap; }.variation-search { width:100%; }.variation-panel { padding:15px; }.variation-footer { flex-wrap:wrap; } }
    @include('admin.common._list-skeleton-style')
</style>
@endsection

@section('css_plugins')
    <link rel="stylesheet" href="{{ asset('admin/css/cropper.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
@endsection

@section('js_plugins')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
            initCategorySelect($("#createModal"));

            let searchTimer;
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(getData, 300);
            });

            $("#subcategoryStoreForm").on('submit', function (e) {
                var self = this;
                e.preventDefault();
                if (!validateCategory(self)) return;
                var formData = new FormData($(self)[0]);
                $(".ie-span").text("").hide();
                var url = $(self).attr('action');

                formPost(url, formData, function (res) {
                    if(res.status == 200){
                        $("#createModal").modal('hide');
                        $(self)[0].reset();
                        $(self).find("select[name=category_id]").trigger("change");
                        $(self).find(".category-image-preview").removeAttr("src").prop("hidden", true).hide();
                        $(self).find(".category-image-placeholder").prop("hidden", false);
                        showSuccessAlert('Success',res.message)
                        getData();
                    }else{
                        showErrorAlert('Error',res.message)
                    }
                }, 'show_input_error');
            });

            $(document).on("submit", "#subcategoryUpdateForm", function(e) {
                e.preventDefault();
                if (!validateCategory(this)) return;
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

        });

        $(document).on("hidden.bs.modal", "#cropperModal", function() {
            $(".category-image-picker").each(function() {
                if ($(this).find('input[type="hidden"]').val()) {
                    $(this).find(".category-image-placeholder").prop("hidden", true);
                    $(this).find(".category-image-preview").prop("hidden", false);
                }
            });
        });

        function initCategorySelect(modal) {
            const select = modal.find('select[name="category_id"]');
            if ($.fn.select2 && select.length && !select.hasClass('select2-hidden-accessible')) {
                select.prop('required', false).select2({ dropdownParent: modal, minimumResultsForSearch: 0, width: '100%' });
            }
        }

        function validateCategory(form) {
            const select = $(form).find('select[name="category_id"]');
            if (!select.val()) {
                if (select.hasClass('select2-hidden-accessible')) select.select2('open');
                else select[0].reportValidity();
                return false;
            }
            return true;
        }

        @include('admin.common._list-skeleton-script')

        function getData(){
            loadList("{{ route('backend.subcategory.filtered') }}", true);
        }

        function getPaginatedData(button) {
            loadList($(button).attr('data-href'), true);
        }

        function editItem(id){
            let url = "{{route('backend.subcategory.edit', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function (response) {
                if (response.status == 200) {                    
                    $("#edit_subcategory_data").html(response.view);
                    initCategorySelect($("#editModal"));
                    $("#editModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id){
            let url = "{{route('backend.subcategory.delete', ':id')}}";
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