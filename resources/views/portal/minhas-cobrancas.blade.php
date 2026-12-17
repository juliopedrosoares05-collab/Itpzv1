<x-layouts.app title="Minhas cobranças">
    <x-pagina-titulo titulo="Minhas cobranças / referências" subtitulo="Consulte e gere referências para pagamento de emolumentos." />

    @if($tipos->isNotEmpty())
        <div class="card" style="margin-bottom:16px;"><div class="card-body">
            <h3 style="margin:0 0 10px; font-size:16px; color:var(--texto);">Gerar referência de pagamento</h3>
            <p style="margin:0 0 12px; color:var(--texto-suave); font-size:13px;">Seleccione o emolumento para gerar uma referência. O valor é definido pela tabela de preços do instituto.</p>
            <form method="POST" action="{{ route('portal.minhas-cobrancas.gerar') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
                @csrf
                <div style="min-width:240px;">
                    <label class="form-label" for="tipo_emolumento_id">Emolumento *</label>
                    <select class="form-input" id="tipo_emolumento_id" name="tipo_emolumento_id" required>
                        <option value="">Seleccionar...</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" @selected(old('tipo_emolumento_id') == $tipo->id)>{{ $tipo->nome }}</option>
                        @endforeach
                    </select>
                    @error('tipo_emolumento_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div style="min-width:240px;">
                    <label class="form-label" for="matricula_id">Matrícula (opcional)</label>
                    <select class="form-input" id="matricula_id" name="matricula_id">
                        <option value="">Usar matrícula mais recente</option>
                        @foreach($matriculas as $m)
                            <option value="{{ $m->id }}" @selected(old('matricula_id') == $m->id)>{{ $m->numero_matricula }} - {{ $m->anoLectivo?->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:180px;">
                    <label class="form-label" for="periodo_referencia">Período (mensalidade)</label>
                    <input class="form-input" id="periodo_referencia" name="periodo_referencia" value="{{ old('periodo_referencia') }}" placeholder="AAAA-MM" maxlength="7" inputmode="numeric">
                    @error('periodo_referencia')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Gerar referência</button>
            </form>
        </div></div>
    @endif

    <div class="card"><div class="card-body card-body--tabela">
        <table class="tabela">
            <thead><tr>
                <th style="text-align:left; padding:10px 12px;">Referência</th>
                <th style="text-align:left; padding:10px 12px;">Emolumento</th>
                <th style="text-align:left; padding:10px 12px;">Período</th>
                <th style="text-align:left; padding:10px 12px;">Valor</th>
                <th style="text-align:left; padding:10px 12px;">Vencimento</th>
                <th style="text-align:left; padding:10px 12px;">Estado</th>
                <th style="text-align:left; padding:10px 12px;">Recibo</th>
            </tr></thead>
            <tbody>
                @forelse($cobrancas as $c)
                    <tr>
                        <td style="padding:10px 12px; font-weight:700;">{{ $c->referencia }}</td>
                        <td style="padding:10px 12px;">{{ $c->tipoEmolumento?->nome ?? $c->descricao }}</td>
                        <td style="padding:10px 12px;">{{ $c->periodo_referencia ?: '-' }}</td>
                        <td class="col-num" style="padding:10px 12px;">{{ $c->valorFormatado() }}</td>
                        <td style="padding:10px 12px;">{{ optional($c->data_vencimento)->format('d/m/Y') ?: '-' }}</td>
                        <td style="padding:10px 12px;">
                            @if($c->estado === 'paga')<span class="badge badge-success">Paga</span>
                            @elseif($c->estado === 'cancelada')<span class="badge badge-danger">Cancelada</span>
                            @else<span class="badge badge-warning">Pendente</span>@endif
                        </td>
                        <td style="padding:10px 12px;">
                            @if($c->recibo)
                                <a href="{{ route('portal.minhas-cobrancas.recibo', $c->recibo) }}" class="btn btn-secondary btn-sm">{{ $c->recibo->numero_recibo }}</a>
                            @else
                                <span style="color:var(--texto-suave);">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:16px 12px; color:var(--texto-suave);">Ainda não tem cobranças/referências.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div></div>
</x-layouts.app>
