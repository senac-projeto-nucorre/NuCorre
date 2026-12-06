# Nu Corre

<p align="center">
  <img src="frontend/assets/images/nu_corre_banner.svg.svg" alt="NuCorre — Vista o seu melhor. Corra mais longe." width="820">
</p>

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8.0.16%2B-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?logo=bootstrap&logoColor=white">
  <img alt="XAMPP" src="https://img.shields.io/badge/Ambiente-XAMPP-FB7A24">
  <img alt="Licença" src="https://img.shields.io/badge/licen%C3%A7a-uso%20acad%C3%AAmico-FCB401">
</p>

**Nu Corre** é uma plataforma de e-commerce para uma pequena loja de roupas esportivas que vendia pelo WhatsApp. O projeto centraliza catálogo, variações de tamanho e cor, estoque, carrinho, checkout simulado e relacionamento com clientes em uma experiência digital responsiva, com identidade urbana e esportiva.

> **Projeto acadêmico** — desenvolvido para o curso de **Tecnologias em Sistemas para Internet**. Não é uma loja real: o pagamento é demonstrativo e nenhum dado sensível de cartão é armazenado.

---

## Sumário

- [Visão geral](#visão-geral)
- [Funcionalidades](#funcionalidades)
- [Capturas de tela](#capturas-de-tela)
- [Stack](#stack)
- [Arquitetura](#arquitetura)
- [Estrutura do repositório](#estrutura-do-repositório)
- [Instalação e execução](#instalação-e-execução)
- [Banco de dados](#banco-de-dados)
- [Segurança](#segurança)
- [Identidade visual](#identidade-visual)
- [Documentação](#documentação)
- [Equipe](#equipe)
- [Licença](#licença)

---

## Visão geral

A loja não tinha um canal próprio para organizar produtos, variações, estoque e pedidos. Divulgação, conferência de disponibilidade e fechamento de venda dependiam de conversas manuais no WhatsApp. O Nu Corre transforma esse fluxo em uma vitrine digital com carrinho persistente, checkout simulado e uma área administrativa para produtos e clientes.

| Persona | Necessidades principais |
|---|---|
| Cliente | Encontrar produtos, conferir tamanho/cor/estoque, montar carrinho e finalizar a compra |
| Administrador | Gerenciar produtos, preços, disponibilidade, clientes e histórico de atendimento |
| Funcionário | Apoiar a operação da loja, sem permissão para alterar produtos ou preços |

### Objetivos

- Oferecer uma vitrine digital responsiva com categorias, busca e detalhe de produto.
- Controlar estoque por variação (tamanho + cor).
- Permitir carrinho persistente por conta e checkout simulado com Pix ou cartão.
- Registrar pedidos e baixar estoque de forma transacional.
- Dar ao administrador uma área para produtos e CRM de clientes.
- Manter a identidade visual urbana/esportiva da marca.

---

## Funcionalidades

### Implementado

| Área | O que existe |
|---|---|
| Conta | Cadastro, login por e-mail ou nome, logout, sessão com cookie `HttpOnly`/`SameSite=Lax` |
| Catálogo | Home com carrossel e vitrines, busca textual, filtro por categoria, detalhe com variações |
| Estoque | Estoque por variação (tamanho + cor), validação no servidor e no banco |
| Carrinho | Persistido no MySQL, um por usuário, atualização de quantidade e remoção |
| Checkout | CEP, frete, Pix ou cartão (simulados), registro de pedido pendente |
| Pedidos | `pedido`, `item_pedido`, `pedido_checkout`; preço congelado e baixa de estoque por trigger |
| Admin — clientes | Listagem, busca, filtro, cadastro, edição, status (ativo/inativo/VIP), histórico e pedidos |
| Admin — produtos | Cadastro com variações, foto, preço, status e histórico de preço |
| Segurança | CSRF em todo POST, prepared statements, escape de saída e validação de papel |

### Não implementado (roadmap)

Favoritos, histórico de pedidos do cliente, dashboard administrativo, CRUD de categorias/marcas, gestão de status de pedidos, ajuste de estoque após o cadastro, login social, gateway de pagamento real e envio de e-mail/SMS.

O status detalhado, com critérios de aceite, está em [`docs/REQUISITOS.md`](docs/REQUISITOS.md). O backlog está em [`docs/CRONOGRAMA.md`](docs/CRONOGRAMA.md).

---

## Capturas de tela

| Home (desktop) | Home (mobile) |
|---|---|
| ![Home desktop](docs/assets/screenshots/home-desktop.png) | ![Home mobile](docs/assets/screenshots/home-mobile.png) |

| Catálogo | Produto |
|---|---|
| ![Catálogo](docs/assets/screenshots/catalogo.png) | ![Produto](docs/assets/screenshots/produto.png) |

| Carrinho | Checkout Pix |
|---|---|
| ![Carrinho](docs/assets/screenshots/carrinho-logado.png) | ![Checkout Pix](docs/assets/screenshots/checkout-pix.png) |

| Admin — clientes | Admin — produtos |
|---|---|
| ![Admin clientes](docs/assets/screenshots/admin-clientes.png) | ![Admin produtos](docs/assets/screenshots/admin-produtos.png) |

### Fluxo de compra

![Fluxo de compra](docs/assets/gifs/fluxo-compra.gif)

---

## Stack

| Camada | Tecnologia |
|---|---|
| Front-end | PHP templates, HTML5, CSS3, Bootstrap 5.3.3 (CDN), JavaScript vanilla |
| Back-end | PHP 8.1+, PDO |
| Banco | MySQL 8.0.16+ / MariaDB 10.4+ (InnoDB, utf8mb4) |
| Ambiente local | XAMPP (Apache + MySQL) |
| Build | Não há bundler, npm ou etapa de build |

---

## Arquitetura

```text
Navegador
  ↓
frontend/index.php ou frontend/pages/*.php   (markup + estado da página)
  ↓
backend/services/*.php                        (regras de negócio, sessão, estoque)
  ↓
PDO → MySQL
```

- A conexão é centralizada em `backend/config/connection.php` (`nc_get_pdo()`).
- As regras de negócio ficam em `backend/services/`: catálogo, carrinho/checkout e administração.
- A sessão guarda identidade, papel e token CSRF; o carrinho fica no MySQL.
- A área administrativa usa `backend/services/admin_service.php` e `frontend/pages/admin/`.

Detalhes em [`docs/ARQUITETURA.md`](docs/ARQUITETURA.md) e nos documentos técnicos de [front-end](docs/tecnica/FRONTEND.md), [back-end](docs/tecnica/BACKEND.md) e [banco](docs/tecnica/BANCO_DE_DADOS.md).

---

## Estrutura do repositório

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

---

## Instalação e execução

### Requisitos

- XAMPP com Apache e MySQL
- PHP 8.1+ com `pdo_mysql` e `mbstring`
- MySQL 8.0.16+ ou MariaDB 10.4+
- Navegador moderno

### Passo a passo

1. Copie a pasta do projeto para `C:\xampp\htdocs\NuCorre`.
2. Inicie **Apache** e **MySQL** no XAMPP Control Panel.
3. Importe o banco no phpMyAdmin:
   - instalação nova: importe `database/database.sql`;
   - depois importe `database/migrations/003_admin_crm.sql` (tabelas do CRM);
   - se já existe o banco original, importe apenas `002_integracao_xampp.sql` e `003_admin_crm.sql`, **sem** reimportar `database.sql`.
4. Se necessário, copie `backend/config/database.example.php` para `backend/config/database.php` e ajuste host, porta, banco, usuário e senha.
5. Abra `http://localhost/NuCorre/`.
6. Cadastre uma conta pela interface ou use uma conta de teste local fornecida pela equipe.

> Não use Live Server: o projeto depende de PHP no Apache.

Roteiro completo e solução de problemas: [`docs/SETUP_XAMPP.md`](docs/SETUP_XAMPP.md) e [`docs/ADMIN_XAMPP.md`](docs/ADMIN_XAMPP.md).

---

## Banco de dados

O banco `nu_corre` possui **18 tabelas**: `usuario`, `categoria`, `marca`, `produto`, `produto_variacao`, `historico_preco`, `secao_home`, `secao_home_produto`, `banner`, `favorito`, `carrinho`, `item_carrinho`, `pedido`, `item_pedido`, `checkout_carrinho`, `pedido_checkout`, `crm_cliente` e `crm_historico`.

- Estoque em `produto_variacao.quantidade_estoque`.
- Preço de compra congelado em `item_pedido.preco_unitario`.
- Exclusão de produto é lógica (`produto.ativo = false`).
- Triggers validam administrador, registram histórico de preço, validam estoque, baixam e devolvem estoque.

Artefatos:

- [Dicionário de dados](docs/banco/DICIONARIO_DE_DADOS.md)
- [MER](docs/banco/MER.md) e [DER em SVG](docs/banco/DER.svg)
- [Diagrama MySQL em PDF](docs/banco/DIAGRAMA_MYSQL.pdf)
- [Mapa dos scripts SQL](docs/banco/SCRIPTS_SQL.md) e [dump/restauração](docs/banco/DUMP_E_RESTAURACAO.md)

![DER](docs/banco/DER.png)

---

## Segurança

- PDO com prepared statements.
- `password_hash()` / `password_verify()`.
- CSRF em todos os POST.
- Escape de saída com `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Validação de papel no servidor (`nc_admin_require()`).
- Upload de imagem limitado a JPG/PNG/WebP, 5 MB e 6000 px por lado.
- Nenhum número de cartão, CVV ou validade é persistido.
- `backend/config/database.php` é local e não deve ser versionado.

---

## Identidade visual

Estética urbana/esportiva: preto profundo, amarelo de energia e branco de contraste.

| Token | HEX | Aplicação |
|---|---|---|
| Amarelo Corre | `#FCB401` | Destaques, botões e ícones |
| Preto | `#050505` | Fundo principal |
| Branco | `#FFFFFF` | Texto e contraste |
| Cinza Grafite | `#242424` | Cards e superfícies |
| Amarelo Escuro | `#D99500` | Hover e variações |

Tipografia: **Bangers** (marca), **Anton** (títulos), **Montserrat** (textos e botões).

O guia completo está em [`docs/IDENTIDADE_VISUAL.md`](docs/IDENTIDADE_VISUAL.md) e no [PDF do guia de design](docs/artefatos/NuCorre_Guia_de_Design_e_Identidade_Visual.pdf).

---

## Documentação

| Documento | Conteúdo |
|---|---|
| [Índice da documentação](docs/README.md) | Mapa de todos os documentos e da rubrica |
| [Escopo do projeto](docs/PROJECT_DEFINITION.md) | Visão, problema, público e escopo |
| [Requisitos](docs/REQUISITOS.md) | RF, RNF, RN e rastreabilidade |
| [Cronograma](docs/CRONOGRAMA.md) | Linha do tempo, Gantt e backlog |
| [Arquitetura](docs/ARQUITETURA.md) | Fluxo e camadas do sistema |
| [Front-end](docs/tecnica/FRONTEND.md) | Componentes, páginas e JavaScript |
| [Back-end](docs/tecnica/BACKEND.md) | Serviços, sessão, CSRF e checkout |
| [Banco de dados](docs/tecnica/BANCO_DE_DADOS.md) | Modelo, triggers e integridade |
| [Dicionário de dados](docs/banco/DICIONARIO_DE_DADOS.md) | Todas as tabelas e colunas |
| [Setup XAMPP](docs/SETUP_XAMPP.md) | Instalação e testes manuais |
| [Administração](docs/ADMIN_XAMPP.md) | CRM e cadastro de produtos |
| [AGENTS.md](AGENTS.md) | PRD, documento técnico e backlog para agentes |

---

## Equipe

| Nome | GitHub | Responsabilidade |
|---|---|---|
| Matheus Gomes Galvão | [Gomes4534](https://github.com/Gomes4534) | Gestão e design |
| Gabriel Silva Santos | [SANT0XX](https://github.com/SANT0XX) | Back-end |
| Vitor Silva Costa | [VitorCosta2808](https://github.com/VitorCosta2808) | Front-end |

- Repositório: <https://github.com/senac-projeto-nucorre/NuCorre>
- Organização: <https://github.com/senac-projeto-nucorre>
- Figma: <https://www.figma.com/design/ZG4zLBUuGAgN3VFK4qVqpQ/Projeto-Integrador---Nu-Corre>
- Board: <https://trello.com/b/iv0gL6Y7>

---

## Licença

Projeto de **uso acadêmico**, desenvolvido como atividade do curso de Tecnologias em Sistemas para Internet. Uso comercial, redistribuição como produto ou implantação em produção exigem autorização da equipe e revisão de segurança.

---

**Nu Corre — Encontre seu ritmo.**
