<?php
    use App\Services\Amortissement as A;
    $chef = auth()->user()->peutValider();   // saisie et validation des écritures (chef, ou collaborateur autorisé)
    $u = fn ($t, $x = []) => route('immobilisations.index', ['tab' => $t, 'exercice' => $exercice] + $x);
    $natures = collect(A::NATURES)->map(fn ($n) => ['libelle' => $n[0], 'compte' => $n[1], 'amort' => $n[2], 'taux' => $n[3]]);
    $aComptabiliser = $etat->filter(fn ($l) => $l['ecart'] > 0.0005 && $l['immo']->amortissable());
    $aRegulariser = $etat->filter(fn ($l) => $l['ecart'] < -0.0005);
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Immobilisations']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Immobilisations']); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Immobilisations et amortissements','subtitle' => $client->nom.' · exercice '.$exercice]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Immobilisations et amortissements','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · exercice '.$exercice)]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('immobilisations.index'),'params' => ['tab' => $tab, 'exercice' => $exercice]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('immobilisations.index')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['tab' => $tab, 'exercice' => $exercice])]); ?>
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
        <form><input type="hidden" name="tab" value="<?php echo e($tab); ?>"><label class="sr-only" for="exo">Exercice</label><input id="exo" type="number" name="exercice" value="<?php echo e($exercice); ?>" class="input w-24" onchange="this.form.submit()"></form>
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
    <?php if (! ($chef)): ?><div class="mb-4 flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm text-amber-800"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Vous saisissez sans droit de validation : vous n’avez pas le droit de comptabiliser les dotations et les acquisitions.</div><?php endif; ?>

    <?php if (isset($component)) { $__componentOriginalb5964ceaff5596b67291a601bad6f23f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5964ceaff5596b67291a601bad6f23f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs','data' => ['active' => $tab,'items' => ['registre' => ['Registre ('.$biens->count().')', $u('registre')], 'dotations' => ['Dotations '.$exercice, $u('dotations')], 'etats' => ['États imprimables', $u('etats')], 'recus' => ['Documents reçus'.(($nbRecus = \App\Models\Document::where('client_id', $client->id)->where('destination', 'immobilisations')->whereIn('traitement', ['en_attente', 'propose', 'a_saisir', 'erreur'])->count()) ? ' ('.$nbRecus.')' : ''), route('immobilisations.recus', ['client' => $client->id])]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tab),'items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['registre' => ['Registre ('.$biens->count().')', $u('registre')], 'dotations' => ['Dotations '.$exercice, $u('dotations')], 'etats' => ['États imprimables', $u('etats')], 'recus' => ['Documents reçus'.(($nbRecus = \App\Models\Document::where('client_id', $client->id)->where('destination', 'immobilisations')->whereIn('traitement', ['en_attente', 'propose', 'a_saisir', 'erreur'])->count()) ? ' ('.$nbRecus.')' : ''), route('immobilisations.recus', ['client' => $client->id])]])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb5964ceaff5596b67291a601bad6f23f)): ?>
