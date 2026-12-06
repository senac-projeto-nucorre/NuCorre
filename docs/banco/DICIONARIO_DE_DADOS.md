# Dicionário de Dados — Banco `nu_corre`

> Gerado a partir da leitura do schema real (`information_schema`), sem alterar o banco.
> **18 tabelas** · InnoDB · `utf8mb4_unicode_ci` · MySQL 8.0.16+ / MariaDB 10.4+

**Legenda de chaves:** `PRI` = chave primária · `UNI` = único · `MUL` = índice/relacionamento.

---

## `usuario` — Usuários

Conta de cliente, funcionário ou administrador, com papel e status.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_usuario` | `int(11)` | Não | PRI | `—` | Identificador do usuário |
| `nome` | `varchar(100)` | Não |  | `—` | Nome do registro |
| `email` | `varchar(120)` | Não | UNI | `—` | E-mail do usuário (único) |
| `senha_hash` | `varchar(255)` | Não |  | `—` | Hash da senha (nunca a senha em texto) |
| `telefone` | `varchar(20)` | Sim |  | `NULL` | Telefone de contato |
| `tipo` | `varchar(15)` | Não |  | `'cliente'` | Papel: cliente, funcionario ou administrador |
| `ativo` | `tinyint(1)` | Não |  | `1` | Indica se o registro está ativo (1) ou inativo (0) |
| `data_cadastro` | `datetime` | Não |  | `current_timestamp()` | Data de cadastro |

## `categoria` — Categorias

Classificação do catálogo.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_categoria` | `int(11)` | Não | PRI | `—` | Identificador da categoria |
| `nome` | `varchar(60)` | Não | UNI | `—` | Nome do registro |
| `descricao` | `varchar(200)` | Sim |  | `NULL` | Descrição textual |

## `marca` — Marcas

Fabricante ou marca do produto.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_marca` | `int(11)` | Não | PRI | `—` | Identificador da marca |
| `nome` | `varchar(60)` | Não | UNI | `—` | Nome do registro |
| `descricao` | `varchar(200)` | Sim |  | `NULL` | Descrição textual |

## `produto` — Produtos

Produto do catálogo, com preço, imagem, status e auditoria.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_produto` | `int(11)` | Não | PRI | `—` | Identificador do produto |
| `nome` | `varchar(120)` | Não | MUL | `—` | Nome do registro |
| `descricao` | `text` | Sim |  | `NULL` | Descrição textual |
| `preco` | `decimal(10,2)` | Não |  | `—` |  |
| `fk_cod_categoria` | `int(11)` | Não | MUL | `—` | Referência à categoria → `categoria.cod_categoria` |
| `fk_cod_marca` | `int(11)` | Não | MUL | `—` | Referência à marca → `marca.cod_marca` |
| `fk_cod_usuario_cadastro` | `int(11)` | Não | MUL | `—` | Administrador que cadastrou o produto → `usuario.cod_usuario` |
| `imagem_url` | `varchar(255)` | Sim |  | `NULL` | Caminho da imagem |
| `ativo` | `tinyint(1)` | Não |  | `1` | Indica se o registro está ativo (1) ou inativo (0) |
| `data_cadastro` | `datetime` | Não |  | `current_timestamp()` | Data de cadastro |
| `fk_cod_usuario_alteracao` | `int(11)` | Sim | MUL | `NULL` | Administrador da última alteração → `usuario.cod_usuario` |
| `data_alteracao` | `datetime` | Sim |  | `NULL` | Data da última alteração |

## `produto_variacao` — Variações de produto

Combinação de tamanho e cor com o estoque disponível.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_variacao` | `int(11)` | Não | PRI | `—` | Identificador da variação |
| `fk_cod_produto` | `int(11)` | Não | MUL | `—` | Referência ao produto → `produto.cod_produto` |
| `sku` | `varchar(30)` | Não | UNI | `—` | Código único da variação |
| `tamanho` | `varchar(5)` | Não |  | `—` | Tamanho da variação |
| `cor` | `varchar(30)` | Não |  | `—` | Cor da variação |
| `quantidade_estoque` | `int(11)` | Não |  | `0` | Quantidade disponível em estoque |

## `historico_preco` — Histórico de preço

Auditoria das alterações de preço feitas por administradores.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_historico` | `int(11)` | Não | PRI | `—` | Identificador do histórico |
| `fk_cod_produto` | `int(11)` | Não | MUL | `—` | Referência ao produto → `produto.cod_produto` |
| `preco_anterior` | `decimal(10,2)` | Não |  | `—` | Preço antes da alteração |
| `preco_novo` | `decimal(10,2)` | Não |  | `—` | Preço depois da alteração |
| `data_alteracao` | `datetime` | Não |  | `current_timestamp()` | Data da última alteração |
| `fk_cod_usuario` | `int(11)` | Não | MUL | `—` | Referência ao usuário → `usuario.cod_usuario` |

