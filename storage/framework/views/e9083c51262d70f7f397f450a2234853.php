<?php
    $kc = $client->paie_config ?? [];
    $logoEmp = !empty($kc['afficher_logo']) && !empty($kc['logo']) ? asset('storage/'.$kc['logo']) : null;
    $villeEmp = trim(($kc['code_postal'] ?? '').' '.($kc['ville'] ?? ''));
    $formats = \App\Http\Controllers\PaieController::FORMATS_BULLETIN;
    // A5 double : deux bulletins A5 côte à côte sur une feuille A4 paysage.
    $double = in_array($format, ['a5d', 'a5j', 'a5c', 'a5cin'], true);
    $variante = ['a5j' => 'jours', 'a5c' => 'conge', 'a5cin' => 'cin'][$format] ?? '';
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Bulletins '.$mois]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Bulletins '.$mois)]); ?>
    <?php if($format === 'a5'): ?><style>@media print { @page { size: A5 portrait; margin: 6mm; } }</style><?php endif; ?>
    <?php if($double): ?><style>@media print { @page { size: A4 landscape; margin: 6mm; } }</style><?php endif; ?>
    <?php if($format === 'a5' || $double): ?><style>
        .feuille-a5 { width: 136mm; }
        .feuille-a5d { width: 284mm; border-collapse: collapse; table-layout: fixed; }
        .feuille-a5d > tbody > tr > td { vertical-align: top; padding: 0; }
        .feuille-a5d td.ex { width: 138mm; }
        .feuille-a5d td.coupe { width: 8mm; position: relative; }
        .feuille-a5d td.coupe div { position: absolute; top: 0; bottom: 0; left: 50%; border-left: 0.3mm dotted #000; }
        .feuille-a5d td.coupe span { position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); background: #fff; font-size: 11pt; line-height: 1; color: #444; }
        .apercu-a5 { overflow-x: auto; overflow-y: hidden; }
        @media screen { .feuille-a5, .feuille-a5d { background: #fff; padding: 6mm; box-sizing: content-box; box-shadow: 0 1px 3px rgba(0,0,0,.15); } }
        @media print {
            main { max-width: none !important; padding: 0 !important; margin: 0 !important; }
            .apercu-a5 { overflow: visible; margin: 0 !important; break-inside: avoid; page-break-inside: avoid; }
            .apercu-a5:last-child { break-after: auto; page-break-after: auto; }
            .feuille-a5, .feuille-a5d { margin: 0 !important; }
        }
    </style><?php endif; ?>
    <?php if($format === 'mat'): ?><style>@media print { @page { size: A4 portrait; margin: 8mm; } } .matricielle { font-family: 'Courier New', Courier, monospace; font-size: 10pt; line-height: 1.25; color: #000; }</style><?php endif; ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Bulletins de paie — '.($formats[$format] ?? strtoupper($format)).' — '.($periode ?? mois_fr($mois)),'subtitle' => $client->nom,'back' => route('paie.index', ['mois' => $mois])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Bulletins de paie — '.($formats[$format] ?? strtoupper($format)).' — '.($periode ?? mois_fr($mois))),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('paie.index', ['mois' => $mois]))]); ?>
        <select class="input-sm w-52" onchange="location.href = this.value">
            <?php $__currentLoopData = $formats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e(route('paie.bulletins', ['format' => $f] + request()->except('format'))); ?>" <?php if($f === $format): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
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
<?php endif; ?></div>

    <?php echo $__env->make('paie._alerte_net', ['R' => $R], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if(! count($R)): ?>
        <div class="card"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['title' => 'Aucun bulletin pour cette sélection']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Aucun bulletin pour cette sélection']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></div>
    <?php elseif($double): ?>
        
        <?php $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="apercu-a5 mb-8 break-after-page"><table class="feuille-a5d mx-auto"><tr>
                <td class="ex"><?php echo $__env->make('paie._bulletin_a5', ['x' => $x, 's' => $S[$x['salarie_id']] ?? null, 'variante' => $variante], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                <td class="coupe"><div></div><span>&#9986;</span></td>
                <td class="ex"><?php echo $__env->make('paie._bulletin_a5', ['x' => $x, 's' => $S[$x['salarie_id']] ?? null, 'variante' => $variante], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
            </tr></table></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php elseif($format === 'mat'): ?>
        
        <?php $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $L = 80; $ligne = str_repeat('-', $L);
                $col = fn ($g, $d) => mb_substr($g, 0, $L - mb_strlen($d) - 1).str_repeat(' ', max(1, $L - mb_strlen(mb_substr($g, 0, $L - mb_strlen($d) - 1)) - mb_strlen($d))).$d;
                $txt = [$col(mb_strtoupper($client->nom), 'BULLETIN DE PAIE'), $col('MF '.$client->matricule_fiscal.'  CNSS '.$client->matricule_cnss, mb_strtoupper(($x['_periode'] ?? mois_fr($x['_mois'] ?? $mois)))), $ligne,
                    $col($x['nom'], 'Mat. '.($x['matricule'] ?? '-')), $col((string) $x['poste'], 'CIN '.($x['cin'] ?? '-').'  CNSS '.($x['cnss'] ?? '-')), $ligne];
                foreach (\App\Services\PaieCalc::lignesBulletin($x, $P) as $row) {
                    if (($row[2] ?? 0) === 1) $txt[] = str_repeat(' ', 50).str_repeat('-', 30);
                    $txt[] = $col((($row[2] ?? 0) === 2 ? '  ' : '').$row[0], number_format((float) $row[1], 3, ',', ' '));
                }
                $txt[] = $ligne;
                $txt[] = 'Charges patronales : CNSS '.n3($x['cnssP']).'  TFP '.n3($x['tfp']).'  FOPROLOS '.n3($x['fop']);
            ?>
            <pre class="matricielle mx-auto mb-8 max-w-4xl break-after-page overflow-x-auto bg-white p-4"><?php echo e(implode("\n", $txt)); ?></pre>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php elseif($format === 'a5'): ?>
        <?php $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('paie._alerte_net', ['x' => $x], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="apercu-a5 mb-8 break-after-page"><div class="feuille-a5 mx-auto"><?php echo $__env->make('paie._bulletin_a5', ['x' => $x, 's' => $S[$x['salarie_id']] ?? null, 'variante' => ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <?php $__currentLoopData = $R; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('paie._alerte_net', ['x' => $x], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="mb-8 break-after-page">
        <?php if (isset($component)) { $__componentOriginalc147cf7bf39a378c56a69080116d74bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc147cf7bf39a378c56a69080116d74bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.doc-sheet','data' => ['titre' => 'BULLETIN DE PAIE','numero' => null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('doc-sheet'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titre' => 'BULLETIN DE PAIE','numero' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(null)]); ?>
            <div class="mb-6 grid grid-cols-2 gap-6 rounded-lg bg-slate-50 p-4">
                <div><div class="text-[10px] font-semibold uppercase text-slate-400">Employeur</div><?php if($logoEmp): ?><img src="<?php echo e($logoEmp); ?>" alt="" class="my-1 max-h-12 max-w-40"><?php endif; ?><div class="font-bold"><?php echo e($client->nom); ?></div><div class="text-xs"><?php echo e($client->adresse); ?> <?php echo e($villeEmp); ?></div><div class="text-xs">MF <?php echo e($client->matricule_fiscal); ?> · CNSS <?php echo e($client->matricule_cnss); ?></div></div>
                <div><div class="text-[10px] font-semibold uppercase text-slate-400">Salarié</div><div class="font-bold"><?php echo e($x['nom']); ?></div><div class="text-xs"><?php echo e($x['poste']); ?></div><div class="text-xs">Matricule <?php echo e($x['matricule'] ?? '—'); ?> · CIN <?php echo e($x['cin'] ?? '—'); ?> · CNSS <?php echo e($x['cnss'] ?? '—'); ?></div></div>
            </div>
            <div class="mb-3 text-sm">Période : <b class="capitalize"><?php echo e(($x['_periode'] ?? mois_fr($x['_mois'] ?? $mois))); ?></b></div>
            <table class="w-full text-sm">
                <thead><tr class="bg-slate-100 text-left text-xs uppercase text-slate-600"><th class="px-3 py-2">Rubrique</th><th class="px-3 py-2 text-right">Montant (TND)</th></tr></thead>
                <tbody>
                    <?php $__currentLoopData = \App\Services\PaieCalc::lignesBulletin($x, $P); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-slate-200 <?php echo e(($row[2] ?? 0) === 1 ? 'bg-slate-50 font-bold' : ''); ?> <?php echo e(($row[2] ?? 0) === 2 ? 'text-xs italic text-slate-500' : ''); ?>"><td class="px-3 py-2"><?php echo e($row[0]); ?></td><td class="px-3 py-2 text-right font-mono"><?php echo e(tnd($row[1], false)); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <div class="mt-4 text-xs text-slate-500">Charges patronales : CNSS <?php echo e(tnd($x['cnssP'])); ?> · TFP <?php echo e(tnd($x['tfp'])); ?> · FOPROLOS <?php echo e(tnd($x['fop'])); ?><?php if(! empty($x['etat'])): ?> · quote-part de l’État (contrat Dignité) − <?php echo e(tnd($x['etat'])); ?><?php endif; ?> — coût total employeur <?php echo e(tnd($x['cout'])); ?></div>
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
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php /**PATH /var/www/resources/views/paie/bulletins.blade.php ENDPATH**/ ?>