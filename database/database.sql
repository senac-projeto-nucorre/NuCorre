-- NU Corre — script único: estrutura (migrations/001) + dados fictícios (seeds/001).
-- Importe este arquivo no phpMyAdmin ou rode no MySQL Workbench para montar o banco completo.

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

-- NU Corre — DML: massa de dados FICTÍCIA (usuários, e-mails, telefones, produtos, preços e estoques são inventados; as marcas são reais).
-- Catálogo reduzido: só os 16 itens que aparecem nos prints do front-end.
-- Rode depois do nu_corre_ddl.sql.
use nu_corre;

insert into usuario (cod_usuario, nome, email, senha_hash, telefone, tipo, ativo, data_cadastro) values
(1, 'Rafael Cardoso Melo', 'rafael1@example.com', 'b3df2e1c7ae36062c160b923f345b81f012b110f0d91a6a2b408881b955acff8', '73995557411', 'administrador', 1, '2026-05-24 10:00:00'),
(2, 'Marina Humberto Leal', 'marina2@example.com', '06ecb4c08a989cc5150da5abcf27c3cf9e3e8ce57903ea0be01fca156cd7e848', '73995557402', 'administrador', 1, '2026-05-28 10:00:00'),
(3, 'Thiago Monteiro Rocha', 'thiago3@example.com', '1904e98cb4b089bf2586d148f3fd1f1adebe5d891bcfba867d6e65750d57bc34', '73995553111', 'funcionario', 1, '2026-02-26 10:00:00'),
(4, 'Camila Teixeira Lopes', 'camila4@example.com', 'ef77338994e270a96ca587faa7c9e8f53d9e634aca73990b0b198eb9303bfe6e', '73995557794', 'funcionario', 1, '2026-06-15 10:00:00'),
(5, 'Diego Esteves Pinto', 'diego5@example.com', '084bab930dbe3598afcd5a0199adf9761be48764f0dffe6afc71bd4f691066d5', '73995551542', 'cliente', 1, '2026-04-19 10:00:00'),
(6, 'Letícia Jardim Moura', 'leticia6@example.com', '21db1168f180bba85ad2e6181498f2ebbe459564ea9b9c5ad7e1e253caf5e3d5', '73995552323', 'cliente', 1, '2026-01-27 10:00:00'),
(7, 'Bruno Ornelas Viana', 'bruno7@example.com', 'f948364e272de23990c47c6f1063672b5a2acd8a496fcaf13e8163ecca26dfab', '73995550686', 'cliente', 1, '2026-05-22 10:00:00'),
(8, 'Aline Barros Faria', 'aline8@example.com', '06c86e3fe980c97d282d6717be23a5830c6ddd5f0e91d50ad941ccbf757b5a9c', '73995557421', 'cliente', 1, '2026-06-15 10:00:00'),
(9, 'Caio Guimarães Dias', 'caio9@example.com', 'f9cf49e1695f04bfc8e7adb8f1936f08d2fd8c5fe4eb8b857f0fe0491b12c15c', '73995550245', 'cliente', 1, '2026-05-12 10:00:00'),
(10, 'Fernanda Lima Peixoto', 'fernanda10@example.com', '9def6aee7881c8166ccc1745b2c61b25f47392703647a24fd626e62568974fff', '73995550975', 'cliente', 1, '2026-01-16 10:00:00'),
(11, 'Gustavo Queiroz Tavares', 'gustavo11@example.com', '3f20fb89af7f0c6982b1f3270a2b08bac666788cebd3751d82b4640c0edc975e', '73995553963', 'cliente', 1, '2026-05-10 10:00:00'),
(12, 'Isadora Dantas Reis', 'isadora12@example.com', 'be9cf8595836c64c188ff2f992371a224fd004efd44a90eac1c8dd075b368f12', '73995557601', 'cliente', 1, '2026-03-24 10:00:00'),
(13, 'Henrique Ibiapina Souza', 'henrique13@example.com', 'bd159c14bbfde8cd79f7a8dbf776680933b1a0d14851d6421c9ce8467d4474b8', '73995559682', 'cliente', 1, '2026-02-26 10:00:00'),
(14, 'Juliana Novaes Campos', 'juliana14@example.com', 'ee42b5098d11a25a0ee87db18ff19bd31e30c3011b33fe461c3c7b7c3a051e25', '73995553828', 'cliente', 1, '2026-06-19 10:00:00'),
(15, 'Leandro Andrade Nunes', 'leandro15@example.com', 'd4c37ddd47781680375f62da51286cec185340e3302f42b4903c46e64cf525c4', '73995558188', 'cliente', 1, '2026-01-12 10:00:00'),
(16, 'Mariana Fontes Braga', 'mariana16@example.com', 'afb05e37a29dffed8753fc55f65c0c7f06e676dac1affa30aadc95fa8a8d3e50', '73995557492', 'cliente', 1, '2026-06-18 10:00:00'),
(17, 'Otávio Krause Neves', 'otavio17@example.com', '4f82bf403f56baae7d2d1c31b6fba46df1884685872b55beb8dbdd568c669480', '73995556664', 'cliente', 1, '2026-05-12 10:00:00'),
(18, 'Paula Prado Siqueira', 'paula18@example.com', 'ca4faaa996e2b195c8ebba9c88e8c1905a4a439fd27d97599970f1070961cd86', '73995554161', 'cliente', 1, '2026-03-17 10:00:00');

