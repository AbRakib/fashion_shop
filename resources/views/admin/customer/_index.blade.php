<div class="">
    <table class="table table-centered dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Address</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4 order-tbody">
            @foreach ($customers as $key=>$customer)
                <tr>                                                
                    <td>{{ $key+1 }}</td>
                    <td>
                        <div class="d-flex align-items-center justify-content-start gap-2">
                            <img class="custom_image rounded-circle p-1" src="{{ $customer->show_image }}" alt="customer" class="avatar-sm">
                            <div>
                                {{ $customer->name }}
                                <br>
                                {{ formatDate($customer->created_at) }}
                            </div>
                        </div>
                    </td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->email }}</td>
                    <td class="w-25">
                        {{ $customer->address }}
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
                                        onclick="editItem({{ $customer->id }})">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" 
                                        class="text-danger dropdown-item"
                                        onclick="deleteItem({{ $customer->id }})">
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