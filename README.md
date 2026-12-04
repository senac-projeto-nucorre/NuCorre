# No Corre

**No Corre** é uma plataforma de vendas online desenvolvida para uma loja de roupas esportivas, com o objetivo de transformar um modelo de vendas realizado principalmente por WhatsApp em uma experiência de compra digital mais organizada, prática e acessível.

O projeto busca facilitar tanto a **gestão da loja** quanto a **experiência de compra dos clientes**, oferecendo recursos para gerenciamento de produtos, estoque, pedidos e usuários.

---

## Sobre o Projeto

A ideia surgiu a partir da necessidade de uma pequena loja de roupas esportivas de expandir suas vendas para o ambiente digital.

Atualmente, processos como divulgação, comunicação com clientes, organização de produtos e controle de estoque podem ser difíceis de administrar manualmente. O **No Corre** foi pensado para centralizar essas atividades em uma única plataforma.

### Objetivos

* Criar uma loja virtual de roupas esportivas.
* Facilitar a visualização e compra dos produtos.
* Organizar produtos por categorias e marcas.
* Facilitar o gerenciamento do estoque.
* Centralizar o gerenciamento de pedidos.
* Oferecer uma área administrativa para a loja.

---

## Público-Alvo

O sistema possui dois principais perfis de usuários:

### Administrador

Empreendedores e responsáveis pela loja que precisam de uma plataforma para:

* Cadastrar e gerenciar produtos.
* Controlar o estoque.
* Atualizar preços.
* Organizar categorias e marcas.
* Gerenciar pedidos e clientes.

### Cliente

Pessoas interessadas em roupas e produtos esportivos que procuram:

* Produtos de boa qualidade.
* Preços acessíveis.
* Facilidade para encontrar produtos.
* Uma experiência de compra simples e prática.

---

## Funcionalidades

### Cliente

* Cadastro e login.
* Catálogo de produtos.
* Visualização de detalhes dos produtos.
* Organização por categorias.
* Filtro por marcas.
* Sistema de favoritos.
* Carrinho de compras.
* Gerenciamento do carrinho.
* Visualização de pedidos.

### Administrador

* Login administrativo.
* Dashboard.
* Cadastro de produtos.
* Edição de produtos.
* Exclusão lógica de produtos.
* Controle de estoque.
* Atualização de preços.
* Gerenciamento de categorias.
* Gerenciamento de marcas.
* Gerenciamento de pedidos.
* Gerenciamento de clientes.

---

## Banco de Dados

O sistema utiliza uma estrutura de banco de dados relacional para organizar as principais informações da plataforma.

### Principais entidades

* **Usuários**
* **Produtos**
* **Categorias**
* **Marcas**
* **Pedidos**
* **Estoque**
* **Favoritos**
* **Carrinho**

### Relacionamentos principais

```text
Categoria
    │
    └── N Produtos

Marca
    │
    └── N Produtos

Usuário
    │
    ├── N Pedidos
    ├── N Favoritos
    └── 1 Carrinho

Pedido
    │
    └── N Produtos
```

---

## Regras de Negócio

* Apenas administradores podem cadastrar, editar ou gerenciar produtos.
* Produtos sem estoque não podem ser adicionados à compra.
* O estoque deve ser atualizado conforme as operações realizadas.
* Usuários precisam possuir uma conta para acessar funcionalidades específicas.
* Produtos podem ser desativados sem necessariamente serem removidos do banco de dados.

---

## Tecnologias

As tecnologias utilizadas no projeto incluem:

* **HTML5** — estrutura das páginas.
* **CSS3** — estilização e responsividade.
* **JavaScript** — interações e funcionalidades do frontend.
* **PHP** — desenvolvimento do backend.
* **MySQL** — banco de dados relacional.

> A stack pode ser atualizada conforme o desenvolvimento do projeto.

---

## Identidade Visual

A identidade visual do **No Corre** utiliza uma estética urbana e esportiva.

### Paleta de cores

| Cor            | HEX       |
| -------------- | --------- |
| Amarelo Corre  | `#FCB401` |
| Preto          | `#050505` |
| Branco         | `#FFFFFF` |
| Cinza Grafite  | `#242424` |
| Amarelo Escuro | `#D99500` |

### Combinação principal

**Preto + Amarelo + Branco**

A combinação busca transmitir energia, movimento e uma identidade relacionada ao universo esportivo e streetwear.

---

## 📱 Responsividade

A plataforma foi planejada para funcionar em diferentes tamanhos de tela, proporcionando uma experiência adequada em:

* 💻 Desktop
* 📱 Smartphones

---

## Status do Projeto

🟡 **Em desenvolvimento**

O projeto está sendo desenvolvido e novas funcionalidades podem ser adicionadas ao longo das etapas.

---

## Resultado Esperado

O **No Corre** busca proporcionar uma experiência de compra online mais simples para os clientes e uma gestão mais organizada para os responsáveis pela loja, reduzindo a dependência de processos manuais e centralizando as principais operações em uma única plataforma.

---

## Projeto Acadêmico

Projeto desenvolvido como parte das atividades acadêmicas do curso de **Tecnologias em Sistemas para Internet**.

**No Corre — Encontre seu ritmo.**

## Integração local com XAMPP

Consulte [docs/SETUP_XAMPP.md](docs/SETUP_XAMPP.md) para instalação, migração do banco original e roteiro de testes.

## Atualização do front-end (04/12/2026)

Esta versão incorpora o novo front-end ao back-end persistente. Se já instalou a integração anterior, mantenha seu banco `nu_corre` e apenas substitua os arquivos, preservando a configuração local. Veja [docs/SETUP_XAMPP.md](docs/SETUP_XAMPP.md).