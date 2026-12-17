# Gestão do Instituto (Mocuba)

Sistema de gestão académica e financeira para um instituto em Moçambique (Mocuba, Zambézia).

## Stack
- PHP 8.3+ / Laravel
- MySQL/MariaDB
- Blade + Livewire + Tailwind CSS
- Filas `database` (sem Redis) e agendador Laravel

## Requisitos
- PHP 8.3+ com extensões comuns do Laravel (mbstring, openssl, pdo_mysql, etc.)
- Composer
- Node.js + npm
- MySQL/MariaDB

## Configuração local (XAMPP / Laragon)
1. Copiar `.env.example` para `.env` e ajustar a base de dados:
   - `DB_DATABASE=gestao_instituto`
   - `DB_USERNAME` / `DB_PASSWORD` (no XAMPP por defeito `root` sem senha)
2. Instalar dependências:
   - `composer install`
   - `npm install`
3. Gerar chave e preparar a base de dados:
   - `php artisan key:generate`
   - criar a BD `gestao_instituto` (utf8mb4) no MySQL
   - `php artisan migrate --seed`
4. Compilar assets:
   - `npm run build` (ou `npm run dev` em desenvolvimento)
5. Abrir a aplicação:
   - **XAMPP**: apontar o Apache para a pasta `public/` do projecto (ou aceder a `http://localhost/gestao_instituto/public`).
   - **Laragon**: criar um host automático apontando para `public/`.
   - **Alternativa**: `php artisan serve` (ex.: `http://127.0.0.1:8000`).

### Utilizador inicial (seeder)
- Utilizador: `admin`
- Senha: `Admin@12345`
- A troca de senha é obrigatória no primeiro acesso.

## Hospedagem partilhada
- Fazer upload do projecto; o *document root* deve apontar para a pasta `public/`.
- Na raiz do projecto (acima de `public/`), configurar `.env` com `APP_ENV=production` e `APP_DEBUG=false`.
- Executar (via SSH, quando disponível): `composer install --no-dev --optimize-autoloader`, `php artisan key:generate`, `php artisan migrate --force --seed`, `php artisan config:cache route:cache view:cache`.
- Sem SSH: importar a base de dados e carregar a pasta `vendor/` gerada localmente (mesma versão de PHP).
- Garantir permissões de escrita em `storage/` e `bootstrap/cache/`.
- Configurar um cron para o agendador (a cada minuto):
  - `* * * * * php /caminho/do/projecto/artisan schedule:run >> /dev/null 2>&1`
- Filas (driver `database`): configurar um processo/cron para `php artisan queue:work --stop-when-empty` (ou conforme o painel da hospedagem).

## Backups (recomendado)
- Base de dados: cópia diária (mysqldump) + retenção (ex. 7 diários / 4 semanais).
- Ficheiros: incluir `.env` (guardado de forma segura) e `storage/app/`.
- Testar regularmente a reposição (restore) numa cópia do ambiente.

## Segurança
- Nunca versionar `.env` nem credenciais.
- `APP_DEBUG=false` em produção.
- HTTPS activo em produção.
- Contas desactivadas (nunca apagadas); acesso mínimo necessário.
"# Itpzv1" 
