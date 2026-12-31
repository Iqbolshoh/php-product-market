# 🛍️ PHP Product Market

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![PDO](https://img.shields.io/badge/PDO-prepared_statements-2E7D32?style=flat-square)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![No Composer](https://img.shields.io/badge/composer-not_needed-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**PHP Product Market** is a small **online store** written in plain **PHP 8**, **MySQL (PDO)** and **Tailwind CSS**. Shoppers register, browse products by category, collect them in a **shopping cart** with live totals (discounts, shipping and tax) and manage their profile. Admins get a separate **admin panel** with a dashboard and full product and category management, including image uploads. No framework, no Composer, no build step: a clean reference project for classic PHP + MySQL web development with a modern glassmorphism UI.

![Products page](./screenshots/products.jpg)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#-getting-started)
- [Project Structure](#-project-structure)
- [Database](#-database)
- [Tech Stack](#-tech-stack)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## ✨ Features

### 🛒 Store

- 🔐 **Register & log in.** AJAX forms with clear error messages, a show/hide password toggle and passwords stored with `password_hash()` (bcrypt).
- 🗂️ **Products by category.** A category filter bar with the active category highlighted, plus a responsive product grid.
- 🏷️ **Discount prices.** The sale price is shown with the old price struck through, and the cart charges the sale price.
- 🧺 **Shopping cart.** Add products, change quantities with **+ / −**, remove items, and see a badge with the item count in the header.
- 💵 **Order summary.** Subtotal, free shipping over $100 (otherwise $15), 5% estimated tax and the order total.
- 👤 **Profile.** Change your name and your password; the current password is checked first.

### 🛠️ Admin panel (`/admin`)

- 📊 **Dashboard.** Totals for products, categories, customers and items in carts, plus the latest products.
- 📦 **Products.** A table with image, sale/regular price and category name, and **add, edit and delete** actions.
- 🖼️ **Image upload or URL.** JPG, PNG, GIF or WEBP up to 5 MB, checked to be a real image, with a live preview. An external `http(s)` image link works too.
- 🏷️ **Categories.** Add, rename and delete categories, with a product count per category and a duplicate-name check.
- 📱 **Responsive.** A slide-in sidebar on phones.

### 🛡️ Security

- 🔑 **CSRF tokens** on every form that changes data, including add-to-cart, deletes and logout, compared with `hash_equals()`.
- 🧱 **PDO prepared statements** everywhere and escaped output in every view.
- 🚪 **Role check.** Only `admin` users can open the admin panel; shoppers are sent back to the store.
- 🔄 **Session id regenerated** on login and registration, which stops session fixation.
- 🙈 **Private errors.** Database errors are logged, not shown to visitors.

## 📸 Screenshots

### 🛒 Store

| Home | Products |
| :---: | :---: |
| ![Home](./screenshots/home.jpg) | ![Products](./screenshots/products.jpg) |
| **Filtered by category** | **Shopping cart** |
| ![Category filter](./screenshots/products-category.jpg) | ![Cart](./screenshots/cart.jpg) |
| **Empty cart** | **Profile** |
| ![Empty cart](./screenshots/cart-empty.jpg) | ![Profile](./screenshots/profile.jpg) |
| **Profile updated** | **Wrong current password** |
| ![Profile updated](./screenshots/profile-updated.jpg) | ![Password error](./screenshots/profile-password-error.jpg) |

### 🔐 Authentication

| Login | Wrong password |
| :---: | :---: |
| ![Login](./screenshots/login.jpg) | ![Login error](./screenshots/login-error.jpg) |
| **Register** | **Email already registered** |
| ![Register](./screenshots/register.jpg) | ![Register error](./screenshots/register-error.jpg) |

### 🛠️ Admin panel

| Dashboard | Products |
| :---: | :---: |
| ![Admin dashboard](./screenshots/admin-dashboard.jpg) | ![Admin products](./screenshots/admin-products.jpg) |
| **Add product** | **Validation error** |
| ![Add product](./screenshots/admin-add-product.jpg) | ![Add product error](./screenshots/admin-add-product-error.jpg) |
| **Product added** | **Edit product** |
| ![Product added](./screenshots/admin-add-product-success.jpg) | ![Edit product](./screenshots/admin-edit-product.jpg) |
| **Categories** | **Duplicate category name** |
| ![Categories](./screenshots/admin-categories.jpg) | ![Category error](./screenshots/admin-category-error.jpg) |
| **Category added** | |
| ![Category added](./screenshots/admin-category-added.jpg) | |

### 📱 Mobile

| Login | Register | Home | Products |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-login.jpg" alt="Mobile login" width="180"> | <img src="./screenshots/mobile-register.jpg" alt="Mobile register" width="180"> | <img src="./screenshots/mobile-home.jpg" alt="Mobile home" width="180"> | <img src="./screenshots/mobile-products.jpg" alt="Mobile products" width="180"> |
| **Cart** | **Profile** | **Admin dashboard** | **Admin menu** |
| <img src="./screenshots/mobile-cart.jpg" alt="Mobile cart" width="180"> | <img src="./screenshots/mobile-profile.jpg" alt="Mobile profile" width="180"> | <img src="./screenshots/mobile-admin-dashboard.jpg" alt="Mobile admin dashboard" width="180"> | <img src="./screenshots/mobile-admin-menu.jpg" alt="Mobile admin menu" width="180"> |
| **Admin products** | **Edit product** | | |
| <img src="./screenshots/mobile-admin-products.jpg" alt="Mobile admin products" width="180"> | <img src="./screenshots/mobile-admin-edit-product.jpg" alt="Mobile edit product" width="180"> | | |

## 🧭 How to Use

1. **Log in** with a demo account (see below), or **register** a new one. New accounts get the `user` role.
2. Open **Mahsulotlar** (products) and pick a **category**, or stay on **All**.
3. Click **Add to Cart** on any product. The cart icon in the header shows how many items you have.
4. Open the **cart** to change quantities with **+ / −** or **Remove** an item. Pressing **−** at quantity 1 removes the item. The order summary updates every time.
5. Click your **name** in the header to edit your profile or change your password.
6. As an **admin**, use the **Admin Panel** link in the header (or open `/admin/`) to manage products and categories.

> ℹ️ The **Checkout** button is a placeholder: the project stops at the cart and does not take orders or payments.

### 👥 Demo accounts

`database.sql` seeds two users that share the password **`IQBOLSHOH`**:

| Role | Email | Password |
| --- | --- | --- |
| 🛠️ Admin | `iilhomjonov777@gmail.com` | `IQBOLSHOH` |
| 🛒 User | `user@iqbolshoh.uz` | `IQBOLSHOH` |

> ⚠️ Change or remove these accounts before putting the app online.

## 🚀 Getting Started

### Requirements

- PHP **8.0+** with the **pdo_mysql** extension (PHP 8.3+ recommended)
- MySQL **5.7+** or MariaDB **10.3+**
- Any web server (Apache, Nginx, XAMPP/WAMP/MAMP) or PHP's built-in server
- An internet connection: Tailwind CSS loads from its CDN and the demo product images come from Unsplash

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-product-market.git
cd php-product-market
```

### 2️⃣ Create the database

`database.sql` creates a database named `product_market_db` (only if it does not exist yet, so an existing database is never dropped). It then adds the `users`, `categories`, `products` and `carts` tables with the demo data: 2 users, 5 categories and 12 products.

```bash
mysql -u root -p < database.sql
```

### 3️⃣ Configure the connection

Edit the constants at the top of `db.php`:

| Constant | Default |
| --- | --- |
| `DB_SERVER` | `localhost` |
| `DB_USERNAME` | `root` |
| `DB_PASSWORD` | *(empty)* |
| `DB_NAME` | `product_market_db` |

### 4️⃣ Run it

```bash
php -S localhost:8000
```

Or copy the folder into your server's web root (`htdocs`, `www`, …). Make sure the web server can write to the project folder: the admin panel creates `uploads/products/` for uploaded images.

### 5️⃣ Open it in your browser

<http://localhost:8000>. You will be redirected to the login page.

## 🗂 Project Structure

```
php-product-market/
├── index.php              # Home page (hero)
├── products.php           # Product grid with category filter + add-to-cart
├── cart.php               # Cart, order summary, add-to-cart handler
├── update-cart.php        # + / − quantity (POST, CSRF)
├── delete-cart.php        # Remove a cart item (POST, CSRF)
├── profile.php            # Edit name, change password (AJAX)
├── db.php                 # DB settings, Database class (PDO helpers), CSRF helpers
├── database.sql           # Schema and demo data
├── components/
│   ├── header.php         # Store header: logo, nav, cart badge, profile, logout
│   └── footer.php         # Store footer + logout script
├── login/index.php        # Login form (AJAX)
├── register/index.php     # Registration form (AJAX)
├── logout/index.php       # Ends the session (POST, CSRF)
├── admin/
│   ├── index.php          # Dashboard with store totals
│   ├── products.php       # Products table
│   ├── add_product.php    # Add / edit product (?id=), image upload or URL
│   ├── delete_product.php # Delete a product (POST, CSRF)
│   ├── categories.php     # Categories table
│   ├── add_category.php   # Add / rename category (?id=)
│   ├── delete_category.php# Delete a category (POST, CSRF)
│   └── components/        # Admin layout: header (sidebar) and footer
├── uploads/products/      # Uploaded product images (created on first upload, git-ignored)
├── screenshots/           # Images used in this README
└── LICENSE
```

## 🗄 Database

| Table | Purpose |
| --- | --- |
| `users` | Name, unique email, bcrypt password, role (`admin` / `user`) |
| `categories` | Category names |
| `products` | Name, image (URL or uploaded file), description, price, optional discount price, category (set to `NULL` when the category is deleted) |
| `carts` | One row per user and product with a quantity; rows go away with their user or product |

## 🛠 Tech Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

## 🤝 Contributing

Contributions are welcome! Some ideas:

- 💳 a real checkout: orders and order history (the **Checkout** button is still a placeholder);
- 🔎 product search, sorting and pagination;
- 📄 a product details page;
- 👥 user management in the admin panel;
- 🌐 a mobile navigation menu for the store header;
- 🧪 automated tests.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
