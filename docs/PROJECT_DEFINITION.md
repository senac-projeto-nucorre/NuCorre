# Definição do Projeto — Nu Corre

> Documento de escopo do projeto. Serve para alinhar problema, público, objetivos, limites e entregas antes e durante o desenvolvimento.

**Última revisão:** 06/12/2026
**Data de entrega:** 04/12/2026

---

## 1. Identificação

| Item | Descrição |
|---|---|
| Projeto | Nu Corre (NuCorre) |
| Segmento | E-commerce de roupas e artigos esportivos |
| Tipo | Projeto integrador acadêmico |
| Curso | Tecnologias em Sistemas para Internet |
| Equipe | Quarteto Codástico |
| Repositório | <https://github.com/senac-projeto-nucorre/NuCorre> |

### Equipe

| Nome | GitHub | Responsabilidade |
|---|---|---|
| Matheus Gomes Galvão | [Gomes4534](https://github.com/Gomes4534) | Gestão de projeto e design |
| Gabriel Silva Santos | [SANT0XX](https://github.com/SANT0XX) | Back-end e banco de dados |
| Vitor Silva Costa | [VitorCosta2808](https://github.com/VitorCosta2808) | Front-end |

---

## 2. Problema

Uma pequena loja de roupas esportivas realizava suas vendas pelo WhatsApp. Divulgação, conferência de disponibilidade, negociação e fechamento dependiam de conversas manuais. Isso dificultava:

- organizar produtos, tamanhos, cores e estoque;
- confirmar disponibilidade antes de prometer uma venda;
- registrar pedidos e acompanhar o histórico do cliente;
- dar ao cliente uma experiência de compra prática e confiável.

---

## 3. Solução proposta

Uma plataforma web própria que centraliza catálogo, estoque por variação, carrinho, checkout simulado e relacionamento com clientes. O cliente navega, confere tamanho/cor/estoque e finaliza o pedido. O administrador gerencia produtos, preços, disponibilidade e clientes em um painel próprio.

---

## 4. Público-alvo

| Persona | Necessidades |
|---|---|
| Cliente | Encontrar produtos, conferir variações e estoque, montar carrinho e finalizar a compra |
| Administrador | Cadastrar e editar produtos, acompanhar clientes e pedidos, registrar atendimento |
| Funcionário | Apoiar a operação, sem permissão para alterar produtos ou preços |
| Visitante | Conhecer a loja e o catálogo antes de criar conta |

---

## 5. Objetivos

### Objetivo geral

Criar uma vitrine digital responsiva com carrinho persistente, checkout simulado e painel administrativo, reduzindo a dependência de processos manuais.

### Objetivos específicos

- Modelar um banco relacional com produtos, variações, estoque e pedidos.
- Implementar autenticação e controle de acesso por papel.
- Controlar estoque de forma transacional, com baixa automática na venda.
- Persistir o carrinho por conta, e não apenas na sessão.
- Oferecer um CRM simples de clientes com histórico de atendimento.
- Manter uma identidade visual urbana e esportiva coerente.

### Métricas de sucesso

- O cliente navega, escolhe a variação e finaliza um pedido simulado sem erro.
- O estoque é validado no servidor e atualizado após o pedido.
- O administrador cadastra/edita produto e consulta clientes.
- A interface funciona em desktop e mobile.
- Nenhum dado sensível de cartão é persistido.

---

## 6. Escopo

### Implementado nesta entrega

| Área | Entrega |
|---|---|
| Conta | Cadastro, login, logout, sessão segura e CSRF |
| Catálogo | Home, busca, filtro por categoria, detalhe de produto e relacionados |
| Estoque | Variações de tamanho/cor com quantidade e validação |
| Carrinho | Persistido no MySQL, um por usuário, com atualização e remoção |
| Checkout | CEP, frete, Pix e cartão simulados, pedido pendente |
| Pedidos | Cabeçalho, itens, checkout, preço congelado e baixa de estoque |
| Admin — clientes | Listagem, busca, filtro, cadastro, edição, status, histórico e pedidos |
| Admin — produtos | Cadastro com variações, foto, preço, status e histórico de preço |

### Fora do escopo

- Aplicativo mobile nativo.
- Sistema próprio de entrega ou integração com transportadoras.
- Atendimento telefônico.
- Recomendação por IA.
- Gateway de pagamento real, processamento de cartão ou provedor Pix.
- Envio transacional de e-mail/SMS.
- Qualquer funcionalidade não aprovada pela equipe.

### Roadmap (não implementado)

1. Favoritos do cliente.
2. Histórico de pedidos do cliente.
3. Dashboard administrativo com indicadores.
4. CRUD de categorias e marcas.
5. Gestão de status de pedidos.
6. Ajuste de estoque pela área administrativa.
7. Testes automatizados e pipeline de CI.
8. Gateway de pagamento real (somente com aprovação).

---

## 7. Entregas do projeto

| Entrega | Formato |
|---|---|
| Aplicação web | Código PHP/CSS/JS + banco MySQL |
| Documentação | Markdown em `docs/` |
| Escopo | PDF |
| Cronograma | XLSX |
| Design Guide / Identidade Visual | PDF |
| Modelo e dicionário do banco | Markdown, SVG, PNG e PDF |
| Demonstração visual | Screenshots e GIF |

---

## 8. Premissas e restrições

- Projeto acadêmico, executado localmente no XAMPP.
- Sem orçamento para serviços pagos ou gateways.
- Pagamento apenas demonstrativo.
- Banco oficial mantido pela equipe com scripts externos; o repositório contém a base e as migrations.
- A instalação nova exige o script base e a migration `003_admin_crm.sql`.
- Não há suíte de testes automatizados; a validação é manual e documentada.

---

## 9. Riscos

| Risco | Impacto | Mitigação |
|---|---|---|
| Hash antigo dos usuários de seed | Não permite login | Criar conta pela interface ou usar script local de teste |
| Script base sem tabelas do CRM | Admin não funciona em instalação nova | Importar `003_admin_crm.sql` |
| Ausência de gateway real | Checkout só simula | Documentado como simulação acadêmica |
| Dados de cartão | Risco de privacidade | Nenhum dado sensível é persistido |
| Dependência de CDN (Bootstrap) | Layout sem internet | Documentado; pode ser servido localmente no futuro |

---

## 10. Links

- Figma: <https://www.figma.com/design/ZG4zLBUuGAgN3VFK4qVqpQ/Projeto-Integrador---Nu-Corre>
- Board: <https://trello.com/b/iv0gL6Y7>
- Organização: <https://github.com/senac-projeto-nucorre>
- Repositório: <https://github.com/senac-projeto-nucorre/NuCorre>
- Requisitos: [REQUISITOS.md](REQUISITOS.md)
- Cronograma: [CRONOGRAMA.md](CRONOGRAMA.md)
