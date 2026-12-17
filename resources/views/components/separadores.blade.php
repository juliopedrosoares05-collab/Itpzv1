@props(['itens' => [], 'ativo' => null])
<div {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>
  @foreach($itens as $chave => $label)
    @php $isAtivo = (string)$ativo === (string)$chave; @endphp
    <a href="{{ request()->fullUrlWithQuery(['estado' => $chave, 'page' => null]) }}"
       style="display:inline-flex;align-items:center;padding:8px 14px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;border:1px solid {{ $isAtivo ? 'var(--verde)' : 'var(--borda)' }};background:{{ $isAtivo ? 'var(--verde)' : 'var(--superficie)' }};color:{{ $isAtivo ? 'var(--marca-texto)' : 'var(--texto)' }};">
      {{ $label }}
    </a>
  @endforeach
</div>