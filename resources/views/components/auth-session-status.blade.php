@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'mb-4 rounded-lg border border-[#B7DEC9] bg-[#E4F3EB] px-4 py-3 text-sm text-[#0F6B41]']) }} role="status">
        {{ $status }}
    </div>
@endif
