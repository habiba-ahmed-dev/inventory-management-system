# Inventory Management System

A PHP and MySQL admin panel for a small store's stock: products with image upload, brands, categories and an employee login.

Built as a university project. The admin side is the working part; it is not production ready (see Limitations).

## What it does

- Employee login and logout for the dashboard
- Dashboard built on the SB Admin 2 template
- Product table with image thumbnail, price, stock count, brand and category
- Add a product, including an image upload (jpg, png, gif or jpeg, up to 3 MB)
- Edit a product, replacing the image when a new one is uploaded
- Brands and categories kept in their own tables and joined when products are listed

## Stack

- PHP, procedural, using mysqli
- MySQL, database name `store`
- Bootstrap 4 with the SB Admin 2 admin theme
- jQuery, DataTables and Chart.js (theme assets, not included in this repo)

## Database

Tables the code expects:

- `employee` - admin login, username and password
- `products` - id, name, count, image, price, brand, category, des
- `brand` - id, name
- `cat` - id, name

No database dump came with the source, so these tables have to be created before the panel will run.

## Running it

1. Copy the folder into your web server root, for example `htdocs` under XAMPP.
2. Create the `store` database and the tables above.
3. Set the connection details. The same block is repeated at the top of `admins/index.php`, `admins/func/do_add.php`, `admins/func/do_update.php` and `admins/design/allpro.php`: host `localhost`, user `root`, empty password, database `store`.
4. Add the SB Admin 2 CSS, JS and vendor assets under `admins/`. They are third-party files and are not in this repo.
5. Open `/admins/` in the browser.

## Limitations

- Queries are built by string concatenation, so the panel is open to SQL injection. Use prepared statements before running it anywhere real.
- Passwords are compared in plain text.
- `admins/index.php` calls `new mysql(...)`, which is not a PHP API. It should be `new mysqli(...)`, otherwise the login page cannot connect.
- The update handler has a stray comma in its `UPDATE` statement and a mismatched variable name (`$extends` against `$extens`).
- The customer-facing storefront that was part of the original project was built from a paid Bootstrap Temple theme called Boutique, whose licence does not allow redistribution, so those pages are not published here.

## Licence

No licence file was included with this code.
