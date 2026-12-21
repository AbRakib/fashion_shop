@extends('admin.layout')
@section('content')
<div class="review-list-card">
    <div class="review-list-body">
        <div class="review-list-toolbar">
            <form class="review-list-search" method="GET" action="{{ route('backend.customer-review.index') }}">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search customer, title or review..." aria-label="Search customer reviews">
                <button type="submit" class="review-search-submit" aria-label="Submit search"><i class="fa-solid fa-arrow-right"></i></button>
            </form>
            <button type="button" class="review-list-add" data-bs-toggle="modal" data-bs-target="#createReviewModal"><i class="fa-solid fa-plus"></i> Add Review</button>
        </div>
        <div class="review-table-wrap">
            <table class="review-table">
                <thead><tr><th>ID</th><th>Customer</th><th>Title</th><th>Review</th><th>Status</th><th>Date</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>#{{ $review->id }}</td>
                        <td><div class="review-person"><span class="review-avatar">{{ mb_strtoupper(mb_substr(trim($review->customer_name ?? '?'), 0, 1)) }}</span><strong>{{ $review->customer_name ?? 'Unknown customer' }}</strong></div></td>
                        <td><strong>{{ $review->title }}</strong></td>
                        <td class="review-text">{{ $review->review_text }}</td>
                        <td><span class="review-status {{ $review->status ? '' : 'inactive' }}">{{ $review->status ? 'Active' : 'Inactive' }}</span></td>
                        <td class="review-date">{{ $review->created_at ? \Carbon\Carbon::parse($review->created_at)->format('d M Y') : '—' }}</td>
                        <td class="text-end"><div class="dropdown">
                            <button class="review-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Review actions"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end review-action-menu">
                                <li><button type="button" class="dropdown-item edit-review" data-bs-toggle="modal" data-bs-target="#editReviewModal" data-url="{{ route('backend.customer-review.update', $review->id) }}" data-customer="{{ $review->customer_id }}" data-title="{{ $review->title }}" data-review="{{ $review->review_text }}" data-status="{{ $review->status }}"><i class="fa-regular fa-pen-to-square"></i> Edit</button></li>
                                <li><form method="POST" action="{{ route('backend.customer-review.destroy', $review->id) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button type="submit" class="dropdown-item text-danger"><i class="fa-regular fa-trash-can"></i> Delete</button></form></li>
                            </ul>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="review-list-empty">No customer reviews found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="review-list-footer">
            <div>Showing {{ $reviews->firstItem() ?? 0 }} to {{ $reviews->lastItem() ?? 0 }} of <strong>{{ $reviews->total() }}</strong> reviews</div>
            @if ($reviews->hasPages())
                <nav class="review-list-pages" aria-label="Review pages">
                    @if ($reviews->onFirstPage()) <span class="disabled" aria-disabled="true">‹</span> @else <a href="{{ $reviews->previousPageUrl() }}" aria-label="Previous page">‹</a> @endif
                    @php $start = max(1, $reviews->currentPage() - 2); $end = min($reviews->lastPage(), $reviews->currentPage() + 2); @endphp
                    @if ($start > 1)<a href="{{ $reviews->url(1) }}">1</a>@if ($start > 2)<span>…</span>@endif @endif
                    @for ($page = $start; $page <= $end; $page++)
                        <a href="{{ $reviews->url($page) }}" class="{{ $page == $reviews->currentPage() ? 'active' : '' }}" @if ($page == $reviews->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endfor
                    @if ($end < $reviews->lastPage()) @if ($end < $reviews->lastPage() - 1)<span>…</span>@endif <a href="{{ $reviews->url($reviews->lastPage()) }}">{{ $reviews->lastPage() }}</a>@endif
                    @if ($reviews->hasMorePages()) <a href="{{ $reviews->nextPageUrl() }}" aria-label="Next page">›</a> @else <span class="disabled" aria-disabled="true">›</span> @endif
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
@section('modals')
@foreach (['create' => 'Add Review', 'edit' => 'Edit Review'] as $mode => $heading)
<div class="modal fade review-modal" id="{{ $mode }}ReviewModal" tabindex="-1" aria-labelledby="{{ $mode }}ReviewLabel" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content cash-in-modal">
        <form method="POST" action="{{ $mode === 'create' ? route('backend.customer-review.store') : (old('_review_form') === 'edit' && old('_review_id') ? route('backend.customer-review.update', old('_review_id')) : '') }}">
            @csrf
            @if ($mode === 'edit') @method('PUT') @endif
            <input type="hidden" name="_review_form" value="{{ $mode }}">
            @if ($mode === 'edit') <input type="hidden" name="_review_id" value="{{ old('_review_form') === 'edit' ? old('_review_id') : '' }}"> @endif
            <div class="modal-header"><h5 class="modal-title" id="{{ $mode }}ReviewLabel">{{ $heading }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                @if ($errors->any() && old('_review_form') === $mode)
                    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif
                <div class="cash-in-field"><label for="{{ $mode }}Customer"><i class="fa fa-user" aria-hidden="true"></i>Customer <span class="text-danger">*</span></label><select class="form-control" id="{{ $mode }}Customer" name="customer_id" required><option value="">Select customer</option>@foreach ($customers as $customer)<option value="{{ $customer->id }}" @selected(old('_review_form') === $mode && old('customer_id') == $customer->id)>{{ $customer->name }}{{ $customer->phone ? ' ('.$customer->phone.')' : '' }}</option>@endforeach</select></div>
                <div class="cash-in-field"><label for="{{ $mode }}Title"><i class="fa fa-tag" aria-hidden="true"></i>Title <span class="text-danger">*</span></label><input class="form-control" id="{{ $mode }}Title" name="title" maxlength="255" placeholder="Enter review title" required value="{{ old('_review_form') === $mode ? old('title') : '' }}"></div>
                <div class="cash-in-field"><label for="{{ $mode }}Text"><i class="fa fa-comment" aria-hidden="true"></i>Review <span class="text-danger">*</span></label><textarea class="form-control" id="{{ $mode }}Text" name="review_text" rows="4" placeholder="Enter review" required>{{ old('_review_form') === $mode ? old('review_text') : '' }}</textarea></div>
                <div class="cash-in-field"><label for="{{ $mode }}Status"><i class="fa fa-circle-check" aria-hidden="true"></i>Status <span class="text-danger">*</span></label><select class="form-control" id="{{ $mode }}Status" name="status" required><option value="1" @selected(old('_review_form') === $mode && old('status', '1') == '1')>Active</option><option value="0" @selected(old('_review_form') === $mode && old('status') === '0')>Inactive</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Review</button></div>
        </form>
    </div></div>
</div>
@endforeach
@endsection
@section('css')
<style>
.review-modal .cash-in-field { position:relative; margin-bottom:20px; }
.review-modal .cash-in-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
.review-modal .cash-in-field label i { margin-right:5px; color:#8998aa; }
.review-modal .cash-in-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
.review-modal .cash-in-field .form-control::placeholder { color:#8998aa; opacity:1; }
.review-modal .cash-in-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
.review-modal .cash-in-field textarea { resize:vertical; }
.review-modal .cash-in-field select { appearance:none; cursor:pointer; padding-right:42px; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%238441df' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 14px center; }

.review-list-card{background:#fff;border-radius:15px;box-shadow:0 8px 24px rgba(48,24,89,.07);color:#21134d}
.review-list-body{padding:16px 24px 20px}.review-list-toolbar{display:flex;align-items:center;gap:14px;margin-bottom:24px}.review-list-search{display:flex;align-items:center;gap:12px;flex:0 1 320px;min-width:0;height:44px;padding:0 15px;border:1px solid #e5def1;border-radius:9px;color:#392664}.review-list-search input{border:0;outline:0;background:transparent;color:#34245d;width:100%;min-width:0}.review-list-search input::placeholder{color:#81769a}.review-search-submit{border:0;background:transparent;color:#81769a;padding:0}.review-list-add{margin-left:auto;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border:0;border-radius:9px;background:#8739e8;color:#fff;font-weight:600;white-space:nowrap}.review-list-add:hover{background:#752acb}
.review-table-wrap{overflow-x:auto}.review-table{width:100%;min-width:900px;border-collapse:collapse;color:#261b45}.review-table th{background:#f3edfa;color:#24124e;font-size:13px;font-weight:700;padding:12px 14px;white-space:nowrap}.review-table th:first-child{border-radius:8px 0 0 8px}.review-table th:last-child{border-radius:0 8px 8px 0}.review-table td{padding:10px 14px;border-bottom:1px solid #f0ecf5;font-size:13px;vertical-align:middle}.review-person{display:flex;align-items:center;gap:10px;min-width:160px}.review-avatar{display:grid;place-items:center;width:40px;height:40px;flex-shrink:0;border-radius:50%;background:#eee2ff;color:#8739e8;font-weight:700}.review-text{max-width:340px;overflow-wrap:anywhere;white-space:pre-line}.review-date{color:#82769d;white-space:nowrap}.review-status{display:inline-flex;align-items:center;justify-content:center;min-width:84px;padding:.45rem .8rem;border-radius:999px;background:#e9f5e2;color:#4f8a10;font-size:12px;font-weight:500}.review-status.inactive{background:#fbedd9;color:#c47b12}.review-action-btn{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid #e6def2;border-radius:7px;background:#fff;color:#38265f}.review-action-btn:hover{background:#f5effc}.review-action-menu{min-width:160px;padding:6px;border:1px solid #eee8f6;border-radius:12px;box-shadow:0 12px 32px rgba(40,25,70,.14)}.review-action-menu .dropdown-item{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:7px;color:#392b58;font-size:13px}.review-action-menu .dropdown-item i{width:16px;color:#8862b8;text-align:center}.review-action-menu .dropdown-item:hover{background:#f5effd}.review-action-menu .text-danger,.review-action-menu .text-danger i{color:#dc4c59!important}.review-list-empty{text-align:center;padding:32px!important;color:#81769a}
.review-list-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding-top:16px;color:#564a70}.review-list-footer strong{color:#8739e8}.review-list-pages{display:flex;gap:6px;align-items:center}.review-list-pages a,.review-list-pages span{display:grid;place-items:center;min-width:32px;height:32px;border:1px solid #e5def1;background:#fff;border-radius:7px;color:#302052;text-decoration:none}.review-list-pages a.active{background:#8739e8;border-color:#8739e8;color:#fff}.review-list-pages span.disabled{opacity:.45}
@media(max-width:767px){.review-list-toolbar{flex-wrap:wrap}.review-list-search{flex-basis:100%}.review-list-body{padding:15px}.review-list-footer{flex-wrap:wrap}}
</style>
@endsection
@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if (session('review_created'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: @json(session('review_created')),
            confirmButtonText: 'OKAY',
            buttonsStyling: false,
            allowOutsideClick: false,
            width: '380px',
            timer: 1000,
            customClass: {
                popup: 'admin-notification',
                confirmButton: 'btn geo-primary swal-okay-button',
                title: 'swal-title',
                htmlContainer: 'swal-subtitle'
            }
        });
    @endif
    document.querySelectorAll('.edit-review').forEach(function (button) {
        button.addEventListener('click', function () {
            var modal = document.getElementById('editReviewModal');
            modal.querySelector('form').action = button.dataset.url;
            modal.querySelector('[name="_review_id"]').value = button.dataset.url.split('/').pop();
            modal.querySelector('[name="customer_id"]').value = button.dataset.customer;
            modal.querySelector('[name="title"]').value = button.dataset.title;
            modal.querySelector('[name="review_text"]').value = button.dataset.review;
            modal.querySelector('[name="status"]').value = button.dataset.status;
        });
    });
    @if ($errors->any() && in_array(old('_review_form'), ['create', 'edit']))
        new bootstrap.Modal(document.getElementById(@json(old('_review_form').'ReviewModal'))).show();
    @endif
});
</script>
@endsection
