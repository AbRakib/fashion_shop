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
                        <button type="button" class="btn btn-success waves-effect waves-light mb-3"
                            data-bs-toggle="modal" 
                            data-bs-target="#createModal">
                            <i class="fa-solid fa-plus"></i> Add Variation
                        </button>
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
    @include('admin.product.variation.add')
    @include('admin.product.variation.edit')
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
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
            });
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

        function getData(){
            getPaginatedListData("{{ route('backend.variation.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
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
