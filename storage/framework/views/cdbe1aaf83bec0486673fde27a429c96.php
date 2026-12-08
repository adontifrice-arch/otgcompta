
<?php
    $lien ??= true;
    $E = $EJ;
    $vide = fn ($t) => '<tbody><tr><td colspan="7" class="py-8 text-center text-sm text-slate-400">'.e($t).'</td></tr></tbody>';
?>

<?php if(in_array($vueJ, ['auxiliaire', 'lots'], true)): ?>
    
    <?php
        $groupes = $vueJ === 'lots'
            ? array_map(fn ($l) => ['titre' => 'Lot n° '.$l['numero'].' — '.$l['titre'], 'sous' => count($l['ecritures']).' écriture(s) · journal '.implode(', ', $l['journaux']).' · saisi le '.$l['saisi']?->format('d/m/Y à H:i'), 'ecritures' => $l['ecritures'], 'T' => $l['T']], $E['lots'])
            : array_map(fn ($j) => ['titre' => $j['code'].' — '.$j['libelle'], 'sous' => count($j['ecritures']).' écriture(s)', 'ecritures' => $j['ecritures'], 'T' => $j['T']], $E['journaux']);
    ?>
    <div class="card overflow-x-auto print-area">
        <table class="tbl min-w-[860px]">
            <thead><tr><th class="w-24">Date</th><th class="w-14">Jnl</th><th class="w-28">Compte</th><th>Libellé</th><th class="w-32 text-right">Débit</th><th class="w-32 text-right">Crédit</th></tr></thead>
            <?php $__empty_1 = true; $__currentLoopData = $groupes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tbody>
                    <tr class="bg-slate-100 dark:bg-slate-800/60"><td colspan="6"><span class="font-semibold"><?php echo e($g['titre']); ?></span> <span class="ml-2 text-xs text-slate-500"><?php echo e($g['sous']); ?></span></td></tr>
                    <?php $__currentLoopData = $g['ecritures']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $fiche = $lien ? route('compta.ecritures.show', [$e, 'retour' => request()->fullUrl()]) : null; ?>
                        <?php $__currentLoopData = $e->lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['border-t border-slate-200 dark:border-slate-700' => $i === 0, 'cursor-pointer hover:bg-brand-50/60 dark:hover:bg-slate-800/40' => $lien]); ?>" <?php if($lien): ?> ondblclick="window.location = <?php echo e(\Illuminate\Support\Js::from($fiche)); ?>" <?php endif; ?>>
                                <td><?php echo e($i === 0 ? dfr($e->date) : ''); ?></td><td><?php echo e($i === 0 ? $e->journal : ''); ?></td><td class="font-mono text-xs"><?php echo e($l->compte); ?></td>
                                <td class="<?php echo e($l->credit > 0 ? 'pl-8' : ''); ?>"><?php if($i === 0): ?><?php if($lien): ?><a href="<?php echo e($fiche); ?>" class="font-medium hover:underline"><?php echo e($e->libelle); ?></a><?php else: ?><span class="font-medium"><?php echo e($e->libelle); ?></span><?php endif; ?><span class="text-slate-400"> · </span><?php endif; ?><span class="text-slate-500"><?php echo e(\App\Services\Compta::libelle($l->compte)); ?></span></td>
                                <td class="num"><?php echo e(n3($l->debit)); ?></td><td class="num"><?php echo e(n3($l->credit)); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t-2 border-slate-300 font-semibold"><td colspan="4" class="text-right">Total <?php echo e($vueJ === 'lots' ? 'du lot' : 'du journal'); ?></td><td class="num"><?php echo e(tnd($g['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($g['T']['credit'], false)); ?></td></tr>
                </tbody>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <?php echo $vide('Aucune écriture sur la période'); ?> <?php endif; ?>
            <?php if($groupes): ?><tfoot class="border-t-2 border-slate-400"><tr><td colspan="4">Total général</td><td class="num"><?php echo e(tnd($E['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($E['T']['credit'], false)); ?></td></tr></tfoot><?php endif; ?>
        </table>
        <?php if($vueJ === 'lots'): ?><p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800">Un lot rassemble les écritures passées ensemble : un relevé bancaire importé, une paie, les dotations d’un exercice, la reprise de la balance, les factures validées un même jour, les saisies manuelles d’un même jour par une même personne.</p><?php endif; ?>
    </div>

<?php elseif($vueJ === 'centralise'): ?>
    <div class="card overflow-x-auto print-area">
        <table class="tbl min-w-[760px]">
            <thead><tr><th class="w-28">Compte</th><th>Libellé</th><th class="w-36 text-right">Débit</th><th class="w-36 text-right">Crédit</th></tr></thead>
            <?php $__empty_1 = true; $__currentLoopData = $E['journaux']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tbody>
                    <tr class="bg-slate-100 dark:bg-slate-800/60"><td colspan="4" class="font-semibold"><?php echo e($j['code']); ?> — <?php echo e($j['libelle']); ?></td></tr>
                    <?php $__currentLoopData = $j['mois']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="bg-slate-50 dark:bg-slate-800/30"><td colspan="4" class="text-sm font-medium"><?php echo e(ucfirst(mois_fr($m['mois']))); ?></td></tr>
                        <?php $__currentLoopData = $m['comptes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="font-mono text-xs"><?php echo e($c['compte']); ?></td><td><?php echo e($c['libelle']); ?></td><td class="num"><?php echo e(n3($c['debit'])); ?></td><td class="num"><?php echo e(n3($c['credit'])); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr class="font-medium"><td colspan="2" class="text-right">Total <?php echo e(mois_fr($m['mois'])); ?></td><td class="num"><?php echo e(tnd($m['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($m['T']['credit'], false)); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t-2 border-slate-300 font-semibold"><td colspan="2" class="text-right">Total <?php echo e($j['code']); ?> — <?php echo e($j['libelle']); ?></td><td class="num"><?php echo e(tnd($j['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($j['T']['credit'], false)); ?></td></tr>
                </tbody>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <?php echo $vide('Aucune écriture sur la période'); ?> <?php endif; ?>
            <?php if($E['journaux']): ?><tfoot class="border-t-2 border-slate-400"><tr><td colspan="2">Total général</td><td class="num"><?php echo e(tnd($E['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($E['T']['credit'], false)); ?></td></tr></tfoot><?php endif; ?>
        </table>
        <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800">Chaque journal est centralisé par mois : une ligne par compte, avec le total des débits et des crédits du mois.</p>
    </div>

<?php elseif($vueJ === 'global'): ?>
    <div class="card overflow-x-auto print-area">
        <table class="tbl min-w-[760px]">
            <thead><tr><th>Mois</th><th>Journal</th><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Cumul débit</th><th class="text-right">Cumul crédit</th></tr></thead>
            <?php $__empty_1 = true; $__currentLoopData = $E['mois']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tbody>
                    <?php $__currentLoopData = $m['journaux']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><td><?php echo e($loop->first ? ucfirst(mois_fr($m['mois'])) : ''); ?></td><td><span class="font-mono text-xs"><?php echo e($code); ?></span> <?php echo e($E['noms'][$code] ?? $code); ?></td><td class="num"><?php echo e(n3($t['debit'])); ?></td><td class="num"><?php echo e(n3($t['credit'])); ?></td><td></td><td></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b-2 border-slate-200 font-semibold dark:border-slate-700"><td></td><td class="text-right">Total <?php echo e(mois_fr($m['mois'])); ?></td><td class="num"><?php echo e(tnd($m['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($m['T']['credit'], false)); ?></td><td class="num"><?php echo e(tnd($m['cumul']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($m['cumul']['credit'], false)); ?></td></tr>
                </tbody>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <?php echo $vide('Aucune écriture sur la période'); ?> <?php endif; ?>
            <?php if($E['mois']): ?>
                <tbody class="border-t-2 border-slate-400">
                    <tr class="bg-slate-50 dark:bg-slate-800/30"><td colspan="6" class="font-semibold">Récapitulation par journal</td></tr>
                    <?php $__currentLoopData = $E['journaux']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td></td><td><span class="font-mono text-xs"><?php echo e($code); ?></span> <?php echo e($E['noms'][$code] ?? $code); ?></td><td class="num"><?php echo e(tnd($t['debit'], false)); ?></td><td class="num"><?php echo e(tnd($t['credit'], false)); ?></td><td></td><td></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot class="border-t-2 border-slate-400"><tr><td colspan="2">Total général</td><td class="num"><?php echo e(tnd($E['T']['debit'], false)); ?></td><td class="num"><?php echo e(tnd($E['T']['credit'], false)); ?></td><td colspan="2"><span class="<?php echo e(abs($E['T']['debit'] - $E['T']['credit']) < 0.001 ? 'badge-green' : 'badge-red'); ?>"><?php echo e(abs($E['T']['debit'] - $E['T']['credit']) < 0.001 ? 'Équilibré' : 'Déséquilibré'); ?></span></td></tr></tfoot>
            <?php endif; ?>
        </table>
        <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500 dark:border-slate-800">Le total général des journaux est égal au total des mouvements de la balance de la même période.</p>
    </div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/compta/_journaux-edition.blade.php ENDPATH**/ ?>