insert into categoria (cod_categoria, nome, descricao) values
(1, 'Camisetas e Regatas', 'Camisetas, regatas e peças de treino para a parte de cima'),
(2, 'Shorts e Bermudas', 'Shorts e bermudas para corrida, academia e futebol'),
(3, 'Calças e Leggings', 'Calças de treino, joggers e leggings'),
(4, 'Agasalhos', 'Jaquetas, casacos e moletons esportivos'),
(5, 'Calçados', 'Tênis e chuteiras para corrida, treino, caminhada e futebol'),
(6, 'Acessórios', 'Meias, bonés, garrafas, mochilas, bolas e itens de natação');

insert into marca (cod_marca, nome, descricao) values
(1, 'Nike', 'Calçados, roupas e acessórios esportivos'),
(2, 'Adidas', 'Calçados, roupas e acessórios esportivos'),
(3, 'Under Armour', 'Roupas de compressão e treino'),
(4, 'New Balance', 'Calçados e roupas esportivas'),
(5, 'Puma', 'Calçados, roupas e acessórios esportivos');

insert into produto (cod_produto, nome, descricao, preco, fk_cod_categoria, fk_cod_marca, fk_cod_usuario_cadastro, imagem_url, ativo, data_cadastro) values
(1, 'Short Corrida Preto', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 99.9, 2, 1, 1, 'img/produtos/001.jpg', 1, '2026-02-17 09:00:00'),
(2, 'Tênis de Corrida Impulso', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 349.9, 5, 1, 2, 'img/produtos/002.jpg', 1, '2026-02-10 09:00:00'),
(3, 'Camiseta Corrida Vinho', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 109.9, 1, 1, 1, 'img/produtos/003.jpg', 1, '2026-02-01 09:00:00'),
(4, 'Camiseta Treino Listras', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 79.9, 1, 2, 2, 'img/produtos/004.jpg', 1, '2026-02-03 09:00:00'),
(5, 'Bermuda Azul Marinho', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 74.9, 2, 2, 1, 'img/produtos/005.jpg', 1, '2026-02-19 09:00:00'),
(6, 'Tênis Casual Branco', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 259.9, 5, 2, 2, 'img/produtos/006.jpg', 1, '2026-02-25 09:00:00'),
(7, 'Camiseta Dry Fit Preta', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 89.9, 1, 1, 1, 'img/produtos/007.jpg', 1, '2026-02-04 09:00:00'),
(8, 'Camiseta Compressão Azul', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 99.9, 1, 3, 2, 'img/produtos/008.jpg', 1, '2026-02-13 09:00:00'),
(9, 'Bermuda Adidas Listras', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 79.9, 2, 2, 1, 'img/produtos/009.jpg', 1, '2026-02-04 09:00:00'),
(10, 'Jaqueta Esportiva Cinza', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 249.9, 4, 2, 2, 'img/produtos/010.jpg', 1, '2026-02-28 09:00:00'),
(11, 'Jaqueta Corta-Vento Verde', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 189.9, 4, 1, 1, 'img/produtos/011.jpg', 1, '2026-02-10 09:00:00'),
(12, 'Jaqueta Térmica Preta', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 299.9, 4, 1, 2, 'img/produtos/012.jpg', 1, '2026-02-13 09:00:00'),
(13, 'Luva de Treino Pro', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 59.9, 6, 4, 1, 'img/produtos/013.jpg', 1, '2026-02-03 09:00:00'),
(14, 'Regata Treino Preta', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 59.9, 1, 3, 2, 'img/produtos/014.jpg', 1, '2026-02-01 09:00:00'),
(15, 'Tênis Puma Velocity', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 319.9, 5, 5, 1, 'img/produtos/015.jpg', 1, '2026-02-22 09:00:00'),
(16, 'Calça Jogger Treino', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 199.9, 3, 1, 2, 'img/produtos/016.jpg', 1, '2026-02-07 09:00:00');

