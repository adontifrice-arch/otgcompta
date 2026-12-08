
<?php
    $kc = $client->paie_config ?? [];
    $lockS = $speciale && $speciale->statut !== 'brouillon';
    $conge = $type === 'conge';
    $nomsMois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    $pt = fn ($id, $k) => (($speciale?->pointage ?? [])[$id][$k] ?? null);
    $nb = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
    $parId = collect($RS)->keyBy('salarie_id');
    // Tous les salariés présents le mois de déclaration : ceux qui ne sont pas encore payés apparaissent avec une saisie vide.
    $fin = \Carbon\Carbon::parse($decl.'-01')->endOfMonth();
    $lignes = $salaries->filter(fn ($e) => (! $e->date_embauche || $e->date_embauche->lte($fin)) && \App\Services\PaieCalc::payeLeMois($e, $decl))->values();
    $etat = ! $speciale ? ['Mois non encore enregistré', 'text-rose-600'] : ($lockS ? ['Paie clôturée — '.(['transmise' => 'transmise à la comptabilité', 'val' => 'comptabilisée'][$speciale->statut] ?? ''), 'text-emerald-700'] : ['Enregistré (brouillon)', 'text-amber-600']);
    $cle = ['type' => $type, 'mois' => $decl];
    $aller = fn ($t, $a, $d = null) => route('paie.index', ['tab' => 'autre', 'type' => $t, 'annee' => $a, 'decl' => $d, 'mois' => $mois]);
?>

