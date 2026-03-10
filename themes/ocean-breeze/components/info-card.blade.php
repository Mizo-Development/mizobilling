@props(['title' => 'Info', 'icon' => '💡'])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-cyan-500/20 bg-gradient-to-br from-gray-800 to-gray-900 p-4 shadow-lg']) }}>
    <div class="flex items-start gap-3">
        <span class="text-xl">{{ $icon }}</span>
        <div>
            <h4 class="text-sm font-semibold text-white mb-1">{{ $title }}</h4>
            <div class="text-[13px] text-gray-300 leading-relaxed">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
