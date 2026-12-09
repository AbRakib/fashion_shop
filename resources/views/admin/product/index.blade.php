@extends('admin.layout')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class=" mb-3">
                        <div class="input-group">
                            <input type="text" 
                                id="keyword_filtered" 
                                class="form-control text-start" 
                                placeholder="Search..." 
                                name="search" />
                            <button type="button" 
                                class="btn btn-primary"
                                onclick="getData()">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="float-end">
                        <a href="{{ route('backend.product.create') }}" class="btn btn-primary waves-effect waves-light mb-3">
                            <i class="fa-solid fa-plus"></i> Add Product
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12" id="ajax-data-load"> 
                                        
                </div>
            </div>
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
            getPaginatedListData("{{ route('backend.product.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function deleteItem(id){
            let url = "{{route('backend.category.delete', ':id')}}";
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

        function publishItem(id, status) {
            let url = "{{route('backend.product.publish', ':id')}}";
            url = url.replace(':id', id);
            $.ajax({
                type: "get",
                url: url,
                data: {
                    status: status
                },
                dataType: "json",
                success: function (response) {
                    if (response.status == 200) {
                        toastr.success(response.message);
                        getData();
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
        }
    </script>  
@endsection