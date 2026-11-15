-- NU Corre — script único: estrutura (migrations/001) + dados fictícios (seeds/001).
-- Importe este arquivo no phpMyAdmin ou rode no MySQL Workbench para montar o banco completo.

-- NU Corre — loja virtual de roupas esportivas (MySQL 8.0.16+)
-- DDL: criação do banco, tabelas, restrições e triggers das regras de negócio.
-- Atenção: o comando abaixo apaga o banco nu_corre se ele já existir (permite rodar o script de novo).
drop database if exists nu_corre;
create database nu_corre;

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
);

-- ===================== CATÁLOGO =====================
create table categoria (
cod_categoria int auto_increment primary key,
nome varchar(60) not null unique,
descricao varchar(200) null
);

create table marca (
cod_marca int auto_increment primary key,
nome varchar(60) not null unique,
descricao varchar(200) null
);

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
imagem_url varchar(255) null,                -- caminho/URL da foto exibida no catálogo e na tela de admin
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
);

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
);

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
);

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
);

-- ===================== CARRINHO =====================
create table carrinho (
cod_carrinho int auto_increment primary key,
fk_cod_usuario int not null unique,          -- um carrinho por usuário
data_criacao datetime not null default current_timestamp,
constraint fk_carrinho_usuario foreign key (fk_cod_usuario)
references usuario(cod_usuario) on update cascade on delete cascade
);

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
);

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
);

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
);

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
(6, 'Acessórios', 'Meias, bonés, garrafas, mochilas, bolas e itens de natação'),
(7, 'Tops', 'Tops fitness de média e alta sustentação');

insert into marca (cod_marca, nome, descricao) values
(1, 'Nike', 'Calçados, roupas e acessórios esportivos'),
(2, 'Adidas', 'Calçados, roupas e acessórios esportivos'),
(3, 'Puma', 'Calçados, roupas e acessórios esportivos'),
(4, 'Mizuno', 'Marca japonesa de corrida e esportes de quadra'),
(5, 'Olympikus', 'Marca brasileira de calçados e roupas esportivas com bom custo-benefício'),
(6, 'Asics', 'Marca japonesa de calçados e roupas para corrida'),
(7, 'Fila', 'Calçados, roupas e acessórios esportivos'),
(8, 'Under Armour', 'Roupas de compressão e treino'),
(9, 'New Balance', 'Calçados e roupas esportivas'),
(10, 'Umbro', 'Futebol: roupas, calçados e acessórios'),
(11, 'Penalty', 'Marca brasileira de artigos para futebol e futsal'),
(12, 'Topper', 'Calçados e artigos esportivos, com foco em futebol'),
(13, 'Reebok', 'Calçados e roupas para treino'),
(14, 'Speedo', 'Natação: roupas e acessórios'),
(15, 'Lupo', 'Marca brasileira de meias, roupas de treino e linha fitness'),
(16, 'Kappa', 'Roupas e agasalhos esportivos');

