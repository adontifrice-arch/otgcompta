<?php $__env->startSection('contenu'); ?>
    <p>Bonjour <?php echo e($u->name); ?>,</p>
    <p><?php echo e($cab['nom']); ?> a mis <?php echo e($docs->count() > 1 ? 'de nouveaux documents' : 'un nouveau document'); ?> à votre disposition pour le dossier <strong><?php echo e($client->nom); ?></strong> :</p>
    <ul style="padding-left:18px">
        <?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><strong><?php echo e($d->nom); ?></strong> <span style="color:#64748b">(<?php echo e($d->categorie); ?>)</span></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
    <?php echo $__env->make('mail.espace._bouton', ['libelle' => 'Ouvrir mon espace client'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('mail.espace._layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/mail/espace/documents.blade.php ENDPATH**/ ?>