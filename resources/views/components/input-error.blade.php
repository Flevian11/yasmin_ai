@props(['messages' => null])

@php
    $msgs = $messages ?? [];
    $msgs = is_array($msgs) ? $msgs : [$msgs];
@endphp

@if (!empty($msgs))
    <div {{ $attributes->merge(['class' => 'mt-2 text-sm text-red-700']) }}>
        <ul class="list-disc space-y-1 ps-5">
            @foreach ($msgs as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif