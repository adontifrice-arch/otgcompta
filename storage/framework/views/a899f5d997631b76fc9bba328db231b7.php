<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Tableau des associés — <?php echo e($client->nom); ?></title>
<style>
    @page { margin: 14mm 12mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #111; }
    h1 { text-align: center; font-size: 17px; margin: 0 0 14px; letter-spacing: .5px; }
    .ligne { font-size: 13px; font-weight: bold; margin: 0 0 8px; }
    .ligne2 { font-size: 11px; font-weight: bold; margin: 0 0 14px; }
    .ligne2 span { display: inline-block; min-width: 300px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #000; padding: 4px 5px; }
    th { font-weight: bold; text-align: center; vertical-align: middle; height: 34px; }
    td.n { text-align: right; white-space: nowrap; }
    tr.total td { font-weight: bold; }
    .pied { margin-top: 10px; font-size: 8px; color: #555; }
    <?php if(! empty($apercu)): ?>
    body { background: #f1f5f9; margin: 0; padding: 0 0 30px; font-size: 12px; }
    .barre { position: sticky; top: 0; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 10px 16px; background: #0f172a; color: #fff; font-family: system-ui, sans-serif; font-size: 13px; }
    .barre b { margin-right: auto; }
    .barre a, .barre button { border: 0; border-radius: 6px; padding: 6px 12px; background: #fff; color: #0f172a; font: inherit; text-decoration: none; cursor: pointer; }
    .barre .p { background: #2563eb; color: #fff; }
    .feuille { box-sizing: border-box; width: 297mm; max-width: calc(100% - 32px); min-height: 210mm; margin: 20px auto; padding: 14mm 12mm; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.15); overflow-x: auto; }
    .vide { padding: 20px; border: 1px dashed #94a3b8; color: #475569; text-align: center; }
    @media print { @page { size: A4 landscape; margin: 14mm 12mm; } body { background: #fff; padding: 0; font-size: 9.5px; } .barre { display: none; } .feuille { width: auto; max-width: none; min-height: 0; margin: 0; padding: 0; box-shadow: none; } }
    <?php endif; ?>
</style>
</head>
<body>
<?php if(! empty($apercu)): ?>
    <div class="barre"><b>Aperçu · Liste des associés · <?php echo e($client->nom); ?></b>
        <button type="button" class="p" onclick="window.print()">Imprimer</button>
        <?php $__currentLoopData = ['pdf' => 'PDF', 'docx' => 'Word', 'xlsx' => 'Excel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e($exporter($f)); ?>"><?php echo e($lib); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if(! empty($retour)): ?><a href="<?php echo e($retour); ?>">Retour</a><?php endif; ?>
    </div>
    <div class="feuille">
<?php endif; ?>
    <h1>TABLEAU DES ASSOCIES/ACTIONNAIRES</h1>
    <p class="ligne">IDENTIFIANT UNIQUE : <?php echo e($identifiant); ?> &nbsp;&nbsp; <?php echo e(mb_strtoupper($client->nom)); ?></p>
    <p class="ligne2"><span>CAPITAL SOCIAL : <?php echo e($client->capital > 0 ? number_format((float) $client->capital, 3, ',', ' ') : ''); ?></span>
        VALEUR NOMINAL : <?php echo e($client->valeur_nominale !== null ? number_format((float) $client->valeur_nominale, 3, ',', ' ') : ''); ?></p>
    <table>
        <thead><tr><?php $__currentLoopData = \App\Services\Exports\ListeAssocies::COLONNES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($col); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
        <tbody>
        <?php $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($l['genre']); ?></td>
                <td><?php echo e($l['nom']); ?></td>
                <td><?php echo e($l['type']); ?></td>
                <td><?php echo e($l['numero']); ?></td>
                <td><?php echo e($l['naissance'] ? \Carbon\Carbon::parse($l['naissance'])->format('d/m/Y') : ''); ?></td>
                <td><?php echo e($l['nationalite']); ?></td>
                <td class="n"><?php echo e($total ? number_format($l['total'] / $total * 100, 2, ',', ' ').' %' : ''); ?></td>
                <td class="n"><?php echo e($l['numeraire']); ?></td>
                <td class="n"><?php echo e($l['nature']); ?></td>
                <td class="n"><?php echo e($l['total']); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($lignes): ?>
            <tr class="total">
                <td></td><td>TOTAL</td><td></td><td></td><td></td><td></td>
                <td class="n"><?php echo e($total ? number_format(array_sum(array_column($lignes, 'total')) / $total * 100, 2, ',', ' ').' %' : ''); ?></td>
                <td class="n"><?php echo e(array_sum(array_column($lignes, 'numeraire'))); ?></td>
                <td class="n"><?php echo e(array_sum(array_column($lignes, 'nature'))); ?></td>
                <td class="n"><?php echo e(array_sum(array_column($lignes, 'total'))); ?></td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    <?php if(! empty($apercu) && ! $lignes): ?><p class="vide">Aucun associé sur la fiche client : complétez les associés (ou le gérant associé) pour remplir le tableau.</p><?php endif; ?>
    <p class="pied">Établi d’après la fiche client le <?php echo e(now()->format('d/m/Y')); ?>.</p>
<?php if(! empty($apercu)): ?></div><?php if(request()->boolean('imprimer')): ?><script>window.addEventListener('load', () => window.print());</script><?php endif; ?> <?php endif; ?>
</body>
</html>
<?php /**PATH /var/www/resources/views/clients/liste-associes-pdf.blade.php ENDPATH**/ ?>