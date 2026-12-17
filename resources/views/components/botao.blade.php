@props(['variante' => 'principal', 'tipo' => 'button', 'href' => null])
@php
  $base = 'inline-flex items-center justify-center gap-2 font-semibold text-sm transition';
  $style = match($variante) {
    'principal' => 'background:var(--marca);color:var(--marca-texto);border:1px solid var(--marca);border-radius:8px;padding:10px 16px;min-height:44px;',
    'secundario' => 'background:transparent;color:var(--texto);border:1.5px solid var(--borda);border-radius:8px;padding:10px 16px;min-height:44px;',
    'perigo' => 'background:var(--erro-t);color:var(--marca-texto);border:1px solid var(--erro-t);border-radius:8px;padding:10px 16px;min-height:44px;',
    default => 'background:var(--marca);color:var(--marca-texto);border:1px solid var(--marca);border-radius:8px;padding:10px 16px;min-height:44px;',
  };
  $class = $base;
@endphp
@if($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $class, 'style' => $style]) }}>{{ $slot }}</a>
@else
  <button type="{{ $tipo }}" {{ $attributes->merge(['class' => $class, 'style' => $style]) }}>{{ $slot }}</button>
@endif