# KuyStudio Backend - Task Management

Backend API sederhana untuk manajemen tugas (Task Management) menggunakan Laravel 12 dengan penerapan Clean Architecture (Repository & Service Pattern).

## 📋 Requirements

Pastikan lingkungan pengembangan Anda memenuhi persyaratan berikut:

- **PHP**: >= 8.2
- **Composer**: Versi terbaru
- **Database**: MySQL, PostgreSQL, atau SQLite
- **Laravel**: Versi 11/12

## 🚀 Cara Install

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

1. **Clone Repository** (Jika belum ada)
   ```bash
   git clone <repository-url>
   cd kuystudio-backend-rendra
   ```

2. **Install Dependency**
   Install semua pustaka PHP yang dibutuhkan menggunakan Composer.
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file contoh `.env` dan sesuaikan konfigurasi database Anda.
   ```bash
   cp .env.example .env
   ```
   
   Buka file `.env` dan atur koneksi database:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Jika menggunakan SQLite, cukup set `DB_CONNECTION=sqlite`)*

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi Database**
   Membuat tabel `tasks` dan tabel bawaan Laravel lainnya.
   ```bash
   php artisan migrate
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi akan berjalan di `http://localhost:8000`.

---

## 🔌 API Endpoints

Berikut adalah daftar endpoint API yang tersedia untuk fitur Task Management.

### Base URL
`http://localhost:8000/api`

### 1. List Semua Tasks
Menampilkan daftar tugas (dengan pagination).

- **Method**: `GET`
- **Endpoint**: `/tasks`
- **Response Sukses**:
  ```json
  {
      "success": true,
      "data": { ... },
      "message": "Tasks retrieved successfully."
  }
  ```

### 2. Detail Task
Menampilkan detail satu tugas berdasarkan ID.

- **Method**: `GET`
- **Endpoint**: `/tasks/{id}`
- **Contoh**: `/tasks/1`

### 3. Buat Task Baru
Membuat tugas baru.

- **Method**: `POST`
- **Endpoint**: `/tasks`
- **Body (JSON)**:
  ```json
  {
      "title": "Selesaikan fitur login",
      "status": "pending"  // Opsional: 'pending' atau 'done'
  }
  ```

### 4. Update Task
Memperbarui judul atau status tugas.

- **Method**: `PUT` atau `PATCH`
- **Endpoint**: `/tasks/{id}`
- **Body (JSON)**:
  ```json
  {
      "title": "Revisi fitur login",
      "status": "done"
  }
  ```

### 5. Hapus Task
Menghapus tugas dari database.

- **Method**: `DELETE`
- **Endpoint**: `/tasks/{id}`

---

## 🛠 Struktur Kode
Proyek ini menggunakan pattern berikut:
- **Controller**: Hanya menangani input/output HTTP.
- **Service Layer**: Menangani logika bisnis (`App\Services\TaskService`).
- **Repository**: Menangani query database (`App\Repositories\Eloquent\TaskRepository`).
- **Request Validation**: Validasi input terpisah (`App\Http\Requests`).
