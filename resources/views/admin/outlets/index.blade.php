@extends('admin.layout')
@section('content')
<div class="outlet-list-card">
    <div class="outlet-list-body">
        <div class="outlet-list-toolbar">
            <form method="GET" action="{{ route('backend.outlets.index') }}" class="outlet-list-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search outlet, address or phone..." aria-label="Search outlets">
                <button type="submit" aria-label="Submit search"><i class="fa-solid fa-arrow-right"></i></button>
            </form>
            <button type="button" class="outlet-list-add" data-bs-toggle="modal" data-bs-target="#outletModal" data-mode="create"><i class="fa-solid fa-plus"></i> Add Outlet</button>
        </div>
        <div class="outlet-table-wrap">
            <table class="outlet-table">
                <thead><tr><th>ID</th><th>Outlet</th><th>Address</th><th>Phone</th><th>Shopping Hours</th><th>Weekly Closed Day</th><th>Map</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                @forelse ($outlets as $outlet)
                    <tr>
                        <td class="outlet-id">#{{ $outlet->id }}</td>
                        <td><strong>{{ $outlet->name }}</strong></td>
                        <td class="outlet-address">{{ $outlet->address }}</td>
                        <td>{{ $outlet->phone }}</td><td>{{ $outlet->shopping_hours }}</td><td>{{ $outlet->weekly_closed_day }}</td>
                        <td><a class="outlet-map" href="{{ $outlet->map_link }}" target="_blank" rel="noopener noreferrer">View map <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></td>
                        <td><span class="outlet-status {{ $outlet->status ? '' : 'inactive' }}">{{ $outlet->status ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end"><div class="dropdown">
                            <button class="outlet-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for {{ $outlet->name }}"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end outlet-action-menu">
                                <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#outletModal" data-mode="edit" data-url="{{ route('backend.outlets.update', $outlet->id) }}" data-name="{{ $outlet->name }}" data-address="{{ $outlet->address }}" data-phone="{{ $outlet->phone }}" data-shopping-hours="{{ $outlet->shopping_hours }}" data-weekly-closed-day="{{ $outlet->weekly_closed_day }}" data-map-link="{{ $outlet->map_link }}"><i class="fa-regular fa-pen-to-square"></i> Edit</button></li>
                                <li><form method="POST" action="{{ route('backend.outlets.destroy', $outlet->id) }}" onsubmit="return confirm('Delete this outlet?')">@csrf @method('DELETE')<button class="dropdown-item text-danger" type="submit"><i class="fa-regular fa-trash-can"></i> Delete</button></form></li>
                            </ul>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="outlet-list-empty">No outlets found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="outlet-list-footer">
            <div>Showing {{ $outlets->firstItem() ?? 0 }} to {{ $outlets->lastItem() ?? 0 }} of <strong>{{ $outlets->total() }}</strong> outlets</div>
            @if ($outlets->hasPages())
                <nav class="outlet-list-pages" aria-label="Outlet pages">
                    @if ($outlets->onFirstPage()) <span class="disabled" aria-disabled="true">‹</span> @else <a href="{{ $outlets->previousPageUrl() }}" aria-label="Previous page">‹</a> @endif
                    @php $start = max(1, $outlets->currentPage() - 2); $end = min($outlets->lastPage(), $outlets->currentPage() + 2); @endphp
                    @if ($start > 1)<a href="{{ $outlets->url(1) }}">1</a>@if ($start > 2)<span>…</span>@endif @endif
                    @for ($page = $start; $page <= $end; $page++)
                        <a href="{{ $outlets->url($page) }}" class="{{ $page == $outlets->currentPage() ? 'active' : '' }}" @if ($page == $outlets->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endfor
                    @if ($end < $outlets->lastPage()) @if ($end < $outlets->lastPage() - 1)<span>…</span>@endif <a href="{{ $outlets->url($outlets->lastPage()) }}">{{ $outlets->lastPage() }}</a>@endif
                    @if ($outlets->hasMorePages()) <a href="{{ $outlets->nextPageUrl() }}" aria-label="Next page">›</a> @else <span class="disabled" aria-disabled="true">›</span> @endif
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
@section('modals')
<div class="modal fade outlet-modal" id="outletModal" tabindex="-1" aria-labelledby="outletModalTitle" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content cash-in-modal">
        <form id="outletForm" action="{{ route('backend.outlets.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <div class="modal-header"><h5 class="modal-title" id="outletModalTitle">Add Outlet</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="outletFormError" role="alert"></div>
                @foreach (['name' => ['Name', 'fa-store'], 'phone' => ['Phone', 'fa-phone'], 'shopping_hours' => ['Shopping Hours', 'fa-clock'], 'weekly_closed_day' => ['Weekly Closed Day', 'fa-calendar'], 'map_link' => ['Map Link', 'fa-map-marker']] as $field => [$label, $icon])
                    <div class="cash-in-field"><label for="outlet_{{ $field }}"><i class="fa {{ $icon }}" aria-hidden="true"></i>{{ $label }} <span class="text-danger">*</span></label><input class="form-control" id="outlet_{{ $field }}" name="{{ $field }}" type="{{ $field === 'map_link' ? 'url' : 'text' }}" placeholder="Enter {{ strtolower($label) }}" @if ($field !== 'map_link') maxlength="255" @endif required><div class="invalid-feedback"></div></div>
                @endforeach
                <div class="cash-in-field"><label for="outlet_address"><i class="fa fa-map-marker" aria-hidden="true"></i>Address <span class="text-danger">*</span></label><textarea class="form-control" id="outlet_address" name="address" rows="2" placeholder="Enter address" required></textarea><div class="invalid-feedback"></div></div>
            </div>
            <div class="modal-footer"><button type="submit" class="cash-in-primary" id="outletSave">Save Outlet</button></div>
        </form>
    </div></div>
</div>
@endsection
@section('css')
<style>
.outlet-modal .cash-in-field { position:relative; margin-bottom:20px; }
.outlet-modal .cash-in-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
.outlet-modal .cash-in-field label i { margin-right:5px; color:#8998aa; }
.outlet-modal .cash-in-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
.outlet-modal .cash-in-field .form-control::placeholder { color:#8998aa; opacity:1; }
.outlet-modal .cash-in-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
.outlet-modal .cash-in-field .form-control.is-invalid { border-color:#dc3545; }
.outlet-modal .cash-in-field textarea { resize:vertical; }
.outlet-list-card{background:#fff;border-radius:15px;box-shadow:0 8px 24px rgba(48,24,89,.07);color:#21134d}
.outlet-list-body{padding:16px 24px 20px}.outlet-list-toolbar{display:flex;align-items:center;gap:14px;margin-bottom:24px}.outlet-list-search{display:flex;align-items:center;gap:12px;flex:0 1 320px;min-width:0;height:44px;padding:0 15px;border:1px solid #e5def1;border-radius:9px;color:#392664}.outlet-list-search input{border:0;outline:0;background:transparent;color:#34245d;width:100%;min-width:0}.outlet-list-search input::placeholder{color:#81769a}.outlet-list-search button{border:0;background:transparent;color:#81769a;padding:0}.outlet-list-add{border:0;margin-left:auto;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:9px;background:#8739e8;color:#fff;font-weight:600;white-space:nowrap}.outlet-list-add:hover{background:#752acb;color:#fff}
.outlet-table-wrap{overflow-x:auto}.outlet-table{width:100%;min-width:1100px;border-collapse:collapse;color:#261b45}.outlet-table th{background:#f3edfa;color:#24124e;font-size:13px;font-weight:700;padding:12px 14px;white-space:nowrap}.outlet-table th:first-child{border-radius:8px 0 0 8px}.outlet-table th:last-child{border-radius:0 8px 8px 0}.outlet-table td{padding:10px 14px;border-bottom:1px solid #f0ecf5;font-size:13px;vertical-align:middle}.outlet-id{color:#82769d}.outlet-address{min-width:160px;max-width:250px;overflow-wrap:anywhere}.outlet-map{color:#7830d4;font-weight:600;white-space:nowrap}.outlet-map i{font-size:10px}.outlet-status{display:inline-flex;align-items:center;justify-content:center;min-width:84px;padding:.45rem .8rem;border-radius:999px;background:#e9f5e2;color:#4f8a10;font-size:12px;font-weight:500}.outlet-status.inactive{background:#fbedd9;color:#c47b12}.outlet-action-btn{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid #e6def2;border-radius:7px;background:#fff;color:#38265f}.outlet-action-btn:hover{background:#f5effc}.outlet-action-menu{min-width:160px;padding:6px;border:1px solid #eee8f6;border-radius:12px;box-shadow:0 12px 32px rgba(40,25,70,.14)}.outlet-action-menu .dropdown-item{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:7px;color:#392b58;font-size:13px}.outlet-action-menu .dropdown-item i{width:16px;color:#8862b8;text-align:center}.outlet-action-menu .dropdown-item:hover{background:#f5effd}.outlet-action-menu .text-danger,.outlet-action-menu .text-danger i{color:#dc4c59!important}.outlet-list-empty{text-align:center;padding:32px!important;color:#81769a}
.outlet-list-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding-top:16px;color:#564a70}.outlet-list-footer strong{color:#8739e8}.outlet-list-pages{display:flex;gap:6px;align-items:center}.outlet-list-pages a,.outlet-list-pages span{display:grid;place-items:center;min-width:32px;height:32px;border:1px solid #e5def1;background:#fff;border-radius:7px;color:#302052;text-decoration:none}.outlet-list-pages a.active{background:#8739e8;border-color:#8739e8;color:#fff}.outlet-list-pages span.disabled{opacity:.45}
@media(max-width:767px){.outlet-list-toolbar{flex-wrap:wrap}.outlet-list-search{flex-basis:100%}.outlet-list-body{padding:15px}.outlet-list-footer{flex-wrap:wrap}}
</style>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('outletModal');
    const form = document.getElementById('outletForm');
    const errorBox = document.getElementById('outletFormError');
    const saveButton = document.getElementById('outletSave');
    const storeUrl = @json(route('backend.outlets.store'));
    const fields = ['name', 'address', 'phone', 'shopping_hours', 'weekly_closed_day', 'map_link'];

    function clearErrors() {
        errorBox.classList.add('d-none');
        errorBox.textContent = '';
        form.querySelectorAll('.is-invalid').forEach(function (input) { input.classList.remove('is-invalid'); });
        form.querySelectorAll('.invalid-feedback').forEach(function (feedback) { feedback.textContent = ''; });
    }

    modalElement.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const editing = trigger && trigger.dataset.mode === 'edit';
        form.reset();
        clearErrors();
        form.action = editing ? trigger.dataset.url : storeUrl;
        form.elements._method.value = editing ? 'PUT' : 'POST';
        document.getElementById('outletModalTitle').textContent = editing ? 'Edit Outlet' : 'Add Outlet';
        saveButton.textContent = editing ? 'Save Changes' : 'Save Outlet';
        if (editing) {
            fields.forEach(function (field) {
                const key = field.replace(/_([a-z])/g, function (_, letter) { return letter.toUpperCase(); });
                form.elements[field].value = trigger.dataset[key] || '';
            });
        }
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        clearErrors();
        saveButton.disabled = true;
        let saved = false;
        try {
            const response = await fetch(form.action, {
                method: 'POST', body: new FormData(form),
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const result = await response.json().catch(function () { return {}; });
            if (!response.ok) {
                if (response.status === 422 && result.errors) {
                    Object.keys(result.errors).forEach(function (field) {
                        const input = form.elements[field];
                        if (input) {
                            input.classList.add('is-invalid');
                            const feedback = input.parentElement.querySelector('.invalid-feedback');
                            if (feedback) feedback.textContent = result.errors[field][0];
                        }
                    });
                }
                errorBox.textContent = result.message || 'Unable to save the outlet. Please try again.';
                errorBox.classList.remove('d-none');
                return;
            }
            saved = true;
            bootstrap.Modal.getInstance(modalElement).hide();
            const listResponse = await fetch(window.location.href, { credentials: 'same-origin' });
            if (!listResponse.ok) throw new Error('refresh');
            const page = new DOMParser().parseFromString(await listResponse.text(), 'text/html');
            const newList = page.querySelector('.outlet-list-body');
            if (!newList) throw new Error('refresh');
            document.querySelector('.outlet-list-body').replaceWith(newList);
            showSuccessAlert('Success', result.message, { timer: 2000 });
        } catch (error) {
            if (saved) {
                window.location.reload();
                return;
            }
            errorBox.textContent = 'Unable to save the outlet. Please check your connection and try again.';
            errorBox.classList.remove('d-none');
        } finally {
            saveButton.disabled = false;
        }
    });
});
</script>
@endsection
