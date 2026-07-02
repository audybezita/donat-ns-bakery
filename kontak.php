<?php
/**
 * Halaman Kontak
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/header.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/navbar.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message_text = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message_text)) {
        $error = 'Nama, email, dan pesan harus diisi!';
    } elseif (!is_valid_email($email)) {
        $error = 'Format email tidak valid!';
    } else {
        // Kirim email (untuk demo, hanya menampilkan pesan)
        $message = 'Terima kasih telah menghubungi kami. Kami akan segera membalas pesan Anda!';
    }
}
?>

<!-- Page Header -->
<div class="bg-brown text-white py-5">
    <div class="container">
        <h1 class="fw-bold" data-aos="fade-up">Hubungi Kami</h1>
        <p class="mt-2" data-aos="fade-up" data-aos-delay="100">Kami siap menjawab semua pertanyaan Anda</p>
    </div>
</div>

<!-- Konten -->
<div class="container py-5">
    <div class="row g-5">
        <!-- Form Kontak -->
        <div class="col-lg-6" data-aos="fade-right">
            <h3 class="text-brown fw-bold mb-4">Kirim Pesan Kami</h3>

            <?php if (!empty($message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email Anda" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon">
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label">Subjek</label>
                    <input type="text" class="form-control" id="subject" name="subject" placeholder="Subjek pesan">
                </div>
                <div class="mb-4">
                    <label for="message" class="form-label">Pesan</label>
                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tulis pesan Anda di sini" required></textarea>
                </div>
                <button type="submit" class="btn btn-orange w-100">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </button>
            </form>
        </div>

        <!-- Informasi Kontak -->
        <div class="col-lg-6" data-aos="fade-left">
            <h3 class="text-brown fw-bold mb-4">Informasi Kontak</h3>

            <div class="mb-5">
                <div class="d-flex gap-3 mb-3">
                    <div class="flex-shrink-0">
                        <div class="bg-orange text-white rounded-circle p-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="text-brown fw-bold">Alamat</h5>
                        <p class="text-muted">Jl. Raya Donat No. 123<br>Jakarta Pusat, 12000<br>Indonesia</p>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <div class="d-flex gap-3 mb-3">
                    <div class="flex-shrink-0">
                        <div class="bg-orange text-white rounded-circle p-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-phone"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="text-brown fw-bold">Telepon</h5>
                        <p class="text-muted">
                            <a href="tel:+6281234567890" class="text-decoration-none text-muted">
                                +62 812-3456-7890
                            </a><br>
                            <a href="tel:+6221123456" class="text-decoration-none text-muted">
                                (021) 1234-56
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <div class="d-flex gap-3 mb-3">
                    <div class="flex-shrink-0">
                        <div class="bg-orange text-white rounded-circle p-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="text-brown fw-bold">Email</h5>
                        <p class="text-muted">
                            <a href="mailto:info@donatnsbakery.com" class="text-decoration-none text-muted">
                                info@donatnsbakery.com
                            </a><br>
                            <a href="mailto:order@donatnsbakery.com" class="text-decoration-none text-muted">
                                order@donatnsbakery.com
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <div class="d-flex gap-3 mb-3">
                    <div class="flex-shrink-0">
                        <div class="bg-orange text-white rounded-circle p-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="text-brown fw-bold">Jam Operasional</h5>
                        <p class="text-muted">
                            Senin - Jumat: 08:00 - 20:00<br>
                            Sabtu - Minggu: 09:00 - 21:00<br>
                            <small class="text-danger">Libur: Hari Raya</small>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <h5 class="text-brown fw-bold mb-3">Ikuti Kami</h5>
            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-orange btn-sm rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="btn btn-outline-orange btn-sm rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="btn btn-outline-orange btn-sm rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="#" class="btn btn-outline-orange btn-sm rounded-circle" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-twitter"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="row mt-5" data-aos="fade-up">
        <div class="col-12">
            <h3 class="text-brown fw-bold mb-4">Lokasi Kami</h3>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.421697947309!2d106.8272!3d-6.1753!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f2e2e2e2e2e1%3A0x0!2sJakarta%20Pusat!5e0!3m2!1sid!2sid!4v1234567890" width="100%" height="400" style="border:0; border-radius: 15px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/footer.php'; ?>
