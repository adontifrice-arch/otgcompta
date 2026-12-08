<?php $__env->startSection('contenu'); ?>
    <p>Bonjour <?php echo e($u->name); ?>,</p>
    <p>Voici votre lien pour choisir un nouveau mot de passe d’accès à l’espace client du dossier <strong><?php echo e($client->nom); ?></strong>.</p>
    <?php echo $__env->make('mail.espace._bouton', ['libelle' => 'Choisir mon mot de passe'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <p style="color:#64748b;font-size:12px">Ce lien est personnel et valable <?php echo e($jours); ?> jours. Si vous n’avez rien demandé, ignorez cet e-mail : votre mot de passe actuel reste valable.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('mail.espace._layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/mail/espace/reinitialisation.blade.php ENDPATH**/ ?>