<?php $G = \App\Models\Setting::paie(); $u = fn($t) => route('paie.index', ['tab' => $t, 'mois' => $mois]); $lock = $paie && $paie->statut !== 'brouillon'; ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Paie']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paie']); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Paie','subtitle' => $client->nom.' · législation tunisienne (taux paramétrables)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paie','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · législation tunisienne (taux paramétrables)')]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('paie.index'),'params' => ['tab' => $tab, 'mois' => $mois]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.index')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['tab' => $tab, 'mois' => $mois])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $attributes = $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $component = $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
    <?php echo $__env->make('paie._barre', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php $nbRecus = \App\Models\Document::where('client_id', $client->id)->where('destination', 'paie')->whereIn('traitement', ['en_attente', 'propose', 'a_saisir', 'erreur'])->count(); ?>
    <?php if($nbRecus): ?>
        <a href="<?php echo e(route('paie.recus', ['client' => $client->id])); ?>" class="mb-4 flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm text-amber-800 hover:bg-amber-100 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e($nbRecus); ?> document(s) reçu(s) du client à traiter (pointage, congés, acomptes, prêts, documents des salariés) →</a>
    <?php else: ?>
        <div class="mb-4 text-right"><a href="<?php echo e(route('paie.recus', ['client' => $client->id, 'vue' => 'tous'])); ?>" class="text-xs font-medium text-brand-700 hover:underline">Documents reçus du client →</a></div>
    <?php endif; ?>

    <?php if($tab === 'calc'): ?>
        <?php echo $__env->make('paie._saisie', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'variable'): ?>
        <?php echo $__env->make('paie._saisie_variable', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'biblio'): ?>
        <?php echo $__env->make('paie._bibliographie', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'prets'): ?>
        <?php echo $__env->make('paie._prets', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'acomptes'): ?>
        <?php echo $__env->make('paie._acomptes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'conges'): ?>
        <?php echo $__env->make('paie._conges', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'conges-ant'): ?>
        <?php echo $__env->make('paie._conges_anterieurs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'stc'): ?>
        <?php echo $__env->make('paie._saisie_stc', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'rappel'): ?>
        <?php echo $__env->make('paie._saisie_rappel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'prime'): ?>
        <?php echo $__env->make('paie._saisie_prime', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'autre'): ?>
        <?php echo $__env->make('paie._saisie_autre', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php elseif($tab === 'sal'): ?>
        <?php
            $statut = in_array(request('statut'), ['actifs', 'inactifs'], true) ? request('statut') : 'tous';
            $liste = $statut === 'actifs' ? $salaries->filter->estActif() : ($statut === 'inactifs' ? $salaries->reject->estActif() : $salaries);
        ?>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3" x-data>
            <div class="flex items-center gap-3">
                <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Employés</h2>
                <div class="flex rounded-lg border border-slate-200 p-0.5 text-sm dark:border-slate-700">
                    <?php $__currentLoopData = ['tous' => 'Tous', 'actifs' => 'Actifs', 'inactifs' => 'Inactifs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('paie.index', ['tab' => 'sal', 'mois' => $mois, 'statut' => $c])); ?>" class="rounded-md px-3 py-1 <?php echo e($statut === $c ? 'bg-brand-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'); ?>"><?php echo e($l); ?>

                            (<?php echo e($c === 'tous' ? $salaries->count() : ($c === 'actifs' ? $salaries->filter->estActif()->count() : $salaries->reject->estActif()->count())); ?>)</a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="search" placeholder="Rechercher (nom, matricule, CIN)…" class="input-sm w-64" @input="document.querySelectorAll('[data-recherche]').forEach(l => l.hidden = !l.dataset.recherche.includes($event.target.value.toLowerCase()))">
                <a href="<?php echo e(route('paie.employes.create')); ?>" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Nouvel employé</a>
            </div>
        </div>
        <div class="card overflow-x-auto"><table class="tbl"><thead><tr><th>Mat.</th><th>Nom et prénom</th><th>CIN</th><th>Département</th><th>Contrat</th><th>Paiement</th><th class="text-right">Salaire de base</th><th>État</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $liste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/50" onclick="location.href='<?php echo e(route('paie.employes.edit', $e)); ?>'" data-recherche="<?php echo e(mb_strtolower($e->nomComplet().' '.$e->matricule.' '.$e->cin)); ?>">
                    <td class="font-mono text-xs"><?php echo e($e->matricule ?: '—'); ?></td>
                    <td><a href="<?php echo e(route('paie.employes.edit', $e)); ?>" class="font-medium hover:text-brand-700"><?php echo e($e->nomComplet()); ?></a><div class="text-xs text-slate-500"><?php echo e($e->poste); ?></div></td>
                    <td><?php echo e($e->cin ?: '—'); ?></td>
                    <td class="text-xs"><?php echo e($e->departement ?: '—'); ?></td>
                    <td class="text-xs"><?php echo e(\App\Models\Salarie::CONTRATS[$e->type_contrat] ?? '—'); ?><?php if($e->contrat_fin): ?><div class="<?php echo e($e->contrat_fin->isPast() ? 'text-rose-600' : 'text-slate-500'); ?>">jusqu’au <?php echo e($e->contrat_fin->format('d/m/Y')); ?></div><?php endif; ?></td>
                    <td class="text-xs"><?php echo e(\App\Models\Salarie::MODES[$e->mode_paiement] ?? '—'); ?><?php if($e->mode_paiement === 'virement'): ?><div class="<?php echo e($e->rib ? 'font-mono text-slate-500' : 'text-amber-600'); ?>"><?php echo e($e->rib ?: 'RIB manquant'); ?></div><?php endif; ?></td>
                    <td class="num"><?php echo e(tnd($e->salaire_base, false)); ?><?php if($e->regime === 'horaire'): ?><div class="text-xs text-slate-500">/ heure</div><?php endif; ?></td>
                    <td><span class="<?php echo e(['actif' => 'badge-green', 'suspendu' => 'badge-amber', 'sorti' => 'badge-gray'][$e->etat_presence] ?? 'badge-gray'); ?>"><?php echo e(\App\Models\Salarie::ETATS[$e->etat_presence] ?? $e->etat_presence); ?></span>
                        <?php if($e->date_sortie): ?><div class="text-xs text-slate-500">le <?php echo e($e->date_sortie->format('d/m/Y')); ?></div><?php endif; ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="8"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun employé']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun employé']); ?>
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
        </tbody></table></div>

    <?php elseif($tab === 'hist'): ?>
        <div class="card">
            <?php $__empty_1 = true; $__currentLoopData = $historique; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-3 last:border-0 dark:border-slate-800">
                    <div class="flex-1"><div class="font-medium capitalize"><?php echo e(mois_fr($p->mois)); ?></div><div class="text-xs text-slate-500"><?php echo e(count($p->resultats ?? [])); ?> salarié(s) · brut <?php echo e(tnd($p->totaux['brut'] ?? 0)); ?> · net <?php echo e(tnd($p->totaux['net'] ?? 0)); ?></div></div>
                    <span class="<?php echo e($p->statut === 'val' ? 'badge-green' : 'badge-amber'); ?>"><?php echo e($p->statut === 'val' ? 'Comptabilisée' : 'Transmise'); ?></span>
                    <a href="<?php echo e(route('paie.index', ['mois' => $p->mois])); ?>" class="btn-ghost btn-sm">Voir</a><a href="<?php echo e(route('paie.bulletins', ['mois' => $p->mois])); ?>" class="btn-ghost btn-sm">Bulletins</a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'wallet','title' => 'Aucune paie clôturée']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'wallet','title' => 'Aucune paie clôturée']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?> <?php endif; ?>
        </div>

    <?php elseif($tab === 'par'): ?>
        <form method="POST" action="<?php echo e(route('paie.parametres')); ?>" class="card"><?php echo csrf_field(); ?>
            <div class="card-h"><h2 class="card-t">Taux et barème</h2><span class="text-xs text-slate-400">Taux du cabinet, valeurs de départ à vérifier selon la législation en vigueur. CNSS salariale, accident du travail, TFP et FOPROLOS se règlent aussi par employeur (Fichier → Renseignements employeur).</span></div>
            <div class="card-b grid gap-4 md:grid-cols-4">
                <?php $__currentLoopData = ['cnssS' => 'CNSS salariale (%)', 'cnssP' => 'CNSS patronale (%)', 'at' => 'dont accident du travail (%)', 'tfp' => 'TFP (%)', 'fop' => 'FOPROLOS (%)', 'css' => 'Contribution sociale de solidarité (%)', 'frais' => 'Frais professionnels (%)', 'fraisMax' => 'Plafond frais professionnels (TND / an)', 'chef' => 'Déduction chef de famille (TND / an)', 'enf' => 'Déduction par enfant (TND / an)', 'enfMax' => 'Nombre max. d’enfants', 'enfEtu' => 'Déduction enfant étudiant (TND / an)', 'enfInf' => 'Déduction enfant infirme (TND / an)', 'parentTaux' => 'Parents à charge (% du revenu net)', 'parentMax' => 'Plafond par parent à charge (TND / an)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => $l,'name' => $k,'type' => 'number','step' => 'any','value' => $G[$k] ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($l),'name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($k),'type' => 'number','step' => 'any','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($G[$k] ?? null)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="md:col-span-4"><label class="label">Barème annuel IRPP (une tranche par ligne : plafond taux)</label><textarea name="bar" rows="8" class="input font-mono"><?php echo e($G['bar']); ?></textarea></div>
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-100 p-4 dark:border-slate-800">
                <?php if(auth()->user()->estChef()): ?><button name="reset" value="1" class="btn-secondary">Rétablir les valeurs de départ</button><button class="btn-primary">Enregistrer</button><?php else: ?><span class="text-sm text-slate-500">Modification réservée au chef comptable.</span><?php endif; ?>
            </div>
        </form>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/index.blade.php ENDPATH**/ ?>