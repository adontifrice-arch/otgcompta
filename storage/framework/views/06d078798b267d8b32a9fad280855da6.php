
<?php $ub = fn ($x = []) => route('compta.index', $x + array_filter(['tab' => 'bq', 'annee' => $annee, 'releve' => $releve?->id, 'statut' => $filtre], fn ($v) => $v !== null) + $rech->parametres()); ?>

<div class="grid gap-6 lg:grid-cols-4">
    <div class="space-y-3 lg:col-span-1">
        <div class="card">
            <div class="card-h"><h2 class="card-t">Relevés importés</h2></div>
            <a href="<?php echo e(route('compta.index', ['tab' => 'bq', 'annee' => $annee, 'statut' => $filtre] + $rech->parametres())); ?>" class="block border-b border-slate-100 px-4 py-2.5 text-sm dark:border-slate-800 <?php echo e($releve ? 'hover:bg-slate-50 dark:hover:bg-slate-800/40' : 'bg-slate-50 font-semibold dark:bg-slate-800/40'); ?>">Tous les relevés</a>
            <?php $__empty_1 = true; $__currentLoopData = $releves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-start gap-2 border-b border-slate-100 px-4 py-2.5 text-sm last:border-0 dark:border-slate-800 <?php echo e($releve?->id === $rl->id ? 'bg-slate-50 dark:bg-slate-800/40' : ''); ?>">
                    <a href="<?php echo e(route('compta.index', ['tab' => 'bq', 'annee' => $annee, 'releve' => $rl->id, 'statut' => $filtre] + $rech->parametres())); ?>" class="min-w-0 flex-1">
                        <div class="truncate font-medium" title="<?php echo e($rl->nom_fichier); ?>"><?php echo e($rl->nom_fichier); ?></div>
                        <div class="text-xs"><span class="badge-blue !py-0"><?php echo e($rl->journal ?: 'BQ'); ?></span><?php if($rl->mois): ?> <span class="font-medium"><?php echo e(mois_fr($rl->mois)); ?></span><?php endif; ?></div>
                        <div class="text-xs text-slate-500"><?php echo e($rl->created_at->format('d/m/Y')); ?> · <?php echo e(\App\Models\Releve::METHODES[$rl->methode] ?? $rl->methode); ?> · <?php echo e($rl->compte_banque); ?></div>
                        <div class="text-xs"><?php echo e($rl->lignes_count); ?> opération(s) <?php if($rl->a_traiter): ?><span class="badge-amber"><?php echo e($rl->a_traiter); ?> à traiter</span><?php else: ?><span class="badge-green">traité</span><?php endif; ?></div>
                    </a>
                    <?php if($rl->fichier): ?><a href="<?php echo e(route('compta.releves.fichier', $rl)); ?>" class="btn-icon" title="Télécharger le fichier d’origine"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('compta.releves.destroy', $rl),'message' => 'Supprimer ce relevé et ses lignes non comptabilisées ?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('compta.releves.destroy', $rl)),'message' => 'Supprimer ce relevé et ses lignes non comptabilisées ?']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal31d8dad53715b0a3883f430a1e78226c)): ?>
