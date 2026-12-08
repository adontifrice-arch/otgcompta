
<?php
    $lock = $paie && $paie->statut !== 'brouillon';
    $G = \App\Models\Setting::paie();
    $v = fn ($c) => old($c, $e->$c instanceof \Carbon\Carbon ? $e->$c->format('Y-m-d') : $e->$c);
    $coche = fn ($c) => old('_form') === 'employe' ? (bool) old($c) : (bool) $e->$c;
    $req = '<span class="text-rose-600">*</span>';
    $onglets = [
        'civil' => ['adresse', 'ville', 'code_postal', 'tel_fixe', 'tel_mobile', 'cin', 'cin_date', 'date_naissance', 'nationalite', 'lieu_naissance', 'situation_familiale', 'enfants_detail', 'parents_charge'],
        'spec' => ['poste', 'regime', 'conges_acquis', 'conges_report', 'conges_report_annee', 'categorie', 'categorie_debut', 'categorie_fin', 'echelon', 'echelon_debut', 'echelon_fin', 'salaire_base', 'profil', 'profil_debut', 'profil_fin', 'cnss', 'nb_bulletin', 'assurance_vie', 'cea', 'interets_bancaires'],
        'es' => ['type_contrat', 'contrat_debut', 'contrat_fin', 'departement', 'etat_presence', 'date_sortie', 'motif_sortie', 'date_embauche', 'date_declaration_cnss'],
        'reg' => ['mode_paiement', 'banque', 'agence', 'rib'],
        'pj' => ['photo', 'cin1', 'cin2', 'contrat_fichier', 'contrat_nom', 'diplome_fichier', 'diplome_nom'],
    ];
    $depart = 'civil';
    if ($errors->any()) foreach ($onglets as $o => $champs) if ($errors->hasAny($champs)) { $depart = $o; break; }
    $enfants = array_values(old('_form') === 'employe' ? (array) old('enfants_detail', []) : (array) $e->enfants_detail);
    $k = $client->paie_config ?? [];
    $err = fn ($c) => $errors->first($c) ? '<p class="mt-1 text-xs text-rose-600">'.e($errors->first($c)).'</p>' : '';
    $docs = $e->exists ? $e->documents : collect();
    $img = fn ($type) => ($d = $docs->firstWhere('type', $type)) ? $d : null;
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $e->exists ? 'Fiche employé — '.$e->nomComplet() : 'Nouvel employé']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($e->exists ? 'Fiche employé — '.$e->nomComplet() : 'Nouvel employé')]); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Paie','subtitle' => $client->nom.' · fiche employé']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paie','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · fiche employé')]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('paie.index'),'params' => ['tab' => 'sal', 'mois' => $mois]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.index')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['tab' => 'sal', 'mois' => $mois])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $attributes = $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93)): ?>
<?php $component = $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93; ?>
<?php unset($__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93); ?>
<?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
    <?php echo $__env->make('paie._barre', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="mb-3 flex items-center gap-2 text-sm">
        <a href="<?php echo e(route('paie.index', ['tab' => 'sal', 'mois' => $mois])); ?>" class="text-slate-500 hover:text-brand-700">Employés</a>
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chevron-right','class' => 'h-3.5 w-3.5 text-slate-400']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-right','class' => 'h-3.5 w-3.5 text-slate-400']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
        <span class="font-medium"><?php echo e($e->exists ? $e->nomComplet() : 'Nouvel employé'); ?></span>
    </div>

    <form method="POST" action="<?php echo e($e->exists ? route('paie.salaries.update', $e) : route('paie.salaries.store')); ?>" enctype="multipart/form-data" class="card" x-data="{ t: '<?php echo e($depart); ?>', etat: <?php echo \Illuminate\Support\Js::from($v('etat_presence') ?? 'actif')->toHtml() ?>, mode: <?php echo \Illuminate\Support\Js::from($v('mode_paiement') ?? 'virement')->toHtml() ?>, regime: <?php echo \Illuminate\Support\Js::from($v('regime') ?? 'mensuel')->toHtml() ?> }">
        <?php echo csrf_field(); ?> <?php if($e->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <input type="hidden" name="_form" value="employe">

        
        <div class="flex flex-wrap items-start gap-6 border-b border-slate-100 p-5 dark:border-slate-800">
            <div class="grid flex-1 gap-3 md:grid-cols-6">
                <div class="md:col-span-2"><label class="label">Matricule <?php echo $req; ?></label><input name="matricule" value="<?php echo e($v('matricule')); ?>" class="input font-mono"><?php echo $err('matricule'); ?></div>
                <div><label class="label">Titre</label><select name="titre" class="input"><option value="">—</option><?php $__currentLoopData = \App\Models\Salarie::TITRES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>" <?php if($v('titre') === $c): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="md:col-span-3"><label class="label">Matricule pointeuse</label><input name="matricule_pointeuse" value="<?php echo e($v('matricule_pointeuse')); ?>" class="input"></div>
                <div class="md:col-span-2"><label class="label">Nom <?php echo $req; ?></label><input name="nom" value="<?php echo e($v('nom')); ?>" class="input"><?php echo $err('nom'); ?></div>
                <div class="md:col-span-2"><label class="label">Prénom <?php echo $req; ?></label><input name="prenom" value="<?php echo e($v('prenom')); ?>" class="input"><?php echo $err('prenom'); ?></div>
                <div class="md:col-span-2"><label class="label" title="Identité de l’assuré dans la télédéclaration CNSS : prénom, prénom du père, nom">Prénom du père</label><input name="prenom_pere" value="<?php echo e($v('prenom_pere')); ?>" class="input"><?php echo $err('prenom_pere'); ?></div>
            </div>
            <div class="flex flex-col items-end gap-2">
                <div class="flex flex-wrap gap-2">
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
<?php endif; ?> Enregistrer</button>
                    <?php if($e->exists): ?>
                        <button type="submit" form="supprimer-employe" class="btn-secondary text-rose-700"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Supprimer</button>
                        <a href="<?php echo e(route('paie.employes.imprimer', $e)); ?>" target="_blank" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Imprimer</a>
                    <?php endif; ?>
                </div>
                <span class="text-xs text-rose-600">* Mention obligatoire</span>
            </div>
        </div>
        <?php if($errors->any()): ?><div class="mx-5 mt-4 rounded-lg bg-rose-50 px-4 py-2 text-sm text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">Certaines mentions obligatoires sont manquantes ou invalides : <?php echo e(implode(' ', array_slice($errors->all(), 0, 4))); ?></div><?php endif; ?>

        <div class="flex gap-1 overflow-x-auto border-b border-slate-200 px-5 pt-3 dark:border-slate-800">
            <?php $__currentLoopData = ['civil' => 'État civil', 'spec' => 'Informations spécifiques', 'es' => 'Entrée / Sortie', 'reg' => 'Règlement', 'pj' => 'Pièces jointes', 'hist' => 'Détail contrats']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" @click="t = '<?php echo e($o); ?>'" class="tab" :class="t === '<?php echo e($o); ?>' && 'tab-active'"><?php echo e($l); ?></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="p-5">
            
            <div x-show="t === 'civil'" class="grid gap-5 lg:grid-cols-2">
                <div class="space-y-5">
                    <fieldset class="grid gap-3 rounded-lg border border-slate-200 p-4 md:grid-cols-3 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Adresse</legend>
                        <div class="md:col-span-3"><label class="label">Adresse <?php echo $req; ?></label><input name="adresse" value="<?php echo e($v('adresse')); ?>" class="input"><?php echo $err('adresse'); ?></div>
                        <div class="md:col-span-2"><label class="label">Ville <?php echo $req; ?></label><input name="ville" value="<?php echo e($v('ville')); ?>" class="input"><?php echo $err('ville'); ?></div>
                        <div><label class="label">CP</label><input name="code_postal" value="<?php echo e($v('code_postal')); ?>" class="input"></div>
                    </fieldset>
                    <fieldset class="grid gap-3 rounded-lg border border-slate-200 p-4 md:grid-cols-2 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Téléphone</legend>
                        <div><label class="label">Fixe</label><input name="tel_fixe" value="<?php echo e($v('tel_fixe')); ?>" class="input"></div>
                        <div><label class="label">Mobile</label><input name="tel_mobile" value="<?php echo e($v('tel_mobile')); ?>" class="input"></div>
                    </fieldset>
                    <fieldset class="grid gap-3 rounded-lg border border-slate-200 p-4 md:grid-cols-2 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Civilité</legend>
                        <div><label class="label">N° CIN / carte de séjour <?php echo $req; ?></label><input name="cin" value="<?php echo e($v('cin')); ?>" class="input font-mono"><?php echo $err('cin'); ?></div>
                        <div><label class="label">Date CIN / carte de séjour</label><div class="flex items-center gap-3"><input type="date" name="cin_date" value="<?php echo e($v('cin_date')); ?>" class="input">
                            <label class="flex items-center gap-1.5 whitespace-nowrap text-xs"><input type="checkbox" name="carte_sejour" value="1" <?php if($coche('carte_sejour')): echo 'checked'; endif; ?>> Carte de séjour</label></div></div>
                        <div><label class="label">Date de naissance</label><input type="date" name="date_naissance" value="<?php echo e($v('date_naissance')); ?>" class="input"><?php echo $err('date_naissance'); ?></div>
                        <div><label class="label">Nationalité</label><input name="nationalite" value="<?php echo e($v('nationalite')); ?>" class="input"></div>
                        <div class="md:col-span-2"><label class="label">Lieu de naissance</label><input name="lieu_naissance" value="<?php echo e($v('lieu_naissance')); ?>" class="input"></div>
                    </fieldset>
                </div>
                <fieldset class="space-y-4 rounded-lg border border-slate-200 p-4 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Situation et enfants</legend>
                    <div class="grid gap-3 md:grid-cols-2">
                        <div><label class="label">Situation familiale <?php echo $req; ?></label><select name="situation_familiale" class="input"><option value="">—</option><?php $__currentLoopData = \App\Models\Salarie::SITUATIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>" <?php if($v('situation_familiale') === $c): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php echo $err('situation_familiale'); ?></div>
                        <label class="flex items-center gap-2 self-end pb-2 text-sm font-semibold"><input type="checkbox" name="chef_famille" value="1" <?php if($coche('chef_famille')): echo 'checked'; endif; ?>> Chef de famille</label>
                        <div><label class="label">Nombre d’enfants à charge</label><input value="<?php echo e(count(array_filter($enfants, fn ($x) => !empty($x['a_charge']) || !empty($x['etudiant']) || !empty($x['infirme'])))); ?>" class="input bg-slate-50 dark:bg-slate-800" disabled></div>
                        <div><label class="label">Parents à charge</label><input type="number" name="parents_charge" min="0" max="4" value="<?php echo e($v('parents_charge') ?? 0); ?>" class="input"></div>
                    </div>
                    <div class="space-y-2">
                        <?php $__currentLoopData = range(0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex flex-wrap items-center gap-x-5 gap-y-1 rounded-lg bg-slate-50 px-3 py-2 text-sm dark:bg-slate-800/60">
                                <span class="w-16 text-xs font-semibold text-slate-500">Ordre <?php echo e($i + 1); ?></span>
                                <?php $__currentLoopData = ['a_charge' => ['À charge', $G['enf']], 'etudiant' => ['Étudiant', $G['enfEtu'] ?? 1000], 'infirme' => ['Infirme', $G['enfInf'] ?? 2000]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => [$l, $montant]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="flex items-center gap-1.5"><input type="checkbox" name="enfants_detail[<?php echo e($i); ?>][<?php echo e($c); ?>]" value="1" <?php if(!empty($enfants[$i][$c])): echo 'checked'; endif; ?>> <?php echo e($l); ?> <span class="text-xs text-slate-400">(<?php echo e(number_format($montant, 0, ',', ' ')); ?>)</span></label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <p class="text-xs text-slate-400">Déductions annuelles de l’IRPP par enfant (4 premiers enfants), selon les paramètres de paie.</p>
                    </div>
                </fieldset>
            </div>

            
            <div x-show="t === 'spec'" x-cloak class="grid gap-5 lg:grid-cols-3">
                <div class="grid gap-3 md:grid-cols-3 lg:col-span-2">
                    <div><label class="label">Qualification <?php echo $req; ?></label><input name="poste" value="<?php echo e($v('poste')); ?>" class="input"><?php echo $err('poste'); ?></div>
                    <div><label class="label">Régime salarial <?php echo $req; ?></label><select name="regime" x-model="regime" class="input"><option value="mensuel">Mensuel</option><option value="horaire">Horaire</option></select></div>
                    <div><label class="label">Acquis congé / mois <?php echo $req; ?> <span class="text-xs font-normal text-slate-400" x-text="regime === 'horaire' ? '(heures)' : '(jours)'"></span></label><input type="number" step="0.01" min="0" name="conges_acquis" value="<?php echo e($v('conges_acquis') ?? 2); ?>" class="input"><?php echo $err('conges_acquis'); ?></div>
                    <div><label class="label">Report de congés <span class="text-xs font-normal text-slate-400">(jours restant dus au 1er janvier de)</span></label>
                        <div class="flex gap-2"><input type="number" step="0.5" name="conges_report" value="<?php echo e($v('conges_report')); ?>" placeholder="0" class="input">
                            <input type="number" min="1990" max="2100" name="conges_report_annee" value="<?php echo e($v('conges_report_annee')); ?>" placeholder="<?php echo e(now()->year); ?>" class="input w-28"></div>
                        <?php echo $err('conges_report'); ?><?php echo $err('conges_report_annee'); ?>

                        <?php if($e->exists): ?><?php $sc = \App\Services\PaieCalc::soldeConges($e, now()->format('Y-m')); $jj = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ','); ?>
                            <p class="mt-1 text-xs text-slate-500">Solde à ce jour : report <?php echo e($jj($sc['report'])); ?> j + acquis <?php echo e(now()->year); ?> <?php echo e($jj($sc['acquis'])); ?> j − pris <?php echo e($jj($sc['pris'])); ?> j = <b><?php echo e($jj($sc['reste'])); ?> j</b></p><?php endif; ?>
                    </div>
                    <div><label class="label">Catégorie</label><input name="categorie" list="l-categories" value="<?php echo e($v('categorie')); ?>" class="input"><?php echo $err('categorie'); ?></div>
                    <div><label class="label">Début catégorie</label><input type="date" name="categorie_debut" value="<?php echo e($v('categorie_debut')); ?>" class="input"></div>
                    <div><label class="label">Fin catégorie</label><input type="date" name="categorie_fin" value="<?php echo e($v('categorie_fin')); ?>" class="input"><?php echo $err('categorie_fin'); ?></div>
                    <div><label class="label">Échelon</label><input name="echelon" list="l-echelons" value="<?php echo e($v('echelon')); ?>" class="input"><?php echo $err('echelon'); ?></div>
                    <div><label class="label">Début échelon</label><input type="date" name="echelon_debut" value="<?php echo e($v('echelon_debut')); ?>" class="input"></div>
                    <div><label class="label">Fin échelon</label><input type="date" name="echelon_fin" value="<?php echo e($v('echelon_fin')); ?>" class="input"><?php echo $err('echelon_fin'); ?></div>
                    <div><label class="label"><span x-text="regime === 'horaire' ? 'Taux horaire' : 'Salaire de base'"></span> <?php echo $req; ?></label><input type="number" step="0.001" min="0" name="salaire_base" value="<?php echo e($v('salaire_base')); ?>" class="input"><?php echo $err('salaire_base'); ?></div>
                    <div><label class="label">Profil</label><input name="profil" list="l-profils" value="<?php echo e($v('profil')); ?>" class="input"></div>
                    <div class="grid grid-cols-2 gap-2"><div><label class="label">Début profil</label><input type="date" name="profil_debut" value="<?php echo e($v('profil_debut')); ?>" class="input"></div><div><label class="label">Fin profil</label><input type="date" name="profil_fin" value="<?php echo e($v('profil_fin')); ?>" class="input"></div></div>
                    <div><label class="label">N° d’affiliation CNSS</label><input name="cnss" value="<?php echo e($v('cnss')); ?>" class="input font-mono"></div>
                    <label class="flex items-center gap-2 self-end pb-2 text-sm font-semibold"><input type="checkbox" name="cnss_assujetti" value="1" <?php if(old('_form') === 'employe' ? (bool) old('cnss_assujetti') : ($e->cnss_assujetti ?? true)): echo 'checked'; endif; ?>> Assujetti à la CNSS</label>
                    <div><label class="label">Nombre de bulletins <?php echo $req; ?></label><select name="nb_bulletin" class="input"><?php $__currentLoopData = range(1, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>" <?php if((int) ($v('nb_bulletin') ?? 1) === $n): echo 'selected'; endif; ?>><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                    <fieldset class="grid gap-3 rounded-lg border border-slate-200 p-4 md:col-span-3 md:grid-cols-3 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Déductions annuelles de l’assiette de l’IRPP (montants déductibles)</legend>
                        <div><label class="label">Assurance vie</label><input type="number" step="0.001" min="0" name="assurance_vie" value="<?php echo e($v('assurance_vie')); ?>" class="input" placeholder="0,000"></div>
                        <div><label class="label">CEA</label><input type="number" step="0.001" min="0" name="cea" value="<?php echo e($v('cea')); ?>" class="input" placeholder="0,000"></div>
                        <div><label class="label">Intérêts bancaires</label><input type="number" step="0.001" min="0" name="interets_bancaires" value="<?php echo e($v('interets_bancaires')); ?>" class="input" placeholder="0,000"></div>
                    </fieldset>
                    <label class="flex items-center gap-2 text-sm font-semibold md:col-span-3"><input type="checkbox" name="stc_solde_total" value="1" <?php if($coche('stc_solde_total')): echo 'checked'; endif; ?>> Solde des congés total pour le STC</label>
                </div>
                <div class="space-y-3 rounded-lg bg-slate-50 p-4 text-sm dark:bg-slate-800/60">
                    <label class="flex items-center gap-2 font-semibold"><input type="checkbox" name="retenue_etranger" value="1" <?php if($coche('retenue_etranger')): echo 'checked'; endif; ?>> Retenue à la source étranger</label>
                    <label class="flex items-center gap-2 font-semibold"><input type="checkbox" name="cnss_rc" value="1" <?php if($coche('cnss_rc')): echo 'checked'; endif; ?>> CNSS régime complémentaire</label>
                    <?php $regDefaut = fn ($c, $dossier) => old($c, $e->exists && $e->$c !== null ? $e->$c : $dossier); ?>
                    <label class="flex items-center gap-2 font-semibold"><input type="checkbox" name="regul_irpp" value="1" <?php if($regDefaut('regul_irpp', ! empty($k['regul_irpp']))): echo 'checked'; endif; ?>> Régularisation mensuelle de l’IRPP</label>
                    <label class="flex items-center gap-2 font-semibold"><input type="checkbox" name="regul_primes" value="1" <?php if($regDefaut('regul_primes', ($k['regul_primes'] ?? '') === 'regul')): echo 'checked'; endif; ?>> Régularisation sur les primes / autres / rappel</label>
                    <p class="text-xs text-slate-400">Régularisation : l’IRPP est calculé sur le cumul imposable de l’année annualisé, diminué des retenues déjà opérées. Sur les primes / autres / rappel : la prime entre dans ce cumul ; sinon son IRPP est calculé par différence. Ces cases se cochent aussi dans Paie → Saisie Paie (colonnes Reg et RegP). « Retenue à la source étranger » et « CNSS régime complémentaire » sont enregistrés sur la fiche ; leur calcul sera ajouté avec les rubriques de paie.</p>
                </div>
            </div>

            
            <div x-show="t === 'es'" x-cloak class="grid max-w-4xl gap-4 md:grid-cols-3">
                <div><label class="label">Contrat</label><select name="type_contrat" class="input"><option value="">—</option><?php $__currentLoopData = \App\Models\Salarie::CONTRATS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>" <?php if($v('type_contrat') === $c): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label">Date début <?php echo $req; ?></label><input type="date" name="contrat_debut" value="<?php echo e($v('contrat_debut')); ?>" class="input"><?php echo $err('contrat_debut'); ?></div>
                <div><label class="label">Date fin</label><input type="date" name="contrat_fin" value="<?php echo e($v('contrat_fin')); ?>" class="input"><?php echo $err('contrat_fin'); ?></div>
                <div><label class="label">Département</label><input name="departement" list="l-departements" value="<?php echo e($v('departement')); ?>" class="input" placeholder="Choisir ou saisir un nouveau département"></div>
                <div><label class="label">État de présence <?php echo $req; ?></label><select name="etat_presence" x-model="etat" class="input"><?php $__currentLoopData = \App\Models\Salarie::ETATS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div></div>
                <template x-if="etat === 'sorti'"><div class="grid gap-4 rounded-lg bg-amber-50 p-3 md:col-span-3 md:grid-cols-3 dark:bg-amber-950/30">
                    <div><label class="label">Date de sortie <?php echo $req; ?></label><input type="date" name="date_sortie" value="<?php echo e($v('date_sortie')); ?>" class="input"><?php echo $err('date_sortie'); ?></div>
                    <div><label class="label">Motif de sortie</label><select name="motif_sortie" class="input"><option value="">—</option><?php $__currentLoopData = \App\Models\Salarie::MOTIFS_SORTIE; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>" <?php if($v('motif_sortie') === $c): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                </div></template>
                <div><label class="label">Date d’embauche</label><input type="date" name="date_embauche" value="<?php echo e($v('date_embauche')); ?>" class="input"><p class="mt-1 text-xs text-slate-400">Par défaut, la date de début du contrat.</p></div>
                <div><label class="label">1re date de déclaration CNSS</label><input type="date" name="date_declaration_cnss" value="<?php echo e($v('date_declaration_cnss')); ?>" class="input"></div>
            </div>

            
            <fieldset x-show="t === 'reg'" x-cloak class="grid max-w-xl gap-4 rounded-lg border border-slate-200 p-4 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Règlement</legend>
                <div><label class="label">Mode</label><select name="mode_paiement" x-model="mode" class="input"><?php $__currentLoopData = \App\Models\Salarie::MODES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div><label class="label">Banque</label><input name="banque" value="<?php echo e($v('banque')); ?>" class="input"></div>
                <div><label class="label">Agence</label><input name="agence" value="<?php echo e($v('agence')); ?>" class="input"></div>
                <div><label class="label">RIB</label><input name="rib" value="<?php echo e($v('rib')); ?>" maxlength="30" class="input font-mono"></div>
            </fieldset>

            
            <div x-show="t === 'pj'" x-cloak class="grid gap-4 lg:grid-cols-4">
                <fieldset class="rounded-lg border border-slate-200 p-4 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Photo employé</legend>
                    <div class="mb-3 flex h-40 items-center justify-center overflow-hidden rounded-lg bg-slate-100 dark:bg-slate-800">
                        <?php if($p = $img('photo')): ?><img src="<?php echo e(route('paie.employes.piece', $p)); ?>" alt="Photo" class="h-full object-cover"><?php else: ?><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'users','class' => 'h-16 w-16 text-slate-300']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'users','class' => 'h-16 w-16 text-slate-300']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><?php endif; ?>
                    </div>
                    <input type="file" name="photo" accept="image/*" class="input-sm"><?php echo $err('photo'); ?>

                    <?php if($p): ?><button type="submit" form="piece-<?php echo e($p->id); ?>" class="mt-2 text-xs text-rose-600 hover:underline">Supprimer la photo</button><?php endif; ?>
                </fieldset>
                <fieldset class="space-y-3 rounded-lg border border-slate-200 p-4 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Carte d’identité nationale</legend>
                    <?php $__currentLoopData = ['cin1' => '1re face', 'cin2' => '2e face']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                            <div class="mb-1 text-xs font-semibold text-slate-500"><?php echo e($l); ?></div>
                            <?php if($p = $img($c)): ?>
                                <div class="mb-1 flex items-center gap-2">
                                    <?php if(str_starts_with((string) $p->mime, 'image/')): ?><a href="<?php echo e(route('paie.employes.piece', $p)); ?>" target="_blank"><img src="<?php echo e(route('paie.employes.piece', $p)); ?>" alt="<?php echo e($l); ?>" class="h-16 rounded border border-slate-200"></a>
                                    <?php else: ?><a href="<?php echo e(route('paie.employes.piece', $p)); ?>" target="_blank" class="text-xs text-brand-700 underline">Voir le fichier</a><?php endif; ?>
                                    <button type="submit" form="piece-<?php echo e($p->id); ?>" class="text-xs text-rose-600 hover:underline">Supprimer</button>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="<?php echo e($c); ?>" accept="image/*,.pdf" class="input-sm"><?php echo $err($c); ?>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </fieldset>
                <?php $__currentLoopData = ['contrat' => 'Liste des contrats', 'diplome' => 'Liste des diplômes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <fieldset class="space-y-3 rounded-lg border border-slate-200 p-4 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400"><?php echo e($l); ?></legend>
                        <div class="min-h-24 divide-y divide-slate-100 rounded-lg border border-slate-200 text-sm dark:divide-slate-800 dark:border-slate-700">
                            <?php $__empty_1 = true; $__currentLoopData = $docs->where('type', $type); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="flex items-center justify-between gap-2 px-3 py-1.5"><a href="<?php echo e(route('paie.employes.piece', $p)); ?>" target="_blank" class="truncate text-brand-700 hover:underline"><?php echo e($p->nom); ?></a>
                                    <button type="submit" form="piece-<?php echo e($p->id); ?>" class="text-xs text-rose-600 hover:underline">Supprimer</button></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <div class="px-3 py-6 text-center text-xs text-slate-400">Aucun fichier</div> <?php endif; ?>
                        </div>
                        <?php if($type === 'contrat'): ?>
                            <div><label class="label">Nom du contrat</label><input name="contrat_nom" list="l-noms-contrats" value="<?php echo e(old('contrat_nom')); ?>" class="input-sm" placeholder="Contrat CDI, avenant…"></div>
                        <?php else: ?>
                            <div><label class="label">Nom du diplôme</label><input name="diplome_nom" value="<?php echo e(old('diplome_nom')); ?>" class="input-sm"><?php echo $err('diplome_nom'); ?></div>
                        <?php endif; ?>
                        <input type="file" name="<?php echo e($type); ?>_fichier" class="input-sm"><?php echo $err($type.'_fichier'); ?>

                    </fieldset>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($docs->where('type', 'autre')->isNotEmpty()): ?>
                    <fieldset class="space-y-3 rounded-lg border border-slate-200 p-4 dark:border-slate-700"><legend class="px-1 text-xs font-semibold uppercase text-slate-400">Autres documents (reçus du client)</legend>
                        <div class="divide-y divide-slate-100 rounded-lg border border-slate-200 text-sm dark:divide-slate-800 dark:border-slate-700">
                            <?php $__currentLoopData = $docs->where('type', 'autre'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between gap-2 px-3 py-1.5"><a href="<?php echo e(route('paie.employes.piece', $p)); ?>" target="_blank" class="truncate text-brand-700 hover:underline"><?php echo e($p->nom); ?></a>
                                    <button type="submit" form="piece-<?php echo e($p->id); ?>" class="text-xs text-rose-600 hover:underline">Supprimer</button></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </fieldset>
                <?php endif; ?>
                <p class="text-xs text-slate-400 lg:col-span-4">Les fichiers choisis sont ajoutés en cliquant sur « Enregistrer ». Ils sont conservés dans un espace privé, accessible aux seuls utilisateurs du cabinet.</p>
            </div>

            
            <div x-show="t === 'hist'" x-cloak>
                <h3 class="mb-2 text-sm font-semibold text-slate-600 dark:text-slate-300">Changement de situation</h3>
                <div class="max-h-96 overflow-y-auto rounded-lg border border-slate-200 dark:border-slate-700">
                    <table class="w-full text-sm">
                        <thead class="sticky top-0 bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800"><tr><th class="px-3 py-2 text-left">Date</th><th class="px-3 py-2 text-left">Modification</th><th class="px-3 py-2 text-left">Avant</th><th class="px-3 py-2 text-left">Après</th><th class="px-3 py-2 text-left">Par</th></tr></thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $e->exists ? $e->historique : []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="border-t border-slate-100 dark:border-slate-800"><td class="whitespace-nowrap px-3 py-1.5 text-xs"><?php echo e($h->created_at->format('d/m/Y H:i')); ?></td><td class="px-3 py-1.5"><?php echo e($h->libelle); ?></td>
                                    <td class="px-3 py-1.5 text-slate-500"><?php echo e($h->ancien ?? '—'); ?></td><td class="px-3 py-1.5 font-medium"><?php echo e($h->nouveau ?? '—'); ?></td><td class="px-3 py-1.5 text-xs text-slate-500"><?php echo e($h->user?->name ?? '—'); ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="5" class="px-3 py-10 text-center text-slate-400">Aucun changement enregistré.</td></tr> <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>

    <datalist id="l-departements"><?php $__currentLoopData = $departements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
    <datalist id="l-profils"><?php $__currentLoopData = $profils; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
    <datalist id="l-categories"><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
    <datalist id="l-echelons"><?php $__currentLoopData = $echelons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
    <datalist id="l-noms-contrats"><?php $__currentLoopData = \App\Models\Salarie::CONTRATS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="Contrat <?php echo e($l); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><option value="Avenant"></datalist>
    <?php if($e->exists): ?>
        <form id="supprimer-employe" method="POST" action="<?php echo e(route('paie.salaries.destroy', $e)); ?>" onsubmit="return confirm('Supprimer définitivement la fiche de <?php echo e(addslashes($e->nomComplet())); ?> et ses pièces jointes ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
        <?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><form id="piece-<?php echo e($p->id); ?>" method="POST" action="<?php echo e(route('paie.employes.piece.destroy', $p)); ?>" onsubmit="return confirm('Supprimer <?php echo e(addslashes($p->nom)); ?> ?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/paie/employe.blade.php ENDPATH**/ ?>