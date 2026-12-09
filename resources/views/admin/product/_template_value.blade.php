<option value="">Select Value</option>
@foreach ($template_values as $value)
    <option value="{{ $value->id }}">{{ $value->name }}</option>
@endforeach