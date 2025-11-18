@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#3b9b9b]']) }}>
        {{ $status }}
    </div>
@endif
