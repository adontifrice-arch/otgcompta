<?php $devis = $f->estDevis(); [$sl, $sc] = $f->statutLibelle(); $c = $f->client; ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => ($devis ? 'Devis ' : 'Facture ').$f->numero]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($devis ? 'Devis ' : 'Facture ').$f->numero)]); ?>
    <div class="no-print">
        <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => ($devis ? 'Devis ' : 'Facture ').$f->numero,'back' => route('factures.index', ['type' => $f->type])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($devis ? 'Devis ' : 'Facture ').$f->numero),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('factures.index', ['type' => $f->type]))]); ?>
            <span class="badge-<?php echo e($sc); ?>"><?php echo e($sl); ?></span>
            <?php if($devis && $f->statut !== 3): ?><form method="POST" action="<?php echo e(route('factures.convertir', $f)); ?>"><?php echo csrf_field(); ?><button class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'invoice','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'invoice','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Transformer en facture</button></form><?php endif; ?>
            <?php if (! ($f->teifVerrouillee())): ?><a href="<?php echo e(route('factures.edit', $f)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Modifier</a><?php endif; ?>
            <button onclick="window.print()" class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Imprimer / PDF</button>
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
        <?php if (! ($devis)): ?>
            <?php $anom = \App\Services\ElFatoora\Teif::anomalies($f); [$tl, $tc] = \App\Models\Facture::STATUTS_TEIF[$f->teif_statut] ?? ['Non transmise', 'gray']; ?>
            <div class="card mb-6">
                <div class="card-h flex flex-wrap items-center justify-between gap-3">
                    <h2 class="card-t">Facture électronique (El Fatoora) <span class="badge-<?php echo e($tc); ?> ml-2"><?php echo e($tl); ?></span></h2>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo e(route('factures.teif', $f)); ?>" class="btn-secondary" title="XML TEIF non signé, contrôlé avec le schéma officiel"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> XML TEIF</a>
                        <?php if($f->teif_fichier): ?><a href="<?php echo e(route('factures.teif.signe', $f)); ?>" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> XML <?php echo e($f->teif_statut === 'validee' ? 'validé TTN' : 'signé'); ?></a><?php endif; ?>
                        <?php if(! $anom && in_array($f->teif_statut, [null, 'signee', 'rejetee'], true)): ?>
                            <form method="POST" action="<?php echo e(route('factures.teif.signer', $f)); ?>"><?php echo csrf_field(); ?><button class="btn-secondary"><?php echo e($f->teif_statut ? 'Signer de nouveau' : 'Signer'); ?></button></form>
                        <?php endif; ?>
                        <?php if(in_array($f->teif_statut, ['signee', 'rejetee'], true)): ?>
                            <form method="POST" action="<?php echo e(route('factures.teif.deposer', $f)); ?>" onsubmit="return confirm('Déposer la facture <?php echo e($f->numero); ?> sur El Fatoora ? Une fois déposée, elle ne pourra plus être modifiée.')"><?php echo csrf_field(); ?><button class="btn-primary">Déposer sur El Fatoora</button></form>
                        <?php endif; ?>
                        <?php if($f->teif_statut === 'deposee'): ?>
                            <form method="POST" action="<?php echo e(route('factures.teif.consulter', $f)); ?>"><?php echo csrf_field(); ?><button class="btn-primary">Consulter le traitement</button></form>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-b space-y-2 text-sm">
                    <?php $__currentLoopData = $anom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p class="text-rose-600">• <?php echo e($a); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($f->teif_signe_le): ?><p class="text-slate-500">Signée le <?php echo e($f->teif_signe_le->format('d/m/Y à H:i')); ?><?php if($f->teif_depose_le): ?> · déposée le <?php echo e($f->teif_depose_le->format('d/m/Y à H:i')); ?><?php endif; ?></p><?php endif; ?>
                    <?php if($f->teif_reference): ?><p>Référence TTN : <span class="font-mono font-semibold"><?php echo e($f->teif_reference); ?></span></p><?php endif; ?>
                    <?php if($f->teif_message): ?><p class="whitespace-pre-line <?php echo e($f->teif_statut === 'rejetee' ? 'text-rose-600' : 'text-slate-500'); ?>"><?php echo e($f->teif_message); ?></p><?php endif; ?>
                    <?php if(! $anom && ! $f->teif_statut): ?><p class="text-slate-500">Signez la facture avec le certificat du cabinet, puis déposez-la : El Fatoora attribue une référence unique et un cachet (QR code) imprimés sur la facture.</p><?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php if (isset($component)) { $__componentOriginalc147cf7bf39a378c56a69080116d74bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc147cf7bf39a378c56a69080116d74bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doc-sheet','data' => ['titre' => $devis ? 'DEVIS' : 'FACTURE','numero' => $f->numero,'sig' => $devis ? 'Bon pour accord (date et signature du client)' : 'Signature du client']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doc-sheet'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titre' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($devis ? 'DEVIS' : 'FACTURE'),'numero' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($f->numero),'sig' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($devis ? 'Bon pour accord (date et signature du client)' : 'Signature du client')]); ?>
        <div class="grid grid-cols-2 gap-8">
            <div>
                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400"><?php echo e($devis ? 'Destinataire' : 'Facturé à'); ?></div>
                <div class="mt-1 text-base font-bold"><?php echo e($c->nom); ?></div>
                <?php if($c->adresse): ?><div class="text-slate-600"><?php echo e($c->adresse); ?></div><?php endif; ?>
                <?php if($c->matricule_fiscal): ?><div class="text-slate-600">Matricule fiscal : <?php echo e($c->matricule_fiscal); ?></div><?php endif; ?>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Dates</div>
                <div class="mt-1">Date : <?php echo e(dfr($f->date)); ?></div>
                <?php if($f->echeance): ?><div><?php echo e($devis ? 'Valable jusqu’au' : 'Échéance'); ?> : <?php echo e(dfr($f->echeance)); ?></div><?php endif; ?>
            </div>
        </div>
        <table class="mt-8 w-full">
            <thead><tr class="bg-slate-100 text-left text-xs uppercase tracking-wide text-slate-600"><th class="px-3 py-2">Désignation</th><th class="px-3 py-2 text-right">Qté</th><th class="px-3 py-2 text-right">PU HT</th><th class="px-3 py-2 text-right">Total HT</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $f->lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="border-b border-slate-200"><td class="px-3 py-2.5"><?php echo e($l->designation); ?></td><td class="px-3 py-2.5 text-right font-mono"><?php echo e(rtrim(rtrim(number_format($l->quantite, 3, ',', ' '), '0'), ',')); ?></td><td class="px-3 py-2.5 text-right font-mono"><?php echo e(tnd($l->prix_unitaire, false)); ?></td><td class="px-3 py-2.5 text-right font-mono"><?php echo e(tnd($l->total, false)); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div class="mt-6 ml-auto w-72 space-y-1.5">
            <div class="flex justify-between"><span>Total HT</span><span class="font-mono"><?php echo e(tnd($t['ht'])); ?></span></div>
            <div class="flex justify-between"><span>TVA (<?php echo e(rtrim(rtrim($f->tva_taux, '0'), '.')); ?> %)</span><span class="font-mono"><?php echo e(tnd($t['tva'])); ?></span></div>
            <?php if($t['timbre'] > 0): ?><div class="flex justify-between"><span>Droit de timbre</span><span class="font-mono"><?php echo e(tnd($t['timbre'])); ?></span></div><?php endif; ?>
            <div class="flex justify-between border-t-2 border-slate-800 pt-2 text-base font-bold"><span>Total TTC</span><span class="font-mono"><?php echo e(tnd($t['ttc'])); ?></span></div>
        </div>
        <?php if($f->notes): ?><div class="mt-6 whitespace-pre-line text-xs text-slate-600"><?php echo e($f->notes); ?></div><?php endif; ?>
        <?php if(!$devis && $f->teif_reference): ?>
            <div class="mt-6 flex items-center gap-4 rounded-lg border border-slate-200 p-3 text-xs">
                <?php if($f->teif_qr): ?><img src="data:image/png;base64,<?php echo e($f->teif_qr); ?>" alt="Cachet électronique TTN" class="h-24 w-24"><?php endif; ?>
                <div>Copie de la facture électronique enregistrée chez TTN sous la référence :<div class="mt-1 font-mono text-sm font-semibold"><?php echo e($f->teif_reference); ?></div></div>
            </div>
        <?php endif; ?>
        <?php if(!$devis && ($cab['banque'] || $cab['rib'] || $cab['iban'])): ?>
            <div class="mt-8 rounded-lg bg-slate-50 p-4 text-xs">
                <div class="mb-1 font-semibold">Coordonnées bancaires</div>
                <?php $__currentLoopData = ['banque' => 'Banque', 'titulaire' => 'Titulaire', 'rib' => 'RIB', 'iban' => 'IBAN', 'bic' => 'BIC']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if($cab[$k]): ?><div><?php echo e($l); ?> : <?php echo e($cab[$k]); ?></div><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc147cf7bf39a378c56a69080116d74bc)): ?>
<?php $attributes = $__attributesOriginalc147cf7bf39a378c56a69080116d74bc; ?>
<?php unset($__attributesOriginalc147cf7bf39a378c56a69080116d74bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc147cf7bf39a378c56a69080116d74bc)): ?>
<?php $component = $__componentOriginalc147cf7bf39a378c56a69080116d74bc; ?>
<?php unset($__componentOriginalc147cf7bf39a378c56a69080116d74bc); ?>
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
<?php /**PATH /var/www/resources/views/factures/show.blade.php ENDPATH**/ ?>