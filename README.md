# Fresh Saver

**Help supermarkets sell food before it expires and give shoppers a lower price.**

Supermarkets often have food left on the shelf as its expiration date approaches. Fresh Saver gives stores a way to advertise discounts online while shoppers still have time to collect the items in person. This online-to-offline (O2O) platform connects a vendor dashboard with a shopper reservation flow.

## Features

- **Supermarkets** register as vendors, publish deals with original and discounted prices, set expiry dates and stock quantities, and edit or remove listings.
- **Shoppers** browse offers, reserve quantities for pickup and view their reservations. The API checks available stock and records a 24-hour reservation window.

## Technology and structure

| Path | Role |
| --- | --- |
| `fresh-saver-app/src/app/pages/` | Angular 21 pages and TypeScript 5.9 components |
| `fresh-saver-app/src/app/services/` | Authentication and deal requests to the PHP API |
| `api/` | PHP JSON endpoints for accounts, deals and reservations |
| `schema.sql` | MySQL or MariaDB tables for users, deals and reservations |
| `config.example.php` | Local database configuration template |
| Root PHP, JavaScript and CSS files | Standalone PHP storefront and dashboard |

The Angular client sends HTTP requests to PHP. The API uses MySQLi to read and update the database. The reservation endpoint locks the stock row during the update to prevent competing reservations from claiming the same items.

## Local setup

Use XAMPP with Apache, PHP 8 and MySQL/MariaDB, plus Node.js 24 and npm. Run these commands in PowerShell from your XAMPP `htdocs` directory. The folder name matches the API URL in the Angular services.

~~~powershell
git clone https://github.com/marcwael123/Fresh-Saver-project.git project_framework
cd project_framework
Copy-Item config.example.php config.php
~~~

1. Start Apache and MySQL in XAMPP. Edit `config.php` with your local database credentials. Keep this file local.
2. Open [phpMyAdmin](http://localhost/phpmyadmin/) and import `schema.sql` on the server Import tab. It creates `users_db` and its three tables. Use a fresh database for the Angular app.
3. Start the frontend.

~~~powershell
cd fresh-saver-app
npm ci
npm start
~~~

Open [Fresh Saver](http://localhost:4200/). The client expects the API at `http://localhost/project_framework/api` on port 80. If you change the host, port or directory, update the URLs in `services/auth.ts` and `services/deals.ts` under `src/app/`.

## Verify the setup

Register a vendor at `/auth`, create a deal with a future expiry date at `/vendor`, then sign in as a shopper. Reserve an item at `/browse` and check `/my-reservations` and the remaining stock. Run `npm run build` inside `fresh-saver-app` to compile the production bundle.
