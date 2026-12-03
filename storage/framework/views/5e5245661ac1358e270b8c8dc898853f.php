<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'subtitle' => null, 'footer' => null]));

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

foreach (array_filter((['title' => null, 'subtitle' => null, 'footer' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'card'])); ?>>
    <?php if($title || $subtitle || isset($header)): ?>
        <div class="card-header">
            <?php if(isset($header)): ?>
                <?php echo e($header); ?>

            <?php else: ?>
                <?php if($title): ?><div class="card-title"><?php echo e($title); ?></div><?php endif; ?>
                <?php if($subtitle): ?><div class="card-subtitle"><?php echo e($subtitle); ?></div><?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="card-body">
        <?php echo e($slot); ?>

    </div>

    <?php if($footer || isset($footerSlot)): ?>
        <div class="px-5 py-3 border-t border-app-border"><?php echo e($footer ?? $footerSlot); ?></div>
    <?php endif; ?>
</div>
<?php /**PATH C:\laragon-2\www\PINJAMbarang\resources\views/components/card.blade.php ENDPATH**/ ?>