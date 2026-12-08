
<?php
    $lien ??= true;
    $gl = fn ($c, $exact = true) => route('compta.index', ['tab' => 'gl', 'annee' => $annee, 'compte' => $c, 'exact' => $exact ? 1 : 0]);
    $cpt = fn ($c, $exact = true) => $lien ? '<a href="'.e($gl($c, $exact)).'" class="hover:underline">'.e($c).'</a>' : e($c);
?>

<?php if($vue === 'generale'): ?>
    <?php echo $__env->make('compta._balance', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php elseif($vue === 'centralisee'): ?>
    <?php echo $__env->make('compta._balance', ['exact' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <p class="mt-2 text-xs text-slate-500">Comptes regroupés sur leurs <?php echo e($niveau); ?> premiers chiffres : reports et mouvements additionnés, solde net du groupe. Double-clic : grand livre du groupe.</p>

<?php elseif($vue === 'auxiliaire'): ?>
    <div class="card overflow-x-auto print-area">
        <table class="tbl min-w-[900px]">
            <thead>
                <tr><th rowspan="2">Compte</th><th rowspan="2">Tiers</th><th colspan="2" class="!text-center">Report à nouveau</th><th colspan="2" class="!text-center">Mouvements</th><th colspan="2" class="!text-center">Soldes</th></tr>
                <tr><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Débiteur</th><th class="text-right">Créditeur</th></tr>
            </thead>
            <?php $__empty_1 = true; $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tbody>
                    <tr class="bg-slate-50 dark:bg-slate-800/40"><td colspan="8" class="font-semibold"><?php echo e($s['titre']); ?></td></tr>
                    <?php $__currentLoopData = $s['lignes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr <?php if($lien): ?> class="cursor-pointer hover:bg-brand-50/60 dark:hover:bg-slate-800/40" ondblclick="window.location = <?php echo e(\Illuminate\Support\Js::from($gl($b['compte']))); ?>" <?php endif; ?>>
                            <td class="font-mono text-xs"><?php echo $cpt($b['compte']); ?></td><td><?php echo e($b['libelle']); ?></td><?php $__currentLoopData = ['rd','rc','md','mc','sd','sc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(n3($b[$k])); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t border-slate-300 font-semibold"><td></td><td>Total <?php echo e(mb_strtolower($s['titre'])); ?></td><?php $__currentLoopData = ['rd','rc','md','mc','sd','sc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(tnd($s['T'][$k], false)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                </tbody>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tbody><tr><td colspan="8"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun compte de tiers (40, 41, 42) mouvementé sur '.e($annee).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun compte de tiers (40, 41, 42) mouvementé sur '.e($annee).'']); ?>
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
            <?php if($sections): ?>
                <tfoot class="border-t-2 border-slate-300"><tr><td colspan="2">Totaux des comptes de tiers</td><?php $__currentLoopData = ['rd','rc','md','mc','sd','sc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(tnd($T[$k], false)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></tfoot>
            <?php endif; ?>
        </table>
    </div>

<?php elseif($vue === 'comparative'): ?>
    <div class="card overflow-x-auto print-area">
        <table class="tbl min-w-[900px]">
            <thead>
                <tr><th rowspan="2">Compte</th><th rowspan="2">Libellé</th><th colspan="2" class="!text-center">Solde <?php echo e($annee); ?></th><th colspan="2" class="!text-center">Solde <?php echo e($annee - 1); ?></th><th colspan="2" class="!text-center">Variation</th></tr>
                <tr><th class="text-right">Débiteur</th><th class="text-right">Créditeur</th><th class="text-right">Débiteur</th><th class="text-right">Créditeur</th><th class="text-right">Montant</th><th class="text-right">%</th></tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $C; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr <?php if($lien): ?> class="cursor-pointer hover:bg-brand-50/60 dark:hover:bg-slate-800/40" ondblclick="window.location = <?php echo e(\Illuminate\Support\Js::from($gl($c['compte']))); ?>" <?php endif; ?>>
                    <td class="font-mono text-xs"><?php echo $cpt($c['compte']); ?></td><td><?php echo e($c['libelle']); ?></td>
                    <?php $__currentLoopData = ['nd','nc','pd','pc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(n3($c[$k])); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <td class="num <?php echo e($c['var'] > 0 ? 'text-emerald-700' : ($c['var'] < 0 ? 'text-rose-700' : '')); ?>"><?php echo e(n3($c['var'])); ?></td>
                    <td class="num"><?php echo e($c['pct'] === null ? '—' : number_format($c['pct'], 1, ',', ' ').' %'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="8"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'book','title' => 'Aucun solde sur '.e($annee).' ni sur '.e($annee - 1).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'book','title' => 'Aucun solde sur '.e($annee).' ni sur '.e($annee - 1).'']); ?>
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
            <?php if($C): ?>
                <tfoot class="border-t-2 border-slate-300"><tr><td colspan="2">Totaux</td><?php $__currentLoopData = ['nd','nc','pd','pc']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(tnd($T[$k], false)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><td colspan="2"></td></tr></tfoot>
            <?php endif; ?>
        </table>
        <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800">Variation = solde <?php echo e($annee); ?> − solde <?php echo e($annee - 1); ?>, en sens débiteur (positive : solde débiteur en hausse ou créditeur en baisse). Les comptes de charges et de produits <?php echo e($annee - 1); ?> sont ceux de l’exercice <?php echo e($annee - 1); ?>.</p>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/compta/_balance-vue.blade.php ENDPATH**/ ?>