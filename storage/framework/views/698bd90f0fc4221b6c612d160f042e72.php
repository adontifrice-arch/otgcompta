
<?php
    $A = \App\Services\DeclarationAnnuelle::class;
    $f = $A::champs($d->champs ?? [], $client, (int) $periode); $C = $A::calculIr($f); $imp = $A::impotsIr($f);
    $mf = \App\Services\Exports\FichierDgi::matricule($client->matricule_fiscal);
    preg_match('/\b(\d{4})\b(?!.*\b\d{4}\b)/', (string) $client->adresse, $cp);
    $cases = fn ($s, $n) => '<span class="cases" dir="ltr">'.collect(mb_str_split(str_pad((string) $s, $n)))->map(fn ($c) => '<span class="bx">'.e(trim($c)).'</span>')->implode('').'</span>';
    $jma = fn ($v) => ($x = $v ? \Carbon\Carbon::parse($v) : null) ? '<span>اليوم</span>'.$cases($x->format('d'), 2).'<span>الشهر</span>'.$cases($x->format('m'), 2).'<span>السنة</span>'.$cases($x->format('Y'), 4)
        : '<span>اليوم</span>'.$cases('', 2).'<span>الشهر</span>'.$cases('', 2).'<span>السنة</span>'.$cases('', 4);
    $dn = fn ($x) => (float) $x ? number_format((float) $x, 3, ',', ' ') : '';
    $n = fn ($k) => $A::n($f, $k);
    $X = fn ($b) => $b ? 'X' : '';
    $rp = fn ($v) => $v === null || $v === '' || ! (float) $v ? '' : ((float) $v < 0 ? 'خ' : 'ر');
    $T = fn ($t) => array_values((array) ($f[$t] ?? []));
    // Ligne « libellé | montant », éventuellement avec une case ربح / خسارة
    $L = function ($lib, $v, $n = 0, $res = false, $gras = false) use ($dn, $cases, $rp) {
        $pad = $n ? 'padding-inline-start:'.(1.2 * $n).'rem' : '';
        return '<tr><td class="lib'.($gras ? ' font-bold' : '').'" style="'.$pad.'">'.e($lib).($res ? ' &nbsp; ر = ربح &nbsp; خ = خسارة '.$cases($rp($v), 1) : '').'</td><td class="mt">'.$dn($res ? abs((float) $v) : $v).'</td></tr>';
    };
    $titre = fn ($t, $n = 0) => '<tr><td class="lib font-bold" style="'.($n ? 'padding-inline-start:'.(1.2 * $n).'rem' : '').'">'.e($t).'</td><td></td></tr>';
    $cat = ['bic_r' => $n('bic_res_fiscal') || $n('bic_ca_ttc'), 'bic_q' => $n('bic_qp') || $n('bic_pv'), 'bnc_r' => $n('bnc_res_fiscal') || $n('bnc_ca_ttc'), 'bnc_f' => $n('bnc_rec_ttc') || $n('bnc_rec_loc'), 'bnc_q' => $n('bnc_qp') || $n('bnc_pv'),
        'agr_r' => $n('agr_res_fiscal') || $n('agr_ca_tot'), 'agr_m' => $n('agr_rec'), 'agr_f' => $n('agr_forf'), 'agr_q' => $n('agr_qp') || $n('agr_pv'),
        'fon_r' => $n('fon_res_fiscal') || $n('fon_ca'), 'fon_f' => $n('fon_bati') || $n('fon_nb'), 'fon_q' => $n('fon_qp') || $n('fon_pv'),
        'sal' => (bool) $C['sal'], 'rcm' => $C['rcm'] || $n('rcm_div'), 'aut' => $C['aut'] || $n('jeux'), 'exo' => (bool) $C['exo_tot'], 'ni' => (bool) $C['ni_tot']];
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'التصريح بالضريبة على دخل الأشخاص الطبيعيين']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'التصريح بالضريبة على دخل الأشخاص الطبيعيين']); ?>
    <div class="no-print"><?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Formulaire officiel en arabe','subtitle' => $client->nom.' · revenus '.$periode,'back' => route('declarations.index', ['type' => 'ann', 'periode' => $periode])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Formulaire officiel en arabe','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->nom.' · revenus '.$periode),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('declarations.index', ['type' => 'ann', 'periode' => $periode]))]); ?>
        <a href="<?php echo e(route('declarations.print', ['type' => 'ann', 'periode' => $periode])); ?>" class="btn-secondary">Version française</a>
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

    <div dir="rtl" lang="ar" class="brd mx-auto max-w-5xl bg-white p-6 text-sm shadow-sm print:max-w-none print:p-0 print:shadow-none">
        <div class="flex items-start justify-between">
            <div class="text-xs font-bold leading-5">الجمهورية التونسية<br>وزارة المالية</div>
            <h1 class="text-2xl font-bold" style="color:#9a3412">التصريح بالضريبة على دخل الأشخاص الطبيعيين</h1>
            <div class="text-xs font-bold leading-5">الإدارة العامة للأداءات</div>
        </div>
        <div class="mt-5 flex flex-wrap items-center justify-between gap-6">
            <span>رمز التصريح <sup>(1)</sup> <?php echo $cases($f['acte'] ?? '0', 1); ?></span>
            <span>دخل سنة <sup>(2)</sup> <?php echo $cases($periode, 4); ?></span>
        </div>
        <table class="g mt-3 text-xs">
            <tr><th rowspan="2">المعرف الجبائي</th><th rowspan="2">رمز الأداء على القيمة المضافة (أ.ق. م.)</th><th rowspan="2">رمز الصنف</th><th colspan="3">رقم بطاقة التعريف الوطنية أو رقم بطاقة الإقامة للأجانب أو رقم جواز السفر</th></tr>
            <tr><th>الرمز <sup>(3)</sup></th><th>الرقم</th><th>تاريخ الإصدار</th></tr>
            <tr><td><?php echo $cases($mf ? $mf['num'].$mf['cle'] : '', 8); ?></td><td><?php echo $cases($mf['tva'] ?? '', 1); ?></td><td><?php echo $cases($mf['cat'] ?? '', 1); ?></td>
                <td><?php echo e($f['id_code'] ?? ''); ?></td><td dir="ltr"><?php echo e($f['id_num'] ?? ''); ?></td><td><?php echo e(! empty($f['id_date']) ? dfr($f['id_date']) : ''); ?></td></tr>
        </table>
        <div class="mt-3 space-y-2">
            <div class="flex flex-wrap items-center gap-3 font-bold">تاريخ افتتاح السنة المالية: <?php echo $jma($f['ouv'] ?? null); ?></div>
            <div class="flex flex-wrap items-center gap-3 font-bold">تاريخ ختم السنة المالية: <?php echo $jma($f['clo'] ?? null); ?></div>
        </div>
        <div class="mt-3 font-bold">الضريبة أو المعلوم المدفوع على أساس هذا التصريح <sup>(4)</sup></div>
        <table class="g mt-1"><tr><th>الضريبة على الدخل</th><th>معلوم الزيارة</th><th>المعلوم على صندوق ترغيب الأجراء الذي لم يقع توزيعه</th></tr>
            <tr><?php $__currentLoopData = ['ir', 'visite', 'fonds']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="coche"><span class="bx"><?php echo e($X(in_array($k, $imp, true))); ?></span></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></table>
        <div class="cadre space-y-2">
            <div>الاسم: <span class="pt" dir="auto"><?php echo e($f['prenom'] ?? ''); ?></span> اللقب: <span class="pt" dir="auto"><?php echo e($f['nom'] ?? $client->nom); ?></span></div>
            <div class="font-bold">بالنسبة إلى الأشخاص الطبيعيين من غير المعرفين بمعرف جبائي:</div>
            <div class="flex flex-wrap items-center gap-3">تاريخ الولادة: <?php echo $jma($f['naissance'] ?? null); ?> الجنسية <span class="pt" dir="auto" style="min-width:7rem"><?php echo e($f['nationalite'] ?? ''); ?></span> بلد المنشأ (الولادة) <span class="pt" dir="auto" style="min-width:7rem"><?php echo e($f['pays_naissance'] ?? ''); ?></span></div>
            <div>العنــوان: <span class="pt" dir="auto" style="min-width:30rem"><?php echo e($client->adresse); ?></span></div>
            <div class="flex items-center gap-3">الترقيم البريدي <?php echo $cases($cp[1] ?? '', 4); ?></div>
            <div>النشــــاط الرئيسي: <span class="pt" dir="auto"><?php echo e($f['activite'] ?? ''); ?></span> رقم الهاتف <span class="pt" dir="ltr"><?php echo e($f['telephone'] ?? $client->telephone); ?></span></div>
        </div>
        <div class="cadre space-y-3">
            <div class="flex flex-wrap items-center gap-4">الحالة المدنية <sup>(4)</sup> :
                <?php $__currentLoopData = $A::SITUATIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [, $ar]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($ar); ?></span><?php echo $cases($X(($f['situation'] ?? '') == $k), 1); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            <div class="flex flex-wrap items-center gap-4">عدد الأطفال المعوقين في الكفالة <?php echo $cases($f['enf_handicap'] ?? '', 1); ?>

                <span class="ms-6">بقية الأطفال في الكفالة <sup>(5)</sup></span>
                <?php $__currentLoopData = ['الأول' => 'enf1', 'الثاني' => 'enf2', 'الثالث' => 'enf3', 'الرابع' => 'enf4']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($l); ?></span><?php echo $cases($f[$k] ?? '', 1); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        </div>
        <div class="mt-3 font-bold">أصناف المداخيل <sup>(4)</sup></div>
        <table class="g mt-1 text-[10px]">
            <tr><th colspan="2">1 أرباح صناعية وتجارية</th><th colspan="3">2 أرباح مهن غير تجارية</th><th colspan="4">3 أرباح الأنشطة الفلاحية أو الصيد البحري</th><th colspan="3">4 مداخيل عقارية</th><th rowspan="2">5 أجور وجرايات ذات مصدر تونسي</th><th rowspan="2">6 مداخيل أوراق مالية ورؤوس أموال منقولة</th><th rowspan="2">7 مداخيل أخرى</th><th rowspan="2">8 مداخيل معفاة</th><th rowspan="2">9 مداخيل غير خاضعة للضريبة</th></tr>
            <tr><th>نظام حقيقي</th><th>المناب والقيمة الزائدة المتعلقين بشركات الأشخاص</th><th>نظام حقيقي</th><th>قاعدة تقديرية</th><th>المناب والقيمة الزائدة</th><th>نظام حقيقي</th><th>مقابيض مصاريف</th><th>مقاييس قطاعية</th><th>المناب والقيمة الزائدة</th><th>نظام حقيقي</th><th>قاعدة تقديرية</th><th>المناب والقيمة الزائدة</th></tr>
            <tr><?php $__currentLoopData = ['bic_r', 'bic_q', 'bnc_r', 'bnc_f', 'bnc_q', 'agr_r', 'agr_m', 'agr_f', 'agr_q', 'fon_r', 'fon_f', 'fon_q', 'sal', 'rcm', 'aut', 'exo', 'ni']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="coche"><span class="bx"><?php echo e($X($cat[$k])); ?></span></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
        </table>
        <table class="g mt-3 text-xs">
            <tr><th colspan="2">الإطـــار القانوني الذي تنشط فيه المؤسسة</th><th colspan="2">الهيكل الذي تم لديه إيداع التصريح بالاستثمار</th><th colspan="2">مراجع التصريح بالاستثمار</th><th rowspan="2">تاريخ الدخول في طور النشاط الفعلي</th></tr>
            <tr><th>الرمز</th><th>الإطار</th><th>الرمز</th><th>الهيكل</th><th>العدد</th><th>التاريخ</th></tr>
            <?php for($i = 0; $i < 3; $i++): ?> <?php $l = $T('cadres')[$i] ?? []; ?>
                <tr><td><?php echo e($l['code'] ?? ''); ?></td><td dir="auto"><?php echo e($l['cadre'] ?? ''); ?></td><td><?php echo e($l['struct_code'] ?? ''); ?></td><td dir="auto"><?php echo e($l['struct'] ?? ''); ?></td><td><?php echo e($l['num'] ?? ''); ?></td><td><?php echo e(! empty($l['date']) ? dfr($l['date']) : ''); ?></td><td><?php echo e(! empty($l['entree']) ? dfr($l['entree']) : ''); ?></td></tr>
            <?php endfor; ?>
        </table>

        
        <div class="cadre saut"><div class="flex items-center gap-4">مواصلة استغلال مؤسسة محالة وناشطة في إطار التشريع المتعلق بالامتيازات الجبائية <span>نعم</span><?php echo $cases($X(! empty($f['privilege'])), 1); ?><span>لا</span><?php echo $cases($X(empty($f['privilege'])), 1); ?></div></div>
        <table class="g mt-3"><thead><tr><th>الأرباح الصناعية والتجارية</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $titre('أ) النظام الحقيقي'); ?>

            <?php $__currentLoopData = ['bic_stk_deb', 'bic_stk_fin', 'bic_achats', 'bic_ca_loc', 'bic_ca_exp', 'bic_ca_ttc', 'bic_ca_srv', 'bic_ca_conso', 'bic_subv']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('– '.$A::IR['bic'][2][$k][1], $n($k), 1); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo $L('– النتــيجة المــحاسبية', $n('bic_res_compta'), 1, true); ?><?php echo $L('– النتــيجة الجــبائية', $n('bic_res_fiscal'), 1, true); ?>

            <?php echo $titre('ب) المناب في الربح أو في الخسارة في شركات الأشخاص وما شابهها الناشطة في قطاع الصناعة والتجارة والقيمة الزائدة المحققة من التفويت في الحقوق في هذه الشركات'); ?>

            <?php echo $L('– المناب (I)', $n('bic_qp'), 1, true); ?><?php echo $L('– القيمة الزائدة (II)', $n('bic_pv'), 1); ?><?php echo $L('النتيجة (I+II)', $n('bic_qp') + $n('bic_pv'), 1, true); ?>

        </tbody><tfoot><?php echo $L('النتيجة الصافيـة', $C['bic'], 0, true, true); ?></tfoot></table>
        <table class="g mt-3"><thead><tr><th>أرباح المهن غير التجارية</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $titre('أ) النظام الحقيقي'); ?>

            <?php $__currentLoopData = ['bnc_ca_loc', 'bnc_ca_exp', 'bnc_ca_ttc', 'bnc_subv']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('– '.$A::IR['bnc'][2][$k][1], $n($k), 1); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo $L('– النتــيجة المــحاسبية', $n('bnc_res_compta'), 1, true); ?><?php echo $L('– النتــيجة الجــبائية', $n('bnc_res_fiscal'), 1, true); ?>

            <?php echo $titre('ب) ضبط الربح على أساس قاعدة تقديرية'); ?>

            <?php echo $L('– المقابيض بعنوان الخدمات المحلية', $n('bnc_rec_loc'), 1); ?><?php echo $L('– المقابيض بعنوان الخدمات المصدرة', $n('bnc_rec_exp'), 1); ?>

            <?php echo $L('– مجموع المقابيض الخام بما في ذلك الأداءات', $n('bnc_rec_ttc') ?: $n('bnc_rec_loc') + $n('bnc_rec_exp'), 1); ?><?php echo $L('– الربح الجبائي (80% من المقابيض الخام بما في ذلك الأداءات)', $C['bnc_forf'], 1); ?><?php echo $L('– مبلغ المنح', $n('bnc_forf_subv'), 1); ?>

            <?php echo $titre('ج) المناب في الربح أو في الخسارة في شركات الأشخاص وما شابهها التي تحقق أرباح غير تجارية والقيمة الزائدة المحققة من التفويت في الحقوق في هذه الشركات'); ?>

            <?php echo $L('– المناب (I)', $n('bnc_qp'), 1, true); ?><?php echo $L('– القيمة الزائدة (II)', $n('bnc_pv'), 1); ?><?php echo $L('النتيجة (I+II)', $n('bnc_qp') + $n('bnc_pv'), 1, true); ?>

        </tbody><tfoot><?php echo $L('النتيجة الصافيـة', $C['bnc'], 0, true, true); ?></tfoot></table>

        
        <table class="g mt-3 saut"><thead><tr><th>أرباح الأنشطة الفلاحية أو الصيد البحري</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $titre('أ) النظام الحقيقي'); ?>

            <?php $__currentLoopData = ['agr_ca_loc', 'agr_ca_exp', 'agr_ca_tot', 'agr_subv']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('– '.$A::IR['agr'][2][$k][1], $n($k), 1); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo $L('– النتــيجة المــحاسبية', $n('agr_res_compta'), 1, true); ?><?php echo $L('– النتــيجة الجبائية', $n('agr_res_fiscal'), 1, true); ?>

            <?php echo $titre('ب) ضبط الربح على أساس الفارق الإيجابي بين المقابيض والمصاريف'); ?>

            <?php echo $L('– المقابيض الخـام', $n('agr_rec'), 1); ?><?php echo $L('– المخزونـات', $n('agr_stocks'), 1); ?><?php echo $L('المجـــمـــوع', $n('agr_rec') + $n('agr_stocks'), 2); ?>

            <?php echo $L('– طرح مصاريف الاستغلال المبرّرة', $n('agr_dep'), 1); ?><?php echo $L('– مبلغ المنح', $n('agr_subv2'), 1); ?><?php echo $L('– النتيجة', $C['agr_rd'], 1, true); ?><?php echo $L('– الربح الجبائي', max(0, $C['agr_rd']), 1); ?>

            <?php echo $titre('ج) ضبط الربح على أساس مقاييس قطاعية'); ?><?php echo $L('– الربح الجبائي', $n('agr_forf'), 1); ?>

            <?php echo $titre('د) المناب في الربح أو في الخسارة في شركات الأشخاص وما شابهها الناشطة في قطاع الفلاحة والصيد البحري والقيمة الزائدة المحققة من التفويت في الحقوق في هذه الشركات'); ?>

            <?php echo $L('– المناب (I)', $n('agr_qp'), 1, true); ?><?php echo $L('– القيمة الزائدة (II)', $n('agr_pv'), 1); ?><?php echo $L('النتيجة (I+II)', $n('agr_qp') + $n('agr_pv'), 1, true); ?>

        </tbody><tfoot><?php echo $L('النتيجة الصافية', $C['agr'], 0, true, true); ?></tfoot></table>
        <table class="g mt-3"><thead><tr><th>المداخيل العقارية</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $titre('أ) النظام الحقيقي'); ?><?php echo $L('– رقـم المــعاملات المحقق', $n('fon_ca'), 1); ?><?php echo $L('– النتــيجة المــحاسبية', $n('fon_res_compta'), 1, true); ?><?php echo $L('– النتــيجة الجــبائية', $n('fon_res_fiscal'), 1, true); ?>

            <?php echo $titre('ب) ضبط المداخيل على أساس قاعدة تقديرية'); ?><?php echo $titre('* مداخيل العقــارات المبنية', 1); ?>

            <?php echo $L('– المقابيض الخــام المحققة (بما في ذلك الأداءات)', $n('fon_bati'), 1); ?><?php echo $L('– طرح 25% بعنوان المصاريف والأعباء والاستهلاكات', $C['fon_bati_abat'], 1); ?><?php echo $L('– الفــارق', $n('fon_bati') - $C['fon_bati_abat'], 1); ?>

            <?php echo $L('– يطرح منه : * المعلوم على العقارات المبنية والمساهمة لفائدة الصندوق الوطني لتحسين السكن اللذين تم دفعهما', $n('fon_bati_tax'), 1); ?><?php echo $L('– النتيجة', $C['fon_bati_res'], 1, true); ?><?php echo $L('– الربح الجبائي', max(0, $C['fon_bati_res']), 1); ?>

            <?php echo $titre('* مداخيل الأراضي غير المبنية', 1); ?>

            <?php echo $L('– المقابيض الخام المحققة (بما في ذلك الأداءات)', $n('fon_nb'), 1); ?><?php echo $L('– يطرح منها : * المصاريف المدعمة بوثائق', $n('fon_nb_dep'), 1); ?><?php echo $L('* المعلوم على الأراضي غير المبنية المدفوع فعليا', $n('fon_nb_tax'), 2); ?>

            <?php echo $L('– النتيجة الصافية', $C['fon_nb_res'], 1, true); ?><?php echo $L('– الربح الجبائي', max(0, $C['fon_nb_res']), 1); ?>

            <?php echo $titre('ج) المناب في الربح أو في الخسارة في شركات الأشخاص وما شابهها التي تحقق مداخيلا عقارية والقيمة الزائدة المحققة من التفويت في الحقوق في هذه الشركات'); ?>

            <?php echo $L('– المناب (I)', $n('fon_qp'), 1, true); ?><?php echo $L('– القيمة الزائدة (II)', $n('fon_pv'), 1); ?><?php echo $L('النتيجة (I+II)', $n('fon_qp') + $n('fon_pv'), 1, true); ?>

        </tbody><tfoot><?php echo $L('النتيجة الصافية', $C['fon'], 0, true, true); ?></tfoot></table>

        
        <table class="g mt-3 saut"><thead><tr><th>المرتبات والأجور والجرايات والإيرادات العمرية</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $titre('أ) المرتبات والأجور'); ?><?php echo $L('– المبلغ الجملي للمرتبات والأجور', $n('sal_brut'), 1); ?><?php echo $L('– قيمة الامتيازات العينية', $n('sal_nat'), 1); ?><?php echo $L('المجـــمـــوع', $C['sal_tot'], 2); ?>

            <?php echo $L('– طرح 10% بعنوان المصاريف المهنية (دون أن يتجاوز الطرح 2000 دينار)', $C['sal_frais'], 1); ?><?php echo $L('الدخـل الخام (أ)', $C['sal_a'], 2, false, true); ?>

            <?php echo $titre('ب) الجرايات والإيرادات العمرية'); ?><?php echo $L('– المبلغ الجملي للجرايات والإيرادات العمرية', $n('pen_brut'), 1); ?><?php echo $L('– قيمة الامتيازات العينية', $n('pen_nat'), 1); ?><?php echo $L('المجـــمـــوع', $C['pen_tot'], 2); ?>

            <?php echo $L('– طرح 25%', $C['pen_abat'], 1); ?><?php echo $L('الدخـل الصـــافي (ب)', $C['pen_b'], 2, false, true); ?>

        </tbody><tfoot><?php echo $L('المجـــمـــوع (أ + ب)', $C['sal'], 0, false, true); ?></tfoot></table>
        <table class="g mt-3"><thead><tr><th>مداخيل الأوراق المالية ورؤوس الأموال المنقولة</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $titre('أ) مداخيل الأوراق المالية'); ?><?php echo $L('– مداخيل الأوراق المالية غير الموزعة بصفة رسمية', $n('rcm_nd'), 1); ?><?php echo $L('– المكافآت والمنح المسندة لأعضاء المجالس والهيئات واللجان', $n('rcm_cons'), 1); ?><?php echo $L('– المكافآت الأخرى الشبيهة', $n('rcm_vm_aut'), 1); ?><?php echo $L('الدخـل الصافي (أ)', $C['rcm_a'], 2, false, true); ?>

            <?php echo $titre('ب) مداخيل رؤوس الأموال المنقولة'); ?><?php echo $titre('– الفوائد والعائدات الخام في الحسابات الخاصة للادخار :', 1); ?>

            <?php echo $L('* المفتوحة لدى البنوك', $n('rcm_ep_bq'), 2); ?><?php echo $L('* المفتوحة لدى صندوق الادخار الوطني التونسي', $n('rcm_ep_cent'), 2); ?>

            <?php $__currentLoopData = ['rcm_creances', 'rcm_titres', 'rcm_oblig', 'rcm_bons', 'rcm_fcc', 'rcm_verts', 'rcm_autres']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('– '.$A::IR['rcm'][2][$k][1], $n($k), 1); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo $L('الدخـــل الخـــام (ب)', $C['rcm_b'], 2, false, true); ?><?php echo $L('ج) حصص الأسهم والمداخيل المشابهة', $n('rcm_div'), 0, false, true); ?>

        </tbody><tfoot><?php echo $L('المجـــمـــوع (أ + ب)', $C['rcm'], 0, false, true); ?></tfoot></table>
        <table class="g mt-3"><thead><tr><th>مداخيل أخرى</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $titre('1. مداخيل أخرى ذات مصدر أجنبي لم تخضع لدفع الضريبة في بلد المنشأ'); ?><?php echo $titre('أ) المرتبات والأجور', 1); ?>

            <?php echo $L('* المبلغ الجملي للمرتبات والأجور', $n('etr_sal'), 2); ?><?php echo $L('* طرح 10% بعنوان المصاريف المهنية (دون أن يتجاوز الطرح 2000 دينار)', $C['etr_frais'], 2); ?><?php echo $L('الدخل الخام (أ)', $C['etr_a'], 2, false, true); ?>

            <?php echo $titre('ب) الجرايات والإيرادات العمرية', 1); ?><?php echo $L('* المبلغ الجملي للجرايات والإيرادات العمرية', $n('etr_pen'), 2); ?>

            <tr><td class="lib" style="padding-inline-start:2.4rem">* طرح: 25 % <?php echo $cases($X($n('etr_pen') && empty($f['etr_pen80'])), 1); ?> &nbsp; 80 % <?php echo $cases($X(! empty($f['etr_pen80'])), 1); ?></td><td class="mt"><?php echo e($dn($C['etr_abat'])); ?></td></tr>
            <?php echo $L('الدخل الصافي (ب)', $C['etr_b'], 2, false, true); ?><?php echo $L('ج) مداخيل أخرى ذات مصدر أجنبي (ج)', $n('etr_aut'), 1); ?><?php echo $L('المجمـــوع (I) = (أ + ب + ج)', $C['aut_I'], 1, false, true); ?>

            <?php echo $L('2. مداخيل محققة من ألعاب الرهان والحظ واليانصيب (II)', $n('jeux'), 0, false, true); ?>

            <?php echo $L('3. المداخيل التي يتم ضبطها حسب النفقات الشخصية الظاهرة والجلية ونمو الثروة (III)', $n('dep_pers'), 0, false, true); ?>

        </tbody><tfoot><?php echo $L('المجمـــوع (I+III)', $C['aut'], 0, false, true); ?></tfoot></table>

        
        <table class="g mt-3 saut"><tbody><?php echo $L('الدخل الجملي الصافي :', $C['rng'], 0, true, true); ?></tbody></table>
        <div class="mt-3 flex items-center gap-4 font-bold">خسائر بعنوان السنوات الفارطة لم يقع طرحها : <span>نعم</span><?php echo $cases($X($C['pertes'] > 0), 1); ?><span>لا</span><?php echo $cases($X($C['pertes'] <= 0), 1); ?></div>
        <table class="g mt-1"><thead><tr><th>سنـــــة الخسارة</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php for($i = 0; $i < 3; $i++): ?> <?php $l = $T('pertes')[$i] ?? []; ?><tr><td><?php echo e($l['annee'] ?? ''); ?></td><td class="mt"><?php echo e($dn($l['montant'] ?? 0)); ?></td></tr><?php endfor; ?>
            <tr><td class="font-bold">مجموع الخسائر القابلة للطرح</td><td class="mt"><?php echo e($dn($C['pertes'])); ?></td></tr><tr><td class="font-bold">باقي الخسائر غير المطروح</td><td class="mt"><?php echo e($dn($C['pertes_reste'])); ?></td></tr>
        </tbody></table>
        <table class="g mt-2"><tbody><?php echo $L('الدخل الجملي الصافي (د) :', $C['rng_net'], 0, true, true); ?></tbody></table>
        <h2 class="bande">طـروحــــات</h2>
        <div class="font-bold">1) بعنوان المداخيل والأرباح المتأتية من النشاط</div>
        <table class="g mt-1 text-xs"><thead><tr><th>الرمز</th><th>الإطار القانوني</th><th>المبالغ المطروحة (د)</th></tr></thead><tbody>
            <?php for($i = 0; $i < 3; $i++): ?> <?php $l = $T('ded_act')[$i] ?? []; ?><tr><td><?php echo e($l['code'] ?? ''); ?></td><td dir="auto"><?php echo e($l['cadre'] ?? ''); ?></td><td class="mt"><?php echo e($dn($l['montant'] ?? 0)); ?></td></tr><?php endfor; ?>
        </tbody><tfoot><tr><td colspan="2">المجمـــــوع</td><td class="mt"><?php echo e($dn($C['ded_act'])); ?></td></tr></tfoot></table>
        <div class="mt-3 font-bold">2) تخفيضات مشتركة</div>
        <table class="g mt-1"><thead><tr><th>التخفيض</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php $__currentLoopData = ['ded_ep_bq', 'ded_ep_cent', 'ded_oblig', 'ded_bons', 'ded_rentes', 'ded_verts', 'ded_assur', 'ded_fne']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('– '.$A::IR['ded'][2][$k][1], $n($k)); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo $L('– رئيس العائلة', $C['ded_chef']); ?><?php echo $L('– أطفال في الكفالة', $C['ded_enf']); ?>

            <tr><td class="lib">– والدين في الكفالة <?php echo $cases($f['parents'] ?? '', 1); ?></td><td class="mt"><?php echo e($dn($C['ded_parents'])); ?></td></tr>
            <?php $__currentLoopData = ['ded_univ', 'ded_coti', 'ded_hab_sociale', 'ded_primes', 'ded_logement']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('– '.$A::IR['ded'][2][$k][1], $n($k)); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody><tfoot><tr><td>المجمـــوع</td><td class="mt"><?php echo e($dn($C['ded_communes'])); ?></td></tr></tfoot></table>
        <h2 class="bande">طرح المداخيل المعاد استثمارها</h2>
        <table class="g text-xs"><thead><tr><th rowspan="2">الرمز</th><th rowspan="2">الإطار القانوني للطرح</th><th rowspan="2">المبالغ المستثمرة</th><th colspan="2">الشركة التي تم الاستثمار لديها</th><th rowspan="2">المبالغ المطروحة (د)</th></tr><tr><th>المعرف الجبائي</th><th>الاسم الاجتماعي</th></tr></thead><tbody>
            <?php for($i = 0; $i < 3; $i++): ?> <?php $l = $T('reinv')[$i] ?? []; ?><tr><td><?php echo e($l['code'] ?? ''); ?></td><td dir="auto"><?php echo e($l['cadre'] ?? ''); ?></td><td class="mt"><?php echo e($dn($l['investi'] ?? 0)); ?></td><td><?php echo e($l['mf'] ?? ''); ?></td><td dir="auto"><?php echo e($l['nom'] ?? ''); ?></td><td class="mt"><?php echo e($dn($l['deduit'] ?? 0)); ?></td></tr><?php endfor; ?>
        </tbody><tfoot><tr><td colspan="5">المجمـــوع</td><td class="mt"><?php echo e($dn($C['reinv'])); ?></td></tr></tfoot></table>

        
        <h2 class="bande">احتســـاب الضريبـــة</h2>
        <div class="font-bold">1) ضبط الدخل الجملي الخاضع للضريبة <span class="text-xs font-normal">(المبالغ بالدينار)</span></div>
        <table class="g mt-1"><tbody><?php echo $L('- الدخل الصافي الخاضع للضريبة', $C['rni']); ?><?php echo $L('- الدخل الجملي الصافي الخـاضع للضريبة (اعتبار الجزء من الدينار دينارا كاملا)', $C['rni_arrondi']); ?></tbody></table>
        <div class="mt-3 font-bold saut">2) ضبط الضريبة المستوجبة حسب الجدول التالي</div>
        <table class="g mt-1 text-xs"><tr><th>الشرائـــح</th><th>النسب</th><th>النسب الفعلية في الحد الأقصى</th></tr>
            <?php $__currentLoopData = [['0 إلى 5.000 دينار', '%0', '%0'], ['5000.1 إلى 10.000 دينار', '%15', '%7,50'], ['10.000,1 إلى 20.000 دينار', '%25', '%16,25'], ['20.000,1 إلى 30.000 دينار', '%30', '%20,83'],
                ['30.000,1 إلى 40.000 دينار', '%33', '%23,88'], ['40.000,1 إلى 50.000 دينار', '%36', '%26,30'], ['50.000,1 إلى 70.000 دينار', '%38', '%29,64'], ['ما فوق 70.000 دينار', '%40', '-']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$a, $b, $c]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td class="lib"><?php echo e($a); ?></td><td><?php echo e($b); ?></td><td><?php echo e($c); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr class="font-bold"><td class="lib">الضريبة المستوجبة حسب الجدول</td><td colspan="2" class="mt"><?php echo e($dn($C['impot_bareme'])); ?></td></tr></table>
        <div class="mt-3 font-bold">3) ضبط الضريبة الدنيا <span class="text-xs font-normal">(المبالغ بالدينار)</span></div>
        <table class="g mt-1 text-[10px]"><tr><th colspan="5">احتساب الضريبة الدنيا على رقم المعاملات</th><th rowspan="3">مناب الشريك في شركات الأشخاص وما شابهها في الضريبة الدنيا</th><th rowspan="3">الضريبة الدنيا بنسبة 30% أو/و 60%</th></tr>
            <tr><th colspan="2">رقم المعاملات المحلي بـما في ذلك الأداءات</th><th colspan="2">رقم المعاملات المتأتي من التصدير</th><th rowspan="2">الضريبة الدنيا المحتسبة على أساس رقم المعاملات أو الحدّ الأدنى للضريبة</th></tr>
            <tr><th>الخاضع للضريبة الدنيا بنسبة 0.2%</th><th>الخاضع للضريبة الدنيا بنسبة 0.1%</th><th>الخاضع للضريبة الدنيا بنسبة 0.2%</th><th>الخاضع للضريبة الدنيا بنسبة 0.1%</th></tr>
            <tr><?php $__currentLoopData = ['min_loc_02', 'min_loc_01', 'min_exp_02', 'min_exp_01']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="mt"><?php echo e($dn($n($k))); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><td class="mt"><?php echo e($dn($C['min_ca'])); ?></td><td class="mt"><?php echo e($dn($n('min_qp'))); ?></td><td class="mt"><?php echo e($dn($n('min_30'))); ?></td></tr></table>
        <div class="mt-3 font-bold">4) مراجع دفع الأقساط الاحتياطية</div>
        <table class="g mt-1 text-xs"><thead><tr><th rowspan="2">الأقســـاط</th><th rowspan="2">قباضة المــالية</th><th colspan="2">الوصـــــولات</th><th rowspan="2">المبـــلغ (د)</th></tr><tr><th>رقـــم</th><th>تاريـــخ</th></tr></thead><tbody>
            <?php $__currentLoopData = ['القسط الأول', 'القسط الثـــاني', 'القسط الثالث']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $l = $T('acomptes')[$i] ?? []; ?>
                <tr><td><?php echo e($q); ?></td><td dir="auto"><?php echo e($l['recette'] ?? ''); ?></td><td><?php echo e($l['num'] ?? ''); ?></td><td><?php echo e(! empty($l['date']) ? dfr($l['date']) : ''); ?></td><td class="mt"><?php echo e($dn($l['montant'] ?? 0)); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody><tfoot><tr><td colspan="4">المجمــــــوع</td><td class="mt"><?php echo e($dn($C['acomptes'])); ?></td></tr></tfoot></table>
        <h2 class="bande">التســـوية <span class="text-xs font-normal">(المبالغ بالدينار)</span></h2>
        <table class="g"><tbody>
            <?php echo $L('– الضريبة على الدخل المستوجبة أو الضريبة الدنيا', $C['impot'], 0, false, true); ?>

            <?php echo $titre('– الخصم من المورد والأقساط والفوائض والتسبقات القابلة للطرح:'); ?>

            <?php $__currentLoopData = ['ded_rs', 'ded_acp', 'ded_exc', 'ded_imp', 'ded_qp', 'ded_alc', 'ded_1pc', 'ded_div', 'ded_reduc', 'ded_bnc_forf', 'ded_recrut', 'ded_aut']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('• '.$A::IR['liq'][2][$k][1], $k === 'ded_acp' ? $C['acomptes'] : $n($k), 1); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php echo $L('– المبالغ المسترجعة', $n('restit')); ?>

            <tr><td class="lib font-bold">– فــائض أو مستوجب: ف = فائض &nbsp; م = مستوجب <?php echo $cases($C['solde'] >= 0 ? 'م' : 'ف', 1); ?></td><td class="mt font-bold"><?php echo e($dn(abs($C['solde']))); ?></td></tr>
        </tbody></table>

        
        <table class="g mt-3 saut"><thead><tr><th>المداخيل المعفاة</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php $__currentLoopData = ['exo_div', 'exo_cea', 'exo_fin_service', 'exo_devises', 'exo_etudes', 'exo_aut']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $L('- '.$A::IR['exo'][2][$k][1], $n($k)); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody><tfoot><tr><td>المجمـــــوع</td><td class="mt"><?php echo e($dn($C['exo_tot'])); ?></td></tr></tfoot></table>
        <table class="g mt-3"><thead><tr><th>المداخيل غير الخاضعة للضريبة</th><th>المبلغ (د)</th></tr></thead><tbody>
            <?php echo $L('- مداخيل ذات مصدر أجنبي خضعت للضريبة ببلد المنشأ', $n('ni_etr')); ?><?php echo $L('- مداخيل أخرى غير خاضعة للضريبة (أذكرها)', $n('ni_aut')); ?>

        </tbody><tfoot><tr><td>المجمـــــوع</td><td class="mt"><?php echo e($dn($C['ni_tot'])); ?></td></tr></tfoot></table>
        <div class="mt-3 font-bold">المساهمة الاجتماعية التضامنية</div>
        <table class="g mt-1"><tbody>
            <?php echo $L('- الدخل السنوي الصافي (د) (I)', $C['css_base']); ?><?php echo $L('- المساهمة الاجتماعية التضامنية المستوجبة (د) (I*'.str_replace('.', ',', (string) +$C['css_taux']).' %)', $C['css_du']); ?><?php echo $L('- طرح المساهمة المخصومة من المورد من المساهمة المستوجبة (د)', $n('css_rs')); ?>

            <tr><td class="lib">- فــائض أو مستوجب (د) : ف = فائض م = مستوجب <?php echo $cases($C['css_net'] >= 0 ? 'م' : 'ف', 1); ?></td><td class="mt"><?php echo e($dn(abs($C['css_net']))); ?></td></tr>
        </tbody></table>
        <div class="mt-3 grid grid-cols-3 gap-4">
            <div class="col-span-2"><div class="font-bold">المعلوم على صندوق ترغيب الأجراء الذي لم يقع توزيعه</div>
                <table class="g mt-1"><tr><th>المبلـــغ (د)</th><th>النسبــــة</th><th>المعلوم المستوجب (د)</th></tr><tr><td class="mt"><?php echo e($dn($n('fonds_base'))); ?></td><td>%7</td><td class="mt"><?php echo e($dn($C['fonds'])); ?></td></tr></table></div>
            <div><div class="font-bold">معلوم الزيارة</div><table class="g mt-1"><tr><th>المبلـــغ (د)</th></tr><tr><td class="mt"><?php echo e($dn($n('visite'))); ?></td></tr></table></div>
        </div>
        <h2 class="bande">الخلاصة <span class="text-xs font-normal">(المبالغ بالدينار)</span></h2>
        <?php $syn = ['ir' => 'الضريبة على الدخل المستوجبة', 'exo' => 'الخطايا المستوجبة على المداخيل المعفاة أو الخاضعة للخصم من المورد التحرري غير المصرح بها', 'css' => 'المساهمة الاجتماعية التضامنية', 'fonds' => 'المعلوم على صندوق ترغيب الأجراء', 'visite' => 'معلوم الزيارة']; ?>
        <table class="g text-xs"><thead><tr><th>الضريبة أو المعلوم</th><th>الضريبة المستوجبة: م أو فائض الضريبة: ف (I)</th><th>الطرح (الضريبة المدفوعة) (II)</th><th>الضريبة المستوجبة: م أو فائض الضريبة: ف (I -II =III)</th><th>خطايا التأخير</th><th>المجمـــوع</th></tr></thead><tbody>
            <?php $__currentLoopData = $syn; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $x = $C['synthese'][$k]; $box = in_array($k, ['ir', 'css'], true); ?>
                <tr><td class="lib"><?php echo e($l); ?></td><td class="mt"><?php echo e($dn(abs($x['I']))); ?> <?php if($box): ?><?php echo $cases($x['I'] >= 0 ? 'م' : 'ف', 1); ?><?php endif; ?></td><td class="mt"><?php echo e($dn($x['II'])); ?></td>
                    <td class="mt"><?php echo e($dn(abs($x['III']))); ?> <?php if($box): ?><?php echo $cases($x['III'] >= 0 ? 'م' : 'ف', 1); ?><?php endif; ?></td><td class="mt"><?php echo e($dn($x['pen'])); ?></td><td class="mt"><?php echo e($dn($x['tot'])); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody><tfoot><tr><td>المجمـــوع (د)</td><td></td><td></td><td></td><td class="mt"><?php echo e($dn(array_sum(array_column($C['synthese'], 'pen')))); ?></td><td class="mt"><?php echo e($dn($C['tot'])); ?></td></tr></tfoot></table>

        
        <h2 class="bande saut">إرشـــــادات أخــــرى</h2>
        <div class="text-center font-bold">أرقام الحسابات البنكية أو البريدية</div>
        <table class="g mt-1 text-xs"><tr><th>العدد الرتبي</th><th>المؤسسة البنكية أو الديوان الوطني للبريد</th><th>رقم الحساب البنكي أو البريدي</th><th>تاريخ فتح الحساب</th></tr>
            <?php for($i = 0; $i < 3; $i++): ?> <?php $l = $T('banques')[$i] ?? []; ?><tr><td><?php echo e($i + 1); ?></td><td dir="auto"><?php echo e($l['banque'] ?? ''); ?></td><td dir="ltr"><?php echo e($l['rib'] ?? ''); ?></td><td><?php echo e(! empty($l['ouverture']) ? dfr($l['ouverture']) : ''); ?></td></tr><?php endfor; ?></table>
        <div class="mt-4 text-center font-bold">بيانات مفصلة تتعلق بنشاط مؤسسات تابعة لمؤسسة رئيسية (الأرباح الصناعية والتجارية)</div>
        <table class="g mt-1 text-xs"><tr><th rowspan="2">عدد الفرع</th><th rowspan="2">عنوان الفرع</th><th rowspan="2">النشاط</th><th colspan="2">قيمة المخزون (د)</th><th rowspan="2">قيمة الشراءات خلال السنة المالية (د)</th></tr><tr><th>أول السنة المالية</th><th>آخر السنة المالية</th></tr>
            <?php for($i = 0; $i < 4; $i++): ?> <?php $l = $T('branches')[$i] ?? []; ?><tr><td><?php echo e($l['num'] ?? ($i === 0 ? '000' : '')); ?></td><td dir="auto"><?php echo e($l['adr'] ?? ''); ?></td><td dir="auto"><?php echo e($l['act'] ?? ''); ?></td><td class="mt"><?php echo e($dn($l['stk_deb'] ?? 0)); ?></td><td class="mt"><?php echo e($dn($l['stk_fin'] ?? 0)); ?></td><td class="mt"><?php echo e($dn($l['achats'] ?? 0)); ?></td></tr><?php endfor; ?></table>
        <div class="mt-4 text-center font-bold">بيانات حول الأطفال في الكفالة</div>
        <table class="g mt-1 text-xs"><tr><th rowspan="2">العدد الرتبي</th><th colspan="3">الأطفـــــال في الكفـــالة</th></tr><tr><th>الاسم واللقب</th><th>تاريخ الولادة</th><th>الحالة</th></tr>
            <?php for($i = 0; $i < 4; $i++): ?> <?php $l = $T('enfants')[$i] ?? []; ?><tr><td><?php echo e($i + 1); ?></td><td dir="auto"><?php echo e($l['nom'] ?? ''); ?></td><td><?php echo e(! empty($l['naissance']) ? dfr($l['naissance']) : ''); ?></td><td><?php echo e($l['etat'] ?? ''); ?></td></tr><?php endfor; ?></table>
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
<?php /**PATH /var/www/resources/views/declarations/annuelle_ir_ar.blade.php ENDPATH**/ ?>