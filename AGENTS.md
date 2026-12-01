# AGENTS.md

Instructions for AI coding agents working on this repository. Read this file fully before making any change.

## Project overview

**Nu Corre** is an e-commerce web platform for a small sportswear store that used to sell only through WhatsApp. The goal is to organize products, stock and orders, and to give customers a practical buying experience.

- **Users:** customers (people interested in sportswear) and store staff (administrators and employees).
- **Usage:** desktop and mobile browsers. The interface must be responsive.
- **Language:** the user interface is in Brazilian Portuguese (pt-BR). Code, comments, commit messages and technical documentation are in English.

The storefront is implemented today: home, product catalog, search, product detail with variations, cart, login/registration and a simulated checkout (Pix and card). The administrative area is still a placeholder.

## Tech stack

- **Frontend:** PHP templates, HTML, CSS, Bootstrap 5.3.3 (CDN) and vanilla JavaScript
- **Backend:** PHP with PDO
- **Database:** MySQL
- **Local environment:** XAMPP (see `docs/SETUP_XAMPP.md`)

There is no build step, bundler or package manager. Bootstrap CSS/JS and Google Fonts are loaded from CDNs referenced by the shared `head.php` and `footer.php` components; icons are inline SVG.

Do not introduce new frameworks, libraries or build tools without asking first.

## Repository structure

```text
frontend/                 → storefront rendered by PHP
  index.php               → home page
  components/             → shared partials: head, navbar, footer, product_card
  pages/                  → one file per screen; admin/ is still a placeholder
  css/styles.css          → design tokens and nc-* components
  js/main.js              → vanilla JS enhancements (masks, Pix, size picker)
  assets/                 → icons, images and logos (SVG placeholders)
backend/
  config/                 → database.example.php (never commit database.php)
  services/               → catalog_service.php, cart_service.php
  controllers/            → reserved, currently empty
  models/                 → reserved, currently empty
database/                 → schema, migrations and seed scripts
docs/                     → project documentation
.github/                  → repository governance
index.php                 → redirects to frontend/
```

Keep these responsibilities separated. **Never mix HTML, SQL queries, business rules and styles in the same file.** The structure may evolve during the course, so check `docs/ARQUITETURA.md` before creating new folders.

## Architecture and request flow

```text
Browser
  ↓
frontend/index.php or frontend/pages/*.php   (markup + page state)
  ↓
backend/services/*.php                        (business rules, session, stock)
  ↓
PDO → MySQL
```

- Pages never talk to MySQL directly. They require a service (`backend/services/cart_service.php`, which loads `catalog_service.php`) and call its `nc_` functions.
- `nc_get_pdo()` returns `null` when `backend/config/database.php` does not exist. In that case the catalog falls back to the clearly marked seed data in `nc_seed_products()`, so the interface still renders during local preview.
- Cart and checkout state live in the session: `$_SESSION['nc_cart']`, `$_SESSION['nc_cep']` and `$_SESSION['nc_checkout']`. Always call `nc_ensure_session()` before touching them.
- The authenticated user is stored in `$_SESSION['nc_user']`.

## Documentation (read before implementing)

- `docs/PROJECT_DEFINITION.md`: team, application definition, initial features and database entities.
- `docs/ARQUITETURA.md`: folder responsibilities and the flow between interface, PHP and MySQL.
- `docs/IDENTIDADE_VISUAL.md`: full visual identity (logo, palette, typography).
- `docs/GIT_WORKFLOW.md`: branch and commit workflow. Follow it.
- `docs/SETUP_XAMPP.md`: how to run the project locally.

If this file conflicts with those documents, stop and ask instead of guessing.

## Running the project

The project runs on XAMPP (Apache + MySQL). Follow `docs/SETUP_XAMPP.md` to start the services and import the SQL scripts from `database/`.

- Open `http://localhost/NuCorre/`; the repository `index.php` redirects to `frontend/`.
- Copy `backend/config/database.example.php` to `backend/config/database.php` and adjust the credentials. This file is git-ignored.
- Without `database.php`, the catalog uses seed data and login/registration only validate the forms. Test both states (with and without the database configured) when the change touches data.

There is no automated test suite yet. Test changes manually in the browser, on both mobile and desktop widths, before considering a task finished.

## Scope

### In scope

- User registration and login
- Product catalog with categories and brands
- Product search and category filtering
- Product detail with size/color variations and stock
- Favorites
- Shopping cart
- Checkout flow with payment method selection (Pix and card)
- Stock management and price updates
- Administrative area