## `secao_home` — Seções da home

Seções exibidas na home.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_secao` | `int(11)` | Não | PRI | `—` | Identificador da seção da home |
| `titulo` | `varchar(80)` | Não |  | `—` | Título exibido |
| `ordem` | `int(11)` | Não | UNI | `—` | Ordem de exibição |
| `ativo` | `tinyint(1)` | Não |  | `1` | Indica se o registro está ativo (1) ou inativo (0) |

## `secao_home_produto` — Produtos por seção

Produtos que aparecem em cada seção da home.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `fk_cod_secao` | `int(11)` | Não | PRI | `—` | Referência à seção da home → `secao_home.cod_secao` |
| `fk_cod_produto` | `int(11)` | Não | PRI | `—` | Referência ao produto → `produto.cod_produto` |
| `posicao` | `int(11)` | Não |  | `—` | Posição do banner na página |

## `banner` — Banners

Banners por posição e ordem.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_banner` | `int(11)` | Não | PRI | `—` | Identificador do banner |
| `posicao` | `varchar(15)` | Não | MUL | `—` | Posição do banner na página |
| `ordem` | `int(11)` | Não |  | `1` | Ordem de exibição |
| `titulo` | `varchar(100)` | Sim |  | `NULL` | Título exibido |
| `imagem_url` | `varchar(255)` | Sim |  | `NULL` | Caminho da imagem |
| `link_url` | `varchar(255)` | Sim |  | `NULL` | Link de destino |
| `ativo` | `tinyint(1)` | Não |  | `1` | Indica se o registro está ativo (1) ou inativo (0) |

## `favorito` — Favoritos

Relação de produtos favoritos por usuário (sem interface nesta entrega).

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `fk_cod_usuario` | `int(11)` | Não | PRI | `—` | Referência ao usuário → `usuario.cod_usuario` |
| `fk_cod_produto` | `int(11)` | Não | PRI | `—` | Referência ao produto → `produto.cod_produto` |
| `data_favorito` | `datetime` | Não |  | `current_timestamp()` | Data em que foi favoritado |

## `carrinho` — Carrinhos

Um carrinho por usuário, persistido no banco.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_carrinho` | `int(11)` | Não | PRI | `—` | Identificador do carrinho |
| `fk_cod_usuario` | `int(11)` | Não | UNI | `—` | Referência ao usuário → `usuario.cod_usuario` |
| `data_criacao` | `datetime` | Não |  | `current_timestamp()` | Data de criação |

## `item_carrinho` — Itens do carrinho

Variações e quantidades no carrinho.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `fk_cod_carrinho` | `int(11)` | Não | PRI | `—` | Referência ao carrinho → `carrinho.cod_carrinho` |
| `fk_cod_variacao` | `int(11)` | Não | PRI | `—` | Referência à variação do produto → `produto_variacao.cod_variacao` |
| `quantidade` | `int(11)` | Não |  | `1` | Quantidade |
| `data_adicao` | `datetime` | Não |  | `current_timestamp()` | Data de adição ao carrinho |

## `pedido` — Pedidos

Cabeçalho do pedido, status e valor total.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_pedido` | `int(11)` | Não | PRI | `—` | Identificador do pedido |
| `fk_cod_usuario` | `int(11)` | Não | MUL | `—` | Referência ao usuário → `usuario.cod_usuario` |
| `data_pedido` | `datetime` | Não |  | `current_timestamp()` | Data do pedido |
| `status` | `varchar(20)` | Não |  | `'pendente'` | Status do pedido |
| `valor_total` | `decimal(12,2)` | Não |  | `0.00` | Valor total do pedido |
| `observacao` | `varchar(255)` | Sim |  | `NULL` | Observação do pedido |

