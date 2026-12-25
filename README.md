# Web Service Wilayah (Laravel 13)

- Nama: Rizqy Alfian Maulana
- NIM: ISI-NIM-LENGKAP

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM = 08 → 8 mod 38 = 8 → nomor provinsi = 8 + 1 = 9
→ Kepulauan Bangka Belitung (kode 19, singkatan BABEL).

## Endpoint City

| Method    | URL                              | Keterangan                                  |
| --------- | -------------------------------- | ------------------------------------------- |
| GET       | /api/cities                      | Daftar kota, 10 per halaman, urut code      |
| GET       | /api/provinces/{province}/cities | Daftar kota di satu provinsi                |
| GET       | /api/cities/{city}               | Detail kota beserta province                |
| POST      | /api/cities                      | Tambah kota                                 |
| PUT/PATCH | /api/cities/{city}               | Ubah kota                                   |
| DELETE    | /api/cities/{city}               | Hapus kota (409 jika masih punya kecamatan) |

## Endpoint District

| Method    | URL                          | Keterangan                                  |
| --------- | ---------------------------- | ------------------------------------------- |
| GET       | /api/districts               | Daftar kecamatan, 10 per halaman, urut code |
| GET       | /api/cities/{city}/districts | Daftar kecamatan di satu kota               |
| GET       | /api/districts/{district}    | Detail kecamatan beserta city               |
| POST      | /api/districts               | Tambah kecamatan                            |
| PUT/PATCH | /api/districts/{district}    | Ubah kecamatan                              |
| DELETE    | /api/districts/{district}    | Hapus kecamatan (soft delete)               |

## Menjalankan

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

# Tugas 3: Mengamankan API Wilayah dengan JWT dan Hak Akses

Endpoint provinces, cities, dan districts dilindungi autentikasi JWT dan otorisasi berbasis peran
(admin, operator, user). Tersedia juga endpoint restore untuk memulihkan City dan District yang
sudah dihapus (soft delete), khusus admin.

## Autentikasi

Login lewat `POST /api/auth/login`, lalu sertakan token di setiap request:

```
Authorization: Bearer <access_token>
Accept: application/json
```

Tanpa token atau dengan token rusak, semua endpoint dibalas `401`:

```json
{ "message": "Unauthenticated." }
```

## Akun Uji

| Email                | Password    | Role     |
| -------------------- | ----------- | -------- |
| admin@example.com    | admin123    | admin    |
| operator@example.com | operator123 | operator |
| user@example.com     | user123     | user     |

## Tabel Hak Akses

| Endpoint                                                      | Tanpa token | user | operator | admin |
| ------------------------------------------------------------- | ----------- | ---- | -------- | ----- |
| GET semua endpoint provinces, cities, districts               | 401         | 200  | 200      | 200   |
| POST, PUT, PATCH, DELETE /api/provinces                       | 401         | 403  | 403      | boleh |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts       | 401         | 403  | boleh    | boleh |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401         | 403  | 403      | boleh |

Respons 403 untuk peran yang tidak berhak:

```json
{ "message": "This action is unauthorized." }
```

## Gate

| Gate               | Boleh untuk        | Dipakai di                                    |
| ------------------ | ------------------ | --------------------------------------------- |
| `manage-provinces` | admin              | POST, PUT, PATCH, DELETE provinces            |
| `manage-regions`   | admin dan operator | POST, PUT, PATCH, DELETE cities dan districts |
| `restore-regions`  | admin              | POST restore cities dan districts             |

Gate dipasang lewat middleware `can:` di `routes/api.php`. Method `isAdmin()` dan `isOperator()`
ada di model `User`, dan kolom `role` tidak termasuk `#[Fillable]`.

## Endpoint Restore

| Method | URL                         | Keterangan                        |
| ------ | --------------------------- | --------------------------------- |
| POST   | /api/cities/{id}/restore    | Memulihkan city yang terhapus     |
| POST   | /api/districts/{id}/restore | Memulihkan district yang terhapus |

| Keadaan                                | Status | Respons                                              |
| -------------------------------------- | ------ | ---------------------------------------------------- |
| Berhasil (token admin)                 | 200    | data city / district                                 |
| Tanpa token atau token tidak valid     | 401    | `Unauthenticated.`                                   |
| Token user atau operator               | 403    | `This action is unauthorized.` (data tetap terhapus) |
| ID tidak ada, atau datanya masih aktif | 404    | `Data not found.`                                    |
| City yang provinsinya sudah dihapus    | 409    | `Province is deleted.`                               |
| District yang kotanya sudah dihapus    | 409    | `City is deleted.`                                   |

### Contoh restore berhasil (200)

`POST /api/cities/6/restore` dengan token admin:

```json
{
    "data": {
        "id": 5,
        "province_id": 3,
        "code": "99.889",
        "name": "Kota Uji",
        "province": {
            "id": 3,
            "code": "BABEL",
            "name": "Kepulauan Bangka Belitung",
            "created_at": "2026-12-25T08:05:53.000000Z",
            "updated_at": "2026-12-25T08:05:53.000000Z"
        },
        "created_at": "2026-12-25T08:06:09.000000Z",
        "updated_at": "2026-12-25T08:20:18.000000Z"
    }
}
```

### Contoh restore ditolak (409)

`POST /api/cities/7/restore` dengan token admin, saat provinsi induknya masih terhapus:

```json
{
    "message": "Province is deleted."
}
```

## Menjalankan

```
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan serve
```
