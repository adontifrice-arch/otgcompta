<?php $u = fn($t) => route('liasse.index', ['tab' => $t, 'annee' => $annee]); ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Liasse fiscale']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Liasse fiscale']); ?>
    <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Liasse fiscale & états financiers','subtitle' => $client->nom.' · exercice clos le 31/12/'.$annee]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Liasse fiscale & états financiers','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · exercice clos le 31/12/'.$annee)]); ?>
        <?php if (isset($component)) { $__componentOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d8fbffa3c03dd27c2cb251287a21b93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.client-picker','data' => ['clients' => $clients,'current' => $client,'route' => route('liasse.index'),'params' => ['tab' => $tab, 'annee' => $annee]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('client-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['clients' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('liasse.index')),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['tab' => $tab, 'annee' => $annee])]); ?>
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
        <form><input type="hidden" name="tab" value="<?php echo e($tab); ?>"><input type="number" name="annee" value="<?php echo e($annee); ?>" class="input w-24" onchange="this.form.submit()"></form>
        <a href="<?php echo e(route('liasse.print', ['annee' => $annee])); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Bilan et résultat (impression rapide)</a>
        <a href="<?php echo e($u('ef')); ?>" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'file-text','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'file-text','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> États financiers complets</a>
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
    <?php if(!$F['n']): ?><div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Aucune écriture comptabilisée pour cet exercice : les états sont alimentés par les écritures validées dans l’onglet Comptabilité.</div><?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalb5964ceaff5596b67291a601bad6f23f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5964ceaff5596b67291a601bad6f23f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.tabs','data' => ['active' => $tab,'items' => ['bil' => ['Bilan', $u('bil')], 'res' => ['État de résultat', $u('res')], 'fis' => ['Passage au résultat fiscal', $u('fis')], 'ef' => ['États financiers', $u('ef')], 'lf' => ['Liasse fiscale (XML)', $u('lf')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tab),'items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['bil' => ['Bilan', $u('bil')], 'res' => ['État de résultat', $u('res')], 'fis' => ['Passage au résultat fiscal', $u('fis')], 'ef' => ['États financiers', $u('ef')], 'lf' => ['Liasse fiscale (XML)', $u('lf')]])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb5964ceaff5596b67291a601bad6f23f)): ?>
