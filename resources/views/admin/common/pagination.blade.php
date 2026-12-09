@if ($paginator->hasPages())
    <div class="erp-pagination-wrapper d-flex justify-content-between align-items-center">
        <div class="erp-pagi-item">
            <div class="showing-date-box">
                <p>
                    Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} entries
                </p>
            </div>
        </div>

        <div class="erp-pagi-item">
            <ul class="pagination">
                {{-- Previous Page Link --}}
                <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="javascript:void(0)"
                       data-href="{{ $paginator->previousPageUrl() }}"
                       onclick="getPaginatedData(this)">«</a>
                </li>

                {{-- Pagination Elements --}}
                @php
                    $start = max(1, $paginator->currentPage() - 2);
                    $end   = min($paginator->lastPage(), $paginator->currentPage() + 2);
                @endphp

                {{-- Show first page and "..." if needed --}}
                @if ($start > 1)
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)"
                           data-href="{{ $paginator->url(1) }}"
                           onclick="getPaginatedData(this)">1</a>
                    </li>
                    @if ($start > 2)
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    @endif
                @endif

                {{-- Main page loop --}}
                @for ($i = $start; $i <= $end; $i++)
                    <li class="page-item {{ $i == $paginator->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="javascript:void(0)"
                           data-href="{{ $paginator->url($i) }}"
                           onclick="getPaginatedData(this)">{{ $i }}</a>
                    </li>
                @endfor

                {{-- Show last page and "..." if needed --}}
                @if ($end < $paginator->lastPage())
                    @if ($end < $paginator->lastPage() - 1)
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    @endif
                    <li class="page-item">
                        <a class="page-link" href="javascript:void(0)"
                           data-href="{{ $paginator->url($paginator->lastPage()) }}"
                           onclick="getPaginatedData(this)">{{ $paginator->lastPage() }}</a>
                    </li>
                @endif

                {{-- Next Page Link --}}
                <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                    <a class="page-link" href="javascript:void(0)"
                       data-href="{{ $paginator->nextPageUrl() }}"
                       onclick="getPaginatedData(this)">»</a>
                </li>
            </ul>
        </div>
    </div>
@endif
