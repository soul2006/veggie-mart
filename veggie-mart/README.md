# Veggie Mart 🥕

A basic vegetable e-commerce site built with **core PHP** (no framework) on the
backend and **HTML/CSS/JavaScript** on the frontend.

## Features
- Home page with a vegetable catalog (seeded from the database)
- Sign up / log in / log out (sessions + hashed passwords)
- Add to cart, update quantity, remove items
- Checkout with delivery details and a **simulated** payment step
  (Cash on Delivery or Card — card entry is a UI demo only, no real
  payment gateway is called)
- Order confirmation page

## Requirements
- PHP 8+
- MySQL / MariaDB
- A local server stack such as XAMPP, WAMP, MAMP, or `php -S` with a MySQL server

## Setup

1. **Create the database**
   Import `database.sql` into MySQL (e.g. via phpMyAdmin, or):
   ```
   mysql -u root -p < database.sql
   ```
   This creates the `veggie_mart` database, its tables, and seeds 12 vegetables.

2. **Configure the connection**
   Open `config/db.php` and update the credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'veggie_mart');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

3. **Run the project**
   - **XAMPP/WAMP**: copy the `veggie-mart` folder into `htdocs`/`www`, then visit
     `http://localhost/veggie-mart/`
   - **PHP built-in server**: from inside the project folder run:
     ```
     php -S localhost:8000
     ```
     then visit `http://localhost:8000`

## Project structure
```
veggie-mart/
├── config/db.php          # DB connection (PDO)
├── includes/              # header, footer, shared functions
├── css/style.css          # all styling
├── js/script.js           # quantity steppers, payment toggle, card formatting
├── index.php              # home page / product catalog
├── signup.php / login.php / logout.php
├── add_to_cart.php        # cart insert/upsert logic
├── cart.php               # view / update / remove cart items
├── checkout.php           # delivery + payment form
├── process_order.php      # order creation + simulated payment
├── order_success.php      # confirmation page
└── database.sql           # schema + seed data
```

## Going further (production notes)
- Replace the simulated payment block in `process_order.php` with a real
  gateway (Stripe, Razorpay, eSewa/Khalti, etc.) and only mark an order
  "paid" after the gateway confirms the charge.
- Add CSRF tokens to all forms.
- Add an admin panel to manage products and view orders.
- Add product images instead of emoji icons.
