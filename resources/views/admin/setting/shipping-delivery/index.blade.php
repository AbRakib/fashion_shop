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
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/css/cropper.min.css') }}">
@endsection

@section('js_plugins')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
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
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
            });

            var observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'childList') {
                        mutation.addedNodes.forEach(function(node) {
                            if (node.nodeType === 1) {
                                var detailsTextarea = $(node).find('#details').get(0);
                                if (detailsTextarea) {
                                    $(detailsTextarea).summernote({
                                        height: 300,
                                        toolbar: [
                                            ['style', ['style']],
                                            ['font', ['bold', 'underline', 'clear']],
                                            ['color', ['color']],
                                            ['para', ['ul', 'ol', 'paragraph']],
                                            ['table', ['table']],
                                            ['insert', ['link', 'picture']],
                                            ['view', ['fullscreen', 'codeview', 'help']]
                                        ]
                                    });
                                }
                            }
                        });
                    }
                });
            });
            observer.observe(document.getElementById('ajax-data-load'), { childList: true, subtree: true });
        });

        function getData(){
            getPaginatedListData("{{ route('backend.shipping.delivery.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        $(document).on("submit", "#shippingDeliveryFrom", function(e) {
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