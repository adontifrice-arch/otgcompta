
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Reprise de la balance N-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Reprise de la balance N-1']); ?>
    <script>window.PLAN = <?php echo \Illuminate\Support\Js::from((object) \App\Services\Compta::plan())->toHtml() ?>; window.URL_COMPTES = <?php echo \Illuminate\Support\Js::from(route('compta.comptes.store'))->toHtml() ?>;</script>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Reprise de la balance '.($annee - 1),'subtitle' => $client->nom.' · comptabilité tenue à partir de '.$annee,'back' => route('compta.index', ['tab' => 'bal', 'annee' => $annee])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Reprise de la balance '.($annee - 1)),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · comptabilité tenue à partir de '.$annee),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('compta.index', ['tab' => 'bal', 'annee' => $annee]))]); ?>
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

    <?php if($existante): ?>
        <div class="mb-4 flex flex-wrap items-center gap-2 rounded-xl border border-sky-200 bg-sky-50 px-4 py-2.5 text-sm text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> La balance <?php echo e($annee - 1); ?> a déjà été reprise le <?php echo e($existante->created_at?->format('d/m/Y')); ?> (<?php echo e($existante->lignes()->count()); ?> lignes).
            <a href="<?php echo e(route('compta.ecritures.show', $existante)); ?>" class="underline">Voir l’écriture</a> — un nouvel import la remplacera.
        </div>
    <?php endif; ?>

    <?php if(! $import): ?>
        <div class="card max-w-3xl">
            <div class="card-h"><h2 class="card-t">Importer la balance de clôture <?php echo e($annee - 1); ?></h2></div>
            <form method="POST" action="<?php echo e(route('compta.balance-n1.lire')); ?>" enctype="multipart/form-data" class="card-b space-y-4"><?php echo csrf_field(); ?>
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="md:col-span-2"><label class="label" for="bn-f">Balance (PDF, Excel ou Word)</label>
                        <input id="bn-f" type="file" name="fichier" accept=".pdf,.xlsx,.xls,.ods,.csv,.txt,.docx,.doc,.rtf" class="input" required></div>
                    <div><label class="label" for="bn-a">Exercice à tenir</label><input id="bn-a" type="number" name="annee" value="<?php echo e($annee); ?>" min="2000" max="2100" class="input" required>
                        <p class="mt-1 text-xs text-slate-400">La balance importée est celle de l’exercice précédent.</p></div>
                </div>
                <ul class="list-disc space-y-1 pl-5 text-xs text-slate-500">
                    <li>Les soldes de chaque compte sont lus (dernières colonnes Débit / Crédit, ou colonne Solde) ; les lignes de total et de regroupement sont écartées.</li>
                    <li>Vous contrôlez et corrigez les comptes lus avant l’enregistrement.</li>
                    <li>La balance est passée au journal des à-nouveaux le 31/12/<?php echo e($annee - 1); ?> : la balance <?php echo e($annee); ?> en reprend les comptes de bilan et le résultat <?php echo e($annee - 1); ?> (compte 121), et les états financiers et la liasse <?php echo e($annee); ?> ont leur colonne N-1.</li>
                </ul>
                <div class="flex justify-end"><button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Lire la balance</button></div>
            </form>
        </div>
    <?php else: ?>
        <?php
            $lignes = $import['lignes'];
            $doutes = count(array_filter($lignes, fn ($l) => $l['doute']));
            $methodes = ['pdf' => 'PDF', 'ia' => 'PDF lu par l’IA', 'xlsx' => 'Excel', 'xls' => 'Excel', 'ods' => 'Tableur', 'csv' => 'CSV', 'txt' => 'Texte', 'docx' => 'Word', 'doc' => 'Word', 'rtf' => 'Word (RTF)'];
        ?>
        <form method="POST" action="<?php echo e(route('compta.balance-n1.enregistrer')); ?>" class="space-y-4"
              x-data="{ l: <?php echo \Illuminate\Support\Js::from($lignes)->toHtml() ?>, plan: <?php echo \Illuminate\Support\Js::from(array_fill_keys(array_map('strval', array_keys($plan)), 1))->toHtml() ?>,
                        get d() { return this.l.reduce((s, x) => s + (+x.debit || 0), 0) }, get c() { return this.l.reduce((s, x) => s + (+x.credit || 0), 0) },
                        get ecart() { return Math.round((this.d - this.c) * 1000) / 1000 }, get nouveaux() { return this.l.filter(x => x.compte && ! this.plan[x.compte] && x.libelle).length },
                        inverser(x) { [x.debit, x.credit] = [x.credit, x.debit]; x.doute = false } }"
              @submit="$refs.json.value = JSON.stringify(l)"><?php echo csrf_field(); ?>
            <input type="hidden" name="annee" value="<?php echo e($import['annee']); ?>"><input type="hidden" name="lignes" x-ref="json">

            <div class="card">
                <div class="card-h flex-wrap gap-2">
                    <h2 class="card-t"><?php echo e($import['fichier']); ?></h2>
                    <span class="badge-gray"><?php echo e($methodes[$import['methode']] ?? $import['methode']); ?></span>
                    <span class="badge-blue"><span x-text="l.length"></span> comptes</span>
                    <?php if($doutes): ?><span class="badge-amber"><?php echo e($doutes); ?> sens à vérifier</span><?php endif; ?>
                </div>
                <div class="card-b space-y-2 text-sm">
                    <?php if($doutes): ?><p class="text-amber-700">⚠ Pour les comptes marqués « à vérifier », le sens du solde n’a pas pu être déduit des colonnes du fichier : il suit la nature du compte. Utilisez ⇄ pour l’inverser.</p><?php endif; ?>
                    <?php if($autres): ?><p class="text-amber-700">⚠ Le dossier contient déjà <?php echo e($autres); ?> écriture(s) datée(s) de <?php echo e($import['annee'] - 1); ?> ou avant : la reprise s’y ajoutera.</p><?php endif; ?>
                </div>
                <div class="max-h-[60vh] overflow-auto border-t border-slate-100 dark:border-slate-800">
                    <table class="tbl">
                        <thead class="sticky top-0 bg-white dark:bg-slate-900"><tr><th class="w-36">Compte</th><th>Intitulé</th><th class="w-40 text-right">Solde débiteur</th><th class="w-40 text-right">Solde créditeur</th><th class="w-28"></th></tr></thead>
                        <tbody>
                            <template x-for="(x, i) in l" :key="i">
                                <tr :class="x.doute ? 'bg-amber-50/70 dark:bg-amber-950/20' : ''">
                                    <td><input class="input !py-1 font-mono" x-model="x.compte" list="cpts-bn" aria-label="Compte"></td>
                                    <td><input class="input !py-1" x-model="x.libelle" aria-label="Intitulé">
                                        <p class="mt-0.5 text-xs" :class="plan[x.compte] ? 'text-slate-400' : 'text-sky-700'" x-text="plan[x.compte] ? '' : (x.libelle ? 'nouveau compte' : 'compte absent du plan')"></p></td>
                                    <td><input type="number" step="0.001" min="0" class="input !py-1 text-right font-mono" x-model.number="x.debit" aria-label="Solde débiteur"></td>
                                    <td><input type="number" step="0.001" min="0" class="input !py-1 text-right font-mono" x-model.number="x.credit" aria-label="Solde créditeur"></td>
                                    <td class="whitespace-nowrap text-right">
                                        <span x-show="x.doute" class="badge-amber">à vérifier</span>
                                        <button type="button" class="btn-icon" title="Inverser le sens du solde" @click="inverser(x)">⇄</button>
                                        <button type="button" class="btn-icon" title="Retirer" @click="l.splice(i, 1)"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','class' => 'h-4 w-4']); ?>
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
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot class="sticky bottom-0 bg-white font-semibold dark:bg-slate-900"><tr>
                            <td colspan="2"><button type="button" class="btn-secondary btn-sm" @click="l.push({compte: '', libelle: '', debit: 0, credit: 0, doute: false})">+ Compte</button>
                                <span class="ml-3" x-show="Math.abs(ecart) > 0.0005"><span class="badge-red">Écart <span x-text="tnd(Math.abs(ecart))"></span></span></span>
                                <span class="ml-3" x-show="Math.abs(ecart) <= 0.0005"><span class="badge-green">Équilibrée</span></span></td>
                            <td class="num" x-text="tnd(d)"></td><td class="num" x-text="tnd(c)"></td><td></td>
                        </tr></tfoot>
                    </table>
                </div>
                <datalist id="cpts-bn"><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($lib); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            </div>

            <div class="card"><div class="card-b space-y-3 text-sm">
                <label class="flex items-center gap-2"><input type="checkbox" name="ajouter_comptes" value="1" checked class="rounded border-slate-300 text-brand-600">
                    Ajouter au plan comptable les comptes absents, avec leur intitulé (<span x-text="nouveaux"></span>)</label>
                <div class="flex flex-wrap items-center gap-2" x-show="Math.abs(ecart) > 0.0005">
                    <label class="flex items-center gap-2"><input type="checkbox" name="ecart" value="1" class="rounded border-slate-300 text-brand-600"> Passer l’écart sur le compte d’attente</label>
                    <input name="compte_ecart" value="<?php echo e($attente); ?>" class="input w-32 font-mono" aria-label="Compte d’attente" data-compte autocomplete="off">
                </div>
            </div></div>

            <div class="flex justify-end gap-2">
                <button type="submit" form="bn-abandon" class="btn-secondary">Abandonner</button>
                <?php if($chef): ?><button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Enregistrer la reprise au 31/12/<?php echo e($import['annee'] - 1); ?></button>
                <?php else: ?><span class="self-center text-xs text-slate-500">Seul le chef comptable peut enregistrer la reprise.</span><?php endif; ?>
            </div>
        </form>
        <form id="bn-abandon" method="POST" action="<?php echo e(route('compta.balance-n1.abandonner')); ?>"><?php echo csrf_field(); ?></form>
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
<?php /**PATH /var/www/resources/views/compta/balance-n1.blade.php ENDPATH**/ ?>