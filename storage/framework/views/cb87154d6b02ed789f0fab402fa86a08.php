
<?php
    $kc = $client->paie_config ?? [];
    $lockR = $rappel->exists && $rappel->statut !== 'brouillon';
    $o = $rappel->options ?? [];
    $pt = fn ($id, $k) => (($rappel->pointage ?? [])[$id][$k] ?? null);
    $nb = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
    $parId = collect($RR)->keyBy('salarie_id');
    $decl = $rappel->mois;
    $fin = \Carbon\Carbon::parse($decl.'-01')->endOfMonth();
    $lignes = $salaries->filter(fn ($e) => (! $e->date_embauche || $e->date_embauche->lte($fin)) && \App\Services\PaieCalc::payeLeMois($e, $decl))->values();
    $etat = ! $rappel->exists ? ['Rappel non encore enregistré', 'text-rose-600'] : ($lockR ? ['Rappel clôturé — '.(['transmise' => 'transmis à la comptabilité', 'val' => 'comptabilisé'][$rappel->statut] ?? ''), 'text-emerald-700'] : ['Enregistré (brouillon)', 'text-amber-600']);
?>

<div x-data="{ q: '' }">
    <form method="POST" action="<?php echo e(route('paie.calcul')); ?>" id="form-rappel"><?php echo csrf_field(); ?>
        <?php if($rappel->exists): ?><input type="hidden" name="paie_id" value="<?php echo e($rappel->id); ?>"><?php else: ?><input type="hidden" name="type" value="rappel"><?php endif; ?>
        <input type="hidden" name="parties[]" value="saisie">
        <div class="mb-3 grid gap-3 lg:grid-cols-2">
            <div class="card card-b">
                <div class="mb-2 flex items-center justify-between"><span class="text-xs font-semibold uppercase text-slate-400">Rappel</span>
                    <a href="<?php echo e(route('paie.index', ['tab' => 'rappel', 'nouveau' => 1, 'mois' => $mois])); ?>" class="text-xs text-brand-600 hover:underline">+ Nouveau rappel</a></div>
                <div class="grid gap-2 text-sm sm:grid-cols-2">
                    <label class="sm:col-span-2"><span class="font-semibold">Libellé*</span>
                        <input name="libelle" value="<?php echo e(old('libelle', $rappel->libelle)); ?>" placeholder="Rappel augmentation <?php echo e(substr($decl, 0, 4)); ?>" class="input-sm mt-1 w-full" <?php if($lockR): echo 'disabled'; endif; ?> required></label>
                    <label><span class="font-semibold">Période rappelée : du*</span><input type="month" name="du" value="<?php echo e(old('du', $o['du'] ?? '')); ?>" class="input-sm mt-1 w-full" <?php if($lockR): echo 'disabled'; endif; ?> required></label>
                    <label><span class="font-semibold">au*</span><input type="month" name="au" value="<?php echo e(old('au', $o['au'] ?? '')); ?>" class="input-sm mt-1 w-full" <?php if($lockR): echo 'disabled'; endif; ?> required></label>
                    <label><span class="font-semibold">À déclarer avec*</span><input type="month" name="mois" value="<?php echo e($decl); ?>" class="input-sm mt-1 w-full" <?php if($lockR || $rappel->exists): echo 'disabled'; endif; ?> required></label>
                    <label><span class="font-semibold">Augmentation</span>
                        <span class="mt-1 flex gap-1"><input type="number" step="0.001" min="0" name="augmentation" value="<?php echo e($nb($o['augmentation'] ?? null)); ?>" class="input-sm w-full text-right" <?php if($lockR): echo 'disabled'; endif; ?>>
                            <select name="unite" class="input-sm w-20" <?php if($lockR): echo 'disabled'; endif; ?>><option value="%" <?php if(($o['unite'] ?? '%') === '%'): echo 'selected'; endif; ?>>%</option><option value="TND" <?php if(($o['unite'] ?? '') === 'TND'): echo 'selected'; endif; ?>>TND</option></select></span></label>
                </div>
                <p class="mt-2 text-xs text-slate-400">L’ancien salaire vient de l’historique de la fiche employé (dernier changement du salaire de base). Sans historique, l’augmentation saisie ici s’applique au salaire actuel.</p>
                <div class="mt-3"><input type="search" x-model="q" placeholder="Rechercher (nom, matricule)…" class="input-sm w-60"></div>
            </div>
            <div class="card card-b">
                <div class="mb-2 text-xs font-semibold uppercase text-slate-400">Récapitulatif</div>
                <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-sm">
                    <span class="text-slate-500">Période</span><span><?php echo e(($m = $rappel->moisRappeles()) ? mois_fr($m[0]).' → '.mois_fr(end($m)).' ('.count($m).' mois)' : '—'); ?></span>
                    <span class="text-slate-500">Salariés</span><span><?php echo e(count($RR)); ?></span>
                    <span class="text-slate-500">Brut rappelé</span><span class="font-mono"><?php echo e(tnd($TR['brut'])); ?></span>
                    <span class="text-slate-500">Net à payer</span><span class="font-mono font-semibold"><?php echo e(tnd($TR['net'])); ?></span>
                </div>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="text-rose-500">* Mention obligatoire</span>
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

        <div class="card overflow-x-auto">
            <table class="tbl text-xs">
                <thead><tr>
                    <th>N°</th><th>Matricule</th><th>Employé</th><th class="text-right">Net</th><th class="text-right">S. Brut</th>
                    <th class="text-right" title="Salaire de base avant l'augmentation">Ancien salaire</th><th class="text-right" title="Salaire de base après l'augmentation">Nouveau salaire</th>
                    <th class="text-right" title="Mois rappelés">Nb mois</th><th class="text-right" title="Vide : (nouveau − ancien) × nb mois">Montant</th>
                    <th class="text-right" title="Acompte déjà versé, déduit du net">Acom</th><th class="text-right">CNSS</th><th class="text-right">IRPP</th><th class="text-right">CSS</th>
                </tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $x = $parId[$e->id] ?? null; $id = $e->id;
                        $base = $e->regime === 'horaire' ? (float) $e->salaire_base * (float) $PR['heures_mois'] : (float) $e->salaire_base;
                        $d = $x['rappel'] ?? \App\Services\PaieCalc::rappel($e, $rappel, (array) (($rappel->pointage ?? [])[$id] ?? []), $base);
                    ?>
                    <tr x-show="<?php echo \Illuminate\Support\Js::from(mb_strtolower($e->nomComplet().' '.$e->matricule))->toHtml() ?>.includes(q.toLowerCase())" class="<?php echo e($x ? '' : 'text-slate-400'); ?>">
                        <td><?php echo e($i + 1); ?></td><td class="font-mono"><?php echo e($e->matricule); ?></td><td class="whitespace-nowrap font-medium"><?php echo e($e->nomComplet()); ?></td>
                        <td class="num font-semibold text-emerald-700 dark:text-emerald-400"><?php echo e($x ? n3($x['net']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['brut']) : ''); ?></td>
                        <?php if($lockR): ?>
                            <td class="num"><?php echo e(n3($d['ancien'])); ?></td><td class="num"><?php echo e(n3($d['nouveau'])); ?></td><td class="num"><?php echo e($nb($d['nb'])); ?></td><td class="num"><?php echo e($x ? n3($x['salaire']) : '—'); ?></td><td class="num"><?php echo e($x && $x['acompte'] ? n3($x['acompte']) : '—'); ?></td>
                        <?php else: ?>
                            <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][ancien]" value="<?php echo e($nb($pt($id, 'ancien'))); ?>" placeholder="<?php echo e($nb($d['ancien'])); ?>" class="input-sm ml-auto w-24 text-right"></td>
                            <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][nouveau]" value="<?php echo e($nb($pt($id, 'nouveau'))); ?>" placeholder="<?php echo e($nb($d['nouveau'])); ?>" class="input-sm ml-auto w-24 text-right"></td>
                            <td><input type="number" step="0.5" min="0" name="pointage[<?php echo e($id); ?>][nb]" value="<?php echo e($nb($pt($id, 'nb'))); ?>" placeholder="<?php echo e($nb($d['nb'])); ?>" class="input-sm ml-auto w-14 text-right"></td>
                            <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][montant]" value="<?php echo e($nb($pt($id, 'montant'))); ?>" placeholder="<?php echo e($nb($d['montant'])); ?>" class="input-sm ml-auto w-24 text-right"></td>
                            <td><input type="number" step="0.001" min="0" name="pointage[<?php echo e($id); ?>][acompte]" value="<?php echo e($nb($pt($id, 'acompte'))); ?>" class="input-sm ml-auto w-20 text-right"></td>
                        <?php endif; ?>
                        <td class="num"><?php echo e($x ? n3($x['cnssS']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['ir']) : ''); ?></td><td class="num"><?php echo e($x ? n3($x['css']) : ''); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="13"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'users','title' => 'Aucun salarié présent en '.e(mois_fr($decl)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'users','title' => 'Aucun salarié présent en '.e(mois_fr($decl)).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr>
                <?php endif; ?>
                </tbody>
                <?php if(count($RR)): ?>
                    <tfoot class="border-t-2 border-slate-200 font-semibold"><tr>
                        <td colspan="3">Total (<?php echo e(count($RR)); ?>)</td><td class="num"><?php echo e(n3($TR['net'])); ?></td><td class="num"><?php echo e(n3($TR['brut'])); ?></td><td colspan="5"></td>
                        <td class="num"><?php echo e(n3($TR['cnssS'])); ?></td><td class="num"><?php echo e(n3($TR['ir'])); ?></td><td class="num"><?php echo e(n3($TR['css'])); ?></td>
                    </tr></tfoot>
                <?php endif; ?>
            </table>
        </div>
    </form>

    <?php if($rappel->exists): ?>
        <form id="form-rappel-supprimer" method="POST" action="<?php echo e(route('paie.supprimer')); ?>" onsubmit="return confirm('Supprimer ce rappel ?')"><?php echo csrf_field(); ?><input type="hidden" name="paie_id" value="<?php echo e($rappel->id); ?>"></form>
        <form id="form-rappel-cloture" method="POST" action="<?php echo e(route('paie.cloturer')); ?>" onsubmit="return confirm('Clôturer ce rappel et le transmettre à la comptabilité ?')"><?php echo csrf_field(); ?><input type="hidden" name="paie_id" value="<?php echo e($rappel->id); ?>"></form>
    <?php endif; ?>
    <div class="mt-3 flex flex-wrap items-stretch gap-3">
        <div class="card card-b grid grid-cols-[auto_6rem] items-center gap-x-3 gap-y-1.5 text-sm">
            <span class="font-semibold">SMIG mensuel</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e(isset($kc['smig_mensuel']) ? n3($kc['smig_mensuel']) : '—'); ?></span>
            <span class="font-semibold">CNSS salariale</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($PR['cnssS']); ?> %</span>
            <span class="font-semibold">Arrondissement</span><span class="input-sm bg-slate-50 text-right text-slate-500 dark:bg-slate-800"><?php echo e($PR['arrondi']); ?></span>
        </div>
        <div class="card card-b grid grid-cols-2 gap-2">
            <button form="form-rappel" class="btn-primary btn-sm justify-start" <?php if($lockR): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-rappel" class="btn-secondary btn-sm justify-start" <?php if($lockR): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-rappel-cloture" class="btn-secondary btn-sm justify-start" <?php if($lockR || ! $rappel->exists || ! count($RR)): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <button form="form-rappel-supprimer" class="btn-secondary btn-sm justify-start text-rose-600" <?php if($lockR || ! $rappel->exists): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            <?php if($rappel->exists): ?><a href="<?php echo e(route('paie.bulletins', ['paie' => $rappel->id, 'format' => 'a4'])); ?>" target="_blank" class="btn-secondary btn-sm col-span-2 justify-start"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Imprimer les bulletins</a><?php endif; ?>
        </div>
        <?php if($lockR && $rappel->statut === 'transmise' && auth()->user()->estChef()): ?>
            <form method="POST" action="<?php echo e(route('paie.rouvrir')); ?>" class="flex items-center" onsubmit="return confirm('Rouvrir ce rappel ?')"><?php echo csrf_field(); ?>
                <input type="hidden" name="paie_id" value="<?php echo e($rappel->id); ?>"><input type="hidden" name="mois" value="<?php echo e($rappel->mois); ?>">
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
        <?php if (! ($rappel->exists)): ?><p class="self-center text-xs text-slate-400">Renseignez le libellé et la période, puis Enregistrer : le rappel est calculé et peut ensuite être clôturé et édité (menu Rappel).</p><?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/resources/views/paie/_saisie_rappel.blade.php ENDPATH**/ ?>