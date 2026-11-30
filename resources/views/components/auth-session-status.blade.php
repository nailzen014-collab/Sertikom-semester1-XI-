@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-park-600']) }}>
        {{ $status }}
    </div>
@endif
