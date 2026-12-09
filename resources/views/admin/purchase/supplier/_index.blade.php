<div class="supplier-list-table-wrap">
    <table class="table supplier-list-table">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Total Purchase</th>
                <th>Balance</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @forelse ($suppliers as $supplier)
                <tr>                                                
                    <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ $supplier->show_image }}" alt="" class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                            <div>   
                                <p class="mb-0 supplier-list-name">{{ $supplier->name }}</p>
                                <small class="supplier-list-meta">{{ $supplier->company_name }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="mb-0 supplier-list-name">{{ $supplier->phone ?? 'N/A' }}</p>
                        <small class="supplier-list-meta">{{ $supplier->email ?? '' }}</small>
                    </td>
                    <td>0</td>
                    <td>{{$supplier->current_balance}}</td>
                    <td>
                        @if ($supplier->status == $supplier::STATUS_ACTIVE)
                            <div class="supplier-list-status">Active</div>
                        @else
                            <div class="supplier-list-status inactive">Inactive</div>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="supplier-list-actions">
                            <button type="button" class="supplier-list-action supplier-list-edit" onclick="editItem({{ $supplier->id }})" aria-label="Edit supplier"><i class="fa-regular fa-pen-to-square"></i></button>
                            <button type="button" class="supplier-list-action supplier-list-delete" onclick="deleteItem({{ $supplier->id }})" aria-label="Delete supplier"><i class="fa-regular fa-trash-can"></i></button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="supplier-list-empty">No suppliers found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>   
<div class="supplier-list-footer">
    <div>Showing {{ $suppliers->firstItem() ?? 0 }} to {{ $suppliers->lastItem() ?? 0 }} of <strong>{{ $suppliers->total() }}</strong> suppliers</div>
    @if ($suppliers->hasPages())
        <nav class="supplier-list-pages" aria-label="Supplier pages">
            <button type="button" data-href="{{ $suppliers->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $suppliers->onFirstPage() ? 'disabled' : '' }} aria-label="Previous page">‹</button>
            @php $start = max(1, $suppliers->currentPage() - 2); $end = min($suppliers->lastPage(), $suppliers->currentPage() + 2); @endphp
            @if ($start > 1)<button type="button" data-href="{{ $suppliers->url(1) }}" onclick="getPaginatedData(this)">1</button>@if ($start > 2)<span>…</span>@endif @endif
            @for ($page = $start; $page <= $end; $page++)
                <button type="button" class="{{ $page == $suppliers->currentPage() ? 'active' : '' }}" data-href="{{ $suppliers->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $suppliers->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            @if ($end < $suppliers->lastPage()) @if ($end < $suppliers->lastPage() - 1)<span>…</span>@endif <button type="button" data-href="{{ $suppliers->url($suppliers->lastPage()) }}" onclick="getPaginatedData(this)">{{ $suppliers->lastPage() }}</button>@endif
            <button type="button" data-href="{{ $suppliers->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $suppliers->hasMorePages() ? '' : 'disabled' }} aria-label="Next page">›</button>
        </nav>
    @endif
</div>