insert into produto_variacao (cod_variacao, fk_cod_produto, sku, tamanho, cor, quantidade_estoque) values
(1, 1, 'NC-001-P-PRE', 'P', 'Preto', 0),
(2, 1, 'NC-001-M-PRE', 'M', 'Preto', 13),
(3, 1, 'NC-001-G-PRE', 'G', 'Preto', 26),
(4, 1, 'NC-001-GG-PRE', 'GG', 'Preto', 38),
(5, 2, 'NC-002-38-PRE', '38', 'Preto', 38),
(6, 2, 'NC-002-39-PRE', '39', 'Preto', 12),
(7, 2, 'NC-002-40-PRE', '40', 'Preto', 0),
(8, 2, 'NC-002-41-PRE', '41', 'Preto', 20),
(9, 2, 'NC-002-42-PRE', '42', 'Preto', 32),
(10, 2, 'NC-002-43-PRE', '43', 'Preto', 37),
(11, 3, 'NC-003-P-VNH', 'P', 'Vinho', 34),
(12, 3, 'NC-003-M-VNH', 'M', 'Vinho', 21),
(13, 3, 'NC-003-G-VNH', 'G', 'Vinho', 6),
(14, 3, 'NC-003-GG-VNH', 'GG', 'Vinho', 11),
(15, 4, 'NC-004-P-PRE', 'P', 'Preto', 13),
(16, 4, 'NC-004-M-PRE', 'M', 'Preto', 24),
(17, 4, 'NC-004-G-PRE', 'G', 'Preto', 12),
(18, 4, 'NC-004-GG-PRE', 'GG', 'Preto', 34),
(19, 5, 'NC-005-P-AZM', 'P', 'Azul Marinho', 6),
(20, 5, 'NC-005-M-AZM', 'M', 'Azul Marinho', 37),
(21, 5, 'NC-005-G-AZM', 'G', 'Azul Marinho', 26),
(22, 5, 'NC-005-GG-AZM', 'GG', 'Azul Marinho', 19),
(23, 6, 'NC-006-38-BRA', '38', 'Branco', 31),
(24, 6, 'NC-006-39-BRA', '39', 'Branco', 22),
(25, 6, 'NC-006-40-BRA', '40', 'Branco', 28),
(26, 6, 'NC-006-41-BRA', '41', 'Branco', 28),
(27, 6, 'NC-006-42-BRA', '42', 'Branco', 30),
(28, 6, 'NC-006-43-BRA', '43', 'Branco', 0),
(29, 7, 'NC-007-P-PRE', 'P', 'Preto', 38),
(30, 7, 'NC-007-M-PRE', 'M', 'Preto', 10),
(31, 7, 'NC-007-G-PRE', 'G', 'Preto', 27),
(32, 7, 'NC-007-GG-PRE', 'GG', 'Preto', 11),
(33, 8, 'NC-008-P-AZL', 'P', 'Azul', 40),
(34, 8, 'NC-008-M-AZL', 'M', 'Azul', 24),
(35, 8, 'NC-008-G-AZL', 'G', 'Azul', 24),
(36, 8, 'NC-008-GG-AZL', 'GG', 'Azul', 0),
(37, 9, 'NC-009-P-PRE', 'P', 'Preto', 35),
(38, 9, 'NC-009-M-PRE', 'M', 'Preto', 15),
(39, 9, 'NC-009-G-PRE', 'G', 'Preto', 25),
(40, 9, 'NC-009-GG-PRE', 'GG', 'Preto', 7),
(41, 10, 'NC-010-P-CIN', 'P', 'Cinza', 29),
(42, 10, 'NC-010-M-CIN', 'M', 'Cinza', 29),
(43, 10, 'NC-010-G-CIN', 'G', 'Cinza', 35),
(44, 10, 'NC-010-GG-CIN', 'GG', 'Cinza', 33),
(45, 11, 'NC-011-P-VRD', 'P', 'Verde', 11),
(46, 11, 'NC-011-M-VRD', 'M', 'Verde', 0),
(47, 11, 'NC-011-G-VRD', 'G', 'Verde', 31),
(48, 11, 'NC-011-GG-VRD', 'GG', 'Verde', 37),
(49, 12, 'NC-012-P-PRE', 'P', 'Preto', 13),
(50, 12, 'NC-012-M-PRE', 'M', 'Preto', 33),
(51, 12, 'NC-012-G-PRE', 'G', 'Preto', 38),
(52, 12, 'NC-012-GG-PRE', 'GG', 'Preto', 37),
(53, 13, 'NC-013-U-PRE', 'U', 'Preto', 31),
(54, 14, 'NC-014-P-PRE', 'P', 'Preto', 39),
(55, 14, 'NC-014-M-PRE', 'M', 'Preto', 22),
(56, 14, 'NC-014-G-PRE', 'G', 'Preto', 32),
(57, 14, 'NC-014-GG-PRE', 'GG', 'Preto', 36),
(58, 15, 'NC-015-38-PRE', '38', 'Preto', 0),
(59, 15, 'NC-015-39-PRE', '39', 'Preto', 38),
(60, 15, 'NC-015-40-PRE', '40', 'Preto', 39),
(61, 15, 'NC-015-41-PRE', '41', 'Preto', 7),
(62, 15, 'NC-015-42-PRE', '42', 'Preto', 20),
(63, 15, 'NC-015-43-PRE', '43', 'Preto', 14),
(64, 16, 'NC-016-P-PRE', 'P', 'Preto', 9),
(65, 16, 'NC-016-M-PRE', 'M', 'Preto', 39),
(66, 16, 'NC-016-G-PRE', 'G', 'Preto', 12),
(67, 16, 'NC-016-GG-PRE', 'GG', 'Preto', 33);

