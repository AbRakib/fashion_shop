@extends('admin.layout')
@section('content')
    <div class="card">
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

@section('css_plugins')
    <link rel="stylesheet" href="{{ asset('admin/css/cropper.min.css') }}">
@endsection

@section('js_plugins')
    <script src="{{ asset('admin/js/cropper.min.js') }}"></script>
    <script src="{{ asset('admin/js/cropper.js') }}"></script>
@endsection

@section('js')
    <!--image preview when upload image -->
    <script>
        $('#logoInput').on('change', function () {
            let file = this.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    $('#logoPreview').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            }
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