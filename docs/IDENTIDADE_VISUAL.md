# Guia de Design e Identidade Visual — Nu Corre

> Documento de referência visual do projeto. Traduz as decisões do Figma para o front-end e mantém a marca consistente.
> **Última revisão:** 06/12/2026 · Versão em PDF: [`artefatos/NuCorre_Guia_de_Design_e_Identidade_Visual.pdf`](artefatos/NuCorre_Guia_de_Design_e_Identidade_Visual.pdf)

---

## 1. Conceito

A identidade do **Nu Corre** é **urbana e esportiva**. A marca fala de movimento, velocidade e energia de rua, sem perder a clareza de uma loja digital.

**Palavras-chave:** energia, corrida, streetwear, atitude, contraste.

**Tom de voz:** direto, motivador e curto.

- **ENCONTRE SEU RITMO.**
- **CONFIRA OS PRODUTOS →**
- **VISTA O SEU MELHOR. CORRA MAIS LONGE.**

---

## 2. Marca

### Wordmark

Não existe um arquivo vetorial oficial de logo. A marca é aplicada como **wordmark textual “NUCORRE”**, em caixa alta, na fonte **Bangers**, na cor amarela `#FCB401`, com leve inclinação e aparência de pincel/graffiti.

```text
NUCORRE
```

Uso no site: cabeçalho (navbar) e rodapé, sempre sobre fundo preto. O texto alternativo e o título das páginas usam “NuCorre” para leitura por leitores de tela.

### Área de proteção

- Margem mínima ao redor do wordmark: equivalente à altura da letra “N”.
- Não aplicar sombra, contorno ou gradiente.
- Não alterar a inclinação, a fonte ou a cor fora da paleta.

### Aplicações

| Fundo | Wordmark | Contraste |
|---|---|---|
| Preto `#050505` | Amarelo `#FCB401` | Alto — uso principal |
| Amarelo `#FCB401` | Preto `#050505` | Alto — uso em faixas |
| Branco `#FFFFFF` | Preto `#050505` | Alto — uso pontual |

---

## 3. Paleta de cores

| Token | HEX | Uso |
|---|---|---|
| Amarelo Corre | `#FCB401` | Cor de destaque, botões principais, ícones, títulos e marca |
| Preto | `#050505` | Fundo principal das páginas |
| Branco | `#FFFFFF` | Texto e contraste sobre fundos escuros |
| Cinza Grafite | `#242424` | Cards, painéis e superfícies |
| Grafite Painel | `#353438` | Painéis e divisores |
| Superfície | `#1A1A1A` | Fundo de cards e seções |
| Card | `#1F1F1F` | Cards de produto e blocos |
| Card claro | `#F2F2F2` | Blocos de contraste (checkout) |
| Amarelo Escuro | `#D99500` | Hover, sombras e variações |
| Texto suave | `#A3A3A3` | Textos secundários |
| Borda sutil | `#333333` | Divisores e contornos |
| Sucesso | `#2E7D32` | Feedback positivo |
| Erro | `#D32F2F` | Feedback de erro |

**Combinação principal:** `#050505` + `#FCB401` + `#FFFFFF`.

O amarelo é a energia da marca; o preto dá o aspecto urbano; o branco garante legibilidade.

### Contraste e acessibilidade

- Texto branco sobre preto e texto preto sobre amarelo atendem a contraste alto.
- Evite texto amarelo pequeno sobre branco.
- O amarelo não deve ser o único indicador de estado: use também texto e ícone.

---

## 4. Tipografia

| Uso | Fonte | Peso | Observação |
|---|---|---|---|
| Marca / wordmark | Bangers | Regular | Caixa alta, inclinada |
| Títulos e chamadas | Anton | Regular | Caixa alta, sem espaçamento extra |
| Textos corridos | Montserrat | Regular | Legibilidade |
| Botões e interface | Montserrat | Bold | Caixa alta |

### Hierarquia

| Elemento | Fonte | Tamanho |
|---|---|---|
| Logo | Bangers | Variável (navbar/rodapé) |
| H1 | Anton | 70 px |
| H2 | Anton | 44 px |
| H3 | Anton | 36 px |
| Parágrafo | Montserrat | 24 px |
| Botões | Montserrat Bold | 18 px |
| Textos menores | Montserrat | 14 px |

