@props(['titulo' => 'Menu', 'itens' => []])

<aside {{ $attributes->merge(['class' => 'border-r border-borda bg-superficie']) }}>
    <div class="flex h-full flex-col">
        {{ $topo ?? '' }}
        <nav class="flex-1 overflow-y-auto px-3 py-4">
            <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wide text-texto-suave">{{ $titulo }}</p>
            <ul class="space-y-1">
                @foreach ($itens as $item)
                    <li>
                        <a href="{{ $item['url'] ?? '#' }}"
                           @class([
                               'flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition',
                               'bg-marca-suave text-texto ring-1 ring-marca/30 font-semibold' => !empty($item['active']),
                               'text-texto hover:bg-superficie-alt' => empty($item['active']) && !empty($item['url']),
                               'cursor-not-allowed text-texto-suave/60' => empty($item['url']),
                           ])
                           @if (empty($item['url'])) aria-disabled="true" tabindex="-1" @endif>
                            <span>{{ $item['label'] }}</span>
                            @if (!empty($item['soon']))
                                <span class="text-[10px] uppercase tracking-wide text-texto-suave">Em breve</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
            {{ $slot }}
        </nav>
        @isset($rodape)
            <div class="border-t border-borda px-4 py-4">
                {{ $rodape }}
            </div>
        @endisset
    </div>
</aside>