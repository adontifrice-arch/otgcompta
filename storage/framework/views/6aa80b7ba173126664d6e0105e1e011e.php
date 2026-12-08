<?php use \App\Support\Droits; ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $x->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($x->name)]); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $x->name,'subtitle' => ($x->fonction ? $x->fonction.' · ' : '').$x->roleLibelle().' · '.$x->email,'back' => route('parametres.index', ['tab' => 'users'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($x->name),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($x->fonction ? $x->fonction.' · ' : '').$x->roleLibelle().' · '.$x->email),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('parametres.index', ['tab' => 'users']))]); ?>
        <span class="badge-<?php echo e(['active' => 'green', 'pending' => 'amber', 'disabled' => 'red'][$x->status]); ?>"><?php echo e(['active' => 'Actif', 'pending' => 'En attente', 'disabled' => 'Bloqué'][$x->status]); ?></span>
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

    <?php $u = fn ($o) => route('parametres.utilisateurs.show', [$x, 'onglet' => $o]); ?>
    <?php if (isset($component)) { $__componentOriginalb5964ceaff5596b67291a601bad6f23f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5964ceaff5596b67291a601bad6f23f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs','data' => ['active' => $onglet,'items' => ['droits' => ['Profil et droits', $u('droits')], 'suivi' => ['Suivi des opérations', $u('suivi')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($onglet),'items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['droits' => ['Profil et droits', $u('droits')], 'suivi' => ['Suivi des opérations', $u('suivi')]])]); ?>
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

    <?php if($onglet === 'droits'): ?>
        <div class="grid gap-6 lg:grid-cols-3">
            <form method="POST" action="<?php echo e(route('parametres.utilisateurs.update', $x)); ?>" class="card lg:col-span-2"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="card-h"><h2 class="card-t">Profil, fonctions et droits</h2></div>
                <div class="card-b space-y-5">
                    <?php echo $__env->make('parametres._droits', ['x' => $x], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="flex justify-end"><button class="btn-primary">Enregistrer</button></div>
                </div>
            </form>

            <div class="space-y-6">
                <div class="card card-b space-y-3">
                    <h2 class="card-t">Accès</h2>
                    <dl class="space-y-1 text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Dernière connexion</dt><dd><?php echo e($x->derniere_connexion_at?->format('d/m/Y H:i') ?? '—'); ?></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Depuis l’adresse</dt><dd class="font-mono"><?php echo e($x->derniere_ip ?? '—'); ?></dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">Travail à distance</dt><dd><?php echo e($x->estChef() || $x->acces_distant ? 'Autorisé' : ($reseau ? 'Réseau du cabinet seulement' : 'Limité, mais réseau non déclaré')); ?></dd></div>
                    </dl>
                    <?php if($x->is(auth()->user())): ?>
                        <p class="text-xs text-slate-500">C’est votre compte : vous ne pouvez pas le bloquer.</p>
                    <?php elseif($x->estBloque()): ?>
                        <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:bg-rose-500/10 dark:text-rose-200">Bloqué<?php echo e($x->bloque_le ? ' le '.$x->bloque_le->format('d/m/Y à H:i') : ''); ?><?php echo e($x->motif_blocage ? ' : '.$x->motif_blocage : ''); ?></div>
                        <form method="POST" action="<?php echo e(route('parametres.utilisateurs.debloquer', $x)); ?>"><?php echo csrf_field(); ?><button class="btn-success w-full">Débloquer</button></form>
                    <?php else: ?>
                        <form method="POST" action="<?php echo e(route('parametres.utilisateurs.bloquer', $x)); ?>" class="space-y-2" onsubmit="return confirm('Bloquer <?php echo e(addslashes($x->name)); ?> ? Il sera déconnecté immédiatement.')"><?php echo csrf_field(); ?>
                            <input name="motif" class="input" placeholder="Motif (facultatif, affiché à l’utilisateur)">
                            <button class="btn-secondary w-full !text-rose-600"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Bloquer l’utilisateur</button>
                        </form>
                    <?php endif; ?>
                </div>

                <form method="POST" action="<?php echo e(route('parametres.utilisateurs.mot-de-passe', $x)); ?>" class="card card-b space-y-3"><?php echo csrf_field(); ?>
                    <h2 class="card-t">Nouveau mot de passe</h2>
                    <p class="text-xs text-slate-500">En cas d’oubli : fixez un mot de passe et communiquez-le à l’utilisateur. Ses sessions ouvertes sont fermées.</p>
                    <input type="password" name="password" class="input" placeholder="Nouveau mot de passe" autocomplete="new-password" required>
                    <input type="password" name="password_confirmation" class="input" placeholder="Confirmation" autocomplete="new-password" required>
                    <button class="btn-secondary w-full">Modifier le mot de passe</button>
                </form>
            </div>
        </div>

    <?php else: ?>
        <form class="card mb-6 grid gap-3 p-4 md:grid-cols-5">
            <input type="hidden" name="onglet" value="suivi">
            <div><label class="label">Du</label><input type="date" name="du" value="<?php echo e($du->format('Y-m-d')); ?>" class="input"></div>
            <div><label class="label">Au</label><input type="date" name="au" value="<?php echo e($au->format('Y-m-d')); ?>" class="input"></div>
            <div><label class="label">Module</label><select name="module" class="input"><option value="">Tous</option><option value="connexions" <?php if(request('module') === 'connexions'): echo 'selected'; endif; ?>>Connexions</option><?php $__currentLoopData = Droits::MODULES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$lib]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('module') === $k): echo 'selected'; endif; ?>><?php echo e($lib); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Dossier</label><select name="client" class="input"><option value="">Tous</option><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(request('client') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="flex items-end"><button class="btn-primary w-full">Filtrer</button></div>
        </form>

        <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Opérations sur la période','value' => $operations->total(),'icon' => 'list']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Opérations sur la période','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($operations->total()),'icon' => 'list']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Écritures comptables passées','value' => $nbEcritures,'icon' => 'book']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Écritures comptables passées','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($nbEcritures),'icon' => 'book']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Dossiers touchés','value' => $operations->getCollection()->pluck('client_id')->filter()->unique()->count().($operations->hasPages() ? '+' : ''),'icon' => 'users']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Dossiers touchés','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($operations->getCollection()->pluck('client_id')->filter()->unique()->count().($operations->hasPages() ? '+' : '')),'icon' => 'users']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Dernière connexion','value' => $x->derniere_connexion_at?->format('d/m H:i') ?? '—','icon' => 'clock']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Dernière connexion','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($x->derniere_connexion_at?->format('d/m H:i') ?? '—'),'icon' => 'clock']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $attributes = $__attributesOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__attributesOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3b387acd2c997737a257e1ec014549fd)): ?>
