# Schema do Banco `nu_corre`

> Estrutura real do banco, extraída com `SHOW CREATE TABLE` (somente leitura).
> **18 tabelas** · InnoDB · `utf8mb4_unicode_ci` · MySQL 8.0.16+ / MariaDB 10.4+

O dicionário coluna a coluna está em [DICIONARIO_DE_DADOS.md](DICIONARIO_DE_DADOS.md). O modelo conceitual está em [MER.md](MER.md).

---

## Visão das tabelas

| # | Tabela | Finalidade |
|---|---|---|
| 1 | `banner` | Banners da home |
| 2 | `carrinho` | Carrinho por usuário |
| 3 | `categoria` | Categorias |
| 4 | `checkout_carrinho` | Checkout em andamento |
| 5 | `crm_cliente` | Perfil de CRM |
| 6 | `crm_historico` | Histórico de atendimento |
| 7 | `favorito` | Favoritos |
| 8 | `historico_preco` | Auditoria de preço |
| 9 | `item_carrinho` | Itens do carrinho |
| 10 | `item_pedido` | Itens do pedido |
| 11 | `marca` | Marcas |
| 12 | `pedido` | Pedidos |
| 13 | `pedido_checkout` | Detalhes do checkout do pedido |
| 14 | `produto` | Produtos |
| 15 | `produto_variacao` | Variações e estoque |
| 16 | `secao_home` | Seções da home |
| 17 | `secao_home_produto` | Produtos por seção |
| 18 | `usuario` | Usuários e papéis |

---

## DDL das tabelas

### `banner`

