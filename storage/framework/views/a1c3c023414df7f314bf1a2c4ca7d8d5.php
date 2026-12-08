
<?php
    $kc = $client->paie_config ?? [];
    $parId = $salaries->keyBy('id');
    $annee = (int) substr($mois, 0, 4);
    $moisNum = (int) substr($mois, 5, 2);
    $nomsMois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    // Colonnes de rubriques : celles du dossier payées ce mois-ci (hors notes), dans l'ordre des codes.
    $colsRub = $rubriques->reject(fn ($rb) => $rb->note)->filter(fn ($rb) => collect($R)->contains(fn ($x) => collect($x['rubriques'] ?? [])->contains('id', $rb->id)))->values();
    $pt = fn ($id, $k) => (($paie?->pointage ?? [])[$id][$k] ?? null);
    // Tickets restaurant du dossier : nombre de tickets du mois saisi par employé (colonne « Tickets »), valorisé à la valeur d'un ticket.
    // Colonne affichée pour les rubriques ticket restaurant dont la valeur est renseignée, ou déjà saisies ce mois-ci.
    $nbTickets = fn ($id, $rid) => (($paie?->rubriques ?? [])[$id][$rid] ?? null);
    $tickets = \App\Models\PaieRubrique::ticketsRestaurant($rubriques)
        ->filter(fn ($tk) => $tk->valeurTicket() || collect($R)->contains(fn ($x) => collect($x['rubriques'] ?? [])->contains('id', $tk->id)))->values();
    $nb = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
    $etat = ! $paie ? ['Mois non encore enregistré', 'text-rose-600'] : ($lock ? ['Paie clôturée — '.(['transmise' => 'transmise à la comptabilité', 'val' => 'comptabilisée'][$paie->statut] ?? ''), 'text-emerald-700'] : ['Mois enregistré (brouillon)', 'text-amber-600']);
    $filtres = ['departement' => 'Département', 'profil' => 'Profil', 'regime' => 'Régime salarial'];
    $valeursFiltre = [
        'departement' => $salaries->pluck('departement')->map(fn ($v) => trim((string) $v))->filter()->unique()->sort()->values(),
        'profil' => $salaries->pluck('profil')->map(fn ($v) => trim((string) $v))->filter()->unique()->sort()->values(),
        'regime' => collect(['mensuel', 'horaire']),
    ];
?>

