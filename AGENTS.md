# AGENTS.md

Instructions for AI coding agents working on this repository. Read this file fully before making any change.

## Project overview

**Nu Corre** is an e-commerce web platform for a small sportswear store that used to sell only through WhatsApp. The goal is to organize products, stock and orders, and to give customers a practical buying experience.

- **Users:** customers (people interested in sportswear) and store staff (administrators and employees).
- **Usage:** desktop and mobile browsers. The interface must be responsive.
- **Language:** the user interface is in Brazilian Portuguese (pt-BR). Code, comments, commit messages and technical documentation are in English.

## Tech stack

- **Frontend:** HTML, CSS and Bootstrap
- **Backend:** PHP
- **Database:** MySQL
- **Local environment:** XAMPP (see `docs/SETUP_XAMPP.md`)

Do not introduce new frameworks, libraries or build tools without asking first.

## Repository structure

```text
frontend/   → interface and pages (HTML/CSS/Bootstrap); assets in frontend/assets/
backend/    → business rules and data access (PHP)
database/   → SQL scripts
docs/       → project documentation
.github/    → repository governance
index.php   → application entry point
```

Keep these responsibilities separated. **Never mix HTML, SQL queries, business rules and styles in the same file.** The structure may evolve during the course, so check `docs/ARQUITETURA.md` before creating new folders.

## Documentation (read before implementing)

- `docs/PROJECT_DEFINITION.md`: team, application definition, initial features and database entities.
- `docs/ARQUITETURA.md`: folder responsibilities and the flow between interface, PHP and MySQL.
- `docs/IDENTIDADE_VISUAL.md`: full visual identity (logo, palette, typography).
- `docs/GIT_WORKFLOW.md`: branch and commit workflow. Follow it.
- `docs/SETUP_XAMPP.md`: how to run the project locally.

If this file conflicts with those documents, stop and ask instead of guessing.

## Running the project

The project runs on XAMPP (Apache + MySQL). Follow `docs/SETUP_XAMPP.md` to start the services and import the SQL scripts from `database/`.

There is no automated test suite yet. Test changes manually in the browser, on both mobile and desktop widths, before considering a task finished.

## Scope

### In scope

- User registration and login
- Product catalog with categories and brands
- Favorites
- Shopping cart
- Stock management and price updates
- Administrative area

### Out of scope (do not build)

- Native mobile app
- Own delivery system or carrier integrations
- Phone support features
- AI-based recommendation system

Do not add features outside this scope without explicit approval.

## Business rules

Enforce these rules in the **PHP/database layer**, not only in the interface:

1. Only administrators can create, edit or delete products and change prices.
2. Products with no stock cannot be added to the cart or purchased.
3. A user must have an account and be logged in to use certain features (favorites, checkout).
4. Stock must be updated correctly whenever an order is placed or an admin changes it.

## Code conventions

- Code, comments, variable names and commit messages are in English. User-facing text is in pt-BR.
- One responsibility per file. Keep files small and reusable.
- Use clear, descriptive names. Avoid abbreviations.
- Prefer simple solutions. This is a small project with a small team.
- Do not leave dead code, unused imports or commented-out blocks.
- Handle loading, empty and error states on every screen that shows data.
- Follow accessibility basics: semantic HTML, alt text on images, sufficient contrast, keyboard navigation.

### Security (PHP and MySQL)

- Use prepared statements (PDO or MySQLi) for every query. Never concatenate user input into SQL.
- Hash passwords with `password_hash()` and verify with `password_verify()`. Never store plain-text passwords.
- Validate all input on the server and escape all output to prevent XSS.
- Check the user's role on every admin route and action.
- Never commit credentials. Keep database settings out of version control.

## Visual identity

Brand feel: urban and sporty. Dark backgrounds, yellow as the energy color. Full details in `docs/IDENTIDADE_VISUAL.md`.

Define colors as CSS variables (overriding Bootstrap's theme where needed). Never hardcode color values in components.

| Token | HEX | Usage |
| --- | --- | --- |
| `brand-yellow` | `#FCB401` | Highlights, icons, calls to action |
| `brand-black` | `#050505` | Main background and main text |
| `brand-white` | `#FFFFFF` | Logo, text and contrast |
| `brand-graphite` | `#242424` | Secondary backgrounds, cards |
| `brand-yellow-dark` | `#D99500` | Shadows, hover and pressed states |

Fonts: **Bangers** for the logo, **Anton** for headings, **Montserrat** for body text and buttons (Bold for buttons).

## Working rules for the agent

**Always:**

- Implement one feature or screen at a time and keep changes focused.
- Follow the Git workflow described in `docs/GIT_WORKFLOW.md`.
- Explain briefly what you changed and why.

**Ask before:**

- Adding or removing dependencies.
- Changing the database schema or SQL scripts.
- Changing authentication, permissions or anything security-related.
- Changing files in `docs/` or `.github/`.
- Deleting files or doing large refactors.

**Never:**

- Commit secrets, passwords or local configuration files.
- Bypass business rules or permission checks to make something "work".
- Implement out-of-scope features.
- Invent product data, prices or stock values in production code. Use clearly marked seed data only.
- Assume missing requirements. If something is unclear, ask.

## Definition of done

A task is done when:

1. It meets the acceptance criteria of the feature (registration and login work, products display correctly, cart works, admins manage products, stock updates correctly, products are organized by category).
2. It works on mobile and desktop widths.
3. There are no PHP errors or browser console errors.
4. Business rules and permissions are enforced in the PHP/database layer.