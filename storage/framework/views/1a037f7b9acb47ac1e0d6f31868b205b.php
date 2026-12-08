<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Échéancier au '.dfr($dateEch)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Échéancier au '.dfr($dateEch))]); ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Échéancier clients et fournisseurs','subtitle' => $client->nom.' · au '.dfr($dateEch),'back' => route('compta.index', array_filter(['tab' => 'gl', 'vue' => 'echeancier', 'annee' => substr($dateEch, 0, 4), 'date' => $dateEch, 'section' => $section, 'compte' => $compte, 'detail' => $detail ? 1 : null]))]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Échéancier clients et fournisseurs','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · au '.dfr($dateEch)),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('compta.index', array_filter(['tab' => 'gl', 'vue' => 'echeancier', 'annee' => substr($dateEch, 0, 4), 'date' => $dateEch, 'section' => $section, 'compte' => $compte, 'detail' => $detail ? 1 : null])))]); ?><button onclick="window.print()" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
    <?php $__env->startPush('head'); ?><style>@page { size: A4 landscape; margin: 8mm }</style><?php $__env->stopPush(); ?>
    <?php if (isset($component)) { $__componentOriginalc147cf7bf39a378c56a69080116d74bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc147cf7bf39a378c56a69080116d74bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doc-sheet','data' => ['titre' => 'ÉCHÉANCIER CLIENTS ET FOURNISSEURS AU '.dfr($dateEch),'landscape' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doc-sheet'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titre' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('ÉCHÉANCIER CLIENTS ET FOURNISSEURS AU '.dfr($dateEch)),'landscape' => true]); ?>
        <div class="mb-4 text-sm"><b><?php echo e($client->nom); ?></b><?php echo e($client->matricule_fiscal ? ' · MF '.$client->matricule_fiscal : ''); ?>

            <?php if($section): ?> · <?php echo e($section); ?> — <?php echo e(\App\Services\Balances::AUXILIAIRES[$section] ?? ''); ?><?php endif; ?> <?php if($compte): ?> · comptes <?php echo e($compte); ?>…<?php endif; ?></div>
        <?php echo $__env->make('compta._echeancier', ['lien' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
<?php /**PATH /var/www/resources/views/compta/echeancier-print.blade.php ENDPATH**/ ?>