
<?php $peutModifier = \App\Services\Ecritures::autorise(auth()->user()); ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <div class="flex flex-wrap gap-1">
        <?php $__currentLoopData = ['general' => 'Grand livre général', 'auxiliaire' => 'Grand livre auxiliaire', 'invalides' => 'Lettrage invalide', 'nonlettres' => 'Comptes non lettrés', 'echeancier' => 'Échéancier clients / fournisseurs']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($u('gl', $k === 'general' ? [] : ['vue' => $k])); ?>" class="<?php echo e($vueGl === $k ? 'badge-blue' : 'badge-gray'); ?> !py-1"><?php echo e($l); ?><?php if($k === 'invalides' && $invalides->count()): ?> <span class="badge-red !py-0"><?php echo e($invalides->count()); ?></span><?php endif; ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($peutModifier): ?><button class="btn-secondary" x-data @click="$dispatch('open-modal', 'transfert')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'copy','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'copy','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Transfert de compte à compte</button><?php endif; ?>
</div>

<?php if($vueGl === 'auxiliaire'): ?>
    <?php $pg = array_filter(['annee' => $annee, 'section' => $section, 'compte' => $compte]); ?>
    <form class="card mb-4 flex flex-wrap items-end gap-3 p-4"><input type="hidden" name="tab" value="gl"><input type="hidden" name="vue" value="auxiliaire"><input type="hidden" name="annee" value="<?php echo e($annee); ?>">
        <div><label class="label" for="gla-s">Tiers</label><select id="gla-s" name="section" class="input">
            <option value="">Tous (40, 41, 42)</option><?php $__currentLoopData = \App\Services\Balances::AUXILIAIRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $section === (string) $k): echo 'selected'; endif; ?>><?php echo e($k); ?> — <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="w-72"><label class="label" for="gla-c">Compte de tiers (ou début, ex. 411)</label><input id="gla-c" name="compte" value="<?php echo e($compte); ?>" class="input font-mono" list="cpts-gla" autocomplete="off">
            <datalist id="cpts-gla" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(preg_match('/^4[012]/', (string) $n)): ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist></div>
        <button class="btn-primary">Afficher</button>
        <div class="ml-auto flex gap-2">
            <a href="<?php echo e(route('compta.grand-livre.csv', $pg)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Excel (CSV)</a>
            <a href="<?php echo e(route('compta.grand-livre.print', $pg)); ?>" target="_blank" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Imprimer / PDF</a>
        </div>
    </form>
    <?php echo $__env->make('compta._grand-livre-aux', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php elseif($vueGl === 'echeancier'): ?>
    <?php echo $__env->make('compta._echeancier-ecran', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php elseif($vueGl === 'nonlettres'): ?>
    <?php $pn = array_filter(['annee' => $annee, 'date' => $dateNL, 'section' => $section, 'compte' => $compte]); ?>
    <form class="card mb-4 flex flex-wrap items-end gap-3 p-4"><input type="hidden" name="tab" value="gl"><input type="hidden" name="vue" value="nonlettres"><input type="hidden" name="annee" value="<?php echo e($annee); ?>">
        <div><label class="label" for="nl-d">Arrêté au</label><input id="nl-d" type="date" name="date" value="<?php echo e($dateNL); ?>" class="input"></div>
        <div><label class="label" for="nl-s">Tiers</label><select id="nl-s" name="section" class="input">
            <option value="">Tous (40, 41, 42)</option><?php $__currentLoopData = \App\Services\Balances::AUXILIAIRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $section === (string) $k): echo 'selected'; endif; ?>><?php echo e($k); ?> — <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="w-64"><label class="label" for="nl-c">Compte (ou début, ex. 411)</label><input id="nl-c" name="compte" value="<?php echo e($compte); ?>" class="input font-mono" list="cpts-nl" autocomplete="off">
            <datalist id="cpts-nl" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(preg_match('/^4[012]/', (string) $n)): ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist></div>
        <button class="btn-primary">Afficher</button>
        <div class="ml-auto flex gap-2">
            <a href="<?php echo e(route('compta.non-lettres.csv', $pn)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Excel (CSV)</a>
            <a href="<?php echo e(route('compta.non-lettres.print', $pn)); ?>" target="_blank" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Imprimer / PDF</a>
        </div>
    </form>
    <?php echo $__env->make('compta._non-lettres', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php elseif($vueGl === 'invalides'): ?>
    <div class="card overflow-x-auto">
        <div class="card-h"><h2 class="card-t">Lettrages invalides</h2><span class="text-xs text-slate-400">Lettres dont les lignes ne sont plus soldées : ligne modifiée ou transférée, écriture supprimée, lettre restée seule</span></div>
        <table class="tbl">
            <thead><tr><th>Compte</th><th>Lettre</th><th>Lettré le</th><th class="text-right">Lignes</th><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Écart</th><th>Motif</th><th></th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $invalides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="font-mono text-xs"><a href="<?php echo e($u('gl', ['compte' => $g['compte'], 'exact' => 1, 'lettrage' => 'oui'])); ?>" class="hover:underline"><?php echo e($g['compte']); ?></a> <span class="text-slate-500"><?php echo e(\App\Services\Compta::libelle($g['compte'])); ?></span></td>
                    <td><span class="badge-amber font-mono"><?php echo e($g['lettre']); ?></span></td><td><?php echo e($g['lettre_le'] ? dfr($g['lettre_le']) : ''); ?></td>
                    <td class="num"><?php echo e($g['lignes']); ?></td><td class="num"><?php echo e(n3($g['debit'])); ?></td><td class="num"><?php echo e(n3($g['credit'])); ?></td><td class="num text-rose-700"><?php echo e(n3(abs($g['ecart']))); ?></td>
                    <td class="text-xs text-rose-700"><?php echo e(implode(' · ', $g['motifs'])); ?></td>
                    <td class="text-right"><?php if($peutModifier): ?><form method="POST" action="<?php echo e(route('compta.lettrage.retirer')); ?>"><?php echo csrf_field(); ?><input type="hidden" name="compte" value="<?php echo e($g['compte']); ?>"><input type="hidden" name="lettre" value="<?php echo e($g['lettre']); ?>"><button class="btn-ghost btn-sm">Délettrer</button></form><?php endif; ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="9"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'check','title' => 'Aucun lettrage invalide']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'check','title' => 'Aucun lettrage invalide']); ?>Tous les lettrages du dossier sont soldés. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr> <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php else: ?>
    <?php $pgl = \App\Services\GrandLivre::parametres(['du' => $du, 'au' => $au, 'exact' => $exact, 'lettrage' => $filtreLettrage], $annee); ?>
    <form class="card mb-4 flex flex-wrap items-end gap-3 p-4"><input type="hidden" name="tab" value="gl"><input type="hidden" name="annee" value="<?php echo e($annee); ?>">
        <div class="w-56"><label class="label" for="gl-du">Du compte</label><input id="gl-du" name="du" value="<?php echo e($du); ?>" class="input font-mono" list="cpts2" placeholder="premier" autocomplete="off"></div>
        <div class="w-56"><label class="label" for="gl-au">Au compte</label><input id="gl-au" name="au" value="<?php echo e($au); ?>" class="input font-mono" list="cpts2" placeholder="dernier" autocomplete="off"></div>
        <datalist id="cpts2" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
        <div><label class="label" for="gl-lt">Lignes</label><select id="gl-lt" name="lettrage" class="input"><option value="tous">Toutes</option><option value="non" <?php if($filtreLettrage === 'non'): echo 'selected'; endif; ?>>Non lettrées</option><option value="oui" <?php if($filtreLettrage === 'oui'): echo 'selected'; endif; ?>>Lettrées</option></select></div>
        <button class="btn-primary">Afficher</button>
        <?php if($du !== '' || $au !== ''): ?><a href="<?php echo e($u('gl', $filtreLettrage !== 'tous' ? ['lettrage' => $filtreLettrage] : [])); ?>" class="btn-secondary">Tous les comptes</a><?php endif; ?>
        <div class="ml-auto flex flex-wrap gap-2">
            <a href="<?php echo e(route('compta.grand-livre-general', ['format' => 'imprimer'] + $pgl)); ?>" target="_blank" class="btn-secondary" title="Grand livre affiché, à imprimer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Imprimer</a>
            <a href="<?php echo e(route('compta.grand-livre-general', ['format' => 'pdf'] + $pgl)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> PDF</a>
            <a href="<?php echo e(route('compta.grand-livre-general', ['format' => 'xlsx'] + $pgl)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Excel</a>
            <a href="<?php echo e(route('compta.grand-livre-general', ['format' => 'docx'] + $pgl)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Word</a>
        </div>
        <p class="w-full text-xs text-slate-500"><b><?php echo e($plage); ?></b> · une borne comprend ses sous-comptes (401 → 401001) ; les deux bornes vides affichent tout le grand livre. Double-cliquez sur une ligne pour ouvrir l’écriture.
            <?php if($exact): ?> <a href="<?php echo e($u('gl', ['du' => $du, 'au' => $du])); ?>" class="underline">Voir aussi ses sous-comptes</a><?php elseif($du !== '' && $du === $au): ?> <a href="<?php echo e($u('gl', ['compte' => $du, 'exact' => 1])); ?>" class="underline">Compte <?php echo e($du); ?> seul, pour le lettrer</a><?php endif; ?></p>
    </form>
    <?php $lettrable = $exact && $peutModifier; $nbCol = $lettrable ? 6 : 5; ?>
        <form method="POST" action="<?php echo e(route('compta.lettrage')); ?>" x-data="{ sel: {}, get d() { return Object.values(this.sel).reduce((t, x) => t + x[0], 0) }, get c() { return Object.values(this.sel).reduce((t, x) => t + x[1], 0) }, get n() { return Object.keys(this.sel).length },
                basculer(id, d, c, on) { if (on) this.sel[id] = [d, c]; else delete this.sel[id] } }"><?php echo csrf_field(); ?>
            <?php if($lettrable): ?>
                <div class="mb-2 flex flex-wrap items-center gap-3 text-sm" x-show="n > 0" x-cloak>
                    <span><b x-text="n"></b> ligne(s) · débit <b class="font-mono" x-text="tnd(d)"></b> · crédit <b class="font-mono" x-text="tnd(c)"></b></span>
                    <span x-show="Math.abs(d - c) > 0.0005" class="badge-red">Écart <span x-text="tnd(Math.abs(d - c))"></span></span>
                    <button class="btn-primary btn-sm" :disabled="n < 2 || Math.abs(d - c) > 0.0005"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Lettrer la sélection</button>
                </div>
            <?php endif; ?>
            <div class="card overflow-x-auto"><table class="tbl"><thead><tr><?php if($lettrable): ?><th class="w-8"></th><?php endif; ?><th>Date</th><th>Jnl</th><th>Compte</th><th>Libellé</th><th>Lettre</th><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Solde</th></tr></thead><tbody>
                <?php $__empty_1 = true; $__currentLoopData = $mouvements->groupBy('compte'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cpteGl => $lignesGl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php $s = 0; ?>
                    <tr class="bg-slate-50 dark:bg-slate-800/50"><td colspan="<?php echo e($nbCol + 3); ?>" class="!py-1.5 font-semibold"><a href="<?php echo e($u('gl', ['compte' => $cpteGl, 'exact' => 1])); ?>" class="font-mono hover:underline" title="Ce compte seul (lettrage)"><?php echo e($cpteGl); ?></a> <span class="font-normal text-slate-500"><?php echo e(\App\Services\Compta::libelle((string) $cpteGl)); ?></span></td></tr>
                    <?php $__currentLoopData = $lignesGl; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $s += $m->debit - $m->credit; ?>
                    <?php if($m->an ?? false): ?>
                    <tr class="bg-amber-50/70 italic dark:bg-amber-900/10" title="Solde d’ouverture : reprise de la balance <?php echo e($annee - 1); ?> et écritures des exercices antérieurs">
                        <?php if($lettrable): ?><td></td><?php endif; ?>
                        <td><?php echo e(dfr($m->date)); ?></td><td><span class="badge-amber !py-0">AN</span></td><td class="font-mono text-xs"><?php echo e($m->compte); ?></td><td class="font-medium"><?php echo e($m->libelle); ?></td><td></td>
                        <td class="num"><?php echo e(n3($m->debit)); ?></td><td class="num"><?php echo e(n3($m->credit)); ?></td><td class="num"><?php echo e(tnd($s, false)); ?></td></tr>
                    <?php continue; ?>
                    <?php endif; ?>
                    <?php $fiche = route('compta.ecritures.show', [$m->ecriture_id, 'retour' => request()->fullUrl()]); ?>
                    <tr class="cursor-pointer hover:bg-brand-50/60 dark:hover:bg-slate-800/40" ondblclick="if (! event.target.closest('input, button, a')) window.location = <?php echo e(\Illuminate\Support\Js::from($fiche)); ?>" title="Double-clic : ouvrir l’écriture">
                        <?php if($lettrable): ?><td><?php if (! ($m->lettre)): ?><input type="checkbox" name="lignes[]" value="<?php echo e($m->id); ?>" class="rounded border-slate-300 text-brand-600" @change="basculer(<?php echo e($m->id); ?>, <?php echo e((float) $m->debit); ?>, <?php echo e((float) $m->credit); ?>, $event.target.checked)" aria-label="Lettrer cette ligne"><?php endif; ?></td><?php endif; ?>
                        <td><?php echo e(dfr($m->date)); ?></td><td><?php echo e($m->journal); ?></td><td class="font-mono text-xs"><?php echo e($m->compte); ?></td><td><a href="<?php echo e($fiche); ?>" class="hover:underline"><?php echo e($m->libelle); ?></a></td>
                        <td><?php if($m->lettre): ?><span class="font-mono <?php echo e($invalides->contains(fn ($g) => $g['compte'] === (string) $m->compte && $g['lettre'] === $m->lettre) ? 'badge-red' : 'badge-green'); ?>"><?php echo e($m->lettre); ?></span>
                            <?php if($exact && $peutModifier): ?><button type="submit" form="delettrer-<?php echo e($m->lettre); ?>" class="ml-1 text-xs text-slate-400 hover:text-rose-600" title="Délettrer « <?php echo e($m->lettre); ?> »">✕</button><?php endif; ?> <?php endif; ?></td>
                        <td class="num"><?php echo e(n3($m->debit)); ?></td><td class="num"><?php echo e(n3($m->credit)); ?></td><td class="num"><?php echo e(tnd($s, false)); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b-2 border-slate-200 font-medium dark:border-slate-700"><td colspan="<?php echo e($nbCol); ?>" class="text-right text-xs text-slate-500">Total <?php echo e($cpteGl); ?></td><td class="num"><?php echo e(tnd($lignesGl->sum('debit'), false)); ?></td><td class="num"><?php echo e(tnd($lignesGl->sum('credit'), false)); ?></td><td class="num"><?php echo e(tnd($s, false)); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="<?php echo e($nbCol + 3); ?>"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['title' => 'Aucun mouvement']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Aucun mouvement']); ?><?php echo e($plage); ?> : aucune écriture sur <?php echo e($annee); ?>. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr> <?php endif; ?>
            </tbody>
            <?php if($mouvements->count()): ?><?php $soldeGl = r3($mouvements->sum('debit') - $mouvements->sum('credit')); ?><tfoot><tr><td colspan="<?php echo e($nbCol); ?>">Total général · <?php echo e($mouvements->pluck('compte')->unique()->count()); ?> compte(s)</td><td class="num"><?php echo e(tnd($mouvements->sum('debit'), false)); ?></td><td class="num"><?php echo e(tnd($mouvements->sum('credit'), false)); ?></td><td class="num"><?php echo e(tnd($soldeGl, false)); ?></td></tr></tfoot><?php endif; ?>
            </table></div>
            <?php if($lettrable): ?><p class="mt-2 text-xs text-slate-500">Lettrage : cochez des lignes non lettrées dont les débits égalent les crédits (une facture et son règlement), puis « Lettrer la sélection ». ✕ retire une lettre.</p><?php endif; ?>
        </form>
        <?php if($mouvements->contains(fn ($m) => $m->an ?? false)): ?><p class="mt-1 text-xs text-slate-500">Les lignes <span class="badge-amber !py-0">AN</span> portent les à-nouveaux : solde d’ouverture au 01/01/<?php echo e($annee); ?> de chaque compte (reprise de la balance <?php echo e($annee - 1); ?> ou écritures des exercices antérieurs). Elles sont comprises dans les totaux et le solde.</p><?php endif; ?>
        <?php if($exact && $peutModifier): ?>
            <?php $__currentLoopData = $mouvements->pluck('lettre')->filter()->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <form id="delettrer-<?php echo e($l); ?>" method="POST" action="<?php echo e(route('compta.lettrage.retirer')); ?>" onsubmit="return confirm('Délettrer « <?php echo e($l); ?> » sur le compte <?php echo e($compte); ?> ?')"><?php echo csrf_field(); ?><input type="hidden" name="compte" value="<?php echo e($compte); ?>"><input type="hidden" name="lettre" value="<?php echo e($l); ?>"></form>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
<?php endif; ?>

<?php if($peutModifier): ?>
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'transfert','title' => 'Transfert de compte à compte']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'transfert','title' => 'Transfert de compte à compte']); ?>
        <form method="POST" action="<?php echo e(route('compta.transfert')); ?>" class="space-y-4" onsubmit="return confirm('Transférer les lignes du compte ' + this.source.value + ' vers le compte ' + this.destination.value + ' ?')"><?php echo csrf_field(); ?>
            <div class="grid gap-4 md:grid-cols-2">
                <div><label class="label" for="tr-s">Du compte</label><input id="tr-s" name="source" value="<?php echo e(old('source', $vueGl === 'general' && ($exact ?? false) ? $du : '')); ?>" class="input font-mono" list="cpts-tr" data-compte autocomplete="off" required><p data-compte-libelle class="mt-1 truncate text-xs text-slate-400"></p></div>
                <div><label class="label" for="tr-d">Vers le compte</label><input id="tr-d" name="destination" value="<?php echo e(old('destination')); ?>" class="input font-mono" list="cpts-tr" data-compte autocomplete="off" required><p data-compte-libelle class="mt-1 truncate text-xs text-slate-400"></p></div>
                <div><label class="label" for="tr-du">Du</label><input id="tr-du" type="date" name="du" value="<?php echo e(old('du', $annee.'-01-01')); ?>" class="input" required></div>
                <div><label class="label" for="tr-au">Au</label><input id="tr-au" type="date" name="au" value="<?php echo e(old('au', $annee.'-12-31')); ?>" class="input" required></div>
                <div class="md:col-span-2"><label class="label" for="tr-j">Journal</label><select id="tr-j" name="journal" class="input"><option value="">Tous les journaux</option><?php $__currentLoopData = \App\Models\Ecriture::journaux($client->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($k); ?> — <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            </div>
            <datalist id="cpts-tr" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            <p class="text-xs text-slate-500">Toutes les lignes du compte source sur la période (et le journal choisi) passent sur le compte de destination ; les écritures restent équilibrées. Les lignes transférées perdent leur lettre.</p>
            <div class="flex justify-end"><button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'copy','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'copy','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Transférer</button></div>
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
<?php endif; ?>
<?php /**PATH /var/www/resources/views/compta/_grand-livre.blade.php ENDPATH**/ ?>