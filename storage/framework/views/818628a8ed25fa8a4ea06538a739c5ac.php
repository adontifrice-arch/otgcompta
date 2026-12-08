
<?php
    [$an, $t] = \App\Services\Exports\FichierDgi::trimestre($periode);
    $cases = fn ($s, $n) => '<span class="cases" dir="ltr">'.collect(mb_str_split(str_pad((string) $s, $n)))->map(fn ($c) => '<span class="bx">'.e(trim($c)).'</span>')->implode('').'</span>';
    preg_match('/\b(\d{4})\b(?!.*\b\d{4}\b)/', (string) ($d->champs['adresse'] ?? ''), $cp);
    $dn = fn ($v) => (float) $v ? number_format((float) $v, 3, ',', ' ') : '';
    $pc = fn ($v) => (float) $v ? str_replace('.', ',', (string) (float) $v).' %' : '';
    $titre = 'قائمة مفصلة في الفواتير التي تم اصدارها بتأجيل توظيف الأداءات على رقم المعاملات';
    $L = $d->annexes['l'] ?? [];
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Liste détaillée des factures en suspension']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Liste détaillée des factures en suspension']); ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Liste détaillée des factures émises en suspension','subtitle' => $client->nom.' · '.\App\Http\Controllers\DeclarationController::libellePeriode('sven', $periode),'back' => route('declarations.index', ['type' => 'sven', 'periode' => $periode])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Liste détaillée des factures émises en suspension','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · '.\App\Http\Controllers\DeclarationController::libellePeriode('sven', $periode)),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('declarations.index', ['type' => 'sven', 'periode' => $periode]))]); ?>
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
    <style>@media print { @page { size: A4 landscape; margin: 10mm; } } .brd table.l th, .brd table.l td { font-size: 11px; padding: .25rem .3rem; }</style>
    <div dir="rtl" lang="ar" class="brd mx-auto bg-white p-6 text-sm shadow-sm print:shadow-none">
        <div class="flex items-start justify-between">
            <div class="text-xs font-bold leading-5">الجمهورية التونسية<br>وزارة المالية<br>الإدارة العامة للأداءات</div>
            <h1 class="text-center text-lg font-bold leading-7">قائمة مفصلة في الفواتير التي تم اصدارها<br>بتأجيل توظيف الأداءات على رقم المعاملات</h1>
            <div class="w-40"></div>
        </div>
        <div class="mt-3 flex items-center justify-center gap-3"><span>الثلاثية</span><?php echo $cases($t, 1); ?><span class="ms-4">السنة</span><?php echo $cases($an, 4); ?></div>
        <table class="g mx-auto mt-3" style="width:auto">
            <tr><th>المعرف الجبائي</th><th>رمز الأداء على القيمة المضافة</th><th>رمز الصنف</th></tr>
            <tr><td><?php echo $cases($mf ? $mf['num'].$mf['cle'] : '', 8); ?></td><td><?php echo $cases($mf['tva'] ?? '', 1); ?></td><td><?php echo $cases($mf['cat'] ?? '', 1); ?></td></tr>
        </table>
        <div class="mt-3 space-y-1.5">
            <div><b>الاسم واللقب أو الاسم الاجتماعي :</b> <span class="pt" dir="auto"><?php echo e($client->nom); ?></span></div>
            <div class="flex flex-wrap items-center gap-3"><b>العنوان أو المقر الاجتماعي :</b> <span class="pt" dir="auto" style="min-width:24rem"><?php echo e($d->champs['adresse'] ?? ''); ?></span><b>الترقيم البريدي</b> <?php echo $cases($cp[1] ?? '', 4); ?></div>
            <div><b>النشاط :</b> <span class="pt" dir="auto"><?php echo e($d->champs['activite'] ?? ''); ?></span></div>
        </div>

        <table class="g l mt-4">
            <thead>
                <tr><th rowspan="3">العدد<br>الرتبي</th><th colspan="2">الفاتورة</th><th colspan="4">معلومات خاصّة بالحريف</th><th colspan="2">القرار الإداري المتعلّق<br>بعملية البيع</th><th colspan="7">عملية البيع بتأجيل توظيف الأداء</th></tr>
                <tr><th rowspan="2">الرقم</th><th rowspan="2">التاريخ</th><th colspan="2">المعرف الجبائي أو رقم بطاقة التعريف الوطنية أو بطاقة الإقامة بالنسبة إلى الأجانب أو معرف آخر</th>
                    <th rowspan="2">الإسم واللقب أو الإسم الإجتماعي</th><th rowspan="2">العنوان</th><th rowspan="2">العدد</th><th rowspan="2">التاريخ</th>
                    <th rowspan="2">الثمن بدون اعتبار الأداء (د)</th><th colspan="2">المعلوم الموظف لفائدة صندوق تنمية القدرة التنافسية</th><th colspan="2">المعلوم على الاستهلاك</th><th colspan="2">الأداء على القيمة المضافة</th></tr>
                <tr><th>الرمز (1)</th><th>المعرف</th><th>النسبة</th><th>مبلغ الأداء (د)</th><th>النسبة</th><th>مبلغ الأداء (د)</th><th>النسبة</th><th>مبلغ الأداء (د)</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $L; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($i + 1); ?></td><td dir="ltr"><?php echo e($l['fac']); ?></td><td dir="ltr"><?php echo e(dfr($l['fac_date'])); ?></td><td><?php echo e($l['idk'] ?? ''); ?></td><td dir="ltr"><?php echo e($l['id'] ?? ''); ?></td>
                        <td dir="auto"><?php echo e($l['nom']); ?></td><td dir="auto"><?php echo e($l['adr'] ?? ''); ?></td><td dir="ltr"><?php echo e($l['att'] ?? ''); ?></td><td dir="ltr"><?php echo e(!empty($l['att_date']) ? dfr($l['att_date']) : ''); ?></td>
                        <td dir="ltr"><?php echo e($dn($l['ht'])); ?></td><td dir="ltr"><?php echo e($pc($l['fodec_taux'] ?? 0)); ?></td><td dir="ltr"><?php echo e($dn($l['fodec'] ?? 0)); ?></td><td dir="ltr"><?php echo e($pc($l['dc_taux'] ?? 0)); ?></td><td dir="ltr"><?php echo e($dn($l['dc'] ?? 0)); ?></td>
                        <td dir="ltr"><?php echo e($pc($l['taux'] ?? 0)); ?></td><td dir="ltr"><?php echo e($dn($l['tva'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="16" class="h-24">—</td></tr>
                <?php endif; ?>
            </tbody>
            <tfoot><tr class="font-semibold"><td colspan="9">المجمــــوع</td><td dir="ltr"><?php echo e($dn($tot['ht'])); ?></td><td></td><td dir="ltr"><?php echo e($dn($tot['fodec'])); ?></td><td></td><td dir="ltr"><?php echo e($dn($tot['dc'])); ?></td><td></td><td dir="ltr"><?php echo e($dn($tot['tva'])); ?></td></tr></tfoot>
        </table>
        <div class="mt-2 text-[11px] leading-5">(1) الرمــز : 1 – المعرف الجبائي بالنسبة إلى الشركات والأشخاص الطبيعيين الذين يتعاطون نشاطا تجاريا أو صناعيا أو إسداء خدمات أو حرفيا أو نشاط غير تجاري.
            2 – بطاقة التعريف الوطنية بالنسبة إلى الأشخاص الطبيعيين غير المعرّفين بمعرف جبائي. 3 – بطاقة الإقامة للأجانب. 4 – معرف الأشخاص غير المقيمين أو غير المستقرين بالبلاد التونسية إن وجد.</div>

        
        <div class="saut mx-auto max-w-3xl pt-6">
            <div class="font-bold">الجمهورية التونسية</div><div class="font-bold">وزارة المـــالية</div>
            <div class="mt-1">مكتب مراقبة الأداءات بـ <span class="pt"></span></div>
            <div class="mt-3 flex items-center gap-3">الرمز <?php echo $cases('', 2); ?></div>
            <h2 class="mt-4 text-center text-lg font-bold leading-7">وصل إيداع في قائمة مفصلة في الفواتير التي تمّ<br>إصدارها بتأجيل توظيف الأداءات على رقم المعاملات</h2>
            <div class="mt-4 flex items-center gap-3"><span>الثلاثية</span><?php echo $cases($t, 1); ?><span class="ms-4">السنة</span><?php echo $cases($an, 4); ?></div>
            <div class="mt-3 flex items-center gap-3">تاريخ إيداع القائمة : <span>اليوم</span><?php echo $cases('', 2); ?><span>الشهر</span><?php echo $cases('', 2); ?><span>السنة</span><?php echo $cases('', 4); ?></div>
            <table class="g mt-3" style="width:auto; margin-inline-start:auto">
                <tr><th>المعرف الجبائي</th><th>رمز الأداء على القيمة المضافة</th><th>رمز الصنف</th></tr>
                <tr><td><?php echo $cases($mf ? $mf['num'].$mf['cle'] : '', 8); ?></td><td><?php echo $cases($mf['tva'] ?? '', 1); ?></td><td><?php echo $cases($mf['cat'] ?? '', 1); ?></td></tr>
            </table>
            <div class="cadre space-y-3">
                <div>الاسم واللقب أو الاسم الاجتمـــاعي : <span class="pt font-semibold" dir="auto"><?php echo e($client->nom); ?></span></div>
                <div>العنوان : <span class="pt" dir="auto"><?php echo e($d->champs['adresse'] ?? ''); ?></span></div>
                <div class="flex items-center gap-3">الترقيم البريدي <?php echo $cases($cp[1] ?? '', 4); ?></div>
            </div>
            <div class="cadre">
                <table class="g">
                    <tr><th>عدد الفواتير</th><th>مجموع الثمن بدون اعتبار الأداءات (د)</th><th>مجموع المعلوم الموظف لفائدة صندوق تنمية القدرة التنافسية (د)</th><th>مجموع المعلوم على الاستهلاك (د)</th><th>مجموع الأداء على القيمة المضافة (د)</th></tr>
                    <tr class="font-semibold" dir="ltr"><td><?php echo e($tot['factures']); ?></td><td><?php echo e(number_format($tot['ht'], 3, ',', ' ')); ?></td><td><?php echo e(number_format($tot['fodec'], 3, ',', ' ')); ?></td><td><?php echo e(number_format($tot['dc'], 3, ',', ' ')); ?></td><td><?php echo e(number_format($tot['tva'], 3, ',', ' ')); ?></td></tr>
                </table>
                <p class="mt-4">إني الممضي أسفله أشهد بصحة المعلومات المتضمنة بهذه القائمة.</p>
                <p class="mt-2 ps-24 font-semibold">ختم وإمضاء المصرّح</p>
                <div class="h-14"></div>
            </div>
            <div class="cadre space-y-3">
                <div class="text-center font-bold">خاص بالإدارة</div>
                <div>يشهد رئيس مكتب مراقبة الأداءات بـ : <span class="pt" style="min-width:24rem"></span></div>
                <div>أنه تسلم من السيد <span class="pt" style="min-width:24rem"></span></div>
                <div><?php echo e($titre); ?> للثلاثية <b><?php echo e($t); ?></b> لسنة <b><?php echo e($an); ?></b></div>
                <div class="flex items-center gap-3"><span>اليوم</span><?php echo $cases('', 2); ?><span>الشهر</span><?php echo $cases('', 2); ?><span>السنة</span><?php echo $cases('', 4); ?></div>
                <p class="ps-24 font-semibold">ختم وإمضاء رئيس المكتب</p>
                <div class="h-12"></div>
            </div>
        </div>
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
<?php /**PATH /var/www/resources/views/declarations/liste_factures.blade.php ENDPATH**/ ?>