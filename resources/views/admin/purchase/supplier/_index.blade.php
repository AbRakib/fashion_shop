<div class="">
    <table class="table table-centered dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Total Purchase</th>
                <th>Balance</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @foreach ($suppliers as $key=>$supplier)
                <tr>                                                
                    <td>{{ $key+1 }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ $supplier->show_image }}" alt="" class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                            <div>   
                                <p class="mb-0 fw-semibold text-dark">{{ $supplier->name }}</p>
                                <small>{{ $supplier->company_name }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <p class="mb-0 fw-semibold text-dark">{{ $supplier->phone ?? 'N/A' }}</p>
                        <small>{{ $supplier->email ?? '' }}</small>
                    </td>
                    <td>0</td>
                    <td>{{$supplier->current_balance}}</td>
                    <td>
                        @if ($supplier->status == $supplier::STATUS_ACTIVE)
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
                                        onclick="editItem({{ $supplier->id }})">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" 
                                        class="text-danger dropdown-item"
                                        onclick="deleteItem({{ $supplier->id }})">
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