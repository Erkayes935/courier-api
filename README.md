# Courier Management REST API

RESTful API untuk pengelolaan master data kurir (**Courier**) yang dibangun menggunakan **Laravel**. Proyek ini mencakup operasi CRUD lengkap, validasi input terpisah melalui Form Request, transformasi respons melalui API Resource, pencarian multi-kata, penyaringan berdasarkan level, pengurutan dinamis, paginasi, serta pengujian otomatis (*Feature Tests*).

## Fitur Utama

- **Master Data Kurir**: Menyimpan kode kurir unik (`code`), nama (`name`), email, nomor telepon (`phone`), jenis kendaraan (`vehicle_type`), plat nomor (`license_plate`), level kurir (`1–5`), status aktif (`is_active`), dan tanggal pendaftaran (`registered_at`).
- **Pagination**: Mendukung paginasi standar Laravel dengan parameter opsional `?per_page=`.
- **Dynamic Sorting**: Default diurutkan berdasarkan nama kurir secara alfabetis (`name ASC`), dan dapat diubah berdasarkan tanggal didaftarkan (`?sort_by=registered_at&sort_direction=desc`).
- **Multi-Word Partial Search**: Pencarian nama berbasis pemecahan kata (`?search=budi+agung` dapat mencocokkan nama lengkap seperti `"Budiono Hadi Agung"`).
- **Multi-Level Filtering**: Menyaring kurir berdasarkan beberapa level sekaligus (`?level=2,3`).
- **Validasi & Automated Testing**: Validasi input menggunakan `FormRequest` dan pengujian menggunakan `RefreshDatabase`.

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- SQLite / MySQL / PostgreSQL

## Instalasi & Menjalankan Proyek

1. **Clone repository**
   ```bash
   git clone [https://github.com](https://github.com/Erkayes935/courier-api)
   cd courier-api
   ```

2. **Install dependensi**
   ```bash
   composer install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Secara default proyek ini dikonfigurasi menggunakan SQLite agar mudah dijalankan langsung. Jika menggunakan MySQL atau PostgreSQL, sesuaikan pengaturan `DB_*` pada file `.env`.)*

4. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Base URL API: `http://127.0.0`
## Dokumentasi Endpoint API

Semua endpoint menggunakan header `Accept: application/json`.

### 1. Daftar Kurir (`GET /api/couriers`)

| Query Parameter | Tipe | Keterangan | Contoh |
| :--- | :--- | :--- | :--- |
| `search` | `string` | Mencari kurir berdasarkan kecocokan seluruh kata pada nama | `?search=budi+agung` |
| `level` | `string` | Menyaring kurir berdasarkan daftar level (dipisah koma) | `?level=2,3` |
| `sort_by` | `string` | Kolom pengurutan: `name` (default) atau `registered_at` | `?sort_by=registered_at` |
| `sort_direction` | `string` | Arah pengurutan: `asc` (default) atau `desc` | `?sort_direction=desc` |
| `per_page` | `integer` | Jumlah data per halaman (default: `10`, maks: `100`) | `?per_page=15` |

**Contoh Request:**
```http
GET /api/couriers?search=budi+agung&level=2,3&sort_by=registered_at&sort_direction=desc
Accept: application/json
```

### 2. Detail Kurir (`GET /api/couriers/{id}`)

Mengembalikan seluruh detail data kurir berdasarkan `id`.

### 3. Tambah Kurir (`POST /api/couriers`)

**Contoh Request Body (`application/json`):**
```json
{
  "code": "KUR-101",
  "name": "Budiono Hadi Agung",
  "email": "budi.agung@example.com",
  "phone": "081234567890",
  "vehicle_type": "motorcycle",
  "license_plate": "B 1234 XYZ",
  "level": 3,
  "is_active": true,
  "registered_at": "2026-12-19 10:00:00"
}
```

**Aturan Validasi:**
- `code`: wajib diisi, unik, maksimal 20 karakter.
- `name`: wajib diisi, 3–100 karakter.
- `email`: wajib diisi, format email valid, unik.
- `phone`: wajib diisi, format nomor telepon valid (10–20 karakter), unik.
- `vehicle_type`: wajib diisi, salah satu dari `motorcycle`, `car`, `van`, atau `truck`.
- `license_plate`: opsional, maksimal 15 karakter.
- `level`: wajib diisi, bilangan bulat antara `1` sampai `5`.
- `is_active`: opsional, boolean (`true` / `false`).
- `registered_at`: opsional, format tanggal valid (otomatis terisi waktu saat ini jika kosong).

### 4. Ubah Data Kurir (`PUT /api/couriers/{id}`)

Memperbarui sebagian atau seluruh data kurir yang sudah ada. Validasi `unique` otomatis mengecualikan ID kurir yang sedang diubah.

### 5. Hapus Kurir (`DELETE /api/couriers/{id}`)

Menghapus data kurir dari database berdasarkan `id`.

## Menjalankan Automated Test

Jalankan seluruh *feature test* untuk memverifikasi paginasi, pencarian, filter level, pengurutan, validasi, penyimpanan ke database, dan penghapusan data:

```bash
php artisan test
```
