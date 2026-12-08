<?php $g = $F['g']; $P = $F['P']; $gp = $Fp['g']; $Pp = $Fp['P'];
     $row = fn($l, $v, $vp = null, $b = false) => '<tr class="'.($b ? 'font-semibold bg-slate-50 dark:bg-slate-800/40' : '').'"><td class="px-4 py-2">'.e($l).'</td><td class="px-4 py-2 text-right font-mono tabular-nums">'.tnd($v, false).'</td><td class="px-4 py-2 text-right font-mono tabular-nums text-slate-400">'.($vp === null ? '' : tnd($vp, false)).'</td></tr>';
     $head = '<thead><tr class="text-left text-[11px] uppercase tracking-wide text-slate-500"><th class="px-4 py-2"></th><th class="px-4 py-2 text-right">'.$annee.'</th><th class="px-4 py-2 text-right">'.($annee - 1).'</th></tr></thead>'; ?>
<?php if(in_array('bil', $show)): ?>
<div class="grid gap-6 lg:grid-cols-2">
    <div class="card overflow-hidden"><div class="card-h"><h2 class="card-t">Actif</h2></div><table class="w-full text-sm divide-y divide-slate-100 dark:divide-slate-800"><?php echo $head; ?>

        <?php echo $row('Immobilisations nettes', $g['imm'], $gp['imm']); ?><?php echo $row('Stocks', $g['stk'], $gp['stk']); ?><?php echo $row('Clients et comptes rattachés', $g['cli'], $gp['cli']); ?><?php echo $row('Autres actifs courants (dont TVA déductible)', $g['aac'], $gp['aac']); ?><?php echo $row('Liquidités et équivalents', $g['liq'], $gp['liq']); ?><?php echo $row('TOTAL ACTIF', $F['tA'], $Fp['tA'], true); ?></table></div>
    <div class="card overflow-hidden"><div class="card-h"><h2 class="card-t">Capitaux propres et passif</h2></div><table class="w-full text-sm divide-y divide-slate-100 dark:divide-slate-800"><?php echo $head; ?>

        <?php echo $row('Capital social', $g['cap'], $gp['cap']); ?><?php echo $row('Réserves et résultats reportés', $g['rep'], $gp['rep']); ?><?php echo $row('Résultat de l’exercice', $g['res'], $gp['res']); ?><?php echo $row('Total capitaux propres', $g['cp'], $gp['cp'], true); ?>

        <?php echo $row('Emprunts', $g['emp'], $gp['emp']); ?><?php echo $row('Fournisseurs et comptes rattachés', $g['fou'], $gp['fou']); ?><?php echo $row('Autres passifs courants (État, CNSS, personnel)', $g['apc'], $gp['apc']); ?><?php echo $row('Concours bancaires', $g['cob'], $gp['cob']); ?><?php echo $row('TOTAL CAPITAUX PROPRES ET PASSIF', $F['tP'], $Fp['tP'], true); ?></table></div>
</div>
<div class="mt-3 text-right"><span class="<?php echo e(abs($F['tA'] - $F['tP']) < .01 ? 'badge-green' : 'badge-red'); ?>"><?php echo e(abs($F['tA'] - $F['tP']) < .01 ? 'Bilan équilibré' : 'Écart actif / passif : '.tnd($F['tA'] - $F['tP'])); ?></span></div>
<?php endif; ?>
<?php if(in_array('res', $show)): ?>
<div class="card mt-6 overflow-hidden"><div class="card-h"><h2 class="card-t">État de résultat</h2></div><table class="w-full text-sm divide-y divide-slate-100 dark:divide-slate-800"><?php echo $head; ?>

    <?php echo $row('Chiffre d’affaires', $P['ca'], $Pp['ca']); ?><?php echo $row('Autres produits d’exploitation', $P['ap'], $Pp['ap']); ?><?php echo $row('Total des produits d’exploitation', $P['prod'], $Pp['prod'], true); ?>

    <?php echo $row('Achats consommés', -$P['ach'], -$Pp['ach']); ?><?php echo $row('Services extérieurs et autres charges', -$P['srv'], -$Pp['srv']); ?><?php echo $row('Charges de personnel', -$P['per'], -$Pp['per']); ?><?php echo $row('Impôts et taxes', -$P['imp'], -$Pp['imp']); ?><?php echo $row('Dotations aux amortissements', -$P['dot'], -$Pp['dot']); ?>

    <?php echo $row('Résultat d’exploitation', $P['rex'], $Pp['rex'], true); ?><?php echo $row('Produits financiers', $P['pfi'], $Pp['pfi']); ?><?php echo $row('Charges financières', -$P['fin'], -$Pp['fin']); ?><?php if($P['ext'] || $Pp['ext']): ?><?php echo $row('Gains et pertes extraordinaires', $P['ext'], $Pp['ext']); ?><?php endif; ?><?php echo $row('Résultat avant impôt', $P['rav'], $Pp['rav'], true); ?><?php echo $row('Impôt sur les bénéfices', -$P['is'], -$Pp['is']); ?><?php echo $row('RÉSULTAT NET DE L’EXERCICE', $P['res'], $Pp['res'], true); ?></table></div>
<?php endif; ?>
<?php if(in_array('fis', $show) && $saved): ?>
<div class="card mt-6 overflow-hidden"><div class="card-h"><h2 class="card-t">Résultat fiscal et impôt</h2></div><table class="w-full text-sm divide-y divide-slate-100">
    <?php $__currentLoopData = [['Résultat comptable après impôt', $fisc['res']], ['Réintégrations (dont impôt sur les bénéfices comptabilisé)', r3($fisc['impots'] + $fisc['rei'])], ['Déductions', -$fisc['ded']], ['Résultat fiscal avant déduction des provisions', $fisc['rf'], 1], ['Résultat imposable', $fisc['imposable'], 1], ['Impôt théorique', $fisc['th']], ['Minimum d’impôt', $fisc['min']], ['Impôt dû', $fisc['du'], 1], ['Acomptes provisionnels', -$fisc['acp']], ['Retenues à la source subies', -$fisc['rs']], ['Solde à payer (négatif : crédit d’impôt)', $fisc['sol'], 1]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $row($x[0], $x[1], null, !empty($x[2])); ?>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></table></div>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/liasse/_etats.blade.php ENDPATH**/ ?>