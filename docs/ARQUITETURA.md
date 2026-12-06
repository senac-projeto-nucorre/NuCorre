# Arquitetura do Sistema — Nu Corre

> Explica a organização das camadas, o caminho de uma requisição e as decisões técnicas do projeto.

---

## 1. Visão em camadas

```mermaid
flowchart TD
    A[Navegador] --> B[frontend/index.php e frontend/pages/*.php]
    B --> C[backend/services/*.php]
    C --> D[backend/config/connection.php]
    D --> E[(MySQL nu_corre)]
    B -. componentes .-> F[frontend/components/*.php]
    B -. estilo .-> G[frontend/css/*.css]
    B -. interação .-> H[frontend/js/main.js]
```

| Camada | Pasta | Responsabilidade |
|---|---|---|
| Apresentação | `frontend/` | Markup, estado da página, componentes e estilos |
| Regras de negócio | `backend/services/` | Catálogo, carrinho, checkout, sessão, CSRF e administração |
| Configuração | `backend/config/` | Conexão PDO e credenciais locais |
| Persistência | `database/` | DDL, DML, migrations e consultas de teste |
| Documentação | `docs/` | Escopo, requisitos, arquitetura, banco e guias |

---

## 2. Fluxo de uma requisição

```text
1. O navegador pede uma página PHP.
2. A página inclui backend/services/cart_service.php.
3. nc_ensure_session() inicia/valida a sessão e confere o CSRF em POST.
4. As funções de serviço consultam ou alteram o banco via PDO.
5. A página monta o HTML com frontend/components/.
6. O navegador recebe a resposta e o JS aplica interações.
```

### Exemplo: adicionar ao carrinho

```mermaid
sequenceDiagram
    participant U as Cliente
    participant P as produto.php
    participant S as cart_service.php
    participant DB as MySQL
    U->>P: POST action=add + CSRF
    P->>S: nc_add_to_cart(produto, variacao, qtd)
    S->>S: nc_ensure_session() / nc_require_login()
    S->>DB: valida produto, variação e estoque
    S->>DB: INSERT/UPDATE item_carrinho
    DB-->>S: ok (ou erro de trigger)
    S-->>P: resultado
    P-->>U: redirect 303 + feedback
```

---

## 3. Decisões arquiteturais

| Decisão | Motivo | Consequência |
|---|---|---|
| Carrinho no MySQL | Persistir entre sessões e dispositivos | Exige login para comprar |
| Sessão apenas com identidade e CSRF | Evitar estado duplicado | Carrinho sempre lido do banco |
| Regras no banco via triggers | Garantir estoque e permissões mesmo fora da interface | Erros precisam ser tratados no PHP |
| Serviços com funções `nc_` | Reuso e testabilidade | Páginas ficam mais simples |
| Bootstrap por CDN | Agilidade e consistência | Depende de internet |
| Sem framework | Escopo acadêmico e simplicidade | Estrutura manual e explícita |

---

## 4. Estrutura de pastas

```text
frontend/
  index.php                 Home
  components/               head, navbar, footer, product_card
  pages/                    cadastro, login, buscar, produto, carrinho, pagamento, checkout
  pages/admin/              _layout, controle_clientes, cadastro_produtos
  css/                      styles.css, admin.css
  js/                       main.js
  assets/                   imagens, banners e ícones
backend/
  config/                   connection.php, database.example.php
  services/                 catalog_service.php, cart_service.php, admin_service.php
  controllers/              reservado
  models/                   reservado
database/
  database.sql              instalação base
  migrations/               001, 002, 003
  seeds/                    001_dados_ficticios.sql
  testes_integracao.sql     consultas de verificação
docs/                       documentação
```

---

## 5. Sessão e autenticação

- `nc_ensure_session()`:
  - inicia a sessão com `use_strict_mode`;
  - configura cookie `HttpOnly` e `SameSite=Lax`;
  - valida o usuário ativo no banco;
  - cria e valida o token CSRF em POST.
- Chaves de sessão: `nc_user` (`id`, `name`, `email`, `role`) e `nc_csrf`.
- `nc_require_login()` redireciona visitantes para `login.php?necessario=1`.
- `nc_admin_require()` exige papel `administrador` e responde 403 para cliente.
- Logout remove `nc_user`, regenera o ID e renova o CSRF.

---

## 6. Integridade no banco

- Chaves estrangeiras em todas as relações principais.
- Triggers de estoque em `item_carrinho`, `item_pedido` e `pedido`.
- Triggers de permissão e histórico em `produto`.
- Transações no checkout e nas operações administrativas.

Detalhes em [tecnica/BANCO_DE_DADOS.md](tecnica/BANCO_DE_DADOS.md).

---

## 7. Dívida técnica conhecida

- `login.php` e `cadastro.php` ainda fazem consultas PDO inline.
- `backend/controllers/` e `backend/models/` estão vazios.
- Não há testes automatizados.
- Não há dashboard, favoritos, histórico de pedidos do cliente nem CRUD de categorias/marcas.
- O checkout é uma simulação; não há confirmação real de pagamento.
- O `database.sql` do repositório não inclui as tabelas do CRM; a instalação precisa da migration 003.
- A home usa IDs fixos para montar algumas seções.
