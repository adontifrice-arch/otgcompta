<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label' => null, 'name', 'type' => 'text', 'value' => null, 'span' => null, 'hint' => null]));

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

foreach (array_filter((['label' => null, 'name', 'type' => 'text', 'value' => null, 'span' => null, 'hint' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="<?php echo e($span); ?>">
    <?php if($label): ?><label class="label" for="f-<?php echo e($name); ?>"><?php echo e($label); ?></label><?php endif; ?>
    <?php if($type === 'textarea'): ?>
        <textarea id="f-<?php echo e($name); ?>" name="<?php echo e($name); ?>" <?php echo e($attributes->merge(['class' => 'input', 'rows' => 3])); ?>><?php echo e(old($name, $value)); ?></textarea>
    <?php else: ?>
        <input id="f-<?php echo e($name); ?>" type="<?php echo e($type); ?>" name="<?php echo e($name); ?>" value="<?php echo e(old($name, $value)); ?>" <?php echo e($attributes->merge(['class' => 'input'])); ?>>
    <?php endif; ?>
    <?php if($hint): ?><p class="mt-1 text-xs text-slate-400"><?php echo e($hint); ?></p><?php endif; ?>
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH /var/www/resources/views/components/field.blade.php ENDPATH**/ ?>