-- Vitrine da home (index.php): cada print do front é uma seção (6, 6 e 4 produtos) + banners dos blocos cinza do layout.
-- As imagens de banner são caminhos de exemplo: coloque os arquivos em img/banners/ ou deixe imagem_url NULL para manter o placeholder cinza.
insert into secao_home (cod_secao, titulo, ordem, ativo) values
(1, 'Destaques', 1, 1),
(2, 'Novidades', 2, 1),
(3, 'Treino', 3, 1);

insert into secao_home_produto (fk_cod_secao, fk_cod_produto, posicao) values
(1, 1, 1),
(1, 2, 2),
(1, 3, 3),
(1, 4, 4),
(1, 5, 5),
(1, 6, 6),
(2, 7, 1),
(2, 8, 2),
(2, 9, 3),
(2, 10, 4),
(2, 11, 5),
(2, 12, 6),
(3, 13, 1),
(3, 14, 2),
(3, 15, 3),
(3, 16, 4);

insert into banner (cod_banner, posicao, ordem, titulo, imagem_url, link_url, ativo) values
(1, 'principal', 1, 'Banner principal', 'img/banners/principal-1.jpg', NULL, 1),
(2, 'grade_2', 1, 'Destaque 1', 'img/banners/grade2-1.jpg', NULL, 1),
(3, 'grade_2', 2, 'Destaque 2', 'img/banners/grade2-2.jpg', NULL, 1),
(4, 'grade_3', 1, 'Coleção 1', 'img/banners/grade3-1.jpg', NULL, 1),
(5, 'grade_3', 2, 'Coleção 2', 'img/banners/grade3-2.jpg', NULL, 1),
(6, 'grade_3', 3, 'Coleção 3', 'img/banners/grade3-3.jpg', NULL, 1),
(7, 'grade_4', 1, 'Oferta 1', 'img/banners/grade4-1.jpg', NULL, 1),
(8, 'grade_4', 2, 'Oferta 2', 'img/banners/grade4-2.jpg', NULL, 1),
(9, 'grade_4', 3, 'Oferta 3', 'img/banners/grade4-3.jpg', NULL, 1),
(10, 'grade_4', 4, 'Oferta 4', 'img/banners/grade4-4.jpg', NULL, 1);

