# AGENTS.md

Instruções para agentes de IA que trabalham neste repositório. Leia este arquivo por completo antes de alterar qualquer coisa.

> **Idioma:** a interface e a documentação do projeto são em português do Brasil (pt-BR). Código, nomes de funções, tabelas, variáveis e comentários técnicos permanecem em inglês.

---

## 1. PRD — Product Requirements Document

### 1.1 Visão

O **Nu Corre** é uma plataforma de e-commerce para uma pequena loja de roupas esportivas que vendia pelo WhatsApp. O objetivo é centralizar catálogo, estoque, carrinho, checkout e relacionamento com clientes em uma experiência digital simples, responsiva e com identidade urbana/esportiva.

### 1.2 Problema

A loja não tinha um canal próprio para organizar produtos, variações, estoque e pedidos. A comunicação e o fechamento de vendas dependiam de conversas manuais, o que dificultava a escala e a conferência de disponibilidade.

### 1.3 Público-alvo

| Persona | Necessidades principais |
|---|---|
| Cliente | Encontrar produtos, conferir tamanho/cor/estoque, montar carrinho e finalizar a compra |
| Administrador | Gerenciar produtos, preços, disponibilidade, clientes e histórico de atendimento |
| Funcionário | Apoiar a operação da loja, sem permissão para alterar produtos ou preços |

### 1.4 Objetivos do produto

- Oferecer uma vitrine digital responsiva com categorias, busca e detalhe de produto.
- Controlar estoque por variação (tamanho + cor).
- Permitir carrinho persistente por conta e checkout simulado com Pix ou cartão.
- Registrar pedidos e baixar estoque de forma transacional.
- Dar ao administrador uma área para produtos e CRM de clientes.
- Manter a identidade visual urbana/esportiva da marca.

### 1.5 Escopo implementado

| Área | Status | Observações |
|---|---|---|
| Cadastro, login e logout | Implementado | Senha com `password_hash()` e `password_verify()`; sessão com `nc_` |
| Catálogo e home | Implementado | Produtos ativos, seções da home e banners |
| Busca e filtro por categoria | Implementado | Busca textual e categorias derivadas do nome |
| Detalhe do produto | Implementado | Variações de tamanho/cor, estoque e produtos relacionados |
| Carrinho | Implementado | Persistido no MySQL, um carrinho por usuário, validação de estoque |
| Checkout Pix/cartão | Implementado (simulação) | Registra pedido pendente; não há gateway real |
| Pedido e itens | Implementado | `pedido`, `item_pedido`, `pedido_checkout` |
| Baixa de estoque | Implementado | Trigger no banco ao inserir `item_pedido` |
| CSRF | Implementado | Token de sessão validado em todo POST |
| Área administrativa — clientes | Implementado | Listagem, busca, filtro, cadastro, edição, status, histórico e pedidos |
| Área administrativa — produtos | Implementado | Cadastro com variações, foto, preço, status e histórico de preço |
| Favoritos | Não implementado | A tabela `favorito` existe, mas não há interface |
| Histórico de pedidos do cliente | Não implementado | O cliente não tem uma tela própria de pedidos |
| Dashboard administrativo | Não implementado | Não há tela de indicadores |
| CRUD de categorias/marcas | Não implementado | Categorias e marcas vêm do seed/banco |
| Gestão de status de pedidos | Não implementado | O admin só visualiza pedidos por cliente |
| Edição de estoque após o cadastro | Parcial | O estoque é informado na criação; não há tela de ajuste posterior |
| Login social | Não implementado | Botões são apenas demonstrativos |
| Pagamento real | Fora do escopo | Não integrar gateway sem aprovação explícita |
| E-mail/SMS | Fora do escopo | Não há envio de mensagens |

### 1.6 Fora do escopo

- Aplicativo mobile nativo.
- Sistema próprio de entrega ou integração com transportadoras.
- Atendimento telefônico.
- Recomendação por IA.
- Gateway de pagamento real, processamento de cartão ou provedor Pix.
- Envio transacional de e-mail/SMS.
- Qualquer funcionalidade não aprovada pela equipe.

### 1.7 Métricas de sucesso

- Cliente consegue navegar, escolher variação e finalizar um pedido simulado sem erro.
- Estoque é validado no servidor e atualizado após o pedido.
- Administrador consegue cadastrar/editar produto e consultar clientes.
- Interface funciona em desktop e mobile.
- Nenhum dado sensível de cartão é persistido.

### 1.8 Roadmap (não implementado)

1. Tela de favoritos para o cliente.
2. Histórico de pedidos do cliente.
3. Dashboard administrativo com indicadores.
4. CRUD de categorias e marcas.
5. Gestão de status de pedidos.
6. Ajuste de estoque pela área administrativa.
7. Testes automatizados e pipeline de CI.
8. Gateway de pagamento real (somente com aprovação).

---

## 2. TECH — Documento Técnico

### 2.1 Stack

