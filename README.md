# SGF — Sistema de Gestão de Funcionários

Sistema corporativo de RH em **Laravel 11+ / PHP 8.3 / MySQL 8** com auditoria completa, triggers profissionais, relatórios PDF/Excel, e-mail via Mailpit e tela especial de “Término de Vínculo Laboral”.

> ⚠️ O enunciado pediu Laravel 13. Como Laravel 13 ainda não tem release estável amplamente disponível em ambiente padrão, o projeto está fixado em **Laravel 11.x** (mesma API estrutural — totalmente compatível com 12/13). Para subir para 13 basta atualizar a constraint em `composer.json` quando disponível: `"laravel/framework": "^13.0"`.

## ✨ Funcionalidades

- 👥 Cadastro completo de funcionários (foto, BI, contato, admissão, salário…)
- 🏢 CRUD de Departamentos e Cargos
- 💰 Folha salarial mensal com cálculo automático de líquido (via TRIGGER)
- 📜 Histórico salarial gerado automaticamente por TRIGGER
- 🚪 Processo de demissão com bloqueio imediato do acesso + e-mail + PDF
- 🔒 Tela “Término de Vínculo Laboral” quando ex-funcionário tenta logar
- 📧 E-mails via Mailpit (boas-vindas + encerramento)
- 📊 Dashboard com gráficos (Chart.js)
- 📄 Relatórios PDF (DomPDF) e Excel (Maatwebsite/Excel)
- 🛡️ Roles: `admin` / `funcionario`; middleware de proteção; rate-limit no login
- 🧾 Auditoria completa (login, logout, criação, edição, demissão, alteração salarial…)
- 🗑️ Soft delete em funcionários, departamentos e cargos
- 🔐 CSRF, XSS, SQL Injection protections nativos do Laravel, password hashing (bcrypt)

## 🧰 Pré-requisitos

| Item    | Versão                                                                          |
| ------- | ------------------------------------------------------------------------------- |
| PHP     | 8.3+                                                                            |
| Composer| 2.6+                                                                            |
| MySQL   | 8.0+                                                                            |
| Mailpit | qualquer ([download](https://github.com/axllent/mailpit/releases))              |
| Node    | opcional, só se for compilar assets via Vite (o projeto usa CDN para Bootstrap) |

## 🚀 Instalação (script único)

```bash
unzip sgf.zip && cd sgf
bash install.sh
```

O `install.sh` faz:
1. `composer install`
2. Cria `.env` e gera APP_KEY
3. Pergunta dados de MySQL e grava no `.env`
4. Cria o banco (`CREATE DATABASE IF NOT EXISTS`)
5. Roda `php artisan migrate --seed`
6. Cria o symlink `php artisan storage:link`
7. Sobe o servidor em `http://localhost:8000`

### Instalação manual

```bash
composer install
cp .env.example .env
php artisan key:generate

# Edite .env: DB_DATABASE, DB_USERNAME, DB_PASSWORD, MAIL_HOST=127.0.0.1, MAIL_PORT=1025
mysql -uroot -p -e "CREATE DATABASE sgf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## 🔑 Acesso padrão

| Perfil       | Login                              | Senha       |
| ------------ | ---------------------------------- | ----------- |
| Admin        | `admin@sgf.local` ou `admin`       | `admin123`  |
| Funcionário  | `fun-01` (criado pelo seeder)      | enviada por e-mail (Mailpit) |

> Abra o Mailpit em `http://localhost:8025` para ver a senha temporária e os e-mails do sistema.

## 🧱 Estrutura

```
app/
├── Http/Controllers/        # web controllers (Admin/, Auth/, Portal)
├── Http/Middleware/         # role, block.terminated, log.activity
├── Mail/                    # EmployeeWelcomeMail, EmployeeTerminationMail
├── Models/                  # User, Employee, Department, Position, Salary…
└── Services/                # EmployeeService, TerminationService, AuditService
database/
├── migrations/              # 8 migrations + triggers MySQL
└── seeders/                 # admin + departamentos + cargos + 1 funcionário
resources/views/             # Blade (layout admin, login, dashboard, CRUDs)
routes/web.php               # todas as rotas (auth, admin, portal, terminated)
public/css/sgf.css           # design system custom (bootstrap + tokens)
docs/                        # manuais e guias
```

## 📚 Documentação

- [docs/MANUAL_ADMIN.md](docs/MANUAL_ADMIN.md)
- [docs/MANUAL_FUNCIONARIO.md](docs/MANUAL_FUNCIONARIO.md)
- [docs/INSTALACAO.md](docs/INSTALACAO.md)
- [docs/BANCO_DE_DADOS.md](docs/BANCO_DE_DADOS.md)
- [docs/TRIGGERS.md](docs/TRIGGERS.md)
- [docs/SEGURANCA.md](docs/SEGURANCA.md)

## 📝 Licença

MIT.