insert into favorito (fk_cod_usuario, fk_cod_produto, data_favorito) values
(5, 2, '2026-05-19 18:28:00'),
(6, 9, '2026-06-07 18:50:00'),
(7, 15, '2026-07-19 20:50:00'),
(9, 9, '2026-05-29 10:04:00'),
(9, 16, '2026-07-27 06:19:00'),
(10, 7, '2026-05-03 17:23:00'),
(10, 15, '2026-05-18 21:32:00'),
(11, 7, '2026-05-01 00:59:00'),
(11, 16, '2026-07-27 14:53:00'),
(12, 5, '2026-08-21 17:58:00'),
(12, 6, '2026-08-15 03:17:00'),
(12, 8, '2026-05-17 03:06:00'),
(12, 9, '2026-08-27 11:25:00'),
(12, 12, '2026-06-08 14:26:00'),
(12, 16, '2026-06-18 03:00:00'),
(13, 2, '2026-05-24 11:03:00'),
(13, 13, '2026-08-29 14:25:00'),
(13, 16, '2026-05-09 16:07:00'),
(15, 10, '2026-08-15 02:38:00'),
(15, 15, '2026-06-22 03:28:00'),
(15, 16, '2026-09-07 19:19:00'),
(16, 9, '2026-09-01 09:13:00'),
(17, 4, '2026-07-09 08:54:00'),
(17, 13, '2026-05-31 01:14:00'),
(17, 14, '2026-05-01 23:54:00'),
(17, 16, '2026-06-30 20:44:00'),
(18, 4, '2026-09-07 01:10:00'),
(18, 10, '2026-08-22 05:16:00');

insert into pedido (cod_pedido, fk_cod_usuario, data_pedido, status, valor_total, observacao) values
(1, 14, '2026-07-08 11:34:00', 'entregue', 99.9, NULL),
(2, 11, '2026-07-11 13:00:00', 'pago', 389.5, NULL),
(3, 5, '2026-07-13 19:00:00', 'em_separacao', 259.9, NULL),
(4, 6, '2026-07-16 19:01:00', 'enviado', 979.4, NULL),
(5, 15, '2026-07-20 21:10:00', 'pendente', 359.6, NULL),
(6, 12, '2026-07-24 21:22:00', 'pendente', 389.7, NULL),
(7, 11, '2026-07-27 05:35:00', 'entregue', 829.6, NULL),
(8, 9, '2026-07-31 06:59:00', 'enviado', 219.8, NULL),
(9, 12, '2026-08-04 13:17:00', 'pendente', 379.6, NULL),
(10, 6, '2026-08-07 15:11:00', 'enviado', 79.9, NULL),
(11, 13, '2026-08-10 21:45:00', 'entregue', 369.8, NULL),
(12, 9, '2026-08-12 23:24:00', 'entregue', 574.7, NULL),
(13, 15, '2026-08-15 01:14:00', 'pendente', 809.7, NULL),
(14, 7, '2026-08-18 03:55:00', 'em_separacao', 924.5, NULL),
(15, 5, '2026-08-21 04:55:00', 'pendente', 729.7, NULL),
(16, 10, '2026-08-23 05:14:00', 'enviado', 699.8, NULL),
(17, 18, '2026-08-24 11:34:00', 'entregue', 849.5, NULL),
(18, 9, '2026-08-27 17:52:00', 'em_separacao', 1019.7, NULL),
(19, 8, '2026-08-30 19:11:00', 'entregue', 419.7, NULL),
(20, 14, '2026-08-31 20:21:00', 'em_separacao', 609.6, NULL);

