# LoyBox — Customer Loyalty Rewards System

A new PHP + MySQL application for a factory loyalty programme. Customers register, verify unique product-box codes, earn points and request rewards. Administrators manage products, issue codes, create rewards and review redemptions.

## Requirements
- Windows with XAMPP (Apache, PHP 8+, MySQL/MariaDB)
- PHP extensions: PDO, pdo_mysql
- Modern browser

## Setup in XAMPP
1. Extract this folder as `C:\xampp\htdocs\LoyBox`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin: `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`. It creates the `loybox` database.
5. Copy `.env.example` to `.env`. Update database credentials if needed.
6. Open `http://localhost/LoyBox/public/setup-admin.php` once and create the administrator. Use a password of at least 12 characters.
7. Delete or rename `public/setup-admin.php` after setup.
8. Open `http://localhost/LoyBox/public/`.

## Customer journey
1. Choose **Create account** and register.
2. Sign in to the customer dashboard.
3. Enter the unique code printed inside an eligible box.
4. A valid unused code awards the product's configured points once.
5. Browse rewards and submit a redemption request.

## Administrator journey
1. Create the first admin through the one-time setup page.
2. Sign in with the admin email.
3. Add products and set points per box.
4. Generate unique codes. Save the displayed raw codes securely and print/place one code inside each eligible box.
5. Add rewards and stock.
6. Review pending redemptions; approving or rejecting a request updates its status. Rejection refunds reserved points.

## Product code design
The system generates random `LBX-` codes. It stores only SHA-256 hashes, not the raw codes. Give each generated code to exactly one physical product box. A customer enters the code after purchase. The code row is locked in a database transaction and changed from active to redeemed, preventing reuse.

## Important deployment notes
- The default `.env.example` uses local XAMPP defaults. Set a strong DB password in production.
- Serve only the `public` directory as the web document root in production. With XAMPP's simple local setup, use the `/public` URL shown above.
- Use HTTPS in production.
- Back up the database and generated code inventory.
- Never publish raw unused product codes.
- This academic starter should receive full security review and browser/concurrency testing before real factory use.
