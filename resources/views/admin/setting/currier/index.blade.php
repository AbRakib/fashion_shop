@extends('admin.layout')
@section('content')
    <div class="fashion-card currier-page">
        <div class="card-body">
            <h2 class="header-title">Currier Setup</h2>
            <p class="text-muted">Manage your currier settings</p>
            <div id="ajax-data-load"></div>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.common.cropper')
@endsection

@section('css')
<style>
    .currier-page { padding: 0; }
    .currier-page > .card-body { padding: 28px 32px 32px; }
    .currier-page .header-title { color: #101016; font-size: 18px; font-weight: 700; letter-spacing: -.5px; }
    .currier-page .text-muted { margin-bottom: 28px; font-size: 13px; }
    .currier-field { position: relative; margin-bottom: 20px; }
    .currier-field label { position: absolute; z-index: 1; top: -8px; left: 12px; padding: 0 6px; margin: 0; background: #fff; color: #263449; font-size: 11px; line-height: 16px; }
    .currier-field label i { margin-right: 5px; color: #8998aa; }
    .currier-page .currier-field .form-control { min-height: 44px; padding: 10px 12px; border: 1px solid #c7d1dd; border-radius: 8px; background-color: #fff; color: #263449; box-shadow: none; }
    .currier-page .currier-field .form-control:focus { border-color: #8441df; box-shadow: 0 0 0 3px rgba(132,65,223,.12); }
    .currier-page .currier-field .form-control::placeholder { color: #8998aa; opacity: 1; }
    .currier-notice { margin-bottom: 28px; }
    .currier-field small { display: block; }
    @media (max-width: 575.98px) { .currier-page > .card-body { padding: 24px 20px; } }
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
