
<?php ['k' => $k, 'logo' => $logo] = \App\Support\DocPaie::employeur($client); ?>
<div class="entete">
    <div class="employeur">
        <b><?php echo e($client->nom); ?></b><br>
        <?php echo e(trim($client->adresse.' '.trim(($k['code_postal'] ?? '').' '.($k['ville'] ?? '')))); ?><br>
        <?php if($client->matricule_fiscal): ?>Matricule fiscal : <?php echo e($client->matricule_fiscal); ?><?php endif; ?>
        <?php if($client->matricule_cnss): ?> · N° employeur CNSS : <?php echo e($client->matricule_cnss); ?><?php endif; ?>
        <?php if($client->telephone): ?><br>Tél. : <?php echo e($client->telephone); ?><?php endif; ?>
    </div>
    <?php if($logo): ?><div style="text-align: right"><img src="<?php echo e($logo); ?>" alt=""></div><?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/paie/documents/_entete.blade.php ENDPATH**/ ?>