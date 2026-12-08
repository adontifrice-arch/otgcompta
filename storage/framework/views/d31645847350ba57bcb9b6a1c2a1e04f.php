<?php $lab = ['men' => 'MENSUELLE', 'ann' => 'ANNUELLE', 'emp' => 'D’EMPLOYEUR', 'acp' => 'DE L’ACOMPTE PROVISIONNEL', 'sach' => 'DES BONS DE COMMANDES ET FACTURES D’ACHATS EN SUSPENSION DE TVA', 'sven' => 'DES FACTURES ÉMISES EN SUSPENSION DE TVA'][$type];
     $susp = isset(\App\Http\Controllers\DeclarationController::SUSPENSION[$type]); ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Déclaration']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Déclaration']); ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Déclaration '.strtolower($lab),'subtitle' => $client->nom,'back' => route('declarations.index', ['type' => $type, 'periode' => $periode])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Déclaration '.strtolower($lab)),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('declarations.index', ['type' => $type, 'periode' => $periode]))]); ?><button onclick="window.print()" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Imprimer / PDF</button> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?></div>
    <?php if (isset($component)) { $__componentOriginalc147cf7bf39a378c56a69080116d74bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc147cf7bf39a378c56a69080116d74bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doc-sheet','data' => ['titre' => 'DÉCLARATION '.$lab,'numero' => \App\Http\Controllers\DeclarationController::libellePeriode($type, $periode)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doc-sheet'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titre' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('DÉCLARATION '.$lab),'numero' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(\App\Http\Controllers\DeclarationController::libellePeriode($type, $periode))]); ?>
        <div class="mb-6 text-sm"><b><?php echo e($client->nom); ?></b> · Matricule fiscal <?php echo e($client->matricule_fiscal ?: '—'); ?><br>Statut : <?php echo e(['brouillon' => 'Brouillon', 'validee' => 'Validée', 'deposee' => 'Déposée'][$d->statut]); ?></div>
        <?php if($susp): ?> <?php echo $__env->make('declarations._suspension', ['print' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($type === 'men'): ?> <?php echo $__env->make('declarations._mensuelle_print', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($type === 'ann'): ?> <?php echo $__env->make('declarations._annuelle_print', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($type === 'acp'): ?> <?php echo $__env->make('declarations._acompte', ['print' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($type !== 'emp'): ?> <?php echo $__env->make('declarations._champs', ['print' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            <?php $E = \App\Services\Exports\DeclarationEmployeur::class; $R = $E::lignesRecap($d); ?>
            <h3 class="mb-2 font-semibold">Tableau récapitulatif</h3>
            <table class="mb-6 w-full text-xs"><thead><tr class="bg-slate-100 text-left"><th class="px-2 py-1">Code</th><th class="px-2 py-1">Nature</th><th class="px-2 py-1 text-right">Assiette</th><th class="px-2 py-1 text-right">Taux</th><th class="px-2 py-1 text-right">Retenue</th></tr></thead><tbody>
                <?php $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if($x['a'] || $x['r']): ?><tr class="border-b"><td class="px-2 py-1 font-mono"><?php echo e($code); ?></td><td class="px-2 py-1"><?php echo e($E::RECAP[$code][0]); ?></td><td class="px-2 py-1 text-right font-mono"><?php echo e($E::RECAP[$code][1] === 'css' ? '' : tnd($x['a'], false)); ?></td><td class="px-2 py-1 text-right"><?php echo e(is_numeric($E::RECAP[$code][1]) ? str_replace('.', ',', (string) $E::RECAP[$code][1]).' %' : ''); ?></td><td class="px-2 py-1 text-right font-mono"><?php echo e(tnd($x['r'], false)); ?></td></tr><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody><tfoot><tr class="font-semibold"><td></td><td class="px-2 py-1">Total général des retenues</td><td></td><td></td><td class="px-2 py-1 text-right font-mono"><?php echo e(tnd($E::totalRetenues($d), false)); ?></td></tr></tfoot></table>
            <table class="w-full text-sm"><thead><tr class="bg-slate-100 text-left text-xs uppercase"><th class="px-3 py-2">Annexe</th><th class="px-3 py-2 text-right">Lignes</th><th class="px-3 py-2 text-right">Montants</th><th class="px-3 py-2 text-right">Retenues</th></tr></thead><tbody>
                <?php $__currentLoopData = $rec; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-b"><td class="px-3 py-2"><?php echo e($x['t']); ?></td><td class="px-3 py-2 text-right"><?php echo e($x['n']); ?></td><td class="px-3 py-2 text-right font-mono"><?php echo e(tnd($x['brut'], false)); ?></td><td class="px-3 py-2 text-right font-mono"><?php echo e(tnd($x['ret'], false)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody></table>
            <?php $__currentLoopData = \App\Http\Controllers\DeclarationController::ANNEXES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(!empty($d->annexes[$k])): ?>
                <h3 class="mt-6 mb-2 font-semibold"><?php echo e($t); ?></h3>
                <table class="w-full text-xs"><thead><tr class="bg-slate-100 text-left"><th class="px-2 py-1">Identifiant</th><th class="px-2 py-1">Bénéficiaire</th><th class="px-2 py-1 text-right">Brut</th><th class="px-2 py-1 text-right">Retenue</th><th class="px-2 py-1 text-right">Net</th></tr></thead><tbody>
                <?php $__currentLoopData = $d->annexes[$k]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-b"><td class="px-2 py-1"><?php echo e($l['id'] ?? ''); ?></td><td class="px-2 py-1"><?php echo e($l['nom']); ?></td><td class="px-2 py-1 text-right font-mono"><?php echo e(tnd($l['brut'], false)); ?></td><td class="px-2 py-1 text-right font-mono"><?php echo e(tnd($l['retenues'] ?? $l['ret'], false)); ?></td><td class="px-2 py-1 text-right font-mono"><?php echo e(tnd($l['net'], false)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody></table>
            <?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc147cf7bf39a378c56a69080116d74bc)): ?>
<?php $attributes = $__attributesOriginalc147cf7bf39a378c56a69080116d74bc; ?>
<?php unset($__attributesOriginalc147cf7bf39a378c56a69080116d74bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc147cf7bf39a378c56a69080116d74bc)): ?>
<?php $component = $__componentOriginalc147cf7bf39a378c56a69080116d74bc; ?>
<?php unset($__componentOriginalc147cf7bf39a378c56a69080116d74bc); ?>
<?php endif; ?>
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
<?php /**PATH /var/www/resources/views/declarations/print.blade.php ENDPATH**/ ?>