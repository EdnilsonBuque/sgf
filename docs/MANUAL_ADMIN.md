# Manual do Administrador

## Login
Acesse `/login` com `admin@sgf.local` / `admin123`.

## Dashboard
Mostra totais (funcionarios, ativos, demitidos, departamentos, cargos, massa salarial),
graficos por departamento/cargo e listas de ultimos logs e demissoes.

## Funcionarios
1. **Listar/filtrar**: `Funcionarios` -> filtre por nome, codigo ou status.
2. **Cadastrar**: botao "Novo". Apos salvar:
   - codigo `FUNC-XXXXX` gerado pelo trigger MySQL
   - usuario `fun-NN` gerado pelo Service
   - senha temporaria enviada por e-mail (Mailpit)
3. **Editar**: alterar dados e salario (mudancas geram historico automatico).
4. **Demitir**: tela com data/motivo/observacoes.
   - status -> `demitido`
   - usuario fica inativo
   - e-mail de encerramento enviado
   - tela publica de "Termino de vinculo laboral" passa a aparecer se tentar logar
5. **Soft delete**: usar lixeira em Funcionarios remove logicamente.

## Departamentos / Cargos
CRUDs simples. Cada um conta quantos funcionarios pertencem.

## Folha Salarial
Em `Salarios > Lancar folha`: escolha funcionario, mes, base, subsidios, bonus, descontos.
O **liquido e calculado pelo TRIGGER MySQL** automaticamente.

## Relatorios
- PDF e Excel de funcionarios (todos, ativos, demitidos)
- PDF de demissao individual em cada funcionario demitido

## Auditoria
Tudo em `Auditoria`: login, logout, criacao/edicao/demissao, alteracao salarial, IP, navegador.