<?php $attributes = $__attributesOriginal31d8dad53715b0a3883f430a1e78226c; ?>
<?php unset($__attributesOriginal31d8dad53715b0a3883f430a1e78226c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal31d8dad53715b0a3883f430a1e78226c)): ?>
<?php $component = $__componentOriginal31d8dad53715b0a3883f430a1e78226c; ?>
<?php unset($__componentOriginal31d8dad53715b0a3883f430a1e78226c); ?>
<?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-4 py-6 text-center text-sm text-slate-500">Aucun relevé importé.</div>
            <?php endif; ?>
        </div>
        <div class="card card-b text-xs text-slate-500">
            <p><b>Contrepartie proposée</b> : règle du paramétrage (mot-clé du libellé), sinon fournisseur ou client connu, sinon compte d’attente <?php echo e($saisie['banque']['attente']); ?>.</p>
            <p class="mt-2"><b>Écriture</b> : encaissement D <?php echo e($saisie['banque']['compte']); ?> / C contrepartie ; décaissement D contrepartie / C <?php echo e($saisie['banque']['compte']); ?> (journal BQ).</p>
        </div>
    </div>

    <div class="lg:col-span-3">
        <div class="mb-3 flex flex-wrap items-center gap-1">
            <?php $__currentLoopData = ['att' => 'À comptabiliser', 'cpt' => 'Comptabilisées', 'ign' => 'Ignorées', 'tout' => 'Toutes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($ub(['statut' => $k])); ?>" class="<?php echo e($filtre === $k ? 'badge-blue' : 'badge-gray'); ?> !py-1"><?php echo e($l); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <form method="POST" action="<?php echo e(route('compta.releves.lignes')); ?>" class="card overflow-x-auto" x-data="{ tout: false }"><?php echo csrf_field(); ?>
            
            <button name="action" value="enregistrer" class="sr-only" tabindex="-1" aria-hidden="true">Enregistrer</button>
            <table class="tbl">
                <thead><tr>
                    <th class="w-8"><input type="checkbox" class="rounded border-slate-300" x-model="tout" @change="$root.querySelectorAll('input[name=\'sel[]\']').forEach(c => c.checked = tout)" aria-label="Tout sélectionner"></th>
                    <th>Date</th><th>Libellé</th><th class="text-right">Débit (sortie)</th><th class="text-right">Crédit (entrée)</th><th>Contrepartie</th><th>Statut</th><th></th>
                </tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="<?php echo e($l->sens_incertain && $l->statut === 'att' ? 'bg-amber-50/70 dark:bg-amber-900/10' : ''); ?>">
                        <td><input type="checkbox" name="sel[]" value="<?php echo e($l->id); ?>" class="rounded border-slate-300" aria-label="Sélectionner"></td>
                        <td class="whitespace-nowrap"><?php echo e(dfr($l->date)); ?></td>
                        <td class="max-w-xs"><div class="text-sm"><?php echo e($l->libelle); ?></div><?php if($l->sens_incertain && $l->statut === 'att'): ?><div class="text-xs text-amber-700">⚠ Sens à vérifier (relevé sans solde)</div><?php endif; ?></td>
                        <td class="num"><?php echo e(n3($l->debit)); ?></td>
                        <td class="num"><?php echo e(n3($l->credit)); ?></td>
                        <td class="min-w-[11rem]">
                            <?php if($l->statut === 'cpt'): ?>
                                <span class="font-mono text-xs"><?php echo e($l->compte); ?></span> <span class="text-xs text-slate-500"><?php echo e(\App\Services\Compta::libelle($l->compte)); ?></span>
                            <?php else: ?>
                                <input name="comptes[<?php echo e($l->id); ?>]" value="<?php echo e($l->compte); ?>" list="cpts-bq" class="input !py-1 font-mono text-xs" aria-label="Contrepartie" data-compte autocomplete="off">
                                <div data-compte-libelle class="mt-0.5 truncate text-[11px] text-slate-400"><?php echo e(\App\Services\Compta::libelle((string) $l->compte)); ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?php if($l->statut === 'cpt'): ?><span class="badge-green">Comptabilisée</span><?php elseif($l->statut === 'ign'): ?><span class="badge-gray">Ignorée</span><?php else: ?><span class="badge-amber">À traiter</span><?php endif; ?></td>
                        <td class="text-right"><?php if($l->statut !== 'cpt'): ?><button name="action" value="inverser" formaction="<?php echo e(route('compta.releves.lignes')); ?>?ligne=<?php echo e($l->id); ?>" class="btn-icon" title="Inverser débit / crédit">⇄</button><?php endif; ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'bank','title' => 'Aucune opération']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'bank','title' => 'Aucune opération']); ?>Importez un relevé bancaire (Excel, CSV, Word ou PDF) avec le bouton en haut de page. <?php echo $__env->renderComponent(); ?>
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
            <datalist id="cpts-bq" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($lib); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            <?php if($lignes->count()): ?>
                <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 p-3 dark:border-slate-800">
                    <span class="mr-auto text-xs text-slate-500">Les contreparties modifiées sont enregistrées avec chaque action.</span>
                    <button name="action" value="enregistrer" class="btn-secondary btn-sm">Enregistrer les contreparties</button>
                    <button name="action" value="confirmer" class="btn-secondary btn-sm">Confirmer le sens (sélection)</button>
                    <?php if($filtre === 'ign'): ?><button name="action" value="retablir" class="btn-secondary btn-sm">Rétablir la sélection</button>
                    <?php else: ?><button name="action" value="ignorer" class="btn-secondary btn-sm">Ignorer la sélection</button><?php endif; ?>
                    <?php if($valideur): ?>
                        <button name="action" value="comptabiliser" class="btn-primary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Comptabiliser la sélection</button>
                        <?php if($filtre === 'att' && $lignes->total() > 0): ?><input type="hidden" name="releve" value="<?php echo e($releve?->id); ?>"><button name="action" value="comptabiliser_tout" class="btn-success btn-sm" onclick="return confirm('Comptabiliser les <?php echo e($lignes->total()); ?> ligne(s) à traiter <?php echo e($releve ? "de ce relevé" : "du dossier"); ?> qui ont une contrepartie ?')">Comptabiliser tout <?php echo e($releve ? 'le relevé' : ''); ?> (<?php echo e($lignes->total()); ?>)</button><?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </form>
        <div class="mt-4"><?php echo e($lignes->links()); ?></div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/compta/_banque.blade.php ENDPATH**/ ?>