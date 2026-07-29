# BellezaPro — SaaS para Salões de Beleza

Sistema multiempresa (multi-tenant) em **PHP + MySQL + HTML/CSS/JS** para XAMPP.

## Instalação

1. Inicie **Apache** e **MySQL** no XAMPP
2. Acesse: http://localhost/salao-beleza/install.php
3. Clique em **Instalar agora**

## Acessos demo

| Perfil | URL | Login |
|--------|-----|-------|
| Landing | http://localhost/salao-beleza/ | — |
| Empresa demo | http://localhost/salao-beleza/studio-glamour/login | `amanda@studioglamour.com` / `123456` |
| Super Admin | http://localhost/salao-beleza/superadmin/login | `admin@bellezapro.com` / `Admin@123` |

## Multiempresa

Cada empresa tem URL própria:

- `http://localhost/salao-beleza/empresa-1`
- `http://localhost/salao-beleza/empresa-2`

Dados isolados por `empresa_id` em todas as queries. Sessão validada contra o tenant da URL.

## Módulos

Dashboard, Agenda, Clientes, Serviços, Funcionários, Produtos, Estoque, Fornecedores, Financeiro, Caixa, Comissões, Relatórios, Marketing, Fidelidade, Configurações, Super Admin.

## Requisitos

- PHP 8.1+
- MySQL / MariaDB
- Apache com `mod_rewrite`
- Extensões: PDO, mbstring, fileinfo

## Segurança

- Senhas com bcrypt
- Proteção CSRF
- Escape XSS (`e()`)
- Prepared statements (SQL Injection)
- Rate limit de login
- Isolamento multi-tenant
- Headers de segurança
