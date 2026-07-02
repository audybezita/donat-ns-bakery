<?php
/**
 * Halaman Keranjang Belanja
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

// Cek login
if (!is_logged_in() || !is_customer()) {
    redirect('/donat-ns-bakery/auth/login.php');
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/navbar.php';

$user_id = $_SESSION['user_id'];

try {
    // Ambil item keranjang
    $query = $pdo->prepare("
        SELECT c.*, p.name, p.price, p.image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
        ORDER BY c.created_at DESC
    ");
    $query->execute([$user_id]);
    $cart_items = $query->fetchAll();

    // Hitung total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
} catch (Exception $e) {
    $cart_items = [];
    $total = 0;
}
?>

<!-- Page Header -->
<div class="bg-brown text-white py-5">
    <div class="container">
        <h1 class="fw-bold" data-aos="fade-up">
            <i class="fas fa-shopping-cart"></i> Keranjang Belanja
        </h1>
    </div>
</div>

<!-- Konten -->
<div class="container py-5">
    <?php if (!empty($cart_items)): ?>
        <div class="row g-4">
            <!-- Daftar Item -->
            <div class="col-lg-8" data-aos="fade-right">
                <div class="card shadow-custom rounded-custom">
                    <div class="card-header bg-orange text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Item Keranjang (<?php echo count($cart_items); ?>)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex gap-3">
                                                    <img src="/donat-ns-bakery/uploads/produk/<?php echo htmlspecialchars($item['image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                         class="img-thumbnail" 
                                                         style="width: 80px; height: 80px; object-fit: cover;"
                                                         onerror="this.src='https://via.placeholder.com/80x80/FF8C00/FFFFFF?text=Donat'">
                                                    <div>
                                                        <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                        <small class="text-muted">ID: #<?php echo $item['product_id']; ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <strong><?php echo format_currency($item['price']); ?></strong>
                                            </td>
                                            <td>
                                                <div class="input-group" style="width: 100px;">
                                                    <button class="btn btn-sm btn-outline-orange" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="text" class="form-control form-control-sm text-center" value="<?php echo $item['quantity']; ?>" readonly>
                                                    <button class="btn btn-sm btn-outline-orange" onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td>
                                                <strong class="text-orange"><?php echo format_currency($item['price'] * $item['quantity']); ?></strong>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-danger" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="col-lg-4" data-aos="fade-left">
                <div class="card shadow-custom rounded-custom sticky-top" style="top: 20px;">
                    <div class="card-header bg-brown text-white">
                        <h5 class="mb-0"><i class="fas fa-receipt"></i> Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <strong><?php echo format_currency($total); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ongkir:</span>
                                <strong class="text-orange">+ <?php echo format_currency(0); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Diskon:</span>
                                <strong class="text-success">- <?php echo format_currency(0); ?></strong>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <h5>Total:</h5>
                                <h5 class="text-orange fw-bold"><?php echo format_currency($total); ?></h5>
                            </div>
                        </div>
                        <a href="/donat-ns-bakery/customer/checkout.php" class="btn btn-orange w-100 btn-lg">
                            <i class="fas fa-credit-card"></i> Lanjut ke Pembayaran
                        </a>
                        <a href="/donat-ns-bakery/produk.php" class="btn btn-outline-orange w-100 mt-2">
                            <i class="fas fa-shopping-bag"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--light-brown);"></i>
            <h3 class="text-brown mt-4">Keranjang Anda Kosong</h3>
            <p class="text-muted mb-4">Mulai belanja donat favorit Anda sekarang</p>
            <a href="/donat-ns-bakery/produk.php" class="btn btn-primary-custom btn-lg">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/footer.php'; ?>