### Out of scope (do not build)

- Native mobile app
- Own delivery system or carrier integrations
- Phone support features
- AI-based recommendation system
- Real payment gateway, card processing or Pix provider integration (the current checkout is a UI simulation)
- Transactional email or SMS sending

Do not add features outside this scope without explicit approval.

## Business rules

Enforce these rules in the **PHP/database layer**, not only in the interface:

1. Only administrators can create, edit or delete products and change prices.
2. Products with no stock cannot be added to the cart or purchased. Stock is controlled per variation (`produto_variacao.quantidade_estoque`) and must be validated on the server before adding or updating cart items.
3. A user must have an account and be logged in to use certain features (favorites, checkout).
4. Stock must be updated correctly whenever an order is placed or an admin changes it.
5. Products are soft-deleted (`produto.ativo = false`) so past orders keep their references.

## Frontend conventions

Every page is a PHP template and follows the same order:

1. Require the needed service and call `nc_ensure_session()`.
2. Compute page state (cart count, results, feedback) before any output.
3. Set `$pageTitle`, `$basePath` (`''` for the root page, `'../'` for pages in `frontend/pages/`) and `$activeNav` (`inicio`, `produtos`, `buscar` or `''`).
4. Require `components/head.php` and `components/navbar.php`.
5. Render the page inside `<main class="flex-grow-1 ...">`.
6. Set `$centeredFooter` when needed and require `components/footer.php` last.

Rules:

- Build every internal link and asset path with `$basePath`; never hardcode `../`.
- Escape all dynamic output with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`. Cast IDs with `(int)` and format money with `nc_format_brl()`.
- Reuse `nc_render_product_card()` instead of duplicating product card markup.
- Shared partials live in `frontend/components/`. One component per file, defaults via `??`, and a docblock listing the variables it expects.
- Server-side feedback uses `$feedback = ['type' => 'success'|'error', 'text' => '...']` rendered with `role="alert"`. Forms post to the same page; checkout transitions use `header('Location: ...')` followed by `exit`.
- Handle loading, empty and error states on every screen that shows data.
- Follow accessibility basics: semantic HTML, one `h1` per page, alt text on images, `aria-label` on icon-only controls, sufficient contrast and keyboard navigation.

### CSS

- Bootstrap utilities come first; custom components use the `nc-` prefix.
- All colors and fonts must come from the CSS variables in `:root`. Do not add new hex values in pages or components.
- Reusable surfaces already exist: `nc-frame` (media frame), `nc-product-card`, `nc-auth-card`, `nc-checkout-panel`, `nc-light-box`, `nc-white-box`.
- Reusable buttons already exist: `btn-nc-primary`, `btn-nc-gold`, `btn-nc-dark`, `btn-nc-filter`.
- Inputs use `nc-input` with labels using `nc-label`.
- Avoid inline `style` attributes except for one-off layout values such as `aspect-ratio`.

### JavaScript

- Vanilla JS only, in `frontend/js/main.js`, loaded by the footer component. No inline scripts and no new libraries.
- Hook behavior through `data-nc-*` attributes (`data-nc-mask`, `data-nc-social`, `data-pix-code`).
- Treat JS as progressive enhancement: the page must still work with the scripts disabled.
- User-facing messages are in pt-BR; identifiers and comments in English.

## Backend and data conventions

- Services expose `nc_` snake_case functions (`nc_get_cart_items`, `nc_add_to_cart`, `nc_search_products`).
- Use PDO with prepared statements for every query. Never concatenate user input into SQL.
- Never open a PDO connection inside a page. New database access belongs in `backend/services/`. (`login.php` and `cadastro.php` still contain inline queries from the first implementation; migrate them to a service when touching that code.)
- Seed data is allowed only inside clearly marked functions such as `nc_seed_products()`. Never scatter invented products, prices or stock values across pages.
- Session keys are namespaced with `nc_`. Do not rename or repurpose them without checking every page that reads them.

### Database schema

- Names are in pt-BR snake_case: `cod_*` for primary keys, `fk_*` for foreign keys.
- Tables: `usuario`, `categoria`, `marca`, `produto`, `produto_variacao`, `historico_preco`, `favorito`, `carrinho`, `item_carrinho`, `pedido`, `item_pedido`.
- Stock lives in `produto_variacao.quantidade_estoque`; product price lives in `produto.preco`.
- Schema changes go through `database/migrations/`; seed data goes through `database/seeds/`. Ask before changing either.

## Checkout flow

```text
pages/carrinho.php → pages/pagamento.php
                       ├── pages/pagamento_pix.php
                       └── pages/pagamento_cartao.php → pages/finalizar_pagamento.php
