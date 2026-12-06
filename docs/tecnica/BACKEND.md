# Documentação Técnica — Back-end

> Descreve os serviços PHP, o fluxo de sessão, o carrinho, o checkout, a administração e o tratamento de erros.

---

## 1. Organização

```text
backend/
  config/
    connection.php          nc_get_pdo()
    database.example.php    modelo de credenciais
  services/
    catalog_service.php     catálogo, busca, produtos
    cart_service.php        sessão, CSRF, carrinho, checkout, pedido
    admin_service.php       autenticação admin, CRM e produtos
```

As páginas incluem os serviços e chamam funções `nc_*`. Não há framework, roteador ou ORM.

---

## 2. Conexão

`backend/config/connection.php` expõe `nc_get_pdo(): PDO`.

- Usa as credenciais de `database.php` quando existir; senão, os padrões de `database.example.php`.
- Configura `ERRMODE_EXCEPTION`, `FETCH_ASSOC` e `charset=utf8mb4`.
- Se o banco estiver indisponível, responde **503** com mensagem amigável.

---

## 3. Serviço de catálogo

`catalog_service.php`

| Função | Responsabilidade |
|---|---|
| `nc_product_image(?string $image): string` | Valida o caminho da imagem e aplica placeholder |
| `nc_format_brl(float $value): string` | Formata em Real (R$) |
| `nc_map_category_slug(string $name): string` | Converte categoria em slug de filtro |
| `nc_get_all_products(): array` | Produtos ativos + variações |
| `nc_get_home_sections(): array` | Monta as vitrines da home |
| `nc_search_products(string $q, string $category): array` | Busca textual e filtro por categoria |
| `nc_get_product_by_id(int $id): ?array` | Detalhe do produto |
| `nc_get_related_products(int $excludeId): array` | Até 3 produtos relacionados |

Observações:

- Apenas `produto.ativo = 1` é retornado.
- O slug de categoria é derivado do nome (`camisas`, `calcas`, `bermudas`, `agasalhos`, `calcados`).
- A home usa IDs fixos para as seções (`top_row`, `jackets_row`), dívida técnica conhecida.

---

## 4. Sessão e CSRF

`cart_service.php`

| Função | Responsabilidade |
|---|---|
| `nc_ensure_session()` | Inicia a sessão, valida usuário ativo e CSRF em POST |
| `nc_csrf_field(): string` | Gera o campo oculto `nc_csrf` |
| `nc_user_id(): ?int` | ID do usuário logado |
| `nc_require_login()` | Redireciona visitante para o login |

Regras:

- Cookie `HttpOnly`, `SameSite=Lax`, `Secure` quando HTTPS.
- `session.use_strict_mode = 1`.
- Em POST, o token é comparado com `hash_equals`; token inválido responde **403**.
- Logout remove `nc_user`, regenera o ID e renova o CSRF.

---

## 5. Carrinho

| Função | Responsabilidade |
|---|---|
| `nc_cart_id(): ?int` | Carrinho do usuário (cria se não existir) |
| `nc_cart_rows(int $id, bool $lock)` | Itens com produto, variação, estoque e preço |
| `nc_get_cart_items()` | Itens do carrinho atual |
| `nc_get_cart_count()` | Soma das quantidades |
| `nc_cart_change(...)` | Núcleo de adicionar/atualizar/remover |
| `nc_add_to_cart(...)` | Atalho para adicionar |
| `nc_update_cart_quantity(string $key, int $qty)` | Atualiza pela chave `produto_variacao` |
| `nc_remove_from_cart(string $key)` | Remove (quantidade 0) |

Fluxo de `nc_cart_change()`:

1. Exige login.
2. Abre transação e bloqueia o carrinho (`FOR UPDATE`).
3. Valida produto ativo, variação e estoque.
4. Calcula a nova quantidade.
5. Insere/atualiza `item_carrinho` ou remove o item.
6. Confirma a transação e devolve `['ok', 'message']`.

O banco também valida via triggers, como segunda barreira.

---

## 6. Checkout e pedido

