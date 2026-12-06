# Requisitos do Projeto — Nu Corre

> Documento de requisitos funcionais, requisitos não funcionais e regras de negócio do e-commerce **Nu Corre**.
> Status: **implementado**, **parcial**, **planejado** ou **fora do escopo**.
> Última revisão: 06/12/2026.

## 1. Visão geral

O Nu Corre é uma aplicação web de e-commerce para uma loja de roupas esportivas. O sistema permite que clientes naveguem pelo catálogo, consultem variações e estoque, montem um carrinho e finalizem um pedido com pagamento simulado. Administradores gerenciam produtos, preços, disponibilidade e o relacionamento com clientes.

**Atores:**

| Ator | Descrição |
|---|---|
| Visitante | Pessoa sem login; pode navegar pelo catálogo, buscar e abrir produtos |
| Cliente | Usuário autenticado; pode usar carrinho e checkout |
| Administrador | Usuário com papel `administrador`; acessa o CRM e o cadastro de produtos |
| Funcionário | Usuário com papel `funcionario`; sem acesso administrativo nesta entrega |

---

## 2. Requisitos funcionais

| ID | Requisito | Ator | Prioridade | Status | Critério de aceite | Evidência |
|---|---|---|---|---|---|---|
| RF-01 | Cadastrar uma conta de cliente | Visitante | Must | Implementado | Nome, e-mail válido e senha de 6 a 72 caracteres; e-mail duplicado é recusado | `frontend/pages/cadastro.php` |
| RF-02 | Entrar com e-mail ou nome de usuário e senha | Visitante | Must | Implementado | Credenciais válidas criam sessão; usuário inativo é recusado | `frontend/pages/login.php` |
| RF-03 | Encerrar a sessão | Cliente/Admin | Must | Implementado | Sessão é destruída, ID regenerado e CSRF renovado | `login.php` (ação `logout`) |
| RF-04 | Exibir a home com destaques, banners e seções | Visitante | Must | Implementado | Home renderiza carrossel, vitrines e rodapé | `frontend/index.php` |
| RF-05 | Listar produtos ativos no catálogo | Visitante | Must | Implementado | Apenas `produto.ativo = 1` aparece | `catalog_service.php` |
| RF-06 | Buscar produtos por nome, marca, categoria ou descrição | Visitante | Must | Implementado | Busca textual retorna produtos correspondentes | `frontend/pages/buscar.php` |
| RF-07 | Filtrar produtos por categoria | Visitante | Must | Implementado | Categorias: camisas, calças, bermudas, agasalhos, calçados e acessórios | `buscar.php`, `nc_map_category_slug()` |
| RF-08 | Abrir o detalhe de um produto | Visitante | Must | Implementado | Exibe imagem, descrição, preço, marca, categoria e variações | `frontend/pages/produto.php` |
| RF-09 | Consultar tamanhos, cores e estoque por variação | Visitante | Must | Implementado | Cada variação exibe estoque; esgotada não pode ser comprada | `produto_variacao` |
| RF-10 | Adicionar produto ao carrinho | Cliente | Must | Implementado | Exige login; valida variação, produto ativo e estoque | `nc_add_to_cart()` |
| RF-11 | Atualizar quantidade ou remover item do carrinho | Cliente | Must | Implementado | Quantidade respeita o estoque; zero remove o item | `nc_update_cart_quantity()` |
| RF-12 | Manter o carrinho entre sessões | Cliente | Must | Implementado | Carrinho fica no MySQL e reaparece após novo login | `carrinho`, `item_carrinho` |
| RF-13 | Informar CEP e calcular frete | Cliente | Must | Implementado | CEP válido aplica frete de R$ 19,90 em compras abaixo de R$ 250,00 | `nc_set_cep()`, `nc_totals_for()` |
| RF-14 | Escolher pagamento via Pix | Cliente | Must | Implementado (simulação) | Exibe QR Code e código Pix estático; registra pedido pendente | `pagamento_pix.php` |
| RF-15 | Escolher pagamento via cartão | Cliente | Must | Implementado (simulação) | Valida campos fictícios e parcelas de 1 a 12; não persiste cartão/CVV | `pagamento_cartao.php`, `finalizar_pagamento.php` |
| RF-16 | Registrar o pedido | Cliente | Must | Implementado | Cria `pedido`, `item_pedido` e `pedido_checkout`; limpa carrinho | `nc_place_order()` |
| RF-17 | Baixar o estoque ao registrar o pedido | Sistema | Must | Implementado | Trigger `trg_item_pedido_baixa_estoque` desconta a quantidade | `001_criar_schema.sql` |
| RF-18 | Listar, buscar e filtrar clientes no CRM | Administrador | Must | Implementado | Lista clientes, busca por nome/e-mail e filtra status | `controle_clientes.php` |
| RF-19 | Cadastrar, editar e classificar clientes | Administrador | Must | Implementado | Cria conta real, edita dados, define ativo/inativo/VIP | `nc_admin_save_client()` |
| RF-20 | Registrar histórico de atendimento | Administrador | Must | Implementado | Anotação fica vinculada ao cliente e ao admin | `crm_historico` |
| RF-21 | Visualizar pedidos do cliente | Administrador | Must | Implementado | Lista pedidos, status, valor, data e CEP | `nc_admin_orders()` |
| RF-22 | Cadastrar produto com variações | Administrador | Must | Implementado | Informa categoria, marca, preço, cor, tamanhos e estoque | `nc_admin_create_product()` |
| RF-23 | Enviar foto do produto | Administrador | Should | Implementado | JPG/PNG/WebP até 5 MB; caminho salvo em `produto.imagem_url` | `nc_admin_upload()` |
| RF-24 | Editar preço e ativar/desativar produto | Administrador | Must | Implementado | Alteração exige admin; exclusão é lógica | `nc_admin_update_product()` |
| RF-25 | Registrar histórico de alteração de preço | Sistema | Should | Implementado | Trigger grava preço anterior, novo, usuário e data | `historico_preco` |
| RF-26 | Exibir estados vazios, erros e feedbacks | Todos | Should | Implementado | Mensagens com `role="alert"`/`role="status"` | páginas e componentes |
| RF-27 | Exibir favoritos do cliente | Cliente | Could | Planejado | Tabela existe, mas não há interface | `favorito` |
| RF-28 | Exibir histórico de pedidos do cliente | Cliente | Could | Planejado | Não há tela do cliente para pedidos | — |
| RF-29 | Dashboard administrativo | Administrador | Could | Planejado | Não há indicadores consolidados | — |
| RF-30 | CRUD de categorias e marcas | Administrador | Could | Planejado | Dados vêm do seed/banco | — |
| RF-31 | Gerenciar status dos pedidos | Administrador | Could | Planejado | Admin apenas visualiza pedidos | — |
| RF-32 | Ajustar estoque depois do cadastro | Administrador | Should | Parcial | Estoque é informado na criação, sem tela de ajuste posterior | `cadastro_produtos.php` |
| RF-33 | Login social | Visitante | Won't | Não implementado | Botões apenas demonstrativos | `main.js` |
| RF-34 | Pagamento real | Cliente | Won't | Fora do escopo | Não há gateway real | — |

