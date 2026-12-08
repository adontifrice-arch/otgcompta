
<?php
    $kc = $client->paie_config ?? [];
    $lockP = $prime && $prime->exists && $prime->statut !== 'brouillon';
    $nomsMois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    $pt = fn ($id, $k) => (($prime?->pointage ?? [])[$id][$k] ?? null);
    $nb = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
    $parId = collect($RP)->keyBy('salarie_id');
    $rub = $prime ? $rubriquesPrime->firstWhere('id', $prime->rubrique_id) : null;
    $decl = $prime?->mois ?? $mois;
    $fin = \Carbon\Carbon::parse($decl.'-01')->endOfMonth();
    $lignes = $salaries->filter(fn ($e) => (! $e->date_embauche || $e->date_embauche->lte($fin)) && \App\Services\PaieCalc::payeLeMois($e, $decl) && (! $rub || $rub->concerne($e)))->values();
    $etat = ! $prime?->exists ? ['Prime non encore enregistrée', 'text-rose-600'] : ($lockP ? ['Prime clôturée — '.(['transmise' => 'transmise à la comptabilité', 'val' => 'comptabilisée'][$prime->statut] ?? ''), 'text-emerald-700'] : ['Enregistrée (brouillon)', 'text-amber-600']);
    $ident = $prime?->exists ? ['paie_id' => $prime->id] : ['type' => 'prime', 'mois' => $decl, 'rubrique_id' => $prime?->rubrique_id];
?>

