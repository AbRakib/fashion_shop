<div class="table-responsive">
    <table class="variation-table">
        <thead><tr><th>SL</th><th>Name</th><th>Products</th><th>Created At</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $categories->firstItem() + $loop->index }}</td>
                    <td><div class="variation-name">@if ($category->image)<img src="{{ $category->show_image }}" alt="" class="variation-name-icon" style="object-fit:cover">@else<span class="variation-name-icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>@endif{{ $category->name }}</div></td>
                    <td>{{ $category->products->count() }}</td>
                    <td>{{ $category->created_at ? \Carbon\Carbon::parse($category->created_at)->format('d M, Y') : '—' }}</td>
                    <td><span class="variation-status {{ $category->status == $category::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $category->status == $category::STATUS_ACTIVE ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end">
                        <button type="button" class="variation-action" onclick="editItem({{ $category->id }})" aria-label="Edit {{ $category->name }}" title="Edit"><i class="fa-regular fa-pen-to-square"></i></button>
                        <button type="button" class="variation-action delete" onclick="deleteItem({{ $category->id }})" aria-label="Delete {{ $category->name }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No categories found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="variation-footer">
    <span>Showing {{ $categories->firstItem() ?? 0 }} – {{ $categories->lastItem() ?? 0 }} of <strong>{{ $categories->total() }}</strong> categories</span>
    @if ($categories->hasPages())
        <nav class="variation-pages" aria-label="Category pages">
            <button type="button" aria-label="Previous page" {{ $categories->onFirstPage() ? 'disabled' : '' }} data-href="{{ $categories->previousPageUrl() }}" onclick="getPaginatedData(this)">‹</button>
            @for ($page = max(1, $categories->currentPage() - 2); $page <= min($categories->lastPage(), $categories->currentPage() + 2); $page++)
                <button type="button" class="{{ $page == $categories->currentPage() ? 'active' : '' }}" data-href="{{ $categories->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $categories->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            <button type="button" aria-label="Next page" {{ $categories->hasMorePages() ? '' : 'disabled' }} data-href="{{ $categories->nextPageUrl() }}" onclick="getPaginatedData(this)">›</button>
        </nav>
    @endif
</div>
