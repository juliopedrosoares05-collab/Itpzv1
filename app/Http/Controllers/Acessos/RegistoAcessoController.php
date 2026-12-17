<?php

namespace App\Http\Controllers\Acessos;

use App\Http\Controllers\Controller;
use App\Models\RegistoAcesso;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistoAcessoController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $this->filtros($request);

        return view('acessos.registos.index', [
            'registos' => $this->consulta($filtros)
                ->orderByDesc('criado_em')
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString(),
            'titulo' => 'Registos de acesso',
            'subtitulo' => 'Histórico de entradas, saídas e confirmações 2FA.',
            'mostraUtilizador' => true,
            'filtros' => $filtros,
            'acoes' => RegistoAcesso::ACOES,
        ]);
    }

    public function exportar(Request $request): StreamedResponse
    {
        $filtros = $this->filtros($request);

        return response()->streamDownload(function () use ($filtros): void {
            $saida = fopen('php://output', 'w');
            fwrite($saida, "\xEF\xBB\xBF");
            fputcsv($saida, ['Data', 'Utilizador', 'Evento', 'IP', 'Navegador'], ';');

            $registos = $this->consulta($filtros)
                ->orderByDesc('criado_em')
                ->orderByDesc('id')
                ->cursor();

            foreach ($registos as $registo) {
                fputcsv($saida, [
                    $registo->criado_em?->format('d/m/Y H:i'),
                    $registo->utilizador?->nome ?? $registo->utilizador_nome,
                    $registo->acaoLabel(),
                    $registo->ip,
                    $registo->agente_utilizador,
                ], ';');
            }

            fclose($saida);
        }, 'registos-acesso-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function meus(Request $request): View
    {        $filtros = $this->filtros($request);

        return view('acessos.registos.index', [
            'registos' => $this->consulta($filtros)
                ->where('utilizador_id', $request->user()->id)
                ->orderByDesc('criado_em')
                ->orderByDesc('id')
                ->paginate(20)
                ->withQueryString(),
            'titulo' => 'Meus acessos',
            'subtitulo' => 'Histórico de acessos da sua conta.',
            'mostraUtilizador' => false,
            'filtros' => $filtros,
            'acoes' => RegistoAcesso::ACOES,
        ]);
    }

    /**
     * @return array{q:string,acao:string,data_inicio:?string,data_fim:?string}
     */
    private function filtros(Request $request): array
    {
        $dados = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'acao' => ['nullable', 'string', Rule::in(array_keys(RegistoAcesso::ACOES))],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', Rule::when($request->filled('data_inicio'), ['after_or_equal:data_inicio'])],
        ]);

        return [
            'q' => trim((string) ($dados['q'] ?? '')),
            'acao' => (string) ($dados['acao'] ?? ''),
            'data_inicio' => $dados['data_inicio'] ?? null,
            'data_fim' => $dados['data_fim'] ?? null,
        ];
    }

    private function consulta(array $filtros): Builder
    {
        return RegistoAcesso::query()
            ->with('utilizador')
            ->when($filtros['q'] !== '', function (Builder $query) use ($filtros): void {
                $pesquisa = $filtros['q'];
                $query->where(function (Builder $q) use ($pesquisa): void {
                    $q->where('utilizador_nome', 'like', "%{$pesquisa}%")
                        ->orWhere('ip', 'like', "%{$pesquisa}%")
                        ->orWhereHas('utilizador', function (Builder $u) use ($pesquisa): void {
                            $u->where('nome', 'like', "%{$pesquisa}%")
                                ->orWhere('utilizador', 'like', "%{$pesquisa}%");
                        });
                });
            })
            ->when($filtros['acao'] !== '', fn (Builder $q) => $q->where('acao', $filtros['acao']))
            ->when($filtros['data_inicio'], fn (Builder $q, $valor) => $q->whereDate('criado_em', '>=', $valor))
            ->when($filtros['data_fim'], fn (Builder $q, $valor) => $q->whereDate('criado_em', '<=', $valor));
    }
}