```

- Payment method, CEP and customer data are kept in `$_SESSION['nc_checkout']`.
- The current checkout is a simulation: it validates the forms, clears the cart on confirmation and never persists card numbers or CVV.
- Do not integrate a real payment provider or store sensitive card data without explicit approval.

## Security (PHP and MySQL)

- Use prepared statements (PDO or MySQLi) for every query. Never concatenate user input into SQL.
- Hash passwords with `password_hash()` and verify with `password_verify()`. Never store plain-text passwords.
- Validate all input on the server and escape all output to prevent XSS.
- Check the user's role on every admin route and action.
- Never persist card numbers, CVV or other sensitive payment data.
- Never commit credentials. Keep database settings out of version control.
- CSRF protection is not implemented yet. Ask before adding state-changing forms that need it, and never assume the current forms are protected.

## Visual identity

Brand feel: urban and sporty. Dark backgrounds, yellow as the energy color. Full details in `docs/IDENTIDADE_VISUAL.md`.

Define colors as CSS variables (overriding Bootstrap's theme where needed). Never hardcode color values in components.

| Token | HEX | Usage |
| --- | --- | --- |
| `brand-yellow` | `#FCB401` | Highlights, icons, calls to action |
| `brand-black` | `#050505` | Navbar, footer, dark surfaces |
| `brand-white` | `#FFFFFF` | Logo, text and contrast |
| `brand-graphite` | `#242424` | Secondary backgrounds, cards |
| `brand-surface` | `#1A1A1A` | Page background |
| `brand-surface-card` | `#1F1F1F` | Raised surfaces |
| `brand-light-card` | `#F2F2F2` | Light content boxes and summaries |
| `brand-yellow-dark` | `#D99500` | Shadows, hover and pressed states |
| `brand-muted` | `#A3A3A3` | Secondary text |
| `brand-border-subtle` | `#333333` | Dividers and subtle borders |
| `brand-success` | `#2E7D32` | Success alerts |
| `brand-error` | `#D32F2F` | Error alerts |

Fonts: **Bangers** for the logo, **Anton** for headings, **Montserrat** for body text and buttons (Bold for buttons). They are loaded through Google Fonts in `frontend/components/head.php` and exposed as `--font-logo`, `--font-heading` and `--font-body`.

## Working rules for the agent

**Always:**

- Implement one feature or screen at a time and keep changes focused.
- Follow the Git workflow described in `docs/GIT_WORKFLOW.md`.
- Explain briefly what you changed and why.
- Verify the page in the browser at mobile and desktop widths, including empty and error states.

**Ask before:**

- Adding or removing dependencies or CDN links.
- Changing the database schema, migrations or SQL scripts.
- Changing authentication, permissions or anything security-related.
- Changing files in `docs/` or `.github/`.
- Deleting files or doing large refactors.
- Changing the checkout flow, session keys or shared components.
- Adding a real payment integration.

**Never:**

- Commit secrets, passwords or local configuration files (`backend/config/database.php`).
- Bypass business rules or permission checks to make something "work".
- Implement out-of-scope features.
- Invent product data, prices or stock values in production code. Use clearly marked seed data only.
- Assume missing requirements. If something is unclear, ask.

## Current state and known gaps

Do not treat the items below as implemented requirements; confirm with the team before working on them:

- The administrative area (`frontend/pages/admin/`) is empty.
- Favorites are not implemented yet.
- Orders are not persisted to the database: checkout only clears the session cart.
- Stock is not decremented after a purchase.
- Checkout is not yet restricted to logged-in users, although the business rule requires it.
- Payment (Pix and card) is a UI simulation; the Pix code is static.
- Social login buttons are placeholders.
- `login.php` and `cadastro.php` still contain inline PDO queries.

## Definition of done

A task is done when:

1. It meets the acceptance criteria of the feature (registration and login work, catalog and search display correctly, product detail shows variations and stock, cart works, checkout simulation completes, admins manage products, stock updates correctly, products are organized by category).
2. It works on mobile and desktop widths.
3. There are no PHP errors or browser console errors.
4. Business rules and permissions are enforced in the PHP/database layer.
5. Empty, loading and error states are handled.
