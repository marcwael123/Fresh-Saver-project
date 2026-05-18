# Phase 2 Implementation Report

## System Architecture
The Fresh Saver platform follows a standard client-server architecture model suitable for web applications.
- **Client Side (Frontend):** Composed of HTML, CSS (Vanilla), and JavaScript. It serves as the presentation layer where Shoppers and Vendors interact with the system. It handles user inputs (e.g., login, registration, adding deals) and displays the dynamic data fetched from the backend.
- **Server Side (Backend):** Built using PHP. It processes incoming HTTP requests (GET and POST) from the frontend, handles business logic such as user authentication and CRUD operations for deals (via `deal_actions.php`), and communicates securely with the database using prepared statements.
- **Database Server:** MySQL is used as the relational database management system to persist user and deal data.

## Database Design
The database (`users_db`) consists of two relational tables to support the required functionality:

### 1. `users` Table
Stores authentication and profile information for both shoppers and vendors.
- `id` (INT, Primary Key, Auto-increment)
- `name` (VARCHAR) - Full name or Store name
- `email` (VARCHAR, Unique) - Used for login
- `password` (VARCHAR) - securely hashed using bcrypt
- `role` (ENUM: 'shopper', 'vendor')
- `created_at` (TIMESTAMP)

### 2. `deals` Table
Stores the grocery deals created by vendors. It is linked to the `users` table via a foreign key to ensure data integrity and track ownership.
- `id` (INT, Primary Key, Auto-increment)
- `vendor_id` (INT, Foreign Key referencing `users.id` ON DELETE CASCADE)
- `item_name` (VARCHAR) - Name of the product
- `category` (VARCHAR) - e.g., Produce, Bakery, Dairy, Meat
- `original_price` (DECIMAL 10,2)
- `discounted_price` (DECIMAL 10,2)
- `expiry_date` (DATE)
- `stock` (INT) - Number of items available
- `image_url` (VARCHAR, Optional)
- `created_at` (TIMESTAMP)

## Technologies Used
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend Scripting:** PHP 8+ (Session Management, Password Hashing, Prepared Statements)
- **Database:** MySQL
- **Local Development Environment:** XAMPP (Apache web server)
authentication_page/
├── src/
│   ├── modules/
│   │   ├── auth/
│   │   │   └── authentication_page.php
│   │   ├── deals/
│   │   │   ├── browse_deals.php
│   │   │   └── deal_actions.php
│   │   ├── vendor/
│   │   │   └── vendor_dashboard.php
│   │   └── home/
│   │       └── home.php
│   ├── DB/
│   │   ├── config.php
│   │   ├── setup_database.php
│   │   └── seed_deals.php
│   ├── public/
│   │   ├── css/
│   │   │   ├── style.css
│   │   │   └── landing-style.css
│   │   ├── js/
│   │   │   ├── auth-script.js
│   │   │   └── landing-script.js
│   │   └── images/
│   │       └── Gemini_Generated_Image...png
│   └── index.php
├── Implementation_Report.md
└── (other root files)
