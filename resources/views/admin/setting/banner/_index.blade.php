<div class="table-responsive"><table class="banner-table">
    <thead><tr><th>Image</th><th>Link</th><th>Status</th><th class="text-end">Action</th></tr></thead>
    <tbody>
    @forelse ($banners as $banner)
        <tr>
            <td><img src="{{ $banner->show_image }}" alt="Banner" class="banner-thumb"></td>
            <td>{{ $banner->link ?: '—' }}</td>
            <td><div class="d-flex align-items-center gap-2"><div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" role="switch" aria-label="Toggle banner status" onchange="toggleStatus({{ $banner->id }}, this)" @checked($banner->status == $banner::STATUS_ACTIVE)></div><span class="banner-status {{ $banner->status == $banner::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $banner->status == $banner::STATUS_ACTIVE ? 'Active' : 'Inactive' }}</span></div></td>
            <td class="text-end"><button type="button" class="banner-action" onclick="editItem({{ $banner->id }})" aria-label="Edit banner"><i class="fa-regular fa-pen-to-square"></i></button> <button type="button" class="banner-action delete" onclick="deleteItem({{ $banner->id }})" aria-label="Delete banner"><i class="fa-regular fa-trash-can"></i></button></td>
        </tr>
    @empty
        <tr><td colspan="4" class="banner-empty">No banners found.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="banner-footer"><span>Showing {{ $banners->firstItem() ?? 0 }}–{{ $banners->lastItem() ?? 0 }} of {{ $banners->total() }} banners</span><div class="banner-pages"><button type="button" aria-label="Previous page" data-href="{{ $banners->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $banners->onFirstPage() ? 'disabled' : '' }}>‹</button><span class="align-self-center px-2">{{ $banners->currentPage() }} / {{ $banners->lastPage() }}</span><button type="button" aria-label="Next page" data-href="{{ $banners->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $banners->hasMorePages() ? '' : 'disabled' }}>›</button></div></div>
