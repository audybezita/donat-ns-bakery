<?php
/**
 * File Fungsi Umum
 * Berisi fungsi-fungsi yang digunakan di seluruh website
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fungsi untuk redirect
 */
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

/**
 * Fungsi untuk cek login
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Fungsi untuk cek apakah user adalah admin
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Fungsi untuk cek apakah user adalah customer
 */
function is_customer() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'customer';
}

/**
 * Fungsi untuk format mata uang
 */
function format_currency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Fungsi untuk sanitasi input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Fungsi untuk validasi email
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Fungsi untuk generate token CSRF
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Fungsi untuk verifikasi token CSRF
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Fungsi untuk upload gambar
 */
function upload_image($file, $destination) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB

    // Validasi tipe file
    if (!in_array($file['type'], $allowed_types)) {
        return [
            'success' => false,
            'message' => 'Tipe file tidak diizinkan. Gunakan JPG, PNG, atau GIF.'
        ];
    }

    // Validasi ukuran file
    if ($file['size'] > $max_size) {
        return [
            'success' => false,
            'message' => 'Ukuran file terlalu besar. Maksimal 5MB.'
        ];
    }

    // Generate nama file unik
    $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_name = uniqid() . '.' . $file_ext;
    $file_path = $destination . $file_name;

    // Buat folder jika belum ada
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }

    // Upload file
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        return [
            'success' => true,
            'filename' => $file_name,
            'path' => $file_path
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Gagal mengupload file.'
        ];
    }
}

/**
 * Fungsi untuk delete file
 */
function delete_file($file_path) {
    if (file_exists($file_path)) {
        unlink($file_path);
        return true;
    }
    return false;
}

/**
 * Fungsi untuk hash password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Fungsi untuk verifikasi password
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Fungsi untuk format tanggal
 */
function format_date($date) {
    $months = [
        'January' => 'Januari',
        'February' => 'Februari',
        'March' => 'Maret',
        'April' => 'April',
        'May' => 'Mei',
        'June' => 'Juni',
        'July' => 'Juli',
        'August' => 'Agustus',
        'September' => 'September',
        'October' => 'Oktober',
        'November' => 'November',
        'December' => 'Desember'
    ];

    $date_obj = new DateTime($date);
    $formatted = $date_obj->format('d F Y');

    foreach ($months as $en => $id) {
        $formatted = str_replace($en, $id, $formatted);
    }

    return $formatted;
}

/**
 * Fungsi untuk format waktu
 */
function time_ago($datetime) {
    $time_ago = strtotime($datetime);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes = round($seconds / 60);
    $hours = round($seconds / 3600);
    $days = round($seconds / 86400);
    $weeks = round($seconds / 604800);
    $months = round($seconds / 2629440);
    $years = round($seconds / 31553280);

    if ($seconds <= 60) {
        return "Baru saja";
    } elseif ($minutes <= 60) {
        return $minutes . " menit lalu";
    } elseif ($hours <= 24) {
        return $hours . " jam lalu";
    } elseif ($days <= 7) {
        return $days . " hari lalu";
    } elseif ($weeks <= 4.3) {
        return $weeks . " minggu lalu";
    } elseif ($months <= 12) {
        return $months . " bulan lalu";
    } else {
        return $years . " tahun lalu";
    }
}
?>