```sql
CREATE TABLE `banner` (
  `cod_banner` int(11) NOT NULL AUTO_INCREMENT,
  `posicao` varchar(15) NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 1,
  `titulo` varchar(100) DEFAULT NULL,
  `imagem_url` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`cod_banner`),
  UNIQUE KEY `uq_banner_posicao_ordem` (`posicao`,`ordem`),
  CONSTRAINT `ck_banner_posicao` CHECK (`posicao` in ('principal','grade_2','grade_3','grade_4')),
  CONSTRAINT `ck_banner_ordem` CHECK (`ordem` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `carrinho`

```sql
CREATE TABLE `carrinho` (
  `cod_carrinho` int(11) NOT NULL AUTO_INCREMENT,
  `fk_cod_usuario` int(11) NOT NULL,
  `data_criacao` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`cod_carrinho`),
  UNIQUE KEY `fk_cod_usuario` (`fk_cod_usuario`),
  CONSTRAINT `fk_carrinho_usuario` FOREIGN KEY (`fk_cod_usuario`) REFERENCES `usuario` (`cod_usuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `categoria`

```sql
CREATE TABLE `categoria` (
  `cod_categoria` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) NOT NULL,
  `descricao` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`cod_categoria`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `checkout_carrinho`

```sql
CREATE TABLE `checkout_carrinho` (
  `fk_cod_carrinho` int(11) NOT NULL,
  `cep` varchar(9) NOT NULL DEFAULT '',
  `metodo` varchar(10) NOT NULL DEFAULT 'pix',
  `cliente_json` longtext DEFAULT NULL,
  PRIMARY KEY (`fk_cod_carrinho`),
  CONSTRAINT `fk_checkout_carrinho` FOREIGN KEY (`fk_cod_carrinho`) REFERENCES `carrinho` (`cod_carrinho`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_checkout_metodo` CHECK (`metodo` in ('pix','cartao'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `crm_cliente`

```sql
CREATE TABLE `crm_cliente` (
  `fk_cod_usuario` int(11) NOT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `vip` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`fk_cod_usuario`),
  CONSTRAINT `fk_crm_cliente_usuario` FOREIGN KEY (`fk_cod_usuario`) REFERENCES `usuario` (`cod_usuario`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_crm_cliente_vip` CHECK (`vip` in (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `crm_historico`

```sql
CREATE TABLE `crm_historico` (
  `cod_historico` int(11) NOT NULL AUTO_INCREMENT,
  `fk_cod_cliente` int(11) NOT NULL,
  `fk_cod_admin` int(11) NOT NULL,
  `mensagem` varchar(1000) NOT NULL,
  `data_registro` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`cod_historico`),
  KEY `idx_crm_cliente_data` (`fk_cod_cliente`,`data_registro`),
  KEY `fk_crm_hist_admin` (`fk_cod_admin`),
  CONSTRAINT `fk_crm_hist_admin` FOREIGN KEY (`fk_cod_admin`) REFERENCES `usuario` (`cod_usuario`) ON UPDATE CASCADE,
  CONSTRAINT `fk_crm_hist_cliente` FOREIGN KEY (`fk_cod_cliente`) REFERENCES `usuario` (`cod_usuario`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `favorito`

```sql
CREATE TABLE `favorito` (
  `fk_cod_usuario` int(11) NOT NULL,
  `fk_cod_produto` int(11) NOT NULL,
  `data_favorito` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`fk_cod_usuario`,`fk_cod_produto`),
  KEY `fk_favorito_produto` (`fk_cod_produto`),
  CONSTRAINT `fk_favorito_produto` FOREIGN KEY (`fk_cod_produto`) REFERENCES `produto` (`cod_produto`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_favorito_usuario` FOREIGN KEY (`fk_cod_usuario`) REFERENCES `usuario` (`cod_usuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `historico_preco`

```sql
CREATE TABLE `historico_preco` (
  `cod_historico` int(11) NOT NULL AUTO_INCREMENT,
  `fk_cod_produto` int(11) NOT NULL,
  `preco_anterior` decimal(10,2) NOT NULL,
  `preco_novo` decimal(10,2) NOT NULL,
  `data_alteracao` datetime NOT NULL DEFAULT current_timestamp(),
  `fk_cod_usuario` int(11) NOT NULL,
  PRIMARY KEY (`cod_historico`),
  KEY `fk_historico_produto` (`fk_cod_produto`),
  KEY `fk_historico_usuario` (`fk_cod_usuario`),
  CONSTRAINT `fk_historico_produto` FOREIGN KEY (`fk_cod_produto`) REFERENCES `produto` (`cod_produto`) ON UPDATE CASCADE,
  CONSTRAINT `fk_historico_usuario` FOREIGN KEY (`fk_cod_usuario`) REFERENCES `usuario` (`cod_usuario`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `item_carrinho`

```sql
CREATE TABLE `item_carrinho` (
  `fk_cod_carrinho` int(11) NOT NULL,
  `fk_cod_variacao` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `data_adicao` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`fk_cod_carrinho`,`fk_cod_variacao`),
  KEY `fk_item_carrinho_variacao` (`fk_cod_variacao`),
  CONSTRAINT `fk_item_carrinho_carrinho` FOREIGN KEY (`fk_cod_carrinho`) REFERENCES `carrinho` (`cod_carrinho`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_item_carrinho_variacao` FOREIGN KEY (`fk_cod_variacao`) REFERENCES `produto_variacao` (`cod_variacao`) ON UPDATE CASCADE,
  CONSTRAINT `ck_item_carrinho_qtd` CHECK (`quantidade` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `item_pedido`

```sql
CREATE TABLE `item_pedido` (
  `fk_cod_pedido` int(11) NOT NULL,
  `fk_cod_variacao` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`fk_cod_pedido`,`fk_cod_variacao`),
  KEY `fk_item_pedido_variacao` (`fk_cod_variacao`),
  CONSTRAINT `fk_item_pedido_pedido` FOREIGN KEY (`fk_cod_pedido`) REFERENCES `pedido` (`cod_pedido`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_item_pedido_variacao` FOREIGN KEY (`fk_cod_variacao`) REFERENCES `produto_variacao` (`cod_variacao`) ON UPDATE CASCADE,
  CONSTRAINT `ck_item_pedido_qtd` CHECK (`quantidade` > 0),
  CONSTRAINT `ck_item_pedido_preco` CHECK (`preco_unitario` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `marca`

```sql
CREATE TABLE `marca` (
  `cod_marca` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) NOT NULL,
  `descricao` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`cod_marca`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `pedido`

```sql
CREATE TABLE `pedido` (
  `cod_pedido` int(11) NOT NULL AUTO_INCREMENT,
  `fk_cod_usuario` int(11) NOT NULL,
  `data_pedido` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'pendente',
  `valor_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `observacao` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`cod_pedido`),
  KEY `fk_pedido_usuario` (`fk_cod_usuario`),
  CONSTRAINT `fk_pedido_usuario` FOREIGN KEY (`fk_cod_usuario`) REFERENCES `usuario` (`cod_usuario`) ON UPDATE CASCADE,
  CONSTRAINT `ck_pedido_status` CHECK (`status` in ('pendente','pago','em_separacao','enviado','entregue','cancelado')),
  CONSTRAINT `ck_pedido_valor` CHECK (`valor_total` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `pedido_checkout`

```sql
CREATE TABLE `pedido_checkout` (
  `fk_cod_pedido` int(11) NOT NULL,
  `metodo` varchar(10) NOT NULL,
  `parcelas` int(11) NOT NULL DEFAULT 1,
  `cep` varchar(9) NOT NULL DEFAULT '',
  `frete` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cliente_json` longtext DEFAULT NULL,
  PRIMARY KEY (`fk_cod_pedido`),
  CONSTRAINT `fk_pedido_checkout` FOREIGN KEY (`fk_cod_pedido`) REFERENCES `pedido` (`cod_pedido`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_pedido_checkout_metodo` CHECK (`metodo` in ('pix','cartao')),
  CONSTRAINT `ck_pedido_checkout_parcelas` CHECK (`parcelas` between 1 and 12),
  CONSTRAINT `ck_pedido_checkout_frete` CHECK (`frete` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `produto`

```sql
CREATE TABLE `produto` (
  `cod_produto` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `fk_cod_categoria` int(11) NOT NULL,
  `fk_cod_marca` int(11) NOT NULL,
  `fk_cod_usuario_cadastro` int(11) NOT NULL,
  `imagem_url` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `data_cadastro` datetime NOT NULL DEFAULT current_timestamp(),
  `fk_cod_usuario_alteracao` int(11) DEFAULT NULL,
  `data_alteracao` datetime DEFAULT NULL,
  PRIMARY KEY (`cod_produto`),
  UNIQUE KEY `uq_produto_nome_marca` (`nome`,`fk_cod_marca`),
  KEY `fk_produto_categoria` (`fk_cod_categoria`),
  KEY `fk_produto_marca` (`fk_cod_marca`),
  KEY `fk_produto_usuario` (`fk_cod_usuario_cadastro`),
  KEY `fk_produto_usuario_alteracao` (`fk_cod_usuario_alteracao`),
  CONSTRAINT `fk_produto_categoria` FOREIGN KEY (`fk_cod_categoria`) REFERENCES `categoria` (`cod_categoria`) ON UPDATE CASCADE,
  CONSTRAINT `fk_produto_marca` FOREIGN KEY (`fk_cod_marca`) REFERENCES `marca` (`cod_marca`) ON UPDATE CASCADE,
  CONSTRAINT `fk_produto_usuario` FOREIGN KEY (`fk_cod_usuario_cadastro`) REFERENCES `usuario` (`cod_usuario`) ON UPDATE CASCADE,
  CONSTRAINT `fk_produto_usuario_alteracao` FOREIGN KEY (`fk_cod_usuario_alteracao`) REFERENCES `usuario` (`cod_usuario`) ON UPDATE CASCADE,
  CONSTRAINT `ck_produto_preco` CHECK (`preco` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `produto_variacao`

```sql
CREATE TABLE `produto_variacao` (
  `cod_variacao` int(11) NOT NULL AUTO_INCREMENT,
  `fk_cod_produto` int(11) NOT NULL,
  `sku` varchar(30) NOT NULL,
  `tamanho` varchar(5) NOT NULL,
  `cor` varchar(30) NOT NULL,
  `quantidade_estoque` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`cod_variacao`),
  UNIQUE KEY `sku` (`sku`),
  UNIQUE KEY `uq_variacao` (`fk_cod_produto`,`tamanho`,`cor`),
  CONSTRAINT `fk_variacao_produto` FOREIGN KEY (`fk_cod_produto`) REFERENCES `produto` (`cod_produto`) ON UPDATE CASCADE,
  CONSTRAINT `ck_variacao_tamanho` CHECK (`tamanho` in ('PP','P','M','G','GG','XG','36','37','38','39','40','41','42','43','44','U')),
  CONSTRAINT `ck_variacao_estoque` CHECK (`quantidade_estoque` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `secao_home`

```sql
CREATE TABLE `secao_home` (
  `cod_secao` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(80) NOT NULL,
  `ordem` int(11) NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`cod_secao`),
  UNIQUE KEY `ordem` (`ordem`),
  CONSTRAINT `ck_secao_home_ordem` CHECK (`ordem` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `secao_home_produto`

```sql
CREATE TABLE `secao_home_produto` (
  `fk_cod_secao` int(11) NOT NULL,
  `fk_cod_produto` int(11) NOT NULL,
  `posicao` int(11) NOT NULL,
  PRIMARY KEY (`fk_cod_secao`,`fk_cod_produto`),
  UNIQUE KEY `uq_secao_home_posicao` (`fk_cod_secao`,`posicao`),
  KEY `fk_secao_home_produto_produto` (`fk_cod_produto`),
  CONSTRAINT `fk_secao_home_produto_produto` FOREIGN KEY (`fk_cod_produto`) REFERENCES `produto` (`cod_produto`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_secao_home_produto_secao` FOREIGN KEY (`fk_cod_secao`) REFERENCES `secao_home` (`cod_secao`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ck_secao_home_posicao` CHECK (`posicao` between 1 and 6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### `usuario`

```sql
CREATE TABLE `usuario` (
  `cod_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `tipo` varchar(15) NOT NULL DEFAULT 'cliente',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `data_cadastro` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`cod_usuario`),
  UNIQUE KEY `email` (`email`),
  CONSTRAINT `ck_usuario_tipo` CHECK (`tipo` in ('cliente','funcionario','administrador')),
  CONSTRAINT `ck_usuario_email` CHECK (`email` like '%_@_%._%')
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Triggers

```sql
-- trg_item_carrinho_estoque_ins: BEFORE INSERT em item_carrinho
-- trg_item_carrinho_estoque_upd: BEFORE UPDATE em item_carrinho
-- trg_item_pedido_baixa_estoque: AFTER INSERT em item_pedido
-- trg_pedido_cancelado_devolve_estoque: AFTER UPDATE em pedido
-- trg_produto_historico_preco: AFTER UPDATE em produto
-- trg_produto_somente_admin: BEFORE INSERT em produto
-- trg_produto_somente_admin_upd: BEFORE UPDATE em produto
```

A definição completa das triggers está em [../tecnica/BANCO_DE_DADOS.md](../tecnica/BANCO_DE_DADOS.md).

> Este documento descreve o schema. Nenhum comando `CREATE`, `ALTER` ou `DROP` é executado pela documentação.
