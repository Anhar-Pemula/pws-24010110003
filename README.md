# Tugas 1 & 2 - REST API Wilayah (City & District)

- **Nama:** M. Anhar
- **NIM:** 24010110003
- **Perhitungan Nomor Provinsi:** `(03 mod 38) + 1 = 4` -> **Riau** (Kode wilayah Kemendagri: `14`)

## Endpoint City
- `GET /api/cities` - Daftar kota/kabupaten (paginasi, urut `code`)
- `GET /api/provinces/{province}/cities` - Daftar kota/kabupaten berdasarkan provinsi (`404` jika provinsi tidak ada)
- `GET /api/cities/{city}` - Detail kota/kabupaten beserta relasi `province` (`404` jika tidak ada)
- `POST /api/cities` - Tambah kota/kabupaten baru (`201` / `422`)
- `PUT /api/cities/{city}` - Perbarui seluruh data kota/kabupaten (`200` / `422`)
- `PATCH /api/cities/{city}` - Perbarui sebagian data kota/kabupaten (`200` / `422`)
- `DELETE /api/cities/{city}` - Soft delete kota/kabupaten (`204`)

## Endpoint District
- `GET /api/districts` - Daftar kecamatan (paginasi, urut `code`)
- `GET /api/cities/{city}/districts` - Daftar kecamatan berdasarkan kota/kabupaten (`404` jika kota tidak ada)
- `GET /api/districts/{district}` - Detail kecamatan beserta relasi `city` (`404` jika tidak ada)
- `POST /api/districts` - Tambah kecamatan baru (`201` / `422`)
- `PUT /api/districts/{district}` - Perbarui seluruh data kecamatan (`200` / `422`)
- `PATCH /api/districts/{district}` - Perbarui sebagian data kecamatan (`200` / `422`)
- `DELETE /api/districts/{district}` - Soft delete kecamatan (`204`)

---

## Tugas 3 - RBAC, Restore & Validasi Relasi Induk

- **Tanggal Uji:** 24 Desember 2026
- **Repository:** `https://github.com/Anhar-Pemula/pws-24010110003`
- **Tenggat Pengumpulan:** Jumat, 25 Desember 2026 pukul 23.59 WITA

### Tabel Hak Akses
| Endpoint / Aksi | `user` | `operator` | `admin` |
| :--- | :---: | :---: | :---: |
| `GET /api/provinces`, `cities`, `districts` | Ya | Ya | Ya |
| `POST /api/cities` & `DELETE /api/cities/{id}` | 403 | Ya | Ya |
| `POST /api/provinces` | 403 | 403 | Ya |
| `POST /api/cities/{id}/restore` | 403 | 403 | Ya |
| `POST /api/districts/{id}/restore` | 403 | 403 | Ya |

### Endpoint Restore Tambahan
- `POST /api/cities/{id}/restore` - Pulihkan kota soft-deleted (`200` jika berhasil, `403` untuk non-admin, `404` jika aktif/tidak ditemukan, `409` jika induk `province` masih soft-deleted)
- `POST /api/districts/{id}/restore` - Pulihkan kecamatan soft-deleted (`200` jika berhasil, `403` untuk non-admin, `404` jika aktif/tidak ditemukan)

### Contoh Respons Restore Berhasil (`200 OK`)
```json
{
  "data": {
    "id": 5,
    "province_id": 2,
    "code": "53.99",
    "name": "Kota Uji Operator",
    "deleted_at": null
  }
}

## Tugas 4

### Contoh Audit Log (`city.updated`)
```json
{"message":"city.updated","context":{"user_id":2,"id":1,"changes":{"name":{"old":"Mataram","new":"Kota Mataram"}}},"level":200,"level_name":"INFO","channel":"audit","datetime":"2026-12-31T15:00:00.000000+00:00","extra":{"request_id":"req-sample-001"}}
```

### Hasil `php artisan test`
- Total: 18 passed (35 assertions), termasuk 16 feature test baru (`CityApiTest`, `DistrictApiTest`, `RestoreTest`, `AuditLogTest`).
![Hasil php artisan test](docs/tugas4.png)
