
<?php
    $A = \App\Services\DeclarationAnnuelle::class;
    $mod = $A::modele($client); $f = $A::champs($d->champs ?? [], $client, (int) $periode);
    $is = $mod === 'is';
    $DEF = $is ? $A::IS : $A::IR; $TAB = $is ? $A::TABLEAUX_IS : $A::TABLEAUX_IR; $IMP = $is ? $A::IMPOTS_IS : $A::IMPOTS_IR;
    // Personne physique : seules les catégories de revenus cochées sur la fiche client
    if (! $is) $DEF = array_intersect_key($DEF, array_flip($A::sectionsIr($client, $f)));
    $C = $is ? $A::calculIs($f) : $A::calculIr($f); $coches = $is ? $A::impotsIs($f) : $A::impotsIr($f);
    $calcules = ['ded_acp' => $C['acomptes'] ?? 0];
?>
<form method="POST" action="<?php echo e(route('declarations.save')); ?>"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><input type="hidden" name="imp_saisie" value="1">
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card card-b space-y-3 text-sm">
            <div class="flex flex-wrap items-center justify-between gap-2"><div class="font-semibold"><?php echo e($is ? 'Déclaration de l’impôt sur les sociétés' : 'Déclaration de l’impôt sur le revenu des personnes physiques'); ?></div>
                <span class="badge-blue"><?php echo e($is ? 'Personne morale' : 'Personne physique'); ?></span></div>
            <div class="grid gap-3 md:grid-cols-3">
                <div><label class="label">Code de la déclaration</label><select name="e[acte]" class="input" <?php if($lock): echo 'disabled'; endif; ?>><?php $__currentLoopData = $A::ACTES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) ($f['acte'] ?? '0') === (string) $k): echo 'selected'; endif; ?>><?php echo e($k); ?> – <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <?php if($is): ?><div><label class="label">Nature</label><select name="e[nature]" class="input" <?php if($lock): echo 'disabled'; endif; ?>><option value="d" <?php if(($f['nature'] ?? 'd') === 'd'): echo 'selected'; endif; ?>>Déclaration définitive</option><option value="p" <?php if(($f['nature'] ?? 'd') === 'p'): echo 'selected'; endif; ?>>Déclaration provisoire</option></select></div><?php endif; ?>
                <div><label class="label">Ouverture de l’exercice</label><input type="date" name="e[ouv]" value="<?php echo e($f['ouv'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                <div><label class="label">Clôture de l’exercice</label><input type="date" name="e[clo]" value="<?php echo e($f['clo'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                <div><label class="label">Activité principale</label><input name="e[activite]" value="<?php echo e($f['activite'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                <?php if($is): ?><div><label class="label">Forme juridique</label><input name="e[forme]" value="<?php echo e($f['forme'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Nationalité</label><input name="e[nationalite]" value="<?php echo e($f['nationalite'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div><?php endif; ?>
            </div>
            <?php if (! ($is)): ?>
                <div class="grid gap-3 border-t border-slate-100 pt-3 md:grid-cols-3 dark:border-slate-800">
                    <div><label class="label">Nom</label><input name="e[nom]" value="<?php echo e($f['nom'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Prénom</label><input name="e[prenom]" value="<?php echo e($f['prenom'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Téléphone</label><input name="e[telephone]" value="<?php echo e($f['telephone'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Pièce d’identité</label><select name="e[id_code]" class="input" <?php if($lock): echo 'disabled'; endif; ?>><?php $__currentLoopData = ['2' => 'Carte d’identité nationale', '3' => 'Carte de séjour', '4' => 'Identifiant non-résident', '5' => 'Passeport']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(($f['id_code'] ?? '2') == $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    <div><label class="label">Numéro</label><input name="e[id_num]" value="<?php echo e($f['id_num'] ?? ''); ?>" class="input font-mono" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Date de délivrance</label><input type="date" name="e[id_date]" value="<?php echo e($f['id_date'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Date de naissance (sans matricule fiscal)</label><input type="date" name="e[naissance]" value="<?php echo e($f['naissance'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Nationalité</label><input name="e[nationalite]" value="<?php echo e($f['nationalite'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Pays de naissance</label><input name="e[pays_naissance]" value="<?php echo e($f['pays_naissance'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Situation familiale</label><select name="e[situation]" class="input" <?php if($lock): echo 'disabled'; endif; ?>><option value="">—</option><?php $__currentLoopData = $A::SITUATIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$l]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(($f['situation'] ?? '') == $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    <div><label class="label">Enfants handicapés à charge</label><input type="number" min="0" name="e[enf_handicap]" value="<?php echo e($f['enf_handicap'] ?? ''); ?>" class="input" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Quatre premiers enfants (0 : plus à charge, 1 : ≤ 20 ans, 2 : étudiant ≤ 25 ans)</label>
                        <div class="flex gap-1"><?php $__currentLoopData = ['enf1', 'enf2', 'enf3', 'enf4']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><select name="e[<?php echo e($k); ?>]" class="input !px-1" <?php if($lock): echo 'disabled'; endif; ?>><option value="">—</option><?php $__currentLoopData = ['0', '1', '2']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(($f[$k] ?? '') === $v): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
                </div>
            <?php endif; ?>
            <div><div class="label">Impôts et taxes payés sur la base de cette déclaration</div>
                <div class="grid gap-1.5 sm:grid-cols-2"><?php $__currentLoopData = $IMP; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$fr, $ar]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label class="flex items-start gap-2"><input type="checkbox" name="imp[]" value="<?php echo e($k); ?>" <?php if(in_array($k, $coches, true)): echo 'checked'; endif; ?> class="mt-0.5 rounded border-slate-300 text-brand-600" <?php if($lock): echo 'disabled'; endif; ?>> <?php echo e($fr); ?></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
            <label class="flex items-center gap-2"><input type="hidden" name="e[privilege]" value="0"><input type="checkbox" name="e[privilege]" value="1" <?php if(! empty($f['privilege'])): echo 'checked'; endif; ?> class="rounded border-slate-300" <?php if($lock): echo 'disabled'; endif; ?>> Poursuite de l’exploitation d’une entreprise transmise, dans le cadre des avantages fiscaux</label>
            <?php if (! ($is)): ?>
                <div class="grid gap-3 md:grid-cols-3">
                    <div><label class="label">Entreprise transmise : CIN ou matricule fiscal</label><input name="e[priv_id]" value="<?php echo e($f['priv_id'] ?? ''); ?>" class="input font-mono" <?php if($lock): echo 'disabled'; endif; ?>></div>
                    <div><label class="label">Tenue des comptes par un centre de gestion intégré</label>
                        <select name="e[cgi]" class="input" <?php if($lock): echo 'disabled'; endif; ?>><option value="0" <?php if(empty($f['cgi'])): echo 'selected'; endif; ?>>Non</option><option value="1" <?php if(! empty($f['cgi'])): echo 'selected'; endif; ?>>Oui</option></select></div>
                    <div class="grid grid-cols-2 gap-2">
                        <div><label class="label">1re année d’adhésion</label><input name="e[cgi_annee]" value="<?php echo e($f['cgi_annee'] ?? ''); ?>" class="input" inputmode="numeric" <?php if($lock): echo 'disabled'; endif; ?>></div>
                        <div><label class="label">MF du centre</label><input name="e[cgi_mf]" value="<?php echo e($f['cgi_mf'] ?? ''); ?>" class="input font-mono" <?php if($lock): echo 'disabled'; endif; ?>></div></div>
                </div>
            <?php endif; ?>
        </div>

        <?php $__currentLoopData = $DEF; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => [$titre, $titreAr, $L]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card overflow-hidden"><div class="card-h"><h2 class="card-t"><?php echo e($titre); ?></h2></div>
                <div class="card-b space-y-2">
                    <?php $__currentLoopData = $L; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $def): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($k === 'taux'): ?>
                            <div class="flex items-center gap-2"><label class="flex-1 text-sm"><?php echo e($def[0]); ?></label><select name="f[taux]" class="input !w-40 !py-1" <?php if($lock): echo 'disabled'; endif; ?>><?php $__currentLoopData = $A::TAUX_IS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t); ?>" <?php if((float) ($f['taux'] ?? 15) == $t): echo 'selected'; endif; ?>><?php echo e($t); ?> %</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><span class="w-16"></span></div>
                        <?php else: ?>
                            <?php echo $__env->make('declarations._annuelle_champ', ['k' => $k, 'def' => $def, 'val' => $calcules[$k] ?? ($f[$k] ?? null), 'nom' => "f[$k]"], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if ($__env->exists('declarations._annuelle_'.$mod.'_'.$s, ['C' => $C, 'f' => $f])) echo $__env->make('declarations._annuelle_'.$mod.'_'.$s, ['C' => $C, 'f' => $f], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <?php $__currentLoopData = $TAB; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t => [$tt, $tar, $cols, $nb]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(($A::PLACE[$mod][$t] ?? null) === $s): ?>
                    <div class="overflow-x-auto border-t border-slate-100 dark:border-slate-800"><div class="px-4 pt-3 text-xs font-semibold uppercase tracking-wide text-slate-500"><?php echo e($tt); ?></div>
                        <table class="tbl text-xs"><thead><tr><?php $__currentLoopData = $cols; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$cl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($cl); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead><tbody>
                        <?php for($i = 0; $i < max($nb, count($f[$t] ?? [])); $i++): ?>
                            <tr><?php $__currentLoopData = $cols; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => [, , $cn]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><input name="t[<?php echo e($t); ?>][<?php echo e($i); ?>][<?php echo e($c); ?>]" value="<?php echo e($f[$t][$i][$c] ?? ''); ?>" <?php if($cn === 'd'): ?> type="date" <?php endif; ?> class="input !py-1 <?php echo e(in_array($cn, ['m', 'r'], true) ? 'text-right font-mono' : ''); ?>" <?php if($lock): echo 'disabled'; endif; ?>></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                        <?php endfor; ?>
                        </tbody></table></div>
                <?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="space-y-4 self-start lg:sticky lg:top-4">
        <?php if($is): ?>
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Impôt sur les sociétés dû','value' => tnd($C['is_du']),'icon' => 'scale','tone' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Impôt sur les sociétés dû','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd($C['is_du'])),'icon' => 'scale','tone' => 'amber']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => ''.e($C['IV'] >= 0 ? 'Solde d’impôt à payer' : 'Excédent d’impôt').'','value' => tnd(abs($C['IV'])),'icon' => 'wallet','tone' => $C['IV'] >= 0 ? 'red' : 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e($C['IV'] >= 0 ? 'Solde d’impôt à payer' : 'Excédent d’impôt').'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd(abs($C['IV']))),'icon' => 'wallet','tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($C['IV'] >= 0 ? 'red' : 'green')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
            <div class="card card-b space-y-1 text-xs">
                <div class="flex justify-between"><span>Impôt au taux de <?php echo e($C['taux']); ?> %</span><span class="font-mono"><?php echo e(tnd($C['impot_calc'], false)); ?></span></div>
                <div class="flex justify-between"><span>Minimum d’impôt</span><span class="font-mono"><?php echo e(tnd($C['min'], false)); ?></span></div>
                <div class="flex justify-between"><span>Déductions (retenues, acomptes, excédents…)</span><span class="font-mono"><?php echo e(tnd($C['II'], false)); ?></span></div>
                <div class="flex justify-between"><span>Contribution sociale de solidarité (<?php echo e($C['css_taux']); ?> %)</span><span class="font-mono"><?php echo e(tnd($C['css_net'], false)); ?></span></div>
                <?php if($C['cc_du']): ?><div class="flex justify-between"><span>Contribution conjoncturelle (4 %)</span><span class="font-mono"><?php echo e(tnd($C['cc_net'], false)); ?></span></div><?php endif; ?>
            </div>
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Impôt sur le revenu dû','value' => tnd($C['impot']),'icon' => 'scale','tone' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Impôt sur le revenu dû','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd($C['impot'])),'icon' => 'scale','tone' => 'amber']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => ''.e($C['solde'] >= 0 ? 'Solde d’impôt à payer' : 'Excédent d’impôt').'','value' => tnd(abs($C['solde'])),'icon' => 'wallet','tone' => $C['solde'] >= 0 ? 'red' : 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => ''.e($C['solde'] >= 0 ? 'Solde d’impôt à payer' : 'Excédent d’impôt').'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd(abs($C['solde']))),'icon' => 'wallet','tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($C['solde'] >= 0 ? 'red' : 'green')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
            <div class="card card-b space-y-1 text-xs">
                <?php $__currentLoopData = ['bic' => 'Bénéfices industriels et commerciaux', 'bnc' => 'Bénéfices non commerciaux', 'agr' => 'Bénéfices agricoles', 'fon' => 'Revenus fonciers', 'sal' => 'Salaires et pensions (nets)', 'rcm' => 'Revenus de capitaux mobiliers', 'aut' => 'Autres revenus']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($C[$k]): ?><div class="flex justify-between"><span><?php echo e($l); ?></span><span class="font-mono"><?php echo e(tnd($C[$k], false)); ?></span></div><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between border-t pt-1 font-semibold"><span>Revenu global net</span><span class="font-mono"><?php echo e(tnd($C['rng'], false)); ?></span></div>
                <?php if($C['pertes_imput']): ?><div class="flex justify-between"><span>Pertes antérieures imputées</span><span class="font-mono">− <?php echo e(tnd($C['pertes_imput'], false)); ?></span></div><?php endif; ?>
                <div class="flex justify-between"><span>Déductions (activité, réinvestissement, communes)</span><span class="font-mono">− <?php echo e(tnd($C['ded_act'] + $C['reinv'] + $C['ded_communes'], false)); ?></span></div>
                <div class="text-slate-500">dont chef de famille <?php echo e(tnd($C['ded_chef'], false)); ?>, enfants <?php echo e(tnd($C['ded_enf'], false)); ?>, parents <?php echo e(tnd($C['ded_parents'], false)); ?></div>
                <div class="flex justify-between border-t pt-1 font-semibold"><span>Revenu net imposable</span><span class="font-mono"><?php echo e(tnd($C['rni_arrondi'], false)); ?></span></div>
                <div class="flex justify-between"><span>Impôt selon le barème</span><span class="font-mono"><?php echo e(tnd($C['impot_bareme'], false)); ?></span></div>
                <div class="flex justify-between"><span>Minimum d’impôt</span><span class="font-mono"><?php echo e(tnd($C['min'], false)); ?></span></div>
                <div class="flex justify-between"><span>Contribution sociale de solidarité (<?php echo e(str_replace('.', ',', (string) +($C['css_taux'] ?? 0.5))); ?> %)</span><span class="font-mono"><?php echo e(tnd($C['css_net'], false)); ?></span></div>
            </div>
        <?php endif; ?>
        <div class="card overflow-hidden"><div class="card-h"><h2 class="card-t">Synthèse</h2></div>
            <table class="tbl text-xs"><thead><tr><th>Impôt ou taxe</th><th class="text-right">Dû</th><th class="text-right">Pénalités</th><th class="text-right">Total</th></tr></thead><tbody>
                <?php $__currentLoopData = $C['synthese']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="<?php echo e($x['tot'] ? '' : 'text-slate-400'); ?>"><td><?php echo e($A::LIB_SYNTHESE[$k]); ?></td><td class="num"><?php echo e(tnd($x['III'], false)); ?></td><td class="num"><?php echo e(tnd($x['pen'], false)); ?></td><td class="num"><?php echo e(tnd($x['tot'], false)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody><tfoot><tr><td>Total à payer</td><td></td><td></td><td class="num"><?php echo e(tnd($C['tot'], false)); ?></td></tr></tfoot></table></div>
        <?php if (! ($lock)): ?><button class="btn-primary w-full justify-center">Enregistrer</button><?php endif; ?>
        <?php if (! ($is)): ?><a href="<?php echo e(route('declarations.officielle', $q)); ?>" class="btn-secondary w-full justify-center"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Édition officielle (français)</a><?php endif; ?>
        <a href="<?php echo e(route('declarations.arabe', $q)); ?>" class="btn-secondary w-full justify-center"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Formulaire officiel (arabe)</a>
        <div class="card card-b text-xs text-slate-500">Le modèle dépend de la fiche client : <?php echo e($is ? 'personne morale → impôt sur les sociétés' : 'personne physique → impôt sur le revenu'); ?>.
            « Pré-remplir » reprend les états financiers, la liasse fiscale (résultat fiscal), le tableau de passage, les acomptes et retenues ; les montants restent modifiables.</div>
    </div>
</div>
</form>
<?php /**PATH /var/www/resources/views/declarations/_annuelle.blade.php ENDPATH**/ ?>