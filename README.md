# SIMAK-Lite — Sistem Informasi Akademik Mini (UAS PG184)

Aplikasi web **Full-Stack Decoupled** berbasis **Laravel 12 RESTful API**, **Laravel Sanctum (Bearer Token)**, dan antarmuka **Blade + JavaScript Fetch API** (serta mendukung frontend JS eksternal seperti React/Vue via CORS).

> **Mata Kuliah:** Pemrograman Web Tingkat Mahir (PG184) — Fakultas Teknologi Informasi, Universitas Budi Luhur  
> **Tema:** SIAKAD Mini (Relasi Dosen – Mata Kuliah – Mahasiswa – KRS)

---

## Arsitektur & Fitur Utama

- **Arsitektur Decoupled:** Seluruh route web (`routes/web.php`) hanya merender template Blade tanpa query Eloquent langsung. Semua operasi data dilakukan secara asinkron melalui REST API JSON (`/api/*`) dengan header `Authorization: Bearer <token>`.
- **RESTful API & Relasi Database:**
  - `users` ↔ `mahasiswas` (One-to-One, nullable `user_id`)
  - `dosens` ↔ `mata_kuliahs` (One-to-Many)
  - `mahasiswas` ↔ `mata_kuliahs` melalui pivot `mahasiswa_matkul` (Many-to-Many / KRS)
  - CRUD menggunakan `Route::apiResource()`
  - Format respons JSON seragam melalui **API Resource** (`UserResource`, `MahasiswaResource`, `DosenResource`, `MataKuliahResource`)
  - Validasi server-side menggunakan **Form Request** (mengembalikan **HTTP 422** dalam Bahasa Indonesia)
- **Autentikasi & Keamanan (OWASP):**
  - **Laravel Sanctum:** Register, Login (terbitkan Bearer Token), Me, & Logout (revoke token)
  - **Multi-Role (RBAC):** `admin` dan `user` melalui `RoleMiddleware` (`role:admin`)
  - **Kontrol Akses:** HTTP **401** tanpa token, HTTP **403** untuk beda role
  - **Mitigasi Mass Assignment:** `$fillable` eksplisit pada semua model, `role` tidak ada di `User::$fillable` (selalu dipaksa `'user'` saat registrasi), dan selalu memakai `$request->validated()`
  - **Mitigasi IDOR/BOLA:** `MahasiswaPolicy` memastikan `user` hanya dapat melihat/mengubah profil dan KRS miliknya sendiri; daftar peserta mata kuliah hanya ditampilkan untuk `admin`
  - **Rate Limiting (Bonus):** `throttle:5,1` pada `POST /api/login` (HTTP **429**) dan `throttle:10,1` pada `POST /api/register`
  - **Anti-XSS:** Output dinamis di frontend disanitasi dengan `escapeHtml()`
- **Query Lanjutan (Bonus):** Pencarian (`search`), filter (`status`, `prodi`, `semester`, `dosen_id`, `sks`), sorting ter-allowlist (`sort_by`, `sort_dir`), dan paginasi (`page`, `per_page`).
- **Automated Testing (Bonus):** Feature test lengkap via `php artisan test`.
- **Docker (Bonus):** Tersedia `Dockerfile` dan `docker-compose.yml` (Laravel + MySQL 8.0).

---

## Akun Demo (Seeder)

| Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **admin** | `admin@simak.budiluhur.ac.id` | `Admin123!` | Akses penuh CRUD Mahasiswa, Dosen, Mata Kuliah, & KRS |
| **user** | `reza@student.budiluhur.ac.id` | `User123!` | Terhubung ke Mahasiswa NIM `231150001` (anti-IDOR) |
| **user** | `harpa@student.budiluhur.ac.id` | `User123!` | Terhubung ke Mahasiswa NIM `231150002` (anti-IDOR) |

---

## Instalasi Lokal

### 1. Clone & install dependency
```bash
composer install
```

### 2. Salin konfigurasi environment
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan koneksi database (`DB_CONNECTION=mysql` atau `sqlite`) dan `CORS_ALLOWED_ORIGINS` di file `.env`.

### 3. Jalankan migrasi & seeder
```bash
php artisan migrate:fresh --seed
```

### 4. Jalankan server
```bash
php artisan serve
```
Buka browser di `http://127.0.0.1:8000/login`.

---

## Menjalankan dengan Docker Compose (Bonus)

```bash
docker compose up --build
```
Aplikasi akan berjalan di `http://localhost:8000` dengan database MySQL 8.0 otomatis.

## Deploy di Railway

Proyek ini sudah dilengkapi `railway.json`, `Dockerfile`, dan `docker/start.sh` yang otomatis:
1. Membersihkan cache konfigurasi (`php artisan config:clear`).
2. Menjalankan migrasi (`php artisan migrate --force`) dengan retry otomatis jika database belum siap.
3. Menjalankan seeder idempotent (`php artisan db:seed --force`) — bisa dinonaktifkan dengan menyetel variable `RUN_SEEDER=false` di Railway.
4. Menyalakan server Laravel pada `$PORT` yang diberikan Railway (`healthcheckPath: /up`).

