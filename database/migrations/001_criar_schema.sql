-- NU Corre — loja virtual de roupas esportivas (MySQL 8.0.16+)
-- DDL: criação do banco, tabelas, restrições e triggers das regras de negócio.
-- Instalação nova apenas. Para banco existente, use a migration 002.
-- Nao apaga banco existente. Use 002 se o banco ja existe.
create database nu_corre CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

use nu_corre;

-- ===================== USUÁRIOS =====================
-- Uma só tabela para clientes, funcionários e administradores (campo tipo).
-- Regra: cada usuário precisa de conta (cadastro + login) para usar carrinho, favoritos e pedidos.
create table usuario (
cod_usuario int auto_increment primary key,
nome varchar(100) not null,
email varchar(120) not null unique,
senha_hash varchar(255) not null,            -- nunca guardar a senha pura; o back-end grava o hash (ex.: bcrypt)
telefone varchar(20) null,
tipo varchar(15) not null default 'cliente',
ativo boolean not null default true,
data_cadastro datetime not null default current_timestamp,
constraint ck_usuario_tipo check (tipo in ('cliente','funcionario','administrador')),
constraint ck_usuario_email check (email like '%_@_%._%')
) ENGINE=InnoDB;

-- ===================== CATÁLOGO =====================
create table categoria (
cod_categoria int auto_increment primary key,
nome varchar(60) not null unique,
descricao varchar(200) null
) ENGINE=InnoDB;

create table marca (
cod_marca int auto_increment primary key,
nome varchar(60) not null unique,
descricao varchar(200) null
) ENGINE=InnoDB;

-- Produto = o "modelo" que aparece no catálogo. Tamanho, cor e estoque ficam em produto_variacao.
-- Exclusão de produto = ativo = false (preserva pedidos antigos).
create table produto (
cod_produto int auto_increment primary key,
nome varchar(120) not null,
descricao text null,
preco decimal(10,2) not null,
fk_cod_categoria int not null,
fk_cod_marca int not null,
fk_cod_usuario_cadastro int not null,        -- administrador que cadastrou (validado pela trigger abaixo)
imagem_url varchar(255) null,                -- caminho da foto a partir da raiz do projeto (ex.: img/produtos/001.jpg); vazio = card sem imagem
ativo boolean not null default true,
data_cadastro datetime not null default current_timestamp,
fk_cod_usuario_alteracao int null,           -- último administrador que editou (preenchido pela trigger)
data_alteracao datetime null,                -- data da última edição (preenchida pela trigger)
constraint uq_produto_nome_marca unique (nome, fk_cod_marca),
constraint ck_produto_preco check (preco > 0),
constraint fk_produto_categoria foreign key (fk_cod_categoria)
references categoria(cod_categoria) on update cascade on delete restrict,
constraint fk_produto_marca foreign key (fk_cod_marca)
references marca(cod_marca) on update cascade on delete restrict,
constraint fk_produto_usuario foreign key (fk_cod_usuario_cadastro)
references usuario(cod_usuario) on update cascade on delete restrict,
constraint fk_produto_usuario_alteracao foreign key (fk_cod_usuario_alteracao)
references usuario(cod_usuario) on update cascade on delete restrict
) ENGINE=InnoDB;

-- Variação = combinação de produto + tamanho + cor; é aqui que o estoque é controlado.
create table produto_variacao (
cod_variacao int auto_increment primary key,
fk_cod_produto int not null,
sku varchar(30) not null unique,
tamanho varchar(5) not null,
cor varchar(30) not null,
quantidade_estoque int not null default 0,
constraint uq_variacao unique (fk_cod_produto, tamanho, cor),
constraint ck_variacao_tamanho check (tamanho in ('PP','P','M','G','GG','XG','36','37','38','39','40','41','42','43','44','U')),
constraint ck_variacao_estoque check (quantidade_estoque >= 0),
constraint fk_variacao_produto foreign key (fk_cod_produto)
references produto(cod_produto) on update cascade on delete restrict
) ENGINE=InnoDB;

-- Histórico das alterações de preço (preenchido automaticamente pela trigger trg_produto_historico_preco).
create table historico_preco (
cod_historico int auto_increment primary key,
fk_cod_produto int not null,
preco_anterior decimal(10,2) not null,
preco_novo decimal(10,2) not null,
data_alteracao datetime not null default current_timestamp,
fk_cod_usuario int not null,                 -- administrador que alterou o preço
constraint fk_historico_produto foreign key (fk_cod_produto)
references produto(cod_produto) on update cascade on delete restrict,
constraint fk_historico_usuario foreign key (fk_cod_usuario)
references usuario(cod_usuario) on update cascade on delete restrict
) ENGINE=InnoDB;

