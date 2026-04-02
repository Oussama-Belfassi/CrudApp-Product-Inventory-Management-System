# CrudApp

> A clean, structured inventory management system built with PHP, MySQL & Bootstrap — following the MVP design pattern.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## About

CrudApp is a full-stack web application for managing products and inventory records. It provides a clean interface to **Create, Read, Update, and Delete** product data — built on a solid **Model-View-Presenter (MVP)** architecture that keeps business logic, presentation, and data access cleanly separated.

---

## Features

- **Full CRUD Operations** — Add, view, update, and delete products with full form validation and error handling.
- **MVP Architecture** — Clean separation between Model, View, and Presenter layers for maintainable and scalable code.
- **Responsive UI** — Bootstrap 5-powered interface that works seamlessly on desktop and mobile.
- **MySQL Integration** — Efficient relational data storage with prepared statements for security.

---

## Architecture — MVP Pattern

| Layer | Responsibility |
|-------|---------------|
| **Model** | Handles all database queries and product data logic via MySQL |
| **View** | Bootstrap templates that display data — no business logic included |
| **Presenter** | Bridges View and Model — processes input and drives UI updates |

---

## Tech Stack

- **Backend:** PHP 8+
- **Database:** MySQL 8 with PDO
- **Frontend:** Bootstrap 5, HTML5, CSS3
- **Server:** Apache (XAMPP / WAMP)

---

## Getting Started

```bash
# 1. Clone the repository
git clone https://github.com/your-username/CrudApp.git

# 2. Import the database
mysql -u root -p < database/crudapp.sql

# 3. Configure DB connection
cp config/config.example.php config/config.php

# 4. Start your local server (XAMPP / WAMP)
open http://localhost/CrudApp
```

---

## Project Structure

```
CrudApp/
├── config/          # Database configuration
├── model/           # Data access layer (MySQL queries)
├── view/            # Bootstrap HTML templates
├── presenter/       # Business logic & controller bridge
├── database/        # SQL schema and seed files
└── index.php        # Application entry point
```

---

## License

This project is licensed under the [MIT License](LICENSE).
