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