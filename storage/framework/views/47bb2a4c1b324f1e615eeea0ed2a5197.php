<div class="card overflow-x-auto print-area">
    <table class="tbl min-w-[900px]">
        <thead>
            <tr><th rowspan="2">Compte</th><th rowspan="2">Libellé</th><th colspan="2" class="!text-center">Report à nouveau</th><th colspan="2" class="!text-center">Mouvements</th><th colspan="2" class="!text-center">Soldes</th></tr>
            <tr><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Débiteur</th><th class="text-right">Créditeur</th></tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $B; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if($lien ?? true): ?>
                
                <?php $gl = route('compta.index', ['tab' => 'gl', 'annee' => $annee, 'compte' => $b['compte'], 'exact' => ($exact ?? true) ? 1 : 0]); ?>
                <tr class="cursor-pointer hover:bg-brand-50/60 dark:hover:bg-slate-800/40" ondblclick="window.location = <?php echo e(\Illuminate\Support\Js::from($gl)); ?>" title="Double-clic : grand livre du compte <?php echo e($b['compte']); ?>"><td class="font-mono text-xs"><a href="<?php echo e($gl); ?>" class="hover:underline"><?php echo e($b['compte']); ?></a></td><td><?php echo e($b['libelle']); ?></td><?php $__currentLoopData = ['rd','rc','md','mc','sd','sc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(n3($b[$k])); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            <?php else: ?>
                <tr><td class="font-mono text-xs"><?php echo e($b['compte']); ?></td><td><?php echo e($b['libelle']); ?></td><?php $__currentLoopData = ['rd','rc','md','mc','sd','sc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(n3($b[$k])); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="8"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'book','title' => 'Aucune écriture comptabilisée sur '.e($annee).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'book','title' => 'Aucune écriture comptabilisée sur '.e($annee).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr> <?php endif; ?>
        </tbody>
        <?php if(count($B)): ?>
        <tfoot class="border-t-2 border-slate-300"><tr><td colspan="2">Totaux</td><?php $__currentLoopData = ['rd','rc','md','mc','sd','sc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(tnd($T[$k], false)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></tfoot>
        <?php endif; ?>
    </table>
    <?php if(count($B)): ?>
        <?php $pr = collect($B)->filter(fn($b) => $b['compte'][0] === '7')->sum(fn($b) => $b['mc'] - $b['md']); $ch = collect($B)->filter(fn($b) => $b['compte'][0] === '6')->sum(fn($b) => $b['md'] - $b['mc']);
             $ok = abs($T['md'] - $T['mc']) < .001 && abs($T['sd'] - $T['sc']) < .001; ?>
        <div class="flex flex-wrap items-center gap-6 border-t border-slate-100 px-5 py-4 text-sm dark:border-slate-800">
            <span>Produits (classe 7) : <b class="font-mono"><?php echo e(tnd($pr)); ?></b></span><span>Charges (classe 6) : <b class="font-mono"><?php echo e(tnd($ch)); ?></b></span>
            <span>Résultat : <b class="font-mono <?php echo e($pr - $ch >= 0 ? 'text-emerald-600' : 'text-rose-600'); ?>"><?php echo e(tnd($pr - $ch)); ?></b> (<?php echo e($pr - $ch >= 0 ? 'bénéfice' : 'perte'); ?>)</span>
            <span class="ml-auto <?php echo e($ok ? 'badge-green' : 'badge-red'); ?>"><?php echo e($ok ? 'Balance équilibrée' : 'Balance déséquilibrée'); ?></span>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/compta/_balance.blade.php ENDPATH**/ ?>