# HR Management System — Full-Stack (Oracle 23ai + Laravel + Vue 3)

Aplikasi manajemen data karyawan berbasis **Full-Stack Decoupled Architecture** yang mengintegrasikan kekuatan **Oracle Database 23ai Free (PL/SQL)** dengan **Laravel REST API** dan antarmuka *Single Page Application* modern menggunakan **Vue 3**.

## Tech Stack

| Layer | Teknologi |
| :--- | :--- |
| **Database** | Oracle Database 23ai Free (Tables, Foreign Keys, Stored Procedure, Audit Trigger) |
| **Back-End** | PHP 8.5, Laravel, `yajra/laravel-oci8`, Laravel Sanctum (Bearer Token), Eloquent API Resource |
| **Front-End** | Vue 3 (Composition API), Vite, Pinia, Vue Router (Navigation Guard), Axios, Tailwind CSS v4 |

## Fitur Utama

* **Autentikasi REST API:** Registrasi, Login, dan Logout berbasis *Bearer Token* menggunakan Laravel Sanctum + Pinia *auth store* + *Navigation Guard* di Vue Router.
* **CRUD Karyawan:** Tambah, edit, dan hapus data karyawan menggunakan *reusable modal* lengkap dengan penanganan *error* validasi `422` per kolom input.
* **Server-Side Pagination & Debounce Search:** Paginasi langsung dari Oracle Database, filter departemen, serta pencarian *case-insensitive* (`LOWER()`) dengan jeda *debounce* 350 ms.
* **Kenaikan Gaji Massal (Oracle PL/SQL):** Eksekusi *Stored Procedure* `sp_update_salary_by_dept` langsung dari API Laravel dengan *named parameter binding* (aman dari *SQL Injection*).
* **Audit Trail Otomatis (Oracle Trigger):** Setiap perubahan gaji (baik dari form edit maupun *Stored Procedure*) direkam otomatis oleh *Trigger* `trg_audit_salary` ke tabel `salary_audit_logs` dan ditampilkan pada halaman Riwayat Audit.
* **Export Laporan CSV:** Unduh laporan karyawan hasil filter dalam format CSV (*UTF-8 BOM Excel-ready*) menggunakan `StreamedResponse` dan Axios `blob`.

## Daftar Endpoint API

| Method | Endpoint | Autentikasi | Deskripsi |
| :--- | :--- | :---: | :--- |
| `POST` | `/api/register` | Publik | Mendaftarkan akun baru & menerbitkan token |
| `POST` | `/api/login` | Publik | Login & menerbitkan Bearer Token Sanctum |
| `POST` | `/api/logout` | Bearer | Mencabut token yang sedang aktif |
| `GET` | `/api/departments` | Bearer | Daftar departemen |
| `GET` | `/api/employees` | Bearer | Daftar karyawan (mendukung `?search=`, `?dept_id=`, `?page=`, `?per_page=`) |
| `POST` | `/api/employees` | Bearer | Menambah karyawan baru |
| `PUT` | `/api/employees/{id}` | Bearer | Memperbarui data karyawan |
| `DELETE` | `/api/employees/{id}` | Bearer | Menghapus data karyawan |
| `POST` | `/api/employees/raise-salary` | Bearer | Menjalankan Oracle Stored Procedure kenaikan gaji massal |
| `GET` | `/api/employees/export` | Bearer | Mengunduh laporan CSV berdasarkan filter aktif |
| `GET` | `/api/salary-logs` | Bearer | Riwayat perubahan gaji hasil rekaman Oracle Trigger |

## Tangkapan Layar

> *(Pastikan nama file di `docs/screenshots/` cocok dengan tautan di bawah ini, atau hapus bagian ini jika belum mengunggah gambar).*

![Halaman Login](docs/screenshots/login.png)
![Dashboard Karyawan](docs/screenshots/employees.png)
![Riwayat Audit Gaji](docs/screenshots/salary-logs.png)

## Cara Menjalankan Secara Lokal

### 1. Database (Oracle 23ai Free)
Jalankan skrip `backend/database/oracle/schema.sql` melalui Oracle SQL Developer untuk membuat tabel, *Stored Procedure*, *Trigger*, dan data awal.

### 2. Back-End (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
# Sesuaikan konfigurasi DB_HOST, DB_SERVICE_NAME, DB_USERNAME, dan DB_PASSWORD di .env
php artisan migrate
php artisan serve
```

### 3. Front-End (Vue 3)
```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```
Buka `http://localhost:5173` di browser.