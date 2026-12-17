@props(['titulo' => null, 'subtitulo' => null])

<div {{ $attributes->merge(['class' => 'panel']) }}>
    <div class="panel-body">
        @if ($titulo || $subtitulo)
            <div class="panel-header">
                @if ($subtitulo)
                    <p class="panel-kicker">{{ $subtitulo }}</p>
                @endif
                @if ($titulo)
                    <h2 class="panel-title">{{ $titulo }}</h2>
                @endif
            </div>
        @endif
        {{ $slot }}
    </div>
</div>