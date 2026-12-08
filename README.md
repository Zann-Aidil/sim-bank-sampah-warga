# SIM Bank Sampah Warga

Aplikasi web berbasis Laravel dan MySQL untuk mencatat buku tabungan warga, penimbangan sampah terpilah, serta penarikan saldo di pos bank sampah tingkat RW. Setiap kode jenis sampah (`ORG`, `PLK`, `KRT`, `LGM`) diterjemahkan otomatis menjadi persentase potongan sortir dan nilai kredit bersih yang langsung menambah saldo nasabah.

## Tumpukan Teknologi

- PHP 8.2 dan Laravel 11 (Eloquent ORM, Blade, transaksi database)
- MySQL 8.0 untuk penyimpanan relasional buku nasabah dan mutasi timbangan
- Docker Compose (Apache + PHP 8.2, MySQL 8.0, phpMyAdmin)
- Postman Collection v2.1 untuk pengujian endpoint REST API

## Struktur Tabel dan Modul Utama

| Komponen | Kegunaan |
| --- | --- |
| `nasabah` | Menyimpan nomor buku warga, lingkungan RT, dan saldo aktif dengan batas saldo mengendap Rp 2.000 saat penarikan |
| `kategori_sampah` | Menyimpan kode material, harga dasar per kilogram, dan persentase potongan sortir |
| `setoran_sampah` | Mencatat berat kotor, berat bersih hasil potongan, serta nilai kredit rupiah per transaksi |
| `penarikan_saldo` | Mencatat riwayat pencairan tabungan warga secara transaksional |
| `KonversiKodeSampah` | Layanan penerjemah awalan kode `ORG`, `PLK`, `KRT`, dan `LGM` ke aturan potongan sortir bawaan |

## Cara Menjalankan Lokal

Menjalankan lewat Docker Compose:

```bash
cp .env.example .env
docker compose up -d --build
docker exec -it bank_sampah_app composer install
docker exec -it bank_sampah_app php artisan key:generate
```

Skema awal beserta data contoh nasabah dan tarif material dari `database/skema_manual.sql` akan dimuat otomatis ke MySQL saat kontainer `db` pertama kali dibuat. Antarmuka web dapat diakses pada `http://localhost:8080` dan phpMyAdmin pada `http://localhost:8081`.

Jika menjalankan langsung di mesin lokal tanpa Docker:

1. Buat database `sim_bank_sampah` di MySQL lalu impor `database/skema_manual.sql` atau jalankan `php artisan migrate --seed`.
2. Sesuaikan `DB_HOST`, `DB_USERNAME`, dan `DB_PASSWORD` di berkas `.env`.
3. Jalankan `php artisan serve` lalu uji endpoint API menggunakan berkas `postman/bank_sampah.postman_collection.json`.

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE), hak cipta (c) 2026 Fauzan Aidil Luthfi.