| Camada | Tecnologia |
|---|---|
| Front-end | PHP templates, HTML5, CSS3, Bootstrap 5.3.3 (CDN), JavaScript vanilla |
| Back-end | PHP 8.1+, PDO |
| Banco | MySQL 8.0.16+ / MariaDB 10.4+ (InnoDB, utf8mb4) |
| Ambiente local | XAMPP (Apache + MySQL) |
| Build | Não há bundler, npm ou etapa de build |

### 2.2 Arquitetura

```text
Navegador
  ↓
frontend/index.php ou frontend/pages/*.php   (markup + estado da página)
  ↓
backend/services/*.php                        (regras de negócio, sessão, estoque)
  ↓
PDO → MySQL
```

- Páginas não devem abrir conexão PDO diretamente. Exceção histórica: `login.php` e `cadastro.php` ainda têm consultas inline.
- `backend/config/connection.php` expõe `nc_get_pdo()`; se o banco estiver indisponível, responde 503.
- O carrinho é persistido no MySQL. A sessão guarda identidade, papel e token CSRF.
- A área administrativa usa `backend/services/admin_service.php` e `frontend/pages/admin/`.

### 2.3 Estrutura do repositório

```text
frontend/
  index.php
  components/       head, navbar, footer, product_card
  pages/            páginas do storefront
  pages/admin/      CRM de clientes e cadastro de produtos
  css/              styles.css e admin.css
  js/               main.js
  assets/           imagens, ícones e banners
backend/
  config/           connection.php, database.example.php
  services/         catalog_service.php, cart_service.php, admin_service.php
  controllers/      reservado
  models/           reservado
database/
  database.sql      instalação base
  migrations/       001, 002 e 003
  seeds/            dados fictícios
  testes_integracao.sql
docs/               documentação do projeto
```

### 2.4 Banco de dados

- 18 tabelas: `usuario`, `categoria`, `marca`, `produto`, `produto_variacao`, `historico_preco`, `secao_home`, `secao_home_produto`, `banner`, `favorito`, `carrinho`, `item_carrinho`, `pedido`, `item_pedido`, `checkout_carrinho`, `pedido_checkout`, `crm_cliente`, `crm_historico`.
- Estoque fica em `produto_variacao.quantidade_estoque`.
- Preço do produto fica em `produto.preco`; o preço da compra é congelado em `item_pedido.preco_unitario`.
- Exclusão de produto é lógica (`produto.ativo = false`).
- Triggers aplicam regras de admin, histórico de preço, validação de estoque, baixa e devolução.
- A instalação local usa o script base da equipe e, depois, `003_admin_crm.sql` para criar as tabelas do CRM.

### 2.5 Sessão e autenticação

- `nc_ensure_session()` inicializa a sessão, valida o usuário ativo, atualiza `$_SESSION['nc_user']` e valida CSRF em POST.
- Chaves: `nc_user` (`id`, `name`, `email`, `role`) e `nc_csrf`.
- `nc_require_login()` redireciona visitantes para `login.php?necessario=1`.
- `nc_admin_require()` exige papel `administrador`; cliente recebe 403.
- Logout remove `nc_user`, regenera o ID da sessão e renova o CSRF.

### 2.6 Segurança

- PDO com prepared statements.
- `password_hash()` / `password_verify()`.
- CSRF em todos os POST.
- Escape de saída com `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Validação de papel no servidor.
- Upload de imagem limitado a JPG/PNG/WebP, 5 MB e 6000 px por lado.
- Nunca persistir número de cartão, CVV ou validade.
- `backend/config/database.php` é local e não deve ser versionado.

### 2.7 Convenções

- Funções de serviço: `nc_` + snake_case.
- Tabelas/colunas: pt-BR snake_case; PK `cod_*`; FK `fk_*`.
- Componentes compartilhados em `frontend/components/`.
- CSS customizado com prefixo `nc-`; cores e fontes via variáveis em `:root`.
- JavaScript vanilla com atributos `data-nc-*`.
- Toda página define `$pageTitle`, `$basePath` e `$activeNav` antes de incluir `head.php`.

### 2.8 Como rodar

1. Inicie Apache e MySQL no XAMPP.
2. Importe o script base do banco e depois `database/migrations/003_admin_crm.sql`.
3. Se necessário, copie `backend/config/database.example.php` para `backend/config/database.php` e ajuste.
4. Abra `http://localhost/NuCorre/`.
5. Cadastre uma conta pela interface ou use uma conta de teste local fornecida pela equipe.

Consulte `docs/SETUP_XAMPP.md` e `docs/ADMIN_XAMPP.md`.

### 2.9 Dívida técnica conhecida

- `login.php` e `cadastro.php` ainda fazem consultas PDO inline.
- `backend/controllers/` e `backend/models/` estão vazios.
- Não há testes automatizados.
- Não há dashboard, favoritos, histórico de pedidos do cliente nem CRUD de categorias/marcas.
- O checkout é uma simulação; não há confirmação real de pagamento.
- O `database.sql` do repositório não inclui as tabelas do CRM; a instalação precisa da migration 003.
- A home usa IDs fixos para montar algumas seções.

---

## 3. TASKS — Backlog e status

