# PHP MVC ShoeShop

A full-stack e-commerce website for selling shoes, developed with PHP and MySQL using the **Model-View-Controller (MVC)** architectural pattern.

The project provides a complete shopping experience for customers and a dedicated administration panel for managing products, categories, and orders.

## About This Project

- **Developer:** Hosein Ghodrati
- **Created:** September 20, 2026
- **Architecture:** Model-View-Controller (MVC)
- **Role:** Front-End & Back-End Development
- **Contact:** hoseinqodrati5@gmail.com

## Project Overview

PHP MVC ShoeShop is an online shoe store designed to demonstrate the development of a dynamic e-commerce application using PHP and MySQL.

The application separates business logic, data management, and user interface through the MVC architecture.

## Features

### Admin Dashboard
- Add, edit, and delete products
- Manage product categories
- View and manage customer orders
- Update order statuses
- Administrator authentication

### User Panel
- User registration and login
- Browse products and categories
- View recently added products
- Add products to the shopping cart
- Checkout process
- Payment functionality

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Page structure |
| CSS3 | Styling |
| Bootstrap | Responsive UI |
| JavaScript | Client-side interactions |
| PHP | Server-side development |
| MySQL | Database management |
| Composer | Dependency management |

## Screenshots

### User Interface

<img width="1901" height="866" alt="Screenshot 2026-11-13 162322" src="https://github.com/user-attachments/assets/64f68b63-ce18-4a27-8b62-e9cb78f43ed6" />


### Admin Dashboard

<img width="1919" height="867" alt="Screenshot 2026-11-13 162307" src="https://github.com/user-attachments/assets/907d082b-c2f7-4f12-abe2-07f67a8709fb" />

## 🔐 Demo Login Credentials

You can use the following accounts to test the application:

### Admin Account
- **Username:** `admin`
- **Password:** `123`

### User Account
- **Username:** `user1`
- **Password:** `123456`

You can also view or modify the credentials by importing the provided database into phpMyAdmin.
## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer
- XAMPP or another local PHP development environment
- A modern web browser

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Hosein-ghodrati/PHP-MVC-ShoeShop.git
```

### 2. Install Dependencies

Navigate to the project directory:

```bash
cd PHP-MVC-ShoeShop
```

Install dependencies:

```bash
composer install
```

### 3. Configure the Database

1. Start Apache and MySQL from XAMPP.
2. Open `http://localhost/phpmyadmin`.
3. Create a database named `shop`.
4. Import the project's SQL database file, if included.
5. Configure the database connection settings.

### 4. Run the Application

Open your browser:

```text
http://localhost/PHP-MVC-ShoeShop/
```

## Project Structure

- `admin/` — Administration panel
- `client/` — Customer-facing application
- `config/` — Application configuration
- `assets/` — CSS, JavaScript, and front-end resources
- `img/` — Image resources
- `media/` — Media files
- `index.php` — Application entry point

## Author

**Hosein Ghodrati**

- GitHub: [Hosein-ghodrati](https://github.com/Hosein-ghodrati)
- Email: hoseinqodrati5@gmail.com

---

*Developed as a full-stack PHP and MySQL e-commerce project.*
