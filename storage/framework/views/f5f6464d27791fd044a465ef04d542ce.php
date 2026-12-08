
<?php
    $role = old('role', $x->role ?? 'collaborateur');
    $modulesTous = old('modules_tous', $x ? ($x->modules === null ? '1' : '') : '1');
    $modules = old('modules', $x?->modules ?? array_keys(\App\Support\Droits::MODULES));
    $dossiersTous = old('dossiers_tous', $x ? ($x->tous_dossiers ? '1' : '') : '1');
    $dossiersSel = array_map('intval', old('dossiers', $dossiers ?? []));
?>
<div x-data="{ role: <?php echo \Illuminate\Support\Js::from($role)->toHtml() ?>, mt: <?php echo \Illuminate\Support\Js::from((bool) $modulesTous)->toHtml() ?>, dt: <?php echo \Illuminate\Support\Js::from((bool) $dossiersTous)->toHtml() ?>, q: '' }" class="space-y-5">
    <div class="grid gap-4 md:grid-cols-2">
        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Nom et prénom','name' => 'name','value' => $x->name ?? '','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nom et prénom','name' => 'name','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($x->name ?? ''),'required' => true]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Adresse e-mail (identifiant de connexion)','name' => 'email','type' => 'email','value' => $x->email ?? '','required' => true,'autocomplete' => 'off']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Adresse e-mail (identifiant de connexion)','name' => 'email','type' => 'email','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($x->email ?? ''),'required' => true,'autocomplete' => 'off']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Fonction','name' => 'fonction','value' => $x->fonction ?? '','placeholder' => 'Ex. : comptable, assistant paie, auditeur…']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Fonction','name' => 'fonction','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($x->fonction ?? ''),'placeholder' => 'Ex. : comptable, assistant paie, auditeur…']); ?>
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
        <div><label class="label" for="f-role">Rôle</label>
            <select id="f-role" name="role" class="input" x-model="role">
                <option value="collaborateur">Collaborateur (droits ci-dessous)</option>
                <option value="chef">Chef comptable (tous les droits, gère les paramètres)</option>
            </select>
        </div>
    </div>

    <template x-if="role === 'chef'">
        <p class="rounded-xl bg-brand-50 px-4 py-3 text-sm text-brand-800 dark:bg-brand-500/10 dark:text-brand-200">Un chef comptable voit tous les modules et tous les dossiers, peut travailler à distance et gère les paramètres du cabinet.</p>
    </template>

    <div x-show="role !== 'chef'" class="space-y-5">
        <div>
            <div class="mb-2 flex items-center justify-between"><span class="label !mb-0">Modules visibles</span>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="modules_tous" value="1" x-model="mt" class="rounded border-slate-300 text-brand-600"> Tous les modules</label></div>
            <div class="grid gap-2 sm:grid-cols-3" x-show="!mt">
                <?php $__currentLoopData = \App\Support\Droits::MODULES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cle => [$lib]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm dark:border-slate-700"><input type="checkbox" name="modules[]" value="<?php echo e($cle); ?>" <?php if(in_array($cle, $modules, true)): echo 'checked'; endif; ?> class="rounded border-slate-300 text-brand-600"> <?php echo e($lib); ?></label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__errorArgs = ['modules'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between"><span class="label !mb-0">Dossiers à saisir</span>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="dossiers_tous" value="1" x-model="dt" class="rounded border-slate-300 text-brand-600"> Tous les dossiers</label></div>
            <div x-show="!dt">
                <input type="search" x-model="q" placeholder="Filtrer les clients…" class="input mb-2">
                <div class="grid max-h-56 gap-1 overflow-y-auto rounded-lg border border-slate-200 p-2 sm:grid-cols-2 dark:border-slate-700">
                    <?php $__empty_1 = true; $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <label class="flex items-center gap-2 rounded px-2 py-1 text-sm hover:bg-slate-50 dark:hover:bg-slate-800" x-show="!q || <?php echo \Illuminate\Support\Js::from(mb_strtolower($c->nom))->toHtml() ?>.includes(q.toLowerCase())">
                            <input type="checkbox" name="dossiers[]" value="<?php echo e($c->id); ?>" <?php if(in_array($c->id, $dossiersSel, true)): echo 'checked'; endif; ?> class="rounded border-slate-300 text-brand-600"> <?php echo e($c->nom); ?></label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="px-2 py-1 text-sm text-slate-500">Aucun client.</p> <?php endif; ?>
                </div>
                <p class="mt-1 text-xs text-slate-400">L’utilisateur ne voit et ne saisit que ces dossiers (comptabilité, paie, factures, documents…). Un client qu’il crée lui est ajouté.</p>
            </div>
        </div>

        <div class="grid gap-2 sm:grid-cols-3">
            <label class="flex items-start gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm dark:border-slate-700">
                <input type="hidden" name="droit_validation" value="0">
                <input type="checkbox" name="droit_validation" value="1" <?php if(old('droit_validation', $x ? (int) ($x->droit_validation ?? 1) : 1)): echo 'checked'; endif; ?> class="mt-0.5 rounded border-slate-300 text-brand-600">
                <span><span class="font-medium">Saisir et valider les écritures</span><span class="block text-xs text-slate-500">OD, factures reçues et de vente, paies, banque, immobilisations.</span></span></label>
            <label class="flex items-start gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm dark:border-slate-700">
                <input type="hidden" name="acces_distant" value="0">
                <input type="checkbox" name="acces_distant" value="1" <?php if(old('acces_distant', $x ? (int) $x->acces_distant : 1)): echo 'checked'; endif; ?> class="mt-0.5 rounded border-slate-300 text-brand-600">
                <span><span class="font-medium">Accès à distance</span><span class="block text-xs text-slate-500">Décoché : connexion seulement depuis le réseau du cabinet.</span></span></label>
            <label class="flex items-start gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm dark:border-slate-700">
                <input type="hidden" name="droit_ecritures" value="0">
                <input type="checkbox" name="droit_ecritures" value="1" <?php if(old('droit_ecritures', $x ? (int) $x->droit_ecritures : 0)): echo 'checked'; endif; ?> class="mt-0.5 rounded border-slate-300 text-brand-600">
                <span><span class="font-medium">Modifier / supprimer les écritures</span><span class="block text-xs text-slate-500">Écritures comptables déjà passées.</span></span></label>
        </div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/parametres/_droits.blade.php ENDPATH**/ ?>