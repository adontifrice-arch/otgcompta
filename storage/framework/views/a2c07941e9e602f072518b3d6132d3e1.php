
<?php $autorise = \App\Services\Ecritures::autorise(auth()->user()); ?>
<div class="mb-3 text-sm text-slate-500">Les écritures supprimées n’entrent plus dans le journal, la balance, le grand livre ni les déclarations. Elles restent ici et peuvent être restaurées<?php echo e($autorise ? '' : ' par le chef comptable ou un collaborateur autorisé'); ?>. Double-cliquez sur une ligne pour consulter l’écriture.</div>
<div class="card overflow-x-auto">
    <table class="tbl">
        <thead><tr><th>Supprimée le</th><th>Par</th><th>Motif</th><th>Date</th><th>Jnl</th><th>Libellé</th><th class="text-right">Montant</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $supprimees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $fiche = route('compta.ecritures.show', [$e, 'retour' => request()->fullUrl()]); ?>
            <tr class="cursor-pointer hover:bg-brand-50/60 dark:hover:bg-slate-800/40" ondblclick="if (! event.target.closest('a, button, form')) window.location = <?php echo e(\Illuminate\Support\Js::from($fiche)); ?>" title="Double-clic : consulter l’écriture">
                <td class="whitespace-nowrap"><?php echo e($e->deleted_at->format('d/m/Y H:i')); ?></td>
                <td class="text-xs"><?php echo e($e->supprimePar?->name ?? '—'); ?></td>
                <td class="max-w-[14rem] text-xs text-slate-500"><?php echo e($e->motif_suppression ?: '—'); ?></td>
                <td class="whitespace-nowrap"><?php echo e(dfr($e->date)); ?></td>
                <td><span class="badge-gray"><?php echo e($e->journal); ?></span></td>
                <td><a href="<?php echo e($fiche); ?>" class="hover:underline"><?php echo e($e->libelle); ?></a><?php if($e->source): ?><div class="text-xs text-slate-400"><?php echo e($e->origine()); ?></div><?php endif; ?></td>
                <td class="num"><?php echo e(tnd($e->lignes->sum('debit'), false)); ?></td>
                <td class="whitespace-nowrap text-right">
                    <a href="<?php echo e($fiche); ?>" class="btn-icon" title="Consulter"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'eye','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'eye','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
                    <?php if($autorise): ?><form method="POST" action="<?php echo e(route('compta.ecritures.restaurer', $e)); ?>" class="inline"><?php echo csrf_field(); ?><button class="btn-success btn-sm">Restaurer</button></form><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'trash','title' => 'Aucune pièce supprimée']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'trash','title' => 'Aucune pièce supprimée']); ?>Les écritures supprimées depuis le journal ou le grand livre apparaîtront ici. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4"><?php echo e($supprimees->links()); ?></div>
<?php /**PATH /var/www/resources/views/compta/_supprimees.blade.php ENDPATH**/ ?>