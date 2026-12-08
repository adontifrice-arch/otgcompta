
<?php
    $fem = in_array($e->titre, ['Mme', 'Mlle'], true);
    $g = fn ($ma, $fe) => $e->titre ? ($fem ? $fe : $ma) : $ma.'(e)';
    $civ = ['M.' => 'Monsieur', 'Mme' => 'Madame', 'Mlle' => 'Mademoiselle'][$e->titre] ?? '';
    $nom = trim($civ.' '.$e->nomComplet());
    $poste = $e->poste ?: '……………';
    $interesse = $fem ? 'l’intéressée' : 'l’intéressé';
    $adresseEmployeur = trim($client->adresse.' '.trim(($k['code_postal'] ?? '').' '.($k['ville'] ?? '')));
?>
<div class="feuille<?php echo e($suite ? ' suite' : ''); ?>" <?php if (! ($pdf)): ?> contenteditable="true" spellcheck="false" <?php endif; ?>>
    <?php if(! in_array($type, ['demission', 'attestation-cnss'], true)): ?>
        <div class="entete">
            <div class="employeur">
                <b><?php echo e($client->nom); ?></b><br>
                <?php echo e($adresseEmployeur); ?><br>
                <?php if($client->matricule_fiscal): ?>Matricule fiscal : <?php echo e($client->matricule_fiscal); ?><?php endif; ?>
                <?php if($client->matricule_cnss): ?> · N° employeur CNSS : <?php echo e($client->matricule_cnss); ?><?php endif; ?>
                <?php if($client->telephone): ?><br>Tél. : <?php echo e($client->telephone); ?><?php endif; ?>
            </div>
            <?php if($logo): ?><div style="text-align: right"><img src="<?php echo e($logo); ?>" alt=""></div><?php endif; ?>
        </div>
    <?php endif; ?>

    <?php switch($type):
        case ('attestation-travail'): ?>
            <h1>Attestation de travail</h1>
            <p>Je soussigné(e), <b><?php echo e($resp); ?></b>, <?php echo e($respQ); ?> de la société <b><?php echo e($client->nom); ?></b>, atteste que
                <b><?php echo e($nom); ?></b>, titulaire de la carte d’identité nationale n° <b><?php echo e($e->cin ?: '……………'); ?></b><?php echo e($e->cin_date ? ' délivrée le '.$d($e->cin_date) : ''); ?>,
                est <?php echo e($g('employé', 'employée')); ?> au sein de notre société depuis le <b><?php echo e($d($e->date_embauche ?? $e->contrat_debut)); ?></b> en qualité de <b><?php echo e($poste); ?></b><?php if($e->type_contrat): ?>, dans le cadre d’un contrat <?php echo e(\App\Models\Salarie::CONTRATS[$e->type_contrat] ?? $e->type_contrat); ?><?php endif; ?>, et qu’<?php echo e($fem ? 'elle' : 'il'); ?> fait toujours partie de notre personnel à ce jour.</p>
            <p>Cette attestation est délivrée à <?php echo e($interesse); ?>, sur sa demande, pour servir et valoir ce que de droit.</p>
            <?php break; ?>

        <?php case ('attestation-salaire'): ?>
            <h1>Attestation de salaire mensuelle</h1>
            <p>Je soussigné(e), <b><?php echo e($resp); ?></b>, <?php echo e($respQ); ?> de la société <b><?php echo e($client->nom); ?></b>, atteste que <b><?php echo e($nom); ?></b>, titulaire de la carte d’identité nationale n° <b><?php echo e($e->cin ?: '……………'); ?></b>,
                est <?php echo e($g('employé', 'employée')); ?> au sein de notre société depuis le <b><?php echo e($d($e->date_embauche ?? $e->contrat_debut)); ?></b> en qualité de <b><?php echo e($poste); ?></b>
                et perçoit, pour le mois de <?php echo e(mois_fr($mois)); ?>, la rémunération suivante :</p>
            <table class="t">
                <tr><th>Salaire brut</th><td class="n"><?php echo e($m($paie['brut'] ?? $e->salaire_base)); ?> TND</td></tr>
                <tr><th>Retenue CNSS</th><td class="n"><?php echo e($m($paie['cnssS'] ?? 0)); ?> TND</td></tr>
                <tr><th>Retenue IRPP et CSS</th><td class="n"><?php echo e($m($paie['ras'] ?? 0)); ?> TND</td></tr>
                <tr><th>Salaire net</th><td class="n"><b><?php echo e($m($paie['net'] ?? 0)); ?> TND</b></td></tr>
            </table>
            <p>Cette attestation est délivrée à <?php echo e($interesse); ?>, sur sa demande, pour servir et valoir ce que de droit.</p>
            <?php break; ?>

        <?php case ('attestation-salaire-annuelle'): ?>
            <?php
                $brutM = (float) ($paie['brut'] ?? $e->salaire_base);
                $lignes = ['Salaire brut' => $brutM, 'Retenue CNSS' => (float) ($paie['cnssS'] ?? 0), 'Retenue IRPP et CSS' => (float) ($paie['ras'] ?? 0)];
                $netM = $paie ? (float) $paie['net'] + (float) ($paie['acompte'] ?? 0) + (float) ($paie['pret_societe'] ?? 0) + (float) ($paie['pret_cnss'] ?? 0) : null;
            ?>
            <h1>Attestation de salaire annuelle</h1>
            <p>Je soussigné(e), <b><?php echo e($resp); ?></b>, <?php echo e($respQ); ?> de la société <b><?php echo e($client->nom); ?></b>, atteste que <b><?php echo e($nom); ?></b>, titulaire de la carte d’identité nationale n° <b><?php echo e($e->cin ?: '……………'); ?></b>,
                est <?php echo e($g('employé', 'employée')); ?> au sein de notre société depuis le <b><?php echo e($d($e->date_embauche ?? $e->contrat_debut)); ?></b> en qualité de <b><?php echo e($poste); ?></b>
                et perçoit une rémunération annuelle brute de <b><?php echo e($m($brutM * 12)); ?> TND</b>, établie sur la base de son dernier salaire mensuel (<?php echo e(mois_fr($mois)); ?>) multiplié par douze :</p>
            <table class="t">
                <tr><th></th><th class="n">Mensuel</th><th class="n">Annuel (× 12)</th></tr>
                <?php $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><th><?php echo e($l); ?></th><td class="n"><?php echo e($m($v)); ?></td><td class="n"><?php echo e($m($v * 12)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($netM !== null): ?><tr><th>Salaire net</th><td class="n"><b><?php echo e($m($netM)); ?></b></td><td class="n"><b><?php echo e($m($netM * 12)); ?></b></td></tr><?php endif; ?>
            </table>
            <p style="font-size: 10pt">Montants en dinars tunisiens. Soit une rémunération annuelle brute de <?php echo e(mb_strtolower(montant_lettres($brutM * 12))); ?>.</p>
            <p>Cette attestation est délivrée à <?php echo e($interesse); ?>, sur sa demande, pour servir et valoir ce que de droit.</p>
            <?php break; ?>

        <?php case ('certificat-travail'): ?>
            <h1>Certificat de travail</h1>
            <p>Je soussigné(e), <b><?php echo e($resp); ?></b>, <?php echo e($respQ); ?> de la société <b><?php echo e($client->nom); ?></b>, certifie que <b><?php echo e($nom); ?></b>, titulaire de la carte d’identité nationale n° <b><?php echo e($e->cin ?: '……………'); ?></b>,
                a été <?php echo e($g('employé', 'employée')); ?> dans notre société du <b><?php echo e($d($e->date_embauche ?? $e->contrat_debut)); ?></b> au <b><?php echo e($d($e->date_sortie)); ?></b> en qualité de <b><?php echo e($poste); ?></b>.</p>
            <p><?php echo e($fem ? 'Elle' : 'Il'); ?> nous quitte libre de tout engagement.</p>
            <p>Ce certificat est délivré à <?php echo e($interesse); ?> pour servir et valoir ce que de droit.</p>
            <?php break; ?>

        <?php case ('certificat-retenue'): ?>
            <h1 style="font-size: 14pt">Certificat de retenue d’impôt sur le revenu<br><span style="font-size: 11pt; text-transform: none">Traitements et salaires — année <?php echo e($annee); ?></span></h1>
            <div class="bloc"><h3>A. Personne ou organisme payeur</h3>
                Raison sociale : <b><?php echo e($client->nom); ?></b><br>Matricule fiscal : <b><?php echo e($client->matricule_fiscal ?: '……………'); ?></b><br>
                Adresse : <?php echo e($adresseEmployeur); ?></div>
            <div class="bloc"><h3>B. Bénéficiaire</h3>
                Nom et prénom : <b><?php echo e($e->nomComplet()); ?></b><br>N° CIN / carte de séjour : <b><?php echo e($e->cin ?: '……………'); ?></b><br>
                Adresse : <?php echo e(trim($e->adresse.' '.$e->code_postal.' '.$e->ville) ?: '……………'); ?><br>Qualité : <?php echo e($poste); ?></div>
            <table class="t">
                <tr><th>Nature des montants payés</th><th class="n">Montant brut</th><th class="n">Retenue CNSS</th><th class="n">Retenue IRPP</th><th class="n">CSS</th><th class="n">Montant net servi</th></tr>
                <tr><td>Traitements et salaires</td><td class="n"><?php echo e($m($cumul['brut'])); ?></td><td class="n"><?php echo e($m($cumul['cnssS'])); ?></td><td class="n"><?php echo e($m($cumul['ir'])); ?></td><td class="n"><?php echo e($m($cumul['css'])); ?></td><td class="n"><?php echo e($m($cumul['net'])); ?></td></tr>
                <tr><th>Total</th><th class="n"><?php echo e($m($cumul['brut'])); ?></th><th class="n"><?php echo e($m($cumul['cnssS'])); ?></th><th class="n"><?php echo e($m($cumul['ir'])); ?></th><th class="n"><?php echo e($m($cumul['css'])); ?></th><th class="n"><?php echo e($m($cumul['net'])); ?></th></tr>
            </table>
            <p style="font-size: 10pt">Montants en dinars tunisiens. Je soussigné(e) certifie exacts les renseignements figurant sur le présent certificat et m’expose aux sanctions prévues par la loi pour toute inexactitude.</p>
            <?php break; ?>

        <?php case ('attestation-cnss'): ?>
            <?php $totalAn = r3(array_sum(array_column($trimestres, 'total'))); ?>
            <div class="cnss-entete">
                <div><b>RÉPUBLIQUE TUNISIENNE</b><br>Ministère des Affaires Sociales<br><b>Caisse Nationale de Sécurité Sociale</b></div>
                <div style="text-align: right">Année : <b><?php echo e($annee); ?></b></div>
            </div>
            <div class="cnss-titre"><b>ATTESTATION DE SALAIRES</b><br>Salaires déclarés à la Caisse Nationale de Sécurité Sociale</div>
            <table class="grille">
                <tr><td colspan="2" style="background: #dfe7ea; font-weight: bold">I. EMPLOYEUR</td></tr>
                <tr><td class="l">N° d’affiliation de l’employeur</td><td><b><?php echo e($client->matricule_cnss ?: '……………………'); ?></b></td></tr>
                <tr><td class="l">Raison sociale / Nom</td><td><b><?php echo e($client->nom); ?></b></td></tr>
                <tr><td class="l">Adresse</td><td><?php echo e($adresseEmployeur ?: '……………………'); ?></td></tr>
                <tr><td class="l">Activité</td><td><?php echo e($client->paie_activite ?: ($client->activite ?? '……………………')); ?></td></tr>
                <tr><td colspan="2" style="background: #dfe7ea; font-weight: bold">II. ASSURÉ SOCIAL</td></tr>
                <tr><td class="l">Nom et prénom</td><td><b><?php echo e($e->nomComplet()); ?></b><?php echo e($e->prenom_pere ? ' — fils/fille de '.$e->prenom_pere : ''); ?></td></tr>
                <tr><td class="l">N° d’immatriculation CNSS</td><td><b><?php echo e($e->cnss ?: '……………………'); ?></b></td></tr>
                <tr><td class="l">N° CIN / carte de séjour</td><td><?php echo e($e->cin ?: '……………………'); ?></td></tr>
                <tr><td class="l">Date et lieu de naissance</td><td><?php echo e($d($e->date_naissance)); ?><?php echo e($e->lieu_naissance ? ' à '.$e->lieu_naissance : ''); ?></td></tr>
                <tr><td class="l">Emploi occupé</td><td><?php echo e($poste); ?></td></tr>
                <tr><td class="l">Date d’entrée / date de sortie</td><td><?php echo e($d($e->date_embauche ?? $e->contrat_debut)); ?> / <?php echo e($e->date_sortie ? $d($e->date_sortie) : '—'); ?></td></tr>
            </table>
            <div style="background: #dfe7ea; font-weight: bold; font-size: 9.5pt; border: 1px solid #555; border-bottom: 0; padding: 4pt 6pt">III. SALAIRES DÉCLARÉS</div>
            <table class="t" style="margin-top: 0">
                <tr><th class="c">Trimestre</th><th class="c">Mois</th><th class="n">Salaire déclaré</th><th class="n">Total du trimestre</th></tr>
                <?php $__currentLoopData = $trimestres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $t['mois']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mm => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <?php if($loop->first): ?><td class="c" rowspan="<?php echo e(count($t['mois'])); ?>"><?php echo e($q); ?><?php echo e($q === 1 ? 'er' : 'e'); ?> trimestre <?php echo e($annee); ?></td><?php endif; ?>
                            <td style="text-transform: capitalize"><?php echo e(mois_fr($mm)); ?></td><td class="n"><?php echo e($v ? $m($v) : '—'); ?></td>
                            <?php if($loop->first): ?><td class="n" rowspan="<?php echo e(count($t['mois'])); ?>"><b><?php echo e($m($t['total'])); ?></b></td><?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr><th colspan="3">Total de l’année <?php echo e($annee); ?></th><th class="n"><?php echo e($m($totalAn)); ?></th></tr>
            </table>
            <p style="font-size: 10pt">Arrêtée à la somme de : <b><?php echo e($totalAn > 0 ? montant_lettres($totalAn) : 'NÉANT'); ?></b>.</p>
            <p style="font-size: 10pt">Je soussigné(e), <b><?php echo e($resp); ?></b>, <?php echo e($respQ); ?>, certifie sincères et véritables les renseignements portés sur la présente attestation et que les salaires ci-dessus ont été déclarés à la Caisse Nationale de Sécurité Sociale.</p>
            <?php break; ?>

        <?php case ('recu-vetements'): ?>
            <h1>Reçu de vêtements de travail</h1>
            <p>Je soussigné(e), <b><?php echo e($nom); ?></b>, titulaire de la carte d’identité nationale n° <b><?php echo e($e->cin ?: '……………'); ?></b><?php if($e->matricule): ?>, matricule <?php echo e($e->matricule); ?><?php endif; ?>,
                <?php echo e($g('employé', 'employée')); ?> de la société <b><?php echo e($client->nom); ?></b> en qualité de <b><?php echo e($poste); ?></b>, reconnais avoir reçu ce jour de mon employeur,
                au titre de la dotation de l’année <b><?php echo e($annee); ?></b>, les vêtements et équipements de travail suivants :</p>
            <table class="t">
                <tr><th style="width: 55%">Désignation</th><th class="c" style="width: 12%">Quantité</th><th>Taille / observations</th></tr>
                <?php $__currentLoopData = ['Tenue de travail (bleu de travail ou blouse)' => 2, 'Chaussures de sécurité' => 1, 'Gants de protection' => '', '' => '', ' ' => '']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lib => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td style="height: 16pt"><?php echo e(trim($lib)); ?></td><td class="c"><?php echo e($q); ?></td><td></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
            <p>Ces vêtements et équipements me sont remis gratuitement, conformément aux dispositions du Code du travail relatives à la santé et à la sécurité au travail et à la convention collective sectorielle applicable.</p>
            <p>Je m’engage à les porter pendant les heures de travail, à les maintenir en bon état et à respecter les consignes d’hygiène et de sécurité de l’entreprise. Ils demeurent affectés à l’usage professionnel et seront restitués à l’employeur lors de leur renouvellement ou à mon départ de l’entreprise, sauf usure normale.</p>
            <p>Fait à <?php echo e($ville); ?>, le <?php echo e(now()->format('d/m/Y')); ?>, en deux exemplaires.</p>
            <div class="deux"><div><b>Le salarié</b><br><span style="font-size: 9pt">(signature précédée de « Reçu conforme »)</span></div><div style="text-align: right"><b>L’employeur</b><br><span style="font-size: 9pt"><?php echo e($resp); ?>, <?php echo e($respQ); ?></span></div></div>
            <div style="height: 60pt"></div>
            <?php break; ?>

        <?php case ('contrat'): ?>
            <?php $cdd = $e->type_contrat === 'CDD'; ?>
            <h1>Contrat de travail <?php echo e($cdd ? 'à durée déterminée' : ($e->type_contrat && $e->type_contrat !== 'CDI' ? '('.(\App\Models\Salarie::CONTRATS[$e->type_contrat] ?? $e->type_contrat).')' : 'à durée indéterminée')); ?></h1>
            <p><b>Entre les soussignés :</b></p>
            <p>La société <b><?php echo e($client->nom); ?></b>, <?php echo e(\App\Http\Controllers\PaieDossierController::STATUTS[$client->forme] ?? $client->forme); ?>, matricule fiscal <?php echo e($client->matricule_fiscal ?: '……………'); ?>, dont le siège est situé <?php echo e($client->adresse); ?> <?php echo e($k['ville'] ?? ''); ?>,
                représentée par <b><?php echo e($resp); ?></b> en sa qualité de <?php echo e($respQ); ?>, ci-après dénommée « l’employeur »,</p>
            <p><b>Et :</b></p>
            <p><b><?php echo e($nom); ?></b>, <?php echo e($g('né', 'née')); ?> le <?php echo e($d($e->date_naissance)); ?> à <?php echo e($e->lieu_naissance ?: '……………'); ?>, de nationalité <?php echo e($e->nationalite ?: '……………'); ?>, titulaire de la CIN n° <?php echo e($e->cin ?: '……………'); ?>,
                demeurant <?php echo e(trim($e->adresse.' '.$e->code_postal.' '.$e->ville) ?: '……………'); ?>, ci-après dénommé(e) « le salarié »,</p>
            <p><b>Il a été convenu ce qui suit :</b></p>
            <div class="article">Article 1 — Engagement et fonctions</div>
            <p>L’employeur engage le salarié en qualité de <b><?php echo e($poste); ?></b><?php if($e->categorie): ?>, catégorie <?php echo e($e->categorie); ?><?php endif; ?> <?php if($e->echelon): ?>, échelon <?php echo e($e->echelon); ?><?php endif; ?>, à compter du <b><?php echo e($d($e->contrat_debut)); ?></b>.</p>
            <div class="article">Article 2 — Durée</div>
            <p><?php if($cdd): ?> Le présent contrat est conclu pour une durée déterminée, du <?php echo e($d($e->contrat_debut)); ?> au <b><?php echo e($d($e->contrat_fin)); ?></b>, pour le motif suivant : ……………………………………. <?php else: ?> Le présent contrat est conclu pour une durée indéterminée. <?php endif; ?>
                Il est soumis à une période d’essai de …… mois.</p>
            <div class="article">Article 3 — Rémunération</div>
            <p>En contrepartie de son travail, le salarié perçoit un salaire de base <?php echo e($e->regime === 'horaire' ? 'horaire' : 'mensuel'); ?> brut de <b><?php echo e($m($e->salaire_base)); ?> TND</b><?php echo e($e->regime === 'horaire' ? ' de l’heure' : ''); ?>, payable par <?php echo e(mb_strtolower(\App\Models\Salarie::MODES[$e->mode_paiement] ?? 'virement')); ?>, sous déduction des retenues légales.</p>
            <div class="article">Article 4 — Durée du travail</div>
            <p>La durée hebdomadaire de travail est fixée à <?php echo e($k['heures_semaine'] ?? 48); ?> heures, selon l’horaire en vigueur dans l’entreprise.</p>
            <div class="article">Article 5 — Congés</div>
            <p>Le salarié bénéficie des congés payés prévus par le Code du travail et la convention collective applicable.</p>
            <div class="article">Article 6 — Dispositions générales</div>
            <p>Pour tout ce qui n’est pas prévu au présent contrat, les parties se réfèrent au Code du travail et à la convention collective sectorielle applicable.</p>
            <p>Fait en deux exemplaires originaux, à <?php echo e($ville); ?>, le <?php echo e(now()->format('d/m/Y')); ?>.</p>
            <div class="deux"><div><b>Le salarié</b><br><span style="font-size: 9pt">(lu et approuvé)</span></div><div style="text-align: right"><b>L’employeur</b></div></div>
            <?php break; ?>

        <?php case ('demission'): ?>
            <div style="margin-bottom: 26pt"><?php echo e($nom); ?><br><?php echo e(trim($e->adresse.' '.$e->code_postal.' '.$e->ville)); ?><br><?php if($e->tel_mobile): ?>Tél. : <?php echo e($e->tel_mobile); ?><?php endif; ?></div>
            <div style="margin-left: 55%; margin-bottom: 26pt">À l’attention de <?php echo e($resp); ?><br><?php echo e($respQ); ?><br><b><?php echo e($client->nom); ?></b><br><?php echo e($client->adresse); ?> <?php echo e($k['ville'] ?? ''); ?><br><br><?php echo e($ville); ?>, le <?php echo e(now()->format('d/m/Y')); ?></div>
            <p><b>Objet : démission</b></p>
            <p>Madame, Monsieur,</p>
            <p>Par la présente, je vous informe de ma décision de démissionner du poste de <b><?php echo e($poste); ?></b> que j’occupe au sein de votre société depuis le <?php echo e($d($e->date_embauche ?? $e->contrat_debut)); ?>.</p>
            <p>Conformément aux dispositions applicables, j’effectuerai mon préavis ; mon dernier jour de travail sera le <b><?php echo e($d($e->date_sortie)); ?></b>, sauf accord entre nous pour une autre date.</p>
            <p>Je vous saurais gré de bien vouloir me remettre, à l’issue de mon contrat, mon certificat de travail ainsi que mon solde de tout compte.</p>
            <p>Je vous prie d’agréer, Madame, Monsieur, l’expression de mes salutations distinguées.</p>
            <div class="signature"><div class="cadre"><?php echo e($nom); ?><div></div></div></div>
            <?php break; ?>
    <?php endswitch; ?>

    <?php if(! in_array($type, ['contrat', 'demission', 'recu-vetements'], true)): ?>
        <p style="margin-top: 22pt">Fait à <?php echo e($ville); ?>, le <?php echo e(now()->format('d/m/Y')); ?>.</p>
        <div class="signature"><div class="cadre"><?php echo e($resp); ?><br><?php echo e($respQ); ?><div></div><?php echo e($type === 'attestation-cnss' ? 'Cachet et signature de l’employeur' : 'Signature et cachet de l’employeur'); ?></div></div>
    <?php endif; ?>
</div>
<?php /**PATH /var/www/resources/views/paie/documents/_rh_page.blade.php ENDPATH**/ ?>