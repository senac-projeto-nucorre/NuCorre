# Banco de dados — NuCorre

- `database.sql`: instalação completa em banco novo, com dados fictícios originais e integração XAMPP. Não execute em um banco existente.
- `migrations/001_criar_schema.sql`: estrutura original (para instalação em partes).
- `seeds/001_dados_ficticios.sql`: dados originais; executar após 001 se instalar em partes.
- `migrations/002_integracao_xampp.sql`: integração, também incluída no script completo. Execute após 001 e seeds em instalação em partes, ou isoladamente para atualizar um banco original existente.
- `testes_integracao.sql`: consultas de verificação.

Veja [o guia XAMPP](../docs/SETUP_XAMPP.md). Faça backup antes de importar em banco existente. As senhas dos seeds são hashes fictícios, não credenciais utilizáveis; cadastre seu usuário pela interface.