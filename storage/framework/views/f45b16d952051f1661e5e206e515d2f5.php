
<?php
    $B = config('bibliographie');
    $site = rtrim($B['site'], '/');
    $sections = collect($B['groupes'])->flatMap(fn ($g, $gk) => collect($g['sections'])->map(fn ($s) => $s + ['groupe' => $g['titre']]));
    $cle = $sections->has(request('section')) ? request('section') : $sections->keys()->first();
    $tous = $sections->flatMap(fn ($s, $k) => collect($s['items'])->map(function ($l) use ($s, $k) { [$t, $u] = array_pad(explode('|', $l, 2), 2, ''); return ['t' => $t, 'u' => $u, 's' => $k, 'st' => $s['titre']]; }))->values();
    $lien = fn ($u) => str_starts_with($u, 'http') ? $u : $site.$u;
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">Bibliographie — réglementation et publications de paie</h2>
        <p class="text-xs text-slate-500">Source : <a href="<?php echo e($site); ?>" target="_blank" rel="noopener noreferrer" class="text-brand-600 hover:underline">paie-tunisie.com</a> · relevé du <?php echo e(\Carbon\Carbon::parse($B['releve'])->format('d/m/Y')); ?> ·
            les textes s’ouvrent sur le site ; vérifiez toujours la version officielle (JORT) avant application.</p>
    </div>
</div>

<div x-data="{ q: '', items: <?php echo \Illuminate\Support\Js::from($tous)->toHtml() ?>, lien: <?php echo \Illuminate\Support\Js::from($site)->toHtml() ?>, get trouves() { const q = this.q.trim().toLowerCase(); return q.length < 2 ? [] : this.items.filter(i => (i.t + ' ' + i.st).toLowerCase().includes(q)).slice(0, 200) } }"
     class="grid gap-4 lg:grid-cols-[18rem_1fr]">
    <aside class="card card-b space-y-4 self-start text-sm">
        <input type="search" x-model="q" placeholder="Rechercher un texte…" class="input-sm w-full">
        <?php $__currentLoopData = $B['groupes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gk => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <a href="<?php echo e($site.$g['url']); ?>" target="_blank" rel="noopener noreferrer" class="mb-1 block text-xs font-semibold uppercase text-slate-400 hover:text-brand-600"><?php echo e($g['titre']); ?></a>
                <?php $__currentLoopData = $g['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sk => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('paie.index', ['tab' => 'biblio', 'section' => $sk, 'mois' => $mois])); ?>"
                       class="flex items-center justify-between rounded-md px-2 py-1 <?php echo e($sk === $cle ? 'bg-brand-600 text-white' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'); ?>">
                        <span><?php echo e($s['titre']); ?></span><span class="text-xs opacity-70"><?php echo e(count($s['items'])); ?></span></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </aside>

    <div class="card">
        
        <template x-if="q.trim().length >= 2">
            <div>
                <div class="card-h"><h3 class="card-t">Résultats pour « <span x-text="q"></span> »</h3><span class="text-xs text-slate-500" x-text="trouves.length + ' texte(s)'"></span></div>
                <ul class="divide-y divide-slate-100 dark:divide-slate-800">
                    <template x-for="i in trouves" :key="i.s + i.u">
                        <li class="flex items-start justify-between gap-3 px-5 py-2 text-sm">
                            <a :href="i.u.startsWith('http') ? i.u : lien + i.u" target="_blank" rel="noopener noreferrer" class="text-slate-800 hover:text-brand-700 dark:text-slate-100" x-text="i.t"></a>
                            <span class="shrink-0 text-xs text-slate-400" x-text="i.st"></span>
                        </li>
                    </template>
                    <li x-show="!trouves.length" class="px-5 py-6 text-center text-sm text-slate-400">Aucun texte trouvé.</li>
                </ul>
            </div>
        </template>
        
        <?php $s = $sections[$cle]; ?>
        <div x-show="q.trim().length < 2">
            <div class="card-h"><h3 class="card-t"><?php echo e($s['groupe']); ?> — <?php echo e($s['titre']); ?></h3>
                <a href="<?php echo e($site.$s['url']); ?>" target="_blank" rel="noopener noreferrer" class="text-xs text-brand-600 hover:underline">Voir la rubrique sur le site ↗</a></div>
            <ul class="divide-y divide-slate-100 dark:divide-slate-800">
                <?php $__currentLoopData = $s['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php [$t, $u] = array_pad(explode('|', $l, 2), 2, ''); ?>
                    <li class="flex items-start gap-3 px-5 py-2 text-sm">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => str_ends_with($u, '.pdf') ? 'download' : 'file-text','class' => 'mt-0.5 h-4 w-4 shrink-0 text-brand-600']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(str_ends_with($u, '.pdf') ? 'download' : 'file-text'),'class' => 'mt-0.5 h-4 w-4 shrink-0 text-brand-600']); ?>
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
                        <a href="<?php echo e($lien($u)); ?>" target="_blank" rel="noopener noreferrer" class="text-slate-800 hover:text-brand-700 dark:text-slate-100"><?php echo e($t); ?></a>
                        <?php if(str_ends_with($u, '.pdf')): ?><span class="badge-gray ml-auto shrink-0">PDF</span><?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
</div>
<?php /**PATH /var/www/resources/views/paie/_bibliographie.blade.php ENDPATH**/ ?>