<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Dados do Estudante']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dados do Estudante']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal7503744f92753bd0c824e0520708ed3f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7503744f92753bd0c824e0520708ed3f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagina-titulo','data' => ['titulo' => 'Dados do Estudante','subtitulo' => 'Consulte os dados registados no instituto. Para correcções, contacte a Secretaria Académica.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagina-titulo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['titulo' => 'Dados do Estudante','subtitulo' => 'Consulte os dados registados no instituto. Para correcções, contacte a Secretaria Académica.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7503744f92753bd0c824e0520708ed3f)): ?>
<?php $attributes = $__attributesOriginal7503744f92753bd0c824e0520708ed3f; ?>
<?php unset($__attributesOriginal7503744f92753bd0c824e0520708ed3f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7503744f92753bd0c824e0520708ed3f)): ?>
<?php $component = $__componentOriginal7503744f92753bd0c824e0520708ed3f; ?>
<?php unset($__componentOriginal7503744f92753bd0c824e0520708ed3f); ?>
<?php endif; ?>

    <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap; margin-bottom:16px;">
        <div>
            <h1 style="margin:0; font-size:24px; color:var(--texto);"><?php echo e($estudante->nome_completo); ?></h1>
            <p style="margin:6px 0 0; color:var(--texto-suave);">
                Nº <?php echo e($estudante->numero_estudante); ?> · <?php echo e($estudante->curso?->codigo); ?> — <?php echo e($estudante->curso?->nome); ?>

            </p>
        </div>
        <div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($estudante->activo): ?>
                <span class="badge badge-success">Activo</span>
            <?php else: ?>
                <span class="badge badge-danger">Inactivo</span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Identificação</h2>
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><div class="form-label">Nome completo</div><div><?php echo e($estudante->nome_completo); ?></div></div>
                <div><div class="form-label">Número de estudante</div><div><?php echo e($estudante->numero_estudante); ?></div></div>
                <div><div class="form-label">Sexo</div><div><?php echo e($estudante->sexo === 'M' ? 'Masculino' : ($estudante->sexo === 'F' ? 'Feminino' : '-')); ?></div></div>
                <div><div class="form-label">Data de nascimento</div><div><?php echo e(optional($estudante->data_nascimento)->format('d/m/Y') ?: '-'); ?></div></div>
                <div><div class="form-label">Naturalidade</div><div><?php echo e($estudante->naturalidade ?: '-'); ?></div></div>
                <div><div class="form-label">Província / Distrito</div><div><?php echo e(trim(($estudante->provincia ?? '').' / '.($estudante->distrito ?? ''), ' /') ?: '-'); ?></div></div>
                <div><div class="form-label">BI / Documento</div><div><?php echo e($estudante->bi_numero ?: '-'); ?></div></div>
                <div><div class="form-label">NUIT</div><div><?php echo e($estudante->nuit ?: '-'); ?></div></div>
                <div><div class="form-label">Estado civil</div><div><?php echo e($estudante->estado_civil ?: '-'); ?></div></div>
                <div style="grid-column:1/-1;"><div class="form-label">Morada</div><div><?php echo e($estudante->morada ?: '-'); ?></div></div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Contactos</h2>
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><div class="form-label">Telefone</div><div><?php echo e($estudante->telefone ?: '-'); ?></div></div>
                <div><div class="form-label">Email</div><div><?php echo e($estudante->email ?: '-'); ?></div></div>
                <div><div class="form-label">Utilizador de acesso</div><div><?php echo e($estudante->utilizador?->utilizador ?: '-'); ?></div></div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Dados académicos</h2>
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><div class="form-label">Curso</div><div><?php echo e($estudante->curso?->nome ?: '-'); ?></div></div>
                <div><div class="form-label">Ano de ingresso</div><div><?php echo e($estudante->ano_ingresso ?: '-'); ?></div></div>
                <div><div class="form-label">Regime</div><div><?php echo e($estudante->regime ?: '-'); ?></div></div>
                <div><div class="form-label">Turno</div><div><?php echo e($estudante->turno ?: '-'); ?></div></div>
                <div><div class="form-label">Centro</div><div><?php echo e($estudante->centro ?: '-'); ?></div></div>
                <div><div class="form-label">Nome do pai</div><div><?php echo e($estudante->nome_pai ?: '-'); ?></div></div>
                <div><div class="form-label">Nome da mãe</div><div><?php echo e($estudante->nome_mae ?: '-'); ?></div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Matrícula</h2>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($matricula): ?>
                <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div><div class="form-label">Número de matrícula</div><div><?php echo e($matricula->numero_matricula); ?></div></div>
                    <div><div class="form-label">Ano lectivo</div><div><?php echo e($matricula->anoLectivo?->nome ?: '-'); ?></div></div>
                    <div><div class="form-label">Curso</div><div><?php echo e($matricula->curso?->nome ?: '-'); ?></div></div>
                    <div><div class="form-label">Nível</div><div><?php echo e($matricula->nivel?->nome ?: '-'); ?></div></div>
                    <div><div class="form-label">Turma</div><div><?php echo e($matricula->turma?->nome ?: '-'); ?></div></div>
                    <div><div class="form-label">Data da matrícula</div><div><?php echo e(optional($matricula->data_matricula)->format('d/m/Y') ?: '-'); ?></div></div>
                    <div><div class="form-label">Estado</div><div><?php echo e(ucfirst($matricula->estado)); ?></div></div>
                </div>
            <?php else: ?>
                <p style="margin:0; color:var(--texto-suave);">Ainda não existe matrícula registada.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\Sistema_de_gestão_escolar\resources\views/portal/meus-dados.blade.php ENDPATH**/ ?>