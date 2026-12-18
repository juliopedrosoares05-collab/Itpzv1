<x-layouts.app title="Dados do Estudante">
    <x-pagina-titulo titulo="Dados do Estudante" subtitulo="Consulte os dados registados no instituto. Para correcções, contacte a Secretaria Académica." />

    <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap; margin-bottom:16px;">
        <div>
            <h1 style="margin:0; font-size:24px; color:var(--texto);">{{ $estudante->nome_completo }}</h1>
            <p style="margin:6px 0 0; color:var(--texto-suave);">
                Nº {{ $estudante->numero_estudante }} · {{ $estudante->curso?->codigo }} — {{ $estudante->curso?->nome }}
            </p>
        </div>
        <div>
            @if($estudante->activo)
                <span class="badge badge-success">Activo</span>
            @else
                <span class="badge badge-danger">Inactivo</span>
            @endif
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Identificação</h2>
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><div class="form-label">Nome completo</div><div>{{ $estudante->nome_completo }}</div></div>
                <div><div class="form-label">Número de estudante</div><div>{{ $estudante->numero_estudante }}</div></div>
                <div><div class="form-label">Sexo</div><div>{{ $estudante->sexo === 'M' ? 'Masculino' : ($estudante->sexo === 'F' ? 'Feminino' : '-') }}</div></div>
                <div><div class="form-label">Data de nascimento</div><div>{{ optional($estudante->data_nascimento)->format('d/m/Y') ?: '-' }}</div></div>
                <div><div class="form-label">Naturalidade</div><div>{{ $estudante->naturalidade ?: '-' }}</div></div>
                <div><div class="form-label">Província / Distrito</div><div>{{ trim(($estudante->provincia ?? '').' / '.($estudante->distrito ?? ''), ' /') ?: '-' }}</div></div>
                <div><div class="form-label">BI / Documento</div><div>{{ $estudante->bi_numero ?: '-' }}</div></div>
                <div><div class="form-label">NUIT</div><div>{{ $estudante->nuit ?: '-' }}</div></div>
                <div><div class="form-label">Estado civil</div><div>{{ $estudante->estado_civil ?: '-' }}</div></div>
                <div style="grid-column:1/-1;"><div class="form-label">Morada</div><div>{{ $estudante->morada ?: '-' }}</div></div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Contactos</h2>
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><div class="form-label">Telefone</div><div>{{ $estudante->telefone ?: '-' }}</div></div>
                <div><div class="form-label">Email</div><div>{{ $estudante->email ?: '-' }}</div></div>
                <div><div class="form-label">Utilizador de acesso</div><div>{{ $estudante->utilizador?->utilizador ?: '-' }}</div></div>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Dados académicos</h2>
            <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                <div><div class="form-label">Curso</div><div>{{ $estudante->curso?->nome ?: '-' }}</div></div>
                <div><div class="form-label">Ano de ingresso</div><div>{{ $estudante->ano_ingresso ?: '-' }}</div></div>
                <div><div class="form-label">Regime</div><div>{{ $estudante->regime ?: '-' }}</div></div>
                <div><div class="form-label">Turno</div><div>{{ $estudante->turno ?: '-' }}</div></div>
                <div><div class="form-label">Centro</div><div>{{ $estudante->centro ?: '-' }}</div></div>
                <div><div class="form-label">Nome do pai</div><div>{{ $estudante->nome_pai ?: '-' }}</div></div>
                <div><div class="form-label">Nome da mãe</div><div>{{ $estudante->nome_mae ?: '-' }}</div></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 style="margin:0 0 12px; font-size:17px; color:var(--texto);">Matrícula</h2>
            @if($matricula)
                <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                    <div><div class="form-label">Número de matrícula</div><div>{{ $matricula->numero_matricula }}</div></div>
                    <div><div class="form-label">Ano lectivo</div><div>{{ $matricula->anoLectivo?->nome ?: '-' }}</div></div>
                    <div><div class="form-label">Curso</div><div>{{ $matricula->curso?->nome ?: '-' }}</div></div>
                    <div><div class="form-label">Nível</div><div>{{ $matricula->nivel?->nome ?: '-' }}</div></div>
                    <div><div class="form-label">Turma</div><div>{{ $matricula->turma?->nome ?: '-' }}</div></div>
                    <div><div class="form-label">Data da matrícula</div><div>{{ optional($matricula->data_matricula)->format('d/m/Y') ?: '-' }}</div></div>
                    <div><div class="form-label">Estado</div><div>{{ ucfirst($matricula->estado) }}</div></div>
                </div>
            @else
                <p style="margin:0; color:var(--texto-suave);">Ainda não existe matrícula registada.</p>
            @endif
        </div>
    </div>
</x-layouts.app>
