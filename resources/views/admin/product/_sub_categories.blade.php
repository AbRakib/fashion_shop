<option value="" selected disabled>Select a sub category</option>
@foreach ($subcategories as $subcategory)
    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
@endforeach