
<?php
    use App\Services\LiasseFiscale;
    $def = LiasseFiscale::document($doc);
    $vals = $lf['docs'][$doc];
    $saisies = $lf['saisies'][$doc] ?? [];
    $base = $lf['balance'][$doc] ?? [];
    $modifiables = LiasseFiscale::SAISIE[$doc];
    $calculees = ['F6005' => [2, 55, 56, 61, 63, 68, 80, 98, 101, 102, 107], 'F6002' => [7]][$doc] ?? [];
    $ok = collect($lf['controles'])->every(fn ($c) => $c[1]);
    $fmt = fn ($v) => \App\Services\EtatsFinanciers::montant($v);
?>

<div class="mb-4 grid gap-4 xl:grid-cols-3">
    
    <form method="POST" action="<?php echo e(route('liasse.lf.entete')); ?>" class="card xl:col-span-2"><?php echo csrf_field(); ?>
        <input type="hidden" name="annee" value="<?php echo e($annee); ?>">
        <div class="card-h"><h2 class="card-t">Entête du dépôt</h2>
            <span class="text-xs text-slate-500"><?php echo e($client->nom); ?> · MF <?php echo e(LiasseFiscale::matricule($client->matricule_fiscal) ?? ($client->matricule_fiscal ?: 'non renseigné')); ?></span></div>
        <div class="card-b grid gap-3 text-sm md:grid-cols-4">
            <label class="md:col-span-2">Activité<input name="activite" value="<?php echo e($entete['activite']); ?>" maxlength="250" class="input mt-1 w-full"></label>
            <label class="md:col-span-2">Adresse<input name="adresse" value="<?php echo e($entete['adresse']); ?>" maxlength="250" class="input mt-1 w-full"></label>
            <label>Début d’exercice<input name="debut" value="<?php echo e($entete['debut']); ?>" placeholder="JJ/MM/AAAA" class="input mt-1 w-full"></label>
            <label>Clôture<input name="cloture" value="<?php echo e($entete['cloture']); ?>" placeholder="JJ/MM/AAAA" class="input mt-1 w-full"></label>
            <label>Acte de dépôt
                <select name="acte" class="input mt-1 w-full"><?php $__currentLoopData = ['0' => 'Spontané', '1' => 'Rectification', '2' => 'Régularisation']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $entete['acte'] === (string) $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
            <label>Nature du dépôt
                <select name="nature" class="input mt-1 w-full"><?php $__currentLoopData = ['D' => 'Définitif', 'P' => 'Provisoire']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($entete['nature'] === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
            <label>Catégorie (F6005)
                <select name="categorie" class="input mt-1 w-full"><?php $__currentLoopData = ['M' => 'M — personne morale', 'C' => 'C — personne physique commerciale', 'P' => 'P — profession libérale', 'N' => 'N — non soumis']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($entete['categorie'] === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
            <label>Forme juridique (F6005)
                <select name="forme" class="input mt-1 w-full"><?php $__currentLoopData = ['SC' => 'SC — société de capitaux', 'SP' => 'SP — société de personnes', 'PP' => 'PP — personne physique']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($entete['forme'] === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
            <label>Montants XML exprimés en
                <select name="unite" class="input mt-1 w-full"><?php $__currentLoopData = ['millimes' => 'millimes (sans décimale)', 'dinars' => 'dinars arrondis']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($entete['unite'] === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
            <div class="flex items-end md:col-span-3 md:justify-end"><button class="btn-primary">Enregistrer l’entête</button></div>
        </div>
    </form>

    
    <div class="card card-b space-y-3 self-start text-sm">
        <div class="flex items-center justify-between"><h3 class="card-t">Contrôles</h3>
            <span class="<?php echo e($ok ? 'badge-green' : 'badge-amber'); ?>"><?php echo e($ok ? 'Liasse cohérente' : 'À vérifier'); ?></span></div>
        <ul class="space-y-1.5">
            <?php $__currentLoopData = $lf['controles']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$libelle, $bon, $detail]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="flex gap-2"><span class="<?php echo e($bon ? 'text-emerald-600' : 'text-rose-600'); ?>"><?php echo e($bon ? '✓' : '✗'); ?></span>
                    <span><?php echo e($libelle); ?><?php if($detail): ?><span class="block text-xs text-slate-400"><?php echo e($detail); ?></span><?php endif; ?></span></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-3 dark:border-slate-800">
            <form method="POST" action="<?php echo e(route('liasse.lf.valider')); ?>"><?php echo csrf_field(); ?>
                <input type="hidden" name="annee" value="<?php echo e($annee); ?>"><input type="hidden" name="doc" value="<?php echo e($doc); ?>">
                <button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Valider</button>
            </form>
            <a href="<?php echo e(route('liasse.lf.zip', ['annee' => $annee])); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Liasse complète (ZIP)</a>
            <a href="<?php echo e(route('liasse.lf.xml', ['doc' => $doc, 'annee' => $annee])); ?>" class="btn-secondary"><?php echo e(LiasseFiscale::nomFichier($doc, $client, $annee)); ?></a>
        </div>
        <?php $xsd = collect(LiasseFiscale::DOCUMENTS)->filter(fn ($c) => LiasseFiscale::xsd($c)); ?>
        <form method="POST" action="<?php echo e(route('liasse.lf.xsd')); ?>" enctype="multipart/form-data" class="space-y-1 border-t border-slate-100 pt-3 text-xs dark:border-slate-800"><?php echo csrf_field(); ?>
            <div class="text-slate-500">Schémas XSD officiels :
                <?php if($xsd->count()): ?><b class="text-emerald-700"><?php echo e($xsd->map(fn ($c) => LiasseFiscale::schema($c).(LiasseFiscale::xsdDepose($c) ? ' (déposé)' : ''))->implode(', ')); ?></b><?php else: ?><b>aucun déposé</b> (contrôle selon le cahier des charges uniquement)<?php endif; ?>
                <span class="block text-slate-400">Les schémas de la DGI (XSD 1.1 : types, formules de totalisation et règles du tableau F6005) sont livrés avec l’application ; un schéma déposé ici les remplace, par exemple pour une nouvelle version.</span></div>
            <div class="flex items-center gap-2"><input type="file" name="fichiers[]" multiple accept=".xsd,.zip" class="text-xs" required>
                <button class="btn-secondary !py-1 text-xs">Déposer</button></div>
            <?php $__errorArgs = ['fichiers'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-rose-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </form>
        <p class="text-xs text-slate-400">F6006 (notes) et F6007 (faits marquants) ne sont pas générés : à joindre lors du dépôt sur le portail.</p>
    </div>
</div>

<?php if($validation = session('validation')): ?>
    <div class="card mb-4">
        <div class="card-h"><h2 class="card-t">Résultat de la validation — exercice <?php echo e($annee); ?></h2>
            <?php if(session('validation_ko')): ?><span class="badge-red"><?php echo e(session('validation_ko')); ?></span><?php else: ?><span class="badge-green">Fichiers conformes</span><?php endif; ?></div>
        <div class="divide-y divide-slate-100 text-sm dark:divide-slate-800">
            <?php $__currentLoopData = $validation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="px-5 py-2">
                    <div class="flex items-center gap-2">
                        <span class="<?php echo e($v['erreurs'] ? 'text-rose-600' : 'text-emerald-600'); ?>"><?php echo e($v['erreurs'] ? '✗' : '✓'); ?></span>
                        <b class="font-mono"><?php echo e($v['fichier']); ?></b>
                        <span class="text-xs text-slate-400"><?php echo e($v['xsd'] ? 'schéma XSD officiel + cahier des charges' : 'cahier des charges (schéma XSD non déposé)'); ?></span>
                        <span class="ml-auto text-xs <?php echo e($v['erreurs'] ? 'text-rose-600' : 'text-emerald-600'); ?>"><?php echo e($v['erreurs'] ? count($v['erreurs']).' anomalie(s)' : 'conforme'); ?></span>
                    </div>
                    <?php if($v['erreurs']): ?>
                        <ul class="mt-1 list-disc space-y-0.5 pl-10 text-xs text-rose-700">
                            <?php $__currentLoopData = array_slice($v['erreurs'], 0, 40); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if(count($v['erreurs']) > 40): ?><li>… et <?php echo e(count($v['erreurs']) - 40); ?> autre(s)</li><?php endif; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>

<?php if($lf['vide']): ?><div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Aucun solde pour <?php echo e($annee); ?> : les montants peuvent être saisis directement.</div><?php endif; ?>


<div class="mb-3 flex flex-wrap gap-2">
    <?php $__currentLoopData = LiasseFiscale::DOCUMENTS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('liasse.index', ['tab' => 'lf', 'doc' => $code, 'annee' => $annee])); ?>"
           class="rounded-lg px-3 py-1.5 text-sm <?php echo e($code === $doc ? 'bg-brand-600 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 dark:bg-slate-900 dark:text-slate-200 dark:ring-slate-700'); ?>">
            <b><?php echo e($code); ?></b> <?php echo e(LiasseFiscale::document($code)['titre']); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<form method="POST" action="<?php echo e(route('liasse.lf.saisie')); ?>" class="card"><?php echo csrf_field(); ?>
    <input type="hidden" name="annee" value="<?php echo e($annee); ?>"><input type="hidden" name="doc" value="<?php echo e($doc); ?>">
    <div class="card-h"><h2 class="card-t"><?php echo e($doc); ?> — <?php echo e($def['titre']); ?> · exercice <?php echo e($annee); ?></h2>
        <span class="text-xs text-slate-500">Zone vide = montant de la balance (en grisé). Les totaux sont recalculés.</span></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800/50">
                <tr><th class="px-3 py-2 text-left">Code</th><th class="px-3 py-2 text-left">Libellé</th>
                    <?php $__currentLoopData = $def['colonnes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="px-3 py-2 text-right"><?php echo e($c[1]); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <?php $__currentLoopData = $def['lignes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $total = ! empty($ligne[1]) || in_array($l, $calculees, true); $chiffre = reset($def['colonnes'])[0]; ?>
                    <tr class="<?php echo e($total ? 'bg-slate-50/60 font-semibold dark:bg-slate-800/30' : ''); ?>">
                        <td class="whitespace-nowrap px-3 py-1 font-mono text-xs text-slate-400"><?php echo e(sprintf('%s%s%03d', $doc, $chiffre, $l)); ?></td>
                        <td class="px-3 py-1"><?php echo e($ligne[0]); ?></td>
                        <?php $__currentLoopData = $def['colonnes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <td class="px-3 py-1 text-right font-mono">
                                <?php if(! $total && in_array($col, $modifiables, true)): ?>
                                    <?php $s = $saisies[$col][$l] ?? null; $b = $base[$col][$l] ?? null; ?>
                                    <input type="number" step="0.001" name="v[<?php echo e($col); ?>][<?php echo e($l); ?>]" value="<?php echo e($s); ?>" placeholder="<?php echo e($b !== null ? number_format($b, 3, '.', '') : ($doc === 'F6005' || $doc === 'F6004' ? number_format($vals[$col][$l] ?? 0, 3, '.', '') : '0.000')); ?>"
                                           class="input-sm w-36 text-right <?php echo e($s !== null ? 'ring-2 ring-amber-300' : ''); ?>" title="<?php echo e($s !== null ? 'Montant saisi (balance : '.$fmt($b ?? 0).')' : 'Montant de la balance'); ?>">
                                <?php else: ?>
                                    <?php echo e($fmt($vals[$col][$l] ?? 0)); ?>

                                <?php endif; ?>
                            </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="flex justify-end gap-2 border-t border-slate-100 p-4 dark:border-slate-800">
        <button name="reinit" value="1" class="btn-secondary" onclick="return confirm('Effacer les montants saisis de <?php echo e($doc); ?> et reprendre ceux de la balance ?')">Reprendre la balance</button>
        <button class="btn-primary">Enregistrer <?php echo e($doc); ?></button>
    </div>
</form>
<?php /**PATH /var/www/resources/views/liasse/_liasse_fiscale.blade.php ENDPATH**/ ?>