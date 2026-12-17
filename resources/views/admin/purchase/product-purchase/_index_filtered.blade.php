<div class="purchase-list-table-wrap">
    <table class="table purchase-list-table">
        <thead><tr>
            <th>Sl</th><th>Purchase No</th><th>Supplier</th><th>Total Amount</th><th>Due Amount</th><th>Status</th><th class="text-end">Action</th>
        </tr></thead>
        <tbody>
            @forelse ($purchases as $purchase)
                <tr>
                    <td>{{ $purchases->firstItem() + $loop->index }}</td>
                    <td><span class="purchase-list-number">{{ $purchase->purchase_no }}</span><small class="purchase-list-meta">{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M, Y') }}</small></td>
                    <td><div class="d-flex align-items-center"><img src="{{ $purchase->supplier->show_image }}" alt="" class="avatar-xs rounded-circle me-2 border"><div><span class="purchase-list-name">{{ $purchase->supplier->name ?? 'N/A' }}</span><small class="purchase-list-meta">{{ $purchase->supplier->phone ?? '' }}</small></div></div></td>
                    <td><span class="purchase-list-name">{{ currencyInfo()['symbol'] }}{{ format_number($purchase->payable_amount) }}</span></td>
                    <td><span class="purchase-list-name">{{ currencyInfo()['symbol'] }}{{ format_number($purchase->due_amount) }}</span></td>
                    <td>
                        @if ($purchase->payment_status == $purchase::PAYMENT_STATUS_PAID)
                            <span class="purchase-list-paid">Paid</span>
                        @else
                            <button type="button" onclick="makePayment({{ $purchase->id }})" class="purchase-list-payment">Make Payment</button>
                        @endif
                    </td>
                    <td class="text-end"><div class="dropdown">
                        <button class="purchase-list-action" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Purchase actions"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end purchase-action-menu"><li><button type="button" class="dropdown-item" onclick="viewPurchase({{ $purchase->id }})"><i class="fa-regular fa-eye"></i> View</button></li><li><a class="dropdown-item" href="{{ route('backend.purchase.pdf', $purchase->id) }}"><i class="fa-regular fa-file-pdf"></i> Download PDF</a></li><li><button type="button" class="dropdown-item" onclick="editItem({{ $purchase->id }})"><i class="fa-regular fa-pen-to-square"></i> Edit</button></li></ul>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7" class="purchase-list-empty">No purchases found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="purchase-list-footer">
    <div>Showing {{ $purchases->firstItem() ?? 0 }} to {{ $purchases->lastItem() ?? 0 }} of <strong>{{ $purchases->total() }}</strong> purchases</div>
    @if ($purchases->hasPages())
        <nav class="purchase-list-pages" aria-label="Purchase pages">
            <button type="button" data-href="{{ $purchases->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $purchases->onFirstPage() ? 'disabled' : '' }} aria-label="Previous page">‹</button>
            @php $start = max(1, $purchases->currentPage() - 2); $end = min($purchases->lastPage(), $purchases->currentPage() + 2); @endphp
            @if ($start > 1)<button type="button" data-href="{{ $purchases->url(1) }}" onclick="getPaginatedData(this)">1</button>@if ($start > 2)<span>…</span>@endif @endif
            @for ($page = $start; $page <= $end; $page++)
                <button type="button" class="{{ $page == $purchases->currentPage() ? 'active' : '' }}" data-href="{{ $purchases->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $purchases->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            @if ($end < $purchases->lastPage()) @if ($end < $purchases->lastPage() - 1)<span>…</span>@endif <button type="button" data-href="{{ $purchases->url($purchases->lastPage()) }}" onclick="getPaginatedData(this)">{{ $purchases->lastPage() }}</button>@endif
            <button type="button" data-href="{{ $purchases->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $purchases->hasMorePages() ? '' : 'disabled' }} aria-label="Next page">›</button>
        </nav>
    @endif
</div>
