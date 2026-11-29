# Blue Life Harmony

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Deployment](https://img.shields.io/badge/Demo-online-success)](https://harmonylifeblue.vercel.app)
[![PHP quality checks](https://github.com/johannafoolchand/harmonylifeblue/actions/workflows/php.yml/badge.svg?branch=refacto)](https://github.com/johannafoolchand/harmonylifeblue/actions/workflows/php.yml)

**Live demo:** https://harmonylifeblue.vercel.app

A PHP and MySQL website created to raise awareness about autism and promote inclusion. The project includes public information pages, a blog-style page, a contact form, and a basic member area with registration and login.

## Project at a glance

| Area | Implementation |
| --- | --- |
| Frontend | HTML, CSS and JavaScript |
| Backend | PHP 8.2+ |
| Database | MySQL / compatible MariaDB |
| Authentication | PHP password hashing and session-based member area |
| Security | Prepared statements, session hardening and CSRF validation |
| Quality | PHP syntax checks and MySQL-backed authentication integration tests with GitHub Actions |
| Deployment | Vercel container deployment using FrankenPHP |

## Features

- Public home, about, blog, and contact pages
- User registration and login
- Password hashing with PHP's `password_hash()` and `password_verify()`
- MySQL persistence through MySQLi
- Member-only personal area
- Contact, login, and registration forms with input validation and CSRF token validation
- Shared page header and footer

## Architecture

Public and member pages are served by PHP, which accesses MySQL through MySQLi. Authentication uses PHP sessions.

```mermaid
flowchart TD
    V[Visitor / Browser] --> P[PHP pages]
    P --> A{Authentication required?}
    A -->|No| C[Public content]
    A -->|Yes| S[Session check]
    S -->|Authenticated| M[Member area]
    S -->|Not authenticated| L[Login / registration]
    P --> Q[MySQLi prepared statements]
    L --> Q
    M --> Q
    Q --> DB[(MySQL database)]
```

## Local setup

1. Install PHP with the MySQLi and mbstring extensions, plus MySQL/MariaDB.
2. Create a database named `bluelifeharmony`.
3. Import the schema:

   ```bash
   mysql -u YOUR_DB_USER -p bluelifeharmony < scripts/db.sql
   ```

4. Copy `.env.example` to `.env`.
5. Configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` as environment variables. Never commit real credentials.
6. Configure a PHP-compatible web server to serve the project.

## Security notes

- Database credentials are read from environment variables.
- Login and registration queries use prepared statements.
- Passwords are stored using PHP's password hashing API.
- Session IDs are regenerated after successful authentication.
- Session settings enable strict mode, HTTP-only cookies, `SameSite=Lax`, and secure cookies when HTTPS is detected.
- Login, registration, logout, and contact POST requests require session-bound CSRF tokens.

## Project status and limitations

The public website is deployed. Database-backed registration, login, and member features require production MySQL credentials and schema setup. Reliable email delivery also needs to be configured. The deployment should not be considered a fully operational production service until those dependencies are configured and the deployed flows have been tested.

## Repository structure

```text
.
├── assets/
├── espaceperso/
├── partials/
├── scripts/
│   ├── config.php
│   ├── session.php
│   └── db.sql
├── index.php
├── about.php
├── blog.php
├── contact.php
├── login.php
├── signup.php
└── logout.php
```