insert into produto (cod_produto, nome, descricao, preco, fk_cod_categoria, fk_cod_marca, fk_cod_usuario_cadastro, imagem_url, ativo, data_cadastro) values
(1, 'Camiseta Dry Fit Básica', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 49.9, 1, 5, 1, '/img/produtos/001.jpg', 1, '2026-02-17 09:00:00'),
(2, 'Camiseta Compressão Manga Longa', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 99.9, 1, 8, 2, '/img/produtos/002.jpg', 1, '2026-02-10 09:00:00'),
(3, 'Regata Treino Respirável', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 39.9, 1, 5, 1, '/img/produtos/003.jpg', 1, '2026-02-01 09:00:00'),
(4, 'Camiseta Corrida UV50', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 109.9, 1, 2, 2, '/img/produtos/004.jpg', 1, '2026-02-03 09:00:00'),
(5, 'Camiseta Treino Algodão', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 89.9, 1, 1, 1, '/img/produtos/005.jpg', 1, '2026-02-19 09:00:00'),
(6, 'Camiseta Esportiva com Logo', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 79.9, 1, 3, 2, '/img/produtos/006.jpg', 1, '2026-02-25 09:00:00'),
(7, 'Short Treino Leve', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 59.9, 2, 5, 1, '/img/produtos/007.jpg', 1, '2026-02-04 09:00:00'),
(8, 'Bermuda Funcional Academia', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 79.9, 2, 3, 2, '/img/produtos/008.jpg', 1, '2026-02-13 09:00:00'),
(9, 'Short Corrida com Bolso', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 99.9, 2, 4, 1, '/img/produtos/009.jpg', 1, '2026-02-04 09:00:00'),
(10, 'Short Compressão', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 89.9, 2, 8, 2, '/img/produtos/010.jpg', 1, '2026-02-28 09:00:00'),
(11, 'Short de Futebol', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 69.9, 2, 10, 1, '/img/produtos/011.jpg', 1, '2026-02-10 09:00:00'),
(12, 'Short Esportivo Elástico', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 74.9, 2, 7, 2, '/img/produtos/012.jpg', 1, '2026-02-13 09:00:00'),
(13, 'Calça Legging Cintura Alta', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 99.9, 3, 15, 1, '/img/produtos/013.jpg', 1, '2026-02-03 09:00:00'),
(14, 'Calça Jogger Treino', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 199.9, 3, 1, 2, '/img/produtos/014.jpg', 1, '2026-02-01 09:00:00'),
(15, 'Calça Corta-Vento', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 149.9, 3, 6, 1, '/img/produtos/015.jpg', 1, '2026-02-28 09:00:00'),
(16, 'Calça de Moletom Esportiva', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 129.9, 3, 16, 2, '/img/produtos/016.jpg', 1, '2026-02-22 09:00:00'),
(17, 'Jaqueta Corta-Vento Leve', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 189.9, 4, 4, 1, '/img/produtos/017.jpg', 1, '2026-02-01 09:00:00'),
(18, 'Moletom Esportivo com Zíper', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 249.9, 4, 2, 2, '/img/produtos/018.jpg', 1, '2026-02-07 09:00:00'),
(19, 'Casaco Térmico para Corrida', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 299.9, 4, 1, 1, '/img/produtos/019.jpg', 1, '2026-02-07 09:00:00'),
(20, 'Jaqueta Esportiva', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 179.9, 4, 13, 2, '/img/produtos/020.jpg', 1, '2026-02-02 09:00:00'),
(21, 'Tênis de Corrida Impulso', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 349.9, 5, 1, 1, '/img/produtos/021.jpg', 1, '2026-02-16 09:00:00'),
(22, 'Tênis Treino Funcional', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 329.9, 5, 2, 2, '/img/produtos/022.jpg', 1, '2026-02-13 09:00:00'),
(23, 'Tênis Básico para Caminhada', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 179.9, 5, 5, 1, '/img/produtos/023.jpg', 1, '2026-02-23 09:00:00'),
(24, 'Tênis de Corrida Leve', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 349.9, 5, 6, 2, '/img/produtos/024.jpg', 1, '2026-02-13 09:00:00'),
(25, 'Tênis Casual Esportivo', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 259.9, 5, 3, 1, '/img/produtos/025.jpg', 1, '2026-02-14 09:00:00'),
(26, 'Tênis de Treino', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 319.9, 5, 9, 2, '/img/produtos/026.jpg', 1, '2026-02-03 09:00:00'),
(27, 'Tênis Esportivo Urbano', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 229.9, 5, 7, 1, '/img/produtos/027.jpg', 1, '2026-02-19 09:00:00'),
(28, 'Chuteira Society', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 199.9, 5, 12, 2, '/img/produtos/028.jpg', 1, '2026-02-21 09:00:00'),
(29, 'Chuteira de Campo', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 239.9, 5, 11, 1, '/img/produtos/029.jpg', 1, '2026-02-07 09:00:00'),
(30, 'Kit 3 Meias Esportivas Cano Médio', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 34.9, 6, 15, 2, '/img/produtos/030.jpg', 1, '2026-02-25 09:00:00'),
(31, 'Boné Esportivo Aba Curva', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 79.9, 6, 1, 1, '/img/produtos/031.jpg', 1, '2026-02-22 09:00:00'),
(32, 'Garrafa Squeeze 750 ml', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 54.9, 6, 10, 2, '/img/produtos/032.jpg', 1, '2026-02-09 09:00:00'),
(33, 'Luva de Treino', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 59.9, 6, 13, 1, '/img/produtos/033.jpg', 1, '2026-02-11 09:00:00'),
(34, 'Mochila Esportiva 25 L', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 169.9, 6, 2, 2, '/img/produtos/034.jpg', 1, '2026-02-03 09:00:00'),
(35, 'Faixa de Cabeça Dry', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 14.9, 6, 5, 1, '/img/produtos/035.jpg', 1, '2026-02-10 09:00:00'),
(36, 'Bola de Futebol', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 89.9, 6, 11, 2, '/img/produtos/036.jpg', 1, '2026-02-11 09:00:00'),
(37, 'Touca de Natação', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 49.9, 6, 14, 1, '/img/produtos/037.jpg', 1, '2026-02-01 09:00:00'),
(38, 'Óculos de Natação', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 79.9, 6, 14, 2, '/img/produtos/038.jpg', 1, '2026-02-14 09:00:00'),
(39, 'Top Fitness Sustentação Média', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 54.9, 7, 15, 1, '/img/produtos/039.jpg', 1, '2026-02-25 09:00:00'),
(40, 'Top Alta Sustentação', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 149.9, 7, 1, 2, '/img/produtos/040.jpg', 1, '2026-02-04 09:00:00'),
(41, 'Top Básico Treino', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 39.9, 7, 5, 1, '/img/produtos/041.jpg', 1, '2026-02-05 09:00:00'),
(42, 'Top Esportivo Logo', 'Item de exemplo do catálogo de teste da NU Corre (modelo e preço fictícios).', 99.9, 7, 3, 2, '/img/produtos/042.jpg', 1, '2026-02-08 09:00:00');

