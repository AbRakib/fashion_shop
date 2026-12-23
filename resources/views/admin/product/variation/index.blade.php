@extends('admin.layout')
@section('content')
    <div class="variation-page"><div class="variation-panel">
        <div class="variation-toolbar">
            <div class="variation-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search variations by name..." aria-label="Search variations"></div>
            <button type="button" class="variation-add" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i> Add Variation</button>
        </div>
        <div id="ajax-data-load" aria-live="polite" aria-busy="true">@include('admin.common._list-skeleton', ['label' => 'variations', 'columns' => ['SL', 'Name', 'Values', 'Created At', 'Status', 'Action']])</div>
        <template id="list-skeleton-template">@include('admin.common._list-skeleton', ['label' => 'variations', 'columns' => ['SL', 'Name', 'Values', 'Created At', 'Status', 'Action']])</template>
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
.variation-modal .modal-footer .btn-secondary { display:inline-flex; align-items:center; justify-content:center; min-height:43px; padding:12px 18px; border:1px solid #dfd0f7; border-radius:10px; background:#fff; color:#8441df; font-size:13px; font-weight:600; }
.variation-modal .modal-footer .btn-secondary:hover, .variation-modal .modal-footer .btn-secondary:focus { background:#f1e7ff; border-color:#cbb0f1; color:#7d3cdc; }
.variation-modal .variation-field { position:relative; margin-bottom:20px; }
.variation-modal .variation-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; background:#fff; color:#263449; font-size:11px; line-height:16px; }
.variation-modal .variation-field label i { margin-right:5px; color:#8998aa; }
.variation-modal .variation-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; color:#263449; box-shadow:none; }
.variation-modal .variation-field .form-control::placeholder { color:#8998aa; opacity:1; }
.variation-modal .variation-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
.variation-modal .variation-values .variation-field { margin-bottom:0; }
.variation-modal .variation-values .form-control { min-height:44px; border:1px solid #c7d1dd; border-radius:8px; color:#263449; font-size:13px; }
.variation-modal .variation-values .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
.variation-value-help { display:block; margin-top:7px; color:#8998aa; font-size:12px; }
.variation-value-list { display:flex; flex-wrap:wrap; gap:8px; margin-top:12px; }
.variation-value-item { display:inline-flex; align-items:center; gap:8px; padding:6px 8px 6px 12px; border:1px solid #e5d7f8; border-radius:8px; background:#f5effc; color:#583881; font-size:13px; font-weight:600; }
.variation-value-remove { display:grid; place-items:center; width:22px; height:22px; padding:0; border:0; border-radius:5px; background:transparent; color:#8441df; }
.variation-value-remove:hover, .variation-value-remove:focus { background:#e8d8fa; }
@media(max-width:767px) { .variation-toolbar { flex-wrap:wrap; }.variation-search { width:100%; }.variation-panel { padding:15px; }.variation-footer { flex-wrap:wrap; } }
    @include('admin.common._list-skeleton-style')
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
            if (!prepareVariationValues(self)) return;
            var formData = new FormData($(self)[0]);
            var url = $(self).attr('action');

            formPost(url, formData, function (res) {
                if(res.status == 200){
                    $("#createModal").modal('hide');
                    $(self)[0].reset();
                    $(self).find('.variation-value-list').empty();
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });

        $(document).on("submit", "#variationUpdateForm", function(e) {
            e.preventDefault();
            if (!prepareVariationValues(this)) return;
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

        @include('admin.common._list-skeleton-script')

        function getData(){
            loadList("{{ route('backend.variation.filtered') }}", false);
        }

        function getPaginatedData(button) {
            loadList($(button).attr('data-href'), false);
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
        function addVariationValue(input) {
            const value = input.value.trim();
            if (!value) return false;
            const list = $(input).closest('.variation-values').find('.variation-value-list');
            const item = $('<div class="variation-value-item"></div>');
            item.append($('<span></span>').text(value));
            if (input.id === 'editVariationValue') item.append($('<input type="hidden" name="value_id[]">').val(''));
            item.append($('<input type="hidden" name="value[]">').val(value));
            item.append($('<button type="button" class="variation-value-remove"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>').attr('aria-label', 'Remove ' + value));
            list.append(item);
            input.value = '';
            input.setCustomValidity('');
            return true;
        }

        function prepareVariationValues(form) {
            const input = $(form).find('.variation-value-input')[0];
            addVariationValue(input);
            if (!$(form).find('.variation-value-item').length) {
                input.setCustomValidity('Add at least one value.');
                input.reportValidity();
                return false;
            }
            input.setCustomValidity('');
            return true;
        }

        $(document).on('keydown', '.variation-value-input', function(event) {
            if (event.key === ',' || event.key === 'Tab' || event.key === 'Enter') {
                if (this.value.trim()) {
                    event.preventDefault();
                    addVariationValue(this);
                } else if (event.key === ',') {
                    event.preventDefault();
                }
            }
        });
        $(document).on('input', '.variation-value-input', function() { this.setCustomValidity(''); });
        $(document).on('click', '.variation-value-remove', function() { $(this).closest('.variation-value-item').remove(); });
    </script>
@endsection
