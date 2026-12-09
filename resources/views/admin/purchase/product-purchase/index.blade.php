@extends('admin.layout')
@section('css')
    <style>
        .purchase-list-card{background:#fff;border-radius:15px;box-shadow:0 8px 24px rgba(48,24,89,.07);overflow:hidden;color:#21134d}
        .purchase-list-body{padding:16px 24px 20px}.purchase-list-toolbar{display:flex;align-items:center;gap:14px;margin-bottom:24px}
        .purchase-list-search{display:flex;align-items:center;gap:12px;flex:0 1 320px;min-width:0;height:44px;padding:0 15px;border:1px solid #e5def1;border-radius:9px;color:#392664}
        .purchase-list-search input{border:0;outline:0;background:transparent;color:#34245d;width:100%}.purchase-list-search input::placeholder{color:#81769a}
        .purchase-list-add{margin-left:auto;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:9px;background:#8739e8;color:#fff;font-weight:600;white-space:nowrap}.purchase-list-add:hover{background:#752acb;color:#fff}
        .purchase-list-table-wrap{overflow-x:auto}.purchase-list-table{width:100%;min-width:800px;margin:0;border-collapse:collapse;color:#261b45}
        .purchase-list-table thead th{background:#f3edfa;color:#24124e;font-size:13px;border:0;padding:12px 14px;white-space:nowrap}.purchase-list-table thead th:first-child{border-radius:8px 0 0 8px}.purchase-list-table thead th:last-child{border-radius:0 8px 8px 0}
        .purchase-list-table tbody td{background:#fff;border:0;border-bottom:1px solid #f0ecf5;padding:10px 14px;font-size:13px;vertical-align:middle}.purchase-list-name{font-weight:600;color:#211447}.purchase-list-meta{display:block;color:#82769d;font-size:12px}.purchase-list-number{color:#7830d4;font-weight:600}
        .purchase-list-paid{display:inline-flex;padding:.32rem .72rem;border-radius:999px;background:#edf6d8;color:#6d9f15;font-size:11px;font-weight:700}.purchase-list-payment{border:0;background:transparent;color:#2f7ce0;font-size:11px;font-weight:700;text-decoration:underline;cursor:pointer}
        .purchase-list-action{width:34px;height:34px;border:1px solid #e6def2;border-radius:7px;background:#fff;color:#38265f}.purchase-list-action:hover{background:#f5effc}.purchase-list-action::after{display:none}
        .purchase-list-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding-top:16px;color:#564a70}.purchase-list-footer strong{color:#8739e8}.purchase-list-pages{display:flex;gap:6px;align-items:center}.purchase-list-pages button,.purchase-list-pages span{min-width:32px;height:32px;border:1px solid #e5def1;background:#fff;border-radius:7px;color:#302052}.purchase-list-pages button.active{background:#8739e8;border-color:#8739e8;color:#fff}.purchase-list-pages button:disabled{opacity:.45}.purchase-list-pages span{display:grid;place-items:center;border:0}.purchase-list-empty{text-align:center;padding:32px!important;color:#81769a}
        @media(max-width:767px){.purchase-list-toolbar{flex-wrap:wrap}.purchase-list-search{flex-basis:100%}.purchase-list-body{padding:15px}.purchase-list-footer{flex-wrap:wrap}}
    </style>
@endsection

@section('content')
    <div class="purchase-list-card">
        <div class="purchase-list-body">
            <div class="purchase-list-toolbar">
                <div class="purchase-list-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search purchases..." aria-label="Search purchases"></div>
                <a href="{{ route('backend.purchase.create') }}" class="purchase-list-add"><i class="fa-solid fa-plus"></i> Add Purchase</a>
            </div>
            <div id="ajax-data-load"></div>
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
                clearTimeout(window.purchaseSearchTimer);
                window.purchaseSearchTimer = setTimeout(getData, 300);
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
                    showErrorAlert('Error', response.message);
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
