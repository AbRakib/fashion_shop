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
            <h5 class="mb-0">Cash Out</h5>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#cashOutModal">
                <i class="fa fa-plus me-1"></i> Add Cash Out
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form id="cashOutFilterForm" method="GET" action="{{ route('backend.accounting.cash_out.index') }}" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" id="cash_out_trnx_id" class="form-control" name="trnx_id" value="{{ request('trnx_id') }}" placeholder="Search by transaction id">
                </div>
                <div class="col-md-3">
                    <input type="date" id="cash_out_date_from" class="form-control" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <input type="date" id="cash_out_date_to" class="form-control" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-primary" type="submit">Filter</button>
                </div>
            </form>

            <div id="cash-out-ajax-data-load">
                @include('admin.accounting.cash-out._index_filtered')
            </div>
        </div>
    </div>
</div>

@include('admin.accounting.cash-out._cash_out_modal')
@endsection

@section('js')
<script>
    const cashOutFilterData = {
        trnx_id: @json(request('trnx_id', '')),
        date_from: @json(request('date_from', '')),
        date_to: @json(request('date_to', '')),
        page: 1
    };

    $(document).ready(function () {
        getCashOutData();

        $('#cash_out_trnx_id').on('input', function () {
            cashOutFilterData.trnx_id = $(this).val();
        });

        $('#cash_out_date_from').on('change', function () {
            cashOutFilterData.date_from = $(this).val();
        });

        $('#cash_out_date_to').on('change', function () {
            cashOutFilterData.date_to = $(this).val();
        });
    });

    $(document).on('submit', '#cashOutFilterForm', function (e) {
        e.preventDefault();
        cashOutFilterData.page = 1;
        getCashOutData();
    });

    $(document).on('click', '#cash-out-ajax-data-load .pagination a', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (!href) return;
        const url = new URL(href);
        cashOutFilterData.page = url.searchParams.get('page') || 1;
        getCashOutData();
    });

    $(document).on('submit', '#cashOutStoreForm', function (e) {
        e.preventDefault();
        const self = this;
        const url = $(self).attr('action');
        const formData = new FormData(self);
        $('.ie-span').text('').hide();

        formPost(url, formData, function (res) {
            if (res.status === 200) {
                $('#cashOutModal').modal('hide');
                self.reset();
                showSuccessAlert('Success', res.message);
                cashOutFilterData.page = 1;
                getCashOutData();
            } else {
                showErrorAlert('Error', res.message);
            }
        }, 'show_input_error');
    });

    function getCashOutData() {
        getPaginatedListData("{{ route('backend.accounting.cash_out.filtered') }}", '#cash-out-ajax-data-load', cashOutFilterData, false);
    }
</script>
@endsection
