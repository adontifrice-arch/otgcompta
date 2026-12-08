<?php $AMT = collect(config('cabinet.AMT'))->mapWithKeys(fn($x) => [$x[0] => $x[1]]); $q = ['annee' => $annee, 'mission' => $m?->id];
     $u = fn($t) => route('audit.index', $q + ['tab' => $t]); $AST = ['ok' => ['Conforme', 'green'], 'warn' => ['À vérifier', 'amber'], 'ko' => ['Anomalie', 'red'], 'info' => ['Information', 'gray']]; ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Audit & CAC']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Audit & CAC']); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Audit et commissariat aux comptes','subtitle' => $client->nom.' · exercice '.$annee.($m ? ' · '.$AMT[$m->type] : '')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Audit et commissariat aux comptes','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · exercice '.$annee.($m ? ' · '.$AMT[$m->type] : ''))]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('audit.index'),'params' => ['tab' => $tab, 'annee' => $annee]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('audit.index')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['tab' => $tab, 'annee' => $annee])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $attributes = $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $component = $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
        <form><input type="hidden" name="tab" value="<?php echo e($tab); ?>"><input type="number" name="annee" value="<?php echo e($annee); ?>" class="input w-24" onchange="this.form.submit()"></form>
        <?php if($missions->count() > 1): ?><form><input type="hidden" name="tab" value="<?php echo e($tab); ?>"><input type="hidden" name="annee" value="<?php echo e($annee); ?>"><select name="mission" class="input w-56" onchange="this.form.submit()"><?php $__currentLoopData = $missions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($x->id); ?>" <?php if($m?->id === $x->id): echo 'selected'; endif; ?>><?php echo e($AMT[$x->type]); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></form><?php endif; ?>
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
    <?php if (isset($component)) { $__componentOriginalb5964ceaff5596b67291a601bad6f23f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5964ceaff5596b67291a601bad6f23f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs','data' => ['active' => $tab,'items' => ['mis' => ['1. Missions', $u('mis')], 'qci' => ['2. Contrôle interne', $u('qci')], 'trv' => ['3. Travaux', $u('trv')], 'ctl' => ['4. Contrôles automatiques', $u('ctl')], 'con' => ['5. Constats', $u('con')], 'hon' => ['6. Honoraires CAC', $u('hon')], 'rap' => ['7. Rapport', $u('rap')], 'tr' => ['Piste d’audit', $u('tr')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tab),'items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['mis' => ['1. Missions', $u('mis')], 'qci' => ['2. Contrôle interne', $u('qci')], 'trv' => ['3. Travaux', $u('trv')], 'ctl' => ['4. Contrôles automatiques', $u('ctl')], 'con' => ['5. Constats', $u('con')], 'hon' => ['6. Honoraires CAC', $u('hon')], 'rap' => ['7. Rapport', $u('rap')], 'tr' => ['Piste d’audit', $u('tr')]])]); ?>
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

    <?php if(in_array($tab, ['qci', 'trv', 'rap']) && !$m): ?>
        <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'shield','title' => 'Aucune mission pour cet exercice']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'shield','title' => 'Aucune mission pour cet exercice']); ?>Créez d’abord une mission dans l’onglet « Missions ». <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div>

    <?php elseif($tab === 'mis'): ?>
        <div class="mb-4 flex justify-end"><button class="btn-primary" x-data @click="$dispatch('mis-edit', {}); $dispatch('open-modal', 'mis')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Nouvelle mission</button></div>
        <div class="grid gap-4 md:grid-cols-2">
            <?php $__empty_1 = true; $__currentLoopData = $missions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $qa = collect($x->qci ?? []); $o = $qa->where('a', 'O')->count(); $n = $qa->where('a', 'N')->count(); $tw = collect($x->travaux ?? []); ?>
                <div class="card p-5 <?php echo e($m?->id === $x->id ? 'ring-2 ring-brand-500' : ''); ?>">
                    <div class="flex items-start justify-between gap-3"><div><div class="font-semibold"><?php echo e($AMT[$x->type]); ?></div><div class="text-xs text-slate-500">Désignée le <?php echo e(dfr($x->date_designation)); ?> <?php echo e($x->duree ? '· '.$x->duree : ''); ?></div></div>
                        <span class="badge-<?php echo e(['Planifiée' => 'gray', 'En cours' => 'amber', 'Rapport émis' => 'blue', 'Clôturée' => 'green'][$x->statut] ?? 'gray'); ?>"><?php echo e($x->statut); ?></span></div>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="rounded-xl bg-slate-50 p-2 dark:bg-slate-800"><div class="font-mono text-base font-semibold"><?php echo e(($o + $n) ? round($o / ($o + $n) * 100).' %' : '—'); ?></div>contrôle interne</div>
                        <div class="rounded-xl bg-slate-50 p-2 dark:bg-slate-800"><div class="font-mono text-base font-semibold"><?php echo e($tw->where('s', 'Terminé')->count()); ?>/<?php echo e(collect(config('cabinet.TWK'))->sum(fn($p) => count($p['q']))); ?></div>travaux terminés</div>
                        <div class="rounded-xl bg-slate-50 p-2 dark:bg-slate-800"><div class="font-mono text-base font-semibold"><?php echo e($x->honoraires ? tnd($x->honoraires, false, 0) : '—'); ?></div>honoraires HT</div>
                    </div>
                    <div class="mt-3 text-xs text-slate-500"><?php echo e($x->associe ? 'Associé : '.$x->associe : ''); ?> <?php echo e($x->chef_mission ? '· Chef de mission : '.$x->chef_mission : ''); ?></div>
                    <div class="mt-3 flex justify-end gap-1">
                        <a href="<?php echo e(route('audit.index', ['annee' => $annee, 'mission' => $x->id, 'tab' => 'qci'])); ?>" class="btn-secondary btn-sm">Ouvrir</a>
                        <button class="btn-icon" x-data @click="$dispatch('mis-edit', <?php echo \Illuminate\Support\Js::from($x->only(['id','type','duree','associe','chef_mission','equipe','honoraires','statut','objet']) + ['date_designation' => optional($x->date_designation)->format('Y-m-d')])->toHtml() ?>); $dispatch('open-modal', 'mis')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                        <?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('audit.missions.destroy', $x)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('audit.missions.destroy', $x))]); ?>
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
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <div class="card md:col-span-2"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'shield','title' => 'Aucune mission sur '.e($annee).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'shield','title' => 'Aucune mission sur '.e($annee).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div> <?php endif; ?>
        </div>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'mis','title' => 'Mission d’audit','size' => 'max-w-3xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'mis','title' => 'Mission d’audit','size' => 'max-w-3xl']); ?>
            <form method="POST" x-data="{ e: {} }" @mis-edit.window="e = Object.assign({type: 'cac', statut: 'Planifiée', date_designation: '<?php echo e(now()->format('Y-m-d')); ?>'}, $event.detail)" :action="e.id ? '<?php echo e(url('audit/missions')); ?>/' + e.id : '<?php echo e(route('audit.missions.store')); ?>'" class="grid gap-4 md:grid-cols-3"><?php echo csrf_field(); ?>
                <template x-if="e.id"><input type="hidden" name="_method" value="PUT"></template><input type="hidden" name="annee" value="<?php echo e($annee); ?>">
                <div class="md:col-span-2"><label class="label">Type de mission</label><select name="type" class="input" x-model="e.type"><?php $__currentLoopData = $AMT; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label">Statut</label><select name="statut" class="input" x-model="e.statut"><?php $__currentLoopData = config('cabinet.AMS'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label">Date de désignation</label><input type="date" name="date_designation" class="input" x-model="e.date_designation"></div>
                <div><label class="label">Durée du mandat</label><input name="duree" class="input" x-model="e.duree" placeholder="3 exercices"></div>
                <div><label class="label">Honoraires HT</label><input type="number" step="0.001" name="honoraires" class="input" x-model="e.honoraires"></div>
                <div><label class="label">Associé signataire</label><input name="associe" class="input" x-model="e.associe"></div>
                <div><label class="label">Chef de mission</label><input name="chef_mission" class="input" x-model="e.chef_mission"></div>
                <div><label class="label">Équipe</label><input name="equipe" class="input" x-model="e.equipe"></div>
                <div class="md:col-span-3"><label class="label">Objet / étendue</label><textarea name="objet" rows="2" class="input" x-model="e.objet"></textarea></div>
                <div class="flex justify-end md:col-span-3"><button class="btn-primary">Enregistrer</button></div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>

    <?php elseif($tab === 'qci'): ?>
        <?php $A = $m->qci ?? []; $all = collect(config('cabinet.QCI'))->flatMap(fn($c) => $c['q']); $o = collect($A)->where('a', 'O')->count(); $n = collect($A)->where('a', 'N')->count(); $pct = ($o + $n) ? round($o / ($o + $n) * 100) : null; ?>
        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Indice global du contrôle interne','value' => $pct === null ? '—' : $pct.' %','icon' => 'shield','tone' => $pct === null ? 'brand' : ($pct >= 80 ? 'green' : ($pct >= 60 ? 'amber' : 'red')),'hint' => $pct === null ? 'Non évalué' : ($pct >= 80 ? 'Fiable' : ($pct >= 60 ? 'À renforcer' : 'Faible'))]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Indice global du contrôle interne','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pct === null ? '—' : $pct.' %'),'icon' => 'shield','tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pct === null ? 'brand' : ($pct >= 80 ? 'green' : ($pct >= 60 ? 'amber' : 'red'))),'hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pct === null ? 'Non évalué' : ($pct >= 80 ? 'Fiable' : ($pct >= 60 ? 'À renforcer' : 'Faible')))]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Questions répondues','value' => count(array_filter($A, fn($x) => $x['a'] ?? '')),'icon' => 'check','hint' => 'sur '.$all->count()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Questions répondues','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(count(array_filter($A, fn($x) => $x['a'] ?? ''))),'icon' => 'check','hint' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('sur '.$all->count())]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Faiblesses (réponses « Non »)','value' => $n,'icon' => 'alert','tone' => $n ? 'red' : 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Faiblesses (réponses « Non »)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($n),'icon' => 'alert','tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($n ? 'red' : 'green')]); ?>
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
        <form method="POST" action="<?php echo e(route('audit.qci', $m)); ?>" class="space-y-4"><?php echo csrf_field(); ?>
            <?php $__currentLoopData = config('cabinet.QCI'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $co = collect($cy['q'])->filter(fn($x) => ($A[$x[0]]['a'] ?? '') === 'O')->count(); $cn = collect($cy['q'])->filter(fn($x) => ($A[$x[0]]['a'] ?? '') === 'N')->count(); ?>
                <details class="card group" <?php if($loop->first): ?> open <?php endif; ?>>
                    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4"><span class="font-semibold"><?php echo e($cy['t']); ?></span><span class="flex items-center gap-2"><?php if($co + $cn): ?><span class="<?php echo e($co / ($co + $cn) >= .8 ? 'badge-green' : ($co / ($co + $cn) >= .6 ? 'badge-amber' : 'badge-red')); ?>"><?php echo e(round($co / ($co + $cn) * 100)); ?> %</span><?php endif; ?><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chevron-right','class' => 'h-4 w-4 transition group-open:rotate-90']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-right','class' => 'h-4 w-4 transition group-open:rotate-90']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span></summary>
                    <?php $__currentLoopData = $cy['q']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$id, $txt]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="grid gap-2 border-t border-slate-100 px-5 py-3 md:grid-cols-12 md:items-center dark:border-slate-800" x-data="{ a: <?php echo \Illuminate\Support\Js::from(in_array($A[$id]['a'] ?? '', ['O', 'N', 'S'], true) ? $A[$id]['a'] : '')->toHtml() ?> }">
                            <div class="text-sm md:col-span-6"><?php echo e($txt); ?></div>
                            <div class="flex gap-1 md:col-span-3"><input type="hidden" name="q[<?php echo e($id); ?>][a]" :value="a">
                                <?php $__currentLoopData = ['O' => ['Oui', 'bg-emerald-600'], 'N' => ['Non', 'bg-rose-600'], 'S' => ['S.O.', 'bg-slate-500']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$l, $c]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" @click="a = a === '<?php echo e($k); ?>' ? '' : '<?php echo e($k); ?>'" class="rounded-lg border px-3 py-1 text-xs font-semibold" :class="a === '<?php echo e($k); ?>' ? '<?php echo e($c); ?> border-transparent text-white' : 'border-slate-200 text-slate-600 dark:border-slate-700'"><?php echo e($l); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <input name="q[<?php echo e($id); ?>][n]" value="<?php echo e($A[$id]['n'] ?? ''); ?>" class="input-sm md:col-span-3" placeholder="Commentaire / référence">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </details>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="sticky bottom-4 flex justify-end gap-2"><button form="faib" class="btn-secondary shadow-lg">Créer les constats depuis les « Non »</button><button class="btn-primary shadow-lg">Enregistrer le questionnaire</button></div>
        </form>
        <form id="faib" method="POST" action="<?php echo e(route('audit.faiblesses', $m)); ?>"><?php echo csrf_field(); ?></form>

    <?php elseif($tab === 'trv'): ?>
        <?php $W = $m->travaux ?? []; ?>
        <form method="POST" action="<?php echo e(route('audit.travaux', $m)); ?>" class="space-y-4"><?php echo csrf_field(); ?>
            <?php $__currentLoopData = config('cabinet.TWK'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card"><div class="card-h"><h2 class="card-t"><?php echo e($ph['t']); ?></h2></div>
                    <?php $__currentLoopData = $ph['q']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$id, $txt]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="grid gap-2 border-b border-slate-100 px-5 py-3 last:border-0 md:grid-cols-12 md:items-center dark:border-slate-800">
                            <div class="text-sm md:col-span-6"><?php echo e($txt); ?></div>
                            <select name="w[<?php echo e($id); ?>][s]" class="input-sm md:col-span-2"><?php $__currentLoopData = ['À faire', 'En cours', 'Terminé', 'Sans objet']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(($W[$id]['s'] ?? 'À faire') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                            <input name="w[<?php echo e($id); ?>][ref]" value="<?php echo e($W[$id]['ref'] ?? ''); ?>" class="input-sm md:col-span-1" placeholder="Réf.">
                            <input name="w[<?php echo e($id); ?>][n]" value="<?php echo e($W[$id]['n'] ?? ''); ?>" class="input-sm md:col-span-3" placeholder="Conclusion">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="sticky bottom-4 flex justify-end"><button class="btn-primary shadow-lg">Enregistrer le programme de travail</button></div>
        </form>

    <?php elseif($tab === 'ctl'): ?>
        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Contrôles conformes','value' => collect($checks)->where('st', 'ok')->count().'/'.count($checks),'icon' => 'check','tone' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Contrôles conformes','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect($checks)->where('st', 'ok')->count().'/'.count($checks)),'icon' => 'check','tone' => 'green']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'À vérifier','value' => collect($checks)->where('st', 'warn')->count(),'icon' => 'eye','tone' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'À vérifier','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect($checks)->where('st', 'warn')->count()),'icon' => 'eye','tone' => 'amber']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Anomalies','value' => collect($checks)->where('st', 'ko')->count(),'icon' => 'alert','tone' => 'red']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Anomalies','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect($checks)->where('st', 'ko')->count()),'icon' => 'alert','tone' => 'red']); ?>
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
        <div class="card"><?php $__currentLoopData = $checks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-start gap-4 border-b border-slate-100 px-5 py-3.5 last:border-0 dark:border-slate-800"><span class="badge-<?php echo e($AST[$k['st']][1]); ?> mt-0.5 w-24 justify-center"><?php echo e($AST[$k['st']][0]); ?></span><div><div class="text-sm font-medium"><?php echo e($k['l']); ?></div><div class="text-xs text-slate-500"><?php echo e($k['d']); ?></div></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>

    <?php elseif($tab === 'con'): ?>
        <div class="mb-4 flex justify-end"><button class="btn-primary" x-data @click="$dispatch('con-edit', {}); $dispatch('open-modal', 'con')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Ajouter un constat</button></div>
        <div class="card"><?php $__empty_1 = true; $__currentLoopData = $constats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-start gap-4 border-b border-slate-100 px-5 py-4 last:border-0 dark:border-slate-800 <?php echo e($x->statut === 'Résolu' ? 'opacity-60' : ''); ?>">
                <span class="badge-<?php echo e(['Faible' => 'gray', 'Moyenne' => 'amber', 'Élevée' => 'red'][$x->gravite]); ?> mt-0.5"><?php echo e($x->gravite); ?></span>
                <div class="min-w-0 flex-1"><div class="font-medium <?php echo e($x->statut === 'Résolu' ? 'line-through' : ''); ?>"><?php echo e($x->titre); ?></div><div class="whitespace-pre-line text-sm text-slate-500"><?php echo e($x->detail); ?></div><div class="mt-1 text-xs text-slate-400"><?php echo e($x->created_at->format('d/m/Y')); ?> · <?php echo e($x->user?->name); ?></div></div>
                <form method="POST" action="<?php echo e(route('audit.constats.update', $x)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><input type="hidden" name="toggle" value="1"><button class="<?php echo e($x->statut === 'Résolu' ? 'badge-green' : 'badge-blue'); ?> cursor-pointer"><?php echo e($x->statut); ?></button></form>
                <button class="btn-icon" x-data @click="$dispatch('con-edit', <?php echo \Illuminate\Support\Js::from($x->only(['id','titre','gravite','detail','statut','mission_id']))->toHtml() ?>); $dispatch('open-modal', 'con')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                <?php if (isset($component)) { $__componentOriginal31d8dad53715b0a3883f430a1e78226c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d8dad53715b0a3883f430a1e78226c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confirm-delete','data' => ['action' => route('audit.constats.destroy', $x)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm-delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('audit.constats.destroy', $x))]); ?>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'shield','title' => 'Aucun constat']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'shield','title' => 'Aucun constat']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?> <?php endif; ?></div>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'con','title' => 'Constat d’audit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'con','title' => 'Constat d’audit']); ?>
            <form method="POST" x-data="{ e: {} }" @con-edit.window="e = Object.assign({gravite: 'Moyenne', statut: 'Ouvert', mission_id: '<?php echo e($m?->id); ?>'}, $event.detail)" :action="e.id ? '<?php echo e(url('audit/constats')); ?>/' + e.id : '<?php echo e(route('audit.constats.store')); ?>'" class="grid gap-4 md:grid-cols-2"><?php echo csrf_field(); ?>
                <template x-if="e.id"><input type="hidden" name="_method" value="PUT"></template><input type="hidden" name="annee" value="<?php echo e($annee); ?>"><input type="hidden" name="mission_id" :value="e.mission_id">
                <div class="md:col-span-2"><label class="label">Intitulé *</label><input name="titre" class="input" x-model="e.titre" required></div>
                <div><label class="label">Gravité</label><select name="gravite" class="input" x-model="e.gravite"><option>Faible</option><option>Moyenne</option><option>Élevée</option></select></div>
                <div><label class="label">Statut</label><select name="statut" class="input" x-model="e.statut"><option>Ouvert</option><option>Résolu</option></select></div>
                <div class="md:col-span-2"><label class="label">Description, incidence et recommandation</label><textarea name="detail" rows="5" class="input" x-model="e.detail"></textarea></div>
                <div class="flex justify-end md:col-span-2"><button class="btn-primary">Enregistrer</button></div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>

    <?php elseif($tab === 'hon'): ?>
        <div class="grid gap-6 lg:grid-cols-3">
            <form class="card card-b space-y-4 self-start"><input type="hidden" name="tab" value="hon"><input type="hidden" name="annee" value="<?php echo e($annee); ?>">
                <h2 class="card-t">Critères</h2>
                <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Total brut du bilan (TND)','name' => 'bil','type' => 'number','step' => '0.001','value' => $hon['bil']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total brut du bilan (TND)','name' => 'bil','type' => 'number','step' => '0.001','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hon['bil'])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Total des produits (TND)','name' => 'prod','type' => 'number','step' => '0.001','value' => $hon['prod']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total des produits (TND)','name' => 'prod','type' => 'number','step' => '0.001','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hon['prod'])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Effectif total','name' => 'eff','type' => 'number','value' => $hon['eff']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Effectif total','name' => 'eff','type' => 'number','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hon['eff'])]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Coefficient de modulation','name' => 'coef','type' => 'number','step' => '0.01','value' => $hon['coef']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Coefficient de modulation','name' => 'coef','type' => 'number','step' => '0.01','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hon['coef'])]); ?>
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
                <button class="btn-primary w-full">Calculer</button>
            </form>
            <div class="card lg:col-span-2">
                <div class="card-h"><h2 class="card-t">Fiche de calcul</h2><span class="text-xs text-slate-400">Barème des auditeurs des comptes (arrêtés de 2003)</span></div>
                <table class="tbl"><thead><tr><th>Critère</th><th class="text-right">Plafond tranche inférieure</th><th class="text-right">Fraction de tranche</th><th class="text-right">Total</th></tr></thead><tbody>
                    <tr><td>A — Total brut du bilan (<?php echo e(tnd($hon['bil'] / 1000, false, 0)); ?> mD)</td><td class="num"><?php echo e(tnd($hon['A']['pl'], false)); ?></td><td class="num"><?php echo e(tnd($hon['A']['fr'], false)); ?></td><td class="num"><?php echo e(tnd($hon['A']['tot'], false)); ?></td></tr>
                    <tr><td>B — Total des produits (<?php echo e(tnd($hon['prod'] / 1000, false, 0)); ?> mD)</td><td class="num"><?php echo e(tnd($hon['B']['pl'], false)); ?></td><td class="num"><?php echo e(tnd($hon['B']['fr'], false)); ?></td><td class="num"><?php echo e(tnd($hon['B']['tot'], false)); ?></td></tr>
                    <tr><td>C — Effectif (<?php echo e($hon['eff']); ?>)</td><td class="num"><?php echo e(tnd($hon['C']['pl'], false)); ?></td><td class="num"><?php echo e(tnd($hon['C']['fr'], false)); ?></td><td class="num"><?php echo e(tnd($hon['C']['tot'], false)); ?></td></tr>
                </tbody><tfoot><tr><td colspan="3">Honoraires de base (A + B + C) × <?php echo e($hon['coef']); ?></td><td class="num text-base text-brand-700"><?php echo e(tnd($hon['ht'])); ?></td></tr></tfoot></table>
                <div class="border-t border-slate-100 p-5 text-xs text-slate-500 dark:border-slate-800">Échéancier par défaut : 20 % au commencement des travaux, 30 % à la fin des travaux préliminaires, 30 % à la remise du rapport, le solde à l’approbation des comptes. Montants indicatifs à vérifier.</div>
                <?php if($m): ?><form method="POST" action="<?php echo e(route('audit.missions.update', $m)); ?>" class="flex justify-end border-t border-slate-100 p-4 dark:border-slate-800"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <?php $__currentLoopData = $m->only(['annee','type','duree','associe','chef_mission','equipe','statut','objet']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <input type="hidden" name="date_designation" value="<?php echo e(optional($m->date_designation)->format('Y-m-d')); ?>"><input type="hidden" name="honoraires" value="<?php echo e($hon['ht']); ?>">
                    <button class="btn-secondary">Appliquer à la mission</button></form><?php endif; ?>
            </div>
        </div>

    <?php elseif($tab === 'rap'): ?>
        <?php $R = $m->rapport ?? []; ?>
        <div class="grid gap-6 lg:grid-cols-3">
            <form method="POST" action="<?php echo e(route('audit.rapport', $m)); ?>" class="card card-b space-y-4 self-start"><?php echo csrf_field(); ?> <input type="hidden" name="generer" value="1">
                <h2 class="card-t">Paramètres du rapport</h2>
                <?php if (isset($component)) { $__componentOriginaled2cde6083938c436304f332ba96bb7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled2cde6083938c436304f332ba96bb7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select','data' => ['label' => 'Opinion','name' => 'opinion','value' => $R['opinion'] ?? 'sans','options' => ['sans' => 'Sans réserve (certification pure et simple)', 'avec' => 'Avec réserve', 'refus' => 'Impossibilité d’exprimer une opinion', 'defav' => 'Opinion défavorable']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Opinion','name' => 'opinion','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($R['opinion'] ?? 'sans'),'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['sans' => 'Sans réserve (certification pure et simple)', 'avec' => 'Avec réserve', 'refus' => 'Impossibilité d’exprimer une opinion', 'defav' => 'Opinion défavorable'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $attributes = $__attributesOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__attributesOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $component = $__componentOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__componentOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Paragraphe d’observation (facultatif)','name' => 'obs','type' => 'textarea','value' => $R['obs'] ?? '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Paragraphe d’observation (facultatif)','name' => 'obs','type' => 'textarea','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($R['obs'] ?? '')]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Lieu','name' => 'lieu','value' => $R['lieu'] ?? 'Tunis']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Lieu','name' => 'lieu','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($R['lieu'] ?? 'Tunis')]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Date du rapport','name' => 'date','type' => 'date','value' => $R['date'] ?? now()->format('Y-m-d')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Date du rapport','name' => 'date','type' => 'date','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($R['date'] ?? now()->format('Y-m-d'))]); ?>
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
                <button class="btn-primary w-full" onclick="return !document.getElementById('rp-ed') || confirm('Régénérer remplace le texte modifié. Continuer ?')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'sparkles','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sparkles','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Générer le projet</button>
                <p class="text-xs text-slate-400">Les constats ouverts (gravité moyenne ou élevée) fondent la réserve. Le projet doit être relu et adapté.</p>
            </form>
            <div class="lg:col-span-2">
                <?php if(!empty($R['html'])): ?>
                    <form method="POST" action="<?php echo e(route('audit.rapport', $m)); ?>" x-data @submit="$refs.h.value = $refs.ed.innerHTML"><?php echo csrf_field(); ?> <input type="hidden" name="html" x-ref="h">
                        <div class="mb-3 flex flex-wrap gap-1"><?php $__currentLoopData = [['bold','G'],['italic','I'],['underline','S'],['insertUnorderedList','• Liste'],['justifyCenter','Centrer'],['justifyFull','Justifier']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$c, $l]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" class="btn-secondary btn-sm" onmousedown="event.preventDefault(); document.execCommand('<?php echo e($c); ?>')"><?php echo e($l); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <span class="flex-1"></span><a href="<?php echo e(route('audit.rapport.print', $m)); ?>" class="btn-secondary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Imprimer</a><button class="btn-primary btn-sm">Enregistrer</button></div>
                        <div id="rp-ed" x-ref="ed" contenteditable="true" class="prose-doc min-h-96 rounded-xl border border-slate-200 bg-white p-8 shadow-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10"><?php echo \App\Services\Actes\HtmlActe::nettoyer((string) $R['html']); ?></div>
                    </form>
                <?php else: ?> <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'file-text','title' => 'Aucun projet de rapport']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'file-text','title' => 'Aucun projet de rapport']); ?>Choisissez l’opinion puis générez le projet. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div> <?php endif; ?>
            </div>
        </div>

    <?php elseif($tab === 'tr'): ?>
        <div class="card"><?php $__empty_1 = true; $__currentLoopData = $trail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-2.5 text-sm last:border-0 dark:border-slate-800"><span class="w-36 font-mono text-xs text-slate-500"><?php echo e($t->created_at->format('d/m/Y H:i')); ?></span><span class="flex-1"><?php echo e($t->action); ?></span><span class="text-xs text-slate-400"><?php echo e($t->user?->name); ?></span></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'list','title' => 'Aucune action enregistrée']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'list','title' => 'Aucune action enregistrée']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?> <?php endif; ?></div>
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
<?php /**PATH /var/www/resources/views/audit/index.blade.php ENDPATH**/ ?>