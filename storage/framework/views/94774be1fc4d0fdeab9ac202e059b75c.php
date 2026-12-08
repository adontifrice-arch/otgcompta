
<?php
    $PF = \App\Services\ParametresFiscaux::class;
    $nb = fn ($v) => rtrim(rtrim(number_format((float) $v, 3, ',', ' '), '0'), ',');
    $ro = ! $chef;
    $bareme = $P['bareme'] ?? array_map(fn ($t) => [is_infinite($t[0]) ? null : $t[0], $t[1]], \App\Services\DeclarationAnnuelle::BAREME);
    $bareme = old('bareme') ? array_map(fn ($t) => [$t['haut'] ?? null, $t['taux'] ?? null], old('bareme')) : $bareme;
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Paramètres des déclarations']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paramètres des déclarations']); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Déclarations fiscales','subtitle' => 'Paramètres des calculs'.($client ? ' · '.$client->nom : '')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Déclarations fiscales','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Paramètres des calculs'.($client ? ' · '.$client->nom : ''))]); ?>
        <?php if($client): ?><?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('declarations.parametres'),'params' => []]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('declarations.parametres')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $attributes = $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $component = $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?><?php endif; ?>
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
    <?php echo $__env->make('declarations._onglets', ['actif' => 'param'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if($ro): ?><div class="mb-4 flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-sm text-amber-800"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Consultation seulement : les paramètres sont modifiés par le chef comptable.</div><?php endif; ?>

    <form method="POST" action="<?php echo e(route('declarations.parametres.store')); ?>" class="space-y-6" x-data="{ q: '' }"><?php echo csrf_field(); ?>
        <p class="text-sm text-slate-500">Valeurs par défaut : législation en vigueur, affichée en grisé. Une case vide reprend la valeur par défaut ; une valeur saisie la remplace dans les calculs de toutes les déclarations du cabinet (déclarations non verrouillées).</p>

        
        <div class="card">
            <div class="card-h"><h2 class="card-t">Comptes repris dans la déclaration annuelle</h2><span class="text-xs text-slate-400">« Pré-remplir » reprend le solde débiteur au 31/12 du compte et de ses sous-comptes</span></div>
            <div class="overflow-x-auto"><table class="tbl">
                <thead><tr><th>Rubrique</th><th class="w-44">Compte du cabinet</th><?php if($client): ?><th class="w-52">Compte propre au dossier <?php echo e($client->nom); ?></th><?php endif; ?></tr></thead>
                <tbody><?php $__currentLoopData = $PF::COMPTES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$lib, $def]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($lib); ?></td>
                        <td><input name="comptes[<?php echo e($k); ?>]" value="<?php echo e(old('comptes.'.$k, $P['comptes'][$k] ?? '')); ?>" placeholder="<?php echo e($def); ?>" class="input !py-1 font-mono" inputmode="numeric" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Compte du cabinet : <?php echo e($lib); ?>"></td>
                        <?php if($client): ?><td><input name="dossier[<?php echo e($k); ?>]" value="<?php echo e(old('dossier.'.$k, $comptesDossier[$k] ?? '')); ?>" placeholder="<?php echo e(($P['comptes'][$k] ?? '') ?: $def); ?>" class="input !py-1 font-mono" inputmode="numeric" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Compte du dossier : <?php echo e($lib); ?>"></td><?php endif; ?></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody>
            </table></div>
            <p class="px-4 pb-3 text-xs text-slate-500">Retenues à la source, cotisations sociales des non-salariés (déclaration IR seulement) et excédent de l’année précédente : montant de la rubrique. Acomptes provisionnels : une ligne au tableau des acomptes, sauf si des quittances y ont été saisies.</p>
        </div>

        
        <?php $cabMen = (array) ($P['comptes_men'] ?? []); ?>
        <div class="card" x-data="{ qc: '' }">
            <div class="card-h"><h2 class="card-t">Comptes repris dans la déclaration mensuelle</h2>
                <input x-model="qc" class="input !w-72 !py-1" placeholder="Filtrer les rubriques…" aria-label="Filtrer les rubriques des comptes"></div>
            <div class="flex items-start gap-2 border-b border-slate-100 px-4 py-2.5 text-xs text-slate-600 dark:border-slate-700 dark:text-slate-300">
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
                <span>Reprises de la paie clôturée du mois, sans compte : retenue à la source sur salaires (régime commun et étrangers, selon la case « Retenue à la source étranger » de la fiche du salarié) et contribution sociale de solidarité (base : salaire imposable), TFP et FOPROLOS (base : salaire brut).</span>
            </div>
            <div class="max-h-[60vh] overflow-y-auto"><table class="tbl">
                <thead><tr><th>Rubrique</th><th class="w-44">Compte du cabinet</th><?php if($client): ?><th class="w-52">Compte propre au dossier <?php echo e($client->nom); ?></th><?php endif; ?></tr></thead>
                <?php $__currentLoopData = $PF::rubriquesComptables(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => $L): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tbody>
                        <tr class="bg-slate-50 dark:bg-slate-800/40"><td colspan="<?php echo e($client ? 3 : 2); ?>" class="font-semibold"><?php echo e(\App\Services\DeclarationMensuelle::SECTIONS[$s]); ?></td></tr>
                        <?php $__currentLoopData = $L; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr x-show="! qc || <?php echo \Illuminate\Support\Js::from(mb_strtolower($lib))->toHtml() ?>.includes(qc.toLowerCase())">
                                <td class="text-sm"><?php echo e($lib); ?></td>
                                <td><input name="comptes_men[<?php echo e($k); ?>]" value="<?php echo e(old('comptes_men.'.$k, $cabMen[$k] ?? '')); ?>" class="input !py-1 font-mono" inputmode="numeric" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Compte du cabinet : <?php echo e($lib); ?>"></td>
                                <?php if($client): ?><td><input name="dossier_men[<?php echo e($k); ?>]" value="<?php echo e(old('dossier_men.'.$k, $comptesMenDossier[$k] ?? '')); ?>" placeholder="<?php echo e($cabMen[$k] ?? ''); ?>" class="input !py-1 font-mono" inputmode="numeric" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Compte du dossier : <?php echo e($lib); ?>"></td><?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table></div>
            <p class="px-4 pb-3 text-xs text-slate-500">« Pré-remplir » reprend le mouvement du mois du compte et de ses sous-comptes : solde créditeur pour les impôts et taxes dus et le chiffre d’affaires, solde débiteur pour les déductions (TVA déductible…) et les achats. Le montant est repris, la base en est déduite par le taux ; pour une rubrique « pour information », c’est la base. Le compte du dossier remplace celui du cabinet ; une rubrique sans compte, ou dont le compte n’a pas bougé dans le mois, reste reprise des factures.</p>
        </div>

        
        <div class="grid gap-6 lg:grid-cols-2">
            <?php $__currentLoopData = ['is' => ['Impôt sur les sociétés', $PF::IS], 'ir' => ['Impôt sur le revenu', $PF::IR], 'communs' => ['Acompte provisionnel et taxes communes', $PF::COMMUNS]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g => [$titre, $defs]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card self-start">
                    <div class="card-h"><h2 class="card-t"><?php echo e($titre); ?></h2></div>
                    <table class="tbl"><tbody>
                        <?php $__currentLoopData = $defs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$lib, $def, $unite]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-sm"><?php echo e($lib); ?></td>
                                <td class="w-40"><div class="flex items-center gap-1"><input name="<?php echo e($g); ?>[<?php echo e($k); ?>]" value="<?php echo e(old($g.'.'.$k, $P[$g][$k] ?? '')); ?>" placeholder="<?php echo e($nb($def)); ?>" type="number" step="any" min="0" class="input !py-1 text-right" <?php if($ro): echo 'disabled'; endif; ?> aria-label="<?php echo e($lib); ?>"><span class="w-4 text-xs text-slate-500"><?php echo e($unite); ?></span></div></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($g === 'ir'): ?>
                            <tr><td class="text-sm">Contribution sociale de solidarité des personnes physiques : taux</td>
                                <td><div class="flex items-center gap-1"><input name="css_ir" value="<?php echo e(old('css_ir', $nb($cssIr))); ?>" placeholder="0,5" type="number" step="any" min="0" max="100" class="input !py-1 text-right" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Taux de la CSS des personnes physiques"><span class="w-4 text-xs text-slate-500">%</span></div></td></tr>
                        <?php endif; ?>
                    </tbody></table>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <div class="card self-start" x-data="{ t: <?php echo \Illuminate\Support\Js::from(array_values($bareme))->toHtml() ?> }">
                <div class="card-h"><h2 class="card-t">Barème de l’impôt sur le revenu</h2><?php if (! ($ro)): ?><button type="button" class="btn-ghost btn-sm" @click="t.splice(t.length - 1, 0, [null, null])">+ Tranche</button><?php endif; ?></div>
                <table class="tbl">
                    <thead><tr><th>De</th><th>Jusqu’à (D)</th><th>Taux (%)</th><th></th></tr></thead>
                    <tbody><template x-for="(x, i) in t" :key="i"><tr>
                        <td class="font-mono text-xs text-slate-500" x-text="i ? (t[i - 1][0] ?? '') : '0'"></td>
                        <td><input :name="`bareme[${i}][haut]`" x-model="x[0]" type="number" step="any" min="0" class="input !py-1 text-right" :placeholder="i === t.length - 1 ? 'au-delà' : ''" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Plafond de la tranche"></td>
                        <td><input :name="`bareme[${i}][taux]`" x-model="x[1]" type="number" step="any" min="0" max="100" class="input !py-1 text-right" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Taux de la tranche"></td>
                        <td><?php if (! ($ro)): ?><button type="button" class="btn-icon" x-show="t.length > 1" @click="t.splice(i, 1)" title="Retirer la tranche"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button><?php endif; ?></td>
                    </tr></template></tbody>
                </table>
                <p class="px-4 pb-3 text-xs text-slate-500">Utilisé par la déclaration annuelle IR et l’acompte provisionnel. Plafond vide pour la dernière tranche. Le barème de la paie se règle dans Paramètres → Paie.</p>
            </div>
        </div>

        
        <div class="card">
            <div class="card-h"><h2 class="card-t">Déclaration mensuelle : taux et tarifs par défaut</h2>
                <input x-model="q" class="input !w-72 !py-1" placeholder="Filtrer les rubriques…" aria-label="Filtrer les rubriques"></div>
            <div class="max-h-[60vh] overflow-y-auto"><table class="tbl">
                <thead><tr><th>Rubrique</th><th class="w-28 text-right">Légal</th><th class="w-44">Taux du cabinet</th></tr></thead>
                <?php $__currentLoopData = \App\Services\DeclarationMensuelle::LIGNES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => $L): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $L = array_filter($L, fn ($x) => $x[1] !== null); ?>
                    <?php if(! $L) continue; ?>
                    <tbody>
                        <tr class="bg-slate-50 dark:bg-slate-800/40"><td colspan="3" class="font-semibold"><?php echo e(\App\Services\DeclarationMensuelle::SECTIONS[$s]); ?></td></tr>
                        <?php $__currentLoopData = $L; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$lib, $def, $mode]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr x-show="! q || <?php echo \Illuminate\Support\Js::from(mb_strtolower($lib))->toHtml() ?>.includes(q.toLowerCase())">
                                <td class="text-sm"><?php echo e($lib); ?></td>
                                <td class="num text-slate-500"><?php echo e($nb($def)); ?> <?php echo e($mode === 'q' ? 'D' : '%'); ?></td>
                                <td><div class="flex items-center gap-1"><input name="taux[<?php echo e($k); ?>]" value="<?php echo e(old('taux.'.$k, $P['taux'][$k] ?? '')); ?>" placeholder="<?php echo e($nb($def)); ?>" type="number" step="any" min="0" class="input !py-1 text-right" <?php if($ro): echo 'disabled'; endif; ?> aria-label="Taux : <?php echo e($lib); ?>"><span class="w-4 text-xs text-slate-500"><?php echo e($mode === 'q' ? 'D' : '%'); ?></span></div></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table></div>
            <p class="px-4 pb-3 text-xs text-slate-500">Le taux d’une rubrique peut toujours être modifié dans une déclaration ; le taux du cabinet est celui proposé par défaut. Les tarifs en D s’appliquent par unité (kg, nombre de factures…).</p>
        </div>

        <?php if (! ($ro)): ?><div class="sticky bottom-4 flex justify-end"><button class="btn-primary shadow-lg"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Enregistrer les paramètres</button></div><?php endif; ?>
    </form>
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
<?php /**PATH /var/www/resources/views/declarations/parametres.blade.php ENDPATH**/ ?>