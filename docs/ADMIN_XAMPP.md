# NuCorre - Administração no XAMPP

Base: NuCorre-XAMPP-atualizado, já integrado ao banco `nu_corre`. A migração 003 é incremental; não reimporte o SQL completo. Faça uma exportação de backup no phpMyAdmin antes.

## Arquivos

Crie `backend/services/admin_service.php`, `frontend/pages/admin/_layout.php`, `frontend/pages/admin/controle_clientes.php`, `frontend/pages/admin/cadastro_produtos.php`, `frontend/css/admin.css` e `database/migrations/003_admin_crm.sql`. Substitua `frontend/pages/login.php` pela versão entregue se ele não sofreu outras alterações. Caso tenha alterações locais, só acrescente o link abaixo depois de "Meu carrinho", dentro do bloco de usuário conectado:

```php
<?php if (($_SESSION['nc_user']['role'] ?? '') === 'administrador'): ?>
    <a href="admin/controle_clientes.php" class="btn btn-nc-primary">Painel administrativo</a>
<?php endif; ?>
```

`docs/ADMIN_XAMPP.md` é documentação opcional. Nenhum CSS anterior foi alterado.

## Banco e acesso

1. Ligue Apache e MySQL. No phpMyAdmin, exporte o banco `nu_corre` como backup.
2. Importe somente `003_admin_crm.sql` na aba Importar. A migração cria `crm_cliente` e `crm_historico`. Não altera cadastros, estoque, carrinhos ou pedidos existentes.
3. Para testar, use uma conta de administrador válida. As contas fictícias do SQL original têm hashes incompatíveis com password_verify; para o ambiente local, o arquivo separado `NuCorre_admin_teste_local.sql` redefine a senha do administrador fictício Rafael. Execute-o apenas no banco local de testes, não faça commit desse arquivo. Troque a senha depois do teste. Alternativamente, promova uma conta de teste exclusiva sua, já cadastrada pelo site, com `UPDATE usuario SET tipo='administrador' WHERE email='SEU_EMAIL_DE_TESTE' AND tipo='cliente' AND ativo=1;` (troque o e-mail; não use uma conta de cliente real).
4. Saia da conta atual e entre novamente com o administrador. Na tela Minha conta, clique em Painel administrativo. URLs diretas: `http://localhost/NuCorre/frontend/pages/admin/controle_clientes.php` e `http://localhost/NuCorre/frontend/pages/admin/cadastro_produtos.php`. Ajuste o nome da pasta, caso necessário.

## Regras e decisões

- O CRM lista todos os usuários de tipo cliente, inclusive os já existentes. VIP é uma classificação do CRM (não concede permissões), ativo/inativo controla também a possibilidade de login. O cadastro administrativo cria uma conta real de cliente; senha inicial é definida pelo admin e guardada apenas em hash. Não há envio de e-mail, fluxo de convite ou troca de senha nesta entrega.
- Receita e total gasto consideram pedidos nos estados pago, em_separacao, enviado e entregue. Pedidos pendentes e cancelados não entram nesses valores. Gasto médio divide a receita por todos os clientes. Os dados de pagamento são simulados; o CRM não confirma pagamentos.
- Cidade é cadastrada em crm_cliente; se ausente, exibe a cidade registrada em pedido anterior, quando disponível. Histórico de atendimento guarda texto, administrador e data. Pedidos e CEP são consultados nas tabelas anteriores. Não registra dados de cartão.
- Cadastro de produto exige categoria e marca existentes, cor e ao menos um tamanho. Estoque informado é por tamanho (5 com P e M gera 10 unidades). Cada combinação vira uma variação com SKU gerado. Estoque baixo = total do produto ativo até 5 unidades, incluindo zero. O painel permite editar preço e ativar/desativar produtos, sem deletá-los; alterações de preço são auditadas pela trigger já existente. Não há edição de estoque posterior pela interface nesta entrega.
- As fotos são opcionais e ficam fisicamente em `frontend/assets/images/`, com nomes aleatórios; o caminho é salvo em `produto.imagem_url`. Sem foto, a loja usa seu placeholder anterior. Aceita JPG, PNG ou WebP até 5 MB, sujeito aos limites do PHP (upload_max_filesize e post_max_size). Se o XAMPP tiver limite de 2 MB, use foto menor ou ajuste php.ini e reinicie o Apache. As imagens são arquivos locais, não BLOBs; inclua as fotos em backups e não versiona fotos de clientes. A busca pública lê o banco; a vitrine inicial existente continua organizada por IDs fixos, como antes.
- Só administradores ativos podem acessar; o servidor verifica a sessão e o papel no banco em cada requisição. Os formulários POST usam a proteção CSRF existente e consultas parametrizadas. Não exponha o XAMPP à internet.

## Testes

1. Entre como cliente normal; acesse a URL do painel: deve retornar 403. Sem login, deve redirecionar para login.
2. Entre como administrador; confirme que Bruno e o cliente criado nos testes anteriores aparecem. Busque nome/e-mail e filtre status.
3. Crie `Cliente CRM Teste` com e-mail `crm.teste@example.com`, uma senha inicial exclusiva de teste, cidade `São Paulo`, status VIP. Registre a observação `Contato de teste`. Atualize a página e confirme a persistência. Faça logout e teste o login desse cliente. Volte como admin, altere para inativo e confirme que o cliente não consegue mais entrar; depois reative.
4. Cadastre `Camiseta CRM Teste`, categoria Camisetas e Regatas, marca Nike, preço 79,90, cor Preto, tamanhos P e M, estoque 5 por tamanho. Deve aparecer com 10 unidades na tabela. Busque por esse nome na loja; abra o produto, escolha uma variação e adicione ao carrinho de uma conta cliente. Teste também com uma foto pequena.
5. No painel clique no nome do produto, altere o preço e salve. Confira a busca e `historico_preco`. Desative e confira que desaparece da busca. Reative ao terminar se quiser mantê-lo.
6. No phpMyAdmin, confira os dados:

```sql
SELECT u.nome,u.email,u.ativo,c.cidade,c.vip FROM usuario u LEFT JOIN crm_cliente c ON c.fk_cod_usuario=u.cod_usuario WHERE u.email='crm.teste@example.com';
SELECT * FROM crm_historico ORDER BY cod_historico DESC;
SELECT p.nome,p.preco,p.ativo,p.imagem_url,v.sku,v.tamanho,v.cor,v.quantidade_estoque FROM produto p JOIN produto_variacao v ON v.fk_cod_produto=p.cod_produto WHERE p.nome='Camiseta CRM Teste';
SELECT * FROM historico_preco ORDER BY cod_historico DESC;
```

Validação realizada: sintaxe PHP, verificações de preço e status, redirecionamentos de visitante, POST sem CSRF rejeitado, hash da conta local verificado. A conexão PDO MySQL e a execução das consultas/migração precisam ser validadas no XAMPP, pois o ambiente de preparação não tem servidor MySQL nem driver PDO MySQL.
