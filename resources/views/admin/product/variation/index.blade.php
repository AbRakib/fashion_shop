@extends('admin.layout')
@section('content')
    <div id="ajax-data-load"></div>
@endsection

@section('modals')
    @include('admin.product.variation.add')
    @include('admin.product.variation.edit')
@endsection

@section('css')
<style>
.variation-subtitle{color:#6b7390;margin:-12px 0 24px}.variation-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px;margin-bottom:24px}.variation-stat,.variation-panel{background:#fff;border:1px solid #ececf4;border-radius:12px;box-shadow:0 5px 18px rgba(30,25,70,.04)}.variation-stat{padding:12px}.variation-stat-inner{display:flex;align-items:center;gap:18px;border-radius:8px;padding:14px;background:#f8f4ff}.variation-stat:nth-child(2) .variation-stat-inner{background:#f5fbf7}.variation-stat:nth-child(3) .variation-stat-inner{background:#fff9f3}.variation-stat:nth-child(4) .variation-stat-inner{background:#f3faff}.variation-stat-icon{width:52px;height:52px;display:grid;place-items:center;border-radius:50%;background:#edddff;color:#602cff;font-size:22px;flex-shrink:0}.variation-stat:nth-child(2) .variation-stat-icon{background:#dcf6e3;color:#12ae43}.variation-stat:nth-child(3) .variation-stat-icon{background:#ffedd9;color:#ff921c}.variation-stat:nth-child(4) .variation-stat-icon{background:#d8f2ff;color:#009ff5}.variation-stat-label{color:#1e2043;font-weight:600}.variation-stat-value{font-size:25px;font-weight:700;color:#111;line-height:1.2;margin-top:5px}.variation-panel{padding:22px}.variation-toolbar{display:flex;align-items:center;gap:16px;margin-bottom:22px}.variation-toolbar h4{margin:0 auto 0 0;color:#111;font-size:20px;font-weight:700}.variation-search{position:relative;width:340px}.variation-search i{position:absolute;left:15px;top:14px;color:#303a5c}.variation-search input{padding-left:40px;height:44px;border-color:#e3e5f1;background:#fafafe}.variation-add{background:#5429da;border:0;color:#fff;height:44px;padding:0 18px}.variation-add:hover{background:#4320b8;color:#fff}.variation-table-wrap{border:1px solid #e9eaf2;border-radius:10px;overflow-x:auto}.variation-table{width:100%;margin:0;min-width:800px;color:#202540}.variation-table th{background:#f3f0fb;font-weight:600}.variation-table th,.variation-table td{padding:11px 14px;vertical-align:middle;border-bottom:1px solid #eeeef4}.variation-table tr:last-child td{border-bottom:0}.variation-name{display:flex;align-items:center;gap:12px;font-weight:600;color:#17182b}.variation-name-icon{width:36px;height:36px;border-radius:7px;background:#efe8ff;color:#582aff;display:grid;place-items:center}.variation-chip{display:inline-block;background:#eee8ff;color:#21115c;border-radius:6px;padding:5px 10px;margin:3px 4px 3px 0}.variation-status{display:inline-flex;align-items:center;gap:7px;padding:5px 11px;border-radius:20px;background:#e7f8e9;color:#176333}.variation-status.inactive{background:#fff5e1;color:#815500}.variation-status:before{content:'';width:8px;height:8px;background:#13a43b;border-radius:50%}.variation-status.inactive:before{background:#e5a400}.variation-action{width:34px;height:34px;border:1px solid #eeeef5;border-radius:6px;background:#fafafe;color:#252b4a;margin-left:4px}.variation-action.delete{color:#ed333d;background:#fff8f8}.variation-footer{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-top:28px;color:#252b4a}.variation-pages{display:flex;align-items:center;gap:6px}.variation-pages button,.variation-pages select{height:38px;border:1px solid #e4e6f0;background:#fff;border-radius:7px;color:#252b4a;padding:0 12px}.variation-pages button.active{background:#5429da;color:#fff;border-color:#5429da}.variation-pages button:disabled{opacity:.45}.variation-pages select{margin-right:8px}@media(max-width:900px){.variation-stats{grid-template-columns:repeat(2,1fr)}.variation-toolbar{flex-wrap:wrap}.variation-toolbar h4{width:100%}.variation-search{flex:1;width:auto}}@media(max-width:575px){.variation-stats{grid-template-columns:1fr 1fr;gap:10px}.variation-stat-inner{padding:10px;gap:10px}.variation-stat-icon{width:38px;height:38px;font-size:16px}.variation-stat-value{font-size:19px}.variation-panel{padding:15px}.variation-footer{align-items:flex-start;flex-direction:column}.variation-search{min-width:100%}}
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
        let restoreSearchFocus = false;
        $(document).ajaxComplete(function (event, xhr, settings) {
            if (restoreSearchFocus && settings.url.indexOf("{{ route('backend.variation.filtered') }}") === 0) {
                const input = document.getElementById('keyword_filtered');
                if (input) { input.focus(); input.setSelectionRange(input.value.length, input.value.length); }
                restoreSearchFocus = false;
            }
        });
        $(document).on('input', '#keyword_filtered', function () {
            filterData.keyword_filtered = $(this).val();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () { restoreSearchFocus = true; getData(); }, 300);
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
                    toastr.error(response.message);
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
                        toastr.success(response.message);
                        getData();
                    } else {
                        toastr.error(response.message);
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
                let removeBtn = $('<button type="button" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can-arrow-up"></i></button>');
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
            let removeBtn = $('<button type="button" class="btn btn-danger btn-sm edit-value-remove-btn"><i class="fa-solid fa-trash-can-arrow-up"></i></button>');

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
