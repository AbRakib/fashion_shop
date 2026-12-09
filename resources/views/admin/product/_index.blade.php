<div class="">
    <table class="table table-centered table-hover dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Name</th>
                <th>Cost/Sell Price</th>
                <th>Stock</th>
                <th>Publish</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @foreach ($products as $key => $product)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td class="w-50">
                        <div class="row d-flex align-items-center">
                            <div class="col-1">
                                @if (count($product->productImages) > 0)
                                    <img src="{{ $product->productImages->first()->show_image }}" alt=""
                                        class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                                @else
                                    <img src="{{ asset('/images/default.png') }}" alt=""
                                        class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                                @endif
                            </div>
                            <div class="col-11">
                                <div>
                                    <b>{{ $product->name }}</b>
                                </div>
                                <small>
                                    Category: <b>{{ optional($product->category)->name ?? 'N/A' }}</b>
                                    SKU: <b>{{ $product->sku }}</b>
                                </small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="mb-0 fw-semibold text-dark">Cost: {{ $product->cost_price }}</p>
                        <small>Sell Price: {{ $product->sell_price }}</small>
                    </td>
                    <td>
                        <p class="mb-0 fw-semibold text-dark">Stock: {{ $product->available_qty }}</p>
                        <small>Unit: {{ optional($product->unit)->name ?? 'N/A' }}</small>
                    </td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="switchCheckChecked"
                                @checked($product->is_published == $product::IS_PUBLISHED_YES)
                                onclick="publishItem({{ $product->id }}, {{ $product->is_published }})">
                        </div>
                    </td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="dropdown-toggle bg-white border-0" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu p-0">
                                <li>
                                    <a href="{{ route('backend.product.edit', $product->id) }}"
                                        class="text-primary dropdown-item">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="text-danger dropdown-item"
                                        onclick="deleteItem({{ $product->id }})">
                                        <i class="fa-regular fa-trash-can"></i>
                                        Delete
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
