<div class="">
    <table class="table table-centered table-hover dt-responsive nowrap table-card-list">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Title</th>
                <th>SubTitle</th>
                <th>Button Text</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4">
            @foreach ($sliders as $key=>$slider)
                <tr>                                                
                    <td>{{ $key+1 }}</td>
                    <td>
                        <img src="{{ $slider->show_image }}" alt="" class="avatar-xs rounded-circle me-2 border border-1 border-secondary">
                        <span>{{ $slider->title }}</span>
                    </td>
                    <td>
                        <span>{{ $slider->subtitle }}</span>
                    </td>
                    <td>
                        <span>{{ $slider->button_text }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="sliderStatus{{ $slider->id }}"
                                    onchange="toggleStatus({{ $slider->id }}, this)"
                                    @checked($slider->status == $slider::STATUS_ACTIVE)>
                            </div>
                            @if ($slider->status == $slider::STATUS_ACTIVE)
                                <div class="badge bg-success-subtle text-success font-size-12">Active</div>
                            @else
                                <div class="badge bg-warning-subtle text-warning font-size-12">Inactive</div>
                            @endif
                        </div>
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
                                        onclick="editItem({{ $slider->id }})">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" 
                                        class="text-danger dropdown-item"
                                        onclick="deleteItem({{ $slider->id }})">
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
