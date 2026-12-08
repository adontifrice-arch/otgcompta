
<?php $M = \App\Services\DeclarationMensuelle::class; $st = ['brouillon' => ['Brouillon', 'gray'], 'validee' => ['Validée', 'amber'], 'deposee' => ['Déposée', 'green']]; ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Récapitulatif fiscal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Récapitulatif fiscal']); ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Déclarations fiscales','subtitle' => $client->nom]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Déclarations fiscales','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom)]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('declarations.recap'),'params' => ['annee' => $annee]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('declarations.recap')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['annee' => $annee])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $attributes = $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $component = $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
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
    <?php echo $__env->make('declarations._onglets', ['actif' => 'recap'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="card mb-6 flex flex-wrap items-center gap-4 p-4">
        <form class="flex items-end gap-2"><div><label class="label">Année</label><input type="number" name="annee" value="<?php echo e($annee); ?>" class="input w-28" onchange="this.form.submit()"></div></form>
        <div class="flex-1"><div class="font-semibold">Récapitulatif fiscal <?php echo e($annee); ?></div><div class="text-xs text-slate-500">Montants des déclarations mensuelles, principal et pénalités.</div></div>
        <a href="<?php echo e(route('declarations.recap', ['annee' => $annee, 'format' => 'csv'])); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Excel</a>
        <button onclick="window.print()" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Imprimer</button>
    </div></div>
    <div class="card overflow-x-auto print:shadow-none">
        <div class="hidden p-4 text-center print:block"><div class="text-lg font-bold">Récapitulatif fiscal <?php echo e($annee); ?></div><div class="text-sm"><?php echo e($client->nom); ?> · <?php echo e($client->matricule_fiscal); ?></div></div>
        <table class="tbl text-xs"><thead><tr><th>Mois</th><?php $__currentLoopData = $M::SECTIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="text-right"><?php echo e($t); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><th class="text-right">Crédit de TVA</th><th class="text-right">Pénalités</th><th class="text-right">Total à payer</th><th class="no-print">Statut</th></tr></thead><tbody>
            <?php $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mo => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="<?php echo e($l ? '' : 'text-slate-400'); ?>"><td class="whitespace-nowrap"><a href="<?php echo e(route('declarations.index', ['type' => 'men', 'periode' => $mo])); ?>" class="capitalize hover:text-brand-700"><?php echo e(mois_fr($mo)); ?></a></td>
                    <?php if($l): ?>
                        <?php $__currentLoopData = $M::SECTIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e($l['sections'][$s]['du'] ? tnd($l['sections'][$s]['du'], false) : ''); ?><?php if($l['sections'][$s]['base']): ?><div class="text-[10px] font-normal text-slate-400">base <?php echo e(tnd($l['sections'][$s]['base'], false)); ?></div><?php endif; ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td class="num"><?php echo e($l['credit'] ? tnd($l['credit'], false) : ''); ?></td><td class="num"><?php echo e($l['pen'] ? tnd($l['pen'], false) : ''); ?></td><td class="num font-semibold"><?php echo e(tnd($l['tot'], false)); ?></td>
                        <td class="no-print"><span class="badge-<?php echo e($st[$l['statut']][1]); ?>"><?php echo e($st[$l['statut']][0]); ?></span></td>
                    <?php else: ?>
                        <td colspan="<?php echo e(count($M::SECTIONS) + 3); ?>" class="text-center">Non établie</td><td class="no-print"></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody><tfoot><tr><td>Total <?php echo e($annee); ?></td><?php $__currentLoopData = $M::SECTIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="num"><?php echo e(tnd($tot['sections'][$s], false)); ?><?php if($tot['bases'][$s]): ?><div class="text-[10px] font-normal text-slate-400">base <?php echo e(tnd($tot['bases'][$s], false)); ?></div><?php endif; ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><td></td><td class="num"><?php echo e(tnd($tot['pen'], false)); ?></td><td class="num"><?php echo e(tnd($tot['tot'], false)); ?></td><td class="no-print"></td></tr></tfoot></table>
    </div>
    <p class="no-print mt-3 text-xs text-slate-500">Sous chaque montant, sa base : salaires et sommes soumises à retenue, masse salariale (TFP, FOPROLOS), chiffre d’affaires taxable (TVA, droit de consommation, autres taxes, taxes locales).
        Le crédit de TVA est celui reporté à la fin de chaque mois ; il n’entre pas dans le total à payer. Cliquez sur un mois pour ouvrir sa déclaration.</p>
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
<?php /**PATH /var/www/resources/views/declarations/recap.blade.php ENDPATH**/ ?>