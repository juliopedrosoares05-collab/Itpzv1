<x-layouts.app title="Ficha do estudante">
    <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap; margin-bottom:16px;">
        <div>
            <h1 style="margin:0; font-size:24px; color:var(--texto);">{{ $estudante->nome_completo }}</h1>
            <p style="margin:6px 0 0; color:var(--texto-suave);">Nº {{ $estudante->numero_estudante }} · {{ $estudante->curso?->codigo }} — {{ $estudante->curso?->nome }}</p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            @if(auth()->user()?->hasAnyRole(['administrador','secretaria']))
                <a href="{{ route('estudantes.edit', $estudante) }}" class="btn btn-primary">Editar</a>
            @endif
            <a href="{{ route('estudantes.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>

    <div class="card" style="margin-bottom:16px;">
        <div class="card-body" style="display:grid; gap:12px; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
            <div><div class="form-label">Estado</div><div>@if($estudante->activo)<span class="badge badge-success">Activo</span>@else<span class="badge badge-danger">Inactivo</span>@endif</div></div>
            <div><div class="form-label">Sexo</div><div>{{ $estudante->sexo === 'M' ? 'Masculino' : ($estudante->sexo === 'F' ? 'Feminino' : '-') }}</div></div>
            <div><div class="form-label">Data de nascimento</div><div>{{ optional($estudante->data_nascimento)->format('d/m/Y') ?? '-' }}</div></div>
            <div><div class="form-label">BI / Documento</div><div>{{ $estudante->bi_numero ?? '-' }}</div></div>
            <div><div class="form-label">NUIT</div><div>{{ $estudante->nuit ?? '-' }}</div></div>
            <div><div class="form-label">Telefone</div><div>{{ $estudante->telefone ?? '-' }}</div></div>
            <div><div class="form-label">Email</div><div>{{ $estudante->email ?? '-' }}</div></div>
            <div><div class="form-label">Naturalidade</div><div>{{ $estudante->naturalidade ?? '-' }}</div></div>
            <div><div class="form-label">Província / Distrito</div><div>{{ trim(($estudante->provincia ?? '').' / '.($estudante->distrito ?? ''), ' /') ?: '-' }}</div></div>
            <div style="grid-column:1/-1;"><div class="form-label">Morada</div><div>{{ $estudante->morada ?? '-' }}</div></div>
            <div><div class="form-label">Nome do pai</div><div>{{ $estudante->nome_pai ?? '-' }}</div></div>
            <div><div class="form-label">Nome da mãe</div><div>{{ $estudante->nome_mae ?? '-' }}</div></div>
            <div><div class="form-label">Ano de ingresso</div><div>{{ $estudante->ano_ingresso }}</div></div>
            <div><div class="form-label">Regime</div><div>{{ $estudante->regime ?? '-' }}</div></div>
            <div><div class="form-label">Turno</div><div>{{ $estudante->turno ?? '-' }}</div></div>
            <div><div class="form-label">Centro</div><div>{{ $estudante->centro ?? '-' }}</div></div>
            <div><div class="form-label">Estado civil</div><div>{{ $estudante->estado_civil ?? '-' }}</div></div>
            <div><div class="form-label">Conta de acesso</div><div>{{ $estudante->utilizador?->utilizador ?? '-' }}</div></div>
            <div style="grid-column:1/-1;"><div class="form-label">Observações</div><div>{{ $estudante->observacoes ?? '-' }}</div></div>
        </div>
    </div>

    @if(auth()->user()?->hasRole('administrador'))
        <div class="card">
            <div class="card-body" style="display:flex; justify-content:space-between; gap:12px; align-items:center; flex-wrap:wrap;">
                <div>
                    <div style="font-weight:600; color:var(--texto);">Estado da conta</div>
                    <div style="color:var(--texto-suave); font-size:14px;">Apenas o administrador pode desactivar/activar estudantes.</div>
                </div>
                <form method="POST" action="{{ route('estudantes.estado', $estudante) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn {{ $estudante->activo ? 'btn-danger' : 'btn-primary' }}">
                        {{ $estudante->activo ? 'Desactivar estudante' : 'Activar estudante' }}
                    </button>
                </form>
            </div>
        </div>
    @endif
</x-layouts.app>
