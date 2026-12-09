<div class="table-responsive">
    <table class="customer-table">
        <thead><tr><th>ID</th><th>Customer</th><th>Phone Number</th><th>Email</th><th>Address</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>#{{ $customer->id }}</td>
                    <td><div class="customer-person">
                        @if ($customer->image)
                            <img src="{{ $customer->show_image }}" alt="">
                        @else
                            <span class="customer-avatar">{{ mb_strtoupper(mb_substr(trim($customer->name), 0, 1)) }}</span>
                        @endif
                        <div><strong>{{ $customer->name }}</strong><small>Customer since {{ $customer->created_at ? \Carbon\Carbon::parse($customer->created_at)->format('M d, Y') : '—' }}</small></div>
                    </div></td>
                    <td><i class="fa-solid fa-phone customer-detail-icon"></i>{{ $customer->phone ?: '—' }}</td>
                    <td><i class="fa-regular fa-envelope customer-detail-icon"></i>{{ $customer->email ?: '—' }}</td>
                    <td><i class="fa-solid fa-location-dot customer-detail-icon"></i>{{ $customer->address ?: '—' }}</td>
                    <td><span class="customer-status {{ $customer->status == \App\Models\Sales\Customer::STATUS_ACTIVE ? '' : 'inactive' }}">{{ \App\Models\Sales\Customer::STATUSES[$customer->status] ?? 'Unknown' }}</span></td>
                    <td><div class="customer-actions">
                        <button type="button" class="customer-action" onclick="editItem({{ $customer->id }})" aria-label="Edit {{ $customer->name }}" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <button type="button" class="customer-action delete" onclick="deleteItem({{ $customer->id }})" aria-label="Delete {{ $customer->name }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7" class="customer-empty">No customers found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="customer-footer">
    <div>Showing {{ $customers->firstItem() ?? 0 }} to {{ $customers->lastItem() ?? 0 }} of <strong>{{ $customers->total() }}</strong> customers</div>
    @if ($customers->hasPages())
        <nav class="customer-pages" aria-label="Customer pages">
            <button type="button" data-href="{{ $customers->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $customers->onFirstPage() ? 'disabled' : '' }} aria-label="Previous page">‹</button>
            @php $start = max(1, $customers->currentPage() - 2); $end = min($customers->lastPage(), $customers->currentPage() + 2); @endphp
            @if ($start > 1)<button type="button" data-href="{{ $customers->url(1) }}" onclick="getPaginatedData(this)">1</button>@if ($start > 2)<span>…</span>@endif @endif
            @for ($page = $start; $page <= $end; $page++)
                <button type="button" class="{{ $page == $customers->currentPage() ? 'active' : '' }}" data-href="{{ $customers->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $customers->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            @if ($end < $customers->lastPage()) @if ($end < $customers->lastPage() - 1)<span>…</span>@endif <button type="button" data-href="{{ $customers->url($customers->lastPage()) }}" onclick="getPaginatedData(this)">{{ $customers->lastPage() }}</button>@endif
            <button type="button" data-href="{{ $customers->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $customers->hasMorePages() ? '' : 'disabled' }} aria-label="Next page">›</button>
        </nav>
    @endif
</div>