-- Cada item inserido baixa o estoque automaticamente (trigger).
insert into item_pedido (fk_cod_pedido, fk_cod_variacao, quantidade, preco_unitario) values
(1, 34, 1, 99.9),
(2, 13, 1, 109.9),
(2, 56, 2, 59.9),
(2, 37, 2, 79.9),
(3, 27, 1, 259.9),
(4, 34, 2, 99.9),
(4, 49, 2, 299.9),
(4, 32, 2, 89.9),
(5, 38, 1, 79.9),
(5, 31, 2, 89.9),
(5, 33, 1, 99.9),
(6, 65, 1, 199.9),
(6, 4, 1, 99.9),
(6, 32, 1, 89.9),
(7, 64, 1, 199.9),
(7, 13, 1, 109.9),
(7, 27, 2, 259.9),
(8, 14, 2, 109.9),
(9, 14, 2, 109.9),
(9, 38, 2, 79.9),
(10, 17, 1, 79.9),
(11, 14, 1, 109.9),
(11, 25, 1, 259.9),
(12, 20, 1, 74.9),
(12, 41, 2, 249.9),
(13, 9, 2, 349.9),
(13, 13, 1, 109.9),
(14, 9, 2, 349.9),
(14, 20, 1, 74.9),
(14, 21, 2, 74.9),
(15, 62, 2, 319.9),
(15, 30, 1, 89.9),
(16, 9, 2, 349.9),
(17, 16, 2, 79.9),
(17, 31, 1, 89.9),
(17, 49, 2, 299.9),
(18, 5, 2, 349.9),
(18, 63, 1, 319.9),
(19, 23, 1, 259.9),
(19, 39, 2, 79.9),
(20, 10, 1, 349.9),
(20, 4, 1, 99.9),
(20, 38, 2, 79.9);

insert into carrinho (cod_carrinho, fk_cod_usuario, data_criacao) values
(1, 18, '2026-10-14 18:00:00'),
(2, 7, '2026-10-24 18:00:00'),
(3, 11, '2026-10-23 18:00:00'),
(4, 17, '2026-10-22 18:00:00'),
(5, 10, '2026-10-18 18:00:00'),
(6, 15, '2026-10-12 18:00:00');

insert into item_carrinho (fk_cod_carrinho, fk_cod_variacao, quantidade, data_adicao) values
(1, 31, 1, '2026-10-14 18:00:00'),
(2, 30, 2, '2026-10-24 18:00:00'),
(2, 27, 1, '2026-10-24 18:00:00'),
(3, 48, 1, '2026-10-23 18:00:00'),
(3, 55, 1, '2026-10-23 18:00:00'),
(4, 39, 1, '2026-10-22 18:00:00'),
(5, 51, 2, '2026-10-18 18:00:00'),
(5, 63, 2, '2026-10-18 18:00:00'),
(5, 56, 1, '2026-10-18 18:00:00'),
(6, 3, 1, '2026-10-12 18:00:00');


