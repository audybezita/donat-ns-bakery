<?php
/**
 * Halaman Riwayat Pesanan
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

if (!is_logged_in() || !is_customer()) {
    redirect('/donat-ns-bakery/auth/login.php');
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/navbar.php';

$user_id = $_SESSION['user_id'];

try {
    $query = $pdo->prepare("
        SELECT * FROM orders
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");
    $query->execute([$user_id]);
    $orders = $query->fetchAll();
} catch (Exception $e) {
    $orders = [];
}

// Get success message
$success_message = '';
if (isset($_GET['success']) && isset($_GET['order'])) {
    $success_message = 'Pesanan berhasil dibuat! Nomor pesanan: ' . htmlspecialchars($_GET['order']);
}
?>

<!-- Page Header -->
<div class="bg-brown text-white py-5">
    <div class="container">
        <h1 class="fw-bold" data-aos="fade-up">
            <i class="fas fa-clipboard-list"></i> Riwayat Pesanan
        </h1>
    </div>
</div>

<!-- Konten -->
<div class="container py-5">
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($orders)): ?>
        <div class="row g-4">
            <?php foreach ($orders as $order): ?>
                <div class="col-12" data-aos="fade-up">
                    <div class="card shadow-custom rounded-custom">
                        <div class="card-header bg-light border-bottom">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0 text-brown fw-bold">
                                        <i class="fas fa-box"></i> <?php echo htmlspecialchars($order['order_code']); ?>
                                    </h5>
                                    <small class="text-muted">Tanggal: <?php echo format_date($order['created_at']); ?></small>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <?php
                                    $status_color = 'secondary';
                                    $status_text = 'Pending';

                                    if ($order['status'] === 'completed') {
                                        $status_color = 'success';
                                        $status_text = 'Selesai';
                                    } elseif ($order['status'] === 'cancelled') {
                                        $status_color = 'danger';
                                        $status_text = 'Dibatalkan';
                                    } elseif ($order['status'] === 'on_delivery') {
                                        $status_color = 'info';
                                        $status_text = 'Dalam Pengiriman';
                                    }
                                    ?>
                                    <span class="badge bg-<?php echo $status_color; ?>"><?php echo $status_text; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-brown fw-bold">Metode Pembayaran</h6>
                                    <p class="mb-0 text-muted">
                                        <?php
                                        $payment_methods = [
                                            'bank_transfer' => 'Transfer Bank',
                                            'cash_on_delivery' => 'Bayar di Tempat',
                                            'e_wallet' => 'E-Wallet'
                                        ];
                                        echo $payment_methods[$order['payment_method']] ?? $order['payment_method'];
                                        ?>
                                    </p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <h6 class="text-brown fw-bold">Total Pesanan</h6>
                                    <p class="mb-0 text-orange fw-bold" style="font-size: 1.2rem;">
                                        <?php echo format_currency($order['total_price']); ?>
                                    </p>
                                </div>
                            </div>

                            <?php if (!empty($order['notes'])): ?>
                                <div class="mb-3 p-3 bg-light rounded">
                                    <h6 class="text-brown fw-bold mb-1">Catatan</h6>
                                    <p class="mb-0 text-muted"><?php echo htmlspecialchars($order['notes']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-light">
                            <button class="btn btn-sm btn-orange" data-bs-toggle="collapse" data-bs-target="#details-<?php echo $order['id']; ?>">
                                <i class="fas fa-chevron-down"></i> Lihat Detail Produk
                            </button>
                        </div>
                        <div class="collapse" id="details-<?php echo $order['id']; ?>">
                            <div class="card-body border-top">
                                <h6 class="text-brown fw-bold mb-3">Produk yang Dipesan:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>Produk</th>
                                                <th>Harga</th>
                                                <th>Jumlah</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            try {
                                                $items_query = $pdo->prepare("
                                                    SELECT oi.*, p.name
                                                    FROM order_items oi
                                                    JOIN products p ON oi.product_id = p.id
                                                    WHERE oi.order_id = ?
                                                ");
                                                $items_query->execute([$order['id']]);
                                                $items = $items_query->fetchAll();

                                                foreach ($items as $item):
                                            ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                                    <td><?php echo format_currency($item['price']); ?></td>
                                                    <td><?php echo $item['quantity']; ?></td>
                                                    <td><?php echo format_currency($item['price'] * $item['quantity']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <?php } catch (Exception $e) { ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Gagal memuat detail produk</td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox" style="font-size: 4rem; color: var(--light-brown);"></i>
            <h3 class="text-brown mt-4">Belum Ada Pesanan</h3>
            <p class="text-muted mb-4">Mulai belanja donat favorit Anda sekarang</p>
            <a href="/donat-ns-bakery/produk.php" class="btn btn-primary-custom btn-lg">
                <i class="fas fa-shopping-bag"></i> Belanja Sekarang
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/footer.php'; ?>
