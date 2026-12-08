# Arah Desain Antarmuka: SIM Bank Sampah Warga

Dial: ENERGY 1 / RHYTHM 2 / MOTION 1

## Pembacaan Produk (Design Read)
Aplikasi ini dipakai oleh pengurus pos penimbangan bank sampah tingkat RW saat warga mengantre membawa karung pilahan. Fokus utamanya adalah ketepatan baca angka timbangan, potongan sortir, dan nilai rupiah tanpa distraksi dekorasi.

## Alasan Keputusan Visual (Satu Baris per Keputusan)
- Latar kertas hangat (`#F7F6F2`) dan panel putih (`#FFFFFF`) meniru buku tabungan fisik warga serta menekan silau layar saat penimbangan di teras pos RW.
- Warna inti hijau pos (`#1F5C3A`) menandai satu aksi utama penyimpanan transaksi dan garis identitas kepala halaman dengan rasio kontras di atas 7:1 terhadap teks putih.
- Warna aksen kuning tanah (`#FEF3DC` dengan teks `#6B3E07`) khusus menyorot kotak estimasi potongan sortir dan pemberitahuan kosong agar terpisah dari pesan galat merah (`#8C1D18`).
- Tipografi sans-serif sistem (`Segoe UI` / `Tahoma`) dipilih karena langsung termuat tanpa unduhan font eksternal dan memakai `tabular-nums` supaya kolom desimal kilogram sejajar vertikal.
- Sudut komponen dibuat tegas (`4px` hingga `6px`) tanpa bentuk kapsul penuh agar batas antara kolom input, label kode material monospace, dan tombol aksi tetap jelas.
- Hierarki tata letak memakai `RHYTHM 2`: pita tiga ringkasan angka di atas, disusul pembagian asimetris 5:7 antara formulir timbangan dan tabel mutasi pada layar lebar, lalu tabel referensi tarif penuh di bagian bawah.
- Gerak dibatasi pada `MOTION 1` (perubahan warna tekan dan indikator fokus `3px` tanpa animasi berulang) demi kecepatan input beruntun menggunakan papan ketik.
