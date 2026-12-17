@props(['label' => null, 'for' => null, 'erro' => null, 'ajuda' => null, 'obrigatorio' => false, 'opcional' => false])
<div {{ $attributes->except(['label','for','erro','ajuda','obrigatorio','opcional'])->merge(['class' => 'campo']) }}>
    @if ($label)
        <label @if($for) for="{{ $for }}" @endif class="campo-label">
            {{ $label }}
            @if ($obrigatorio)
                <span class="campo-obrigatorio" aria-hidden="true">*</span>
                <span class="sr-only">(obrigatório)</span>
            @elseif ($opcional)
                <span class="campo-opcional">(opcional)</span>
            @endif
        </label>
    @endif
    {{ $slot }}
    @if ($ajuda)
        <p class="campo-ajuda" @if($for) id="{{ $for }}-ajuda" @endif>{{ $ajuda }}</p>
    @endif
    @if ($erro)
        <p class="campo-erro" role="alert" @if($for) id="{{ $for }}-erro" @endif>
            <span class="campo-erro-icone" aria-hidden="true">!</span>
            <span><span class="sr-only">Erro: </span>{{ $erro }}</span>
        </p>
    @endif
</div>