<?php $attributes = $__attributesOriginalb5964ceaff5596b67291a601bad6f23f; ?>
<?php unset($__attributesOriginalb5964ceaff5596b67291a601bad6f23f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb5964ceaff5596b67291a601bad6f23f)): ?>
<?php $component = $__componentOriginalb5964ceaff5596b67291a601bad6f23f; ?>
<?php unset($__componentOriginalb5964ceaff5596b67291a601bad6f23f); ?>
<?php endif; ?>
    <?php if($tab === 'lf'): ?>
        <?php echo $__env->make('liasse._liasse_fiscale', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($tab === 'ef'): ?>
        <?php echo $__env->make('liasse._etats-financiers', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php elseif($tab === 'fis'): ?>
        <div class="grid gap-6 lg:grid-cols-3">
            <?php
                $TP = \App\Services\TableauPassage::class; $num = $TP::numeroAutres($annexe);
                $mt = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 3, '.', ''), '0'), '.');
                $autresRei = array_pad(array_values($passage['rei_autres']), $TP::AUTRES_LIGNES, ['lib' => '', 'm' => '']);
                $autresDed = array_pad(array_values($passage['ded_autres']), $TP::AUTRES_LIGNES, ['lib' => '', 'm' => '']);
                $impLib = $client->estPhysique() ? 'IRPP et CSS comptabilisés (comptes 69)' : 'Impôt sur les sociétés comptabilisé (comptes 69)';
            ?>
            <form method="POST" action="<?php echo e(route('liasse.passage')); ?>" class="card lg:col-span-2"
                  x-data="{ k: 0, res: <?php echo e((float) $fisc['res']); ?>, imp: <?php echo e((float) $fisc['impots']); ?>,
                            somme(sel) { this.k; return [...this.$root.querySelectorAll(sel)].reduce((s, i) => s + (parseFloat(i.value) || 0), 0) },
                            fmt(v) { return v.toLocaleString('fr-FR', { minimumFractionDigits: 3, maximumFractionDigits: 3 }) },
                            cf: <?php echo \Illuminate\Support\Js::from(['annexe' => $annexe, 'prov' => array_keys($TP::provisions($annexe)), 'def' => collect($TP::DEFICITS)->map(fn ($d) => $d[2]),
                                     'exc' => array_keys($TP::exceptionnels($annexe)), 'vi' => array_merge(...array_map('array_keys', array_values($TP::NON_ELIGIBLES))),
                                     'exploit' => ['e1', 'e5', 'e6', 'e2']])->toHtml() ?>,
                            
                            c() {
                                this.k;
                                const v = (k) => parseFloat(this.$root.querySelector(`[name='suite[${k}]']`)?.value) || 0;
                                const sum = (ks) => ks.reduce((s, k) => s + v(k), 0);
                                const r = { prov: 0, apres_prov: 0, mv: 0, avant_deficits: 0, apres_deficits: 0, V: 0, VI: 0, imposable: 0, deficit: 0, deficitaire: false };
                                r.avant_prov = this.res + this.imp + this.somme('[data-rei]') - this.somme('[data-ded]');
                                r.prov_limite = Math.max(0, r.avant_prov) / 2;
                                const amort = v('a1') - v('a2') - v('a3') - v('a4');
                                if (r.avant_prov < 0) { r.deficitaire = true; r.deficit = r.avant_prov + amort; return r; }                       // cas 1
                                r.prov = Math.min(sum(this.cf.prov), r.prov_limite);
                                r.apres_prov = r.avant_prov - r.prov;
                                r.mv = this.cf.annexe === 2 ? Math.min(v('mv'), Math.max(0, r.apres_prov) * 0.05) : 0;
                                r.avant_deficits = Math.max(r.apres_prov - r.mv, 0);
                                const x = r.avant_deficits + amort;
                                if (x < 0) { r.deficitaire = true; r.deficit = amort; return r; }                                                  // cas 2 à 4
                                r.apres_deficits = x;
                                r.V = Math.max(x - sum(this.cf.exc), 0);
                                r.VI = r.V - sum(this.cf.vi);
                                const apres = r.V - sum(this.cf.exploit);
                                r.imposable = apres < 0 ? 0 : apres - v('e3') + v('e4');                                                          // cas 5
                                return r;
                            } }" @input="k++"><?php echo csrf_field(); ?> <input type="hidden" name="annee" value="<?php echo e($annee); ?>">
                <div class="card-h"><h2 class="card-t">Tableau de détermination du résultat fiscal</h2>
                    <span class="text-xs text-slate-400">Note commune n° 26/2016 — annexe <?php echo e($annexe); ?> (<?php echo e($annexe === 1 ? 'personnes physiques, sociétés de personnes et assimilées' : 'sociétés passibles de l’impôt sur les sociétés'); ?>)</span></div>
                <table class="tbl">
                    <tbody>
                        <tr class="bg-slate-50 font-semibold dark:bg-slate-800/40"><td colspan="2">Résultat comptable après impôt (<?php echo e($fisc['res'] >= 0 ? 'bénéfice' : 'déficit'); ?>)</td><td class="num w-44"><?php echo e(tnd($fisc['res'])); ?></td></tr>

                        <tr class="bg-slate-100/70 font-semibold dark:bg-slate-800"><td colspan="3">I- Réintégrations</td></tr>
                        <tr><td class="w-14 text-slate-500">—</td><td><?php echo e($impLib); ?></td><td class="num"><?php echo e(tnd($fisc['impots'])); ?></td></tr>
                        <?php $__currentLoopData = $TP::reintegrations($annexe); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupe => $lignes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td colspan="3" class="pt-3 text-xs font-semibold uppercase tracking-wide text-slate-500"><?php echo e($loop->iteration); ?>. <?php echo e($groupe); ?></td></tr>
                            <?php $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => [$n, $lib]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr><td class="text-slate-500"><?php echo e($n); ?></td><td><label for="rei-<?php echo e($code); ?>"><?php echo e($lib); ?></label></td>
                                    <td><input id="rei-<?php echo e($code); ?>" data-rei type="number" step="0.001" name="rei_l[<?php echo e($code); ?>]" value="<?php echo e($mt(old("rei_l.$code", $passage['rei_l'][$code] ?? ''))); ?>" class="input text-right font-mono"></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr><td colspan="3" class="pt-3 text-xs font-semibold uppercase tracking-wide text-slate-500"><?php echo e($num['rei']); ?>. Autres réintégrations (à préciser)</td></tr>
                        <?php $__currentLoopData = $autresRei; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-slate-500"><?php echo e($num['rei']); ?></td><td><input name="rei_autres[<?php echo e($i); ?>][lib]" value="<?php echo e($l['lib']); ?>" class="input" placeholder="Nature de la réintégration" aria-label="Autre réintégration <?php echo e($i + 1); ?>"></td>
                                <td><input data-rei type="number" step="0.001" name="rei_autres[<?php echo e($i); ?>][m]" value="<?php echo e($mt($l['m'])); ?>" class="input text-right font-mono" aria-label="Montant de l’autre réintégration <?php echo e($i + 1); ?>"></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr class="font-semibold"><td colspan="2">Total réintégrations</td><td class="num" x-text="fmt(imp + somme('[data-rei]'))"><?php echo e(tnd($fisc['impots'] + $fisc['rei'])); ?></td></tr>

                        <tr class="bg-slate-100/70 font-semibold dark:bg-slate-800"><td colspan="3">II- Déductions</td></tr>
                        <?php $__currentLoopData = $TP::deductions($annexe); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => [$n, $lib]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-slate-500"><?php echo e($n); ?></td><td><label for="ded-<?php echo e($code); ?>"><?php echo e($lib); ?></label></td>
                                <td><input id="ded-<?php echo e($code); ?>" data-ded type="number" step="0.001" name="ded_l[<?php echo e($code); ?>]" value="<?php echo e($mt(old("ded_l.$code", $passage['ded_l'][$code] ?? ''))); ?>" class="input text-right font-mono"></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $autresDed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-slate-500"><?php echo e($num['ded']); ?></td><td><input name="ded_autres[<?php echo e($i); ?>][lib]" value="<?php echo e($l['lib']); ?>" class="input" placeholder="Autre déduction (à préciser)" aria-label="Autre déduction <?php echo e($i + 1); ?>"></td>
                                <td><input data-ded type="number" step="0.001" name="ded_autres[<?php echo e($i); ?>][m]" value="<?php echo e($mt($l['m'])); ?>" class="input text-right font-mono" aria-label="Montant de l’autre déduction <?php echo e($i + 1); ?>"></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr class="font-semibold"><td colspan="2">Total déductions</td><td class="num" x-text="fmt(somme('[data-ded]'))"><?php echo e(tnd($fisc['ded'])); ?></td></tr>

                        <?php
                            $Kc = $fisc['calc']; $s = $passage['suite'];
                            $inp = fn ($code, $lbl) => '<input type="number" step="0.001" min="0" name="suite['.$code.']" value="'.e($mt(old("suite.$code", $s[$code] ?? ''))).'" class="input text-right font-mono" aria-label="'.e($lbl).'">';
                            $ligneTotal = fn ($lib, $expr, $val, $fort = false) => '<tr class="'.($fort ? 'bg-slate-50 font-semibold dark:bg-slate-800/40' : 'font-semibold').'"><td colspan="2">'.e($lib).'</td><td class="num" x-text="fmt('.$expr.')">'.tnd($val).'</td></tr>';
                            $titre = fn ($t) => '<tr class="bg-slate-100/70 font-semibold dark:bg-slate-800"><td colspan="3">'.e($t).'</td></tr>';
                        ?>
                        <?php echo $ligneTotal('Résultat fiscal avant déduction des provisions', 'c().avant_prov', $Kc['avant_prov'], true); ?>


                        <tr><td colspan="3" class="pt-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Déduction des provisions dans la limite de 50 % du résultat fiscal</td></tr>
                        <?php $__currentLoopData = $TP::provisions($annexe); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $lib): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-slate-500">—</td><td><?php echo e($lib); ?></td><td><?php echo $inp($code, $lib); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr><td></td><td class="text-xs text-slate-500">Provisions déduites (plafond : <span x-text="fmt(c().prov_limite)"><?php echo e(tnd($Kc['prov_limite'])); ?></span>)</td><td class="num" x-text="fmt(c().prov)"><?php echo e(tnd($Kc['prov'])); ?></td></tr>
                        <?php echo $ligneTotal('Résultat fiscal après déduction des provisions', 'c().apres_prov', $Kc['apres_prov']); ?>

                        <?php if($annexe === 2): ?>
                            <tr><td class="text-slate-500">—</td><td><?php echo e($TP::MOINS_VALUE_OPTION); ?> <span class="text-xs text-slate-500">(retenu : <span x-text="fmt(c().mv)"><?php echo e(tnd($Kc['mv'])); ?></span>)</span></td><td><?php echo $inp('mv', 'Moins-value de levée d’option'); ?></td></tr>
                        <?php endif; ?>
                        <?php echo $ligneTotal('Résultat fiscal après déduction des provisions et avant déduction des déficits et des amortissements', 'c().avant_deficits', $Kc['avant_deficits']); ?>


                        <?php echo $titre('III- Déduction des amortissements différés et déficits reportés'); ?>

                        <?php $__currentLoopData = $TP::DEFICITS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => [$n, $lib, $sg]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-slate-500"><?php echo e($n); ?></td><td><?php echo e($lib); ?> <span class="text-xs text-slate-400">(<?php echo e($sg > 0 ? '+' : '−'); ?>)</span></td><td><?php echo $inp($code, $lib); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $ligneTotal('Résultat fiscal après déduction des déficits et amortissements', 'c().apres_deficits', $Kc['apres_deficits']); ?>


                        <?php echo $titre('IV- Déduction des bénéfices ou revenus exceptionnels non imposables'); ?>

                        <?php $__currentLoopData = $TP::exceptionnels($annexe); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => [$n, $lib]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-slate-500"><?php echo e($n); ?></td><td><?php echo e($lib); ?></td><td><?php echo $inp($code, $lib); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $ligneTotal('V- Résultat fiscal avant déduction des bénéfices provenant de l’exploitation', 'c().V', $Kc['V'], true); ?>


                        <?php echo $titre('VI- Bénéfices servant de base pour la détermination de la quote-part des bénéfices provenant de l’exploitation déductible'); ?>

                        <tr><td colspan="3" class="text-xs text-slate-500">Déduction des bénéfices et gains exceptionnels non éligibles aux avantages fiscaux (VI = V − ces bénéfices et gains)</td></tr>
                        <?php $__currentLoopData = $TP::NON_ELIGIBLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupe => $lignes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => [$n, $lib]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr><td class="text-slate-500"><?php echo e($n); ?></td><td><?php echo e($groupe); ?> : <?php echo e(mb_strtolower(mb_substr($lib, 0, 1)).mb_substr($lib, 1)); ?></td><td><?php echo $inp($code, $lib); ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $ligneTotal('Bénéfices servant de base à la quote-part (VI)', 'c().VI', $Kc['VI']); ?>


                        <?php echo $titre($annexe === 1 ? 'VII- Bénéfice après déduction' : 'VII- Bénéfice fiscal après déduction des bénéfices au titre de l’exploitation'); ?>

                        <?php $__currentLoopData = $TP::finales($annexe); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => [$lib, $sg]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="text-slate-500"><?php echo e($sg > 0 ? '+' : '−'); ?></td><td><?php echo e($lib); ?></td><td><?php echo $inp($code, $lib); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $ligneTotal('Résultat imposable', 'c().imposable', $Kc['imposable'], true); ?>

                        <tr x-show="c().deficitaire" <?php if(! $Kc['deficitaire']): ?> x-cloak <?php endif; ?> class="bg-rose-50 font-semibold text-rose-700 dark:bg-rose-950/40">
                            <td colspan="2">Résultat fiscal déficitaire : déficit reportable</td><td class="num" x-text="fmt(c().deficit)"><?php echo e(tnd($Kc['deficit_reportable'])); ?></td></tr>
                    </tbody>
                </table>
                <?php if($errors->any()): ?><p class="px-5 pt-3 text-xs text-rose-600"><?php echo e($errors->first()); ?></p><?php endif; ?>
                <div class="card-h border-t"><h2 class="card-t">Impôt</h2></div>
                <div class="card-b grid gap-4 md:grid-cols-3">
                    <?php if (! ($client->estPhysique())): ?><?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Taux de l’IS (%)','name' => 'taux','type' => 'number','step' => '0.01','value' => $fisc['taux']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Taux de l’IS (%)','name' => 'taux','type' => 'number','step' => '0.01','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($fisc['taux'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Minimum d’impôt','name' => 'min','type' => 'number','step' => '0.001','value' => $fisc['min']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Minimum d’impôt','name' => 'min','type' => 'number','step' => '0.001','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($fisc['min'])]); ?>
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
                    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Acomptes provisionnels versés','name' => 'acp','type' => 'number','step' => '0.001','value' => $fisc['acp']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Acomptes provisionnels versés','name' => 'acp','type' => 'number','step' => '0.001','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($fisc['acp'])]); ?>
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
                    <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Retenues à la source subies','name' => 'rs','type' => 'number','step' => '0.001','value' => $fisc['rs']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Retenues à la source subies','name' => 'rs','type' => 'number','step' => '0.001','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($fisc['rs'])]); ?>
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
                <div class="flex justify-end border-t border-slate-100 p-4 dark:border-slate-800"><button class="btn-primary">Enregistrer le calcul</button></div>
            </form>
            <div class="card card-b space-y-2 self-start text-sm">
                <h3 class="card-t mb-2">Résultat</h3>
                <?php if($ir = $fisc['ir']): ?>
                    <?php $ligne = fn ($lib, $m, $signe = '−') => '<div class="flex justify-between gap-3"><span>'.e($lib).'</span><span class="font-mono whitespace-nowrap">'.($m != 0 ? $signe.' ' : '').tnd($m).'</span></div>'; ?>
                    <div class="flex justify-between gap-3"><span>Résultat fiscal de l’activité (avant déduction des bénéfices d’exploitation)</span><span class="font-mono whitespace-nowrap"><?php echo e(tnd($ir['activite'])); ?></span></div>
                    <?php if($ir['autres'] != 0): ?><?php echo $ligne('Autres revenus de la déclaration IR', $ir['autres'], '+'); ?><?php endif; ?>
                    <?php echo $ligne('Pertes des années antérieures non encore déduites', $ir['pertes']); ?>

                    <?php echo $ligne('Déductions au titre des revenus et bénéfices d’activité', $ir['ded_act']); ?>

                    <?php echo $ligne('Déductions des revenus réinvestis', $ir['reinv']); ?>

                    <?php echo $ligne('Déductions communes', $ir['ded_communes']); ?>

                    <div class="pl-3 text-xs text-slate-500">dont chef de famille <?php echo e(tnd($ir['ded_chef'], false)); ?>, enfants <?php echo e(tnd($ir['ded_enf'], false)); ?>, parents <?php echo e(tnd($ir['ded_parents'], false)); ?></div>
                    <div class="flex justify-between gap-3 border-t border-slate-200 pt-2"><span>Résultat imposable</span><span class="font-mono"><?php echo e(tnd($ir['rni'])); ?></span></div>
                    <div class="flex justify-between gap-3"><span>Résultat imposable arrondi au dinar supérieur</span><b class="font-mono"><?php echo e(tnd($ir['rni_arrondi'])); ?></b></div>
                    <p class="text-xs text-slate-400">Pertes, déductions et autres revenus : ceux de la déclaration annuelle IR de l’exercice ; situation familiale de la fiche client.</p>
                <?php else: ?>
                    <div class="flex justify-between"><span>Résultat fiscal (avant provisions)</span><span class="font-mono"><?php echo e(tnd($fisc['rf'])); ?></span></div>
                    <div class="flex justify-between"><span>Résultat imposable</span><b class="font-mono"><?php echo e(tnd($fisc['imposable'])); ?></b></div>
                <?php endif; ?>
                <div class="flex justify-between"><span>Impôt théorique <?php echo e($client->estPhysique() ? '(barème IRPP)' : ''); ?></span><span class="font-mono"><?php echo e(tnd($fisc['th'])); ?></span></div>
                <div class="flex justify-between"><span>Impôt dû</span><b class="font-mono"><?php echo e(tnd($fisc['du'])); ?></b></div>
                <div class="flex justify-between border-t border-slate-200 pt-2 text-base"><span><?php echo e($fisc['sol'] >= 0 ? 'Solde à payer' : 'Crédit d’impôt'); ?></span><b class="font-mono <?php echo e($fisc['sol'] >= 0 ? 'text-rose-600' : 'text-emerald-600'); ?>"><?php echo e(tnd(abs($fisc['sol']))); ?></b></div>
                <p class="pt-2 text-xs text-slate-400">À vérifier selon la situation de la société (taux, exonérations, minimum d’impôt).</p>
            </div>
        </div>
    <?php else: ?>
        <?php echo $__env->make('liasse._etats', ['show' => [$tab]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
<?php /**PATH /var/www/resources/views/liasse/index.blade.php ENDPATH**/ ?>