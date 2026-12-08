
<?php
    $aSaisir = $rubriques->filter->aSaisir();
    $parId = $salaries->keyBy('id');
    $unite = fn ($rb) => $rb->note ? 'qté' : ($rb->ticket_restaurant ? 'tickets' : ($rb->heures_sup || $rb->heures_nuit ? 'h' : ($rb->jours_sup ? 'j' : ($rb->a_deduire ? 'retenue' : ($rb->valeur_net ? 'net' : 'TND')))));
    $infos = $aSaisir->mapWithKeys(fn ($rb) => [$rb->id => ['code' => $rb->code, 'nom' => $rb->nom, 'unite' => $unite($rb), 'q' => $rb->enQuantite()]]);
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Saisie des éléments variables — <span class="capitalize"><?php echo e(mois_fr($mois)); ?></span></h2>
    <div class="flex gap-2">
        <a href="<?php echo e(route('paie.rubriques', ['mois' => $mois])); ?>" class="btn-secondary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'list','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'list','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Gérer les rubriques</a>
        <a href="<?php echo e(route('paie.index', ['tab' => 'calc', 'mois' => $mois])); ?>" class="btn-secondary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Saisie Paie</a>
    </div>
</div>
<?php if(! count($R)): ?>
    <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun salarié à payer ce mois-ci']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun salarié à payer ce mois-ci']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div>
<?php elseif($aSaisir->isEmpty()): ?>
    <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'list','title' => 'Aucune rubrique à saisir']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'list','title' => 'Aucune rubrique à saisir']); ?>Créez des rubriques en saisie manuelle (ou en heures, jours, notes) dans Rubrique → Liste des rubriques. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div>
<?php else: ?>
<form method="POST" action="<?php echo e(route('paie.calcul')); ?>" id="rubriques" class="card overflow-x-auto"><?php echo csrf_field(); ?>
    <input type="hidden" name="mois" value="<?php echo e($mois); ?>"><input type="hidden" name="parties[]" value="variable"><input type="hidden" name="tab" value="variable">
    <p class="px-4 pt-4 text-xs text-slate-400">Choisissez pour chaque employé les rubriques du mois et leur montant (ou la quantité pour les heures, jours et notes). Une rubrique laissée vide n’est pas payée.</p>
    <div class="p-4 pt-2"><table class="tbl">
        <thead><tr><th class="w-56">Salarié</th><th>Rubriques du mois</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $sal = $parId[$x['salarie_id']] ?? null;
                $saisi = (array) (($paie?->rubriques ?? [])[$x['salarie_id']] ?? []);
                $possibles = $sal ? $aSaisir->filter(fn ($rb) => $rb->concerne($sal)) : collect();
                $lignesSaisies = collect($saisi)->filter(fn ($val, $rid) => $possibles->contains('id', (int) $rid))->map(fn ($val, $rid) => ['id' => (int) $rid, 'v' => $val])->values();
            ?>
            <tr><td class="align-top font-medium"><?php echo e($x['nom']); ?><div class="font-mono text-xs text-slate-400"><?php echo e($x['matricule'] ?? ''); ?></div></td>
                <td>
                    <?php if($lock): ?>
                        <?php $__empty_1 = true; $__currentLoopData = $lignesSaisies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><span class="mr-3 inline-block text-xs"><span class="font-mono text-slate-400"><?php echo e($infos[$l['id']]['code']); ?></span> <?php echo e($infos[$l['id']]['nom']); ?> : <b class="font-mono"><?php echo e(n3($l['v'])); ?></b></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><span class="text-slate-400">—</span><?php endif; ?>
                    <?php else: ?>
                        <div x-data="{ items: <?php echo \Illuminate\Support\Js::from($lignesSaisies)->toHtml() ?>, infos: <?php echo \Illuminate\Support\Js::from($infos)->toHtml() ?>, ajout(id) { id = +id; if (id && !this.items.some(i => i.id === id)) this.items.push({ id, v: '' }); } }" class="flex flex-wrap items-center gap-2">
                            <template x-for="it in items" :key="it.id">
                                <span class="flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                                    <span class="font-mono text-slate-400" x-text="infos[it.id].code"></span><span x-text="infos[it.id].nom"></span>
                                    <input type="number" :step="infos[it.id].q ? '0.25' : '0.001'" :name="'rubriques[<?php echo e($x['salarie_id']); ?>][' + it.id + ']'" x-model="it.v" class="input-sm w-24 text-right">
                                    <span class="text-slate-400" x-text="infos[it.id].unite"></span>
                                    <button type="button" @click="items = items.filter(i => i.id !== it.id)" class="text-slate-400 hover:text-rose-600" title="Retirer">✕</button>
                                </span>
                            </template>
                            <?php if($possibles->isNotEmpty()): ?>
                                <select @change="ajout($event.target.value); $event.target.value = ''" class="input-sm w-56 text-xs">
                                    <option value="">+ Ajouter une rubrique…</option>
                                    <?php $__currentLoopData = $possibles->groupBy('categorie'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $grp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <optgroup label="<?php echo e(\App\Models\PaieRubrique::CATEGORIES[$cat] ?? $cat); ?>"><?php $__currentLoopData = $grp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($rb->id); ?>"><?php echo e($rb->code); ?> <?php echo e($rb->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></optgroup>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            <?php else: ?><span class="text-xs text-slate-400">Aucune rubrique pour ce profil</span><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table></div>
    <?php if (! ($lock)): ?><div class="flex justify-end border-t border-slate-100 p-4 dark:border-slate-800"><button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Enregistrer et recalculer</button></div><?php endif; ?>
</form>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/_saisie_variable.blade.php ENDPATH**/ ?>