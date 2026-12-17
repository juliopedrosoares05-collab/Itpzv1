@props(['homeUrl' => '/', 'titulo' => null, 'subtitulo' => null, 'utilizador' => null])

<header {{ $attributes->merge(['class' => 'sticky top-0 z-30 border-b border-borda bg-superficie/95 backdrop-blur no-print']) }}>
    <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6">
        <div class="flex items-center gap-3">
            {{ $leading ?? '' }}
            <a href="{{ $homeUrl }}" class="flex items-center gap-3">
                @if (config('instituto.logotipo') && file_exists(public_path(config('instituto.logotipo'))))
                    <img src="{{ asset(config('instituto.logotipo')) }}" alt="Logótipo {{ config('instituto.sigla') }}" class="h-10 w-10 rounded-xl object-contain bg-superficie-alt p-1 ring-1 ring-borda">
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-marca text-sm font-bold text-marca-texto">
                        {{ config('instituto.sigla', 'ITPZ') }}
                    </div>
                @endif
                <div class="hidden sm:block">
                    <p class="text-sm font-semibold leading-tight text-texto">{{ $titulo ?? config('instituto.nome') }}</p>
                    <p class="text-xs text-texto-suave">{{ $subtitulo ?? 'Mocuba, Zambézia' }}</p>
                </div>
            </a>
        </div>

        <div class="flex items-center gap-3">
            {{ $slot }}
            @if ($utilizador)
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-medium text-texto">{{ $utilizador->nome }}</p>
                    <p class="text-xs text-texto-suave">{{ $utilizador->perfilLabel() }}</p>
                </div>
            @endif
            {{ $acoes ?? '' }}
        </div>
    </div>
    @isset($navegacao)
        <div class="border-t border-borda px-4 py-2 md:hidden">
            {{ $navegacao }}
        </div>
    @endisset
</header>