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