<?php use \App\Support\TypesPieces; ?>
<?php
    $titres = ['compta' => 'Comptabilité', 'immobilisations' => 'Immobilisations', 'paie' => 'Paie'];
    $retour = ['compta' => route('compta.index'), 'immobilisations' => route('immobilisations.index'), 'paie' => route('paie.index')][$destination];
    $valideur = auth()->user()->peutValider();
    $typesModule = collect(TypesPieces::TYPES)->filter(fn ($t) => $t[1] === $destination)->map(fn ($t) => $t[0]);
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Documents reçus — '.$titres[$destination]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Documents reçus — '.$titres[$destination])]); ?>
    <script>window.PLAN = <?php echo \Illuminate\Support\Js::from((object) \App\Services\Compta::plan())->toHtml() ?>; window.URL_COMPTES = <?php echo \Illuminate\Support\Js::from(route('compta.comptes.store'))->toHtml() ?>;</script>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Documents reçus des clients — '.$titres[$destination],'back' => $retour,'subtitle' => $destination === 'paie' ? 'Pointages, congés, acomptes et prêts importés dans la paie ; documents des salariés classés dans leur fiche.'
            : ($destination === 'immobilisations' ? 'Factures d’immobilisations et contrats de leasing lus automatiquement.' : 'Pièces comptables lues automatiquement et proposées dans leur journal, à vérifier et valider.')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Documents reçus des clients — '.$titres[$destination]),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($retour),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($destination === 'paie' ? 'Pointages, congés, acomptes et prêts importés dans la paie ; documents des salariés classés dans leur fiche.'
            : ($destination === 'immobilisations' ? 'Factures d’immobilisations et contrats de leasing lus automatiquement.' : 'Pièces comptables lues automatiquement et proposées dans leur journal, à vérifier et valider.'))]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route($route),'params' => ['vue' => $vue]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route($route)),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['vue' => $vue])]); ?>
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

    <?php if (! ($ia)): ?>
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'mt-0.5 h-4 w-4 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'mt-0.5 h-4 w-4 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
            <div>La lecture automatique (OCR par l’IA) n’est pas configurée : les documents arrivent ici « à saisir ». Ajoutez <span class="font-mono">ANTHROPIC_API_KEY</span> dans le fichier <span class="font-mono">.env</span> pour qu’ils soient lus et proposés automatiquement.
                Les relevés bancaires Excel / CSV et les pointages Excel sont déjà importés sans IA.</div>
        </div>
    <?php endif; ?>

    <div class="mb-4 flex gap-2">
        <a href="<?php echo e(route($route, ['vue' => 'en_cours'])); ?>" class="<?php echo e($vue === 'en_cours' ? 'btn-primary' : 'btn-secondary'); ?> btn-sm">À traiter</a>
        <a href="<?php echo e(route($route, ['vue' => 'tous'])); ?>" class="<?php echo e($vue === 'tous' ? 'btn-primary' : 'btn-secondary'); ?> btn-sm">Tous</a>
    </div>

    
    <?php if($destination === 'compta' && $proposees->isNotEmpty()): ?>
        <div class="card mb-6">
            <div class="card-h"><h2 class="card-t">Écritures proposées à valider</h2><span class="badge-amber"><?php echo e($proposees->count()); ?></span></div>
            <?php $__currentLoopData = $proposees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <form method="POST" action="<?php echo e(route('compta.proposees.update', $ep)); ?>" class="border-b border-slate-100 p-5 last:border-0 dark:border-slate-800"
                      x-data="{ l: <?php echo \Illuminate\Support\Js::from(array_values($ep->lignes))->toHtml() ?>, get d() { return this.l.reduce((s, x) => s + (+x.debit || 0), 0) }, get c() { return this.l.reduce((s, x) => s + (+x.credit || 0), 0) } }"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="mb-3 grid gap-3 md:grid-cols-6">
                        <input type="date" name="date" value="<?php echo e($ep->date->format('Y-m-d')); ?>" class="input-sm">
                        <select name="journal" class="input-sm"><?php $__currentLoopData = $journaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($ep->journal === $k): echo 'selected'; endif; ?>><?php echo e($k); ?> — <?php echo e($lib); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        <input name="libelle" value="<?php echo e($ep->libelle); ?>" class="input-sm md:col-span-3">
                        <?php if($ep->document): ?><a href="<?php echo e(route('ged.download', $ep->document)); ?>" class="btn-ghost btn-sm justify-self-end" title="Voir la pièce"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'eye','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'eye','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Pièce</a><?php endif; ?>
                    </div>
                    <table class="tbl">
                        <thead><tr><th>Compte</th><th>Libellé</th><th class="text-right">Débit</th><th class="text-right">Crédit</th><th></th></tr></thead>
                        <tbody>
                            <template x-for="(x, i) in l" :key="i">
                                <tr>
                                    <td class="!py-1.5"><input :name="`lignes[${i}][compte]`" x-model="x.compte" class="input-sm w-28 font-mono" data-compte autocomplete="off"></td>
                                    <td class="!py-1.5"><input :name="`lignes[${i}][libelle]`" x-model="x.libelle" class="input-sm"></td>
                                    <td class="!py-1.5"><input :name="`lignes[${i}][debit]`" x-model="x.debit" type="number" step="0.001" min="0" class="input-sm text-right"></td>
                                    <td class="!py-1.5"><input :name="`lignes[${i}][credit]`" x-model="x.credit" type="number" step="0.001" min="0" class="input-sm text-right"></td>
                                    <td class="!py-1.5"><button type="button" class="btn-icon" @click="l.splice(i, 1)" title="Retirer la ligne"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button></td>
                                </tr>
                            </template>
                            <tr><td colspan="2"><button type="button" class="btn-ghost btn-sm" @click="l.push({ compte: '', libelle: '', debit: 0, credit: 0 })"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Ligne</button></td>
                                <td class="text-right font-mono" x-text="d.toFixed(3)"></td><td class="text-right font-mono" x-text="c.toFixed(3)"></td>
                                <td><span x-show="Math.abs(d - c) > 0.0005" class="badge-red">Écart</span></td></tr>
                        </tbody>
                    </table>
                    <?php if($ep->anomalies): ?><ul class="mt-2 list-disc pl-5 text-xs text-amber-700"><?php $__currentLoopData = $ep->anomalies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($a); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php endif; ?>
                    <div class="mt-3 flex flex-wrap justify-end gap-2">
                        <button class="btn-secondary btn-sm">Enregistrer les corrections</button>
                        <?php if($valideur): ?>
                            <button class="btn-success btn-sm" form="ep-valider-<?php echo e($ep->id); ?>" title="Enregistrez d’abord vos corrections">Valider et passer au journal</button>
                            <button class="btn-secondary btn-sm !text-rose-600" form="ep-rejeter-<?php echo e($ep->id); ?>" onclick="return confirm('Rejeter cette écriture proposée ?')">Rejeter</button>
                        <?php endif; ?>
                    </div>
                </form>
                <?php if($valideur): ?>
                    <form id="ep-valider-<?php echo e($ep->id); ?>" method="POST" action="<?php echo e(route('compta.proposees.valider', $ep)); ?>" class="hidden"><?php echo csrf_field(); ?></form>
                    <form id="ep-rejeter-<?php echo e($ep->id); ?>" method="POST" action="<?php echo e(route('compta.proposees.rejeter', $ep)); ?>" class="hidden"><?php echo csrf_field(); ?></form>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-h"><h2 class="card-t">Documents</h2><span class="badge-gray"><?php echo e($docs->total()); ?></span></div>
        <?php $__empty_1 = true; $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $r = (array) $d->resultat;
                [$libStatut, $badge] = TypesPieces::STATUTS[$d->traitement] ?? ['Classé', 'badge-gray'];
                $liens = [];
                if (! empty($r['factures_recues'])) $liens[] = ['Factures d’achat', route('compta.index', ['tab' => 'ach', 'client' => $client->id])];
                if (! empty($r['factures_ventes'])) $liens[] = ['Factures de vente', route('compta.index', ['tab' => 'vte', 'client' => $client->id])];
                if (! empty($r['releve'])) $liens[] = ['Relevé bancaire', route('compta.index', ['tab' => 'bq', 'releve' => $r['releve'], 'client' => $client->id])];
                if (! empty($r['immobilisations'])) $liens[] = ['Registre des immobilisations', route('immobilisations.index', ['client' => $client->id])];
                if (! empty($r['mois'])) $liens[] = ['Paie de '.mois_fr($r['mois']), route('paie.index', ['mois' => $r['mois'], 'client' => $client->id])];
                if (! empty($r['salarie'])) $liens[] = ['Fiche du salarié', route('paie.employes.edit', $r['salarie'])];
            ?>
            <div class="border-b border-slate-100 px-5 py-4 last:border-0 dark:border-slate-800">
                <div class="flex flex-wrap items-start gap-3">
                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-[10px] font-bold uppercase text-brand-700 dark:bg-brand-500/10"><?php echo e(pathinfo($d->nom, PATHINFO_EXTENSION) ?: 'doc'); ?></div>
                    <div class="min-w-0 flex-1">
                        <div class="font-medium"><?php echo e($d->nom); ?> <span class="<?php echo e($badge); ?>"><?php echo e($libStatut); ?></span></div>
                        <div class="text-xs text-slate-500"><?php echo e(TypesPieces::libelle($d->type_piece)); ?><?php echo e($d->periode ? ' · '.mois_fr($d->periode) : ''); ?> · reçu le <?php echo e($d->created_at->format('d/m/Y H:i')); ?><?php echo e($d->deposant ? ' de '.$d->deposant->name : ''); ?></div>
                        <?php if($d->description): ?><div class="text-xs text-slate-600 dark:text-slate-400">« <?php echo e($d->description); ?> »</div><?php endif; ?>
                        <?php if($d->traitement_message): ?><div class="mt-1 text-sm"><?php echo e($d->traitement_message); ?></div><?php endif; ?>
                        <?php if(! empty($r['anomalies'])): ?><ul class="mt-1 list-disc pl-5 text-xs text-amber-700"><?php $__currentLoopData = array_slice((array) $r['anomalies'], 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($a); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php endif; ?>
                        <?php if($liens): ?><div class="mt-1 flex flex-wrap gap-3 text-xs"><?php $__currentLoopData = $liens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$l, $u]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e($u); ?>" class="font-medium text-brand-700 hover:underline"><?php echo e($l); ?> →</a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
                    </div>
                    <div class="flex shrink-0 flex-wrap items-center gap-1">
                        <a href="<?php echo e(route('ged.download', $d)); ?>" class="btn-icon" title="Télécharger"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a>
                        <?php if(in_array($d->traitement, ['a_saisir', 'erreur'], true)): ?>
                            <?php if($ia): ?><form method="POST" action="<?php echo e(route('pieces-recues.relancer', $d)); ?>"><?php echo csrf_field(); ?><button class="btn-secondary btn-sm">Relire</button></form><?php endif; ?>
                            <form method="POST" action="<?php echo e(route('pieces-recues.saisi', $d)); ?>"><?php echo csrf_field(); ?><button class="btn-secondary btn-sm" title="Je l’ai saisi à la main">Marquer saisi</button></form>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('pieces-recues.reclasser', $d)); ?>" class="flex items-center gap-1" x-data="{ o: false }"><?php echo csrf_field(); ?>
                            <button type="button" class="btn-ghost btn-sm" @click="o = !o" x-show="!o">Reclasser</button>
                            <select name="type_piece" class="input-sm w-56" x-show="o" x-cloak><?php $__currentLoopData = TypesPieces::parDestination(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g => $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><optgroup label="<?php echo e($g); ?>"><?php $__currentLoopData = $ts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($d->type_piece === $k): echo 'selected'; endif; ?>><?php echo e($lib); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></optgroup><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                            <button class="btn-secondary btn-sm" x-show="o" x-cloak>OK</button>
                        </form>
                    </div>
                </div>

                
                <?php if($destination === 'paie' && $d->traitement === 'propose' && ! empty($r['lignes']) && in_array($d->type_piece, ['etat_conges', 'etat_acomptes_prets'], true)): ?>
                    <form method="POST" action="<?php echo e(route('paie.recus.importer', $d)); ?>" class="mt-3 overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700"><?php echo csrf_field(); ?>
                        <table class="tbl">
                            <thead><tr><th></th><th>Salarié lu</th><th>Salarié du dossier</th><th>Détail</th></tr></thead>
                            <tbody>
                            <?php $__currentLoopData = $r['lignes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $match = \App\Http\Controllers\PaieDossierController::trouverSalarie($salaries, $l['matricule'] ?? null, $l['cin'] ?? null, $l['nom'] ?? null); ?>
                                <tr class="<?php echo e(! empty($l['importe']) ? 'opacity-50' : ''); ?>">
                                    <td><?php if(empty($l['importe'])): ?><input type="checkbox" name="importer[]" value="<?php echo e($i); ?>" <?php if($match): echo 'checked'; endif; ?> class="rounded border-slate-300 text-brand-600"><?php else: ?><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','class' => 'h-4 w-4 text-emerald-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'h-4 w-4 text-emerald-600']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><?php endif; ?></td>
                                    <td class="text-xs"><?php echo e($l['nom'] ?? ''); ?><?php echo e(! empty($l['matricule']) ? ' · mat. '.$l['matricule'] : ''); ?><?php echo e(! empty($l['cin']) ? ' · CIN '.$l['cin'] : ''); ?></td>
                                    <td><?php if(empty($l['importe'])): ?><select name="salarie[<?php echo e($i); ?>]" class="input-sm w-48"><option value="">— Choisir —</option><?php $__currentLoopData = $salaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->id); ?>" <?php if($match?->id === $s->id): echo 'selected'; endif; ?>><?php echo e($s->nomComplet()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php endif; ?></td>
                                    <td class="text-xs">
                                        <?php if($d->type_piece === 'etat_conges'): ?>
                                            <?php echo e(\App\Models\Conge::TYPES[$l['type'] ?? 'paye'] ?? 'Congé'); ?> du <?php echo e($l['du'] ?? '?'); ?> au <?php echo e($l['au'] ?? '?'); ?><?php echo e(! empty($l['jours']) ? ' ('.$l['jours'].' j)' : ''); ?>

                                        <?php else: ?>
                                            <?php echo e(['acompte' => 'Acompte', 'pret_societe' => 'Prêt société', 'pret_cnss' => 'Prêt CNSS'][$l['nature'] ?? 'acompte'] ?? ''); ?> de <?php echo e(tnd($l['montant'] ?? 0)); ?> le <?php echo e($l['date'] ?? '?'); ?>, retenue <?php echo e($l['mois_retenue'] ?? '?'); ?><?php echo e(! empty($l['nb_echeances']) ? ', '.$l['nb_echeances'].' échéance(s)' : ''); ?>

                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                        <div class="flex justify-end p-3"><button class="btn-primary btn-sm">Importer les lignes cochées dans la paie</button></div>
                    </form>
                <?php endif; ?>

                
                <?php if($destination === 'paie' && in_array($d->traitement, ['a_saisir', 'erreur'], true) && in_array($d->type_piece, ['contrat_travail', 'piece_identite', 'document_salarie'], true)): ?>
                    <form method="POST" action="<?php echo e(route('paie.recus.classer', $d)); ?>" class="mt-3 flex flex-wrap items-center gap-2"><?php echo csrf_field(); ?>
                        <select name="salarie_id" class="input-sm w-56" required><option value="">— Salarié —</option><?php $__currentLoopData = $salaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($s->id); ?>"><?php echo e($s->nomComplet()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        <select name="type" class="input-sm w-44"><?php $__currentLoopData = \App\Models\SalarieDocument::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if($k === 'photo') continue; ?><option value="<?php echo e($k); ?>" <?php if($k === \App\Services\TraitementPieces::typeDocumentSalarie($d->type_piece)): echo 'selected'; endif; ?>><?php echo e($lib); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        <button class="btn-primary btn-sm">Classer dans la fiche</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'folder','title' => $vue === 'en_cours' ? 'Aucun document à traiter' : 'Aucun document reçu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'folder','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($vue === 'en_cours' ? 'Aucun document à traiter' : 'Aucun document reçu')]); ?>
                Les documents de type <?php echo e($typesModule->map(fn ($t) => mb_strtolower($t))->implode(', ')); ?> envoyés par le client depuis son espace arrivent ici.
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
        <?php if($docs->hasPages()): ?><div class="p-4"><?php echo e($docs->links()); ?></div><?php endif; ?>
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
<?php /**PATH /var/www/resources/views/pieces-recues/index.blade.php ENDPATH**/ ?>