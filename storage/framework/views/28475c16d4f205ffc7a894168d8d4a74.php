
<?php
    $lignes = $e->lignes->map(fn ($l) => ['compte' => $l->compte, 'debit' => (float) $l->debit ?: '', 'credit' => (float) $l->credit ?: ''])->values();
    $gl = fn ($c) => route('compta.index', ['tab' => 'gl', 'annee' => $e->date->year, 'compte' => $c, 'exact' => 1]);
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Écriture '.e($e->journal).' du '.e(dfr($e->date)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Écriture '.e($e->journal).' du '.e(dfr($e->date)).'']); ?>
    <script>window.PLAN = <?php echo \Illuminate\Support\Js::from((object) $plan)->toHtml() ?>; window.URL_COMPTES = <?php echo \Illuminate\Support\Js::from(route('compta.comptes.store'))->toHtml() ?>;</script>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Écriture — '.$e->libelle,'subtitle' => $e->client->nom.' · journal '.(\App\Models\Ecriture::journaux($e->client_id)[$e->journal] ?? $e->journal).' · '.dfr($e->date)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Écriture — '.$e->libelle),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($e->client->nom.' · journal '.(\App\Models\Ecriture::journaux($e->client_id)[$e->journal] ?? $e->journal).' · '.dfr($e->date))]); ?>
        <a href="<?php echo e($retour); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Retour</a>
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

    <?php if($e->trashed()): ?>
        <div class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
            <span><b>Écriture supprimée</b> le <?php echo e($e->deleted_at->format('d/m/Y à H:i')); ?><?php echo e($e->supprimePar ? ' par '.$e->supprimePar->name : ''); ?><?php echo e($e->motif_suppression ? ' — motif : '.$e->motif_suppression : ''); ?>. Elle n’entre plus dans le journal, la balance ni le grand livre.</span>
            <?php if($autorise): ?><form method="POST" action="<?php echo e(route('compta.ecritures.restaurer', $e)); ?>" class="ml-auto"><?php echo csrf_field(); ?><button class="btn-success btn-sm">Restaurer l’écriture</button></form><?php endif; ?>
        </div>
    <?php elseif($e->source): ?>
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm text-amber-800 dark:border-amber-900 dark:bg-amber-950/40 dark:text-amber-200">
            Écriture générée depuis : <b><?php echo e($e->origine()); ?></b>. La modifier ici ne modifie pas la pièce d’origine ; la supprimer remet la pièce en attente de comptabilisation.
        </div>
    <?php endif; ?>

    <div x-data="{ edition: <?php echo e($errors->any() || session()->hasOldInput('lignes') ? 'true' : 'false'); ?>, l: <?php echo \Illuminate\Support\Js::from(old('lignes', $lignes))->toHtml() ?>, get d() { return this.l.reduce((s, x) => s + (+x.debit || 0), 0) }, get c() { return this.l.reduce((s, x) => s + (+x.credit || 0), 0) } }">
        
        <div class="card" x-show="! edition">
            <div class="card-h">
                <div class="text-sm text-slate-500">
                    <span class="badge-blue"><?php echo e($e->journal); ?></span> n° <?php echo e($e->id); ?> · saisie le <?php echo e($e->created_at->format('d/m/Y à H:i')); ?><?php echo e($e->validePar ? ' · validée par '.$e->validePar->name : ''); ?>

                </div>
                <?php if($autorise && ! $e->trashed()): ?>
                    <div class="flex gap-2">
                        <button type="button" class="btn-secondary btn-sm" @click="edition = true"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Modifier</button>
                        <form method="POST" action="<?php echo e(route('compta.ecritures.annuler', $e)); ?>" onsubmit="const m = prompt('Supprimer cette écriture ? Elle sera conservée dans « Pièces supprimées », d’où elle pourra être restaurée.\n\nMotif (facultatif) :'); if (m === null) return false; this.motif.value = m"><?php echo csrf_field(); ?>
                            <input type="hidden" name="motif"><input type="hidden" name="depuis_fiche" value="1"><input type="hidden" name="retour" value="<?php echo e($retour); ?>">
                            <button class="btn-secondary btn-sm !text-rose-600"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','class' => 'h-3.5 w-3.5']); ?>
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
                        </form>
                    </div>
                <?php elseif(! $autorise): ?>
                    <span class="text-xs text-slate-400" title="Le chef comptable peut vous y autoriser (Paramètres → Utilisateurs)"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'lock','class' => 'inline h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'lock','class' => 'inline h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Modification et suppression réservées</span>
                <?php endif; ?>
            </div>
            <table class="tbl">
                <thead><tr><th class="w-32">Compte</th><th>Libellé du compte</th><th class="text-right">Débit</th><th class="text-right">Crédit</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $e->lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td class="font-mono text-xs"><a href="<?php echo e($gl($l->compte)); ?>" class="hover:underline" title="Grand livre du compte"><?php echo e($l->compte); ?></a></td><td class="<?php echo e($l->credit > 0 ? 'pl-8' : ''); ?> text-slate-600 dark:text-slate-300"><?php echo e(\App\Services\Compta::libelle($l->compte)); ?></td><td class="num"><?php echo e(n3($l->debit)); ?></td><td class="num"><?php echo e(n3($l->credit)); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot><tr class="font-semibold"><td colspan="2">Totaux</td><td class="num"><?php echo e(tnd($e->lignes->sum('debit'), false)); ?></td><td class="num"><?php echo e(tnd($e->lignes->sum('credit'), false)); ?></td></tr></tfoot>
            </table>
        </div>

        
        <?php if($autorise && ! $e->trashed()): ?>
        <form method="POST" action="<?php echo e(route('compta.ecritures.update', $e)); ?>" class="card card-b space-y-4" x-show="edition" x-cloak><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <h2 class="card-t">Modifier l’écriture</h2>
            <div class="grid gap-4 md:grid-cols-4">
                <div><label class="label" for="e-date">Date</label><input id="e-date" type="date" name="date" <?php echo \App\Support\Exercice::bornes($e->client_id); ?> class="input" value="<?php echo e(old('date', $e->date->format('Y-m-d'))); ?>" required></div>
                <div><label class="label" for="e-jnl">Journal</label><select id="e-jnl" name="journal" class="input"><?php $__currentLoopData = \App\Models\Ecriture::journaux($e->client_id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('journal', $e->journal) === $k): echo 'selected'; endif; ?>><?php echo e($j); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="md:col-span-2"><label class="label" for="e-lib">Libellé</label><input id="e-lib" name="libelle" class="input" value="<?php echo e(old('libelle', $e->libelle)); ?>" required maxlength="255"></div>
            </div>
            <datalist id="cpts-ecr" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($lib); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            <div>
                <div class="mb-1 grid grid-cols-12 gap-2 text-xs font-medium text-slate-500"><div class="col-span-6">Compte</div><div class="col-span-2 text-right">Débit</div><div class="col-span-2 text-right">Crédit</div></div>
                <template x-for="(x, i) in l" :key="i">
                    <div class="mb-2 grid grid-cols-12 items-start gap-2">
                        <div class="col-span-6"><input class="input font-mono" list="cpts-ecr" :name="`lignes[${i}][compte]`" x-model="x.compte" data-compte autocomplete="off" aria-label="Compte"><p data-compte-libelle class="mt-0.5 truncate text-xs text-slate-400" x-effect="$el.textContent = window.libelleCompte(x.compte)"></p></div>
                        <div class="col-span-2"><input type="number" step="0.001" min="0" class="input text-right" :name="`lignes[${i}][debit]`" x-model="x.debit" aria-label="Débit"></div>
                        <div class="col-span-2"><input type="number" step="0.001" min="0" class="input text-right" :name="`lignes[${i}][credit]`" x-model="x.credit" aria-label="Crédit"></div>
                        <div class="col-span-2"><button type="button" class="btn-icon" x-show="l.length > 2" @click="l.splice(i, 1)" title="Retirer la ligne"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <button type="button" class="btn-secondary btn-sm" @click="l.push({ compte: '', debit: '', credit: '' })">+ Ligne</button>
                    <div class="text-sm">Débit <b class="font-mono" x-text="tnd(d)"></b> · Crédit <b class="font-mono" x-text="tnd(c)"></b>
                        <span x-show="Math.abs(d - c) > 0.0005" class="badge-red ml-2">Déséquilibrée</span><span x-show="d > 0 && Math.abs(d - c) <= 0.0005" class="badge-green ml-2">Équilibrée</span></div>
                </div>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" class="btn-secondary" @click="edition = false">Annuler</button>
                <button class="btn-primary" :disabled="Math.abs(d - c) > 0.0005">Enregistrer les modifications</button>
            </div>
        </form>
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
<?php /**PATH /var/www/resources/views/compta/ecriture.blade.php ENDPATH**/ ?>