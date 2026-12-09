@extends('admin.layout')
@section('css')
    <style>
        .purchase-list-table-wrap {
            overflow-x: auto;
            overflow-y: visible;
        }

        .purchase-list-table-wrap .table {
            margin-bottom: 0;
        }

        .purchase-list-actions {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .purchase-list-inline-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            white-space: nowrap;
        }

        @media (max-width: 991.98px) {
            .purchase-list-actions {
                gap: 0.35rem;
            }

            .purchase-list-inline-btn span {
                display: none;
            }
        }
    </style>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="float-start">
                        <div class=" mb-3">
                            <div class="input-group">
                                <input type="text" id="keyword_filtered" class="form-control text-start" placeholder="Search..." name="search" />
                                <button type="button" class="btn btn-primary" onclick="getData()"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="float-end">
                        <a href="{{ route('backend.purchase.create') }}" class="btn btn-primary waves-effect waves-light mb-3">
                            <i class="fa-solid fa-plus"></i> Add Purchase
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
    @include('admin.purchase.product-purchase.payment._payment_modal')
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

        function getData(){
            getPaginatedListData("{{ route('backend.purchase.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function editItem(id) {
            let checkUrl = "{{ route('backend.purchase.get-edit-data', ':id') }}";
            let editUrl = "{{ route('backend.purchase.edit', ':id') }}";

            checkUrl = checkUrl.replace(':id', id);
            editUrl = editUrl.replace(':id', id);

            ajaxGet(checkUrl, {}, function(response) {
                if (response.status == 200) {
                    window.location.href = editUrl;
                    return;
                }

                showWarningAlert('Warning', response.message || "Order already created with this purchase product. You can't edit this purchase.");
            }, 'default');
        }

        function makePayment(id) {
            console.log(id);
            let url = "{{route('backend.purchase.payment.get-payment-data', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {                    
                    $("#purchase_payment_modal_body").html(response.view);
                    $("#createModal").modal('show');
                } else {
                    toastr.error(response.message);
                }
            }, 'default');
        }

        $(document).on("submit", "#purchasePaymentStoreForm", function(e) {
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

        function deleteItem(id){
            let url = "{{route('backend.purchase.delete', ':id')}}";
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
@endsection