insert into produto_variacao (cod_variacao, fk_cod_produto, sku, tamanho, cor, quantidade_estoque) values
(1, 1, 'NC-001-P-VRD', 'P', 'Verde', 0),
(2, 1, 'NC-001-M-VRD', 'M', 'Verde', 37),
(3, 1, 'NC-001-G-VRD', 'G', 'Verde', 18),
(4, 1, 'NC-001-GG-VRD', 'GG', 'Verde', 18),
(5, 1, 'NC-001-P-PRE', 'P', 'Preto', 14),
(6, 1, 'NC-001-M-PRE', 'M', 'Preto', 30),
(7, 1, 'NC-001-G-PRE', 'G', 'Preto', 32),
(8, 1, 'NC-001-GG-PRE', 'GG', 'Preto', 6),
(9, 2, 'NC-002-PP-AZM', 'PP', 'Azul Marinho', 25),
(10, 2, 'NC-002-P-AZM', 'P', 'Azul Marinho', 7),
(11, 2, 'NC-002-M-AZM', 'M', 'Azul Marinho', 31),
(12, 2, 'NC-002-G-AZM', 'G', 'Azul Marinho', 12),
(13, 2, 'NC-002-GG-AZM', 'GG', 'Azul Marinho', 0),
(14, 3, 'NC-003-P-BRA', 'P', 'Branco', 6),
(15, 3, 'NC-003-M-BRA', 'M', 'Branco', 27),
(16, 3, 'NC-003-G-BRA', 'G', 'Branco', 30),
(17, 3, 'NC-003-GG-BRA', 'GG', 'Branco', 11),
(18, 3, 'NC-003-P-ROS', 'P', 'Rosa', 21),
(19, 3, 'NC-003-M-ROS', 'M', 'Rosa', 0),
(20, 3, 'NC-003-G-ROS', 'G', 'Rosa', 35),
(21, 3, 'NC-003-GG-ROS', 'GG', 'Rosa', 36),
(22, 4, 'NC-004-PP-ROS', 'PP', 'Rosa', 30),
(23, 4, 'NC-004-P-ROS', 'P', 'Rosa', 15),
(24, 4, 'NC-004-M-ROS', 'M', 'Rosa', 20),
(25, 4, 'NC-004-G-ROS', 'G', 'Rosa', 21),
(26, 4, 'NC-004-GG-ROS', 'GG', 'Rosa', 16),
(27, 5, 'NC-005-P-VRD', 'P', 'Verde', 18),
(28, 5, 'NC-005-M-VRD', 'M', 'Verde', 30),
(29, 5, 'NC-005-G-VRD', 'G', 'Verde', 11),
(30, 5, 'NC-005-GG-VRD', 'GG', 'Verde', 12),
(31, 5, 'NC-005-P-ROS', 'P', 'Rosa', 38),
(32, 5, 'NC-005-M-ROS', 'M', 'Rosa', 21),
(33, 5, 'NC-005-G-ROS', 'G', 'Rosa', 31),
(34, 5, 'NC-005-GG-ROS', 'GG', 'Rosa', 37),
(35, 6, 'NC-006-PP-AZM', 'PP', 'Azul Marinho', 10),
(36, 6, 'NC-006-P-AZM', 'P', 'Azul Marinho', 36),
(37, 6, 'NC-006-M-AZM', 'M', 'Azul Marinho', 10),
(38, 6, 'NC-006-G-AZM', 'G', 'Azul Marinho', 19),
(39, 6, 'NC-006-GG-AZM', 'GG', 'Azul Marinho', 10),
(40, 7, 'NC-007-P-AZM', 'P', 'Azul Marinho', 9),
(41, 7, 'NC-007-M-AZM', 'M', 'Azul Marinho', 0),
(42, 7, 'NC-007-G-AZM', 'G', 'Azul Marinho', 39),
(43, 7, 'NC-007-GG-AZM', 'GG', 'Azul Marinho', 14),
(44, 7, 'NC-007-P-CIN', 'P', 'Cinza', 14),
(45, 7, 'NC-007-M-CIN', 'M', 'Cinza', 27),
(46, 7, 'NC-007-G-CIN', 'G', 'Cinza', 39),
(47, 7, 'NC-007-GG-CIN', 'GG', 'Cinza', 14),
(48, 8, 'NC-008-PP-VML', 'PP', 'Vermelho', 0),
(49, 8, 'NC-008-P-VML', 'P', 'Vermelho', 0),
(50, 8, 'NC-008-M-VML', 'M', 'Vermelho', 25),
(51, 8, 'NC-008-G-VML', 'G', 'Vermelho', 7),
(52, 8, 'NC-008-GG-VML', 'GG', 'Vermelho', 10),
(53, 9, 'NC-009-P-CIN', 'P', 'Cinza', 26),
(54, 9, 'NC-009-M-CIN', 'M', 'Cinza', 10),
(55, 9, 'NC-009-G-CIN', 'G', 'Cinza', 40),
(56, 9, 'NC-009-GG-CIN', 'GG', 'Cinza', 8),
(57, 9, 'NC-009-P-PRE', 'P', 'Preto', 14),
(58, 9, 'NC-009-M-PRE', 'M', 'Preto', 27),
(59, 9, 'NC-009-G-PRE', 'G', 'Preto', 36),
(60, 9, 'NC-009-GG-PRE', 'GG', 'Preto', 32),
(61, 10, 'NC-010-PP-ROS', 'PP', 'Rosa', 0),
(62, 10, 'NC-010-P-ROS', 'P', 'Rosa', 6),
(63, 10, 'NC-010-M-ROS', 'M', 'Rosa', 30),
(64, 10, 'NC-010-G-ROS', 'G', 'Rosa', 6),
(65, 10, 'NC-010-GG-ROS', 'GG', 'Rosa', 11),
(66, 11, 'NC-011-P-PRE', 'P', 'Preto', 22),
(67, 11, 'NC-011-M-PRE', 'M', 'Preto', 27),
(68, 11, 'NC-011-G-PRE', 'G', 'Preto', 35),
(69, 11, 'NC-011-GG-PRE', 'GG', 'Preto', 40),
(70, 11, 'NC-011-P-VRD', 'P', 'Verde', 38),
(71, 11, 'NC-011-M-VRD', 'M', 'Verde', 0),
(72, 11, 'NC-011-G-VRD', 'G', 'Verde', 36),
(73, 11, 'NC-011-GG-VRD', 'GG', 'Verde', 0),
(74, 12, 'NC-012-PP-VRD', 'PP', 'Verde', 37),
(75, 12, 'NC-012-P-VRD', 'P', 'Verde', 6),
(76, 12, 'NC-012-M-VRD', 'M', 'Verde', 15),
(77, 12, 'NC-012-G-VRD', 'G', 'Verde', 18),
(78, 12, 'NC-012-GG-VRD', 'GG', 'Verde', 27),
(79, 13, 'NC-013-P-VRD', 'P', 'Verde', 21),
(80, 13, 'NC-013-M-VRD', 'M', 'Verde', 22),
(81, 13, 'NC-013-G-VRD', 'G', 'Verde', 33),
(82, 13, 'NC-013-GG-VRD', 'GG', 'Verde', 18),
(83, 13, 'NC-013-P-CIN', 'P', 'Cinza', 30),
(84, 13, 'NC-013-M-CIN', 'M', 'Cinza', 26),
(85, 13, 'NC-013-G-CIN', 'G', 'Cinza', 14),
(86, 13, 'NC-013-GG-CIN', 'GG', 'Cinza', 8),
(87, 14, 'NC-014-PP-VRD', 'PP', 'Verde', 0),
(88, 14, 'NC-014-P-VRD', 'P', 'Verde', 16),
(89, 14, 'NC-014-M-VRD', 'M', 'Verde', 36),
(90, 14, 'NC-014-G-VRD', 'G', 'Verde', 19),
(91, 14, 'NC-014-GG-VRD', 'GG', 'Verde', 30),
(92, 15, 'NC-015-P-VRD', 'P', 'Verde', 26),
(93, 15, 'NC-015-M-VRD', 'M', 'Verde', 34),
(94, 15, 'NC-015-G-VRD', 'G', 'Verde', 8),
(95, 15, 'NC-015-GG-VRD', 'GG', 'Verde', 8),
(96, 15, 'NC-015-P-VML', 'P', 'Vermelho', 23),
(97, 15, 'NC-015-M-VML', 'M', 'Vermelho', 25),
(98, 15, 'NC-015-G-VML', 'G', 'Vermelho', 7),
(99, 15, 'NC-015-GG-VML', 'GG', 'Vermelho', 31),
(100, 16, 'NC-016-PP-CIN', 'PP', 'Cinza', 23),
(101, 16, 'NC-016-P-CIN', 'P', 'Cinza', 15),
(102, 16, 'NC-016-M-CIN', 'M', 'Cinza', 13),
(103, 16, 'NC-016-G-CIN', 'G', 'Cinza', 40),
(104, 16, 'NC-016-GG-CIN', 'GG', 'Cinza', 29),
(105, 17, 'NC-017-P-PRE', 'P', 'Preto', 36),
(106, 17, 'NC-017-M-PRE', 'M', 'Preto', 6),
(107, 17, 'NC-017-G-PRE', 'G', 'Preto', 40),
(108, 17, 'NC-017-GG-PRE', 'GG', 'Preto', 17),
(109, 17, 'NC-017-P-VRD', 'P', 'Verde', 28),
(110, 17, 'NC-017-M-VRD', 'M', 'Verde', 39),
(111, 17, 'NC-017-G-VRD', 'G', 'Verde', 16),
(112, 17, 'NC-017-GG-VRD', 'GG', 'Verde', 20),
(113, 18, 'NC-018-PP-PRE', 'PP', 'Preto', 30),
(114, 18, 'NC-018-P-PRE', 'P', 'Preto', 35),
(115, 18, 'NC-018-M-PRE', 'M', 'Preto', 6),
(116, 18, 'NC-018-G-PRE', 'G', 'Preto', 38),
(117, 18, 'NC-018-GG-PRE', 'GG', 'Preto', 27),
(118, 19, 'NC-019-P-CIN', 'P', 'Cinza', 19),
(119, 19, 'NC-019-M-CIN', 'M', 'Cinza', 13),
(120, 19, 'NC-019-G-CIN', 'G', 'Cinza', 30),
(121, 19, 'NC-019-GG-CIN', 'GG', 'Cinza', 25),
(122, 19, 'NC-019-P-AZM', 'P', 'Azul Marinho', 26),
(123, 19, 'NC-019-M-AZM', 'M', 'Azul Marinho', 7),
(124, 19, 'NC-019-G-AZM', 'G', 'Azul Marinho', 11),
(125, 19, 'NC-019-GG-AZM', 'GG', 'Azul Marinho', 0),
(126, 20, 'NC-020-PP-AZM', 'PP', 'Azul Marinho', 23),
(127, 20, 'NC-020-P-AZM', 'P', 'Azul Marinho', 7),
(128, 20, 'NC-020-M-AZM', 'M', 'Azul Marinho', 10),
(129, 20, 'NC-020-G-AZM', 'G', 'Azul Marinho', 8),
(130, 20, 'NC-020-GG-AZM', 'GG', 'Azul Marinho', 27),
(131, 21, 'NC-021-38-AZM', '38', 'Azul Marinho', 14),
(132, 21, 'NC-021-39-AZM', '39', 'Azul Marinho', 39),
(133, 21, 'NC-021-40-AZM', '40', 'Azul Marinho', 39),
(134, 21, 'NC-021-41-AZM', '41', 'Azul Marinho', 34),
(135, 21, 'NC-021-42-AZM', '42', 'Azul Marinho', 37),
(136, 21, 'NC-021-43-AZM', '43', 'Azul Marinho', 11),
(137, 22, 'NC-022-38-PRE', '38', 'Preto', 24),
(138, 22, 'NC-022-39-PRE', '39', 'Preto', 16),
(139, 22, 'NC-022-40-PRE', '40', 'Preto', 22),
(140, 22, 'NC-022-41-PRE', '41', 'Preto', 30),
(141, 22, 'NC-022-42-PRE', '42', 'Preto', 19),
(142, 22, 'NC-022-43-PRE', '43', 'Preto', 15),
(143, 23, 'NC-023-38-AZM', '38', 'Azul Marinho', 37),
(144, 23, 'NC-023-39-AZM', '39', 'Azul Marinho', 40),
(145, 23, 'NC-023-40-AZM', '40', 'Azul Marinho', 6),
(146, 23, 'NC-023-41-AZM', '41', 'Azul Marinho', 7),
(147, 23, 'NC-023-42-AZM', '42', 'Azul Marinho', 8),
(148, 23, 'NC-023-43-AZM', '43', 'Azul Marinho', 31),
(149, 24, 'NC-024-38-AZM', '38', 'Azul Marinho', 13),
(150, 24, 'NC-024-39-AZM', '39', 'Azul Marinho', 16),
(151, 24, 'NC-024-40-AZM', '40', 'Azul Marinho', 0),
(152, 24, 'NC-024-41-AZM', '41', 'Azul Marinho', 32),
(153, 24, 'NC-024-42-AZM', '42', 'Azul Marinho', 31),
(154, 24, 'NC-024-43-AZM', '43', 'Azul Marinho', 36),
(155, 25, 'NC-025-38-BRA', '38', 'Branco', 33),
(156, 25, 'NC-025-39-BRA', '39', 'Branco', 36),
(157, 25, 'NC-025-40-BRA', '40', 'Branco', 12),
(158, 25, 'NC-025-41-BRA', '41', 'Branco', 7),
(159, 25, 'NC-025-42-BRA', '42', 'Branco', 14),
(160, 25, 'NC-025-43-BRA', '43', 'Branco', 7),
(161, 26, 'NC-026-38-PRE', '38', 'Preto', 20),
(162, 26, 'NC-026-39-PRE', '39', 'Preto', 0),
(163, 26, 'NC-026-40-PRE', '40', 'Preto', 28),
(164, 26, 'NC-026-41-PRE', '41', 'Preto', 37),
(165, 26, 'NC-026-42-PRE', '42', 'Preto', 13),
(166, 26, 'NC-026-43-PRE', '43', 'Preto', 22),
(167, 27, 'NC-027-38-AZM', '38', 'Azul Marinho', 39),
(168, 27, 'NC-027-39-AZM', '39', 'Azul Marinho', 7),
(169, 27, 'NC-027-40-AZM', '40', 'Azul Marinho', 32),
(170, 27, 'NC-027-41-AZM', '41', 'Azul Marinho', 16),
(171, 27, 'NC-027-42-AZM', '42', 'Azul Marinho', 40),
(172, 27, 'NC-027-43-AZM', '43', 'Azul Marinho', 39),
(173, 28, 'NC-028-38-PRE', '38', 'Preto', 14),
(174, 28, 'NC-028-39-PRE', '39', 'Preto', 28),
(175, 28, 'NC-028-40-PRE', '40', 'Preto', 26),
(176, 28, 'NC-028-41-PRE', '41', 'Preto', 18),
(177, 28, 'NC-028-42-PRE', '42', 'Preto', 18),
(178, 28, 'NC-028-43-PRE', '43', 'Preto', 14),
(179, 29, 'NC-029-38-PRE', '38', 'Preto', 11),
(180, 29, 'NC-029-39-PRE', '39', 'Preto', 12),
(181, 29, 'NC-029-40-PRE', '40', 'Preto', 32),
(182, 29, 'NC-029-41-PRE', '41', 'Preto', 14),
(183, 29, 'NC-029-42-PRE', '42', 'Preto', 7),
(184, 29, 'NC-029-43-PRE', '43', 'Preto', 28),
(185, 30, 'NC-030-U-AZM', 'U', 'Azul Marinho', 38),
(186, 31, 'NC-031-U-AZM', 'U', 'Azul Marinho', 18),
(187, 31, 'NC-031-U-CIN', 'U', 'Cinza', 36),
(188, 32, 'NC-032-U-PRE', 'U', 'Preto', 0),
(189, 33, 'NC-033-U-CIN', 'U', 'Cinza', 17),
(190, 34, 'NC-034-U-PRE', 'U', 'Preto', 16),
(191, 34, 'NC-034-U-CIN', 'U', 'Cinza', 12),
(192, 35, 'NC-035-U-PRE', 'U', 'Preto', 35),
(193, 36, 'NC-036-U-PRE', 'U', 'Preto', 26),
(194, 37, 'NC-037-U-CIN', 'U', 'Cinza', 28),
(195, 37, 'NC-037-U-BRA', 'U', 'Branco', 29),
(196, 38, 'NC-038-U-PRE', 'U', 'Preto', 8),
(197, 39, 'NC-039-P-ROS', 'P', 'Rosa', 35),
(198, 39, 'NC-039-M-ROS', 'M', 'Rosa', 29),
(199, 39, 'NC-039-G-ROS', 'G', 'Rosa', 18),
(200, 39, 'NC-039-GG-ROS', 'GG', 'Rosa', 12),
(201, 39, 'NC-039-P-BRA', 'P', 'Branco', 6),
(202, 39, 'NC-039-M-BRA', 'M', 'Branco', 11),
(203, 39, 'NC-039-G-BRA', 'G', 'Branco', 31),
(204, 39, 'NC-039-GG-BRA', 'GG', 'Branco', 18),
(205, 40, 'NC-040-PP-VML', 'PP', 'Vermelho', 27),
(206, 40, 'NC-040-P-VML', 'P', 'Vermelho', 22),
(207, 40, 'NC-040-M-VML', 'M', 'Vermelho', 13),
(208, 40, 'NC-040-G-VML', 'G', 'Vermelho', 16),
(209, 40, 'NC-040-GG-VML', 'GG', 'Vermelho', 31),
(210, 41, 'NC-041-P-BRA', 'P', 'Branco', 29),
(211, 41, 'NC-041-M-BRA', 'M', 'Branco', 17),
(212, 41, 'NC-041-G-BRA', 'G', 'Branco', 17),
(213, 41, 'NC-041-GG-BRA', 'GG', 'Branco', 27),
(214, 41, 'NC-041-P-AZM', 'P', 'Azul Marinho', 12),
(215, 41, 'NC-041-M-AZM', 'M', 'Azul Marinho', 0),
(216, 41, 'NC-041-G-AZM', 'G', 'Azul Marinho', 9),
(217, 41, 'NC-041-GG-AZM', 'GG', 'Azul Marinho', 25),
(218, 42, 'NC-042-PP-AZM', 'PP', 'Azul Marinho', 31),
(219, 42, 'NC-042-P-AZM', 'P', 'Azul Marinho', 40),
(220, 42, 'NC-042-M-AZM', 'M', 'Azul Marinho', 38),
(221, 42, 'NC-042-G-AZM', 'G', 'Azul Marinho', 19),
(222, 42, 'NC-042-GG-AZM', 'GG', 'Azul Marinho', 31);

