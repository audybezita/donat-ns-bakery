<?php
/**
 * API - Tambah ke Keranjang
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

// Cek login
if (!is_logged_in() || !is_customer()) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Anda harus login terlebih dahulu'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $user_id = $_SESSION['user_id'];

    if ($product_id <= 0 || $quantity <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Data tidak valid'
        ]);
        exit;
    }

    try {
        // Cek produk ada
        $check = $pdo->prepare('SELECT id FROM products WHERE id = ?');
        $check->execute([$product_id]);

        if (!$check->fetch()) {
            echo json_encode([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ]);
            exit;
        }

        // Cek item sudah ada di keranjang
        $check_cart = $pdo->prepare('SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
        $check_cart->execute([$user_id, $product_id]);
        $existing = $check_cart->fetch();

        if ($existing) {
            // Update quantity
            $update = $pdo->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?');
            $update->execute([$quantity, $existing['id']]);
        } else {
            // Insert ke cart
            $insert = $pdo->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
            $insert->execute([$user_id, $product_id, $quantity]);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang'
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>