-- ===================== VITRINE DA HOME =====================
-- Seções de produtos da página inicial (index.php). Cada seção é uma grade de produtos (3 colunas) com botão "Comprar".
-- Na home, mostrar só produtos ativos (join com produto e ativo = 1).
create table secao_home (
cod_secao int auto_increment primary key,
titulo varchar(80) not null,                 -- nome da seção (uso interno / administração)
ordem int not null unique,                   -- ordem de exibição na home (1, 2, 3...)
ativo boolean not null default true,
constraint ck_secao_home_ordem check (ordem > 0)
) ENGINE=InnoDB;

-- Produtos de cada seção: no máximo 6 (posição 1 a 6 = duas linhas de 3 colunas).
create table secao_home_produto (
fk_cod_secao int not null,
fk_cod_produto int not null,
posicao int not null,
primary key (fk_cod_secao, fk_cod_produto),
constraint uq_secao_home_posicao unique (fk_cod_secao, posicao),
constraint ck_secao_home_posicao check (posicao between 1 and 6),
constraint fk_secao_home_produto_secao foreign key (fk_cod_secao)
references secao_home(cod_secao) on update cascade on delete cascade,
constraint fk_secao_home_produto_produto foreign key (fk_cod_produto)
references produto(cod_produto) on update cascade on delete cascade
) ENGINE=InnoDB;

-- Banners da home (os blocos cinza do layout). posicao = área da página:
--   'principal' = faixa grande do topo | 'grade_2' e 'grade_3' = blocos depois da seção 1 | 'grade_4' = blocos depois da seção 2.
-- imagem_url vazia = a home continua mostrando o bloco cinza de placeholder.
create table banner (
cod_banner int auto_increment primary key,
posicao varchar(15) not null,
ordem int not null default 1,                -- posição do bloco dentro da área (esquerda para a direita, de cima para baixo)
titulo varchar(100) null,                    -- texto alternativo (alt) da imagem
imagem_url varchar(255) null,                -- caminho a partir da raiz do projeto (ex.: img/banners/principal-1.jpg)
link_url varchar(255) null,                  -- para onde o clique leva; vazio = banner sem link
ativo boolean not null default true,
constraint uq_banner_posicao_ordem unique (posicao, ordem),
constraint ck_banner_posicao check (posicao in ('principal','grade_2','grade_3','grade_4')),
constraint ck_banner_ordem check (ordem > 0)
) ENGINE=InnoDB;

-- ===================== FAVORITOS =====================
create table favorito (
fk_cod_usuario int not null,
fk_cod_produto int not null,
data_favorito datetime not null default current_timestamp,
primary key (fk_cod_usuario, fk_cod_produto),   -- o mesmo produto não é favoritado duas vezes
constraint fk_favorito_usuario foreign key (fk_cod_usuario)
references usuario(cod_usuario) on update cascade on delete cascade,
constraint fk_favorito_produto foreign key (fk_cod_produto)
references produto(cod_produto) on update cascade on delete cascade
) ENGINE=InnoDB;

-- ===================== CARRINHO =====================
create table carrinho (
cod_carrinho int auto_increment primary key,
fk_cod_usuario int not null unique,          -- um carrinho por usuário
data_criacao datetime not null default current_timestamp,
constraint fk_carrinho_usuario foreign key (fk_cod_usuario)
references usuario(cod_usuario) on update cascade on delete cascade
) ENGINE=InnoDB;

create table item_carrinho (
fk_cod_carrinho int not null,
fk_cod_variacao int not null,
quantidade int not null default 1,
data_adicao datetime not null default current_timestamp,
primary key (fk_cod_carrinho, fk_cod_variacao),
constraint ck_item_carrinho_qtd check (quantidade > 0),
constraint fk_item_carrinho_carrinho foreign key (fk_cod_carrinho)
references carrinho(cod_carrinho) on update cascade on delete cascade,
constraint fk_item_carrinho_variacao foreign key (fk_cod_variacao)
references produto_variacao(cod_variacao) on update cascade on delete restrict
) ENGINE=InnoDB;

-- ===================== PEDIDOS =====================
-- Substitui o controle manual de pedidos pelo WhatsApp. Entrega e transportadora estão fora do escopo.
create table pedido (
cod_pedido int auto_increment primary key,
fk_cod_usuario int not null,
data_pedido datetime not null default current_timestamp,
status varchar(20) not null default 'pendente',
valor_total decimal(12,2) not null default 0,
observacao varchar(255) null,
constraint ck_pedido_status check (status in ('pendente','pago','em_separacao','enviado','entregue','cancelado')),
constraint ck_pedido_valor check (valor_total >= 0),
constraint fk_pedido_usuario foreign key (fk_cod_usuario)
references usuario(cod_usuario) on update cascade on delete restrict
) ENGINE=InnoDB;

