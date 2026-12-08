<?php if (isset($component)) { $__componentOriginal6489f0f1b6052932f32dbecb87ac9686 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6489f0f1b6052932f32dbecb87ac9686 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.espace','data' => ['title' => 'Mot de passe oublié']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.espace'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Mot de passe oublié']); ?>
    <div class="mx-auto mt-6 max-w-sm">
        <div class="card card-b">
            <h1 class="text-xl font-semibold tracking-tight">Recevoir un lien de connexion</h1>
            <p class="mt-1 text-sm text-slate-500">Indiquez l’adresse e-mail de votre accès : vous recevrez un lien pour choisir votre mot de passe.</p>
            <form method="POST" action="<?php echo e(route('espace.oubli')); ?>" class="mt-6 space-y-4"><?php echo csrf_field(); ?>
                <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Adresse e-mail','name' => 'email','type' => 'email','required' => true,'autofocus' => true,'autocomplete' => 'username']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Adresse e-mail','name' => 'email','type' => 'email','required' => true,'autofocus' => true,'autocomplete' => 'username']); ?>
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
                <button class="btn-primary w-full !py-2.5">Envoyer le lien</button>
            </form>
            <p class="mt-5 text-center text-sm"><a href="<?php echo e(route('espace.login')); ?>" class="font-medium text-brand-700 hover:underline">Retour à la connexion</a></p>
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
<?php /**PATH /var/www/resources/views/espace/oubli.blade.php ENDPATH**/ ?>