
<?php
    $pv = $saisie['vente'];
    $mVte = $modeles->where('type', 'vente');
    $produits = collect($plan)->filter(fn ($l, $n) => str_starts_with($n, '7') && strlen($n) >= 3);
?>
<div class="mb-4 flex flex-wrap justify-end gap-2">
    <button class="btn-secondary" x-data @click="$dispatch('fv-edit', {}); $dispatch('open-modal', 'fv')" title="Saisie libre, sans modèle"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Saisie libre</button>
    <a href="<?php echo e(route('compta.factures-modele', 'vente')); ?>" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Saisir une facture de vente</a>
</div>
<div class="card overflow-x-auto">
    <table class="tbl"><thead><tr><th>Date</th><th>Client</th><th>Compte</th><th class="text-right">HT</th><th class="text-right">TVA</th><th class="text-right">TTC</th><th>Statut</th><th></th></tr></thead><tbody>
    <?php $__empty_1 = true; $__currentLoopData = $ventes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e(dfr($f->date)); ?></td>
            <td><div class="font-medium"><?php echo e($f->tiers); ?></div><div class="text-xs text-slate-500"><?php echo e($f->reference); ?> <?php echo e($f->matricule_fiscal ? '· MF '.$f->matricule_fiscal : ''); ?> <?php echo e($f->description ? '· '.$f->description : ''); ?></div>
                <?php if($f->tva_suspension): ?><div class="mt-0.5"><span class="badge-amber" title="Attestation <?php echo e($f->suspension_ref); ?>">Suspension TVA · <?php echo e(tnd($f->tva_suspendue, false)); ?></span></div><?php endif; ?>
                <?php if($f->statut === 'rej'): ?><div class="text-xs text-rose-600">Motif : <?php echo e($f->motif_rejet); ?></div><?php endif; ?></td>
            <td class="text-xs"><?php $lf = $f->lignesSaisie(); ?> <?php if(count($lf) > 1): ?><?php $__currentLoopData = $lf; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><span class="font-mono"><?php echo e($x['compte'] ?: '—'); ?></span> <span class="text-slate-400"><?php echo e(n3($x['ht'])); ?> · <?php echo e((float) $x['tva_taux']); ?> %</span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php else: ?><?php echo e($f->compte ? $f->compte.' '.\App\Services\Compta::libelle($f->compte) : '—'); ?><?php endif; ?></td>
            <td class="num"><?php echo e(tnd($f->ht, false)); ?></td><td class="num"><?php echo e(tnd($f->tva, false)); ?></td><td class="num font-semibold"><?php echo e(tnd($f->ttc(), false)); ?></td>
            <td><?php if($f->statut === 'val'): ?><span class="badge-green">Comptabilisée</span><div class="mt-0.5 text-[11px] text-slate-400"><?php echo e($f->validePar?->name); ?></div><?php elseif($f->statut === 'rej'): ?><span class="badge-red">Rejetée</span><?php else: ?><span class="badge-amber">À valider</span><?php endif; ?></td>
            <td class="whitespace-nowrap text-right">
                <?php if($f->fichier): ?><a href="<?php echo e(route('compta.ventes.fichier', $f)); ?>" target="_blank" class="btn-icon" title="Pièce jointe"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a><?php endif; ?>
                <?php if($f->statut !== 'val'): ?>
                    <?php if($valideur && $f->statut === 'prop'): ?>
                        <form method="POST" action="<?php echo e(route('compta.ventes.valider', $f)); ?>" class="inline"><?php echo csrf_field(); ?><button class="btn-success btn-sm">Valider</button></form>
                        <form method="POST" action="<?php echo e(route('compta.ventes.rejeter', $f)); ?>" class="inline" onsubmit="this.motif.value = prompt('Motif du rejet ?') || ''"><?php echo csrf_field(); ?><input type="hidden" name="motif"><button class="btn-secondary btn-sm !text-rose-600">Rejeter</button></form>
                    <?php endif; ?>
                    <?php if($f->selonModele()): ?><a href="<?php echo e(route('compta.factures-modele', ['type' => 'vente', 'facture' => $f->id])); ?>" class="btn-icon" title="Modifier"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a><?php else: ?>
                    <button class="btn-icon" title="Modifier" x-data @click="$dispatch('fv-edit', <?php echo \Illuminate\Support\Js::from($f->only(['id', 'tiers', 'matricule_fiscal', 'reference', 'description', 'ht', 'tva_taux', 'tva', 'timbre', 'compte']) + ['lignes' => $f->lignesSaisie(), 'date' => $f->date->format('Y-m-d'), 'tva_suspension' => $f->tva_suspension, 'suspension_ref' => $f->suspension_ref, 'suspension_date' => $f->suspension_date?->format('Y-m-d')])->toHtml() ?>); $dispatch('open-modal', 'fv')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('compta.ventes.destroy', $f)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('compta.ventes.destroy', $f))]); ?>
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
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="8"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'invoice','title' => 'Aucune facture de vente']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'invoice','title' => 'Aucune facture de vente']); ?>Saisissez les factures émises par le client : elles seront comptabilisées au journal des ventes après validation. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr> <?php endif; ?>
    </tbody>
    <?php if($ventes->count()): ?>
        <tfoot><tr class="font-semibold"><td colspan="3">Total</td><td class="num"><?php echo e(tnd($ventes->sum('ht'), false)); ?></td><td class="num"><?php echo e(tnd($ventes->sum('tva'), false)); ?></td><td class="num"><?php echo e(tnd($ventes->sum(fn ($f) => $f->ttc()), false)); ?></td><td colspan="2"></td></tr></tfoot>
    <?php endif; ?>
    </table>
