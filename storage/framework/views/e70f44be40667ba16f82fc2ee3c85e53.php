
<?php
    $peutPointer = \App\Services\Ecritures::autorise(auth()->user());
    $pr = ['compte' => $compteBq, 'date' => $dateRap];
?>
<div class="card mb-4 flex flex-wrap items-end gap-3 p-4">
    <form class="flex flex-wrap items-end gap-3"><input type="hidden" name="tab" value="bq"><input type="hidden" name="vue" value="rapprochement">
        <div><label class="label" for="rp-c">Compte de banque</label><select id="rp-c" name="compte" class="input"><?php $__currentLoopData = $comptesBq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>" <?php if($c === $compteBq): echo 'selected'; endif; ?>><?php echo e($c); ?> — <?php echo e(\App\Services\Compta::libelle($c)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label class="label" for="rp-d">Arrêté au</label><input id="rp-d" type="date" name="date" value="<?php echo e($dateRap); ?>" class="input"></div>
        <button class="btn-secondary">Afficher</button>
    </form>
    <form method="POST" action="<?php echo e(route('compta.rapprochement.solde')); ?>" class="flex flex-wrap items-end gap-2"><?php echo csrf_field(); ?>
        <input type="hidden" name="compte" value="<?php echo e($compteBq); ?>"><input type="hidden" name="date" value="<?php echo e($dateRap); ?>">
        <div><label class="label" for="rp-s">Solde du relevé au <?php echo e(dfr($dateRap)); ?></label>
            <input id="rp-s" type="number" step="0.001" name="solde" value="<?php echo e($R['soldeReleve']); ?>" class="input w-44 text-right font-mono" placeholder="créditeur : positif" required></div>
        <button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Enregistrer</button>
    </form>
    <a href="<?php echo e(route('compta.rapprochement.print', $pr)); ?>" target="_blank" class="btn-secondary ml-auto"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Imprimer / PDF</a>
    <p class="w-full text-xs text-slate-500">Solde du relevé tel qu’il figure sur l’extrait : positif s’il est créditeur (avoir en banque), négatif s’il est débiteur (découvert).</p>
</div>

<div class="card card-b mb-4"><?php echo $__env->make('compta._rapprochement-etat', ['ecran' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>


<?php $__currentLoopData = [['pointer', 'Écritures non pointées', $R['nonPointees'], 'Pointer au '.dfr($dateRap)], ['depointer', 'Écritures pointées à la main', $R['pointees'], 'Dépointer']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$action, $titre, $liste, $bouton]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <form method="POST" action="<?php echo e(route('compta.rapprochement.pointer')); ?>" class="card mb-4 overflow-x-auto" x-data="{ n: 0 }"><?php echo csrf_field(); ?>
        <input type="hidden" name="compte" value="<?php echo e($compteBq); ?>"><input type="hidden" name="date" value="<?php echo e($dateRap); ?>"><input type="hidden" name="action" value="<?php echo e($action); ?>">
        <div class="card-h"><h2 class="card-t"><?php echo e($titre); ?> <span class="text-sm font-normal text-slate-400">(<?php echo e($liste->count()); ?>)</span></h2>
            <?php if($peutPointer && $liste->count()): ?><button class="btn-<?php echo e($action === 'pointer' ? 'primary' : 'secondary'); ?> btn-sm" :disabled="n === 0"><?php echo e($bouton); ?> <span x-show="n" x-text="'(' + n + ')'"></span></button><?php endif; ?></div>
        <table class="tbl">
            <thead><tr><?php if($peutPointer): ?><th class="w-8"><input type="checkbox" class="rounded border-slate-300" aria-label="Tout cocher" @change="$root.querySelectorAll('input[name=\'lignes[]\']').forEach(c => c.checked = $event.target.checked); n = $event.target.checked ? <?php echo e($liste->count()); ?> : 0"></th><?php endif; ?>
                <th>Date</th><th>Jnl</th><th>Libellé</th><?php if($action === 'depointer'): ?><th>Pointée le</th><?php endif; ?><th class="text-right">Débit</th><th class="text-right">Crédit</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $liste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><?php if($peutPointer): ?><td><input type="checkbox" name="lignes[]" value="<?php echo e($l['id']); ?>" class="rounded border-slate-300 text-brand-600" @change="n += $event.target.checked ? 1 : -1" aria-label="Choisir cette ligne"></td><?php endif; ?>
                    <td><?php echo e(dfr($l['date'])); ?></td><td><?php echo e($l['journal']); ?></td><td><a href="<?php echo e(route('compta.ecritures.show', [$l['ecriture_id'], 'retour' => request()->fullUrl()])); ?>" class="hover:underline"><?php echo e($l['libelle']); ?></a></td>
                    <?php if($action === 'depointer'): ?><td><?php echo e($l['pointe_le'] ? dfr($l['pointe_le']) : ''); ?></td><?php endif; ?>
                    <td class="num"><?php echo e(n3($l['debit'])); ?></td><td class="num"><?php echo e(n3($l['credit'])); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="7" class="py-6 text-center text-sm text-slate-400"><?php echo e($action === 'pointer' ? 'Toutes les écritures du compte sont pointées.' : 'Aucune écriture pointée à la main jusqu’au '.dfr($dateRap).'.'); ?></td></tr> <?php endif; ?>
            </tbody>
        </table>
    </form>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<p class="text-xs text-slate-500">Les écritures passées depuis un relevé importé sont pointées d’office. Pointez les autres (règlements de factures, chèques, saisies manuelles) quand elles apparaissent sur le relevé.</p>
<?php /**PATH /var/www/resources/views/compta/_rapprochement.blade.php ENDPATH**/ ?>