USE nu_corre;
-- Troque pelo e-mail cadastrado no site.
SET @email_teste = 'teste-a@example.com';
SELECT cod_usuario,nome,email,tipo,ativo,data_cadastro FROM usuario WHERE email=@email_teste;
SELECT c.cod_carrinho,p.nome,v.tamanho,v.cor,i.quantidade,p.preco,v.quantidade_estoque
FROM usuario u JOIN carrinho c ON c.fk_cod_usuario=u.cod_usuario
JOIN item_carrinho i ON i.fk_cod_carrinho=c.cod_carrinho
JOIN produto_variacao v ON v.cod_variacao=i.fk_cod_variacao JOIN produto p ON p.cod_produto=v.fk_cod_produto
WHERE u.email=@email_teste;
SELECT c.cod_carrinho,ch.cep,ch.metodo FROM usuario u JOIN carrinho c ON c.fk_cod_usuario=u.cod_usuario LEFT JOIN checkout_carrinho ch ON ch.fk_cod_carrinho=c.cod_carrinho WHERE u.email=@email_teste;
SELECT p.cod_pedido,p.status,p.valor_total,p.data_pedido,ch.metodo,ch.parcelas,ch.frete
FROM pedido p JOIN usuario u ON u.cod_usuario=p.fk_cod_usuario LEFT JOIN pedido_checkout ch ON ch.fk_cod_pedido=p.cod_pedido WHERE u.email=@email_teste ORDER BY p.cod_pedido DESC;
SELECT p.cod_pedido,pr.nome,v.tamanho,i.quantidade,i.preco_unitario,v.quantidade_estoque
FROM pedido p JOIN usuario u ON u.cod_usuario=p.fk_cod_usuario JOIN item_pedido i ON i.fk_cod_pedido=p.cod_pedido JOIN produto_variacao v ON v.cod_variacao=i.fk_cod_variacao JOIN produto pr ON pr.cod_produto=v.fk_cod_produto WHERE u.email=@email_teste ORDER BY p.cod_pedido DESC;