<?php $attributes = $__attributesOriginalb5964ceaff5596b67291a601bad6f23f; ?>
<?php unset($__attributesOriginalb5964ceaff5596b67291a601bad6f23f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb5964ceaff5596b67291a601bad6f23f)): ?>
<?php $component = $__componentOriginalb5964ceaff5596b67291a601bad6f23f; ?>
<?php unset($__componentOriginalb5964ceaff5596b67291a601bad6f23f); ?>
<?php endif; ?>

    <div x-data="{ e: {}, natures: <?php echo \Illuminate\Support\Js::from($natures)->toHtml() ?>, nouveau() { this.e = { nature: 'informatique', methode: 'lineaire', prorata: 'jour', taux: 33.33, date_mise_service: '<?php echo e(now()->format('Y-m-d')); ?>' }; this.$dispatch('open-modal', 'immo') } }">
    <?php if($tab === 'registre'): ?>
        <div class="mb-4 flex flex-wrap justify-end gap-2">
            <?php if($aImporter->count()): ?><button class="btn-secondary" @click="$dispatch('open-modal', 'import')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Importer des factures reçues (<?php echo e($aImporter->count()); ?>)</button><?php endif; ?>
            <button class="btn-primary" @click="nouveau()"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Ajouter une immobilisation</button>
        </div>
        <div class="card overflow-x-auto">
            <?php if($biens->count()): ?>
            <table class="tbl">
                <thead><tr><th>Bien</th><th>Nature</th><th>Mise en service</th><th>Méthode</th><th class="text-right">Valeur d’origine</th><th class="text-right">VNC 31/12/<?php echo e($exercice); ?></th><th>Acquisition</th><th></th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $biens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $s = A::situation($i, $exercice); ?>
                    <tr>
                        <td><div class="font-medium"><?php echo e($i->designation); ?></div><div class="text-xs text-slate-500"><?php echo e($i->fournisseur); ?><?php echo e($i->reference ? ' · '.$i->reference : ''); ?><?php echo e($i->date_cession ? ' · cédé le '.dfr($i->date_cession) : ''); ?></div></td>
                        <td class="text-xs"><?php echo e($i->libelleNature()); ?><div class="text-slate-400"><?php echo e($i->compteImmobilisation()); ?><?php echo e($i->compteAmortissement() ? ' / '.$i->compteAmortissement() : ''); ?></div></td>
                        <td><?php echo e(dfr($i->date_mise_service)); ?></td>
                        <td class="text-xs"><?php if($i->amortissable()): ?><?php echo e(A::METHODES[$i->methode]); ?> <?php echo e(number_format($i->taux, 2, ',', ' ')); ?> %<div class="text-slate-400">prorata <?php echo e(mb_strtolower(A::PRORATAS[$i->prorata])); ?><?php echo e($i->methode === 'degressif' ? ' · coef. '.number_format(A::coefficient($i->taux), 1, ',', '') : ''); ?></div><?php else: ?><span class="badge-gray">Non amortissable</span><?php endif; ?></td>
                        <td class="num"><?php echo e(tnd($i->valeur_origine, false)); ?></td>
                        <td class="num font-semibold"><?php echo e($i->date_mise_service->year <= $exercice ? tnd($s['vnc'], false) : '—'); ?></td>
                        <td class="text-xs">
                            <?php if($i->facture_recue_id): ?><span class="badge-green">Facture reçue</span>
                            <?php elseif($i->acquisition_ecriture_id): ?><span class="badge-green">Comptabilisée</span>
                            <?php elseif($chef): ?><form method="POST" action="<?php echo e(route('immobilisations.acquisition', $i)); ?>" onsubmit="return confirm('Passer l’écriture d’acquisition (D <?php echo e($i->compteImmobilisation()); ?><?php echo e($i->tva > 0 ? ' + D 4366' : ''); ?> / C 401) ?')"><?php echo csrf_field(); ?><button class="btn-secondary btn-sm">Comptabiliser</button></form>
                            <?php else: ?><span class="badge-amber">À comptabiliser</span><?php endif; ?>
                        </td>
                        <td class="whitespace-nowrap text-right">
                            <button class="btn-icon" title="Modifier" @click="e = <?php echo \Illuminate\Support\Js::from($i->only(['id', 'nature', 'designation', 'valeur_origine', 'tva', 'fournisseur', 'reference', 'methode', 'taux', 'prorata', 'valeur_residuelle']) + ['date_mise_service' => $i->date_mise_service->format('Y-m-d'), 'date_cession' => $i->date_cession?->format('Y-m-d')])->toHtml() ?>; $dispatch('open-modal', 'immo')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                            <?php if($i->dotationsComptabilisees->isEmpty() && ! $i->acquisition_ecriture_id): ?><?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('immobilisations.destroy', $i),'message' => 'Supprimer cette immobilisation du registre ?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('immobilisations.destroy', $i)),'message' => 'Supprimer cette immobilisation du registre ?']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal31d8dad53715b0a3883f430a1e78226c)): ?>
