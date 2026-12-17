@props(['tipo' => 'info', 'titulo' => null])

@php
    $mapa = [
        'sucesso' => ['classe' => 'alert-success', 'icon' => 'check'],
        'aviso' => ['classe' => 'alert-warning', 'icon' => 'warn'],
        'erro' => ['classe' => 'alert-danger', 'icon' => 'error'],
        'info' => ['classe' => 'alert-info', 'icon' => 'info'],
    ];
    $cfg = $mapa[$tipo] ?? $mapa['info'];
@endphp

<div {{ $attributes->merge(['class' => 'alert '.$cfg['classe']]) }} role="status">
    @if ($cfg['icon'] === 'check')
        <svg class="alert-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 11 3 3L22 4"/></svg>
    @elseif ($cfg['icon'] === 'warn')
        <svg class="alert-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4M12 17h.01"/></svg>
    @elseif ($cfg['icon'] === 'error')
        <svg class="alert-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4M12 16h.01"/></svg>
    @else
        <svg class="alert-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4M12 8h.01"/></svg>
    @endif
    <div>
        @if ($titulo)
            <p class="alert-title">{{ $titulo }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>
</div>