@props(['tipo' => 'info', 'titulo' => null])
@php
  $map = [
    'sucesso' => ['bg'=>'var(--ok-f)','fg'=>'var(--ok-t)','bd'=>'var(--borda)'],
    'aviso' => ['bg'=>'var(--aviso-f)','fg'=>'var(--aviso-t)','bd'=>'var(--borda)'],
    'erro' => ['bg'=>'var(--erro-f)','fg'=>'var(--erro-t)','bd'=>'var(--borda)'],
    'info' => ['bg'=>'var(--info-f)','fg'=>'var(--info-t)','bd'=>'var(--borda)'],
  ];
  $c = $map[$tipo] ?? $map['info'];
@endphp
<div {{ $attributes->merge(['style' => "display:flex;gap:12px;align-items:flex-start;padding:14px 16px;border-radius:8px;border:1px solid {$c['bd']};background:{$c['bg']};color:{$c['fg']};font-size:14px;"]) }} role="status">
  <div>
    @if($titulo)<p style="font-weight:700;margin:0 0 2px 0;">{{ $titulo }}</p>@endif
    <div>{{ $slot }}</div>
  </div>
</div>