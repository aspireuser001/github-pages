# BusinessOS PHP CRM (XAMPP-ready)

Minimal CRM with Auth, Customers, and Invoices, designed to run on XAMPP.

## Requirements
- PHP 8.1+
- MySQL (XAMPP's MariaDB)
- Apache with mod_rewrite enabled

## Installation (XAMPP)
1. Create database:
   - Start MySQL in XAMPP
   - Create database `businessos_crm`
   - Import `sql/schema.sql`

2. Configure app URL (if needed):
   - Edit `config/config.php` → `base_url` to match your folder under `htdocs` (e.g., `/businessos-php-crm/public`).

3. Deploy files:
   - Copy the project folder `businessos-php-crm` into `XAMPP/htdocs/`

4. Enable Apache rewrite module (if not already):
   - In XAMPP Control Panel → Apache → Config → `httpd.conf`
   - Ensure: `LoadModule rewrite_module modules/mod_rewrite.so`
   - Ensure your `htdocs` Directory block allows `AllowOverride All`

5. Access the app:
   - Navigate to `http://localhost/businessos-php-crm/public/`
   - You will be prompted to create the first admin user.

## Default Routes
- `/public/index.php?route=login`
- `/public/index.php?route=customers`
- `/public/index.php?route=invoices`

## Notes
- Credentials are stored with `password_hash()` (bcrypt by default).
- This is a starter; add CSRF tokens, validation, and richer features before production use.