<div class="skeleton-list" role="status" aria-label="{{ $label ?? 'Loading' }}">
    <span class="visually-hidden">{{ $label ?? 'Loading' }}</span>
    @for ($i = 0; $i < ($count ?? 2); $i++)
        <div class="skeleton-row" aria-hidden="true"><span class="skeleton skeleton-thumb"></span><span class="skeleton-row-text"><span class="skeleton skeleton-line"></span><span class="skeleton skeleton-line skeleton-line-short"></span><span class="skeleton skeleton-line skeleton-line-medium"></span></span></div>
    @endfor
</div>