| ID | Tarefa | Responsável | Prioridade | Status | Evidência |
|---|---|---|---|---|---|
| T-01 | Estrutura inicial do repositório e README | Gabriel | Alta | Concluído | commits de set/2026 |
| T-02 | Definição do projeto e identidade visual | Matheus | Alta | Concluído | `docs/PROJECT_DEFINITION.md`, `docs/IDENTIDADE_VISUAL.md` |
| T-03 | Modelagem do banco e seed | Gabriel | Alta | Concluído | `database/` |
| T-04 | Front-end da home, catálogo e produto | Vitor | Alta | Concluído | `frontend/` |
| T-05 | Carrinho persistente e checkout | Gabriel | Alta | Concluído | `cart_service.php`, `checkout_*` |
| T-06 | Área administrativa de clientes | Gabriel | Alta | Concluído | `admin_service.php`, `controle_clientes.php` |
| T-07 | Área administrativa de produtos | Gabriel | Alta | Concluído | `cadastro_produtos.php` |
| T-08 | Integração final e ajustes visuais | Equipe | Alta | Concluído | commit de 04/12/2026 |
| T-09 | Documentação final da entrega | Equipe | Alta | Concluído | `docs/` |
| T-10 | Favoritos | — | Média | Planejado | tabela `favorito` |
| T-11 | Histórico de pedidos do cliente | — | Média | Planejado | — |
| T-12 | Dashboard administrativo | — | Média | Planejado | — |
| T-13 | CRUD de categorias e marcas | — | Baixa | Planejado | — |
| T-14 | Gestão de status de pedidos | — | Média | Planejado | — |
| T-15 | Ajuste de estoque pelo admin | — | Média | Planejado | — |
| T-16 | Testes automatizados | — | Baixa | Planejado | — |

### Critério de aceite das tarefas de documentação

- Documento em pt-BR, com links internos válidos.
- Conteúdo compatível com o código e o banco atuais.
- Nenhuma promessa de funcionalidade não implementada.
- PDFs/XLSX abrem corretamente.
- Nenhum dado sensível ou credencial versionado.

---

## 4. Regras de trabalho do agente

### Sempre

- Implementar uma tarefa por vez e manter o escopo.
- Seguir o fluxo de Git em `docs/GIT_WORKFLOW.md`.
- Explicar brevemente o que mudou e por quê.
- Verificar a interface em desktop e mobile, incluindo estados vazios e de erro.
- Respeitar a separação entre HTML, regra de negócio, SQL e estilo.

### Perguntar antes de

- Adicionar/remover dependências ou links CDN.
- Alterar schema, migrations, seeds ou scripts SQL.
- Alterar autenticação, permissões ou qualquer item de segurança.
- Alterar arquivos em `docs/` ou `.github/` (exceto quando a tarefa for de documentação).
- Excluir arquivos ou fazer refatorações grandes.
- Alterar o fluxo de checkout, chaves de sessão ou componentes compartilhados.
- Integrar pagamento real.

### Nunca

- Commitar segredos, senhas ou `backend/config/database.php`.
- Burlar regras de negócio ou permissões.
- Implementar funcionalidades fora do escopo.
- Inventar produtos, preços ou estoque em código de produção; usar apenas seeds claramente marcados.
- Assumir requisitos ausentes sem perguntar.

---

## 5. Estado atual e lacunas conhecidas

- A área administrativa está implementada para clientes e produtos.
- Pedidos são persistidos; o estoque é baixado por trigger.
- O checkout exige login e usa CSRF.
- Favoritos, histórico de pedidos do cliente, dashboard, CRUD de categorias/marcas e gestão de status de pedidos não existem.
- O pagamento é demonstrativo (Pix e cartão).
- `login.php` e `cadastro.php` ainda têm consultas inline.
- Não há testes automatizados.
- O script `database.sql` precisa ser complementado por `003_admin_crm.sql` para a área administrativa funcionar em uma instalação nova.
- O dump/instalação oficial é mantido pela equipe fora do repositório; consulte `docs/banco/DUMP_E_RESTAURACAO.md`.

---

## 6. Definição de pronto

Uma tarefa está pronta quando:

1. Atende ao critério de aceite da funcionalidade.
2. Funciona em mobile e desktop.
3. Não gera erros de PHP nem erros no console do navegador.
4. Aplica as regras de negócio e permissões no servidor/banco.
5. Trata estados vazios, de carregamento e de erro.
6. A documentação afetada foi atualizada.

---

## 7. Links úteis

- Repositório: https://github.com/senac-projeto-nucorre/NuCorre
- Figma: https://www.figma.com/design/ZG4zLBUuGAgN3VFK4qVqpQ/Projeto-Integrador---Nu-Corre
- Board: https://trello.com/b/iv0gL6Y7
- Documentação: `docs/README.md`
- Requisitos: `docs/REQUISITOS.md`
- Cronograma: `docs/CRONOGRAMA.md`
- Setup XAMPP: `docs/SETUP_XAMPP.md`
- Administração: `docs/ADMIN_XAMPP.md`
- Banco: `docs/banco/DICIONARIO_DE_DADOS.md`, `docs/banco/MER.md`, `docs/banco/DER.svg`
- Artefatos: `docs/artefatos/` (PDFs e XLSX)
