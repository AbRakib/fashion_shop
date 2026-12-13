@once
    <style>
        .storefront-breadcrumb-wrap { background: #fff; border-bottom: 1px solid #f0f1f3; padding: 10px 0; }
        .storefront-breadcrumb-wrap .container { max-width: 1432px; }
        .storefront-breadcrumb { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; color: #8993a1; font-size: 12px; line-height: 1.35; }
        .storefront-breadcrumb a { color: #788596; text-decoration: none; }
        .storefront-breadcrumb a:hover, .storefront-breadcrumb [aria-current="page"] { color: #f45100; }
        .storefront-breadcrumb [aria-current="page"] { min-width: 0; overflow-wrap: anywhere; }
    </style>
@endonce
<section class="storefront-breadcrumb-wrap">
    <div class="container">
        <nav class="storefront-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('frontend.home') }}">Home</a>
            @foreach ($items as $item)
                <span aria-hidden="true">/</span>
                @if (!empty($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page">{{ $item['label'] }}</span>
                @endif
            @endforeach
        </nav>
    </div>
</section>
