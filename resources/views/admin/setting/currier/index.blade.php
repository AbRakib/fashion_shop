@extends('admin.layout')
@section('content')
    <div class="card">
        <div class="card-body">
            <h2 class="header-title">Settings</h2>
            <p class="text-muted">Manage your currier settings</p>
            <div id="ajax-data-load"></div>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.common.cropper')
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
        $(document).ready(function() {
            getData();
            filterData.keyword_filtered = $("#keyword_filtered").val()
            $("#keyword_filtered").on('input', function() {
                filterData.keyword_filtered = $(this).val();
            });
        });

        function getData() {
            getPaginatedListData("{{ route('backend.currier.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        $(document).on("submit", "#currierUpdateForm", function(e) {
            var self = this;
            e.preventDefault();
            var formData = new FormData($(self)[0]);
            var url = $(self).attr('action');

            formPost(url, formData, function(res) {
                if (res.status == 200) {
                    showSuccessAlert('Success', res.message)
                    getData();
                } else {
                    showErrorAlert('Error', res.message)
                }
            }, 'show_input_error');
        });
    </script>
@endsection
