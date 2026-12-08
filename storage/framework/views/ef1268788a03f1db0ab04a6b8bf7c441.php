
<?php [$lib, $ar, $nat] = $def; $num = fn ($v) => $v === null || $v === '' ? '' : number_format((float) $v, 3, '.', ''); ?>
<?php if($nat === 'x'): ?>
    <label class="flex items-center gap-2 text-sm"><input type="hidden" name="<?php echo e($nom); ?>" value="0"><input type="checkbox" name="<?php echo e($nom); ?>" value="1" <?php if(! empty($val)): echo 'checked'; endif; ?> class="rounded border-slate-300 text-brand-600" <?php if($lock): echo 'disabled'; endif; ?>> <?php echo e($lib); ?></label>
<?php elseif($nat === 'r'): ?>
    <div class="flex items-center gap-2" x-data="{ v: '<?php echo e($num($val)); ?>' }"><label class="flex-1 text-sm"><?php echo e($lib); ?></label>
        <input name="<?php echo e($nom); ?>" x-model="v" class="input !w-40 !py-1 text-right font-mono" inputmode="decimal" <?php if($lock): echo 'disabled'; endif; ?> title="Négatif pour une perte">
        <span class="w-16 text-xs" x-text="v === '' ? '' : (parseFloat(String(v).replace(',', '.')) < 0 ? 'perte' : 'bénéfice')"></span></div>
<?php elseif($nat === 'c'): ?>
    <div class="flex items-center gap-2"><span class="flex-1 text-sm"><?php echo e($lib); ?></span><span class="w-40 text-right font-mono text-sm"><?php echo e(tnd((float) $val, false)); ?></span><span class="w-16 text-xs text-slate-400">calculé</span></div>
<?php else: ?>
    <div class="flex items-center gap-2"><label class="flex-1 text-sm"><?php echo e($lib); ?></label>
        <input name="<?php echo e($nom); ?>" value="<?php echo e($nat === 'm' ? $num($val) : $val); ?>" <?php if($nat === 'd'): ?> type="date" <?php endif; ?> class="input <?php echo e($nat === 't' ? '!w-64' : '!w-40 text-right font-mono'); ?> !py-1" <?php if($nat === 'm'): ?> inputmode="decimal" <?php endif; ?> <?php if($lock): echo 'disabled'; endif; ?>>
        <span class="w-16"></span></div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/declarations/_annuelle_champ.blade.php ENDPATH**/ ?>