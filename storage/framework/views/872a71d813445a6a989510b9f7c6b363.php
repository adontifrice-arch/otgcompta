
<?php
    $annee = (int) (request('annee') ?: substr($mois, 0, 4));
    $types = \App\Models\Conge::TYPES;
    $registre = \App\Models\Conge::with('salarie')->where('client_id', $client->id)->where('au', '>=', $annee.'-01-01')->where('du', '<=', $annee.'-12-31 23:59:59')->orderByDesc('du')->get();
    $nb = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ',');
    $finSolde = $annee < (int) substr($mois, 0, 4) ? $annee.'-12' : $mois;
    $actifs = $salaries->filter(fn ($e) => ! $e->date_sortie || $e->date_sortie->format('Y') >= $annee);
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Saisie des congés</h2>
    <form class="flex items-center gap-2"><input type="hidden" name="tab" value="conges"><input type="hidden" name="mois" value="<?php echo e($mois); ?>">
        <label class="text-sm text-slate-500">Année</label><input type="number" name="annee" value="<?php echo e($annee); ?>" min="2000" max="2100" class="input-sm w-24" onchange="this.form.submit()"></form>
</div>

<div class="mb-6 grid gap-4 lg:grid-cols-[24rem_1fr]">
    <form method="POST" action="<?php echo e(route('paie.conges.store')); ?>" class="card card-b space-y-3 text-sm"><?php echo csrf_field(); ?>
        <input type="hidden" name="mois" value="<?php echo e($mois); ?>">
        <div class="font-semibold">Nouveau congé</div>
        <div><label class="label">Salarié</label>
            <select name="salarie_id" class="input" required><option value="">— Choisir —</option><?php $__currentLoopData = $actifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e->id); ?>" <?php if(old('salarie_id') == $e->id): echo 'selected'; endif; ?>><?php echo e($e->matricule ? $e->matricule.' — ' : ''); ?><?php echo e($e->nomComplet()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label">Type</label><select name="type" class="input"><?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('type', 'paye') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="grid grid-cols-2 gap-2">
            <div><label class="label">Du</label><input type="date" name="du" value="<?php echo e(old('du')); ?>" class="input" required></div>
            <div><label class="label">Au</label><input type="date" name="au" value="<?php echo e(old('au')); ?>" class="input" required></div>
        </div>
        <div><label class="label">Nombre de jours <span class="font-normal text-slate-400">(vide : jours ouvrables de la période)</span></label><input type="number" step="0.5" min="0" name="jours" value="<?php echo e(old('jours')); ?>" class="input"></div>
        <div><label class="label">Observation</label><input name="observation" value="<?php echo e(old('observation')); ?>" class="input"></div>
        <p class="text-xs text-slate-400">Le congé payé est décompté du solde et payé dans la paie du mois (colonne Congé de Saisie Paie, si elle n’est pas saisie) ; le congé exceptionnel est payé sans être décompté ; le congé sans solde est retiré des jours payés ; le congé de maladie est noté pour mémoire.</p>
        <div class="flex flex-wrap justify-end gap-2">
            <button type="submit" formaction="<?php echo e(route('paie.conges.demande')); ?>" formmethod="GET" formtarget="_blank" class="btn-secondary" title="Imprimer la demande de congé de cette période, sans l’enregistrer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Demande de congé</button>
            <button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Enregistrer le congé</button>
        </div>
    </form>

    <div class="card overflow-x-auto">
        <div class="card-h"><h3 class="card-t">Solde des congés à fin <?php echo e(mois_fr($finSolde)); ?></h3>
            <a href="<?php echo e(route('paie.edition', ['conges-solde', 'imprimer', 'mois' => $finSolde])); ?>" target="_blank" class="text-xs text-brand-600 hover:underline">Imprimer</a></div>
        <table class="tbl text-sm">
            <thead><tr><th>Salarié</th><th class="text-right">Report</th><th class="text-right">Acquis <?php echo e($annee); ?></th><th class="text-right">Pris <?php echo e($annee); ?></th><th class="text-right">Reste</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $actifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $c = \App\Services\PaieCalc::soldeConges($e, $finSolde); ?>
                <tr><td><?php echo e($e->nomComplet()); ?></td><td class="num"><?php echo e($nb($c['report'])); ?></td><td class="num"><?php echo e($nb($c['acquis'])); ?></td><td class="num"><?php echo e($nb($c['pris'])); ?></td>
                    <td class="num font-semibold <?php echo e($c['reste'] < 0 ? 'text-rose-600' : ''); ?>"><?php echo e($nb($c['reste'])); ?> j</td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="5"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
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
    </div>
</div>

<div class="card overflow-x-auto">
    <div class="card-h"><h3 class="card-t">Registre des congés <?php echo e($annee); ?></h3>
        <a href="<?php echo e(route('paie.edition', ['conges-registre', 'imprimer', 'mois' => $annee.'-01'])); ?>" target="_blank" class="text-xs text-brand-600 hover:underline">Imprimer</a></div>
    <table class="tbl text-sm">
        <thead><tr><th>Salarié</th><th>Type</th><th>Du</th><th>Au</th><th class="text-right">Jours</th><th>Observation</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $registre; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td class="font-medium"><?php echo e($c->salarie?->nomComplet()); ?></td>
                <td><span class="<?php echo e(['paye' => 'badge-green', 'exceptionnel' => 'badge-amber', 'sans_solde' => 'badge-gray', 'maladie' => 'badge-gray'][$c->type] ?? 'badge-gray'); ?>"><?php echo e($types[$c->type] ?? $c->type); ?></span></td>
                <td><?php echo e($c->du->format('d/m/Y')); ?></td><td><?php echo e($c->au->format('d/m/Y')); ?></td><td class="num"><?php echo e($nb($c->jours)); ?></td><td class="text-xs text-slate-500"><?php echo e($c->observation); ?></td>
                <td class="whitespace-nowrap text-right"><a href="<?php echo e(route('paie.conges.demande', ['conge' => $c->id, 'mois' => $mois])); ?>" target="_blank" class="btn-icon" title="Demande de congé"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a><form method="POST" action="<?php echo e(route('paie.conges.destroy', $c)); ?>" class="inline" onsubmit="return confirm('Supprimer ce congé ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-icon text-rose-600" title="Supprimer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button></form></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="7"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'calendar','title' => 'Aucun congé saisi en '.e($annee).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'calendar','title' => 'Aucun congé saisi en '.e($annee).'']); ?>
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
</div>
<?php /**PATH /var/www/resources/views/paie/_conges.blade.php ENDPATH**/ ?>