| Função | Responsabilidade |
|---|---|
| `nc_checkout_state(): array` | CEP, método e dados de contato |
| `nc_save_checkout(string $field, $value)` | Persiste CEP, método ou cliente |
| `nc_set_cep(string $cep)` | Valida e salva o CEP |
| `nc_totals_for(array $items, string $cep): array` | Subtotal, frete e total |
| `nc_get_cart_totals(): array` | Totais do carrinho atual |
| `nc_place_order(string $method, int $installments)` | Registra o pedido |

Regras de `nc_place_order()`:

- Exige usuário logado e carrinho com itens.
- Exige que o método salvo seja igual ao método enviado (`pix` ou `cartao`).
- Cartão exige dados de contato e parcelas entre 1 e 12.
- Revalida o estoque de cada item.
- Calcula frete: **R$ 19,90** para compras abaixo de **R$ 250,00**, com CEP válido; acima disso, grátis.
- Cria `pedido` com status `pendente`, `item_pedido` com preço congelado e `pedido_checkout`.
- Remove itens do carrinho e o checkout.
- A trigger `trg_item_pedido_baixa_estoque` baixa o estoque.
- Em erro, faz rollback e preserva o carrinho.

> O pagamento é demonstrativo. Nenhum valor é cobrado e nenhum dado de cartão é persistido.

---

## 7. Administração

`admin_service.php`

| Função | Responsabilidade |
|---|---|
| `nc_admin_require(): int` | Exige login e papel `administrador` |
| `nc_admin_e($value)` | Escape de saída |
| `nc_admin_text/int/price` | Validação e normalização |
| `nc_admin_flash/take_flash` | Mensagens entre requisições |
| `nc_admin_redirect(string $url)` | Redireciona com 303 |
| `nc_admin_error(Throwable $e)` | Traduz erro para mensagem amigável |
| `nc_admin_clients(PDO $pdo)` | Lista clientes com total gasto e status |
| `nc_admin_client_status($status)` | Converte ativo/inativo/VIP |
| `nc_admin_save_client(...)` | Cria/edita cliente e CRM |
| `nc_admin_lock_client(...)` | Bloqueia o cliente para edição |
| `nc_admin_note(...)` | Registra histórico |
| `nc_admin_history(...)` | Lista histórico do cliente |
| `nc_admin_orders(...)` | Lista pedidos do cliente |
| `nc_admin_products(PDO $pdo)` | Lista produtos com estoque |
| `nc_admin_upload(array $file)` | Valida e salva foto |
| `nc_admin_create_product(...)` | Cria produto e variações |
| `nc_admin_update_product(...)` | Atualiza preço e status |

Regras:

- Receita considera apenas pedidos `pago`, `em_separacao`, `enviado` e `entregue`.
- VIP é classificação de CRM, não permissão.
- Exclusão de produto é lógica (`ativo = 0`).
- Upload aceita JPG/PNG/WebP até 5 MB e 6000 px por lado; o nome é aleatório.
- Edição de produto exige `@usuario_logado` para a trigger do banco liberar.
- Toda operação administrativa usa transação e prepared statements.

---

## 8. Tratamento de erros

- `DomainException` → mensagem de validação exibida ao usuário.
- `PDOException` 1062 → mensagem de duplicidade.
- Demais erros → mensagem genérica + `error_log`.
- Falha de banco no catálogo → 503.

---

## 9. Segurança resumida

| Controle | Onde |
|---|---|
| Prepared statements | Todos os serviços |
| Hash de senha | `password_hash` / `password_verify` |
| CSRF | `nc_ensure_session` em todo POST |
| Escape de saída | `htmlspecialchars` / `nc_admin_e` |
| Autorização | `nc_admin_require` e triggers |
| Sessão | Cookie `HttpOnly`, `SameSite=Lax` |
| Upload | Tipo real, tamanho e dimensões |
| Dados de cartão | Nunca persistidos |

---

## 10. Dívida técnica

- `login.php` e `cadastro.php` ainda fazem consultas PDO inline.
- `backend/controllers/` e `backend/models/` estão vazios.
- Não há testes automatizados.
- Não há camada de serviço separada para autenticação.
- A home usa IDs fixos.