As fontes são carregadas por CDN do Google Fonts. Em caso de falha, a interface cai para fontes do sistema.

---

## 5. Componentes

Componentes definidos no Figma e implementados no front-end:

- [x] Navbar (logo, navegação, conta, carrinho)
- [x] Botão principal (amarelo, texto escuro)
- [x] Botão secundário (contorno/escuro)
- [x] Input e select
- [x] Card de produto
- [x] Badge/estado
- [x] Alerta de sucesso
- [x] Alerta de erro
- [x] Carrossel da home
- [x] Resumo da compra
- [x] Layout administrativo

### Botões

| Tipo | Aparência | Uso |
|---|---|---|
| Primário | Fundo amarelo `#FCB401`, texto preto | Ação principal |
| Secundário | Fundo escuro com texto amarelo/branco | Ação alternativa |
| Perigo | Vermelho `#D32F2F` | Remover/excluir |

### Cards

- Fundo `#1F1F1F`, borda sutil, cantos arredondados.
- Imagem com proporção 1:1 no catálogo.
- Preço em amarelo; nome em branco.

### Espaçamento

Base de **8 px**. Escala usada: 8, 16, 24, 32, 48 e 64 px. Seções da home usam `py-4`/`py-lg-5`.

### Bordas e sombras

- Raio padrão: 8 a 12 px.
- Sombras discretas; o contraste vem das cores, não de sombra pesada.

---

## 6. Iconografia

- Ícones lineares, traço médio, cor amarela ou branca.
- Ícones usados: conta, carrinho, busca, setas e fechar.
- Todo ícone interativo tem rótulo acessível (`aria-label`).

---

## 7. Layout e responsividade

| Faixa | Comportamento |
|---|---|
| Desktop (≥ 1200 px) | Grid de 3 a 4 colunas, navbar completa |
| Tablet (768–1199 px) | Grid de 2 colunas, navbar adaptada |
| Mobile (< 768 px) | 1 coluna, navegação compacta, botões em largura total |

Princípios:

- Mobile first na leitura e no toque (alvos ≥ 44 px).
- Nunca esconder informação essencial de preço ou estoque.
- Estados vazios têm mensagem e ação clara.

---

## 8. Estados e feedbacks

| Estado | Tratamento |
|---|---|
| Sucesso | Alerta verde com texto curto |
| Erro | Alerta vermelho com instrução de correção |
| Vazio | Texto explicativo + ação (ex.: voltar ao catálogo) |
| Carregamento | Botão desabilitado com texto de ação em andamento |

---

## 9. Aplicações reais

| Tela | Referência |
|---|---|
| Home desktop | [`assets/screenshots/home-desktop.png`](assets/screenshots/home-desktop.png) |
| Home mobile | [`assets/screenshots/home-mobile.png`](assets/screenshots/home-mobile.png) |
| Catálogo | [`assets/screenshots/catalogo.png`](assets/screenshots/catalogo.png) |
| Produto | [`assets/screenshots/produto.png`](assets/screenshots/produto.png) |
| Carrinho | [`assets/screenshots/carrinho-logado.png`](assets/screenshots/carrinho-logado.png) |
| Checkout Pix | [`assets/screenshots/checkout-pix.png`](assets/screenshots/checkout-pix.png) |
| Admin — clientes | [`assets/screenshots/admin-clientes.png`](assets/screenshots/admin-clientes.png) |
| Admin — produtos | [`assets/screenshots/admin-produtos.png`](assets/screenshots/admin-produtos.png) |

Protótipo no Figma: <https://www.figma.com/design/ZG4zLBUuGAgN3VFK4qVqpQ/Projeto-Integrador---Nu-Corre>

---

## 10. O que evitar

- Usar a marca em cores fora da paleta.
- Texto longo em Amarelo Corre sobre fundo claro.
- Múltiplos botões primários competindo na mesma tela.
- Imagens de produto fora de proporção ou sem `alt`.
- Prometer funcionalidades que não existem na interface.
