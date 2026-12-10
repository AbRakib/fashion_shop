<div class="table-responsive"><table class="store-settings-table">
    <thead><tr><th>SL</th><th>Name</th><th>Value (%)</th><th>Products</th><th>Created At</th><th>Status</th><th class="text-end">Action</th></tr></thead>
    <tbody>
        @forelse ($taxes as $tax)
            <tr>
                <td>{{ $taxes->firstItem() + $loop->index }}</td>
                <td><strong>{{ $tax->name }}</strong></td>
                <td>{{ $tax->value }}</td>
                <td>{{ count($tax->products) }}</td>
                <td>{{ \Carbon\Carbon::parse($tax->created_at)->format('d M, Y') }}</td>
                <td><span class="store-settings-status {{ $tax->status == $tax::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $tax->status == $tax::STATUS_ACTIVE ? 'Active' : 'Inactive' }}</span></td>
                <td class="text-end"><button type="button" class="store-settings-action" onclick="editItem({{ $tax->id }})" aria-label="Edit {{ $tax->name }}"><i class="fa-regular fa-pen-to-square"></i></button> <button type="button" class="store-settings-action delete" onclick="deleteItem({{ $tax->id }})" aria-label="Delete {{ $tax->name }}"><i class="fa-regular fa-trash-can"></i></button></td>
            </tr>
        @empty
            <tr><td colspan="7" class="store-settings-empty">No taxes found.</td></tr>
        @endforelse
    </tbody>
</table></div>
<div class="store-settings-footer"><span>Showing {{ $taxes->firstItem() ?? 0 }}–{{ $taxes->lastItem() ?? 0 }} of {{ $taxes->total() }} taxes</span><div class="store-settings-pages"><button type="button" aria-label="Previous page" data-href="{{ $taxes->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $taxes->onFirstPage() ? 'disabled' : '' }}>‹</button><span>{{ $taxes->currentPage() }} / {{ $taxes->lastPage() }}</span><button type="button" aria-label="Next page" data-href="{{ $taxes->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $taxes->hasMorePages() ? '' : 'disabled' }}>›</button></div></div>