create table item_pedido (
fk_cod_pedido int not null,
fk_cod_variacao int not null,
quantidade int not null,
preco_unitario decimal(10,2) not null,       -- preço no momento da compra (não muda se o produto mudar de preço)
primary key (fk_cod_pedido, fk_cod_variacao),
constraint ck_item_pedido_qtd check (quantidade > 0),
constraint ck_item_pedido_preco check (preco_unitario > 0),
constraint fk_item_pedido_pedido foreign key (fk_cod_pedido)
references pedido(cod_pedido) on update cascade on delete cascade,
constraint fk_item_pedido_variacao foreign key (fk_cod_variacao)
references produto_variacao(cod_variacao) on update cascade on delete restrict
) ENGINE=InnoDB;

-- ===================== TRIGGERS (regras de negócio) =====================
delimiter $$

-- Regra: apenas administradores podem cadastrar produtos (confere o usuário informado em fk_cod_usuario_cadastro).
create trigger trg_produto_somente_admin
before insert on produto
for each row
begin
  declare v_tipo varchar(15);
  select tipo into v_tipo from usuario where cod_usuario = new.fk_cod_usuario_cadastro;
  if v_tipo is null or v_tipo <> 'administrador' then
    signal sqlstate '45000' set message_text = 'Apenas administradores podem cadastrar produtos.';
  end if;
end$$

-- Regra: apenas administradores podem editar (ou desativar) produtos.
-- Como o banco não sabe quem está logado no site, o back-end informa o usuário logado em cada conexão:
--   set @usuario_logado = <cod_usuario>;
-- Sem essa variável (ou com um usuário que não é administrador), o update é recusado.
create trigger trg_produto_somente_admin_upd
before update on produto
for each row
begin
  declare v_tipo varchar(15);
  select tipo into v_tipo from usuario where cod_usuario = @usuario_logado;
  if v_tipo is null or v_tipo <> 'administrador' then
    signal sqlstate '45000' set message_text = 'Apenas administradores podem editar produtos.';
  end if;
  set new.fk_cod_usuario_alteracao = @usuario_logado;
  set new.data_alteracao = current_timestamp;
end$$

-- Regra: atualização de preço fica registrada no histórico, com quem alterou.
create trigger trg_produto_historico_preco
after update on produto
for each row
begin
  if old.preco <> new.preco then
    insert into historico_preco (fk_cod_produto, preco_anterior, preco_novo, fk_cod_usuario)
    values (new.cod_produto, old.preco, new.preco, new.fk_cod_usuario_alteracao);
  end if;
end$$

-- Regra: produto sem estoque não pode ser adicionado ao carrinho.
create trigger trg_item_carrinho_estoque_ins
before insert on item_carrinho
for each row
begin
  declare v_estoque int;
  declare v_ativo boolean;
  select pv.quantidade_estoque, p.ativo into v_estoque, v_ativo
  from produto_variacao pv
  join produto p on p.cod_produto = pv.fk_cod_produto
  where pv.cod_variacao = new.fk_cod_variacao;
  if v_ativo = 0 then
    signal sqlstate '45000' set message_text = 'Produto indisponível.';
  elseif v_estoque is null or v_estoque <= 0 then
    signal sqlstate '45000' set message_text = 'Produto sem estoque.';
  elseif new.quantidade > v_estoque then
    signal sqlstate '45000' set message_text = 'Quantidade maior que o estoque disponível.';
  end if;
end$$

create trigger trg_item_carrinho_estoque_upd
before update on item_carrinho
for each row
begin
  declare v_estoque int;
  select quantidade_estoque into v_estoque from produto_variacao where cod_variacao = new.fk_cod_variacao;
  if v_estoque is null or new.quantidade > v_estoque then
    signal sqlstate '45000' set message_text = 'Quantidade maior que o estoque disponível.';
  end if;
end$$

-- Regra: ao registrar item de pedido, o estoque é baixado (o check impede estoque negativo).
create trigger trg_item_pedido_baixa_estoque
after insert on item_pedido
for each row
begin
  update produto_variacao
  set quantidade_estoque = quantidade_estoque - new.quantidade
  where cod_variacao = new.fk_cod_variacao;
end$$

-- Regra: ao cancelar um pedido, o estoque volta.
create trigger trg_pedido_cancelado_devolve_estoque
after update on pedido
for each row
begin
  if new.status = 'cancelado' and old.status <> 'cancelado' then
    update produto_variacao pv
    join item_pedido ip on ip.fk_cod_variacao = pv.cod_variacao
    set pv.quantidade_estoque = pv.quantidade_estoque + ip.quantidade
    where ip.fk_cod_pedido = new.cod_pedido;
  end if;
end$$

delimiter ;