Banco de dados — NU Corre

Banco nu_corre (MySQL 8.0.16 ou superior). Todos os dados de exemplo são fictícios; as marcas são reais.

Estrutura da pasta
Caminho	Conteúdo
database.sql	Script único: cria o banco, as tabelas, as triggers e insere os dados fictícios. É o mais simples para importar.
migrations/001_criar_schema.sql	Só a estrutura (DDL): tabelas, restrições e triggers.
seeds/001_dados_ficticios.sql	Só os dados de exemplo (DML de inserção). Rodar depois da migration.
testes/testes_regras.sql	Operações de teste (update, delete) e testes das regras de negócio.
exemplos/crud.sql	Exemplos de INSERT, SELECT, UPDATE e DELETE e as consultas da área administrativa.
Como montar o banco

Opção 1 (rápida): importe database.sql no phpMyAdmin (aba Importar) ou rode no MySQL Workbench.

Opção 2 (em partes): rode migrations/001_criar_schema.sql e depois seeds/001_dados_ficticios.sql.

Atenção: a migration começa com drop database if exists nu_corre;. Rodar de novo apaga o banco e tudo o que estiver nele.

phpMyAdmin: as triggers usam delimiter $$. Se der erro, confira se o campo "Delimitador" abaixo da caixa de SQL está como ;.

Regras importantes para o backend (PHP)
Usuário logado: depois do login, e em cada conexão, o PHP deve executar set @usuario_logado = <cod_usuario>;. Sem isso, o banco recusa qualquer update em produto (só administradores editam produtos).
Senhas: guardar só o hash em usuario.senha_hash (password_hash() no cadastro, password_verify() no login). Os hashes dos seeds são só de demonstração.
Excluir produto: é desativar (ativo = 0). O delete físico é bloqueado quando o produto tem pedidos.
Estoque: o banco baixa o estoque ao inserir item_pedido, devolve ao cancelar o pedido e recusa item de carrinho sem estoque. O PHP só precisa tratar as mensagens de erro.
Conexão: usuário e senha do banco ficam em backend/config/, em arquivo listado no .gitignore.

Modelo completo (MER, DER e dicionário de dados): pasta docs/.