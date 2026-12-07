# Documentação Técnica — Banco de Dados

> Visão do modelo relacional `nu_corre`, integridade, triggers e regras aplicadas no banco.

---

## 1. Visão geral

- **SGBD:** MySQL 8.0.16+ / MariaDB 10.4+
- **Engine:** InnoDB
- **Charset:** `utf8mb4` / `utf8mb4_unicode_ci`
- **Banco:** `nu_corre`
- **Tabelas:** 18

```text
usuario, categoria, marca, produto, produto_variacao, historico_preco,
secao_home, secao_home_produto, banner, favorito, carrinho, item_carrinho,
pedido, item_pedido, checkout_carrinho, pedido_checkout, crm_cliente, crm_historico
```

O schema (DDL) está em [../banco/SCHEMA.md](../banco/SCHEMA.md) e o dicionário completo em [../banco/DICIONARIO_DE_DADOS.md](../banco/DICIONARIO_DE_DADOS.md).

---

## 2. Grupos de tabelas

### Catálogo

| Tabela | Papel |
|---|---|
| `categoria` | Categorias do catálogo |
| `marca` | Marcas |
| `produto` | Produto, preço, imagem, status e auditoria |
| `produto_variacao` | Combinação tamanho + cor e estoque |
| `historico_preco` | Auditoria de alteração de preço |

### Conteúdo da home

| Tabela | Papel |
|---|---|
| `secao_home` | Seções da home |
| `secao_home_produto` | Produtos por seção e posição |
| `banner` | Banners por posição e ordem |

### Cliente e compra

| Tabela | Papel |
|---|---|
| `usuario` | Cliente, funcionário e administrador |
| `carrinho` | Um carrinho por usuário |
| `item_carrinho` | Variações e quantidades no carrinho |
| `checkout_carrinho` | CEP, método e dados de contato |
| `favorito` | Favoritos (sem interface nesta entrega) |

### Pedido

| Tabela | Papel |
|---|---|
| `pedido` | Cabeçalho, status e valor total |
| `item_pedido` | Itens com preço congelado |
| `pedido_checkout` | Método, parcelas, CEP, frete e contato |

### CRM

| Tabela | Papel |
|---|---|
| `crm_cliente` | Cidade e classificação VIP |
| `crm_historico` | Atendimentos registrados pelo admin |

---

## 3. Relacionamentos

```mermaid
erDiagram
    categoria ||--o{ produto : classifica
    marca ||--o{ produto : fabrica
    usuario ||--o{ produto : cadastra
    produto ||--o{ produto_variacao : possui
    produto ||--o{ historico_preco : audita
    usuario ||--o| carrinho : tem
    carrinho ||--o{ item_carrinho : contem
    produto_variacao ||--o{ item_carrinho : referencia
    usuario ||--o{ pedido : realiza
    pedido ||--o{ item_pedido : contem
    produto_variacao ||--o{ item_pedido : referencia
    pedido ||--o| pedido_checkout : detalha
    carrinho ||--o| checkout_carrinho : detalha
    usuario ||--o{ crm_historico : cliente
    usuario ||--o{ crm_historico : admin
    usuario ||--o| crm_cliente : perfil
    secao_home ||--o{ secao_home_produto : agrupa
    produto ||--o{ secao_home_produto : aparece
```

---

## 4. Integridade

- Chaves primárias `cod_*`; chaves estrangeiras `fk_*`.
- `carrinho.fk_cod_usuario` é **único**: um carrinho por usuário.
- `usuario.email` é **único**.
- `produto_variacao.sku` é **único**.
- `secao_home.ordem` é **único**.
- Exclusão de produto é lógica (`produto.ativo = false`), preservando pedidos.
- `pedido.status` aceita: `pendente`, `pago`, `em_separacao`, `enviado`, `entregue`, `cancelado`.
- `pedido_checkout.metodo` aceita `pix` ou `cartao`.
- `pedido_checkout.parcelas` entre 1 e 12.
- `crm_cliente.vip` entre 0 e 1.

---

## 5. Triggers

| Trigger | Evento | Efeito |
|---|---|---|
| `trg_item_carrinho_estoque_ins` | INSERT em `item_carrinho` | Bloqueia produto inativo, sem estoque ou quantidade acima do disponível |
| `trg_item_carrinho_estoque_upd` | UPDATE em `item_carrinho` | Bloqueia quantidade acima do estoque |
| `trg_item_pedido_baixa_estoque` | AFTER INSERT em `item_pedido` | Desconta `quantidade_estoque` |
| `trg_pedido_cancelado_devolve_estoque` | AFTER UPDATE em `pedido` | Devolve estoque ao mudar para `cancelado` |
| `trg_produto_somente_admin` | BEFORE INSERT em `produto` | Exige administrador no cadastro |
| `trg_produto_somente_admin_upd` | BEFORE UPDATE em `produto` | Exige administrador via `@usuario_logado` e registra autor/data |
| `trg_produto_historico_preco` | AFTER UPDATE em `produto` | Grava preço anterior/novo em `historico_preco` |

As triggers são a última barreira: mesmo uma chamada fora da interface respeita as regras.

---

## 6. Índices relevantes

- `usuario.email` (único)
- `produto.nome`
- `produto_variacao.sku` (único)
- `produto_variacao.fk_cod_produto`
- `pedido.fk_cod_usuario`
- `carrinho.fk_cod_usuario` (único)
- `crm_historico(fk_cod_cliente, data_registro)`
- `banner.posicao`
- `secao_home.ordem` (único)

---

## 7. Normalização

- Dados de catálogo separados de variações e histórico.
- Preço do produto no catálogo; preço da compra congelado no item.
- Estoque na variação, não no produto.
- Checkout do carrinho separado do checkout do pedido.
- CRM em tabelas próprias, sem misturar com autenticação.

---

## 8. Scripts

| Arquivo | Papel |
|---|---|
| `database/database.sql` | Instalação base |
| `database/migrations/001_criar_schema.sql` | Estrutura original |
| `database/migrations/002_integracao_xampp.sql` | Tabelas de checkout e ajuste de imagens |
| `database/migrations/003_admin_crm.sql` | `crm_cliente` e `crm_historico` |
| `database/seeds/001_dados_ficticios.sql` | Dados fictícios |
| `database/testes_integracao.sql` | Consultas de verificação |

O mapa detalhado está em [../banco/SCRIPTS_SQL.md](../banco/SCRIPTS_SQL.md).

> A documentação não altera os scripts. O `database.sql` do repositório não cria as tabelas do CRM; a instalação precisa da migration 003.

---

## 9. Backup e restauração

Veja [../banco/DUMP_E_RESTAURACAO.md](../banco/DUMP_E_RESTAURACAO.md).

---

## 10. Observações

- As imagens ficam em arquivos, não em BLOBs; o banco guarda o caminho.
- O dump oficial é mantido pela equipe fora do repositório.
- Os seeds usam hashes antigos; não servem para login.
- `favorito` existe, mas não há interface nesta entrega.
