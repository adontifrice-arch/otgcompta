
<?php
    $lockT = $stc && $stc->exists && $stc->statut !== 'brouillon';
    $x = $RT[0] ?? null;
    $d = $x['stc'] ?? null;
    $pt = fn ($k) => $stc && $salarieStc ? (($stc->pointage ?? [])[$salarieStc->id][$k] ?? null) : null;
    $nb = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
    $etat = ! $stc?->exists ? ['Solde non encore enregistré', 'text-rose-600'] : ($lockT ? ['Solde clôturé — '.(['transmise' => 'transmis à la comptabilité', 'val' => 'comptabilisé'][$stc->statut] ?? ''), 'text-emerald-700'] : ['Enregistré (brouillon)', 'text-amber-600']);
    // Valeurs proposées tant que rien n'est saisi (solde de congés de l'année jusqu'à la sortie).
    $s = $salarieStc;
    $baseS = $s ? ($s->regime === 'horaire' ? (float) $s->salaire_base * (float) $PT['heures_mois'] : (float) $s->salaire_base) : 0;
    $tauxJ = $PT['jours_mois'] > 0 ? $baseS / $PT['jours_mois'] : 0;
    $solde = $s ? \App\Services\PaieCalc::soldeConges($s, min($s->date_sortie?->format('Y-m') ?? $stc->mois, $stc->mois)) : null;
    $motifs = \App\Models\Salarie::MOTIFS_SORTIE;
    $restesP = $s ? \App\Services\PaieCalc::restePrets($s, $stc->mois) : ['societe' => 0, 'cnss' => 0];
?>

<?php if(! $stc): ?>
    <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun employé dans le dossier']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun employé dans le dossier']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div>