<div x-data="{ q: '' }">
    <div class="mb-3 grid gap-3 lg:grid-cols-2">
        <div class="card card-b">
            <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Exercice</div>
            <div class="flex flex-wrap items-center gap-3" x-data="{ t: <?php echo \Illuminate\Support\Js::from($type)->toHtml() ?>, a: <?php echo e($annee); ?>, d: <?php echo e((int) substr($decl, 5, 2)); ?>,
                    aller(garderDecl) { location.href = <?php echo \Illuminate\Support\Js::from(route('paie.index', ['tab' => 'autre']))->toHtml() ?> + '&type=' + this.t + '&annee=' + this.a + (garderDecl ? '&decl=' + this.a + '-' + String(this.d).padStart(2, '0') : '') } }">
                <label class="text-sm font-semibold">Mois*</label>
                <select x-model="t" @change="aller(false)" class="input-sm w-36"><?php $__currentLoopData = \App\Models\Paie::SPECIALES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t); ?>"><?php echo e(\App\Models\Paie::TYPES[$t]); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                <label class="text-sm font-semibold">Année*</label>
                <input type="number" x-model.number="a" @change="aller(false)" min="2000" max="2100" class="input-sm w-24">
                <label class="text-sm font-semibold">À déclarer avec*</label>
                <select x-model.number="d" @change="aller(true)" class="input-sm w-36"><?php $__currentLoopData = $nomsMois; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($i + 1); ?>"><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            </div>
            <?php if($existantes->count() > 1 || ($existantes->count() === 1 && ! $speciale)): ?>
                <div class="mt-2 flex flex-wrap gap-1 text-xs"><span class="text-slate-500"><?php echo e(\App\Models\Paie::TYPES[$type]); ?> <?php echo e($annee); ?> déjà saisis :</span>
                    <?php $__currentLoopData = $existantes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e($aller($type, $annee, $p->mois)); ?>" class="rounded px-1.5 <?php echo e($p->mois === $decl ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300'); ?>"><?php echo e(mois_fr($p->mois)); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            <?php endif; ?>
            <div class="mt-3"><input type="search" x-model="q" placeholder="Rechercher (nom, matricule)…" class="input-sm w-60"></div>
        </div>
        <div class="card card-b" x-data="{ jo: <?php echo \Illuminate\Support\Js::from($nb($speciale?->jours_ouvrables ?? $PS['jours_mois']))->toHtml() ?>, hj: <?php echo \Illuminate\Support\Js::from($nb($speciale?->heures_jour ?? $PS['heures_jour']))->toHtml() ?>, ho: <?php echo \Illuminate\Support\Js::from($nb($speciale?->heures_ouvrables ?? $PS['heures_mois']))->toHtml() ?> }">
            <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Jours</div>
            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm sm:grid-cols-3">
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. jrs ouv.* <input form="form-autre" type="number" step="0.5" min="0" max="31" name="jours_ouvrables" x-model="jo" @input="ho = +(jo * hj).toFixed(2)" class="input-sm w-20 text-right" <?php if($lockS): echo 'disabled'; endif; ?> required></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. jr férié <input form="form-autre" type="number" step="0.5" min="0" max="31" name="jours_feries" value="<?php echo e($nb($speciale?->jours_feries)); ?>" class="input-sm w-20 text-right" <?php if($lockS): echo 'disabled'; endif; ?>></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. hrs/jr <input form="form-autre" type="number" step="0.25" min="0" max="24" name="heures_jour" x-model="hj" @input="ho = +(jo * hj).toFixed(2)" class="input-sm w-20 text-right" <?php if($lockS): echo 'disabled'; endif; ?>></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. hrs ouv.* <input form="form-autre" type="number" step="0.01" min="0" name="heures_ouvrables" x-model="ho" class="input-sm w-20 text-right" <?php if($lockS): echo 'disabled'; endif; ?> required></label>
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

    <p class="mb-2 text-xs text-slate-500">
        <b><?php echo e(\App\Models\Paie::TYPES[$type]); ?> <?php echo e($annee); ?></b>, déclaré avec <b><?php echo e(mois_fr($decl)); ?></b>.
        <?php if($conge): ?> Saisissez les jours de congé payés : le montant vaut jours × taux journalier (salaire de base ÷ jours ouvrables), sauf montant saisi.
        <?php else: ?> Le montant vaut le salaire de base, sauf montant saisi ; saisissez 0 pour un salarié qui n’en bénéficie pas. <?php endif; ?>
        IRPP et CSS sont calculés par différence sur l’année avec le salaire de <?php echo e(mois_fr($decl)); ?>.
    </p>

    <form method="POST" action="<?php echo e(route('paie.calcul')); ?>" id="form-autre" class="card overflow-x-auto"><?php echo csrf_field(); ?>
        <input type="hidden" name="mois" value="<?php echo e($decl); ?>"><input type="hidden" name="type" value="<?php echo e($type); ?>"><input type="hidden" name="parties[]" value="saisie">
        <table class="tbl text-xs">
            <thead><tr>
                <th>N°</th><th>Matricule</th><th>Employé</th><th class="text-right">Net</th><th class="text-right">S. Brut</th><th class="text-right">S. Base</th>
                <th class="text-right" title="Taux journalier : salaire de base ÷ jours ouvrables">Taux</th>
                <?php if($conge): ?><th class="text-right" title="Jours de congé payés">Congé (j)</th><?php endif; ?>
                <th class="text-right" title="Brut de la paie spéciale — vide : valeur par défaut">Montant</th>
                <th class="text-right">Primes</th><th class="text-right" title="Acompte déjà versé, déduit du net">Acom</th>
                <th class="text-right">CNSS</th><th class="text-right">IRPP</th><th class="text-right">CSS</th>
            </tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $x = $parId[$e->id] ?? null; $id = $e->id; $base = $e->regime === 'horaire' ? (float) $e->salaire_base * (float) $PS['heures_mois'] : (float) $e->salaire_base; ?>
                <tr x-show="<?php echo \Illuminate\Support\Js::from(mb_strtolower($e->nomComplet().' '.$e->matricule))->toHtml() ?>.includes(q.toLowerCase())" class="<?php echo e($x ? '' : 'text-slate-400'); ?>">
                    <td><?php echo e($i + 1); ?></td><td class="font-mono"><?php echo e($e->matricule); ?></td>
                    <td class="whitespace-nowrap font-medium"><?php echo e($e->nomComplet()); ?></td>
                    <td class="num font-semibold text-emerald-700 dark:text-emerald-400"><?php echo e($x ? n3($x['net']) : ''); ?></td>
                    <td class="num"><?php echo e($x ? n3($x['brut']) : ''); ?></td>
                    <td class="num"><?php echo e(n3($base)); ?></td>
                    <td class="num text-slate-500"><?php echo e(n3($PS['jours_mois'] > 0 ? $base / $PS['jours_mois'] : 0)); ?></td>
                    <?php if($lockS): ?>
                        <?php if($conge): ?><td class="num"><?php echo e($nb($x['pt_conge'] ?? null) ?: '—'); ?></td><?php endif; ?>
                        <td class="num"><?php echo e($x ? n3($x['salaire']) : '—'); ?></td><td class="num"><?php echo e($x && $x['prime'] ? n3($x['prime']) : '—'); ?></td><td class="num"><?php echo e($x && $x['acompte'] ? n3($x['acompte']) : '—'); ?></td>
                    <?php else: ?>
                        <?php if($conge): ?><td><input type="number" step="0.5" min="0" name="pointage[<?php echo e($id); ?>][jours]" value="<?php echo e($nb($pt($id, 'jours'))); ?>" class="input-sm ml-auto w-16 text-right"></td><?php endif; ?>
                        <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][montant]" value="<?php echo e($nb($pt($id, 'montant'))); ?>" placeholder="<?php echo e($conge ? '' : $nb($base)); ?>" class="input-sm ml-auto w-28 text-right"></td>
                        <td><input type="number" step="0.001" name="primes[<?php echo e($id); ?>]" value="<?php echo e($nb(($speciale?->primes ?? [])[$id] ?? null)); ?>" class="input-sm ml-auto w-24 text-right"></td>
                        <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][acompte]" value="<?php echo e($nb($pt($id, 'acompte'))); ?>" class="input-sm ml-auto w-24 text-right"></td>
                    <?php endif; ?>
                    <td class="num"><?php echo e($x ? n3($x['cnssS']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['ir']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['css']) : ''); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="14"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun salarié présent en '.e(mois_fr($decl)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun salarié présent en '.e(mois_fr($decl)).'']); ?>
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
            <?php if(count($RS)): ?>
                <tfoot class="border-t-2 border-slate-200 font-semibold"><tr>
                    <td colspan="3">Total (<?php echo e(count($RS)); ?>)</td><td class="num"><?php echo e(n3($TS['net'])); ?></td><td class="num"><?php echo e(n3($TS['brut'])); ?></td><td colspan="<?php echo e($conge ? 6 : 5); ?>"></td>
                    <td class="num"><?php echo e(n3($TS['cnssS'])); ?></td><td class="num"><?php echo e(n3($TS['ir'])); ?></td><td class="num"><?php echo e(n3($TS['css'])); ?></td>
                </tr></tfoot>
            <?php endif; ?>
        </table>
    </form>

    <form id="form-autre-supprimer" method="POST" action="<?php echo e(route('paie.supprimer')); ?>" onsubmit="return confirm('Supprimer cette paie spéciale ?')"><?php echo csrf_field(); ?><input type="hidden" name="mois" value="<?php echo e($decl); ?>"><input type="hidden" name="type" value="<?php echo e($type); ?>"></form>
    <form id="form-autre-cloture" method="POST" action="<?php echo e(route('paie.cloturer')); ?>" onsubmit="return confirm('Clôturer cette paie spéciale et la transmettre à la comptabilité ?')"><?php echo csrf_field(); ?><input type="hidden" name="mois" value="<?php echo e($decl); ?>"><input type="hidden" name="type" value="<?php echo e($type); ?>"></form>
    <div class="mt-3 flex flex-wrap items-stretch gap-3">
        <div class="card card-b grid grid-cols-[auto_6rem] items-center gap-x-3 gap-y-1.5 text-sm">
            <span class="font-semibold">SMIG mensuel</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e(isset($kc['smig_mensuel']) ? n3($kc['smig_mensuel']) : '—'); ?></span>
            <span class="font-semibold">SMIG horaire</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e(isset($kc['smig_horaire']) ? n3($kc['smig_horaire']) : '—'); ?></span>
            <span class="font-semibold">CNSS salariale</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($PS['cnssS']); ?> %</span>
            <span class="font-semibold">Arrondissement</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($PS['arrondi']); ?></span>
        </div>
        <div class="card card-b flex flex-col justify-center gap-2">
            <button type="button" x-data @click="$dispatch('open-modal', 'paie-calculatrice'); $dispatch('paie-net-brut')" class="btn-secondary btn-sm justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-left','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-left','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> À l’envers</button>
            <button form="form-autre" class="btn-secondary btn-sm justify-start" <?php if($lockS): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        </div>
        <div class="card card-b grid grid-cols-2 gap-2">
            <button form="form-autre" class="btn-primary btn-sm justify-start" <?php if($lockS): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-autre-cloture" class="btn-secondary btn-sm justify-start" <?php if($lockS || ! count($RS)): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-autre-supprimer" class="btn-secondary btn-sm justify-start text-rose-600" <?php if($lockS || ! $speciale): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <a href="<?php echo e(route('paie.bulletins', ['type' => $type, 'mois' => $decl, 'format' => 'a4'])); ?>" target="_blank" class="btn-secondary btn-sm justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Imprimer</a>
        </div>
        <?php
            $edS = fn ($e, $extra = [], $f = 'imprimer') => route('paie.edition', [$e, $f, 'mois' => $decl, 'paie' => $type] + $extra);
            $editionsS = [
                ['Bulletins A5 Double', route('paie.bulletins', ['type' => $type, 'mois' => $decl, 'format' => 'a5d'])],
                ['Journal', $edS('journal')], ['Journal détaillé', $edS('journal', ['modele' => 'detaille'])],
                ['Bordereau payeur', $edS('bordereau')], ['Bordereau espèces', $edS('bordereau', ['mode' => 'especes'])],
                ['Ordre de virement', $edS('virement')], ['Virement par employé', route('paie.virement.employes', ['mois' => $decl, 'paie' => $type])],
                ['Fichier de virement .txt', route('paie.virement.fichier', ['txt', 'mois' => $decl, 'paie' => $type]), false],
                ['Enveloppes', route('paie.enveloppes', ['mois' => $decl, 'paie' => $type])], ['Récapitulation', $edS('recap')],
            ];
        ?>
        <div class="card card-b">
            <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Éditions — <?php echo e(\App\Models\Paie::TYPES[$type]); ?> <?php echo e($annee); ?></div>
            <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-sm">
                <?php $__currentLoopData = $editionsS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ed): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e($ed[1]); ?>" <?php if($ed[2] ?? true): ?> target="_blank" <?php endif; ?> class="text-brand-700 hover:underline dark:text-brand-300"><?php echo e($ed[0]); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php if($lockS && $speciale->statut === 'transmise' && auth()->user()->estChef()): ?>
            <form method="POST" action="<?php echo e(route('paie.rouvrir')); ?>" class="flex items-center" onsubmit="return confirm('Rouvrir cette paie spéciale ?')"><?php echo csrf_field(); ?>
                <input type="hidden" name="mois" value="<?php echo e($decl); ?>"><input type="hidden" name="type" value="<?php echo e($type); ?>">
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
    </div>
</div>
<?php /**PATH /var/www/resources/views/paie/_saisie_autre.blade.php ENDPATH**/ ?>