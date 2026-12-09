@extends('admin.layout')
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('failed'))
        <div class="alert alert-danger">{{ session('failed') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Cash In</h5>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#cashInModal">
                <i class="fa fa-plus me-1"></i> Add Cash In
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form id="cashInFilterForm" method="GET" action="{{ route('backend.accounting.cash_in.index') }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" id="cash_in_trnx_id" class="form-control" name="trnx_id" value="{{ request('trnx_id') }}" placeholder="Search by transaction id">
                </div>
                <div class="col-md-3">
                    <input type="date" id="cash_in_date_from" class="form-control" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" id="cash_in_date_to" class="form-control" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-primary" type="submit">Filter</button>
                </div>
            </form>

            <div id="cash-in-ajax-data-load">
                @include('admin.accounting.cash-in._index_filtered')
            </div>
        </div>
    </div>
</div>

@include('admin.accounting.cash-in._cash_in_modal')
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
