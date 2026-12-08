
<?php
    $M = \App\Services\DeclarationMensuelle::class;
    $f = $M::convertir($d->champs ?? []); $C = $M::calcul($f);
    $courantes = ['rs1', 'rs3', 'rs4a', 'rs4b', 'rs5', 'rs6', 'rs17a', 'rs17b', 'rs17d', 'rs18', 'tfp1', 'tfp2', 'tfp_d', 'fop', 'tva7', 'tva13', 'tva19', 'tvd_imm', 'tvd_eql', 'tvd_eqi', 'tvd_al', 'tvd_ai', 'tvd_r25', 'tva_prec', 'inf_exp', 'inf_vsusp', 'inf_caexo', 'tim4', 'tcl_loc'];
    $num = fn ($v) => $v ? number_format((float) $v, 3, '.', '') : '';
?>
<form method="POST" action="<?php echo e(route('declarations.save')); ?>" x-data="{ imp: <?php echo \Illuminate\Support\Js::from($M::impots($f))->toHtml() ?> }"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><input type="hidden" name="imp_saisie" value="1">
<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="card card-b space-y-3 text-sm">
            <div><label class="label">Code de la déclaration</label><select name="acte" class="input max-w-xs" <?php if($lock): echo 'disabled'; endif; ?>><?php $__currentLoopData = $M::ACTES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) ($f['acte'] ?? '0') === (string) $k): echo 'selected'; endif; ?>><?php echo e($k); ?> – <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><div class="label">Impôts et taxes concernés par cette déclaration</div>
                <div class="grid gap-x-4 gap-y-1.5 sm:grid-cols-2 xl:grid-cols-3">
                    <?php $__currentLoopData = $M::IMPOTS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$fr, $ar]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label class="flex items-center gap-2"><input type="checkbox" name="imp[]" value="<?php echo e($k); ?>" x-model="imp" class="rounded border-slate-300 text-brand-600" <?php if($lock): echo 'disabled'; endif; ?>> <?php echo e($fr); ?> <span class="text-xs text-slate-400" dir="rtl"><?php echo e($ar); ?></span></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <p class="mt-1 text-xs text-slate-500">Seules les sections cochées sont affichées ; leurs montants restent enregistrés si vous décochez une case.</p></div>
        </div>
        <?php $__currentLoopData = $M::LIGNES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => $L): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $x = $C['sections'][$s]; ?>
            <div class="card overflow-hidden" x-data="{ tout: false }" x-show="<?php echo e($s === 'tcl' ? "imp.some(k => k.startsWith('tcl'))" : "imp.includes('$s')"); ?>" <?php if(! in_array($s, collect($M::impots($f))->map(fn ($k) => $M::IMPOTS[$k][2])->all(), true)): ?> x-cloak <?php endif; ?>>
                <div class="card-h"><h2 class="card-t"><?php echo e($M::SECTIONS[$s]); ?></h2>
                    <div class="flex items-center gap-3 text-xs"><span class="font-mono"><?php echo e($s === 'tva' ? ($C['tvap'] >= 0 ? 'à payer '.tnd($C['tvap']) : 'crédit '.tnd(-$C['tvap'])) : tnd($x['du'])); ?></span>
                        <button type="button" class="text-brand-700 hover:underline" @click="tout = ! tout" x-text="tout ? 'Rubriques renseignées' : 'Toutes les rubriques'"></button></div></div>
                <table class="tbl text-xs"><thead><tr><th>Rubrique</th><th class="w-36 text-right">Base</th><th class="w-24 text-right">Taux</th><th class="w-36 text-right">Montant</th></tr></thead><tbody>
                <?php $__currentLoopData = $L; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $def): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php [$lib, $t0, $mode] = $def; $sens = $def[3] ?? 'I'; $v = $M::valeur($f, $k); $saisi = isset($f[$k]['m']);
                         $rempli = $v['b'] || $v['m'] || $saisi; ?>
                    <tr x-data="{ b: '<?php echo e($num($f[$k]['b'] ?? '')); ?>', t: '<?php echo e($f[$k]['t'] ?? $t0); ?>' }" <?php if (! ($rempli || in_array($k, $courantes, true))): ?> x-show="tout" x-cloak <?php endif; ?> class="<?php echo e(in_array($sens, ['II', 'C'], true) ? 'bg-slate-50/60 dark:bg-slate-800/30' : ''); ?>">
                        <td><?php echo e($lib); ?><?php if(in_array($sens, ['II', 'C'], true)): ?> <span class="badge-gray">déduction</span><?php endif; ?></td>
                        <td class="text-right"><?php if($mode !== 'm'): ?><input name="f[<?php echo e($k); ?>][b]" x-model="b" class="input !py-1 text-right font-mono" inputmode="decimal" <?php if($lock): echo 'disabled'; endif; ?> placeholder="<?php echo e($mode === 'q' ? 'quantité' : ''); ?>"><?php endif; ?></td>
                        <td class="text-right"><?php if(in_array($mode, ['bt', 'tm', 'q'], true)): ?><input name="f[<?php echo e($k); ?>][t]" x-model="t" class="input !py-1 text-right font-mono" inputmode="decimal" <?php if($lock): echo 'disabled'; endif; ?>><?php endif; ?></td>
                        <td class="text-right"><?php if($mode !== 'b'): ?><input name="f[<?php echo e($k); ?>][m]" value="<?php echo e($saisi ? $num($f[$k]['m']) : ''); ?>" class="input !py-1 text-right font-mono <?php echo e($saisi ? 'border-amber-300' : ''); ?>" inputmode="decimal" <?php if($lock): echo 'disabled'; endif; ?>
                            <?php if(in_array($mode, ['bt', 'tm', 'q'], true)): ?> :placeholder="((parseFloat(String(b).replace(',', '.')) || 0) * (parseFloat(String(t).replace(',', '.')) || 0) / <?php echo e($mode === 'q' ? 1 : 100); ?>).toFixed(3)" <?php endif; ?>
                            title="Laissez vide pour le calcul base × taux"><?php endif; ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <?php if($s === 'tva'): ?>
                        <tr><td>Taxe due (I) / déductions (II)</td><td></td><td></td><td class="num"><?php echo e(tnd($C['tva_I'], false)); ?> / <?php echo e(tnd($C['tva_II'], false)); ?></td></tr>
                        <tr><td><?php echo e($C['tvap'] >= 0 ? 'TVA à payer' : 'Crédit de TVA à reporter'); ?></td><td></td><td></td><td class="num"><?php echo e(tnd(abs($C['tvap']), false)); ?></td></tr>
                    <?php elseif($x['II']): ?>
                        <tr><td>Montant dû (I) − déductions (II)</td><td></td><td></td><td class="num"><?php echo e(tnd($x['I'], false)); ?> − <?php echo e(tnd($x['II'], false)); ?> = <?php echo e(tnd($x['du'], false)); ?></td></tr>
                    <?php endif; ?>
                    <tr><td>Pénalités de retard</td><td></td><td></td><td class="text-right"><input name="pen[<?php echo e($s); ?>]" value="<?php echo e($num($x['pen'])); ?>" class="input !py-1 text-right font-mono" inputmode="decimal" <?php if($lock): echo 'disabled'; endif; ?>></td></tr>
                </tfoot></table>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="space-y-4 self-start lg:sticky lg:top-4">
        <?php if (isset($component)) { $__componentOriginal3b387acd2c997737a257e1ec014549fd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3b387acd2c997737a257e1ec014549fd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'TVA '.e($C['tvap'] >= 0 ? 'à payer' : 'crédit à reporter').'','value' => tnd(abs($C['tvap'])),'icon' => 'scale','tone' => $C['tvap'] >= 0 ? 'amber' : 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'TVA '.e($C['tvap'] >= 0 ? 'à payer' : 'crédit à reporter').'','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd(abs($C['tvap']))),'icon' => 'scale','tone' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($C['tvap'] >= 0 ? 'amber' : 'green')]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat','data' => ['label' => 'Total à payer','value' => tnd($C['tot']),'icon' => 'wallet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total à payer','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(tnd($C['tot'])),'icon' => 'wallet']); ?>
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
        <a href="<?php echo e(route('declarations.arabe', $q)); ?>" class="btn-secondary w-full justify-center" title="Formulaire officiel DGI en arabe, rempli avec les montants de la déclaration"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        <div class="card overflow-hidden"><div class="card-h"><h2 class="card-t">Synthèse des impôts dus</h2></div>
            <table class="tbl text-xs"><thead><tr><th>Impôt</th><th class="text-right">Principal</th><th class="text-right">Pénalités</th><th class="text-right">Total</th></tr></thead><tbody>
                <?php $__currentLoopData = $C['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="<?php echo e($x['du'] + $x['pen'] ? '' : 'text-slate-400'); ?>"><td><?php echo e($M::SECTIONS[$s]); ?></td><td class="num"><?php echo e(tnd($x['du'], false)); ?></td><td class="num"><?php echo e(tnd($x['pen'], false)); ?></td><td class="num"><?php echo e(tnd($x['du'] + $x['pen'], false)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody><tfoot><tr><td>Total</td><td></td><td></td><td class="num"><?php echo e(tnd($C['tot'], false)); ?></td></tr></tfoot></table></div>
        <?php if (! ($lock)): ?><button class="btn-primary w-full justify-center">Enregistrer</button><?php endif; ?>
        <div class="card card-b text-xs text-slate-500">Le montant d’une rubrique laissé vide est calculé (base × taux) ; un montant saisi (cadre orange) est conservé tel quel.
            « Pré-remplir » reprend les factures de vente et d’achat validées, les retenues opérées, la paie clôturée et le crédit de TVA du mois précédent.
            <a href="<?php echo e(route('declarations.recap', ['annee' => substr($periode, 0, 4)])); ?>" class="text-brand-700 hover:underline">Récapitulatif fiscal de l’année</a>.</div>
    </div>
</div>
</form>
<?php /**PATH /var/www/resources/views/declarations/_mensuelle.blade.php ENDPATH**/ ?>