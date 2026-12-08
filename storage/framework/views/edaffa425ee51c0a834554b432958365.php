<?php $__env->startSection('corps'); ?>
    <?php
        ['resp' => $resp, 'respQ' => $respQ, 'ville' => $ville] = \App\Support\DocPaie::employeur($client);
        $s = $a->salarie;
        $numero = str_pad((string) $a->id, 6, '0', STR_PAD_LEFT);
    ?>
    <div class="feuille" contenteditable="true" spellcheck="false">
        <?php $__currentLoopData = ['Exemplaire employeur', 'Exemplaire salarié']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(! $loop->first): ?><div class="coupe">✂ — — — — — — — — — — — — — — — — — — — — — — — — — — — — — —</div><?php endif; ?>
            <?php echo $__env->make('paie.documents._entete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <h1 style="margin-bottom: 10pt">Reçu d’avance sur salaire<small>N° <?php echo e($numero); ?> — <?php echo e($ex); ?></small></h1>
            <table class="t">
                <tr><th style="width: 32%">Salarié</th><td><b><?php echo e($s?->nomComplet()); ?></b><?php echo e($s?->matricule ? ' — matricule '.$s->matricule : ''); ?><?php echo e($s?->cin ? ' — CIN '.$s->cin : ''); ?></td></tr>
                <tr><th>Qualification</th><td><?php echo e($s?->poste ?: '……………'); ?></td></tr>
                <tr><th>Date de l’avance</th><td><?php echo e($a->date->format('d/m/Y')); ?></td></tr>
                <tr><th>Montant</th><td><b><?php echo e(tnd($a->montant)); ?></b></td></tr>
                <tr><th>Mode de versement</th><td><?php echo e(\App\Models\Salarie::MODES[$a->mode] ?? $a->mode); ?></td></tr>
                <tr><th>Retenue sur la paie de</th><td style="text-transform: capitalize"><?php echo e(mois_fr($a->mois)); ?></td></tr>
            </table>
            <p>Je soussigné(e) <b><?php echo e($s?->nomComplet()); ?></b> reconnais avoir reçu de la société <b><?php echo e($client->nom); ?></b> la somme de
                <b><?php echo e(montant_lettres($a->montant)); ?></b> (<?php echo e(tnd($a->montant)); ?>) à titre d’avance sur mon salaire, et accepte qu’elle soit retenue sur ma paie de <?php echo e(mois_fr($a->mois)); ?>.</p>
            <?php if($a->observation): ?><p style="font-size: 9pt">Observation : <?php echo e($a->observation); ?></p><?php endif; ?>
            <div class="deux" style="margin-top: 8pt">
                <div><b>Le salarié</b><br><span style="font-size: 8.5pt">(signature précédée de « Reçu la somme de … »)</span><div class="sig" style="height: 42pt"></div></div>
                <div style="text-align: right"><b>Pour l’employeur</b><br><span style="font-size: 8.5pt"><?php echo e($resp); ?>, <?php echo e($respQ); ?> — <?php echo e($ville); ?>, le <?php echo e($a->date->format('d/m/Y')); ?></span><div class="sig" style="height: 42pt"></div></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('paie.documents.layout', ['titre' => 'Reçu d’avance sur salaire — '.$a->salarie?->nomComplet(), 'retour' => route('paie.index', ['tab' => 'acomptes', 'mois' => $a->mois])], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/paie/recu_acompte.blade.php ENDPATH**/ ?>