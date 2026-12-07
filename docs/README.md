# Documentação — Nu Corre

Índice central da documentação do projeto **Nu Corre / NuCorre**.

> **Idioma:** documentos em português do Brasil; nomes de funções, tabelas, variáveis e termos técnicos permanecem em inglês.
> **Uso acadêmico.**

---

## 1. Como navegar

| Quero… | Vá para |
|---|---|
| Entender o produto e o problema | [PROJECT_DEFINITION.md](PROJECT_DEFINITION.md) |
| Ver o que está implementado e o que é roadmap | [REQUISITOS.md](REQUISITOS.md) |
| Ver datas, entregas e backlog | [CRONOGRAMA.md](CRONOGRAMA.md) |
| Entender a arquitetura | [ARQUITETURA.md](ARQUITETURA.md) |
| Ler sobre o front-end | [tecnica/FRONTEND.md](tecnica/FRONTEND.md) |
| Ler sobre o back-end | [tecnica/BACKEND.md](tecnica/BACKEND.md) |
| Ler sobre o banco | [tecnica/BANCO_DE_DADOS.md](tecnica/BANCO_DE_DADOS.md) |
| Ver o schema (DDL) | [banco/SCHEMA.md](banco/SCHEMA.md) |
| Ver tabelas e colunas | [banco/DICIONARIO_DE_DADOS.md](banco/DICIONARIO_DE_DADOS.md) |
| Ver o modelo relacional | [banco/MER.md](banco/MER.md) e [banco/DER.svg](banco/DER.svg) |
| Saber quais scripts SQL existem | [banco/SCRIPTS_SQL.md](banco/SCRIPTS_SQL.md) |
| Gerar ou restaurar um dump | [banco/DUMP_E_RESTAURACAO.md](banco/DUMP_E_RESTAURACAO.md) |
| Instalar no XAMPP | [SETUP_XAMPP.md](SETUP_XAMPP.md) |
| Usar a área administrativa | [ADMIN_XAMPP.md](ADMIN_XAMPP.md) |
| Ver a identidade visual | [IDENTIDADE_VISUAL.md](IDENTIDADE_VISUAL.md) |
| Seguir o fluxo de Git | [GIT_WORKFLOW.md](GIT_WORKFLOW.md) |
| Ver a troca de projetos | [PROJECT-EXCHANGE.md](PROJECT-EXCHANGE.md) |

---

## 2. Artefatos para entrega

| Artefato | Arquivo |
|---|---|
| Escopo do projeto (PDF) | [artefatos/NuCorre_Escopo_do_Projeto.pdf](artefatos/NuCorre_Escopo_do_Projeto.pdf) |
| Cronograma do projeto (XLSX) | [artefatos/NuCorre_Cronograma_do_Projeto.xlsx](artefatos/NuCorre_Cronograma_do_Projeto.xlsx) |
| Guia de design e identidade visual (PDF) | [artefatos/NuCorre_Guia_de_Design_e_Identidade_Visual.pdf](artefatos/NuCorre_Guia_de_Design_e_Identidade_Visual.pdf) |
| Diagrama do banco (PDF) | [banco/DIAGRAMA_MYSQL.pdf](banco/DIAGRAMA_MYSQL.pdf) |
| Schema (DDL) | [banco/SCHEMA.md](banco/SCHEMA.md) |
| DER (SVG/PNG) | [banco/DER.svg](banco/DER.svg) · [banco/DER.png](banco/DER.png) |
| Screenshots | [assets/screenshots/](assets/screenshots/) |
| GIF do fluxo de compra | [assets/gifs/fluxo-compra.gif](assets/gifs/fluxo-compra.gif) |

---

## 3. Matriz de atendimento à rubrica

| Critério avaliado | Onde está atendido | Status |
|---|---|---|
| Repositório público no GitHub | Organização `senac-projeto-nucorre`, repositório `NuCorre` | Atendido |
| README completo | [`../README.md`](../README.md) | Atendido |
| Arquitetura, stack e estrutura | [`ARQUITETURA.md`](ARQUITETURA.md), [`tecnica/`](tecnica/) | Atendido |
| Instalação, requisitos e execução | [`../README.md`](../README.md), [`SETUP_XAMPP.md`](SETUP_XAMPP.md) | Atendido |
| README visual (imagens, GIF, badges, diagramas) | [`../README.md`](../README.md), [`assets/`](assets/) | Atendido |
| Escopo do projeto em PDF | [`PROJECT_DEFINITION.md`](PROJECT_DEFINITION.md), [`artefatos/`](artefatos/) | Atendido |
| Cronograma em XLSX | [`CRONOGRAMA.md`](CRONOGRAMA.md), [`artefatos/`](artefatos/) | Atendido |
| Requisitos RF/RNF/RN | [`REQUISITOS.md`](REQUISITOS.md) | Atendido |
| Design Guide + Identidade Visual | [`IDENTIDADE_VISUAL.md`](IDENTIDADE_VISUAL.md), [`artefatos/`](artefatos/) | Atendido |
| AGENTS.md com PRD, TECH e TASKS | [`../AGENTS.md`](../AGENTS.md) | Atendido |
| SQL DDL/DML/DQL e migrations | [`banco/SCRIPTS_SQL.md`](banco/SCRIPTS_SQL.md) | Atendido |
| Dump do banco | [`banco/DUMP_E_RESTAURACAO.md`](banco/DUMP_E_RESTAURACAO.md) | Atendido (processo) |
| Schema, dicionário, MER, DER e diagrama | [`banco/`](banco/) | Atendido |
| Documentação técnica FE/BE/DB | [`tecnica/`](tecnica/) | Atendido |

---

## 4. Convenções da documentação

- Todo documento começa com um resumo do que ele responde.
- Status usados: **Implementado**, **Parcial**, **Planejado**, **Fora do escopo**.
- Links internos são relativos e precisam continuar válidos.
- Nenhum documento deve prometer funcionalidade que não exista no código.
- Nenhuma credencial real, dado pessoal ou senha é versionada.
- O banco e os scripts SQL são retratados **como estão**; a documentação não altera schema.

---

## 5. Observações sobre o banco

- O banco `nu_corre` tem **18 tabelas**.
- A instalação nova do repositório precisa do script base **e** da migration `003_admin_crm.sql`.
- O dump/instalação oficial é mantido pela equipe fora do repositório; veja [`banco/DUMP_E_RESTAURACAO.md`](banco/DUMP_E_RESTAURACAO.md).
- As contas fictícias dos seeds usam hashes antigos e não servem para login; crie uma conta pela interface ou use um script local de teste.
