<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\AnoLectivo;
use App\Models\Cobranca;
use App\Models\TipoEmolumento;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RelatorioController extends Controller
{
    private const ESTADOS = [
        Cobranca::ESTADO_PENDENTE,
        Cobranca::ESTADO_PAGA,
        Cobranca::ESTADO_CANCELADA,
    ];

    public function index(Request $request): View
    {
        $filtros = $this->filtros($request);
        $base = $this->consulta($filtros);

        return view('financeiro.relatorios.index', [
            'filtros' => $filtros,
            'totais' => $this->totais($base),
            'grupos' => $this->grupos($base, $filtros['agrupar']),
            'anos' => AnoLectivo::query()->orderByDesc('nome')->get(),
            'tipos' => TipoEmolumento::query()->orderBy('nome')->get(),
        ]);
    }

    public function exportar(Request $request): StreamedResponse
    {
        $filtros = $this->filtros($request);
        $grupos = $this->grupos($this->consulta($filtros), $filtros['agrupar']);

        $nome = 'relatorio-financeiro-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($grupos) {
            $saida = fopen('php://output', 'w');
            fwrite($saida, "\xEF\xBB\xBF");
            fputcsv($saida, ['Grupo', 'Quantidade', 'Pendente (MZN)', 'Pago (MZN)', 'Cancelado (MZN)', 'Total (MZN)'], ';');

            foreach ($grupos as $grupo) {
                fputcsv($saida, [
                    $grupo['rotulo'],
                    $grupo['quantidade'],
                    $this->mznCsv($grupo['pendente_centavos']),
                    $this->mznCsv($grupo['paga_centavos']),
                    $this->mznCsv($grupo['cancelada_centavos']),
                    $this->mznCsv($grupo['total_centavos']),
                ], ';');
            }

            fclose($saida);
        }, $nome, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filtros(Request $request): array
    {
        $dados = $request->validate([
            'ano_lectivo_id' => ['nullable', 'integer', Rule::exists('anos_lectivos', 'id')],
            'periodo_referencia' => ['nullable', 'string', 'max:7', 'regex:/^\\d{4}-(0[1-9]|1[0-2])$/'],
            'tipo_emolumento_id' => ['nullable', 'integer', Rule::exists('tipos_emolumento', 'id')],
            'estado' => ['nullable', Rule::in(self::ESTADOS)],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', Rule::when($request->filled('data_inicio'), ['after_or_equal:data_inicio'])],
            'agrupar' => ['nullable', Rule::in(['tipo', 'periodo'])],
        ], [
            'periodo_referencia.regex' => 'O período de referência deve ter o formato AAAA-MM (ex.: 2026-03).',
        ]);

        return [
            'ano_lectivo_id' => $dados['ano_lectivo_id'] ?? null,
            'periodo_referencia' => $dados['periodo_referencia'] ?? null,
            'tipo_emolumento_id' => $dados['tipo_emolumento_id'] ?? null,
            'estado' => $dados['estado'] ?? null,
            'data_inicio' => $dados['data_inicio'] ?? null,
            'data_fim' => $dados['data_fim'] ?? null,
            'agrupar' => $dados['agrupar'] ?? 'tipo',
        ];
    }

    private function consulta(array $filtros): Builder
    {
        return Cobranca::query()
            ->when($filtros['ano_lectivo_id'], fn (Builder $q, $valor) => $q->where('ano_lectivo_id', $valor))
            ->when($filtros['periodo_referencia'], fn (Builder $q, $valor) => $q->where('periodo_referencia', $valor))
            ->when($filtros['tipo_emolumento_id'], fn (Builder $q, $valor) => $q->where('tipo_emolumento_id', $valor))
            ->when($filtros['estado'], fn (Builder $q, $valor) => $q->where('estado', $valor))
            ->when($filtros['data_inicio'], fn (Builder $q, $valor) => $q->whereDate('created_at', '>=', $valor))
            ->when($filtros['data_fim'], fn (Builder $q, $valor) => $q->whereDate('created_at', '<=', $valor));
    }

    private function totais(Builder $base): array
    {
        $linha = (clone $base)->selectRaw(
            'COUNT(*) as quantidade,
             COALESCE(SUM(CASE WHEN estado = ? THEN valor_centavos ELSE 0 END), 0) as pendente_centavos,
             COALESCE(SUM(CASE WHEN estado = ? THEN valor_centavos ELSE 0 END), 0) as paga_centavos,
             COALESCE(SUM(CASE WHEN estado = ? THEN valor_centavos ELSE 0 END), 0) as cancelada_centavos,
             COALESCE(SUM(valor_centavos), 0) as total_centavos',
            self::ESTADOS
        )->first();

        $pendente = (int) $linha->pendente_centavos;
        $paga = (int) $linha->paga_centavos;
        $cancelada = (int) $linha->cancelada_centavos;
        $total = (int) $linha->total_centavos;

        return [
            'quantidade' => (int) $linha->quantidade,
            'pendente_centavos' => $pendente,
            'paga_centavos' => $paga,
            'cancelada_centavos' => $cancelada,
            'total_centavos' => $total,
            'pendente' => $this->formatarMzn($pendente),
            'paga' => $this->formatarMzn($paga),
            'cancelada' => $this->formatarMzn($cancelada),
            'total' => $this->formatarMzn($total),
        ];
    }

    private function grupos(Builder $base, string $agrupar): array
    {
        $campo = $agrupar === 'periodo' ? 'periodo_referencia' : 'tipo_emolumento_id';

        $linhas = (clone $base)
            ->selectRaw(
                "{$campo} as grupo,
                 COUNT(*) as quantidade,
                 COALESCE(SUM(CASE WHEN estado = ? THEN valor_centavos ELSE 0 END), 0) as pendente_centavos,
                 COALESCE(SUM(CASE WHEN estado = ? THEN valor_centavos ELSE 0 END), 0) as paga_centavos,
                 COALESCE(SUM(CASE WHEN estado = ? THEN valor_centavos ELSE 0 END), 0) as cancelada_centavos,
                 COALESCE(SUM(valor_centavos), 0) as total_centavos",
                self::ESTADOS
            )
            ->groupBy($campo)
            ->orderBy($campo)
            ->get();

        $tipos = $agrupar === 'periodo'
            ? []
            : TipoEmolumento::query()->pluck('nome', 'id')->all();

        return $linhas->map(function ($linha) use ($agrupar, $tipos) {
            if ($agrupar === 'periodo') {
                $rotulo = $linha->grupo ?: 'Sem período';
            } else {
                $rotulo = $tipos[$linha->grupo] ?? 'Tipo removido';
            }

            return [
                'rotulo' => $rotulo,
                'quantidade' => (int) $linha->quantidade,
                'pendente_centavos' => (int) $linha->pendente_centavos,
                'paga_centavos' => (int) $linha->paga_centavos,
                'cancelada_centavos' => (int) $linha->cancelada_centavos,
                'total_centavos' => (int) $linha->total_centavos,
                'pendente' => $this->formatarMzn((int) $linha->pendente_centavos),
                'paga' => $this->formatarMzn((int) $linha->paga_centavos),
                'cancelada' => $this->formatarMzn((int) $linha->cancelada_centavos),
                'total' => $this->formatarMzn((int) $linha->total_centavos),
            ];
        })->all();
    }

    private function formatarMzn(int $centavos): string
    {
        $sinal = $centavos < 0 ? '-' : '';
        $absoluto = abs($centavos);

        return $sinal.number_format(intdiv($absoluto, 100), 0, ',', '.').','.str_pad((string) ($absoluto % 100), 2, '0', STR_PAD_LEFT).' MZN';
    }

    private function mznCsv(int $centavos): string
    {
        $sinal = $centavos < 0 ? '-' : '';
        $absoluto = abs($centavos);

        return $sinal.intdiv($absoluto, 100).'.'.str_pad((string) ($absoluto % 100), 2, '0', STR_PAD_LEFT);
    }
}
