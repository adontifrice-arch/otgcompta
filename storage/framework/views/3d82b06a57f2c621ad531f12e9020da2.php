
<?php $m = fn ($v) => \App\Services\EtatsFinanciers::montant($v); $A = $ef['N']['A']; $P = $ef['N']['P']; $R = $ef['N']['R']; ?>
<div class="grid gap-6 lg:grid-cols-3">
    <div class="card lg:col-span-2">
        <div class="card-h"><h2 class="card-t">États financiers arrêtés au 31/12/<?php echo e($annee); ?></h2>
            <div class="flex gap-2">
                <a href="<?php echo e(route('liasse.etats-financiers', ['annee' => $annee])); ?>" target="_blank" class="btn-secondary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'eye','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'eye','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Aperçu / imprimer</a>
                <a href="<?php echo e(route('liasse.etats-financiers', ['annee' => $annee, 'format' => 'pdf'])); ?>" target="_blank" class="btn-primary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> PDF</a>
            </div>
        </div>
        <div class="card-b space-y-3 text-sm">
            <p class="text-slate-500">Document complet au modèle du cabinet : page de garde, sommaire, bilan (actifs A1–A9, capitaux propres et passifs CP1–CP6), état de résultat et état des flux de trésorerie (modèle autorisé), notes aux états financiers avec le détail de chaque rubrique (N, N-1, variation). Établi depuis la comptabilité du dossier.</p>
            <?php if($ef['vide']): ?><div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-amber-800">Aucune écriture comptabilisée pour <?php echo e($annee); ?> : les états seront à zéro.</div><?php endif; ?>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/40"><div class="text-xs text-slate-500">Total des actifs</div><div class="font-mono text-base font-semibold"><?php echo e($m($A['total'])); ?></div></div>
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/40"><div class="text-xs text-slate-500">Total des capitaux propres & passifs</div><div class="font-mono text-base font-semibold"><?php echo e($m($P['total'])); ?></div></div>
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/40"><div class="text-xs text-slate-500">Résultat net de l’exercice</div><div class="font-mono text-base font-semibold <?php echo e($R['rn'] < 0 ? 'text-rose-600' : 'text-emerald-600'); ?>"><?php echo e($m($R['rn'])); ?></div></div>
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/40"><div class="text-xs text-slate-500">Variation de trésorerie</div><div class="font-mono text-base font-semibold"><?php echo e($m($ef['F']['variation'])); ?></div></div>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="<?php echo e($ef['equilibre'] ? 'badge-green' : 'badge-red'); ?>"><?php echo e($ef['equilibre'] ? 'Bilan équilibré' : 'Écart actif / passif : '.$m($A['total'] - $P['total'])); ?></span>
                <span class="badge-gray"><?php echo e(count($ef['notes'])); ?> note(s) de détail</span>
                <?php if(abs($ef['F']['autres_postes']) > 0.0005): ?><span class="badge-amber" title="Variations du bilan non classées dans les flux (placements, écarts…)">Autres postes des flux : <?php echo e($m($ef['F']['autres_postes'])); ?></span><?php endif; ?>
            </div>
        </div>
    </div>

    <form method="POST" action="<?php echo e(route('liasse.etats-financiers.infos')); ?>" class="card card-b space-y-3 self-start"><?php echo csrf_field(); ?>
        <h2 class="card-t">Présentation de la société</h2>
        <p class="text-xs text-slate-500">Reprise dans la note 1, avec la raison sociale, l’identifiant, la forme juridique et le capital de la fiche client.</p>
        <div><label class="label" for="ef-act">Activité</label><input id="ef-act" name="activite" value="<?php echo e($infos['activite']); ?>" class="input" placeholder="ex. Restaurant" maxlength="255"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="label" for="ef-cre">Créée le</label><input id="ef-cre" type="date" name="creation" value="<?php echo e($infos['creation']); ?>" class="input"></div>
            <div><label class="label" for="ef-ent">Entrée en activité</label><input id="ef-ent" type="date" name="entree" value="<?php echo e($infos['entree']); ?>" class="input"></div>
        </div>
        <div><label class="label" for="ef-eff">Effectif moyen</label><input id="ef-eff" type="number" min="0" name="effectif" value="<?php echo e($infos['effectif']); ?>" class="input w-32"></div>
        <button class="btn-primary w-full">Enregistrer</button>
    </form>
</div>
<?php /**PATH /var/www/resources/views/liasse/_etats-financiers.blade.php ENDPATH**/ ?>