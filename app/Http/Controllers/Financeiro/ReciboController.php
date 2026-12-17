<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\Recibo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReciboController extends Controller
{
    public function index(Request $request): View
    {
        $recibos = Recibo::query()
            ->with(['cobranca.estudante', 'cobranca.tipoEmolumento', 'emitidoPor'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $termo = trim((string) $request->query('q'));
                $q->where('numero_recibo', 'like', "%{$termo}%")
                    ->orWhereHas('cobranca.estudante', function ($qe) use ($termo) {
                        $qe->where('nome_completo', 'like', "%{$termo}%")
                            ->orWhere('numero_estudante', 'like', "%{$termo}%");
                    });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('financeiro.recibos.index', compact('recibos'));
    }

    public function show(Recibo $recibo): View
    {
        $recibo->load(['cobranca.estudante.curso', 'cobranca.tipoEmolumento', 'cobranca.anoLectivo', 'cobranca.matricula', 'emitidoPor', 'cobranca.confirmadoPor']);
        return view('financeiro.recibos.show', compact('recibo'));
    }

    public function download(Recibo $recibo): Response
    {
        $recibo->load(['cobranca.estudante.curso', 'cobranca.tipoEmolumento', 'cobranca.anoLectivo', 'cobranca.matricula', 'emitidoPor', 'cobranca.confirmadoPor']);
        $pdf = Pdf::loadView('financeiro.recibos.pdf', [
            'recibo' => $recibo,
            'instituto' => config('instituto'),
        ])->setPaper('a4', 'portrait');

        $nome = 'recibo-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $recibo->numero_recibo) . '.pdf';
        return $pdf->download($nome);
    }
}
