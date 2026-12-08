
<?php
    $lock = $paie && $paie->statut !== 'brouillon';
    $R0 = $rubrique;
    $form = old('_form') === 'rubrique';
    $v = fn ($c) => old($c, $R0->$c);
    $coche = fn ($c) => $form ? (bool) old($c) : (bool) $R0->$c;
    $profilsCoches = $form ? (array) old('profils', []) : (array) $R0->profils;
    $tousProfils = array_values(array_unique([...$profils, ...$profilsCoches]));
    $autres = $rubriques->reject(fn ($x) => $x->id === $R0->id);
    $notes = $autres->filter->note;
    $nombre = fn ($x) => $x === null || $x === '' ? '' : rtrim(rtrim(number_format((float) $x, 3, '.', ''), '0'), '.');
    $colonnes = [
        ['prorata_travail', null, 'prorata_jours_pris', 'prorata_heures_pris', 'conditionnee'],
        ['non_cotisable', 'non_imposable', 'ticket_cadeau', 'ticket_restaurant', 'a_deduire'],
        ['heures_sup', 'jours_sup', 'heures_nuit', 'note', 'valeur_net'],
    ];
    $aide = [
        'prorata_travail' => 'Montant proratisé sur les jours (ou heures) travaillés du mois.',
        'prorata_jours_pris' => 'Enregistré sur la rubrique ; appliqué avec le module Congés.',
        'prorata_heures_pris' => 'Enregistré sur la rubrique ; appliqué avec le module Congés.',
        'conditionnee' => 'Versée seulement si le mois est complet.',
        'non_cotisable' => 'Hors assiette CNSS. Une retenue non cotisable est déduite du net.',
        'non_imposable' => 'Hors assiette de l’IRPP et de la CSS.',
        'ticket_cadeau' => 'Entre dans le brut mais n’est pas versé en espèces.',
        'ticket_restaurant' => 'Saisi chaque mois en nombre de tickets (Saisie Paie, colonne Tickets resto) ; le montant (mode Montant) est la valeur d’un ticket. Exonéré de CNSS jusqu’à 3 × SMIG horaire par ticket. Entre dans le brut mais n’est pas versé en espèces.',
        'a_deduire' => 'Retenue : déduite du brut si cotisable, sinon du net (compte 427).',
        'heures_sup' => 'Saisie en heures, valorisée au taux horaire.',
        'jours_sup' => 'Saisie en jours, valorisée au taux journalier.',
        'heures_nuit' => 'Saisie en heures, valorisée au taux horaire.',
        'note' => 'Quantité seulement (ex. nombre de repas), sans montant.',
        'valeur_net' => 'Le montant indiqué est le net à verser ; le brut est recalculé.',
        'depend_note' => 'Le montant est multiplié par la quantité de la note.',
    ];
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Paie — Rubriques']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paie — Rubriques']); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Paie','subtitle' => $client->nom.' · rubriques de paie']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Paie','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · rubriques de paie')]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('paie.rubriques'),'params' => ['mois' => $mois]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.rubriques')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['mois' => $mois])]); ?>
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

    <div class="grid gap-6 lg:grid-cols-[20rem_1fr]">
        
        <div class="card self-start overflow-hidden">
            <div class="card-h"><h2 class="card-t">Rubriques</h2>
                <a href="<?php echo e(route('paie.rubriques', ['mois' => $mois])); ?>" class="btn-ghost btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Nouvelle</a></div>
            <?php $__currentLoopData = \App\Models\PaieRubrique::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $libelle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $liste = $rubriques->where('categorie', $cat); ?>
                <div x-data="{ o: <?php echo e($liste->contains('id', $R0->id) || $R0->categorie === $cat || $liste->isNotEmpty() ? 'true' : 'false'); ?> }" class="border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="o = !o" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800">
                        <span class="flex h-4 w-4 items-center justify-center rounded border border-slate-300 text-[10px] text-slate-500" x-text="o ? '−' : '+'"></span>
                        <span class="flex-1"><?php echo e($libelle); ?></span><span class="badge-gray"><?php echo e($liste->count()); ?></span>
                    </button>
                    <div x-show="o" x-cloak class="max-h-[28rem] overflow-y-auto pb-1">
                        <?php $__currentLoopData = $liste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('paie.rubriques', ['r' => $x->id, 'mois' => $mois])); ?>"
                               class="block px-4 py-1.5 pl-10 text-sm <?php echo e($x->id === $R0->id ? 'bg-brand-50 font-medium text-brand-700 dark:bg-brand-900/30 dark:text-brand-300' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800'); ?>">
                                <span class="font-mono text-xs text-slate-400"><?php echo e($x->code); ?></span> <?php echo e($x->nom); ?>

                                <div class="text-xs text-slate-400"><?php echo e($x->note ? 'Note' : $x->libelleValeur($rubriques)); ?><?php echo e($x->a_deduire ? ' · à déduire' : ''); ?><?php echo e($x->profils ? ' · '.implode(', ', $x->profils) : ''); ?></div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('paie.rubriques', ['categorie' => $cat, 'mois' => $mois])); ?>" class="block px-4 py-1.5 pl-10 text-xs text-brand-600 hover:underline">+ Ajouter dans « <?php echo e($libelle); ?> »</a>
                        <?php if(isset(\App\Models\PaieRubrique::STANDARD[$cat])): ?>
                            <form method="POST" action="<?php echo e(route('paie.rubriques.standard')); ?>" class="px-4 pb-1 pl-10"><?php echo csrf_field(); ?> <input type="hidden" name="categorie" value="<?php echo e($cat); ?>">
                                <button class="text-xs text-slate-500 hover:text-brand-600 hover:underline" title="Rajoute les rubriques de la liste standard absentes du dossier">↻ Compléter avec la liste standard (<?php echo e(count(\App\Models\PaieRubrique::STANDARD[$cat])); ?>)</button></form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <form method="POST" action="<?php echo e($R0->exists ? route('paie.rubriques.update', $R0) : route('paie.rubriques.store')); ?>" class="card"
              x-data="{ mode: <?php echo \Illuminate\Support\Js::from($v('mode') ?? 'manuelle')->toHtml() ?>, dn: <?php echo e($coche('depend_note') ? 'true' : 'false'); ?> }">
            <?php echo csrf_field(); ?> <?php if($R0->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
            <input type="hidden" name="_form" value="rubrique"><input type="hidden" name="mois" value="<?php echo e($mois); ?>">
            <div class="card-h"><h2 class="card-t"><?php echo e($R0->exists ? 'Rubrique '.$R0->code.' — '.$R0->nom : 'Nouvelle rubrique'); ?></h2>
                <span class="text-xs text-rose-600">* Mention obligatoire</span></div>
            <div class="card-b space-y-5">
                <div class="grid gap-4 sm:grid-cols-[8rem_14rem_1fr]">
                    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Code *','name' => 'code','type' => 'number','min' => '1','value' => $R0->code,'required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Code *','name' => 'code','type' => 'number','min' => '1','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($R0->code),'required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
                    <div><label class="label" for="f-categorie">Catégorie *</label>
                        <select id="f-categorie" name="categorie" class="input" required><option value=""></option>
                            <?php $__currentLoopData = \App\Models\PaieRubrique::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>" <?php if($v('categorie') === $c): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select><?php $__errorArgs = ['categorie'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Nom *','name' => 'nom','value' => $R0->nom,'required' => true,'maxlength' => '120']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nom *','name' => 'nom','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($R0->nom),'required' => true,'maxlength' => '120']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
                </div>

                <div><label class="label">Profil <span class="font-normal text-slate-400">— aucun coché : la rubrique s’applique à tous les employés</span></label>
                    <div class="grid gap-x-4 gap-y-1 rounded-lg border border-slate-200 p-3 text-sm sm:grid-cols-2 lg:grid-cols-4 dark:border-slate-700">
                        <?php $__currentLoopData = $tousProfils; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-2"><input type="checkbox" name="profils[]" value="<?php echo e($p); ?>" <?php if(in_array($p, $profilsCoches, true)): echo 'checked'; endif; ?> class="rounded border-slate-300"> <?php echo e($p); ?></label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div></div>

                <div class="grid gap-x-6 gap-y-2 text-sm md:grid-cols-[1fr_1fr_1fr_9rem]">
                    <?php $__currentLoopData = $colonnes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="space-y-2">
                            <?php $__currentLoopData = $col; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($c === null): ?><div class="hidden h-5 md:block"></div><?php continue; ?> <?php endif; ?>
                                <label class="flex items-start gap-2" title="<?php echo e($aide[$c]); ?>"><input type="checkbox" name="<?php echo e($c); ?>" value="1" <?php if($coche($c)): echo 'checked'; endif; ?> class="mt-0.5 rounded border-slate-300">
                                    <span class="font-medium"><?php echo e(\App\Models\PaieRubrique::OPTIONS[$c]); ?></span></label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2"><label for="f-nb_jours_ouv" class="font-medium" title="Jours du mois complet pour le prorata (vide : jours ouvrables du dossier)">Nbr J Ouv</label>
                            <input id="f-nb_jours_ouv" type="number" step="0.5" min="0" max="31" name="nb_jours_ouv" value="<?php echo e($nombre($v('nb_jours_ouv'))); ?>" class="input-sm w-16 text-right"></div>
                        <div class="flex items-center justify-between gap-2"><label for="f-nb_heures_ouv" class="font-medium" title="Heures du mois complet pour le prorata (régime horaire)">Nbr H Ouv</label>
                            <input id="f-nb_heures_ouv" type="number" step="0.5" min="0" name="nb_heures_ouv" value="<?php echo e($nombre($v('nb_heures_ouv'))); ?>" class="input-sm w-16 text-right"></div>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <fieldset class="rounded-lg border border-slate-200 p-4 text-sm dark:border-slate-700">
                        <legend class="px-1 text-xs font-semibold text-slate-500">Valeur de la rubrique</legend>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3"><input type="radio" name="mode" value="montant" x-model="mode"> <span class="w-24 font-medium">Montant</span>
                                <input type="number" step="0.001" name="montant" value="<?php echo e($nombre($v('montant'))); ?>" :disabled="mode !== 'montant'" class="input-sm w-32 text-right disabled:opacity-40"></label>
                            <label class="flex items-center gap-3"><input type="radio" name="mode" value="manuelle" x-model="mode"> <span class="font-medium">Saisie manuelle</span>
                                <span class="text-xs text-slate-400">(montant ou quantité saisi chaque mois dans la paie)</span></label>
                            <?php $__currentLoopData = ['pourcentage' => 'Pourcentage', 'proportion' => 'Proportion']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex flex-wrap items-center gap-2"><label class="flex items-center gap-3"><input type="radio" name="mode" value="<?php echo e($m); ?>" x-model="mode"> <span class="w-24 font-medium"><?php echo e($l); ?></span></label>
                                    <select name="base" :disabled="mode !== '<?php echo e($m); ?>'" class="input-sm w-44 disabled:opacity-40">
                                        <option value="base" <?php if(($v('base') ?? 'base') === 'base'): echo 'selected'; endif; ?>>Salaire de base</option>
                                        <option value="salaire" <?php if($v('base') === 'salaire'): echo 'selected'; endif; ?>>Salaire du mois</option>
                                        <optgroup label="Autre (retenue sur le net seulement)">
                                            <option value="imposable" <?php if($v('base') === 'imposable'): echo 'selected'; endif; ?>>Salaire imposable</option>
                                            <option value="brut" <?php if($v('base') === 'brut'): echo 'selected'; endif; ?>>Total brut</option>
                                        </optgroup>
                                        <optgroup label="Rubriques du dossier">
                                        <?php $__currentLoopData = $autres->reject->note; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="r:<?php echo e($x->id); ?>" <?php if($v('base') === 'r:'.$x->id): echo 'selected'; endif; ?>><?php echo e($x->code); ?> <?php echo e($x->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </optgroup>
                                    </select>
                                    <span>×</span>
                                    <?php if($m === 'pourcentage'): ?>
                                        <input type="number" step="0.001" name="taux" value="<?php echo e($nombre($v('taux'))); ?>" :disabled="mode !== 'pourcentage'" class="input-sm w-20 text-right disabled:opacity-40"><span>%</span>
                                    <?php else: ?>
                                        <input type="number" step="0.001" name="numerateur" value="<?php echo e($nombre($v('numerateur'))); ?>" :disabled="mode !== 'proportion'" class="input-sm w-20 text-right disabled:opacity-40"><span>/</span>
                                        <input type="number" step="0.001" name="denominateur" value="<?php echo e($nombre($v('denominateur'))); ?>" :disabled="mode !== 'proportion'" class="input-sm w-20 text-right disabled:opacity-40">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = ['montant', 'base', 'taux', 'numerateur', 'denominateur']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php $__errorArgs = [$c];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </fieldset>
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center gap-2" title="<?php echo e($aide['depend_note']); ?>"><input type="checkbox" name="depend_note" value="1" x-model="dn" class="rounded border-slate-300"> <span class="font-medium">Dépend d’une note</span></label>
                        <div x-show="dn" x-cloak>
                            <select name="note_id" class="input-sm w-full"><option value="">— Choisir la note —</option>
                                <?php $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($x->id); ?>" <?php if((int) $v('note_id') === $x->id): echo 'selected'; endif; ?>><?php echo e($x->code); ?> <?php echo e($x->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php if($notes->isEmpty()): ?><p class="mt-1 text-xs text-amber-600">Créez d’abord une rubrique cochée « Note sans calculer sa valeur ».</p><?php endif; ?>
                            <?php $__errorArgs = ['note_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <p class="pt-2 text-xs text-slate-400">Les rubriques à saisie manuelle, d’heures ou de jours supplémentaires, d’heures de nuit et les notes se saisissent chaque mois dans <a href="<?php echo e(route('paie.index', ['tab' => 'variable', 'mois' => $mois])); ?>" class="text-brand-600 hover:underline">Paie → Saisie Paie → Variable</a>.</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-100 p-4 dark:border-slate-800">
                <?php if($R0->exists): ?>
                    <button type="submit" form="suppr-rubrique" class="btn-secondary text-rose-600"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'h-4 w-4']); ?>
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
                <?php endif; ?>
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
            </div>
        </form>
        <?php if($R0->exists): ?>
            <form id="suppr-rubrique" method="POST" action="<?php echo e(route('paie.rubriques.destroy', $R0)); ?>" onsubmit="return confirm(<?php echo \Illuminate\Support\Js::from('Supprimer la rubrique « '.$R0->nom.' » ? Les paies clôturées gardent leurs montants.')->toHtml() ?>)" class="hidden"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><input type="hidden" name="mois" value="<?php echo e($mois); ?>"></form>
        <?php endif; ?>
    </div>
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
<?php /**PATH /var/www/resources/views/paie/rubriques.blade.php ENDPATH**/ ?>