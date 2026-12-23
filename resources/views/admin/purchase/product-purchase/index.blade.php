@extends('admin.layout')
@section('css')
    <style>
    #createModal .cash-in-field { position:relative; margin-bottom:20px; }
    #createModal .cash-in-field:last-child { margin-bottom:0; }
    #createModal .cash-in-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
    #createModal .cash-in-field label i { margin-right:5px; color:#8998aa; }
    #createModal .cash-in-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
    #createModal .cash-in-field .form-control::placeholder { color:#8998aa; opacity:1; }
    #createModal .cash-in-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
    #createModal .cash-in-field textarea.form-control { min-height:88px; resize:vertical; }
    #createModal .cash-in-field select { appearance:none; cursor:pointer; padding-right:42px; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%238441df' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 14px center; }
        .purchase-payment-due { margin:0 0 24px; color:#263449; font-size:16px; font-weight:600; }
        .purchase-payment-due span { color:#8441df; }
        .purchase-list-card{background:#fff;border-radius:15px;box-shadow:0 8px 24px rgba(48,24,89,.07);color:#21134d}
        .purchase-list-body{padding:16px 24px 20px}.purchase-list-toolbar{display:flex;align-items:center;gap:14px;margin-bottom:24px}
        .purchase-list-search{display:flex;align-items:center;gap:12px;flex:0 1 320px;min-width:0;height:44px;padding:0 15px;border:1px solid #e5def1;border-radius:9px;color:#392664}
        .purchase-list-search input{border:0;outline:0;background:transparent;color:#34245d;width:100%}.purchase-list-search input::placeholder{color:#81769a}
        .purchase-list-add{margin-left:auto;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:9px;background:#8739e8;color:#fff;font-weight:600;white-space:nowrap}.purchase-list-add:hover{background:#752acb;color:#fff}
        .purchase-list-table-wrap{overflow:visible}.purchase-list-table{width:100%;min-width:800px;margin:0;border-collapse:collapse;color:#261b45}
        .purchase-list-table thead th{background:#f3edfa;color:#24124e;font-size:13px;border:0;padding:12px 14px;white-space:nowrap}.purchase-list-table thead th:first-child{border-radius:8px 0 0 8px}.purchase-list-table thead th:last-child{border-radius:0 8px 8px 0}
        .purchase-list-table tbody td{background:#fff;border:0;border-bottom:1px solid #f0ecf5;padding:10px 14px;font-size:13px;vertical-align:middle}.purchase-list-name{font-weight:600;color:#211447}.purchase-list-meta{display:block;color:#82769d;font-size:12px}.purchase-list-number{color:#7830d4;font-weight:600}
        .purchase-list-paid{display:inline-flex;padding:.32rem .72rem;border-radius:999px;background:#edf6d8;color:#6d9f15;font-size:11px;font-weight:700}.purchase-list-payment{border:0;background:transparent;color:#2f7ce0;font-size:11px;font-weight:700;text-decoration:underline;cursor:pointer}
        .purchase-list-action{width:34px;height:34px;border:1px solid #e6def2;border-radius:7px;background:#fff;color:#38265f}.purchase-list-action:hover{background:#f5effc}.purchase-list-action::after{display:none}
        .purchase-action-menu{min-width:150px;padding:6px;border:1px solid #eee8f5;border-radius:10px;box-shadow:0 8px 24px rgba(38,20,65,.14);z-index:1050}
        .purchase-action-menu .dropdown-item{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:6px;color:#38265f;font-size:13px;font-weight:600}
        .purchase-action-menu .dropdown-item i{color:#8739e8}
        .purchase-action-menu .dropdown-item:hover,.purchase-action-menu .dropdown-item:focus{background:#f5effc;color:#7135c3}
        .purchase-list-action[aria-expanded="true"]{background:#f5effc;color:#8739e8;border-color:#d9c6ef}
        .purchase-list-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding-top:16px;color:#564a70}.purchase-list-footer strong{color:#8739e8}.purchase-list-pages{display:flex;gap:6px;align-items:center}.purchase-list-pages button,.purchase-list-pages span{min-width:32px;height:32px;border:1px solid #e5def1;background:#fff;border-radius:7px;color:#302052}.purchase-list-pages button.active{background:#8739e8;border-color:#8739e8;color:#fff}.purchase-list-pages button:disabled{opacity:.45}.purchase-list-pages span{display:grid;place-items:center;border:0}.purchase-list-empty{text-align:center;padding:32px!important;color:#81769a}
        .purchase-skeleton{display:block;height:12px;border-radius:6px;background:#eee8f5;animation:purchase-skeleton-pulse 1.2s ease-in-out infinite alternate}
        .purchase-skeleton-avatar{width:32px;height:32px;flex:none;border-radius:50%}.purchase-skeleton-line{height:10px;margin-top:7px}
        @keyframes purchase-skeleton-pulse{to{opacity:.45}}
        @media(prefers-reduced-motion:reduce){.purchase-skeleton{animation:none}}
        @media(max-width:767px){.purchase-list-table-wrap{overflow-x:auto;padding-bottom:60px;margin-bottom:-60px}.purchase-list-toolbar{flex-wrap:wrap}.purchase-list-search{flex-basis:100%}.purchase-list-body{padding:15px}.purchase-list-footer{flex-wrap:wrap}}
    </style>
@endsection

@section('content')
    <div class="purchase-list-card">
        <div class="purchase-list-body">
            <div class="purchase-list-toolbar">
                <div class="purchase-list-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search purchases..." aria-label="Search purchases"></div>
                <a href="{{ route('backend.purchase.create') }}" class="purchase-list-add"><i class="fa-solid fa-plus"></i> Add Purchase</a>
            </div>
            <div id="ajax-data-load" aria-live="polite" aria-busy="true">@include('admin.purchase.product-purchase._skeleton')</div>
            <template id="purchase-skeleton-template">@include('admin.purchase.product-purchase._skeleton')</template>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.purchase.product-purchase.payment._payment_modal')
    <div class="modal fade" id="purchaseDetailsModal" tabindex="-1" aria-labelledby="purchaseDetailsTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content cash-in-modal">
            <div class="modal-header"><h5 class="modal-title" id="purchaseDetailsTitle">Purchase Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body" id="purchase_details_body"></div>
        </div></div>
    </div>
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

        var purchaseRequest;
        var purchaseLastContent = '';

        function loadPurchases(url) {
            if (purchaseRequest) purchaseRequest.abort();
            var container = $('#ajax-data-load');
            container.attr('aria-busy', 'true').html($('#purchase-skeleton-template').html());
            purchaseRequest = $.ajax({
                type: 'POST',
                url: url,
                data: $.extend({}, filterData, { _token: $('meta[name=csrf-token]').attr('content') }),
                success: function(response) {
                    if (response.status == 200) {
                        purchaseLastContent = response.view;
                        container.html(response.view);
                        window.scrollTo(0, 0);
                    } else {
                        container.html(purchaseLastContent || '<p class="purchase-list-empty">Unable to load purchases.</p>');
                        showErrorAlert('Error!', response.message || response.msg || 'Unable to load purchases.');
                    }
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    container.html(purchaseLastContent || '<p class="purchase-list-empty">Unable to load purchases.</p>');
                    showErrorAlert('Error!', 'Unable to load purchases. Please try again.');
                },
                complete: function() { container.attr('aria-busy', 'false'); purchaseRequest = null; }
            });
        }

        function getData(){
            loadPurchases("{{ route('backend.purchase.filtered') }}");
        }

        function getPaginatedData(button) {
            loadPurchases($(button).attr('data-href'));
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

        function viewPurchase(id) {
            let url = "{{ route('backend.purchase.details', ':id') }}".replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    $('#purchase_details_body').html(response.view);
                    $('#purchaseDetailsModal').modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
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
