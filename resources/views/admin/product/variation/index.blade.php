@extends('admin.layout')
@section('content')
    <div class="variation-page"><div class="variation-panel">
        <div class="variation-toolbar">
            <div class="variation-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search variations by name..." aria-label="Search variations"></div>
            <button type="button" class="variation-add" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i> Add Variation</button>
        </div>
        <div id="ajax-data-load"></div>
    </div></div>
@endsection

@section('modals')
    @include('admin.product.variation.add')
    @include('admin.product.variation.edit')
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
 .variation-modal .modal-content { border:0; border-radius:16px; overflow:hidden; box-shadow:0 20px 55px rgba(33,19,77,.2); color:#21134d; }
.variation-modal .modal-header { padding:22px 26px; border-bottom:1px solid #eee8f6; background:#faf7fe; }
.variation-modal .modal-title { color:#21134d; font-size:19px!important; font-weight:700; }
.variation-modal .modal-body { padding:24px 26px 26px; }
.variation-modal label { display:block; margin-bottom:7px; color:#34245d; font-size:13px; font-weight:600; }
.variation-modal .form-control { min-height:44px; border:1px solid #e5def1; border-radius:9px; color:#34245d; font-size:14px; box-shadow:none; }
.variation-modal .form-control:focus { border-color:#a86ced; box-shadow:0 0 0 3px rgba(135,57,232,.12); }
.variation-add-value { border:0; background:transparent; color:#8739e8; font-size:13px; font-weight:600; padding:5px 0; }
.variation-add-value i { margin-right:5px; }
.variation-remove-value { flex:0 0 44px; border:1px solid #fde4e8; border-radius:9px; background:#fde9ed; color:#ec3151; }
.variation-remove-value:hover { background:#fbd8df; }
.variation-modal-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:8px; padding-top:18px; border-top:1px solid #eee8f6; }
.variation-modal-actions .btn { min-height:42px; padding:0 20px; border-radius:9px; font-weight:600; }
.variation-modal-actions .btn-secondary { background:#fff; color:#564a70; border:1px solid #e5def1; }
.variation-modal-actions .btn-secondary:hover { background:#f5effc; color:#34245d; }
.variation-modal-actions .btn-primary { background:#8739e8; border-color:#8739e8; }
.variation-modal-actions .btn-primary:hover { background:#752acb; border-color:#752acb; }
@media(max-width:767px) { .variation-modal .modal-header { padding:18px 20px; }.variation-modal .modal-body { padding:20px; } }
@media(max-width:767px) { .variation-toolbar { flex-wrap:wrap; }.variation-search { width:100%; }.variation-panel { padding:15px; }.variation-footer { flex-wrap:wrap; } }
</style>
@endsection

@section('css_plugins')
@endsection

@section('js_plugins')
@endsection

@section('js')
    <script>
        var filterData = {
            keyword_filtered: '', per_page: 5
        };
        $(document).ready(function(){
            getData();

        });

        $(document).on("submit", "#variationStoreForm", function(e) {
            var self = this;
            e.preventDefault();
            var formData = new FormData($(self)[0]);
            var url = $(self).attr('action');

            formPost(url, formData, function (res) {
                if(res.status == 200){
                    $("#createModal").modal('hide');
                    $(self)[0].reset();
                    $(self).find('#variationName, #variationValues > input').val('');
                    $(self).find('#variationValues > div').remove();
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });

        $(document).on("submit", "#variationUpdateForm", function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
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

        let searchTimer;
        $(document).on('input', '#keyword_filtered', function () {
            filterData.keyword_filtered = $(this).val();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(getData, 300);
        });
        $(document).on('change', '#variation-per-page', function () {
            filterData.per_page = $(this).val();
            getData();
        });

        function getData(){
            getPaginatedListData("{{ route('backend.variation.filtered') }}", "#ajax-data-load", filterData, false);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData, false);
        }

        function editItem(id) {
            let url = "{{route('backend.variation.edit', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {                    
                    $("#edit_variation_data").html(response.view);
                    $("#editModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id){
            let url = "{{route('backend.variation.delete', ':id')}}";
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

    <script>
        $(document).ready(function () {
            $("#addValueBtn").on("click", function () {
                let div = $('<div class="d-flex mb-2"></div>');
                let input = $('<input type="text" name="value[]" class="form-control me-2" required>');
                let removeBtn = $('<button type="button" class="variation-remove-value" aria-label="Remove value"><i class="fa-solid fa-trash-can"></i></button>');
                removeBtn.on("click", function () {
                    div.remove();
                });
                div.append(input).append(removeBtn);
                $("#variationValues").append(div);
            });
        });

        $(document).on("click", "#editAddValueBtn", function () {
            let div = $('<div class="d-flex mb-2"></div>');
            let hiddenInput = $('<input type="hidden" name="value_id[]" value="">');
            let input = $('<input type="text" name="value[]" class="form-control me-2" required>');
            let removeBtn = $('<button type="button" class="variation-remove-value edit-value-remove-btn" aria-label="Remove value"><i class="fa-solid fa-trash-can"></i></button>');

            div.append(hiddenInput).append(input).append(removeBtn);
            $("#editVariationValues").append(div);
        });

        $(document).on("click", ".edit-value-remove-btn", function () {
            if ($("#editVariationValues .d-flex").length > 1) {
                $(this).closest(".d-flex").remove();
            }
        });
    </script>
@endsection
