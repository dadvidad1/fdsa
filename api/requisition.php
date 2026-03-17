<?php
// api/requisition.php
header('Content-Type: application/json');
session_start();
require 'db.php';

// Security: Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// 1. GET REQUISITIONS
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Fetch requests for the logged-in user
    $stmt = $pdo->prepare("SELECT * FROM requisitions WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
    exit;
}

// 2. CREATE NEW REQUISITION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    try {
        $pdo->beginTransaction();

        // A. Insert Header (The main request)
        $stmt = $pdo->prepare("INSERT INTO requisitions (user_id, request_date, remarks) VALUES (?, NOW(), ?)");
        $stmt->execute([$_SESSION['user_id'], $input['remarks']]);
        $req_id = $pdo->lastInsertId();

        // B. Insert Items (Loop through the list)
        $sql_item = "INSERT INTO requisition_items (requisition_id, item_name, quantity, unit) VALUES (?, ?, ?, ?)";
        $stmt_item = $pdo->prepare($sql_item);

        foreach ($input['items'] as $item) {
            $stmt_item->execute([$req_id, $item['name'], $item['qty'], $item['unit']]);
        }

        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Requisition Created! ID: ' . $req_id]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>