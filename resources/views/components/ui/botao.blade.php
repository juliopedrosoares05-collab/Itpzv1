@props([
    'variante' => 'principal', // principal | secundario | perigo | sucesso
    'tipo' => 'button',
    'href' => null,
])

@php
    $mapa = [
        'principal' => 'btn btn-primary',
        'secundario' => 'btn btn-secondary',
        'perigo' => 'btn btn-danger',
        'sucesso' => 'btn btn-success',
    ];
    $classes = $mapa[$variante] ?? $mapa['principal'];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $tipo }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif