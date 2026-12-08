
<?php
    $A = \App\Services\DeclarationAnnuelle::class;
    $mod = $A::modele($client); $f = $A::champs($d->champs ?? [], $client, (int) $periode);
    [$DEF, $TAB] = $A::definitions($mod); $C = $mod === 'is' ? $A::calculIs($f) : $A::calculIr($f);
    $val = function ($k, $nat) use ($f, $C) {
        $v = $k === 'ded_acp' ? ($C['acomptes'] ?? 0) : ($f[$k] ?? null);
        return match ($nat) { 'x' => ! empty($v) ? 'oui' : '', 'm', 'c' => (float) $v ? tnd((float) $v, false) : '', 'r' => $v === null || $v === '' ? '' : tnd(abs((float) $v), false).((float) $v < 0 ? ' (perte)' : ' (bénéfice)'),
            'd' => $v ? dfr($v) : '', default => (string) $v };
    };
?>
<div class="mb-4 text-sm"><?php echo e($mod === 'is' ? 'Déclaration de l’impôt sur les sociétés' : 'Déclaration de l’impôt sur le revenu des personnes physiques'); ?> · code <?php echo e($f['acte'] ?? '0'); ?> – <?php echo e($A::ACTES[$f['acte'] ?? '0'] ?? ''); ?>

    · exercice du <?php echo e(! empty($f['ouv']) ? dfr($f['ouv']) : ''); ?> au <?php echo e(! empty($f['clo']) ? dfr($f['clo']) : ''); ?></div>
<?php $__currentLoopData = $DEF; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s => [$titre, , $L]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $R = collect($L)->map(fn ($def, $k) => ['lib' => $def[0], 'v' => $val($k, $def[2])])->filter(fn ($x) => $x['v'] !== ''); ?>
    <?php if($R->count()): ?>
        <h3 class="mb-1 mt-5 font-semibold"><?php echo e($titre); ?></h3>
        <table class="w-full text-xs"><tbody><?php $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-b"><td class="px-2 py-1"><?php echo e($x['lib']); ?></td><td class="px-2 py-1 text-right font-mono"><?php echo e($x['v']); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table>
    <?php endif; ?>
    <?php $__currentLoopData = $TAB; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t => [$tt, , $cols]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(($A::PLACE[$mod][$t] ?? null) === $s && ! empty($f[$t])): ?>
        <div class="mb-1 mt-3 text-xs font-semibold"><?php echo e($tt); ?></div>
        <table class="w-full text-xs"><thead><tr class="bg-slate-100 text-left"><?php $__currentLoopData = $cols; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$cl]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="px-2 py-1"><?php echo e($cl); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead><tbody>
            <?php $__currentLoopData = $f[$t]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-b"><?php $__currentLoopData = $cols; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => [, , $cn]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="px-2 py-1 <?php echo e(in_array($cn, ['m', 'r'], true) ? 'text-right font-mono' : ''); ?>"><?php echo e(in_array($cn, ['m', 'r'], true) ? ((float) ($l[$c] ?? 0) ? tnd((float) $l[$c], false) : '') : ($cn === 'd' && ! empty($l[$c]) ? dfr($l[$c]) : ($l[$c] ?? ''))); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody></table>
    <?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<h3 class="mb-1 mt-6 font-semibold">Synthèse</h3>
<table class="w-full text-sm"><thead><tr class="bg-slate-100 text-left text-xs uppercase"><th class="px-3 py-2">Impôt ou taxe</th><th class="px-3 py-2 text-right">Dû (ou excédent)</th><th class="px-3 py-2 text-right">Pénalités</th><th class="px-3 py-2 text-right">Total</th></tr></thead><tbody>
    <?php $__currentLoopData = $C['synthese']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-b"><td class="px-3 py-1.5"><?php echo e($A::LIB_SYNTHESE[$k]); ?></td><td class="px-3 py-1.5 text-right font-mono"><?php echo e(tnd($x['III'], false)); ?></td><td class="px-3 py-1.5 text-right font-mono"><?php echo e(tnd($x['pen'], false)); ?></td><td class="px-3 py-1.5 text-right font-mono"><?php echo e(tnd($x['tot'], false)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody><tfoot><tr class="font-semibold"><td class="px-3 py-2">Total à payer</td><td></td><td></td><td class="px-3 py-2 text-right font-mono"><?php echo e(tnd($C['tot'], false)); ?></td></tr></tfoot></table>
<?php /**PATH /var/www/resources/views/declarations/_annuelle_print.blade.php ENDPATH**/ ?>