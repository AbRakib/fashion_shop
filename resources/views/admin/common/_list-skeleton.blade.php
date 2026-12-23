<div class="table-responsive" role="status" aria-label="Loading {{ $label }}">
    <table class="variation-table" aria-hidden="true">
        <thead><tr>@foreach ($columns as $column)<th>{{ $column }}</th>@endforeach</tr></thead>
        <tbody>
            @for ($row = 0; $row < 8; $row++)
                <tr>
                    @foreach ($columns as $column)
                        <td>
                            @if ($column === 'Name')
                                <div class="variation-name"><span class="list-skeleton list-skeleton-icon"></span><span class="list-skeleton" style="width:110px"></span></div>
                            @else
                                <span class="list-skeleton" style="width:{{ $column === 'SL' ? '30' : ($column === 'Action' ? '70' : '90') }}px;{{ in_array($column, ['Action', 'Status']) ? 'height:28px' : '' }}"></span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endfor
        </tbody>
    </table>
</div>
<div class="variation-footer" aria-hidden="true"><span class="list-skeleton" style="width:200px"></span><span class="list-skeleton" style="width:110px;height:32px"></span></div>
