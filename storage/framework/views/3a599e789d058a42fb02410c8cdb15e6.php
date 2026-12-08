<form method="POST" action="<?php echo e(route('echeances.store')); ?>" class="grid gap-4 md:grid-cols-2">
    <?php echo csrf_field(); ?>
    <?php if(!empty($clientId)): ?><input type="hidden" name="client_id" value="<?php echo e($clientId); ?>">
    <?php else: ?>
        <div class="md:col-span-2"><label class="label">Client *</label><select name="client_id" class="input" required><?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e($c->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <?php endif; ?>
    <div><label class="label">Catégorie</label><select name="categorie" class="input"><?php $__currentLoopData = config('cabinet.CATS'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div><label class="label">Date limite *</label><input type="date" name="date_echeance" id="ech-date" class="input" value="<?php echo e(now()->addWeek()->format('Y-m-d')); ?>" required></div>
    <div class="md:col-span-2"><label class="label">Intitulé</label><input name="intitule" class="input" placeholder="TVA de mars, liasse fiscale…"></div>
    <div class="flex justify-end md:col-span-2"><button class="btn-primary">Ajouter l’échéance</button></div>
</form>
<?php /**PATH /var/www/resources/views/echeances/_form.blade.php ENDPATH**/ ?>