<?php $component = $__componentOriginal3b387acd2c997737a257e1ec014549fd; ?>
<?php unset($__componentOriginal3b387acd2c997737a257e1ec014549fd); ?>
<?php endif; ?>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="card self-start xl:col-span-2">
                <div class="card-h"><h2 class="card-t">Journal des opérations</h2><span class="text-xs text-slate-400">ajouts, modifications, suppressions, validations, exports, connexions</span></div>
                <div class="overflow-x-auto"><table class="tbl">
                    <thead><tr><th>Date</th><th>Opération</th><th>Dossier</th><th>Adresse IP</th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $operations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="whitespace-nowrap text-xs"><?php echo e($o->created_at->format('d/m/Y H:i:s')); ?></td>
                            <td class="text-sm"><?php echo e($o->libelle); ?> <?php if($o->statut && $o->statut >= 400): ?><span class="badge-red" title="Code <?php echo e($o->statut); ?>">refusée</span><?php endif; ?>
                                <?php if(str_starts_with($o->action, 'auth.') && $o->action !== 'auth.connexion' && $o->action !== 'auth.deconnexion'): ?><span class="badge-amber">alerte</span><?php endif; ?></td>
                            <td class="text-xs"><?php echo e($o->client?->nom ?? '—'); ?></td>
                            <td class="font-mono text-xs"><?php echo e($o->ip); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'list','title' => 'Aucune opération sur la période']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'list','title' => 'Aucune opération sur la période']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table></div>
                <?php if($operations->hasPages()): ?><div class="p-4"><?php echo e($operations->links()); ?></div><?php endif; ?>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <div class="card-h"><h2 class="card-t">Par module</h2></div>
                    <?php $__empty_1 = true; $__currentLoopData = $parModule->sortDesc(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-2 text-sm last:border-0 dark:border-slate-800"><span><?php echo e(Droits::libelleModule($m)); ?></span><span class="font-mono"><?php echo e($n); ?></span></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="px-5 py-4 text-sm text-slate-500">Aucune opération.</p> <?php endif; ?>
                </div>
                <div class="card">
                    <div class="card-h"><h2 class="card-t">Détail des actions</h2></div>
                    <?php $__empty_1 = true; $__currentLoopData = $activites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="border-b border-slate-100 px-5 py-2 text-sm last:border-0 dark:border-slate-800"><?php echo e($a->action); ?>

                            <div class="text-xs text-slate-500"><?php echo e($a->created_at->format('d/m/Y H:i')); ?><?php echo e($a->client ? ' · '.$a->client->nom : ''); ?></div></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="px-5 py-4 text-sm text-slate-500">Aucune action détaillée sur la période.</p> <?php endif; ?>
                </div>
            </div>
        </div>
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
<?php /**PATH /var/www/resources/views/parametres/utilisateur.blade.php ENDPATH**/ ?>