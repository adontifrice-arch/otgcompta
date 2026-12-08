<?php $__env->startSection('contenu'); ?>
    <p>Bonjour <?php echo e($u->name); ?>,</p>
    <p><?php echo e($cab['nom']); ?> vous ouvre un espace client pour le dossier <strong><?php echo e($client->nom); ?></strong>. Vous pourrez y envoyer vos pièces au cabinet (factures, relevés bancaires, documents de paie…) et télécharger les documents que le cabinet met à votre disposition.</p>
    <p>Pour activer votre accès, choisissez votre mot de passe :</p>
    <?php echo $__env->make('mail.espace._bouton', ['libelle' => 'Activer mon espace client'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <p style="color:#64748b;font-size:12px">Ce lien est personnel et valable <?php echo e($jours); ?> jours. Votre identifiant de connexion est <?php echo e($u->email); ?>.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('mail.espace._layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/mail/espace/invitation.blade.php ENDPATH**/ ?>