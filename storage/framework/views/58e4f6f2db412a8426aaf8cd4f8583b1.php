<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?php echo e($etat->titre); ?> – <?php echo e($etat->client); ?></title>
    
    <style>
        @page { size: A4 <?php echo e($etat->paysage ? 'landscape' : 'portrait'); ?>; margin: 12mm 12mm 16mm; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 8pt; color: #111; background: #fff; margin: 0; }
        .entete { display: table; width: 100%; margin-bottom: 8pt; border-bottom: 1px solid #333; padding-bottom: 6pt; }
        .entete > div { display: table-cell; vertical-align: middle; }
        .entete img { height: 34pt; margin-right: 8pt; }
        h1 { font-size: 13pt; margin: 0 0 2pt; }
        .meta { color: #444; font-size: 8.5pt; }
        .droite { text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        th { background: #e2e8f0; font-weight: bold; text-align: left; padding: 3pt 4pt; border-bottom: 1px solid #333; vertical-align: bottom; }
        td { padding: 2.5pt 4pt; border-bottom: 1px solid #ddd; vertical-align: top; }
        th.num, td.num { text-align: right; white-space: nowrap; }
        tr { page-break-inside: avoid; }
        tr.groupe td { background: #f1f5f9; font-weight: bold; border-bottom: 1px solid #999; }
        tr.soustotal td { font-weight: bold; border-top: 1px solid #666; }
        tr.total td { font-weight: bold; border-top: 2px double #111; background: #f8fafc; }
        table.grille td, table.grille th { border: 1px solid #777; }
        table.grille td { height: 20pt; vertical-align: middle; }
        .actions { margin: 10px 0; font-family: Arial, sans-serif; }
        .actions button { padding: 6px 12px; }
        @media print { .actions { display: none; } }
    </style>
</head>
<body>
    <?php if($impression): ?>
        <?php $route = request()->route(); $autres = $route && $route->hasParameter('format') ? ['pdf' => 'PDF', 'xlsx' => 'Excel', 'docx' => 'Word'] : []; ?>
        <div class="actions"><button onclick="window.print()">Imprimer</button> <button onclick="history.back()">Retour</button>
            <?php $__currentLoopData = $autres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <a href="<?php echo e(route($route->getName(), ['format' => $f] + $route->parameters() + request()->query())); ?>" style="margin-left: 8px"><?php echo e($l); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
    <div class="entete">
        <div>
            <?php if(!empty($cab['logo']) && is_file(storage_path('app/public/'.$cab['logo']))): ?>
                <img src="<?php echo e($impression ? asset('storage/'.$cab['logo']) : 'data:image/'.pathinfo($cab['logo'], PATHINFO_EXTENSION).';base64,'.base64_encode(file_get_contents(storage_path('app/public/'.$cab['logo'])))); ?>" alt="">
            <?php endif; ?>
        </div>
        <div>
            <h1><?php echo e($etat->titre); ?></h1>
            <div class="meta"><?php echo e($cab['nom']); ?><?php echo e(!empty($cab['mf']) ? ' · MF '.$cab['mf'] : ''); ?></div>
            <div class="meta">Dossier : <b><?php echo e($etat->client); ?></b> · <?php echo e($etat->periode); ?></div>
        </div>
        <div class="droite meta">Édité le <?php echo e(now()->format('d/m/Y à H:i')); ?><br>Montants en TND</div>
    </div>
    <table class="<?php echo e($etat->grille ? 'grille' : ''); ?>">
        <thead><tr><?php $__currentLoopData = $etat->colonnes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$libelle, $type]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="<?php echo e($type === 'num' ? 'num' : ''); ?>"><?php echo e($libelle); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $etat->lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="<?php echo e($l['style']); ?>">
                <?php $__currentLoopData = $etat->colonnes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [, $type]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="<?php echo e($type === 'num' ? 'num' : ''); ?>"><?php echo e($etat->texte($l['cellules'][$k] ?? null, $type)); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="<?php echo e(count($etat->colonnes)); ?>">Aucune donnée.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH /var/www/resources/views/etats/imprimer.blade.php ENDPATH**/ ?>