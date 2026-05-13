# Coffee & FastFood Shop (Open Source)

An open-source e-commerce starter for coffee and fast-food products using:

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL / SQL
- C++ (optional recommendation utility)

## Features

- Product catalog (coffee + fast food)
- Category filtering
- Add-to-cart and quantity updates
- Checkout form with order creation
- MySQL schema and seed data
- Simple JSON API endpoints

## Project Structure

- `public/index.php` - storefront UI (HTML + PHP)
- `public/assets/css/style.css` - styling
- `public/assets/js/app.js` - dynamic catalog/cart behavior
- `public/api/products.php` - product listing API
- `public/api/order.php` - order creation API
- `config/database.php` - PDO connection
- `database/schema.sql` - tables
- `database/seed.sql` - demo products
- `cpp/recommendation_engine.cpp` - optional C++ utility

## Requirements

- PHP 8.1+
- MySQL 8+
- Web server (Apache/Nginx or PHP built-in server)

## Setup

1. Create database:
   - `CREATE DATABASE coffee_fastfood_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`

2. Import SQL:
   - Run `database/schema.sql`
   - Run `database/seed.sql`

3. Configure DB credentials:
   - Edit `config/database.php`

4. Start local server from project root:
   - `php -S localhost:8080 -t public`

5. Open:
   - `http://localhost:8080`

## API

- `GET /api/products.php`
  - Optional query: `?category=coffee` or `?category=fastfood`

- `POST /api/order.php`
  - JSON body:
    - `customer_name`
    - `customer_phone`
    - `customer_address`
    - `items`: array of `{ product_id, quantity }`

## Optional C++ Utility

Build and run:

- `g++ -std=c++17 cpp/recommendation_engine.cpp -o cpp/recommendation_engine`
- `./cpp/recommendation_engine`

This utility prints basic product-pair recommendations you can later integrate.

## Open Source License

This project is licensed under the MIT License. See `LICENSE`.