</div>

<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'fv','title' => 'Facture de vente','size' => 'max-w-4xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'fv','title' => 'Facture de vente','size' => 'max-w-4xl']); ?>
    <?php $propV = collect($pv['comptes'])->pluck('compte')->all(); ?>
    <datalist id="cpts-vte" data-plan><?php $__currentLoopData = $pv['comptes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c['compte']); ?>">★ TVA <?php echo e((float) $c['tva_taux']); ?> % — <?php echo e(\App\Services\Compta::libelle($c['compte'])); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(in_array((string) $n, $propV, true)) continue; ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
    <form method="POST" enctype="multipart/form-data"
          x-data="factureVentilee(<?php echo \Illuminate\Support\Js::from(['modeles' => $mVte->mapWithKeys(fn ($m) => [$m->id => $m->valeurs()]), 'defaut' => $pv['comptes'], 'taux' => \App\Services\Saisie::tauxParDefaut($pv),
              'vide' => ['timbre' => (float) $pv['timbre'], 'compte' => (string) $pv['compte'], 'date' => \App\Support\Exercice::dateParDefaut($client->id)]])->toHtml() ?>)"
          @fv-edit.window="ouvrir($event.detail)"
          :action="e.id ? '<?php echo e(url('comptabilite/ventes')); ?>/' + e.id : '<?php echo e(route('compta.ventes.store')); ?>'" class="grid gap-4 md:grid-cols-3"><?php echo csrf_field(); ?>
        <template x-if="e.id"><input type="hidden" name="_method" value="PUT"></template>
        <?php if($mVte->count()): ?>
            <div class="md:col-span-3 rounded-xl bg-slate-50 p-3 dark:bg-slate-800/40"><label class="label" for="fv-mod">Saisie rapide : partir d’un modèle</label>
                <select id="fv-mod" class="input" @change="appliquer($event.target.value); $event.target.value = ''"><option value="">— choisir un modèle —</option><?php $__currentLoopData = $mVte; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($m->id); ?>"><?php echo e($m->nom); ?><?php echo e(count($m->lignes()) > 1 ? ' · '.count($m->lignes()).' comptes' : ($m->compte ? ' · '.$m->compte : '')); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <?php endif; ?>
        <div><label class="label" for="fv-date">Date *</label><input id="fv-date" type="date" name="date" <?php echo \App\Support\Exercice::bornes($client->id); ?> class="input" x-model="e.date" required></div>
        <div class="md:col-span-2"><label class="label" for="fv-tiers">Client (acheteur) *</label><input id="fv-tiers" name="tiers" class="input" x-model="e.tiers" required></div>
        <div><label class="label" for="fv-mf">Matricule fiscal</label><input id="fv-mf" name="matricule_fiscal" class="input" x-model="e.matricule_fiscal"></div>
        <div><label class="label" for="fv-ref">N° de facture</label><input id="fv-ref" name="reference" class="input" x-model="e.reference"></div>
        <div><label class="label" for="fv-desc">Description</label><input id="fv-desc" name="description" class="input" x-model="e.description"></div>
                <div class="md:col-span-3">
                    <div class="mb-1 hidden grid-cols-12 gap-2 text-xs font-medium text-slate-500 md:grid"><div class="col-span-5">Compte de vente</div><div class="col-span-2 text-right">Montant HT</div><div class="col-span-2">TVA %</div><div class="col-span-2 text-right">Montant TVA</div></div>
                    <template x-for="(l, i) in lignes" :key="i">
                        <div class="mb-2 grid grid-cols-12 items-start gap-2" @focusin="active = i">
                            <div class="col-span-12 md:col-span-5"><input class="input font-mono" :class="lignes.length > 1 && active === i ? 'ring-1 ring-brand-400' : ''" list="cpts-vte" :name="`lignes[${i}][compte]`" x-model="l.compte" @change="compteChange(i)" data-compte autocomplete="off" placeholder="Compte — un nouveau numéro peut être créé" aria-label="Compte"><p data-compte-libelle class="mt-0.5 truncate text-xs text-slate-400" x-effect="$el.textContent = window.libelleCompte(l.compte)"></p></div>
                            <div class="col-span-4 md:col-span-2"><input type="number" step="0.001" min="0" class="input text-right" :name="`lignes[${i}][ht]`" x-model="l.ht" @input="calc(l)" placeholder="HT" aria-label="Montant HT"></div>
                            <div class="col-span-3 md:col-span-2"><input type="number" step="0.01" min="0" max="100" class="input" list="taux-tva" :name="`lignes[${i}][tva_taux]`" x-model="l.tva_taux" @input="calc(l)" aria-label="Taux de TVA"></div>
                            <div class="col-span-4 md:col-span-2"><input type="number" step="0.001" min="0" class="input text-right" :name="`lignes[${i}][tva]`" x-model="l.tva" placeholder="TVA" aria-label="Montant TVA"></div>
                            <div class="col-span-1"><button type="button" class="btn-icon" x-show="lignes.length > 1" @click="retirer(i)" title="Retirer la ligne"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button></div>
                        </div>
                    </template>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="btn-secondary btn-sm" @click="ajouter()">+ Ligne</button>
                        <div class="flex flex-wrap items-center gap-1" x-show="propositions.length"><span class="text-[11px] text-slate-400" x-text="(deModele ? 'Modèle' : 'Proposés') + (lignes.length > 1 ? ' (ligne ' + (active + 1) + ') :' : ' :')"></span><template x-for="c in propositions" :key="c.compte"><button type="button" class="!py-0.5" :class="lignes[active] && lignes[active].compte === c.compte ? 'badge-blue' : 'badge-gray'" @click="choisirCompte(c.compte)" :title="window.libelleCompte(c.compte)" x-text="c.compte + ' · ' + pourcent(c.tva_taux)"></button></template></div>
                        <div class="ml-auto text-sm">HT <b class="font-mono" x-text="tnd(totalHt)"></b> · <span x-text="e.tva_suspension ? 'TVA suspendue' : 'TVA'"></span> <b class="font-mono" x-text="tnd(totalTva)"></b> · TTC <b class="font-mono" x-text="tnd(ttc)"></b></div>
                    </div>
                </div>
        <div><label class="label" for="fv-tim">Droit de timbre (<?php echo e($pv['compte_timbre']); ?>)</label><input id="fv-tim" type="number" step="0.001" name="timbre" class="input" x-model="e.timbre"></div>
        <?php echo $__env->make('compta._suspension_tva', ['p' => 'fv'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="md:col-span-2"><label class="label" for="fv-fic">Pièce (PDF / image)</label><input id="fv-fic" type="file" name="fichier" accept=".pdf,image/*" class="input"></div>
        <div class="flex flex-wrap items-center justify-between gap-3 md:col-span-3">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="memoriser" value="1" class="rounded border-slate-300 text-brand-600"> Mémoriser comme modèle pour ce client</label>
            <button class="btn-primary">Enregistrer (en attente de validation)</button>
        </div>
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
<?php /**PATH /var/www/resources/views/compta/_ventes.blade.php ENDPATH**/ ?>