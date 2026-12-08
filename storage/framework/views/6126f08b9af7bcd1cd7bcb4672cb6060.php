<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Rédiger un acte']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rédiger un acte']); ?>
    <script>
        /** Ordre du jour des PV : points cochés numérotés dans l'ordre de la liste, points du cabinet conservés côté serveur. */
        function redactionActe(init) {
            return {
                ...init, off: {}, nouveau: '', erreur: '', envoi: false,
                numero(item) {
                    if (this.off[item.texte]) return '';
                    return (this.odd[this.t] || []).filter(x => !this.off[x.texte]).findIndex(x => x.texte === item.texte) + 1;
                },
                async appel(methode, corps) {
                    this.envoi = true; this.erreur = '';
                    try {
                        const r = await fetch(<?php echo \Illuminate\Support\Js::from(route('actes.odd.store'))->toHtml() ?>, { method: methode, body: JSON.stringify(corps), headers: {
                            'Content-Type': 'application/json', 'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } });
                        if (!r.ok) { const e = await r.json().catch(() => ({})); this.erreur = e.message || 'Enregistrement impossible.'; return false; }
                        this.odd = await r.json();
                        return true;
                    } catch (e) { this.erreur = 'Connexion impossible : réessayez.'; return false; }
                    finally { this.envoi = false; }
                },
                async ajouter() {
                    const point = this.nouveau.trim().replace(/\s+/g, ' ');
                    if (!point) return;
                    delete this.off[point];
                    if (await this.appel('POST', { type: this.t, point })) this.nouveau = '';
                },
                async retirer(item) {
                    if (confirm('Retirer « ' + item.texte + ' » des prochains PV ?')) await this.appel('DELETE', { type: item.type, point: item.texte });
                },
            };
        }
    </script>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Rédiger statuts / PV','subtitle' => $client->nom,'back' => route('clients.show', [$client, 'tab' => 'actes'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rédiger statuts / PV','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('clients.show', [$client, 'tab' => 'actes']))]); ?>
        <a href="<?php echo e(route('modeles-actes.index')); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'upload','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'upload','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Modèles du cabinet</a>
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
    <form method="POST" action="<?php echo e(route('actes.store', $client)); ?>" x-data="redactionActe({ t: <?php echo \Illuminate\Support\Js::from(old('type', 'sarl'))->toHtml() ?>, m: <?php echo \Illuminate\Support\Js::from((string) old('modele_id', ''))->toHtml() ?>, odd: <?php echo \Illuminate\Support\Js::from($odd)->toHtml() ?>, modeles: <?php echo \Illuminate\Support\Js::from($modeles)->toHtml() ?> })" x-init="$watch('t', () => m = '')" class="card"><?php echo csrf_field(); ?>
        <div class="card-b grid gap-4 md:grid-cols-2">
            <div><label class="label">Type de document</label><select name="type" class="input" x-model="t"><?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Date du document','name' => 'date','type' => 'date','value' => now()->format('Y-m-d')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Date du document','name' => 'date','type' => 'date','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(now()->format('Y-m-d'))]); ?>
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
            <div class="md:col-span-2">
                <label class="label" for="f-modele">Modèle</label>
                <select id="f-modele" name="modele_id" class="input" x-model="m">
                    <option value="">Texte intégré à l’application</option>
                    <template x-for="x in modeles.filter(x => x.type === t)" :key="x.id"><option :value="String(x.id)" x-text="x.nom + ' (' + x.format.toUpperCase() + ')'"></option></template>
                </select>
                <?php $__errorArgs = ['modele_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="mt-1 text-xs text-slate-400" x-show="!modeles.some(x => x.type === t)">Aucun modèle importé pour ce type : <a href="<?php echo e(route('modeles-actes.index')); ?>" class="underline">importer un modèle .docx ou .txt</a>.</p>
            </div>
            <template x-if="t === 'sarl' || t === 'suarl'"><div class="grid gap-4 md:col-span-2 md:grid-cols-3">
                <div class="md:col-span-2"><label class="label">Objet social</label><textarea name="objet" rows="4" class="input" placeholder="Une activité par ligne, ex. : La programmation informatique"><?php echo e($client->objetComplet()); ?></textarea><p class="mt-1 text-xs text-slate-400">Repris de la fiche client (objet social et activités secondaires). Statuts SARL : chaque ligne devient un point de l’article 2, suivi des clauses usuelles (participations, opérations connexes).</p></div>
                <div><label class="label">Durée (années)</label><input type="number" name="duree" value="99" class="input"></div>
            </div></template>
            <template x-if="['ago','age','mixte','cess'].includes(t)"><div class="md:col-span-2">
                <div class="flex items-baseline justify-between gap-3">
                    <label class="label">Ordre du jour</label>
                    <span class="text-xs text-slate-400"><span x-text="(odd[t] || []).filter(x => !off[x.texte]).length"></span> point(s) retenu(s), dans l’ordre de la liste</span>
                </div>
                <ol class="divide-y divide-slate-100 rounded-xl border border-slate-200 dark:divide-slate-800 dark:border-slate-700">
                    <template x-for="item in (odd[t] || [])" :key="item.texte">
                        <li class="flex items-center gap-3 px-4 py-2 text-sm">
                            <span class="w-5 shrink-0 text-right text-xs font-semibold text-slate-400" x-text="numero(item)"></span>
                            <label class="flex flex-1 items-start gap-2">
                                <input type="checkbox" name="ordre[]" :value="item.texte" :checked="!off[item.texte]" @change="off[item.texte] = !$event.target.checked" class="mt-0.5 rounded border-slate-300 text-brand-600">
                                <span x-text="item.texte" :class="off[item.texte] && 'text-slate-400 line-through'"></span>
                            </label>
                            <template x-if="item.type">
                                <span class="flex items-center gap-1">
                                    <span class="badge-blue">Cabinet</span>
                                    <button type="button" class="btn-icon" title="Retirer ce point des prochains PV" @click="retirer(item)"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                                </span>
                            </template>
                        </li>
                    </template>
                </ol>
                <div class="mt-2 flex gap-2">
                    <input class="input" x-model="nouveau" maxlength="500" placeholder="Ajouter un point, conservé pour les prochains PV de ce type" @keydown.enter.prevent="ajouter()">
                    <button type="button" class="btn-secondary whitespace-nowrap" @click="ajouter()" :disabled="!nouveau.trim() || envoi"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Ajouter</button>
                </div>
                <p class="mt-1 text-xs text-rose-600" x-show="erreur" x-text="erreur"></p>
                <details class="mt-3"><summary class="cursor-pointer text-xs text-slate-500">Points ponctuels pour ce PV seulement</summary>
                    <textarea name="ordre_libre" rows="2" class="input mt-2" placeholder="Un point par ligne, ajouté à la fin, non conservé"></textarea>
                </details>
            </div></template>
            <template x-if="['ago','age','mixte'].includes(t)"><div class="grid gap-4 md:col-span-2 md:grid-cols-4">
                <div><label class="label" for="f-heure">Heure de la réunion</label><input id="f-heure" name="heure" class="input" placeholder="ex. 12 ou 9h30"></div>
                <template x-if="t !== 'age'"><div class="contents">
                    <div><label class="label" for="f-ex">Exercice</label><input id="f-ex" type="number" name="exercice" class="input" value="<?php echo e(now()->year - 1); ?>"></div>
                    <div><label class="label" for="f-bil">Total du bilan (DT)</label><input id="f-bil" type="number" step="0.001" name="total_bilan" class="input" placeholder="repris de la comptabilité"></div>
                    <div><label class="label" for="f-res">Résultat net (DT)</label><input id="f-res" type="number" step="0.001" name="resultat" class="input" placeholder="perte : montant négatif"></div>
                    <div class="md:col-span-4"><label class="label" for="f-aff">Affectation du résultat</label><input id="f-aff" name="affectation" class="input" placeholder="en report à nouveau"></div>
                </div></template>
                <template x-if="t !== 'ago'"><div class="contents">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 md:col-span-4">Assemblée extraordinaire : cession de parts, augmentation du capital, forme juridique</p>
                    <div><label class="label">Cédant</label><select name="cedant" class="input"><option value="">—</option><?php $__currentLoopData = $client->associes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($a->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php if($client->gerant_nom && ! $client->associes->contains('nom', $client->gerant_nom)): ?><option><?php echo e($client->gerant_nom); ?></option><?php endif; ?></select></div>
                    <div><label class="label">Nombre de parts cédées</label><input type="number" name="parts" class="input" placeholder="déduit des numéros si vide"></div>
                    <div><label class="label">Numéros des parts cédées</label><div class="flex gap-2"><input type="number" name="parts_de" class="input" placeholder="de"><input type="number" name="parts_a" class="input" placeholder="à"></div></div>
                    <div><label class="label">Prix de cession (DT)</label><input type="number" step="0.001" name="prix" class="input"></div>
                    <div><label class="label">Cessionnaire</label><div class="flex gap-2"><select name="cessionnaire_civilite" class="input w-28" aria-label="Civilité du cessionnaire"><option value="">—</option><option value="M">Mr</option><option value="Mme">Mme</option></select><input name="cessionnaire" class="input" aria-label="Nom du cessionnaire"></div></div>
                    <div><label class="label">CIN du cessionnaire</label><input name="cessionnaire_cin" class="input"></div>
                    <div class="md:col-span-2"><label class="label">Adresse du cessionnaire</label><input name="cessionnaire_adresse" class="input"></div>
                    <div><label class="label">Augmentation du capital en numéraire (DT)</label><input type="number" step="0.001" min="0" name="augmentation" class="input"></div>
                    <div><label class="label">Nouvelle forme juridique</label><input name="nouvelle_forme" class="input" placeholder="ex. SARL"></div>
                    <p class="text-xs text-slate-400 md:col-span-2">Les parts nouvelles sont réparties au prorata des parts détenues après la cession ; utilisées seulement si le point correspondant est coché.</p>
                </div></template>
            </div></template>
            <template x-if="t === 'cess'"><div class="grid gap-4 md:col-span-2 md:grid-cols-2">
                <div><label class="label">Date de cessation</label><input type="date" name="date_cessation" class="input" value="<?php echo e(now()->format('Y-m-d')); ?>"></div>
                <div><label class="label">Motif</label><input name="motif" class="input"></div>
            </div></template>
            <template x-if="t === 'cession'"><div class="grid gap-4 md:col-span-2 md:grid-cols-3">
                <div><label class="label">Cédant</label><select name="cedant" class="input"><?php $__currentLoopData = $client->associes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($a->nom); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php if($client->gerant_nom): ?><option><?php echo e($client->gerant_nom); ?></option><?php endif; ?></select></div>
                <div><label class="label">Nombre de parts cédées</label><input type="number" name="parts" class="input" placeholder="déduit des numéros si vide"></div>
                <div><label class="label">Numéros des parts cédées</label><div class="flex gap-2"><input type="number" name="parts_de" class="input" placeholder="de"><input type="number" name="parts_a" class="input" placeholder="à"></div></div>
                <div><label class="label">Prix de cession (TND)</label><input type="number" step="0.001" name="prix" class="input"></div>
                <div><label class="label">Cessionnaire</label><div class="flex gap-2"><select name="cessionnaire_civilite" class="input w-28" aria-label="Civilité du cessionnaire"><option value="">—</option><option value="M">Mr</option><option value="Mme">Mme</option></select><input name="cessionnaire" class="input" aria-label="Nom du cessionnaire"></div></div>
                <div><label class="label">CIN du cessionnaire</label><div class="flex gap-2"><input name="cessionnaire_cin" class="input" placeholder="n°"><input type="date" name="cessionnaire_cin_date" class="input" aria-label="Date de la CIN du cessionnaire"></div></div>
                <div><label class="label">Naissance du cessionnaire</label><div class="flex gap-2"><input type="date" name="cessionnaire_naissance_date" class="input" aria-label="Date de naissance du cessionnaire"><input name="cessionnaire_naissance_lieu" class="input" placeholder="à"></div></div>
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 md:col-span-3">Constitution de la société (exposé du contrat)</p>
                <div><label class="label">Acte de constitution du</label><input type="date" name="constitution_date" class="input"></div>
                <div><label class="label">Enregistré le / sous le n°</label><div class="flex gap-2"><input type="date" name="enregistrement_date" class="input" aria-label="Date d’enregistrement"><input name="enregistrement_numero" class="input" placeholder="n°"></div></div>
                <div><label class="label">Bureau d’enregistrement</label><input name="enregistrement_bureau" class="input" value="guichet unique de l’API Tunis"></div>
            </div></template>
        </div>
        <div class="flex items-center justify-between border-t border-slate-100 p-4 dark:border-slate-800">
            <p class="text-xs text-slate-500">Les identités, apports et parts sont repris de la fiche client et des associés.</p>
            <button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'sparkles','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sparkles','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Générer le brouillon</button>
        </div>
    </form>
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
<?php /**PATH /var/www/resources/views/actes/create.blade.php ENDPATH**/ ?>