# eShop — PHP & JavaScript E-Commerce Platform

A fully functional local e-commerce platform built with PHP (OOP), MySQL, JavaScript, and Bootstrap 5. Supports two user types: customers and sellers.

## Features

### Customer
- Register and login
- Browse and search products
- Add to cart (JavaScript + localStorage)
- Checkout and place orders
- View order history

### Seller
- Register and login
- Dashboard with stats (products, orders, revenue)
- Add, edit, delete products with image upload
- View customer orders

## Tech Stack

- **Backend:** PHP 8.4 (OOP, PDO)
- **Database:** MySQL 8
- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons
- **JavaScript:** Vanilla JS (cart, fetch API)
- **Server:** Laravel Herd (local)

## Database Schema

users — id, name, email, password, role, created_at
products — id, seller_id, name, description, price, stock, image, created_at
orders — id, customer_id, total, status, address, created_at
order_items — id, order_id, product_id, quantity, price

## Project Structure

```

eshop/
├── config/database.php # PDO singleton connection
├── classes/
│ ├── User.php # register(), login()
│ ├── Product.php # CRUD + image upload
│ └── Order.php # create(), getById(), getByCustomer()
├── pages/
│ ├── register.php # Registration form
│ ├── login.php # Login form
│ ├── logout.php # Session destroy
│ ├── cart.php # Cart page
│ ├── checkout.php # Checkout form
│ ├── order_confirmation.php # Order success page
│ ├── my_orders.php # Customer order history
│ ├── product.php # Product detail page
│ └── seller/
│ ├── dashboard.php # Seller dashboard + stats
│ ├── add_product.php # Add product form
│ ├── edit_product.php # Edit product form
│ ├── delete_product.php # Delete product
│ └── orders.php # Seller order view
├── includes/
│ ├── header.php # Navbar + Bootstrap
│ ├── footer.php # Footer + scripts
│ ├── sanitize.php # Input sanitization helpers
│ ├── auth_customer.php # Customer auth guard
│ └── auth_seller.php # Seller auth guard
├── assets/
│ ├── css/style.css # Custom styles
│ └── js/cart.js # Cart logic (localStorage + session sync)
└── images/ # Uploaded product images

```

## Requirements

- PHP 8.0+
- MySQL 8.0+
- Laravel Herd (or WAMP/XAMPP)
- Composer (optional)

## Installation

```bash
# 1. Clone the repo into your Herd folder
cd C:\Users\YourName\Herd
git clone https://github.com/TOMMMMMMMMMMMMP/eShop.git
cd eShop
herd link

# 2. Create the database
# Open MySQL and run the SQL from database/schema.sql

# 3. Configure DB credentials
# Edit config/database.php and set your MySQL password

# 4. Open in browser
# http://eshop.test
```

## How to use

1. Go to `http://eshop.test/pages/register.php`
2. Create a **Seller** account → add products
3. Create a **Customer** account → browse, add to cart, checkout
4. View orders in "My Orders" or seller's "Orders" page

## Screenshots

### Customer

![Homepage](assets/screenshots/homepage.png)
![Details](assets/screenshots/details.png)
![Cart](assets/screenshots/cart.png)
![Checkout](assets/screenshots/checkout.png)
![Order confirmed.png](assets/screenshots/order-confirmed.png)

### Seller

![Dashboard](assets/screenshots/dashboard.png)
![Orders](assets/screenshots/orders.png)
