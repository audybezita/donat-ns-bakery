<?php
/**
 * Halaman Checkout
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

if (!is_logged_in() || !is_customer()) {
    redirect('/donat-ns-bakery/auth/login.php');
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/navbar.php';

$user_id = $_SESSION['user_id'];
$error = '';

// Ambil data user
try {
    $user_query = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $user_query->execute([$user_id]);
    $user = $user_query->fetch();
} catch (Exception $e) {
    $user = [];
}

// Ambil item keranjang
try {
    $cart_query = $pdo->prepare("
        SELECT c.*, p.name, p.price
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ");
    $cart_query->execute([$user_id]);
    $cart_items = $cart_query->fetchAll();

    if (empty($cart_items)) {
        redirect('/donat-ns-bakery/customer/keranjang.php');
    }

    // Hitung total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
} catch (Exception $e) {
    $error = 'Gagal memuat keranjang';
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? '');
    $notes = sanitize($_POST['notes'] ?? '');

    if (empty($name) || empty($phone) || empty($address) || empty($payment_method)) {
        $error = 'Semua field wajib diisi!';
    } else {
        try {
            // Mulai transaction
            $pdo->beginTransaction();

            // Insert order
            $order_code = 'ORD' . date('YmdHis') . rand(100, 999);
            $insert_order = $pdo->prepare("
                INSERT INTO orders (order_code, user_id, total_price, payment_method, status, notes)
                VALUES (?, ?, ?, ?, 'pending', ?)
            ");
            $insert_order->execute([$order_code, $user_id, $total, $payment_method, $notes]);
            $order_id = $pdo->lastInsertId();

            // Insert order items
            $insert_items = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price)
                SELECT ?, product_id, quantity, ?
                FROM cart
                WHERE user_id = ?
            ");

            foreach ($cart_items as $item) {
                $insert_items->execute([$order_id, $item['price'], $user_id]);
            }

            // Clear cart
            $clear_cart = $pdo->prepare('DELETE FROM cart WHERE user_id = ?');
            $clear_cart->execute([$user_id]);

            // Commit transaction
            $pdo->commit();

            // Redirect ke halaman pesanan
            header('Location: /donat-ns-bakery/customer/pesanan.php?success=1&order=' . $order_code);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage();
        }
    }
}
?>

<!-- Page Header -->
<div class="bg-brown text-white py-5">
    <div class="container">
        <h1 class="fw-bold" data-aos="fade-up">
            <i class="fas fa-check-circle"></i> Checkout
        </h1>
    </div>
</div>

<!-- Konten -->
<div class="container py-5">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Checkout -->
        <div class="col-lg-8" data-aos="fade-right">
            <div class="card shadow-custom rounded-custom">
                <div class="card-header bg-orange text-white">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Penerima</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>

                        <hr>

                        <h5 class="text-brown fw-bold mb-3">
                            <i class="fas fa-credit-card"></i> Metode Pembayaran
                        </h5>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payment_transfer" value="bank_transfer" required>
                                <label class="form-check-label" for="payment_transfer">
                                    <strong>Transfer Bank</strong>
                                    <br>
                                    <small class="text-muted">Transfer ke rekening kami. Gratis!</small>
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payment_cod" value="cash_on_delivery">
                                <label class="form-check-label" for="payment_cod">
                                    <strong>Bayar di Tempat (COD)</strong>
                                    <br>
                                    <small class="text-muted">Bayar saat barang tiba</small>
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payment_ewallet" value="e_wallet">
                                <label class="form-check-label" for="payment_ewallet">
                                    <strong>E-Wallet (GoPay, OVO, Dana)</strong>
                                    <br>
                                    <small class="text-muted">Pembayaran cepat dan aman</small>
                                </label>
                            </div>
                        </div>

                        <hr>

                        <h5 class="text-brown fw-bold mb-3">
                            <i class="fas fa-sticky-note"></i> Catatan Pesanan (Opsional)
                        </h5>
                        <div class="mb-4">
                            <textarea class="form-control" name="notes" rows="3" placeholder="Contoh: tanpa gula, pakingnya rapi, dsb..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-orange btn-lg w-100">
                            <i class="fas fa-check-circle"></i> Konfirmasi Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ringkasan -->
        <div class="col-lg-4" data-aos="fade-left">
            <div class="card shadow-custom rounded-custom sticky-top" style="top: 20px;">
                <div class="card-header bg-brown text-white">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> Ringkasan Pesanan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="p-3 border-bottom">
                        <h6 class="fw-bold mb-3">Item:</h6>
                        <?php foreach ($cart_items as $item): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <small>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                                    <span class="text-muted">x<?php echo $item['quantity']; ?></span>
                                </small>
                                <small class="text-orange fw-bold"><?php echo format_currency($item['price'] * $item['quantity']); ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="p-3">
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <strong><?php echo format_currency($total); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ongkir:</span>
                                <strong>Gratis</strong>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <div class="d-flex justify-content-between">
                                <h5>Total:</h5>
                                <h5 class="text-orange fw-bold"><?php echo format_currency($total); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/footer.php'; ?>
