# Scripts SQL do projeto

> Mapa dos scripts existentes no repositório. **A documentação não altera nenhum script.**
> O banco oficial é mantido pela equipe; veja também [DUMP_E_RESTAURACAO.md](DUMP_E_RESTAURACAO.md).

---

## 1. Tipos de script

| Sigla | Significado | Exemplos no projeto |
|---|---|---|
| DDL | Definição de estrutura | `CREATE DATABASE`, `CREATE TABLE`, triggers |
| DML | Manipulação de dados | `INSERT`, `UPDATE` de seed |
| DQL | Consulta de dados | `SELECT` de verificação |
| DCL | Controle de acesso | Não usado no repositório |
| TCL | Transações | Usadas no PHP (`BEGIN`/`COMMIT`), não nos scripts |

---

## 2. Ordem recomendada

### Instalação nova (script único)

```text
database/database.sql
database/migrations/003_admin_crm.sql
```

### Instalação em partes

```text
database/migrations/001_criar_schema.sql
database/seeds/001_dados_ficticios.sql
database/migrations/002_integracao_xampp.sql
database/migrations/003_admin_crm.sql
```

### Banco já existente

```text
database/migrations/002_integracao_xampp.sql   (se ainda não aplicou)
database/migrations/003_admin_crm.sql          (se ainda não aplicou)
```

> Não reimporte `database.sql` em banco existente.

---

## 3. Descrição de cada arquivo

### `database/database.sql` — DDL + DML

- Script único de instalação.
- Cria o banco `nu_corre`, as tabelas, restrições e triggers.
- Inclui os dados fictícios do seed.
- **Não** cria `crm_cliente` e `crm_historico`; por isso a migration 003 é necessária.
- Não deve ser executado sobre um banco existente.

### `database/migrations/001_criar_schema.sql` — DDL

- Cria o banco e a estrutura original.
- Define tabelas, chaves, `CHECK`s e triggers.
- Uso: instalação em partes (antes do seed).

### `database/seeds/001_dados_ficticios.sql` — DML

- Insere usuários, categorias, marcas, produtos, variações, seções, banners, carrinhos, pedidos e favoritos fictícios.
- Dados claramente fictícios (nomes, e-mails, telefones e preços inventados; marcas reais).
- Os hashes de senha são antigos e **não servem para login** com `password_verify`.
- Observação: o cabeçalho cita `nu_corre_ddl.sql`, arquivo que não existe no repositório. O script correto é `001_criar_schema.sql` (ou `database.sql`). A documentação registra a divergência, sem alterar o arquivo.

### `database/migrations/002_integracao_xampp.sql` — DDL + DML

- Cria `checkout_carrinho` e `pedido_checkout`.
- Ajusta caminhos de imagens fictícias para os assets do front-end.
- Pode ser aplicada isoladamente em banco original existente.
- Idempotente para as tabelas (`CREATE TABLE IF NOT EXISTS`).

### `database/migrations/003_admin_crm.sql` — DDL

- Cria `crm_cliente` e `crm_historico`.
- Necessária para a área administrativa funcionar em instalação nova.
- Chaves estrangeiras para `usuario` com `ON DELETE CASCADE` (perfil) e `RESTRICT` (histórico).
- Índice `idx_crm_cliente_data (fk_cod_cliente, data_registro)`.

### `database/testes_integracao.sql` — DQL

- Consultas de verificação do carrinho, checkout, pedido e estoque.
- Usa a variável `@email_teste`.
- Somente leitura; não altera dados.

---

## 4. Tabelas por script

| Tabela | `database.sql` | 001 | 002 | 003 |
|---|---|---|---|---|
| `usuario` | Sim | Sim | — | — |
| `categoria` | Sim | Sim | — | — |
| `marca` | Sim | Sim | — | — |
| `produto` | Sim | Sim | — | — |
| `produto_variacao` | Sim | Sim | — | — |
| `historico_preco` | Sim | Sim | — | — |
| `secao_home` | Sim | Sim | — | — |
| `secao_home_produto` | Sim | Sim | — | — |
| `banner` | Sim | Sim | — | — |
| `favorito` | Sim | Sim | — | — |
| `carrinho` | Sim | Sim | — | — |
| `item_carrinho` | Sim | Sim | — | — |
| `pedido` | Sim | Sim | — | — |
| `item_pedido` | Sim | Sim | — | — |
| `checkout_carrinho` | Sim | Não | Sim | — |
| `pedido_checkout` | Sim | Não | Sim | — |
| `crm_cliente` | **Não** | Não | Não | Sim |
| `crm_historico` | **Não** | Não | Não | Sim |

---

## 5. DDL — objetos criados

- 18 tabelas InnoDB com `utf8mb4`.
- Chaves primárias, estrangeiras, únicas e índices.
- `CHECK` para tipo de usuário, status de pedido, método, parcelas, frete e VIP.
- 7 triggers de regra de negócio.

---

## 6. DML — dados de exemplo

O seed cria:

- 18 usuários (2 administradores, 2 funcionários, 14 clientes);
- 6 categorias e 5 marcas;
- 16 produtos com variações;
- seções da home, banners, favoritos, carrinhos e pedidos fictícios.

> Os números podem variar após uso local. Não use esses dados como verdade de produção.

---

## 7. DQL — consultas úteis

Exemplos documentados em `database/testes_integracao.sql`:

- usuário por e-mail;
- itens do carrinho com nome, variação, quantidade e estoque;
- checkout do carrinho;
- pedidos com método, parcelas e frete;
- itens do pedido com preço congelado.

---

## 8. Boas práticas

- Faça backup antes de importar qualquer script.
- Nunca execute `database.sql` em banco existente.
- Não versione dumps com dados reais.
- Não edite scripts em produção sem revisão da equipe.
- Mantenha a ordem: estrutura → dados → integrações → CRM.
