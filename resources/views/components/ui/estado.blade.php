@props(['tipo' => 'info', 'texto' => null])

@php
    $mapa = [
        'pago' => ['classe' => 'badge-success', 'label' => 'Pago'],
        'sucesso' => ['classe' => 'badge-success', 'label' => 'Sucesso'],
        'pendente' => ['classe' => 'badge-warning', 'label' => 'Pendente'],
        'aviso' => ['classe' => 'badge-warning', 'label' => 'Aviso'],
        'vencido' => ['classe' => 'badge-danger', 'label' => 'Vencido'],
        'erro' => ['classe' => 'badge-danger', 'label' => 'Erro'],
        'cancelado' => ['classe' => 'badge-neutral', 'label' => 'Cancelado'],
        'info' => ['classe' => 'badge-info', 'label' => 'Informação'],
        'parcial' => ['classe' => 'badge-info', 'label' => 'Parcial'],
    ];
    $cfg = $mapa[$tipo] ?? $mapa['info'];
    $label = $texto ?? $cfg['label'];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$cfg['classe']]) }}>
    <span aria-hidden="true" class="badge-dot"></span>
    <span>{{ $label }}</span>
</span>