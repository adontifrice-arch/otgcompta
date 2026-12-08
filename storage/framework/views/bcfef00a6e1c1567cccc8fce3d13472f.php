
<?php
    $E = \App\Services\Exports\DeclarationEmployeur::class;
    $an = (int) $periode; $h = $d->champs ?? [];
    $recap = $E::lignesRecap($d); $calcR = $E::recapitulatif($d->annexes ?? []);
    $errEntete = $E::controlesEntete($client, $h);
    $errAx = collect($E::ANNEXES)->map(fn ($t, $k) => collect($d->annexes[$k] ?? [])->filter(fn ($l) => $E::controlesLigne($k, $l, $an))->count());
    $axs = ['rec' => 'Récapitulatif'] + collect($E::ANNEXES)->mapWithKeys(fn ($t, $k) => [$k => 'Annexe '.['a1' => 'I', 'a2' => 'II', 'a3' => 'III', 'a4' => 'IV', 'a5' => 'V', 'a6' => 'VI', 'a7' => 'VII'][$k].' ('.count($d->annexes[$k] ?? []).')'])->all();
    $num = fn ($v) => number_format((float) $v, 3, '.', '');
?>
<div class="mb-4 flex flex-wrap gap-1"><?php $__currentLoopData = $axs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('declarations.index', $q + ['ax' => $k])); ?>" class="<?php echo e($ax === $k ? 'badge-blue' : 'badge-gray'); ?> !py-1.5 !px-3"><?php echo e($l); ?><?php if($k !== 'rec' && $errAx[$k]): ?> <span class="text-rose-600">· <?php echo e($errAx[$k]); ?> à corriger</span><?php endif; ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>

<?php if($ax === 'rec'): ?>
    <?php if($errEntete || $errAx->sum()): ?>
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
            <div class="font-semibold">Contrôles du cahier des charges</div>
            <ul class="mt-1 list-disc pl-5"><?php $__currentLoopData = $errEntete; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $errAx; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if($n): ?><li><a class="underline" href="<?php echo e(route('declarations.index', $q + ['ax' => $k])); ?>"><?php echo e($axs[$k]); ?></a> : <?php echo e($n); ?> ligne(s) non conforme(s).</li><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>
    <div class="grid gap-6 lg:grid-cols-3">
        <form method="POST" action="<?php echo e(route('declarations.save')); ?>" class="card self-start"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="card-h"><h2 class="card-t">Déposant</h2></div>
            <div class="card-b grid gap-3 text-sm">
                <div class="text-xs text-slate-500"><?php echo e($client->nom); ?> · matricule <?php echo e($client->matricule_fiscal ?: '—'); ?></div>
                <?php if (isset($component)) { $__componentOriginaled2cde6083938c436304f332ba96bb7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled2cde6083938c436304f332ba96bb7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select','data' => ['label' => 'Code acte','name' => 'e[acte]','value' => $h['acte'] ?? '0','options' => ['0' => 'Spontané', '1' => 'Régularisation', '2' => 'Redressement']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Code acte','name' => 'e[acte]','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($h['acte'] ?? '0'),'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['0' => 'Spontané', '1' => 'Régularisation', '2' => 'Redressement'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $attributes = $__attributesOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__attributesOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaled2cde6083938c436304f332ba96bb7c)): ?>
