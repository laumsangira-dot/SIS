{{-- Card Component - Stitch Design: 10px radius, surface bg, border separator --}}
<div {{ $attributes->merge(['class' => 'bg-white border border-border rounded-[10px] shadow-sm overflow-hidden']) }}>
    @if(isset($header))
        <div class="px-6 py-4 border-b border-border">
            {{ $header }}
        </div>
    @endif
    <div class="p-6">
        {{ $slot }}
    </div>
    @if(isset($footer))
        <div class="px-6 py-4 bg-gray-50 border-t border-border">
            {{ $footer }}
        </div>
    @endif
</div>
