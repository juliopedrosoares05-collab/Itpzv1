<x-layouts.app title="Nova cobrança">
    <x-pagina-titulo titulo="Nova cobrança" subtitulo="Gerar referência de cobrança para um estudante." />
    <div style="margin-bottom:12px;"><a href="{{ route('financeiro.cobrancas.index') }}" class="btn btn-secondary">← Voltar</a></div>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('financeiro.cobrancas.store') }}" style="display:grid; gap:14px; max-width:900px;">
            @csrf
            <div style="display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
                <div>
                    <label class="form-label" for="estudante_id">Estudante *</label>
                    <select class="form-input" id="estudante_id" name="estudante_id" required>
                        <option value="">Seleccionar...</option>
                        @foreach($estudantes as $e)
                            <option value="{{ $e->id }}" @selected(old('estudante_id') == $e->id)>{{ $e->numero_estudante }} - {{ $e->nome_completo }}</option>
                        @endforeach
                    </select>
                    @error('estudante_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="tipo_emolumento_id">Emolumento *</label>
                    <select class="form-input" id="tipo_emolumento_id" name="tipo_emolumento_id" required>
                        <option value="">Seleccionar...</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" @selected(old('tipo_emolumento_id') == $tipo->id)>{{ $tipo->nome }}</option>
                        @endforeach
                    </select>
                    @error('tipo_emolumento_id')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="ano_lectivo_id">Ano lectivo</label>
                    <select class="form-input" id="ano_lectivo_id" name="ano_lectivo_id">
                        <option value="">-</option>
                        @foreach($anos as $ano)
                            <option value="{{ $ano->id }}" @selected(old('ano_lectivo_id') == $ano->id)>{{ $ano->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="matricula_id">Matrícula (opcional)</label>
                    <select class="form-input" id="matricula_id" name="matricula_id">
                        <option value="">-</option>
                        @foreach($matriculas as $m)
                            <option value="{{ $m->id }}" @selected(old('matricula_id') == $m->id)>{{ $m->numero_matricula }} - {{ $m->estudante?->nome_completo }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="periodo_referencia">Período de referência (mensalidade)</label>
                    <input class="form-input" id="periodo_referencia" name="periodo_referencia" value="{{ old('periodo_referencia') }}" placeholder="Ex.: 2026-03" maxlength="20">
                    @error('periodo_referencia')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="valor_mzn">Valor (MZN) *</label>
                    <input class="form-input" id="valor_mzn" name="valor_mzn" type="number" step="0.01" min="0.01" value="{{ old('valor_mzn') }}" required>
                    @error('valor_mzn')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label" for="data_vencimento">Data de vencimento</label>
                    <input class="form-input" id="data_vencimento" name="data_vencimento" type="date" value="{{ old('data_vencimento') }}">
                </div>
            </div>
            <div>
                <label class="form-label" for="descricao">Descrição *</label>
                <input class="form-input" id="descricao" name="descricao" value="{{ old('descricao') }}" required maxlength="255" placeholder="Ex.: Mensalidade Março 2026">
                @error('descricao')<p style="margin:6px 0 0; color:var(--erro-t); font-size:13px;">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label" for="observacao">Observação</label>
                <input class="form-input" id="observacao" name="observacao" value="{{ old('observacao') }}" maxlength="500">
            </div>
            <div><button type="submit" class="btn btn-primary">Gerar cobrança/referência</button></div>
        </form>
    </div></div>
</x-layouts.app>