---

## 3. Requisitos não funcionais

| ID | Categoria | Requisito | Status | Critério de verificação |
|---|---|---|---|---|
| RNF-01 | Usabilidade | Interface responsiva em desktop, tablet e smartphone | Implementado | Testar em 1440 px, 768 px e 390 px |
| RNF-02 | Segurança | Todas as consultas usam prepared statements | Implementado | Revisar serviços e páginas |
| RNF-03 | Segurança | Senhas armazenadas com `password_hash()` | Implementado | Conferir `usuario.senha_hash` |
| RNF-04 | Segurança | Todo POST valida token CSRF | Implementado | Enviar POST sem token e esperar 403 |
| RNF-05 | Segurança | Sessão com cookie `HttpOnly` e `SameSite=Lax` | Implementado | Inspecionar cookie |
| RNF-06 | Segurança | Saída dinâmica escapada contra XSS | Implementado | Revisar `htmlspecialchars` |
| RNF-07 | Segurança | Rotas administrativas exigem papel `administrador` | Implementado | Cliente acessando `/admin/` recebe 403 |
| RNF-08 | Privacidade | Não persistir número de cartão, validade, nome impresso ou CVV | Implementado | Conferir banco após checkout |
| RNF-09 | Compatibilidade | PHP 8.1+, MySQL 8.0.16+/MariaDB 10.4+, Apache/XAMPP | Implementado | Rodar no XAMPP |
| RNF-10 | Desempenho | Catálogo carrega em tempo aceitável com o seed atual | Implementado | Teste manual |
| RNF-11 | Acessibilidade | HTML semântico, um `h1` por página, `alt`, `aria-label`, foco visível | Parcial | Auditoria manual/Lighthouse |
| RNF-12 | Manutenibilidade | Separação entre página, serviço, banco e estilo | Parcial | `login.php` e `cadastro.php` ainda têm SQL inline |
| RNF-13 | Portabilidade | Instalação local documentada para XAMPP | Implementado | Seguir `docs/SETUP_XAMPP.md` |
| RNF-14 | Recuperação | Banco pode ser restaurado a partir de dump/instalação da equipe | Implementado | Seguir `docs/banco/DUMP_E_RESTAURACAO.md` |
| RNF-15 | Simplicidade | Sem build, bundler ou dependências npm | Implementado | Apenas PHP, CSS, JS e CDN |
| RNF-16 | Testes | Testes manuais documentados | Parcial | Não há suíte automatizada |

---

## 4. Regras de negócio

