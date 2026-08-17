# Inventory Management System — PHP + MySQL

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8+ recommended
- MySQL/MariaDB

## Setup
1. Copy this `inventory-system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import `database/inventory.sql`.
5. Open: http://localhost/inventory-system/
6. Login with:
   - Username: admin
   - Password: admin123

If login does not work, generate a fresh password hash:
`php -r "echo password_hash('admin123', PASSWORD_DEFAULT), PHP_EOL;"`
Then replace the password in `database/inventory.sql` and re-import.

## Included
Login, dashboard, products CRUD, categories CRUD, suppliers CRUD, purchases/stock-in, sales/stock-out, transactions, reports, search, low-stock monitoring, responsive purple UI.

For production use, add CSRF protection, role-based permissions, audit logging, pagination, validation, and secure server configuration.
