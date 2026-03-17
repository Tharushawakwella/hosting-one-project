## Smart QR-Based Tourist Group Restaurant System

This is a simple PHP/MySQL implementation of the **Smart QR-Based Tourist Group Restaurant Pre-Order & Consolidation System**.

### Setup

- Import `database/schema.sql` into MySQL (it will create the `smart_restaurant` database and tables).
- Adjust database credentials in `includes/db.php` if needed.
- Admin login (fixed for Chef Lady Restaurant):
  - **Username**: `chefladyadmin`
  - **Password**: `admincheflady`
- Guides do **not** need a password. They log in with phone number only.

### Main Flows

- Both Admin and Guides log in via `login.php` (single login page).
- Tourists open `group-menu.php?code=TR-YYYY-XXXX` via QR or enter the code at `enter-group.php` to place their own orders.
- Admins see today’s groups, consolidated orders, and manage the menu from the admin dashboard.

