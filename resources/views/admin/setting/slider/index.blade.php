@extends('admin.layout')
@section('content')
    <div class="slider-panel">
        <div class="slider-toolbar"><label class="slider-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" id="keyword_filtered" placeholder="Search sliders..." aria-label="Search sliders"></label><button type="button" class="slider-add" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i> Add Slider</button></div>
        <div id="ajax-data-load"></div>
    </div>
@endsection

@section('css')
<style>
:is(#createModal, #editModal) .slider-form-field { position:relative; margin-bottom:20px; }
:is(#createModal, #editModal) .slider-form-field:last-child { margin-bottom:0; }
:is(#createModal, #editModal) .slider-form-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
:is(#createModal, #editModal) .slider-form-field label i { margin-right:5px; color:#8998aa; }
:is(#createModal, #editModal) .slider-form-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
:is(#createModal, #editModal) .slider-form-field .form-control::placeholder { color:#8998aa; opacity:1; }
:is(#createModal, #editModal) .slider-form-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
:is(#createModal, #editModal) .slider-modal-close { display:inline-flex; align-items:center; justify-content:center; border:1px solid #c7d1dd; border-radius:10px; background:#fff; color:#263449; padding:11px 18px; font-size:13px; font-weight:600; }
:is(#createModal, #editModal) .slider-modal-close:hover, :is(#createModal, #editModal) .slider-modal-close:focus-visible { background:#f7f5fa; border-color:#8441df; }
.slider-panel{background:#fff;border-radius:15px;box-shadow:0 8px 24px rgba(48,24,89,.07);padding:24px;color:#21134d}.slider-intro,.slider-toolbar{display:flex;justify-content:space-between;align-items:center;gap:20px}.slider-intro{padding-bottom:24px;border-bottom:1px solid #f0ecf5}.slider-intro h2{font-size:20px;font-weight:700;margin:0 0 6px}.slider-intro p,.slider-toolbar p{color:#8a809f;margin:0;font-size:13px}.slider-add{border:0;border-radius:9px;background:#8739e8;color:#fff;font-weight:600;padding:12px 20px;white-space:nowrap}.slider-add i{margin-right:7px}.slider-toolbar{padding:0 0 16px}.slider-toolbar strong{font-size:16px}.slider-toolbar p{margin-top:4px}.slider-search{display:flex;align-items:center;gap:10px;border:1px solid #e5def1;border-radius:9px;padding:0 14px;height:42px;color:#81769a;width:270px}.slider-search input{border:0;outline:0;width:100%;background:transparent;color:#34245d}.slider-table{width:100%;min-width:850px;border-collapse:collapse}.slider-table th{background:#f7f5fa;color:#263449;font-size:13px;font-weight:600;padding:13px 14px}.slider-table th:first-child{border-radius:8px 0 0 8px}.slider-table th:last-child{border-radius:0 8px 8px 0}.slider-table td{padding:14px 13px;border-bottom:1px solid #f0ecf5;vertical-align:middle;font-size:13px}.slider-thumb{width:112px;aspect-ratio:11/6;object-fit:cover;border-radius:7px;background:#f3edfa}.slider-name{font-weight:600;color:#211447}.slider-muted{color:#8a809f}.slider-status{display:inline-block;border-radius:20px;padding:5px 10px;background:#e2f5e7;color:#168039;font-size:12px;font-weight:600}.slider-status.inactive{background:#fff0e2;color:#e87600}.slider-action{width:34px;height:34px;border:1px solid #e6def2;border-radius:7px;background:#fff;color:#6530a4}.slider-action.delete{background:#fde9ed;border-color:#fde4e8;color:#ec3151}.slider-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;padding-top:18px;color:#81769a;font-size:13px}.slider-pages{display:flex;gap:6px}.slider-pages button{min-width:34px;height:34px;border:1px solid #e5def1;background:#fff;border-radius:7px;color:#302052}.slider-pages button:disabled{opacity:.4}.slider-empty{text-align:center;padding:48px 15px!important;color:#8a809f}.slider-empty i{display:block;color:#c5b1df;font-size:28px;margin-bottom:12px}.slider-modal-image{max-width:100%;max-height:180px;border-radius:8px;object-fit:contain}.slider-panel button:focus-visible{outline:2px solid #8739e8;outline-offset:2px}@media(max-width:767px){.slider-panel{padding:16px}.slider-intro,.slider-toolbar{align-items:flex-start;flex-direction:column}.slider-search{width:100%}.slider-footer{flex-wrap:wrap}}
</style>
@endsection

@section('modals')
    @include('admin.setting.slider.add')
    @include('admin.setting.slider.edit')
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
            let searchTimer;
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(getData, 300);
            });
        });

        $(document).on("change", "#sliderStoreForm .cropper-input, #sliderUpdateForm .cropper-input", function() {
            $($(this).data("hidden")).val("");
            $($(this).data("preview")).hide().attr("src", "");
        });

        $(document).on("submit", "#sliderStoreForm", function(e) {
            var self = this;
            e.preventDefault();
            if (!$('#sliderCropped').val()) {
                showErrorAlert('Error', 'Please select and crop a slider image.');
                return;
            }
            var formData = new FormData($(self)[0]);
            var url = $(self).attr('action');

            formPost(url, formData, function (res) {
                if(res.status == 200){
                    $("#createModal").modal('hide');
                    $(self)[0].reset();
                    $("#sliderPreview").hide().attr("src", "");
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });

        $(document).on("submit", "#sliderUpdateForm", function(e) {
            e.preventDefault();
            if ($('#editSliderImage')[0].files.length && !$('#editSliderCropped').val()) {
                showErrorAlert('Error', 'Please crop the selected slider image before saving.');
                return;
            }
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
            getPaginatedListData("{{ route('backend.slider.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function editItem(id) {
            let url = "{{route('backend.slider.edit', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {                    
                    $("#edit_slider_data").html(response.view);
                    $("#editModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id){
            let url = "{{route('backend.slider.delete', ':id')}}";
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

        function toggleStatus(id, element) {
            const previousState = !element.checked;
            let url = "{{ route('backend.slider.toggle.status', ':id') }}";
            url = url.replace(':id', id);

            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    showSuccessAlert('Success', response.message);
                    getData();
                } else {
                    element.checked = previousState;
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }
    </script>  
@endsection
