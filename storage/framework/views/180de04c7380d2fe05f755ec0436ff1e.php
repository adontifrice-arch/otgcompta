<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['titre', 'numero' => null, 'sig' => null, 'landscape' => false]));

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

foreach (array_filter((['titre', 'numero' => null, 'sig' => null, 'landscape' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'print-area mx-auto rounded-2xl border border-slate-200 bg-white p-10 text-[13px] text-slate-900 shadow-xl shadow-slate-900/5 '.($landscape ? 'max-w-6xl' : 'max-w-4xl')])); ?>>
    <div class="flex items-start justify-between gap-6 border-b-2 border-brand-600 pb-5">
        <div>
            <?php if(!empty($cab['logo'])): ?><img src="<?php echo e(asset('storage/'.$cab['logo'])); ?>" alt="" class="mb-2 max-h-16 max-w-48"><?php endif; ?>
            <div class="text-lg font-bold text-brand-800"><?php echo e($cab['nom']); ?></div>
            <div class="mt-1 space-y-0.5 text-xs text-slate-600">
                <?php if($cab['adresse']): ?><div><?php echo e($cab['adresse']); ?></div><?php endif; ?>
                <?php if($cab['mf']): ?><div>Matricule fiscal : <?php echo e($cab['mf']); ?></div><?php endif; ?>
                <?php if($cab['telephone'] || $cab['email']): ?><div><?php echo e($cab['telephone']); ?> <?php echo e($cab['email'] ? ' · '.$cab['email'] : ''); ?></div><?php endif; ?>
            </div>
        </div>
        <div class="text-right">
            <div class="text-2xl font-bold tracking-wide text-slate-800"><?php echo e($titre); ?></div>
            <?php if($numero): ?><div class="mt-1 font-mono text-sm text-slate-600">N° <?php echo e($numero); ?></div><?php endif; ?>
        </div>
    </div>
    <div class="py-6"><?php echo e($slot); ?></div>
    <?php if($sig): ?>
        <div class="mt-8 grid grid-cols-2 gap-8 text-xs text-slate-500">
            <div><div class="mb-1"><?php echo e($sig); ?></div><div class="h-20 rounded-lg border border-slate-300"></div></div>
            <div><div class="mb-1">Signature et cachet du cabinet</div><div class="h-20 rounded-lg border border-slate-300"></div></div>
        </div>
    <?php endif; ?>
    <div class="mt-8 border-t border-slate-200 pt-3 text-center text-xs italic text-slate-500"><?php echo e($cab['slogan']); ?></div>
</div>
<?php /**PATH /var/www/resources/views/components/doc-sheet.blade.php ENDPATH**/ ?>