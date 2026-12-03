<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['notification']));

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

foreach (array_filter((['notification']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $data = is_array($notification->data) ? $notification->data : json_decode($notification->data ?? '[]', true);
    $title = $data['title'] ?? 'Notifikasi';
    $message = $data['message'] ?? ($data['body'] ?? '');
    $unread = $notification->read_at === null;
?>

<div class="notif-item <?php echo e($attributes->get('class')); ?>">
    <span class="notif-item-dot <?php echo e($unread ? 'unread' : 'read'); ?>"></span>
    <div class="flex-1">
        <div class="notif-item-text">
            <span class="font-semibold"><?php echo e($title); ?></span>
            <?php if($message): ?> — <?php echo e($message); ?> <?php endif; ?>
        </div>
        <div class="notif-item-time"><?php echo e($notification->created_at?->diffForHumans()); ?></div>
    </div>
    <?php echo e($slot); ?>

</div>
<?php /**PATH C:\laragon-2\www\PINJAMbarang\resources\views/components/notification.blade.php ENDPATH**/ ?>