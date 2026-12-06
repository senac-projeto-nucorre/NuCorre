# Dump e restauração do banco

> Procedimento para exportar e restaurar o banco `nu_corre` no ambiente local.
> **A documentação não cria nem altera dump.** O dump/instalação oficial é mantido pela equipe fora do repositório.

---

## 1. O que é o dump

Um dump é um arquivo `.sql` com a estrutura e/ou os dados do banco. Ele serve para:

- backup antes de mudanças;
- transportar o banco entre máquinas;
- restaurar o ambiente após testes;
- entregar uma versão de referência para avaliação.

---

## 2. Onde está o dump oficial

O dump/instalação oficial é mantido pela equipe **fora do repositório** (por conter dados de teste e possíveis dados pessoais). Consulte a equipe para obter o arquivo atualizado.

O repositório contém apenas:

- `database/database.sql` — instalação base;
- `database/migrations/001_criar_schema.sql`;
- `database/migrations/002_integracao_xampp.sql`;
- `database/migrations/003_admin_crm.sql`;
- `database/seeds/001_dados_ficticios.sql`;
- `database/testes_integracao.sql`.

> Para uma instalação nova, siga [SCRIPTS_SQL.md](SCRIPTS_SQL.md): `database.sql` + `003_admin_crm.sql`.

---

## 3. Exportar pelo phpMyAdmin

1. Abra `http://localhost/phpmyadmin/`.
2. Selecione o banco `nu_corre`.
3. Aba **Exportar**.
4. Método **Rápido**, formato **SQL**.
5. Em **Saída**, escolha:
   - **Estrutura e dados** para backup completo;
   - **Somente estrutura** para um dump limpo.
6. Marque **Adicionar instrução CREATE DATABASE / USE** se quiser que o arquivo recrie o banco.
7. Clique em **Exportar** e salve o `.sql` fora do repositório.

---

## 4. Exportar pela linha de comando (opcional)

Com o MySQL do XAMPP no PATH:

```bash
mysqldump -u root -p --default-character-set=utf8mb4 --routines --triggers nu_corre > nu_corre_backup.sql
```

Sem senha local:

```bash
mysqldump -u root --default-character-set=utf8mb4 --routines --triggers nu_corre > nu_corre_backup.sql
```

> `--routines` e `--triggers` garantem procedures e triggers no dump.

No Windows, o executável normalmente fica em `C:\xampp\mysql\bin\mysqldump.exe`.

---

## 5. Restaurar pelo phpMyAdmin

1. Abra `http://localhost/phpmyadmin/`.
2. Selecione o banco `nu_corre` (ou crie um novo).
3. Aba **Importar**.
4. Selecione o arquivo `.sql`.
5. Formato **SQL**, charset `utf8`.
6. Execute.
7. Confira as 18 tabelas e os dados principais.

> Restaurar sobre um banco existente pode sobrescrever dados. Faça backup antes.

---

## 6. Restaurar pela linha de comando

```bash
mysql -u root -p --default-character-set=utf8mb4 nu_corre < nu_corre_backup.sql
```

Se o dump não tiver `CREATE DATABASE`, crie antes:

```sql
CREATE DATABASE nu_corre CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## 7. Checklist pós-restauração

- [ ] O banco `nu_corre` existe e tem 18 tabelas.
- [ ] `crm_cliente` e `crm_historico` existem.
- [ ] As 7 triggers estão presentes.
- [ ] `backend/config/database.php` aponta para o banco correto.
- [ ] A home abre em `http://localhost/NuCorre/`.
- [ ] É possível cadastrar uma conta e entrar.
- [ ] É possível adicionar um produto ao carrinho.
- [ ] O painel administrativo abre com uma conta `administrador`.

Consultas de conferência:

```sql
SELECT COUNT(*) AS tabelas FROM information_schema.TABLES WHERE TABLE_SCHEMA='nu_corre';
SELECT TRIGGER_NAME FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA='nu_corre';
SHOW TABLES FROM nu_corre;
```

---

## 8. Segurança e privacidade

- Não versione dumps com dados reais.
- Não compartilhe dumps com senhas ou dados pessoais.
- Os hashes de senha dos seeds são antigos e não funcionam no login atual.
- Nunca publique `backend/config/database.php`.
- Para produção, use credenciais próprias, HTTPS e backup automatizado.

---

## 9. Problemas comuns

| Sintoma | Causa provável | Solução |
|---|---|---|
| Erro de charset | Dump em latin1 | Reexportar com `utf8mb4` |
| Tabelas do CRM ausentes | Só importou `database.sql` | Importar `003_admin_crm.sql` |
| Triggers ausentes | Dump sem `--triggers` | Reexportar com triggers |
| Erro de chave estrangeira | Ordem de importação | Importar estrutura antes dos dados |
| Login inválido após restaurar | Hash antigo do seed | Cadastrar nova conta pela interface |
| Arquivo grande demais | Limite de upload | Ajustar `upload_max_filesize`/`post_max_size` ou usar CLI |