<?php $component = $__componentOriginaled2cde6083938c436304f332ba96bb7c; ?>
<?php unset($__componentOriginaled2cde6083938c436304f332ba96bb7c); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Activité (40 car.)','name' => 'e[activite]','value' => $h['activite'] ?? '','maxlength' => '40']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Activité (40 car.)','name' => 'e[activite]','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($h['activite'] ?? ''),'maxlength' => '40']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Ville','name' => 'e[ville]','value' => $h['ville'] ?? '','maxlength' => '40']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Ville','name' => 'e[ville]','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($h['ville'] ?? ''),'maxlength' => '40']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Rue','name' => 'e[rue]','value' => $h['rue'] ?? '','maxlength' => '72']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Rue','name' => 'e[rue]','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($h['rue'] ?? ''),'maxlength' => '72']); ?>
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
                <div class="grid grid-cols-2 gap-3"><?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Numéro','name' => 'e[num]','value' => $h['num'] ?? '','maxlength' => '4','inputmode' => 'numeric']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Numéro','name' => 'e[num]','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($h['num'] ?? ''),'maxlength' => '4','inputmode' => 'numeric']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['label' => 'Code postal','name' => 'e[cp]','value' => $h['cp'] ?? '','maxlength' => '4','inputmode' => 'numeric']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Code postal','name' => 'e[cp]','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($h['cp'] ?? ''),'maxlength' => '4','inputmode' => 'numeric']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?></div>
                <?php if (! ($lock)): ?><div class="flex justify-end"><button class="btn-primary">Enregistrer</button></div><?php endif; ?>
            </div>
        </form>
        <form method="POST" action="<?php echo e(route('declarations.save')); ?>" class="card overflow-hidden lg:col-span-2"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="card-h"><h2 class="card-t">Tableau récapitulatif · fichier <?php echo e($E::nomRecap($an)); ?></h2>
                <span class="text-xs text-slate-500"><?php echo e(isset($h['r']) ? 'Montants saisis' : 'Calculé depuis les annexes'); ?></span></div>
            <div class="max-h-[70vh] overflow-auto"><table class="tbl text-xs"><thead class="sticky top-0"><tr><th>Code</th><th>Nature</th><th class="text-right">Assiette</th><th class="text-right">Taux</th><th class="text-right">Retenue</th></tr></thead><tbody>
                <?php $__currentLoopData = $E::RECAP; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => [$lib, $tx]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $x = $recap[$code]; $c = $calcR[$code]; $ecart = isset($h['r']) && (abs($x['a'] - $c['a']) > 0.0005 || abs($x['r'] - $c['r']) > 0.0005); ?>
                    <tr class="<?php echo e($x['a'] || $x['r'] ? '' : 'text-slate-400'); ?>"><td class="font-mono"><?php echo e($code); ?></td><td><?php echo e($lib); ?><?php if($ecart): ?><div class="text-amber-600" title="Montants calculés depuis les annexes">annexes : <?php echo e(tnd($c['a'], false)); ?> / <?php echo e(tnd($c['r'], false)); ?></div><?php endif; ?></td>
                        <td class="text-right"><?php if($tx === 'css'): ?>—<?php else: ?><input name="r[<?php echo e($code); ?>][a]" value="<?php echo e($num($x['a'])); ?>" class="input !w-32 !py-1 text-right font-mono" inputmode="decimal" <?php if($lock): echo 'disabled'; endif; ?>><?php endif; ?></td>
                        <td class="text-right"><?php echo e(is_numeric($tx) ? str_replace('.', ',', (string) $tx).' %' : ''); ?></td>
                        <td class="text-right"><input name="r[<?php echo e($code); ?>][r]" value="<?php echo e($num($x['r'])); ?>" class="input !w-32 !py-1 text-right font-mono" inputmode="decimal" <?php if($lock): echo 'disabled'; endif; ?>></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody><tfoot><tr><td></td><td>Total général des retenues (enregistrement 999)</td><td></td><td></td><td class="num"><?php echo e(tnd(array_sum(array_column($recap, 'r')))); ?></td></tr></tfoot></table></div>
            <?php if (! ($lock)): ?><div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 p-4 dark:border-slate-800">
                <button name="reprendre" value="1" class="btn-secondary" title="Abandonne les montants saisis et reprend le calcul depuis les annexes">Reprendre des annexes</button>
                <button class="btn-primary">Enregistrer le récapitulatif</button></div><?php endif; ?>
        </form>
    </div>
    <div class="card card-b mt-6 text-xs text-slate-500">
        Le bouton <b>Fichiers DGI</b> produit une archive contenant <span class="font-mono"><?php echo e($E::nomRecap($an)); ?></span>
        <?php $__currentLoopData = $E::ANNEXES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php if(! empty($d->annexes[$k])): ?>, <span class="font-mono"><?php echo e($E::nomAnnexe($k, $an)); ?></span><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        (enregistrements de 38 et 399 caractères, ASCII, montants en millimes), à graver sur CD. Les annexes sans ligne sont déclarées « non déposées ».
        « Pré-remplir » reprend la paie clôturée (annexe I) et les factures reçues avec retenue (annexes II et V).
    </div>
