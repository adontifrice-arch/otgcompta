<?php $__env->startSection('corps'); ?>
    <?php
        ['resp' => $resp, 'respQ' => $respQ, 'ville' => $ville] = \App\Support\DocPaie::employeur($client);
        $d = fn ($x) => $x ? $x->format('d/m/Y') : '……/……/…………';
        $nb = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ',');
        $paye = $c->type === 'paye';
        $mPrec = ($c->du ?? now())->copy()->startOfMonth()->subMonth()->format('Y-m');
    ?>
    <div class="feuille" contenteditable="true" spellcheck="false">
        <?php echo $__env->make('paie.documents._entete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <h1>Demande de congé</h1>

        <div class="cadre">
            <div class="infos" style="margin: 0">
                <div><span>Nom et prénom</span><span><b><?php echo e($e->nomComplet()); ?></b></span></div>
                <div><span>Matricule</span><span><?php echo e($e->matricule ?: '……………'); ?></span></div>
                <div><span>Qualification</span><span><?php echo e($e->poste ?: '……………'); ?></span></div>
                <?php if($e->departement): ?><div><span>Département / service</span><span><?php echo e($e->departement); ?></span></div><?php endif; ?>
                <div><span>Date d’embauche</span><span><?php echo e($d($e->date_embauche ?? $e->contrat_debut)); ?></span></div>
            </div>
        </div>

        <p><b>Nature du congé demandé :</b></p>
        <p style="line-height: 1.9">
            <?php $__currentLoopData = \App\Models\Conge::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span style="white-space: nowrap; margin-right: 14pt"><span class="case" style="text-align: center; font-size: 8pt; line-height: 9pt"><?php echo e($c->type === $k ? '✕' : ''); ?></span><?php echo e($l); ?></span> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </p>

        <table class="t">
            <tr><th style="width: 40%">Période demandée</th><td>du <b><?php echo e($d($c->du)); ?></b> au <b><?php echo e($d($c->au)); ?></b> inclus</td></tr>
            <tr><th>Nombre de jours</th><td><b><?php echo e($c->jours !== null ? $nb($c->jours) : '……'); ?></b> jour(s) ouvrable(s)</td></tr>
            <tr><th>Date de reprise du travail</th><td><?php echo e($d($reprise)); ?></td></tr>
            <tr><th>Motif / observation</th><td style="height: 18pt"><?php echo e($c->observation); ?></td></tr>
        </table>

        <?php if($paye): ?>
            <p><b>Situation des congés payés</b> (établie par le service du personnel) :</p>
            <table class="t">
                <tr><th>Solde disponible à fin <?php echo e(mois_fr($mPrec)); ?></th><td class="n"><?php echo e($nb($solde['reste'])); ?> j</td></tr>
                <tr><th>Congé demandé</th><td class="n"><?php echo e($c->jours !== null ? $nb($c->jours) : '……'); ?> j</td></tr>
                <tr class="total"><th>Solde après le congé</th><td class="n"><?php echo e($c->jours !== null ? $nb($solde['reste'] - $c->jours) : '……'); ?> j</td></tr>
            </table>
        <?php endif; ?>

        <p>Fait à <?php echo e($ville); ?>, le <?php echo e(now()->format('d/m/Y')); ?>.</p>
        <div class="deux">
            <div><b>Signature du salarié</b><div class="sig"></div></div>
            <div style="text-align: right"><b>Avis du responsable hiérarchique</b><div class="sig"></div></div>
        </div>

        <div class="cadre" style="margin-top: 6pt">
            <b>Décision de l’employeur</b><br>
            <span style="line-height: 2"><span class="case"></span>Accordé &nbsp;&nbsp;&nbsp; <span class="case"></span>Refusé &nbsp;&nbsp;&nbsp; <span class="case"></span>Reporté du ……/……/………… au ……/……/…………</span><br>
            Motif : ………………………………………………………………………………………………
            <div class="deux" style="margin-top: 8pt"><div>Le ……/……/…………</div><div style="text-align: right"><?php echo e($resp); ?>, <?php echo e($respQ); ?><div class="sig" style="height: 40pt"></div></div></div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('paie.documents.layout', ['titre' => 'Demande de congé — '.$e->nomComplet(), 'retour' => route('paie.index', ['tab' => 'conges', 'mois' => $mois])], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/paie/demande_conge.blade.php ENDPATH**/ ?>