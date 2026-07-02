<?php
/**
 * API - Hapus dari Keranjang
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

if (!is_logged_in() || !is_customer()) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
    $user_id = $_SESSION['user_id'];

    if ($cart_id <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'ID cart tidak valid'
        ]);
        exit;
    }

    try {
        // Cek cart item milik user
        $check = $pdo->prepare('SELECT id FROM cart WHERE id = ? AND user_id = ?');
        $check->execute([$cart_id, $user_id]);

        if (!$check->fetch()) {
            echo json_encode([
                'success' => false,
                'message' => 'Item tidak ditemukan'
            ]);
            exit;
        }

        // Delete dari cart
        $delete = $pdo->prepare('DELETE FROM cart WHERE id = ?');
        $delete->execute([$cart_id]);

        echo json_encode([
            'success' => true,
            'message' => 'Item berhasil dihapus'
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