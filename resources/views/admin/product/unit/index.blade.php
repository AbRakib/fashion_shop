@extends('admin.layout')
@section('content')
    <div class="variation-page"><div class="variation-panel">
        <div class="variation-toolbar">
            <div class="variation-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search units by name..." aria-label="Search units"></div>
            <button type="button" class="variation-add" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i> Add Unit</button>
        </div>
        <div id="ajax-data-load"></div>
    </div></div>
@endsection

@section('modals')
    @include('admin.product.unit.add')
    @include('admin.product.unit.edit')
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
@media(max-width:767px) { .variation-toolbar { flex-wrap:wrap; }.variation-search { width:100%; }.variation-panel { padding:15px; }.variation-footer { flex-wrap:wrap; } }
.unit-modal .modal-dialog { max-width:560px; }
.unit-modal .modal-content { border:0; border-radius:16px; overflow:hidden; box-shadow:0 20px 55px rgba(33,19,77,.2); color:#21134d; }
.unit-modal .modal-header { padding:22px 26px; border-bottom:1px solid #eee8f6; background:#faf7fe; }
.unit-modal .modal-title { color:#21134d; font-size:19px!important; font-weight:700; }
.unit-modal .modal-body { padding:24px 26px 26px; }
.unit-modal form { padding:0!important; }
.unit-modal label { display:block; margin-bottom:7px; color:#34245d; font-size:13px; font-weight:600; }
.unit-modal .form-control { min-height:44px; border:1px solid #e5def1; border-radius:9px; color:#34245d; font-size:14px; box-shadow:none; }
.unit-modal .form-control:focus { border-color:#a86ced; box-shadow:0 0 0 3px rgba(135,57,232,.12); }
.unit-modal .unit-modal-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:8px; padding-top:18px; border-top:1px solid #eee8f6; }
.unit-modal .unit-modal-actions .btn { min-height:42px; padding:0 20px; border-radius:9px; font-weight:600; }
.unit-modal .btn-secondary { background:#fff; color:#564a70; border:1px solid #e5def1; }
.unit-modal .btn-secondary:hover { background:#f5effc; color:#34245d; }
.unit-modal .btn-primary { background:#8739e8; border-color:#8739e8; }
.unit-modal .btn-primary:hover { background:#752acb; border-color:#752acb; }
@media(max-width:767px) { .unit-modal .modal-header { padding:18px 20px; }.unit-modal .modal-body { padding:20px; } }
</style>
@endsection

@section('css_plugins')
@endsection

@section('js_plugins')
@endsection

@section('js')
    <script>
        var filterData = {
            keyword_filtered: ''
        };
        $(document).ready(function(){
            getData();
            filterData.keyword_filtered = $("#keyword_filtered").val()
            let searchTimer;
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(getData, 300);
            });
        });

        $(document).on("submit", "#unitStoreForm", function(e) {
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

        $(document).on("submit", "#unitUpdateForm", function(e) {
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

        function getData(){
            getPaginatedListData("{{ route('backend.unit.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function editItem(id) {
            let url = "{{route('backend.unit.edit', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {                    
                    $("#edit_unit_data").html(response.view);
                    $("#editModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id){
            let url = "{{route('backend.unit.delete', ':id')}}";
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