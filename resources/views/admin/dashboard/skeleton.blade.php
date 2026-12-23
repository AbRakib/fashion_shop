<div class="dashboard-skeleton" role="status" aria-label="Loading dashboard">
    <span class="visually-hidden">Loading dashboard…</span>
    <div aria-hidden="true">
        <div class="fashion-stats">
            @for ($i = 0; $i < 4; $i++)
                <div class="fashion-card dashboard-skeleton-stat"><div class="skeleton-block skeleton-icon"></div><div class="skeleton-stat-copy"><div class="skeleton-block skeleton-label"></div><div class="skeleton-block skeleton-value"></div></div></div>
            @endfor
        </div>
        <div class="fashion-main-grid">
            <div class="fashion-card"><div class="skeleton-block skeleton-title"></div><div class="skeleton-block skeleton-value"></div><div class="skeleton-block skeleton-chart"></div></div>
            <div class="fashion-card"><div class="skeleton-block skeleton-title"></div>
                @for ($i = 0; $i < 4; $i++)
                    <div class="skeleton-product"><div class="skeleton-block skeleton-image"></div><div class="skeleton-product-copy"><div class="skeleton-block skeleton-label"></div><div class="skeleton-block skeleton-label skeleton-short"></div></div></div>
                @endfor
            </div>
        </div>
        <div class="fashion-bottom-grid">
            <div class="fashion-card"><div class="skeleton-block skeleton-title"></div><div class="skeleton-category"><div class="skeleton-block skeleton-donut"></div><div class="skeleton-product-copy">@for ($i = 0; $i < 6; $i++)<div class="skeleton-block skeleton-label"></div>@endfor</div></div></div>
            <div class="fashion-card"><div class="skeleton-block skeleton-title"></div>
                @for ($i = 0; $i < 6; $i++)
                    <div class="skeleton-table-row">@for ($column = 0; $column < 5; $column++)<div class="skeleton-block skeleton-label"></div>@endfor</div>
                @endfor
            </div>
        </div>
    </div>
</div>
