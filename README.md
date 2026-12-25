# REST API Wilayah: City dan District

- **Nama:** Edwin Ivansah
- **NIM:** 24010110095

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM = 95

- 95 mod 38 = 19
- Nomor provinsi = 19 + 1 = 20
- Provinsi: **Kalimantan Barat** (kode Kemendagri 61)

## Endpoint

Semua URL diawali `/api` dan dikirim dengan header `Accept: application/json`.

### City

| Method | URL | Keterangan |
|---|---|---|
| GET | /cities | Daftar kota, paginasi 10 per halaman, urut `code` |
| GET | /provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /cities/{city} | Detail kota beserta `province` |
| POST | /cities | Tambah kota |
| PUT / PATCH | /cities/{city} | Ubah kota |
| DELETE | /cities/{city} | Hapus kota (soft delete), 409 jika masih punya kecamatan |

### District

| Method | URL | Keterangan |
|---|---|---|
| GET | /districts | Daftar kecamatan, paginasi 10 per halaman, urut `code` |
| GET | /cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /districts/{district} | Detail kecamatan beserta `city` |
| POST | /districts | Tambah kecamatan |
| PUT / PATCH | /districts/{district} | Ubah kecamatan |
| DELETE | /districts/{district} | Hapus kecamatan (soft delete) |

## Menjalankan Project

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate:fresh --seed
    php artisan serve

## Tugas 3: JWT dan Hak Akses

### Hak akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE cities dan districts | 401 | 403 | boleh | boleh |
| POST cities/{id}/restore dan districts/{id}/restore | 401 | 403 | 403 | boleh |

### Akun uji

| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Contoh respons restore berhasil (200)

(tempel hasil dari Postman)

### Contoh respons restore ditolak (409)

(tempel hasil dari Postman)