<x-layouts.app :title="$titulo">
    <x-pagina-titulo :titulo="$titulo" :subtitulo="$subtitulo" />

    @if($tipos->isNotEmpty())
        <div class="card" style="margin-bottom:16px;">
            <div class="card-body">
                <h3 style="margin:0 0 10px; font-size:16px; color:var(--texto);">{{ $labelGerar }}</h3>
                <p style="margin:0 0 12px; color:var(--texto-suave); font-size:13px;">Seleccione o item para gerar uma referência. O valor é definido pela tabela de preços do instituto.</p>
                <form method="POST" action="{{ route($gerarRoute) }}" class="filtros" style="align-items:flex-end;">
                    @csrf
                    <div class="filtros-campo" style="min-width:240px;">
                        <label class="form-label" for="tipo_emolumento_id">{{ $labelEmolumento }} *</label>
                        <select class="form-input" id="tipo_emolumento_id" name="tipo_emolumento_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" @selected(old('tipo_emolumento_id') == $tipo->id)>{{ $tipo->nome }}</option>
                            @endforeach
                        </select>
                        @error('tipo_emolumento_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                    </div>
                    @if($mostrarPeriodo)
                        <div class="filtros-campo" style="min-width:180px;">
                            <label class="form-label" for="periodo_referencia">Mês de referência *</label>
                            <input class="form-input" id="periodo_referencia" name="periodo_referencia" value="{{ old('periodo_referencia') }}" placeholder="AAAA-MM" maxlength="7" inputmode="numeric" required>
                            @error('periodo_referencia')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                    @else
                        <div class="filtros-campo" style="min-width:180px;">
                            <label class="form-label" for="periodo_referencia">Período (opcional)</label>
                            <input class="form-input" id="periodo_referencia" name="periodo_referencia" value="{{ old('periodo_referencia') }}" placeholder="AAAA-MM" maxlength="7" inputmode="numeric">
                            @error('periodo_referencia')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                    @endif
                    <div class="filtros-acoes">
                        <button type="submit" class="btn btn-primary">Gerar referência</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($modo === 'mensalidades')
        <div class="card" style="margin-bottom:16px;">
            <div class="card-body">
                <h3 style="margin:0 0 10px; font-size:16px; color:var(--texto);">Gerar mensalidades de todos os meses</h3>
                <p style="margin:0 0 12px; color:var(--texto-suave); font-size:13px;">Gera as referências de mensalidade de Janeiro a Dezembro do ano indicado. Meses já gerados não são duplicados.</p>
                @if($tipos->isNotEmpty())
                    <form method="POST" action="{{ route('portal.mensalidades.gerar-ano') }}" class="filtros" style="align-items:flex-end;">
                        @csrf
                        <div class="filtros-campo" style="min-width:240px;">
                            <label class="form-label" for="tipo_emolumento_id_ano">Mensalidade *</label>
                            <select class="form-input" id="tipo_emolumento_id_ano" name="tipo_emolumento_id" required>
                                <option value="">Seleccionar...</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                                @endforeach
                            </select>
                            @error('tipo_emolumento_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                        <div class="filtros-campo" style="min-width:140px;">
                            <label class="form-label" for="ano_referencia">Ano *</label>
                            <input class="form-input" id="ano_referencia" name="ano_referencia" type="number" min="2020" max="2100" value="{{ old('ano_referencia', now()->year) }}" required>
                            @error('ano_referencia')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                        </div>
                        <div class="filtros-acoes">
                            <button type="submit" class="btn btn-primary">Gerar mensalidades do ano</button>
                        </div>
                    </form>
                @else
                    <p style="margin:0 0 12px; color:var(--aviso-t); font-size:13px;">Não existe um tipo de mensalidade configurado. Contacte a Tesouraria/Secretaria.</p>
                    <button type="button" class="btn btn-primary" disabled>Gerar mensalidades do ano</button>
                @endif
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-body card-body--tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th style="text-align:left; padding:10px 12px;">Referência</th>
                        <th style="text-align:left; padding:10px 12px;">{{ $labelEmolumento }}</th>
                        <th style="text-align:left; padding:10px 12px;">Período</th>
                        <th style="text-align:left; padding:10px 12px;">Valor</th>
                        <th style="text-align:left; padding:10px 12px;">Vencimento</th>
                        <th style="text-align:left; padding:10px 12px;">Estado</th>
                        <th style="text-align:left; padding:10px 12px;">Recibo</th>
                        <th style="text-align:left; padding:10px 12px;">Ficha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cobrancas as $c)
                        <tr>
                            <td style="padding:10px 12px; font-weight:700;">{{ $c->referencia }}</td>
                            <td style="padding:10px 12px;">{{ $c->tipoEmolumento?->nome ?? $c->descricao }}</td>
                            <td style="padding:10px 12px;">{{ $c->periodo_referencia ?: '-' }}</td>
                            <td class="col-num" style="padding:10px 12px;">{{ $c->valorFormatado() }}</td>
                            <td style="padding:10px 12px;">{{ optional($c->data_vencimento)->format('d/m/Y') ?: '-' }}</td>
                            <td style="padding:10px 12px;">
                                @if($c->estado === 'paga')
                                    <span class="badge badge-success">Paga</span>
                                @elseif($c->estado === 'cancelada')
                                    <span class="badge badge-danger">Cancelada</span>
                                @else
                                    <span class="badge badge-warning">Pendente</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px;">
                                @if($c->recibo)
                                    <a href="{{ route($reciboRoute, $c->recibo) }}" class="btn btn-secondary btn-sm">{{ $c->recibo->numero_recibo }}</a>
                                @else
                                    <span style="color:var(--texto-suave);">-</span>
                                @endif
                            </td>
                            <td style="padding:10px 12px;">
                                <a href="{{ route('portal.cobrancas.ficha', $c) }}" class="btn btn-secondary btn-sm">Ficha</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding:16px 12px; color:var(--texto-suave);">{{ $vazio }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
