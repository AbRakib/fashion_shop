<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fs-2 fw-bold text-center mb-4">Categories</h2>

        <div class="row g-3 g-md-4">
            @foreach ($categories as $category)
                <div class="col-4 col-md-3 col-lg-2">
                    <a href="javascript:void(0)" class="text-decoration-none">
                        <div class="bg-white rounded shadow-sm p-3 d-flex align-items-center gap-2 h-100">

                            <img src="{{ $category->show_image }}" alt="{{ $category->name }}" class="rounded-circle"
                                style="width:48px; height:48px; object-fit:cover;">

                            <div>
                                <div class="fw-semibold mb-1 text-dark">
                                    {{ $category->name }}
                                </div>
                                <small class="text-success fw-semibold">
                                    {{ $category->products->count() }} Products
                                </small>
                            </div>

                        </div>
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</section>
