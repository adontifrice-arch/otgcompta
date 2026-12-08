
<?php
    $typePret = array_key_exists(request('type'), \App\Models\Pret::TYPES) ? request('type') : 'societe';
    $libType = \App\Models\Pret::TYPES[$typePret];
    $prets = \App\Models\Pret::with('salarie')->where('client_id', $client->id)->where('type', $typePret)->orderByDesc('date')->get();
    $enCours = $prets->filter(fn ($p) => $p->situation($mois)['reste'] > 0.0005);
    $soldes = $prets->reject(fn ($p) => $p->situation($mois)['reste'] > 0.0005);
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100"><?php echo e($libType); ?> — saisie des prêts</h2>
    <div class="flex rounded-lg border border-slate-200 p-0.5 text-sm dark:border-slate-700">
        <?php $__currentLoopData = \App\Models\Pret::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('paie.index', ['tab' => 'prets', 'type' => $k, 'mois' => $mois])); ?>" class="rounded-md px-3 py-1 <?php echo e($typePret === $k ? 'bg-brand-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'); ?>"><?php echo e($l); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="grid gap-4 lg:grid-cols-[24rem_1fr]">
    <form method="POST" action="<?php echo e(route('paie.prets.store')); ?>" class="card card-b space-y-3 text-sm" x-data="{ m: <?php echo \Illuminate\Support\Js::from(old('montant'))->toHtml() ?>, n: <?php echo \Illuminate\Support\Js::from(old('nb_echeances'))->toHtml() ?>, e: <?php echo \Illuminate\Support\Js::from(old('echeance'))->toHtml() ?> }"><?php echo csrf_field(); ?>
        <input type="hidden" name="type" value="<?php echo e($typePret); ?>"><input type="hidden" name="retour" value="<?php echo e($mois); ?>">
        <div class="font-semibold">Nouveau <?php echo e(mb_strtolower($libType)); ?></div>
        <div><label class="label">Salarié</label>
            <select name="salarie_id" class="input" required><option value="">— Choisir —</option><?php $__currentLoopData = $salaries->filter(fn ($e) => \App\Services\PaieCalc::payeLeMois($e, $mois)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($e->id); ?>" <?php if(old('salarie_id') == $e->id): echo 'selected'; endif; ?>><?php echo e($e->matricule ? $e->matricule.' — ' : ''); ?><?php echo e($e->nomComplet()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="grid grid-cols-2 gap-2">
            <div><label class="label">Date du prêt</label><input type="date" name="date" value="<?php echo e(old('date', now()->format('Y-m-d'))); ?>" class="input" required></div>
            <div><label class="label">Montant</label><input type="number" step="0.001" min="0.001" name="montant" x-model="m" class="input text-right" required></div>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <div><label class="label">Nombre d’échéances</label><input type="number" min="1" max="240" name="nb_echeances" x-model="n" @input="e = ''" class="input text-right"></div>
            <div><label class="label">ou montant de l’échéance</label><input type="number" step="0.001" min="0.001" name="echeance" x-model="e" @input="n = ''" class="input text-right"></div>
        </div>
        <p class="text-xs text-slate-500" x-show="m && (n || e)" x-text="n ? n + ' échéance(s) de ' + (m / n).toFixed(3) : Math.ceil(m / e) + ' échéance(s), la dernière ajustée'"></p>
        <div class="grid grid-cols-2 gap-2">
            <div><label class="label">Première retenue</label><input type="month" name="premier_mois" value="<?php echo e(old('premier_mois', $mois)); ?>" class="input" required></div>
            <div><label class="label">Référence</label><input name="reference" value="<?php echo e(old('reference')); ?>" placeholder="<?php echo e($typePret === 'cnss' ? 'n° de prêt CNSS' : ''); ?>" class="input"></div>
        </div>
        <?php if($typePret === 'societe'): ?>
            <div><label class="label">Versé par</label><select name="mode" class="input"><?php $__currentLoopData = \App\Models\Salarie::MODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('mode', 'virement') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <?php endif; ?>
        <div><label class="label">Observation</label><input name="observation" value="<?php echo e(old('observation')); ?>" class="input"></div>
        <p class="text-xs text-slate-400">Chaque mois, l’échéance est retenue sur le net de la paie ; la dernière solde exactement le prêt. Au départ du salarié, le reste dû est retenu sur son solde de tout compte.
            <?php echo e($typePret === 'cnss' ? 'Les retenues sont à reverser à la CNSS (compte 427 de l’écriture de paie).' : 'Le versement est comptabilisé à l’enregistrement (débit 421 Personnel – avances et acomptes, crédit 532 Banques ou 54 Caisse) ; les retenues soldent le 421 dans l’écriture de paie.'); ?></p>
        <div class="flex justify-end"><button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Enregistrer le prêt</button></div>
    </form>

    <div class="space-y-4">
        <?php $__currentLoopData = ['En cours à fin '.mois_fr($mois) => $enCours, 'Soldés' => $soldes]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $titre => $liste): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card overflow-x-auto">
                <div class="card-h"><h3 class="card-t"><?php echo e($titre); ?> (<?php echo e($liste->count()); ?>)</h3>
                    <?php if($loop->first): ?><span class="flex gap-3 text-xs">
                        <a href="<?php echo e(route('paie.edition', ['prets-etat', 'imprimer', 'mois' => $mois, 'type' => $typePret])); ?>" target="_blank" class="text-brand-600 hover:underline">Etat des prêts</a>
                        <button type="button" x-data @click="$dispatch('open-modal', 'paie-echeancier-salarie')" class="text-brand-600 hover:underline">Échéancier (salarié)</button>
                        <a href="<?php echo e(route('paie.edition', ['prets-retenues', 'imprimer', 'mois' => $mois, 'type' => $typePret])); ?>" target="_blank" class="text-brand-600 hover:underline">Retenues du mois</a></span><?php endif; ?></div>
                <table class="tbl text-sm">
                    <thead><tr><th>Salarié</th><th>Date</th><th class="text-right">Montant</th><th class="text-right">Échéance</th><th>Période</th><th class="text-right">Ce mois</th><th class="text-right">Reste dû</th><th></th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $liste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $s = $p->situation($mois); ?>
                        <tr><td class="font-medium"><?php echo e($p->salarie?->nomComplet()); ?><?php if($p->reference): ?><div class="text-xs text-slate-400"><?php echo e($p->reference); ?></div><?php endif; ?></td>
                            <td><?php echo e($p->date->format('d/m/Y')); ?></td><td class="num"><?php echo e(n3($p->montant)); ?></td><td class="num"><?php echo e(n3($p->echeance)); ?> × <?php echo e($p->nb_echeances); ?></td>
                            <td class="text-xs"><?php echo e(mois_fr($p->premier_mois)); ?> → <?php echo e($p->dernierMois() ? mois_fr($p->dernierMois()) : '—'); ?></td>
                            <td class="num"><?php echo e(($m = $p->echeanceDuMois($mois)) ? n3($m) : '—'); ?></td><td class="num font-semibold"><?php echo e(n3($s['reste'])); ?><?php if(! empty($s['stc'])): ?><div class="text-xs font-normal text-slate-500">soldé par le STC de <?php echo e(mois_fr($s['stc'])); ?></div><?php endif; ?></td>
                            <td class="whitespace-nowrap text-right">
                                <a href="<?php echo e(route('paie.prets.echeancier', [$p, 'mois' => $mois])); ?>" target="_blank" class="btn-icon" title="Échéancier de prêt"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'list','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'list','class' => 'h-4 w-4']); ?>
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
                                <form method="POST" action="<?php echo e(route('paie.prets.destroy', $p)); ?>" class="inline" onsubmit="return confirm('Supprimer ce prêt ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-icon text-rose-600" title="Supprimer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button></form>
                            </td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="8" class="py-6 text-center text-sm text-slate-400">Aucun prêt.</td></tr> <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php /**PATH /var/www/resources/views/paie/_prets.blade.php ENDPATH**/ ?>