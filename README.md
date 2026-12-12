# Manajemen Laundry

UAS Pemrograman Web 2 - UIN Sulthan Thaha Saifuddin Jambi
Nama: Yuni | NIM: 701250075

Aplikasi web PHP OOP untuk mencatat pesanan laundry, menghitung total + diskon, dan mengubah status cucian.

## Struktur
- `index.php` : form input, proses, dan tabel output
- `classes/Pesanan.php` : class satu pesanan (encapsulation, switch-case, if)
- `classes/Laundry.php` : class pengelola pesanan (validasi, foreach)

## Cara menjalankan
Taruh folder di `htdocs` XAMPP, nyalakan Apache, lalu buka
http://localhost/UAS-PemrogramanWeb-yuni-701250075/

## Fitur
- Tambah, proses status (Diterima > Diproses > Selesai > Diambil), dan hapus pesanan
- Diskon 10% untuk berat >= 5 kg