<?php if (isset($component)) { $__componentOriginal6489f0f1b6052932f32dbecb87ac9686 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6489f0f1b6052932f32dbecb87ac9686 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.espace','data' => ['title' => $u->estActive() ? 'Nouveau mot de passe' : 'Activer mon accès']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.espace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($u->estActive() ? 'Nouveau mot de passe' : 'Activer mon accès')]); ?>
    <div class="mx-auto mt-6 max-w-sm">
        <div class="card card-b">
            <h1 class="text-xl font-semibold tracking-tight"><?php echo e($u->estActive() ? 'Choisir un nouveau mot de passe' : 'Activer votre espace client'); ?></h1>
            <p class="mt-1 text-sm text-slate-500">Bonjour <?php echo e($u->name); ?>, choisissez le mot de passe de votre accès <strong><?php echo e($u->email); ?></strong> (8 caractères au moins).</p>
            <form method="POST" action="<?php echo e(route('espace.activer', $jeton)); ?>" class="mt-6 space-y-4"><?php echo csrf_field(); ?>
                <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Mot de passe','name' => 'password','type' => 'password','required' => true,'autofocus' => true,'autocomplete' => 'new-password']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Mot de passe','name' => 'password','type' => 'password','required' => true,'autofocus' => true,'autocomplete' => 'new-password']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Confirmation','name' => 'password_confirmation','type' => 'password','required' => true,'autocomplete' => 'new-password']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Confirmation','name' => 'password_confirmation','type' => 'password','required' => true,'autocomplete' => 'new-password']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
                <button class="btn-primary w-full !py-2.5">Enregistrer et accéder à mon espace</button>
            </form>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6489f0f1b6052932f32dbecb87ac9686)): ?>
<?php $attributes = $__attributesOriginal6489f0f1b6052932f32dbecb87ac9686; ?>
<?php unset($__attributesOriginal6489f0f1b6052932f32dbecb87ac9686); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6489f0f1b6052932f32dbecb87ac9686)): ?>
<?php $component = $__componentOriginal6489f0f1b6052932f32dbecb87ac9686; ?>
<?php unset($__componentOriginal6489f0f1b6052932f32dbecb87ac9686); ?>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/espace/activer.blade.php ENDPATH**/ ?>