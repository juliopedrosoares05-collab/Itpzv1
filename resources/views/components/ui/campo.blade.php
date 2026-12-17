@props(['label' => null, 'for' => null, 'erro' => null, 'ajuda' => null, 'obrigatorio' => false])

<div {{ $attributes->except(['label','for','erro','ajuda','obrigatorio'])->merge(['class' => 'field']) }}>
    @if ($label)
        <label @if($for) for="{{ $for }}" @endif class="field-label">
            {{ $label }}
            @if ($obrigatorio)
                <span class="req" aria-hidden="true">*</span>
                <span class="sr-only">(obrigatório)</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if ($ajuda)
        <p class="field-hint">{{ $ajuda }}</p>
    @endif

    @if ($erro)
        <p class="field-error">{{ $erro }}</p>
    @endif
</div>