insert into favorito (fk_cod_usuario, fk_cod_produto, data_favorito) values
(5, 1, '2026-05-26 13:37:00'),
(5, 7, '2026-08-09 13:12:00'),
(5, 13, '2026-09-04 17:19:00'),
(5, 21, '2026-06-20 11:13:00'),
(5, 38, '2026-09-14 17:17:00'),
(6, 16, '2026-06-28 10:32:00'),
(6, 36, '2026-09-05 11:33:00'),
(6, 40, '2026-08-05 16:39:00'),
(7, 32, '2026-09-09 19:53:00'),
(9, 17, '2026-08-12 18:18:00'),
(9, 22, '2026-07-24 12:25:00'),
(9, 29, '2026-08-04 18:29:00'),
(9, 31, '2026-09-20 15:27:00'),
(10, 34, '2026-07-20 19:54:00'),
(11, 11, '2026-09-07 14:58:00'),
(11, 19, '2026-06-07 13:42:00'),
(11, 25, '2026-06-22 10:50:00'),
(11, 31, '2026-05-01 14:26:00'),
(11, 32, '2026-08-01 19:12:00'),
(11, 33, '2026-05-08 18:27:00'),
(13, 19, '2026-05-25 11:53:00'),
(13, 26, '2026-06-18 13:50:00'),
(13, 27, '2026-07-16 17:32:00'),
(13, 35, '2026-06-11 15:41:00'),
(13, 37, '2026-06-27 11:17:00'),
(13, 40, '2026-08-26 19:59:00'),
(14, 2, '2026-06-15 16:57:00'),
(14, 3, '2026-07-13 12:33:00'),
(14, 4, '2026-06-21 19:30:00'),
(14, 20, '2026-07-18 12:37:00'),
(15, 11, '2026-07-19 11:39:00'),
(15, 18, '2026-07-03 18:15:00'),
(15, 19, '2026-08-19 19:41:00'),
(15, 25, '2026-08-10 10:14:00'),
(15, 29, '2026-07-07 19:15:00'),
(16, 21, '2026-07-16 15:28:00'),
(16, 26, '2026-06-08 15:52:00'),
(17, 16, '2026-07-12 11:30:00'),
(17, 42, '2026-08-19 19:53:00'),
(18, 7, '2026-07-15 18:29:00');

