<div align="center">
  
<p align="SecureNestBD">
<!--<img src="images/securenestbd-logo.png" alt="SecureNestBD" height="56"> -->

### An online store for CCTV cameras, digital lockers and security packages in Bangladesh

[![Live demo](https://img.shields.io/badge/Live%20demo-securenestbd.page.gd-ffd98d?style=for-the-badge&labelColor=0b1220)](https://securenestbd.page.gd)

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?logo=javascript&logoColor=black)

</div>

<p align="center">
  <img src="docs/screenshots/home.png" alt="SecureNestBD homepage" width="900">
</p>

## About

SecureNestBD is a PHP and MySQL e-commerce web app for home and office security products. Customers can browse CCTV cameras, digital safes and bundled packages, add them to a cart and check out. Admins manage products, orders, customers and other admins from a separate panel.

Products are priced **per day** (a rental/service model), and packages offer up to 70% off, which the admin refunds after the order.

**Live demo:** https://securenestbd.page.gd

## Features

### Store
- **Homepage** with an auto-playing banner carousel, live product and brand counts, category cards and a "Products you might like" grid
- **Categories and search**: browse CCTV cameras, lockers & vaults or packages, or search by keyword
- **Product pages** with hover-to-zoom photos, a quantity stepper, stock status, delivery info and specifications
- **Shopping cart** with per-item prices, an order summary, remove item and clear cart
- **Checkout**: standard checkout, or a mobile-payment page for bKash, Nagad and Rocket (demo QR code only)
- **Accounts**: sign up, log in and log out, with the delivery address saved to the profile
- **Responsive design** for phones, tablets and desktops, with scroll animations and a sticky navigation bar

### Admin panel (`/admin`)
- **Admin-only access:** the Admin link in the navigation bar only appears for a logged-in admin. Admins sign in at `/admin/login.php`
- **Products:** add, edit, delete and search
- **Orders:** view all, mark as done or pending, delete
- **Customers:** view, edit, delete and search
- **Admin accounts:** add, edit and delete (an admin can't delete their own account)

## Screenshots

| Product page | Cart |
|---|---|
| <img src="docs/screenshots/product.png" alt="Product page"> | <img src="docs/screenshots/cart.png" alt="Shopping cart"> |

| Category page | Login |
|---|---|
| <img src="docs/screenshots/category.png" alt="Packages category"> | <img src="docs/screenshots/login.png" alt="Login page"> |

<p align="center"><img src="docs/screenshots/mobile.png" alt="Mobile view" width="260"></p>

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8 (sessions, server-side rendering) |
| Database | MySQL / MariaDB |
| Frontend | HTML, Bootstrap 5, custom CSS (`assets/css/theme.css`), vanilla JavaScript (`assets/js/theme.js`) |
| Fonts and icons | Poppins (Google Fonts), Font Awesome |
| Hosting | InfinityFree (Apache, PHP 8.3, MariaDB) |

## Run it locally (XAMPP)

1. **Install [XAMPP](https://www.apachefriends.org/)** with PHP 8, then start **Apache** and **MySQL** from the XAMPP Control Panel.
2. **Clone the repo** into the web folder:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Skyborg141/SecureNestBD.git SecureNestBD
   ```
3. **Create the database.** Open http://localhost/phpmyadmin, create a database named `securenestbd`, open **Import** and import `SQL/securenestbd.sql`.
4. **Check `db_config.php`.** The defaults (`localhost`, `root`, empty password, `securenestbd`) already match a fresh XAMPP install.
5. **Open the site** at http://localhost/SecureNestBD/

## Deploy (InfinityFree or any PHP + MySQL host)

1. Create a MySQL database in the hosting control panel and import `SQL/securenestbd.sql` with phpMyAdmin.
2. Upload the project files directly into `htdocs`, so that `index.php` is at the top level.
3. Edit `db_config.php` with the host, username, password and database name from the control panel.

## Demo accounts

| Role | Email | Password |
|---|---|---|
| Admin (`/admin/login.php`) | `admin@example.com` | `admin` |
| Customer | `customer1@example.com` | `Demo1234` |
| Customer | `customer2@example.com` | `Demo1234` |

These accounts come with `SQL/securenestbd.sql` for local testing. The live demo uses a different admin password, and you should change it on any public deployment.

## Project structure

```
├── admin/                 # Admin panel: products, orders, customers, admins
│   └── includes/          # Admin header, head and functions
├── assets/
│   ├── css/theme.css      # Site design: colours, layout, animations
│   └── js/theme.js        # Interface effects: scroll reveal, sticky nav, zoom, stepper
├── docs/screenshots/      # Images used in this README
├── images/                # Product photos, banners and interface images
├── includes/
│   ├── head.php           # <head>, session start and shared assets
│   ├── header.php         # Navigation bar
│   ├── footer.php         # Footer and scripts
│   ├── product_card.php   # Reusable product card
│   └── functions.php      # Database queries, auth, cart and orders
├── SQL/securenestbd.sql   # Database schema and sample data
├── db_config.php          # Database connection settings
├── index.php              # Homepage
├── search.php             # Category and search results
├── product.php            # Product details
├── cart.php               # Shopping cart
├── final.php              # Order confirmation
├── final1.php             # Mobile payment page (demo)
├── login.php / signUp.php / logout.php
└── README.md
```

## Database

| Table | Purpose |
|---|---|
| `item` | Products: title, brand, category (`cctv`, `locker`, `package`), details, search tags, image, stock, price per day |
| `user` | Customer accounts and delivery addresses |
| `orders` | Orders: product, customer, quantity, date and status (0 = pending, 1 = done) |
| `admin` | Admin accounts |

## Known limitations

This is a learning project. These are things to fix before real-world use:

- **Passwords are stored as plain text.** They should be hashed with `password_hash()` and checked with `password_verify()`.
- **Queries insert user input directly.** They should use prepared statements to prevent SQL injection.
- **The bKash/Nagad/Rocket page is a demo.** No real payment gateway is connected, and orders are placed without payment.
- **The cart lives in the PHP session,** so it's lost when the session ends.
