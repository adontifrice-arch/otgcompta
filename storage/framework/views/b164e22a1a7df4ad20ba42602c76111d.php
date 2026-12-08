
<?php
    $liste = \App\Models\Acompte::with('salarie')->where('client_id', $client->id)->where('mois', $mois)->orderByDesc('date')->get();
    $actifs = $salaries->filter(fn ($e) => \App\Services\PaieCalc::payeLeMois($e, $mois));
    $modes = \App\Models\Salarie::MODES;
    $paieClose = $paie && $paie->statut !== 'brouillon';
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Saisie des acomptes — retenus sur la paie de <?php echo e(mois_fr($mois)); ?></h2>
    <span class="text-xs text-slate-500">Changez de mois avec la période de la barre d’outils.</span>
</div>

<?php if($nouveau = $liste->firstWhere('id', session('recu_acompte')) ?? (session('recu_acompte') ? \App\Models\Acompte::with('salarie')->where('client_id', $client->id)->find(session('recu_acompte')) : null)): ?>
    
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm dark:border-emerald-900 dark:bg-emerald-950/30">
        <span>Acompte de <b><?php echo e(tnd($nouveau->montant)); ?></b> versé à <b><?php echo e($nouveau->salarie?->nomComplet()); ?></b> : imprimez le reçu d’avance sur salaire et faites-le signer.</span>
        <a href="<?php echo e(route('paie.acomptes.recu', $nouveau)); ?>" target="_blank" class="btn-primary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Reçu d’avance sur salaire</a>
    </div>
<?php endif; ?>

<div class="grid gap-4 lg:grid-cols-[24rem_1fr]">
    <form method="POST" action="<?php echo e(route('paie.acomptes.store')); ?>" class="card card-b space-y-3 text-sm"><?php echo csrf_field(); ?>
        <input type="hidden" name="retour" value="<?php echo e($mois); ?>">
        <div class="font-semibold">Nouvel acompte</div>
        <div><label class="label">Salarié</label>
            <select name="salarie_id" class="input" required><option value="">— Choisir —</option><?php $__currentLoopData = $actifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e->id); ?>" <?php if(old('salarie_id') == $e->id): echo 'selected'; endif; ?>><?php echo e($e->matricule ? $e->matricule.' — ' : ''); ?><?php echo e($e->nomComplet()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="grid grid-cols-2 gap-2">
            <div><label class="label">Date de versement</label><input type="date" name="date" value="<?php echo e(old('date', now()->format('Y-m-d'))); ?>" class="input" required></div>
            <div><label class="label">Montant</label><input type="number" step="0.001" min="0.001" name="montant" value="<?php echo e(old('montant')); ?>" class="input text-right" required></div>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div><label class="label">Mode</label><select name="mode" class="input"><?php $__currentLoopData = $modes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('mode', 'especes') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Retenu sur la paie de</label><input type="month" name="mois" value="<?php echo e(old('mois', $mois)); ?>" class="input" required></div>
        </div>
        <div><label class="label">Observation</label><input name="observation" value="<?php echo e(old('observation')); ?>" class="input"></div>
        <p class="text-xs text-slate-400">L’acompte est déduit du net de la paie du mois de retenue (colonne « Acom » de Saisie Paie, si elle n’est pas saisie) ; l’écriture de paie le reprend au crédit du compte 425.</p>
        <div class="flex justify-end"><button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Enregistrer l’acompte</button></div>
    </form>

    <div class="card overflow-x-auto">
        <div class="card-h"><h3 class="card-t">Acomptes retenus en <?php echo e(mois_fr($mois)); ?></h3>
            <span class="flex gap-3 text-xs">
                <a href="<?php echo e(route('paie.edition', ['acomptes-mois', 'imprimer', 'mois' => $mois])); ?>" target="_blank" class="text-brand-600 hover:underline">Imprimer l’état</a>
                <?php if($paieClose): ?><span class="badge-amber">Paie clôturée</span><?php endif; ?>
            </span></div>
        <table class="tbl text-sm">
            <thead><tr><th>Salarié</th><th>Date</th><th>Mode</th><th class="text-right">Montant</th><th>Observation</th><th></th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $liste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td class="font-medium"><?php echo e($a->salarie?->nomComplet()); ?></td><td><?php echo e($a->date->format('d/m/Y')); ?></td><td><?php echo e($modes[$a->mode] ?? $a->mode); ?></td>
                    <td class="num"><?php echo e(n3($a->montant)); ?></td><td class="text-xs text-slate-500"><?php echo e($a->observation); ?></td>
                    <td class="whitespace-nowrap text-right">
                        <a href="<?php echo e(route('paie.acomptes.recu', $a)); ?>" target="_blank" class="btn-icon" title="Reçu d’avance sur salaire"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a>
                        <?php if (! ($paieClose)): ?><form method="POST" action="<?php echo e(route('paie.acomptes.destroy', $a)); ?>" class="inline" onsubmit="return confirm('Supprimer cet acompte ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-icon text-rose-600" title="Supprimer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button></form><?php endif; ?>
                    </td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="6"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'bank','title' => 'Aucun acompte retenu en '.e(mois_fr($mois)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'bank','title' => 'Aucun acompte retenu en '.e(mois_fr($mois)).'']); ?>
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
            <?php if($liste->count()): ?><tfoot class="border-t-2 border-slate-200 font-semibold"><tr><td colspan="3">Total (<?php echo e($liste->count()); ?>)</td><td class="num"><?php echo e(n3($liste->sum('montant'))); ?></td><td colspan="2"></td></tr></tfoot><?php endif; ?>
        </table>
    </div>
</div>
<?php /**PATH /var/www/resources/views/paie/_acomptes.blade.php ENDPATH**/ ?>