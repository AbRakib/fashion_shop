<div class="variation-panel">
    <div class="variation-toolbar">
        <h4>Variation List</h4>
        <div class="variation-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" class="form-control" placeholder="Search variation by name..." value="{{ request('keyword_filtered') }}" aria-label="Search variations"></div>
        <button type="button" class="btn variation-add" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus me-2"></i> Add Variation</button>
    </div>
    <div class="variation-table-wrap">
        <table class="variation-table">
            <thead><tr><th>SL</th><th>Name</th><th>Values</th><th>Created At</th><th>Status</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                @forelse ($variations as $variation)
                    <tr>
                        <td>{{ $variations->firstItem() + $loop->index }}</td>
                        <td><div class="variation-name"><span class="variation-name-icon"><i class="fa-solid fa-tag"></i></span>{{ $variation->name }}</div></td>
                        <td>@forelse ($variation->values as $value)<span class="variation-chip">{{ $value->name }}</span>@empty <span class="text-muted">—</span> @endforelse</td>
                        <td>{{ $variation->created_at ? \Carbon\Carbon::parse($variation->created_at)->format('d M, Y') : '—' }}</td>
                        <td><span class="variation-status {{ $variation->status == $variation::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $variation->status == $variation::STATUS_ACTIVE ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            @if ($variation->status == $variation::STATUS_ACTIVE)
                                <button type="button" class="variation-action" onclick="editItem({{ $variation->id }})" aria-label="Edit {{ $variation->name }}" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                                <button type="button" class="variation-action delete" onclick="deleteItem({{ $variation->id }})" aria-label="Delete {{ $variation->name }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                            @else <span class="text-muted">—</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No variations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="variation-footer">
        <span>Showing {{ $variations->firstItem() ?? 0 }} – {{ $variations->lastItem() ?? 0 }} of {{ $variations->total() }} variations</span>
        <div class="variation-pages">
            <select id="variation-per-page" aria-label="Variations per page">@foreach ([5, 10, 25, 50] as $size)<option value="{{ $size }}" {{ $variations->perPage() == $size ? 'selected' : '' }}>{{ $size }} per page</option>@endforeach</select>
            <button type="button" aria-label="Previous page" {{ $variations->onFirstPage() ? 'disabled' : '' }} data-href="{{ $variations->previousPageUrl() }}" onclick="getPaginatedData(this)"><i class="fa-solid fa-chevron-left"></i></button>
            @foreach (range(max(1, $variations->currentPage() - 2), min($variations->lastPage(), $variations->currentPage() + 2)) as $page)
                <button type="button" class="{{ $page == $variations->currentPage() ? 'active' : '' }}" data-href="{{ $variations->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $variations->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endforeach
            <button type="button" aria-label="Next page" {{ $variations->hasMorePages() ? '' : 'disabled' }} data-href="{{ $variations->nextPageUrl() }}" onclick="getPaginatedData(this)"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
</div>
