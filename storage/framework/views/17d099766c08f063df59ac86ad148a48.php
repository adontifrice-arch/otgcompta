
<?php
    $anneeRep = (int) (request('annee') ?: substr($mois, 0, 4));
    $nb = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
    $jj = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ',');
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Saisie des congés antérieurs</h2>
</div>
<form method="POST" action="<?php echo e(route('paie.conges.anterieurs')); ?>" class="card overflow-x-auto"><?php echo csrf_field(); ?>
    <div class="card-b flex flex-wrap items-center gap-3 text-sm">
        <label class="font-semibold">Jours restant dus au 1er janvier</label>
        <input type="number" name="annee" value="<?php echo e($anneeRep); ?>" min="1990" max="2100" class="input-sm w-24" required>
        <span class="text-xs text-slate-400">Saisissez le reliquat de congés de chaque salarié à cette date (années précédentes cumulées). Les années suivantes sont calculées par la paie.</span>
    </div>
    <table class="tbl text-sm">
        <thead><tr><th>Mat.</th><th>Salarié</th><th>Embauche</th><th class="text-right">Acquis / mois</th><th class="text-right">Report saisi</th><th class="w-36 text-right">Jours au 1er janvier</th><th class="text-right">Solde à fin <?php echo e(mois_fr($mois)); ?></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $salaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $c = \App\Services\PaieCalc::soldeConges($e, $mois); ?>
            <tr><td class="font-mono text-xs"><?php echo e($e->matricule); ?></td><td class="font-medium"><?php echo e($e->nomComplet()); ?></td><td><?php echo e($e->date_embauche?->format('d/m/Y') ?? '—'); ?></td>
                <td class="num"><?php echo e($jj($e->conges_acquis)); ?></td>
                <td class="num text-xs text-slate-500"><?php echo e($e->conges_report !== null ? $jj($e->conges_report).' j au 01/01/'.$e->conges_report_annee : '—'); ?></td>
                <td><input type="number" step="0.5" name="report[<?php echo e($e->id); ?>]" value="<?php echo e((int) $e->conges_report_annee === $anneeRep ? $nb($e->conges_report) : ''); ?>" class="input-sm ml-auto w-28 text-right"></td>
                <td class="num font-semibold"><?php echo e($jj($c['reste'])); ?> j</td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="7"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun salarié']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun salarié']); ?>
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
    </table>
    <div class="flex justify-end border-t border-slate-100 p-4 dark:border-slate-800"><button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Enregistrer</button></div>
</form>
<?php /**PATH /var/www/resources/views/paie/_conges_anterieurs.blade.php ENDPATH**/ ?>