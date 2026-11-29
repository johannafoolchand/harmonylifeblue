# Blue Life Harmony

A PHP and MySQL website created to raise awareness about autism and promote inclusion. The project includes public information pages, a blog-style page, a contact form, and a basic member area with registration and login.

![PHP](https://img.shields.io/badge/PHP-8.2%2B-9B7EDB?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-C58BEA?style=flat-square&logo=mysql&logoColor=white)
![Security](https://img.shields.io/badge/Focus-Web%20security-9B7EDB?style=flat-square&logo=owasp&logoColor=white) [![PHP quality checks](https://github.com/johannafoolchand/harmonylifeblue/actions/workflows/php.yml/badge.svg?branch=refacto)](https://github.com/johannafoolchand/harmonylifeblue/actions/workflows/php.yml)

## Project at a glance

| Area | Implementation |
| --- | --- |
| Frontend | HTML, CSS and JavaScript |
| Backend | PHP 8.2+ |
| Database | MySQL / compatible MariaDB |
| Authentication | PHP password hashing and session-based member area |
| Quality | PHP syntax checks and MySQL-backed authentication integration tests with GitHub Actions |

## Features

- Public home, about, blog, and contact pages
- User registration and login
- Password hashing with PHP's `password_hash()` and `password_verify()`
- MySQL persistence through MySQLi
- Member-only personal area
- Shared page header and footer
- Contact, login, and registration forms with input validation and CSRF token validation

## Architecture

This diagram summarizes the documented request and data flow: public and member pages are served by PHP, which accesses MySQL through MySQLi. Authentication uses PHP sessions.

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
    classDef web fill:#24162f,stroke:#c58bea,color:#fff
    classDef auth fill:#35172f,stroke:#ed83d0,color:#fff
    classDef data fill:#171c2b,stroke:#9b7edb,color:#fff
    class V,P,C,M web
    class A,S,L auth
    class Q,DB data
```

## Tech stack

- PHP 8.2+
- MySQL 8+ or compatible MariaDB
- HTML, CSS, JavaScript
- GitHub Actions for PHP syntax checks

## Local setup

1. Install PHP with the MySQLi and mbstring extensions, plus MySQL/MariaDB.
2. Create a database named `bluelifeharmony`.
3. Import the schema:

   ```bash
   mysql -u YOUR_DB_USER -p bluelifeharmony < scripts/db.sql
   ```

4. Copy the example environment file:

   ```bash
   cp .env.example .env
   ```

5. Configure your local PHP/Apache environment to expose `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` as environment variables. Do not commit real values.
6. Configure your local web server document root to this repository and open the site in your browser.

## Security notes

- Database credentials are read from environment variables.
- Login and registration queries use prepared statements.
- Passwords are stored using PHP's password hashing API.
- Session IDs are regenerated after successful authentication.
- Shared session settings enable strict mode, HTTP-only cookies, `SameSite=Lax`, and secure cookies when HTTPS is detected.
- Login, registration, logout, and contact POST requests require session-bound CSRF tokens; logout uses POST rather than a link.
- User-provided values displayed in the member area are HTML-escaped.
- The contact form validates input and uses a configured sender with the visitor address in `Reply-To`.

This remains a small learning project, not a fully hardened production service. Before a public launch, configure HTTPS, database credentials, and reliable mail delivery; add server-side authentication rate limiting and monitoring; and test the deployed instance. Automated checks are useful but do not replace a full security review. Rotate any database credentials that may have been used in earlier versions of this public repository.

## Database schema

The schema is in `scripts/db.sql`. It uses InnoDB and UTF-8 (`utf8mb4`) so foreign-key constraints are enforced.

## Quality checks

GitHub Actions runs PHP syntax checks and a MySQL-backed integration test on pull requests targeting `refacto` and on pushes to `refacto` or feature branches. The integration job exercises registration, access to the member area, CSRF-protected logout, login, and contact-form CSRF validation.

Run locally:

```bash
find . -type f -name "*.php" -not -path "./vendor/*" -print0 | xargs -0 -n1 php -l
```

## Project structure

```text
.
├── assets/             # CSS, JavaScript, and images
├── espaceperso/        # Member area
├── partials/           # Shared header and footer
├── scripts/
│   ├── config.php       # Environment-based database connection
│   ├── session.php      # Secure session and CSRF helpers
│   └── db.sql           # Database schema
├── .env.example
├── index.php
├── about.php
├── blog.php
├── contact.php
├── login.php
├── signup.php
└── logout.php
```
