
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Ordres de virement '.$mois]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Ordres de virement '.$mois)]); ?>
    <style>@media print { @page { size: A4 portrait; margin: 15mm; } }</style>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Ordres de virement par employé — '.$periode,'subtitle' => $client->nom,'back' => route('paie.index', ['mois' => $mois])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Ordres de virement par employé — '.$periode),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.index', ['mois' => $mois]))]); ?>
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
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?></div>
    <?php $__empty_1 = true; $__currentLoopData = $V; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$x, $s]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="mb-8 break-after-page">
            <?php if (isset($component)) { $__componentOriginalc147cf7bf39a378c56a69080116d74bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc147cf7bf39a378c56a69080116d74bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doc-sheet','data' => ['titre' => 'ORDRE DE VIREMENT','numero' => null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doc-sheet'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titre' => 'ORDRE DE VIREMENT','numero' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(null)]); ?>
                <div class="mb-6 text-sm">
                    <div class="font-semibold">À l’attention de <?php echo e($client->paie_banque ?: 'notre banque'); ?></div>
                    <div class="text-slate-500"><?php echo e($client->nom); ?> — <?php echo e($client->adresse); ?></div>
                </div>
                <p class="mb-4 text-sm leading-relaxed">Nous vous prions de bien vouloir débiter notre compte n° <b class="font-mono"><?php echo e($client->paie_rib ?: '………………………………'); ?></b>
                    de la somme de <b class="font-mono"><?php echo e(tnd($x['net'])); ?></b> et de la virer au compte du bénéficiaire ci-dessous, au titre <?php echo e(empty($x['special']) ? 'du salaire de' : 'de'); ?> <b><?php echo e(empty($x['special']) ? mois_fr($mois) : $x['special'].' '.substr($mois, 0, 4)); ?></b>.</p>
                <table class="mb-6 w-full text-sm">
                    <tr class="border-b border-slate-200"><td class="w-48 py-2 text-slate-500">Bénéficiaire</td><td class="py-2 font-semibold"><?php echo e($x['nom']); ?></td></tr>
                    <tr class="border-b border-slate-200"><td class="py-2 text-slate-500">Matricule</td><td class="py-2"><?php echo e($s?->matricule ?: '—'); ?></td></tr>
                    <tr class="border-b border-slate-200"><td class="py-2 text-slate-500">Banque / agence</td><td class="py-2"><?php echo e(trim(($s?->banque ?? '').' '.($s?->agence ?? '')) ?: '—'); ?></td></tr>
                    <tr class="border-b border-slate-200"><td class="py-2 text-slate-500">RIB</td><td class="py-2 font-mono <?php echo e($s?->rib ? '' : 'text-rose-600'); ?>"><?php echo e($s?->rib ?: 'RIB manquant'); ?></td></tr>
                    <tr><td class="py-2 text-slate-500">Montant</td><td class="py-2 font-mono text-lg font-bold"><?php echo e(tnd($x['net'])); ?></td></tr>
                </table>
                <div class="mt-12 flex justify-between text-sm"><span>Fait le <?php echo e(now()->format('d/m/Y')); ?></span><span>Signature et cachet de l’employeur</span></div>
                <div class="h-16"></div>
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
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'bank','title' => 'Aucun salarié payé par virement ce mois-ci']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'bank','title' => 'Aucun salarié payé par virement ce mois-ci']); ?>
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
<?php /**PATH /var/www/resources/views/paie/virement_employes.blade.php ENDPATH**/ ?>