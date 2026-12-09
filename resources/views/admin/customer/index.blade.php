@extends('admin.layout')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">

                <div class="col-md-4">
                    <div class=" mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search..." id="keyword_filtered"
                                name="search" />
                            <button type="button" class="btn btn-primary">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 text-end">
                    <button type="button" class="btn btn-primary waves-effect waves-light mb-3" data-bs-toggle="modal"
                        data-bs-target="#createCustomerModal">
                        <i class="fa-solid fa-plus"></i> Add Customer
                    </button>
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
    @include('admin.customer.add')
    @include('admin.customer.edit')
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

            $("#customerStoreForm").on('submit', function(e) {
                var self = this;
                e.preventDefault();
                var formData = new FormData($(self)[0]);
                var url = $(self).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        $("#createCustomerModal").modal('hide');
                        $(self)[0].reset();
                        showSuccessAlert('Success', res.message)
                        getData();
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });

            $(document).on("submit", "#customerUpdateForm", function(e) {
                e.preventDefault();
                var formData = new FormData($(this)[0]);
                var url = $(this).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        $("#editCustomerModal").modal('hide');
                        showSuccessAlert('Success', res.message)
                        getData();
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });

        });

        function getData() {
            getPaginatedListData("{{ route('backend.customer.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function editItem(id) {
            let url = "{{ route('backend.customer.edit', ':id') }}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    $("#edit_customer_data").html(response.view);
                    $("#editCustomerModal").modal('show');
                } else {
                    toastr.error(response.message);
                }
            }, 'default');
        }

        function deleteItem(id) {
            let url = "{{ route('backend.customer.delete', ':id') }}";
            url = url.replace(':id', id);
            deleteAjax(
                url,
                function(response) {
                    if (response.status == 200) {
                        toastr.success(response.message);
                        getData();
                    } else {
                        toastr.error(response.message);
                    }
                },
                'default', {}
            );
        }
    </script>
@endsection
