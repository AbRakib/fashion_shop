@extends('admin.layout')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <button type="button" class="btn btn-success waves-effect waves-light mb-3"
                        data-bs-toggle="modal" 
                        data-bs-target="#createBrandModal">
                        <i class="fa-solid fa-plus"></i> Add Brand
                    </button>
                </div>
                <div class="col-md-8">
                    <div class="float-end">
                        <div class=" mb-3">
                            <div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker6'>
                                <input type="text" class="form-control text-start" placeholder="From" name="From" />
                                <input type="text" class="form-control text-start" placeholder="To" name="To" />
                                
                                <button type="button" class="btn btn-primary">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </div>
                        </div>
                        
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
    @include('admin.brand.add')
    @include('admin.brand.edit')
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

            $("#brandStoreForm").on('submit', function (e) {
                var self = this;
                e.preventDefault();
                var formData = new FormData($(self)[0]);
                $(".ie-span").text("").hide();
                var url = $(self).attr('action');

                formPost(url, formData, function (res) {
                    if(res.status == 200){
                        $("#createBrandModal").modal('hide');
                        $(self)[0].reset();
                        showSuccessAlert('Success',res.message)
                        getData();
                    }else{
                        showErrorAlert('Error',res.message)
                    }
                }, 'show_input_error');
            });

            $(document).on("submit", "#brandUpdateForm", function(e) {
                e.preventDefault();
                var formData = new FormData($(this)[0]);
                $(".ie-span").text("").hide();
                var url = $(this).attr('action');

                formPost(url, formData, function (res){
                    if(res.status == 200){
                        $("#editBrandModal").modal('hide');
                        showSuccessAlert('Success',res.message)
                        getData();
                    }else{
                        showErrorAlert('Error',res.message)
                    }
                }, 'show_input_error');
            });

        });

        function getData(){
            getPaginatedListData("{{ route('backend.brand.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function editItem(id){
            let url = "{{route('backend.brand.edit', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function (response) {
                if (response.status == 200) {                    
                    $("#edit_brand_data").html(response.view);
                    $("#editBrandModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id){
            let url = "{{route('backend.brand.delete', ':id')}}";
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