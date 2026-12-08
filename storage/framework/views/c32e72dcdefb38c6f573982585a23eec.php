
<?php
    $avecCompte = in_array($tab, ['jnl', 'bq', 'ach', 'vte'], true);
    $aide = ['ach' => 'Montant HT ou TTC · fournisseur, description, n° de facture', 'vte' => 'Montant HT ou TTC · client, description, n° de facture',
        'bq' => 'Montant au débit ou au crédit · libellé de l’opération', 'jnl' => 'Montant d’une ligne au débit ou au crédit · libellé de l’écriture'][$tab];
    $effacer = route('compta.index', array_filter(['tab' => $tab, 'annee' => $annee, 'journal' => request('journal'), 'releve' => $releve->id ?? null]));
?>
<div x-data="{ ouvert: <?php echo \Illuminate\Support\Js::from($rech->active())->toHtml() ?> }" @recherche.window="ouvert = ! ouvert; if (ouvert) $nextTick(() => $refs.premier.focus())" x-show="ouvert" x-cloak class="card mb-4">
    <form method="GET" action="<?php echo e(route('compta.index')); ?>" class="p-4">
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>"><input type="hidden" name="annee" value="<?php echo e($annee); ?>">
        <?php if(request('journal')): ?><input type="hidden" name="journal" value="<?php echo e(request('journal')); ?>"><?php endif; ?>
        <?php if($tab === 'bq' && ($releve ?? null)): ?><input type="hidden" name="releve" value="<?php echo e($releve->id); ?>"><?php endif; ?>
        <?php if($tab === 'bq' && request()->filled('statut')): ?><input type="hidden" name="statut" value="<?php echo e(request('statut')); ?>"><?php endif; ?>
        <div class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-2"><label class="label" for="r-du">Du</label><input id="r-du" x-ref="premier" type="date" name="du" value="<?php echo e($rech->du); ?>" class="input"></div>
            <div class="lg:col-span-2"><label class="label" for="r-au">Au</label><input id="r-au" type="date" name="au" value="<?php echo e($rech->au); ?>" class="input"></div>
            <div class="lg:col-span-2"><label class="label" for="r-min">Montant de</label><input id="r-min" name="min" value="<?php echo e($rech->min !== null ? number_format($rech->min, 3, ',', ' ') : ''); ?>" class="input text-right font-mono" inputmode="decimal" placeholder="0,000"></div>
            <div class="lg:col-span-2"><label class="label" for="r-max">à</label><input id="r-max" name="max" value="<?php echo e($rech->max !== null ? number_format($rech->max, 3, ',', ' ') : ''); ?>" class="input text-right font-mono" inputmode="decimal" placeholder="illimité"></div>
            <div class="<?php echo e($avecCompte ? 'lg:col-span-3' : 'lg:col-span-4'); ?>"><label class="label" for="r-txt">Libellé contient</label><input id="r-txt" name="texte" value="<?php echo e($rech->texte); ?>" class="input" placeholder="ex. STEG, CNSS, facture 2026"></div>
            <?php if($avecCompte): ?><div class="lg:col-span-1"><label class="label" for="r-cpt">Compte</label><input id="r-cpt" name="cpt" value="<?php echo e($rech->compte); ?>" class="input font-mono" inputmode="numeric" placeholder="6…" title="Comptes commençant par ce numéro"></div><?php endif; ?>
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <p class="text-xs text-slate-500"><?php echo e($aide); ?>. Un seul critère suffit ; plusieurs se cumulent. Un montant seul (« de » = « à ») cherche ce montant exact.</p>
            <div class="flex gap-2">
                <?php if($rech->active()): ?><a href="<?php echo e($effacer); ?>" class="btn-secondary btn-sm">Effacer la recherche</a><?php endif; ?>
                <button class="btn-primary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Rechercher</button>
            </div>
        </div>
    </form>
</div>

<?php if($rech->active() && isset($resultats)): ?>
    <div class="mb-4 flex flex-wrap items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm text-blue-900 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-200">
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search','class' => 'h-4 w-4']); ?>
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
        <span><b><?php echo e($resultats['n']); ?></b> résultat(s) — <?php echo e(implode(' · ', $rech->resume())); ?></span>
        <?php if(isset($resultats['total'])): ?><span class="font-mono">· total <?php echo e(tnd($resultats['total'])); ?> <?php echo e($resultats['unite']); ?></span><?php endif; ?>
        <?php if(isset($resultats['debit'])): ?><span class="font-mono">· débits <?php echo e(tnd($resultats['debit'])); ?> · crédits <?php echo e(tnd($resultats['credit'])); ?></span><?php endif; ?>
        <a href="<?php echo e($effacer); ?>" class="ml-auto text-xs underline">Effacer</a>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/compta/_recherche.blade.php ENDPATH**/ ?>