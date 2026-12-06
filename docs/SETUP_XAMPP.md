# Nu Corre — instalação e execução no XAMPP

> Guia de instalação local, configuração e teste manual. Para a área administrativa, veja também [ADMIN_XAMPP.md](ADMIN_XAMPP.md).

---

## 1. Requisitos

| Item | Versão mínima |
|---|---|
| XAMPP | Apache + MySQL/MariaDB |
| PHP | 8.1 ou superior |
| Extensões PHP | `pdo_mysql`, `mbstring`, `fileinfo` |
| MySQL | 8.0.16+ |
| MariaDB | 10.4+ |
| Navegador | Chrome, Edge, Firefox ou Safari atualizado |

---

## 2. Instalação nova

1. Copie a pasta do projeto para `C:\xampp\htdocs\NuCorre` (ou renomeie a pasta extraída).
2. Abra o **XAMPP Control Panel** e inicie **Apache** e **MySQL**.
3. Abra `http://localhost/phpmyadmin/`.
4. Na aba **Importar**, importe `database/database.sql` (ele cria o banco `nu_corre`).
5. Importe em seguida `database/migrations/003_admin_crm.sql` para criar `crm_cliente` e `crm_historico`.
6. Abra `http://localhost/NuCorre/`.
7. Cadastre uma conta pela interface e entre com o e-mail e a senha escolhidos.

> Não use Live Server. O projeto precisa do PHP rodando no Apache.

---

## 3. Configuração do PHP e do banco

`backend/config/connection.php` usa os padrões locais: `localhost`, porta `3306`, banco `nu_corre`, usuário `root`, senha vazia e charset `utf8mb4`.

Se o seu ambiente for diferente:

1. Copie `backend/config/database.example.php` para `backend/config/database.php`.
2. Ajuste host, porta, banco, usuário e senha.
3. Mantenha `database.php` fora do Git (já está no `.gitignore`).
4. Confirme que `pdo_mysql` e `mbstring` estão habilitados no `php.ini`.
5. Reinicie o Apache após alterar o `php.ini`.

Nunca publique credenciais reais.

---

## 4. Se o banco `nu_corre` já existe

1. Faça backup/exportação no phpMyAdmin **antes** de qualquer alteração.
2. **Não** importe `database.sql` novamente.
3. Importe apenas:
   - `database/migrations/002_integracao_xampp.sql` (tabelas de checkout e ajuste de imagens), se ainda não aplicou;
   - `database/migrations/003_admin_crm.sql` (tabelas do CRM), se ainda não aplicou.
4. Preserve `backend/config/database.php` e os arquivos de imagem enviados.

---

## 5. Contas de teste

Os usuários fictícios dos seeds usam hashes antigos e **não servem para login** (`password_verify` não os reconhece). Opções:

- **Cadastrar uma conta pela interface** (recomendado para o professor).
- Usar um script local de teste fornecido pela equipe, executado apenas no banco de desenvolvimento, para redefinir a senha de um administrador fictício.
- Promover uma conta de teste já cadastrada, no banco local:

```sql
UPDATE usuario SET tipo = 'administrador'
WHERE email = 'seu-email-de-teste@example.com' AND tipo = 'cliente' AND ativo = 1;
```

> Nunca use esse comando em produção nem promova contas reais de clientes.

---

## 6. O que persiste

| Tabela | Conteúdo |
|---|---|
| `usuario` | Cadastro, e-mail único, hash de senha, tipo e status |
| `produto`, `produto_variacao`, `categoria`, `marca` | Catálogo, preços, variações e estoque |
| `carrinho`, `item_carrinho` | Um carrinho por conta, variações e quantidades |
| `checkout_carrinho` | CEP, método e dados de contato do checkout |
| `pedido`, `item_pedido`, `pedido_checkout` | Pedido pendente, itens, preço congelado, método, parcelas, frete |
| `crm_cliente`, `crm_historico` | Cidade, VIP e histórico de atendimento |
| `historico_preco` | Auditoria de alteração de preço |
| `secao_home`, `secao_home_produto`, `banner` | Conteúdo da home |
| `favorito` | Reservado para o roadmap (sem interface) |

A sessão PHP guarda apenas identidade e CSRF. Sair da conta **não** apaga o carrinho do MySQL.

> O pagamento é uma simulação acadêmica. Não transfira dinheiro para o Pix nem digite cartão/CPF reais. O site não envia e-mails nem confirma pagamentos.

---

## 7. Roteiro de teste manual

1. Cadastre a conta A, entre, abra um produto com estoque e adicione uma variação.
2. Confira no phpMyAdmin: `usuario`, `carrinho`, `item_carrinho`.
3. Aumente/diminua a quantidade, remova um item e adicione outro.
4. Informe um CEP válido e finalize a compra.
5. Confira `pedido`, `item_pedido`, `pedido_checkout`, o estoque decrementado e o carrinho vazio.
6. Saia, feche e reabra o navegador, entre novamente: o carrinho deve voltar.
7. Crie a conta B: o carrinho deve começar vazio.
8. Teste senha errada, e-mail duplicado e quantidade acima do estoque.
9. Entre como administrador e valide o CRM e o cadastro de produtos.

Consultas de conferência: `database/testes_integracao.sql` (somente `SELECT`).

---

## 8. Validação realizada

- 20 arquivos PHP aprovados em `php -l`.
- Testes HTTP locais: login, cadastro e carrinho renderizados.
- POST com CSRF inválido recusado (403).
- Tentativa de finalizar sem login redirecionada ao login.
- Banco indisponível retorna 503.
- Cálculo de frete/total e hash de senha aprovados.
- Instalação e importação validadas no XAMPP local.

---

## 9. Problemas comuns

| Sintoma | Causa provável | Solução |
|---|---|---|
| Página em branco ou erro 500 | PHP/PDO sem extensão ou configuração errada | Ative `pdo_mysql`, confira `database.php` e o log do Apache |
| Erro 503 | Banco indisponível | Inicie o MySQL e confira o nome do banco |
| Login sempre inválido | Hash de seed antigo | Cadastre uma conta pela interface |
| Admin retorna 403 | Conta não é administrador | Use uma conta com `tipo = 'administrador'` |
| Produto não aparece | `ativo = 0` | Reative no painel administrativo |
| Imagem de upload falha | Limite do PHP | Reduza a foto ou ajuste `upload_max_filesize`/`post_max_size` |
| Layout sem estilo | CDN bloqueada | Verifique a internet ou sirva o Bootstrap localmente |