## `item_pedido` — Itens do pedido

Itens do pedido com preço congelado.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `fk_cod_pedido` | `int(11)` | Não | PRI | `—` | Referência ao pedido → `pedido.cod_pedido` |
| `fk_cod_variacao` | `int(11)` | Não | PRI | `—` | Referência à variação do produto → `produto_variacao.cod_variacao` |
| `quantidade` | `int(11)` | Não |  | `—` | Quantidade |
| `preco_unitario` | `decimal(10,2)` | Não |  | `—` | Preço unitário congelado na compra |

## `checkout_carrinho` — Checkout do carrinho

CEP, método e dados de contato do checkout em andamento.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `fk_cod_carrinho` | `int(11)` | Não | PRI | `—` | Referência ao carrinho → `carrinho.cod_carrinho` |
| `cep` | `varchar(9)` | Não |  | `''` | CEP informado no checkout |
| `metodo` | `varchar(10)` | Não |  | `'pix'` | Método de pagamento (pix ou cartao) |
| `cliente_json` | `longtext` | Sim |  | `NULL` | Dados de contato/endereço em JSON |

## `pedido_checkout` — Checkout do pedido

Detalhes do checkout registrados no pedido.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `fk_cod_pedido` | `int(11)` | Não | PRI | `—` | Referência ao pedido → `pedido.cod_pedido` |
| `metodo` | `varchar(10)` | Não |  | `—` | Método de pagamento (pix ou cartao) |
| `parcelas` | `int(11)` | Não |  | `1` | Número de parcelas (1 a 12) |
| `cep` | `varchar(9)` | Não |  | `''` | CEP informado no checkout |
| `frete` | `decimal(10,2)` | Não |  | `0.00` | Valor do frete |
| `cliente_json` | `longtext` | Sim |  | `NULL` | Dados de contato/endereço em JSON |

## `crm_cliente` — Perfil de cliente (CRM)

Dados de CRM do cliente: cidade e VIP.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `fk_cod_usuario` | `int(11)` | Não | PRI | `—` | Referência ao usuário → `usuario.cod_usuario` |
| `cidade` | `varchar(100)` | Sim |  | `NULL` | Cidade do cliente no CRM |
| `vip` | `tinyint(1)` | Não |  | `0` | Classificação VIP no CRM (0/1) |

## `crm_historico` — Histórico de atendimento (CRM)

Atendimentos registrados pelo administrador.

| Coluna | Tipo | Nulo | Chave | Padrão | Descrição |
|---|---|---|---|---|---|
| `cod_historico` | `int(11)` | Não | PRI | `—` | Identificador do histórico |
| `fk_cod_cliente` | `int(11)` | Não | MUL | `—` | Referência ao cliente → `usuario.cod_usuario` |
| `fk_cod_admin` | `int(11)` | Não | MUL | `—` | Referência ao administrador → `usuario.cod_usuario` |
| `mensagem` | `varchar(1000)` | Não |  | `—` | Texto do atendimento registrado |
| `data_registro` | `datetime` | Não |  | `current_timestamp()` | Data do registro |

---

## Regras e restrições

- `usuario.email` é único; `senha_hash` guarda apenas o hash.
- `carrinho.fk_cod_usuario` é único: um carrinho por usuário.
- `produto_variacao.sku` é único e o estoque fica em `quantidade_estoque`.
- `pedido.status` aceita `pendente`, `pago`, `em_separacao`, `enviado`, `entregue`, `cancelado`.
- `pedido_checkout.metodo` aceita `pix` ou `cartao`; `parcelas` entre 1 e 12.
- `crm_cliente.vip` aceita 0 ou 1.
- O preço da compra é congelado em `item_pedido.preco_unitario`.
- Exclusão de produto é lógica (`produto.ativo = 0`).
- Triggers aplicam permissão de admin, histórico de preço, validação, baixa e devolução de estoque.

## Observações

- Imagens ficam em arquivos; o banco guarda apenas o caminho em `imagem_url`.
- `favorito` existe, mas não há interface nesta entrega.
- As tabelas do CRM são criadas pela migration `003_admin_crm.sql`.
- O dump oficial é mantido pela equipe fora do repositório.
