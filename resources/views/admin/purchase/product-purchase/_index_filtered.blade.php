<div class="table-responsive purchase-list-table-wrap">
    <table class="table table-centered align-middle dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Purchase No</th>
                <th>Supplier</th>
                <th>Total Amount</th>
                <th>Due Amount</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @foreach ($purchases as $key=>$purchase)
                <tr>                                                
                    <td>{{ $purchases->firstItem() + $loop->iteration - 1 }}</td>
                    <td>
                        <div>   
                            <p class="mb-0 fw-semibold text-dark lh-12">{{ $purchase->purchase_no }}</p>
                            <small>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M, Y') }}</small>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ $purchase->supplier->show_image }}" alt="" class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                            <div>   
                                <p class="mb-0 fw-semibold text-dark lh-12">{{ $purchase->supplier->name ?? 'N/A'}}</p>
                                <small>{{ $purchase->supplier->phone ?? '' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ currencyInfo()['symbol'] }}{{format_number($purchase->payable_amount)}}</td>
                    <td>{{ currencyInfo()['symbol'] }}{{format_number($purchase->due_amount)}}</td>
                    <td>
                        @if ($purchase->payment_status == $purchase::PAYMENT_STATUS_PAID)
                            <div class="badge bg-success-subtle text-success font-size-12">Paid</div>
                        @else
                            <a href="javascript:void(0);" onclick="makePayment({{$purchase->id}})" class="btn btn-primary btn-sm">Make Payment</a>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="purchase-list-actions">
                            <button type="button" class="btn btn-soft-primary btn-sm purchase-list-inline-btn" onclick="editItem({{ $purchase->id }})">
                                <i class="fa-regular fa-pen-to-square"></i>
                                <span>Edit</span>
                            </button>
                            {{-- <button type="button" class="btn btn-soft-danger btn-sm purchase-list-inline-btn" onclick="deleteItem({{ $purchase->id }})">
                                <i class="fa-regular fa-trash-can"></i>
                                <span>Delete</span>
                            </button> --}}
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $purchases->links('admin.common.pagination') }}
</div>   
