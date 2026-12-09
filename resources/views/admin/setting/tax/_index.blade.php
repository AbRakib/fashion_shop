<div class="table-responsive">
    <table class="table table-centered table-hover dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Name</th>
                <th>Value (%)</th>
                <th>Products</th>
                <th>Created At</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @foreach ($taxes as $key=>$tax)
                <tr>                                                
                    <td>{{ $key+1 }}</td>
                    <td>
                        <span>{{ $tax->name }}</span>
                    </td>
                    <td>
                        <span>{{ $tax->value }}</span>
                    </td>
                    <td>
                         <span class="badge bg-success-subtle text-success font-size-12">Total: {{ count($tax->products) }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($tax->created_at)->format('d M, Y') }}</td>
                    <td>
                        @if ($tax->status == $tax::STATUS_ACTIVE)
                            <div class="badge bg-success-subtle text-success font-size-12">Active</div>
                        @else
                            <div class="badge bg-warning-subtle text-success font-size-12">Active</div>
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
                                        onclick="editItem({{ $tax->id }})">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" 
                                        class="text-danger dropdown-item"
                                        onclick="deleteItem({{ $tax->id }})">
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