<?php $__env->startSection('contenu'); ?>
    <p>Bonjour,</p>
    <p><strong><?php echo e($u->name); ?></strong> (<?php echo e($client->nom); ?>) a envoyé <?php echo e($docs->count() > 1 ? $docs->count().' documents' : 'un document'); ?> depuis l’espace client :</p>
    <ul style="padding-left:18px">
        <?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><strong><?php echo e($d->nom); ?></strong> <span style="color:#64748b">(<?php echo e($d->categorie); ?>)</span></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
    <?php if($commentaire): ?>
        <p style="margin:16px 0 4px;color:#64748b;font-size:12px">Message du client :</p>
        <div style="border-left:3px solid #0e7490;padding:8px 12px;background:#f8fafc;white-space:pre-line"><?php echo e($commentaire); ?></div>
    <?php endif; ?>
    <?php echo $__env->make('mail.espace._bouton', ['libelle' => 'Voir les échanges du client'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('mail.espace._layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/mail/espace/envoi.blade.php ENDPATH**/ ?>