@extends('admin.layout')
@section('css_plugins')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endsection
@section('css')
<style>
    #cashInModal .cash-in-field { position:relative; margin-bottom:20px; }
    #cashInModal .cash-in-field:last-child { margin-bottom:0; }
    #cashInModal .cash-in-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
    #cashInModal .cash-in-field label i { margin-right:5px; color:#8998aa; }
    #cashInModal .cash-in-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
    #cashInModal .cash-in-field .form-control::placeholder { color:#8998aa; opacity:1; }
    #cashInModal .cash-in-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
    #cashInModal .cash-in-field textarea.form-control { min-height:88px; resize:vertical; }
    #cashInModal .cash-in-field select { appearance:none; cursor:pointer; padding-right:42px; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%238441df' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 14px center; }
    #cashInModal .select2-container { width:100% !important; font-size:13px; }
    #cashInModal .select2-container--default .select2-selection--single { height:44px; border:1px solid #c7d1dd; border-radius:8px; }
    #cashInModal .select2-container--default .select2-selection--single .select2-selection__rendered { padding:0 36px 0 12px; color:#263449; line-height:42px; }
    #cashInModal .select2-container--default .select2-selection--single .select2-selection__arrow { height:42px; right:12px; }
    #cashInModal .select2-container--default .select2-selection--single .select2-selection__arrow b { border-color:#8441df transparent transparent; }
    #cashInModal .select2-container--open .select2-selection--single, #cashInModal .select2-container--focus .select2-selection--single { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
    #cashInModal .select2-dropdown { border:1px solid #c7d1dd; border-radius:8px; overflow:hidden; box-shadow:0 6px 18px rgba(38,52,73,.12); }
    #cashInModal .select2-search--dropdown { padding:6px; }
    #cashInModal .select2-search__field { padding:5px 8px; font:inherit; border:1px solid #c7d1dd; border-radius:4px; }
    #cashInModal .select2-results__option { padding:6px 12px; color:#263449; line-height:1.5; }
    #cashInModal .select2-results__option--highlighted[aria-selected] { background:#f1e7ff; color:#263449; }
    #cashInModal .select2-results__option[aria-selected=true] { background:#f7f2ff; }
</style>
@endsection
@section('content')
<div class="fashion-dashboard cash-in-page">
    <section class="fashion-card cash-in-card">
        <div class="cash-in-card-heading">
            <div><h2>Cash In Transactions</h2><p>View and filter your incoming transactions.</p></div>
            <button class="cash-in-primary" type="button" data-bs-toggle="modal" data-bs-target="#cashInModal">
                <i class="fa fa-plus" aria-hidden="true"></i> Add Cash In
            </button>
        </div>
        <form id="cashInFilterForm" method="GET" action="{{ route('backend.accounting.cash_in.index') }}" class="cash-in-filters">
            <div class="cash-in-search">
                <label for="cash_in_trnx_id">Transaction ID</label>
                <input type="text" id="cash_in_trnx_id" class="form-control" name="trnx_id" value="{{ request('trnx_id') }}" placeholder="Search transaction ID">
            </div>
            <div><label for="cash_in_date_from">From date</label><input type="date" id="cash_in_date_from" class="form-control" name="date_from" value="{{ request('date_from') }}"></div>
            <div><label for="cash_in_date_to">To date</label><input type="date" id="cash_in_date_to" class="form-control" name="date_to" value="{{ request('date_to') }}"></div>
            <button class="cash-in-filter-button" type="submit"><i class="fa fa-filter" aria-hidden="true"></i> Filter</button>
        </form>
        <div id="cash-in-ajax-data-load">
            @include('admin.accounting.cash-in._index_filtered')
        </div>
    </section>
</div>

@include('admin.accounting.cash-in._cash_in_modal')
@endsection

@section('js_plugins')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection

@section('js')
<script>
    const cashInFilterData = {
        trnx_id: @json(request('trnx_id', '')),
        date_from: @json(request('date_from', '')),
        date_to: @json(request('date_to', '')),
        page: 1
    };

    $(document).ready(function () {
        $('#cashInCashAccount, #cashInSourceAccount').select2({
            dropdownParent: $('#cashInModal'),
            minimumResultsForSearch: 0,
            width: '100%'
        }).on('invalid', function (e) {
            e.preventDefault();
            $(this).select2('open');
        });
        getCashInData();

        $('#cash_in_trnx_id').on('input', function () {
            cashInFilterData.trnx_id = $(this).val();
        });

        $('#cash_in_date_from').on('change', function () {
            cashInFilterData.date_from = $(this).val();
        });

        $('#cash_in_date_to').on('change', function () {
            cashInFilterData.date_to = $(this).val();
        });
    });

    $(document).on('submit', '#cashInFilterForm', function (e) {
        e.preventDefault();
        cashInFilterData.page = 1;
        getCashInData();
    });

    $(document).on('click', '#cash-in-ajax-data-load .pagination a', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (!href) return;
        const url = new URL(href);
        cashInFilterData.page = url.searchParams.get('page') || 1;
        getCashInData();
    });

    $(document).on('submit', '#cashInStoreForm', function (e) {
        e.preventDefault();
        const self = this;
        const url = $(self).attr('action');
        const formData = new FormData(self);
        $('.ie-span').text('').hide();

        formPost(url, formData, function (res) {
            if (res.status === 200) {
                $('#cashInModal').modal('hide');
                self.reset();
                $(self).find('select').trigger('change');
                showSuccessAlert('Success', res.message);
                cashInFilterData.page = 1;
                getCashInData();
            } else {
                showErrorAlert('Error', res.message);
            }
        }, 'show_input_error');
    });

    function getCashInData() {
        getPaginatedListData("{{ route('backend.accounting.cash_in.filtered') }}", '#cash-in-ajax-data-load', cashInFilterData, false);
    }
</script>
@endsection
