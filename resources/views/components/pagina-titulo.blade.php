@props(['caminho' => null, 'titulo' => null, 'subtitulo' => null])
<div {{ $attributes->merge(['class' => 'mb-6']) }}>
    @if($caminho)
        <p class="text-sm" style="color:var(--texto-suave);">{{ $caminho }}</p>
    @endif
    @if($titulo)
        <h1 class="mt-1" style="font-size:27px;font-weight:700;color:var(--texto);line-height:1.2;">{{ $titulo }}</h1>
    @endif
    @if($subtitulo)
        <p class="mt-2" style="font-size:15px;color:var(--texto-suave);">{{ $subtitulo }}</p>
    @endif
</div>