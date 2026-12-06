# Modelo Entidade-Relacionamento (MER)

> Modelo conceitual do banco `nu_corre`. Para o diagrama detalhado com colunas, veja [DER.svg](DER.svg) e [DIAGRAMA_MYSQL.pdf](DIAGRAMA_MYSQL.pdf).

---

## 1. Entidades

| Entidade | Descrição |
|---|---|
| Usuário | Cliente, funcionário ou administrador |
| Categoria | Classificação do catálogo |
| Marca | Fabricante do produto |
| Produto | Item vendido, com preço e status |
| Variação | Combinação de tamanho e cor, com estoque |
| Histórico de preço | Auditoria de alteração de preço |
| Seção da home | Agrupamento de produtos na home |
| Banner | Peça visual da home |
| Favorito | Produto favoritado por usuário |
| Carrinho | Carrinho persistente por usuário |
| Item do carrinho | Variação e quantidade no carrinho |
| Checkout do carrinho | CEP, método e contato em andamento |
| Pedido | Cabeçalho da compra |
| Item do pedido | Variação, quantidade e preço congelado |
| Checkout do pedido | Método, parcelas, CEP e frete |
| CRM cliente | Cidade e VIP |
| CRM histórico | Atendimento registrado |

---

## 2. Relacionamentos e cardinalidades

| Relação | Cardinalidade | Regra |
|---|---|---|
| Categoria — Produto | 1 : N | Um produto pertence a uma categoria |
| Marca — Produto | 1 : N | Um produto pertence a uma marca |
| Usuário — Produto (cadastro) | 1 : N | Administrador cadastra produtos |
| Produto — Variação | 1 : N | Um produto tem várias variações |
| Produto — Histórico de preço | 1 : N | Alterações auditadas |
| Usuário — Carrinho | 1 : 1 | Um carrinho por usuário |
| Carrinho — Item do carrinho | 1 : N | Itens do carrinho |
| Variação — Item do carrinho | 1 : N | Cada item aponta para uma variação |
| Usuário — Pedido | 1 : N | Um cliente pode ter vários pedidos |
| Pedido — Item do pedido | 1 : N | Itens do pedido |
| Variação — Item do pedido | 1 : N | Preço congelado por variação |
| Pedido — Checkout do pedido | 1 : 1 | Detalhes do pagamento |
| Carrinho — Checkout do carrinho | 1 : 1 | Estado do checkout |
| Usuário — Favorito | 1 : N | Favoritos por usuário |
| Produto — Favorito | 1 : N | Produto favoritado |
| Seção — Produto da seção | 1 : N | Produtos por seção |
| Produto — Produto da seção | 1 : N | Produto em várias seções |
| Usuário — CRM cliente | 1 : 1 | Perfil de CRM |
| Usuário — CRM histórico | 1 : N | Atendimentos (cliente e admin) |

---

## 3. Diagrama conceitual

```mermaid
erDiagram
    USUARIO ||--o| CARRINHO : possui
    USUARIO ||--o{ PEDIDO : realiza
    USUARIO ||--o{ FAVORITO : marca
    USUARIO ||--o| CRM_CLIENTE : perfil
    USUARIO ||--o{ CRM_HISTORICO : atende
    USUARIO ||--o{ PRODUTO : cadastra

    CATEGORIA ||--o{ PRODUTO : classifica
    MARCA ||--o{ PRODUTO : fabrica
    PRODUTO ||--o{ PRODUTO_VARIACAO : possui
    PRODUTO ||--o{ HISTORICO_PRECO : audita
    PRODUTO ||--o{ FAVORITO : recebe
    PRODUTO ||--o{ SECAO_HOME_PRODUTO : aparece

    CARRINHO ||--o{ ITEM_CARRINHO : contem
    PRODUTO_VARIACAO ||--o{ ITEM_CARRINHO : referencia
    CARRINHO ||--o| CHECKOUT_CARRINHO : detalha

    PEDIDO ||--o{ ITEM_PEDIDO : contem
    PRODUTO_VARIACAO ||--o{ ITEM_PEDIDO : referencia
    PEDIDO ||--o| PEDIDO_CHECKOUT : detalha

    SECAO_HOME ||--o{ SECAO_HOME_PRODUTO : agrupa
```

---

## 4. Regras estruturais

- Toda variação de estoque pertence a um produto.
- Todo item de carrinho ou pedido aponta para uma variação.
- O preço do pedido é independente do preço atual do produto.
- O carrinho é único por usuário.
- O histórico de preço registra quem alterou e quando.
- O CRM é opcional por usuário (relação 1:1).

---

## 5. Normalização

O modelo está em **3FN** para as entidades principais:

- Categoria e marca não se repetem no produto (apenas FK).
- Estoque não se repete no produto (fica na variação).
- Preço da compra não se repete no pedido (fica no item).
- Dados de checkout do carrinho e do pedido são separados por ciclo de vida.

---

## 6. Artefatos

| Artefato | Arquivo |
|---|---|
| DER detalhado (SVG) | [DER.svg](DER.svg) |
| DER detalhado (PNG) | [DER.png](DER.png) |
| Diagrama para impressão (PDF) | [DIAGRAMA_MYSQL.pdf](DIAGRAMA_MYSQL.pdf) |
| Dicionário de dados | [DICIONARIO_DE_DADOS.md](DICIONARIO_DE_DADOS.md) |
