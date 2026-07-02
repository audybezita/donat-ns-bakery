# Donat NS Bakery - Website E-Commerce

Website e-commerce untuk toko donat "NS Bakery" yang menjual berbagai varian donat premium.

## 📋 Fitur Utama

### Frontend (Customer)
- ✅ Halaman Beranda dengan produk pilihan
- ✅ Daftar lengkap semua produk
- ✅ Fitur pencarian dan filter produk
- ✅ Halaman detail kontak
- ✅ Sistem keranjang belanja
- ✅ Proses checkout dengan berbagai metode pembayaran
- ✅ Riwayat pesanan
- ✅ Sistem login & registrasi customer

### Backend (Admin)
- ✅ Dashboard admin
- ✅ Manajemen produk (CRUD)
- ✅ Manajemen kategori
- ✅ Manajemen pesanan
- ✅ Manajemen customer
- ✅ Manajemen ulasan/testimoni

### Keamanan
- ✅ Password hashing menggunakan bcrypt
- ✅ Input sanitasi untuk mencegah SQL injection
- ✅ CSRF token protection
- ✅ Session management

## 🛠️ Teknologi

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5
- **Library**: jQuery, SweetAlert2, AOS (Animate On Scroll)
- **API**: RESTful API

## 📦 Struktur Folder

```
donat-ns-bakery/
├── config/
│   └── database.php          # Konfigurasi database
├── includes/
│   ├── header.php            # Template header HTML
│   ├── navbar.php            # Navigasi bar
│   ├── footer.php            # Footer
│   └── functions.php         # Fungsi umum
├── assets/
│   ├── css/
│   │   └── style.css         # CSS custom
│   ├── js/
│   │   └── script.js         # JavaScript custom
│   └── images/               # Gambar aset
├── auth/
│   ├── login.php             # Halaman login
│   ├── register.php          # Halaman registrasi
│   └── logout.php            # Logout
├── customer/
│   ├── keranjang.php         # Halaman keranjang
│   ├── checkout.php          # Halaman checkout
│   └── pesanan.php           # Riwayat pesanan
├── admin/
│   ├── dashboard.php         # Dashboard admin
│   ├── produk.php            # Manajemen produk
│   ├── kategori.php          # Manajemen kategori
│   ├── pesanan.php           # Manajemen pesanan
│   ├── customer.php          # Manajemen customer
│   └── testimoni.php         # Manajemen testimoni
├── api/
│   ├── add-to-cart.php       # API tambah ke keranjang
│   ├── remove-from-cart.php  # API hapus dari keranjang
│   ├── update-cart.php       # API update kuantitas
│   └── get-cart-count.php    # API hitung item keranjang
├── uploads/
│   └── produk/               # Folder upload gambar produk
├── database/
│   └── database_setup.sql    # Script setup database
├── index.php                 # Halaman beranda
├── produk.php                # Halaman daftar produk
├── kontak.php                # Halaman kontak
└── README.md                 # File dokumentasi ini
```

## 🚀 Instalasi & Setup

### 1. Persiapan
- Pastikan PHP 7.4+ sudah terinstal
- Pastikan MySQL 5.7+ sudah berjalan
- Pastikan web server (Apache/Nginx) sudah berjalan

### 2. Clone Repository
```bash
git clone https://github.com/audybezita/donat-ns-bakery.git
cd donat-ns-bakery
```

### 3. Setup Database
1. Buka phpMyAdmin atau MySQL CLI
2. Import file `database/database_setup.sql`
3. Database `donat_ns_bakery` akan otomatis terbuat beserta tabelnya

### 4. Konfigurasi Database
Edit file `config/database.php` dan sesuaikan dengan kredensial MySQL Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'donat_ns_bakery');
```

### 5. Jalankan Aplikasi
Akses aplikasi melalui browser:
- **Frontend**: `http://localhost/donat-ns-bakery/`
- **Admin**: `http://localhost/donat-ns-bakery/admin/dashboard.php`

## 👤 Akun Default

### Admin
- Email: `admin@donatnsbakery.com`
- Password: `admin123`

### Test Customer
Buat akun baru atau gunakan email test untuk testing

## 📱 Fitur Responsif

Website ini fully responsive dan dapat diakses dari:
- Desktop
- Tablet
- Mobile Phone

## 🎨 Desain & Warna

- **Primary Brown**: `#8B4513`
- **Light Brown**: `#A0522D`
- **Cream**: `#F5DEB3`
- **Orange**: `#FF8C00`
- **Dark Background**: `#3E2723`

## 📝 Catatan Pengembang

### Untuk Menambah Produk:
1. Login sebagai admin
2. Go to Admin Dashboard → Manajemen Produk
3. Klik "Tambah Produk"
4. Isi semua data dan upload gambar
5. Klik "Simpan"

### Untuk Mengelola Pesanan:
1. Login sebagai admin
2. Go to Admin Dashboard → Manajemen Pesanan
3. Lihat status pesanan dan update sesuai kebutuhan

## 🔒 Keamanan

- Semua password di-hash menggunakan bcrypt
- Input validation di setiap form
- SQL prepared statements untuk mencegah SQL injection
- CSRF token di setiap form
- Session timeout untuk keamanan maksimal

## 📞 Dukungan

Untuk pertanyaan atau masalah, silakan hubungi:
- Email: info@donatnsbakery.com
- Phone: +62 812-3456-7890
- WhatsApp: +62 812-3456-7890

## 📄 Lisensi

Proyek ini dilindungi di bawah lisensi MIT.

## 👨‍💻 Dibuat oleh

**Audybezita** - Full Stack Developer
- GitHub: [audybezita](https://github.com/audybezita)
- Email: audybezita@gmail.com

---

**Terima kasih telah menggunakan Donat NS Bakery Website!** 🍩
