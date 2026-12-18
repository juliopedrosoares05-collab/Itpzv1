<x-layouts.app title="Janelas de inscrição">
    <x-pagina-titulo titulo="Janelas de inscrição" subtitulo="Defina os períodos em que a pré-inscrição pública fica aberta." />

    <div style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <a href="{{ route('janelas-inscricao.create') }}" class="btn btn-primary">Nova janela</a>
        <a href="{{ route('pre-registos.index') }}" class="btn btn-secondary">Pré-registos</a>
    </div>

    @if(session('status'))
        <div class="alert alert-success" role="status" style="margin-bottom:16px;">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="card-body" style="padding:0; overflow:auto;">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Ano</th>
                        <th>Semestre</th>
                        <th>Abertura</th>
                        <th>Fecho</th>
                        <th>Estado</th>
                        <th style="width:180px;">Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($janelas as $janela)
                        @php
                            $aberta = $janela->estaAberta();
                        @endphp
                        <tr>
                            <td style="font-weight:600;">{{ $janela->nome }}</td>
                            <td>{{ $janela->ano }}</td>
                            <td>{{ $janela->semestre }}.º Semestre</td>
                            <td>{{ $janela->inicio_em?->format('d/m/Y H:i') }}</td>
                            <td>{{ $janela->fim_em?->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($aberta)
                                    <span class="badge" style="background:var(--sucesso-fundo); color:var(--sucesso-texto);">Aberta</span>
                                @elseif($janela->activo && $janela->inicio_em?->isFuture())
                                    <span class="badge" style="background:var(--aviso-fundo); color:var(--aviso-texto);">Agendada</span>
                                @elseif($janela->activo)
                                    <span class="badge" style="background:var(--superficie-alt); color:var(--texto-suave);">Fechada</span>
                                @else
                                    <span class="badge" style="background:var(--superficie-alt); color:var(--texto-suave);">Inactiva</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    <a href="{{ route('janelas-inscricao.edit', $janela) }}" class="btn btn-secondary btn-sm">Editar</a>
                                    <form method="POST" action="{{ route('janelas-inscricao.estado', $janela) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-secondary btn-sm">{{ $janela->activo ? 'Desactivar' : 'Activar' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:24px; text-align:center; color:var(--texto-suave);">Nenhuma janela de inscrição registada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top:16px;">
        {{ $janelas->links() }}
    </div>
</x-layouts.app>