<div x-data="{ q: '', filtre: '', valeur: '', valeurs: <?php echo \Illuminate\Support\Js::from($valeursFiltre)->toHtml() ?>,
        visible(el) { const d = el.dataset; return d.recherche.includes(this.q.toLowerCase()) && (!this.filtre || !this.valeur || d[this.filtre] === this.valeur.toLowerCase()); } }">

    
    <div class="mb-3 grid gap-3 lg:grid-cols-2">
        <div class="card card-b">
            <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Exercice</div>
            <div class="flex flex-wrap items-center gap-3" x-data="{ m: <?php echo e($moisNum); ?>, a: <?php echo e($annee); ?>, aller() { location.href = <?php echo \Illuminate\Support\Js::from(route('paie.index', ['tab' => 'calc']))->toHtml() ?> + '&mois=' + this.a + '-' + String(this.m).padStart(2, '0') } }">
                <label class="text-sm font-semibold">Mois*</label>
                <select x-model.number="m" @change="aller()" class="input-sm w-40"><?php $__currentLoopData = $nomsMois; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($i + 1); ?>" <?php if($i + 1 === $moisNum): echo 'selected'; endif; ?>><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                <label class="text-sm font-semibold">Année*</label>
                <input type="number" x-model.number="a" @change="aller()" min="2000" max="2100" class="input-sm w-24">
            </div>
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <input type="search" x-model="q" placeholder="Rechercher (nom, matricule)…" class="input-sm w-60">
                <label class="ml-2 text-sm font-semibold">Filtrer par</label>
                <select x-model="filtre" @change="valeur = ''" class="input-sm w-40"><option value="">—</option><?php $__currentLoopData = $filtres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                <select x-model="valeur" x-show="filtre" class="input-sm w-44"><option value="">Tous</option>
                    <template x-for="v in (valeurs[filtre] || [])" :key="v"><option :value="v" x-text="v.charAt(0).toUpperCase() + v.slice(1)"></option></template></select>
            </div>
        </div>
        <div class="card card-b" x-data="{ jo: <?php echo \Illuminate\Support\Js::from($nb($paie?->jours_ouvrables ?? $P['jours_mois']))->toHtml() ?>, hj: <?php echo \Illuminate\Support\Js::from($nb($paie?->heures_jour ?? $P['heures_jour']))->toHtml() ?>, ho: <?php echo \Illuminate\Support\Js::from($nb($paie?->heures_ouvrables ?? $P['heures_mois']))->toHtml() ?> }">
            <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Jours</div>
            <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm sm:grid-cols-3">
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. jrs ouv.* <input form="form-primes" type="number" step="0.5" min="0" max="31" name="jours_ouvrables" x-model="jo" @input="ho = +(jo * hj).toFixed(2)" class="input-sm w-20 text-right" <?php if($lock): echo 'disabled'; endif; ?> required></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. jr férié <input form="form-primes" type="number" step="0.5" min="0" max="31" name="jours_feries" value="<?php echo e($nb($paie?->jours_feries)); ?>" class="input-sm w-20 text-right" <?php if($lock): echo 'disabled'; endif; ?>></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. hrs/jr <input form="form-primes" type="number" step="0.25" min="0" max="24" name="heures_jour" x-model="hj" @input="ho = +(jo * hj).toFixed(2)" class="input-sm w-20 text-right" <?php if($lock): echo 'disabled'; endif; ?>></label>
                <label class="flex items-center justify-between gap-2 font-semibold">Nb. hrs ouv.* <input form="form-primes" type="number" step="0.01" min="0" name="heures_ouvrables" x-model="ho" class="input-sm w-20 text-right" <?php if($lock): echo 'disabled'; endif; ?> required></label>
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

    
    <form method="POST" action="<?php echo e(route('paie.calcul')); ?>" id="form-primes" class="card overflow-x-auto"><?php echo csrf_field(); ?>
        <input type="hidden" name="mois" value="<?php echo e($mois); ?>"><input type="hidden" name="parties[]" value="saisie"><input type="hidden" name="tab" value="calc">
        <?php if($tickets->isNotEmpty() && ! $lock): ?><input type="hidden" name="tickets[]" value=""><?php endif; ?>
        <?php $__currentLoopData = $tickets->reject->valeurTicket(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p class="px-4 pt-3 text-xs text-rose-600">Ticket restaurant « <?php echo e($tk->nom); ?> » : la valeur d’un ticket n’est pas renseignée, le nombre de tickets est noté sans montant.
                <a href="<?php echo e(route('paie.rubriques', ['r' => $tk->id, 'mois' => $mois])); ?>" class="underline">Renseigner la valeur (mode Montant)</a></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <table class="tbl text-xs">
            <thead><tr>
                <th>N°</th><th>Matricule</th><th>Employé</th><th class="text-center" title="Régularisation mensuelle de l’IRPP">Reg</th><th class="text-center" title="Régularisation sur les primes / autres / rappel">RegP</th><th class="text-right">Net</th><th class="text-right">S. Brut</th><th class="text-right">S. Base</th>
                <th class="text-right" title="Taux horaire : salaire de base ÷ heures ouvrables">Taux</th>
                <th class="text-right" title="Jours (ou heures en régime horaire) ouvrables de l'employé — vide : ceux du mois">J/H ouv</th>
                <th class="text-right" title="Jours (ou heures) travaillés — vide : mois complet">J/H trav</th>
                <th class="text-right" title="Jours de congé payé, ajoutés aux jours travaillés">Congé</th>
                <th class="text-right" title="Jours fériés payés, ajoutés aux jours travaillés — vide : ceux du mois">Férié</th>
                <th class="text-right" title="Acompte déjà versé, déduit du net">Acom</th>
                <th class="text-right" title="Heures supplémentaires (majoration <?php echo e($P['maj_hs']); ?> %)">H. sup.</th>
                <th class="text-right">Primes</th>
                <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="text-right" title="<?php echo e($tk->code); ?> <?php echo e($tk->nom); ?> : nombre de tickets du mois<?php echo e($tk->valeurTicket() ? ' × '.n3($tk->valeurTicket()) : ' — valeur d’un ticket à renseigner dans la rubrique'); ?>"><?php echo e($tickets->count() > 1 ? \Illuminate\Support\Str::limit($tk->nom, 12) : 'Tickets resto'); ?><?php if (! ($tk->valeurTicket())): ?><span class="text-rose-600">!</span><?php endif; ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $colsRub; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="text-right" title="<?php echo e($rb->code); ?> <?php echo e($rb->nom); ?>"><?php echo e(\Illuminate\Support\Str::limit($rb->nom, 14)); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $s = $parId[$x['salarie_id']] ?? null; $id = $x['salarie_id']; $horaire = ($x['regime'] ?? 'mensuel') === 'horaire'; ?>
                <tr x-show="visible($el)" data-recherche="<?php echo e(mb_strtolower($x['nom'].' '.($x['matricule'] ?? ''))); ?>" data-departement="<?php echo e(mb_strtolower(trim((string) $s?->departement))); ?>"
                    data-profil="<?php echo e(mb_strtolower(trim((string) ($x['profil'] ?? $s?->profil)))); ?>" data-regime="<?php echo e($horaire ? 'horaire' : 'mensuel'); ?>">
                    <td class="text-slate-400"><?php echo e($i + 1); ?></td>
                    <td class="font-mono"><?php echo e($x['matricule'] ?? ''); ?></td>
                    <td class="whitespace-nowrap font-medium"><a href="<?php echo e(route('paie.employes.edit', $id)); ?>" class="hover:text-brand-700"><?php echo e($x['nom']); ?></a></td>
                    <?php $regI = $s ? \App\Services\PaieCalc::regulIrpp($s, $P) : false; $regP = $s ? \App\Services\PaieCalc::regulPrimes($s, $P) : false; ?>
                    <td class="text-center"><input type="hidden" name="regul[<?php echo e($id); ?>][irpp]" value="0" <?php if($lock): echo 'disabled'; endif; ?>><input type="checkbox" name="regul[<?php echo e($id); ?>][irpp]" value="1" <?php if($regI): echo 'checked'; endif; ?> <?php if($lock): echo 'disabled'; endif; ?>></td>
                    <td class="text-center"><input type="hidden" name="regul[<?php echo e($id); ?>][primes]" value="0" <?php if($lock): echo 'disabled'; endif; ?>><input type="checkbox" name="regul[<?php echo e($id); ?>][primes]" value="1" <?php if($regP): echo 'checked'; endif; ?> <?php if($lock): echo 'disabled'; endif; ?>></td>
                    <?php if((float) $x['net'] < -0.0005): ?>
                        <td class="num font-semibold text-red-600 dark:text-red-400" title="Net négatif : les retenues dépassent le salaire du mois"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'mr-1 inline h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'mr-1 inline h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><?php echo e(n3($x['net'])); ?></td>
                    <?php else: ?>
                        <td class="num font-semibold text-emerald-700 dark:text-emerald-400"><?php echo e(n3($x['net'])); ?></td>
                    <?php endif; ?>
                    <td class="num"><?php echo e(n3($x['brut'])); ?></td>
                    <td class="num"><?php echo e(n3($x['base'])); ?><?php if($horaire): ?><div class="text-[10px] text-slate-400">horaire</div><?php endif; ?></td>
                    <td class="num text-slate-500"><?php echo e(n3($x['taux_h'] ?? 0)); ?></td>
                    <?php if($lock): ?>
                        <td class="num"><?php echo e($nb($x['jours_mois'] ?? null)); ?></td><td class="num"><?php echo e($nb($x['pt_trav'] ?? null) ?: '—'); ?></td><td class="num"><?php echo e($nb($x['pt_conge'] ?? null) ?: '—'); ?></td>
                        <td class="num"><?php echo e($nb($x['pt_ferie'] ?? null) ?: '—'); ?></td><td class="num"><?php echo e(n3($x['acompte'] ?? 0) ?: '—'); ?></td><td class="num"><?php echo e($nb($x['hs'] ?? null) ?: '—'); ?></td><td class="num"><?php echo e(n3($x['prime']) ?: '—'); ?></td>
                    <?php else: ?>
                        <td><input type="number" step="0.5" min="0" name="pointage[<?php echo e($id); ?>][jo]" value="<?php echo e($nb($pt($id, 'jo'))); ?>" placeholder="<?php echo e($nb($horaire ? $P['heures_mois'] : $P['jours_mois'])); ?>" class="input-sm ml-auto w-16 text-right"></td>
                        <td><input type="number" step="0.5" min="0" name="pointage[<?php echo e($id); ?>][jours]" value="<?php echo e($nb($pt($id, 'jours'))); ?>" class="input-sm ml-auto w-16 text-right"></td>
                        <td><input type="number" step="0.5" min="0" name="pointage[<?php echo e($id); ?>][conge]" value="<?php echo e($nb($pt($id, 'conge'))); ?>" placeholder="<?php echo e($pt($id, 'conge') === null && ($x['pt_conge'] ?? 0) ? $nb($x['pt_conge']) : ''); ?>" title="<?php echo e(($x['pt_conge'] ?? 0) && $pt($id, 'conge') === null ? 'Jours du registre des congés (Congé → Saisie des congés)' : ''); ?><?php echo e(($x['pt_sans_solde'] ?? 0) ? ' · congé sans solde : '.$nb($x['pt_sans_solde']).' j' : ''); ?>" class="input-sm ml-auto w-14 text-right <?php echo e(($x['pt_sans_solde'] ?? 0) ? 'border-amber-400' : ''); ?>"></td>
                        <td><input type="number" step="0.5" min="0" name="pointage[<?php echo e($id); ?>][ferie]" value="<?php echo e($nb($pt($id, 'ferie'))); ?>" placeholder="<?php echo e($nb($paie?->jours_feries)); ?>" class="input-sm ml-auto w-14 text-right"></td>
                        <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][acompte]" value="<?php echo e($nb($pt($id, 'acompte'))); ?>" placeholder="<?php echo e($pt($id, 'acompte') === null && ($x['acompte'] ?? 0) ? $nb($x['acompte']) : ''); ?>" title="<?php echo e($pt($id, 'acompte') === null && ($x['acompte'] ?? 0) ? 'Acomptes du registre (Acompte → Saisie des acomptes)' : ''); ?>" class="input-sm ml-auto w-24 text-right"></td>
                        <td><input type="number" step="0.25" min="0" name="pointage[<?php echo e($id); ?>][hs]" value="<?php echo e(($x['hs'] ?? 0) ? $nb($x['hs']) : ''); ?>" class="input-sm ml-auto w-16 text-right"></td>
                        <td><input type="number" step="0.001" name="primes[<?php echo e($id); ?>]" value="<?php echo e($x['prime'] ? $nb($x['prime']) : ''); ?>" class="input-sm ml-auto w-24 text-right"></td>
                    <?php endif; ?>
                    <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($lock || ! $s || ! $tk->concerne($s)): ?>
                            <td class="num"><?php echo e($nb(collect($x['rubriques'] ?? [])->firstWhere('id', $tk->id)['quantite'] ?? null) ?: '—'); ?></td>
                        <?php else: ?>
                            <td><input type="number" step="1" min="0" name="tickets[<?php echo e($id); ?>][<?php echo e($tk->id); ?>]" value="<?php echo e($nb($nbTickets($id, $tk->id))); ?>" class="input-sm ml-auto w-16 text-right"></td>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $colsRub; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $l = collect($x['rubriques'] ?? [])->firstWhere('id', $rb->id); ?>
                        <td class="num <?php echo e(($l['sens'] ?? '') === 'retenue' ? 'text-rose-600' : ''); ?>"><?php echo e($l ? (($l['sens'] === 'retenue' ? '−' : '').n3($l['montant'])) : ''); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="<?php echo e(16 + $tickets->count() + $colsRub->count()); ?>"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun salarié à payer ce mois-ci']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun salarié à payer ce mois-ci']); ?>Ajoutez les employés du dossier (Employé → Nouvel employé). <?php echo $__env->renderComponent(); ?>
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
            <?php if(count($R)): ?>
                <tfoot class="border-t-2 border-slate-200 font-semibold"><tr>
                    <td colspan="5">Total (<?php echo e(count($R)); ?>)</td><td class="num"><?php echo e(n3($T['net'])); ?></td><td class="num"><?php echo e(n3($T['brut'])); ?></td><td colspan="6"></td>
                    <td class="num"><?php echo e(n3($T['acompte'] ?? 0)); ?></td><td></td><td class="num"><?php echo e(n3(array_sum(array_column($R, 'prime')))); ?></td>
                    <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e($nb(collect($R)->sum(fn ($x) => (float) (collect($x['rubriques'] ?? [])->firstWhere('id', $tk->id)['quantite'] ?? 0))) ?: ''); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $colsRub; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(n3(collect($R)->sum(fn ($x) => collect($x['rubriques'] ?? [])->where('id', $rb->id)->sum('montant')))); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr></tfoot>
            <?php endif; ?>
        </table>
    </form>

    
    <form id="form-supprimer" method="POST" action="<?php echo e(route('paie.supprimer')); ?>" onsubmit="return confirm('Supprimer toute la saisie de <?php echo e(mois_fr($mois)); ?> ?')"><?php echo csrf_field(); ?><input type="hidden" name="mois" value="<?php echo e($mois); ?>"></form>
    <form id="form-cloture" method="POST" action="<?php echo e(route('paie.cloturer')); ?>" onsubmit="return confirm('Clôturer la paie et la transmettre à la comptabilité ?')"><?php echo csrf_field(); ?><input type="hidden" name="mois" value="<?php echo e($mois); ?>"></form>
    <form id="form-actualiser" method="POST" action="<?php echo e(route('paie.mettre-a-jour')); ?>" onsubmit="return confirm('Recalculer les paies en brouillon avec les taux et le barème en vigueur ? Les paies clôturées ne changent pas.')"><?php echo csrf_field(); ?></form>
    <div class="mt-3 flex flex-wrap items-stretch gap-3">
        <div class="card card-b grid grid-cols-[auto_6rem] items-center gap-x-3 gap-y-1.5 text-sm">
            <span class="font-semibold">SMIG mensuel</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e(isset($kc['smig_mensuel']) ? n3($kc['smig_mensuel']) : '—'); ?></span>
            <span class="font-semibold">SMIG horaire</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e(isset($kc['smig_horaire']) ? n3($kc['smig_horaire']) : '—'); ?></span>
            <span class="font-semibold">CNSS salariale</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($P['cnssS']); ?> %</span>
            <span class="font-semibold">Arrondissement</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($P['arrondi']); ?></span>
        </div>
        <div class="card card-b flex flex-col justify-center gap-2">
            <button type="button" x-data @click="$dispatch('open-modal', 'paie-calculatrice'); $dispatch('paie-net-brut')" class="btn-secondary btn-sm justify-start" title="Calcul du brut à partir du net"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-primes" class="btn-secondary btn-sm justify-start" <?php if($lock): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-primes" class="btn-primary btn-sm justify-start" <?php if($lock): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-cloture" class="btn-secondary btn-sm justify-start" <?php if($lock || ! count($R)): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-supprimer" class="btn-secondary btn-sm justify-start text-rose-600" <?php if($lock || ! $paie): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <a href="<?php echo e(route('paie.edition', ['journal', 'imprimer', 'mois' => $mois])); ?>" target="_blank" class="btn-secondary btn-sm justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        <div class="card card-b flex flex-col justify-center gap-2">
            <button form="form-actualiser" class="btn-secondary btn-sm justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Actualiser tout</button>
            <a href="<?php echo e(route('paie.index', ['tab' => 'sal', 'mois' => $mois])); ?>" class="btn-secondary btn-sm justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'users','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'users','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Actif / Inactif</a>
        </div>
        <div class="card card-b flex flex-col justify-center gap-2">
            <button type="button" x-data @click="$dispatch('open-modal', 'paie-import-pointage')" class="btn-secondary btn-sm justify-start" <?php if($lock): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'upload','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'upload','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Importation Excel</button>
            <span class="btn-secondary btn-sm cursor-not-allowed justify-start opacity-50" title="Import depuis la pointeuse : à préciser"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'upload','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'upload','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Import Pointage</span>
        </div>
        <div class="flex items-center">
            <a href="<?php echo e(route('paie.index', ['tab' => 'variable', 'mois' => $mois])); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Variable</a>
        </div>
    </div>
