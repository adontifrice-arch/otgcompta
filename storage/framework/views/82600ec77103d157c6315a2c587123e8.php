
<?php $pe = array_filter(['annee' => $annee, 'date' => $dateEch, 'section' => $section, 'compte' => $compte, 'detail' => $detail ? 1 : null]); ?>
<form class="card mb-4 flex flex-wrap items-end gap-3 p-4"><input type="hidden" name="tab" value="gl"><input type="hidden" name="vue" value="echeancier"><input type="hidden" name="annee" value="<?php echo e($annee); ?>">
    <div><label class="label" for="ec-d">Arrêté au</label><input id="ec-d" type="date" name="date" value="<?php echo e($dateEch); ?>" class="input"></div>
    <div><label class="label" for="ec-s">Tiers</label><select id="ec-s" name="section" class="input">
        <option value="">Tous (40, 41, 42)</option><?php $__currentLoopData = \App\Services\Balances::AUXILIAIRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $section === (string) $k): echo 'selected'; endif; ?>><?php echo e($k); ?> — <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="w-56"><label class="label" for="ec-c">Compte (ou début)</label><input id="ec-c" name="compte" value="<?php echo e($compte); ?>" class="input font-mono" list="cpts-ec" autocomplete="off">
        <datalist id="cpts-ec" data-plan><?php $__currentLoopData = $plan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(preg_match('/^4[012]/', (string) $n)): ?><option value="<?php echo e($n); ?>"><?php echo e($l); ?></option><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist></div>
    <label class="flex items-center gap-2 pb-2 text-sm"><input type="checkbox" name="detail" value="1" <?php if($detail): echo 'checked'; endif; ?> class="rounded border-slate-300 text-brand-600"> Détail des pièces</label>
    <button class="btn-primary">Afficher</button>
    <div class="ml-auto flex gap-2">
        <a href="<?php echo e(route('compta.echeancier.csv', $pe)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        <a href="<?php echo e(route('compta.echeancier.print', $pe)); ?>" target="_blank" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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

<details class="card mb-4">
    <summary class="cursor-pointer px-4 py-3 text-sm font-medium">Délais de paiement du dossier :
        <?php $__currentLoopData = \App\Services\Balances::AUXILIAIRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo e(mb_strtolower(explode(' ', $l)[0])); ?> <?php echo e($ECH['delais'][$k]); ?> j<?php echo e($loop->last ? '' : ' · '); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></summary>
    <form method="POST" action="<?php echo e(route('compta.echeancier.delais')); ?>" class="flex flex-wrap items-end gap-3 border-t border-slate-100 p-4 dark:border-slate-800"><?php echo csrf_field(); ?>
        <?php $__currentLoopData = \App\Services\Balances::AUXILIAIRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><label class="label" for="ec-dl-<?php echo e($k); ?>"><?php echo e($k); ?> — <?php echo e($l); ?></label><div class="flex items-center gap-2"><input id="ec-dl-<?php echo e($k); ?>" type="number" min="0" max="365" name="delais[<?php echo e($k); ?>]" value="<?php echo e($ECH['delais'][$k]); ?>" class="input w-24 text-right"><span class="text-sm text-slate-500">jours</span></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if(\App\Services\Ecritures::autorise(auth()->user())): ?><button class="btn-secondary">Enregistrer</button><?php endif; ?>
        <p class="w-full text-xs text-slate-500">Échéance d’une pièce = sa date + le délai de paiement. Les factures ne portant pas de date d’échéance, ce délai s’applique à toutes les pièces du tiers.</p>
    </form>
</details>

<?php echo $__env->make('compta._echeancier', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH /var/www/resources/views/compta/_echeancier-ecran.blade.php ENDPATH**/ ?>