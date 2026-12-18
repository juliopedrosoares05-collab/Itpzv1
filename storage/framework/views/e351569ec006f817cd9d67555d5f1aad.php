<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['variante' => 'principal', 'tipo' => 'button', 'href' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['variante' => 'principal', 'tipo' => 'button', 'href' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
  $base = 'inline-flex items-center justify-center gap-2 font-semibold text-sm transition';
  $style = match($variante) {
    'principal' => 'background:var(--marca);color:var(--marca-texto);border:1px solid var(--marca);border-radius:8px;padding:10px 16px;min-height:44px;',
    'secundario' => 'background:transparent;color:var(--texto);border:1.5px solid var(--borda);border-radius:8px;padding:10px 16px;min-height:44px;',
    'perigo' => 'background:var(--erro-t);color:var(--marca-texto);border:1px solid var(--erro-t);border-radius:8px;padding:10px 16px;min-height:44px;',
    default => 'background:var(--marca);color:var(--marca-texto);border:1px solid var(--marca);border-radius:8px;padding:10px 16px;min-height:44px;',
  };
  $class = $base;
?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($href): ?>
  <a href="<?php echo e($href); ?>" <?php echo e($attributes->merge(['class' => $class, 'style' => $style])); ?>><?php echo e($slot); ?></a>
<?php else: ?>
  <button type="<?php echo e($tipo); ?>" <?php echo e($attributes->merge(['class' => $class, 'style' => $style])); ?>><?php echo e($slot); ?></button>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/components/botao.blade.php ENDPATH**/ ?>