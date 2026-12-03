<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status' => null, 'label' => null, 'color' => null]));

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

foreach (array_filter((['status' => null, 'label' => null, 'color' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $map = [
        'tersedia' => 'green', 'selesai' => 'green', 'aktif' => 'green', 'active' => 'green', 'approved' => 'green',
        'admin' => 'navy', 'guru' => 'navy',
        'dipinjam' => 'blue', 'user' => 'blue', 'siswa' => 'blue', 'unread' => 'blue',
        'menunggu' => 'amber', 'warning' => 'amber',
        'arsip' => 'gray', 'nonaktif' => 'gray', 'inactive' => 'gray', 'read' => 'gray', 'archived' => 'gray',
        'ditolak' => 'red', 'rusak' => 'red', 'danger' => 'red',
    ];

    $key = $status ? strtolower((string) $status) : null;
    $resolved = $color ?? ($key ? ($map[$key] ?? 'gray') : 'gray');
    $text = $label ?? ($status !== null ? ucfirst(str_replace('_', ' ', (string) $status)) : $slot);
?>

<span <?php echo e($attributes->merge(['class' => 'badge badge-'.$resolved])); ?>>
    <?php echo e($text ?: $slot); ?>

</span>
<?php /**PATH C:\laragon-2\www\PINJAMbarang\resources\views/components/badge.blade.php ENDPATH**/ ?>