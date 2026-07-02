<?php
/**
 * Halaman Daftar Produk
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/navbar.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Search
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$search_condition = '';

if (!empty($search)) {
    $search_condition = " WHERE name LIKE '%" . str_replace("'", "\\'", $search) . "%' OR description LIKE '%" . str_replace("'", "\\'", $search) . "%'";
}

try {
    // Total produk
    $count_query = $pdo->query('SELECT COUNT(*) as total FROM products' . $search_condition);
    $count = $count_query->fetch()['total'];
    $total_pages = ceil($count / $per_page);

    // Ambil produk
    $query = $pdo->query('SELECT * FROM products' . $search_condition . ' LIMIT ' . $per_page . ' OFFSET ' . $offset);
    $products = $query->fetchAll();
} catch (Exception $e) {
    $products = [];
    $total_pages = 1;
}
?>

<!-- Page Header -->
<div class="bg-brown text-white py-5">
    <div class="container">
        <h1 class="fw-bold" data-aos="fade-up">Menu Donat Kami</h1>
        <p class="mt-2" data-aos="fade-up" data-aos-delay="100">Pilih donat favorit Anda dari koleksi lengkap kami</p>
    </div>
</div>

<!-- Konten -->
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4" data-aos="fade-right">
            <div class="card shadow-custom rounded-custom">
                <div class="card-body">
                    <h5 class="text-brown fw-bold mb-3">
                        <i class="fas fa-filter"></i> Filter Pencarian
                    </h5>
                    <form method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search); ?>">
                            <button class="btn btn-orange" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>

                    <hr>

                    <h6 class="text-brown fw-bold mb-3">Kategori</h6>
                    <div class="list-group list-group-flush">
                        <a href="produk.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-ring text-orange"></i> Semua Produk
                        </a>
                        <a href="produk.php?category=original" class="list-group-item list-group-item-action">
                            <i class="fas fa-ring text-orange"></i> Original
                        </a>
                        <a href="produk.php?category=coklat" class="list-group-item list-group-item-action">
                            <i class="fas fa-ring text-orange"></i> Coklat
                        </a>
                        <a href="produk.php?category=filling" class="list-group-item list-group-item-action">
                            <i class="fas fa-ring text-orange"></i> Filling
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produk -->
        <div class="col-lg-9" data-aos="fade-left">
            <?php if (!empty($search)): ?>
                <div class="alert alert-info mb-4">
                    <i class="fas fa-search"></i> Hasil pencarian untuk "<?php echo htmlspecialchars($search); ?>"
                </div>
            <?php endif; ?>

            <?php if (!empty($products)): ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card product-card h-100">
                                <img src="/donat-ns-bakery/uploads/produk/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="card-img-top product-card-image"
                                     onerror="this.src='https://via.placeholder.com/250x250/FF8C00/FFFFFF?text=<?php echo urlencode($product['name']); ?>'">
                                <div class="card-body product-card-body">
                                    <h5 class="product-card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($product['description'], 0, 70)); ?>...</p>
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
                                            <i class="fas fa-shopping-cart"></i> Pesan
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Page navigation" class="mt-5">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="produk.php?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                        <i class="fas fa-chevron-left"></i> Sebelumnya
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="produk.php?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="produk.php?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                        Selanjutnya <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-warning text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 3rem;"></i>
                    <h4 class="mt-3">Produk tidak ditemukan</h4>
                    <p class="text-muted">Coba cari dengan kata kunci yang berbeda</p>
                    <a href="produk.php" class="btn btn-orange mt-3">
                        <i class="fas fa-redo"></i> Reset Filter
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/footer.php'; ?>
