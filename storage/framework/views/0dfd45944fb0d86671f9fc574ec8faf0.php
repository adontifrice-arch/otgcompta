<?php if (isset($component)) { $__componentOriginalb5964ceaff5596b67291a601bad6f23f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5964ceaff5596b67291a601bad6f23f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs','data' => ['active' => $actif,'items' => ['men' => ['Déclaration mensuelle', route('declarations.index', ['type' => 'men'])], 'recap' => ['Récapitulatif fiscal', route('declarations.recap')], 'ann' => ['Déclaration annuelle', route('declarations.index', ['type' => 'ann'])], 'emp' => ['Déclaration d’employeur', route('declarations.index', ['type' => 'emp'])], 'acp' => ['Acompte provisionnel', route('declarations.index', ['type' => 'acp'])], 'sach' => ['Achats en suspension de TVA', route('declarations.index', ['type' => 'sach'])], 'sven' => ['Ventes en suspension de TVA', route('declarations.index', ['type' => 'sven'])], 'param' => ['Paramètres', route('declarations.parametres')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($actif),'items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['men' => ['Déclaration mensuelle', route('declarations.index', ['type' => 'men'])], 'recap' => ['Récapitulatif fiscal', route('declarations.recap')], 'ann' => ['Déclaration annuelle', route('declarations.index', ['type' => 'ann'])], 'emp' => ['Déclaration d’employeur', route('declarations.index', ['type' => 'emp'])], 'acp' => ['Acompte provisionnel', route('declarations.index', ['type' => 'acp'])], 'sach' => ['Achats en suspension de TVA', route('declarations.index', ['type' => 'sach'])], 'sven' => ['Ventes en suspension de TVA', route('declarations.index', ['type' => 'sven'])], 'param' => ['Paramètres', route('declarations.parametres')]])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb5964ceaff5596b67291a601bad6f23f)): ?>
<?php $attributes = $__attributesOriginalb5964ceaff5596b67291a601bad6f23f; ?>
<?php unset($__attributesOriginalb5964ceaff5596b67291a601bad6f23f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb5964ceaff5596b67291a601bad6f23f)): ?>
<?php $component = $__componentOriginalb5964ceaff5596b67291a601bad6f23f; ?>
<?php unset($__componentOriginalb5964ceaff5596b67291a601bad6f23f); ?>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/declarations/_onglets.blade.php ENDPATH**/ ?>