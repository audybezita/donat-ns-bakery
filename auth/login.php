<?php
/**
 * Halaman Login
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

// Jika sudah login, redirect ke halaman sesuai role
if (is_logged_in()) {
    if (is_admin()) {
        redirect('/donat-ns-bakery/admin/dashboard.php');
    } else {
        redirect('/donat-ns-bakery/index.php');
    }
}

$error = '';
$login_type = isset($_GET['type']) ? $_GET['type'] : 'customer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi!';
    } elseif (!is_valid_email($email)) {
        $error = 'Format email tidak valid!';
    } else {
        try {
            if ($login_type === 'admin') {
                // Login Admin
                $query = $pdo->prepare('SELECT * FROM admin WHERE email = ?');
                $query->execute([$email]);
                $admin = $query->fetch();

                if ($admin && verify_password($password, $admin['password'])) {
                    $_SESSION['user_id'] = $admin['id'];
                    $_SESSION['user_name'] = $admin['name'];
                    $_SESSION['user_email'] = $admin['email'];
                    $_SESSION['user_role'] = 'admin';

                    redirect('/donat-ns-bakery/admin/dashboard.php');
                } else {
                    $error = 'Email atau password salah!';
                }
            } else {
                // Login Customer
                $query = $pdo->prepare('SELECT * FROM users WHERE email = ?');
                $query->execute([$email]);
                $user = $query->fetch();

                if ($user && verify_password($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = 'customer';

                    redirect('/donat-ns-bakery/index.php');
                } else {
                    $error = 'Email atau password salah!';
                }
            }
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-custom rounded-custom">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-ring text-orange" style="font-size: 3rem;"></i>
                        <h2 class="mt-3 text-brown">Donat NS Bakery</h2>
                        <p class="text-muted">Masuk ke Akun Anda</p>
                    </div>

                    <!-- Error Message -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Login Tabs -->
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo $login_type === 'customer' ? 'active' : ''; ?>" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer-login" type="button" role="tab">
                                <i class="fas fa-user"></i> Customer
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?php echo $login_type === 'admin' ? 'active' : ''; ?>" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin-login" type="button" role="tab">
                                <i class="fas fa-shield-alt"></i> Admin
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content">
                        <!-- Customer Login -->
                        <div class="tab-pane fade <?php echo $login_type === 'customer' ? 'show active' : ''; ?>" id="customer-login" role="tabpanel">
                            <form method="POST" action="?type=customer">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email Anda" required>
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                                </div>
                                <button type="submit" class="btn btn-orange w-100 mb-3">
                                    <i class="fas fa-sign-in-alt"></i> Masuk
                                </button>
                            </form>
                            <hr>
                            <p class="text-center text-muted">Belum punya akun? <a href="register.php" class="text-orange fw-bold">Daftar Sekarang</a></p>
                        </div>

                        <!-- Admin Login -->
                        <div class="tab-pane fade <?php echo $login_type === 'admin' ? 'show active' : ''; ?>" id="admin-login" role="tabpanel">
                            <form method="POST" action="?type=admin">
                                <div class="mb-3">
                                    <label for="admin-email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="admin-email" name="email" placeholder="Masukkan email admin" required>
                                </div>
                                <div class="mb-4">
                                    <label for="admin-password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="admin-password" name="password" placeholder="Masukkan password" required>
                                </div>
                                <button type="submit" class="btn btn-brown w-100">
                                    <i class="fas fa-sign-in-alt"></i> Masuk
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/footer.php'; ?>