@extends('admin.layout')
@section('content')
@if ($errors->any()) <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
<p class="text-muted">Clear a page’s title or description to hide it from the storefront.</p>
<div class="page-grid">
    @forelse ($pages as $page)
        <form class="page-card" method="POST" action="{{ route('backend.page.update', $page->id) }}">
            @csrf
            <h3>{{ $page->title }}</h3>
            <div class="page-field"><label for="title-{{ $page->id }}">Title</label><input id="title-{{ $page->id }}" name="title" maxlength="255" value="{{ old('page_id') == $page->id ? old('title') : $page->title }}"></div>
            <div class="page-field"><label for="description-{{ $page->id }}">Description</label><textarea id="description-{{ $page->id }}" name="description" rows="7">{{ old('page_id') == $page->id ? old('description') : $page->description }}</textarea></div>
            <input type="hidden" name="page_id" value="{{ $page->id }}">
            <button class="page-save" type="submit">Save Page</button>
        </form>
    @empty
        <p>No pages found.</p>
    @endforelse
</div>
@endsection
@section('css')
<style>
.page-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}.page-card{background:#fff;border:1px dashed #d9d9d9;border-radius:10px;padding:30px;color:#102b50}.page-card h3{font-size:16px;font-weight:600;margin:0 0 24px}.page-field{position:relative;border:1px solid #d0dcef;border-radius:9px;margin-bottom:22px}.page-field label{position:absolute;top:-9px;left:12px;background:#fff;padding:0 6px;font-size:13px;line-height:16px}.page-field input,.page-field textarea{display:block;width:100%;border:0;border-radius:9px;padding:12px 14px;outline:none;color:#102b50;background:transparent;font-size:13px}.page-field textarea{resize:vertical;min-height:150px}.page-field:focus-within{border-color:#8739e8}.page-save{background:#8739e8;color:#fff;border:0;border-radius:8px;padding:10px 18px;font-weight:600}@media(max-width:1100px){.page-grid{grid-template-columns:1fr}}@media(max-width:560px){.page-card{padding:20px}}
</style>
@endsection

@section('js')
@if (session('success'))
<script>
    showSuccessAlert('Success', @json(session('success')));
</script>
@endif
@endsection
