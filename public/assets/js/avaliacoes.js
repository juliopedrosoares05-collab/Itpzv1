/*
 * ITPZ - Matriz consolidada de avaliações
 * Validação de notas (0–20), recálculo de médias/classificação e estado.
 * Sem dependências externas.
 */
(function () {
  'use strict';

  var MEDIA_MINIMA = 10;

  function textoParaNumero(texto) {
    if (texto === null || texto === undefined) {
      return null;
    }

    var limpo = String(texto).trim().replace(',', '.');

    if (limpo === '') {
      return null;
    }

    var numero = Number(limpo);

    return Number.isNaN(numero) ? NaN : numero;
  }

  function formatarMedia(valor) {
    return valor.toFixed(1).replace('.', ',');
  }

  function calcularMedia(valores) {
    var soma = 0;
    var contagem = 0;

    valores.forEach(function (texto) {
      var numero = textoParaNumero(texto);

      if (numero !== null && !Number.isNaN(numero)) {
        soma += numero;
        contagem += 1;
      }
    });

    return contagem === 0 ? null : soma / contagem;
  }

  function calcularClassificacao(mediaTestes, mediaTrabalhos) {
    if (mediaTestes === null && mediaTrabalhos === null) {
      return null;
    }

    if (mediaTestes === null) {
      return mediaTrabalhos;
    }

    if (mediaTrabalhos === null) {
      return mediaTestes;
    }

    return (mediaTestes + mediaTrabalhos) / 2;
  }

  function aplicarEstado(elemento, estado) {
    if (!elemento) {
      return;
    }

    elemento.classList.remove('badge-success', 'badge-danger', 'badge-neutral');
    elemento.classList.add('badge');

    if (estado === 'aprovado') {
      elemento.textContent = 'Aprovado';
      elemento.classList.add('badge-success');
    } else if (estado === 'reprovado') {
      elemento.textContent = 'Reprovado';
      elemento.classList.add('badge-danger');
    } else {
      elemento.textContent = 'Pendente';
      elemento.classList.add('badge-neutral');
    }
  }

  function actualizarLinha(linha) {
    if (!linha) {
      return;
    }

    var valoresTestes = [];
    var valoresTrabalhos = [];

    linha.querySelectorAll('.nota-input').forEach(function (input) {
      if (input.getAttribute('data-tipo') === 'trabalho') {
        valoresTrabalhos.push(input.value);
      } else {
        valoresTestes.push(input.value);
      }
    });

    var mediaTestes = calcularMedia(valoresTestes);
    var mediaTrabalhos = calcularMedia(valoresTrabalhos);
    var classificacao = calcularClassificacao(mediaTestes, mediaTrabalhos);

    var elMediaTestes = linha.querySelector('[data-media-testes]');
    var elMediaTrabalhos = linha.querySelector('[data-media-trabalhos]');
    var elClassificacao = linha.querySelector('[data-classificacao]');

    if (elMediaTestes) {
      elMediaTestes.textContent = mediaTestes === null ? '—' : formatarMedia(mediaTestes);
    }
    if (elMediaTrabalhos) {
      elMediaTrabalhos.textContent = mediaTrabalhos === null ? '—' : formatarMedia(mediaTrabalhos);
    }
    if (elClassificacao) {
      elClassificacao.textContent = classificacao === null ? '—' : formatarMedia(classificacao);
    }

    var estado = 'pendente';
    if (classificacao !== null) {
      estado = classificacao >= MEDIA_MINIMA ? 'aprovado' : 'reprovado';
    }

    aplicarEstado(linha.querySelector('[data-estado]'), estado);
  }

  function validarInput(input) {
    var celula = input.closest('td');
    var erroEl = celula ? celula.querySelector('[data-erro]') : null;
    var bruto = input.value.trim();

    input.classList.remove('is-invalid');
    if (erroEl) {
      erroEl.textContent = '';
    }

    if (bruto === '') {
      return true;
    }

    var numero = textoParaNumero(bruto);

    if (numero === null || Number.isNaN(numero)) {
      input.classList.add('is-invalid');
      if (erroEl) {
        erroEl.textContent = 'Valor inválido';
      }
      return false;
    }

    if (numero < 0 || numero > 20) {
      input.classList.add('is-invalid');
      if (erroEl) {
        erroEl.textContent = '0 a 20';
      }
      return false;
    }

    return true;
  }

  document.addEventListener('DOMContentLoaded', function () {
    // Submissão automática dos filtros (ano/curso/turma/estudante).
    document.querySelectorAll('[data-filtros-avaliacoes] [data-auto-submit]').forEach(function (campo) {
      campo.addEventListener('change', function () {
        var formulario = campo.closest('form');
        if (formulario) {
          formulario.submit();
        }
      });
    });

    var form = document.getElementById('form-matriz');

    if (!form) {
      return;
    }

    form.querySelectorAll('.nota-input').forEach(function (input) {
      input.addEventListener('input', function () {
        validarInput(input);
        actualizarLinha(input.closest('tr'));
      });

      input.addEventListener('blur', function () {
        var numero = textoParaNumero(input.value);

        if (numero !== null && !Number.isNaN(numero) && numero >= 0 && numero <= 20) {
          input.value = String(Math.round(numero * 10) / 10);
        }

        validarInput(input);
        actualizarLinha(input.closest('tr'));
      });
    });

    form.addEventListener('submit', function (evento) {
      var valido = true;

      form.querySelectorAll('.nota-input').forEach(function (input) {
        if (!validarInput(input)) {
          valido = false;
        }
      });

      if (!valido) {
        evento.preventDefault();

        var primeiro = form.querySelector('.nota-input.is-invalid');
        if (primeiro) {
          primeiro.focus();
        }

        return;
      }

      // Garantir separador decimal em ponto para o servidor.
      form.querySelectorAll('.nota-input').forEach(function (input) {
        if (input.value.trim() !== '') {
          input.value = input.value.trim().replace(',', '.');
        }
      });
    });

    form.querySelectorAll('.tabela-matriz tbody tr').forEach(actualizarLinha);
  });
})();
