
<?php
    $lien ??= true;
    $sens = fn ($v) => tnd(abs($v), false).(abs($v) < 0.0005 ? '' : ($v > 0 ? ' D' : ' C'));
?>
<div class="card overflow-x-auto print-area">
    <table class="tbl min-w-[820px]">
        <thead><tr><th class="w-24">Date</th><th class="w-14">Jnl</th><th>Libellé</th><th class="w-32 text-right">Débit</th><th class="w-32 text-right">Crédit</th><th class="w-36 text-right">Solde non lettré</th></tr></thead>
        <?php $__empty_1 = true; $__currentLoopData = $NL['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tbody>
                <tr class="bg-slate-100 dark:bg-slate-800/60"><td colspan="6" class="font-semibold uppercase"><?php echo e($s['titre']); ?></td></tr>
                <?php $__currentLoopData = $s['comptes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="bg-slate-50 dark:bg-slate-800/30"><td colspan="6" class="font-semibold">
                        <?php if($lien): ?><a href="<?php echo e(route('compta.index', ['tab' => 'gl', 'annee' => substr($dateNL, 0, 4), 'compte' => $c['compte'], 'exact' => 1, 'lettrage' => 'non'])); ?>" class="hover:underline" title="Lettrer ce compte"><span class="font-mono"><?php echo e($c['compte']); ?></span> <?php echo e($c['libelle']); ?></a>
                        <?php else: ?><span class="font-mono"><?php echo e($c['compte']); ?></span> <?php echo e($c['libelle']); ?><?php endif; ?></td></tr>
                    <?php $__currentLoopData = $c['lignes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><td><?php echo e(dfr($l['date'])); ?></td><td><?php echo e($l['journal']); ?></td>
                            <td><?php if($lien): ?><a href="<?php echo e(route('compta.ecritures.show', [$l['ecriture_id'], 'retour' => request()->fullUrl()])); ?>" class="hover:underline"><?php echo e($l['libelle']); ?></a><?php else: ?><?php echo e($l['libelle']); ?><?php endif; ?></td>
                            <td class="num"><?php echo e(n3($l['debit'])); ?></td><td class="num"><?php echo e(n3($l['credit'])); ?></td><td></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b-2 border-slate-200 font-medium dark:border-slate-700"><td colspan="3" class="text-right">Total <?php echo e($c['compte']); ?></td><td class="num"><?php echo e(tnd($c['debit'], false)); ?></td><td class="num"><?php echo e(tnd($c['credit'], false)); ?></td><td class="num"><?php echo e($sens($c['solde'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="font-semibold"><td colspan="3" class="text-right">Total <?php echo e(mb_strtolower($s['titre'])); ?></td><td class="num"><?php echo e(tnd($s['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($s['T']['credit'], false)); ?></td><td class="num"><?php echo e($sens($s['T']['solde'])); ?></td></tr>
            </tbody>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tbody><tr><td colspan="6"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'check','title' => 'Aucune ligne non lettrée au '.e(dfr($dateNL)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'check','title' => 'Aucune ligne non lettrée au '.e(dfr($dateNL)).'']); ?>Tous les comptes de tiers sont lettrés. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr></tbody>
        <?php endif; ?>
        <?php if($NL['sections']): ?>
            <tfoot class="border-t-2 border-slate-300"><tr><td colspan="3">Total général</td><td class="num"><?php echo e(tnd($NL['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($NL['T']['credit'], false)); ?></td><td class="num"><?php echo e($sens($NL['T']['solde'])); ?></td></tr></tfoot>
        <?php endif; ?>
    </table>
    <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800">Lignes des comptes de tiers non lettrées au <?php echo e(dfr($dateNL)); ?> (une ligne lettrée après cette date y figure). Solde : D débiteur, C créditeur.</p>
</div>
<?php /**PATH /var/www/resources/views/compta/_non-lettres.blade.php ENDPATH**/ ?>