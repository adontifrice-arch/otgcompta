<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null]));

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

foreach (array_filter((['title' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title); ?> · <?php echo e($cab['nom'] ?? config('app.name')); ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-[#f3f6f7] font-sans text-slate-800 antialiased">
<div class="grid min-h-screen lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-brand-950 lg:block">
        <div class="absolute -left-24 -top-24 h-96 w-96 rounded-full bg-brand-600/30 blur-3xl"></div>
        <div class="absolute -bottom-32 right-0 h-[28rem] w-[28rem] rounded-full bg-brand-400/20 blur-3xl"></div>
        <div class="relative flex h-full flex-col justify-between p-12 text-white">
            <div class="flex items-center gap-3">
                <div class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 font-bold shadow-lg">AB</div>
                <div><div class="font-semibold"><?php echo e($cab['nom']); ?></div><div class="text-xs text-brand-200/70">Expertise comptable · Audit · Conseil</div></div>
            </div>
            <div>
                <h2 class="max-w-md text-3xl font-semibold leading-tight">Tous les dossiers du cabinet, au même endroit.</h2>
                <p class="mt-4 max-w-md text-brand-100/70">Clients, échéances fiscales, facturation, comptabilité, paie, liasse, déclarations et missions d’audit.</p>
                <div class="mt-8 grid max-w-md grid-cols-3 gap-3 text-xs">
                    <?php $__currentLoopData = ['TVA & retenues', 'Paie CNSS', 'États financiers']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 text-brand-100"><?php echo e($t); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="text-xs italic text-brand-200/50">« <?php echo e($cab['slogan'] ?? ''); ?> »</div>
        </div>
    </div>
    <div class="flex items-center justify-center p-6">
        <div class="w-full max-w-sm">
            <?php if(session('ok')): ?><div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?php echo e(session('ok')); ?></div><?php endif; ?>
            <?php if(session('err')): ?><div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?php echo e(session('err')); ?></div><?php endif; ?>
            <?php echo e($slot); ?>

        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH /var/www/resources/views/components/layouts/guest.blade.php ENDPATH**/ ?>