<div class="table-responsive"><table class="store-settings-table">
    <thead><tr><th>SL</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th class="text-end">Action</th></tr></thead>
    <tbody>
        @forelse ($users as $user)
            <tr>
                <td>{{ $users->firstItem() + $loop->index }}</td>
                <td><div class="user-list-person"><img src="{{ $user->showImage }}" alt="" class="user-list-avatar"><span><strong>{{ $user->name }}</strong><small>{{ formatDate($user->created_at) }}</small></span></div></td>
                <td>{{ $user->email }}</td><td>{{ $user->phone }}</td>
                <td><span class="store-settings-status {{ $user->status == $user::STATUS_ACTIVE ? '' : 'inactive' }}">{{ $user->status == $user::STATUS_ACTIVE ? 'Active' : 'Pending' }}</span></td>
                <td class="text-end"><button type="button" class="store-settings-action" onclick="editItem({{ $user->id }})" aria-label="Edit {{ $user->name }}"><i class="fa-regular fa-pen-to-square"></i></button> <button type="button" class="store-settings-action delete" onclick="deleteItem({{ $user->id }})" aria-label="Delete {{ $user->name }}"><i class="fa-regular fa-trash-can"></i></button></td>
            </tr>
        @empty
            <tr><td colspan="6" class="store-settings-empty">No users found.</td></tr>
        @endforelse
    </tbody>
</table></div>
<div class="store-settings-footer"><span>Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users</span><div class="store-settings-pages"><button type="button" aria-label="Previous page" data-href="{{ $users->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $users->onFirstPage() ? 'disabled' : '' }}>‹</button><span>{{ $users->currentPage() }} / {{ $users->lastPage() }}</span><button type="button" aria-label="Next page" data-href="{{ $users->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $users->hasMorePages() ? '' : 'disabled' }}>›</button></div></div>
