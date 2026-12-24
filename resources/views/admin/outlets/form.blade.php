@extends('admin.layout')
@section('content')
<div class="card"><div class="card-body">
    <h4 class="mb-4">{{ $outlet ? 'Edit Outlet' : 'Add Outlet' }}</h4>
    @if ($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    <form method="POST" action="{{ $outlet ? route('backend.outlets.update', $outlet->id) : route('backend.outlets.store') }}">
        @csrf
        @if ($outlet) @method('PUT') @endif
        <div class="row">
            @foreach (['name' => 'Name', 'phone' => 'Phone', 'shopping_hours' => 'Shopping Hours', 'weekly_closed_day' => 'Weekly Closed Day', 'map_link' => 'Map Link'] as $field => $label)
                <div class="col-md-6 mb-3"><label class="form-label" for="{{ $field }}">{{ $label }} <span class="text-danger">*</span></label><input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'map_link' ? 'url' : 'text' }}" value="{{ old($field, $outlet->$field ?? '') }}" @if ($field !== 'map_link') maxlength="255" @endif required>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            @endforeach
            <div class="col-12 mb-3"><label class="form-label" for="address">Address <span class="text-danger">*</span></label><textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address', $outlet->address ?? '') }}</textarea>@error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        </div>
        <button class="btn btn-primary" type="submit">Save Outlet</button> <a class="btn btn-light border" href="{{ route('backend.outlets.index') }}">Cancel</a>
    </form>
</div></div>
@endsection
