<?php

use App\Http\Controllers\Acessos\AuditoriaController;
use App\Http\Controllers\Acessos\PerfilController;
use App\Http\Controllers\Acessos\RegistoAcessoController;
use App\Http\Controllers\Acessos\UtilizadorController;
use App\Http\Controllers\Auth\AuthPagesController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PainelController;
use App\Http\Controllers\Estudantes\EstudanteController;
use App\Http\Controllers\Inscricoes\JanelaInscricaoController;
use App\Http\Controllers\Academico\AnoLectivoController;
use App\Http\Controllers\Academico\AtribuicaoDocenteController;
use App\Http\Controllers\Academico\CursoController;
use App\Http\Controllers\Academico\DisciplinaController;
use App\Http\Controllers\Academico\NivelAcademicoController;
use App\Http\Controllers\Academico\PlanoCurricularController;
use App\Http\Controllers\Academico\PeriodoAcademicoController;
use App\Http\Controllers\Academico\TurmaController;
use App\Http\Controllers\Estudantes\AutoRegistoEstudanteController;
use App\Http\Controllers\Estudantes\PreRegistoController;
use App\Http\Controllers\Avaliacoes\AvaliacaoController;
use App\Http\Controllers\Financeiro\CobrancaController;
use App\Http\Controllers\Financeiro\ReciboController;
use App\Http\Controllers\Financeiro\RelatorioController;
use App\Http\Controllers\Financeiro\TabelaPrecoController;
use App\Http\Controllers\Financeiro\TipoEmolumentoController;
use App\Http\Controllers\Inscricoes\MatriculaController;
use App\Http\Controllers\Portal\MinhaAreaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'create'])->name('login');
    Route::post('/autenticar', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/confirmacao', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('/confirmacao', [TwoFactorController::class, 'store'])
        ->middleware('throttle:two-factor')
        ->name('two-factor.store');
    Route::post('/confirmacao/reenviar', [TwoFactorController::class, 'resend'])
        ->middleware('throttle:two-factor')
        ->name('two-factor.resend');

    Route::get('/esqueci-senha', [AuthPagesController::class, 'forgotPassword'])->name('password.request');
    Route::get('/novo-estudante', [AutoRegistoEstudanteController::class, 'create'])->name('novo-estudante');
    Route::post('/novo-estudante', [AutoRegistoEstudanteController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('novo-estudante.store');
    Route::get('/novo-estudante/resultado', [AutoRegistoEstudanteController::class, 'resultado'])->name('novo-estudante.resultado');
    Route::get('/novo-estudante/resultado/ficha', [AutoRegistoEstudanteController::class, 'fichaResultado'])->name('novo-estudante.ficha');
    Route::get('/novo-estudante/resultado/ficha/descarregar', [AutoRegistoEstudanteController::class, 'fichaResultadoDownload'])->name('novo-estudante.ficha.descarregar');
    Route::get('/consulta-pre-registo', [AutoRegistoEstudanteController::class, 'consultaForm'])->name('pre-registo.consulta');
    Route::post('/consulta-pre-registo', [AutoRegistoEstudanteController::class, 'consultar'])
        ->middleware('throttle:10,1')
        ->name('pre-registo.consultar');
    Route::post('/consulta-pre-registo/actualizar', [AutoRegistoEstudanteController::class, 'actualizar'])
        ->middleware('throttle:10,1')
        ->name('pre-registo.actualizar');
    Route::post('/consulta-pre-registo/ficha', [AutoRegistoEstudanteController::class, 'fichaConsulta'])
        ->middleware('throttle:10,1')
        ->name('pre-registo.ficha');
    Route::get('/consulta-pre-registo/ficha/descarregar', [AutoRegistoEstudanteController::class, 'fichaConsultaDownload'])
        ->name('pre-registo.ficha.descarregar');
    Route::post('/consulta-pre-registo/sair', [AutoRegistoEstudanteController::class, 'sairConsulta'])
        ->middleware('throttle:10,1')
        ->name('pre-registo.sair');
    Route::post('/consulta-pre-registo/documentos', [AutoRegistoEstudanteController::class, 'documentoUpload'])
        ->middleware('throttle:10,1')
        ->name('pre-registo.documentos.upload');
    Route::get('/consulta-pre-registo/documentos/{documento}', [AutoRegistoEstudanteController::class, 'documentoDownloadConsulta'])
        ->middleware('throttle:20,1')
        ->name('pre-registo.documentos.download');
});

Route::middleware('auth')->group(function () {
    Route::post('/sair', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('active')->group(function () {
        Route::get('/senha/alterar', [PasswordController::class, 'edit'])->name('password.change');
        Route::put('/senha/alterar', [PasswordController::class, 'update'])->name('password.update');

        Route::get('/inicio', HomeController::class)->name('inicio');
        Route::get('/meus-acessos', [RegistoAcessoController::class, 'meus'])->name('acessos.meus');

        Route::middleware('password.changed')->group(function () {
            Route::get('/painel', [PainelController::class, '__invoke'])->name('painel');

            Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
            Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

            Route::prefix('pre-registos')->name('pre-registos.')->group(function () {
                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/', [PreRegistoController::class, 'index'])->name('index');
                    Route::get('/{preRegisto}', [PreRegistoController::class, 'show'])->whereNumber('preRegisto')->name('show');
                    Route::get('/{preRegisto}/documentos/{documento}', [PreRegistoController::class, 'documentoDownload'])->whereNumber(['preRegisto', 'documento'])->name('documentos.download');
                });

                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::post('/{preRegisto}/confirmar', [PreRegistoController::class, 'confirmar'])->whereNumber('preRegisto')->name('confirmar');
                    Route::post('/{preRegisto}/reenviar-email', [PreRegistoController::class, 'reenviarEmail'])->whereNumber('preRegisto')->name('reenviar-email');
                    Route::patch('/{preRegisto}/documentos/{documento}', [PreRegistoController::class, 'documentoValidar'])->whereNumber(['preRegisto', 'documento'])->name('documentos.validar');
                });
            });

            Route::prefix('academico')->group(function () {
                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/anos-lectivos', [AnoLectivoController::class, 'index'])->name('anos-lectivos.index');
                    Route::get('/anos-lectivos/{anoLectivo}', [AnoLectivoController::class, 'show'])->whereNumber('anoLectivo')->name('anos-lectivos.show');
                });
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/anos-lectivos/criar', [AnoLectivoController::class, 'create'])->name('anos-lectivos.create');
                    Route::post('/anos-lectivos', [AnoLectivoController::class, 'store'])->name('anos-lectivos.store');
                    Route::get('/anos-lectivos/{anoLectivo}/editar', [AnoLectivoController::class, 'edit'])->whereNumber('anoLectivo')->name('anos-lectivos.edit');
                    Route::put('/anos-lectivos/{anoLectivo}', [AnoLectivoController::class, 'update'])->whereNumber('anoLectivo')->name('anos-lectivos.update');
                    Route::patch('/anos-lectivos/{anoLectivo}/actual', [AnoLectivoController::class, 'definirActual'])->whereNumber('anoLectivo')->name('anos-lectivos.actual');
                    Route::patch('/anos-lectivos/{anoLectivo}/estado', [AnoLectivoController::class, 'toggleActivo'])->whereNumber('anoLectivo')->name('anos-lectivos.estado');

                    Route::post('/anos-lectivos/{anoLectivo}/periodos', [PeriodoAcademicoController::class, 'store'])->whereNumber('anoLectivo')->name('anos-lectivos.periodos.store');
                    Route::put('/anos-lectivos/{anoLectivo}/periodos/{periodo}', [PeriodoAcademicoController::class, 'update'])->whereNumber('anoLectivo')->whereNumber('periodo')->name('anos-lectivos.periodos.update');
                    Route::delete('/anos-lectivos/{anoLectivo}/periodos/{periodo}', [PeriodoAcademicoController::class, 'destroy'])->whereNumber('anoLectivo')->whereNumber('periodo')->name('anos-lectivos.periodos.destroy');
                });

                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/cursos', [CursoController::class, 'index'])->name('cursos.index');
                });
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/cursos/criar', [CursoController::class, 'create'])->name('cursos.create');
                    Route::post('/cursos', [CursoController::class, 'store'])->name('cursos.store');
                });
                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/cursos/{curso}', [CursoController::class, 'show'])->whereNumber('curso')->name('cursos.show');
                });
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/cursos/{curso}/editar', [CursoController::class, 'edit'])->whereNumber('curso')->name('cursos.edit');
                    Route::put('/cursos/{curso}', [CursoController::class, 'update'])->whereNumber('curso')->name('cursos.update');
                    Route::patch('/cursos/{curso}/estado', [CursoController::class, 'toggleActivo'])->whereNumber('curso')->name('cursos.estado');

                    Route::post('/cursos/{curso}/niveis', [NivelAcademicoController::class, 'store'])->whereNumber('curso')->name('cursos.niveis.store');
                    Route::put('/cursos/{curso}/niveis/{nivel}', [NivelAcademicoController::class, 'update'])->whereNumber('curso')->whereNumber('nivel')->name('cursos.niveis.update');
                    Route::delete('/cursos/{curso}/niveis/{nivel}', [NivelAcademicoController::class, 'destroy'])->whereNumber('curso')->whereNumber('nivel')->name('cursos.niveis.destroy');

                    Route::get('/disciplinas', [DisciplinaController::class, 'index'])->name('disciplinas.index');
                    Route::get('/disciplinas/criar', [DisciplinaController::class, 'create'])->name('disciplinas.create');
                    Route::post('/disciplinas', [DisciplinaController::class, 'store'])->name('disciplinas.store');
                    Route::get('/disciplinas/{disciplina}/editar', [DisciplinaController::class, 'edit'])->whereNumber('disciplina')->name('disciplinas.edit');
                    Route::put('/disciplinas/{disciplina}', [DisciplinaController::class, 'update'])->whereNumber('disciplina')->name('disciplinas.update');
                    Route::patch('/disciplinas/{disciplina}/estado', [DisciplinaController::class, 'toggleActivo'])->whereNumber('disciplina')->name('disciplinas.estado');

                    Route::get('/cursos/{curso}/plano-curricular', [PlanoCurricularController::class, 'show'])->whereNumber('curso')->name('cursos.plano-curricular.show');
                    Route::post('/cursos/{curso}/plano-curricular', [PlanoCurricularController::class, 'store'])->whereNumber('curso')->name('cursos.plano-curricular.store');
                    Route::put('/cursos/{curso}/plano-curricular/{item}', [PlanoCurricularController::class, 'update'])->whereNumber('curso')->whereNumber('item')->name('cursos.plano-curricular.update');
                    Route::delete('/cursos/{curso}/plano-curricular/{item}', [PlanoCurricularController::class, 'destroy'])->whereNumber('curso')->whereNumber('item')->name('cursos.plano-curricular.destroy');
                });

                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/turmas', [TurmaController::class, 'index'])->name('turmas.index');
                });
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/turmas/criar', [TurmaController::class, 'create'])->name('turmas.create');
                    Route::post('/turmas', [TurmaController::class, 'store'])->name('turmas.store');
                });
                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/turmas/{turma}', [TurmaController::class, 'show'])->whereNumber('turma')->name('turmas.show');
                });
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/turmas/{turma}/editar', [TurmaController::class, 'edit'])->whereNumber('turma')->name('turmas.edit');
                    Route::put('/turmas/{turma}', [TurmaController::class, 'update'])->whereNumber('turma')->name('turmas.update');
                    Route::patch('/turmas/{turma}/estado', [TurmaController::class, 'toggleActivo'])->whereNumber('turma')->name('turmas.estado');

                    Route::post('/turmas/{turma}/atribuicoes', [AtribuicaoDocenteController::class, 'store'])->whereNumber('turma')->name('turmas.atribuicoes.store');
                    Route::delete('/turmas/{turma}/atribuicoes/{atribuicao}', [AtribuicaoDocenteController::class, 'destroy'])->whereNumber('turma')->whereNumber('atribuicao')->name('turmas.atribuicoes.destroy');
                });
            });

            Route::prefix('avaliacoes')->name('avaliacoes.')->group(function () {
                Route::middleware('perfil:administrador,secretaria,direcao,professor')->group(function () {
                    Route::get('/', [AvaliacaoController::class, 'index'])->name('index');
                    Route::get('/registos', [AvaliacaoController::class, 'registos'])->name('registos');
                });
                Route::middleware('perfil:administrador,secretaria,professor')->group(function () {
                    Route::get('/criar', [AvaliacaoController::class, 'create'])->name('create');
                    Route::post('/', [AvaliacaoController::class, 'store'])->name('store');
                    Route::post('/matriz', [AvaliacaoController::class, 'guardarMatriz'])->name('matriz.guardar');
                });
                Route::middleware('perfil:administrador,secretaria,direcao,professor')->group(function () {
                    Route::get('/{avaliacao}', [AvaliacaoController::class, 'show'])->whereNumber('avaliacao')->name('show');
                });
                Route::middleware('perfil:administrador,secretaria,professor')->group(function () {
                    Route::get('/{avaliacao}/editar', [AvaliacaoController::class, 'edit'])->whereNumber('avaliacao')->name('edit');
                    Route::put('/{avaliacao}', [AvaliacaoController::class, 'update'])->whereNumber('avaliacao')->name('update');
                    Route::post('/{avaliacao}/notas', [AvaliacaoController::class, 'guardarNotas'])->whereNumber('avaliacao')->name('notas.guardar');
                });
            });

            Route::prefix('financeiro')->name('financeiro.')->group(function () {
                Route::middleware('perfil:administrador,tesouraria')->group(function () {
                    Route::get('/tipos-emolumento', [TipoEmolumentoController::class, 'index'])->name('tipos-emolumento.index');
                    Route::get('/tipos-emolumento/criar', [TipoEmolumentoController::class, 'create'])->name('tipos-emolumento.create');
                    Route::post('/tipos-emolumento', [TipoEmolumentoController::class, 'store'])->name('tipos-emolumento.store');
                    Route::get('/tipos-emolumento/{tipos_emolumento}/editar', [TipoEmolumentoController::class, 'edit'])->whereNumber('tipos_emolumento')->name('tipos-emolumento.edit');
                    Route::put('/tipos-emolumento/{tipos_emolumento}', [TipoEmolumentoController::class, 'update'])->whereNumber('tipos_emolumento')->name('tipos-emolumento.update');

                    Route::get('/tabelas-precos', [TabelaPrecoController::class, 'index'])->name('tabelas-precos.index');
                    Route::get('/tabelas-precos/criar', [TabelaPrecoController::class, 'create'])->name('tabelas-precos.create');
                    Route::post('/tabelas-precos', [TabelaPrecoController::class, 'store'])->name('tabelas-precos.store');
                    Route::get('/tabelas-precos/{tabelas_preco}/editar', [TabelaPrecoController::class, 'edit'])->whereNumber('tabelas_preco')->name('tabelas-precos.edit');
                    Route::put('/tabelas-precos/{tabelas_preco}', [TabelaPrecoController::class, 'update'])->whereNumber('tabelas_preco')->name('tabelas-precos.update');
                });

                Route::middleware('perfil:administrador,tesouraria,secretaria,direcao')->group(function () {
                    Route::get('/cobrancas', [CobrancaController::class, 'index'])->name('cobrancas.index');
                });
                Route::middleware('perfil:administrador,tesouraria,secretaria')->group(function () {
                    Route::get('/cobrancas/criar', [CobrancaController::class, 'create'])->name('cobrancas.create');
                    Route::post('/cobrancas', [CobrancaController::class, 'store'])->name('cobrancas.store');
                });
                Route::middleware('perfil:administrador,tesouraria,secretaria,direcao')->group(function () {
                    Route::get('/cobrancas/{cobranca}', [CobrancaController::class, 'show'])->whereNumber('cobranca')->name('cobrancas.show');
                });
                Route::middleware('perfil:administrador,tesouraria')->group(function () {
                    Route::patch('/cobrancas/{cobranca}/confirmar', [CobrancaController::class, 'confirmarPagamento'])->whereNumber('cobranca')->name('cobrancas.confirmar');
                    Route::patch('/cobrancas/{cobranca}/cancelar', [CobrancaController::class, 'cancelar'])->whereNumber('cobranca')->name('cobrancas.cancelar');
                });

                Route::middleware('perfil:administrador,tesouraria,direcao')->group(function () {
                    Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
                    Route::get('/relatorios/exportar', [RelatorioController::class, 'exportar'])->name('relatorios.exportar');
                });

                Route::middleware('perfil:administrador,tesouraria,secretaria,direcao')->group(function () {
                    Route::get('/recibos', [ReciboController::class, 'index'])->name('recibos.index');
                    Route::get('/recibos/{recibo}', [ReciboController::class, 'show'])->whereNumber('recibo')->name('recibos.show');
                    Route::get('/recibos/{recibo}/descarregar', [ReciboController::class, 'download'])->whereNumber('recibo')->name('recibos.download');
                });
            });

            Route::prefix('portal')->name('portal.')->middleware('perfil:aluno')->group(function () {
                Route::get('/minhas-notas', [MinhaAreaController::class, 'notas'])->name('minhas-notas');
                Route::get('/mensalidades', [MinhaAreaController::class, 'mensalidades'])->name('mensalidades');
                Route::post('/mensalidades/gerar', [MinhaAreaController::class, 'gerarMensalidade'])->name('mensalidades.gerar');
                Route::post('/mensalidades/gerar-ano', [MinhaAreaController::class, 'gerarMensalidadesAno'])->name('mensalidades.gerar-ano');
                Route::get('/emolumentos', [MinhaAreaController::class, 'emolumentos'])->name('emolumentos');
                Route::post('/emolumentos/gerar', [MinhaAreaController::class, 'gerarEmolumento'])->name('emolumentos.gerar');
                Route::get('/cobrancas/{cobranca}/ficha', [MinhaAreaController::class, 'fichaPagamento'])->whereNumber('cobranca')->name('cobrancas.ficha');
                Route::get('/cobrancas/{cobranca}/ficha/descarregar', [MinhaAreaController::class, 'descarregarFichaPagamento'])->whereNumber('cobranca')->name('cobrancas.ficha.pdf');
                Route::get('/cobrancas/recibos/{recibo}/descarregar', [MinhaAreaController::class, 'descarregarRecibo'])->whereNumber('recibo')->name('cobrancas.recibo');
                // compatibilidade
                Route::get('/minhas-cobrancas', [MinhaAreaController::class, 'mensalidades'])->name('minhas-cobrancas');
                Route::post('/minhas-cobrancas/gerar', [MinhaAreaController::class, 'gerarMensalidade'])->name('minhas-cobrancas.gerar');
                Route::get('/minhas-cobrancas/recibos/{recibo}/descarregar', [MinhaAreaController::class, 'descarregarRecibo'])->whereNumber('recibo')->name('minhas-cobrancas.recibo');
                Route::get('/situacao-financeira', [MinhaAreaController::class, 'situacaoFinanceira'])->name('situacao-financeira');
                Route::get('/meus-dados', [MinhaAreaController::class, 'meusDados'])->name('meus-dados');
                Route::get('/em-breve/{pagina?}', [MinhaAreaController::class, 'emBreve'])->name('em-breve');
            });

            Route::prefix('inscricoes')->group(function () {
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/janelas', [JanelaInscricaoController::class, 'index'])->name('janelas-inscricao.index');
                    Route::get('/janelas/criar', [JanelaInscricaoController::class, 'create'])->name('janelas-inscricao.create');
                    Route::post('/janelas', [JanelaInscricaoController::class, 'store'])->name('janelas-inscricao.store');
                    Route::get('/janelas/{janela}/editar', [JanelaInscricaoController::class, 'edit'])->whereNumber('janela')->name('janelas-inscricao.edit');
                    Route::put('/janelas/{janela}', [JanelaInscricaoController::class, 'update'])->whereNumber('janela')->name('janelas-inscricao.update');
                    Route::patch('/janelas/{janela}/estado', [JanelaInscricaoController::class, 'toggleEstado'])->whereNumber('janela')->name('janelas-inscricao.estado');
                });

                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/matriculas', [MatriculaController::class, 'index'])->name('matriculas.index');
                });
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/matriculas/criar', [MatriculaController::class, 'create'])->name('matriculas.create');
                    Route::post('/matriculas', [MatriculaController::class, 'store'])->name('matriculas.store');
                });
                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/matriculas/{matricula}', [MatriculaController::class, 'show'])->whereNumber('matricula')->name('matriculas.show');
                });
                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/matriculas/{matricula}/editar', [MatriculaController::class, 'edit'])->whereNumber('matricula')->name('matriculas.edit');
                    Route::put('/matriculas/{matricula}', [MatriculaController::class, 'update'])->whereNumber('matricula')->name('matriculas.update');
                    Route::patch('/matriculas/{matricula}/estado', [MatriculaController::class, 'alterarEstado'])->whereNumber('matricula')->name('matriculas.estado');
                });
            });

            Route::prefix('estudantes')->name('estudantes.')->group(function () {
                Route::middleware('perfil:administrador,secretaria,direcao')->group(function () {
                    Route::get('/', [EstudanteController::class, 'index'])->name('index');
                    Route::get('/{estudante}', [EstudanteController::class, 'show'])->whereNumber('estudante')->name('show');
                });

                Route::middleware('perfil:administrador,secretaria')->group(function () {
                    Route::get('/criar', [EstudanteController::class, 'create'])->name('create');
                    Route::post('/', [EstudanteController::class, 'store'])->name('store');
                    Route::get('/{estudante}/editar', [EstudanteController::class, 'edit'])->whereNumber('estudante')->name('edit');
                    Route::put('/{estudante}', [EstudanteController::class, 'update'])->whereNumber('estudante')->name('update');
                });

                Route::middleware('perfil:administrador')->group(function () {
                    Route::patch('/{estudante}/estado', [EstudanteController::class, 'toggleEstado'])->whereNumber('estudante')->name('estado');
                });
            });

            Route::prefix('acessos/utilizadores')->name('acessos.utilizadores.')->middleware('perfil:administrador')->group(function () {
                Route::get('/', [UtilizadorController::class, 'index'])->name('index');
                Route::get('/criar', [UtilizadorController::class, 'create'])->name('create');
                Route::post('/', [UtilizadorController::class, 'store'])->name('store');
                Route::get('/{user}/editar', [UtilizadorController::class, 'edit'])->whereNumber('user')->name('edit');
                Route::put('/{user}', [UtilizadorController::class, 'update'])->whereNumber('user')->name('update');
                Route::patch('/{user}/estado', [UtilizadorController::class, 'toggleEstado'])->whereNumber('user')->name('estado');
                Route::post('/{user}/repor-senha', [UtilizadorController::class, 'reporSenha'])->whereNumber('user')->name('repor-senha');
            });

            Route::prefix('acessos')->name('acessos.')->middleware('perfil:administrador')->group(function () {
                Route::get('/registos', [RegistoAcessoController::class, 'index'])->name('registos.index');
                Route::get('/registos/exportar', [RegistoAcessoController::class, 'exportar'])->name('registos.exportar');
                Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
                Route::get('/auditoria/exportar', [AuditoriaController::class, 'exportar'])->name('auditoria.exportar');
            });
        });
    });
});


