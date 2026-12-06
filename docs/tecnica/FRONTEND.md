# Documentação Técnica — Front-end

> Descreve a camada de apresentação: componentes, páginas, estilos, JavaScript e padrões de interface.

---

## 1. Responsabilidades

O front-end é composto por **templates PHP** que geram HTML, CSS próprio com prefixo `nc-`, Bootstrap 5.3.3 via CDN e JavaScript vanilla. Não há bundler, npm ou etapa de build.

Cada página:

1. inclui `backend/services/...` para obter dados e estado;
2. define `$pageTitle`, `$basePath` e `$activeNav`;
3. inclui `frontend/components/head.php` e `navbar.php`;
4. monta o conteúdo;
5. inclui `footer.php`.

---

## 2. Componentes compartilhados

| Arquivo | Função |
|---|---|
| `components/head.php` | `<!DOCTYPE>`, meta tags, fontes, Bootstrap e `styles.css` |
| `components/navbar.php` | Cabeçalho fixo, logo, navegação, conta, carrinho e contador |
| `components/footer.php` | Rodapé com links de categorias, atendimento e sobre |
| `components/product_card.php` | `nc_render_product_card()` — card reutilizável de produto |

### Assinatura do card

```php
nc_render_product_card(
    array $product,
    string $basePath = '',
    string $ratio = '1 / 1',
    bool $showPrice = true,
    string $align = 'start'
): void
```

O card escapa nome, preço e URL e usa `loading="lazy"` na imagem.

---

## 3. Páginas do storefront

| Página | Arquivo | Conteúdo |
|---|---|---|
| Home | `index.php` | Carrossel, banner de campanha, vitrines por seção |
| Busca/catálogo | `pages/buscar.php` | Busca textual, filtro por categoria e grade de produtos |
| Produto | `pages/produto.php` | Imagem, descrição, preço, variações, estoque e relacionados |
| Cadastro | `pages/cadastro.php` | Criação de conta com validação |
| Login | `pages/login.php` | Autenticação, logout e atalhos do admin |
| Carrinho | `pages/carrinho.php` | Itens, quantidade, CEP e resumo |
| Pagamento | `pages/pagamento.php` | Escolha entre Pix e cartão |
| Pix | `pages/pagamento_pix.php` | QR Code demonstrativo, código e confirmação |
| Cartão | `pages/pagamento_cartao.php` | Formulário fictício, parcelas e confirmação |
| Finalização | `pages/finalizar_pagamento.php` | Processa o pedido de cartão |

### Páginas administrativas

| Página | Arquivo | Conteúdo |
|---|---|---|
| Layout | `pages/admin/_layout.php` | Estrutura visual do painel |
| Clientes | `pages/admin/controle_clientes.php` | Indicadores, lista, busca, filtro, cadastro, edição, histórico e pedidos |
| Produtos | `pages/admin/cadastro_produtos.php` | Indicadores, lista, busca, cadastro, edição de preço/status |

---

## 4. Estilos

| Arquivo | Uso |
|---|---|
| `css/styles.css` | Storefront: variáveis, navbar, home, cards, produto, carrinho, checkout |
| `css/admin.css` | Painel administrativo |

### Variáveis principais

```css
:root {
  --brand-yellow: #FCB401;
  --brand-orange: #FE6B00;
  --brand-black: #050505;
  --brand-white: #FFFFFF;
  --brand-graphite: #242424;
  --brand-panel: #353438;
  --brand-surface: #1A1A1A;
  --brand-surface-card: #1F1F1F;
  --brand-light-card: #F2F2F2;
  --brand-yellow-dark: #D99500;
  --brand-muted: #A3A3A3;
  --brand-border-subtle: #333333;
}
```

Convenções:

- Classes customizadas usam prefixo `nc-`.
- Cores e fontes vêm de variáveis em `:root`.
- Utilitários do Bootstrap complementam o CSS próprio.
- Não há CSS-in-JS nem pré-processador.

---

## 5. JavaScript

`js/main.js` roda em `DOMContentLoaded` e implementa:

| Recurso | Como funciona |
|---|---|
| Seletor de variação | Botões `.nc-size-btn` atualizam o campo oculto e o texto de estoque |
| Busca instantânea | Filtra `.nc-search-item` pelo `data-name` |
| Máscaras | `data-nc-mask="cep|cpf|phone|card|expiry"` |
| Contador Pix | `#ncPixTimer` decrementa os segundos e mostra “Expirado” |
| Cópia do Pix | `#ncPixCopyBox` copia o código via Clipboard API |
| Login social | `data-nc-social` exibe aviso de recurso futuro |

O JavaScript não toma decisões de negócio: validação real, estoque e permissões são sempre no servidor.

---

## 6. Responsividade

- Grid do Bootstrap com breakpoints `sm`, `md` e `lg`.
- Navbar colapsa em telas pequenas.
- Cards de produto passam de 3–4 colunas para 1 coluna.
- Botões e campos ocupam a largura disponível no mobile.
- Imagens usam `aspect-ratio` e `object-fit` para não distorcer.

---

## 7. Acessibilidade

- Um `h1` por página (na home, `visually-hidden`).
- `aria-label` em ícones e botões sem texto.
- `alt` descritivo nas imagens de produto.
- Alertas com `role="alert"` e feedbacks com `role="status"`.
- Foco visível em links e controles.
- Contraste alto entre texto e fundo.

Pendências: auditoria formal com Lighthouse e testes com leitor de tela.

---

## 8. Convenções

- Toda saída dinâmica usa `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Formulários POST incluem `nc_csrf_field()`.
- Ações que alteram estado redirecionam após o POST (padrão PRG).
- Páginas não abrem PDO diretamente, exceto o legado de `login.php` e `cadastro.php`.
- Textos de interface em pt-BR; código e nomes técnicos em inglês.

---

## 9. Dívida técnica

- `login.php` e `cadastro.php` ainda têm SQL inline.
- A home usa IDs fixos para montar algumas seções.
- Não há testes de interface automatizados.
- Dependência de CDN para Bootstrap e fontes.
