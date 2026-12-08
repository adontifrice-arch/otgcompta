
<?php
    $vente = $type === 'sven';
    [$an, $t] = \App\Services\Exports\FichierDgi::trimestre($periode);
    $cases = fn ($s, $n) => '<span class="cases" dir="ltr">'.collect(mb_str_split(str_pad((string) $s, $n)))->map(fn ($c) => '<span class="bx">'.e(trim($c)).'</span>')->implode('').'</span>';
    preg_match('/\b(\d{4})\b(?!.*\b\d{4}\b)/', (string) ($d->champs['adresse'] ?? ''), $cp);
    $dn = fn ($v) => number_format((float) $v, 3, ',', ' ');
    $objet = $vente ? 'قائمة مفصلة في الفواتير التي تم اصدارها بتأجيل توظيف الأداءات على رقم المعاملات'
                    : 'قائمة في أذون التزود و فواتير الشراء بنظام توقيف العمل بالأداء على رقم المعاملات';
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Bordereau de transmission']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Bordereau de transmission']); ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Bordereau de transmission','subtitle' => $client->nom.' · '.\App\Http\Controllers\DeclarationController::SUSPENSION[$type].' · '.\App\Http\Controllers\DeclarationController::libellePeriode($type, $periode),'back' => route('declarations.index', ['type' => $type, 'periode' => $periode])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Bordereau de transmission','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · '.\App\Http\Controllers\DeclarationController::SUSPENSION[$type].' · '.\App\Http\Controllers\DeclarationController::libellePeriode($type, $periode)),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('declarations.index', ['type' => $type, 'periode' => $periode]))]); ?>
        <form class="flex items-end gap-2"><input type="hidden" name="type" value="<?php echo e($type); ?>"><input type="hidden" name="periode" value="<?php echo e($periode); ?>">
            <div><label class="label">Date de transmission</label><input type="date" name="date" value="<?php echo e($date->format('Y-m-d')); ?>" class="input" onchange="this.form.submit()"></div></form>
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
    <div dir="rtl" lang="ar" class="brd mx-auto max-w-3xl bg-white p-8 text-sm shadow-sm print:shadow-none">
        <div class="font-bold">الجمهورية التونسية</div>
        <div class="font-bold">وزارة المالية</div>
        <?php if($vente): ?><div class="mt-1 text-xs font-bold">الإدارة العامة للأداءات</div><?php else: ?><div class="mt-1">المصلحة (1) : <span class="pt"></span></div><?php endif; ?>

        <h1 class="mt-6 text-center text-xl font-bold underline">جدول إحالة على حامل ممغنط</h1>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <div class="max-w-sm font-bold leading-6"><?php echo e($objet); ?></div>
            <div class="flex items-center gap-3"><span>الثلاثية</span><?php echo $cases(str_pad($t, 2, '0', STR_PAD_LEFT), 2); ?><span class="ms-3">السنة</span><?php echo $cases($an, 4); ?></div>
        </div>
        <div class="mt-4 flex items-center gap-3"><span>تاريخ الإحالة</span><span>اليوم</span><?php echo $cases($date->format('d'), 2); ?><span>الشهر</span><?php echo $cases($date->format('m'), 2); ?><span>السنة</span><?php echo $cases($date->format('Y'), 4); ?></div>

        <table class="g mt-4" style="width:auto; margin-inline-start:auto">
            <tr><th>المعرف الجبائي</th><th>رمز الأداء على القيمة المضافة</th><th>رمز الصنف</th></tr>
            <tr><td><?php echo $cases($mf ? $mf['num'].$mf['cle'] : '', 8); ?></td><td><?php echo $cases($mf['tva'] ?? '', 1); ?></td><td><?php echo $cases($mf['cat'] ?? '', 1); ?></td></tr>
        </table>

        <div class="cadre space-y-3">
            <div>الإسم واللقب أو الإسم الاجتماعي : <span class="pt font-semibold" dir="auto"><?php echo e($client->nom); ?></span></div>
            <div>العنوان : <span class="pt" dir="auto"><?php echo e($d->champs['adresse'] ?? ''); ?></span></div>
            <div class="flex items-center gap-3">الترقيم البريدي <?php echo $cases($cp[1] ?? '', 4); ?></div>
            <div class="pt-2">معلومات تتعلق بالحامل :</div>
            <div class="flex flex-wrap items-center gap-8">نوعية الحامل <sup>(1)</sup>
                <span class="flex items-center gap-2">قرص لنظام القراءة بالليزر <?php echo $cases('X', 1); ?></span>
                <span class="flex items-center gap-2">دعائم مغناطيسية للمعالجة الآلية للمعلومات <?php echo $cases('', 1); ?></span></div>
        </div>

        <div class="cadre">
            <table class="g">
                <?php if($vente): ?>
                    <tr><th>عدد الفواتير</th><th>مجموع الثمن بدون اعتبار الأداءات (د)</th><th>مجموع المعلوم الموظف لفائدة صندوق تنمية القدرة التنافسية (د)</th><th>مجموع المعلوم على الاستهلاك (د)</th><th>مجموع الأداء على القيمة المضافة (د)</th></tr>
                    <tr class="font-semibold" dir="ltr"><td><?php echo e($tot['factures']); ?></td><td><?php echo e($dn($tot['ht'])); ?></td><td><?php echo e($dn($tot['fodec'])); ?></td><td><?php echo e($dn($tot['dc'])); ?></td><td><?php echo e($dn($tot['tva'])); ?></td></tr>
                <?php else: ?>
                    <tr><th>عدد أذون التزود</th><th>عدد الفواتير</th><th>مجموع الثمن بدون اعتبار الأداءات<br>(د)</th><th>مجموع الأداء على القيمة المضافة<br>(د)</th></tr>
                    <tr class="font-semibold" dir="ltr"><td><?php echo e($tot['bons']); ?></td><td><?php echo e($tot['factures']); ?></td><td><?php echo e($dn($tot['ht'])); ?></td><td><?php echo e($dn($tot['tva'])); ?></td></tr>
                <?php endif; ?>
            </table>
            <p class="mt-4">إني الممضي أسفله أشهد بصحة المعلومات المتضمنة بهذا الحامل</p>
            <p class="mt-2 ps-24 font-semibold">ختم وإمضاء المصرّح</p>
            <div class="h-16"></div>
        </div>

        <div class="my-5 border-t-2 border-dashed border-black"></div>

        <div class="space-y-3">
            <div class="flex flex-wrap items-center gap-5">وصل تسليم (<?php echo e($vente ? 1 : 2); ?>) :
                <span class="flex items-center gap-1">وقتي <?php echo $cases('', 1); ?></span><span class="flex items-center gap-1">أوّلي <?php echo $cases('', 1); ?></span>
                <span class="flex items-center gap-1">تصحيحي أوّل <?php echo $cases('', 1); ?></span><span class="flex items-center gap-1">تصحيحي ثاني <?php echo $cases('', 1); ?></span>
                <span class="flex items-center gap-1">نهائي <?php echo $cases('', 1); ?></span></div>
            <div><?php echo e($vente ? 'يشهد رئيس مكتب مراقبة الأداءات بـ :' : 'يشهد (3) :'); ?> <span class="pt" style="min-width:26rem"></span></div>
            <div>أنه تسلم من السيد <span class="pt" style="min-width:26rem"></span></div>
            <div class="leading-7">حامل ممغنط يتعلق ب<?php echo e($vente ? 'قائمة مفصلة في الفواتير التي تم اصدارها بتأجيل توظيف الأداءات على رقم المعاملات' : 'قائمة في أذون التزود و فواتير الشراء بنظام توقيف العمل بالأداء على رقم المعاملات'); ?>

                بعنوان الثلاثية <b><?php echo e($t); ?></b> لسنة <b><?php echo e($an); ?></b> ويتعين على المعني بالأمر الاتصال <?php echo e($vente ? 'بمكتب مراقبة الأداءات' : 'بالمصلحة'); ?> يوم <span class="pt" style="min-width:5rem"></span> من شهر <span class="pt" style="min-width:6rem"></span> لإعلامه بمآل الحامل.</div>
            <div class="flex items-center gap-3">بتاريخ <span>اليوم</span><?php echo $cases('', 2); ?><span>الشهر</span><?php echo $cases('', 2); ?><span>السنة</span><?php echo $cases('', 4); ?></div>
            <p class="ps-24 font-semibold"><?php echo e($vente ? 'ختم وإمضاء رئيس المكتب' : 'ختم وإمضاء المصلحة (1)'); ?></p>
            <div class="h-14"></div>
        </div>

        <ol class="mt-4 list-none space-y-0.5 border-t border-black pt-2 text-xs">
            <?php if($vente): ?>
                <li>(1) ضع (X) في القسيمة المناسبة</li>
            <?php else: ?>
                <li>(1) إدارة المؤسسات الكبرى أو مكتب مراقبة الأداءات المختص ترابيا</li>
                <li>(2) ضع (X) في الخانة المناسبة</li>
                <li>(3) مدير إدارة المؤسسات الكبرى أو رئيس مكتب مراقبة الأداءات المختص ترابيا</li>
            <?php endif; ?>
        </ol>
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
<?php /**PATH /var/www/resources/views/declarations/bordereau.blade.php ENDPATH**/ ?>