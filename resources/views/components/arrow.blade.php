{{ $field }}
@if ($field === $orderByField)
    @if ($orderByField === 'asc')
            ↑
        @else
            ↓
    @endif

@else
⇄
@endif
