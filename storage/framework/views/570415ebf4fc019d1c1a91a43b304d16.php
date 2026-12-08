
<?php
    $P = \App\Services\DeclarationAcompte::class;
    $f = $d->champs ?? []; $C = $P::calcul($f); [$an, $num] = $P::periode($periode);
    $mf = \App\Services\Exports\FichierDgi::matricule($client->matricule_fiscal);
    preg_match('/\b(\d{4})\b(?!.*\b\d{4}\b)/', (string) $client->adresse, $cp);
    $cases = fn ($s, $n) => '<span class="cases" dir="ltr">'.collect(mb_str_split(str_pad((string) $s, $n)))->map(fn ($c) => '<span class="bx">'.e(trim($c)).'</span>')->implode('').'</span>';
    $dn = fn ($x) => (float) $x ? number_format((float) $x, 3, ',', ' ') : '';
    $v = fn ($k) => (float) ($f[$k] ?? 0);
    $rp = fn ($x) => ! (float) $x ? '' : ((float) $x < 0 ? 'خ' : 'ر');
    $ligne = fn ($lib, $x, $box = null, $gras = false) => '<tr><td class="lib'.($gras ? ' font-bold' : '').'">'.$lib.($box !== null ? ' &nbsp; '.$cases($box, 1) : '').'</td><td class="mt">'.$dn($x).'</td></tr>';
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'التصريح بالقسط الاحتياطي']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'التصريح بالقسط الاحتياطي']); ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Formulaire officiel en arabe','subtitle' => $client->nom.' · '.$P::libelle($periode),'back' => route('declarations.index', ['type' => 'acp', 'periode' => $periode])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Formulaire officiel en arabe','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · '.$P::libelle($periode)),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('declarations.index', ['type' => 'acp', 'periode' => $periode]))]); ?>
        <a href="<?php echo e(route('declarations.print', ['type' => 'acp', 'periode' => $periode])); ?>" class="btn-secondary">Version française</a>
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
<?php endif; ?> Imprimer / PDF</button> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?></div>
    <?php echo $__env->make('declarations._style_ar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('declarations._style_ar_formulaire', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div dir="rtl" lang="ar" class="brd mx-auto max-w-4xl bg-white p-6 text-sm shadow-sm print:max-w-none print:p-0 print:shadow-none">
        <div class="text-base font-bold leading-7">الجمهورية التونسية<br>وزارة المالية<br>الإدارة العامة للأداءات</div>
        <h1 class="mt-2 text-center text-2xl font-bold">التصريح بالقسط الاحتياطي</h1>
        <div class="mt-5 flex flex-wrap items-center justify-between gap-6 font-bold">
            <span>رمز التصريح <sup>(1)</sup> <?php echo $cases($f['acte'] ?? '0', 1); ?></span>
            <span>القسط <sup>(2)</sup> <?php echo $cases($num, 1); ?></span>
            <span>سنة <?php echo $cases($an, 4); ?></span>
        </div>
        <table class="g mt-4"><tr><th>رقم السجل التجاري</th><th>المعرف الجبائي</th><th>رمز الأداء على القيمة المضافة</th><th>رمز الصنف</th></tr>
            <tr><td dir="ltr"><?php echo $cases($f['rc'] ?? '', max(10, mb_strlen($f['rc'] ?? ''))); ?></td><td><?php echo $cases($mf ? $mf['num'].$mf['cle'] : '', 8); ?></td><td><?php echo $cases($mf['tva'] ?? '', 1); ?></td><td><?php echo $cases($mf['cat'] ?? '', 1); ?></td></tr></table>
        <div class="cadre space-y-3">
            <div class="font-bold">الاسم واللقب أو الاسم الاجتماعي : <span class="pt font-normal" dir="auto" style="min-width:28rem"><?php echo e($client->nom); ?></span></div>
            <div class="flex flex-wrap items-center gap-3 font-bold">العنوان أو المقر الاجتماعي: <span class="pt font-normal" dir="auto" style="min-width:24rem"><?php echo e($client->adresse); ?></span> الترقيم البريدي <?php echo $cases($cp[1] ?? '', 4); ?></div>
            <div class="font-bold">النشاط : <span class="pt font-normal" dir="auto" style="min-width:28rem"><?php echo e($f['activite'] ?? $client->paie_activite); ?></span></div>
        </div>

        <h2 class="mt-5 text-center font-bold">احتساب القسط الاحتياطي</h2>
        <table class="g mt-2"><thead><tr><th>أساس احتساب القسط الاحتياطي</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $ligne('قاعدة احتساب الضريبة على الدخل أو الضريبة على الشركات بعنوان مداخيل أو أرباح السنة الفارطة &nbsp; ر: ربح &nbsp; خ: خسارة', abs($v('base')), $rp($v('base'))); ?>

            <?php echo $ligne('القيمة الزائدة <sup>(3)</sup>', $v('pv')); ?>

            <?php echo $ligne('القيمة الناقصة <sup>(3)</sup>', $v('mv')); ?>

            <?php echo $ligne('قاعدة احتساب الضريبة النظرية قاعدة احتساب الأقساط الاحتياطية <sup>(4)</sup> &nbsp; ر: ربح &nbsp; خ: خسارة', abs($C['base_th']), $rp($C['base_th'])); ?>

            <?php echo $ligne('الضريبة النظرية قاعدة احتساب الأقساط الاحتياطية <sup>(5)</sup>', $C['impot_th']); ?>

            <?php echo $ligne('30% من الضريبة النظرية (I)', $C['I'], null, true); ?>

            <tr><td class="lib font-bold">الخصم من المورد والأقساط والفوائض والتسبقات القابلة للطرح : (II)</td><td class="mt"><?php echo e($dn($C['II'])); ?></td></tr>
            <?php $__currentLoopData = ['exc_annuel' => 'فائض الضريبة الناتج عن التصريح بعنوان مداخيل أو أرباح السنة الفارطة', 'rs' => 'المبالغ المخصومة من المورد <sup>(6)</sup>', 'av_imp' => 'التسبقة بنسبة 10% على المنتجات الموردة',
                'av_1pc' => 'التسبقة بنسبة 1% الموظفة على بيوعات المؤسسات الصناعية ومؤسسات تجارة الجملة إلى الأشخاص الطبيعيين الخاضعين للضريبة على الدخل على أساس قاعدة تقديرية في صنف أرباح المهن غير التجارية',
                'exc_prec' => 'فائض القسط الاحتياطي السابق', 'paye' => 'مبلغ القسط المدفوع <sup>(7)</sup>']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td class="lib" style="padding-inline-start:1.2rem">- <?php echo $l; ?></td><td class="mt"><?php echo e($dn($v($k))); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo $ligne('الباقي ( II - I = III ): &nbsp; (ب) مستوجب أو (ف) فائض', abs($C['III']), $C['III'] >= 0 ? 'ب' : 'ف', true); ?>

            <?php echo $ligne('الخطايا', $C['penalites']); ?>

        </tbody><tfoot><tr><td>المجمـــــــوع</td><td class="mt"><?php echo e($dn($C['tot'])); ?></td></tr></tfoot></table>
        <div class="mt-2 text-[10px] leading-4">(1) 0 : تلقائي - 1: تسوية - 2: تصحيح - 3 : توظيف إجباري. (2) ضع 1 : القسط الأول- 2 : القسط الثاني - 3 : القسط الثالث.
            (3) الناتجة عن التفويت في الأصول الثابتة المادية و الأصول الثابتة غير المادية وفي محفظة السندات. (4) قاعدة احتساب الضريبة النظرية = قاعدة احتساب الضريبة + القيمة الناقصة - القيمة الزائدة.
            (5) لا يمكن أن تقل الضريبة المحتسبة عن الحد الأدنى للضريبة. (6) أرفق التصريح بقائمة مفصلة في المبالغ المخصومة من المورد. (7) في صورة إيداع تصريح تصحيحي فقط.</div>
        <div class="saut"></div>
        <?php echo $__env->make('declarations._paiement_ar', ['cases' => $cases], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
<?php /**PATH /var/www/resources/views/declarations/acompte_ar.blade.php ENDPATH**/ ?>