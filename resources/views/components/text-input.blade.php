@props(['disabled' => false])

<input
    @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'w-full rounded-2xl border border-[#e7cfbe] bg-white/70 px-4 py-3 text-[#2c241e]
                   placeholder:text-[#9b8373]
                   focus:outline-none focus:ring-4 focus:ring-[#e7cfbe] focus:border-[#e7cfbe]
                   disabled:opacity-60 disabled:cursor-not-allowed
                   transition'
    ]) }}
>