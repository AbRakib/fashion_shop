@extends('admin.layout')
@section('content')
    <div class="product-page">
        <div class="product-card">
            <div class="product-card-body">
                <div class="product-toolbar">
                    <div class="product-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search products by name..." aria-label="Search products"></div>
                    <a href="{{ route('backend.product.create') }}" class="product-add"><i class="fa-solid fa-plus"></i> Add Product</a>
                </div>
                <div id="ajax-data-load"></div>
            </div>
        </div>
    </div>
    <style>
        .product-page { color:#21134d; font-family:inherit; }
        .product-card { background:#fff; border-radius:15px; box-shadow:0 8px 24px rgba(48,24,89,.07); overflow:hidden; }
        .product-card-body { padding:16px 24px 20px; }
        .product-toolbar { display:flex; gap:14px; margin-bottom:24px; align-items:center; }
        .product-search { display:flex; align-items:center; gap:12px; border:1px solid #e5def1; border-radius:9px; height:44px; padding:0 15px; color:#392664; background:#fff; width:450px; max-width:100%; min-width:180px; }
        .product-search input { border:0; outline:0; background:transparent; color:#34245d; width:100%; }.product-search input::placeholder { color:#81769a; }
        .product-add { margin-left:auto; display:inline-flex; align-items:center; gap:8px; border:0; border-radius:9px; background:#8739e8; color:white; font-weight:600; height:44px; padding:0 20px; white-space:nowrap; }.product-add:hover { color:white; background:#752acb; }
        .product-table { width:100%; min-width:900px; border-collapse:collapse; color:#261b45; }.product-table th { background:#f3edfa; color:#24124e; font-size:13px; font-weight:700; padding:12px 14px; white-space:nowrap; }.product-table th:first-child { border-radius:8px 0 0 8px; }.product-table th:last-child { border-radius:0 8px 8px 0; }.product-table td { padding:10px 14px; border-bottom:1px solid #f0ecf5; font-size:13px; vertical-align:middle; }
        .product-person { display:flex; align-items:center; gap:12px; min-width:220px; }.product-person img { width:42px; height:42px; border-radius:50%; object-fit:cover; }.product-person strong { display:block; color:#211447; }.product-person small,.product-muted { color:#82769d; }.product-value { display:block; color:#211447; font-weight:600; }
        .product-stock, .product-sell-price { color:#8739e8; }
        .product-actions { display:flex; gap:7px; }.product-action { display:grid; place-items:center; width:32px; height:32px; border:1px solid #e6def2; border-radius:7px; color:#38265f; background:white; }.product-action:hover { color:#8739e8; }.product-action.delete { border-color:#fde4e8; background:#fde9ed; color:#ec3151; }.product-empty { text-align:center; padding:32px!important; color:#81769a; }
        .product-footer { display:flex; align-items:center; justify-content:space-between; gap:15px; padding-top:16px; color:#564a70; }.product-footer strong { color:#8739e8; }.product-pages { display:flex; gap:6px; align-items:center; }.product-pages button,.product-pages span { min-width:32px; height:32px; border:1px solid #e5def1; background:white; border-radius:7px; color:#302052; }.product-pages button.active { background:#8739e8; border-color:#8739e8; color:white; }.product-pages button:disabled { opacity:.45; }.product-pages span { display:grid; place-items:center; border:0; }
        @media(max-width:767px) { .product-toolbar { flex-wrap:wrap; }.product-search { width:100%; }.product-card-body { padding:15px; }.product-footer { flex-wrap:wrap; } }
    </style>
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
            let searchTimer;
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(getData, 300);
            });
        });

        function getData(){
            getPaginatedListData("{{ route('backend.product.filtered') }}", "#ajax-data-load", filterData, false);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData, false);
        }

        function deleteItem(id){
            let url = "{{route('backend.product.delete', ':id')}}";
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
                        showSuccessAlert('Success', response.message);
                        getData();
                    } else {
                        showErrorAlert('Error', response.message);
                    }
                }
            });
        }
    </script>  
@endsection
