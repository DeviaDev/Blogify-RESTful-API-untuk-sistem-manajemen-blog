# Blogify-RESTful-API-untuk-sistem-manajemen-blog

# Blog API with Categories and Pagination

RESTful API untuk sistem manajemen blog yang mendukung CRUD artikel, kategori, pencarian, pagination, dan autentikasi JWT.

## 📹 Demo Video 
Link Video : https://drive.google.com/file/d/1EFP6a5rslFvfaxHNyiiqKoxHf_dC0Lcr/view?usp=sharing

## 🛠️ Teknologi yang Digunakan

- **Framework:** Laravel 11
- **Database:** MySQL
- **Autentikasi:** JWT (tymon/jwt-auth)
- **Dokumentasi API:** Swagger (darkaonline/l5-swagger)

---

## ⚙️ Cara Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Lalu edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_api
DB_USERNAME=root
DB_PASSWORD=
```

Tambahkan juga konfigurasi JWT:

```env
JWT_SECRET=your_jwt_secret
```

Generate JWT secret:

```bash
php artisan jwt:secret
```

### 4. Migrasi Database

```bash
php artisan migrate
```

### 5. (Opsional) Seeder

```bash
php artisan db:seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://127.0.0.1:8000/api`

---

## 📄 Dokumentasi API (Swagger)

Setelah server berjalan, buka:

```
http://127.0.0.1:8000/api/documentation
```

---

## 🔑 Autentikasi JWT

Endpoint yang membutuhkan autentikasi wajib menyertakan token di header:

```
Authorization: Bearer <token>
```

### Auth Endpoints

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST | `/api/auth/login` | Login dan dapatkan token |
| POST | `/api/auth/logout` | Logout (invalidate token) |
| GET | `/api/auth/me` | Data user yang sedang login |

---

## 📌 Endpoint API

### Artikel

| Method | Endpoint | Deskripsi | Auth |
|--------|----------|-----------|------|
| GET | `/api/articles` | Daftar artikel (dengan pagination) | ❌ |
| POST | `/api/articles` | Buat artikel baru | ✅ |
| GET | `/api/articles/{id}` | Detail artikel | ❌ |
| PUT | `/api/articles/{id}` | Update artikel | ✅ |
| DELETE | `/api/articles/{id}` | Hapus artikel | ✅ |
| GET | `/api/articles/search` | Cari artikel | ❌ |

### Kategori

| Method | Endpoint | Deskripsi | Auth |
|--------|----------|-----------|------|
| GET | `/api/categories` | Daftar kategori | ❌ |
| POST | `/api/categories` | Buat kategori baru | ✅ |

---

## 🔍 Query Parameters

### GET `/api/articles`

| Parameter | Default | Deskripsi |
|-----------|---------|-----------|
| `page` | 1 | Nomor halaman |
| `limit` | 10 | Jumlah artikel per halaman |

### GET `/api/articles/search`

| Parameter | Deskripsi |
|-----------|-----------|
| `category_id` | Filter berdasarkan kategori |
| `keyword` | Cari berdasarkan judul atau konten |
| `limit` | Jumlah hasil per halaman |

---

## 📦 Contoh Request & Response

### POST `/api/articles`

**Request Body:**
```json
{
  "title": "Judul Artikel",
  "content": "Isi artikel di sini...",
  "author": "Nama Penulis",
  "category_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Artikel berhasil dibuat.",
  "data": {
    "id": 1,
    "title": "Judul Artikel",
    "content": "Isi artikel di sini...",
    "author": "Nama Penulis",
    "category_id": 1,
    "created_at": "2026-04-09T10:00:00.000000Z",
    "updated_at": "2026-04-09T10:00:00.000000Z"
  }
}
```

### GET `/api/articles?page=1&limit=5`

**Response:**
```json
{
  "success": true,
  "message": "Daftar artikel berhasil diambil.",
  "data": [...],
  "meta": {
    "current_page": 1,
    "per_page": 5,
    "total": 20,
    "last_page": 4
  }
}
```

### Validation Error (422)

```json
{
  "success": false,
  "message": "Validasi gagal.",
  "errors": {
    "title": ["The title field is required."],
    "category_id": ["The selected category id is invalid."]
  }
}
```

---



Author
Nama   :Devianest Narendra Avinash
GitHub: https://github.com/DeviaDev
