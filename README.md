# 🗂️ PHP MVC CRUD Application

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MVC](https://img.shields.io/badge/Pattern-MVC-059669?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-F59E0B?style=for-the-badge)

A full-stack **CRUD** (Create, Read, Update, Delete) application built with **PHP**, **MySQL**, and **Bootstrap 5**, following the **MVC (Model-View-Controller)** design pattern for clean separation of concerns and maintainable, scalable code.

---

## 📋 Table of Contents

- [About](#-about)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [MVC Architecture](#-mvc-architecture)
- [Getting Started](#-getting-started)
- [Database Setup](#-database-setup)
- [Usage](#-usage)
- [Screenshots](#-screenshots)
- [Contributing](#-contributing)
- [License](#-license)

---

## 📖 About

This project is a clean, production-ready CRUD application that demonstrates best practices in PHP web development. It uses the **MVC pattern** to separate business logic (Model), user interface (View), and request handling (Controller), making the codebase easy to maintain, extend, and test.

---

## ✨ Features

- ✅ Full **CRUD** operations — Create, Read, Update, Delete
- ✅ **MVC architecture** — clean separation of concerns
- ✅ **Bootstrap 5** — responsive, mobile-first UI
- ✅ **PDO with prepared statements** — secure, SQL-injection-safe database queries
- ✅ **Server-side validation** — input sanitization and error handling
- ✅ **Flash messages** — success and error notifications
- ✅ **Pagination** — efficient data browsing
- ✅ **Search & filter** — quick record lookup
- ✅ **RESTful routing** — clean and intuitive URL structure

---

## 🛠️ Tech Stack

| Layer      | Technology              |
|------------|-------------------------|
| Backend    | PHP 8.x                 |
| Database   | MySQL 8.x               |
| Frontend   | Bootstrap 5, HTML5, CSS3 |
| Pattern    | MVC (Model-View-Controller) |
| DB Access  | PDO (PHP Data Objects)  |
| Server     | Apache / Nginx          |

---

## 📁 Project Structure

```
php-mvc-crud/
├── app/
│   ├── Controllers/         # Handle HTTP requests & responses
│   │   └── ProductController.php
│   ├── Models/              # Database logic & business rules
│   │   └── Product.php
│   └── Views/               # HTML templates (UI layer)
│       ├── layouts/
│       │   └── main.php     # Shared layout (header, footer)
│       └── products/
│           ├── index.php    # List all records
│           ├── create.php   # Create form
│           ├── edit.php     # Edit form
│           └── show.php     # Single record detail
├── config/
│   ├── app.php              # App constants & settings
│   └── database.php         # DB connection (PDO singleton)
├── database/
│   └── schema.sql           # SQL schema & seed data
├── public/
│   ├── index.php            # Front controller (entry point)
│   ├── .htaccess            # URL rewriting (Apache)
│   └── assets/
│       ├── css/
│       └── js/
├── .env.example             # Environment variables template
├── .gitignore
└── README.md
```

---

## 🏗️ MVC Architecture

```
Browser Request
      │
      ▼
 public/index.php        ← Front Controller (routes all requests)
      │
      ▼
 Controller              ← Handles logic, validates input, coordinates flow
      │         │
      ▼         ▼
   Model      View
(DB queries) (HTML output)
```

| Component      | Responsibility                                              |
|----------------|-------------------------------------------------------------|
| **Model**      | Interacts with the database (queries, validation, business logic) |
| **View**       | Renders the HTML templates shown to the user               |
| **Controller** | Receives requests, calls the Model, passes data to the View |

---

## 🚀 Getting Started

### Prerequisites

- PHP >= 8.0
- MySQL >= 8.0
- Apache or Nginx with `mod_rewrite` enabled
- Composer *(optional, if using dependencies)*

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/php-mvc-crud.git
   cd php-mvc-crud
   ```

2. **Configure your environment**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your local database credentials:
   ```env
   DB_HOST=localhost
   DB_NAME=mvc_crud_db
   DB_USER=root
   DB_PASS=your_password
   ```

3. **Set up the database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

4. **Configure your web server**

   **Apache** — ensure `mod_rewrite` is enabled, then point the document root to `/public`:
   ```
   DocumentRoot /path/to/php-mvc-crud/public
   ```

   **Nginx** — add a rewrite rule:
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```

5. **Open in your browser**
   ```
   http://localhost/php-mvc-crud/public
   ```

---

## 🗄️ Database Setup

The `database/schema.sql` file includes:

- Table creation statements
- Foreign key constraints
- Sample seed data to get started immediately

```sql
-- Example
CREATE TABLE products (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(200) NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock       INT UNSIGNED NOT NULL DEFAULT 0,
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## 📌 Usage

| Action        | URL                          | Method |
|---------------|------------------------------|--------|
| List all      | `/products`                  | GET    |
| View one      | `/products/show/{id}`        | GET    |
| Create form   | `/products/create`           | GET    |
| Store new     | `/products/store`            | POST   |
| Edit form     | `/products/edit/{id}`        | GET    |
| Update record | `/products/update/{id}`      | POST   |
| Delete record | `/products/delete/{id}`      | POST   |

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a new branch: `git checkout -b feature/your-feature-name`
3. Commit your changes: `git commit -m 'Add some feature'`
4. Push to the branch: `git push origin feature/your-feature-name`
5. Open a Pull Request

---

## 📄 License

This project is licensed under the **MIT License** — see the [LICENSE](LICENSE) file for details.

---

<p align="center">Built with ❤️ using PHP, MySQL & Bootstrap 5</p>
