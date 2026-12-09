<div class="table-responsive">
    <table class="variation-table">
        <thead><tr><th>SL</th><th>Name</th><th>Category</th><th>Created At</th><th>Created By</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
            @forelse ($subcategories as $subcategory)
                <tr>
                    <td>{{ $subcategories->firstItem() + $loop->index }}</td>
                    <td><div class="variation-name">@if ($subcategory->image)<img src="{{ $subcategory->show_image }}" alt="" class="variation-name-icon" style="object-fit:cover">@else<span class="variation-name-icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>@endif{{ $subcategory->name }}</div></td>
                    <td>{{ $subcategory->category->name ?? '—' }}</td>
                    <td>{{ $subcategory->created_at ? \Carbon\Carbon::parse($subcategory->created_at)->format('d M, Y') : '—' }}</td>
                    <td>{{ $subcategory->cratedBy->name ?? '—' }}</td>
                    <td><span class="variation-status {{ $subcategory->status == $subcategory::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $subcategory->status == $subcategory::STATUS_ACTIVE ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <button type="button" class="variation-action" onclick="editItem({{ $subcategory->id }})" aria-label="Edit {{ $subcategory->name }}" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                        <button type="button" class="variation-action delete" onclick="deleteItem({{ $subcategory->id }})" aria-label="Delete {{ $subcategory->name }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No subcategories found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="variation-footer">
    <span>Showing {{ $subcategories->firstItem() ?? 0 }} – {{ $subcategories->lastItem() ?? 0 }} of <strong>{{ $subcategories->total() }}</strong> subcategories</span>
    @if ($subcategories->hasPages())
        <nav class="variation-pages" aria-label="Subcategory pages">
            <button type="button" aria-label="Previous page" {{ $subcategories->onFirstPage() ? 'disabled' : '' }} data-href="{{ $subcategories->previousPageUrl() }}" onclick="getPaginatedData(this)">‹</button>
            @for ($page = max(1, $subcategories->currentPage() - 2); $page <= min($subcategories->lastPage(), $subcategories->currentPage() + 2); $page++)
                <button type="button" class="{{ $page == $subcategories->currentPage() ? 'active' : '' }}" data-href="{{ $subcategories->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $subcategories->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            <button type="button" aria-label="Next page" {{ $subcategories->hasMorePages() ? '' : 'disabled' }} data-href="{{ $subcategories->nextPageUrl() }}" onclick="getPaginatedData(this)">›</button>
        </nav>
    @endif
</div>