insert into pedido (cod_pedido, fk_cod_usuario, data_pedido, status, valor_total, observacao) values
(1, 12, '2026-07-04 14:53:00', 'enviado', 234.7, NULL),
(2, 10, '2026-07-09 15:50:00', 'em_separacao', 259.8, NULL),
(3, 8, '2026-07-12 18:11:00', 'entregue', 1069.5, NULL),
(4, 7, '2026-07-14 09:14:00', 'pago', 299.8, NULL),
(5, 13, '2026-07-18 13:01:00', 'pendente', 349.9, NULL),
(6, 15, '2026-07-20 10:17:00', 'entregue', 179.7, NULL),
(7, 16, '2026-07-22 11:06:00', 'pago', 199.9, NULL),
(8, 16, '2026-07-26 15:22:00', 'entregue', 1014.6, NULL),
(9, 10, '2026-07-30 10:45:00', 'enviado', 739.7, NULL),
(10, 14, '2026-07-31 15:53:00', 'em_separacao', 499.8, NULL),
(11, 6, '2026-08-05 09:51:00', 'entregue', 709.7, NULL),
(12, 6, '2026-08-08 15:43:00', 'pago', 369.8, NULL),
(13, 7, '2026-08-10 09:30:00', 'pendente', 799.6, NULL),
(14, 9, '2026-08-12 16:01:00', 'entregue', 459.6, NULL),
(15, 14, '2026-08-15 11:22:00', 'pago', 299.8, NULL),
(16, 8, '2026-08-19 15:11:00', 'entregue', 549.6, NULL),
(17, 17, '2026-08-22 14:42:00', 'enviado', 549.6, NULL),
(18, 13, '2026-08-25 09:13:00', 'em_separacao', 349.9, NULL),
(19, 7, '2026-08-29 12:57:00', 'entregue', 459.7, NULL),
(20, 5, '2026-09-01 15:38:00', 'pago', 479.7, NULL);

