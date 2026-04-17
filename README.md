# Laravel Books API

## Overview

This project is a RESTful API built using Laravel. It implements JWT-based authentication and provides a complete Books management module with CRUD operations, search, pagination, and soft delete functionality.

---

## Tech Stack

* Laravel 11
* PHP 8+
* MySQL
* JWT Authentication (tymon/jwt-auth)
* Postman (API Documentation)

---

## Features

* User Registration and Login using JWT
* Protected routes with authentication middleware
* Books CRUD operations
* Search functionality (title and author)
* Pagination support
* Soft delete using `_deleted` flag
* API documentation via Postman collection

---

## Clone Repository

### Using HTTPS

```bash
git clone https://github.com/YOUR_USERNAME/book-api.git
cd book-api
```

---

### Using SSH

Ensure you have SSH configured.

```bash
git clone git@github.com:akhil-singh533/BooksApI.git
cd BooksApI
```

---

## SSH Setup (If Not Configured)

### 1. Generate SSH Key

```bash
ssh-keygen -t ed25519 -C "your_email@example.com"
```

---

### 2. Add SSH Key to GitHub

```bash
cat ~/.ssh/id_ed25519.pub
```

Copy and add it to:

GitHub → Settings → SSH and GPG keys → New SSH Key

---

### 3. Test SSH Connection

```bash
ssh -T git@github.com
```

---

## Installation

### 1. Install Dependencies

```bash
composer install
```

---

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` file:

```env
DB_DATABASE=book_api
DB_USERNAME=root
DB_PASSWORD=
```

---

### 3. Run Migrations

```bash
php artisan migrate
```

---

### 4. JWT Setup

```bash
php artisan jwt:secret
```

---

### 5. Run Server

```bash
php artisan serve
```

---

## API Base URL

```
http://127.0.0.1:8000/api
```

---

## Authentication

### Register

POST `/api/auth/register`

```json
{
  "name": "Akhil",
  "email": "akhil@test.com",
  "password": "123456"
}
```

---

### Login

POST `/api/auth/login`

```json
{
  "email": "akhil@test.com",
  "password": "123456"
}
```

Response:

```json
{
  "token": "JWT_TOKEN"
}
```

---

### Profile (Protected)

GET `/api/auth/profile`

Header:

```
Authorization: Bearer TOKEN
```

---

## Books API (Protected)

### Create Book

POST `/api/books`

```json
{
  "title": "Laravel Book",
  "author": "Akhil",
  "price": 500,
  "published_date": "2024-01-01"
}
```

---

### Get All Books

GET `/api/books`

---

### Search Books

GET `/api/books?search=laravel`

---

### Get Single Book

GET `/api/books/{id}`

---

### Update Book

PUT `/api/books/{id}`

```json
{
  "title": "Updated Book",
  "author": "Akhil",
  "price": 700,
  "published_date": "2024-01-22"
}
```

---

### Delete Book (Soft Delete)

DELETE `/api/books/{id}`

Note: This sets `_deleted = 1` instead of permanently deleting the record.

---

## Authentication Details

All protected routes require a JWT token:

```
Authorization: Bearer TOKEN
```

---

## Database

SQL dump file included:

```
book_api.sql
```

---

## API Documentation

Postman collection included:

```
Documentation Books API.postman_collection.json
```

Import this into Postman to test all endpoints.

---

## Important Notes

* `.env` file is not included for security reasons.
* Use `.env.example` to create your environment file.
* Ensure database is configured before running migrations.

---

## Author

Akhil Singh

---
