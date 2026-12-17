# Convenções do Projecto (Gestão do Instituto)

## Contexto
- Sistema de Gestão para um Instituto em Mocuba, província da Zambézia (Moçambique).
- Idioma do código de negócio e da interface: português de Moçambique (propinas, emolumentos, inscrição, plano curricular, pauta).
- Moeda: MZN (valores monetários em inteiros/centavos ou DECIMAL; nunca float).
- Fuso horário: `Africa/Maputo`.

## Stack
- PHP 8.3+ e Laravel (versão estável do projecto).
- Blade + Livewire + Tailwind CSS (Vite). Interface leve, responsiva (mobile-first), pouco JavaScript.
- MySQL/MariaDB.
- Filas: driver `database` (sem Redis). Agendador: `php artisan schedule:run` (cron).
- Autorização: Spatie Laravel-Permission. Auditoria: owen-it/laravel-auditing.
- Testes: PHPUnit (`php artisan make:test --phpunit {name}`).

## Estrutura por módulos (`app/`)
- `Acessos/`: utilizadores, perfis, permissões, auditoria.
- `Academico/`: anos letivos, períodos, cursos, planos curriculares, disciplinas, turmas, atribuições.
- `Pessoas/`: estudantes e os seus próprios contactos. Não existe módulo de encarregados.
- `Inscricoes/`: inscrições e confirmações.
- `Avaliacoes/`: notas, classificação.
- `Financeiro/`: tipos de cobrança, tabela de preços, cobranças, referências, transações, recibos.

## Perfis
- Administrador do Sistema, Direção, Secretaria Académica, Tesouraria, Professor, Aluno (estudante).
- Não existe perfil de encarregado; os contactos de notificação pertencem ao próprio estudante.

## Regras de segurança e domínio
- Autorização sempre no servidor (Policies/Gates/middleware + escopos de query). Nunca confiar apenas na UI.
- Professor só acede/edita as suas disciplinas e turmas; Aluno só vê os seus próprios dados.
- Contas desactivadas, nunca apagadas fisicamente (soft delete / `active=false`).
- Senhas com hash; troca obrigatória no primeiro acesso; sessão com expiração por inatividade.
- Alteração do próprio email ou telefone exige confirmação com a senha actual.
- 2FA por email (SMS apenas contingência; provider por interface, fake nos testes) para Administrador, Direção, Secretaria, Tesouraria e Professor; não exigida ao Aluno.
- Dados pessoais: acesso mínimo necessário; sem exportações completas sem permissão.
- Sem credenciais no repositório; usar `.env`. `APP_DEBUG=false` em produção.
- CSRF activo, validação por Form Request, proteção contra mass assignment, rate limiting no login e webhook.
- Valores monetários: inteiros (centavos) ou DECIMAL, nunca float.
- Operações financeiras idempotentes (códigos únicos, `DB::transaction`, `lockForUpdate`).

## Como executar (local)
- Requisitos: PHP 8.3+, Composer, Node/npm, MySQL/MariaDB.
- Instalar: `composer install` e `npm install`.
- Configurar: copiar `.env.example` para `.env`, ajustar BD, `php artisan key:generate`.
- Migrar e semear: `php artisan migrate --seed`.
- Assets: `npm run build` (ou `npm run dev`).
- Servir: `php artisan serve` (ou via XAMPP/Apache apontando para `public/`).

## Testes
- Executar: `php artisan test --compact`.
- Após alterar um teste: rodar o teste alterado primeiro, depois o conjunto relacionado.
- Testes devem cobrir permissões, auditoria, idempotência e cálculos financeiros quando aplicável.

## Tema visual (UI)
- Usar apenas tokens de cor; nunca hexadecimais nas views.
- Tokens definidos em `resources/css/tema.css` e mapeados no `@theme` de `resources/css/app.css` (Tailwind v4).
- Identidade do instituto em `config/instituto.php` (nome, sigla, logótipo).
- Estados com significado fixo (pago/sucesso, pendente/aviso, vencido/erro, info): nunca usar cor da marca para estados.
- Usar apenas tokens de tema e componentes Blade; nunca hexadecimais nas views.
