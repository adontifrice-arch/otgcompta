<?php use \App\Services\Sauvegardes; ?>
<?php
    $s = $sauvegarde;
    $elements = old('elements', $s['elements']);
    $jours = [1 => 'lundi', 2 => 'mardi', 3 => 'mercredi', 4 => 'jeudi', 5 => 'vendredi', 6 => 'samedi', 7 => 'dimanche'];
    $ko = fn ($n) => $n > 1048576 ? number_format($n / 1048576, 1, ',', ' ').' Mo' : max(1, round($n / 1024)).' Ko';
?>
<div class="grid gap-6 lg:grid-cols-5">
    <form method="POST" action="<?php echo e(route('parametres.sauvegardes')); ?>" class="card self-start lg:col-span-3" x-data="{ f: <?php echo \Illuminate\Support\Js::from(old('frequence', $s['frequence']))->toHtml() ?>, actif: <?php echo \Illuminate\Support\Js::from((bool) old('actif', $s['actif']))->toHtml() ?> }"><?php echo csrf_field(); ?>
        <div class="card-h">
            <h2 class="card-t">Sauvegarde automatique</h2>
            <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="actif" value="1" x-model="actif" class="rounded border-slate-300 text-brand-600"> Activée</label>
        </div>
        <div class="card-b space-y-5">
            <div class="grid gap-4 sm:grid-cols-3">
                <div><label class="label" for="f-frequence">Fréquence</label>
                    <select id="f-frequence" name="frequence" class="input" x-model="f"><?php $__currentLoopData = Sauvegardes::FREQUENCES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div x-show="f === 'semaine'"><label class="label" for="f-js">Jour</label>
                    <select id="f-js" name="jour_semaine" class="input"><?php $__currentLoopData = $jours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('jour_semaine', $s['jour_semaine']) == $k): echo 'selected'; endif; ?>><?php echo e(ucfirst($v)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div x-show="f === 'mois'"><label class="label" for="f-jm">Jour du mois</label>
                    <input id="f-jm" type="number" min="1" max="31" name="jour_mois" value="<?php echo e(old('jour_mois', $s['jour_mois'])); ?>" class="input">
                    <p class="mt-1 text-xs text-slate-400">29 à 31 : dernier jour pour les mois plus courts.</p></div>
                <div x-show="f === 'annee'"><label class="label" for="f-da">Date (MM-JJ)</label>
                    <input id="f-da" name="date_annee" value="<?php echo e(old('date_annee', $s['date_annee'])); ?>" placeholder="12-31" class="input font-mono"></div>
                <div><label class="label" for="f-heure">Heure</label>
                    <input id="f-heure" type="time" name="heure" value="<?php echo e(old('heure', $s['heure'])); ?>" class="input" required></div>
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between"><span class="label !mb-0">Éléments à sauvegarder</span>
                    <button type="button" class="text-xs font-medium text-brand-700 hover:underline" onclick="this.closest('form').querySelectorAll('input[name=&quot;elements[]&quot;]').forEach(c => c.checked = true)">Tout cocher</button></div>
                <div class="grid gap-2 sm:grid-cols-2">
                    <?php $__currentLoopData = Sauvegardes::ELEMENTS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$lib]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm dark:border-slate-700"><input type="checkbox" name="elements[]" value="<?php echo e($k); ?>" <?php if(in_array($k, $elements, true)): echo 'checked'; endif; ?> class="rounded border-slate-300 text-brand-600"> <?php echo e($lib); ?></label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php $__errorArgs = ['elements'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div><label class="label" for="f-conserver">Sauvegardes automatiques conservées</label>
                    <input id="f-conserver" type="number" min="1" max="365" name="conserver" value="<?php echo e(old('conserver', $s['conserver'])); ?>" class="input max-w-[8rem]"></div>
                <div class="flex gap-2">
                    <button class="btn-primary">Enregistrer la programmation</button>
                    <button class="btn-secondary" formaction="<?php echo e(route('parametres.sauvegardes.maintenant')); ?>" title="Sauvegarde immédiate des éléments cochés"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Sauvegarder maintenant</button>
                </div>
            </div>

            <?php if($s['actif']): ?>
                <p class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-200">
                    Prochaine sauvegarde : <strong><?php echo e(Sauvegardes::prochaine($s, now())->translatedFormat('l j F Y à H:i')); ?></strong>.</p>
            <?php endif; ?>
            <p class="text-xs text-slate-500">Les sauvegardes se font à l’heure prévue si le planificateur de tâches tourne sur le serveur (<span class="font-mono">php artisan schedule:run</span> chaque minute) ;
                sinon, une sauvegarde en retard est faite dès qu’un utilisateur ouvre l’application. Dossier : <span class="font-mono"><?php echo e(Sauvegardes::dossier(auth()->user()->cabinet_id)); ?></span>
                — gardez aussi une copie sur un autre support (clé USB, disque externe, cloud).</p>
        </div>
    </form>

    <div class="card self-start lg:col-span-2">
        <div class="card-h"><h2 class="card-t">Historique</h2><span class="badge-gray"><?php echo e($sauvegardes->count()); ?></span></div>
        <?php $__empty_1 = true; $__currentLoopData = $sauvegardes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-3 text-sm last:border-0 dark:border-slate-800">
                <div class="min-w-0 flex-1">
                    <div class="font-medium"><?php echo e($x->created_at->format('d/m/Y H:i')); ?>

                        <span class="<?php echo e($x->declencheur === 'auto' ? 'badge-blue' : 'badge-gray'); ?>"><?php echo e($x->declencheur === 'auto' ? 'Automatique' : 'Manuelle'); ?></span>
                        <?php if($x->statut !== 'ok'): ?><span class="badge-red">Échec</span><?php endif; ?></div>
                    <div class="text-xs text-slate-500"><?php echo e(collect($x->elements)->map(fn ($e) => Sauvegardes::ELEMENTS[$e][0] ?? $e)->implode(', ')); ?><?php echo e($x->statut === 'ok' ? ' · '.$ko($x->taille) : ''); ?><?php echo e($x->user ? ' · '.$x->user->name : ''); ?></div>
                    <?php if($x->message): ?><div class="text-xs <?php echo e($x->statut === 'ok' ? 'text-amber-700' : 'text-rose-600'); ?>"><?php echo e($x->message); ?></div><?php endif; ?>
                </div>
                <?php if($x->statut === 'ok'): ?><a href="<?php echo e(route('parametres.sauvegardes.telecharger', $x)); ?>" class="btn-icon" title="Télécharger"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a><?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('parametres.sauvegardes.destroy', $x),'message' => 'Supprimer cette sauvegarde ?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('parametres.sauvegardes.destroy', $x)),'message' => 'Supprimer cette sauvegarde ?']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal31d8dad53715b0a3883f430a1e78226c)): ?>
<?php $attributes = $__attributesOriginal31d8dad53715b0a3883f430a1e78226c; ?>
<?php unset($__attributesOriginal31d8dad53715b0a3883f430a1e78226c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal31d8dad53715b0a3883f430a1e78226c)): ?>
<?php $component = $__componentOriginal31d8dad53715b0a3883f430a1e78226c; ?>
<?php unset($__componentOriginal31d8dad53715b0a3883f430a1e78226c); ?>
<?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'folder','title' => 'Aucune sauvegarde']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'folder','title' => 'Aucune sauvegarde']); ?>Lancez une première sauvegarde avec « Sauvegarder maintenant ». <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /var/www/resources/views/parametres/_sauvegardes.blade.php ENDPATH**/ ?>