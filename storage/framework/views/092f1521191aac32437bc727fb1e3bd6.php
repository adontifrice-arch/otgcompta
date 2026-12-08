<?php
    $modes = \App\Services\Exports\EtatsPaie::MODES;
    $coupure = fn ($c) => $c >= 1000 ? ($c / 1000).' DT' : $c.' mill.';
    $kc = $client->paie_config ?? [];
    $logoEmp = !empty($kc['afficher_logo']) && !empty($kc['logo']) ? asset('storage/'.$kc['logo']) : null;
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Enveloppes de paie '.$mois]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Enveloppes de paie '.$mois)]); ?>
    <style>@media print { @page { size: A4 portrait; margin: 8mm; } .enveloppe { break-inside: avoid; } }</style>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Enveloppes de paie — '.$periode,'subtitle' => $client->nom,'back' => route('paie.index', ['mois' => $mois])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Enveloppes de paie — '.$periode),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.index', ['mois' => $mois]))]); ?>
        <div class="flex rounded-lg border border-slate-200 p-0.5 text-sm dark:border-slate-700">
            <?php $__currentLoopData = ['' => 'Tous'] + $modes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('paie.enveloppes', ['mois' => $mois, 'mode' => $c ?: null, 'paie' => $paie !== 'normale' ? $paie : null])); ?>" class="rounded-md px-3 py-1 <?php echo e((string) $mode === (string) $c ? 'bg-brand-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'); ?>"><?php echo e($l); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button onclick="window.print()" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Imprimer</button>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?></div>

    <?php if($total): ?>
        <div class="enveloppe mx-auto mb-6 max-w-3xl rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-900 shadow">
            <div class="mb-2 font-bold">Billetage des paiements en espèces — <?php echo e($periode); ?></div>
            <table class="w-full">
                <thead><tr class="border-b border-slate-300 text-left text-xs uppercase text-slate-500"><th class="py-1">Coupure</th><th class="py-1 text-right">Nombre</th><th class="py-1 text-right">Montant</th></tr></thead>
                <?php $__currentLoopData = $total; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-b border-slate-100"><td class="py-0.5"><?php echo e($coupure($c)); ?></td><td class="py-0.5 text-right font-mono"><?php echo e($n); ?></td><td class="py-0.5 text-right font-mono"><?php echo e(tnd($c * $n / 1000, false)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="font-bold"><td class="py-1">Total à retirer</td><td></td><td class="py-1 text-right font-mono"><?php echo e(tnd(array_sum(array_map(fn ($c, $n) => $c * $n, array_keys($total), $total)) / 1000, false)); ?></td></tr>
            </table>
        </div>
    <?php endif; ?>

    <div class="mx-auto grid max-w-3xl gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $E; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="enveloppe rounded-xl border-2 border-dashed border-slate-300 bg-white p-6 text-sm text-slate-900">
                <div class="flex items-start justify-between border-b border-slate-200 pb-3">
                    <div class="flex items-start gap-3"><?php if($logoEmp): ?><img src="<?php echo e($logoEmp); ?>" alt="" class="max-h-10 max-w-20"><?php endif; ?>
                        <div><div class="font-bold"><?php echo e($client->nom); ?></div><div class="text-xs text-slate-500"><?php echo e($client->adresse); ?></div></div></div>
                    <div class="text-right"><div class="text-base font-bold tracking-wide">ENVELOPPE DE PAIE</div><div class="text-slate-600"><?php echo e($x['special'] ?? mois_fr($mois)); ?></div></div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-x-6 gap-y-1">
                    <div><span class="text-slate-500">Salarié :</span> <b><?php echo e($x['nom']); ?></b></div>
                    <div><span class="text-slate-500">Matricule :</span> <?php echo e($x['matricule'] ?: '—'); ?></div>
                    <div><span class="text-slate-500">Fonction :</span> <?php echo e($x['poste'] ?: '—'); ?></div>
                    <div><span class="text-slate-500">Mode de paiement :</span> <?php echo e($modes[$x['mode']] ?? '—'); ?></div>
                    <div><span class="text-slate-500">Salaire brut :</span> <span class="font-mono"><?php echo e(tnd($x['brut'])); ?></span></div>
                    <div><span class="text-slate-500">Retenues :</span> <span class="font-mono"><?php echo e(tnd($x['brut'] - $x['net'])); ?></span></div>
                </div>
                <div class="mt-4 flex items-end justify-between gap-6">
                    <?php if($x['billets']): ?>
                        <table class="text-xs">
                            <tr class="text-slate-500"><td class="pr-3">Coupure</td><?php $__currentLoopData = $x['billets']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="px-1.5 text-center"><?php echo e($coupure($c)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                            <tr><td class="pr-3 text-slate-500">Nombre</td><?php $__currentLoopData = $x['billets']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="px-1.5 text-center font-mono font-semibold"><?php echo e($n); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                        </table>
                    <?php else: ?><div></div><?php endif; ?>
                    <div class="rounded-lg border-2 border-slate-800 px-4 py-2 text-right"><div class="text-xs uppercase text-slate-500">Net à payer</div><div class="font-mono text-xl font-bold"><?php echo e(tnd($x['net'])); ?></div></div>
                </div>
                <div class="mt-6 flex justify-between text-xs text-slate-500"><span>Signature de l’employeur</span><span>Reçu, signature du salarié</span></div>
                <div class="h-10"></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'wallet','title' => 'Aucun salarié à payer']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'wallet','title' => 'Aucun salarié à payer']); ?><?php echo e($mode ? 'Aucun salarié payé par '.mb_strtolower($modes[$mode]).' ce mois-ci.' : 'Aucune paie pour ce mois.'); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/enveloppes.blade.php ENDPATH**/ ?>