<?php else: ?>
    <?php $Z = array_filter($E::ZONES[$ax], fn ($z) => $z[1] !== 'x'); if ($ax === 'a1') unset($Z['brut']); $L = array_values($d->annexes[$ax] ?? []);
         $vide = array_fill_keys(array_keys($Z), '') + ['i' => null, 'idk' => (string) $E::IDK[$ax][0], 'id' => '', 'nom' => '', 'act' => '', 'adr' => '', 'pm' => false]; ?>
    <div class="card">
        <div class="card-h"><h2 class="card-t"><?php echo e($E::ANNEXES[$ax]); ?> · <?php echo e($E::nomAnnexe($ax, $an)); ?></h2>
            <?php if (! ($lock)): ?><button class="btn-primary btn-sm" x-data @click="$dispatch('anx-edit', <?php echo \Illuminate\Support\Js::from($vide)->toHtml() ?>); $dispatch('open-modal', 'anx')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Ligne</button><?php endif; ?></div>
        <div class="overflow-x-auto"><table class="tbl text-xs"><thead><tr><th>N°</th><th>Identifiant</th><th>Bénéficiaire</th>
            <?php if($ax === 'a1'): ?><th>Période</th><?php endif; ?><th class="text-right">Montant servi</th><th class="text-right">Retenues</th><th class="text-right">Net servi</th><th>Contrôle</th><th></th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $L; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l0): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $l = $E::normaliser($ax, $l0); $err = $E::controlesLigne($ax, $l0, $an); ?>
                <tr><td class="num"><?php echo e($i + 1); ?></td><td><?php echo e(['1' => 'MF', '2' => 'CIN', '3' => 'CS', '4' => 'ND'][$l['idk'] ?? ''] ?? ''); ?> <span class="font-mono"><?php echo e($l['id'] ?? ''); ?></span></td>
                    <td><div class="font-medium"><?php echo e($l['nom']); ?> <?php if(!empty($l['auto'])): ?><span class="badge-blue ml-1">auto</span><?php endif; ?></div><div class="text-slate-500"><?php echo e($l['act'] ?? ''); ?></div></td>
                    <?php if($ax === 'a1'): ?><td class="whitespace-nowrap"><?php echo e(! empty($l['deb']) ? dfr($l['deb']) : ''); ?> – <?php echo e(! empty($l['fin']) ? dfr($l['fin']) : ''); ?></td><?php endif; ?>
                    <td class="num"><?php echo e(tnd($l['brut'], false)); ?></td><td class="num"><?php echo e(tnd($l['retenues'], false)); ?></td><td class="num"><?php echo e(tnd($l['net'], false)); ?></td>
                    <td><?php if($err): ?><ul class="list-disc pl-4 text-rose-600"><?php $__currentLoopData = $err; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php else: ?><span class="badge-green">Conforme</span><?php endif; ?></td>
                    <td class="whitespace-nowrap"><?php if (! ($lock)): ?>
                        <button class="btn-icon" x-data @click="$dispatch('anx-edit', <?php echo \Illuminate\Support\Js::from(array_merge($vide, array_intersect_key($l, $vide), ['i' => $i, 'pm' => ! empty($l['pm'])]))->toHtml() ?>); $dispatch('open-modal', 'anx')"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit','class' => 'h-4 w-4']); ?>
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
                        <form method="POST" action="<?php echo e(route('declarations.annexe.destroy')); ?>" class="inline"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo method_field('DELETE'); ?><input type="hidden" name="ax" value="<?php echo e($ax); ?>"><input type="hidden" name="i" value="<?php echo e($i); ?>"><button class="btn-icon hover:!text-rose-600"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button></form>
                    <?php endif; ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <tr><td colspan="9"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['icon' => 'list','title' => 'Aucune ligne']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'list','title' => 'Aucune ligne']); ?>Utilisez « Pré-remplir » ou ajoutez les lignes manuellement. Une annexe sans ligne n’est pas déposée. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr> <?php endif; ?>
        </tbody>
        <?php if($L): ?><?php $T = collect($L)->map(fn ($l) => $E::normaliser($ax, $l)); ?>
            <tfoot><tr><td colspan="<?php echo e($ax === 'a1' ? 4 : 3); ?>">Total (<?php echo e(count($L)); ?> bénéficiaire(s))</td><td class="num"><?php echo e(tnd($T->sum('brut'), false)); ?></td><td class="num"><?php echo e(tnd($T->sum('retenues'), false)); ?></td><td class="num"><?php echo e(tnd($T->sum('net'), false)); ?></td><td colspan="2"></td></tr></tfoot><?php endif; ?>
        </table></div>
    </div>
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'anx','title' => 'Ligne de l’annexe','size' => 'max-w-4xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'anx','title' => 'Ligne de l’annexe','size' => 'max-w-4xl']); ?>
        <form method="POST" action="<?php echo e(route('declarations.annexe.store')); ?>" x-data="{ l: <?php echo \Illuminate\Support\Js::from($vide)->toHtml() ?> }" @anx-edit.window="l = $event.detail" class="grid gap-3 text-sm md:grid-cols-3"><?php echo $__env->make('declarations._hidden', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <input type="hidden" name="ax" value="<?php echo e($ax); ?>"><input type="hidden" name="i" :value="l.i ?? ''">
            <div><label class="label">Type d’identifiant</label><select name="idk" class="input" x-model="l.idk"><?php $__currentLoopData = $E::IDK[$ax]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($E::TYPES_ID[$k]); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div><label class="label">Identifiant *</label><input name="id" class="input font-mono" x-model="l.id" required maxlength="20" :placeholder="l.idk == '1' ? '1234567ABM000' : '8 chiffres'"></div>
            <div><label class="label">Nom et prénom ou raison sociale *</label><input name="nom" class="input" x-model="l.nom" required maxlength="40"></div>
            <div><label class="label"><?php echo e($ax === 'a1' ? 'Emploi occupé' : 'Activité'); ?></label><input name="act" class="input" x-model="l.act" maxlength="40"></div>
            <div class="md:col-span-2"><label class="label">Dernière adresse</label><input name="adr" class="input" x-model="l.adr" maxlength="120"></div>
            <?php if(in_array($ax, ['a3', 'a4'], true)): ?><label class="flex items-center gap-2 md:col-span-3" x-show="l.idk == '4'"><input type="checkbox" name="pm" value="1" x-model="l.pm" class="rounded border-slate-300"> Personne morale (non résidente)</label><?php endif; ?>
            <div class="border-t border-slate-100 md:col-span-3 dark:border-slate-800"></div>
            <?php $__currentLoopData = $Z; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$lib, $nat, $len]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><label class="label"><?php echo e($nat === 't' ? 'Taux (%)' : $lib); ?></label>
                    <?php if($nat === 'c'): ?><select name="<?php echo e($k); ?>" class="input" x-model="l.<?php echo e($k); ?>"><option value="">—</option><?php $__currentLoopData = $E::CODES["$ax.$k"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($v); ?>"><?php echo e($v); ?> – <?php echo e($t); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                    <?php elseif($nat === 'd'): ?><input type="date" name="<?php echo e($k); ?>" class="input" x-model="l.<?php echo e($k); ?>">
                    <?php elseif($nat === 'n'): ?><input type="number" min="0" name="<?php echo e($k); ?>" class="input" x-model="l.<?php echo e($k); ?>">
                    <?php else: ?><input type="number" min="0" step="<?php echo e($nat === 't' ? '0.01' : '0.001'); ?>" name="<?php echo e($k); ?>" class="input text-right font-mono" x-model="l.<?php echo e($k); ?>" <?php if($k === 'net'): ?> placeholder="calculé si vide" <?php endif; ?>><?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-end justify-end md:col-span-3"><button class="btn-primary">Enregistrer la ligne</button></div>
        </form>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php endif; ?>
<?php /**PATH /var/www/resources/views/declarations/_employeur.blade.php ENDPATH**/ ?>