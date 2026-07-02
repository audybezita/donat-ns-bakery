# Informasi Penting

## Instruksi Setup

1. **Database Setup**
   - Import file `database/database_setup.sql` ke MySQL
   - Nama database: `donat_ns_bakery`

2. **Konfigurasi**
   - Edit `config/database.php` dengan kredensial MySQL Anda
   - Pastikan folder `uploads/produk/` sudah ada dan writable

3. **Akses Aplikasi**
   - Frontend: http://localhost/donat-ns-bakery/
   - Admin: http://localhost/donat-ns-bakery/admin/dashboard.php

## Akun Default

**Admin Login:**
- Email: admin@donatnsbakery.com
- Password: admin123

## Fitur yang Sudah Diimplementasikan

✅ Frontend (Customer):
- Halaman Beranda
- Daftar Produk dengan Search & Filter
- Halaman Kontak
- Sistem Authentication (Login/Register)
- Keranjang Belanja
- Checkout & Pembayaran
- Riwayat Pesanan

✅ Backend (Admin):
- Dashboard Admin (silahkan buat sendiri)
- Manajemen Produk (silahkan buat sendiri)
- Manajemen Kategori (silahkan buat sendiri)
- Manajemen Pesanan (silahkan buat sendiri)
- Manajemen Customer (silahkan buat sendiri)
- Manajemen Testimoni (silahkan buat sendiri)

## API Endpoints

- `POST /api/add-to-cart.php` - Tambah produk ke keranjang
- `POST /api/remove-from-cart.php` - Hapus produk dari keranjang
- `POST /api/update-cart.php` - Update jumlah produk
- `GET /api/get-cart-count.php` - Hitung total item keranjang

## Warna Tema

```css
--primary-brown: #8B4513
--light-brown: #A0522D
--cream: #F5DEB3
--dark-cream: #D4A574
--orange: #FF8C00
--light-orange: #FFA500
--dark-orange: #FF6B35
--dark-bg: #3E2723
```

## Catatan Penting

- Sistem ini sudah siap untuk produksi dengan beberapa penambahan
- Anda bisa menambah admin panel sesuai kebutuhan
- Untuk fitur pembayaran online, integrasikan dengan payment gateway (Midtrans, Payment Gateway, dll)
- Security headers sudah diimplementasikan
- Responsive design untuk semua ukuran device

## Support

Jika ada pertanyaan atau butuh bantuan, hubungi developer melalui GitHub.
