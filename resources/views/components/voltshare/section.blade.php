@props(['title' => null, 'subtitle' => null, 'action' => null])

<section {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title || $action)
        <header class="flex items-center justify-between gap-4 px-6 py-4 border-b border-grid-200">
            <div>
                @if ($title)<h3 class="font-semibold text-grid-900">{{ $title }}</h3>@endif
                @if ($subtitle)<p class="text-xs text-grid-500 mt-0.5">{{ $subtitle }}</p>@endif
            </div>
            @if ($action){{ $action }}@endif
        </header>
    @endif
    <div class="p-6">
        {{ $slot }}
    </div>
</section>
