<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bulletin de paie — <?php echo e($x['nom']); ?> — <?php echo e($x['_mois']); ?></title>
    
    <style>
        @page { margin: 12mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #111; }
        .entete { width: 100%; border-bottom: 2px solid #1e3a8a; padding-bottom: 6pt; margin-bottom: 8pt; }
        .entete td { vertical-align: top; }
        h1 { font-size: 13pt; margin: 0; }
        .petit { font-size: 8pt; color: #444; }
        .bloc { width: 100%; background: #f1f5f9; margin-bottom: 8pt; }
        .bloc td { padding: 5pt 7pt; vertical-align: top; width: 50%; }
        .etiquette { font-size: 7pt; text-transform: uppercase; color: #64748b; font-weight: bold; }
        table.lignes { width: 100%; border-collapse: collapse; }
        table.lignes th { background: #e2e8f0; text-align: left; padding: 4pt 6pt; font-size: 8pt; text-transform: uppercase; }
        table.lignes td { padding: 3.5pt 6pt; border-bottom: 1px solid #ddd; }
        .num { text-align: right; white-space: nowrap; }
        tr.total td { font-weight: bold; background: #f8fafc; }
        tr.info td { font-size: 8pt; font-style: italic; color: #64748b; }
        .pied { margin-top: 8pt; font-size: 8pt; color: #555; }
    </style>
</head>
<body>
    <table class="entete"><tr>
        <td><b><?php echo e($client->nom); ?></b><br><span class="petit"><?php echo e($client->adresse); ?><br>MF <?php echo e($client->matricule_fiscal); ?> · CNSS <?php echo e($client->matricule_cnss); ?></span></td>
        <td style="text-align: right"><h1>BULLETIN DE PAIE</h1><span style="text-transform: capitalize"><?php echo e(($x['_periode'] ?? mois_fr($x['_mois']))); ?></span></td>
    </tr></table>
    <table class="bloc"><tr>
        <td><div class="etiquette">Salarié</div><b><?php echo e($x['nom']); ?></b><br><?php echo e($x['poste']); ?></td>
        <td><div class="etiquette">Identification</div>Matricule <?php echo e($x['matricule'] ?? '—'); ?><br>CIN <?php echo e($x['cin'] ?? '—'); ?> · CNSS <?php echo e($x['cnss'] ?? '—'); ?></td>
    </tr></table>
    <table class="lignes">
        <thead><tr><th>Rubrique</th><th class="num">Montant (TND)</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="<?php echo e(($row[2] ?? 0) === 1 ? 'total' : (($row[2] ?? 0) === 2 ? 'info' : '')); ?>"><td><?php echo e($row[0]); ?></td><td class="num"><?php echo e(tnd($row[1], false)); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <div class="pied">Charges patronales : CNSS <?php echo e(tnd($x['cnssP'])); ?> · TFP <?php echo e(tnd($x['tfp'])); ?> · FOPROLOS <?php echo e(tnd($x['fop'])); ?><?php if(! empty($x['etat'])): ?> · quote-part de l’État (contrat Dignité) − <?php echo e(tnd($x['etat'])); ?><?php endif; ?> — coût total employeur <?php echo e(tnd($x['cout'])); ?></div>
</body>
</html>
<?php /**PATH /var/www/resources/views/paie/bulletin_pdf.blade.php ENDPATH**/ ?>