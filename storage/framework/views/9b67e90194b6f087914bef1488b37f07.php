
<?php
    $lien ??= true;
    $sens = fn ($v) => abs($v) < 0.0005 ? '' : ($v > 0 ? ' D' : ' C');
?>
<div class="card overflow-x-auto print-area">
    <table class="tbl min-w-[860px]">
        <thead><tr><th class="w-24">Date</th><th class="w-14">Jnl</th><th>Libellé</th><th class="w-32 text-right">Débit</th><th class="w-32 text-right">Crédit</th><th class="w-36 text-right">Solde</th></tr></thead>
        <?php $__empty_1 = true; $__currentLoopData = $GLA['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tbody>
                <tr class="bg-slate-100 dark:bg-slate-800/60"><td colspan="6" class="font-semibold uppercase"><?php echo e($s['titre']); ?></td></tr>
                <?php $__currentLoopData = $s['comptes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="bg-slate-50 dark:bg-slate-800/30"><td colspan="6" class="font-semibold"><span class="font-mono"><?php echo e($c['compte']); ?></span> <?php echo e($c['libelle']); ?></td></tr>
                    <tr class="text-slate-500"><td>01/01/<?php echo e($annee); ?></td><td></td><td class="italic">Report à nouveau</td><td></td><td></td><td class="num"><?php echo e(tnd(abs($c['report']), false)); ?><?php echo e($sens($c['report'])); ?></td></tr>
                    <?php $__currentLoopData = $c['mouvements']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($lien): ?>
                            <?php $fiche = route('compta.ecritures.show', [$m['ecriture_id'], 'retour' => request()->fullUrl()]); ?>
                            <tr class="cursor-pointer hover:bg-brand-50/60 dark:hover:bg-slate-800/40" ondblclick="window.location = <?php echo e(\Illuminate\Support\Js::from($fiche)); ?>" title="Double-clic : ouvrir l’écriture">
                                <td><?php echo e(dfr($m['date'])); ?></td><td><?php echo e($m['journal']); ?></td><td><a href="<?php echo e($fiche); ?>" class="hover:underline"><?php echo e($m['libelle']); ?></a></td>
                        <?php else: ?>
                            <tr><td><?php echo e(dfr($m['date'])); ?></td><td><?php echo e($m['journal']); ?></td><td><?php echo e($m['libelle']); ?></td>
                        <?php endif; ?>
                            <td class="num"><?php echo e(n3($m['debit'])); ?></td><td class="num"><?php echo e(n3($m['credit'])); ?></td><td class="num"><?php echo e(tnd(abs($m['solde']), false)); ?><?php echo e($sens($m['solde'])); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b-2 border-slate-200 font-medium dark:border-slate-700"><td colspan="3" class="text-right">Total <?php echo e($c['compte']); ?></td><td class="num"><?php echo e(tnd($c['debit'], false)); ?></td><td class="num"><?php echo e(tnd($c['credit'], false)); ?></td><td class="num"><?php echo e(tnd(abs($c['solde']), false)); ?><?php echo e($sens($c['solde'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="font-semibold"><td colspan="3" class="text-right">Total <?php echo e(mb_strtolower($s['titre'])); ?></td><td class="num"><?php echo e(tnd($s['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($s['T']['credit'], false)); ?></td><td class="num"><?php echo e(tnd(abs($s['T']['solde']), false)); ?><?php echo e($sens($s['T']['solde'])); ?></td></tr>
            </tbody>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tbody><tr><td colspan="6"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun compte de tiers mouvementé sur '.e($annee).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun compte de tiers mouvementé sur '.e($annee).'']); ?>
<?php echo $__env->renderComponent(); ?>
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
        <?php if($GLA['sections']): ?>
            <tfoot class="border-t-2 border-slate-300"><tr><td colspan="3">Total général</td><td class="num"><?php echo e(tnd($GLA['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($GLA['T']['credit'], false)); ?></td><td class="num"><?php echo e(tnd(abs($GLA['T']['solde']), false)); ?><?php echo e($sens($GLA['T']['solde'])); ?></td></tr></tfoot>
        <?php endif; ?>
    </table>
    <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800">Solde : D débiteur, C créditeur. Les mouvements de l’exercice s’ajoutent au report au 1er janvier.</p>
</div>
<?php /**PATH /var/www/resources/views/compta/_grand-livre-aux.blade.php ENDPATH**/ ?>