<div class="">
    <table class="table table-centered table-hover dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Name</th>
                <th>Products</th>
                <th>Created At</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @foreach ($categories as $key=>$category)
                <tr>                                                
                    <td>{{ $key+1 }}</td>
                    <td>
                        <img src="{{ $category->show_image }}" alt="" class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                        <span>{{ $category->name }}</span>
                    </td>
                    <td>
                         <span class="fw-semibold">Total: {{ $category->products->count() }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($category->created_at)->format('d M, Y') }}</td>
                    <td>
                        @if ($category->status == $category::STATUS_ACTIVE)
                            <div class="badge bg-success-subtle text-success font-size-12">Active</div>
                        @else
                            <div class="badge bg-warning-subtle text-success font-size-12">Inactive</div>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="dropdown-toggle bg-white border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu p-0">
                                <li>
                                    <a href="javascript:void(0);" 
                                        class="text-primary dropdown-item"
                                        onclick="editItem({{ $category->id }})">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" 
                                        class="text-danger dropdown-item"
                                        onclick="deleteItem({{ $category->id }})">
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