
<?php if($impression): ?>
    <div class="actions">
        <button onclick="window.print()">Imprimer</button>
        <button onclick="history.back()">Retour</button>
        <?php $__currentLoopData = ['pdf' => 'PDF', 'xlsx' => 'Excel', 'docx' => 'Word']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('paie.edition', [$etat, $f, 'mois' => $mois, 'code' => $f === 'pdf' ? $code : null])); ?>"><?php echo e($l); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('paie.cnss.fichier', ['mois' => $mois, 'code' => $code])); ?>" title="Fichier de télédéclaration CNSS de ce code d’exploitation">Fichier DS</a>
        <?php if(count($codes) > 1): ?>
            
            <span style="margin-left: 16px">Code d’exploitation :</span>
            <?php $__currentLoopData = $codes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($k === $code): ?><b style="margin-right: 8px"><?php echo e($k); ?></b><?php else: ?><a href="<?php echo e(route('paie.edition', [$etat, 'imprimer', 'mois' => $mois, 'code' => $k])); ?>"><?php echo e($k); ?></a><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </div>
    <?php ($anomalies = \App\Services\Exports\EtatsPaie::fichierCnss($client, $mois, $code)['anomalies']); ?>
    <?php if($anomalies): ?>
        <div class="actions" style="color: #b45309">
            <b>À compléter avant la télédéclaration :</b>
            <ul style="margin: 4px 0 0 18px"><?php $__currentLoopData = $anomalies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($a); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/cnss/_actions.blade.php ENDPATH**/ ?>