<?php $__env->startSection('corps'); ?>
    <?php ['resp' => $resp, 'respQ' => $respQ, 'ville' => $ville] = \App\Support\DocPaie::employeur($client); ?>
    <div class="feuille" contenteditable="true" spellcheck="false">
        <?php echo $__env->make('paie.documents._entete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <h1>Échéancier de prêt<small><?php echo e($prets->count() > 1 ? $prets->count().' prêts' : \App\Models\Pret::TYPES[$prets->first()->type]); ?> — situation à fin <?php echo e(mois_fr($mois)); ?></small></h1>
        <div class="infos">
            <div><span>Salarié</span><span><b><?php echo e($salarie->nomComplet()); ?></b><?php echo e($salarie->matricule ? ' — matricule '.$salarie->matricule : ''); ?></span></div>
            <div><span>CIN</span><span><?php echo e($salarie->cin ?: '……………'); ?></span></div>
            <div><span>Qualification</span><span><?php echo e($salarie->poste ?: '……………'); ?></span></div>
        </div>

        <?php $totaux = ['montant' => 0.0, 'rembourse' => 0.0, 'reste' => 0.0]; ?>
        <?php $__currentLoopData = $prets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $sit = $p->situation($mois);
                foreach (['rembourse', 'reste'] as $c) $totaux[$c] += $sit[$c];
                $totaux['montant'] += $p->montant;
                $reste = (float) $p->montant; $n = 0;
            ?>
            <div class="cadre">
                <b><?php echo e(\App\Models\Pret::TYPES[$p->type]); ?></b><?php echo e($p->reference ? ' — réf. '.$p->reference : ''); ?> accordé le <?php echo e($p->date->format('d/m/Y')); ?> :
                <b><?php echo e(tnd($p->montant)); ?></b>, remboursable en <?php echo e($p->nb_echeances); ?> échéance(s) mensuelle(s) de <?php echo e(tnd($p->echeance)); ?> retenue(s) sur le salaire,
                de <?php echo e(mois_fr($p->premier_mois)); ?> à <?php echo e($p->dernierMois() ? mois_fr($p->dernierMois()) : '—'); ?>.<?php if($p->observation): ?> <i><?php echo e($p->observation); ?></i><?php endif; ?>
            </div>
            <table class="t">
                <tr><th class="c" style="width: 8%">N°</th><th>Paie de</th><th class="n">Échéance</th><th class="n">Remboursé</th><th class="n">Reste dû</th><th class="c">État</th></tr>
                <?php $__currentLoopData = $p->echeancier(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m => $ech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $reste = r3($reste - $ech); $etat = ! empty($sit['stc']) && $m > $sit['stc'] ? 'Soldée par le STC' : (in_array($m, $closes, true) ? 'Retenue' : ($m <= $mois ? 'En cours' : 'À venir')); ?>
                    <tr><td class="c"><?php echo e(++$n); ?></td><td style="text-transform: capitalize"><?php echo e(mois_fr($m)); ?></td><td class="n"><?php echo e(tnd($ech, false)); ?></td>
                        <td class="n"><?php echo e(tnd(r3((float) $p->montant - $reste), false)); ?></td><td class="n"><?php echo e(tnd($reste, false)); ?></td><td class="c"><?php echo e($etat); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="total"><td colspan="2">Situation à fin <?php echo e(mois_fr($mois)); ?></td><td class="n"><?php echo e(tnd($p->montant, false)); ?></td><td class="n"><?php echo e(tnd($sit['rembourse'], false)); ?></td><td class="n"><?php echo e(tnd($sit['reste'], false)); ?></td><td></td></tr>
            </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($prets->count() > 1): ?>
            <table class="t"><tr class="total"><td>Total des prêts</td><td class="n"><?php echo e(tnd($totaux['montant'])); ?></td><td>Remboursé</td><td class="n"><?php echo e(tnd($totaux['rembourse'])); ?></td><td>Reste dû</td><td class="n"><?php echo e(tnd($totaux['reste'])); ?></td></tr></table>
        <?php endif; ?>

        <p style="font-size: 9pt">Le salarié autorise l’employeur à retenir chaque mois sur son salaire les échéances ci-dessus. En cas de départ de l’entreprise, le reste dû est retenu sur le solde de tout compte.</p>
        <p>Fait à <?php echo e($ville); ?>, le <?php echo e(now()->format('d/m/Y')); ?>.</p>
        <div class="deux">
            <div><b>Le salarié</b><br><span style="font-size: 8.5pt">(signature précédée de « Lu et approuvé »)</span><div class="sig"></div></div>
            <div style="text-align: right"><b>Pour l’employeur</b><br><span style="font-size: 8.5pt"><?php echo e($resp); ?>, <?php echo e($respQ); ?></span><div class="sig"></div></div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('paie.documents.layout', ['titre' => 'Échéancier de prêt — '.$salarie->nomComplet(), 'retour' => route('paie.index', ['tab' => 'prets', 'type' => $prets->first()?->type ?? 'societe', 'mois' => $mois])], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/paie/echeancier_pret.blade.php ENDPATH**/ ?>