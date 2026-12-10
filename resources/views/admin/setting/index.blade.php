@extends('admin.layout')
@section('content')
    <div class="fashion-card settings-page">
        <div class="card-body">
            <h2 class="header-title">Settings</h2>
            <p class="text-muted">Manage your store settings</p>
            <div id="ajax-data-load"></div>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.common.cropper')
@endsection

@section('css')
<style>
    .settings-page { padding: 0; }
    .settings-page > .card-body { padding: 28px 32px 32px; }
    .settings-page .header-title { color: #101016; font-size: 18px; font-weight: 700; letter-spacing: -.5px; }
    .settings-page .text-muted { margin-bottom: 28px; font-size: 13px; }
    .settings-field { position: relative; margin-bottom: 20px; }
    .settings-field label { position: absolute; z-index: 1; top: -8px; left: 12px; padding: 0 6px; margin: 0; background: #fff; color: #263449; font-size: 11px; line-height: 16px; }
    .settings-field label i { margin-right: 5px; color: #8998aa; }
    .settings-page .settings-field .form-control { min-height: 44px; padding: 10px 12px; border: 1px solid #c7d1dd; border-radius: 8px; background: #fff; color: #263449; box-shadow: none; }
    .settings-page .settings-field .form-control:focus { border-color: #8441df; box-shadow: 0 0 0 3px rgba(132,65,223,.12); }
    .settings-page .settings-field textarea.form-control { min-height: 88px; resize: vertical; }
    .settings-logo { padding: 20px; border: 1px solid #e8e5ef; border-radius: 10px; }
    .settings-logo-heading { display: flex; justify-content: space-between; align-items: center; color: #263449; font-size: 13px; font-weight: 600; }
    .settings-logo-heading span { padding: 4px 9px; border-radius: 20px; background: #f4edff; color: #7440bd; font-size: 11px; }
    .settings-logo-preview { display: flex; align-items: center; justify-content: center; aspect-ratio: 3 / 1; margin: 16px 0; padding: 12px; border: 1px dashed #d9d3e4; border-radius: 8px; background: #faf9fc; }
    .settings-logo-preview img { display: block; width: 100%; height: 100%; object-fit: contain; }
    .settings-logo-upload { display: block; padding: 10px 14px; border: 1px solid #d9c8f1; border-radius: 8px; color: #7440bd; text-align: center; font-size: 13px; font-weight: 600; cursor: pointer; }
    .settings-logo-upload:hover { background: #f7f2ff; }
    .settings-logo-upload i { margin-right: 6px; }
    .settings-logo-input { position: absolute; width: 1px; height: 1px; opacity: 0; }
    .settings-logo-input:focus-visible + .settings-logo-upload { outline: 2px solid #8441df; outline-offset: 2px; }
    .settings-logo-help { margin: 10px 0 0; color: #747b88; font-size: 12px; line-height: 1.5; text-align: center; }
    .settings-save { margin-top: 4px; }
    @media (max-width: 991.98px) { .settings-logo { margin-bottom: 20px; } }
    @media (max-width: 575.98px) { .settings-page > .card-body { padding: 24px 20px; } }
</style>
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
        $('#cropperModal').on('hidden.bs.modal', function () {
            $('#logoImage').val('');
        });
    </script>
    <script>
        var filterData = {
            keyword_filtered: ''
        };
        $(document).ready(function(){
            getData();
            filterData.keyword_filtered = $("#keyword_filtered").val()
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
            });
        });

        function getData(){
            getPaginatedListData("{{ route('backend.setting.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        $(document).on("submit", "#settingFrom", function(e) {
            var self = this;
            e.preventDefault();
            var formData = new FormData($(self)[0]);
            var url = $(self).attr('action');

            formPost(url, formData, function (res) {
                if(res.status == 200){
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });
    </script>
@endsection
