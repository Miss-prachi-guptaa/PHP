<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# 🚀 FirstProject — Laravel CRUD API Application

A beginner-friendly backend application built with Laravel and MySQL to understand core backend development concepts like Routing, MVC Architecture, Database Integration, CRUD Operations, and REST APIs.

---

## 📌 Features

* ✅ Laravel MVC Architecture
* ✅ MySQL Database Integration
* ✅ Database Migrations
* ✅ Eloquent ORM
* ✅ CRUD Operations
* ✅ RESTful APIs
* ✅ API Testing using Postman
* ✅ Routing & Controllers
* ✅ JSON API Responses

---

## 🛠️ Tech Stack

* **Backend:** Laravel 12
* **Language:** PHP
* **Database:** MySQL
* **API Testing:** Postman
* **Version Control:** Git & GitHub

---

# 📂 Project Structure

```bash
app/
routes/
resources/
database/
public/
config/
```

---

# ⚡ Installation & Setup

## 1️⃣ Clone Repository

```bash
git clone https://github.com/your-username/firstproject.git
```

---

## 2️⃣ Move into Project

```bash
cd firstproject
```

---

## 3️⃣ Install Dependencies

```bash
composer install
```

---

## 4️⃣ Configure Environment

Create `.env` file and configure database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=firstproject_db
DB_USERNAME=root
DB_PASSWORD=
```

---

## 5️⃣ Run Migrations

```bash
php artisan migrate
```

---

## 6️⃣ Start Development Server

```bash
php artisan serve
```

Server will run on:

```bash
http://127.0.0.1:8000
```

---

# 📡 API Endpoints

| Method | Endpoint             | Description        |
| ------ | -------------------- | ------------------ |
| GET    | `/api/students`      | Get all students   |
| POST   | `/api/students`      | Create new student |
| GET    | `/api/students/{id}` | Get single student |
| PUT    | `/api/students/{id}` | Update student     |
| DELETE | `/api/students/{id}` | Delete student     |

---

# 🧠 Concepts Learned

* Laravel Routing
* Controllers
* Models
* Request & Response Flow
* Database Migrations
* Seeders
* REST APIs
* JSON Responses
* Eloquent ORM
* CRUD Operations
* API Testing with Postman

---

# 🚀 Future Improvements

* Authentication using Laravel Sanctum
* Form Validation
* Pagination
* File Upload APIs
* Frontend Integration with React

---

# 👩‍💻 Author

**Prachi Gupta**

Backend Developer | Learning Laravel & API Development 🚀
