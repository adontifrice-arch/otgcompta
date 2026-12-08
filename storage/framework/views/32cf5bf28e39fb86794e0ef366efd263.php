
<?php
    $lock = $paie && $paie->statut !== 'brouillon';
    $F = $profil;
    $form = old('_form') === 'profil';
    $v = fn ($c) => old($c, $F->$c);
    $coche = fn ($c) => $form ? (bool) old($c) : (bool) $F->$c;
    $rubCochee = fn ($rb) => $form ? in_array((string) $rb->id, (array) old('rubriques', []), true)
        : ($F->exists ? $rb->pourProfil($F->nom) : $rb->profils === null);
    $nombre = fn ($x) => $x === null || $x === '' ? '' : rtrim(rtrim(number_format((float) $x, 3, '.', ''), '0'), '.');
    $onglets = ['prime' => 'Primes', 'indemnite' => 'Indemnités', 'autre' => 'Autres', 'avantage' => 'Avantages en nature'];
    $taux = collect([$P['cnssP'], 17.07, 16.57, 8.5, 1, 0.5, 0, ...$profils->pluck('cnss_patronale')->filter(fn ($x) => $x !== null)->all()])->map(fn ($x) => $nombre($x))->unique()->values();
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Paie — Profils']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paie — Profils']); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Paie','subtitle' => $client->nom.' · profils de paie']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paie','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · profils de paie')]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('paie.profils'),'params' => ['mois' => $mois]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.profils')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['mois' => $mois])]); ?>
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
    <?php echo $__env->make('paie._barre', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="grid gap-6 lg:grid-cols-[18rem_1fr]">
        
        <div class="card self-start overflow-hidden">
            <div class="card-h"><h2 class="card-t">Profils</h2>
                <a href="<?php echo e(route('paie.profils', ['mois' => $mois])); ?>" class="btn-ghost btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Nouveau</a></div>
            <?php $__empty_1 = true; $__currentLoopData = $profils; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $nb = $effectifs[mb_strtolower(trim($p->nom))] ?? 0; ?>
                <a href="<?php echo e(route('paie.profils', ['p' => $p->id, 'mois' => $mois])); ?>"
                   class="block border-t border-slate-100 px-4 py-2.5 text-sm dark:border-slate-800 <?php echo e($p->id === $F->id ? 'bg-brand-50 dark:bg-brand-900/30' : 'hover:bg-slate-50 dark:hover:bg-slate-800'); ?>">
                    <div class="flex items-center justify-between"><span class="font-medium <?php echo e($p->id === $F->id ? 'text-brand-700 dark:text-brand-300' : ''); ?>"><?php echo e($p->nom); ?></span>
                        <span class="badge-gray" title="Employés ayant ce profil"><?php echo e($nb); ?></span></div>
                    <div class="text-xs text-slate-400">CNSS patronale <?php echo e($p->cnss_patronale === null ? $nombre($P['cnssP']).' % (dossier)' : $nombre($p->cnss_patronale).' %'); ?> · code <?php echo e($p->code_exploitant ?: '—'); ?></div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <div class="border-t border-slate-100 p-4 text-sm text-slate-400 dark:border-slate-800">Aucun profil.</div> <?php endif; ?>
        </div>

        
        <form method="POST" action="<?php echo e($F->exists ? route('paie.profils.update', $F) : route('paie.profils.store')); ?>" class="card" x-data="{ t: 'prime', q: '' }">
            <?php echo csrf_field(); ?> <?php if($F->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
            <input type="hidden" name="_form" value="profil"><input type="hidden" name="mois" value="<?php echo e($mois); ?>">
            <div class="card-h"><h2 class="card-t"><?php echo e($F->exists ? 'Profil '.$F->nom : 'Nouveau profil'); ?></h2><span class="text-xs text-rose-600">* Mention obligatoire</span></div>
            <div class="card-b space-y-5">
                <div class="grid gap-5 md:grid-cols-[1fr_auto]">
                    <div class="grid gap-4 sm:grid-cols-[1fr_10rem_9rem]">
                        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Nom du profil *','name' => 'nom','value' => $F->nom,'required' => true,'maxlength' => '60']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nom du profil *','name' => 'nom','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($F->nom),'required' => true,'maxlength' => '60']); ?>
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
                        <div><label class="label" for="f-cnss_patronale">CNSS Patronale *</label>
                            <div class="flex items-center gap-2"><input id="f-cnss_patronale" type="number" step="0.001" min="0" max="100" name="cnss_patronale" list="taux-cnss-p" value="<?php echo e($nombre($v('cnss_patronale'))); ?>" placeholder="<?php echo e($nombre($P['cnssP'])); ?>" class="input text-right"> %</div>
                            <datalist id="taux-cnss-p"><?php $__currentLoopData = $taux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
                            <p class="mt-1 text-xs text-slate-400">Vide : taux du dossier (<?php echo e($nombre($P['cnssP'])); ?> %)</p>
                            <?php $__errorArgs = ['cnss_patronale'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Code Exploitant','name' => 'code_exploitant','value' => $F->code_exploitant,'maxlength' => '10','class' => 'input font-mono']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Code Exploitant','name' => 'code_exploitant','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($F->code_exploitant),'maxlength' => '10','class' => 'input font-mono']); ?>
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
                    </div>
                    <div class="grid grid-cols-1 gap-x-6 gap-y-2 rounded-lg border border-slate-200 p-3 text-sm sm:grid-cols-2 dark:border-slate-700">
                        <?php $__currentLoopData = ['soumis_tfp_fop', 'contrat_dignite', 'decl_cnss', 'contrat_exo2ans', 'decl_employeur', 'regul_karama', 'base_calcul', 'exonere_irpp']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-2"><input type="checkbox" name="<?php echo e($c); ?>" value="1" <?php if($coche($c)): echo 'checked'; endif; ?> class="rounded border-slate-300">
                                <?php echo e(\App\Models\PaieProfil::OPTIONS[$c]); ?><?php if($c === 'soumis_tfp_fop'): ?><span class="text-rose-600">*</span><?php endif; ?></label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                
                <fieldset class="rounded-lg border border-slate-200 dark:border-slate-700">
                    <legend class="ml-3 px-1 text-xs font-semibold text-slate-500">Rubriques</legend>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-3 pb-2 dark:border-slate-700">
                        <div class="flex gap-1 text-sm">
                            <?php $__currentLoopData = $onglets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button" @click="t = '<?php echo e($c); ?>'" :class="t === '<?php echo e($c); ?>' ? 'bg-brand-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'" class="rounded-md px-3 py-1">
                                    <?php echo e($l); ?> <span class="text-xs opacity-70">(<?php echo e($rubriques->where('categorie', $c)->count()); ?>)</span></button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="search" x-model="q" placeholder="Rechercher une rubrique…" class="input-sm w-56">
                            <button type="button" class="btn-ghost btn-sm" @click="$root.querySelectorAll(`[data-cat='${t}'] label:not([hidden]) input`).forEach(c => { if (c.offsetParent) c.checked = true })">Tout cocher</button>
                            <button type="button" class="btn-ghost btn-sm" @click="$root.querySelectorAll(`[data-cat='${t}'] label input`).forEach(c => { if (c.offsetParent) c.checked = false })">Tout décocher</button>
                        </div>
                    </div>
                    <?php $__currentLoopData = $onglets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div x-show="t === '<?php echo e($c); ?>'" <?php if($c !== 'prime'): ?> x-cloak <?php endif; ?> data-cat="<?php echo e($c); ?>" class="grid max-h-72 gap-x-6 gap-y-1 overflow-y-auto p-3 text-sm sm:grid-cols-2">
                            <?php $__empty_1 = true; $__currentLoopData = $rubriques->where('categorie', $c); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <label class="flex items-center gap-2" x-show="!q || <?php echo \Illuminate\Support\Js::from(mb_strtolower($rb->nom.' '.$rb->code))->toHtml() ?>.includes(q.toLowerCase())">
                                    <input type="checkbox" name="rubriques[]" value="<?php echo e($rb->id); ?>" <?php if($rubCochee($rb)): echo 'checked'; endif; ?> class="rounded border-slate-300">
                                    <span class="font-mono text-xs text-slate-400"><?php echo e($rb->code); ?></span> <?php echo e($rb->nom); ?></label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-slate-400">Aucune rubrique dans cette catégorie.</p> <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <p class="border-t border-slate-100 px-3 py-2 text-xs text-slate-400 dark:border-slate-800">Les employés du profil reçoivent uniquement les rubriques cochées. Une nouvelle rubrique s’applique d’office à tous les profils.</p>
                </fieldset>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 p-4 dark:border-slate-800">
                <a href="<?php echo e(route('paie.rubriques', ['mois' => $mois])); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Rubrique</a>
                <div class="flex gap-2">
                    <?php if($F->exists): ?><button type="submit" form="suppr-profil" class="btn-secondary text-rose-600"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Supprimer</button><?php endif; ?>
                    <button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Enregistrer</button>
                </div>
            </div>
        </form>
        <?php if($F->exists): ?>
            <form id="suppr-profil" method="POST" action="<?php echo e(route('paie.profils.destroy', $F)); ?>" onsubmit="return confirm(<?php echo \Illuminate\Support\Js::from('Supprimer le profil « '.$F->nom.' » ?')->toHtml() ?>)" class="hidden"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><input type="hidden" name="mois" value="<?php echo e($mois); ?>"></form>
        <?php endif; ?>
    </div>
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
<?php /**PATH /var/www/resources/views/paie/profils.blade.php ENDPATH**/ ?>