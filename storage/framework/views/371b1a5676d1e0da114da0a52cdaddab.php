<?php $DC = \App\Http\Controllers\DeclarationController::class; $fmt = $DC::format($type);
     $L = $d->annexes['l'] ?? []; $tot = $DC::totauxSuspension($d); $sach = $type === 'sach';
     $idk = ['1' => 'MF', '2' => 'CIN', '3' => 'CS', '4' => 'ND']; $edit = empty($print) && ! $d->verrouillee();
     $th = 'px-2 py-1'; $pct = fn ($v) => (float) $v ? (float) $v.' %' : ''; ?>
<table class="<?php echo e(empty($print) ? 'tbl' : 'w-full text-xs'); ?>">
    <thead><tr class="<?php echo e(empty($print) ? '' : 'bg-slate-100 text-left'); ?>">
        <th class="<?php echo e($th); ?>">N°</th>
        <?php if($sach): ?><th class="<?php echo e($th); ?>">Fournisseur</th><th class="<?php echo e($th); ?>">Bon de commande</th><th class="<?php echo e($th); ?>">Facture</th>
        <?php else: ?><th class="<?php echo e($th); ?>">Facture</th><th class="<?php echo e($th); ?>">Client</th><th class="<?php echo e($th); ?>">Autorisation</th><?php endif; ?>
        <th class="<?php echo e($th); ?> text-right">Prix HT</th>
        <?php if (! ($sach)): ?><th class="<?php echo e($th); ?> text-right">FODEC</th><th class="<?php echo e($th); ?> text-right">Droit de cons.</th><?php endif; ?>
        <th class="<?php echo e($th); ?> text-right">TVA suspendue</th>
        <th class="<?php echo e($th); ?>"><?php echo e(empty($print) ? 'Contrôle' : ($sach ? 'Autorisation' : '')); ?></th>
        <?php if($edit): ?><th></th><?php endif; ?>
    </tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $L; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $err = $fmt::controles($l, $d->champs ?? []); $auto = !empty($l['auto']) && empty($print) ? '<span class="badge-blue ml-1">auto</span>' : ''; ?>
        <tr class="<?php echo e(empty($print) ? '' : 'border-b'); ?> align-top">
            <td class="<?php echo e($th); ?> text-xs text-slate-500"><?php echo e($i + 1); ?></td>
            <?php if($sach): ?>
                <td class="<?php echo e($th); ?> font-medium"><?php echo e($l['nom']); ?> <?php echo $auto; ?><div class="font-mono text-xs font-normal text-slate-500"><?php echo e($l['id'] ?? ''); ?></div>
                    <?php if(!empty($l['objet'])): ?><div class="text-xs font-normal text-slate-500"><?php echo e(\Illuminate\Support\Str::limit($l['objet'], 80)); ?></div><?php endif; ?></td>
                <td class="<?php echo e($th); ?> text-xs"><?php echo e($l['att'] ?? ''); ?><?php echo e(!empty($l['att_date']) ? ' du '.dfr($l['att_date']) : ''); ?></td>
                <td class="<?php echo e($th); ?> text-xs"><?php echo e($l['fac']); ?> du <?php echo e(dfr($l['fac_date'])); ?></td>
            <?php else: ?>
                <td class="<?php echo e($th); ?> text-xs"><?php echo e($l['fac']); ?> du <?php echo e(dfr($l['fac_date'])); ?></td>
                <td class="<?php echo e($th); ?> font-medium"><?php echo e($l['nom']); ?> <?php echo $auto; ?><div class="font-mono text-xs font-normal text-slate-500"><?php echo e($idk[$l['idk'] ?? ''] ?? '?'); ?> <?php echo e($l['id'] ?? ''); ?></div>
                    <?php if(!empty($l['adr'])): ?><div class="text-xs font-normal text-slate-500"><?php echo e($l['adr']); ?></div><?php endif; ?></td>
                <td class="<?php echo e($th); ?> text-xs"><?php echo e($l['att'] ?? ''); ?><?php echo e(!empty($l['att_date']) ? ' du '.dfr($l['att_date']) : ''); ?></td>
            <?php endif; ?>
            <td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e(tnd($l['ht'], false)); ?></td>
            <?php if (! ($sach)): ?>
                <td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e((float) ($l['fodec'] ?? 0) ? tnd($l['fodec'], false) : ''); ?><div class="text-[11px] text-slate-400"><?php echo e($pct($l['fodec_taux'] ?? 0)); ?></div></td>
                <td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e((float) ($l['dc'] ?? 0) ? tnd($l['dc'], false) : ''); ?><div class="text-[11px] text-slate-400"><?php echo e($pct($l['dc_taux'] ?? 0)); ?></div></td>
            <?php endif; ?>
            <td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e(tnd($l['tva'], false)); ?><div class="text-[11px] text-slate-400"><?php echo e($pct($l['taux'] ?? 0)); ?></div></td>
            <td class="<?php echo e($th); ?> text-xs"><?php if(empty($print)): ?> <?php if($err): ?> <?php $__currentLoopData = $err; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="text-rose-600"><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php else: ?><span class="text-emerald-600">Conforme</span><?php endif; ?> <?php elseif($sach): ?> <?php echo e(($l['aut'] ?? '') ?: ($d->champs['aut'] ?? '')); ?> <?php endif; ?></td>
            <?php if($edit): ?><td><form method="POST" action="<?php echo e(route('declarations.suspension.destroy')); ?>"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo method_field('DELETE'); ?><input type="hidden" name="i" value="<?php echo e($i); ?>"><button class="btn-icon hover:!text-rose-600" title="Supprimer"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button></form></td><?php endif; ?>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="<?php echo e(($sach ? 7 : 9) + ($edit ? 1 : 0)); ?>"><?php if(empty($print)): ?><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'list','title' => 'Aucune ligne']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'list','title' => 'Aucune ligne']); ?>Ajoutez une ligne par facture <?php echo e($sach ? 'd’achat' : 'de vente'); ?> en suspension de TVA, ou utilisez « Pré-remplir ». <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?><?php else: ?> Néant. <?php endif; ?></td></tr>
    <?php endif; ?>
    </tbody>
    <tfoot><tr class="<?php echo e(empty($print) ? '' : 'font-semibold'); ?>"><td class="<?php echo e($th); ?>" colspan="4">Total (<?php echo e($tot['n']); ?> ligne<?php echo e($tot['n'] > 1 ? 's' : ''); ?>)</td>
        <td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e(tnd($tot['ht'], false)); ?></td>
        <?php if (! ($sach)): ?><td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e(tnd($tot['fodec'], false)); ?></td><td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e(tnd($tot['dc'], false)); ?></td><?php endif; ?>
        <td class="num <?php echo e($th); ?> text-right font-mono"><?php echo e(tnd($tot['tva'], false)); ?></td><td></td><?php if($edit): ?><td></td><?php endif; ?></tr></tfoot>
</table>
<?php /**PATH /var/www/resources/views/declarations/_suspension.blade.php ENDPATH**/ ?>