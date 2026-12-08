
<?php
    $lien ??= true;
    $tr = \App\Services\Echeancier::TRANCHES;
    $nb = count($tr) + 4;
?>
<div class="card overflow-x-auto print-area">
    <table class="tbl min-w-[1000px] text-sm">
        <thead><tr><th>Tiers</th><?php if($detail): ?><th>Échéance</th><?php endif; ?> <?php $__currentLoopData = $tr; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="text-right <?php echo e(str_starts_with($k, 'echu') ? 'text-rose-700' : ''); ?>"><?php echo e($l); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><th class="text-right">Non affecté</th><th class="text-right">Total</th></tr></thead>
        <?php $__empty_1 = true; $__currentLoopData = $ECH['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tbody>
                <tr class="bg-slate-100 dark:bg-slate-800/60"><td colspan="<?php echo e($nb + ($detail ? 1 : 0)); ?>" class="font-semibold uppercase"><?php echo e($s['titre']); ?> <span class="text-xs font-normal normal-case text-slate-500">· délai de paiement <?php echo e($s['delai']); ?> j</span></td></tr>
                <?php $__currentLoopData = $s['tiers']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($detail): ?>
                        <tr class="bg-slate-50 dark:bg-slate-800/30"><td colspan="<?php echo e($nb + 1); ?>" class="font-semibold"><span class="font-mono"><?php echo e($t['compte']); ?></span> <?php echo e($t['libelle']); ?></td></tr>
                        <?php $__currentLoopData = $t['pieces']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="pl-6"><?php echo e(dfr($p['date'])); ?> · <?php if($lien): ?><a href="<?php echo e(route('compta.ecritures.show', [$p['ecriture_id'], 'retour' => request()->fullUrl()])); ?>" class="hover:underline"><?php echo e($p['libelle']); ?></a><?php else: ?><?php echo e($p['libelle']); ?><?php endif; ?></td>
                                <td><?php echo e($p['echeance'] ? dfr($p['echeance']) : ''); ?><?php if($p['retard']): ?><span class="ml-1 text-xs text-rose-700">+<?php echo e($p['retard']); ?> j</span><?php endif; ?></td>
                                <?php $__currentLoopData = array_keys($tr); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e($p['tranche'] === $k ? n3($p['montant']) : ''); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <td class="num"><?php echo e($p['tranche'] === 'non_affecte' ? n3($p['montant']) : ''); ?></td><td class="num"><?php echo e(n3($p['montant'])); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                    <tr class="<?php echo e($detail ? 'border-b-2 border-slate-200 font-medium dark:border-slate-700' : ''); ?>">
                        <td><?php if($detail): ?><span class="pl-6">Total <?php echo e($t['compte']); ?></span><?php else: ?><span class="font-mono text-xs"><?php echo e($t['compte']); ?></span> <?php echo e($t['libelle']); ?><?php endif; ?></td><?php if($detail): ?><td></td><?php endif; ?>
                        <?php $__currentLoopData = array_keys($tr); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num <?php echo e(str_starts_with($k, 'echu') && $t[$k] > 0 ? 'text-rose-700' : ''); ?>"><?php echo e(n3($t[$k])); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td class="num"><?php echo e(n3($t['non_affecte'])); ?></td><td class="num font-semibold"><?php echo e(n3($t['total'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-t-2 border-slate-300 font-semibold"><td>Total <?php echo e(mb_strtolower($s['titre'])); ?></td><?php if($detail): ?><td></td><?php endif; ?>
                    <?php $__currentLoopData = array_keys($tr); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(tnd($s['T'][$k], false)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(tnd($s['T']['non_affecte'], false)); ?></td><td class="num"><?php echo e(tnd($s['T']['total'], false)); ?></td></tr>
            </tbody>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tbody><tr><td colspan="<?php echo e($nb + 1); ?>"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'check','title' => 'Aucune pièce en attente de règlement au '.e(dfr($dateEch)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'check','title' => 'Aucune pièce en attente de règlement au '.e(dfr($dateEch)).'']); ?>Les pièces des comptes de tiers sont toutes lettrées. <?php echo $__env->renderComponent(); ?>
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
    </table>
    <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800">Pièces non lettrées au <?php echo e(dfr($dateEch)); ?>, dans le sens du compte : ce que doivent les clients, ce qui est dû aux fournisseurs et au personnel. « Non affecté » : règlements, avances ou avoirs non encore lettrés avec une pièce.</p>
</div>
<?php /**PATH /var/www/resources/views/compta/_echeancier.blade.php ENDPATH**/ ?>