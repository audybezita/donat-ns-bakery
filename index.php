<?php
/**
 * Halaman Beranda (Homepage)
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/navbar.php';

// Ambil data produk terbaru (6 produk)
try {
    $query = $pdo->prepare('SELECT * FROM products LIMIT 6');
    $query->execute();
    $products = $query->fetchAll();
} catch (Exception $e) {
    $products = [];
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content" data-aos="fade-right">
                <h1 class="hero-title">Donat NS Bakery</h1>
                <p class="hero-subtitle">Nikmati kesegaran dan kelezatan donat premium kami yang dibuat dengan cinta setiap hari</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap">
                    <a href="produk.php" class="btn btn-primary-custom">
                        <i class="fas fa-ring"></i> Lihat Produk
                    </a>
                    <a href="kontak.php" class="btn btn-secondary-custom">
                        <i class="fas fa-phone"></i> Hubungi Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="https://via.placeholder.com/400x400/8B4513/FFFFFF?text=Donat+Fresh" alt="Donat" class="img-fluid rounded-custom">
            </div>
        </div>
    </div>
</section>

<!-- Produk Terbaru -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="text-brown fw-bold mb-3">Produk Pilihan Kami</h2>
            <p class="text-muted">Koleksi donat premium dengan berbagai varian rasa yang lezat</p>
        </div>

        <?php if (!empty($products)): ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="card product-card">
                            <img src="/donat-ns-bakery/uploads/produk/<?php echo htmlspecialchars($product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="card-img-top product-card-image"
                                 onerror="this.src='https://via.placeholder.com/250x250/FF8C00/FFFFFF?text=<?php echo urlencode($product['name']); ?>'">
                            <div class="card-body product-card-body">
                                <h5 class="product-card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($product['description'], 0, 60)); ?>...</p>
                                <div class="product-card-price"><?php echo format_currency($product['price']); ?></div>
                                <div class="product-card-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                            <div class="product-card-footer">
                                <?php if (is_customer()): ?>
                                    <button class="btn btn-orange btn-sm w-100" onclick="addToCart(<?php echo $product['id']; ?>, 1)">
                                        <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                                    </button>
                                <?php else: ?>
                                    <a href="/donat-ns-bakery/auth/login.php" class="btn btn-orange btn-sm w-100">
                                        <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5">
                <a href="produk.php" class="btn btn-primary-custom">
                    <i class="fas fa-eye"></i> Lihat Semua Produk
                </a>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">
                <i class="fas fa-info-circle"></i> Produk belum tersedia
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Fitur/Keunggulan -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up">
                <div class="text-center p-4 rounded-custom bg-cream">
                    <i class="fas fa-heart text-orange" style="font-size: 2.5rem;"></i>
                    <h5 class="mt-3 text-brown">Dibuat dengan Cinta</h5>
                    <p class="text-muted small">Setiap donat dibuat dengan penuh kasih sayang dan dedikasi</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center p-4 rounded-custom bg-cream">
                    <i class="fas fa-leaf text-orange" style="font-size: 2.5rem;"></i>
                    <h5 class="mt-3 text-brown">Bahan Premium</h5>
                    <p class="text-muted small">Menggunakan bahan-bahan berkualitas tinggi terbaik</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center p-4 rounded-custom bg-cream">
                    <i class="fas fa-truck text-orange" style="font-size: 2.5rem;"></i>
                    <h5 class="mt-3 text-brown">Pengiriman Cepat</h5>
                    <p class="text-muted small">Kami mengirimkan pesanan Anda dengan cepat dan aman</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center p-4 rounded-custom bg-cream">
                    <i class="fas fa-headset text-orange" style="font-size: 2.5rem;"></i>
                    <h5 class="mt-3 text-brown">Layanan Terbaik</h5>
                    <p class="text-muted small">Tim kami siap melayani Anda dengan sepenuh hati</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonial Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="text-brown fw-bold mb-3">Apa Kata Pelanggan Kami</h2>
            <p class="text-muted">Kepuasan pelanggan adalah prioritas utama kami</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="card border-0 shadow-custom rounded-custom">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-3">"Donatnya sangat lezat dan segar! Saya jadi pelanggan setia."</p>
                        <h6 class="text-brown fw-bold">Budi Santoso</h6>
                        <small class="text-muted">Pelanggan Setia</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-custom rounded-custom">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-3">"Pengiriman cepat dan donatnya packingnya rapi. Rekomendasi!"</p>
                        <h6 class="text-brown fw-bold">Siti Nurhaliza</h6>
                        <small class="text-muted">Pembeli Online</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-custom rounded-custom">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-3">"Harga terjangkau dengan kualitas premium. Langsung jatuh cinta!"</p>
                        <h6 class="text-brown fw-bold">Ahmad Wijaya</h6>
                        <small class="text-muted">Pelanggan Baru</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-orange text-white">
    <div class="container text-center" data-aos="fade-up">
        <h2 class="fw-bold mb-3">Pesan Donat Favorit Anda Sekarang</h2>
        <p class="mb-4">Jangan lewatkan kesempatan menikmati donat premium kami yang lezat dan segar</p>
        <?php if (is_customer()): ?>
            <a href="/donat-ns-bakery/produk.php" class="btn btn-light btn-lg">
                <i class="fas fa-ring"></i> Mulai Pesan
            </a>
        <?php else: ?>
            <a href="/donat-ns-bakery/auth/login.php" class="btn btn-light btn-lg">
                <i class="fas fa-sign-in-alt"></i> Masuk dan Pesan
            </a>
        <?php endif; ?>
    </div>
</section>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/footer.php'; ?>
