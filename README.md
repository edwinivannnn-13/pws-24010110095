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