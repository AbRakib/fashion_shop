<div class="">
    <table class="table table-centered dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @foreach ($users as $key => $user)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2"> 
                            <img src="{{ $user->showImage }}" alt=""
                                class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                            <span>
                                {{ $user->name }}
                                <br>
                                <small class="text-muted">{{ formatDate($user->created_at) }}</small>
                            </span>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>
                        @if ($user->status == $user::STATUS_ACTIVE)
                            <div class="badge bg-success-subtle text-success font-size-12">Active</div>
                        @else
                            <div class="badge bg-warning-subtle text-success font-size-12">Pending</div>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="dropdown-toggle bg-white border-0" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu p-0">
                                <li>
                                    <a href="javascript:void(0);" class="text-primary dropdown-item"
                                        onclick="editItem({{ $user->id }})">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="text-danger dropdown-item"
                                        onclick="deleteItem({{ $user->id }})">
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