| ID | Regra | Onde é aplicada | Status |
|---|---|---|---|
| RN-01 | Apenas administradores podem cadastrar, editar, desativar produtos ou alterar preços | `admin_service.php` e triggers `trg_produto_somente_admin*` | Implementado |
| RN-02 | Produto sem estoque não pode ser adicionado ao carrinho | Triggers de `item_carrinho` e `nc_cart_change()` | Implementado |
| RN-03 | O estoque é controlado por variação (`produto_variacao`) | `produto_variacao.quantidade_estoque` | Implementado |
| RN-04 | É necessário estar logado para usar carrinho e checkout | `nc_require_login()` | Implementado |
| RN-05 | Cada usuário tem no máximo um carrinho | `carrinho.fk_cod_usuario` único | Implementado |
| RN-06 | O preço do item no pedido é o preço do momento da compra | `item_pedido.preco_unitario` | Implementado |
| RN-07 | Ao registrar item de pedido, o estoque é decrementado | Trigger `trg_item_pedido_baixa_estoque` | Implementado |
| RN-08 | Ao cancelar um pedido, o estoque é devolvido | Trigger `trg_pedido_cancelado_devolve_estoque` | Implementado |
| RN-09 | Produtos são desativados, não apagados | `produto.ativo = false` | Implementado |
| RN-10 | E-mail de usuário é único | `usuario.email UNIQUE` | Implementado |
| RN-11 | Usuário inativo não pode autenticar | `login.php` e `nc_ensure_session()` | Implementado |
| RN-12 | O checkout aceita apenas Pix ou cartão | `checkout_carrinho.metodo` e `nc_place_order()` | Implementado |
| RN-13 | Frete de R$ 19,90 para compras abaixo de R$ 250,00 com CEP válido; acima disso é grátis | `nc_totals_for()` | Implementado |
| RN-14 | A quantidade no carrinho não pode ultrapassar o estoque da variação | `nc_cart_change()` e triggers | Implementado |
| RN-15 | O pedido é criado como `pendente`; o pagamento é demonstrativo | `nc_place_order()` | Implementado |
| RN-16 | Nenhum dado sensível de cartão é persistido | `finalizar_pagamento.php` | Implementado |
| RN-17 | Status de pedido permitidos: `pendente`, `pago`, `em_separacao`, `enviado`, `entregue`, `cancelado` | `CHECK` em `pedido.status` | Implementado |
| RN-18 | Produto inativo não aparece no catálogo nem pode ser comprado | consultas e `nc_cart_change()` | Implementado |
| RN-19 | Pedidos cancelados não entram na receita do CRM | `nc_admin_clients()` | Implementado |
| RN-20 | Apenas administradores ativos acessam o painel | `nc_admin_require()` | Implementado |

---

## 5. Matriz de rastreabilidade

| Requisito | Regra(s) | Tabela(s) | Página/serviço |
|---|---|---|---|
| RF-01, RF-02, RF-03 | RN-10, RN-11 | `usuario` | `cadastro.php`, `login.php` |
| RF-04, RF-05, RF-06, RF-07 | RN-18 | `produto`, `categoria`, `marca`, `secao_home` | `index.php`, `buscar.php`, `catalog_service.php` |
| RF-08, RF-09 | RN-03, RN-18 | `produto_variacao` | `produto.php` |
| RF-10, RF-11, RF-12 | RN-02, RN-03, RN-04, RN-05, RN-14 | `carrinho`, `item_carrinho` | `carrinho.php`, `cart_service.php` |
| RF-13 | RN-13 | `checkout_carrinho` | `nc_totals_for()` |
| RF-14, RF-15, RF-16, RF-17 | RN-06, RN-07, RN-12, RN-15, RN-16, RN-17 | `pedido`, `item_pedido`, `pedido_checkout` | `pagamento_*.php`, `nc_place_order()` |
| RF-18, RF-19, RF-20, RF-21 | RN-19, RN-20 | `usuario`, `crm_cliente`, `crm_historico` | `controle_clientes.php`, `admin_service.php` |
| RF-22, RF-23, RF-24, RF-25 | RN-01, RN-09 | `produto`, `produto_variacao`, `historico_preco` | `cadastro_produtos.php`, `admin_service.php` |
| RF-26 | — | — | componentes e páginas |
| RF-27…RF-34 | — | — | roadmap / fora do escopo |

---

## 6. Premissas e restrições

- O projeto é acadêmico e roda localmente no XAMPP.
- Não há integração real de pagamento, e-mail ou transportadora.
- O banco oficial da equipe é mantido com scripts externos; o repositório contém os scripts base e as migrations.
- A instalação nova precisa do script base **e** da migration `003_admin_crm.sql`.
- O sistema não possui suíte de testes automatizados; a validação é manual.

---

## 7. Referências

- `docs/PROJECT_DEFINITION.md`
- `docs/ARQUITETURA.md`
- `docs/tecnica/FRONTEND.md`
- `docs/tecnica/BACKEND.md`
- `docs/tecnica/BANCO_DE_DADOS.md`
- `docs/banco/DICIONARIO_DE_DADOS.md`
