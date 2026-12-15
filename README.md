# Courier Management REST API (Laravel)

RESTful API sederhana berbasis **Laravel** untuk mengelola master data **Kurir (`couriers`)** lengkap dengan fitur pagination, pencarian multi-kata, filter level kurir (`1–5`), pengaturan urutan (_sorting_), validasi input, serta _automated feature tests_.

---

## Fitur Utama

- **CRUD Master Data Kurir**: Tambah (`store`), lihat daftar (`index`), lihat detail (`show`), ubah (`update`), dan hapus (`destroy`) data kurir.
- **Pagination**: Daftar kurir dikembalikan dengan struktur pagination Laravel standar (`data`, `links`, `meta`).
- **Sorting Fleksibel**:
    - Urutan _default_ berdasarkan nama kurir (`name` ascending).
    - Mendukung _override_ urutan berdasarkan tanggal didaftarkan (`registered_at`).
- **Pencarian Multi-Kata**: Mendukung pencarian nama kurir berdasarkan beberapa kata kunci sekaligus (contoh: `?search=budi+agung` akan mencocokkan `"Budiono Hadi Agung"`).
- **Filter Level Kurir (`1–5`)**: Mendukung filter berdasarkan satu atau beberapa level (contoh: `?level=2,3`).
- **Validasi & API Resource**: Validasi terpusat menggunakan Form Request dan format respons JSON konsisten menggunakan API Resource.
- **Feature Testing**: Pengujian otomatis untuk seluruh endpoint CRUD, filter, pencarian, pengurutan, validasi, serta verifikasi perubahan data di database.

---

## Tech Stack

- **PHP** 8.2+
- **Laravel** 11 / 12
- **Database**: SQLite / MySQL / PostgreSQL
- **Testing**: PHPUnit (`php artisan test`)

---

## Instalasi & Menjalankan Project

1. **Clone repositori**

```bash
   git clone https://github.com/waylifeaman/couriers-test-api.git
   cd couriers-test-api
```