<?php if(! $prime): ?>
    <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'sparkles','title' => 'Aucune rubrique de prime dans le dossier']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'sparkles','title' => 'Aucune rubrique de prime dans le dossier']); ?>Créez d’abord la prime dans Rubrique → Ajouter : les primes (ou complétez avec la liste standard). <?php echo $__env->renderComponent(); ?>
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
<div x-data="{ q: '' }">
    <div class="mb-3 grid gap-3 lg:grid-cols-2">
        <div class="card card-b">
            <div class="mb-2 flex items-center justify-between"><span class="text-xs font-semibold uppercase text-slate-400">Prime</span>
                <a href="<?php echo e(route('paie.index', ['tab' => 'prime', 'nouvelle' => 1, 'mois' => $mois])); ?>" class="text-xs text-brand-600 hover:underline">+ Nouvelle prime</a></div>
            <?php if($prime->exists): ?>
                <div class="text-base font-semibold"><?php echo e($prime->libelle); ?></div>
                <div class="text-sm text-slate-500">Déclarée avec <?php echo e(mois_fr($prime->mois)); ?></div>
            <?php else: ?>
                <div class="flex flex-wrap items-center gap-3" x-data="{ r: <?php echo e((int) $prime->rubrique_id); ?>, m: <?php echo e((int) substr($decl, 5, 2)); ?>, a: <?php echo e((int) substr($decl, 0, 4)); ?>,
                        aller() { location.href = <?php echo \Illuminate\Support\Js::from(route('paie.index', ['tab' => 'prime', 'nouvelle' => 1]))->toHtml() ?> + '&rubrique=' + this.r + '&decl=' + this.a + '-' + String(this.m).padStart(2, '0') } }">
                    <label class="text-sm font-semibold">Prime*</label>
                    <select x-model.number="r" @change="aller()" class="input-sm w-64">
                        <?php $__currentLoopData = $rubriquesPrime->groupBy('categorie'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $grp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <optgroup label="<?php echo e(\App\Models\PaieRubrique::CATEGORIES[$cat] ?? $cat); ?>"><?php $__currentLoopData = $grp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($rb->id); ?>"><?php echo e($rb->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></optgroup>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <label class="text-sm font-semibold">À déclarer avec*</label>
                    <select x-model.number="m" @change="aller()" class="input-sm w-32"><?php $__currentLoopData = $nomsMois; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($i + 1); ?>"><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                    <input type="number" x-model.number="a" @change="aller()" min="2000" max="2100" class="input-sm w-24">
                </div>
            <?php endif; ?>
            <?php if($rub): ?><div class="mt-2 text-xs text-slate-500">Valeur de la rubrique : <?php echo e($rub->libelleValeur($rubriques)); ?><?php echo e($rub->non_cotisable ? ' · non cotisable' : ''); ?><?php echo e($rub->non_imposable ? ' · non imposable' : ''); ?></div><?php endif; ?>
            <div class="mt-3"><input type="search" x-model="q" placeholder="Rechercher (nom, matricule)…" class="input-sm w-60"></div>
        </div>
        <div class="card card-b" x-data="{ jo: <?php echo \Illuminate\Support\Js::from($nb($prime->jours_ouvrables ?? $PP['jours_mois']))->toHtml() ?>, hj: <?php echo \Illuminate\Support\Js::from($nb($prime->heures_jour ?? $PP['heures_jour']))->toHtml() ?>, ho: <?php echo \Illuminate\Support\Js::from($nb($prime->heures_ouvrables ?? $PP['heures_mois']))->toHtml() ?> }">
            <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Jours</div>
            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm sm:grid-cols-3">
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. jrs ouv.* <input form="form-prime" type="number" step="0.5" min="0" max="31" name="jours_ouvrables" x-model="jo" @input="ho = +(jo * hj).toFixed(2)" class="input-sm w-20 text-right" <?php if($lockP): echo 'disabled'; endif; ?> required></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. hrs/jr <input form="form-prime" type="number" step="0.25" min="0" max="24" name="heures_jour" x-model="hj" @input="ho = +(jo * hj).toFixed(2)" class="input-sm w-20 text-right" <?php if($lockP): echo 'disabled'; endif; ?>></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. hrs ouv.* <input form="form-prime" type="number" step="0.01" min="0" name="heures_ouvrables" x-model="ho" class="input-sm w-20 text-right" <?php if($lockP): echo 'disabled'; endif; ?> required></label>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="text-rose-500">* Mention obligatoire</span>
                <span class="flex items-center gap-1 font-semibold <?php echo e($etat[1]); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($etat[0]); ?></span>
            </div>
        </div>
    </div>

    <p class="mb-2 text-xs text-slate-500">Le montant vaut la valeur de la rubrique, sauf montant saisi ; saisissez 0 pour un salarié qui n’en bénéficie pas. IRPP et CSS sont calculés par différence sur l’année avec le salaire de <?php echo e(mois_fr($decl)); ?>.</p>

    <form method="POST" action="<?php echo e(route('paie.calcul')); ?>" id="form-prime" class="card overflow-x-auto"><?php echo csrf_field(); ?>
        <?php $__currentLoopData = $ident; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <input type="hidden" name="parties[]" value="saisie">
        <table class="tbl text-xs">
            <thead><tr>
                <th>N°</th><th>Matricule</th><th>Employé</th><th class="text-right">Net</th><th class="text-right">S. Brut</th><th class="text-right">S. Base</th>
                <th class="text-right" title="Taux journalier : salaire de base ÷ jours ouvrables">Taux</th>
                <th class="text-right" title="Montant de la prime — vide : valeur de la rubrique">Montant</th><th class="text-right" title="Acompte déjà versé, déduit du net">Acom</th>
                <th class="text-right">CNSS</th><th class="text-right">IRPP</th><th class="text-right">CSS</th>
            </tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $x = $parId[$e->id] ?? null; $id = $e->id; $base = $e->regime === 'horaire' ? (float) $e->salaire_base * (float) $PP['heures_mois'] : (float) $e->salaire_base; ?>
                <tr x-show="<?php echo \Illuminate\Support\Js::from(mb_strtolower($e->nomComplet().' '.$e->matricule))->toHtml() ?>.includes(q.toLowerCase())" class="<?php echo e($x ? '' : 'text-slate-400'); ?>">
                    <td><?php echo e($i + 1); ?></td><td class="font-mono"><?php echo e($e->matricule); ?></td><td class="whitespace-nowrap font-medium"><?php echo e($e->nomComplet()); ?></td>
                    <td class="num font-semibold text-emerald-700 dark:text-emerald-400"><?php echo e($x ? n3($x['net']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['brut']) : ''); ?></td>
                    <td class="num"><?php echo e(n3($base)); ?></td><td class="num text-slate-500"><?php echo e(n3($PP['jours_mois'] > 0 ? $base / $PP['jours_mois'] : 0)); ?></td>
                    <?php if($lockP): ?>
                        <td class="num"><?php echo e($x ? n3($x['salaire']) : '—'); ?></td><td class="num"><?php echo e($x && $x['acompte'] ? n3($x['acompte']) : '—'); ?></td>
                    <?php else: ?>
                        <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][montant]" value="<?php echo e($nb($pt($id, 'montant'))); ?>" placeholder="<?php echo e($nb(\App\Services\PaieCalc::montantPrime($rub, $base))); ?>" class="input-sm ml-auto w-28 text-right"></td>
                        <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][acompte]" value="<?php echo e($nb($pt($id, 'acompte'))); ?>" class="input-sm ml-auto w-24 text-right"></td>
                    <?php endif; ?>
                    <td class="num"><?php echo e($x ? n3($x['cnssS']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['ir']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['css']) : ''); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="12"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun salarié concerné par cette prime en '.e(mois_fr($decl)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun salarié concerné par cette prime en '.e(mois_fr($decl)).'']); ?>
