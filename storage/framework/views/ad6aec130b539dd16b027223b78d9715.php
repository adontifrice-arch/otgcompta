
<?php
    $jBanque = \App\Models\Ecriture::journauxBanque($client->id);
    $cptJ = collect($jBanque)->map(fn ($_, $k) => \App\Models\Ecriture::compteBanque($client->id, (string) $k))->all();
    $jDefaut = old('journal', array_key_first($jBanque));
    $moisDefaut = old('mois', now()->subMonthNoOverflow()->format('Y-m'));
?>
<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'releve','title' => 'Importer un relevé bancaire']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'releve','title' => 'Importer un relevé bancaire']); ?>
    <form method="POST" action="<?php echo e(route('compta.releves.importer')); ?>" enctype="multipart/form-data" class="space-y-4" x-data="{ envoi: false, j: <?php echo \Illuminate\Support\Js::from((string) $jDefaut)->toHtml() ?>, comptes: <?php echo \Illuminate\Support\Js::from($cptJ)->toHtml() ?> }" @submit="envoi = true"><?php echo csrf_field(); ?>
        <p class="text-sm text-slate-500">Dossier <b><?php echo e($client->nom); ?></b></p>
        <div class="grid gap-4 md:grid-cols-2">
            <div><label class="label" for="rb-j">Journal de banque *</label>
                <select id="rb-j" name="journal" class="input" x-model="j" required>
                    <?php $__currentLoopData = $jBanque; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($k); ?> — <?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <p class="mt-1 text-xs text-slate-500">Compte de banque : <b class="font-mono" x-text="comptes[j]"></b> <span x-text="window.libelleCompte ? window.libelleCompte(comptes[j]) : ''"></span></p></div>
            <div><label class="label" for="rb-m">Mois du relevé *</label>
                <input id="rb-m" type="month" name="mois" value="<?php echo e($moisDefaut); ?>" class="input" required></div>
        </div>
        <div><label class="label" for="rb-f">Relevé (Excel, CSV, Word ou PDF) *</label>
            <input id="rb-f" type="file" name="fichier" required class="input" accept=".xlsx,.xls,.ods,.csv,.txt,.docx,.pdf,.jpg,.jpeg,.png"></div>
        <ul class="list-disc space-y-1 pl-5 text-xs text-slate-500">
            <li><b>Excel / CSV / Word</b> : tableau avec les colonnes Date, Libellé et Débit / Crédit (ou une colonne Montant signée).</li>
            <li><b>PDF</b> : lu en local ; le sens de chaque opération est déduit du solde. <?php if(config('services.anthropic.key')): ?>Un PDF scanné ou illisible est lu par l’IA.<?php else: ?> Un PDF scanné nécessite la lecture par l’IA (ANTHROPIC_API_KEY non configurée).<?php endif; ?></li>
            <li>Les opérations sont comptabilisées dans le journal choisi, contre son compte de banque. Une opération datée hors du mois choisi est signalée.</li>
            <li>Les opérations déjà importées sont écartées. Rien n’est comptabilisé avant la validation du chef comptable.</li>
            <li>Un autre compte bancaire ? Ajoutez son journal (BQ2…) avec son compte associé dans Journal &amp; écritures → Journaux.</li>
        </ul>
        <div class="flex justify-end"><button class="btn-primary" :disabled="envoi"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <span x-text="envoi ? 'Lecture en cours…' : 'Importer'"></span></button></div>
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
<?php /**PATH /var/www/resources/views/compta/_import-releve.blade.php ENDPATH**/ ?>