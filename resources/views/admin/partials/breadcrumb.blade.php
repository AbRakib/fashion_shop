@unless (request()->routeIs('backend.dashboard', 'backend.order.index'))
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">{{$pageHeaderTitle}}</h4>
            <div class="page-title-right">
                <div class="page-header bg-card">
                    @if(count($pageBreadcrumbs) > 0)
                        <div>
                            <ol class="breadcrumb mb-0">
                                @foreach($pageBreadcrumbs as $index => $pageBreadcrumb)
                                    <li class="breadcrumb-item {{ ($loop->last)?'active':'' }}">
                                        @if($loop->first)
                                            <a href="{{ $pageBreadcrumb['link'] ?? 'javascript:void(0)' }}">
                                                @if($pageBreadcrumb['icon'] != null)
                                                    @if($pageBreadcrumb['icon_custom'])
                                                        {!! $pageBreadcrumb['icon'] !!}
                                                    @else
                                                        <span class="me-1"><i class="{{ $pageBreadcrumb['icon'] }}"></i></span>
                                                    @endif
                                                @endif
                                                {{ $pageBreadcrumb['text'] }}
                                            </a>
                                        @else
                                            / {{ $pageBreadcrumb['text'] }}
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endunless