<?php else: ?>
<form method="POST" action="<?php echo e(route('paie.calcul')); ?>" id="form-stc"><?php echo csrf_field(); ?>
    <?php if($stc->exists): ?><input type="hidden" name="paie_id" value="<?php echo e($stc->id); ?>"><?php else: ?><input type="hidden" name="type" value="stc"><input type="hidden" name="salarie_id" value="<?php echo e($s?->id); ?>"><?php endif; ?>
    <input type="hidden" name="parties[]" value="saisie">
    <div class="mb-3 grid gap-3 lg:grid-cols-2">
        <div class="card card-b">
            <div class="mb-2 flex items-center justify-between"><span class="text-xs font-semibold uppercase text-slate-400">Salarié</span>
                <a href="<?php echo e(route('paie.index', ['tab' => 'stc', 'nouveau' => 1, 'mois' => $mois])); ?>" class="text-xs text-brand-600 hover:underline">+ Nouveau solde de tout compte</a></div>
            <?php if($stc->exists): ?>
                <div class="text-base font-semibold"><?php echo e($s?->nomComplet()); ?></div>
                <div class="text-sm text-slate-500">Déclaré avec <?php echo e(mois_fr($stc->mois)); ?></div>
            <?php else: ?>
                <div class="flex flex-wrap items-center gap-3" x-data="{ s: <?php echo e((int) $s?->id); ?>, d: <?php echo \Illuminate\Support\Js::from($stc->mois)->toHtml() ?>,
                        aller(garder) { location.href = <?php echo \Illuminate\Support\Js::from(route('paie.index', ['tab' => 'stc', 'nouveau' => 1]))->toHtml() ?> + '&salarie=' + this.s + (garder ? '&decl=' + this.d : '') } }">
                    <label class="text-sm font-semibold">Salarié*</label>
                    <select x-model.number="s" @change="aller(false)" class="input-sm w-64">
                        <?php $__currentLoopData = $candidatsStc; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e($c->nomComplet()); ?><?php echo e($c->date_sortie ? ' — sorti le '.$c->date_sortie->format('d/m/Y') : ''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <label class="text-sm font-semibold">À déclarer avec*</label>
                    <input type="month" name="mois" x-model="d" @change="aller(true)" class="input-sm w-40" required>
                </div>
            <?php endif; ?>
            <?php if($s): ?>
                <div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1 text-sm">
                    <span class="text-slate-500">Matricule / CIN</span><span><?php echo e($s->matricule ?: '—'); ?> · <?php echo e($s->cin ?: '—'); ?></span>
                    <span class="text-slate-500">Embauche</span><span><?php echo e($s->date_embauche?->format('d/m/Y') ?? '—'); ?></span>
                    <span class="text-slate-500">Sortie</span><span class="<?php echo e($s->date_sortie ? '' : 'text-amber-600'); ?>"><?php echo e($s->date_sortie?->format('d/m/Y') ?? 'date de sortie non renseignée sur la fiche'); ?><?php echo e($s->motif_sortie ? ' · '.($motifs[$s->motif_sortie] ?? $s->motif_sortie) : ''); ?></span>
                    <span class="text-slate-500">Salaire de base</span><span class="font-mono"><?php echo e(n3($baseS)); ?></span>
                    <span class="text-slate-500">Congés</span><span>report des années précédentes <?php echo e($nb($solde['report'] ?? 0)); ?> j + acquis <?php echo e(substr($stc->mois, 0, 4)); ?> <?php echo e($nb($solde['acquis'] ?? 0)); ?> j − pris <?php echo e($nb($solde['pris'] ?? 0)); ?> j = <b>reste <?php echo e($nb($solde['reste'] ?? 0)); ?> j</b></span>
                    <span class="text-slate-500">IRPP</span><span><?php echo e(\App\Services\PaieCalc::regulPrimes($s, $PT) ? 'régularisation sur le cumul de l’année (RegP)' : 'par différence sur l’année'); ?></span>
                </div>
            <?php endif; ?>
        </div>
        <div class="card card-b">
            <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Éléments du solde</div>
            <div class="grid grid-cols-[1fr_8rem] items-center gap-x-3 gap-y-2 text-sm">
                <?php $__currentLoopData = [
                    ['jours_trav', 'Jours travaillés le mois de sortie (salaire)', $nb($s ? \App\Services\PaieCalc::joursOuvrablesSortie($s, $PT) : 0).' / '.$nb($PT['jours_mois']), '0.5'],
                    ['conge_jours', 'Jours de congé à indemniser (report + année)', $nb(max(0, $solde['reste'] ?? 0)), '0.5'],
                    ['conge_montant', 'Indemnité compensatrice de congés', $nb(r3((float) ($pt('conge_jours') ?? max(0, $solde['reste'] ?? 0)) * $tauxJ)).' (j × '.n3($tauxJ).')', '0.001'],
                    ['preavis', 'Indemnité de préavis', '', '0.001'],
                    ['autres', 'Autres gains (soumis)', '', '0.001'],
                    ['licenciement', 'Indemnité de licenciement (exonérée)', '', '0.001'],
                    ['pret_societe', 'Reste dû du prêt société (retenu)', $restesP['societe'] ? $nb($restesP['societe']) : '0', '0.001'],
                    ['pret_cnss', 'Reste dû du prêt CNSS (retenu)', $restesP['cnss'] ? $nb($restesP['cnss']) : '0', '0.001'],
                    ['retenues', 'Autres retenues : avance… (sur le net)', '', '0.001'],
                    ['acompte', 'Acompte déjà versé', '', '0.001'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$k, $l, $ph, $step]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label for="stc-<?php echo e($k); ?>"><?php echo e($l); ?></label>
                    <?php if($lockT): ?><span class="text-right font-mono"><?php echo e($nb($d[['conge_jours' => 'jours', 'conge_montant' => 'conge'][$k] ?? $k] ?? ($k === 'acompte' ? ($x['acompte'] ?? null) : null)) ?: '—'); ?></span>
                    <?php else: ?><input id="stc-<?php echo e($k); ?>" type="number" step="<?php echo e($step); ?>" min="0" name="pointage[<?php echo e($s?->id); ?>][<?php echo e($k); ?>]" value="<?php echo e($nb($pt($k))); ?>" placeholder="<?php echo e($ph); ?>" class="input-sm text-right"><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="text-slate-400">Vide : valeur proposée (en gris).</span>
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
</form>

<?php if($x): ?>
    <div class="card card-b mb-3 max-w-2xl text-sm">
        <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Calcul</div>
        <table class="w-full">
            <?php $__currentLoopData = \App\Services\PaieCalc::lignesBulletin($x, $PT); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-b border-slate-100 <?php echo e(($row[2] ?? 0) === 1 ? 'font-bold' : ''); ?>"><td class="py-1"><?php echo e($row[0]); ?></td><td class="py-1 text-right font-mono"><?php echo e(tnd($row[1], false)); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
        <div class="mt-2 text-xs text-slate-500">Charges patronales : CNSS <?php echo e(tnd($x['cnssP'])); ?> · TFP <?php echo e(tnd($x['tfp'])); ?> · FOPROLOS <?php echo e(tnd($x['fop'])); ?></div>
    </div>
<?php else: ?>
    <p class="mb-3 text-sm text-slate-500">Aucun élément à payer : saisissez au moins un montant ou des jours de congé.</p>
<?php endif; ?>

<?php if($stc->exists): ?>
    <form id="form-stc-supprimer" method="POST" action="<?php echo e(route('paie.supprimer')); ?>" onsubmit="return confirm('Supprimer ce solde de tout compte ?')"><?php echo csrf_field(); ?><input type="hidden" name="paie_id" value="<?php echo e($stc->id); ?>"></form>
    <form id="form-stc-cloture" method="POST" action="<?php echo e(route('paie.cloturer')); ?>" onsubmit="return confirm('Clôturer ce solde de tout compte et le transmettre à la comptabilité ?')"><?php echo csrf_field(); ?><input type="hidden" name="paie_id" value="<?php echo e($stc->id); ?>"></form>
<?php endif; ?>
<div class="flex flex-wrap items-stretch gap-3">
    <div class="card card-b grid grid-cols-2 gap-2">
        <button form="form-stc" class="btn-primary btn-sm justify-start" <?php if($lockT || ! $s): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        <button form="form-stc" class="btn-secondary btn-sm justify-start" <?php if($lockT || ! $s): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        <button form="form-stc-cloture" class="btn-secondary btn-sm justify-start" <?php if($lockT || ! $stc->exists || ! $x): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        <button form="form-stc-supprimer" class="btn-secondary btn-sm justify-start text-rose-600" <?php if($lockT || ! $stc->exists): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        <?php if($stc->exists && $x): ?>
            <a href="<?php echo e(route('paie.bulletins', ['paie' => $stc->id, 'format' => 'a4'])); ?>" target="_blank" class="btn-secondary btn-sm justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Bulletin</a>
            <a href="<?php echo e(route('paie.stc.quittance', $stc)); ?>" target="_blank" class="btn-secondary btn-sm justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'file-text','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'file-text','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Quittance</a>
        <?php endif; ?>
    </div>
    <?php if($lockT && $stc->statut === 'transmise' && auth()->user()->estChef()): ?>
        <form method="POST" action="<?php echo e(route('paie.rouvrir')); ?>" class="flex items-center" onsubmit="return confirm('Rouvrir ce solde de tout compte ?')"><?php echo csrf_field(); ?>
            <input type="hidden" name="paie_id" value="<?php echo e($stc->id); ?>"><input type="hidden" name="mois" value="<?php echo e($stc->mois); ?>">
            <button class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Rouvrir</button></form>
    <?php endif; ?>
    <p class="self-center text-xs text-slate-400">Le salaire du mois de sortie est payé ici : le salarié sort de la paie ordinaire du mois de déclaration. Renseignez la date et le motif de sortie, et le report de congés des années précédentes, sur la fiche employé.</p>
</div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/_saisie_stc.blade.php ENDPATH**/ ?>