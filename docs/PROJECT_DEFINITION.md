# Definição do Projeto

## Para que serve

Este arquivo concentra as informações que definem o projeto antes do desenvolvimento começar. Ele evita decisões soltas em mensagens, protege o escopo e ajuda a equipe a manter o mesmo entendimento sobre a solução.

## Equipe

**Nome da equipe:**

Quarteto codástico

**Integrantes:**

| Nome | GitHub | Responsabilidade |
|---|---|---|
| Matheus Gomes Galvão | Gomes4534 | Project Management Lead e Design lead
| Gabriel Silva Santos | SANT0XX | Back-end Lead
| Vitor Silva Costa | VitorCosta2808 | Front-end Lead
|---|---|---|
|  Vitor  | Desenvolvimento: programação do sistema 
|  Matheus  | Design: criação das interfaces e da identidade visual 
|  Gabriel  | Banco de dados: modelagem e manutenção do banco 
|  Matheus  | Gestão: acompanhamento de tarefas e prazos 

## Aplicação

**Nome:** Nu Corre

**Segmento:** E-commerce de roupas esportivas

**Problema:** Uma pequena loja de roupas esportivas realizava suas vendas pelo WhatsApp e quer expandir para o ambiente digital. Hoje há dificuldade para organizar produtos, pedidos e estoque, e para oferecer aos clientes uma experiência de compra prática.

**Público-alvo:** Pessoas interessadas em roupas e produtos esportivos (clientes), além dos administradores e funcionários responsáveis pelo gerenciamento da loja.

**Objetivo:** Desenvolver uma plataforma de vendas online que permita organizar produtos, estoque e pedidos e facilitar o processo de compra dos clientes.

## Funcionalidades iniciais

- Cadastro e login de usuários.
- Catálogo de produtos organizado por categorias.
- Carrinho de compras.
- Favoritos.
- Área administrativa para gerenciamento de usuários.

## Funcionalidades a serem implementadas

- Controle de estoque e atualização de preços.
- Área administrativa para gerenciamento de produtos.
- Versão mobile.
- Sistema de troca de produtos.

## Entidades iniciais do banco

1. Usuário
2. Categoria
4. Produto
5. Favorito
6. Carrinho / Item do carrinho

**Relacionamento esperado:**

```text
CATEGORIA (1) -------- (N) PRODUTO
USUARIO (1) ---------- (N) FAVORITO (N) -------- (1) PRODUTO
USUARIO (1) ---------- (N) CARRINHO_ITEM (N) --- (1) PRODUTO
```

## Links

- Figma: https://www.figma.com/design/ZG4zLBUuGAgN3VFK4qVqpQ/Projeto-Integrador---Nu-Corre?node-id=43-35&p=f&t=pQOGYbSd5CFHMtY8-0
- Board: https://trello.com/b/iv0gL6Y7
- Organization: https://github.com/senac-projeto-nucorre
- Repositório: https://github.com/senac-projeto-nucorre/NuCorre
