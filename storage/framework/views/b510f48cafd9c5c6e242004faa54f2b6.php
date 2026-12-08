
<?php
    $P = \App\Services\DeclarationAcompte::class;
    $f = $d->champs ?? []; $C = $P::calcul($f); $print = ! empty($print); $ro = $print || $lock;
    $num = fn ($v) => $v === null || $v === '' ? '' : number_format((float) $v, 3, '.', '');
    $groupes = [['Calcul de l’acompte', ['base', 'pv', 'mv', 'base_th', 'impot_th', 'I']], ['Retenues, acomptes, excédents et avances déductibles (II)', $P::DEDUCTIONS], ['Pénalités', ['penalites']]];
?>
<form method="POST" action="<?php echo e(route('declarations.save')); ?>"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="grid gap-6 <?php echo e($print ? '' : 'lg:grid-cols-3'); ?>">
    <div class="space-y-6 lg:col-span-2">
        <div class="card card-b grid gap-3 text-sm md:grid-cols-3">
            <div><label class="label">Code de la déclaration</label><?php if($ro): ?><div><?php echo e($f['acte'] ?? '0'); ?> – <?php echo e($P::ACTES[$f['acte'] ?? '0']); ?></div><?php else: ?><select name="acte" class="input"><?php $__currentLoopData = $P::ACTES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) ($f['acte'] ?? '0') === (string) $k): echo 'selected'; endif; ?>><?php echo e($k); ?> – <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php endif; ?></div>
            <div><label class="label">N° du registre de commerce</label><?php if($ro): ?><div><?php echo e($f['rc'] ?? '—'); ?></div><?php else: ?><input name="rc" value="<?php echo e($f['rc'] ?? ''); ?>" class="input"><?php endif; ?></div>
            <div><label class="label">Activité</label><?php if($ro): ?><div><?php echo e($f['activite'] ?? $client->paie_activite); ?></div><?php else: ?><input name="activite" value="<?php echo e($f['activite'] ?? $client->paie_activite); ?>" class="input"><?php endif; ?></div>
        </div>
        <?php $__currentLoopData = $groupes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$titre, $codes]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card overflow-hidden"><div class="card-h"><h2 class="card-t"><?php echo e($titre); ?></h2></div>
                <table class="tbl text-sm"><tbody>
                <?php $__currentLoopData = $codes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php [$lib, , $nat] = $P::LIGNES[$k]; ?>
                    <tr class="<?php echo e($nat === 'c' ? 'bg-brand-50/40 font-semibold dark:bg-brand-500/5' : ''); ?>"><td><?php echo e($lib); ?></td>
                        <td class="w-52 text-right"><?php if($nat === 'c' || $ro): ?><span class="font-mono"><?php echo e(tnd($nat === 'c' || $k === 'impot_th' ? $C[$k] : (float) ($f[$k] ?? 0), false)); ?></span><?php if($nat === 'r' && ($f[$k] ?? 0) < 0): ?> <span class="text-xs text-slate-500">perte</span><?php endif; ?>
                            <?php else: ?><input name="f[<?php echo e($k); ?>]" value="<?php echo e($num($f[$k] ?? null)); ?>" class="input !py-1 text-right font-mono" inputmode="decimal" <?php if($nat === 'r'): ?> title="Négatif pour une perte" <?php endif; ?> <?php if($k === 'impot_th'): ?> placeholder="<?php echo e($num($C['impot_calc'])); ?>" title="Laissez vide pour le calcul automatique" <?php endif; ?>>
                                <?php if($k === 'impot_th' && ! empty($f['regime'])): ?><div class="mt-0.5 text-[11px] text-slate-500">calcul : <?php echo e($f['regime'] === 'is' ? ($f['taux'] ?? 15).' %' : 'barème de l’IR'); ?>, minimum <?php echo e(tnd((float) ($f['min'] ?? 0), false)); ?></div><?php endif; ?>
                            <?php endif; ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($titre !== 'Pénalités' && $codes === $P::DEDUCTIONS): ?><tr class="font-semibold"><td>Total des déductions (II)</td><td class="num"><?php echo e(tnd($C['II'], false)); ?></td></tr><?php endif; ?>
                </tbody></table></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="space-y-4 self-start <?php echo e($print ? '' : 'lg:sticky lg:top-4'); ?>">
        <div class="card card-b space-y-1 text-sm">
            <div class="flex justify-between"><span>Acompte (I) : 30 % de l’impôt théorique</span><span class="font-mono"><?php echo e(tnd($C['I'], false)); ?></span></div>
            <div class="flex justify-between"><span>Déductions (II)</span><span class="font-mono">− <?php echo e(tnd($C['II'], false)); ?></span></div>
            <div class="flex justify-between border-t pt-1 font-semibold"><span>Reste (III = I − II) : <?php echo e($C['III'] >= 0 ? 'dû' : 'excédent'); ?></span><span class="font-mono"><?php echo e(tnd(abs($C['III']), false)); ?></span></div>
            <div class="flex justify-between"><span>Pénalités</span><span class="font-mono"><?php echo e(tnd($C['penalites'], false)); ?></span></div>
            <div class="flex justify-between border-t pt-1 text-base font-bold"><span>Total à payer</span><span class="font-mono"><?php echo e(tnd($C['tot'], false)); ?></span></div>
            <?php if($C['excedent']): ?><p class="pt-1 text-xs text-emerald-700">L’excédent de <?php echo e(tnd($C['excedent'])); ?> est reporté sur l’acompte suivant.</p><?php endif; ?>
        </div>
        <?php if (! ($ro)): ?><button class="btn-primary w-full justify-center">Enregistrer</button>
            <a href="<?php echo e(route('declarations.arabe', $q)); ?>" class="btn-secondary w-full justify-center"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Formulaire officiel (arabe)</a>
            <div class="card card-b text-xs text-slate-500">L’impôt théorique est celui de l’année précédente, recalculé sans les plus-values et en réintégrant les moins-values de cession ; il ne peut être inférieur au minimum d’impôt.
                « Pré-remplir » reprend la déclaration annuelle de l’année précédente et, pour les 2e et 3e acomptes, l’excédent de l’acompte précédent.</div><?php endif; ?>
    </div>
</div>
</form>
<?php /**PATH /var/www/resources/views/declarations/_acompte.blade.php ENDPATH**/ ?>