-- Cada item inserido baixa o estoque automaticamente (trigger).
insert into item_pedido (fk_cod_pedido, fk_cod_variacao, quantidade, preco_unitario) values
(1, 64, 2, 89.9),
(1, 202, 1, 54.9),
(2, 104, 2, 129.9),
(3, 157, 2, 259.9),
(3, 221, 2, 99.9),
(3, 150, 1, 349.9),
(4, 209, 2, 149.9),
(5, 152, 1, 349.9),
(6, 20, 2, 39.9),
(6, 218, 1, 99.9),
(7, 91, 1, 199.9),
(8, 119, 1, 299.9),
(8, 198, 1, 54.9),
(8, 138, 2, 329.9),
(9, 186, 1, 79.9),
(9, 138, 2, 329.9),
(10, 116, 2, 249.9),
(11, 150, 1, 349.9),
(11, 146, 2, 179.9),
(12, 118, 1, 299.9),
(12, 70, 1, 69.9),
(13, 59, 2, 99.9),
(13, 120, 2, 299.9),
(14, 33, 2, 89.9),
(14, 180, 1, 239.9),
(14, 216, 1, 39.9),
(15, 220, 1, 99.9),
(15, 91, 1, 199.9),
(16, 68, 2, 69.9),
(16, 167, 1, 229.9),
(16, 126, 1, 179.9),
(17, 174, 2, 199.9),
(17, 76, 2, 74.9),
(18, 135, 1, 349.9),
(19, 147, 2, 179.9),
(19, 218, 1, 99.9),
(20, 106, 2, 189.9),
(20, 220, 1, 99.9);

insert into carrinho (cod_carrinho, fk_cod_usuario, data_criacao) values
(1, 18, '2026-10-14 18:00:00'),
(2, 7, '2026-10-24 18:00:00'),
(3, 11, '2026-10-23 18:00:00'),
(4, 17, '2026-10-22 18:00:00'),
(5, 10, '2026-10-18 18:00:00'),
(6, 15, '2026-10-12 18:00:00');

insert into item_carrinho (fk_cod_carrinho, fk_cod_variacao, quantidade, data_adicao) values
(1, 204, 2, '2026-10-14 18:00:00'),
(1, 144, 1, '2026-10-14 18:00:00'),
(1, 43, 1, '2026-10-14 18:00:00'),
(2, 59, 1, '2026-10-24 18:00:00'),
(3, 25, 2, '2026-10-23 18:00:00'),
(4, 171, 1, '2026-10-22 18:00:00'),
(4, 134, 2, '2026-10-22 18:00:00'),
(5, 206, 2, '2026-10-18 18:00:00'),
(6, 218, 1, '2026-10-12 18:00:00');