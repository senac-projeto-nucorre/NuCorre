# NuCorre — integração com XAMPP

## Instalação nova (Windows)

1. Extraia o ZIP e coloque a pasta `NuCorre-main` dentro de `C:\xampp\htdocs`. Pode renomeá-la para `NuCorre`.
2. Abra XAMPP Control Panel e inicie Apache e MySQL.
3. Abra `http://localhost/phpmyadmin/`. Na página inicial do phpMyAdmin, clique em **Importar**, selecione `database/database.sql`, formato SQL, e execute. Não é necessário criar o banco antes: o script cria `nu_corre`. O arquivo é para instalação nova apenas.
4. Abra `http://localhost/NuCorre/` (ou `http://localhost/NuCorre-main/` se não renomeou a pasta). Não use Live Server para executar PHP.
5. Abra a conta no ícone de usuário, cadastre um novo usuário e entre com o e-mail e a senha escolhidos. Os hashes fictícios antigos não são compatíveis com `password_verify` e não fornecem senhas de teste.

## Atualização de 04/12/2026 — front-end novo

A base desta entrega é o ZIP novo (commit `cb041dbdba7b1ab8fc81ded3554589b7ae41b541`), com o back-end da integração anterior incorporado. Os 33 arquivos de CSS, JavaScript e assets foram mantidos idênticos ao ZIP novo, inclusive os banners. Home, busca, cards e rodapé também foram mantidos. O campo CEP agora pertence ao mesmo formulário do botão Finalizar a compra, sem mudar a aparência. Pressionar Enter no campo também envia o CEP para cálculo. As operações de carrinho e adição de produto usam redirecionamento após POST para evitar duplicação por atualizar a página.

**Se você já instalou a versão integrada anterior e possui as tabelas `checkout_carrinho` e `pedido_checkout`, não precisa importar nenhum SQL.** Faça backup, substitua os arquivos do site pela versão nova (preserve seu `backend/config/database.php` se existir) e use o mesmo banco `nu_corre`. Nenhuma mudança no esquema da integração anterior foi necessária para as novas telas.

## Se já existe o banco original nu_corre

Faça uma exportação/backup no phpMyAdmin antes de qualquer alteração. **Não importe database.sql novamente.** Importe somente `database/migrations/002_integracao_xampp.sql` (cria duas tabelas de checkout e corrige caminhos fictícios das imagens existentes). O script não exclui tabelas, usuários, pedidos ou itens. Se você já alterou o esquema original, confira as chaves e nomes antes da migração. Se não existir administrador ativo, as imagens antigas não serão atualizadas automaticamente.

## Configuração do PHP

O arquivo `backend/config/connection.php` usa os padrões locais de `database.example.php`: localhost, porta 3306, banco nu_corre, usuário root, senha vazia, charset utf8mb4. Se seu XAMPP for diferente, copie `backend/config/database.example.php` para `backend/config/database.php` e ajuste. O arquivo local está no .gitignore. Nunca publique credenciais reais. Verifique se `pdo_mysql` e `mbstring` estão ativos em `php.ini`.

Use PHP 8.1+ e MySQL 8.0.16+ ou MariaDB 10.4+ com InnoDB (versões típicas do XAMPP). A importação e a execução precisam ser verificadas na instalação local: este pacote foi validado com PHP CLI, não com um servidor MySQL/MariaDB em execução.

## O que persiste

- `usuario`: cadastro, e-mail único, senha com `password_hash()`, autenticação via `password_verify()`.
- `produto`, `produto_variacao`, `categoria`, `marca`: catálogo, preços, disponibilidade e imagens. O layout, banners e posições da home continuam no front; não existe interface administrativa ou de favoritos no ZIP original.
- `carrinho` e `item_carrinho`: um carrinho por conta, tamanho/cor por variação, quantidades e remoções. Visitantes podem navegar, mas precisam entrar para adicionar/comprar. O carrinho antigo da sessão não é migrado.
- `checkout_carrinho`: CEP, método selecionado e dados de contato/endereço do checkout por conta.
- `pedido`, `item_pedido`, `pedido_checkout`: pedido pendente, itens, preços da compra, método, parcelas, frete e dados de checkout. A trigger original baixa o estoque; a transação limpa o carrinho apenas após registrar todos os dados.
- A sessão PHP guarda identidade e proteção CSRF, não os itens do carrinho. Sair da conta não apaga o carrinho do MySQL.

O pagamento é somente uma simulação acadêmica. Não transfira dinheiro para o Pix nem digite cartão/CPF reais. O site não envia e-mails nem confirma pagamentos de verdade. Número do cartão, validade, nome impresso e CVV não são persistidos. Para produção, é necessário gateway de pagamento, confirmação por webhook validado, HTTPS, controles de privacidade, limitação de tentativas e credenciais de banco próprias (não root).

## Teste manual no XAMPP

1. Cadastre conta A (ex.: teste-a@example.com), entre, abra um produto com estoque e adicione uma variação. Confira `usuario`, `carrinho`, `item_carrinho` no phpMyAdmin.
2. Aumente e diminua a quantidade, remova um item, adicione outro, informe CEP e pressione Enter ou clique em Finalizar a compra. Confira `item_carrinho` e `checkout_carrinho`.
3. Saia pelo ícone de usuário > Sair da conta. Feche e reabra o navegador e entre novamente: o carrinho deve voltar.
4. Crie conta B: o carrinho deve começar vazio. Entre na conta A: o carrinho anterior deve aparecer. Tente senha errada, e-mail duplicado e quantidade acima do estoque; devem ser rejeitados.
5. Na conta A, finalize um pedido de teste por Pix ou cartão usando somente dados fictícios. Confira o pedido pendente, itens, checkout, estoque decrementado e carrinho vazio. Recarregar o POST não deve criar outro pedido se o carrinho continuar vazio.
6. Para conferir o estoque, abra `produto_variacao` antes e depois da finalização. O pedido pendente representa reserva de estoque; não há confirmação financeira. Cancelar um pedido por `UPDATE pedido SET status='cancelado' WHERE cod_pedido=...` devolve o estoque via trigger original (apenas teste no banco local).

Consultas de conferência: `database/testes_integracao.sql` (somente SELECT).

## Validação realizada nesta entrega

- 20 arquivos PHP aprovados em `php -l`.
- Testes HTTP locais: login, cadastro e carrinho visitante renderizados; POST com CSRF inválido recusado (403); tentativa de finalizar sem login redirecionada ao login; banco indisponível retorna 503.
- Testes de cálculo de frete/total e hash de senha aprovados.
- Comparação dos arquivos visuais com o ZIP novo aprovada.
- Não foi possível executar o banco real nesta máquina (sem servidor MySQL/MariaDB e sem extensão PDO MySQL). Faça o roteiro acima no XAMPP.