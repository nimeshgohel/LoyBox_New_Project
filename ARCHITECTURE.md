# Architecture

## Stack
- Core PHP: simple server-side request handling, authentication and business rules.
- MySQL/MariaDB + PDO: relational persistence and prepared statements.
- HTML/CSS: responsive customer and admin interfaces.
- PHP sessions: login state.

## Request flow
Browser → `public/*.php` → `app/bootstrap.php` → PDO → MySQL.

## Main workflows
- Registration inserts a `customer` role only.
- Login verifies the password hash and sends admins to `admin.php`, customers to `dashboard.php`.
- Code verification hashes the submitted code, locks the matching code row, checks status/expiry, marks it redeemed and adds points in one transaction.
- Reward redemption locks both customer and reward rows, reserves points and stock, then creates a pending redemption.
- Admin rejection refunds points and finite stock in a transaction.

## Data model
- `users` has customer/admin accounts and current point balance.
- `products` defines products and points per box.
- `product_codes` stores hashed unique codes and redemption ownership.
- `rewards` stores catalogue and stock.
- `point_transactions` is the points ledger.
- `redemptions` tracks reward requests.
- `security_events` records failed login and invalid code events.

## Data-flow diagram
```mermaid
flowchart TD
  A[Customer] --> B[PHP public pages]
  C[Administrator] --> B
  B --> D[Authentication and role checks]
  D --> E[PDO database layer]
  E --> F[(MySQL)]
  F --> G[Users and point ledger]
  F --> H[Products and hashed codes]
  F --> I[Rewards and redemptions]
  F --> J[Security events]
```

## Security measures
- `password_hash` / `password_verify`.
- PDO prepared statements.
- Session ID regeneration after login.
- HttpOnly and SameSite session cookies.
- CSRF tokens on state-changing forms.
- Role checks on customer/admin pages.
- Hashed product codes and unique database constraint.
- Transactions and `SELECT ... FOR UPDATE` for critical balance/code operations.

## Known limitations
No email verification, rate limiter, password reset, admin audit UI, or full production hardening yet.