</div>

<?php if(count($R)): ?>
    <div class="mt-6"><?php echo $__env->make('paie._alerte_net', ['R' => $R], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    <div class="mt-6 grid gap-4 sm:grid-cols-4">
        <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Masse salariale brute','value' => tnd($T['brut'], true, 0),'icon' => 'wallet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Masse salariale brute','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd($T['brut'], true, 0)),'icon' => 'wallet']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Net à payer','value' => tnd($T['net'], true, 0),'icon' => 'check','tone' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Net à payer','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd($T['net'], true, 0)),'icon' => 'check','tone' => 'green']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Retenues IRPP + CSS','value' => tnd($T['ras'], true, 0),'icon' => 'scale','tone' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Retenues IRPP + CSS','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd($T['ras'], true, 0)),'icon' => 'scale','tone' => 'amber']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Coût employeur','value' => tnd($T['cout'], true, 0),'icon' => 'trend']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Coût employeur','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd($T['cout'], true, 0)),'icon' => 'trend']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
    </div>
    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <div class="card card-b text-sm"><h3 class="card-t mb-3">Charges patronales du mois</h3>
            <div class="space-y-1.5"><div class="flex justify-between"><span>CNSS patronale (<?php echo e($P['cnssP']); ?> %)</span><span class="font-mono"><?php echo e(tnd($T['cnssP'])); ?></span></div><div class="flex justify-between"><span>TFP (<?php echo e($P['tfp']); ?> %)</span><span class="font-mono"><?php echo e(tnd($T['tfp'])); ?></span></div><div class="flex justify-between"><span>FOPROLOS (<?php echo e($P['fop']); ?> %)</span><span class="font-mono"><?php echo e(tnd($T['fop'])); ?></span></div></div></div>
        <div class="card card-b text-sm"><h3 class="card-t mb-3">Écriture de paie générée à la validation</h3>
            <table class="w-full"><?php $__currentLoopData = \App\Services\PaieCalc::lignes($T); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td class="py-0.5 font-mono text-xs"><?php echo e($l['compte']); ?></td><td class="text-slate-500"><?php echo e(\App\Services\Compta::libelle($l['compte'])); ?></td><td class="num"><?php echo e(n3($l['debit'])); ?></td><td class="num"><?php echo e(n3($l['credit'])); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></table></div>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/_saisie.blade.php ENDPATH**/ ?>