# Luxe Threads — Fashion E-commerce (PHP + MySQL + XAMPP)

## Features
- Product catalog with category filter (Men / Women / Kids / Accessories)
- Product detail page with Add to Bag
- Session-based shopping cart (update qty, remove items)
- Customer registration & login (passwords hashed with bcrypt)
- Checkout (Cash on Delivery) that saves orders to the database and reduces stock
- Order confirmation page
- **Admin panel**: dashboard stats, add/edit/delete products (with image upload), view & update order status

## Setup Steps (XAMPP)

1. **Copy the project folder**
   Copy the entire `ecommerce` folder into your XAMPP `htdocs` directory:
   - Windows: `C:\xampp\htdocs\ecommerce`
   - Mac: `/Applications/XAMPP/htdocs/ecommerce`
   - Linux: `/opt/lampp/htdocs/ecommerce`

2. **Start Apache and MySQL**
   Open the XAMPP Control Panel and click **Start** next to Apache and MySQL.

3. **Create the database**
   - Go to `http://localhost/phpmyadmin`
   - Click **Import** in the top menu
   - Choose the file `database.sql` from the project folder
   - Click **Go** — this creates the `luxe_threads` database with sample products and an admin account

4. **Open the website**
   Visit: `http://localhost/ecommerce/`

5. **Login as Admin**
   - Go to `http://localhost/ecommerce/login.php`
   - Email: `admin@luxethreads.com`
   - Password: `admin123`
   - You'll be redirected automatically to the Admin Dashboard (`admin/dashboard.php`)
   - ⚠️ Change this password (or create a new admin user) before using this in real life.

6. **Add real product photos (optional)**
   Drop image files into the `images/` folder using the filenames listed in `database.sql`
   (e.g. `shirt1.jpg`). Without real images, the site shows a neat text placeholder instead — it still works fine.

## Folder Structure
```
ecommerce/
├── config/db.php          -> database connection
├── includes/               -> shared header/footer
├── css/style.css           -> all styling
├── images/                 -> product photos go here
├── admin/                  -> admin panel (dashboard, products, orders)
├── index.php                -> homepage / product listing
├── product.php               -> single product page
├── cart.php                   -> shopping cart
├── login.php / register.php / logout.php
├── checkout.php / order_success.php
└── database.sql              -> import this in phpMyAdmin first
```

## Notes
- If your MySQL root user has a password, update it in `config/db.php` (`$dbPass`).
- Everything uses prepared statements to avoid SQL injection.
- Passwords are hashed using PHP's `password_hash()` (bcrypt).
