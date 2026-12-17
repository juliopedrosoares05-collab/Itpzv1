@props(['tipo' => 'info', 'texto' => null])
@php
  $map = [
    'ativo' => ['f'=>'var(--ok-f)','t'=>'var(--ok-t)','l'=>'Ativo'],
    'pago' => ['f'=>'var(--ok-f)','t'=>'var(--ok-t)','l'=>'Pago'],
    'sucesso' => ['f'=>'var(--ok-f)','t'=>'var(--ok-t)','l'=>'Sucesso'],
    'pendente' => ['f'=>'var(--aviso-f)','t'=>'var(--aviso-t)','l'=>'Pendente'],
    'parcial' => ['f'=>'var(--aviso-f)','t'=>'var(--aviso-t)','l'=>'Parcial'],
    'aviso' => ['f'=>'var(--aviso-f)','t'=>'var(--aviso-t)','l'=>'Aviso'],
    'vencido' => ['f'=>'var(--erro-f)','t'=>'var(--erro-t)','l'=>'Vencido'],
    'desativado' => ['f'=>'var(--erro-f)','t'=>'var(--erro-t)','l'=>'Desativado'],
    'erro' => ['f'=>'var(--erro-f)','t'=>'var(--erro-t)','l'=>'Erro'],
    'cancelado' => ['f'=>'var(--superficie-alt)','t'=>'var(--texto-suave)','l'=>'Cancelado'],
    'info' => ['f'=>'var(--info-f)','t'=>'var(--info-t)','l'=>'Informa??o'],
  ];
  $c = $map[$tipo] ?? $map['info'];
  $label = $texto ?? $c['l'];
@endphp
<span {{ $attributes->merge(['style' => "display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;background:{$c['f']};color:{$c['t']};"]) }}>
  <span aria-hidden="true" style="width:6px;height:6px;border-radius:999px;background:currentColor;"></span>
  <span>{{ $label }}</span>
</span>