---

## Daftar Endpoint RESTful API

Base URL: `/api`

### Autentikasi (Public & Sanctum)
| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public (`throttle:10,1`) | Registrasi akun baru (role selalu `user`) + token |
| `POST` | `/api/login` | Public (`throttle:5,1`) | Login & dapatkan Bearer Token (HTTP 429 jika melebihi batas) |
| `GET` | `/api/me` | Auth | Detail user login & profil mahasiswa terkait |
| `POST` | `/api/logout` | Auth | Cabut (revoke) token Sanctum saat ini |

### Dashboard
| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/dashboard` | Auth | Statistik dashboard sesuai role |

### Mahasiswa (`Route::apiResource`)
| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/mahasiswa` | Auth | Daftar mahasiswa (Admin: semua; User: milik sendiri). Query: `search`, `prodi`, `status`, `semester`, `sort_by`, `sort_dir`, `per_page`, `page` |
| `GET` | `/api/mahasiswa/{id}` | Auth + Policy | Detail mahasiswa + KRS (403 jika User akses milik orang lain) |
| `POST` | `/api/mahasiswa` | Admin Only | Tambah mahasiswa (403 untuk User, 422 jika tidak valid) |
| `PUT/PATCH` | `/api/mahasiswa/{id}` | Auth + Policy | Ubah mahasiswa (User hanya bisa ubah `nama`, `prodi`, `semester`, `email` miliknya) |
| `DELETE` | `/api/mahasiswa/{id}` | Admin Only | Hapus mahasiswa (403 untuk User) |

### Dosen (`Route::apiResource`)
| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/dosen` | Auth | Daftar dosen + jumlah mata kuliah (`search`, `prodi`, `per_page`, `page`) |
| `GET` | `/api/dosen/{id}` | Auth | Detail dosen + daftar mata kuliah yang diampu |
| `POST` | `/api/dosen` | Admin Only | Tambah dosen |
| `PUT/PATCH` | `/api/dosen/{id}` | Admin Only | Ubah dosen |
| `DELETE` | `/api/dosen/{id}` | Admin Only | Hapus dosen |

### Mata Kuliah (`Route::apiResource`)
| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/matkul` | Auth | Daftar mata kuliah (`search`, `dosen_id`, `sks`, `per_page`, `page`) |
| `GET` | `/api/matkul/{id}` | Auth | Detail mata kuliah (daftar peserta `mahasiswas` hanya untuk Admin) |
| `POST` | `/api/matkul` | Admin Only | Tambah mata kuliah |
| `PUT/PATCH` | `/api/matkul/{id}` | Admin Only | Ubah mata kuliah |
| `DELETE` | `/api/matkul/{id}` | Admin Only | Hapus mata kuliah |

### KRS (Kartu Rencana Studi)
| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/krs` | Auth | Daftar KRS (Admin: semua / filter `mahasiswa_id`; User: milik sendiri) |
| `POST` | `/api/krs` | Auth + Policy | Tambah mata kuliah ke KRS (403 jika User mengisi KRS mahasiswa lain) |
| `DELETE` | `/api/krs/{mahasiswa}/{mataKuliah}` | Auth + Policy | Hapus mata kuliah dari KRS |

---

## Automated Testing

```bash
php artisan test
```
Pengujian mencakup:
- `AuthTest`: registrasi anti-privilege escalation, validasi 422, login/logout revoke token, rate limiting 429.
- `SecurityAndRbacTest`: 401 tanpa token, 403 akses endpoint admin oleh user, 403 IDOR/BOLA antar mahasiswa & KRS.
- `AcademicCrudTest`: CRUD lengkap Mahasiswa/Dosen/Mata Kuliah/KRS, validasi 422, search/filter/paginasi.

---

## Koleksi Postman

Import file berikut ke Postman / Thunder Client:
- [`docs/SIMAK-Lite-UAS.postman_collection.json`](docs/SIMAK-Lite-UAS.postman_collection.json)

Collection sudah dilengkapi script auto-save `token`, `admin_token`, `user_token`, serta folder khusus **7. Skenario Uji Keamanan (Demo UAS)** untuk mendemonstrasikan HTTP **401**, **403**, **IDOR/BOLA**, dan **422**.

---

## Catatan Perubahan API untuk Frontend Eksternal (React/Vue/Netlify)

Jika menggunakan frontend terpisah (mis. `https://simak-lite-app.netlify.app`):
1. Semua endpoint sekarang wajib header `Authorization: Bearer <token>` (diperoleh dari `POST /api/login` atau `POST /api/register`).
2. Respons API Resource dibungkus dalam properti `{ "data": ... }` (dan `{ "data": [...], "links": {...}, "meta": {...} }` untuk daftar terpaginasi).
3. Tambahkan origin frontend pada `CORS_ALLOWED_ORIGINS` di `.env` jika domain berubah.
