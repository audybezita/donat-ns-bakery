<?php
/**
 * API - Get Cart Count
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/config/database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

header('Content-Type: application/json');

if (is_logged_in() && is_customer()) {
    try {
        $query = $pdo->prepare('SELECT SUM(quantity) as total FROM cart WHERE user_id = ?');
        $query->execute([$_SESSION['user_id']]);
        $result = $query->fetch();
        $count = $result['total'] ?? 0;

        echo json_encode([
            'success' => true,
            'count' => (int)$count
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'count' => 0
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'count' => 0
    ]);
}
?>