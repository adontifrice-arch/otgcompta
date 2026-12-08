<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $acte->titre]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($acte->titre)]); ?>
    
    <style>
        .a4-page { width: 210mm; max-width: 100%; min-height: 297mm; box-sizing: border-box; padding: 20mm 20mm 22mm; margin: 0 auto;
            background-color: #fff; color: #111; font-family: 'DejaVu Serif', Georgia, 'Times New Roman', serif; font-size: 11pt; line-height: 1.5; text-align: justify;
            background-image: repeating-linear-gradient(to bottom, transparent 0, transparent calc(255mm - 1px), #94a3b8 calc(255mm - 1px), #94a3b8 255mm);
            background-origin: content-box; background-clip: content-box; outline: none; }
        .a4-page:focus { box-shadow: 0 0 0 2px rgb(14 116 144 / .35), 0 25px 50px -12px rgb(0 0 0 / .25); }
        .a4-page p { margin: 0 0 6pt; }
        .a4-page h1, .a4-page h2, .a4-page h3, .a4-page h4 { font-weight: bold; margin: 12pt 0 6pt; line-height: 1.3; }
        .a4-page h1 { font-size: 16pt; } .a4-page h2 { font-size: 14pt; } .a4-page h3 { font-size: 12pt; } .a4-page h4 { font-size: 11pt; }
        .a4-page ul, .a4-page ol { margin: 0 0 6pt; padding-left: 18pt; } .a4-page ul { list-style: disc; } .a4-page ol { list-style: decimal; }
        .a4-page table { width: 100%; border-collapse: collapse; } .a4-page td, .a4-page th { vertical-align: top; padding: 3pt; }
        .outil.actif { background: rgb(14 116 144 / .12); color: rgb(14 116 144); }
        @media print {
            @page { size: A4 portrait; margin: 20mm 20mm 22mm; }
            .a4-page { width: auto; min-height: 0; padding: 0; box-shadow: none !important; background-image: none; }
        }
    </style>

    <form method="POST" action="<?php echo e(route('actes.update', $acte)); ?>" x-data="editeurActe()" @submit="enregistrer()" @keydown.ctrl.s.window.prevent="$el.requestSubmit()"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="no-print">
            <?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $acte->titre,'subtitle' => $acte->client->nom.' · brouillon à relire avant signature','back' => route('clients.show', [$acte->client, 'tab' => 'actes'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($acte->titre),'subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($acte->client->nom.' · brouillon à relire avant signature'),'back' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('clients.show', [$acte->client, 'tab' => 'actes']))]); ?>
                <?php if($acte->modele?->format === 'docx'): ?>
                    <a href="<?php echo e(route('actes.docx', $acte)); ?>" class="btn-secondary" title="Rempli depuis le modèle « <?php echo e($acte->modele->nom); ?> » avec les données actuelles de la fiche ; les modifications faites ici n’y figurent pas."><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Word (modèle)</a>
                <?php endif; ?>
                <button type="button" class="btn-secondary" @click="copier()"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'copy','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'copy','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <span x-text="copie ? 'Copié' : 'Copier'"></span></button>
                <button type="button" onclick="window.print()" class="btn-secondary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <a href="<?php echo e(route('actes.pdf', $acte)); ?>" target="_blank" class="btn-secondary" @click="if (modifie && !confirm('Le PDF reprend la dernière version enregistrée. Continuer sans enregistrer ?')) $event.preventDefault()"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> PDF</a>
                <button class="btn-primary"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Enregistrer</button>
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
            <?php $__errorArgs = ['contenu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mb-3 text-sm text-rose-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <div class="sticky top-0 z-10 mb-4 flex flex-wrap items-center gap-1 rounded-xl border border-slate-200 bg-white/95 p-2 shadow-sm backdrop-blur dark:border-slate-700 dark:bg-slate-900/95">
                <input name="titre" value="<?php echo e(old('titre', $acte->titre)); ?>" class="input mr-2 w-72" aria-label="Titre du document">
                <button type="button" class="btn-ghost btn-sm" title="Annuler (Ctrl+Z)" @mousedown.prevent="cmd('undo')">↶</button>
                <button type="button" class="btn-ghost btn-sm" title="Rétablir (Ctrl+Y)" @mousedown.prevent="cmd('redo')">↷</button>
                <span class="mx-1 h-5 w-px bg-slate-200 dark:bg-slate-700"></span>
                <select class="input !w-auto !py-1 text-sm" title="Style du paragraphe" @change="cmd('formatBlock', $event.target.value); $event.target.value = ''">
                    <option value="">Style…</option><option value="p">Paragraphe</option><option value="h2">Titre 1</option><option value="h3">Titre 2</option><option value="h4">Titre 3</option>
                </select>
                <select class="input !w-auto !py-1 text-sm" title="Taille du texte" @change="cmd('fontSize', $event.target.value); $event.target.value = ''">
                    <option value="">Taille…</option><option value="2">Petite (10 pt)</option><option value="3">Normale (12 pt)</option><option value="4">Grande (14 pt)</option><option value="5">Très grande (18 pt)</option>
                </select>
                <span class="mx-1 h-5 w-px bg-slate-200 dark:bg-slate-700"></span>
                <button type="button" class="outil btn-ghost btn-sm font-bold" :class="etat.bold && 'actif'" title="Gras (Ctrl+B)" @mousedown.prevent="cmd('bold')">G</button>
                <button type="button" class="outil btn-ghost btn-sm italic" :class="etat.italic && 'actif'" title="Italique (Ctrl+I)" @mousedown.prevent="cmd('italic')">I</button>
                <button type="button" class="outil btn-ghost btn-sm underline" :class="etat.underline && 'actif'" title="Souligné (Ctrl+U)" @mousedown.prevent="cmd('underline')">S</button>
                <span class="mx-1 h-5 w-px bg-slate-200 dark:bg-slate-700"></span>
                <?php $__currentLoopData = [['justifyLeft', 'Aligner à gauche', '⫷'], ['justifyCenter', 'Centrer', '☰'], ['justifyRight', 'Aligner à droite', '⫸'], ['justifyFull', 'Justifier', '≡']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$c, $t, $s]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="outil btn-ghost btn-sm" :class="etat.<?php echo e($c); ?> && 'actif'" title="<?php echo e($t); ?>" aria-label="<?php echo e($t); ?>" @mousedown.prevent="cmd('<?php echo e($c); ?>')"><?php echo e($s); ?></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <span class="mx-1 h-5 w-px bg-slate-200 dark:bg-slate-700"></span>
                <button type="button" class="outil btn-ghost btn-sm" :class="etat.insertUnorderedList && 'actif'" title="Liste à puces" @mousedown.prevent="cmd('insertUnorderedList')">• Liste</button>
                <button type="button" class="outil btn-ghost btn-sm" :class="etat.insertOrderedList && 'actif'" title="Liste numérotée" @mousedown.prevent="cmd('insertOrderedList')">1. Liste</button>
                <span class="ml-auto pr-1 text-xs text-slate-500" title="Estimation d’après l’aperçu ; le PDF peut différer légèrement">
                    ≈ <b x-text="pages"></b> page<span x-show="pages > 1">s</span> A4
                    <span x-show="modifie" class="ml-2 text-amber-600">· non enregistré</span>
                </span>
            </div>
        </div>

        <input type="hidden" name="contenu" x-ref="c">
        <div class="overflow-x-auto rounded-2xl bg-slate-100 py-8 print:bg-transparent print:p-0 dark:bg-slate-800/60">
            <div x-ref="ed" contenteditable="true" spellcheck="true" lang="fr" class="a4-page print-area shadow-xl" role="textbox" aria-multiline="true" aria-label="Contenu du document"
                 @input="modifie = true; mesurer()" @keyup="etatOutils()" @mouseup="etatOutils()"><?php echo \App\Services\Actes\HtmlActe::nettoyer($acte->contenu); ?></div>
        </div>
        <div x-ref="mm" style="position:absolute;visibility:hidden;pointer-events:none;width:1px;height:255mm" aria-hidden="true"></div>
    </form>

    <script>
        function editeurActe() {
            return {
                modifie: false, pages: 1, copie: false, etat: {},
                init() {
                    document.execCommand('defaultParagraphSeparator', false, 'p');
                    this.$nextTick(() => this.mesurer());
                    window.addEventListener('resize', () => this.mesurer());
                    window.addEventListener('beforeunload', e => { if (this.modifie) { e.preventDefault(); e.returnValue = ''; } });
                },
                cmd(nom, valeur = null) {
                    if (!valeur && ['formatBlock', 'fontSize'].includes(nom)) return;
                    this.$refs.ed.focus();
                    document.execCommand(nom, false, nom === 'formatBlock' ? '<' + valeur + '>' : valeur);
                    this.modifie = true;
                    this.mesurer();
                    this.etatOutils();
                },
                etatOutils() {
                    const e = {};
                    ['bold', 'italic', 'underline', 'justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull', 'insertUnorderedList', 'insertOrderedList']
                        .forEach(c => { try { e[c] = document.queryCommandState(c); } catch (_) { e[c] = false; } });
                    this.etat = e;
                },
                /** Nombre de pages A4 : hauteur du texte / hauteur utile d'une page (255 mm). */
                mesurer() {
                    const ed = this.$refs.ed, s = getComputedStyle(ed);
                    const texte = ed.scrollHeight - parseFloat(s.paddingTop) - parseFloat(s.paddingBottom);
                    const page = this.$refs.mm.offsetHeight || 964;
                    this.pages = Math.max(1, Math.ceil((texte - 2) / page));
                },
                enregistrer() { this.$refs.c.value = this.$refs.ed.innerHTML; this.modifie = false; },
                async copier() {
                    const html = this.$refs.ed.innerHTML, texte = this.$refs.ed.innerText;
                    try {
                        await navigator.clipboard.write([new ClipboardItem({ 'text/html': new Blob([html], { type: 'text/html' }), 'text/plain': new Blob([texte], { type: 'text/plain' }) })]);
                    } catch (_) {
                        const sel = getSelection(), r = document.createRange();
                        r.selectNodeContents(this.$refs.ed); sel.removeAllRanges(); sel.addRange(r);
                        document.execCommand('copy'); sel.removeAllRanges();
                    }
                    this.copie = true; setTimeout(() => this.copie = false, 2000);
                },
            };
        }
    </script>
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
<?php /**PATH /var/www/resources/views/actes/edit.blade.php ENDPATH**/ ?>