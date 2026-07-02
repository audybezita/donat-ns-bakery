<?php
/**
 * Navbar Template
 */

// Include database config
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

// Cek login status
$is_logged_in = is_logged_in();
$is_admin_user = is_admin();
$is_customer_user = is_customer();
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';

// Hitung jumlah item di keranjang
$cart_count = 0;
if ($is_customer_user) {
    try {
        $cart_query = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $cart_query->execute([$_SESSION['user_id']]);
        $cart_result = $cart_query->fetch();
        $cart_count = $cart_result['total'] ?? 0;
    } catch (Exception $e) {
        $cart_count = 0;
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-navbar sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="<?php echo $is_admin_user ? '/donat-ns-bakery/admin/dashboard.php' : '/donat-ns-bakery/index.php'; ?>">
            <i class="fas fa-ring"></i> Donat NS Bakery
        </a>
        
        <!-- Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (!$is_admin_user): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/index.php">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/produk.php">
                            <i class="fas fa-ring"></i> Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/kontak.php">
                            <i class="fas fa-envelope"></i> Kontak
                        </a>
                    </li>
                    
                    <?php if ($is_customer_user): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/donat-ns-bakery/customer/keranjang.php">
                                <i class="fas fa-shopping-cart"></i> Keranjang
                                <?php if ($cart_count > 0): ?>
                                    <span class="badge bg-danger ms-1"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/donat-ns-bakery/customer/pesanan.php">
                                <i class="fas fa-clipboard-list"></i> Pesanan
                            </a>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/admin/dashboard.php">
                            <i class="fas fa-chart-bar"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/admin/produk.php">
                            <i class="fas fa-ring"></i> Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/admin/kategori.php">
                            <i class="fas fa-layer-group"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/admin/pesanan.php">
                            <i class="fas fa-box"></i> Pesanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/admin/customer.php">
                            <i class="fas fa-users"></i> Customer
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donat-ns-bakery/admin/testimoni.php">
                            <i class="fas fa-star"></i> Testimoni
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <!-- Right Menu -->
            <ul class="navbar-nav ms-lg-3">
                <?php if (!$is_logged_in): ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm px-3" href="/donat-ns-bakery/auth/login.php">
                            <i class="fas fa-sign-in-alt"></i> Masuk
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo ucfirst($user_name); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <?php if ($is_customer_user): ?>
                                <li>
                                    <a class="dropdown-item" href="/donat-ns-bakery/customer/pesanan.php">
                                        <i class="fas fa-history"></i> Riwayat Pesanan
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item" href="/donat-ns-bakery/auth/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>