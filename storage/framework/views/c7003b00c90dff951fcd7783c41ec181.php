
<?php
    $pa = $saisie['achat']; $pv = $saisie['vente']; $pb = $saisie['banque'];
    $charges = collect($plan)->filter(fn ($l, $n) => preg_match('/^[26]/', $n) && ! preg_match('/^2[89]/', $n));
    $produits = collect($plan)->filter(fn ($l, $n) => str_starts_with($n, '7') && strlen($n) >= 3);
    $lib = fn ($n) => $n ? $n.' '.\App\Services\Compta::libelle((string) $n) : '—';
?>
<datalist id="cpts-param" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>

<div class="grid gap-6 xl:grid-cols-2">
    <form method="POST" action="<?php echo e(route('compta.parametres')); ?>" class="card" x-data="{ regles: <?php echo \Illuminate\Support\Js::from(array_values($pb['regles']))->toHtml() ?>, achats: <?php echo \Illuminate\Support\Js::from($pa['comptes'])->toHtml() ?>, ventes: <?php echo \Illuminate\Support\Js::from($pv['comptes'])->toHtml() ?> }"><?php echo csrf_field(); ?>
        <div class="card-h"><h2 class="card-t">Paramétrage de la saisie — <?php echo e($client->nom); ?></h2><?php if (! ($chef)): ?><span class="badge-gray">Lecture seule</span><?php endif; ?></div>
        <fieldset <?php if(! $chef): echo 'disabled'; endif; ?> class="space-y-6 p-5">
            <?php $lg = (int) ($saisie['comptes']['longueur'] ?? 0); ?>
            <div x-data="{ n: <?php echo e($lg); ?>, ex(c) { return this.n > c.length ? c.padEnd(this.n, '0') : c } }" class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800/40">
                <h3 class="mb-2 text-sm font-semibold">Numéros de compte des écritures</h3>
                <div class="grid items-end gap-3 md:grid-cols-3">
                    <div><label class="label" for="cpt-lg">Comptabiliser les pièces avec des comptes à</label>
                        <select id="cpt-lg" name="comptes[longueur]" class="input" x-model.number="n"><?php $__currentLoopData = \App\Services\Saisie::LONGUEURS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($lg === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    <div class="text-xs text-slate-500 md:col-span-2">
                        <p>Exemples : <span class="font-mono" x-text="'401 → ' + ex('401') + ' · 4366 → ' + ex('4366') + ' · 6061 → ' + ex('6061')"></span></p>
                        <p class="mt-1">Toutes les écritures du dossier (factures, paie, banque, amortissements, écritures manuelles) sont passées sur des comptes de cette longueur, complétés par des zéros ; un compte plus long est gardé tel quel.</p>
                    </div>
                    <label class="flex items-center gap-2 text-sm md:col-span-3" x-show="n > 0"><input type="checkbox" name="convertir" value="1" class="rounded border-slate-300 text-brand-600"> Convertir aussi les écritures déjà passées de ce dossier (sinon, anciens et nouveaux numéros coexistent dans la balance)</label>
                </div>
            </div>
            <div>
                <h3 class="mb-2 text-sm font-semibold">Factures d’achat</h3>
                <div class="grid gap-3 md:grid-cols-3">
                    <div><label class="label" for="pa-t">Compte fournisseur</label><input id="pa-t" name="achat[compte_tiers]" value="<?php echo e($pa['compte_tiers']); ?>" list="cpts-param" class="input font-mono" required data-compte autocomplete="off"><p data-compte-libelle class="mt-1 truncate text-xs text-slate-400"><?php echo e(\App\Services\Compta::libelle((string) $pa['compte_tiers'])); ?></p></div>
                    <div><label class="label" for="pa-tx">Taux de TVA général (%)</label><input id="pa-tx" type="number" step="0.01" min="0" max="100" name="achat[tva_taux]" value="<?php echo e($pa['tva_taux']); ?>" list="taux-tva" class="input" required><p class="mt-1 text-xs text-slate-400">Comptes non listés ci-dessous</p></div>
                    <div><label class="label" for="pa-tim">Droit de timbre</label><input id="pa-tim" type="number" step="0.001" min="0" name="achat[timbre]" value="<?php echo e($pa['timbre']); ?>" class="input"></div>
                    <div><label class="label" for="pa-rs">Retenue à la source (%)</label><input id="pa-rs" type="number" step="0.01" min="0" max="100" name="achat[retenue_taux]" value="<?php echo e($pa['retenue_taux']); ?>" class="input"></div>
                    <label class="flex items-center gap-2 text-sm md:col-span-3"><input type="hidden" name="achat[tva_deductible]" value="0"><input type="checkbox" name="achat[tva_deductible]" value="1" <?php if($pa['tva_deductible']): echo 'checked'; endif; ?> class="rounded border-slate-300 text-brand-600"> TVA récupérable par défaut (4366)</label>
                </div>
                <datalist id="cpts-charges" data-plan><?php $__currentLoopData = $charges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
                <div class="mt-3">
                    <div class="label">Comptes de charge proposés et leur taux de TVA <span class="font-normal text-slate-400">— le premier est proposé par défaut</span></div>
                    <template x-for="(x, i) in achats" :key="i">
                        <div class="mb-2 grid grid-cols-12 items-start gap-2">
                            <div class="col-span-7"><input class="input font-mono" placeholder="Compte (ex. 6061)" list="cpts-charges" :name="`achat[comptes][${i}][compte]`" x-model="x.compte" data-compte autocomplete="off" aria-label="Compte de charge"><p data-compte-libelle class="mt-0.5 truncate text-xs text-slate-400" x-init="$el.textContent = window.libelleCompte(x.compte)"></p></div>
                            <div class="col-span-4"><input type="number" step="0.01" min="0" max="100" class="input" list="taux-tva" placeholder="TVA %" :name="`achat[comptes][${i}][tva_taux]`" x-model="x.tva_taux" aria-label="Taux de TVA"></div>
                            <button type="button" class="btn-icon col-span-1" @click="achats.splice(i, 1)" title="Retirer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        </div>
                    </template>
                    <button type="button" class="btn-secondary btn-sm" @click="achats.push({compte: '', tva_taux: 19})">+ Compte de charge</button>
                </div>
            </div>
            <div>
                <h3 class="mb-2 text-sm font-semibold">Factures de vente</h3>
                <div class="grid gap-3 md:grid-cols-3">
                    <div><label class="label" for="pv-t">Compte client</label><input id="pv-t" name="vente[compte_tiers]" value="<?php echo e($pv['compte_tiers']); ?>" list="cpts-param" class="input font-mono" required data-compte autocomplete="off"><p data-compte-libelle class="mt-1 truncate text-xs text-slate-400"><?php echo e(\App\Services\Compta::libelle((string) $pv['compte_tiers'])); ?></p></div>
                    <div><label class="label" for="pv-tx">Taux de TVA général (%)</label><input id="pv-tx" type="number" step="0.01" min="0" max="100" name="vente[tva_taux]" value="<?php echo e($pv['tva_taux']); ?>" list="taux-tva" class="input" required><p class="mt-1 text-xs text-slate-400">Comptes non listés ci-dessous</p></div>
                    <div><label class="label" for="pv-tim">Droit de timbre</label><input id="pv-tim" type="number" step="0.001" min="0" name="vente[timbre]" value="<?php echo e($pv['timbre']); ?>" class="input"></div>
                    <div><label class="label" for="pv-ct">Compte du timbre</label><input id="pv-ct" name="vente[compte_timbre]" value="<?php echo e($pv['compte_timbre']); ?>" list="cpts-param" class="input font-mono" required data-compte autocomplete="off"><p data-compte-libelle class="mt-1 truncate text-xs text-slate-400"><?php echo e(\App\Services\Compta::libelle((string) $pv['compte_timbre'])); ?></p></div>
                </div>
                <datalist id="cpts-produits" data-plan><?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
                <div class="mt-3">
                    <div class="label">Comptes de vente proposés et leur taux de TVA <span class="font-normal text-slate-400">— le premier est proposé par défaut</span></div>
                    <template x-for="(x, i) in ventes" :key="i">
                        <div class="mb-2 grid grid-cols-12 items-start gap-2">
                            <div class="col-span-7"><input class="input font-mono" placeholder="Compte (ex. 705)" list="cpts-produits" :name="`vente[comptes][${i}][compte]`" x-model="x.compte" data-compte autocomplete="off" aria-label="Compte de vente"><p data-compte-libelle class="mt-0.5 truncate text-xs text-slate-400" x-init="$el.textContent = window.libelleCompte(x.compte)"></p></div>
                            <div class="col-span-4"><input type="number" step="0.01" min="0" max="100" class="input" list="taux-tva" placeholder="TVA %" :name="`vente[comptes][${i}][tva_taux]`" x-model="x.tva_taux" aria-label="Taux de TVA"></div>
                            <button type="button" class="btn-icon col-span-1" @click="ventes.splice(i, 1)" title="Retirer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        </div>
                    </template>
                    <button type="button" class="btn-secondary btn-sm" @click="ventes.push({compte: '', tva_taux: 19})">+ Compte de vente</button>
                </div>
            </div>
            <div>
                <h3 class="mb-2 text-sm font-semibold">Banque (import des relevés)</h3>
                <div class="grid gap-3 md:grid-cols-2">
                    <div><label class="label" for="pb-c">Compte de banque</label><input id="pb-c" name="banque[compte]" value="<?php echo e($pb['compte']); ?>" list="cpts-param" class="input font-mono" required data-compte autocomplete="off"><p data-compte-libelle class="mt-1 text-xs text-slate-400"><?php echo e(\App\Services\Compta::libelle((string) $pb['compte'])); ?></p></div>
                    <div><label class="label" for="pb-a">Compte d’attente</label><input id="pb-a" name="banque[attente]" value="<?php echo e($pb['attente']); ?>" list="cpts-param" class="input font-mono" required data-compte autocomplete="off"><p class="mt-1 text-xs text-slate-400"><span data-compte-libelle><?php echo e(\App\Services\Compta::libelle((string) $pb['attente'])); ?></span> — contrepartie des opérations non reconnues</p></div>
                </div>
                <div class="mt-3">
                    <div class="label">Règles d’affectation : si le libellé contient…</div>
                    <template x-for="(x, i) in regles" :key="i">
                        <div class="mb-2 grid grid-cols-12 gap-2">
                            <input class="input col-span-6" placeholder="Mot-clé (ex. STEG)" :name="`banque[regles][${i}][mot_cle]`" x-model="x.mot_cle" aria-label="Mot-clé">
                            <input class="input col-span-5 font-mono" placeholder="Compte" list="cpts-param" :name="`banque[regles][${i}][compte]`" x-model="x.compte" aria-label="Compte" data-compte autocomplete="off">
                            <button type="button" class="btn-icon col-span-1" @click="regles.splice(i, 1)" title="Retirer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        </div>
                    </template>
                    <button type="button" class="btn-secondary btn-sm" @click="regles.push({mot_cle: '', compte: ''})">+ Règle</button>
                </div>
            </div>
            <?php if($chef): ?><div class="flex justify-end"><button class="btn-primary">Enregistrer le paramétrage</button></div><?php endif; ?>
        </fieldset>
    </form>

    <div class="space-y-6 self-start">
    <?php $mf = \App\Models\ModeleFacture::where('client_id', $client->id)->orderBy('type')->orderBy('numero')->get()->groupBy('type'); ?>
    <div class="card">
        <div class="card-h"><h2 class="card-t">Paramètres des factures (modèles de saisie)</h2></div>
        <p class="px-5 pt-3 text-xs text-slate-500">Chaque modèle fixe le journal, les comptes TTC, FODEC, avance et timbre avec leur sens, et les lignes (objet, compte assiette, TVA) proposées à la saisie d’une facture.</p>
        <?php $__currentLoopData = \App\Models\ModeleFacture::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mt-3 flex items-center justify-between border-b border-slate-100 px-5 pb-1 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:border-slate-800">
                <span>Paramètres <?php echo e(mb_strtolower($l)); ?></span>
                <a href="<?php echo e(route('compta.modeles-factures', ['type' => $t, 'nouveau' => 1])); ?>" class="btn-secondary btn-sm normal-case tracking-normal">+ Modèle</a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $mf[$t] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('compta.modeles-factures', ['type' => $t, 'modele' => $mo->id])); ?>" class="flex items-center gap-3 border-b border-slate-100 px-5 py-2.5 text-sm hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/40">
                    <span class="font-mono text-xs text-slate-400"><?php echo e($mo->numero); ?></span>
                    <span class="min-w-0 flex-1"><span class="font-medium"><?php echo e($mo->libelle); ?></span> <span class="text-xs text-slate-500">· journal <?php echo e($mo->journal); ?> · <?php echo e(count($mo->lignesModele())); ?> ligne(s)</span></span>
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chevron-right','class' => 'h-4 w-4 text-slate-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-right','class' => 'h-4 w-4 text-slate-400']); ?>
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
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="px-5 py-2.5 text-sm text-slate-400">Aucun modèle : <a class="text-brand-600 hover:underline" href="<?php echo e(route('compta.modeles-factures', ['type' => $t, 'nouveau' => 1])); ?>">créer le paramétrage <?php echo e(mb_strtolower($l)); ?></a>.</p>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="h-3"></div>
    </div>
    <div class="card self-start" x-data="{ m: { comptes: [] } }" @mod-edit.window="m = Object.assign({ comptes: [] }, $event.detail); if (! m.comptes.length) m.comptes.push({ compte: '', tva_taux: 19 })">
        <div class="card-h"><h2 class="card-t">Modèles de la saisie libre</h2>
            <div class="flex gap-2">
                <button class="btn-secondary btn-sm" @click="$dispatch('mod-edit', {type: 'achat', tva_taux: <?php echo e(\App\Services\Saisie::tauxParDefaut($pa)); ?>, timbre: <?php echo e((float) $pa['timbre']); ?>, retenue_taux: <?php echo e((float) $pa['retenue_taux']); ?>, tva_deductible: '<?php echo e($pa['tva_deductible'] ? 1 : 0); ?>', comptes: [{ compte: <?php echo \Illuminate\Support\Js::from((string) $pa['compte'])->toHtml() ?>, tva_taux: <?php echo e(\App\Services\Saisie::tauxParDefaut($pa)); ?> }]}); $dispatch('open-modal', 'modele')">+ Achat</button>
                <button class="btn-secondary btn-sm" @click="$dispatch('mod-edit', {type: 'vente', tva_taux: <?php echo e(\App\Services\Saisie::tauxParDefaut($pv)); ?>, timbre: <?php echo e((float) $pv['timbre']); ?>, comptes: [{ compte: <?php echo \Illuminate\Support\Js::from((string) $pv['compte'])->toHtml() ?>, tva_taux: <?php echo e(\App\Services\Saisie::tauxParDefaut($pv)); ?> }]}); $dispatch('open-modal', 'modele')">+ Vente</button>
            </div>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $modeles->groupBy('type'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $liste): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="border-b border-slate-100 px-5 pb-1 pt-3 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:border-slate-800"><?php echo e(\App\Models\ModeleSaisie::TYPES[$type]); ?></div>
            <?php $__currentLoopData = $liste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-2.5 text-sm last:border-0 dark:border-slate-800">
                    <div class="min-w-0 flex-1"><div class="font-medium"><?php echo e($mo->nom); ?></div>
                        <div class="text-xs text-slate-500"><?php echo e($mo->tiers); ?><?php echo e($mo->tiers ? ' · ' : ''); ?><?php $__empty_2 = true; $__currentLoopData = $mo->lignes(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?><?php echo e($i ? ' · ' : ''); ?><span class="font-mono"><?php echo e($c['compte']); ?></span> <?php echo e((float) $c['tva_taux']); ?> %<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?> TVA <?php echo e((float) $mo->tva_taux); ?> %<?php endif; ?><?php echo e($mo->timbre > 0 ? ' · timbre '.n3($mo->timbre) : ''); ?><?php echo e($mo->retenue_taux > 0 ? ' · RS '.(float) $mo->retenue_taux.' %' : ''); ?></div></div>
                    <button class="btn-icon" title="Modifier" @click="$dispatch('mod-edit', <?php echo \Illuminate\Support\Js::from($mo->only(['id', 'type', 'nom', 'tiers', 'matricule_fiscal', 'description', 'tva_taux', 'timbre', 'retenue_taux']) + ['tva_deductible' => $mo->tva_deductible ? '1' : '0', 'comptes' => $mo->lignes()])->toHtml() ?>); $dispatch('open-modal', 'modele')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                    <?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('compta.modeles.destroy', $mo),'message' => 'Supprimer ce modèle ?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('compta.modeles.destroy', $mo)),'message' => 'Supprimer ce modèle ?']); ?>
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'copy','title' => 'Aucun modèle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'copy','title' => 'Aucun modèle']); ?>Créez un modèle par fournisseur ou client habituel (STEG, loyer, honoraires…), ou cochez « Mémoriser comme modèle » lors de la saisie d’une facture. <?php echo $__env->renderComponent(); ?>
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

        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'modele','title' => 'Modèle de saisie','size' => 'max-w-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'modele','title' => 'Modèle de saisie','size' => 'max-w-2xl']); ?>
            <form method="POST" :action="m.id ? '<?php echo e(url('comptabilite/modeles')); ?>/' + m.id : '<?php echo e(route('compta.modeles.store')); ?>'" class="grid gap-3 md:grid-cols-2"><?php echo csrf_field(); ?>
                <template x-if="m.id"><input type="hidden" name="_method" value="PUT"></template>
                <div><label class="label" for="mo-type">Type</label><select id="mo-type" name="type" class="input" x-model="m.type"><?php $__currentLoopData = \App\Models\ModeleSaisie::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label" for="mo-nom">Nom du modèle *</label><input id="mo-nom" name="nom" class="input" x-model="m.nom" required placeholder="ex. STEG électricité"></div>
                <div><label class="label" for="mo-tiers" x-text="m.type === 'vente' ? 'Client' : 'Fournisseur'"></label><input id="mo-tiers" name="tiers" class="input" x-model="m.tiers"></div>
                <div><label class="label" for="mo-mf">Matricule fiscal</label><input id="mo-mf" name="matricule_fiscal" class="input" x-model="m.matricule_fiscal"></div>
                <div class="md:col-span-2"><label class="label" for="mo-desc">Description proposée</label><input id="mo-desc" name="description" class="input" x-model="m.description"></div>
                <div class="md:col-span-2">
                    <div class="label"><span x-text="m.type === 'vente' ? 'Comptes de vente' : 'Comptes de charge / immobilisation'"></span> et leur taux de TVA <span class="font-normal text-slate-400">— le premier est appliqué</span></div>
                    <template x-for="(x, i) in m.comptes" :key="i">
                        <div class="mb-2 grid grid-cols-12 items-start gap-2">
                            <div class="col-span-7"><input class="input font-mono" placeholder="Compte" list="cpts-param" :name="`comptes[${i}][compte]`" x-model="x.compte" data-compte autocomplete="off" aria-label="Compte"><p data-compte-libelle class="mt-0.5 truncate text-xs text-slate-400" x-init="$el.textContent = window.libelleCompte(x.compte)"></p></div>
                            <div class="col-span-4"><input type="number" step="0.01" min="0" max="100" class="input" list="taux-tva" placeholder="TVA %" :name="`comptes[${i}][tva_taux]`" x-model="x.tva_taux" aria-label="Taux de TVA" required></div>
                            <button type="button" class="btn-icon col-span-1" @click="m.comptes.length > 1 ? m.comptes.splice(i, 1) : (m.comptes[0] = { compte: '', tva_taux: 19 })" title="Retirer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        </div>
                    </template>
                    <button type="button" class="btn-secondary btn-sm" @click="m.comptes.push({ compte: '', tva_taux: 19 })">+ Ligne compte · TVA</button>
                </div>
                <div><label class="label" for="mo-tim">Droit de timbre</label><input id="mo-tim" type="number" step="0.001" min="0" name="timbre" class="input" x-model="m.timbre"></div>
                <template x-if="m.type === 'achat'"><div><label class="label" for="mo-rs">Retenue à la source (%)</label><input id="mo-rs" type="number" step="0.01" min="0" max="100" name="retenue_taux" class="input" x-model="m.retenue_taux"></div></template>
                <template x-if="m.type === 'achat'"><div><label class="label" for="mo-ded">TVA récupérable</label><select id="mo-ded" name="tva_deductible" class="input" x-model="m.tva_deductible"><option value="1">Oui (4366)</option><option value="0">Non (incluse en charge)</option></select></div></template>
                <div class="flex justify-end md:col-span-2"><button class="btn-primary">Enregistrer le modèle</button></div>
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
    </div>

    
    <?php
        $mi = \App\Models\ModeleImport::where('client_id', $client->id)->orderBy('type')->orderBy('nom')->get();
        $jxImport = \App\Models\Ecriture::journaux($client->id);
        $requisesImport = collect(\App\Services\ImportJournal::REQUISES)->map(fn ($g) => collect($g)->flatten()->all())->all();
        $nouveauImport = ['id' => null, 'nom' => '', 'type' => 'achat', 'journal' => '', 'ligne_entete' => 1, 'par_entete' => '0', 'colonnes' => (object) [], 'ventilation' => []];
        // Colonnes ventilées proposées : libellé, compte et sens (achats au débit, ventes au crédit ; le tiers reçoit le solde)
        $ba = (string) ($pa['compte'] ?: '607'); $bv = (string) ($pv['compte'] ?: '707');
        $presets = [
            'achat' => [['HT 7 %', $ba, 'debit'], ['TVA 7 %', '4366', 'debit'], ['HT 13 %', $ba, 'debit'], ['TVA 13 %', '4366', 'debit'], ['HT 19 %', $ba, 'debit'],
                ['TVA 19 %', '4366', 'debit'], ['HT exonéré', $ba, 'debit'], ['HT en suspension', $ba, 'debit'], ['FODEC', '', 'debit'], ['Timbre', '6654', 'debit'],
                ['Retenue à la source', '', 'credit']],
            'vente' => [['HT 7 %', $bv, 'credit'], ['TVA 7 %', '4367', 'credit'], ['HT 13 %', $bv, 'credit'], ['TVA 13 %', '4367', 'credit'], ['HT 19 %', $bv, 'credit'],
                ['TVA 19 %', '4367', 'credit'], ['HT exonéré', $bv, 'credit'], ['HT en suspension', $bv, 'credit'], ['FODEC', '', 'credit'],
                ['Timbre', (string) ($pv['compte_timbre'] ?: '437'), 'credit'], ['Retenue à la source subie', '', 'debit']],
        ];
        $ignoresVent = ['ht', 'taux', 'tva', 'timbre', 'compte'];
    ?>
    <div class="card self-start" x-data="{ mi: <?php echo \Illuminate\Support\Js::from($nouveauImport)->toHtml() ?>, champs: <?php echo \Illuminate\Support\Js::from(\App\Services\ImportJournal::CHAMPS)->toHtml() ?>, requises: <?php echo \Illuminate\Support\Js::from($requisesImport)->toHtml() ?>, presets: <?php echo \Illuminate\Support\Js::from($presets)->toHtml() ?>, ignores: <?php echo \Illuminate\Support\Js::from($ignoresVent)->toHtml() ?>,
            ventile() { return ['achat', 'vente'].includes(this.mi.type) && this.mi.ventilation.length > 0 },
            requis(cle) { return this.ventile() ? cle === 'date' : this.requises[this.mi.type].includes(cle) },
            ajouter(p) { this.mi.ventilation.push({ libelle: p ? p[0] : '', colonne: '', compte: p ? p[1] : '', sens: p ? p[2] : (this.mi.type === 'vente' ? 'credit' : 'debit') }) } }"
         @mi-edit.window="mi = Object.assign(<?php echo \Illuminate\Support\Js::from($nouveauImport)->toHtml() ?>, $event.detail); mi.colonnes = Object.assign({}, mi.colonnes || {}); mi.ventilation = (mi.ventilation || []).map(v => Object.assign({}, v))">
        <div class="card-h"><h2 class="card-t">Modèles d’import Excel</h2>
            <button class="btn-secondary btn-sm" @click="$dispatch('mi-edit', {}); $dispatch('open-modal', 'modele-import')">+ Modèle d’import</button>
        </div>
        <p class="px-5 pt-3 text-xs text-slate-500">Pour un tableau Excel qui revient chaque mois (état de caisse, journal des ventes d’un logiciel, état de paie…), indiquez une fois la ligne d’en-tête et la colonne de chaque donnée ; choisissez ensuite le modèle dans « Journal & écritures → Importer Excel ». Sans modèle, l’en-tête est reconnu automatiquement.</p>
        <?php $__empty_1 = true; $__currentLoopData = $mi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-2.5 text-sm last:border-0 dark:border-slate-800">
                <div class="min-w-0 flex-1"><div class="font-medium"><?php echo e($mo->nom); ?></div>
                    <div class="text-xs text-slate-500"><?php echo e(\App\Services\ImportJournal::TYPES[$mo->type] ?? $mo->type); ?><?php echo e($mo->journal ? ' · journal '.$mo->journal : ''); ?> · <?php echo e($mo->ligne_entete ? 'en-tête ligne '.$mo->ligne_entete : 'sans en-tête'); ?>

                        · <?php $__currentLoopData = $mo->colonnesDefinies(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo e($loop->first ? '' : ', '); ?><?php echo e(\App\Services\ImportJournal::CHAMPS[$mo->type][$k] ?? $k); ?> <span class="font-mono"><?php echo e($mo->par_entete ? '« '.$v.' »' : $v); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $mo->ventilation(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>, <?php echo e($v['libelle']); ?> <span class="font-mono"><?php echo e($mo->par_entete ? '« '.$v['colonne'].' »' : $v['colonne']); ?> → <?php echo e($v['compte']); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
                <button class="btn-icon" title="Modifier" @click="$dispatch('mi-edit', <?php echo \Illuminate\Support\Js::from(['id' => $mo->id, 'nom' => $mo->nom, 'type' => $mo->type, 'journal' => (string) $mo->journal, 'ligne_entete' => $mo->ligne_entete, 'par_entete' => $mo->par_entete ? '1' : '0', 'colonnes' => (object) $mo->colonnesDefinies(), 'ventilation' => $mo->ventilation()])->toHtml() ?>); $dispatch('open-modal', 'modele-import')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('compta.modeles-import.destroy', $mo),'message' => 'Supprimer ce modèle d’import ?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('compta.modeles-import.destroy', $mo)),'message' => 'Supprimer ce modèle d’import ?']); ?>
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
            <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'upload','title' => 'Aucun modèle d’import']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'upload','title' => 'Aucun modèle d’import']); ?>L’import Excel reconnaît l’en-tête automatiquement ; créez un modèle quand les colonnes d’un tableau ne sont pas reconnues. <?php echo $__env->renderComponent(); ?>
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

        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'modele-import','title' => 'Modèle d’import Excel','size' => 'max-w-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'modele-import','title' => 'Modèle d’import Excel','size' => 'max-w-2xl']); ?>
            <form method="POST" :action="mi.id ? '<?php echo e(url('comptabilite/modeles-import')); ?>/' + mi.id : '<?php echo e(route('compta.modeles-import.store')); ?>'" class="grid gap-3 md:grid-cols-2"><?php echo csrf_field(); ?>
                <template x-if="mi.id"><input type="hidden" name="_method" value="PUT"></template>
                <div><label class="label" for="mi-nom">Nom du modèle *</label><input id="mi-nom" name="nom" class="input" x-model="mi.nom" required maxlength="100" placeholder="ex. Ventes du logiciel de caisse"></div>
                <div><label class="label" for="mi-type">Tableau *</label><select id="mi-type" name="type" class="input" x-model="mi.type"><?php $__currentLoopData = \App\Services\ImportJournal::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label" for="mi-j">Journal proposé</label><select id="mi-j" name="journal" class="input" x-model="mi.journal"><option value="">— au choix lors de l’import —</option><?php $__currentLoopData = $jxImport; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($k); ?> — <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label" for="mi-l">Ligne de l’en-tête *</label><input id="mi-l" type="number" min="0" max="100" name="ligne_entete" class="input" x-model.number="mi.ligne_entete" required>
                    <p class="mt-1 text-xs text-slate-400">Les données commencent à la ligne suivante ; 0 si le tableau n’a pas d’en-tête.</p></div>
                <div class="md:col-span-2"><label class="label" for="mi-p">Repérer les colonnes par</label>
                    <select id="mi-p" name="par_entete" class="input" x-model="mi.par_entete"><option value="0">Leur lettre dans Excel (A, B, C…)</option><option value="1">Le texte de leur en-tête (ex. « Montant HT »)</option></select></div>
                <div class="md:col-span-2">
                    <div class="label">Colonnes <span class="font-normal text-slate-400">— * indispensable ; laissez vide une donnée absente du tableau</span></div>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <template x-for="[cle, lib] in Object.entries(champs[mi.type] || {})" :key="mi.type + cle">
                            <div class="flex items-center gap-2" x-show="! (ventile() && ignores.includes(cle))">
                                <label class="w-40 shrink-0 text-sm" :for="'mi-c-' + cle"><span x-text="lib"></span><span x-show="requis(cle)" class="text-rose-500"> *</span></label>
                                <input class="input" :class="mi.par_entete === '1' ? '' : 'w-20 font-mono uppercase'" :id="'mi-c-' + cle" :name="`colonnes[${cle}]`" x-model="mi.colonnes[cle]"
                                       :maxlength="mi.par_entete === '1' ? 100 : 3" :placeholder="mi.par_entete === '1' ? lib : '—'" autocomplete="off">
                            </div>
                        </template>
                    </div>
                    <p class="mt-2 text-xs text-slate-500" x-show="(mi.type === 'achat' || mi.type === 'vente') && ! ventile()">HT ou TTC suffit : l’autre montant est calculé. Sans colonne de compte, les comptes du paramétrage ci-contre sont appliqués. Pour plusieurs taux de TVA, des montants exonérés ou le FODEC, utilisez les colonnes ventilées ci-dessous.</p>
                    <p class="mt-2 text-xs text-slate-500" x-show="ventile()">Avec des colonnes ventilées : TTC facultatif (contrôle de la somme des colonnes) ; compte fournisseur / client facultatif (sinon celui du paramétrage).</p>
                    <p class="mt-2 text-xs text-slate-500" x-show="mi.type === 'caisse'">Recette et Dépense, ou une seule colonne Montant (positive pour une recette, négative pour une dépense).</p>
                </div>
                
                <div class="rounded-xl bg-slate-50 p-3 md:col-span-2 dark:bg-slate-800/40" x-show="mi.type === 'achat' || mi.type === 'vente'">
                    <div class="label">Colonnes ventilées <span class="font-normal text-slate-400">— chaque montant au compte indiqué ; le compte <span x-text="mi.type === 'vente' ? 'client' : 'fournisseur'"></span> reçoit le solde</span></div>
                    <template x-for="(v, i) in mi.ventilation" :key="i">
                        <div class="mb-2 grid grid-cols-12 items-center gap-2">
                            <input class="input col-span-4" :name="`ventilation[${i}][libelle]`" x-model="v.libelle" placeholder="Libellé (ex. HT 7 %)" maxlength="60" aria-label="Libellé de la colonne">
                            <input class="input col-span-2" :class="mi.par_entete === '1' ? '' : 'font-mono uppercase'" :name="`ventilation[${i}][colonne]`" x-model="v.colonne"
                                   :placeholder="mi.par_entete === '1' ? 'En-tête' : 'Col.'" :maxlength="mi.par_entete === '1' ? 100 : 3" aria-label="Colonne du fichier" autocomplete="off">
                            <input class="input col-span-3 font-mono" :name="`ventilation[${i}][compte]`" x-model="v.compte" list="cpts-param" placeholder="Compte" data-compte autocomplete="off" aria-label="Compte">
                            <select class="input col-span-2" :name="`ventilation[${i}][sens]`" x-model="v.sens" aria-label="Sens"><option value="debit">Débit</option><option value="credit">Crédit</option></select>
                            <button type="button" class="btn-icon col-span-1" @click="mi.ventilation.splice(i, 1)" title="Retirer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        </div>
                    </template>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="p in (presets[mi.type] || [])" :key="p[0]">
                            <button type="button" class="btn-secondary btn-sm" @click="ajouter(p)" :disabled="mi.ventilation.some(v => v.libelle === p[0])" x-text="'+ ' + p[0]"></button>
                        </template>
                        <button type="button" class="btn-secondary btn-sm" @click="ajouter(null)">+ Autre colonne</button>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Ex. à l’achat : HT 7 % → 6061 au débit, TVA 7 % → 4366 au débit, FODEC → le compte choisi, retenue à la source → au crédit (elle diminue la dette fournisseur). Un compte laissé vide (FODEC, retenue) est à compléter.</p>
                </div>
                <div class="flex justify-end md:col-span-2"><button class="btn-primary">Enregistrer le modèle</button></div>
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
    </div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/compta/_parametrage.blade.php ENDPATH**/ ?>