<?php echo $__env->renderComponent(); ?>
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
            <?php if(count($RP)): ?>
                <tfoot class="border-t-2 border-slate-200 font-semibold"><tr>
                    <td colspan="3">Total (<?php echo e(count($RP)); ?>)</td><td class="num"><?php echo e(n3($TP['net'])); ?></td><td class="num"><?php echo e(n3($TP['brut'])); ?></td><td colspan="4"></td>
                    <td class="num"><?php echo e(n3($TP['cnssS'])); ?></td><td class="num"><?php echo e(n3($TP['ir'])); ?></td><td class="num"><?php echo e(n3($TP['css'])); ?></td>
                </tr></tfoot>
            <?php endif; ?>
        </table>
    </form>

    <?php if($prime->exists): ?>
        <form id="form-prime-supprimer" method="POST" action="<?php echo e(route('paie.supprimer')); ?>" onsubmit="return confirm('Supprimer cette prime ?')"><?php echo csrf_field(); ?><input type="hidden" name="paie_id" value="<?php echo e($prime->id); ?>"></form>
        <form id="form-prime-cloture" method="POST" action="<?php echo e(route('paie.cloturer')); ?>" onsubmit="return confirm('Clôturer cette prime et la transmettre à la comptabilité ?')"><?php echo csrf_field(); ?><input type="hidden" name="paie_id" value="<?php echo e($prime->id); ?>"></form>
    <?php endif; ?>
    <div class="mt-3 flex flex-wrap items-stretch gap-3">
        <div class="card card-b grid grid-cols-[auto_6rem] items-center gap-x-3 gap-y-1.5 text-sm">
            <span class="font-semibold">SMIG mensuel</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e(isset($kc['smig_mensuel']) ? n3($kc['smig_mensuel']) : '—'); ?></span>
            <span class="font-semibold">CNSS salariale</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($PP['cnssS']); ?> %</span>
            <span class="font-semibold">Arrondissement</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($PP['arrondi']); ?></span>
        </div>
        <div class="card card-b grid grid-cols-2 gap-2">
            <button form="form-prime" class="btn-primary btn-sm justify-start" <?php if($lockP): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-prime" class="btn-secondary btn-sm justify-start" <?php if($lockP): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'copy','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'copy','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Recalculer</button>
            <button form="form-prime-cloture" class="btn-secondary btn-sm justify-start" <?php if($lockP || ! $prime->exists || ! count($RP)): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'lock','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'lock','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Clôture</button>
            <button form="form-prime-supprimer" class="btn-secondary btn-sm justify-start text-rose-600" <?php if($lockP || ! $prime->exists): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Supprimer</button>
            <?php if($prime->exists): ?><a href="<?php echo e(route('paie.bulletins', ['paie' => $prime->id, 'format' => 'a4'])); ?>" target="_blank" class="btn-secondary btn-sm col-span-2 justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Imprimer les bulletins</a><?php endif; ?>
        </div>
        <?php if($lockP && $prime->statut === 'transmise' && auth()->user()->estChef()): ?>
            <form method="POST" action="<?php echo e(route('paie.rouvrir')); ?>" class="flex items-center" onsubmit="return confirm('Rouvrir cette prime ?')"><?php echo csrf_field(); ?>
                <input type="hidden" name="paie_id" value="<?php echo e($prime->id); ?>"><input type="hidden" name="mois" value="<?php echo e($prime->mois); ?>">
                <button class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'lock','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'lock','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Rouvrir</button></form>
        <?php endif; ?>
        <?php if (! ($prime->exists)): ?><p class="self-center text-xs text-slate-400">Enregistrez la prime pour pouvoir la clôturer et l’éditer (menu Prime).</p><?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/_saisie_prime.blade.php ENDPATH**/ ?>