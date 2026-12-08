
<?php
    $negatifs = collect(isset($x) ? [$x] : ($R ?? []))->filter(fn ($b) => (float) ($b['net'] ?? 0) < -0.0005)->values();
?>
<?php if($negatifs->isNotEmpty()): ?>
    <div class="no-print mb-4 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300" role="alert">
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'mt-0.5 h-5 w-5 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'mt-0.5 h-5 w-5 shrink-0']); ?>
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
        <div>
            <p class="font-semibold">Net à payer négatif<?php echo e($negatifs->count() > 1 ? ' pour '.$negatifs->count().' salariés' : ''); ?> : les retenues dépassent le salaire du mois.</p>
            <ul class="mt-1 space-y-0.5">
                <?php $__currentLoopData = $negatifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($b['nom'] ?? ''); ?> — net <?php echo e(n3($b['net'])); ?>

                        <span class="text-red-700/80 dark:text-red-300/80">(brut <?php echo e(n3($b['brut'] ?? 0)); ?><?php $__currentLoopData = ['acompte' => 'acompte', 'pret_societe' => 'prêt société', 'pret_cnss' => 'prêt CNSS', 'retenues' => 'autres retenues']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if((float) ($b[$k] ?? 0) > 0): ?>, <?php echo e($lib); ?> <?php echo e(n3($b[$k])); ?><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>)</span></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <p class="mt-1 text-xs">Vérifiez les jours travaillés, l’acompte et les échéances de prêt du mois (onglet Prêts) avant de valider la paie.</p>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/_alerte_net.blade.php ENDPATH**/ ?>