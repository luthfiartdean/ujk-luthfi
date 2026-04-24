# Laundry Kiloan - Sistem Manajemen Laundry

Aplikasi web untuk mengelola pesanan laundry dengan fitur autentikasi JWT, CRUD order, dan database terintegrasi.

---

## 📋 Fitur Utama

- ✅ **Register & Login** dengan JWT Authentication
- ✅ **CRUD Laundry Orders** (Create, Read, Update, Delete)
- ✅ **Validasi Input** di API dan Web
- ✅ **Authorization** - User hanya bisa akses order mereka sendiri
- ✅ **Responsive Web Interface** dengan Blade Template
- ✅ **REST API** untuk integrasi mobile/third-party
- ✅ **Database MySQL** dengan Eloquent ORM

---

## 🛠️ Tech Stack

- **Backend**: Laravel 11
- **Authentication**: JWT (tymondesigns/jwt-auth)
- **Database**: MySQL
- **Frontend**: Blade Template + HTML/CSS
- **API Client Testing**: Thunder Client / Postman

---

## 📦 Instalasi

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js & npm (optional)

### Register
POST /api/auth/register
Content-Type: application/json

{
  "name": "Admin",
  "email": "admin@mail.com",
  "password": "rahasia123"
}

Response: 201 Created
{
  "message": "register sukses",
  "token": "eyJ0eXAi...",
  "token_type": "Bearer",
  "expires_in": 3600
}
### Login
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@mail.com",
  "password": "rahasia123"
}

Response: 200 OK
{
  "message": "login sukses",
  "token": "eyJ0eXAi...",
  "token_type": "Bearer",
  "expires_in": 3600
}
### Logout
POST /api/auth/logout
Authorization: Bearer <token>

Response: 200 OK
{
  "message": "logout sukses"
}
### Curent User
GET /api/auth/me
Authorization: Bearer <token>

Response: 200 OK
{
  "id": 1,
  "name": "Admin",
  "email": "admin@mail.com",
  "created_at": "2026-04-24T10:00:00.000000Z"
}
### Lundry Orders CRUD
Get all

GET /api/laundry-orders
Authorization: Bearer <token>

Response: 200 OK
[
  {
    "id": 1,
    "user_id": 1,
    "customer_name": "Budi Santoso",
    "phone": "08987654321",
    "weight_kg": "3.50",
    "price_per_kg": 7000,
    "total_price": 24500,
    "status": "baru",
    "notes": "Cuci kering saja",
    "created_at": "2026-04-24T10:35:00.000000Z",
    "updated_at": "2026-04-24T10:35:00.000000Z"
  }
]

Creat Order

POST /api/laundry-orders
Authorization: Bearer <token>
Content-Type: application/json

{
  "customer_name": "Budi Santoso",
  "phone": "08987654321",
  "weight_kg": 3.5,
  "status": "baru",
  "notes": "Cuci kering saja"
}

Response: 201 Created
{
  "message": "Order berhasil dibuat",
  "data": { ... }
}

Get Single Order
GET /api/laundry-orders/1
Authorization: Bearer <token>

Response: 200 OK
{
  "id": 1,
  "user_id": 1,
  ...
}

Update Order
PUT /api/laundry-orders/1
Authorization: Bearer <token>
Content-Type: application/json

{
  "customer_name": "Budi Santoso (Updated)",
  "phone": "08987654321",
  "weight_kg": 4.0,
  "status": "proses",
  "notes": "Cuci kering + setrika"
}

Response: 200 OK
{
  "message": "Order berhasil diupdate",
  "data": { ... }
}

Delete Order
DELETE /api/laundry-orders/1
Authorization: Bearer <token>

Response: 200 OK
{
  "message": "Order berhasil dihapus"
}

### Database Shcema

id (PK, Auto Increment)
name (VARCHAR 255)
email (VARCHAR 255, UNIQUE)
password (VARCHAR 255)
email_verified_at (TIMESTAMP, nullable)
remember_token (VARCHAR 100, nullable)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)

### Loundry Orders Table
id (PK, Auto Increment)
user_id (FK to users.id, ON DELETE CASCADE)
customer_name (VARCHAR 120)
phone (VARCHAR 30, nullable)
weight_kg (DECIMAL 8,2)
price_per_kg (INT, default 7000)
total_price (INT)
status (ENUM: 'baru', 'proses', 'selesai', 'diambil')
notes (TEXT, nullable)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)