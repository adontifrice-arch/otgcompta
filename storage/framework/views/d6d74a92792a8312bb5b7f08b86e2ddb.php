<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="utf-8">
<title>Grand livre <?php echo e($annee); ?> — <?php echo e($client->nom); ?></title>
<style>
    @page { size: A4 portrait; margin: 12mm 10mm 14mm; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 8.5px; color: #111; margin: 0; }
    h1 { text-align: center; font-size: 15px; margin: 0 0 4px; letter-spacing: .5px; }
    .sous { text-align: center; font-size: 10px; margin: 0 0 2px; }
    .plage { text-align: center; font-size: 9px; font-style: italic; color: #444; margin: 0 0 10px; }
    table { width: 100%; border-collapse: collapse; table-layout: fixed; }
    table.compte { margin-bottom: 8px; page-break-inside: avoid; }
    table.suite { margin-top: -8px; }
    table.suite tr.cpt td { font-weight: normal; font-style: italic; color: #64748b; }
    td { word-wrap: break-word; }
    thead { display: table-header-group; }
    th { background: #e2e8f0; border-bottom: 1px solid #94a3b8; padding: 3px 4px; text-align: left; }
    td { padding: 2px 4px; border-bottom: .5px solid #e2e8f0; vertical-align: top; }
    .n { text-align: right; white-space: nowrap; }
    tr.cpt td { background: #f1f5f9; font-weight: bold; border-top: 1px solid #94a3b8; padding-top: 4px; }
    tr.an td { font-style: italic; color: #92400e; }
    tr.tot td { font-weight: bold; border-top: 1px solid #94a3b8; }
    tr.gen td { font-weight: bold; background: #e2e8f0; border-top: 2px double #475569; font-size: 9.5px; }
    .barre { position: sticky; top: 0; display: flex; gap: 8px; align-items: center; padding: 10px 16px; background: #0f172a; color: #fff; font-family: Arial, sans-serif; font-size: 13px; }
    .barre a, .barre button { color: #fff; background: #2563eb; border: 0; border-radius: 6px; padding: 6px 12px; text-decoration: none; cursor: pointer; font-size: 13px; }
    .barre a.sec { background: #334155; }
    .feuille { padding: 16px 20px; }
    @media print { .barre { display: none; } .feuille { padding: 0; } }
</style>
</head>
<body>
<?php $n = fn ($v) => (float) $v ? number_format((float) $v, 3, ',', ' ') : ''; $s3 = fn ($v) => number_format((float) $v, 3, ',', ' '); ?>
<?php if(empty($pdf)): ?>
    <div class="barre">
        <a class="sec" href="<?php echo e($retour); ?>">← Retour</a>
        <span style="flex:1">Grand livre <?php echo e($annee); ?> — <?php echo e($plage); ?></span>
        <button onclick="window.print()">Imprimer / PDF</button>
        <?php $__currentLoopData = ['pdf' => 'PDF', 'xlsx' => 'Excel', 'docx' => 'Word']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('compta.grand-livre-general', ['format' => $f] + $params)); ?>"><?php echo e($l); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<div class="feuille">
    <h1>GRAND LIVRE GÉNÉRAL <?php echo e($annee); ?></h1>
    <p class="sous"><b><?php echo e($client->nom); ?></b><?php echo e($client->matricule_fiscal ? ' · MF '.$client->matricule_fiscal : ''); ?></p>
    <p class="plage">Du 01/01/<?php echo e($annee); ?> au 31/12/<?php echo e($annee); ?> — <?php echo e($plage); ?></p>
    <?php $tete = '<tr><th style="width:9%">Date</th><th style="width:5%">Jnl</th><th>Libellé</th><th style="width:5%">Lettre</th><th class="n" style="width:12%">Débit</th><th class="n" style="width:12%">Crédit</th><th class="n" style="width:13%">Solde</th></tr>'; ?>
    
    <?php $__empty_1 = true; $__currentLoopData = $G['comptes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $__currentLoopData = array_chunk($x['lignes'], 40) ?: [[]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $bloc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <table class="compte<?php echo e($i ? ' suite' : ''); ?>">
            <thead><tr class="cpt"><td colspan="7"><?php echo e($x['compte']); ?> &nbsp; <?php echo e($x['libelle']); ?><?php echo e($i ? ' (suite)' : ''); ?></td></tr><?php if(! $i): ?><?php echo $tete; ?><?php endif; ?></thead>
            <tbody>
            <?php $__currentLoopData = $bloc; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="<?php echo \Illuminate\Support\Arr::toCssClasses(['an' => $l['an']]); ?>"><td><?php echo e(dfr($l['date'])); ?></td><td><?php echo e($l['journal']); ?></td><td><?php echo e($l['libelle']); ?></td><td><?php echo e($l['lettre']); ?></td>
                    <td class="n"><?php echo e($n($l['debit'])); ?></td><td class="n"><?php echo e($n($l['credit'])); ?></td><td class="n"><?php echo e($s3($l['solde'])); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($loop->last): ?><tr class="tot"><td colspan="4" class="n">Total <?php echo e($x['compte']); ?></td><td class="n"><?php echo e($s3($x['debit'])); ?></td><td class="n"><?php echo e($s3($x['credit'])); ?></td><td class="n"><?php echo e($s3($x['solde'])); ?></td></tr><?php endif; ?>
            </tbody>
        </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="text-align:center;padding:20px;color:#64748b">Aucun mouvement sur <?php echo e($annee); ?>.</p>
    <?php endif; ?>
    <?php if($G['comptes']): ?>
        <table class="compte"><tr class="gen"><td class="n">TOTAL GÉNÉRAL (<?php echo e(count($G['comptes'])); ?> compte<?php echo e(count($G['comptes']) > 1 ? 's' : ''); ?>)</td><td class="n" style="width:12%"><?php echo e($s3($G['T']['debit'])); ?></td><td class="n" style="width:12%"><?php echo e($s3($G['T']['credit'])); ?></td><td class="n" style="width:13%"><?php echo e($s3($G['T']['solde'])); ?></td></tr></table>
    <?php endif; ?>
</div>
</body>
</html>
<?php /**PATH /var/www/resources/views/compta/grand-livre-general-doc.blade.php ENDPATH**/ ?>