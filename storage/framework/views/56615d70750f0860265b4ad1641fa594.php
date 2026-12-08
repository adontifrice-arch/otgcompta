
<?php
    $tous = \App\Services\PaieCalc::trier(\App\Models\Salarie::where('client_id', $client->id)->get(), $P['tri'] ?? 'nom');
    $docs = [
        'attestation-travail' => ['Attestation de travail', 'actifs', null, false],
        'attestation-salaire' => ['Attestation de salaire mensuelle', 'actifs', 'mois', false],
        'attestation-salaire-annuelle' => ['Attestation de salaire annuelle', 'actifs', 'dernier', false],
        'certificat-travail' => ['Certificat de travail', 'tous', null, false],
        'certificat-retenue' => ['Certificat de retenue', 'tous', 'annee', false],
        'certificat-retenue-pdf' => ['Certificat de retenue (PDF)', 'tous', 'annee', true],
        'attestation-cnss' => ['Attestation des salaires déclarés à la CNSS', 'tous', 'annee', false],
        'recu-vetements' => ['Reçu de vêtements de travail', 'actifs', 'annee', false],
        'contrat' => ['Contrat de travail', 'tous', null, false],
        'demission' => ['Lettre de démission', 'tous', null, false],
    ];
?>

<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'paie-afficher','title' => 'Afficher un employé']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'paie-afficher','title' => 'Afficher un employé']); ?>
    <div x-data="{ q: '' }" class="space-y-3">
        <input type="search" x-model="q" placeholder="Nom, matricule ou CIN…" class="input" autofocus>
        <div class="max-h-96 overflow-y-auto rounded-lg border border-slate-200 dark:border-slate-800">
            <?php $__empty_1 = true; $__currentLoopData = $tous; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('paie.employes.edit', $x)); ?>" x-show="<?php echo \Illuminate\Support\Js::from(mb_strtolower($x->nomComplet().' '.$x->matricule.' '.$x->cin))->toHtml() ?>.includes(q.toLowerCase())"
                   class="flex items-center justify-between border-b border-slate-100 px-4 py-2 last:border-0 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <span><span class="mr-2 font-mono text-xs text-slate-400"><?php echo e($x->matricule); ?></span><?php echo e($x->nomComplet()); ?> <span class="text-xs text-slate-500"><?php echo e($x->poste); ?></span></span>
                    <?php if (! ($x->estActif())): ?><span class="badge-gray">sorti</span><?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <div class="px-4 py-6 text-center text-sm text-slate-400">Aucun employé.</div> <?php endif; ?>
        </div>
    </div>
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

<?php $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cle => [$titre, $qui, $periode, $pdf]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $liste = $qui === 'actifs' ? $tous->filter->estActif() : $tous; $type = str_replace('-pdf', '', $cle); $groupe = $type === 'certificat-retenue'; ?>
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'paie-rh-'.$cle,'title' => $titre]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('paie-rh-'.$cle),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($titre)]); ?>
        
        <form method="GET" target="_blank" class="space-y-4" x-data="{ s: '' }" :action="s === 'tous' ? <?php echo \Illuminate\Support\Js::from(route('paie.employes.rh-tous', $type))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(route('paie.employes.rh', ['__ID__', $type]))->toHtml() ?>.replace('__ID__', s)">
            <div><label class="label">Employé</label>
                <select x-model="s" class="input" required><option value="">— Choisir —</option><?php if($groupe): ?><option value="tous">Tous les employés</option><?php endif; ?> <?php $__currentLoopData = $liste; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($x->id); ?>"><?php echo e($x->matricule); ?> — <?php echo e($x->nomComplet()); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <?php if($periode === 'annee'): ?><div><label class="label">Année</label><input type="number" name="annee" min="2000" max="2100" value="<?php echo e(substr($mois, 0, 4)); ?>" class="input w-32"></div><?php endif; ?>
            <?php if($periode === 'mois'): ?><div><label class="label">Salaire du mois de</label><input type="month" name="mois" value="<?php echo e($mois); ?>" class="input w-48"></div><?php endif; ?>
            <?php if($periode === 'dernier'): ?><div><label class="label">Dernier salaire connu au mois de</label><input type="month" name="mois" value="<?php echo e($mois); ?>" class="input w-48">
                <p class="mt-1 text-xs text-slate-400">Le salaire annuel est le dernier salaire mensuel multiplié par 12.</p></div><?php endif; ?>
            <?php if($pdf): ?><input type="hidden" name="pdf" value="1"><?php endif; ?>
            <p class="text-xs text-slate-400"><?php if($pdf): ?> Le certificat est téléchargé au format PDF<?php echo e($groupe ? ' (tous les employés : un certificat par page)' : ''); ?>. <?php else: ?> Le document s’ouvre dans un nouvel onglet : le texte peut être retouché avant l’impression. <?php endif; ?></p>
            <div class="flex justify-end"><button class="btn-primary" :disabled="!s"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => ''.e($pdf ? 'download' : 'printer').'','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($pdf ? 'download' : 'printer').'','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($pdf ? 'Télécharger' : 'Afficher'); ?></button></div>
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
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /var/www/resources/views/paie/_employe_menu.blade.php ENDPATH**/ ?>