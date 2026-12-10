<div class="table-responsive">
    <table class="slider-table">
        <thead><tr><th>Image</th><th>Title</th><th>Subtitle</th><th>Button text</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
            @forelse ($sliders as $slider)
                <tr>
                    <td><img src="{{ $slider->show_image }}" alt="" class="slider-thumb"></td>
                    <td><span class="slider-name">{{ $slider->title ?: 'Untitled slider' }}</span></td>
                    <td class="slider-muted">{{ $slider->subtitle ?: '—' }}</td>
                    <td>{{ $slider->button_text ?: '—' }}</td>
                    <td><div class="d-flex align-items-center gap-2"><div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" role="switch" id="sliderStatus{{ $slider->id }}" aria-label="Toggle status for {{ $slider->title ?: 'slider' }}" onchange="toggleStatus({{ $slider->id }}, this)" @checked($slider->status == $slider::STATUS_ACTIVE)></div><span class="slider-status {{ $slider->status == $slider::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $slider->status == $slider::STATUS_ACTIVE ? 'Active' : 'Inactive' }}</span></div></td>
                    <td class="text-end"><button type="button" class="slider-action" onclick="editItem({{ $slider->id }})" aria-label="Edit {{ $slider->title ?: 'slider' }}"><i class="fa-regular fa-pen-to-square"></i></button> <button type="button" class="slider-action delete" onclick="deleteItem({{ $slider->id }})" aria-label="Delete {{ $slider->title ?: 'slider' }}"><i class="fa-regular fa-trash-can"></i></button></td>
                </tr>
            @empty
                <tr><td colspan="6" class="slider-empty"><i class="fa-regular fa-image"></i>No sliders found. Add a slider or try another search.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="slider-footer"><span>Showing {{ $sliders->firstItem() ?? 0 }}–{{ $sliders->lastItem() ?? 0 }} of {{ $sliders->total() }} sliders</span><div class="slider-pages"><button type="button" aria-label="Previous page" data-href="{{ $sliders->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $sliders->onFirstPage() ? 'disabled' : '' }}>‹</button><span class="align-self-center px-2">{{ $sliders->currentPage() }} / {{ $sliders->lastPage() }}</span><button type="button" aria-label="Next page" data-href="{{ $sliders->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $sliders->hasMorePages() ? '' : 'disabled' }}>›</button></div></div>
