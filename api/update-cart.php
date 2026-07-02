<?php
/**
 * API - Update Cart Quantity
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
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $user_id = $_SESSION['user_id'];

    if ($cart_id <= 0 || $quantity <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Data tidak valid'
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

        // Update quantity
        $update = $pdo->prepare('UPDATE cart SET quantity = ? WHERE id = ?');
        $update->execute([$quantity, $cart_id]);

        echo json_encode([
            'success' => true,
            'message' => 'Quantity berhasil diubah'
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