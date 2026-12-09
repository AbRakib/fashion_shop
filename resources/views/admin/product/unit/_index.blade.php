<div class="table-responsive">
    <table class="variation-table">
        <thead><tr><th>SL</th><th>Name</th><th>Products</th><th>Created At</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
            @forelse ($units as $unit)
                <tr>
                    <td>{{ $units->firstItem() + $loop->index }}</td>
                    <td><div class="variation-name"><span class="variation-name-icon"><i class="fa-solid fa-ruler"></i></span>{{ $unit->name }}</div></td>
                    <td>{{ count($unit->products) }}</td>
                    <td>{{ $unit->created_at ? \Carbon\Carbon::parse($unit->created_at)->format('d M, Y') : '—' }}</td>
                    <td><span class="variation-status {{ $unit->status == $unit::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $unit->status == $unit::STATUS_ACTIVE ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <button type="button" class="variation-action" onclick="editItem({{ $unit->id }})" aria-label="Edit {{ $unit->name }}" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                        <button type="button" class="variation-action delete" onclick="deleteItem({{ $unit->id }})" aria-label="Delete {{ $unit->name }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No units found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="variation-footer">
    <span>Showing {{ $units->firstItem() ?? 0 }} – {{ $units->lastItem() ?? 0 }} of <strong>{{ $units->total() }}</strong> units</span>
    @if ($units->hasPages())
        <nav class="variation-pages" aria-label="Unit pages">
            <button type="button" aria-label="Previous page" {{ $units->onFirstPage() ? 'disabled' : '' }} data-href="{{ $units->previousPageUrl() }}" onclick="getPaginatedData(this)">‹</button>
            @for ($page = max(1, $units->currentPage() - 2); $page <= min($units->lastPage(), $units->currentPage() + 2); $page++)
                <button type="button" class="{{ $page == $units->currentPage() ? 'active' : '' }}" data-href="{{ $units->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $units->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            <button type="button" aria-label="Next page" {{ $units->hasMorePages() ? '' : 'disabled' }} data-href="{{ $units->nextPageUrl() }}" onclick="getPaginatedData(this)">›</button>
        </nav>
    @endif
</div>
