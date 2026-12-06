# Cronograma do Projeto — Nu Corre

> Linha do tempo real do projeto, com base no histórico do Git, e backlog de continuidade.
> **Período:** 04/09/2026 a 04/12/2026 · **Entrega:** 04/12/2026

A versão em planilha está em [`artefatos/NuCorre_Cronograma_do_Projeto.xlsx`](artefatos/NuCorre_Cronograma_do_Projeto.xlsx).

---

## 1. Fases do projeto

| Fase | Período | Entregas principais | Responsável |
|---|---|---|---|
| F1 — Descoberta e definição | 04/09 a 27/09/2026 | Primeiro commit, registro do Project Exchange, escopo inicial | Equipe / Matheus |
| F2 — Estrutura e documentação base | 28/09 a 16/11/2026 | README, AGENTS.md, definição do projeto e identidade visual inicial | Equipe / Matheus |
| F3 — Banco de dados | 15/11 a 01/12/2026 | Modelagem, schema, seeds, migrations e testes de integração | Gabriel |
| F4 — Front-end | 13/11 a 30/11/2026 | Home, catálogo, produto, carrinho e componentes visuais | Vitor |
| F5 — Back-end e integração | 01/12 a 04/12/2026 | Serviços, sessão, CSRF, carrinho persistente e checkout | Gabriel |
| F6 — Área administrativa | 04/12/2026 | CRM de clientes, cadastro de produtos e migration 003 | Gabriel |
| F7 — Integração final e acabamento | 04/12/2026 | Ajustes visuais, imagens do carrossel e integração completa | Equipe |
| F8 — Documentação final | 04/12 a 06/12/2026 | Requisitos, artefatos, diagramas, screenshots e PDFs/XLSX | Equipe |

---

## 2. Linha do tempo (commits)

| Data | Marco | Evidência (commit) |
|---|---|---|
| 04/09/2026 | Início do repositório | `primeiro commit` |
| 27/09/2026 | Registro da troca de projetos | `feat: implementação do registro do Project Exchange.` |
| 28/09/2026 | README e organização de pastas | `Feat: Atualização de algumas pastas e criação do README.` |
| 13/11/2026 | Primeira página do site | `Primeira pagina NuCorre` |
| 15/11/2026 | Criação do banco de dados | `Feat: Criação do banco de dados.` |
| 16/11/2026 | AGENTS.md e definição inicial | `feat: Criação do arquivo "AGENTS.md"` / `Defição inicial do projeto...` |
| 25/11/2026 | Imagens e assets | `Imagens` |
| 27/11/2026 | Front-end | `Frontend` |
| 28/11/2026 | Identidade visual e escopo finais | `feat: Definição final dos arquivos IDENTIDADE_VISUAL.md e PROJECT_DEFINITION.md` |
| 30/11/2026 | AGENTS.md atualizado | `Agent atualizado` |
| 01/12/2026 | Database, schemas e seeds | `feat. atualização database` / `ficticios` / `schemas` |
| 04/12/2026 | Front-end atualizado | `Frontend atualizado` |
| 04/12/2026 | Back-end, banco e README | `feat. Banco, backend e readme atualizados.` |
| 04/12/2026 | Navegação e redirecionamento admin | `feat: adiciona navegacao e redirecionamento administrativo` |
| 04/12/2026 | Integração MySQL e CRM | `feat: integração completa com MySQL e painel administrativo CRM` |
| 04/12/2026 | Imagens do carrossel | `Imagens do carrossel atualizado` |
| 06/12/2026 | Documentação final e artefatos | Esta entrega |

---

## 3. Gantt simplificado

Legenda: `█` execução · `◆` marco

| Atividade | Set | Out | Nov | Dez |
|---|---|---|---|---|
| Descoberta e definição | █ | | | |
| Project Exchange | ◆ | | | |
| Estrutura e README | █ | | | |
| Identidade visual | | | █ | |
| Modelagem do banco | | | █ | █ |
| Front-end (home/catálogo/produto) | | | █ | |
| Carrinho e checkout | | | | █ |
| Área administrativa | | | | █ |
| Integração final | | | | ◆ |
| Documentação e artefatos | | | | █ |

---

## 4. Marcos de entrega

| Marco | Data | Critério |
|---|---|---|
| M1 — Repositório criado | 04/09/2026 | Primeiro commit e estrutura inicial |
| M2 — Escopo e identidade definidos | 28/11/2026 | Documentos de definição e identidade finalizados |
| M3 — Banco modelado | 01/12/2026 | Schema, seeds e migrations versionados |
| M4 — Loja navegável | 30/11/2026 | Home, catálogo e produto funcionando |
| M5 — Compra simulada | 04/12/2026 | Carrinho, checkout e pedido persistidos |
| M6 — Área administrativa | 04/12/2026 | CRM de clientes e cadastro de produtos |
| M7 — Entrega acadêmica | 04/12/2026 | Integração final aprovada pela equipe |
| M8 — Documentação final | 06/12/2026 | PDFs, XLSX, diagramas, screenshots e GIF |

---

## 5. Backlog

| ID | Tarefa | Prioridade | Status | Dependência |
|---|---|---|---|---|
| T-01 | Estrutura inicial do repositório e README | Alta | Concluído | — |
| T-02 | Definição do projeto e identidade visual | Alta | Concluído | — |
| T-03 | Modelagem do banco e seed | Alta | Concluído | — |
| T-04 | Front-end da home, catálogo e produto | Alta | Concluído | T-03 |
| T-05 | Carrinho persistente e checkout | Alta | Concluído | T-03, T-04 |
| T-06 | Área administrativa de clientes | Alta | Concluído | T-03 |
| T-07 | Área administrativa de produtos | Alta | Concluído | T-03 |
| T-08 | Integração final e ajustes visuais | Alta | Concluído | T-04…T-07 |
| T-09 | Documentação final da entrega | Alta | Concluído | T-08 |
| T-10 | Favoritos | Média | Planejado | T-03 |
| T-11 | Histórico de pedidos do cliente | Média | Planejado | T-05 |
| T-12 | Dashboard administrativo | Média | Planejado | T-06, T-07 |
| T-13 | CRUD de categorias e marcas | Baixa | Planejado | T-03 |
| T-14 | Gestão de status de pedidos | Média | Planejado | T-05 |
| T-15 | Ajuste de estoque pelo admin | Média | Planejado | T-07 |
| T-16 | Testes automatizados | Baixa | Planejado | T-08 |

---

## 6. Distribuição por responsável

| Responsável | Frentes |
|---|---|
| Matheus | Definição do projeto, identidade visual, gestão de prazos e apresentação |
| Gabriel | Banco de dados, back-end, carrinho, checkout e área administrativa |
| Vitor | Front-end, componentes, responsividade, imagens e integração visual |

---

## 7. Observações

- O cronograma usa as datas reais dos commits, não datas planejadas.
- A entrega acadêmica ocorreu em **04/12/2026**.
- A consolidação da documentação (PDFs, XLSX e diagramas) foi concluída em **06/12/2026**.
- Itens do backlog não fazem parte do escopo entregue e não devem ser apresentados como prontos.
