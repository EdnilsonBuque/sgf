# Guia de Seguranca

## Mecanismos ativos
| Risco                 | Mitigacao no SGF                                                       |
| --------------------- | ---------------------------------------------------------------------- |
| CSRF                  | Token CSRF do Laravel em todos os forms (`@csrf`)                      |
| XSS                   | Blade escapa por padrao (`{{ }}`), nunca usamos `{!! !!}` em entrada   |
| SQL Injection         | Eloquent + query bindings em 100% das queries                          |
| Brute force login     | `throttle:10,1` no POST de login                                       |
| Senha em texto claro  | bcrypt (cast `hashed` no model User)                                   |
| Sessao hijack         | `http_only=true`, regenerate na login, invalidate no logout            |
| Ex-funcionario logado | Middleware `block.terminated` + trigger desativa `users.is_active`     |
| Acesso indevido       | Middleware `role:admin` / `role:funcionario`                           |
| Auditoria             | `AuditService::log()` + `LogActivity` middleware + triggers MySQL      |
| Soft delete           | Dados nunca apagados fisicamente                                       |

## Producao - checklist
- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] HTTPS obrigatorio (`SESSION_SECURE_COOKIE=true`)
- [ ] Backups automaticos do MySQL
- [ ] Atualizar dependencias regularmente (`composer outdated`)
- [ ] Restringir permissoes de `storage/` e `bootstrap/cache/`
- [ ] Logs centralizados (Papertrail, ELK...)
- [ ] Politica de senha forte (atualmente min 8 - personalizar em `AuthController`)