-- Executar uma vez sobre o banco original, sem apagar dados existentes.
USE nu_corre;
CREATE TABLE IF NOT EXISTS checkout_carrinho (
    fk_cod_carrinho INT PRIMARY KEY,
    cep VARCHAR(9) NOT NULL DEFAULT '',
    metodo VARCHAR(10) NOT NULL DEFAULT 'pix',
    cliente_json LONGTEXT NULL,
    CONSTRAINT ck_checkout_metodo CHECK (metodo IN ('pix','cartao')),
    CONSTRAINT fk_checkout_carrinho FOREIGN KEY (fk_cod_carrinho) REFERENCES carrinho(cod_carrinho) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pedido_checkout (
    fk_cod_pedido INT PRIMARY KEY,
    metodo VARCHAR(10) NOT NULL,
    parcelas INT NOT NULL DEFAULT 1,
    cep VARCHAR(9) NOT NULL DEFAULT '',
    frete DECIMAL(10,2) NOT NULL DEFAULT 0,
    cliente_json LONGTEXT NULL,
    CONSTRAINT ck_pedido_checkout_metodo CHECK (metodo IN ('pix','cartao')),
    CONSTRAINT ck_pedido_checkout_parcelas CHECK (parcelas BETWEEN 1 AND 12),
    CONSTRAINT ck_pedido_checkout_frete CHECK (frete >= 0),
    CONSTRAINT fk_pedido_checkout FOREIGN KEY (fk_cod_pedido) REFERENCES pedido(cod_pedido) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
-- Associar as imagens do front aos IDs reais do SQL original.
-- A trigger existente exige um administrador. Nao altera imagens personalizadas.
SET @usuario_logado = (SELECT MIN(cod_usuario) FROM usuario WHERE tipo='administrador' AND ativo=1);
UPDATE produto SET imagem_url = 'assets/images/07_bermuda_preta_330x212.svg' WHERE cod_produto = 1 AND nome = 'Short Corrida Preto' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/001.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/tenis_preto.svg' WHERE cod_produto = 2 AND nome = 'Tênis de Corrida Impulso' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/002.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/12_camiseta_vinho_330x212.svg' WHERE cod_produto = 3 AND nome = 'Camiseta Corrida Vinho' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/003.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/11_camiseta_preta_330x212.svg' WHERE cod_produto = 4 AND nome = 'Camiseta Treino Listras' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/004.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/08_bermuda_azul_330x212.svg' WHERE cod_produto = 5 AND nome = 'Bermuda Azul Marinho' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/005.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/tenis_branco.svg' WHERE cod_produto = 6 AND nome = 'Tênis Casual Branco' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/006.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/01_roupa_esportiva_preta_410x414.svg' WHERE cod_produto = 7 AND nome = 'Camiseta Dry Fit Preta' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/007.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/02_roupa_esportiva_azul_410x414.svg' WHERE cod_produto = 8 AND nome = 'Camiseta Compressão Azul' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/008.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/bermuda_adidas_936x600.svg' WHERE cod_produto = 9 AND nome = 'Bermuda Adidas Listras' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/009.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/05_jaqueta_cinza_410x250.svg' WHERE cod_produto = 10 AND nome = 'Jaqueta Esportiva Cinza' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/010.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/06_jaqueta_verde_410x250.svg' WHERE cod_produto = 11 AND nome = 'Jaqueta Corta-Vento Verde' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/011.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/05_jaqueta_preta_410x250.svg' WHERE cod_produto = 12 AND nome = 'Jaqueta Térmica Preta' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/012.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/luva_treino.svg' WHERE cod_produto = 13 AND nome = 'Luva de Treino Pro' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/013.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/regata_preta.svg' WHERE cod_produto = 14 AND nome = 'Regata Treino Preta' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/014.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/tenis_puma.svg' WHERE cod_produto = 15 AND nome = 'Tênis Puma Velocity' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/015.jpg') AND @usuario_logado IS NOT NULL;
UPDATE produto SET imagem_url = 'assets/images/06_camisa_esportiva_640x300.svg' WHERE cod_produto = 16 AND nome = 'Calça Jogger Treino' AND (imagem_url IS NULL OR imagem_url = 'img/produtos/016.jpg') AND @usuario_logado IS NOT NULL;
SET @usuario_logado = NULL;