<?php $attributes = $__attributesOriginal31d8dad53715b0a3883f430a1e78226c; ?>
<?php unset($__attributesOriginal31d8dad53715b0a3883f430a1e78226c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal31d8dad53715b0a3883f430a1e78226c)): ?>
<?php $component = $__componentOriginal31d8dad53715b0a3883f430a1e78226c; ?>
<?php unset($__componentOriginal31d8dad53715b0a3883f430a1e78226c); ?>
<?php endif; ?><?php else: ?><span class="btn-icon cursor-not-allowed opacity-40" title="Écritures comptabilisées : suppression impossible"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <?php else: ?>
                <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'briefcase','title' => 'Aucune immobilisation']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'briefcase','title' => 'Aucune immobilisation']); ?>Ajoutez les biens du dossier ou importez-les depuis les factures reçues validées (comptes de classe 2). <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
            <?php endif; ?>
        </div>

    <?php elseif($tab === 'dotations'): ?>
        <?php if($aRegulariser->count()): ?>
            <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <b>À régulariser :</b> la dotation recalculée est inférieure au montant déjà comptabilisé pour
                <?php echo e($aRegulariser->map(fn ($l) => $l['immo']->designation.' ('.tnd(-$l['ecart']).')')->implode(', ')); ?>.
                Annulez les dotations <?php echo e($exercice); ?> puis comptabilisez à nouveau, ou passez une écriture de régularisation.
            </div>
        <?php endif; ?>
        <div class="card overflow-x-auto">
            <div class="card-h">
                <h2 class="card-t">Dotations de l’exercice <?php echo e($exercice); ?></h2>
                <?php if($chef): ?>
                    <div class="flex gap-2">
                        <?php if($ecritures->count()): ?><button class="btn-secondary btn-sm !text-rose-600" @click="$dispatch('open-modal', 'annuler')">Annuler les dotations <?php echo e($exercice); ?></button><?php endif; ?>
                        <form method="POST" action="<?php echo e(route('immobilisations.comptabiliser')); ?>"><?php echo csrf_field(); ?><input type="hidden" name="exercice" value="<?php echo e($exercice); ?>">
                            <button class="btn-primary btn-sm" <?php if($aComptabiliser->isEmpty()): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e($ecritures->count() && $aComptabiliser->count() ? 'Comptabiliser le complément' : 'Comptabiliser'); ?> (<?php echo e(tnd($aComptabiliser->sum('ecart'))); ?>)</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            <table class="tbl">
                <thead><tr><th>Bien</th><th>Compte</th><th class="text-right">Valeur d’origine</th><th class="text-right">Amort. antérieurs</th><th class="text-right">Dotation <?php echo e($exercice); ?></th><th class="text-right">Déjà comptabilisé</th><th class="text-right">Reste à passer</th><th class="text-right">VNC fin</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $etat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-medium"><?php echo e($l['immo']->designation); ?><div class="text-xs font-normal text-slate-500"><?php echo e($l['immo']->libelleNature()); ?></div></td>
                        <td class="text-xs"><?php echo e($l['immo']->compteAmortissement() ? '6811 / '.$l['immo']->compteAmortissement() : '—'); ?></td>
                        <td class="num"><?php echo e(tnd($l['immo']->valeur_origine, false)); ?></td>
                        <td class="num"><?php echo e(tnd($l['anterieur'], false)); ?></td>
                        <td class="num font-semibold"><?php echo e(tnd($l['dotation'], false)); ?></td>
                        <td class="num"><?php echo e(tnd($l['deja'], false)); ?></td>
                        <td class="num <?php echo e($l['ecart'] > 0.0005 ? 'text-amber-700 font-semibold' : ($l['ecart'] < -0.0005 ? 'text-rose-600' : 'text-slate-400')); ?>"><?php echo e(tnd($l['ecart'], false)); ?></td>
                        <td class="num"><?php echo e(tnd($l['vnc'], false)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="py-8 text-center text-sm text-slate-500">Aucune immobilisation en service en <?php echo e($exercice); ?>.</td></tr>
                <?php endif; ?>
                </tbody>
                <?php if($etat->count()): ?>
                <tfoot><tr class="font-semibold"><td colspan="2">Total</td><td class="num"><?php echo e(tnd($etat->sum(fn ($l) => $l['immo']->valeur_origine), false)); ?></td><td class="num"><?php echo e(tnd($etat->sum('anterieur'), false)); ?></td><td class="num"><?php echo e(tnd($etat->sum('dotation'), false)); ?></td><td class="num"><?php echo e(tnd($etat->sum('deja'), false)); ?></td><td class="num"><?php echo e(tnd($etat->sum('ecart'), false)); ?></td><td class="num"><?php echo e(tnd($etat->sum('vnc'), false)); ?></td></tr></tfoot>
                <?php endif; ?>
            </table>
        </div>

        <div class="card mt-6">
            <div class="card-h"><h2 class="card-t">Écritures du journal AMO – <?php echo e($exercice); ?></h2></div>
            <?php $__empty_1 = true; $__currentLoopData = $ecritures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="border-b border-slate-100 px-5 py-3 text-sm last:border-0 dark:border-slate-800">
                    <div class="flex justify-between"><span class="font-medium"><?php echo e(dfr($e->date)); ?> · <?php echo e($e->libelle); ?></span><span class="text-xs text-slate-500"><?php echo e($e->validePar?->name); ?> · <?php echo e($e->created_at->format('d/m/Y H:i')); ?></span></div>
                    <table class="mt-1 w-full text-xs"><?php $__currentLoopData = $e->lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $li): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td class="w-24 font-mono"><?php echo e($li->compte); ?></td><td><?php echo e(\App\Services\Compta::libelle($li->compte)); ?></td><td class="num w-32"><?php echo e($li->debit > 0 ? tnd($li->debit, false) : ''); ?></td><td class="num w-32"><?php echo e($li->credit > 0 ? tnd($li->credit, false) : ''); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></table>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'book','title' => 'Aucune dotation comptabilisée pour '.e($exercice).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'book','title' => 'Aucune dotation comptabilisée pour '.e($exercice).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
            <?php endif; ?>
        </div>

        <?php if($chef && $ecritures->count()): ?>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'annuler','title' => 'Annuler les dotations '.e($exercice).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'annuler','title' => 'Annuler les dotations '.e($exercice).'']); ?>
            <form method="POST" action="<?php echo e(route('immobilisations.annuler')); ?>" class="space-y-4"><?php echo csrf_field(); ?><input type="hidden" name="exercice" value="<?php echo e($exercice); ?>">
                <p class="text-sm">Les <?php echo e($ecritures->count()); ?> écriture(s) du journal AMO de <?php echo e($exercice); ?>, soit <b><?php echo e(tnd($ecritures->sum(fn ($e) => $e->lignes->sum('debit')))); ?></b>, seront supprimées. Les dotations pourront ensuite être comptabilisées à nouveau.</p>
                <div><label class="label" for="conf">Pour confirmer, saisissez l’exercice <b><?php echo e($exercice); ?></b></label><input id="conf" name="confirmation" class="input w-32" autocomplete="off" required></div>
                <div class="flex justify-end gap-2"><button type="button" class="btn-secondary" @click="$dispatch('close-modal')">Ne rien faire</button><button class="btn-danger">Annuler les dotations</button></div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
        <?php endif; ?>

    <?php else: ?>
        <div class="grid gap-6 md:grid-cols-2">
            <?php $__currentLoopData = ['tableau' => ['Tableau des immobilisations et amortissements', 'Valeurs d’origine, amortissements antérieurs, dotation '.$exercice.', cumul et VNC par nature, avec sous-totaux.'], 'plan' => ['Plan d’amortissement prévisionnel sur 5 ans', 'Dotations '.$exercice.' à '.($exercice + 4).' de chaque bien amortissable et VNC finale.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$t, $d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card card-b">
                    <h2 class="card-t"><?php echo e($t); ?></h2><p class="mt-1 text-sm text-slate-500"><?php echo e($d); ?></p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a class="btn-secondary btn-sm" target="_blank" href="<?php echo e(route('immobilisations.etat', [$k, 'imprimer', 'exercice' => $exercice])); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-3.5 w-3.5']); ?>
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
                        <a class="btn-secondary btn-sm" target="_blank" href="<?php echo e(route('immobilisations.etat', [$k, 'pdf', 'exercice' => $exercice])); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        <a class="btn-secondary btn-sm" href="<?php echo e(route('immobilisations.etat', [$k, 'xlsx', 'exercice' => $exercice])); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Excel</a>
                        <a class="btn-secondary btn-sm" href="<?php echo e(route('immobilisations.etat', [$k, 'docx', 'exercice' => $exercice])); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Word</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

        
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'immo','title' => 'Immobilisation','size' => 'max-w-3xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'immo','title' => 'Immobilisation','size' => 'max-w-3xl']); ?>
            <form method="POST" :action="e.id ? '<?php echo e(url('immobilisations')); ?>/' + e.id : '<?php echo e(route('immobilisations.store')); ?>'" class="grid gap-4 md:grid-cols-3">
                <?php echo csrf_field(); ?> <template x-if="e.id"><input type="hidden" name="_method" value="PUT"></template>
                <div class="md:col-span-2"><label class="label" for="i-des">Désignation *</label><input id="i-des" name="designation" class="input" x-model="e.designation" required></div>
                <div><label class="label" for="i-nat">Nature *</label>
                    <select id="i-nat" name="nature" class="input" x-model="e.nature" @change="e.taux = natures[e.nature].taux">
                        <template x-for="(n, k) in natures" :key="k"><option :value="k" x-text="n.libelle + ' (' + n.compte + ')'" :selected="k === e.nature"></option></template>
                    </select></div>
                <div><label class="label" for="i-date">Date de mise en service *</label><input id="i-date" type="date" name="date_mise_service" class="input" x-model="e.date_mise_service" required></div>
                <div><label class="label" for="i-vo">Valeur d’origine HT (TND) *</label><input id="i-vo" type="number" step="0.001" min="0" name="valeur_origine" class="input" x-model="e.valeur_origine" required></div>
                <div><label class="label" for="i-tva">TVA déductible (TND)</label><input id="i-tva" type="number" step="0.001" min="0" name="tva" class="input" x-model="e.tva"></div>
                <div><label class="label" for="i-four">Fournisseur</label><input id="i-four" name="fournisseur" class="input" x-model="e.fournisseur"></div>
                <div><label class="label" for="i-ref">Référence</label><input id="i-ref" name="reference" class="input" x-model="e.reference"></div>
                <div><label class="label" for="i-ces">Date de cession</label><input id="i-ces" type="date" name="date_cession" class="input" x-model="e.date_cession"></div>
                <template x-if="e.nature !== 'terrain'"><div class="grid gap-4 md:col-span-3 md:grid-cols-4">
                    <div><label class="label" for="i-meth">Méthode</label><select id="i-meth" name="methode" class="input" x-model="e.methode"><?php $__currentLoopData = A::METHODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    <div><label class="label" for="i-taux">Taux linéaire (%)</label><input id="i-taux" type="number" step="0.01" min="0" max="100" name="taux" class="input" x-model="e.taux">
                        <p class="mt-1 text-xs text-slate-400" x-show="+e.taux > 0">Durée <span x-text="(100 / e.taux).toFixed(1).replace('.', ',')"></span> ans<span x-show="e.methode === 'degressif'"> · coef. <span x-text="(100 / e.taux) <= 4 ? '1,5' : ((100 / e.taux) <= 6 ? '2' : '2,5')"></span></span></p></div>
                    <div><label class="label" for="i-pro">Prorata temporis</label><select id="i-pro" name="prorata" class="input" x-model="e.prorata"><?php $__currentLoopData = A::PRORATAS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    <div><label class="label" for="i-res">Valeur résiduelle</label><input id="i-res" type="number" step="0.001" min="0" name="valeur_residuelle" class="input" x-model="e.valeur_residuelle"></div>
                </div></template>
                <template x-if="e.nature === 'terrain'"><div class="md:col-span-3 text-sm text-slate-500"><input type="hidden" name="methode" value="lineaire"><input type="hidden" name="prorata" value="jour">Les terrains ne sont pas amortissables.</div></template>
                <div class="flex justify-end md:col-span-3"><button class="btn-primary">Enregistrer</button></div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>

        
        <?php if($aImporter->count()): ?>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'import','title' => 'Importer des factures reçues validées','size' => 'max-w-3xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'import','title' => 'Importer des factures reçues validées','size' => 'max-w-3xl']); ?>
            <form method="POST" action="<?php echo e(route('immobilisations.importer')); ?>" class="space-y-4"><?php echo csrf_field(); ?>
                <p class="text-sm text-slate-500">Factures validées imputées en classe 2. L’acquisition est déjà comptabilisée par la facture ; la nature et le taux sont proposés d’après le compte.</p>
                <table class="tbl"><thead><tr><th></th><th>Date</th><th>Fournisseur</th><th>Compte</th><th>Nature proposée</th><th class="text-right">HT</th></tr></thead><tbody>
                <?php $__currentLoopData = $aImporter; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><input type="checkbox" name="factures[]" value="<?php echo e($f->id); ?>" checked class="rounded border-slate-300 text-brand-600" aria-label="Importer la facture <?php echo e($f->reference); ?>"></td>
                        <td><?php echo e(dfr($f->date)); ?></td><td><?php echo e($f->fournisseur); ?><div class="text-xs text-slate-500"><?php echo e($f->description ?: $f->reference); ?></div></td>
                        <?php $immo = $f->lignesImmobilisations(); ?><td><?php echo e(implode(', ', array_unique(array_column($immo, 'compte')))); ?></td><td class="text-xs"><?php echo e(A::NATURES[A::natureDuCompte($immo[0]['compte'], $f->description.' '.$f->fournisseur)][0]); ?></td><td class="num"><?php echo e(tnd(array_sum(array_column($immo, 'ht')), false)); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody></table>
                <div class="flex justify-end"><button class="btn-primary">Importer la sélection</button></div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
        <?php endif; ?>
    </div>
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
<?php /**PATH /var/www/resources/views/immobilisations/index.blade.php ENDPATH**/ ?>