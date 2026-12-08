
<?php
    $d = $x['stc'] ?? [];
    $motifs = \App\Models\Salarie::MOTIFS_SORTIE;
    $lignes = array_values(array_filter(\App\Services\PaieCalc::lignesBulletin($x, \App\Services\PaieCalc::parametres($client)), fn ($l) => ($l[2] ?? 0) !== 2));
    $ville = trim((string) (($client->paie_config ?? [])['ville'] ?? '')) ?: '……………';
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Quittance STC — '.$x['nom']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Quittance STC — '.$x['nom'])]); ?>
    <style>@media print { @page { size: A4 portrait; margin: 18mm; } }</style>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Quittance de solde de tout compte','subtitle' => $x['nom'].' — '.$paie->libelle(),'back' => route('paie.index', ['tab' => 'stc', 'stc' => $paie->id, 'mois' => $paie->mois])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Quittance de solde de tout compte','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($x['nom'].' — '.$paie->libelle()),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.index', ['tab' => 'stc', 'stc' => $paie->id, 'mois' => $paie->mois]))]); ?>
        <span class="self-center text-xs text-slate-500">Cliquez dans le texte pour le retoucher avant l’impression.</span>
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
<?php endif; ?> Imprimer</button>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?></div>
    <?php if (isset($component)) { $__componentOriginalc147cf7bf39a378c56a69080116d74bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc147cf7bf39a378c56a69080116d74bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doc-sheet','data' => ['titre' => 'REÇU POUR SOLDE DE TOUT COMPTE','numero' => null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doc-sheet'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titre' => 'REÇU POUR SOLDE DE TOUT COMPTE','numero' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(null)]); ?>
        <div contenteditable="true" class="space-y-4 text-sm leading-relaxed outline-none">
            <p>Je soussigné(e) <b><?php echo e($x['nom']); ?></b>, titulaire de la CIN n° <b><?php echo e($x['cin'] ?: '……………'); ?></b><?php echo e($s?->adresse ? ', demeurant '.$s->adresse.($s->ville ? ' '.$s->ville : '') : ''); ?>,
                ayant occupé l’emploi de <b><?php echo e($x['poste'] ?: '……………'); ?></b> au sein de <b><?php echo e($client->nom); ?></b><?php echo e($client->adresse ? ', '.$client->adresse : ''); ?>

                <?php if($s?->date_embauche): ?> du <?php echo e($s->date_embauche->format('d/m/Y')); ?><?php endif; ?> <?php if(! empty($d['date_sortie'])): ?> au <?php echo e($d['date_sortie']); ?><?php endif; ?><?php echo e(! empty($d['motif']) ? ' (motif : '.mb_strtolower($motifs[$d['motif']] ?? $d['motif']).')' : ''); ?>,</p>
            <p>reconnais avoir reçu de mon employeur la somme nette de <b><?php echo e(tnd($x['net'])); ?></b> pour solde de tout compte, en paiement de :</p>
            <table class="w-full border border-slate-300">
                <?php $__currentLoopData = $lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b border-slate-200 <?php echo e(($l[2] ?? 0) === 1 ? 'bg-slate-50 font-bold' : ''); ?>"><td class="px-3 py-1.5"><?php echo e($l[0]); ?></td><td class="px-3 py-1.5 text-right font-mono"><?php echo e(tnd($l[1], false)); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
            <p>Ce paiement a été effectué par <?php echo e(\App\Models\Salarie::MODES[$s?->mode_paiement ?? 'virement'] ?? 'virement'); ?><?php echo e(($s?->mode_paiement ?? 'virement') === 'virement' && $s?->rib ? ' sur le compte n° '.$s->rib : ''); ?>.</p>
            <p>Le présent reçu est établi en double exemplaire, dont un m’a été remis. Il peut être dénoncé dans les délais prévus par la législation du travail en vigueur.</p>
            <p>Fait à <?php echo e($ville); ?>, le <?php echo e(now()->format('d/m/Y')); ?>.</p>
            <div class="grid grid-cols-2 gap-8 pt-6">
                <div><div class="font-semibold">Pour l’employeur</div><div class="text-xs text-slate-500">signature et cachet</div><div class="h-20"></div></div>
                <div><div class="font-semibold">Le salarié</div><div class="text-xs text-slate-500">mention manuscrite « Pour solde de tout compte » et signature</div><div class="h-20"></div></div>
            </div>
        </div>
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
<?php /**PATH /var/www/resources/views/paie/quittance.blade.php ENDPATH**/ ?>